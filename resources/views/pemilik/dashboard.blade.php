@extends('layout.pemilik')

@section('judul', 'Dashboard Ringkasan Bisnis')

@section('konten')
<div class="ad-judul-halaman">
    <div>
        <h1>Dashboard Ringkasan Bisnis</h1>
        <p>Ringkasan kinerja pesanan, pendapatan, proyek aktif, dan komplain — {{ $data['label_periode'] }}.</p>
    </div>
    <div class="ad-kontrol">
        <span class="ad-hanya-lihat"><i class="fa-regular fa-eye"></i> Hanya Lihat</span>
        <form method="GET" action="{{ route('pemilik.dashboard') }}" class="ad-kontrol" style="margin:0;">
            <label for="periodeDashboard" class="ad-sr">Periode</label>
            <select name="periode" id="periodeDashboard" class="ad-saring" onchange="this.form.submit()">
                <option value="bulan_ini" @selected($data['periode'] === 'bulan_ini')>Periode: Bulan Ini</option>
                <option value="7_hari" @selected($data['periode'] === '7_hari')>Periode: 7 Hari Terakhir</option>
                <option value="30_hari" @selected($data['periode'] === '30_hari')>Periode: 30 Hari Terakhir</option>
                <option value="tahun_ini" @selected($data['periode'] === 'tahun_ini')>Periode: Tahun Ini</option>
                <option value="semua" @selected($data['periode'] === 'semua')>Periode: Semua Periode</option>
            </select>
        </form>
    </div>
</div>

{{-- 5 Kartu Statistik Utama sesuai Wireframe #14 menggunakan kelas native .ad-kpi-grid.lima --}}
<div class="ad-kpi-grid lima">
    <div class="ad-kpi">
        <div class="lbl"><i class="fa-solid fa-box-open"></i> TOTAL PESANAN</div>
        <strong class="nilai">{{ number_format($data['total_pesanan'], 0, ',', '.') }}</strong>
        <span class="sub">{{ $data['label_periode'] }}</span>
    </div>
    <div class="ad-kpi">
        <div class="lbl"><i class="fa-solid fa-coins"></i> OMZET KOTOR</div>
        <strong class="nilai">{{ formatRupiah($data['omzet_kotor']) }}</strong>
        <span class="sub">Pesanan selesai (setelah refund)</span>
    </div>
    <div class="ad-kpi gelap">
        <div class="lbl"><i class="fa-solid fa-sack-dollar"></i> Keuntungan Bersih</div>
        <strong class="nilai">{{ formatRupiah($data['keuntungan_bersih']) }}</strong>
        <span class="sub">Setelah komisi &amp; refund</span>
    </div>
    <div class="ad-kpi">
        <div class="lbl"><i class="fa-solid fa-diagram-project"></i> Proyek Aktif</div>
        <strong class="nilai">{{ number_format($data['proyek_aktif'], 0, ',', '.') }}</strong>
        <span class="sub">Antrean / Dikerjakan / Revisi</span>
    </div>
    <div class="ad-kpi">
        <div class="lbl"><i class="fa-solid fa-triangle-exclamation"></i> Komplain Aktif</div>
        <strong class="nilai">{{ number_format($data['komplain_aktif'], 0, ',', '.') }}</strong>
        <span class="sub">Diterima / Diproses</span>
    </div>
</div>

{{-- Grafik Tren Pesanan & Pendapatan --}}
<section class="ad-kartu ad-blok">
    <div class="ad-kartu-isi">
        <div class="ad-kartu-atas">
            <div>
                <h2>Grafik Tren Pesanan &amp; Pendapatan</h2>
                <p style="margin:.15rem 0 0;font-size:.86rem;color:var(--abu);">Perbandingan jumlah pesanan masuk dan pendapatan selesai pada periode terpilih.</p>
            </div>
        </div>

        @if (count($data['grafik']['labels']) === 0)
            <div class="ad-keadaan">
                <i class="fa-solid fa-chart-column"></i>
                <strong>Belum Ada Data Grafik</strong>
                <span>Belum ada data transaksi pada periode {{ $data['label_periode'] }}.</span>
            </div>
        @else
            <div style="position:relative;height:300px;width:100%;">
                <canvas id="grafikTrenPemilik" aria-label="Grafik Tren Pesanan dan Pendapatan"></canvas>
            </div>
            <script type="application/json" id="dataGrafikTrenPemilik">@json($data['grafik'])</script>
        @endif
    </div>
</section>

{{-- Tabel Ringkasan Proyek Terbaru --}}
<section class="ad-kartu">
    <div class="ad-kartu-kepala" style="padding-bottom:1rem;border-bottom:1px solid var(--garis);">
        <div>
            <h2>Ringkasan Proyek Terbaru</h2>
            <p>Daftar pesanan terbaru yang masuk pada periode {{ $data['label_periode'] }}.</p>
        </div>
        <a href="{{ route('pemilik.proyek') }}" class="ad-btn garis kecil">
            <i class="fa-solid fa-diagram-project"></i>
            <span>Lihat Semua Proyek</span>
        </a>
    </div>

    <div class="ad-tabel-wrap">
        <table class="ad-tabel">
            <thead>
                <tr>
                    <th>No. Pesanan</th>
                    <th>Layanan</th>
                    <th>Klien</th>
                    <th>Desainer</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data['proyek_terbaru'] as $p)
                    <tr>
                        <td class="mono" data-label="No. Pesanan"><strong>{{ $p['no_pesanan'] }}</strong></td>
                        <td data-label="Layanan">{{ $p['layanan'] }}</td>
                        <td data-label="Klien">{{ $p['klien'] }}</td>
                        <td data-label="Desainer">{{ $p['desainer'] }}</td>
                        <td data-label="Status"><span class="ad-st {{ kelasBadgeStatus($p['status']) }}">{{ $p['status'] }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="ad-kosong">
                                <i class="fa-regular fa-folder-open"></i>
                                <strong>Belum Ada Proyek</strong>
                                Belum ada proyek tercatat pada periode ini.
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection

@push('skrip')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script src="{{ asset('assets/js/pemilik-laporan.js') }}"></script>
@endpush
