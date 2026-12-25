@extends('layout.admin')

@section('judul', $judul ?? 'Ubah Data Chatbot')

@section('breadcrumb')
    <li class="sep" aria-hidden="true"><i class="fa-solid fa-chevron-right"></i></li>
    <li><a href="{{ route('admin.chatbot') }}">Kelola Chatbot</a></li>
    <li class="sep" aria-hidden="true"><i class="fa-solid fa-chevron-right"></i></li>
    <li class="aktif" aria-current="page">Ubah Data</li>
@endsection

@section('konten')
<div>
    <div class="ad-judul-halaman">
        <div>
            <h1>UBAH DATA CHATBOT</h1>
            <p>Perbarui pertanyaan atau jawaban pada basis pengetahuan Viz3D Assistant.</p>
        </div>
        <a href="{{ route('admin.chatbot') }}" class="ad-btn garis">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali</span>
        </a>
    </div>

    <section class="ad-kartu" style="width:100%;">
        <form action="{{ route('admin.chatbot.update', $faq->id) }}" method="POST" novalidate>
            @csrf
            @method('PUT')

            <div class="ad-dlg-isi" style="overflow:visible;">
                <div class="ad-field">
                    <label for="pertanyaanChatbotEdit">Pertanyaan (Opsional)</label>
                    <input type="text" id="pertanyaanChatbotEdit" name="pertanyaan"
                           value="{{ old('pertanyaan', $faq->pertanyaan ?? '') }}"
                           placeholder="Contoh: Berapa harga paket 3D Modelling Standard?">
                </div>

                <div class="ad-field">
                    <label for="jawabanChatbotEdit">Jawaban yang diinginkan</label>
                    <textarea id="jawabanChatbotEdit" name="jawaban" style="height:160px;"
                              placeholder="Tuliskan jawaban lengkap yang akan ditampilkan Viz3D Assistant..." required>{{ old('jawaban', $faq->jawaban ?? '') }}</textarea>
                </div>
            </div>

            <div class="ad-dlg-kaki">
                <a href="{{ route('admin.chatbot') }}" class="ad-btn garis">Batal</a>
                <button type="submit" class="ad-btn utama">Simpan Perubahan</button>
            </div>
        </form>
    </section>
</div>
@endsection
