@extends('layout.pemilik')

@section('judul', 'Laporan Jumlah Pesanan')

@section('konten')
@php
    $queryEkspor = array_filter([
        'dari'   => $filter['dari'] ?? null,
        'sampai' => $filter['sampai'] ?? null,
        'cari'   => $filter['cari'] ?? null,
    ]);
@endphp

<div class="ad-judul-halaman">
    <div>
        <h1>Laporan Jumlah Pesanan</h1>
        <p>Akumulasi pesanan harian &amp; bulanan serta rincian per kategori layanan.</p>
    </div>
    <div class="ad-ekspor">
        <a href="{{ route('pemilik.pemesanan.pdf', $queryEkspor) }}" target="_blank" rel="noopener" class="ad-btn garis">
            <i class="fa-solid fa-file-pdf"></i>
            <span>Download PDF</span>
        </a>
        <a href="{{ route('pemilik.pemesanan.excel', $queryEkspor) }}" class="ad-btn gelap">
            <i class="fa-solid fa-file-excel"></i>
            <span>Download Excel</span>
        </a>
    </div>
</div>

{{-- Filter Tanggal Dari - Sampai --}}
<section class="ad-kartu ad-blok">
    <div class="ad-kartu-isi">
        <form method="GET" action="{{ route('pemilik.pemesanan') }}" class="ad-form-laporan form-filter-tanggal-pemilik">
            <div class="ad-field">
                <label for="dariPemesanan">Dari Tanggal</label>
                <input type="date" id="dariPemesanan" name="dari" value="{{ $filter['dari'] ?? '' }}" class="ad-saring">
            </div>
            <div class="ad-field">
                <label for="sampaiPemesanan">Sampai Tanggal</label>
                <input type="date" id="sampaiPemesanan" name="sampai" value="{{ $filter['sampai'] ?? '' }}" class="ad-saring">
            </div>
            <div class="ad-field" style="flex:1;min-width:220px;">
                <label for="cariPemesananPemilik">Cari Layanan / Kategori</label>
                <div class="ad-cari">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="cariPemesananPemilik" name="cari" value="{{ $filter['cari'] ?? '' }}" placeholder="Ketik nama layanan atau kategori...">
                </div>
            </div>
            <button type="submit" class="ad-btn gelap">
                <i class="fa-solid fa-filter"></i>
                <span>Terapkan</span>
            </button>
            <a href="{{ route('pemilik.pemesanan') }}" class="ad-btn garis">Reset</a>
        </form>
    </div>
</section>

{{-- Akumulasi Harian & Bulanan (S1-1-a & S1-1-b) --}}
<div class="ad-dua-rata ad-blok" style="margin-top:0;">
    <div class="ad-kpi">
        <div class="lbl"><i class="fa-regular fa-calendar-check"></i> Akumulasi Pesanan Hari Ini</div>
        <strong class="nilai">{{ number_format($laporan['pesanan_hari_ini'], 0, ',', '.') }} Pesanan</strong>
        <span class="sub">Total pesanan masuk pada tanggal hari ini</span>
    </div>
    <div class="ad-kpi">
        <div class="lbl"><i class="fa-regular fa-calendar-days"></i> Akumulasi Pesanan Bulan Ini</div>
        <strong class="nilai">{{ number_format($laporan['pesanan_bulan_ini'], 0, ',', '.') }} Pesanan</strong>
        <span class="sub">Total pesanan masuk sejak awal bulan berjalan</span>
    </div>
</div>

{{-- 4 Kartu Status Pesanan sesuai Wireframe #14 --}}
<div class="ad-stat-grid">
    <div class="ad-stat" style="cursor:default;">
        <span class="ik hi"><i class="fa-solid fa-layer-group"></i></span>
        <div>
            <strong>{{ number_format($laporan['kartu']['semua'], 0, ',', '.') }}</strong>
            <span class="lbl">Semua Pesanan</span>
        </div>
    </div>
    <div class="ad-stat" style="cursor:default;">
        <span class="ik cy"><i class="fa-solid fa-circle-check"></i></span>
        <div>
            <strong>{{ number_format($laporan['kartu']['selesai'], 0, ',', '.') }}</strong>
            <span class="lbl">Selesai</span>
        </div>
    </div>
    <div class="ad-stat" style="cursor:default;">
        <span class="ik or"><i class="fa-solid fa-spinner"></i></span>
        <div>
            <strong>{{ number_format($laporan['kartu']['berjalan'], 0, ',', '.') }}</strong>
            <span class="lbl">Berjalan</span>
        </div>
    </div>
    <div class="ad-stat" style="cursor:default;">
        <span class="ik"><i class="fa-solid fa-ban"></i></span>
        <div>
            <strong>{{ number_format($laporan['kartu']['batal'], 0, ',', '.') }}</strong>
            <span class="lbl">Batal</span>
        </div>
    </div>
</div>

{{-- Tabel Rincian Pesanan per Kategori Layanan --}}
<section class="ad-kartu">
    <div class="ad-kartu-kepala" style="padding-bottom:1rem;border-bottom:1px solid var(--garis);">
        <div>
            <h2>Rincian Pesanan per Kategori Layanan</h2>
            <p>Distribusi pesanan berdasarkan jenis layanan dan persentase dari total periode.</p>
        </div>
        <span class="ad-hitung">Total data: <strong id="hitungBarisPemesanan">{{ count($laporan['rincian']) }}</strong></span>
    </div>

    <div class="ad-tabel-wrap">
        <table class="ad-tabel" id="tabelPemesananPemilik">
            <thead>
                <tr>
                    <th>Nama Layanan</th>
                    <th>Kategori Layanan</th>
                    <th class="kanan">Jumlah</th>
                    <th class="kanan">Persentase</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($laporan['rincian'] as $item)
                    @php
                        $kelasKat = str_contains(strtolower($item['kategori_layanan']), '3d') ? 'd3' : 'grafis';
                    @endphp
                    <tr data-cari="{{ strtolower($item['nama_layanan'] . ' ' . $item['kategori_layanan']) }}">
                        <td class="nama" data-label="Nama Layanan"><strong>{{ $item['nama_layanan'] }}</strong></td>
                        <td data-label="Kategori Layanan"><span class="ad-lencana {{ $kelasKat }}">{{ $item['kategori_layanan'] }}</span></td>
                        <td class="angka kanan" data-label="Jumlah">{{ number_format($item['jumlah'], 0, ',', '.') }}</td>
                        <td class="angka kanan" data-label="Persentase"><strong>{{ $item['persentase'] }}%</strong></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">
                            <div class="ad-kosong">
                                <i class="fa-regular fa-file-lines"></i>
                                <strong>Belum Ada Data Pesanan</strong>
                                Tidak ada data pesanan untuk rentang tanggal atau kata kunci ini.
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
<script src="{{ asset('assets/js/pemilik-laporan.js') }}"></script>
@endpush
