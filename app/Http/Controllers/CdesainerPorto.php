<?php

namespace App\Http\Controllers;

use App\Models\MdesainerPorto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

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

    private function ambilProfilDesainer(int $idDesainer): ?object
    {
        return DB::table('users')
            ->select('id', 'name as nama', 'status_ketersediaan', 'spesialisasi')
            ->where('id', $idDesainer)
            ->first();
    }

    private function buatKodePortofolio(): string
    {
        $terakhir = MdesainerPorto::where('id_portofolio', 'like', 'PRT-%')
            ->orderByDesc('id_portofolio')
            ->value('id_portofolio');

        $nomorBaru = $terakhir ? ((int) substr((string) $terakhir, 4)) + 1 : 1;

        return 'PRT-' . str_pad((string) $nomorBaru, 4, '0', STR_PAD_LEFT);
    }

    private function siapkanProfilDesainer(?object $profilDesainer): array
    {
        $profilSession = session('profil_desainer');
        $namaLogin = Auth::user()->name ?? 'Desainer';

        if (!empty($profilDesainer)) {
            $rawSpes = trim((string) ($profilDesainer->spesialisasi ?? ''));
            $spesDb = json_decode($rawSpes, true);
            if (!is_array($spesDb)) {
                $spesDb = $rawSpes !== ''
                    ? array_values(array_filter(array_map('trim', explode(',', $rawSpes))))
                    : [];
            }
            $profil = [
                'nama'         => $profilDesainer->nama ?? $namaLogin,
                'status'       => $profilDesainer->status_ketersediaan ?? 'Tersedia',
                'spesialisasi' => count($spesDb) ? $spesDb : ['Desain Grafis', '3D Modelling'],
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

        $query = MdesainerPorto::where('id_desainer', $idDesainer)
            ->orderBy('created_at', 'desc');

        $cari = trim((string) $request->query('cari', ''));
        $kategori = trim((string) $request->query('kategori', ''));

        if ($cari !== '') {
            $query->where(function ($sub) use ($cari) {
                $sub->where('nama_karya', 'like', '%' . $cari . '%')
                    ->orWhere('deskripsi', 'like', '%' . $cari . '%');
            });
        }

        if ($kategori !== '') {
            $query->where('kategori', $kategori);
        }

        $daftarKarya = $query->get();

        $profilDesainer = $this->ambilProfilDesainer($idDesainer);
        $dataProfil = $this->siapkanProfilDesainer($profilDesainer);
        $profil = $dataProfil['profil'];
        $profilNav = $dataProfil['profilNav'];

        return view('desainer.portofolio.view', compact('judul', 'daftarKarya', 'profilDesainer', 'profil', 'profilNav'));
    }

    public function create()
    {
        $judul = 'Tambah Karya Portofolio';
        $idDesainer = $this->idDesainerAktif();
        $profilDesainer = $this->ambilProfilDesainer($idDesainer);
        $dataProfil = $this->siapkanProfilDesainer($profilDesainer);
        $profilNav = $dataProfil['profilNav'];
        $kodePortofolio = $this->buatKodePortofolio();

        return view('desainer.portofolio.tambah', compact('judul', 'profilDesainer', 'profilNav', 'kodePortofolio'));
    }

    public function edit($id)
    {
        $judul = 'Ubah Karya Portofolio';
        $idDesainer = $this->idDesainerAktif();
        $karya = MdesainerPorto::where('id', (int) $id)
            ->where('id_desainer', $idDesainer)
            ->first();

        if (!$karya) {
            return redirect()->route('desainer.portofolio')->with('status', [
                'judul' => 'Tidak Ditemukan',
                'pesan' => 'Karya portofolio tidak ditemukan atau bukan milik Anda.',
                'icon'  => 'warning',
            ]);
        }

        $profilDesainer = $this->ambilProfilDesainer($idDesainer);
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

        MdesainerPorto::create([
            'id_portofolio' => $this->buatKodePortofolio(),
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
        $karya = MdesainerPorto::where('id', (int) $id)
            ->where('id_desainer', $idDesainer)
            ->first();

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

        $karya->update($dataUpdate);

        return redirect()->route('desainer.portofolio')->with('status', [
            'judul' => 'Berhasil',
            'pesan' => 'Perubahan karya portofolio berhasil disimpan.',
            'icon'  => 'success',
        ]);
    }

    public function destroy($id)
    {
        $idDesainer = $this->idDesainerAktif();
        $karya = MdesainerPorto::where('id', (int) $id)
            ->where('id_desainer', $idDesainer)
            ->first();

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

        $karya->delete();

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

        $idDesainer = $this->idDesainerAktif();
        $data = [
            'status_ketersediaan' => $request->status,
            'spesialisasi'        => implode(', ', array_values($request->spesialisasi)),
            'updated_at'          => now(),
        ];

        DB::table('users')->where('id', $idDesainer)->update($data);
        DB::table('kelola_desainer')->where('id_user', $idDesainer)->update($data);

        return redirect()->route('desainer.portofolio')->with('status', [
            'judul' => 'Berhasil',
            'pesan' => 'Spesialisasi & status ketersediaan berhasil diperbarui.',
            'icon'  => 'success',
        ]);
    }
}
