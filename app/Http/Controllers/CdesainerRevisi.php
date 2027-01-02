<?php

namespace App\Http\Controllers;

use App\Models\MdesainerRevisi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class CdesainerRevisi extends Controller
{
    private function idDesainerLogin(): int
    {
        return (int) Auth::id();
    }

    public function index(Request $request)
    {
        $judul = 'Revisi Dari Klien';
        $idDesainer = $this->idDesainerLogin();
        $mrevisi = new MdesainerRevisi();

        $profilNav = $mrevisi->ambilProfilDesainer($idDesainer);
        $daftarRevisi = $mrevisi->ambilDaftarRevisi(
            $idDesainer,
            $request->query('cari'),
            $request->query('status')
        );

        return view('desainer.revisi.view', compact('judul', 'profilNav', 'daftarRevisi'));
    }

    public function downloadLampiranKlien($id)
    {
        $idDesainer = $this->idDesainerLogin();
        $mrevisi = new MdesainerRevisi();
        $pesanan = $mrevisi->cariMilikDesainer($idDesainer, (int) $id);

        if (!$pesanan) {
            return redirect()->route('desainer.revisi')->with('status', [
                'judul' => 'Akses Ditolak',
                'pesan' => 'Pesanan tidak ditemukan atau bukan tanggung jawab Anda.',
                'icon'  => 'warning',
            ]);
        }

        $pathLampiran = trim((string) ($pesanan->file_lampiran_revisi ?? ''));
        if ($pathLampiran === '' || !File::exists(public_path($pathLampiran))) {
            return back()->with('status', [
                'judul' => 'Lampiran Tidak Tersedia',
                'pesan' => 'Klien tidak menyertakan file lampiran revisi atau berkas tidak ditemukan di server.',
                'icon'  => 'warning',
            ]);
        }

        return response()->download(public_path($pathLampiran));
    }

    public function kirimRevisi(Request $request, $id)
    {
        $validated = $request->validate([
            'file_revisi'      => 'required|file|max:51200',
            'catatan_desainer' => 'nullable|string|max:1000',
        ], [
            'file_revisi.required' => 'File hasil revisi wajib dipilih sebelum dikirim.',
            'file_revisi.max'      => 'Ukuran file hasil revisi maksimal 50 MB.',
            'catatan_desainer.max' => 'Catatan perbaikan desainer maksimal 1000 karakter.',
        ]);

        $idDesainer = $this->idDesainerLogin();
        $mrevisi = new MdesainerRevisi();
        $pesanan = $mrevisi->cariMilikDesainer($idDesainer, (int) $id);

        if (!$pesanan) {
            return redirect()->route('desainer.revisi')->with('status', [
                'judul' => 'Akses Ditolak',
                'pesan' => 'Pesanan tidak ditemukan atau bukan tanggung jawab Anda.',
                'icon'  => 'warning',
            ]);
        }

        if ($pesanan->status_pengerjaan !== 'Revisi') {
            return redirect()->route('desainer.revisi')->with('status', [
                'judul' => 'Status Tidak Valid',
                'pesan' => "Pesanan {$pesanan->no_pesanan} saat ini berstatus \"{$pesanan->status_pengerjaan}\" (bukan tahap Revisi).",
                'icon'  => 'warning',
            ]);
        }

        $file = $request->file('file_revisi');
        $ext = strtolower($file->getClientOriginalExtension());
        $ekstensiValid = ['png', 'jpg', 'jpeg', 'webp', 'pdf', 'glb', 'gltf', 'zip', 'rar'];

        if (!in_array($ext, $ekstensiValid, true)) {
            return back()
                ->withErrors(['file_revisi' => 'Format file hasil revisi harus PNG, JPG, WEBP, PDF, GLB, GLTF, ZIP, atau RAR.'])
                ->withInput();
        }

        $folderTujuan = public_path('uploads/hasil_desain');
        if (!File::isDirectory($folderTujuan)) {
            File::makeDirectory($folderTujuan, 0755, true);
        }

        $namaFile = 'revisi_' . $pesanan->no_pesanan . '_' . date('YmdHis') . '_' . uniqid() . '.' . $ext;
        $file->move($folderTujuan, $namaFile);
        $pathRelatif = 'uploads/hasil_desain/' . $namaFile;

        if (!empty($pesanan->file_hasil_revisi ?? null) && File::exists(public_path($pesanan->file_hasil_revisi))) {
            File::delete(public_path($pesanan->file_hasil_revisi));
        }

        $noPesanan = $mrevisi->simpanHasilRevisi(
            $idDesainer,
            (int) $id,
            $pathRelatif,
            $validated['catatan_desainer'] ?? null
        );

        return redirect()->route('desainer.revisi')->with('status', [
            'judul' => 'Hasil Revisi Terkirim',
            'pesan' => "File hasil revisi untuk pesanan {$noPesanan} berhasil dikirim dan siap ditinjau kembali oleh klien.",
            'icon'  => 'success',
        ]);
    }
}
