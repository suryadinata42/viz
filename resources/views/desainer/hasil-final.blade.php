@extends('layout.desainer')

@section('judul', 'Hasil Final')

@php
    // Data nyata dari MySQL melalui CdesainerHasilFinal@index (S3-3-b)
    $daftarHasilFinal = $daftarHasilFinal ?? [];
    $noFinalTerkirim = session('banner_final_terkirim');

    $finalTerlambat = collect($daftarHasilFinal)->where('terlambat', true)->values();

    $kelasStatusFinal = fn ($st) => match ($st) {
        'Siap Upload Final'    => 'dikerjakan',
        'Menunggu Persetujuan' => 'revisi',
        'SELESAI'              => 'selesai',
        default                => 'menunggu',
    };
@endphp

@section('konten')
<div id="halamanHasilFinalDesainer"
     data-url-upload="{{ url('/desainer/hasil-final/__ID__/unggah') }}"
     data-url-detail="{{ url('/desainer/hasil-final/__ID__/detail') }}">

    <div class="ad-notif-stack" aria-live="polite">
        <div class="ad-notif-float sukses" id="bannerFileFinalTerkirim" role="status" @if (empty($noFinalTerkirim)) hidden @endif>
            <span class="ad-notif-ik"><i class="fa-solid fa-check"></i></span>
            <div class="ad-notif-teks">
                <strong>FILE FINAL TERKIRIM</strong>
                <p id="teksBannerFinalTerkirim">
                    @if (!empty($noFinalTerkirim))
                        File final {{ $noFinalTerkirim }} terupload &amp; notifikasi unduh dikirim ke klien.
                    @else
                        File final terupload &amp; notifikasi unduh dikirim ke klien
                    @endif
                </p>
            </div>
            <button type="button" class="ad-notif-x" id="btnTutupBannerFinal" aria-label="Tutup notifikasi">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    </div>

    <div class="ad-judul-halaman">
        <div>
            <h1>Hasil Final</h1>
            <p>Unggah berkas master hasil final tanpa kompresi (.OBJ, .BLEND, .PSD, .AI, .ZIP, .PNG) untuk pesanan yang telah disetujui klien.</p>
        </div>
    </div>

    @if ($finalTerlambat->count() > 0)
        <div class="ad-info peringatan" id="bannerPeringatanDeadlineFinal" role="alert" style="background:#fffbeb;border:1px solid #fde68a;border-left:4px solid #d97706;">
            <i class="fa-regular fa-bell" style="color:#d97706;"></i>
            <div>
                <strong style="color:#92400e;">PERINGATAN DEADLINE OTOMATIS</strong>
                <div style="font-size:.86rem;color:#78350f;">
                    Terdapat <strong>{{ $finalTerlambat->count() }} pesanan siap final</strong> melewati batas waktu
                    ({{ $finalTerlambat->pluck('no_pesanan')->implode(', ') }}). Segera unggah file final agar status menjadi SELESAI.
                </div>
            </div>
            <div style="display:flex;align-items:center;gap:.45rem;margin-left:auto;flex-shrink:0;">
                <button type="button" class="ad-btn garis kecil" id="btnFilterTerlambatFinal">Lihat Terlambat</button>
                <button type="button" class="ad-notif-x" id="btnTutupPeringatanDeadline" aria-label="Tutup peringatan deadline" title="Tutup peringatan" style="color:#92400e;">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </div>
    @endif

    <section class="ad-kartu" aria-label="Daftar Pesanan Hasil Final">
        <div class="ad-toolbar">
            <div class="ad-cari">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="search" id="cariHasilFinal"
                       placeholder="Cari No. Pesanan, layanan, nama proyek, atau klien...">
            </div>

            <select class="ad-saring" id="filterStatusFinal" aria-label="Filter Status Hasil Final">
                <option value="Semua">Status: Semua</option>
                <option value="Siap Upload Final">Siap Upload Final</option>
                <option value="Menunggu Persetujuan">Menunggu Persetujuan</option>
                <option value="SELESAI">SELESAI</option>
                <option value="Terlambat">Melewati Deadline</option>
            </select>

            <span class="ad-hitung" id="labelTotalFinal">
                Total Tugas: <strong>{{ count($daftarHasilFinal) }}</strong>
            </span>
        </div>

        <div class="ad-tabel-wrap">
            <table class="ad-tabel" id="tabelHasilFinal">
                <thead>
                    <tr>
                        <th>No. Pesanan</th>
                        <th>Layanan &amp; Klien</th>
                        <th>Deadline</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($daftarHasilFinal as $item)
                        <tr class="{{ $item['terlambat'] ? 'lewat' : '' }}"
                            data-id="{{ $item['id'] }}"
                            data-no="{{ $item['no_pesanan'] }}"
                            data-layanan="{{ $item['layanan'] }}"
                            data-proyek="{{ $item['nama_proyek'] }}"
                            data-klien="{{ $item['klien'] }}"
                            data-deadline="{{ $item['deadline'] }}"
                            data-terlambat="{{ $item['terlambat'] ? '1' : '0' }}"
                            data-status="{{ $item['status'] }}"
                            data-disetujui="{{ $item['disetujui'] ? '1' : '0' }}"
                            data-lunas="{{ $item['bayar_lunas'] ? '1' : '0' }}"
                            data-ket-syarat="{{ $item['ket_syarat'] }}"
                            data-catatan-final="{{ $item['catatan_final'] ?? '' }}">
                            <td>
                                <strong style="font-variant-numeric:tabular-nums;">{{ $item['no_pesanan'] }}</strong>
                            </td>
                            <td>
                                <div style="font-size:.78rem;color:#6b7280;font-weight:500;">{{ $item['layanan'] }}</div>
                                <div style="font-weight:600;color:#111827;">{{ $item['nama_proyek'] }}</div>
                                <div style="font-size:.82rem;color:#4b5563;margin-top:.12rem;">
                                    <i class="fa-regular fa-user" style="font-size:.74rem;margin-right:.25rem;color:#9ca3af;"></i>
                                    {{ $item['klien'] }}
                                    @if (!$item['disetujui'] || !$item['bayar_lunas'])
                                        <span class="ad-tag-syarat belum">Belum Disetujui / Belum Lunas</span>
                                    @else
                                        <span class="ad-tag-syarat ok">Disetujui &amp; Lunas</span>
                                    @endif
                                </div>
                            </td>
                            <td class="deadline">
                                <span style="font-weight:500;">{{ $item['deadline'] }}</span>
                                @if ($item['terlambat'])
                                    <div>
                                        <span class="ad-badge-telat">
                                            <i class="fa-solid fa-clock"></i> Terlambat
                                        </span>
                                    </div>
                                @endif
                            </td>
                            <td data-sel-status-final>
                                <span class="ad-lencana {{ $kelasStatusFinal($item['status']) }}">
                                    {{ $item['status'] }}
                                </span>
                            </td>
                            <td>
                                <div class="ad-aksi">
                                    <button type="button"
                                            class="ad-btn {{ $item['status'] === 'SELESAI' ? 'garis' : 'utama' }} kecil"
                                            data-buka-upload-final>
                                        <i class="fa-solid fa-cloud-arrow-up"></i>
                                        <span>{{ $item['status'] === 'SELESAI' ? 'Upload Ulang Final' : 'Upload Hasil Final' }}</span>
                                    </button>
                                    @if (!empty($item['ada_file_final']))
                                        <a href="{{ route('desainer.hasil-final.unduh', $item['id']) }}"
                                           class="ad-btn garis kecil" title="Unduh File Final Terunggah">
                                            <i class="fa-solid fa-download"></i>
                                            <span>Unduh</span>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="ad-kosong" id="kosongHasilFinal" hidden>
                <i class="fa-regular fa-folder-open"></i>
                <p>Tidak ada pesanan yang sesuai dengan pencarian atau filter status.</p>
            </div>
        </div>
    </section>

    <dialog class="ad-dlg" id="dlgUploadFinal" aria-labelledby="judulDlgUploadFinal">
        <form id="formUploadFinal" action="#" method="POST" enctype="multipart/form-data" novalidate>
            @csrf
            <div class="ad-dlg-kepala">
                <h2 id="judulDlgUploadFinal">Upload FILE FINAL (<span id="fnNo">-</span>)</h2>
                <button type="button" class="ad-tutup" data-tutup-dlg-final="dlgUploadFinal" aria-label="Tutup">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="ad-dlg-isi">
                <div class="ad-rev-meta">
                    <div>
                        <span class="lbl">Layanan</span>
                        <strong id="fnLayanan">-</strong>
                    </div>
                    <div>
                        <span class="lbl">Klien</span>
                        <strong id="fnKlien">-</strong>
                    </div>
                    <div>
                        <span class="lbl">Nama</span>
                        <strong id="fnProyek">-</strong>
                    </div>
                    <div>
                        <span class="lbl">Deadline</span>
                        <strong id="fnDeadline">-</strong>
                    </div>
                    <div>
                        <span class="lbl">Persetujuan Klien</span>
                        <strong id="fnPersetujuan" style="color:#047857;">Disetujui Klien</strong>
                    </div>
                    <div>
                        <span class="lbl">Pembayaran</span>
                        <strong id="fnPembayaran" style="color:#047857;">Terverifikasi Lunas</strong>
                    </div>
                </div>

                <div class="ad-field">
                    <label>Upload File Final (Tanpa Kompresi — Maks. 2 GB)</label>
                    <label class="ad-unggah" id="zonaUnggahFinal">
                        <i class="fa-solid fa-cloud-arrow-up"></i>
                        <span id="labelZonaFinal">Klik atau seret file final tanpa kompresi ke sini</span>
                        <small>Format didukung: .OBJ, .FBX, .BLEND, .GLB, .PSD, .AI, .ZIP, .RAR, .PNG, .PDF (Maks. 2 GB)</small>
                        <input type="file" id="inputFileFinal" name="file_final[]" multiple
                               accept=".obj,.fbx,.blend,.glb,.gltf,.stl,.psd,.ai,.eps,.svg,.zip,.rar,.7z,.png,.jpg,.jpeg,.webp,.pdf" class="ad-sr">
                    </label>
                </div>

                <ul class="ad-final-list" id="daftarBerkasFinal" hidden></ul>

                <div class="ad-final-terputus" id="kotakKoneksiTerputus" hidden>
                    <div class="teks">
                        <i class="fa-solid fa-wifi"></i>
                        <div>
                            <strong>Koneksi Terputus saat Unggah (60%)</strong>
                            <small>Unggahan terjeda otomatis. Klik tombol di kanan untuk melanjutkan tanpa mengulang dari awal.</small>
                        </div>
                    </div>
                    <button type="button" class="ad-btn utama kecil" id="btnLanjutkanUnggahan">
                        <i class="fa-solid fa-play"></i>
                        <span>Lanjutkan Unggahan</span>
                    </button>
                </div>

                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:.7rem;font-size:.88rem;">
                    <span style="color:#6b7280;font-weight:500;">Preview</span>
                    <button type="button" class="ad-btn garis kecil" id="btnPreviewFinal" disabled>
                        <i class="fa-regular fa-eye"></i>
                        <span>Lihat Preview</span>
                    </button>
                </div>

                <div style="margin-bottom:1rem;">
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:.35rem;font-size:.84rem;">
                        <span style="color:#6b7280;font-weight:500;">Progres Unggah</span>
                        <strong id="teksProgresFinal">0 %</strong>
                    </div>
                    <progress class="ad-progres" id="barProgresFinal" value="0" max="100"></progress>
                </div>

                <div class="ad-field" style="margin-bottom:0;">
                    <label for="catatanFinalKlien">Catatan Penyerahan untuk Klien (Opsional)</label>
                    <textarea id="catatanFinalKlien" name="catatan_final" rows="3"
                              placeholder="Tuliskan keterangan penyerahan file master atau panduan membuka file 3D/PSD..."></textarea>
                </div>
            </div>

            <div class="ad-dlg-kaki">
                <button type="button" class="ad-btn garis" data-tutup-dlg-final="dlgUploadFinal">Kembali</button>
                <button type="submit" class="ad-btn utama" id="btnKirimFinal">Kirim</button>
            </div>
        </form>
    </dialog>

</div>
@endsection

@push('skrip')
    <script src="{{ asset('assets/js/desainer-hasil-final.js') }}"></script>
@endpush
