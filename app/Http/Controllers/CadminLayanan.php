<?php

namespace App\Http\Controllers;

use App\Models\MadminLayanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CadminLayanan extends Controller
{
    public function index(Request $request)
    {
        $judul = 'Kelola Katalog Layanan';
        $daftarLayananDb = collect();

        if (Schema::hasTable('katalog_layanan')) {
            $query = DB::table('katalog_layanan')
                ->select('katalog_layanan.*')
                ->orderBy('katalog_layanan.created_at', 'desc');

            $cari = trim((string) $request->query('cari', ''));
            $kategori = trim((string) $request->query('kategori', ''));

            if ($cari !== '') {
                $query->where(function ($q) use ($cari) {
                    $q->where('katalog_layanan.nama_layanan', 'like', '%' . $cari . '%')
                      ->orWhere('katalog_layanan.deskripsi', 'like', '%' . $cari . '%');
                });
            }

            if ($kategori !== '') {
                $query->where('katalog_layanan.kategori', $kategori);
            }

            $daftarLayananDb = $query->get();
        }

        $daftarLayanan = collect($daftarLayananDb)->map(function ($row) {
            $kategori = $row->kategori ?? 'Desain Grafis';
            return [
                'id'        => $row->id,
                'id_kode'   => $row->id_layanan ?? '-',
                'nama'      => $row->nama_layanan ?? $row->nama ?? '-',
                'deskripsi' => $row->deskripsi ?? '-',
                'kategori'  => $kategori,
                'kelas_kat' => $kategori === '3D Modelling' ? 'd3' : 'grafis',
                'ikon_kat'  => $kategori === '3D Modelling' ? 'fa-cube' : 'fa-palette',
                'harga'     => (int) ($row->harga ?? 0),
                'estimasi'  => (int) ($row->estimasi_hari ?? 1),
            ];
        })->all();

        return view('admin.layanan.view', compact('judul', 'daftarLayanan'));
    }

    private function kodeLayanan(): string
    {
        if (!Schema::hasTable('katalog_layanan')) {
            return 'LYN-0001';
        }

        $terakhir = DB::table('katalog_layanan')
            ->where('id_layanan', 'like', 'LYN-%')
            ->orderByDesc('id_layanan')
            ->value('id_layanan');

        if (empty($terakhir)) {
            return 'LYN-0001';
        }

        $nomorBaru = ((int) substr((string) $terakhir, 4)) + 1;
        return 'LYN-' . str_pad((string) $nomorBaru, 4, '0', STR_PAD_LEFT);
    }

    public function create()
    {
        $judul = 'Tambah Layanan';
        $kodeLayanan = $this->kodeLayanan();
        return view('admin.layanan.tambah', compact('judul', 'kodeLayanan'));
    }

    public function edit($id)
    {
        $judul = 'Ubah Layanan';
        $mlayanan = new MadminLayanan();
        $layanan = $mlayanan->cariById((int) $id);

        if (!$layanan) {
            return redirect()->route('admin.layanan')->with('status', [
                'judul' => 'Tidak Ditemukan',
                'pesan' => 'Data layanan yang ingin diubah tidak ditemukan.',
                'icon'  => 'warning',
            ]);
        }

        $katAktif = old('kategori', $layanan->kategori ?? 'Desain Grafis');

        return view('admin.layanan.edit', compact('judul', 'layanan', 'katAktif'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori'  => 'required|in:Desain Grafis,3D Modelling',
            'nama'      => 'required|string|max:120',
            'deskripsi' => 'required|string|max:500',
            'harga'     => 'required|numeric|min:1000',
            'estimasi'  => 'required|integer|min:1|max:60',
        ], [
            'kategori.required'  => 'Kategori layanan wajib dipilih.',
            'nama.required'      => 'Nama layanan wajib diisi.',
            'deskripsi.required' => 'Deskripsi layanan wajib diisi.',
            'harga.required'     => 'Harga layanan wajib diisi.',
            'harga.min'          => 'Harga layanan minimal Rp 1.000.',
            'estimasi.required'  => 'Estimasi waktu pengerjaan wajib diisi.',
        ]);

        $validated['id_layanan'] = $this->kodeLayanan();
        $mlayanan = new MadminLayanan();
        $mlayanan->simpan($validated);

        return redirect()->route('admin.layanan')->with('status', [
            'judul' => 'Layanan Berhasil Disimpan',
            'pesan' => 'Data layanan "' . $validated['nama'] . '" berhasil disimpan ke database dan langsung tampil di halaman Buat Pesanan.',
            'icon'  => 'success',
        ]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'kategori'  => 'required|in:Desain Grafis,3D Modelling',
            'nama'      => 'required|string|max:120',
            'deskripsi' => 'required|string|max:500',
            'harga'     => 'required|numeric|min:1000',
            'estimasi'  => 'required|integer|min:1|max:60',
        ], [
            'kategori.required'  => 'Kategori layanan wajib dipilih.',
            'nama.required'      => 'Nama layanan wajib diisi.',
            'deskripsi.required' => 'Deskripsi layanan wajib diisi.',
            'harga.required'     => 'Harga layanan wajib diisi.',
            'estimasi.required'  => 'Estimasi waktu pengerjaan wajib diisi.',
        ]);

        $mlayanan = new MadminLayanan();
        $mlayanan->ubah((int) $id, $validated);

        return redirect()->route('admin.layanan')->with('status', [
            'judul' => 'Perubahan Disimpan',
            'pesan' => 'Data layanan "' . $validated['nama'] . '" berhasil diperbarui di database.',
            'icon'  => 'success',
        ]);
    }

    public function destroy($id)
    {
        $mlayanan = new MadminLayanan();
        $mlayanan->hapus((int) $id);

        return redirect()->route('admin.layanan')->with('status', [
            'judul' => 'Layanan Dihapus',
            'pesan' => 'Data layanan berhasil dihapus dari katalog database.',
            'icon'  => 'success',
        ]);
    }
}
