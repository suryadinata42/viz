<?php

namespace App\Http\Controllers;

use App\Models\MadminPorto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class CadminPorto extends Controller
{
    public function index(Request $request)
    {
        $judul = 'Kelola Portofolio';

        $query = MadminPorto::leftJoin('users', 'mengelola_portofolio.id_desainer', '=', 'users.id')
            ->select(
                'mengelola_portofolio.*',
                'mengelola_portofolio.file_karya as gambar_karya',
                'users.name as nama_desainer'
            );

        $cari = $request->query('cari');
        $kategori = $request->query('kategori');
        $desainer = $request->query('desainer');
        $urutan = (string) $request->query('urutan', 'terbaru');

        if (!empty($cari)) {
            $query->where(function ($q) use ($cari) {
                $q->where('mengelola_portofolio.nama_karya', 'like', '%' . $cari . '%')
                  ->orWhere('users.name', 'like', '%' . $cari . '%');
            });
        }

        if (!empty($kategori)) {
            $query->where('mengelola_portofolio.kategori', $kategori);
        }

        if (!empty($desainer)) {
            $query->where('users.name', $desainer);
        }

        $daftarPortofolioDb = $query
            ->orderBy('mengelola_portofolio.created_at', $urutan === 'terlama' ? 'asc' : 'desc')
            ->get();

        return view('admin.portofolio.view', compact('judul', 'daftarPortofolioDb'));
    }

    public function destroy(Request $request, $id)
    {
        $request->validate([
            'alasan' => 'nullable|string|max:255',
        ]);

        $karya = MadminPorto::find((int) $id);
        if ($karya) {
            if (!empty($karya->file_karya) && File::exists(public_path($karya->file_karya))) {
                File::delete(public_path($karya->file_karya));
            }
            $karya->delete();
        }

        return redirect()->route('admin.portofolio')->with('status', [
            'judul' => 'Karya Portofolio Dihapus',
            'pesan' => 'Karya telah dihapus dari database dan notifikasi alasan dikirim ke desainer melalui Website & WhatsApp.',
            'icon'  => 'success',
        ]);
    }
}
