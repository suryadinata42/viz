<?php

namespace App\Http\Controllers;

use App\Models\MadminKomplain;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

class CadminKomplain extends Controller
{
    public function index(Request $request)
    {
        $judul = 'Kelola Komplain';
        $mkomp = new MadminKomplain();

        $cari     = $request->filled('cari') ? (string) $request->query('cari') : null;
        $status   = $request->filled('status') ? (string) $request->query('status') : null;
        $kategori = $request->filled('kategori') ? (string) $request->query('kategori') : null;

        $ringkasanStatus = $mkomp->ambilRingkasanStatus();
        $daftarKomplain  = [];

        if (Schema::hasTable('komplain')) {
            $query = DB::table('komplain')
                ->leftJoin('pesanan', 'komplain.id_pesanan', '=', 'pesanan.id')
                ->leftJoin('katalog_layanan', 'pesanan.id_layanan', '=', 'katalog_layanan.id')
                ->leftJoin('users as klien', 'komplain.id_klien', '=', 'klien.id')
                ->leftJoin('users as desainer', 'komplain.id_desainer', '=', 'desainer.id')
                ->select(
                    'komplain.id',
                    'komplain.no_tiket',
                    'komplain.id_pesanan',
                    'komplain.kategori_komplain',
                    'komplain.deskripsi',
                    'komplain.bukti_lampiran',
                    'komplain.status_komplain',
                    'komplain.tanggapan_admin',
                    'komplain.tindakan_admin',
                    'komplain.created_at',
                    'pesanan.no_pesanan',
                    'pesanan.nama_proyek',
                    'pesanan.paket_layanan',
                    'pesanan.total_harga',
                    'pesanan.status_pengerjaan',
                    'katalog_layanan.nama_layanan',
                    'katalog_layanan.kategori as kategori_layanan',
                    'klien.name as nama_klien',
                    'desainer.name as nama_desainer'
                );

            $mkomp->terapkanFilter($query, $cari, $status, $kategori);

            $daftarKomplain = $query->orderBy('komplain.created_at', 'desc')
                ->orderBy('komplain.id', 'desc')
                ->get()
                ->map(function ($row) {
                    return [
                        'id'                => (int) $row->id,
                        'no_tiket'          => $row->no_tiket,
                        'id_pesanan'        => (int) $row->id_pesanan,
                        'no_pesanan'        => $row->no_pesanan ?: '-',
                        'nama_proyek'       => $row->nama_proyek ?: '-',
                        'layanan'           => $row->nama_layanan ?: ($row->paket_layanan ?: '-'),
                        'kategori_layanan'  => $row->kategori_layanan ?: '-',
                        'klien'             => $row->nama_klien ?: 'Klien Viz3D',
                        'desainer'          => $row->nama_desainer ?: 'Belum Ditugaskan',
                        'kategori_komplain' => $row->kategori_komplain ?: 'Ketidaksesuaian Hasil',
                        'deskripsi'         => $row->deskripsi,
                        'status_komplain'   => $row->status_komplain ?: MadminKomplain::STATUS_DITERIMA,
                        'tindakan_admin'    => $row->tindakan_admin,
                        'total_harga'       => (int) ($row->total_harga ?? 0),
                        'tanggal'           => tanggalIndo($row->created_at, true),
                    ];
                })->all();
        }

        $daftarDesainer = $mkomp->ambilDesainerAktif();

        return view('admin.komplain.view', compact(
            'judul',
            'ringkasanStatus',
            'daftarKomplain',
            'daftarDesainer'
        ));
    }

    public function detail($id)
    {
        $mkomp  = new MadminKomplain();
        $detail = $mkomp->ambilDetailKomplain((int) $id);

        if (!$detail) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data tiket komplain tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data'   => $detail,
        ]);
    }

    public function downloadBukti($id)
    {
        $mkomp    = new MadminKomplain();
        $komplain = $mkomp->cariById((int) $id);

        if (!$komplain || empty($komplain->bukti_lampiran) || !File::exists(public_path($komplain->bukti_lampiran))) {
            return redirect()->route('admin.komplain')->with('status', [
                'judul' => 'File Tidak Tersedia',
                'pesan' => 'File bukti komplain tidak ditemukan di server.',
                'icon'  => 'warning',
            ]);
        }

        return response()->download(public_path($komplain->bukti_lampiran), basename($komplain->bukti_lampiran));
    }

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status_komplain' => 'required|in:Diterima,Diproses,Selesai,Ditolak',
            'tanggapan_admin' => 'required_if:status_komplain,Ditolak|nullable|string|max:1000',
        ], [
            'status_komplain.required'    => 'Status komplain wajib dipilih.',
            'status_komplain.in'          => 'Pilihan status komplain tidak valid.',
            'tanggapan_admin.required_if' => 'Alasan penolakan wajib diisi apabila komplain ditolak.',
            'tanggapan_admin.max'         => 'Tanggapan Admin maksimal 1000 karakter.',
        ]);

        $mkomp = new MadminKomplain();
        $hasil = $mkomp->simpanTanggapanStatus(
            (int) $id,
            (int) Auth::id(),
            $validated['status_komplain'],
            $validated['tanggapan_admin'] ?? null
        );

        if (!$hasil) {
            return redirect()->route('admin.komplain')->with('status', [
                'judul' => 'Tidak Ditemukan',
                'pesan' => 'Tiket komplain tidak ditemukan.',
                'icon'  => 'error',
            ]);
        }

        return redirect()->route('admin.komplain')->with('status', [
            'judul' => 'Status Komplain Diperbarui',
            'pesan' => "Status komplain {$hasil->no_tiket} berhasil diperbarui menjadi {$hasil->status_komplain} dan notifikasi dikirim ke klien.",
            'icon'  => 'success',
        ]);
    }

    public function prosesRefund(Request $request, $id)
    {
        $validated = $request->validate([
            'nominal_refund' => 'required|integer|min:1000',
            'metode_refund'  => 'required|string|max:80',
            'catatan_refund' => 'nullable|string|max:1000',
        ], [
            'nominal_refund.required' => 'Nominal refund wajib diisi.',
            'nominal_refund.integer'  => 'Nominal refund harus berupa angka.',
            'nominal_refund.min'      => 'Nominal refund minimal Rp 1.000.',
            'metode_refund.required'  => 'Metode pengembalian dana wajib dipilih.',
            'catatan_refund.max'      => 'Catatan refund maksimal 1000 karakter.',
        ]);

        $mkomp = new MadminKomplain();
        $hasil = $mkomp->prosesRefund(
            (int) $id,
            (int) Auth::id(),
            (int) $validated['nominal_refund'],
            $validated['metode_refund'],
            $validated['catatan_refund'] ?? null
        );

        if (!$hasil) {
            return redirect()->route('admin.komplain')->with('status', [
                'judul' => 'Tidak Ditemukan',
                'pesan' => 'Tiket komplain tidak ditemukan.',
                'icon'  => 'error',
            ]);
        }

        return redirect()->route('admin.komplain')->with('status', [
            'judul' => 'Refund Berhasil Diproses',
            'pesan' => "Pengembalian dana untuk komplain {$hasil->no_tiket} telah disimpan dan notifikasi dikirim ke klien.",
            'icon'  => 'success',
        ]);
    }

    public function reassignDesainer(Request $request, $id)
    {
        $validated = $request->validate([
            'id_desainer_pengganti' => 'required|integer',
            'alasan_pengalihan'     => 'required|string|min:5|max:1000',
        ], [
            'id_desainer_pengganti.required' => 'Pilih desainer pengganti terlebih dahulu.',
            'alasan_pengalihan.required'     => 'Alasan pengalihan proyek wajib diisi.',
            'alasan_pengalihan.min'          => 'Alasan pengalihan minimal 5 karakter.',
            'alasan_pengalihan.max'          => 'Alasan pengalihan maksimal 1000 karakter.',
        ]);

        $mkomp = new MadminKomplain();
        $hasil = $mkomp->prosesReassign(
            (int) $id,
            (int) Auth::id(),
            (int) $validated['id_desainer_pengganti'],
            $validated['alasan_pengalihan']
        );

        if (!$hasil) {
            return redirect()->route('admin.komplain')->with('status', [
                'judul' => 'Gagal Re-assign',
                'pesan' => 'Tiket komplain atau desainer pengganti aktif tidak ditemukan.',
                'icon'  => 'error',
            ]);
        }

        return redirect()->route('admin.komplain')->with('status', [
            'judul' => 'Proyek Berhasil Dialihkan',
            'pesan' => "Komplain {$hasil->no_tiket} telah diselesaikan dengan pengalihan desainer baru.",
            'icon'  => 'success',
        ]);
    }
}
