@extends('layout.desainer')

@section('judul', $judul ?? 'Ubah Karya Portofolio')

@section('breadcrumb')
    <li class="sep" aria-hidden="true"><i class="fa-solid fa-chevron-right"></i></li>
    <li><a href="{{ route('desainer.portofolio') }}">Portofolio Saya</a></li>
    <li class="sep" aria-hidden="true"><i class="fa-solid fa-chevron-right"></i></li>
    <li class="aktif" aria-current="page">Ubah Karya</li>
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

    $urlAset = asset($karya->file_karya);
    $namaBerkas = basename($karya->file_karya);
    $is3d = ($karya->tipe_file ?? 'image') === '3d';
    $kategoriAktif = old('kategori', $karya->kategori);
@endphp

@section('konten')
<div id="halamanPortofolio">

    <div class="ad-judul-halaman">
        <div>
            <h1>UBAH KARYA PORTOFOLIO</h1>
            <p>Perbarui rincian atau ganti berkas karya portofolio Anda.</p>
        </div>
        <div class="ad-kontrol">
            <a href="{{ route('desainer.portofolio') }}" class="ad-btn garis">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>
    </div>

    <section class="ad-kartu" style="overflow:hidden;" aria-label="Form Ubah Karya Portofolio">
        <form id="form-ubah"
              action="{{ route('desainer.portofolio.update', $karya->id) }}"
              method="POST"
              enctype="multipart/form-data"
              novalidate>
            @csrf
            @method('PUT')

            <div class="ad-dlg-isi" style="padding:1.5rem 1.75rem;">

            {{-- Kategori (2 kotak pilihan sesuai Wireframe 2) --}}
            <fieldset class="ad-field" data-field="kategori">
                <legend>Kategori</legend>
                <div class="ad-pilihan-dua">
                    <label class="ad-pilih">
                        <input type="radio" name="kategori" value="Desain Grafis"
                               @checked($kategoriAktif === 'Desain Grafis')>
                        <span class="ad-kotak">
                            <i class="fa-solid fa-palette"></i>
                            <span>Desain Grafis</span>
                        </span>
                    </label>
                    <label class="ad-pilih">
                        <input type="radio" name="kategori" value="3D Modelling"
                               @checked($kategoriAktif === '3D Modelling')>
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
                <label for="nama-ubah">Nama Karya</label>
                <input type="text" id="nama-ubah" name="nama" maxlength="90"
                       value="{{ old('nama', $karya->nama_karya) }}"
                       placeholder="Contoh: Poster Festival Musik / Render Interior Dapur">
                <p class="ad-galat" data-galat="nama">@error('nama'){{ $message }}@enderror</p>
            </div>

            {{-- Deskripsi --}}
            <div class="ad-field">
                <label for="deskripsi-ubah">Deskripsi</label>
                <textarea id="deskripsi-ubah" name="deskripsi" maxlength="350" rows="4"
                          placeholder="Jelaskan konsep, teknik, atau detail karya portofolio ini...">{{ old('deskripsi', $karya->deskripsi) }}</textarea>
                <p class="ad-galat" data-galat="deskripsi">@error('deskripsi'){{ $message }}@enderror</p>
            </div>

            {{-- Gambar Atau Hasil render --}}
            <div class="ad-field">
                <span class="ad-lbl">Gambar Atau Hasil render (Opsional jika tidak diganti)</span>
                <label class="ad-unggah" data-zona-unggah>
                    <i class="fa-solid fa-cloud-arrow-up"></i>
                    <span>Klik atau seret gambar / file 3D (.glb) baru ke sini</span>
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

                {{-- Pratinjau Gambar Saat Ini --}}
                <div class="ad-pratinjau" id="kotakGambarSaatIni">
                    <div id="mediaGambarSaatIni">
                        @if ($is3d)
                            <model-viewer src="{{ $urlAset }}" camera-controls auto-rotate></model-viewer>
                        @else
                            <img src="{{ $urlAset }}" alt="{{ $karya->nama_karya }}" id="gambarSaatIni">
                        @endif
                    </div>
                    <div class="ket">
                        <strong>Gambar Saat Ini</strong>
                        <small id="namaGambarSaatIni">{{ $namaBerkas }}</small>
                    </div>
                </div>
            </div>
            </div>

            <div class="ad-dlg-kaki" style="padding:1rem 1.75rem;">
                <a href="{{ route('desainer.portofolio') }}" class="ad-btn garis">Batal</a>
                <button type="submit" class="ad-btn utama">Simpan Perubahan</button>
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
