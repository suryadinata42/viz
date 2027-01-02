@php
    $userAktif = \Illuminate\Support\Facades\Auth::user();
    $level = strtolower((string) ($userAktif->level ?? ''));
    if (!in_array($level, ['admin', 'desainer', 'pemilik'], true)) {
        $level = Request::is('desainer*') ? 'desainer' : (Request::is('pemilik*') ? 'pemilik' : 'admin');
    }

    $namaUser = match ($level) {
        'desainer' => $profilNav['nama'] ?? $userAktif->name ?? 'Desainer',
        'pemilik'  => $userAktif->name ?? 'Pemilik',
        default    => $adminNav['nama'] ?? $userAktif->name ?? 'Admin',
    };
    $inisialUser = strtoupper(substr($namaUser, 0, 1));
    $statusDesainer = $profilNav['status'] ?? $userAktif->status_ketersediaan ?? 'Tersedia';

    $judulPanel = match ($level) {
        'desainer' => 'Panel Desainer',
        'pemilik'  => 'Panel Pemilik',
        default    => 'Panel Admin',
    };
    $labelMenu = match ($level) {
        'desainer' => 'MENU DESAINER',
        'pemilik'  => 'MENU PEMILIK',
        default    => 'MENU ADMIN',
    };
    $ruteRoot = match ($level) {
        'desainer' => route('desainer.portofolio'),
        'pemilik'  => route('pemilik.dashboard'),
        default    => route('admin.layanan'),
    };
    $ruteLogo = $level === 'pemilik' ? route('pemilik.dashboard') : route('publik.beranda');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('judul', $judulPanel) — Viz3D</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
    @if ($level !== 'pemilik')
        <script type="module" src="https://ajax.googleapis.com/ajax/libs/model-viewer/3.5.0/model-viewer.min.js"></script>
    @endif
</head>
<body class="bg-gradasi">
<div class="ad-page">

    <header class="ad-top">
        <a href="{{ $ruteLogo }}" class="ad-logo" title="Viz3D">
            <img src="{{ asset('assets/images/Logo.png') }}" alt="Viz3D">
        </a>
        <span class="ad-top-judul">{{ $judulPanel }}</span>

        <div class="ad-top-kanan">
            <div class="ad-user">
                <span class="ad-av">{{ $inisialUser }}</span>
                <span class="teks">{{ $namaUser }}</span>
                @if ($level === 'desainer')
                    <span id="statusNav" class="ad-titik {{ strtolower($statusDesainer) === 'tersedia' ? 'aktif' : 'mati' }}">{{ $statusDesainer }}</span>
                @endif
            </div>

            <form id="formLogoutPanel" action="{{ route('logout') }}" method="POST" style="margin:0;">
                @csrf
                <button type="button" class="ad-btn garis kecil" id="tombolKeluarPanel">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </header>

    <div class="ad-layout">
        <aside class="ad-nav" aria-label="{{ $labelMenu }}">
            <div class="ad-nav-judul">{{ $labelMenu }}</div>
            <ul>
                @if ($level === 'admin')
                    <li>
                        <a href="{{ route('admin.layanan') }}"
                           @if(Request::routeIs('admin.layanan*')) aria-current="page" @endif>
                            <i class="fa-solid fa-layer-group"></i>
                            <span>Layanan</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.portofolio') }}"
                           @if(Request::routeIs('admin.portofolio')) aria-current="page" @endif>
                            <i class="fa-solid fa-images"></i>
                            <span>Portofolio</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.chatbot') }}"
                           @if(Request::routeIs('admin.chatbot*')) aria-current="page" @endif>
                            <i class="fa-solid fa-robot"></i>
                            <span>Chatbot</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.verifikasi-desainer') }}"
                           @if(Request::routeIs('admin.verifikasi-desainer')) aria-current="page" @endif>
                            <i class="fa-solid fa-user-check"></i>
                            <span>Verifikasi Desainer</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.akun-desainer') }}"
                           @if(Request::routeIs('admin.akun-desainer')) aria-current="page" @endif>
                            <i class="fa-solid fa-users-gear"></i>
                            <span>Kelola Akun Desainer</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.pesanan') }}"
                           @if(Request::routeIs('admin.pesanan*')) aria-current="page" @endif>
                            <i class="fa-solid fa-box-open"></i>
                            <span>Pesanan</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.komplain') }}"
                           @if(Request::routeIs('admin.komplain*')) aria-current="page" @endif>
                            <i class="fa-solid fa-triangle-exclamation"></i>
                            <span>Komplain</span>
                        </a>
                    </li>
                @elseif ($level === 'desainer')
                    <li>
                        <a href="{{ route('desainer.portofolio') }}"
                           @if(Request::routeIs('desainer.portofolio*')) aria-current="page" @endif>
                            <i class="fa-solid fa-images"></i>
                            <span>Portofolio Saya</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('desainer.tugas') }}"
                           @if(Request::routeIs('desainer.tugas', 'desainer.tugas.detail')) aria-current="page" @endif>
                            <i class="fa-solid fa-list-check"></i>
                            <span>Tugas</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('desainer.revisi') }}"
                           @if(Request::routeIs('desainer.revisi')) aria-current="page" @endif>
                            <i class="fa-solid fa-rotate"></i>
                            <span>Revisi</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('desainer.hasil-final') }}"
                           @if(Request::routeIs('desainer.hasil-final')) aria-current="page" @endif>
                            <i class="fa-solid fa-cloud-arrow-up"></i>
                            <span>Hasil Final</span>
                        </a>
                    </li>
                @else
                    <li>
                        <a href="{{ route('pemilik.dashboard') }}"
                           @if(Request::routeIs('pemilik.dashboard')) aria-current="page" @endif>
                            <i class="fa-solid fa-chart-line"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('pemilik.pemesanan') }}"
                           @if(Request::routeIs('pemilik.pemesanan*')) aria-current="page" @endif>
                            <i class="fa-solid fa-file-lines"></i>
                            <span>Laporan Pemesanan</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('pemilik.keuangan') }}"
                           @if(Request::routeIs('pemilik.keuangan*')) aria-current="page" @endif>
                            <i class="fa-solid fa-wallet"></i>
                            <span>Laporan Keuangan</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('pemilik.proyek') }}"
                           @if(Request::routeIs('pemilik.proyek*')) aria-current="page" @endif>
                            <i class="fa-solid fa-diagram-project"></i>
                            <span>Status Proyek</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('pemilik.komplain') }}"
                           @if(Request::routeIs('pemilik.komplain*')) aria-current="page" @endif>
                            <i class="fa-solid fa-clock-rotate-left"></i>
                            <span>Riwayat Komplain</span>
                        </a>
                    </li>
                @endif
            </ul>
        </aside>

        <main class="ad-main">
            <nav aria-label="Breadcrumb">
                <ol class="ad-breadcrumb">
                    <li><a href="{{ $ruteRoot }}"><i class="fa-solid fa-house"></i> {{ $judulPanel }}</a></li>
                    @hasSection('breadcrumb')
                        @yield('breadcrumb')
                    @else
                        <li class="sep" aria-hidden="true"><i class="fa-solid fa-chevron-right"></i></li>
                        <li class="aktif" aria-current="page">@yield('judul', 'Dashboard')</li>
                    @endif
                </ol>
            </nav>
            @yield('konten')
        </main>
    </div>

    <div class="ad-toast-wrap" id="{{ $level === 'desainer' ? 'wadahToast' : 'wadahToastAdmin' }}" aria-live="polite"></div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var tombolKeluar = document.getElementById('tombolKeluarPanel');
        var formKeluar = document.getElementById('formLogoutPanel');
        if (tombolKeluar && formKeluar) {
            tombolKeluar.addEventListener('click', function () {
                Swal.fire({
                    icon: 'warning',
                    title: @json('Keluar dari ' . $judulPanel . '?'),
                    text: 'Sesi Anda akan diakhiri.',
                    background: '#FFCB56', color: '#3D2800', iconColor: '#3D2800',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Keluar', cancelButtonText: 'Batal',
                    reverseButtons: true, buttonsStyling: false,
                    customClass: { confirmButton: 'ad-btn gelap', cancelButton: 'ad-btn garis' }
                }).then(function (hasil) {
                    if (hasil.isConfirmed) {
                        formKeluar.submit();
                    }
                });
            });
        }

        @if (session('status'))
            Swal.fire({
                icon: @json(session('status')['icon'] ?? 'success'),
                title: @json(session('status')['judul'] ?? 'Berhasil'),
                text: @json(session('status')['pesan'] ?? ''),
                background: @json((session('status')['icon'] ?? 'success') === 'success' ? '#9FED72' : '#FFCB56'),
                color: @json((session('status')['icon'] ?? 'success') === 'success' ? '#143601' : '#3D2800'),
                iconColor: @json((session('status')['icon'] ?? 'success') === 'success' ? '#143601' : '#3D2800'),
                confirmButtonText: 'Oke',
                buttonsStyling: false,
                customClass: { confirmButton: 'ad-btn gelap' }
            });
        @endif

        @if ($errors->any())
            Swal.fire({
                icon: 'warning',
                title: 'Validasi Gagal',
                html: @json('<ul style="text-align:left;margin:0;padding-left:1.2rem;">' . collect($errors->all())->map(fn ($e) => '<li>' . e($e) . '</li>')->implode('') . '</ul>'),
                background: '#FFCB56',
                color: '#3D2800',
                iconColor: '#3D2800',
                confirmButtonText: 'Perbaiki',
                buttonsStyling: false,
                customClass: { confirmButton: 'ad-btn gelap' }
            });
        @endif
    });
</script>
@stack('skrip')
</body>
</html>
