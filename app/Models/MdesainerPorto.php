<?php

namespace App\Models;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Model Modul #2 — Mengelola Portofolio Desainer (S3-7-a, S3-7-b, S3-8-a).
 * 100% Query Builder (DB::table) — tanpa Eloquent ORM.
 */
class MdesainerPorto
{
    public function tabelTersedia(string $namaTabel = 'mengelola_portofolio'): bool
    {
        try {
            return Schema::hasTable($namaTabel);
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Hasilkan kode portofolio otomatis berurutan: PRT-0001, PRT-0002, dst.
     */
    public function buatKodePortofolio(): string
    {
        return buatKodeOtomatis('mengelola_portofolio', 'id_portofolio', 'PRT-', false, 4);
    }

    /**
     * Ambil seluruh karya portofolio milik desainer dengan dukungan filter server-side ->when().
     */
    public function ambilSemuaByDesainer(int $idDesainer, ?string $cari = null, ?string $kategori = null): Collection
    {
        if (!$this->tabelTersedia('mengelola_portofolio')) {
            return collect();
        }

        $kataCari  = $cari !== null ? trim($cari) : '';
        $katFilter = $kategori !== null ? trim($kategori) : '';

        return DB::table('mengelola_portofolio')
            ->where('id_desainer', $idDesainer)
            ->when($kataCari !== '', function ($q) use ($kataCari) {
                $q->where(function ($sub) use ($kataCari) {
                    $sub->where('nama_karya', 'like', '%' . $kataCari . '%')
                        ->orWhere('deskripsi', 'like', '%' . $kataCari . '%');
                });
            })
            ->when($katFilter !== '', function ($q) use ($katFilter) {
                $q->where('kategori', $katFilter);
            })
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Cari 1 karya portofolio milik desainer tertentu berdasarkan ID.
     */
    public function cariMilikDesainer(int $id, int $idDesainer): ?object
    {
        if (!$this->tabelTersedia('mengelola_portofolio')) {
            return null;
        }

        return DB::table('mengelola_portofolio')
            ->where('id', $id)
            ->where('id_desainer', $idDesainer)
            ->first();
    }

    /**
     * Simpan karya portofolio baru ke tabel mengelola_portofolio dalam transaksi anti-duplikat.
     */
    public function simpan(array $data): int
    {
        return (int) DB::transaction(function () use ($data) {
            return (int) DB::table('mengelola_portofolio')->insertGetId([
                'id_portofolio' => $this->buatKodePortofolio(),
                'id_desainer'   => (int) $data['id_desainer'],
                'kategori'      => $data['kategori'],
                'nama_karya'    => $data['nama_karya'],
                'deskripsi'     => $data['deskripsi'],
                'file_karya'    => $data['file_karya'],
                'tipe_file'     => $data['tipe_file'],
                'created_at'    => now(),
                'updated_at'    => now(),
            ]);
        });
    }

    /**
     * Perbarui data karya portofolio berdasarkan ID & kepemilikan desainer.
     */
    public function ubah(int $id, int $idDesainer, array $dataUpdate): int
    {
        return DB::table('mengelola_portofolio')
            ->where('id', $id)
            ->where('id_desainer', $idDesainer)
            ->update(array_merge($dataUpdate, [
                'updated_at' => now(),
            ]));
    }

    /**
     * Hapus karya portofolio berdasarkan ID & kepemilikan desainer.
     */
    public function hapus(int $id, int $idDesainer): int
    {
        return DB::table('mengelola_portofolio')
            ->where('id', $id)
            ->where('id_desainer', $idDesainer)
            ->delete();
    }

    /**
     * Ambil profil desainer dari tabel desainer bila tersedia.
     */
    public function ambilProfilDesainer(int $idDesainer): ?object
    {
        if (!$this->tabelTersedia('desainer')) {
            return null;
        }

        return DB::table('desainer')->where('id', $idDesainer)->first();
    }

    /**
     * Perbarui status ketersediaan & spesialisasi desainer.
     */
    public function perbaruiKetersediaan(int $idDesainer, string $status, array $spesialisasi): bool
    {
        if (!$this->tabelTersedia('desainer')) {
            return false;
        }

        DB::table('desainer')
            ->where('id', $idDesainer)
            ->update([
                'status_ketersediaan' => $status,
                'spesialisasi'        => json_encode(array_values($spesialisasi)),
                'updated_at'          => now(),
            ]);

        return true;
    }
}
