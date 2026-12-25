@extends('layout.admin')

@section('judul', $judul ?? 'Tambah Layanan')

@section('breadcrumb')
    <li class="sep" aria-hidden="true"><i class="fa-solid fa-chevron-right"></i></li>
    <li><a href="{{ route('admin.layanan') }}">Kelola Katalog Layanan</a></li>
    <li class="sep" aria-hidden="true"><i class="fa-solid fa-chevron-right"></i></li>
    <li class="aktif" aria-current="page">Tambah Layanan</li>
@endsection

@section('konten')
<div>
    <div class="ad-judul-halaman">
        <div>
            <h1>TAMBAH LAYANAN</h1>
            <p>Tambahkan paket layanan Desain Grafis atau 3D Modelling baru ke katalog Viz3D.</p>
        </div>
        <a href="{{ route('admin.layanan') }}" class="ad-btn garis">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali</span>
        </a>
    </div>

    <section class="ad-kartu" style="width:100%;">
        <form action="{{ route('admin.layanan.simpan') }}" method="POST" novalidate>
            @csrf

            <div class="ad-dlg-isi" style="overflow:visible;">
                <div class="ad-field">
                    <label for="kodeLayananOtomatis">ID Layanan (Otomatis)</label>
                    <input type="text" id="kodeLayananOtomatis" value="{{ $kodeLayanan }}" readonly>
                </div>

                <fieldset class="ad-field">
                    <legend>Kategori</legend>
                    <div class="ad-pilihan-dua">
                        <label class="ad-pilih">
                            <input type="radio" name="kategori" value="Desain Grafis"
                                   {{ old('kategori', 'Desain Grafis') === 'Desain Grafis' ? 'checked' : '' }}>
                            <span class="ad-kotak">
                                <i class="fa-solid fa-palette"></i>
                                <span>Desain Grafis</span>
                            </span>
                        </label>
                        <label class="ad-pilih">
                            <input type="radio" name="kategori" value="3D Modelling"
                                   {{ old('kategori') === '3D Modelling' ? 'checked' : '' }}>
                            <span class="ad-kotak">
                                <i class="fa-solid fa-cube"></i>
                                <span>3D Modelling</span>
                            </span>
                        </label>
                    </div>
                </fieldset>

                <div class="ad-field">
                    <label for="namaLayananTambah">Nama Layanan</label>
                    <input type="text" id="namaLayananTambah" name="nama" value="{{ old('nama') }}"
                           placeholder="Contoh: Desain Poster Acara / 3D Interior Ruangan" required>
                </div>

                <div class="ad-field">
                    <label for="deskripsiLayananTambah">Deskripsi</label>
                    <textarea id="deskripsiLayananTambah" name="deskripsi"
                              placeholder="Jelaskan rincian cakupan layanan, format file, dan kuota revisi..." required>{{ old('deskripsi') }}</textarea>
                </div>

                <div class="ad-dua">
                    <div class="ad-field">
                        <label for="hargaLayananTambah">Harga (Rp)</label>
                        <input type="number" id="hargaLayananTambah" name="harga" value="{{ old('harga') }}"
                               min="1000" step="5000" placeholder="175000" required>
                    </div>
                    <div class="ad-field">
                        <label for="estimasiLayananTambah">Estimasi (Hari)</label>
                        <input type="number" id="estimasiLayananTambah" name="estimasi" value="{{ old('estimasi') }}"
                               min="1" max="60" placeholder="3" required>
                    </div>
                </div>
            </div>

            <div class="ad-dlg-kaki">
                <a href="{{ route('admin.layanan') }}" class="ad-btn garis">Batal</a>
                <button type="submit" class="ad-btn utama">Simpan</button>
            </div>
        </form>
    </section>
</div>
@endsection
