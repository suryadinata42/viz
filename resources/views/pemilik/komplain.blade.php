@extends('layout.pemilik')

@section('judul', 'Riwayat Komplain, Refund & Re-assign')

@section('konten')
<div class="ad-judul-halaman">
    <div>
        <h1>Riwayat Komplain, Refund &amp; Re-assign</h1>
        <p>Log evaluasi komplain klien, tindakan pengembalian dana (refund), dan pengalihan desainer (re-assign) oleh Admin.</p>
    </div>
    <span class="ad-hanya-lihat"><i class="fa-regular fa-eye"></i> Hanya Lihat</span>
</div>

<section class="ad-kartu">
    <form method="GET" action="{{ route('pemilik.komplain') }}" class="ad-toolbar">
        <select name="jenis" id="filterJenisKomplain" class="ad-saring" aria-label="Filter Jenis">
            <option value="semua" @selected($jenis === 'semua')>Semua Tindakan</option>
            <option value="refund" @selected($jenis === 'refund')>Refund</option>
            <option value="re-assign" @selected($jenis === 're-assign')>Re-assign</option>
        </select>

        <select name="periode" id="filterPeriodeKomplain" class="ad-saring" aria-label="Periode">
            <option value="semua" @selected($periode === 'semua')>Semua Periode</option>
            <option value="bulan_ini" @selected($periode === 'bulan_ini')>Bulan Ini</option>
            <option value="7_hari" @selected($periode === '7_hari')>7 Hari Terakhir</option>
            <option value="30_hari" @selected($periode === '30_hari')>30 Hari Terakhir</option>
            <option value="tahun_ini" @selected($periode === 'tahun_ini')>Tahun Ini</option>
        </select>

        <div class="ad-cari">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="cariKomplainPemilik" name="cari" value="{{ $cari }}" placeholder="Cari no. pesanan, masalah, tindakan, keterangan...">
        </div>

        <button type="submit" class="ad-btn gelap">
            <i class="fa-solid fa-filter"></i>
            <span>Terapkan</span>
        </button>
        <a href="{{ route('pemilik.komplain') }}" class="ad-btn garis">Reset</a>
        <span class="ad-hitung">Total data: <strong id="hitungBarisKomplain">{{ count($daftarRiwayat) }}</strong></span>
    </form>

    <div class="ad-tabel-wrap">
        <table class="ad-tabel" id="tabelKomplainPemilik">
            <thead>
                <tr>
                    <th>No. Pesanan</th>
                    <th>Masalah</th>
                    <th>Waktu</th>
                    <th>Tindakan</th>
                    <th>Keterangan Evaluasi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarRiwayat as $r)
                    <tr data-cari="{{ strtolower($r['no_pesanan'] . ' ' . $r['masalah'] . ' ' . $r['tindakan'] . ' ' . $r['keterangan_evaluasi']) }}">
                        <td class="nama mono" data-label="No. Pesanan">
                            <strong>{{ $r['no_pesanan'] }}</strong>
                            <small>{{ $r['no_tiket'] }}</small>
                        </td>
                        <td class="nama" data-label="Masalah">
                            <strong>{{ $r['kategori'] }}</strong>
                            <small>{{ $r['masalah'] }}</small>
                        </td>
                        <td class="angka" data-label="Waktu">{{ $r['waktu'] }}</td>
                        <td data-label="Tindakan"><span class="ad-st {{ kelasBadgeStatus($r['tindakan']) }}">{{ $r['tindakan'] }}</span></td>
                        <td class="jawab" data-label="Keterangan Evaluasi"><span>{{ $r['keterangan_evaluasi'] }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="ad-kosong">
                                <i class="fa-solid fa-clock-rotate-left"></i>
                                <strong>Belum Ada Riwayat</strong>
                                Belum ada riwayat komplain, refund, atau re-assign pada filter ini.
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
