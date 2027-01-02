<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $judul ?? 'Cetak Laporan Jumlah Pesanan' }} — Viz3D</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; color: #0f172a; margin: 28px; background: #fff; }
        .kop { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #0f172a; padding-bottom: 12px; margin-bottom: 18px; }
        .kop h1 { margin: 0; font-size: 20px; letter-spacing: .3px; }
        .kop p { margin: 4px 0 0; font-size: 12.5px; color: #475569; }
        .aksi { display: flex; gap: 8px; }
        .btn { padding: 8px 14px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; border: 1px solid #cbd5e1; background: #fff; color: #0f172a; }
        .btn.utama { background: #0f172a; color: #fff; border-color: #0f172a; }
        .ringkas { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin-bottom: 18px; }
        .kotak { border: 1px solid #cbd5e1; border-radius: 8px; padding: 10px 12px; }
        .kotak .lbl { font-size: 11px; color: #64748b; text-transform: uppercase; font-weight: 600; }
        .kotak .val { font-size: 20px; font-weight: 700; margin-top: 2px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; font-size: 13px; }
        th, td { border: 1px solid #cbd5e1; padding: 8px 10px; text-align: left; }
        th { background: #f1f5f9; font-weight: 700; }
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
            <h1>LAPORAN JUMLAH PESANAN — VIZ3D STUDIO</h1>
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

    <div class="ringkas">
        <div class="kotak">
            <div class="lbl">Semua</div>
            <div class="val">{{ number_format($laporan['kartu']['semua'], 0, ',', '.') }}</div>
        </div>
        <div class="kotak">
            <div class="lbl">Selesai</div>
            <div class="val">{{ number_format($laporan['kartu']['selesai'], 0, ',', '.') }}</div>
        </div>
        <div class="kotak">
            <div class="lbl">Berjalan</div>
            <div class="val">{{ number_format($laporan['kartu']['berjalan'], 0, ',', '.') }}</div>
        </div>
        <div class="kotak">
            <div class="lbl">Batal</div>
            <div class="val">{{ number_format($laporan['kartu']['batal'], 0, ',', '.') }}</div>
        </div>
    </div>

    <h2 style="font-size:14px;margin:0 0 8px;">RINCIAN PESANAN PER KATEGORI LAYANAN</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Layanan</th>
                <th>Kategori Layanan</th>
                <th>Jumlah</th>
                <th>Persentase</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($laporan['rincian'] as $i => $row)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $row['nama_layanan'] }}</td>
                    <td>{{ $row['kategori_layanan'] }}</td>
                    <td>{{ number_format($row['jumlah'], 0, ',', '.') }}</td>
                    <td>{{ $row['persentase'] }}%</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;color:#64748b;">Tidak ada data pesanan pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="kaki">
        <span>Akumulasi Hari Ini: {{ $laporan['pesanan_hari_ini'] }} | Bulan Ini: {{ $laporan['pesanan_bulan_ini'] }}</span>
        <span>Panel Pemilik — Viz3D Studio</span>
    </div>

    <script>
        window.addEventListener('load', function () {
            window.print();
        });
    </script>
</body>
</html>
