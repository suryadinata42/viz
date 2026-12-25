<?php

namespace App\Http\Controllers;

use App\Models\MdesainerPorto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

/**
 * Controller Modul #2: Mengelola Portofolio Desainer
 * - S3-7-a : Menambah Karya Portofolio
 * - S3-7-b : Mengubah dan Menghapus Karya Portofolio
 * - S3-8-a : Mengatur Spesialisasi dan Status Ketersediaan
 * Menggunakan MdesainerPorto berbasis Query Builder (DB::table) sepenuhnya.
 */
class CdesainerPorto extends Controller
{
    private function idDesainerAktif(): int
    {
        return (int) (Auth::id() ?? 1);
    }

    private function deteksiTipeFile(string $ekstensi): string
    {
        return in_array(strtolower($ekstensi), ['glb', 'gltf'], true) ? '3d' : 'image';
    }

    /**
     * Halaman utama Portofolio Saya (tampilkan profil, ketersediaan, & galeri karya).
     */
    public function index(Request $request)
    {
        $judul = 'Portofolio Saya';
        $idDesainer = $this->idDesainerAktif();
        $mporto = new MdesainerPorto();

        $daftarKarya = $mporto->ambilSemuaByDesainer(
            $idDesainer,
            $request->query('cari'),
            $request->query('kategori')
        );
        $profilDesainer = $mporto->ambilProfilDesainer($idDesainer);

        return view('desainer.portofolio.view', compact('judul', 'daftarKarya', 'profilDesainer'));
    }

    /**
     * S3-7-a: Tampilkan halaman form tambah karya portofolio baru.
     */
    public function create()
    {
        $judul = 'Tambah Karya Portofolio';
        $idDesainer = $this->idDesainerAktif();
        $mporto = new MdesainerPorto();
        $profilDesainer = $mporto->ambilProfilDesainer($idDesainer);

        return view('desainer.portofolio.tambah', compact('judul', 'profilDesainer'));
    }

    /**
     * S3-7-b: Tampilkan halaman form ubah karya portofolio.
     */
    public function edit($id)
    {
        $judul = 'Ubah Karya Portofolio';
        $idDesainer = $this->idDesainerAktif();
        $mporto = new MdesainerPorto();
        $karya = $mporto->cariMilikDesainer((int) $id, $idDesainer);

        if (!$karya) {
            return redirect()->route('desainer.portofolio')->with('status', [
                'judul' => 'Tidak Ditemukan',
                'pesan' => 'Karya portofolio tidak ditemukan atau bukan milik Anda.',
                'icon'  => 'warning',
            ]);
        }

        $profilDesainer = $mporto->ambilProfilDesainer($idDesainer);

        return view('desainer.portofolio.edit', compact('judul', 'karya', 'profilDesainer'));
    }

    /**
     * S3-7-a: Simpan karya portofolio baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kategori'  => 'required|in:Desain Grafis,3D Modelling',
            'nama'      => 'required|string|max:90',
            'deskripsi' => 'required|string|max:350',
            'gambar'    => 'required|file|max:25600',
        ], [
            'kategori.required'  => 'Kategori karya wajib dipilih.',
            'kategori.in'        => 'Kategori harus Desain Grafis atau 3D Modelling.',
            'nama.required'      => 'Nama karya wajib diisi.',
            'nama.max'           => 'Nama karya maksimal 90 karakter.',
            'deskripsi.required' => 'Deskripsi karya wajib diisi.',
            'deskripsi.max'      => 'Deskripsi maksimal 350 karakter.',
            'gambar.required'    => 'Gambar atau file hasil render wajib diunggah.',
            'gambar.max'         => 'Ukuran file maksimal 25 MB.',
        ]);

        $file = $request->file('gambar');
        $ekstensi = strtolower($file->getClientOriginalExtension());
        $ekstensiDiizinkan = ['png', 'jpg', 'jpeg', 'webp', 'svg', 'glb', 'gltf'];

        if (!in_array($ekstensi, $ekstensiDiizinkan, true)) {
            return back()
                ->withErrors(['gambar' => 'Format file harus PNG, JPG, WEBP, SVG, atau model 3D (.GLB).'])
                ->withInput();
        }

        $namaFile = date('YmdHis') . '_' . uniqid() . '.' . $ekstensi;
        $folderTujuan = public_path('uploads/portofolio');
        if (!File::isDirectory($folderTujuan)) {
            File::makeDirectory($folderTujuan, 0755, true);
        }
        $file->move($folderTujuan, $namaFile);

        $mporto = new MdesainerPorto();
        $mporto->simpan([
            'id_desainer' => $this->idDesainerAktif(),
            'kategori'    => $request->kategori,
            'nama_karya'  => $request->nama,
            'deskripsi'   => $request->deskripsi,
            'file_karya'  => 'uploads/portofolio/' . $namaFile,
            'tipe_file'   => $this->deteksiTipeFile($ekstensi),
        ]);

        return redirect()->route('desainer.portofolio')->with('status', [
            'judul' => 'Berhasil',
            'pesan' => 'Karya portofolio baru berhasil ditambahkan.',
            'icon'  => 'success',
        ]);
    }

    /**
     * S3-7-b: Perbarui karya portofolio yang dipilih.
     */
    public function update(Request $request, $id)
    {
        $idDesainer = $this->idDesainerAktif();
        $mporto = new MdesainerPorto();
        $karya = $mporto->cariMilikDesainer((int) $id, $idDesainer);

        if (!$karya) {
            return redirect()->route('desainer.portofolio')->with('status', [
                'judul' => 'Tidak Ditemukan',
                'pesan' => 'Karya portofolio tidak ditemukan atau bukan milik Anda.',
                'icon'  => 'warning',
            ]);
        }

        $request->validate([
            'kategori'  => 'required|in:Desain Grafis,3D Modelling',
            'nama'      => 'required|string|max:90',
            'deskripsi' => 'required|string|max:350',
            'gambar'    => 'nullable|file|max:25600',
        ], [
            'kategori.required'  => 'Kategori karya wajib dipilih.',
            'kategori.in'        => 'Kategori harus Desain Grafis atau 3D Modelling.',
            'nama.required'      => 'Nama karya wajib diisi.',
            'nama.max'           => 'Nama karya maksimal 90 karakter.',
            'deskripsi.required' => 'Deskripsi karya wajib diisi.',
            'deskripsi.max'      => 'Deskripsi maksimal 350 karakter.',
            'gambar.max'         => 'Ukuran file maksimal 25 MB.',
        ]);

        $dataUpdate = [
            'kategori'   => $request->kategori,
            'nama_karya' => $request->nama,
            'deskripsi'  => $request->deskripsi,
        ];

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $ekstensi = strtolower($file->getClientOriginalExtension());
            $ekstensiDiizinkan = ['png', 'jpg', 'jpeg', 'webp', 'svg', 'glb', 'gltf'];

            if (!in_array($ekstensi, $ekstensiDiizinkan, true)) {
                return back()
                    ->withErrors(['gambar' => 'Format file harus PNG, JPG, WEBP, SVG, atau model 3D (.GLB).'])
                    ->withInput();
            }

            $namaFile = date('YmdHis') . '_' . uniqid() . '.' . $ekstensi;
            $folderTujuan = public_path('uploads/portofolio');
            if (!File::isDirectory($folderTujuan)) {
                File::makeDirectory($folderTujuan, 0755, true);
            }
            $file->move($folderTujuan, $namaFile);

            if (!empty($karya->file_karya) && File::exists(public_path($karya->file_karya))) {
                File::delete(public_path($karya->file_karya));
            }

            $dataUpdate['file_karya'] = 'uploads/portofolio/' . $namaFile;
            $dataUpdate['tipe_file'] = $this->deteksiTipeFile($ekstensi);
        }

        $mporto->ubah((int) $id, $idDesainer, $dataUpdate);

        return redirect()->route('desainer.portofolio')->with('status', [
            'judul' => 'Berhasil',
            'pesan' => 'Perubahan karya portofolio berhasil disimpan.',
            'icon'  => 'success',
        ]);
    }

    /**
     * S3-7-b: Hapus karya portofolio.
     */
    public function destroy($id)
    {
        $idDesainer = $this->idDesainerAktif();
        $mporto = new MdesainerPorto();
        $karya = $mporto->cariMilikDesainer((int) $id, $idDesainer);

        if (!$karya) {
            return redirect()->route('desainer.portofolio')->with('status', [
                'judul' => 'Tidak Ditemukan',
                'pesan' => 'Karya portofolio tidak ditemukan atau bukan milik Anda.',
                'icon'  => 'warning',
            ]);
        }

        if (!empty($karya->file_karya) && File::exists(public_path($karya->file_karya))) {
            File::delete(public_path($karya->file_karya));
        }

        $mporto->hapus((int) $id, $idDesainer);

        return redirect()->route('desainer.portofolio')->with('status', [
            'judul' => 'Terhapus',
            'pesan' => 'Karya portofolio telah dihapus.',
            'icon'  => 'success',
            'bg'    => '#E00000',
            'teks'  => '#FFFFFF',
        ]);
    }

    /**
     * S3-8-a: Perbarui spesialisasi dan status ketersediaan desainer.
     */
    public function updateKetersediaan(Request $request)
    {
        $request->validate([
            'status'         => 'required|in:Tersedia,Sibuk',
            'spesialisasi'   => 'required|array|min:1',
            'spesialisasi.*' => 'in:Desain Grafis,3D Modelling',
        ], [
            'status.required'       => 'Status ketersediaan wajib dipilih.',
            'status.in'             => 'Status ketersediaan harus Tersedia atau Sibuk.',
            'spesialisasi.required' => 'Pilih minimal satu bidang spesialisasi.',
            'spesialisasi.min'      => 'Pilih minimal satu bidang spesialisasi.',
        ]);

        $mporto = new MdesainerPorto();
        $tersimpan = $mporto->perbaruiKetersediaan(
            $this->idDesainerAktif(),
            $request->status,
            $request->spesialisasi
        );

        if (!$tersimpan) {
            session([
                'profil_desainer' => [
                    'nama'         => Auth::user()->name ?? 'Raka Pratama',
                    'status'       => $request->status,
                    'spesialisasi' => array_values($request->spesialisasi),
                ],
            ]);
        }

        return redirect()->route('desainer.portofolio')->with('status', [
            'judul' => 'Berhasil',
            'pesan' => 'Spesialisasi & status ketersediaan berhasil diperbarui.',
            'icon'  => 'success',
        ]);
    }
}
