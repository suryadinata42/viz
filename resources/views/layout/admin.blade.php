@php
    $userAdmin = \Illuminate\Support\Facades\Auth::user();
    $adminNav = $adminNav ?? ['nama' => $userAdmin->name ?? 'Admin'];
    $inisialAdmin = strtoupper(substr($adminNav['nama'], 0, 1));
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('judul', 'Panel Admin') — Viz3D</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
    <script type="module" src="https://ajax.googleapis.com/ajax/libs/model-viewer/3.5.0/model-viewer.min.js"></script>
</head>
<body class="bg-gradasi">
<div class="ad-page">

    <header class="ad-top">
        <a href="{{ route('publik.beranda') }}" class="ad-logo" title="Halaman Utama Viz3D">
            <img src="{{ asset('assets/images/Logo.png') }}" alt="Viz3D">
        </a>
        <span class="ad-top-judul">Panel admin</span>

        <div class="ad-top-kanan">
            <div class="ad-user">
                <span class="ad-av">{{ $inisialAdmin }}</span>
                <span class="teks">{{ $adminNav['nama'] }}</span>
            </div>

            <form id="formLogoutAdmin" action="{{ route('logout') }}" method="POST" style="margin:0;">
                @csrf
                <button type="button" class="ad-btn garis kecil" id="tombolKeluarAdmin">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </header>

    <div class="ad-layout">
        <aside class="ad-nav" aria-label="Menu Admin">
            <div class="ad-nav-judul">MENU ADMIN</div>
            <ul>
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
            </ul>
        </aside>

        <main class="ad-main">
            <nav aria-label="Breadcrumb">
                <ol class="ad-breadcrumb">
                    <li><a href="{{ route('admin.layanan') }}"><i class="fa-solid fa-house"></i> Panel Admin</a></li>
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

    <div class="ad-toast-wrap" id="wadahToastAdmin" aria-live="polite"></div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var tombolKeluar = document.getElementById('tombolKeluarAdmin');
        var formKeluar = document.getElementById('formLogoutAdmin');
        if (tombolKeluar) {
            tombolKeluar.addEventListener('click', function () {
                Swal.fire({
                    icon: 'warning',
                    title: 'Keluar dari Panel Admin?',
                    text: 'Sesi Admin akan diakhiri.',
                    background: '#FFCB56', color: '#3D2800', iconColor: '#3D2800',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Keluar', cancelButtonText: 'Batal',
                    reverseButtons: true, buttonsStyling: false,
                    customClass: { confirmButton: 'ad-btn gelap', cancelButton: 'ad-btn garis' }
                }).then(function (hasil) {
                    if (hasil.isConfirmed) {
                        if (formKeluar) formKeluar.submit();
                        else window.location.href = '{{ route('publik.beranda') }}';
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
