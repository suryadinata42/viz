<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MpemilikLaporan extends Model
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
    private function tabelTersedia(string $namaTabel): bool
    {
        try {
            return Schema::hasTable($namaTabel);
        } catch (\Throwable $e) {
            return false;
        }
    }

    public function rentangPeriode(string $periode): array
    {
        $sekarang = Carbon::now();

        return match ($periode) {
            '7_hari' => [
                'dari'  => $sekarang->copy()->subDays(6)->toDateString(),
                'sampai'=> $sekarang->toDateString(),
                'label' => '7 Hari Terakhir',
            ],
            '30_hari' => [
                'dari'  => $sekarang->copy()->subDays(29)->toDateString(),
                'sampai'=> $sekarang->toDateString(),
                'label' => '30 Hari Terakhir',
            ],
            'tahun_ini' => [
                'dari'  => $sekarang->copy()->startOfYear()->toDateString(),
                'sampai'=> $sekarang->toDateString(),
                'label' => 'Tahun ' . $sekarang->year,
            ],
            'semua' => [
                'dari'  => null,
                'sampai'=> null,
                'label' => 'Semua Periode',
            ],
            default => [
                'dari'  => $sekarang->copy()->startOfMonth()->toDateString(),
                'sampai'=> $sekarang->toDateString(),
                'label' => 'Bulan Ini',
            ],
        };
    }

    private function ambilPetaKomisiDesainer(): array
    {
        $peta = [];

        if ($this->tabelTersedia('users') && Schema::hasColumn('users', 'komisi_persen')) {
            $rows = DB::table('users')
                ->select('id', 'tipe_desainer', 'komisi_persen')
                ->where('level', 'desainer')
                ->get();

            foreach ($rows as $r) {
                $persen = (int) ($r->komisi_persen ?? 0);
                if ($persen > 0) {
                    $peta[(int) $r->id] = $persen;
                }
            }
        }

        if ($this->tabelTersedia('kelola_desainer')) {
            $rowsKd = DB::table('kelola_desainer')
                ->select('id_user', 'komisi_persen')
                ->whereNotNull('id_user')
                ->get();

            foreach ($rowsKd as $kd) {
                $uid = (int) $kd->id_user;
                $persen = (int) ($kd->komisi_persen ?? 0);
                if (!isset($peta[$uid]) && $persen > 0) {
                    $peta[$uid] = $persen;
                }
            }
        }

        return $peta;
    }

    private function hitungTotalRefund(?string $dari, ?string $sampai): int
    {
        if (!$this->tabelTersedia('komplain') || !Schema::hasColumn('komplain', 'nominal_refund')) {
            return 0;
        }

        $q = DB::table('komplain')
            ->where('tindakan_admin', 'Proses Refund')
            ->whereNotNull('nominal_refund');

        if ($dari) {
            $q->whereDate('updated_at', '>=', $dari);
        }
        if ($sampai) {
            $q->whereDate('updated_at', '<=', $sampai);
        }

        return (int) ($q->sum('nominal_refund') ?? 0);
    }

    public function ambilDashboard(string $periode = 'bulan_ini'): array
    {
        $rentang = $this->rentangPeriode($periode);
        $dari    = $rentang['dari'];
        $sampai  = $rentang['sampai'];

        $totalPesanan     = 0;
        $omzetSelesai     = 0;
        $komisiDesainer   = 0;
        $pengembalianDana = $this->hitungTotalRefund($dari, $sampai);
        $biayaOperasional = 0;
        $proyekAktif      = 0;
        $komplainAktif    = 0;
        $grafik           = ['labels' => [], 'pesanan' => [], 'pendapatan' => []];
        $proyekTerbaru    = [];

        if ($this->tabelTersedia('pesanan')) {
            $qBase = DB::table('pesanan');
            if ($dari) {
                $qBase->whereDate('created_at', '>=', $dari);
            }
            if ($sampai) {
                $qBase->whereDate('created_at', '<=', $sampai);
            }

            $totalPesanan = (int) (clone $qBase)->count();
            $proyekAktif  = (int) (clone $qBase)
                ->whereIn('status_pengerjaan', ['Antrean', 'Dikerjakan', 'Revisi'])
                ->count();

            $petaKomisi = $this->ambilPetaKomisiDesainer();
            $pesananSelesai = (clone $qBase)
                ->select('id', 'id_desainer', 'total_harga', 'created_at')
                ->where('status_pengerjaan', 'Selesai')
                ->where('status_bayar', 'Lunas')
                ->get();

            foreach ($pesananSelesai as $ps) {
                $harga = (int) ($ps->total_harga ?? 0);
                $omzetSelesai += $harga;
                $persen = $ps->id_desainer ? ($petaKomisi[(int) $ps->id_desainer] ?? 0) : 0;
                $komisiDesainer += (int) round($harga * ($persen / 100));
            }

            $modeBulanan = in_array($periode, ['tahun_ini', 'semua'], true);
            $semuaPeriode = (clone $qBase)
                ->select('created_at', 'total_harga', 'status_pengerjaan', 'status_bayar')
                ->orderBy('created_at', 'asc')
                ->get();

            $bucket = [];
            foreach ($semuaPeriode as $row) {
                $c = Carbon::parse($row->created_at);
                $kunci = $modeBulanan ? $c->format('Y-m') : $c->format('Y-m-d');
                $label = $modeBulanan ? $c->translatedFormat('M Y') : $c->format('d/m');

                if (!isset($bucket[$kunci])) {
                    $bucket[$kunci] = ['label' => $label, 'pesanan' => 0, 'pendapatan' => 0];
                }
                $bucket[$kunci]['pesanan']++;
                if ($row->status_pengerjaan === 'Selesai' && $row->status_bayar === 'Lunas') {
                    $bucket[$kunci]['pendapatan'] += (int) ($row->total_harga ?? 0);
                }
            }

            ksort($bucket);
            foreach ($bucket as $item) {
                $grafik['labels'][]     = $item['label'];
                $grafik['pesanan'][]    = $item['pesanan'];
                $grafik['pendapatan'][] = $item['pendapatan'];
            }

            $qTerbaru = DB::table('pesanan')
                ->leftJoin('katalog_layanan', 'pesanan.id_layanan', '=', 'katalog_layanan.id')
                ->leftJoin('users as klien', 'pesanan.id_klien', '=', 'klien.id')
                ->leftJoin('users as desainer', 'pesanan.id_desainer', '=', 'desainer.id')
                ->select(
                    'pesanan.no_pesanan',
                    'pesanan.paket_layanan',
                    'pesanan.nama_proyek',
                    'pesanan.status_pengerjaan',
                    'pesanan.deadline',
                    'katalog_layanan.nama_layanan',
                    'klien.name as nama_klien',
                    'desainer.name as nama_desainer'
                );

            if ($dari) {
                $qTerbaru->whereDate('pesanan.created_at', '>=', $dari);
            }
            if ($sampai) {
                $qTerbaru->whereDate('pesanan.created_at', '<=', $sampai);
            }

            $proyekTerbaru = $qTerbaru
                ->orderBy('pesanan.created_at', 'desc')
                ->limit(8)
                ->get()
                ->map(fn ($r) => [
                    'no_pesanan' => $r->no_pesanan,
                    'layanan'    => $r->nama_layanan ?: $r->paket_layanan,
                    'klien'      => $r->nama_klien ?: 'Klien Viz3D',
                    'desainer'   => $r->nama_desainer ?: 'Belum Ditugaskan',
                    'status'     => $r->status_pengerjaan ?: 'Antrean',
                ])->all();
        }

        if ($this->tabelTersedia('komplain')) {
            $qKomp = DB::table('komplain')
                ->whereIn('status_komplain', ['Diterima', 'Diproses']);
            if ($dari) {
                $qKomp->whereDate('created_at', '>=', $dari);
            }
            if ($sampai) {
                $qKomp->whereDate('created_at', '<=', $sampai);
            }
            $komplainAktif = (int) $qKomp->count();
        }

        $omzetKotor       = max(0, $omzetSelesai - $pengembalianDana);
        $keuntunganBersih = max(0, $omzetSelesai - $komisiDesainer - $pengembalianDana - $biayaOperasional);

        return [
            'periode'           => $periode,
            'label_periode'     => $rentang['label'],
            'total_pesanan'     => $totalPesanan,
            'omzet_kotor'       => $omzetKotor,
            'keuntungan_bersih' => $keuntunganBersih,
            'proyek_aktif'      => $proyekAktif,
            'komplain_aktif'    => $komplainAktif,
            'grafik'            => $grafik,
            'proyek_terbaru'    => $proyekTerbaru,
        ];
    }

    public function ambilLaporanPemesanan(?string $dari = null, ?string $sampai = null, ?string $cari = null): array
    {
        $pesananHariIni  = 0;
        $pesananBulanIni = 0;
        $kartu = ['semua' => 0, 'selesai' => 0, 'berjalan' => 0, 'batal' => 0];
        $rincian = [];

        if ($this->tabelTersedia('pesanan')) {
            $hariIni = Carbon::today()->toDateString();
            $awalBulan = Carbon::now()->startOfMonth()->toDateString();

            $pesananHariIni  = (int) DB::table('pesanan')->whereDate('created_at', $hariIni)->count();
            $pesananBulanIni = (int) DB::table('pesanan')->whereDate('created_at', '>=', $awalBulan)->count();

            $qBase = DB::table('pesanan');
            if ($dari) {
                $qBase->whereDate('created_at', '>=', $dari);
            }
            if ($sampai) {
                $qBase->whereDate('created_at', '<=', $sampai);
            }

            $kartu['semua']    = (int) (clone $qBase)->count();
            $kartu['selesai']  = (int) (clone $qBase)->where('status_pengerjaan', 'Selesai')->count();
            $kartu['berjalan'] = (int) (clone $qBase)->whereIn('status_pengerjaan', ['Antrean', 'Dikerjakan', 'Revisi'])->count();
            $kartu['batal']    = (int) (clone $qBase)->where('status_pengerjaan', 'Batal')->count();

            $kataCari = $cari !== null ? trim($cari) : '';
            $qKat = DB::table('pesanan')
                ->leftJoin('katalog_layanan', 'pesanan.id_layanan', '=', 'katalog_layanan.id')
                ->select(
                    'katalog_layanan.nama_layanan',
                    'katalog_layanan.kategori',
                    'pesanan.paket_layanan'
                )
                ->when($dari && $sampai, function ($q) use ($dari, $sampai) {
                    $q->whereDate('pesanan.created_at', '>=', $dari)
                      ->whereDate('pesanan.created_at', '<=', $sampai);
                })
                ->when($dari && !$sampai, fn ($q) => $q->whereDate('pesanan.created_at', '>=', $dari))
                ->when(!$dari && $sampai, fn ($q) => $q->whereDate('pesanan.created_at', '<=', $sampai))
                ->when($kataCari !== '', function ($q) use ($kataCari) {
                    $q->where(function ($sub) use ($kataCari) {
                        $sub->where('katalog_layanan.nama_layanan', 'like', '%' . $kataCari . '%')
                            ->orWhere('katalog_layanan.kategori', 'like', '%' . $kataCari . '%')
                            ->orWhere('pesanan.paket_layanan', 'like', '%' . $kataCari . '%');
                    });
                });

            $grup = [];
            foreach ($qKat->get() as $row) {
                $nama = trim((string) ($row->nama_layanan ?: ($row->paket_layanan ?: '-')));
                $kat  = trim((string) ($row->kategori ?: '-'));
                $key  = $nama . '||' . $kat;
                if (!isset($grup[$key])) {
                    $grup[$key] = [
                        'nama_layanan'     => $nama,
                        'kategori_layanan' => $kat,
                        'jumlah'           => 0,
                    ];
                }
                $grup[$key]['jumlah']++;
            }

            usort($grup, fn ($a, $b) => $b['jumlah'] <=> $a['jumlah']);

            $pembagi = $kartu['semua'] > 0 ? $kartu['semua'] : 1;
            $rincian = array_map(fn ($r) => [
                'nama_layanan'     => $r['nama_layanan'],
                'kategori_layanan' => $r['kategori_layanan'],
                'jumlah'           => $r['jumlah'],
                'persentase'       => round(($r['jumlah'] / $pembagi) * 100, 1),
            ], $grup);
        }

        return [
            'pesanan_hari_ini'  => $pesananHariIni,
            'pesanan_bulan_ini' => $pesananBulanIni,
            'kartu'             => $kartu,
            'rincian'           => $rincian,
        ];
    }

    public function ambilLaporanKeuangan(?string $dari = null, ?string $sampai = null, ?string $cari = null): array
    {
        $totalOmzetKotor  = 0;
        $komisiDesainer   = 0;
        $pengembalianDana = $this->hitungTotalRefund($dari, $sampai);
        $biayaOperasional = 0;
        $transaksi        = [];

        if ($this->tabelTersedia('pesanan')) {
            $petaKomisi = $this->ambilPetaKomisiDesainer();

            $qAll = DB::table('pesanan')
                ->leftJoin('users as desainer', 'pesanan.id_desainer', '=', 'desainer.id')
                ->leftJoin('katalog_layanan', 'pesanan.id_layanan', '=', 'katalog_layanan.id')
                ->select(
                    'pesanan.id',
                    'pesanan.no_pesanan',
                    'pesanan.id_desainer',
                    'pesanan.total_harga',
                    'pesanan.created_at',
                    'desainer.name as nama_desainer',
                    'katalog_layanan.nama_layanan'
                )
                ->where('pesanan.status_pengerjaan', 'Selesai')
                ->where('pesanan.status_bayar', 'Lunas')
                ->when($dari && $sampai, function ($q) use ($dari, $sampai) {
                    $q->whereDate('pesanan.created_at', '>=', $dari)
                      ->whereDate('pesanan.created_at', '<=', $sampai);
                })
                ->when($dari && !$sampai, fn ($q) => $q->whereDate('pesanan.created_at', '>=', $dari))
                ->when(!$dari && $sampai, fn ($q) => $q->whereDate('pesanan.created_at', '<=', $sampai));

            $semuaSelesai = (clone $qAll)->orderBy('pesanan.created_at', 'desc')->get();
            foreach ($semuaSelesai as $row) {
                $omzet = (int) ($row->total_harga ?? 0);
                $persen = $row->id_desainer ? ($petaKomisi[(int) $row->id_desainer] ?? 0) : 0;
                $komisi = (int) round($omzet * ($persen / 100));

                $totalOmzetKotor += $omzet;
                $komisiDesainer  += $komisi;
            }

            $kataCari = $cari !== null ? trim($cari) : '';
            $qTabel = (clone $qAll)->when($kataCari !== '', function ($q) use ($kataCari) {
                $q->where(function ($sub) use ($kataCari) {
                    $sub->where('pesanan.no_pesanan', 'like', '%' . $kataCari . '%')
                        ->orWhere('desainer.name', 'like', '%' . $kataCari . '%')
                        ->orWhere('katalog_layanan.nama_layanan', 'like', '%' . $kataCari . '%');
                });
            });

            $transaksi = $qTabel->orderBy('pesanan.created_at', 'desc')->get()->map(function ($row) use ($petaKomisi) {
                $omzet = (int) ($row->total_harga ?? 0);
                $persen = $row->id_desainer ? ($petaKomisi[(int) $row->id_desainer] ?? 0) : 0;
                $komisi = (int) round($omzet * ($persen / 100));

                return [
                    'no_pesanan'      => $row->no_pesanan,
                    'layanan'         => $row->nama_layanan ?: '-',
                    'desainer'        => $row->nama_desainer ?: 'Tim Viz3D',
                    'persen_komisi'   => $persen,
                    'omzet_masuk'     => $omzet,
                    'potongan_komisi' => $komisi,
                    'tanggal'         => formatTanggalIndo($row->created_at),
                ];
            })->all();
        }

        $omzetSetelahRefund    = max(0, $totalOmzetKotor - $pengembalianDana);
        $totalKeuntunganBersih = max(0, $totalOmzetKotor - $komisiDesainer - $pengembalianDana - $biayaOperasional);

        return [
            'total_omzet_kotor'       => $totalOmzetKotor,
            'omzet_setelah_refund'    => $omzetSetelahRefund,
            'komisi_desainer'         => $komisiDesainer,
            'pengembalian_dana'       => $pengembalianDana,
            'biaya_operasional'       => $biayaOperasional,
            'total_keuntungan_bersih' => $totalKeuntunganBersih,
            'transaksi'               => $transaksi,
        ];
    }

    public function ambilStatusProyek(?string $cari = null): array
    {
        if (!$this->tabelTersedia('pesanan')) {
            return [];
        }

        $kataCari = $cari !== null ? trim($cari) : '';
        $q = DB::table('pesanan')
            ->leftJoin('katalog_layanan', 'pesanan.id_layanan', '=', 'katalog_layanan.id')
            ->leftJoin('users as klien', 'pesanan.id_klien', '=', 'klien.id')
            ->leftJoin('users as desainer', 'pesanan.id_desainer', '=', 'desainer.id')
            ->select(
                'pesanan.id',
                'pesanan.no_pesanan',
                'pesanan.paket_layanan',
                'pesanan.nama_proyek',
                'pesanan.deadline',
                'pesanan.status_pengerjaan',
                'katalog_layanan.nama_layanan',
                'klien.name as nama_klien',
                'desainer.name as nama_desainer'
            )
            ->when($kataCari !== '', function ($query) use ($kataCari) {
                $query->where(function ($sub) use ($kataCari) {
                    $sub->where('pesanan.no_pesanan', 'like', '%' . $kataCari . '%')
                        ->orWhere('pesanan.nama_proyek', 'like', '%' . $kataCari . '%')
                        ->orWhere('katalog_layanan.nama_layanan', 'like', '%' . $kataCari . '%')
                        ->orWhere('klien.name', 'like', '%' . $kataCari . '%')
                        ->orWhere('desainer.name', 'like', '%' . $kataCari . '%')
                        ->orWhere('pesanan.status_pengerjaan', 'like', '%' . $kataCari . '%');
                });
            });

        $hariIni = Carbon::today();

        return $q->orderBy('pesanan.created_at', 'desc')->get()->map(function ($r) use ($hariIni) {
            $status = $r->status_pengerjaan ?: 'Antrean';
            $belumSelesai = !in_array($status, ['Selesai', 'Batal'], true);
            $terlambat = false;

            if ($belumSelesai && !empty($r->deadline)) {
                try {
                    $terlambat = Carbon::parse($r->deadline)->startOfDay()->lt($hariIni);
                } catch (\Throwable $e) {
                    $terlambat = false;
                }
            }

            return [
                'no_pesanan' => $r->no_pesanan,
                'layanan'    => $r->nama_layanan ?: $r->paket_layanan,
                'nama_proyek'=> $r->nama_proyek ?: '-',
                'klien'      => $r->nama_klien ?: 'Klien Viz3D',
                'desainer'   => $r->nama_desainer ?: 'Belum Ditugaskan',
                'deadline'   => formatTanggalIndo($r->deadline),
                'status'     => $status,
                'terlambat'  => $terlambat,
            ];
        })->all();
    }

    public function ambilRiwayatKomplain(?string $jenis = 'semua', string $periode = 'semua', ?string $cari = null): array
    {
        if (!$this->tabelTersedia('komplain')) {
            return [];
        }

        $rentang = $this->rentangPeriode($periode);
        $dari    = $rentang['dari'];
        $sampai  = $rentang['sampai'];

        $jenisNorm = strtolower(trim((string) $jenis));
        $kataCari  = $cari !== null ? trim($cari) : '';

        $q = DB::table('komplain')
            ->leftJoin('pesanan', 'komplain.id_pesanan', '=', 'pesanan.id')
            ->leftJoin('users as pengganti', 'komplain.id_desainer_pengganti', '=', 'pengganti.id')
            ->select(
                'komplain.id',
                'komplain.no_tiket',
                'komplain.kategori_komplain',
                'komplain.deskripsi',
                'komplain.status_komplain',
                'komplain.tindakan_admin',
                'komplain.tanggapan_admin',
                'komplain.nominal_refund',
                'komplain.metode_refund',
                'komplain.created_at',
                'komplain.updated_at',
                'pesanan.no_pesanan',
                'pengganti.name as nama_pengganti'
            )
            ->when($dari && $sampai, function ($query) use ($dari, $sampai) {
                $query->whereDate('komplain.created_at', '>=', $dari)
                      ->whereDate('komplain.created_at', '<=', $sampai);
            })
            ->when($dari && !$sampai, fn ($query) => $query->whereDate('komplain.created_at', '>=', $dari))
            ->when(!$dari && $sampai, fn ($query) => $query->whereDate('komplain.created_at', '<=', $sampai))
            ->when($jenisNorm === 'refund', fn ($query) => $query->where('komplain.tindakan_admin', 'Proses Refund'))
            ->when($jenisNorm === 're-assign' || $jenisNorm === 'reassign', fn ($query) => $query->where('komplain.tindakan_admin', 'Re-assign Desainer'))
            ->when($kataCari !== '', function ($query) use ($kataCari) {
                $query->where(function ($sub) use ($kataCari) {
                    $sub->where('pesanan.no_pesanan', 'like', '%' . $kataCari . '%')
                        ->orWhere('komplain.no_tiket', 'like', '%' . $kataCari . '%')
                        ->orWhere('komplain.deskripsi', 'like', '%' . $kataCari . '%')
                        ->orWhere('komplain.tanggapan_admin', 'like', '%' . $kataCari . '%')
                        ->orWhere('komplain.tindakan_admin', 'like', '%' . $kataCari . '%');
                });
            });

        return $q->orderBy('komplain.updated_at', 'desc')->get()->map(function ($r) {
            $tindakan = $r->tindakan_admin ?: ('Status: ' . ($r->status_komplain ?: 'Diterima'));
            $evaluasi = trim((string) ($r->tanggapan_admin ?? ''));
            if ($evaluasi === '') {
                $evaluasi = 'Menunggu evaluasi dan tindak lanjut Admin.';
            }

            return [
                'no_tiket'            => $r->no_tiket,
                'no_pesanan'          => $r->no_pesanan ?: '-',
                'kategori'            => $r->kategori_komplain ?: 'Komplain',
                'masalah'             => $r->deskripsi ?: '-',
                'waktu'               => formatWaktuIndo($r->updated_at ?: $r->created_at),
                'tindakan'            => $tindakan,
                'status_komplain'     => $r->status_komplain ?: 'Diterima',
                'keterangan_evaluasi' => $evaluasi,
            ];
        })->all();
    }
}
