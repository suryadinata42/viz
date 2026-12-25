@extends('layout.desainer')

@section('judul', $judul ?? 'Tambah Karya Portofolio')

@section('breadcrumb')
    <li class="sep" aria-hidden="true"><i class="fa-solid fa-chevron-right"></i></li>
    <li><a href="{{ route('desainer.portofolio') }}">Portofolio Saya</a></li>
    <li class="sep" aria-hidden="true"><i class="fa-solid fa-chevron-right"></i></li>
    <li class="aktif" aria-current="page">Tambah Karya</li>
@endsection

@php
    $profilSession = session('profil_desainer');
    if (!empty($profilDesainer)) {
        $profilNav = [
            'nama'   => $profilDesainer->nama ?? (auth()->user()->name ?? 'Raka Pratama'),
            'status' => $profilDesainer->status_ketersediaan ?? 'Tersedia',
        ];
    } elseif (is_array($profilSession)) {
        $profilNav = [
            'nama'   => $profilSession['nama'] ?? (auth()->user()->name ?? 'Raka Pratama'),
            'status' => $profilSession['status'] ?? 'Tersedia',
        ];
    } else {
        $profilNav = [
            'nama'   => auth()->user()->name ?? 'Raka Pratama',
            'status' => 'Tersedia',
        ];
    }
@endphp

@section('konten')
<div id="halamanPortofolio">

    <div class="ad-judul-halaman">
        <div>
            <h1>TAMBAH KARYA PORTOFOLIO</h1>
            <p>Unggah karya Desain Grafis atau 3D Modelling terbaru ke galeri portofolio Anda.</p>
        </div>
        <div class="ad-kontrol">
            <a href="{{ route('desainer.portofolio') }}" class="ad-btn garis">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>
    </div>

    <section class="ad-kartu" style="overflow:hidden;" aria-label="Form Tambah Karya Portofolio">
        <form id="form-tambah"
              action="{{ route('desainer.portofolio.simpan') }}"
              method="POST"
              enctype="multipart/form-data"
              novalidate>
            @csrf

            <div class="ad-dlg-isi" style="padding:1.5rem 1.75rem;">

            {{-- Kategori (2 kotak pilihan sesuai Wireframe 2) --}}
            <fieldset class="ad-field" data-field="kategori">
                <legend>Kategori</legend>
                <div class="ad-pilihan-dua">
                    <label class="ad-pilih">
                        <input type="radio" name="kategori" value="Desain Grafis"
                               @checked(old('kategori', 'Desain Grafis') === 'Desain Grafis')>
                        <span class="ad-kotak">
                            <i class="fa-solid fa-palette"></i>
                            <span>Desain Grafis</span>
                        </span>
                    </label>
                    <label class="ad-pilih">
                        <input type="radio" name="kategori" value="3D Modelling"
                               @checked(old('kategori') === '3D Modelling')>
                        <span class="ad-kotak">
                            <i class="fa-solid fa-cube"></i>
                            <span>3D Modelling</span>
                        </span>
                    </label>
                </div>
                <p class="ad-galat" data-galat="kategori">@error('kategori'){{ $message }}@enderror</p>
            </fieldset>

            {{-- Nama Karya --}}
            <div class="ad-field">
                <label for="nama-tambah">Nama Karya</label>
                <input type="text" id="nama-tambah" name="nama" maxlength="90"
                       value="{{ old('nama') }}"
                       placeholder="Contoh: Poster Festival Musik / Render Interior Dapur">
                <p class="ad-galat" data-galat="nama">@error('nama'){{ $message }}@enderror</p>
            </div>

            {{-- Deskripsi --}}
            <div class="ad-field">
                <label for="deskripsi-tambah">Deskripsi</label>
                <textarea id="deskripsi-tambah" name="deskripsi" maxlength="350" rows="4"
                          placeholder="Jelaskan konsep, teknik, atau detail karya portofolio ini...">{{ old('deskripsi') }}</textarea>
                <p class="ad-galat" data-galat="deskripsi">@error('deskripsi'){{ $message }}@enderror</p>
            </div>

            {{-- Gambar Atau Hasil render --}}
            <div class="ad-field">
                <span class="ad-lbl">Gambar Atau Hasil render</span>
                <label class="ad-unggah" data-zona-unggah>
                    <i class="fa-solid fa-cloud-arrow-up"></i>
                    <span>Klik atau seret gambar / file 3D (.glb) ke sini</span>
                    <small>Mendukung PNG, JPG, WEBP, SVG, atau model 3D (.GLB)</small>
                    <input type="file" name="gambar" accept="image/*,.glb,model/gltf-binary" class="ad-sr">
                </label>
                <p class="ad-galat" data-galat="gambar">@error('gambar'){{ $message }}@enderror</p>

                {{-- Pratinjau file baru yang dipilih --}}
                <div class="ad-pratinjau" data-pratinjau-baru hidden>
                    <div data-media-baru></div>
                    <div class="ket">
                        <strong data-nama-baru>-</strong>
                        <small data-ukuran-baru>File baru siap disimpan</small>
                    </div>
                    <button type="button" class="ad-ikon" data-hapus-file title="Batalkan file baru">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            </div>
            </div>

            <div class="ad-dlg-kaki" style="padding:1rem 1.75rem;">
                <a href="{{ route('desainer.portofolio') }}" class="ad-btn garis">Batal</a>
                <button type="submit" class="ad-btn utama">Simpan</button>
            </div>
        </form>
    </section>

</div>
@endsection

@push('skrip')
    <script src="{{ asset('assets/js/desainer-portofolio.js') }}"></script>

    @if ($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    icon: 'warning',
                    title: 'Validasi Gagal',
                    html: @json(implode('<br>', $errors->all())),
                    background: '#FFCB56',
                    color: '#3D2800',
                    iconColor: '#3D2800',
                    confirmButtonText: 'Mengerti',
                    buttonsStyling: false,
                    customClass: { confirmButton: 'ad-btn gelap' }
                });
            });
        </script>
    @endif
@endpush
