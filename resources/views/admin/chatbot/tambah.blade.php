@extends('layout.admin')

@section('judul', $judul ?? 'Tambah Data Chatbot')

@section('breadcrumb')
    <li class="sep" aria-hidden="true"><i class="fa-solid fa-chevron-right"></i></li>
    <li><a href="{{ route('admin.chatbot') }}">Kelola Chatbot</a></li>
    <li class="sep" aria-hidden="true"><i class="fa-solid fa-chevron-right"></i></li>
    <li class="aktif" aria-current="page">Tambah Data</li>
@endsection

@section('konten')
<div>
    <div class="ad-judul-halaman">
        <div>
            <h1>TAMBAH DATA CHATBOT</h1>
            <p>Tambahkan pertanyaan dan jawaban baru ke basis pengetahuan Viz3D Assistant.</p>
        </div>
        <a href="{{ route('admin.chatbot') }}" class="ad-btn garis">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali</span>
        </a>
    </div>

    <section class="ad-kartu" style="width:100%;">
        <form action="{{ route('admin.chatbot.simpan') }}" method="POST" novalidate>
            @csrf

            <div class="ad-dlg-isi" style="overflow:visible;">
                <div class="ad-field">
                    <label for="pertanyaanChatbotTambah">Pertanyaan (Opsional)</label>
                    <input type="text" id="pertanyaanChatbotTambah" name="pertanyaan" value="{{ old('pertanyaan') }}"
                           placeholder="Contoh: Berapa harga paket 3D Modelling Standard?">
                </div>

                <div class="ad-field">
                    <label for="jawabanChatbotTambah">Jawaban yang diinginkan</label>
                    <textarea id="jawabanChatbotTambah" name="jawaban" style="height:160px;"
                              placeholder="Tuliskan jawaban lengkap yang akan ditampilkan Viz3D Assistant..." required>{{ old('jawaban') }}</textarea>
                </div>
            </div>

            <div class="ad-dlg-kaki">
                <a href="{{ route('admin.chatbot') }}" class="ad-btn garis">Batal</a>
                <button type="submit" class="ad-btn utama">Simpan</button>
            </div>
        </form>
    </section>
</div>
@endsection
