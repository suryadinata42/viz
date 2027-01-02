<?php

namespace App\Http\Controllers;

use App\Models\MadminPesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CadminPesanan extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'cari'     => 'nullable|string|max:120',
            'kategori' => 'nullable|string|max:60',
            'status'   => 'nullable|string|max:40',
            'dari'     => 'nullable|date',
            'sampai'   => 'nullable|date',
        ]);

        $dari   = $validated['dari'] ?? null;
        $sampai = $validated['sampai'] ?? null;
        if ($dari && $sampai && $dari > $sampai) {
            return redirect()->route('admin.pesanan')->with('status', [
                'judul' => 'Rentang Tanggal Tidak Valid',
                'pesan' => 'Tanggal awal tidak boleh melebihi tanggal akhir.',
                'icon'  => 'warning',
            ]);
        }

        $judul = 'Kelola Pesanan';
        $mpesanan = new MadminPesanan();
        $kataCari   = trim((string) ($validated['cari'] ?? ''));
        $katFilter  = trim((string) ($validated['kategori'] ?? ''));
        $statFilter = trim((string) ($validated['status'] ?? ''));

        $daftarPesananAdmin = [];
        if (Schema::hasTable('pesanan')) {
            $query = DB::table('pesanan')
                ->leftJoin('users as klien', 'pesanan.id_klien', '=', 'klien.id')
                ->leftJoin('users as desainer', 'pesanan.id_desainer', '=', 'desainer.id')
                ->leftJoin('katalog_layanan', 'pesanan.id_layanan', '=', 'katalog_layanan.id')
                ->select(
                    'pesanan.*',
                    'klien.name as nama_klien',
                    'klien.email as email_klien',
                    'klien.no_whatsapp as wa_klien',
                    'desainer.name as nama_desainer',
                    'katalog_layanan.nama_layanan',
                    'katalog_layanan.kategori as kategori_layanan'
                )
                ->orderBy('pesanan.created_at', 'DESC')
                ->orderBy('pesanan.id', 'DESC');

            $mpesanan->terapkanFilter($query, $dari, $sampai, $katFilter, $statFilter, $kataCari);

            $rows = $query->get();

            if ($rows->isNotEmpty()) {
                $ids = $rows->pluck('id')->all();

                $pembayaranMap = [];
                if (Schema::hasTable('pembayaran')) {
                    foreach (DB::table('pembayaran')->whereIn('id_pesanan', $ids)->orderBy('id', 'desc')->get() as $b) {
                        if (!isset($pembayaranMap[$b->id_pesanan])) {
                            $pembayaranMap[$b->id_pesanan] = $b;
                        }
                    }
                }

                $riwayatMap = [];
                if (Schema::hasTable('riwayat_status_pesanan')) {
                    foreach (DB::table('riwayat_status_pesanan')->whereIn('id_pesanan', $ids)->orderBy('created_at', 'desc')->orderBy('id', 'desc')->get() as $r) {
                        $riwayatMap[$r->id_pesanan][] = [
                            'waktu'  => tanggalIndo($r->created_at, true),
                            'status' => $mpesanan->labelStatusUi((string) $r->status),
                            'ket'    => (string) ($r->keterangan ?? '-'),
                        ];
                    }
                }

                $hariIni = now()->startOfDay();
                $daftarPesananAdmin = $rows->map(function ($row) use ($pembayaranMap, $riwayatMap, $hariIni, $mpesanan) {
                    $bayar = $pembayaranMap[$row->id] ?? null;
                    $statusUi = $mpesanan->labelStatusUi((string) $row->status_pengerjaan);
                    $lewat = false;

                    if (!empty($row->deadline) && !in_array($statusUi, ['Selesai', 'Batal'], true)) {
                        try {
                            $lewat = Carbon::parse($row->deadline)->endOfDay()->lt($hariIni);
                        } catch (\Throwable $e) {
                            $lewat = false;
                        }
                    }

                    $infoBayar = $row->status_bayar;
                    if ($bayar && !empty($bayar->metode_pembayaran)) {
                        $infoBayar .= ' (' . $bayar->metode_pembayaran . ')';
                    }

                    return [
                        'id'                => (int) $row->id,
                        'no_pesanan'        => $row->no_pesanan,
                        'klien'             => $row->nama_klien ?: 'Klien Viz3D',
                        'email_klien'       => $row->email_klien ?: '-',
                        'wa_klien'          => $row->wa_klien ?: '-',
                        'layanan'           => $row->nama_layanan ?: ($row->jenis_pekerjaan ?: 'Layanan Viz3D'),
                        'kategori'          => $row->kategori_layanan ?: 'Desain Grafis',
                        'paket'             => $row->paket_layanan ?: 'Standard',
                        'nama_proyek'       => $row->nama_proyek,
                        'deskripsi'         => $row->deskripsi ?: '-',
                        'harga'             => (int) $row->total_harga,
                        'status_bayar'      => $row->status_bayar,
                        'status_bayar_info' => $infoBayar,
                        'deadline'          => tanggalIndo($row->deadline),
                        'deadline_raw'      => $row->deadline,
                        'lewat'             => $lewat,
                        'status'            => $statusUi,
                        'id_desainer'       => $row->id_desainer ? (int) $row->id_desainer : null,
                        'desainer'          => $row->nama_desainer ?: '',
                        'referensi'         => $row->file_referensi ? basename($row->file_referensi) : '',
                        'referensi_path'    => $row->file_referensi,
                        'link_referensi'    => $row->link_referensi,
                        'riwayat'           => $riwayatMap[$row->id] ?? [],
                    ];
                })->all();
            }
        }

        $daftarDesainerTersedia = $mpesanan->ambilDesainerTersedia();
        $filterAktif = $kataCari !== '' || $katFilter !== '' || $statFilter !== '' || !empty($dari) || !empty($sampai);

        return view('admin.pesanan.view', compact('judul', 'daftarPesananAdmin', 'daftarDesainerTersedia', 'filterAktif'));
    }

    public function detail($id)
    {
        $mpesanan = new MadminPesanan();
        $detail = $mpesanan->ambilDetail((int) $id);

        if (!$detail) {
            return response()->json([
                'sukses' => false,
                'pesan'  => 'Data pesanan tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'sukses' => true,
            'data'   => $detail,
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status_baru' => 'required|in:Antrean/Baru,Antrean,Dikerjakan,Revisi,Selesai,Batal',
            'catatan'     => 'nullable|string|max:500',
        ], [
            'status_baru.required' => 'Status pengerjaan baru wajib dipilih.',
            'status_baru.in'       => 'Status pengerjaan tidak valid.',
        ]);

        $mpesanan = new MadminPesanan();
        $noPesanan = $mpesanan->ubahStatusPengerjaan(
            (int) $id,
            $validated['status_baru'],
            $validated['catatan'] ?? null
        );

        if (!$noPesanan) {
            return redirect()->route('admin.pesanan')->with('status', [
                'judul' => 'Pesanan Tidak Ditemukan',
                'pesan' => 'Data pesanan yang ingin diperbarui tidak ditemukan di database.',
                'icon'  => 'warning',
            ]);
        }

        return redirect()->route('admin.pesanan')->with('status', [
            'judul' => 'Status Pesanan Diperbarui',
            'pesan' => "Status pesanan {$noPesanan} berhasil diubah menjadi \"{$validated['status_baru']}\" dan dicatat ke riwayat.",
            'icon'  => 'success',
        ]);
    }

    public function tugaskanDesainer(Request $request, $id)
    {
        $validated = $request->validate([
            'id_desainer' => 'required|integer',
        ], [
            'id_desainer.required' => 'Silakan pilih salah satu desainer yang tersedia.',
            'id_desainer.integer'  => 'Pilihan desainer tidak valid.',
        ]);

        $mpesanan = new MadminPesanan();
        $hasil = $mpesanan->tugaskanDesainer((int) $id, (int) $validated['id_desainer']);

        if (!$hasil) {
            return redirect()->route('admin.pesanan')->with('status', [
                'judul' => 'Penugasan Gagal',
                'pesan' => 'Pesanan atau akun desainer aktif tidak ditemukan.',
                'icon'  => 'warning',
            ]);
        }

        return redirect()->route('admin.pesanan')->with('status', [
            'judul' => 'Penugasan Desainer Disimpan',
            'pesan' => "Pesanan {$hasil['no_pesanan']} berhasil ditugaskan kepada {$hasil['nama_desainer']} ({$hasil['status']}).",
            'icon'  => 'success',
        ]);
    }

    public function verifikasiPembayaran(Request $request, $id)
    {
        $validated = $request->validate([
            'aksi_bayar' => 'required|in:lunas,tolak',
            'catatan'    => 'nullable|string|max:500',
        ], [
            'aksi_bayar.required' => 'Tindakan verifikasi pembayaran wajib dipilih.',
        ]);

        $mpesanan = new MadminPesanan();
        $hasil = $mpesanan->verifikasiPembayaran(
            (int) $id,
            $validated['aksi_bayar'],
            $validated['catatan'] ?? null
        );

        if (!$hasil) {
            return redirect()->route('admin.pesanan')->with('status', [
                'judul' => 'Pesanan Tidak Ditemukan',
                'pesan' => 'Data pesanan untuk verifikasi pembayaran tidak ditemukan.',
                'icon'  => 'warning',
            ]);
        }

        $judulStatus = $validated['aksi_bayar'] === 'lunas'
            ? 'Pembayaran Dikonfirmasi Lunas'
            : 'Pembayaran Ditolak';

        return redirect()->route('admin.pesanan')->with('status', [
            'judul' => $judulStatus,
            'pesan' => "Status pembayaran pesanan {$hasil['no_pesanan']} diperbarui menjadi {$hasil['status_bayar']}.",
            'icon'  => $validated['aksi_bayar'] === 'lunas' ? 'success' : 'warning',
        ]);
    }

    public function batalkan(Request $request, $id)
    {
        $validated = $request->validate([
            'alasan_batal' => 'required|string|max:500',
            'refund'       => 'nullable|boolean',
        ], [
            'alasan_batal.required' => 'Alasan pembatalan atau refund wajib diisi.',
        ]);

        $mpesanan = new MadminPesanan();
        $hasil = $mpesanan->batalkanPesanan(
            (int) $id,
            $validated['alasan_batal'],
            (bool) ($validated['refund'] ?? false)
        );

        if (!$hasil) {
            return redirect()->route('admin.pesanan')->with('status', [
                'judul' => 'Pesanan Tidak Ditemukan',
                'pesan' => 'Data pesanan yang ingin dibatalkan tidak ditemukan.',
                'icon'  => 'warning',
            ]);
        }

        return redirect()->route('admin.pesanan')->with('status', [
            'judul' => 'Pesanan Dibatalkan',
            'pesan' => "Pesanan {$hasil['no_pesanan']} dibatalkan dengan status bayar {$hasil['status_bayar']}.",
            'icon'  => 'success',
        ]);
    }
}
