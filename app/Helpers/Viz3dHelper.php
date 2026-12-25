<?php

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

if (!function_exists('formatRupiah')) {
    /**
     * Memformat nominal angka menjadi tampilan Rupiah rapi (contoh: Rp 150.000).
     */
    function formatRupiah($nominal): string
    {
        $angka = is_numeric($nominal) ? (float) $nominal : 0;
        $tanda = $angka < 0 ? '-' : '';
        return $tanda . 'Rp ' . number_format(abs($angka), 0, ',', '.');
    }
}

if (!function_exists('tanggalIndo')) {
    /**
     * Mengubah tanggal MySQL menjadi format Indonesia (contoh: 24 Desember 2026).
     */
    function tanggalIndo($tanggal, bool $denganWaktu = false): string
    {
        if (empty($tanggal) || $tanggal === '-') {
            return '-';
        }

        try {
            $bulan = [
                1  => 'Januari',
                2  => 'Februari',
                3  => 'Maret',
                4  => 'April',
                5  => 'Mei',
                6  => 'Juni',
                7  => 'Juli',
                8  => 'Agustus',
                9  => 'September',
                10 => 'Oktober',
                11 => 'November',
                12 => 'Desember',
            ];

            $c = Carbon::parse($tanggal);
            $hasil = $c->format('d') . ' ' . $bulan[(int) $c->format('n')] . ' ' . $c->format('Y');

            if ($denganWaktu) {
                $hasil .= ', ' . $c->format('H:i') . ' WIB';
            }

            return $hasil;
        } catch (\Throwable $e) {
            return (string) $tanggal;
        }
    }
}

if (!function_exists('kelasBadgeStatus')) {
    /**
     * Mengembalikan kelas CSS badge status pesanan & komplain pada panel Admin/Desainer/Pemilik.
     */
    function kelasBadgeStatus(?string $status): string
    {
        return match (trim((string) $status)) {
            'Antrean', 'Antrean/Baru', 'Menunggu' => 'menunggu',
            'Dikerjakan'                          => 'dikerjakan',
            'Revisi'                              => 'revisi',
            'Selesai'                             => 'selesai',
            'Diterima'                            => 'diterima',
            'Diproses', 'Re-assign Desainer'      => 'diproses',
            'Ditolak', 'Batal', 'Dibatalkan'      => 'nonaktif',
            'Proses Refund'                       => 'selesai',
            default                               => 'diserahkan',
        };
    }
}

if (!function_exists('buatKodeOtomatis')) {
    /**
     * Pembuat kode/nomor otomatis terpusat berbasis Query Builder (DB::table) anti-duplikat.
     * Contoh:
     * - buatKodeOtomatis('pesanan', 'no_pesanan', 'ORD-', true, 4) -> ORD-26120001
     * - buatKodeOtomatis('komplain', 'no_tiket', 'KMP-', true, 4)  -> KMP-26120001
     * - buatKodeOtomatis('katalog_layanan', 'id_layanan', 'LYN-', false, 4) -> LYN-0001
     */
    function buatKodeOtomatis(
        string $tabel,
        string $kolom,
        string $prefix,
        bool $pakaiPeriode = true,
        int $digitUrut = 4
    ): string {
        $awalan = $pakaiPeriode ? ($prefix . date('ym')) : $prefix;
        $nolAwal = str_pad('1', $digitUrut, '0', STR_PAD_LEFT);

        try {
            if (!Schema::hasTable($tabel)) {
                return $awalan . $nolAwal;
            }

            $kodeTerakhir = DB::table($tabel)
                ->where($kolom, 'like', $awalan . '%')
                ->orderByDesc($kolom)
                ->lockForUpdate()
                ->value($kolom);

            if (empty($kodeTerakhir)) {
                return $awalan . $nolAwal;
            }

            $urutanTerakhir = (int) substr((string) $kodeTerakhir, strlen($awalan));
            $urutanBaru = $urutanTerakhir + 1;

            return $awalan . str_pad((string) $urutanBaru, $digitUrut, '0', STR_PAD_LEFT);
        } catch (\Throwable $e) {
            return $awalan . $nolAwal;
        }
    }
}
