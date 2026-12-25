<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

class MadminKomplain extends Model
{
    use HasFactory;

    protected $table = 'komplain';
    protected $fillable = [
        'no_tiket',
        'id_pesanan',
        'id_klien',
        'id_desainer',
        'kategori_komplain',
        'deskripsi',
        'bukti_lampiran',
        'status_komplain',
        'tanggapan_admin',
        'tindakan_admin',
        'nominal_refund',
        'metode_refund',
        'id_desainer_pengganti',
        'id_admin',
        'waktu_ditanggapi',
    ];

    public function pesanan()
    {
        return $this->belongsTo(Mpesanan::class, 'id_pesanan');
    }

    public function klien()
    {
        return $this->belongsTo(User::class, 'id_klien');
    }

    public function desainer()
    {
        return $this->belongsTo(User::class, 'id_desainer');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'id_admin');
    }
    public const STATUS_DITERIMA = 'Diterima';
    public const STATUS_DIPROSES = 'Diproses';
    public const STATUS_SELESAI  = 'Selesai';
    public const STATUS_DITOLAK  = 'Ditolak';

    private function tabelTersedia(string $namaTabel): bool
    {
        try {
            return Schema::hasTable($namaTabel);
        } catch (\Throwable $e) {
            return false;
        }
    }

    private function deteksiTipeBukti(?string $path): string
    {
        if (!$path) {
            return 'none';
        }
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
            return 'image';
        }
        if ($ext === 'pdf') {
            return 'pdf';
        }
        return 'file';
    }

    public function ambilRingkasanStatus(): array
    {
        $ringkasan = [
            'Semua'    => 0,
            'Diterima' => 0,
            'Diproses' => 0,
            'Selesai'  => 0,
            'Ditolak'  => 0,
        ];

        if (!$this->tabelTersedia('komplain')) {
            return $ringkasan;
        }

        try {
            $baris = DB::table('komplain')
                ->select('status_komplain', DB::raw('COUNT(*) as total'))
                ->groupBy('status_komplain')
                ->get();

            foreach ($baris as $b) {
                $st = (string) ($b->status_komplain ?? self::STATUS_DITERIMA);
                $jml = (int) $b->total;
                $ringkasan['Semua'] += $jml;
                if (array_key_exists($st, $ringkasan)) {
                    $ringkasan[$st] = $jml;
                }
            }
        } catch (\Throwable $e) {
        }

        return $ringkasan;
    }

    public function terapkanFilter(
        \Illuminate\Database\Query\Builder $query,
        ?string $cari = null,
        ?string $status = null,
        ?string $kategori = null
    ): \Illuminate\Database\Query\Builder {
        $statFilter = trim((string) $status);
        $katFilter  = trim((string) $kategori);
        $kataCari   = trim((string) $cari);

        return $query
            ->when($statFilter !== '' && strtolower($statFilter) !== 'semua', function ($q) use ($statFilter) {
                $q->where('komplain.status_komplain', $statFilter);
            })
            ->when($katFilter !== '', function ($q) use ($katFilter) {
                $q->where('komplain.kategori_komplain', $katFilter);
            })
            ->when($kataCari !== '', function ($q) use ($kataCari) {
                $q->where(function ($sub) use ($kataCari) {
                    $sub->where('komplain.no_tiket', 'like', '%' . $kataCari . '%')
                        ->orWhere('pesanan.no_pesanan', 'like', '%' . $kataCari . '%')
                        ->orWhere('klien.name', 'like', '%' . $kataCari . '%')
                        ->orWhere('desainer.name', 'like', '%' . $kataCari . '%')
                        ->orWhere('komplain.deskripsi', 'like', '%' . $kataCari . '%');
                });
            });
    }

    public function ambilDaftarKomplain(?string $cari = null, ?string $status = null, ?string $kategori = null): array
    {
        if (!$this->tabelTersedia('komplain')) {
            return [];
        }

        try {
            $statFilter = $status !== null ? trim($status) : '';
            $katFilter  = $kategori !== null ? trim($kategori) : '';
            $kataCari   = $cari !== null ? trim($cari) : '';

            $query = DB::table('komplain')
                ->leftJoin('pesanan', 'komplain.id_pesanan', '=', 'pesanan.id')
                ->leftJoin('katalog_layanan', 'pesanan.id_layanan', '=', 'katalog_layanan.id')
                ->leftJoin('users as klien', 'komplain.id_klien', '=', 'klien.id')
                ->leftJoin('users as desainer', 'komplain.id_desainer', '=', 'desainer.id')
                ->select(
                    'komplain.id',
                    'komplain.no_tiket',
                    'komplain.id_pesanan',
                    'komplain.kategori_komplain',
                    'komplain.deskripsi',
                    'komplain.bukti_lampiran',
                    'komplain.status_komplain',
                    'komplain.tanggapan_admin',
                    'komplain.tindakan_admin',
                    'komplain.created_at',
                    'pesanan.no_pesanan',
                    'pesanan.nama_proyek',
                    'pesanan.paket_layanan',
                    'pesanan.total_harga',
                    'pesanan.status_pengerjaan',
                    'katalog_layanan.nama_layanan',
                    'katalog_layanan.kategori as kategori_layanan',
                    'klien.name as nama_klien',
                    'desainer.name as nama_desainer'
                )
                ->when($statFilter !== '' && strtolower($statFilter) !== 'semua', function ($q) use ($statFilter) {
                    $q->where('komplain.status_komplain', $statFilter);
                })
                ->when($katFilter !== '', function ($q) use ($katFilter) {
                    $q->where('komplain.kategori_komplain', $katFilter);
                })
                ->when($kataCari !== '', function ($q) use ($kataCari) {
                    $q->where(function ($sub) use ($kataCari) {
                        $sub->where('komplain.no_tiket', 'like', '%' . $kataCari . '%')
                            ->orWhere('pesanan.no_pesanan', 'like', '%' . $kataCari . '%')
                            ->orWhere('klien.name', 'like', '%' . $kataCari . '%')
                            ->orWhere('desainer.name', 'like', '%' . $kataCari . '%')
                            ->orWhere('komplain.deskripsi', 'like', '%' . $kataCari . '%');
                    });
                });

            return $query->orderBy('komplain.created_at', 'desc')
                ->orderBy('komplain.id', 'desc')
                ->get()
                ->map(function ($row) {
                    return [
                        'id'                => (int) $row->id,
                        'no_tiket'          => $row->no_tiket,
                        'id_pesanan'        => (int) $row->id_pesanan,
                        'no_pesanan'        => $row->no_pesanan ?: '-',
                        'nama_proyek'       => $row->nama_proyek ?: '-',
                        'layanan'           => $row->nama_layanan ?: ($row->paket_layanan ?: '-'),
                        'kategori_layanan'  => $row->kategori_layanan ?: '-',
                        'klien'             => $row->nama_klien ?: 'Klien Viz3D',
                        'desainer'          => $row->nama_desainer ?: 'Belum Ditugaskan',
                        'kategori_komplain' => $row->kategori_komplain ?: 'Ketidaksesuaian Hasil',
                        'deskripsi'         => $row->deskripsi,
                        'status_komplain'   => $row->status_komplain ?: self::STATUS_DITERIMA,
                        'tindakan_admin'    => $row->tindakan_admin,
                        'total_harga'       => (int) ($row->total_harga ?? 0),
                        'tanggal'           => formatWaktuIndo($row->created_at),
                    ];
                })->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function ambilDesainerAktif(): array
    {
        if (!$this->tabelTersedia('users')) {
            return [];
        }

        try {
            $bebanMap = [];
            if ($this->tabelTersedia('pesanan')) {
                $bebanMap = DB::table('pesanan')
                    ->select('id_desainer', DB::raw('COUNT(*) as jumlah'))
                    ->whereNotNull('id_desainer')
                    ->whereIn('status_pengerjaan', ['Antrean', 'Dikerjakan', 'Revisi'])
                    ->groupBy('id_desainer')
                    ->pluck('jumlah', 'id_desainer')
                    ->all();
            }

            return DB::table('users')
                ->select('id', 'name', 'spesialisasi', 'status_ketersediaan')
                ->where('level', 'desainer')
                ->where('status_akun', 'Aktif')
                ->orderBy('name', 'asc')
                ->get()
                ->map(function ($row) use ($bebanMap) {
                    $beban = (int) ($bebanMap[$row->id] ?? 0);
                    return [
                        'id'           => (int) $row->id,
                        'nama'         => $row->name,
                        'spesialisasi' => $row->spesialisasi ?: 'Desain Grafis & 3D',
                        'status'       => $row->status_ketersediaan ?: 'Tersedia',
                        'beban'        => $beban,
                    ];
                })->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function ambilDetailKomplain(int $id): ?array
    {
        if (!$this->tabelTersedia('komplain')) {
            return null;
        }

        $row = DB::table('komplain')
            ->leftJoin('pesanan', 'komplain.id_pesanan', '=', 'pesanan.id')
            ->leftJoin('katalog_layanan', 'pesanan.id_layanan', '=', 'katalog_layanan.id')
            ->leftJoin('users as klien', 'komplain.id_klien', '=', 'klien.id')
            ->leftJoin('users as desainer', 'komplain.id_desainer', '=', 'desainer.id')
            ->leftJoin('users as pengganti', 'komplain.id_desainer_pengganti', '=', 'pengganti.id')
            ->select(
                'komplain.*',
                'pesanan.no_pesanan',
                'pesanan.nama_proyek',
                'pesanan.paket_layanan',
                'pesanan.total_harga',
                'pesanan.status_bayar',
                'pesanan.status_pengerjaan',
                'pesanan.id_desainer as id_desainer_pesanan',
                'katalog_layanan.nama_layanan',
                'klien.name as nama_klien',
                'klien.email as email_klien',
                'desainer.name as nama_desainer',
                'pengganti.name as nama_desainer_pengganti'
            )
            ->where('komplain.id', $id)
            ->first();

        if (!$row) {
            return null;
        }

        $adaBukti = !empty($row->bukti_lampiran) && File::exists(public_path($row->bukti_lampiran));

        $riwayat = [];
        if ($this->tabelTersedia('riwayat_status_pesanan') && !empty($row->id_pesanan)) {
            $riwayat = DB::table('riwayat_status_pesanan')
                ->where('id_pesanan', (int) $row->id_pesanan)
                ->orderBy('created_at', 'desc')
                ->limit(8)
                ->get()
                ->map(fn ($r) => [
                    'status'     => $r->status,
                    'keterangan' => $r->keterangan,
                    'waktu'      => formatWaktuIndo($r->created_at),
                ])->all();
        }

        return [
            'id'                      => (int) $row->id,
            'no_tiket'                => $row->no_tiket,
            'id_pesanan'              => (int) $row->id_pesanan,
            'no_pesanan'              => $row->no_pesanan ?: '-',
            'nama_proyek'             => $row->nama_proyek ?: '-',
            'layanan'                 => $row->nama_layanan ?: ($row->paket_layanan ?: '-'),
            'total_harga'             => (int) ($row->total_harga ?? 0),
            'total_harga_fmt'         => 'Rp ' . number_format((int) ($row->total_harga ?? 0), 0, ',', '.'),
            'status_pengerjaan'       => $row->status_pengerjaan ?: '-',
            'klien'                   => $row->nama_klien ?: 'Klien Viz3D',
            'email_klien'             => $row->email_klien ?: '-',
            'id_desainer'             => $row->id_desainer_pesanan ? (int) $row->id_desainer_pesanan : null,
            'desainer'                => $row->nama_desainer ?: 'Belum Ditugaskan',
            'desainer_pengganti'      => $row->nama_desainer_pengganti ?: null,
            'kategori_komplain'       => $row->kategori_komplain ?: 'Ketidaksesuaian Hasil',
            'deskripsi'               => $row->deskripsi,
            'status_komplain'         => $row->status_komplain ?: self::STATUS_DITERIMA,
            'tanggapan_admin'         => $row->tanggapan_admin ?: '',
            'tindakan_admin'          => $row->tindakan_admin ?: null,
            'nominal_refund'          => $row->nominal_refund ? (int) $row->nominal_refund : null,
            'nominal_refund_fmt'      => $row->nominal_refund ? 'Rp ' . number_format((int) $row->nominal_refund, 0, ',', '.') : null,
            'metode_refund'           => $row->metode_refund ?: null,
            'ada_bukti'               => $adaBukti,
            'bukti_nama'              => $adaBukti ? basename($row->bukti_lampiran) : null,
            'bukti_url'               => $adaBukti ? asset($row->bukti_lampiran) : null,
            'bukti_tipe'              => $adaBukti ? $this->deteksiTipeBukti($row->bukti_lampiran) : 'none',
            'bukti_unduh_url'         => $adaBukti ? route('admin.komplain.bukti', (int) $row->id) : null,
            'tanggal'                 => formatWaktuIndo($row->created_at),
            'waktu_ditanggapi'        => !empty($row->waktu_ditanggapi ?? null) ? formatWaktuIndo($row->waktu_ditanggapi) : null,
            'riwayat'                 => $riwayat,
        ];
    }

    public function cariById(int $id): ?object
    {
        if (!$this->tabelTersedia('komplain')) {
            return null;
        }

        return DB::table('komplain')->where('id', $id)->first();
    }

    public function simpanTanggapanStatus(int $id, int $idAdmin, string $statusBaru, ?string $tanggapan = null): ?object
    {
        $komplain = $this->cariById($id);
        if (!$komplain) {
            return null;
        }

        $sekarang = now();
        $tanggapanBersih = trim((string) $tanggapan);

        DB::transaction(function () use ($komplain, $idAdmin, $statusBaru, $tanggapanBersih, $sekarang) {
            $update = [
                'status_komplain' => $statusBaru,
                'tanggapan_admin' => $tanggapanBersih !== '' ? $tanggapanBersih : $komplain->tanggapan_admin,
                'updated_at'      => $sekarang,
            ];

            if (Schema::hasColumn('komplain', 'id_admin')) {
                $update['id_admin'] = $idAdmin;
            }
            if (Schema::hasColumn('komplain', 'waktu_ditanggapi')) {
                $update['waktu_ditanggapi'] = $sekarang;
            }

            DB::table('komplain')->where('id', (int) $komplain->id)->update($update);

            if ($this->tabelTersedia('riwayat_status_pesanan')) {
                $pesanan = DB::table('pesanan')->select('status_pengerjaan')->where('id', (int) $komplain->id_pesanan)->first();
                $statusPsn = $pesanan->status_pengerjaan ?? 'Dikerjakan';
                $catatan = "Admin memperbarui status komplain {$komplain->no_tiket} menjadi {$statusBaru}."
                    . ($tanggapanBersih !== '' ? " Catatan: {$tanggapanBersih}" : '');

                DB::table('riwayat_status_pesanan')->insert([
                    'id_pesanan' => (int) $komplain->id_pesanan,
                    'status'     => $statusPsn,
                    'keterangan' => $catatan,
                    'created_at' => $sekarang,
                ]);
            }
        });

        return $this->cariById($id);
    }

    public function prosesRefund(int $id, int $idAdmin, int $nominal, string $metode, ?string $catatan = null): ?object
    {
        $komplain = $this->cariById($id);
        if (!$komplain) {
            return null;
        }

        $sekarang = now();
        $catatanBersih = trim((string) $catatan);
        $nominalFmt = 'Rp ' . number_format($nominal, 0, ',', '.');
        $tanggapanFinal = "Refund disetujui sebesar {$nominalFmt} melalui {$metode}."
            . ($catatanBersih !== '' ? " Catatan: {$catatanBersih}" : '');

        DB::transaction(function () use ($komplain, $idAdmin, $nominal, $metode, $tanggapanFinal, $sekarang) {
            $update = [
                'status_komplain' => self::STATUS_SELESAI,
                'tindakan_admin'  => 'Proses Refund',
                'nominal_refund'  => $nominal,
                'metode_refund'   => $metode,
                'tanggapan_admin' => $tanggapanFinal,
                'updated_at'      => $sekarang,
            ];

            if (Schema::hasColumn('komplain', 'id_admin')) {
                $update['id_admin'] = $idAdmin;
            }
            if (Schema::hasColumn('komplain', 'waktu_ditanggapi')) {
                $update['waktu_ditanggapi'] = $sekarang;
            }

            DB::table('komplain')->where('id', (int) $komplain->id)->update($update);

            if ($this->tabelTersedia('pesanan')) {
                DB::table('pesanan')
                    ->where('id', (int) $komplain->id_pesanan)
                    ->update([
                        'status_pengerjaan' => 'Batal',
                        'updated_at'        => $sekarang,
                    ]);
            }

            if ($this->tabelTersedia('riwayat_status_pesanan')) {
                DB::table('riwayat_status_pesanan')->insert([
                    'id_pesanan' => (int) $komplain->id_pesanan,
                    'status'     => 'Batal',
                    'keterangan' => "Penanganan komplain {$komplain->no_tiket}: {$tanggapanFinal}",
                    'created_at' => $sekarang,
                ]);
            }
        });

        return $this->cariById($id);
    }

    public function prosesReassign(int $id, int $idAdmin, int $idDesainerBaru, string $alasan): ?object
    {
        $komplain = $this->cariById($id);
        if (!$komplain) {
            return null;
        }

        $desainerBaru = DB::table('users')
            ->select('id', 'name')
            ->where('id', $idDesainerBaru)
            ->where('level', 'desainer')
            ->where('status_akun', 'Aktif')
            ->first();

        if (!$desainerBaru) {
            return null;
        }

        $sekarang = now();
        $alasanBersih = trim($alasan);
        $tanggapanFinal = "Proyek dialihkan (Re-assign) ke desainer {$desainerBaru->name}. Alasan: {$alasanBersih}";

        DB::transaction(function () use ($komplain, $idAdmin, $desainerBaru, $tanggapanFinal, $sekarang) {
            $update = [
                'status_komplain'       => self::STATUS_SELESAI,
                'tindakan_admin'        => 'Re-assign Desainer',
                'id_desainer_pengganti' => (int) $desainerBaru->id,
                'tanggapan_admin'       => $tanggapanFinal,
                'updated_at'            => $sekarang,
            ];

            if (Schema::hasColumn('komplain', 'id_admin')) {
                $update['id_admin'] = $idAdmin;
            }
            if (Schema::hasColumn('komplain', 'waktu_ditanggapi')) {
                $update['waktu_ditanggapi'] = $sekarang;
            }

            DB::table('komplain')->where('id', (int) $komplain->id)->update($update);

            if ($this->tabelTersedia('pesanan')) {
                DB::table('pesanan')
                    ->where('id', (int) $komplain->id_pesanan)
                    ->update([
                        'id_desainer'       => (int) $desainerBaru->id,
                        'status_pengerjaan' => 'Dikerjakan',
                        'updated_at'        => $sekarang,
                    ]);
            }

            if ($this->tabelTersedia('riwayat_status_pesanan')) {
                DB::table('riwayat_status_pesanan')->insert([
                    'id_pesanan' => (int) $komplain->id_pesanan,
                    'status'     => 'Dikerjakan',
                    'keterangan' => "Penanganan komplain {$komplain->no_tiket}: {$tanggapanFinal}",
                    'created_at' => $sekarang,
                ]);
            }
        });

        return $this->cariById($id);
    }
}
