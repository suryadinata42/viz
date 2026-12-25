<?php

namespace App\Http\Controllers;

use App\Models\MpemilikLaporan;
use Illuminate\Http\Request;

/**
 * Controller Modul #14 — PANEL PEMILIK (Read-Only: S1-1 s/d S1-4).
 * Seluruh endpoint bersifat HANYA LIHAT (GET) tanpa operasi ubah/hapus.
 */
class CpemilikLaporan extends Controller
{
    /**
     * Validasi filter rentang tanggal Dari - Sampai (inline di Controller).
     */
    private function validasiTanggal(Request $request): ?array
    {
        $validated = $request->validate([
            'dari'   => 'nullable|date',
            'sampai' => 'nullable|date',
            'cari'   => 'nullable|string|max:120',
        ], [
            'dari.date'   => 'Format tanggal awal tidak valid.',
            'sampai.date' => 'Format tanggal akhir tidak valid.',
        ]);

        $dari   = $validated['dari'] ?? null;
        $sampai = $validated['sampai'] ?? null;

        if ($dari && $sampai && $dari > $sampai) {
            return null;
        }

        return [
            'dari'   => $dari,
            'sampai' => $sampai,
            'cari'   => $validated['cari'] ?? null,
        ];
    }

    /**
     * S1-3-a: Halaman Dashboard Ringkasan Bisnis.
     */
    public function dashboard(Request $request)
    {
        $validated = $request->validate([
            'periode' => 'nullable|in:bulan_ini,7_hari,30_hari,tahun_ini,semua',
        ]);

        $periode = $validated['periode'] ?? 'bulan_ini';
        $m = new MpemilikLaporan();
        $data = $m->ambilDashboard($periode);

        return view('pemilik.dashboard', [
            'judul' => 'Dashboard Ringkasan Bisnis',
            'data'  => $data,
        ]);
    }

    /**
     * S1-1-c: Halaman Laporan Jumlah Pesanan.
     */
    public function pemesanan(Request $request)
    {
        $filter = $this->validasiTanggal($request);
        if ($filter === null) {
            return redirect()->route('pemilik.pemesanan')->with('status', [
                'judul' => 'Rentang Tanggal Tidak Valid',
                'pesan' => 'Tanggal awal tidak boleh melebihi tanggal akhir.',
                'icon'  => 'warning',
            ]);
        }

        $m = new MpemilikLaporan();
        $laporan = $m->ambilLaporanPemesanan($filter['dari'], $filter['sampai'], $filter['cari']);

        return view('pemilik.pemesanan', [
            'judul'   => 'Laporan Jumlah Pesanan',
            'laporan' => $laporan,
            'filter'  => $filter,
        ]);
    }

    /**
     * Download PDF Laporan Jumlah Pesanan via tampilan cetak @media print + window.print().
     */
    public function pemesananPdf(Request $request)
    {
        $filter = $this->validasiTanggal($request);
        if ($filter === null) {
            return redirect()->route('pemilik.pemesanan')->with('status', [
                'judul' => 'Rentang Tanggal Tidak Valid',
                'pesan' => 'Tanggal awal tidak boleh melebihi tanggal akhir.',
                'icon'  => 'warning',
            ]);
        }

        $m = new MpemilikLaporan();
        $laporan = $m->ambilLaporanPemesanan($filter['dari'], $filter['sampai'], $filter['cari']);

        return view('pemilik.cetak-pemesanan', [
            'judul'   => 'Cetak Laporan Jumlah Pesanan',
            'laporan' => $laporan,
            'filter'  => $filter,
        ]);
    }

    /**
     * Download Excel (.xls UTF-8) Laporan Jumlah Pesanan tanpa package Composer tambahan.
     */
    public function pemesananExcel(Request $request)
    {
        $filter = $this->validasiTanggal($request);
        if ($filter === null) {
            return redirect()->route('pemilik.pemesanan')->with('status', [
                'judul' => 'Rentang Tanggal Tidak Valid',
                'pesan' => 'Tanggal awal tidak boleh melebihi tanggal akhir.',
                'icon'  => 'warning',
            ]);
        }

        $m = new MpemilikLaporan();
        $laporan = $m->ambilLaporanPemesanan($filter['dari'], $filter['sampai'], $filter['cari']);
        $namaFile = 'laporan-jumlah-pesanan-' . date('Ymd-His') . '.xls';

        return response()->streamDownload(function () use ($laporan, $filter) {
            echo "\xEF\xBB\xBF";
            echo '<table border="1" cellspacing="0" cellpadding="6">';
            echo '<tr><th colspan="4" style="font-size:14px;">LAPORAN JUMLAH PESANAN — VIZ3D STUDIO</th></tr>';
            echo '<tr><td colspan="4">Periode: ' . e(($filter['dari'] ?: 'Awal') . ' s/d ' . ($filter['sampai'] ?: 'Sekarang')) . '</td></tr>';
            echo '<tr><th>Semua</th><th>Selesai</th><th>Berjalan</th><th>Batal</th></tr>';
            echo '<tr><td>' . $laporan['kartu']['semua'] . '</td><td>' . $laporan['kartu']['selesai'] . '</td><td>' . $laporan['kartu']['berjalan'] . '</td><td>' . $laporan['kartu']['batal'] . '</td></tr>';
            echo '<tr><td colspan="4"></td></tr>';
            echo '<tr><th>Nama Layanan</th><th>Kategori Layanan</th><th>Jumlah</th><th>Persentase (%)</th></tr>';
            foreach ($laporan['rincian'] as $row) {
                echo '<tr><td>' . e($row['nama_layanan']) . '</td><td>' . e($row['kategori_layanan']) . '</td><td>' . $row['jumlah'] . '</td><td>' . $row['persentase'] . '%</td></tr>';
            }
            echo '</table>';
        }, $namaFile, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
        ]);
    }

    /**
     * S1-2-c: Halaman Laporan Omzet dan Keuntungan Bersih.
     */
    public function keuangan(Request $request)
    {
        $filter = $this->validasiTanggal($request);
        if ($filter === null) {
            return redirect()->route('pemilik.keuangan')->with('status', [
                'judul' => 'Rentang Tanggal Tidak Valid',
                'pesan' => 'Tanggal awal tidak boleh melebihi tanggal akhir.',
                'icon'  => 'warning',
            ]);
        }

        $m = new MpemilikLaporan();
        $laporan = $m->ambilLaporanKeuangan($filter['dari'], $filter['sampai'], $filter['cari']);

        return view('pemilik.keuangan', [
            'judul'   => 'Laporan Keuangan',
            'laporan' => $laporan,
            'filter'  => $filter,
        ]);
    }

    /**
     * Download PDF Laporan Keuangan via tampilan cetak @media print + window.print().
     */
    public function keuanganPdf(Request $request)
    {
        $filter = $this->validasiTanggal($request);
        if ($filter === null) {
            return redirect()->route('pemilik.keuangan')->with('status', [
                'judul' => 'Rentang Tanggal Tidak Valid',
                'pesan' => 'Tanggal awal tidak boleh melebihi tanggal akhir.',
                'icon'  => 'warning',
            ]);
        }

        $m = new MpemilikLaporan();
        $laporan = $m->ambilLaporanKeuangan($filter['dari'], $filter['sampai'], $filter['cari']);

        return view('pemilik.cetak-keuangan', [
            'judul'   => 'Cetak Laporan Keuangan',
            'laporan' => $laporan,
            'filter'  => $filter,
        ]);
    }

    /**
     * Download Excel (.xls UTF-8) Laporan Keuangan tanpa package Composer tambahan.
     */
    public function keuanganExcel(Request $request)
    {
        $filter = $this->validasiTanggal($request);
        if ($filter === null) {
            return redirect()->route('pemilik.keuangan')->with('status', [
                'judul' => 'Rentang Tanggal Tidak Valid',
                'pesan' => 'Tanggal awal tidak boleh melebihi tanggal akhir.',
                'icon'  => 'warning',
            ]);
        }

        $m = new MpemilikLaporan();
        $laporan = $m->ambilLaporanKeuangan($filter['dari'], $filter['sampai'], $filter['cari']);
        $namaFile = 'laporan-keuangan-' . date('Ymd-His') . '.xls';

        return response()->streamDownload(function () use ($laporan, $filter) {
            echo "\xEF\xBB\xBF";
            echo '<table border="1" cellspacing="0" cellpadding="6">';
            echo '<tr><th colspan="3" style="font-size:14px;">LAPORAN KEUANGAN — VIZ3D STUDIO</th></tr>';
            echo '<tr><td colspan="3">Periode: ' . e(($filter['dari'] ?: 'Awal') . ' s/d ' . ($filter['sampai'] ?: 'Sekarang')) . '</td></tr>';
            echo '<tr><td colspan="2">Total Omzet Kotor</td><td>Rp ' . number_format($laporan['total_omzet_kotor'], 0, ',', '.') . '</td></tr>';
            echo '<tr><td colspan="2">Komisi Desainer</td><td>Rp ' . number_format($laporan['komisi_desainer'], 0, ',', '.') . '</td></tr>';
            echo '<tr><td colspan="2">Pengembalian Dana (Refund)</td><td>Rp ' . number_format($laporan['pengembalian_dana'], 0, ',', '.') . '</td></tr>';
            echo '<tr><td colspan="2">Biaya Operasional</td><td>Rp ' . number_format($laporan['biaya_operasional'], 0, ',', '.') . '</td></tr>';
            echo '<tr><th colspan="2">Total Keuntungan Bersih</th><th>Rp ' . number_format($laporan['total_keuntungan_bersih'], 0, ',', '.') . '</th></tr>';
            echo '<tr><td colspan="3"></td></tr>';
            echo '<tr><th>No. Pesanan</th><th>Omzet Masuk</th><th>Potongan Komisi</th></tr>';
            foreach ($laporan['transaksi'] as $row) {
                echo '<tr><td>' . e($row['no_pesanan']) . '</td><td>Rp ' . number_format($row['omzet_masuk'], 0, ',', '.') . '</td><td>Rp ' . number_format($row['potongan_komisi'], 0, ',', '.') . '</td></tr>';
            }
            echo '</table>';
        }, $namaFile, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
        ]);
    }

    /**
     * S1-4-a & S1-4-b: Halaman Pantau Status Proyek.
     */
    public function proyek(Request $request)
    {
        $validated = $request->validate([
            'cari' => 'nullable|string|max:120',
        ]);

        $m = new MpemilikLaporan();
        $daftarProyek = $m->ambilStatusProyek($validated['cari'] ?? null);

        return view('pemilik.proyek', [
            'judul'        => 'Pantau Status Proyek',
            'daftarProyek' => $daftarProyek,
            'cari'         => $validated['cari'] ?? '',
        ]);
    }

    /**
     * S1-4-c & S1-4-d: Halaman Riwayat Komplain, Refund & Re-assign.
     */
    public function komplain(Request $request)
    {
        $validated = $request->validate([
            'jenis'   => 'nullable|in:semua,refund,re-assign',
            'periode' => 'nullable|in:semua,bulan_ini,7_hari,30_hari,tahun_ini',
            'cari'    => 'nullable|string|max:120',
        ]);

        $jenis   = $validated['jenis'] ?? 'semua';
        $periode = $validated['periode'] ?? 'semua';
        $cari    = $validated['cari'] ?? null;

        $m = new MpemilikLaporan();
        $daftarRiwayat = $m->ambilRiwayatKomplain($jenis, $periode, $cari);

        return view('pemilik.komplain', [
            'judul'         => 'Riwayat Komplain, Refund & Re-assign',
            'daftarRiwayat' => $daftarRiwayat,
            'jenis'         => $jenis,
            'periode'       => $periode,
            'cari'          => $cari ?? '',
        ]);
    }
}
