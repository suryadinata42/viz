<?php

use Illuminate\Support\Carbon;

if (!function_exists('formatRupiah')) {
    function formatRupiah($nominal): string
    {
        $angka = is_numeric($nominal) ? (float) $nominal : 0;
        $tanda = $angka < 0 ? '-' : '';
        return $tanda . 'Rp ' . number_format(abs($angka), 0, ',', '.');
    }
}

if (!function_exists('tanggalIndo')) {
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

if (!function_exists('formatTanggalIndo')) {
    function formatTanggalIndo(?string $tanggal): string
    {
        if (empty($tanggal) || $tanggal === '-') {
            return '-';
        }

        try {
            $bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            $c = Carbon::parse($tanggal);
            return $c->format('d') . ' ' . $bulan[(int) $c->format('n')] . ' ' . $c->format('Y');
        } catch (\Throwable $e) {
            return (string) $tanggal;
        }
    }
}

if (!function_exists('formatWaktuIndo')) {
    function formatWaktuIndo(?string $waktu): string
    {
        if (empty($waktu) || $waktu === '-') {
            return '-';
        }

        try {
            $bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            $c = Carbon::parse($waktu);
            return $c->format('d') . ' ' . $bulan[(int) $c->format('n')] . ' ' . $c->format('Y') . ', ' . $c->format('H:i') . ' WIB';
        } catch (\Throwable $e) {
            return (string) $waktu;
        }
    }
}

if (!function_exists('kelasBadgeStatus')) {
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
