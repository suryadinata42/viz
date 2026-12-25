@extends('layout.pemilik')

@section('judul', 'Laporan Keuangan')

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
        <h1>Laporan Keuangan</h1>
        <p>Perhitungan omzet kotor, potongan komisi desainer, pengembalian dana (refund), dan keuntungan bersih.</p>
    </div>
    <div class="ad-ekspor">
        <a href="{{ route('pemilik.keuangan.pdf', $queryEkspor) }}" target="_blank" rel="noopener" class="ad-btn garis">
            <i class="fa-solid fa-file-pdf"></i>
            <span>Download PDF</span>
        </a>
        <a href="{{ route('pemilik.keuangan.excel', $queryEkspor) }}" class="ad-btn gelap">
            <i class="fa-solid fa-file-excel"></i>
            <span>Download Excel</span>
        </a>
    </div>
</div>

{{-- Filter Tanggal Dari - Sampai --}}
<section class="ad-kartu ad-blok">
    <div class="ad-kartu-isi">
        <form method="GET" action="{{ route('pemilik.keuangan') }}" class="ad-form-laporan form-filter-tanggal-pemilik">
            <div class="ad-field">
                <label for="dariKeuangan">Dari Tanggal</label>
                <input type="date" id="dariKeuangan" name="dari" value="{{ $filter['dari'] ?? '' }}" class="ad-saring">
            </div>
            <div class="ad-field">
                <label for="sampaiKeuangan">Sampai Tanggal</label>
                <input type="date" id="sampaiKeuangan" name="sampai" value="{{ $filter['sampai'] ?? '' }}" class="ad-saring">
            </div>
            <div class="ad-field" style="flex:1;min-width:220px;">
                <label for="cariKeuanganPemilik">Cari No. Pesanan / Desainer</label>
                <div class="ad-cari">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="cariKeuanganPemilik" name="cari" value="{{ $filter['cari'] ?? '' }}" placeholder="Ketik nomor pesanan atau nama desainer...">
                </div>
            </div>
            <button type="submit" class="ad-btn gelap">
                <i class="fa-solid fa-filter"></i>
                <span>Terapkan</span>
            </button>
            <a href="{{ route('pemilik.keuangan') }}" class="ad-btn garis">Reset</a>
        </form>
    </div>
</section>

{{-- RINGKASAN PERHITUNGAN LABA BERSIH sesuai Wireframe #14 --}}
<section class="ad-kartu ad-blok">
    <div class="ad-kartu-isi">
        <div class="ad-kartu-atas">
            <h2>Ringkasan Perhitungan Laba Bersih</h2>
            <span class="ad-hanya-lihat"><i class="fa-solid fa-calculator"></i> Otomatis dari MySQL</span>
        </div>

        <div class="ad-dua-rata" style="margin-top:.5rem;grid-template-columns:minmax(0, 1.35fr) minmax(0, 1fr);align-items:stretch;">
            <div class="ad-tabel-wrap" style="border:1px solid var(--garis);border-radius:12px;">
                <table class="ad-tabel">
                    <tbody>
                        <tr>
                            <td style="border-top:0;"><strong>Total Omzet Kotor</strong></td>
                            <td class="angka kanan" style="border-top:0;"><strong>{{ formatRupiah($laporan['total_omzet_kotor']) }}</strong></td>
                        </tr>
                        <tr>
                            <td>Komisi Desainer</td>
                            <td class="angka kanan">- {{ formatRupiah($laporan['komisi_desainer']) }}</td>
                        </tr>
                        <tr>
                            <td>Pengembalian Dana (Refund)</td>
                            <td class="angka kanan">- {{ formatRupiah($laporan['pengembalian_dana']) }}</td>
                        </tr>
                        <tr>
                            <td>Biaya Operasional</td>
                            <td class="angka kanan">- {{ formatRupiah($laporan['biaya_operasional']) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="ad-kpi gelap" style="display:flex;flex-direction:column;justify-content:center;padding:1.5rem;">
                <div class="lbl"><i class="fa-solid fa-sack-dollar"></i> Total Keuntungan Bersih</div>
                <strong class="nilai" style="font-size:clamp(1.7rem, 3vw, 2.2rem);margin:.6rem 0 .4rem;">
                    {{ formatRupiah($laporan['total_keuntungan_bersih']) }}
                </strong>
                <span class="sub">Dihitung otomatis dari Total Omzet Kotor dikurangi Komisi Desainer, Pengembalian Dana (Refund), dan Biaya Operasional.</span>
            </div>
        </div>
    </div>
</section>

{{-- Tabel Rincian Transaksi Pendapatan --}}
<section class="ad-kartu">
    <div class="ad-kartu-kepala" style="padding-bottom:1rem;border-bottom:1px solid var(--garis);">
        <div>
            <h2>Rincian Transaksi Pendapatan</h2>
            <p>Daftar transaksi pesanan berstatus Selesai &amp; Lunas beserta potongan komisi desainer.</p>
        </div>
        <span class="ad-hitung">Total data: <strong id="hitungBarisKeuangan">{{ count($laporan['transaksi']) }}</strong></span>
    </div>

    <div class="ad-tabel-wrap">
        <table class="ad-tabel" id="tabelKeuanganPemilik">
            <thead>
                <tr>
                    <th>No. Pesanan</th>
                    <th class="kanan">Omzet Masuk</th>
                    <th class="kanan">Potongan Komisi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($laporan['transaksi'] as $trx)
                    <tr data-cari="{{ strtolower($trx['no_pesanan'] . ' ' . $trx['desainer'] . ' ' . $trx['layanan']) }}">
                        <td class="nama mono" data-label="No. Pesanan">
                            <strong>{{ $trx['no_pesanan'] }}</strong>
                            <small>{{ $trx['layanan'] }} &middot; {{ $trx['desainer'] }} ({{ $trx['tanggal'] }})</small>
                        </td>
                        <td class="angka kanan" data-label="Omzet Masuk"><strong>{{ formatRupiah($trx['omzet_masuk']) }}</strong></td>
                        <td class="angka kanan" data-label="Potongan Komisi">
                            {{ formatRupiah($trx['potongan_komisi']) }}
                            @if ($trx['persen_komisi'] > 0)
                                <small style="color:var(--abu);">({{ $trx['persen_komisi'] }}%)</small>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3">
                            <div class="ad-kosong">
                                <i class="fa-solid fa-wallet"></i>
                                <strong>Belum Ada Transaksi Pendapatan</strong>
                                Belum ada transaksi pendapatan selesai pada periode ini.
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
