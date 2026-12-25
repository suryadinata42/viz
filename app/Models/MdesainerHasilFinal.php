<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MdesainerHasilFinal extends Model
{
    use HasFactory;

    protected $table = 'pesanan';
    protected $fillable = [
        'no_pesanan',
        'id_klien',
        'id_layanan',
        'id_desainer',
        'jenis_pekerjaan',
        'paket_layanan',
        'nama_proyek',
        'deskripsi',
        'deadline',
        'format_hasil',
        'mode_desainer',
        'file_referensi',
        'link_referensi',
        'total_harga',
        'kuota_revisi',
        'revisi_terpakai',
        'status_bayar',
        'status_pengerjaan',
        'catatan_admin',
        'alasan_batal',
        'file_hasil_awal',
        'file_hasil_revisi',
        'catatan_hasil_revisi',
        'catatan_hasil_awal',
        'file_hasil_final',
        'catatan_hasil_final',
        'catatan_revisi',
        'file_lampiran_revisi',
        'persetujuan_klien',
        'waktu_selesai',
        'jumlah_unduh_final',
        'terakhir_diunduh_at',
        'rating_desainer',
        'ulasan_desainer',
    ];

    public function klien()
    {
        return $this->belongsTo(User::class, 'id_klien');
    }

    public function layanan()
    {
        return $this->belongsTo(MadminLayanan::class, 'id_layanan');
    }
    private function tabelTersedia(string $namaTabel): bool
    {
        try {
            return Schema::hasTable($namaTabel);
        } catch (\Throwable $e) {
            return false;
        }
    }

    private function apakahTerlambat(?string $deadline, bool $sudahFinal): bool
    {
        if (!$deadline || $sudahFinal) {
            return false;
        }
        try {
            return Carbon::parse($deadline)->endOfDay()->lt(now()->startOfDay());
        } catch (\Throwable $e) {
            return false;
        }
    }

    public function uraiDaftarFile(?string $nilai): array
    {
        if (!$nilai || trim($nilai) === '') {
            return [];
        }

        $trimmed = trim($nilai);
        if (str_starts_with($trimmed, '[')) {
            $decoded = json_decode($trimmed, true);
            if (is_array($decoded)) {
                return array_values(array_filter(array_map('strval', $decoded)));
            }
        }

        return [$trimmed];
    }

    public function ambilProfilDesainer(int $idDesainer): array
    {
        if (!$this->tabelTersedia('users')) {
            return ['nama' => 'Desainer', 'status' => 'Tersedia'];
        }

        $user = DB::table('users')
            ->select('name', 'status_ketersediaan')
            ->where('id', $idDesainer)
            ->first();

        return [
            'nama'   => $user->name ?? 'Desainer',
            'status' => $user->status_ketersediaan ?? 'Tersedia',
        ];
    }

    public function ambilDaftarHasilFinal(int $idDesainer, ?string $cari = null, ?string $status = null): array
    {
        if (!$this->tabelTersedia('pesanan')) {
            return [];
        }

        try {
            $query = DB::table('pesanan')
                ->leftJoin('users as klien', 'pesanan.id_klien', '=', 'klien.id')
                ->leftJoin('katalog_layanan', 'pesanan.id_layanan', '=', 'katalog_layanan.id')
                ->select(
                    'pesanan.*',
                    'klien.name as nama_klien',
                    'katalog_layanan.nama_layanan',
                    'katalog_layanan.kategori as kategori_layanan'
                )
                ->where('pesanan.id_desainer', $idDesainer)
                ->where('pesanan.status_pengerjaan', '!=', 'Batal')
                ->orderBy('pesanan.updated_at', 'desc')
                ->orderBy('pesanan.id', 'desc');

            if ($cari !== null && trim($cari) !== '') {
                $q = '%' . trim($cari) . '%';
                $query->where(function ($sub) use ($q) {
                    $sub->where('pesanan.no_pesanan', 'like', $q)
                        ->orWhere('pesanan.nama_proyek', 'like', $q)
                        ->orWhere('klien.name', 'like', $q)
                        ->orWhere('katalog_layanan.nama_layanan', 'like', $q);
                });
            }

            $rows = $query->get();

            return $rows->map(function ($row) {
                $daftarFileFinal = $this->uraiDaftarFile($row->file_hasil_final ?? null);
                $sudahFinal = !empty($daftarFileFinal) || $row->status_pengerjaan === 'Selesai';
                $lunas = ($row->status_bayar === 'Lunas');
                $disetujui = $lunas && (
                    !empty($row->persetujuan_klien ?? false)
                    || in_array($row->status_pengerjaan, ['Selesai', 'Menunggu Tinjauan Klien', 'Dikerjakan', 'Revisi'], true)
                );

                if ($sudahFinal) {
                    $statusFinal = 'SELESAI';
                    $ketSyarat = 'File final telah diunggah & diserahkan ke klien';
                } elseif ($disetujui && $lunas) {
                    $statusFinal = 'Siap Upload Final';
                    $ketSyarat = 'Pembayaran lunas & pesanan siap serah terima file final';
                } else {
                    $statusFinal = 'Menunggu Persetujuan';
                    $ketSyarat = 'Menunggu pelunasan pembayaran / persetujuan klien';
                }

                $terlambat = $this->apakahTerlambat($row->deadline, $sudahFinal);
                $namaLayanan = $row->nama_layanan ?: $row->paket_layanan;
                $katSingkat = ($row->kategori_layanan ?? '') === '3D Modelling' ? '(3D)' : '(Grafis)';

                return [
                    'id'                => (int) $row->id,
                    'no_pesanan'        => $row->no_pesanan,
                    'layanan'           => trim("{$namaLayanan} {$katSingkat}"),
                    'nama_proyek'       => $row->nama_proyek,
                    'klien'             => $row->nama_klien ?: 'Klien #' . $row->id_klien,
                    'deadline'          => formatTanggalIndo($row->deadline),
                    'terlambat'         => $terlambat,
                    'status'            => $statusFinal,
                    'disetujui'         => $disetujui,
                    'bayar_lunas'       => $lunas,
                    'ket_syarat'        => $ketSyarat,
                    'ada_file_final'    => !empty($daftarFileFinal),
                    'daftar_file_final' => array_map('basename', $daftarFileFinal),
                    'catatan_final'     => (string) ($row->catatan_hasil_final ?? ''),
                    'waktu_selesai'     => formatWaktuIndo($row->waktu_selesai ?? null),
                ];
            })->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function cariMilikDesainer(int $idDesainer, int $idPesanan): ?object
    {
        if (!$this->tabelTersedia('pesanan')) {
            return null;
        }

        return DB::table('pesanan')
            ->where('id', $idPesanan)
            ->where('id_desainer', $idDesainer)
            ->first();
    }

    public function ambilDetailPesanan(int $idDesainer, int $idPesanan): ?array
    {
        if (!$this->tabelTersedia('pesanan')) {
            return null;
        }

        $row = DB::table('pesanan')
            ->leftJoin('users as klien', 'pesanan.id_klien', '=', 'klien.id')
            ->leftJoin('katalog_layanan', 'pesanan.id_layanan', '=', 'katalog_layanan.id')
            ->select(
                'pesanan.*',
                'klien.name as nama_klien',
                'katalog_layanan.nama_layanan',
                'katalog_layanan.kategori as kategori_layanan'
            )
            ->where('pesanan.id', $idPesanan)
            ->where('pesanan.id_desainer', $idDesainer)
            ->first();

        if (!$row) {
            return null;
        }

        $riwayat = [];
        if ($this->tabelTersedia('riwayat_status_pesanan')) {
            $riwayat = DB::table('riwayat_status_pesanan')
                ->where('id_pesanan', $idPesanan)
                ->orderBy('created_at', 'desc')
                ->orderBy('id', 'desc')
                ->get()
                ->map(fn ($r) => [
                    'waktu'  => formatWaktuIndo($r->created_at),
                    'status' => (string) $r->status,
                    'ket'    => (string) ($r->keterangan ?? '-'),
                ])->all();
        }

        $daftarPath = $this->uraiDaftarFile($row->file_hasil_final ?? null);

        return [
            'id'                => (int) $row->id,
            'no_pesanan'        => $row->no_pesanan,
            'layanan'           => $row->nama_layanan ?: $row->paket_layanan,
            'kategori'          => $row->kategori_layanan ?: 'Desain Grafis',
            'nama_proyek'       => $row->nama_proyek,
            'klien'             => $row->nama_klien ?: 'Klien #' . $row->id_klien,
            'deadline'          => formatTanggalIndo($row->deadline),
            'status_bayar'      => $row->status_bayar,
            'status_pengerjaan' => $row->status_pengerjaan,
            'catatan_final'     => (string) ($row->catatan_hasil_final ?? ''),
            'daftar_file_final' => array_map(fn ($p) => [
                'nama' => basename($p),
                'url'  => asset($p),
            ], $daftarPath),
            'riwayat'           => $riwayat,
        ];
    }

    public function ambilPathFileFinal(int $idDesainer, int $idPesanan, int $index = 0): ?string
    {
        $pesanan = $this->cariMilikDesainer($idDesainer, $idPesanan);
        if (!$pesanan) {
            return null;
        }

        $daftar = $this->uraiDaftarFile($pesanan->file_hasil_final ?? null);
        return $daftar[$index] ?? ($daftar[0] ?? null);
    }

    private function sinkronBebanDesainer(int $idDesainer): void
    {
        if (!$this->tabelTersedia('kelola_desainer') || !$this->tabelTersedia('pesanan')) {
            return;
        }

        $jumlah = (int) DB::table('pesanan')
            ->where('id_desainer', $idDesainer)
            ->whereIn('status_pengerjaan', ['Antrean', 'Dikerjakan', 'Revisi'])
            ->count();

        DB::table('kelola_desainer')
            ->where('id_user', $idDesainer)
            ->update([
                'pesanan_aktif' => $jumlah,
                'updated_at'    => now(),
            ]);
    }

    public function simpanHasilFinal(int $idDesainer, int $idPesanan, array $daftarPathFile, ?string $catatan = null): ?string
    {
        $pesanan = $this->cariMilikDesainer($idDesainer, $idPesanan);
        if (!$pesanan) {
            return null;
        }

        $nilaiFile = count($daftarPathFile) === 1
            ? $daftarPathFile[0]
            : json_encode(array_values($daftarPathFile));

        $namaBerkas = implode(', ', array_map('basename', $daftarPathFile));
        $catatanBersih = trim((string) $catatan);
        $ket = 'Desainer mengunggah file master hasil final (' . $namaBerkas . '). Status pesanan SELESAI dan siap diunduh klien.'
            . ($catatanBersih !== '' ? ' Catatan: ' . $catatanBersih : '');

        DB::transaction(function () use ($idDesainer, $idPesanan, $nilaiFile, $catatanBersih, $ket) {
            $update = [
                'status_pengerjaan' => 'Selesai',
                'updated_at'        => now(),
            ];
            if (Schema::hasColumn('pesanan', 'file_hasil_final')) {
                $update['file_hasil_final'] = $nilaiFile;
            }
            if (Schema::hasColumn('pesanan', 'catatan_hasil_final')) {
                $update['catatan_hasil_final'] = $catatanBersih !== '' ? $catatanBersih : null;
            }
            if (Schema::hasColumn('pesanan', 'waktu_selesai')) {
                $update['waktu_selesai'] = now();
            }

            DB::table('pesanan')
                ->where('id', $idPesanan)
                ->where('id_desainer', $idDesainer)
                ->update($update);

            DB::table('riwayat_status_pesanan')->insert([
                'id_pesanan' => $idPesanan,
                'status'     => 'Selesai',
                'keterangan' => $ket,
                'created_at' => now(),
            ]);

            $this->sinkronBebanDesainer($idDesainer);
        });

        return $pesanan->no_pesanan;
    }
}
