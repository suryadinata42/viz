@extends('layout.pemilik')

@section('judul', 'Pantau Status Proyek')

@section('konten')
<div class="ad-judul-halaman">
    <div>
        <h1>Pantau Status Proyek</h1>
        <p>Pantau progres seluruh proyek berjalan beserta penandaan otomatis keterlambatan deadline.</p>
    </div>
    <span class="ad-hanya-lihat"><i class="fa-regular fa-eye"></i> Hanya Lihat</span>
</div>

<section class="ad-kartu">
    <form method="GET" action="{{ route('pemilik.proyek') }}" class="ad-toolbar">
        <div class="ad-cari">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="cariProyekPemilik" name="cari" value="{{ $cari }}" placeholder="Cari no. pesanan, layanan, klien, desainer...">
        </div>
        <button type="submit" class="ad-btn gelap">
            <i class="fa-solid fa-magnifying-glass"></i>
            <span>Cari</span>
        </button>
        @if ($cari !== '')
            <a href="{{ route('pemilik.proyek') }}" class="ad-btn garis">Reset</a>
        @endif
        <span class="ad-hitung">Total data: <strong id="hitungBarisProyek">{{ count($daftarProyek) }}</strong></span>
    </form>

    <div class="ad-tabel-wrap">
        <table class="ad-tabel" id="tabelProyekPemilik">
            <thead>
                <tr>
                    <th>No. Pesanan</th>
                    <th>Layanan &amp; Klien</th>
                    <th>Desainer</th>
                    <th>Deadline</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarProyek as $p)
                    <tr class="@if($p['terlambat']) terlambat @endif"
                        data-cari="{{ strtolower($p['no_pesanan'] . ' ' . $p['layanan'] . ' ' . $p['klien'] . ' ' . $p['desainer'] . ' ' . $p['status']) }}">
                        <td class="mono" data-label="No. Pesanan"><strong>{{ $p['no_pesanan'] }}</strong></td>
                        <td class="nama" data-label="Layanan & Klien">
                            <strong>{{ $p['layanan'] }}</strong>
                            <small>Klien: {{ $p['klien'] }}</small>
                        </td>
                        <td data-label="Desainer">{{ $p['desainer'] }}</td>
                        <td class="angka" data-label="Deadline">
                            <strong>{{ $p['deadline'] }}</strong>
                            @if ($p['terlambat'])
                                <span class="ad-telat"><i class="fa-solid fa-triangle-exclamation"></i> Melewati Deadline</span>
                            @endif
                        </td>
                        <td data-label="Status"><span class="ad-st {{ kelasBadgeStatus($p['status']) }}">{{ $p['status'] }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="ad-kosong">
                                <i class="fa-solid fa-diagram-project"></i>
                                <strong>Tidak Ada Proyek</strong>
                                Belum ada proyek yang cocok dengan pencarian Anda.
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
