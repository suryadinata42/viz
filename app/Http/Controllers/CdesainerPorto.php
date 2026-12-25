<?php

namespace App\Http\Controllers;

use App\Models\MdesainerPorto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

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

    private function siapkanProfilDesainer(?object $profilDesainer): array
    {
        $profilSession = session('profil_desainer');
        $namaLogin = Auth::user()->name ?? 'Desainer';

        if (!empty($profilDesainer)) {
            $spesDb = json_decode($profilDesainer->spesialisasi ?? '[]', true);
            $profil = [
                'nama'         => $profilDesainer->nama ?? $namaLogin,
                'status'       => $profilDesainer->status_ketersediaan ?? 'Tersedia',
                'spesialisasi' => is_array($spesDb) && count($spesDb) ? $spesDb : ['Desain Grafis', '3D Modelling'],
            ];
        } elseif (is_array($profilSession)) {
            $profil = $profilSession;
        } else {
            $profil = [
                'nama'         => $namaLogin,
                'status'       => 'Tersedia',
                'spesialisasi' => ['Desain Grafis', '3D Modelling'],
            ];
        }

        return [
            'profil'    => $profil,
            'profilNav' => ['nama' => $profil['nama'], 'status' => $profil['status']],
        ];
    }

    public function index(Request $request)
    {
        $judul = 'Portofolio Saya';
        $idDesainer = $this->idDesainerAktif();
        $mporto = new MdesainerPorto();
        $daftarKarya = collect();

        if (Schema::hasTable('mengelola_portofolio')) {
            $query = DB::table('mengelola_portofolio')
                ->leftJoin('users as desainer', 'mengelola_portofolio.id_desainer', '=', 'desainer.id')
                ->select('mengelola_portofolio.*', 'desainer.name as nama_desainer')
                ->where('mengelola_portofolio.id_desainer', $idDesainer)
                ->orderBy('mengelola_portofolio.created_at', 'desc');

            $cari = trim((string) $request->query('cari', ''));
            $kategori = trim((string) $request->query('kategori', ''));

            if ($cari !== '') {
                $query->where(function ($sub) use ($cari) {
                    $sub->where('mengelola_portofolio.nama_karya', 'like', '%' . $cari . '%')
                        ->orWhere('mengelola_portofolio.deskripsi', 'like', '%' . $cari . '%');
                });
            }

            if ($kategori !== '') {
                $query->where('mengelola_portofolio.kategori', $kategori);
            }

            $daftarKarya = $query->get();
        }

        $profilDesainer = $mporto->ambilProfilDesainer($idDesainer);
        $dataProfil = $this->siapkanProfilDesainer($profilDesainer);
        $profil = $dataProfil['profil'];
        $profilNav = $dataProfil['profilNav'];

        return view('desainer.portofolio.view', compact('judul', 'daftarKarya', 'profilDesainer', 'profil', 'profilNav'));
    }

    private function kodePortofolio(): string
    {
        if (!Schema::hasTable('mengelola_portofolio')) {
            return 'PRT-0001';
        }

        $terakhir = DB::table('mengelola_portofolio')
            ->where('id_portofolio', 'like', 'PRT-%')
            ->orderByDesc('id_portofolio')
            ->value('id_portofolio');

        if (empty($terakhir)) {
            return 'PRT-0001';
        }

        $nomorBaru = ((int) substr((string) $terakhir, 4)) + 1;
        return 'PRT-' . str_pad((string) $nomorBaru, 4, '0', STR_PAD_LEFT);
    }

    public function create()
    {
        $judul = 'Tambah Karya Portofolio';
        $idDesainer = $this->idDesainerAktif();
        $mporto = new MdesainerPorto();
        $profilDesainer = $mporto->ambilProfilDesainer($idDesainer);
        $dataProfil = $this->siapkanProfilDesainer($profilDesainer);
        $profilNav = $dataProfil['profilNav'];
        $kodePortofolio = $this->kodePortofolio();

        return view('desainer.portofolio.tambah', compact('judul', 'profilDesainer', 'profilNav', 'kodePortofolio'));
    }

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
        $dataProfil = $this->siapkanProfilDesainer($profilDesainer);
        $profilNav = $dataProfil['profilNav'];

        $urlAset = asset($karya->file_karya);
        $namaBerkas = basename($karya->file_karya);
        $is3d = ($karya->tipe_file ?? 'image') === '3d';
        $kategoriAktif = old('kategori', $karya->kategori);

        return view('desainer.portofolio.edit', compact(
            'judul',
            'karya',
            'profilDesainer',
            'profilNav',
            'urlAset',
            'namaBerkas',
            'is3d',
            'kategoriAktif'
        ));
    }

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
            'id_portofolio' => $this->kodePortofolio(),
            'id_desainer'   => $this->idDesainerAktif(),
            'kategori'      => $request->kategori,
            'nama_karya'    => $request->nama,
            'deskripsi'     => $request->deskripsi,
            'file_karya'    => 'uploads/portofolio/' . $namaFile,
            'tipe_file'     => $this->deteksiTipeFile($ekstensi),
        ]);

        return redirect()->route('desainer.portofolio')->with('status', [
            'judul' => 'Berhasil',
            'pesan' => 'Karya portofolio baru berhasil ditambahkan.',
            'icon'  => 'success',
        ]);
    }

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
                    'nama'         => Auth::user()->name ?? 'Desainer',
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
