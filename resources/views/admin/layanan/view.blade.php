@extends('layout.admin')

@section('judul', 'Kelola Katalog Layanan')

@section('konten')
<div id="halamanAdminLayanan">

    <div class="ad-judul-halaman">
        <div>
            <h1>KELOLA KATALOG LAYANAN</h1>
            <p>Atur daftar layanan Desain Grafis &amp; 3D Modelling, harga paket, serta estimasi waktu pengerjaan.</p>
        </div>
        <div class="ad-kontrol">
            <a href="{{ route('publik.beranda') }}" class="ad-btn garis">
                <i class="fa-solid fa-house"></i>
                <span>Halaman Utama</span>
            </a>
            <a href="{{ route('admin.layanan.tambah') }}" class="ad-btn utama">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Layanan</span>
            </a>
        </div>
    </div>

    <section class="ad-kartu" aria-label="Daftar Katalog Layanan">
        <div class="ad-toolbar">
            <div class="ad-cari">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="search" id="cariLayananAdmin" placeholder="Cari nama atau deskripsi layanan..." autocomplete="off">
            </div>

            <select class="ad-saring" id="filterKategoriLayanan" aria-label="Filter Kategori Layanan">
                <option value="">Kategori (Semua)</option>
                <option value="Desain Grafis">Desain Grafis</option>
                <option value="3D Modelling">3D Modelling</option>
            </select>

            <span class="ad-hitung">Total Layanan: <strong id="totalLayananAdmin">{{ count($daftarLayanan) }}</strong></span>
        </div>

        <div class="ad-tabel-wrap">
            <table class="ad-tabel" id="tabelLayananAdmin">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Layanan</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Estimasi</th>
                        <th class="aksi">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tbodyLayananAdmin">
                    @foreach ($daftarLayanan as $d)
                        <tr data-id="{{ $d['id'] }}"
                            data-nama="{{ $d['nama'] }}"
                            data-deskripsi="{{ $d['deskripsi'] }}"
                            data-kategori="{{ $d['kategori'] }}"
                            data-harga="{{ $d['harga'] }}"
                            data-estimasi="{{ $d['estimasi'] }}"
                            data-url-hapus="{{ route('admin.layanan.hapus', $d['id']) }}">
                            <td class="angka" data-label="No">{{ $loop->iteration }}</td>
                            <td class="nama" data-label="Layanan">
                                <strong>{{ $d['nama'] }}</strong>
                                <small>{{ $d['deskripsi'] }}</small>
                            </td>
                            <td data-label="Kategori">
                                <span class="ad-lencana {{ $d['kelas_kat'] }}">
                                    <i class="fa-solid {{ $d['ikon_kat'] }}"></i>
                                    {{ $d['kategori'] }}
                                </span>
                            </td>
                            <td class="angka" data-label="Harga">
                                <strong>{{ formatRupiah($d['harga']) }}</strong>
                            </td>
                            <td class="angka" data-label="Estimasi">
                                {{ $d['estimasi'] }} Hari
                            </td>
                            <td class="aksi" data-label="Aksi">
                                <form action="{{ route('admin.layanan.hapus', $d['id']) }}" method="POST" class="form-hapus-layanan" data-nama="{{ $d['nama'] }}" style="display:inline-flex;gap:.4rem;align-items:center;">
                                    @csrf
                                    @method('DELETE')
                                    <a href="{{ route('admin.layanan.edit', $d['id']) }}" class="ad-btn garis kecil">Ubah</a>
                                    <button type="submit" class="ad-btn garis kecil">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="ad-kosong" id="kosongLayananAdmin" @if(count($daftarLayanan) > 0) hidden @endif>
            <i class="fa-solid fa-layer-group"></i>
            <strong>Belum ada layanan</strong>
            <p>Klik "Tambah Layanan" untuk menambahkan paket layanan baru ke database.</p>
        </div>
    </section>

    <form id="formHapusLayananAdmin" action="" method="POST" style="display:none;">
        @csrf
        @method('DELETE')
    </form>

</div>
@endsection

@push('skrip')
    <script src="{{ asset('assets/js/admin-panel.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.form-hapus-layanan').forEach(function (form) {
                form.addEventListener('submit', function (e) {
                    e.preventDefault();
                    const nama = form.dataset.nama || 'layanan ini';
                    Swal.fire({
                        icon: 'warning',
                        title: 'Hapus Layanan?',
                        text: 'Yakin ingin menghapus layanan "' + nama + '"?',
                        showCancelButton: true,
                        confirmButtonText: 'Ya, Hapus',
                        cancelButtonText: 'Batal',
                        confirmButtonColor: '#E00000',
                        cancelButtonColor: '#6B7280',
                        reverseButtons: true
                    }).then(function (hasil) {
                        if (hasil.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
@endpush
