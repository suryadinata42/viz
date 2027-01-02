<?php

namespace App\Http\Controllers;

use App\Models\MklienLacak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CklienLacak extends Controller
{
    private function idKlienLogin(): int
    {
        return (int) Auth::id();
    }

    public function index(Request $request)
    {
        $judul = 'Lacak Progres Pesanan — Viz3D';
        $idKlien = $this->idKlienLogin();
        $mlacak = new MklienLacak();

        $daftarPesananLacak = $mlacak->ambilDaftarPesananKlien(
            $idKlien,
            $request->query('cari'),
            $request->query('status')
        );

        $pesananAwal = null;
        if ($request->filled('no')) {
            $pesananAwal = $mlacak->ambilDetailByNo($idKlien, (string) $request->query('no'));
        }
        if (!$pesananAwal && !empty($daftarPesananLacak)) {
            $pesananAwal = $daftarPesananLacak[0];
        }

        return view('klien.lacak-pesanan.view', compact('judul', 'daftarPesananLacak', 'pesananAwal'));
    }

    public function cari(Request $request)
    {
        $validated = $request->validate([
            'no_pesanan' => 'required|string|max:40',
        ], [
            'no_pesanan.required' => 'Nomor pesanan wajib diisi sebelum mencari.',
        ]);

        $idKlien = $this->idKlienLogin();
        $mlacak = new MklienLacak();
        $pesanan = $mlacak->ambilDetailByNo($idKlien, $validated['no_pesanan']);

        if (!$pesanan) {
            return response()->json([
                'ditemukan' => false,
                'pesan'     => 'Nomor pesanan "' . trim($validated['no_pesanan']) . '" tidak ditemukan atau bukan milik akun Anda. Silakan periksa kembali nomor pesanan.',
            ], 404);
        }

        return response()->json([
            'ditemukan' => true,
            'data'      => $pesanan,
        ]);
    }

    public function detail($id)
    {
        $idKlien = $this->idKlienLogin();
        $mlacak = new MklienLacak();
        $pesanan = $mlacak->ambilDetailById($idKlien, (int) $id);

        if (!$pesanan) {
            return response()->json([
                'ditemukan' => false,
                'pesan'     => 'Data pesanan tidak ditemukan atau bukan milik akun Anda.',
            ], 404);
        }

        return response()->json([
            'ditemukan' => true,
            'data'      => $pesanan,
        ]);
    }
}
