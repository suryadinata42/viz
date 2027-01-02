<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $judul ?? 'Cetak Laporan Keuangan' }} — Viz3D</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; color: #0f172a; margin: 28px; background: #fff; }
        .kop { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #0f172a; padding-bottom: 12px; margin-bottom: 18px; }
        .kop h1 { margin: 0; font-size: 20px; letter-spacing: .3px; }
        .kop p { margin: 4px 0 0; font-size: 12.5px; color: #475569; }
        .aksi { display: flex; gap: 8px; }
        .btn { padding: 8px 14px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; border: 1px solid #cbd5e1; background: #fff; color: #0f172a; }
        .btn.utama { background: #0f172a; color: #fff; border-color: #0f172a; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; font-size: 13px; }
        th, td { border: 1px solid #cbd5e1; padding: 8px 10px; text-align: left; }
        th { background: #f1f5f9; font-weight: 700; }
        .kanan { text-align: right; }
        .laba-row td, .laba-row th { background: #f0fdf4; font-weight: 800; color: #14532d; }
        .kaki { margin-top: 24px; font-size: 12px; color: #64748b; display: flex; justify-content: space-between; }
        @media print {
            body { margin: 12mm; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
    <div class="kop">
        <div>
            <h1>LAPORAN KEUANGAN — VIZ3D STUDIO</h1>
            <p>
                Periode: <strong>{{ ($filter['dari'] ?? null) ?: 'Awal' }} s/d {{ ($filter['sampai'] ?? null) ?: 'Sekarang' }}</strong>
                @if (!empty($filter['cari']))
                    &middot; Pencarian: <strong>{{ $filter['cari'] }}</strong>
                @endif
            </p>
            <p>Dicetak pada: {{ tanggalIndo(now(), true) }}</p>
        </div>
        <div class="aksi no-print">
            <button type="button" class="btn utama" onclick="window.print()">Cetak / Simpan PDF</button>
            <button type="button" class="btn" onclick="window.close()">Tutup</button>
        </div>
    </div>

    <h2 style="font-size:14px;margin:0 0 8px;">RINGKASAN PERHITUNGAN LABA BERSIH</h2>
    <table style="margin-bottom:20px;">
        <tbody>
            <tr>
                <td>Total Omzet Kotor (Pesanan Selesai &amp; Lunas)</td>
                <td class="kanan"><strong>{{ formatRupiah($laporan['total_omzet_kotor']) }}</strong></td>
            </tr>
            <tr>
                <td>Komisi Desainer</td>
                <td class="kanan">- {{ formatRupiah($laporan['komisi_desainer']) }}</td>
            </tr>
            <tr>
                <td>Pengembalian Dana (Refund)</td>
                <td class="kanan">- {{ formatRupiah($laporan['pengembalian_dana']) }}</td>
            </tr>
            <tr>
                <td>Biaya Operasional</td>
                <td class="kanan">- {{ formatRupiah($laporan['biaya_operasional']) }}</td>
            </tr>
            <tr class="laba-row">
                <th>Total Keuntungan Bersih</th>
                <th class="kanan">{{ formatRupiah($laporan['total_keuntungan_bersih']) }}</th>
            </tr>
        </tbody>
    </table>

    <h2 style="font-size:14px;margin:0 0 8px;">RINCIAN TRANSAKSI PENDAPATAN</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>No. Pesanan</th>
                <th>Layanan &amp; Desainer</th>
                <th class="kanan">Omzet Masuk</th>
                <th class="kanan">Potongan Komisi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($laporan['transaksi'] as $i => $trx)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $trx['no_pesanan'] }}</td>
                    <td>{{ $trx['layanan'] }} ({{ $trx['desainer'] }})</td>
                    <td class="kanan">Rp {{ number_format($trx['omzet_masuk'], 0, ',', '.') }}</td>
                    <td class="kanan">Rp {{ number_format($trx['potongan_komisi'], 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;color:#64748b;">Tidak ada transaksi pendapatan pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="kaki">
        <span>Total Transaksi: {{ count($laporan['transaksi']) }}</span>
        <span>Panel Pemilik — Viz3D Studio</span>
    </div>

    <script>
        window.addEventListener('load', function () {
            window.print();
        });
    </script>
</body>
</html>
