@extends('layout.admin')

@section('judul', 'Kelola Chatbot')

@php
    // Data Status & Tanya Jawab ChatBot dari Basis Data (S2-3-a & S2-3-b)
    $statusChatbot = [
        'aktif' => isset($statusChatbotDb) ? (bool) $statusChatbotDb->is_aktif : true,
        'waktu' => isset($statusChatbotDb->updated_at)
            ? tanggalIndo($statusChatbotDb->updated_at, true)
            : '-',
    ];

    $daftarFaqAdmin = collect($daftarFaqDb ?? [])->map(function ($row) {
        return [
            'id'         => $row->id,
            'pertanyaan' => $row->pertanyaan ?? '-',
            'jawaban'    => $row->jawaban ?? '-',
            'waktu'      => isset($row->updated_at)
                ? tanggalIndo($row->updated_at, true)
                : '-',
        ];
    })->all();
@endphp

@section('konten')
<div id="halamanAdminChatbot">

    {{-- Header Halaman sesuai Wireframe 1 Tengah Kiri --}}
    <div class="ad-judul-halaman">
        <div>
            <h1>KELOLA Chatbot</h1>
            <p>Atur status operasional Viz3D Assistant dan kelola basis pengetahuan tanya jawab otomatis.</p>
        </div>
    </div>

    {{-- ===== Kartu Kontrol Status Chatbot (S2-3-b) ===== --}}
    <section class="ad-kartu ad-status" aria-labelledby="judulStatusChatbot">
        <div class="ad-status-ikon">
            <i class="fa-solid fa-robot"></i>
        </div>
        <div class="ad-status-info">
            <h2 id="judulStatusChatbot">
                <span>Status :</span>
                <span id="badgeStatusChatbot"
                      data-aktif="{{ $statusChatbot['aktif'] ? '1' : '0' }}"
                      class="ad-titik {{ $statusChatbot['aktif'] ? 'aktif' : 'mati' }}">
                    {{ $statusChatbot['aktif'] ? 'Aktif' : 'Nonaktif' }}
                </span>
            </h2>
            <p id="ketStatusChatbot">
                @if ($statusChatbot['aktif'])
                    Viz3D Assistant saat ini dapat diakses oleh Pengunjung &amp; Klien untuk konsultasi paket layanan.
                @else
                    Viz3D Assistant sedang dinonaktifkan sementara — bilah chat cepat &amp; halaman Assistant dalam mode nonaktif.
                @endif
            </p>
            <small class="text-secondary d-block mt-1">
                Terakhir diperbarui: <strong id="waktuStatusChatbot">{{ $statusChatbot['waktu'] }}</strong>
            </small>
        </div>
        <form id="formToggleStatusChatbot" action="{{ route('admin.chatbot.toggle') }}" method="POST" style="margin:0;">
            @csrf
            @method('PUT')
            <button type="button" class="ad-btn garis" id="btnToggleStatusChatbot">
                <i class="fa-solid fa-power-off"></i>
                <span>{{ $statusChatbot['aktif'] ? 'Nonaktifkan' : 'Aktifkan' }}</span>
            </button>
        </form>
    </section>

    {{-- ===== Tabel Data Tanya Jawab (S2-3-a) ===== --}}
    <section class="ad-kartu" aria-labelledby="judulDataTanyaJawab">
        <div class="ad-kartu-kepala">
            <div>
                <h2 id="judulDataTanyaJawab">Data Tanya Jawab</h2>
                <p>Daftar pertanyaan/kata kunci beserta jawaban yang disiapkan untuk ChatBot.</p>
            </div>
            <a href="{{ route('admin.chatbot.tambah') }}" class="ad-btn utama">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Data</span>
            </a>
        </div>

        <div class="ad-toolbar">
            <div class="ad-cari">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="search" id="cariFaqAdmin" placeholder="Cari pertanyaan atau isi jawaban..." autocomplete="off">
            </div>

            <span class="ad-hitung">Total Tanya Jawab: <strong id="totalFaqAdmin">{{ count($daftarFaqAdmin) }}</strong></span>
        </div>

        <div class="ad-tabel-wrap">
            <table class="ad-tabel" id="tabelFaqAdmin">
                <thead>
                    <tr>
                        <th>Pertanyaan (Opsional)</th>
                        <th>Jawaban yang diinginkan</th>
                        <th>Diperbarui (Timestamp)</th>
                        <th class="aksi">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tbodyFaqAdmin">
                    @foreach ($daftarFaqAdmin as $d)
                        <tr data-id="{{ $d['id'] }}"
                            data-pertanyaan="{{ $d['pertanyaan'] }}"
                            data-jawaban="{{ $d['jawaban'] }}"
                            data-url-hapus="{{ route('admin.chatbot.hapus', $d['id']) }}">
                            <td class="tanya" data-label="Pertanyaan">
                                <strong>{{ $d['pertanyaan'] }}</strong>
                            </td>
                            <td class="jawab" data-label="Jawaban">
                                <span>{{ $d['jawaban'] }}</span>
                            </td>
                            <td class="angka" data-label="Diperbarui">
                                {{ $d['waktu'] }}
                            </td>
                            <td class="aksi" data-label="Aksi">
                                <a href="{{ route('admin.chatbot.edit', $d['id']) }}" class="ad-btn garis kecil">Ubah</a>
                                <button type="button" class="ad-btn garis kecil" data-aksi-faq="hapus">Hapus</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="ad-kosong" id="kosongFaqAdmin" @if(count($daftarFaqAdmin) > 0) hidden @endif>
            <i class="fa-solid fa-comments"></i>
            <strong>Belum ada data tanya jawab</strong>
            <p>Klik "Tambah Data" untuk menambahkan pertanyaan &amp; jawaban ke basis pengetahuan ChatBot.</p>
        </div>
    </section>

    {{-- Form Tersembunyi untuk Hapus FAQ Chatbot ke Database (DELETE) --}}
    <form id="formHapusFaqAdmin" action="" method="POST" style="display:none;">
        @csrf
        @method('DELETE')
    </form>

</div>
@endsection

@push('skrip')
    <script src="{{ asset('assets/js/admin-panel.js') }}"></script>
@endpush
