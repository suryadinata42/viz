<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class Mpesanan extends Model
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

    public function desainer()
    {
        return $this->belongsTo(User::class, 'id_desainer');
    }

    public function layanan()
    {
        return $this->belongsTo(MadminLayanan::class, 'id_layanan');
    }

    public function pembayaran()
    {
        return $this->hasOne(Mpembayaran::class, 'id_pesanan');
    }
    private const MAKS_BEBAN_DESAINER = 4;

    private function tabelTersedia(string $namaTabel): bool
    {
        try {
            return Schema::hasTable($namaTabel);
        } catch (\Throwable $e) {
            return false;
        }
    }

    public function ambilLayananAktif(): Collection
    {
        if (!$this->tabelTersedia('katalog_layanan')) {
            return collect();
        }

        try {
            return DB::table('katalog_layanan')
                ->select('id', 'id_layanan', 'kategori', 'nama_layanan', 'deskripsi', 'harga', 'estimasi_hari')
                ->where('status_aktif', 1)
                ->orderBy('kategori', 'asc')
                ->orderBy('harga', 'asc')
                ->get();
        } catch (\Throwable $e) {
            return collect();
        }
    }

    public function cariLayananById(int $id): ?object
    {
        if (!$this->tabelTersedia('katalog_layanan')) {
            return null;
        }

        try {
            return DB::table('katalog_layanan')
                ->where('id', $id)
                ->where('status_aktif', 1)
                ->first();
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function hitungBebanPesananAktif(): array
    {
        if (!$this->tabelTersedia('pesanan')) {
            return [];
        }

        try {
            return DB::table('pesanan')
                ->select('id_desainer', DB::raw('COUNT(*) as jumlah'))
                ->whereNotNull('id_desainer')
                ->whereIn('status_pengerjaan', ['Antrean', 'Dikerjakan', 'Revisi'])
                ->groupBy('id_desainer')
                ->pluck('jumlah', 'id_desainer')
                ->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function ambilDesainerTersedia(): array
    {
        if (!$this->tabelTersedia('users')) {
            return [];
        }

        try {
            $bebanMap = $this->hitungBebanPesananAktif();

            $rows = DB::table('users')
                ->select('id', 'name', 'spesialisasi', 'status_ketersediaan', 'status_akun')
                ->where('level', 'desainer')
                ->where('status_akun', 'Aktif')
                ->where('status_ketersediaan', 'Tersedia')
                ->orderBy('name', 'asc')
                ->get();

            return $rows->map(function ($row) use ($bebanMap) {
                $jumlahAktif = (int) ($bebanMap[$row->id] ?? 0);
                $penuh = $jumlahAktif >= self::MAKS_BEBAN_DESAINER;
                $spesList = array_values(array_filter(array_map(
                    'trim',
                    explode(',', (string) ($row->spesialisasi ?: 'Desain Grafis, 3D Modelling'))
                )));

                return [
                    'id'            => (int) $row->id,
                    'nama'          => $row->name,
                    'spesialisasi'  => $spesList,
                    'status'        => $penuh ? 'Penuh' : 'Tersedia',
                    'pesanan_aktif' => $jumlahAktif,
                    'beban'         => $jumlahAktif . '/' . self::MAKS_BEBAN_DESAINER,
                ];
            })->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function tetapkanDesainer(string $kategori, string $modeDesainer, ?int $idDesainerPilihan = null): array
    {
        $daftar = $this->ambilDesainerTersedia();

        $kandidatCocok = array_values(array_filter($daftar, function ($d) use ($kategori) {
            return $d['pesanan_aktif'] < self::MAKS_BEBAN_DESAINER
                && in_array($kategori, $d['spesialisasi'], true);
        }));

        if ($modeDesainer === 'Pilih Sendiri' && $idDesainerPilihan !== null) {
            foreach ($kandidatCocok as $d) {
                if ($d['id'] === $idDesainerPilihan) {
                    return [
                        'id_desainer'       => $d['id'],
                        'nama_desainer'     => $d['nama'],
                        'status_pengerjaan' => 'Dikerjakan',
                    ];
                }
            }
        }

        if (!empty($kandidatCocok)) {
            usort($kandidatCocok, fn ($a, $b) => $a['pesanan_aktif'] <=> $b['pesanan_aktif']);
            $terpilih = $kandidatCocok[0];

            return [
                'id_desainer'       => $terpilih['id'],
                'nama_desainer'     => $terpilih['nama'],
                'status_pengerjaan' => 'Dikerjakan',
            ];
        }

        return [
            'id_desainer'       => null,
            'nama_desainer'     => null,
            'status_pengerjaan' => 'Antrean',
        ];
    }

    public function cariKlienValidById(int $idKlien): ?int
    {
        if ($idKlien <= 0 || !$this->tabelTersedia('users')) {
            return null;
        }

        $row = DB::table('users')
            ->select('id')
            ->where('id', $idKlien)
            ->first();

        return $row ? (int) $row->id : null;
    }

    public function ambilIdKlienFallback(): ?int
    {
        if (!$this->tabelTersedia('users')) {
            return null;
        }

        $klien = DB::table('users')
            ->where('level', 'klien')
            ->orderBy('id', 'asc')
            ->first();

        if ($klien) {
            return (int) $klien->id;
        }

        $userPertama = DB::table('users')->orderBy('id', 'asc')->first();
        return $userPertama ? (int) $userPertama->id : null;
    }

    public function simpanPesananLengkap(array $dataPesanan, array $dataPembayaran, string $keteranganRiwayat): int
    {
        return (int) DB::transaction(function () use ($dataPesanan, $dataPembayaran, $keteranganRiwayat) {
            $idPesanan = (int) DB::table('pesanan')->insertGetId(array_merge($dataPesanan, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));

            $mpembayaran = new Mpembayaran();
            $mpembayaran->simpanTransaksi(array_merge($dataPembayaran, [
                'id_pesanan' => $idPesanan,
            ]));

            DB::table('riwayat_status_pesanan')->insert([
                'id_pesanan' => $idPesanan,
                'status'     => $dataPesanan['status_pengerjaan'],
                'keterangan' => $keteranganRiwayat,
                'created_at' => now(),
            ]);

            return $idPesanan;
        });
    }

    public function ambilDataKlienById(int $idKlien): ?object
    {
        if (!$this->tabelTersedia('users')) {
            return null;
        }

        return DB::table('users')
            ->select('id', 'name', 'email')
            ->where('id', $idKlien)
            ->first();
    }

    public function cariPesananByNo(string $noPesanan): ?object
    {
        if (!$this->tabelTersedia('pesanan')) {
            return null;
        }

        return DB::table('pesanan')
            ->leftJoin('users as desainer', 'pesanan.id_desainer', '=', 'desainer.id')
            ->select(
                'pesanan.*',
                'desainer.name as nama_desainer'
            )
            ->where('pesanan.no_pesanan', $noPesanan)
            ->first();
    }

    public function tandaiPembayaranLunas(int $idPesanan, ?string $metodeMidtrans = null): void
    {
        DB::transaction(function () use ($idPesanan, $metodeMidtrans) {
            $pesanan = DB::table('pesanan')->where('id', $idPesanan)->first();
            if (!$pesanan) {
                return;
            }

            $sudahLunas = ($pesanan->status_bayar === 'Lunas');

            DB::table('pesanan')
                ->where('id', $idPesanan)
                ->update([
                    'status_bayar' => 'Lunas',
                    'updated_at'   => now(),
                ]);

            $mpembayaran = new Mpembayaran();
            $mpembayaran->perbaruiStatusVerifikasi($idPesanan, 'Terverifikasi', $metodeMidtrans);

            if (!$sudahLunas) {
                $infoChannel = $metodeMidtrans ? " ({$metodeMidtrans})" : '';
                DB::table('riwayat_status_pesanan')->insert([
                    'id_pesanan' => $idPesanan,
                    'status'     => $pesanan->status_pengerjaan,
                    'keterangan' => 'Pembayaran terverifikasi lunas melalui Midtrans' . $infoChannel . '.',
                    'created_at' => now(),
                ]);
            }
        });
    }

    public function tandaiPembayaranGagal(int $idPesanan, ?string $statusMidtrans = null, ?string $metodeMidtrans = null): void
    {
        DB::transaction(function () use ($idPesanan, $statusMidtrans, $metodeMidtrans) {
            $pesanan = DB::table('pesanan')->where('id', $idPesanan)->first();
            if (!$pesanan || $pesanan->status_bayar === 'Lunas') {
                return;
            }

            $sudahGagal = ($pesanan->status_bayar === 'Gagal');

            DB::table('pesanan')
                ->where('id', $idPesanan)
                ->update([
                    'status_bayar' => 'Gagal',
                    'updated_at'   => now(),
                ]);

            $mpembayaran = new Mpembayaran();
            $mpembayaran->perbaruiStatusVerifikasi($idPesanan, 'Ditolak', $metodeMidtrans);

            if (!$sudahGagal) {
                $detailStatus = $statusMidtrans ? strtoupper(trim($statusMidtrans)) : 'GAGAL';
                $infoChannel  = $metodeMidtrans ? " ({$metodeMidtrans})" : '';
                DB::table('riwayat_status_pesanan')->insert([
                    'id_pesanan' => $idPesanan,
                    'status'     => $pesanan->status_pengerjaan,
                    'keterangan' => "Pembayaran Midtrans gagal/dibatalkan ({$detailStatus}){$infoChannel}. Klien dapat mencoba pembayaran kembali.",
                    'created_at' => now(),
                ]);
            }
        });
    }
}
