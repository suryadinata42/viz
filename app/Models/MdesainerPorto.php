<?php

namespace App\Models;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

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

    public function simpan(array $data): int
    {
        return (int) DB::table('mengelola_portofolio')->insertGetId([
            'id_portofolio' => $data['id_portofolio'],
            'id_desainer'   => (int) $data['id_desainer'],
            'kategori'      => $data['kategori'],
            'nama_karya'    => $data['nama_karya'],
            'deskripsi'     => $data['deskripsi'],
            'file_karya'    => $data['file_karya'],
            'tipe_file'     => $data['tipe_file'],
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);
    }

    public function ubah(int $id, int $idDesainer, array $dataUpdate): int
    {
        return DB::table('mengelola_portofolio')
            ->where('id', $id)
            ->where('id_desainer', $idDesainer)
            ->update(array_merge($dataUpdate, [
                'updated_at' => now(),
            ]));
    }

    public function hapus(int $id, int $idDesainer): int
    {
        return DB::table('mengelola_portofolio')
            ->where('id', $id)
            ->where('id_desainer', $idDesainer)
            ->delete();
    }

    public function ambilProfilDesainer(int $idDesainer): ?object
    {
        if (!$this->tabelTersedia('desainer')) {
            return null;
        }

        return DB::table('desainer')->where('id', $idDesainer)->first();
    }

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
