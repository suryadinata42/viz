<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MadminPesanan extends Model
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

    public function labelStatusUi(string $statusDb): string
    {
        return match (trim($statusDb)) {
            'Antrean', 'Antrean/Baru', 'Menunggu' => 'Antrean/Baru',
            'Dikerjakan' => 'Dikerjakan',
            'Revisi'     => 'Revisi',
            'Selesai'    => 'Selesai',
            'Batal', 'Dibatalkan' => 'Batal',
            default      => $statusDb !== '' ? $statusDb : 'Antrean/Baru',
        };
    }

    public function labelStatusDb(string $statusInput): string
    {
        return match (trim($statusInput)) {
            'Antrean/Baru', 'Antrean', 'Menunggu' => 'Antrean',
            'Dikerjakan' => 'Dikerjakan',
            'Revisi'     => 'Revisi',
            'Selesai'    => 'Selesai',
            'Batal', 'Dibatalkan' => 'Batal',
            default      => 'Antrean',
        };
    }

    public function terapkanFilter(
        \Illuminate\Database\Query\Builder $query,
        ?string $dari = null,
        ?string $sampai = null,
        ?string $kategori = null,
        ?string $status = null,
        ?string $cari = null
    ): \Illuminate\Database\Query\Builder {
        $katFilter  = trim((string) $kategori);
        $statFilter = trim((string) $status);
        $kataCari   = trim((string) $cari);

        if ($dari && $sampai) {
            $query->whereBetween('pesanan.created_at', [
                $dari . ' 00:00:00',
                $sampai . ' 23:59:59',
            ]);
        } elseif ($dari) {
            $query->whereDate('pesanan.created_at', '>=', $dari);
        } elseif ($sampai) {
            $query->whereDate('pesanan.created_at', '<=', $sampai);
        }

        if ($katFilter !== '') {
            $query->where('katalog_layanan.kategori', $katFilter);
        }

        if ($statFilter !== '' && $statFilter !== 'Semua') {
            if ($statFilter === 'Melewati Deadline') {
                $query->whereDate('pesanan.deadline', '<', now()->toDateString())
                      ->whereNotIn('pesanan.status_pengerjaan', ['Selesai', 'Batal']);
            } else {
                $query->where('pesanan.status_pengerjaan', $this->labelStatusDb($statFilter));
            }
        }

        if ($kataCari !== '') {
            $pola = '%' . $kataCari . '%';
            $query->where(function ($sub) use ($pola) {
                $sub->where('pesanan.no_pesanan', 'like', $pola)
                    ->orWhere('pesanan.nama_proyek', 'like', $pola)
                    ->orWhere('klien.name', 'like', $pola)
                    ->orWhere('desainer.name', 'like', $pola)
                    ->orWhere('katalog_layanan.nama_layanan', 'like', $pola);
            });
        }

        return $query;
    }

    public function ambilSemua(
        ?string $cari = null,
        ?string $kategori = null,
        ?string $status = null,
        ?string $dari = null,
        ?string $sampai = null
    ): array {
        if (!$this->tabelTersedia('pesanan')) {
            return [];
        }

        try {
            $kataCari   = $cari !== null ? trim($cari) : '';
            $katFilter  = $kategori !== null ? trim($kategori) : '';
            $statFilter = $status !== null ? trim($status) : '';

            $query = DB::table('pesanan')
                ->leftJoin('users as klien', 'pesanan.id_klien', '=', 'klien.id')
                ->leftJoin('users as desainer', 'pesanan.id_desainer', '=', 'desainer.id')
                ->leftJoin('katalog_layanan', 'pesanan.id_layanan', '=', 'katalog_layanan.id')
                ->select(
                    'pesanan.*',
                    'klien.name as nama_klien',
                    'klien.email as email_klien',
                    'klien.no_whatsapp as wa_klien',
                    'desainer.name as nama_desainer',
                    'katalog_layanan.nama_layanan',
                    'katalog_layanan.kategori as kategori_layanan'
                )
                ->when($katFilter !== '', function ($q) use ($katFilter) {
                    $q->where('katalog_layanan.kategori', $katFilter);
                })
                ->when($statFilter !== '' && $statFilter !== 'Semua', function ($q) use ($statFilter) {
                    if ($statFilter === 'Melewati Deadline') {
                        $q->whereDate('pesanan.deadline', '<', now()->toDateString())
                          ->whereNotIn('pesanan.status_pengerjaan', ['Selesai', 'Batal']);
                    } else {
                        $q->where('pesanan.status_pengerjaan', $this->labelStatusDb($statFilter));
                    }
                })
                ->when($dari && $sampai, function ($q) use ($dari, $sampai) {
                    $q->whereDate('pesanan.created_at', '>=', $dari)
                      ->whereDate('pesanan.created_at', '<=', $sampai);
                })
                ->when($dari && !$sampai, function ($q) use ($dari) {
                    $q->whereDate('pesanan.created_at', '>=', $dari);
                })
                ->when(!$dari && $sampai, function ($q) use ($sampai) {
                    $q->whereDate('pesanan.created_at', '<=', $sampai);
                })
                ->when($kataCari !== '', function ($q) use ($kataCari) {
                    $pola = '%' . $kataCari . '%';
                    $q->where(function ($sub) use ($pola) {
                        $sub->where('pesanan.no_pesanan', 'like', $pola)
                            ->orWhere('pesanan.nama_proyek', 'like', $pola)
                            ->orWhere('klien.name', 'like', $pola)
                            ->orWhere('desainer.name', 'like', $pola)
                            ->orWhere('katalog_layanan.nama_layanan', 'like', $pola);
                    });
                })
                ->orderBy('pesanan.created_at', 'desc')
                ->orderBy('pesanan.id', 'desc');

            $rows = $query->get();
            if ($rows->isEmpty()) {
                return [];
            }

            $ids = $rows->pluck('id')->all();

            $pembayaranMap = [];
            if ($this->tabelTersedia('pembayaran')) {
                $bayarRows = DB::table('pembayaran')
                    ->whereIn('id_pesanan', $ids)
                    ->orderBy('id', 'desc')
                    ->get();

                foreach ($bayarRows as $b) {
                    if (!isset($pembayaranMap[$b->id_pesanan])) {
                        $pembayaranMap[$b->id_pesanan] = $b;
                    }
                }
            }

            $riwayatMap = [];
            if ($this->tabelTersedia('riwayat_status_pesanan')) {
                $riwayatRows = DB::table('riwayat_status_pesanan')
                    ->whereIn('id_pesanan', $ids)
                    ->orderBy('created_at', 'desc')
                    ->orderBy('id', 'desc')
                    ->get();

                foreach ($riwayatRows as $r) {
                    $riwayatMap[$r->id_pesanan][] = [
                        'waktu'  => formatWaktuIndo($r->created_at),
                        'status' => $this->labelStatusUi((string) $r->status),
                        'ket'    => (string) ($r->keterangan ?? '-'),
                    ];
                }
            }

            $hariIni = now()->startOfDay();

            return $rows->map(function ($row) use ($pembayaranMap, $riwayatMap, $hariIni) {
                $bayar = $pembayaranMap[$row->id] ?? null;
                $statusUi = $this->labelStatusUi((string) $row->status_pengerjaan);
                $lewat = false;

                if (!empty($row->deadline) && !in_array($statusUi, ['Selesai', 'Batal'], true)) {
                    try {
                        $lewat = Carbon::parse($row->deadline)->endOfDay()->lt($hariIni);
                    } catch (\Throwable $e) {
                        $lewat = false;
                    }
                }

                $namaFileRef = $row->file_referensi ? basename($row->file_referensi) : '';
                $infoBayar = $row->status_bayar;
                if ($bayar && !empty($bayar->metode_pembayaran)) {
                    $infoBayar .= ' (' . $bayar->metode_pembayaran . ')';
                }

                return [
                    'id'                => (int) $row->id,
                    'no_pesanan'        => $row->no_pesanan,
                    'klien'             => $row->nama_klien ?: 'Klien #' . $row->id_klien,
                    'email_klien'       => $row->email_klien ?: '-',
                    'wa_klien'          => $row->wa_klien ?: '-',
                    'layanan'           => $row->nama_layanan ?: $row->paket_layanan,
                    'kategori'          => $row->kategori_layanan ?: 'Desain Grafis',
                    'jenis_pekerjaan'   => $row->jenis_pekerjaan ?: '-',
                    'nama_proyek'       => $row->nama_proyek,
                    'harga'             => (int) $row->total_harga,
                    'status_bayar'      => $row->status_bayar,
                    'status_bayar_info' => $infoBayar,
                    'status_verifikasi' => $bayar->status_verifikasi ?? 'Pending',
                    'metode_bayar'      => $bayar->metode_pembayaran ?? '-',
                    'penyedia_bayar'    => $bayar->penyedia_pembayaran ?? '-',
                    'deadline_raw'      => $row->deadline,
                    'deadline'          => formatTanggalIndo($row->deadline),
                    'lewat'             => $lewat,
                    'status'            => $statusUi,
                    'id_desainer'       => $row->id_desainer ? (int) $row->id_desainer : null,
                    'desainer'          => $row->nama_desainer ?: '',
                    'deskripsi'         => $row->deskripsi ?: '-',
                    'format_hasil'      => $row->format_hasil ?: '-',
                    'referensi'         => $namaFileRef,
                    'referensi_path'    => $row->file_referensi ?: '',
                    'link_referensi'    => $row->link_referensi ?: '',
                    'catatan_admin'     => $row->catatan_admin ?? '',
                    'alasan_batal'      => $row->alasan_batal ?? '',
                    'riwayat'           => $riwayatMap[$row->id] ?? [],
                ];
            })->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function ambilDetail(int $id): ?array
    {
        if (!$this->tabelTersedia('pesanan')) {
            return null;
        }

        $semua = $this->ambilSemua();
        foreach ($semua as $item) {
            if ($item['id'] === $id) {
                return $item;
            }
        }

        return null;
    }

    private function hitungBebanAktifDesainer(): array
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
            $bebanMap = $this->hitungBebanAktifDesainer();

            $rows = DB::table('users')
                ->select('id', 'name', 'spesialisasi', 'status_ketersediaan', 'status_akun')
                ->where('level', 'desainer')
                ->where('status_akun', 'Aktif')
                ->orderBy('name', 'asc')
                ->get();

            return $rows->map(function ($row) use ($bebanMap) {
                $aktif = (int) ($bebanMap[$row->id] ?? 0);
                $sibuk = strtolower((string) $row->status_ketersediaan) !== 'tersedia';
                $penuh = $aktif >= self::MAKS_BEBAN_DESAINER;
                $spesList = array_values(array_filter(array_map(
                    'trim',
                    explode(',', (string) ($row->spesialisasi ?: 'Desain Grafis, 3D Modelling'))
                )));

                $statusLabel = $penuh ? 'Penuh' : ($sibuk ? 'Sibuk' : 'Tersedia');

                return [
                    'id'            => (int) $row->id,
                    'nama'          => $row->name,
                    'spesialisasi'  => $spesList,
                    'status'        => $statusLabel,
                    'pesanan_aktif' => $aktif,
                    'beban'         => $aktif . '/' . self::MAKS_BEBAN_DESAINER,
                ];
            })->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    private function sinkronBebanKelolaDesainer(?int $idDesainer): void
    {
        if (!$idDesainer || !$this->tabelTersedia('kelola_desainer') || !$this->tabelTersedia('pesanan')) {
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

    public function ubahStatusPengerjaan(int $idPesanan, string $statusInput, ?string $catatan = null): ?string
    {
        $pesanan = DB::table('pesanan')->where('id', $idPesanan)->first();
        if (!$pesanan) {
            return null;
        }

        $statusDb = $this->labelStatusDb($statusInput);
        $statusUi = $this->labelStatusUi($statusDb);
        $ket = trim((string) $catatan) !== ''
            ? trim((string) $catatan)
            : "Admin memperbarui status pengerjaan menjadi {$statusUi}.";

        DB::transaction(function () use ($idPesanan, $pesanan, $statusDb, $ket) {
            $update = [
                'status_pengerjaan' => $statusDb,
                'updated_at'        => now(),
            ];

            if (Schema::hasColumn('pesanan', 'catatan_admin')) {
                $update['catatan_admin'] = $ket;
            }

            DB::table('pesanan')->where('id', $idPesanan)->update($update);

            DB::table('riwayat_status_pesanan')->insert([
                'id_pesanan' => $idPesanan,
                'status'     => $statusDb,
                'keterangan' => $ket,
                'created_at' => now(),
            ]);

            $this->sinkronBebanKelolaDesainer($pesanan->id_desainer ? (int) $pesanan->id_desainer : null);
        });

        return $pesanan->no_pesanan;
    }

    public function tugaskanDesainer(int $idPesanan, int $idDesainer): ?array
    {
        $pesanan = DB::table('pesanan')->where('id', $idPesanan)->first();
        if (!$pesanan) {
            return null;
        }

        $desainerBaru = DB::table('users')
            ->select('id', 'name', 'status_akun')
            ->where('id', $idDesainer)
            ->where('level', 'desainer')
            ->where('status_akun', 'Aktif')
            ->first();

        if (!$desainerBaru) {
            return null;
        }

        $desainerLama = $pesanan->id_desainer
            ? DB::table('users')->where('id', $pesanan->id_desainer)->value('name')
            : null;

        $statusBaru = in_array($pesanan->status_pengerjaan, ['Antrean', 'Antrean/Baru'], true)
            ? 'Dikerjakan'
            : $pesanan->status_pengerjaan;

        $ket = $desainerLama
            ? "Admin mengalihkan penugasan dari {$desainerLama} ke {$desainerBaru->name}."
            : "Admin menugaskan pesanan antrean kepada {$desainerBaru->name}.";

        DB::transaction(function () use ($idPesanan, $pesanan, $desainerBaru, $statusBaru, $ket) {
            DB::table('pesanan')->where('id', $idPesanan)->update([
                'id_desainer'       => $desainerBaru->id,
                'mode_desainer'     => 'Penugasan Admin',
                'status_pengerjaan' => $statusBaru,
                'updated_at'        => now(),
            ]);

            DB::table('riwayat_status_pesanan')->insert([
                'id_pesanan' => $idPesanan,
                'status'     => $statusBaru,
                'keterangan' => $ket,
                'created_at' => now(),
            ]);

            $this->sinkronBebanKelolaDesainer($pesanan->id_desainer ? (int) $pesanan->id_desainer : null);
            $this->sinkronBebanKelolaDesainer((int) $desainerBaru->id);
        });

        return [
            'no_pesanan'    => $pesanan->no_pesanan,
            'nama_desainer' => $desainerBaru->name,
            'status'        => $this->labelStatusUi($statusBaru),
        ];
    }

    public function verifikasiPembayaran(int $idPesanan, string $aksi, ?string $catatan = null): ?array
    {
        $pesanan = DB::table('pesanan')->where('id', $idPesanan)->first();
        if (!$pesanan) {
            return null;
        }

        $konfirmasiLunas = ($aksi === 'lunas');
        $statusBayarBaru = $konfirmasiLunas ? 'Lunas' : 'Gagal';
        $statusVerifBaru = $konfirmasiLunas ? 'Terverifikasi' : 'Ditolak';

        $ketDefault = $konfirmasiLunas
            ? 'Admin mengonfirmasi pembayaran Lunas secara manual.'
            : 'Admin menolak verifikasi pembayaran pesanan.';
        $ket = trim((string) $catatan) !== '' ? trim((string) $catatan) : $ketDefault;

        DB::transaction(function () use ($idPesanan, $pesanan, $konfirmasiLunas, $statusBayarBaru, $statusVerifBaru, $ket) {
            $updatePesanan = [
                'status_bayar' => $statusBayarBaru,
                'updated_at'   => now(),
            ];
            if (Schema::hasColumn('pesanan', 'catatan_admin')) {
                $updatePesanan['catatan_admin'] = $ket;
            }
            DB::table('pesanan')->where('id', $idPesanan)->update($updatePesanan);

            if ($this->tabelTersedia('pembayaran')) {
                $updateBayar = [
                    'status_verifikasi' => $statusVerifBaru,
                    'updated_at'        => now(),
                ];
                if ($konfirmasiLunas) {
                    $updateBayar['waktu_bayar'] = now();
                }
                DB::table('pembayaran')
                    ->where('id_pesanan', $idPesanan)
                    ->update($updateBayar);
            }

            DB::table('riwayat_status_pesanan')->insert([
                'id_pesanan' => $idPesanan,
                'status'     => $pesanan->status_pengerjaan,
                'keterangan' => $ket,
                'created_at' => now(),
            ]);
        });

        return [
            'no_pesanan'   => $pesanan->no_pesanan,
            'status_bayar' => $statusBayarBaru,
        ];
    }

    public function batalkanPesanan(int $idPesanan, string $alasan, bool $refund = false): ?array
    {
        $pesanan = DB::table('pesanan')->where('id', $idPesanan)->first();
        if (!$pesanan) {
            return null;
        }

        $alasanBersih = trim($alasan);
        $statusBayarBaru = ($refund || $pesanan->status_bayar === 'Lunas') ? 'Refund' : 'Dibatalkan';
        $labelAksi = $statusBayarBaru === 'Refund' ? 'Pesanan dibatalkan & diproses Refund' : 'Pesanan dibatalkan';
        $ket = "{$labelAksi} oleh Admin. Alasan: {$alasanBersih}";

        DB::transaction(function () use ($idPesanan, $pesanan, $statusBayarBaru, $alasanBersih, $ket) {
            $update = [
                'status_pengerjaan' => 'Batal',
                'status_bayar'      => $statusBayarBaru,
                'updated_at'        => now(),
            ];

            if (Schema::hasColumn('pesanan', 'alasan_batal')) {
                $update['alasan_batal'] = $alasanBersih;
            }
            if (Schema::hasColumn('pesanan', 'catatan_admin')) {
                $update['catatan_admin'] = $ket;
            }

            DB::table('pesanan')->where('id', $idPesanan)->update($update);

            if ($this->tabelTersedia('pembayaran')) {
                DB::table('pembayaran')
                    ->where('id_pesanan', $idPesanan)
                    ->update([
                        'status_verifikasi' => $statusBayarBaru,
                        'updated_at'        => now(),
                    ]);
            }

            DB::table('riwayat_status_pesanan')->insert([
                'id_pesanan' => $idPesanan,
                'status'     => 'Batal',
                'keterangan' => $ket,
                'created_at' => now(),
            ]);

            $this->sinkronBebanKelolaDesainer($pesanan->id_desainer ? (int) $pesanan->id_desainer : null);
        });

        return [
            'no_pesanan'   => $pesanan->no_pesanan,
            'status_bayar' => $statusBayarBaru,
        ];
    }
}
