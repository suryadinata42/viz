@extends('layout.admin')

@section('judul', $judul ?? 'Ubah Layanan')

@section('breadcrumb')
    <li class="sep" aria-hidden="true"><i class="fa-solid fa-chevron-right"></i></li>
    <li><a href="{{ route('admin.layanan') }}">Kelola Katalog Layanan</a></li>
    <li class="sep" aria-hidden="true"><i class="fa-solid fa-chevron-right"></i></li>
    <li class="aktif" aria-current="page">Ubah Layanan</li>
@endsection

@section('konten')
<div>
    <div class="ad-judul-halaman">
        <div>
            <h1>UBAH LAYANAN</h1>
            <p>Perbarui informasi paket layanan, harga, atau estimasi pengerjaan pada katalog Viz3D.</p>
        </div>
        <a href="{{ route('admin.layanan') }}" class="ad-btn garis">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali</span>
        </a>
    </div>

    <section class="ad-kartu" style="width:100%;">
        <form action="{{ route('admin.layanan.update', $layanan->id) }}" method="POST" novalidate>
            @csrf
            @method('PUT')

            <div class="ad-dlg-isi" style="overflow:visible;">
                <fieldset class="ad-field">
                    <legend>Kategori</legend>
                    @php $katAktif = old('kategori', $layanan->kategori ?? 'Desain Grafis'); @endphp
                    <div class="ad-pilihan-dua">
                        <label class="ad-pilih">
                            <input type="radio" name="kategori" value="Desain Grafis"
                                   {{ $katAktif === 'Desain Grafis' ? 'checked' : '' }}>
                            <span class="ad-kotak">
                                <i class="fa-solid fa-palette"></i>
                                <span>Desain Grafis</span>
                            </span>
                        </label>
                        <label class="ad-pilih">
                            <input type="radio" name="kategori" value="3D Modelling"
                                   {{ $katAktif === '3D Modelling' ? 'checked' : '' }}>
                            <span class="ad-kotak">
                                <i class="fa-solid fa-cube"></i>
                                <span>3D Modelling</span>
                            </span>
                        </label>
                    </div>
                </fieldset>

                <div class="ad-field">
                    <label for="namaLayananEdit">Nama Layanan</label>
                    <input type="text" id="namaLayananEdit" name="nama"
                           value="{{ old('nama', $layanan->nama_layanan ?? '') }}"
                           placeholder="Contoh: Desain Poster Acara / 3D Interior Ruangan" required>
                </div>

                <div class="ad-field">
                    <label for="deskripsiLayananEdit">Deskripsi</label>
                    <textarea id="deskripsiLayananEdit" name="deskripsi"
                              placeholder="Jelaskan rincian cakupan layanan, format file, dan kuota revisi..." required>{{ old('deskripsi', $layanan->deskripsi ?? '') }}</textarea>
                </div>

                <div class="ad-dua">
                    <div class="ad-field">
                        <label for="hargaLayananEdit">Harga (Rp)</label>
                        <input type="number" id="hargaLayananEdit" name="harga"
                               value="{{ old('harga', $layanan->harga ?? 0) }}"
                               min="1000" step="5000" required>
                    </div>
                    <div class="ad-field">
                        <label for="estimasiLayananEdit">Estimasi (Hari)</label>
                        <input type="number" id="estimasiLayananEdit" name="estimasi"
                               value="{{ old('estimasi', $layanan->estimasi_hari ?? 1) }}"
                               min="1" max="60" required>
                    </div>
                </div>
            </div>

            <div class="ad-dlg-kaki">
                <a href="{{ route('admin.layanan') }}" class="ad-btn garis">Batal</a>
                <button type="submit" class="ad-btn utama">Simpan Perubahan</button>
            </div>
        </form>
    </section>
</div>
@endsection
