@php
    $userPemilik = auth()->user();
    $namaPemilik = $userPemilik->name ?? 'Pemilik';
    $inisialPemilik = strtoupper(substr($namaPemilik, 0, 1));
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('judul', 'Panel Pemilik') — Viz3D</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>
<body class="bg-gradasi">
<div class="ad-page">

    {{-- Top bar PANEL PEMILIK sesuai wireframe Proses #14 --}}
    <header class="ad-top">
        <a href="{{ route('pemilik.dashboard') }}" class="ad-logo" title="Panel Pemilik Viz3D">
            <img src="{{ asset('assets/images/Logo.png') }}" alt="Viz3D">
        </a>
        <span class="ad-top-judul">PANEL PEMILIK</span>

        <div class="ad-top-kanan">
            <div class="ad-user">
                <span class="ad-av">{{ $inisialPemilik }}</span>
                <span class="teks">{{ $namaPemilik }}</span>
            </div>

            <form method="POST" action="{{ route('logout') }}" id="formKeluarPemilik" style="margin:0;">
                @csrf
                <button type="button" class="ad-btn garis kecil" id="tombolKeluarPemilik">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </header>

    <div class="ad-layout">
        {{-- Sidebar MENU PEMILIK (5 menu Read-Only) --}}
        <aside class="ad-nav" aria-label="Menu Pemilik">
            <div class="ad-nav-judul">MENU PEMILIK</div>
            <ul>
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
            </ul>
        </aside>

        {{-- Area konten utama (Read-Only) --}}
        <main class="ad-main">
            <nav aria-label="Breadcrumb">
                <ol class="ad-breadcrumb">
                    <li><a href="{{ route('pemilik.dashboard') }}"><i class="fa-solid fa-house"></i> Panel Pemilik</a></li>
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
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var tombolKeluar = document.getElementById('tombolKeluarPemilik');
        var formKeluar = document.getElementById('formKeluarPemilik');
        if (tombolKeluar && formKeluar) {
            tombolKeluar.addEventListener('click', function () {
                Swal.fire({
                    icon: 'warning',
                    title: 'Keluar dari Panel Pemilik?',
                    text: 'Sesi Pemilik akan diakhiri.',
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
                title: @json(session('status')['judul'] ?? 'Informasi'),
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
                title: 'Validasi Filter Gagal',
                html: @json('<ul style="text-align:left;margin:0;padding-left:1.2rem;">' . collect($errors->all())->map(fn ($e) => '<li>' . e($e) . '</li>')->implode('') . '</ul>'),
                background: '#FFCB56',
                color: '#3D2800',
                iconColor: '#3D2800',
                confirmButtonText: 'Mengerti',
                buttonsStyling: false,
                customClass: { confirmButton: 'ad-btn gelap' }
            });
        @endif
    });
</script>
@stack('skrip')
</body>
</html>
