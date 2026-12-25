# Skrip Video Demo Praktikum — Proyek Viz3D

**Nama Proyek:** Viz3D (Platform Jasa Desain Grafis & 3D Modelling)  
**Presenter:** Ripa Mei Sandi Suryadinata  
**NIM:** 310124023848  
**Framework & Stack:** Laravel 13, PHP 8.3, MySQL (Laragon), Query Builder (`DB::table`), SweetAlert2, Chart.js, Google Gemini API, Midtrans Snap API (Sandbox)  
**Estimasi Total Durasi Video:** ± 18 – 22 menit (dapat dipotong per bab sesuai kebutuhan pengumpulan)

> **Catatan Standar Proyek yang Ditekankan di Video:**
> 1. Seluruh operasi database pada modul inti menggunakan **Query Builder murni (`DB::table(...)`)** tanpa Eloquent ORM.
> 2. Validasi input ditulis langsung di **Controller (`$request->validate(...)` / `Validator::make(...)`)** tanpa file FormRequest terpisah.
> 3. HTTP request ke layanan eksternal (Gemini API & Midtrans Sandbox) memakai `Http::withoutVerifying()` bawaan Laravel agar aman dari kendala sertifikat SSL lokal di Laragon Windows.

---

## 1. Checklist Persiapan Sebelum Rekam

- [ ] **Nyalakan Laragon** — pastikan service **MySQL** (`127.0.0.1:3306`, database `viz3d`) dalam status *Started*.
- [ ] **Jalankan server Laravel** di terminal: `php artisan serve` (akses di `http://127.0.0.1:8000` atau `http://localhost:8000`).
- [ ] **Tutup dan sembunyikan file `.env` di editor!** `[JANGAN BUKA .env DI LAYAR]` agar `MIDTRANS_SERVER_KEY`, `GEMINI_API_KEY`, dan password database tidak terekam.
- [ ] **Siapkan 4 akun uji** (dari `UserSeeder`, password default: `password`):
  - **Admin:** `admin@viz3d.id` (username: `admin`)
  - **Desainer Aktif:** `raka@viz3d.id` (username: `desainer`)
  - **Klien:** `klien1@viz3d.id` (username: `klien1`)
  - **Pemilik:** `pemilik@viz3d.id` (username: `pemilik`)
- [ ] **Siapkan file uji untuk demo upload:** 1 gambar `.png`/`.jpg` atau 1 model 3D `.glb` (ukuran < 25 MB) untuk demo unggah portofolio / hasil final.
- [ ] **Siapkan tab browser sebelum tekan Record:**
  1. Tab 1: `http://127.0.0.1:8000` (Halaman Publik / Beranda Viz3D)
  2. Tab 2: `http://127.0.0.1:8000/login` (Halaman Login)
  3. Tab 3: `http://localhost/phpmyadmin` (Database `viz3d` terbuka di tab *Structure* / *Browse* tabel `pesanan`, `katalog_layanan`, `users`, `komplain`)
  4. Tab 4: `http://127.0.0.1:8000/assistant` (Viz3D Assistant / Chatbot Gemini)
- [ ] **Buka VS Code / Editor** di proyek `c:\laragon\www\Vis3D` dengan ukuran font nyaman dibaca (`14–16px`).

---

## 2. Tabel Peta Demo Cepat

| No. Praktek | Topik | File Utama yang Dibuka | Method / Baris | Estimasi Durasi |
| :--- | :--- | :--- | :--- | :--- |
| Intro | Pembukaan & Pengenalan Viz3D | Browser (`/`), VS Code | — | 0:40 |
| CRUD 2 | Routing Manual, Model QB, Controller, View | `routes/web.php`, `CadminLayanan.php`, `MadminLayanan.php`, `admin/layanan/{view,tambah,edit}.blade.php` | `routes/web.php` L46–52; `MadminLayanan` L22–104; `CadminLayanan` L14–114 | 2:30 |
| Praktek 6 | Relasi Query Builder (`leftJoin`, konsep `join`/`rightJoin`) | `MadminPesanan.php`, `MpemilikLaporan.php`, `admin/pesanan.blade.php` | `MadminPesanan` L109–114; `MpemilikLaporan` L228–232 | 2:00 |
| Praktek 8 | Template, Asset Statis, Breadcrumbs, Layout Master | `layout/publik.blade.php`, `layout/admin.blade.php`, `admin/layanan/tambah.blade.php`, `publik/beranda.blade.php` | `layout/publik` L23, L271; `layout/admin` L9, L104–117 | 1:45 |
| Praktek 9 | Notifikasi Flash & Konfirmasi Hapus | `CadminLayanan.php`, `layout/admin.blade.php` | `CadminLayanan` L49–90; `layout/admin` L158–170 | 1:00 |
| Praktek 10 | Login, `UserSeeder`, Logout | `UserSeeder.php`, `routes/web.php`, `Cregistrasi.php` | `UserSeeder` L17–103; `Cregistrasi` L255–370 | 1:45 |
| Praktek 11 | Middleware `CekRole` & Blokir Desainer Nonaktif | `CekRole.php`, `bootstrap/app.php`, `routes/web.php` | `CekRole` L16–80; `bootstrap/app.php` L15–19 | 1:30 |
| Praktek 12 | Custom Helpers & Autoload | `app/Helpers/Viz3dHelper.php`, `composer.json`, `admin/pesanan.blade.php` | `Viz3dHelper` L7–115; `composer.json` L22–26 | 1:15 |
| Praktek 14 | Kode / Nomor Otomatis Anti-Duplikat | `Viz3dHelper.php`, `Mpesanan.php`, `MklienKomplain.php`, `MadminLayanan.php` | `Viz3dHelper` L80–115; `Mpesanan` L179–183, L229–232 | 1:30 |
| Praktek 15 | Upload File (`multipart/form-data`) | `CdesainerHasilFinal.php`, `desainer/portofolio/tambah.blade.php`, `CdesainerPorto.php` | `CdesainerHasilFinal` L64–144; `CdesainerPorto` L131–160 | 1:45 |
| Praktek 16 | Cetak Laporan / Save as PDF | `CpemilikLaporan.php`, `pemilik/cetak-pemesanan.blade.php`, `pemilik/cetak-keuangan.blade.php` | `CpemilikLaporan` L85–102, L168–185 | 1:00 |
| Praktek 17 | Export ke Excel (`.xls` UTF-8) | `CpemilikLaporan.php` | `CpemilikLaporan` L107–142, L190–225 | 1:00 |
| Praktek 18 | Filter Data Server-Side (`->when()`) | `CadminPesanan.php`, `MadminPesanan.php`, `admin/pesanan.blade.php`, `MpemilikLaporan.php` | `CadminPesanan` L17–49; `MadminPesanan` L94–153 | 1:45 |
| Praktek 19 | REST API, Gemini Chatbot, Midtrans Snap | `routes/api.php`, `bootstrap/app.php`, `CapiPembayaran.php`, `Cassistant.php` | `routes/api.php` L1–15; `CapiPembayaran` L27–45, L225–275, L515–680; `Cassistant` L52–120 | 2:30 |
| Outro | Penutup & Kesimpulan | Browser (`/` atau `/pemilik/dashboard`) | — | 0:30 |

---

## 3. Skrip Pembuka (Intro — ±40 detik)

**Aksi Layar:**
- `[DEMO BROWSER]` Tampilkan halaman utama `http://127.0.0.1:8000` (scroll pelan memperlihatkan katalog layanan, portofolio 3D, dan ulasan klien).

**Skrip Bicara:**
> Halo, Assalamualaikum warahmatullahi wabarakatuh. Perkenalkan nama saya Ripa Mei Sandi Suryadinata, NIM 310124023848.
>
> Di video ini, saya akan menjelaskan dan mendemokan hasil implementasi proyek web **Viz3D** — yaitu aplikasi layanan Desain Grafis dan 3D Modelling berbasis Laravel 13 dan MySQL yang memiliki empat peran pengguna: Pengunjung/Klien, Desainer, Admin, dan Pemilik.
>
> Seluruh fitur yang akan saya tunjukkan mengikuti aturan praktikum dari dosen, yaitu menggunakan **Query Builder murni (`DB::table`)** tanpa Eloquent ORM, validasi langsung di Controller tanpa FormRequest terpisah, serta integrasi API nyata. Yuk, langsung kita mulai dari Praktek CRUD 2.

---

## 4. Isi Skrip Utama per Praktek

---

### PRAKTEK CRUD 2 — Routing Manual (±2 menit 30 detik)

**File & Baris:**
- `routes/web.php` (baris 46–52 untuk Katalog Layanan Admin, baris 58–66 untuk Chatbot Admin, dan baris 128–134 untuk Portofolio Desainer)
- `app/Models/MadminLayanan.php` (baris 13–104)
- `app/Http/Controllers/CadminLayanan.php` (baris 14–114)
- Folder `resources/views/admin/layanan/` (`view.blade.php`, `tambah.blade.php`, `edit.blade.php`)

**Aksi Layar:**
- `[BUKA FILE]` `routes/web.php` → `[SOROT BARIS]` baris 46–52 (6 route manual lengkap: `index`, `create`, `store`, `edit`, `update`, `destroy`).
- `[BUKA FILE]` `app/Models/MadminLayanan.php` → `[SOROT BARIS]` baris 22–104.
- `[BUKA FILE]` `app/Http/Controllers/CadminLayanan.php` → `[SOROT BARIS]` baris 14–114.
- `[BUKA FILE]` Tunjukkan struktur folder `resources/views/admin/layanan/` (`view.blade.php`, `tambah.blade.php`, `edit.blade.php`), lalu sorot `@foreach`, `@csrf`, `@method('PUT')`, dan `@method('DELETE')`.
- `[DEMO BROWSER]` Login sebagai Admin (`admin@viz3d.id`), buka `/admin/layanan`, klik **Tambah Layanan** (pindah ke halaman `/admin/layanan/tambah`), simpan, klik **Ubah** (pindah ke `/admin/layanan/{id}/edit`), perbarui, lalu hapus.

**Cuplikan Kode Acuan (`routes/web.php` L46–52):**
```php
Route::get('/admin/layanan', [CadminLayanan::class, 'index'])->name('admin.layanan');
Route::get('/admin/layanan/tambah', [CadminLayanan::class, 'create'])->name('admin.layanan.tambah');
Route::post('/admin/layanan/simpan', [CadminLayanan::class, 'store'])->name('admin.layanan.simpan');
Route::get('/admin/layanan/{id}/edit', [CadminLayanan::class, 'edit'])->name('admin.layanan.edit');
Route::put('/admin/layanan/{id}/update', [CadminLayanan::class, 'update'])->name('admin.layanan.update');
Route::delete('/admin/layanan/{id}/hapus', [CadminLayanan::class, 'destroy'])->name('admin.layanan.hapus');
```

**Cuplikan Kode Acuan (`app/Models/MadminLayanan.php` L52–67):**
```php
public function simpan(array $data): int
{
    return (int) DB::transaction(function () use ($data) {
        return (int) DB::table('katalog_layanan')->insertGetId([
            'id_layanan'    => $this->buatKodeLayanan(),
            'kategori'      => $data['kategori'],
            'nama_layanan'  => $data['nama'],
            ...
        ]);
    });
}
```

**Skrip Bicara:**
> Pertama, kita masuk ke **Praktek CRUD 2 dengan Routing Manual**. Di proyek Viz3D, semua nama Controller dan Model mengikuti konvensi penamaan huruf awal `C` untuk Controller dan `M` untuk Model. Contohnya di modul Kelola Katalog Layanan ini, kita punya `CadminLayanan.php` dan `MadminLayanan.php`.
>
> Kalau kita lihat di `routes/web.php` baris 46 sampai 52, semua 6 route CRUD ditulis secara manual satu per satu menggunakan `Route::get`, `Route::post`, `Route::put`, dan `Route::delete` lengkap dengan `->name(...)`, bukan memakai `Route::resource`. Pola yang sama juga dipakai di `admin/chatbot` dan `desainer/portofolio`.
>
> Sekarang kita buka Model `MadminLayanan.php`. Di sini bisa dilihat bahwa Model tidak meng-`extends Model` dari Eloquent sama sekali. Semua operasi baca, cari berdasarkan ID, tambah, ubah, dan hapus murni memakai Query Builder `DB::table('katalog_layanan')` — mulai dari `ambilSemua()`, `cariById()`, `simpan()` dengan `insertGetId()`, `ubah()` dengan `where('id', $id)->update()`, sampai `hapus()` dengan `delete()`.
>
> Lanjut ke Controller `CadminLayanan.php`. Di sini lengkap ada method `index()` untuk menampilkan daftar, `create()` untuk membuka halaman form tambah, `store()` untuk memvalidasi dan menyimpan data baru, `edit($id)` untuk membuka halaman form ubah, `update($id)` untuk menyimpan perubahan, dan `destroy($id)` untuk menghapus. Seluruh aturan validasi seperti `required`, `in`, `numeric`, dan `min` ditulis langsung di Controller memakai `$request->validate([...])` tanpa membuat file FormRequest terpisah.
>
> Untuk bagian tampilan, setiap modul Admin dan Desainer yang punya aksi tambah dan ubah sudah saya rapikan ke dalam satu folder terpisah berisi tiga file — yaitu `view.blade.php`, `tambah.blade.php`, dan `edit.blade.php`, seperti di `resources/views/admin/layanan/`, `admin/chatbot/`, dan `desainer/portofolio/`. Saya sampaikan secara jujur bahwa tampilan HTML, CSS, dan Blade-nya saya bangun dengan bantuan AI/Antigravity mengikuti desain wireframe proyek, dan di dalamnya tetap memakai direktif standar Blade Laravel: `@foreach` untuk meloop data, `@csrf` untuk keamanan token formulir, serta `@method('PUT')` dan `@method('DELETE')` untuk spoofing metode HTTP ubah dan hapus.

**Catatan Cek:**
- Seluruh modul CRUD termasuk `CadminLayanan` + `MadminLayanan` dan `CdesainerPorto` + `MdesainerPorto` kini sudah 100% murni Query Builder `DB::table(...)` tanpa sisa Eloquent ORM.

---

### PRAKTEK 6 — Relasi dengan Query Builder (±2 menit)

**File & Baris:**
- `app/Models/MadminPesanan.php` (baris 109–125)
- `app/Models/MpemilikLaporan.php` (baris 228–242)
- `resources/views/admin/pesanan.blade.php` (baris 135–165)

**Aksi Layar:**
- `[BUKA PHPMYADMIN]` Tampilkan struktur tabel `pesanan` (tunjukkan Primary Key `id` dan Foreign Key `id_klien`, `id_layanan`, `id_desainer`) serta tabel `users` dan `katalog_layanan`.
- `[BUKA FILE]` `app/Models/MadminPesanan.php` → `[SOROT BARIS]` baris 109–125.
- `[BUKA FILE]` `resources/views/admin/pesanan.blade.php` → `[SOROT BARIS]` baris 135–165.
- `[DEMO BROWSER]` Buka `/admin/pesanan`, tunjukkan di tabel bahwa yang tampil adalah nama Klien, nama Layanan, dan nama Desainer (bukan angka ID).

**Cuplikan Kode Acuan (`app/Models/MadminPesanan.php` L109–124):**
```php
$query = DB::table('pesanan')
    ->leftJoin('users as klien', 'pesanan.id_klien', '=', 'klien.id')
    ->leftJoin('users as desainer', 'pesanan.id_desainer', '=', 'desainer.id')
    ->leftJoin('katalog_layanan', 'pesanan.id_layanan', '=', 'katalog_layanan.id')
    ->select(
        'pesanan.*',
        'klien.name as nama_klien',
        'desainer.name as nama_desainer',
        'katalog_layanan.nama_layanan',
        'katalog_layanan.kategori as kategori_layanan'
    )
```

**Skrip Bicara:**
> Berikutnya **Praktek 6 tentang Relasi Database menggunakan Query Builder**. Kalau kita lihat di phpMyAdmin pada tabel `pesanan`, tabel ini punya Primary Key `id`, lalu terhubung lewat Foreign Key `id_klien` dan `id_desainer` ke tabel `users`, serta `id_layanan` ke tabel `katalog_layanan`.
>
> Karena kita tidak memakai relasi Eloquent seperti `belongsTo` atau `hasMany`, penggabungan tabel dilakukan langsung di Model menggunakan Query Builder. Contohnya di `MadminPesanan.php` baris 111 sampai 113, kita memakai `leftJoin` ke tabel `users` dengan alias `klien` dan alias `desainer`, lalu `leftJoin` juga ke `katalog_layanan`.
>
> Kenapa di proyek ini saya pakai `leftJoin`? Karena pada pesanan baru yang masih dalam status antrean, kolom `id_desainer` boleh bernilai `NULL`. Kalau kita pakai `join` biasa atau inner join, pesanan yang belum ada desainernya bakal ikut hilang dari hasil kueri.
>
> Sebagai perbandingan dengan jenis join lainnya: kalau `join` (inner join) hanya mengambil baris yang punya pasangan cocok di kedua tabel, sedangkan `rightJoin` adalah kebalikan dari `leftJoin` yang mempertahankan semua baris di tabel kanan. Di proyek Viz3D ini, `rightJoin` tidak dipakai langsung di kode karena tabel utamanya selalu ditaruh di sebelah kiri (`pesanan` atau `komplain`), jadi `leftJoin` sudah paling tepat.
>
> Hasil join ini kemudian dikirim Controller `CadminPesanan` ke view `admin/pesanan.blade.php`. Jadi di layar browser, Admin langsung melihat nama klien, nama layanan, dan nama desainer secara utuh — bukan angka ID mentah seperti `1` atau `3`.

**Catatan Cek:**
- `[CATATAN CEK]` Seluruh model di repo (`MadminPesanan`, `MadminKomplain`, `MpemilikLaporan`, `MklienLacak`, dll.) memang menggunakan `->leftJoin(...)`; `->join(...)` dan `->rightJoin(...)` tidak dipakai langsung di kode, sehingga skrip di atas sudah jujur menjelaskannya sebagai perbandingan konsep.

---

### PRAKTEK 8 — Template (±1 menit 45 detik)

**File & Baris:**
- Folder `public/assets/` (`css/`, `images/`, `3D/`, `js/`)
- `resources/views/layout/publik.blade.php` (baris 1–30, baris 271)
- `resources/views/layout/admin.blade.php` (baris 1–20, baris 105)
- `resources/views/publik/beranda.blade.php` (baris 1–10)

**Aksi Layar:**
- `[BUKA FILE]` Tunjukkan struktur folder `public/assets/` di sidebar VS Code (`css`, `images`, `3D` berisi file `.glb`, `js`).
- `[BUKA FILE]` `resources/views/layout/publik.blade.php` → `[SOROT BARIS]` pemanggilan `asset(...)` di `<head>` dan `@yield('konten')` di baris 271.
- `[BUKA FILE]` `resources/views/publik/beranda.blade.php` → `[SOROT BARIS]` `@extends('layout.publik')`, `@section('judul', ...)`, dan `@section('konten')`.
- `[DEMO BROWSER]` Tampilkan halaman beranda Klien (`/` saat login sebagai `klien1@viz3d.id`) yang menampilkan navbar khusus Klien dan konten katalog/portofolio.

**Cuplikan Kode Acuan (`resources/views/layout/admin.blade.php` L9–16 & L104–117):**
```blade
<title>@yield('judul', 'Panel Admin') — Viz3D</title>
<link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
...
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
```

**Skrip Bicara:**
> Masuk ke **Praktek 8 tentang Template Blade**. Pertama, untuk penempatan asset statis, semuanya disimpan rapi di dalam folder `public/assets/`. Di sana ada subfolder `css` untuk `main.css`, `admin.css`, dan `klien&pengguna.css`, folder `images` untuk logo dan gambar, folder `3D` untuk file model `.glb`, serta folder `js` untuk skrip interaksi. Pemanggilannya di Blade selalu pakai helper `{{ asset('assets/...') }}` supaya alamat file selalu konsisten di halaman mana pun.
>
> Untuk layout master, Viz3D memisahkan 4 kerangka sesuai peran di folder `resources/views/layout/`: `publik.blade.php`, `admin.blade.php`, `desainer.blade.php`, dan `pemilik.blade.php`. Di layout master ini, slot dinamisnya memakai `@yield('judul')` untuk judul tab browser, `@yield('breadcrumb')` untuk jalur navigasi, dan `@yield('konten')` untuk isi utama halaman, ditambah `@stack('skrip')` untuk JS khusus halaman tertentu.
>
> Untuk **breadcrumbs**, kita sudah pasang komponen `<nav aria-label="Breadcrumb">` di ketiga layout panel (`admin.blade.php`, `desainer.blade.php`, dan `pemilik.blade.php`). Secara otomatis breadcrumb menampilkan jalur 2 tingkat seperti `Panel Admin > Kelola Pesanan`, dan halaman form anak seperti `desainer/portofolio/tambah.blade.php` bisa meng-override `@section('breadcrumb')` untuk menampilkan jalur 3 tingkat: `Panel Desainer > Portofolio Saya > Tambah Karya`.
>
> Lalu pada view anak, misalnya `resources/views/publik/beranda.blade.php` sebagai halaman utama pengguna dan klien, kita cukup menulis `@extends('layout.publik')` di paling atas, lalu mengisi `@section('judul', ...)` dan `@section('konten')`. Dengan cara ini navbar, footer, breadcrumbs, dan pemuatan CSS tidak perlu ditulis ulang di setiap halaman.

---

### PRAKTEK 9 — Notifikasi (±1 menit)

**File & Baris:**
- `app/Http/Controllers/CadminLayanan.php` (baris 49–53, baris 76–80, baris 87–90)
- `resources/views/layout/admin.blade.php` (baris 139–185)

**Aksi Layar:**
- `[BUKA FILE]` `app/Http/Controllers/CadminLayanan.php` → `[SOROT BARIS]` baris 49–53 (`->with('status', [...])`).
- `[BUKA FILE]` `resources/views/layout/admin.blade.php` → `[SOROT BARIS]` baris 158–185 (SweetAlert2 membaca `session('status')` dan `$errors->any()`).
- `[DEMO BROWSER]` Di `/admin/layanan`, simpan atau ubah 1 data untuk memperlihatkan popup SweetAlert2 sukses, lalu klik tombol hapus/keluar untuk memperlihatkan popup konfirmasi sebelum eksekusi.

**Cuplikan Kode Acuan (`resources/views/layout/admin.blade.php` L158–170):**
```blade
@if (session('status'))
    Swal.fire({
        icon: @json(session('status')['icon'] ?? 'success'),
        title: @json(session('status')['judul'] ?? 'Berhasil'),
        text: @json(session('status')['pesan'] ?? ''),
        ...
    });
@endif
```

**Skrip Bicara:**
> Lanjut ke **Praktek 9 yaitu Notifikasi**. Di Viz3D, setiap kali aksi simpan, ubah, atau hapus selesai diproses di Controller — seperti di `CadminLayanan.php` baris 49 — kita mengirimkan *session flash message* menggunakan `->with('status', [...])` yang berisi judul, pesan, dan jenis ikon.
>
> Nah, pesan flash tersebut ditangkap secara global di layout master `layout/admin.blade.php` baris 158 menggunakan library **SweetAlert2**. Jadi ketika halaman selesai di-redirect, popup notifikasi langsung muncul otomatis. Kalau ada error validasi, blok `@if ($errors->any())` di bawahnya juga otomatis menampilkannya dengan popup peringatan.
>
> Sedangkan saat pengguna menekan tombol hapus atau tombol keluar, sistem tidak langsung mengeksekusi aksi, melainkan memunculkan dialog konfirmasi terlebih dahulu agar tidak terjadi penghapusan data secara tidak sengaja.

---

### PRAKTEK 10 — Login (±1 menit 45 detik)

**File & Baris:**
- `database/seeders/UserSeeder.php` (baris 17–103)
- `routes/web.php` (baris 25–43)
- `app/Http/Controllers/Cregistrasi.php` (baris 255–370)

**Aksi Layar:**
- `[JANGAN BUKA .env DI LAYAR]`
- `[BUKA FILE]` `database/seeders/UserSeeder.php` → `[SOROT BARIS]` baris 17–40 dan `Hash::make('password')`.
- `[BUKA FILE]` `routes/web.php` → `[SOROT BARIS]` baris 25–43 (pemisahan route publik vs grup `middleware(['auth', 'role:...'])`).
- `[BUKA FILE]` `app/Http/Controllers/Cregistrasi.php` → `[SOROT BARIS]` `prosesLogin()` (baris 255–336) dan `logout()` (baris 355–370).
- `[DEMO BROWSER]` Demo login di `/login` dengan akun Klien / Admin, lalu klik tombol Keluar (Logout).

**Cuplikan Kode Acuan (`app/Http/Controllers/Cregistrasi.php` L255–261 & L355–363):**
```php
$user = DB::table('users')
    ->whereRaw('LOWER(' . $kolom . ') = ?', [strtolower($identitas)])
    ->first();

if ($user && Hash::check($request->password, $user->password)) {
    ...
    Auth::loginUsingId((int) $user->id, $request->boolean('ingat'));
    $request->session()->regenerate();
}
```
```php
public function logout(Request $request)
{
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('publik.beranda')->with('status', [...]);
}
```

**Skrip Bicara:**
> Sekarang kita masuk ke **Praktek 10 tentang Sistem Login**. Pertama, akun awal untuk keempat peran sudah disiapkan di `database/seeders/UserSeeder.php`. Ada akun Pemilik, Admin, Desainer Internal, Desainer Freelance yang menunggu verifikasi, dan Klien. Semua password-nya dienkripsi aman memakai `Hash::make('password')`, tidak disimpan dalam teks biasa.
>
> Pada `routes/web.php`, rute kita pisahkan tegas: halaman beranda, portofolio, chatbot, register, dan login bisa diakses publik, sedangkan fitur panel Admin, Desainer, Pemilik, dan pemesanan Klien dibungkus grup middleware `auth` dan `role`.
>
> Proses masuknya ditangani oleh `Cregistrasi.php` di method `prosesLogin()`. Sistem mencari akun lewat Query Builder `DB::table('users')` berdasarkan email atau username, lalu mencocokkan password menggunakan `Hash::check()`. Jika cocok dan status akunnya aktif, kita jalankan `Auth::loginUsingId()` dan `$request->session()->regenerate()`, lalu pengguna diarahkan otomatis ke dashboard sesuai levelnya masing-masing.
>
> Terakhir untuk keluar, method `logout()` memanggil `Auth::logout()`, lalu `$request->session()->invalidate()` dan `$request->session()->regenerateToken()` supaya sesi lama benar-benar hangus dan aman dari pembajakan sesi.

**Catatan Cek:**
- `UserSeeder.php` dan `Cregistrasi.php` sudah 100% menggunakan Query Builder `DB::table('users')` (0% Eloquent ORM).
- `[CATATAN CEK]` Fitur Login Google pada halaman login/registrasi klien masih berupa tombol simulasi UI (belum memakai OAuth Socialite sungguhan).

---

### PRAKTEK 11 — Middleware (±1 menit 30 detik)

**File & Baris:**
- `app/Http/Middleware/CekRole.php` (baris 16–81)
- `bootstrap/app.php` (baris 15–19)
- `routes/web.php` (baris 44, 91, 122, 152)

**Aksi Layar:**
- `[BUKA FILE]` `app/Http/Middleware/CekRole.php` → `[SOROT BARIS]` baris 18–62 (cek login, cek live desainer nonaktif, dan cek role).
- `[BUKA FILE]` `bootstrap/app.php` → `[SOROT BARIS]` baris 15–19 (pendaftaran alias `'role' => CekRole::class`).
- `[DEMO BROWSER]` Saat login sebagai Klien, coba akses langsung `http://127.0.0.1:8000/admin/layanan` atau `/pemilik/dashboard` → tunjukkan sistem otomatis menolak dan mengembalikan ke halaman beranda dengan notifikasi SweetAlert2 *"Akses Ditolak"*.

**Cuplikan Kode Acuan (`bootstrap/app.php` L15–19 & `CekRole.php` L31–44):**
```php
$middleware->alias([
    'role' => \App\Http\Middleware\CekRole::class,
]);
```
```php
if ($idUser > 0 && MadminKelolaDesainer::apakahDesainerNonaktif($idUser, $email)) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('login')->with('status', [...]);
}
```

**Skrip Bicara:**
> Di **Praktek 11 tentang Middleware**, saya membuat middleware kustom bernama `CekRole.php` di folder `app/Http/Middleware/`. Karena proyek ini memakai Laravel 13, pendaftarannya dilakukan di `bootstrap/app.php` baris 16 dengan alias `'role'`.
>
> Cara pakainya di `routes/web.php` sangat bersih, misalnya `Route::middleware(['auth', 'role:admin'])`, `role:klien`, `role:desainer`, atau `role:pemilik`.
>
> Di dalam `CekRole.php`, ada tiga lapis penjagaan: pertama memastikan pengguna sudah login. Kedua, khusus untuk role `desainer`, middleware mengecek status akun secara *live* ke database lewat Query Builder. Jadi kalau Admin menonaktifkan akun desainer saat dia masih login, sesi desainer itu langsung diputus paksa (*force logout*) agar tidak bisa melanjutkan tugas. Ketiga, jika role pengguna tidak cocok dengan rute yang dibuka, dia langsung ditolak dan diarahkan kembali ke halaman perannya masing-masing.

---

### PRAKTEK 12 — Helpers (±1 menit 15 detik)

**File & Baris:**
- `app/Helpers/Viz3dHelper.php` (baris 1–116)
- `composer.json` (baris 21–29)
- `resources/views/admin/pesanan.blade.php` (baris 121, 146, 155) & `resources/views/pemilik/dashboard.blade.php` (baris 34, 39, 98)

**Aksi Layar:**
- `[BUKA FILE]` `app/Helpers/Viz3dHelper.php` → `[SOROT BARIS]` `formatRupiah()`, `tanggalIndo()`, `kelasBadgeStatus()`, dan `buatKodeOtomatis()`.
- `[BUKA FILE]` `composer.json` → `[SOROT BARIS]` baris 21–26 (`"files": ["app/Helpers/Viz3dHelper.php"]`).
- `[BUKA FILE]` `resources/views/pemilik/dashboard.blade.php` → `[SOROT BARIS]` pemanggilan `{{ formatRupiah(...) }}` dan `{{ kelasBadgeStatus(...) }}`.

**Cuplikan Kode Acuan (`composer.json` L21–26 & `app/Helpers/Viz3dHelper.php` L7–14):**
```json
"autoload": {
    "files": [
        "app/Helpers/Viz3dHelper.php"
    ],
```
```php
if (!function_exists('formatRupiah')) {
    function formatRupiah($nominal): string
    {
        $angka = is_numeric($nominal) ? (float) $nominal : 0;
        $tanda = $angka < 0 ? '-' : '';
        return $tanda . 'Rp ' . number_format(abs($angka), 0, ',', '.');
    }
}
```

**Skrip Bicara:**
> Masuk ke **Praktek 12 tentang Custom Helpers**. Saya membuat satu file helper global di `app/Helpers/Viz3dHelper.php` yang isinya dibungkus pengecekan `if (!function_exists(...))`. Di dalamnya ada empat fungsi utama: `formatRupiah()` untuk format mata uang, `tanggalIndo()` untuk format tanggal bahasa Indonesia, `kelasBadgeStatus()` untuk warna badge status pesanan dan komplain, serta `buatKodeOtomatis()` untuk penomoran otomatis.
>
> Supaya semua fungsi ini bisa dipanggil langsung dari Blade view, Controller, maupun Model tanpa perlu `use` atau `require`, file ini didaftarkan di `composer.json` pada bagian `"autoload" -> "files"`, lalu kita jalankan perintah `composer dump-autoload` di terminal.
>
> Contoh pemakaian nyatanya bisa dilihat di `admin/pesanan.blade.php` dan `pemilik/dashboard.blade.php`, di mana angka harga dan omzet tinggal ditulis `{{ formatRupiah($data['omzet_kotor']) }}` dan warna statusnya cukup `{{ kelasBadgeStatus($p['status']) }}`.

---

### PRAKTEK 14 — Kode atau Nomor Otomatis (±1 menit 30 detik)

**File & Baris:**
- `app/Helpers/Viz3dHelper.php` (baris 80–116)
- `app/Models/Mpesanan.php` (baris 179–183, baris 227–234)
- `app/Models/MklienKomplain.php` (baris 61–65)
- `app/Models/MadminLayanan.php` (baris 46–55)

**Aksi Layar:**
- `[BUKA FILE]` `app/Helpers/Viz3dHelper.php` → `[SOROT BARIS]` baris 80–116 (`buatKodeOtomatis`).
- `[BUKA FILE]` `app/Models/Mpesanan.php` → `[SOROT BARIS]` baris 179–183 (`buatNoPesanan`) dan baris 227–234 (`DB::transaction` anti-duplikat).
- `[BUKA PHPMYADMIN]` Tampilkan kolom `no_pesanan` di tabel `pesanan` (`ORD-26120001`, dst.) dan `id_layanan` di `katalog_layanan` (`LYN-0001`, dst.).

**Cuplikan Kode Acuan (`app/Helpers/Viz3dHelper.php` L99–111):**
```php
$kodeTerakhir = DB::table($tabel)
    ->where($kolom, 'like', $awalan . '%')
    ->orderByDesc($kolom)
    ->lockForUpdate()
    ->value($kolom);

$urutanTerakhir = (int) substr((string) $kodeTerakhir, strlen($awalan));
$urutanBaru = $urutanTerakhir + 1;
return $awalan . str_pad((string) $urutanBaru, $digitUrut, '0', STR_PAD_LEFT);
```

**Skrip Bicara:**
> Untuk **Praktek 14 tentang Kode atau Nomor Otomatis**, pembuatannya saya pusatkan di fungsi `buatKodeOtomatis()` pada `Viz3dHelper.php` dan dipakai di tiga model sekaligus: `Mpesanan` untuk `ORD-YYMMXXXX`, `MklienKomplain` untuk `KMP-YYMMXXXX`, dan `MadminLayanan` untuk `LYN-XXXX`.
>
> Cara kerjanya memakai Query Builder: pertama kita bentuk awalan prefix + periode tahun bulan, misalnya `ORD-2612`. Lalu kita cari kode terakhir di tabel dengan `where($kolom, 'like', $awalan . '%')`, diurutkan dari yang terbesar dengan `orderByDesc()`, dan kita kunci barisnya memakai `lockForUpdate()`.
>
> Setelah kode terakhir ketemu — misalnya `ORD-26120008` — kita potong angka urut di belakangnya pakai `substr()`, kita tambah 1, lalu kita rapikan lagi menjadi 4 digit dengan `str_pad(..., 4, '0', STR_PAD_LEFT)` sehingga otomatis menjadi `ORD-26120009`. Karena proses penyimpanannya dibungkus `DB::transaction()`, nomor pesanan aman dari duplikasi walaupun ada dua transaksi bersamaan.

---

### PRAKTEK 15 — Upload File (±1 menit 45 detik)

**File & Baris:**
- Folder fisik `public/uploads/` (`portofolio/`, `berkas_desainer/`, `hasil_desain/`, `hasil_final/`, `referensi/`, `komplain/`)
- `resources/views/desainer/portofolio/tambah.blade.php` (`enctype="multipart/form-data"`)
- `app/Http/Controllers/CdesainerHasilFinal.php` (baris 64–144)
- `app/Http/Controllers/CdesainerPorto.php` (baris 131–160)

**Aksi Layar:**
- `[BUKA FILE]` Tunjukkan folder `public/uploads/` di sidebar VS Code.
- `[BUKA PHPMYADMIN]` Tampilkan kolom `gambar_file` pada `mengelola_portofolio` atau `file_hasil_final` pada tabel `pesanan` (tunjukkan bahwa yang disimpan hanyalah teks path file).
- `[BUKA FILE]` `resources/views/desainer/portofolio/tambah.blade.php` → sorot `enctype="multipart/form-data"`.
- `[BUKA FILE]` `app/Http/Controllers/CdesainerHasilFinal.php` → `[SOROT BARIS]` baris 64–138 (validasi, cek ekstensi, penamaan unik `FINAL_...`, dan `$f->move($folderTujuan, $namaFile)`).
- `[DEMO BROWSER]` Login sebagai Desainer (`raka@viz3d.id`), buka `/desainer/portofolio/tambah`, unggah 1 gambar atau file `.glb`, lalu lihat hasilnya langsung muncul di galeri.

**Cuplikan Kode Acuan (`app/Http/Controllers/CdesainerHasilFinal.php` L129–136):**
```php
$daftarPath = [];
foreach ($files as $f) {
    $ext = strtolower($f->getClientOriginalExtension());
    $namaFile = 'FINAL_' . $pesanan->no_pesanan . '_' . date('YmdHis') . '_' . uniqid() . '.' . $ext;
    $f->move($folderTujuan, $namaFile);
    $daftarPath[] = 'uploads/hasil_final/' . $namaFile;
}
```

**Skrip Bicara:**
> Lanjut ke **Praktek 15 yaitu Upload File**. Di Viz3D, seluruh file fisik yang diunggah pengguna disimpan di dalam folder `public/uploads/` yang dipisahkan per fungsi, seperti `uploads/portofolio`, `uploads/berkas_desainer`, `uploads/hasil_desain`, `uploads/hasil_final`, dan `uploads/komplain`.
>
> Yang penting diperhatikan di database: kita tidak menyimpan file biner ke MySQL, melainkan hanya menyimpan string nama atau path relatif filenya, contohnya `uploads/hasil_final/FINAL_ORD-...zip`.
>
> Alurnya mulai dari View — misalnya di `desainer/portofolio/tambah.blade.php` — tag `<form>` wajib punya atribut `enctype="multipart/form-data"`. Kemudian di Controller seperti `CdesainerHasilFinal.php`, file divalidasi ukuran dan ekstensinya dulu (`.obj`, `.fbx`, `.blend`, `.glb`, `.psd`, `.zip`, `.png`, `.pdf`), lalu diberi nama unik menggunakan kombinasi nomor pesanan, tanggal-jam, dan `uniqid()`, baru dipindahkan ke disk dengan `$f->move($folderTujuan, $namaFile)`. Terakhir, daftar path filenya disimpan ke MySQL lewat Model Query Builder.

---

### PRAKTEK 16 — Cetak Laporan / PDF (±1 menit)

**File & Baris:**
- `app/Http/Controllers/CpemilikLaporan.php` (baris 85–102 dan baris 168–185)
- `resources/views/pemilik/cetak-pemesanan.blade.php` (baris 1–105)
- `resources/views/pemilik/cetak-keuangan.blade.php` (baris 1–105)

**Aksi Layar:**
- `[BUKA FILE]` `app/Http/Controllers/CpemilikLaporan.php` → `[SOROT BARIS]` `pemesananPdf()` (baris 85–102) & `keuanganPdf()` (baris 168–185).
- `[BUKA FILE]` `resources/views/pemilik/cetak-keuangan.blade.php` → sorot aturan `@media print` (`.no-print { display: none !important; }`) dan `window.print()`.
- `[DEMO BROWSER]` Login sebagai Pemilik (`pemilik@viz3d.id`), buka `/pemilik/keuangan`, klik tombol **Download PDF** → tampilkan jendela pratinjau cetak / Save as PDF.

**Cuplikan Kode Acuan (`resources/views/pemilik/cetak-keuangan.blade.php` L20–24 & L99–103):**
```css
@media print {
    body { margin: 12mm; }
    .no-print { display: none !important; }
}
```
```js
window.addEventListener('load', function () {
    window.print();
});
```

**Skrip Bicara:**
> Untuk **Praktek 16 tentang Cetak Laporan ke PDF**, kita menggunakan pendekatan ringan tanpa menambah package Composer eksternal. Di `CpemilikLaporan.php`, method `pemesananPdf()` dan `keuanganPdf()` mengambil data laporan sesuai filter tanggal yang sedang dipilih Pemilik, lalu merendernya ke view khusus cetak seperti `cetak-keuangan.blade.php`.
>
> Di view cetak ini sudah disiapkan kop laporan, tabel ringkasan laba bersih, dan CSS `@media print` yang menyembunyikan tombol cetak saat dicetak. Begitu tab baru terbuka, `window.print()` langsung terpanggil otomatis sehingga Pemilik tinggal pilih **Save as PDF** atau langsung cetak ke printer.

---

### PRAKTEK 17 — Export ke Excel (±1 menit)

**File & Baris:**
- `app/Http/Controllers/CpemilikLaporan.php` (baris 107–142 dan baris 190–225)

**Aksi Layar:**
- `[BUKA FILE]` `app/Http/Controllers/CpemilikLaporan.php` → `[SOROT BARIS]` `keuanganExcel()` (baris 190–225).
- `[DEMO BROWSER]` Di halaman `/pemilik/keuangan` atau `/pemilik/pemesanan`, klik tombol **Download Excel** → tunjukkan file `.xls` langsung terunduh.

**Cuplikan Kode Acuan (`app/Http/Controllers/CpemilikLaporan.php` L204–224):**
```php
$namaFile = 'laporan-keuangan-' . date('Ymd-His') . '.xls';
return response()->streamDownload(function () use ($laporan, $filter) {
    echo "\xEF\xBB\xBF";
    echo '<table border="1" cellspacing="0" cellpadding="6">';
    ...
}, $namaFile, [
    'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
]);
```

**Skrip Bicara:**
> Berikutnya **Praktek 17 tentang Export ke Excel**. Masih di `CpemilikLaporan.php`, untuk method `pemesananExcel()` dan `keuanganExcel()`, saya memakai fitur bawaan Laravel yaitu `response()->streamDownload()` dengan header `Content-Type: application/vnd.ms-excel; charset=UTF-8` dan menambahkan BOM UTF-8 (`\xEF\xBB\xBF`).
>
> Di dalamnya kita cetak tabel HTML bersih berisi judul laporan, periode filter, ringkasan perhitungan omzet sampai laba bersih, serta rincian transaksinya. Begitu Pemilik klik **Download Excel**, file `.xls` berstempel waktu langsung terunduh dan bisa dibuka rapi di Microsoft Excel tanpa perlu menginstal library tambahan.

---

### PRAKTEK 18 — Filter Data (±1 menit 45 detik)

**File & Baris:**
- `app/Http/Controllers/CadminPesanan.php` (baris 17–49)
- `app/Models/MadminPesanan.php` (baris 94–153)
- `resources/views/admin/pesanan.blade.php` (baris 70–103)
- `app/Models/MpemilikLaporan.php` (baris 322–340)

**Aksi Layar:**
- `[BUKA FILE]` `app/Http/Controllers/CadminPesanan.php` → `[SOROT BARIS]` baris 17–49 (validasi parameter `cari`, `kategori`, `status`, `dari`, `sampai`).
- `[BUKA FILE]` `app/Models/MadminPesanan.php` → `[SOROT BARIS]` baris 125–153 (chaining `->when(...)` untuk kategori, status, rentang tanggal, dan pencarian `LIKE`).
- `[DEMO BROWSER]` Di `/admin/pesanan` (atau `/pemilik/pemesanan`), coba isi filter kategori + rentang tanggal → klik **Filter** (tunjukkan parameter GET di address bar browser dan nilai filter tetap tersimpan), coba kata kunci yang tidak ada untuk memperlihatkan pesan kosong ramah, lalu klik **Reset Filter**.

**Cuplikan Kode Acuan (`app/Models/MadminPesanan.php` L125–151):**
```php
->when($katFilter !== '', fn ($q) => $q->where('katalog_layanan.kategori', $katFilter))
->when($statFilter !== '' && $statFilter !== 'Semua', function ($q) use ($statFilter) { ... })
->when($dari && $sampai, function ($q) use ($dari, $sampai) {
    $q->whereDate('pesanan.created_at', '>=', $dari)
      ->whereDate('pesanan.created_at', '<=', $sampai);
})
->when($kataCari !== '', function ($q) use ($kataCari) {
    $pola = '%' . $kataCari . '%';
    $q->where(fn ($sub) => $sub->where('pesanan.no_pesanan', 'like', $pola)->orWhere('klien.name', 'like', $pola));
})
```

**Skrip Bicara:**
> Sekarang **Praktek 18 tentang Filter Data Server-Side**. Kita lihat contohnya di modul Kelola Pesanan Admin (`CadminPesanan.php` dan `MadminPesanan.php`) serta Laporan Pemilik (`MpemilikLaporan.php`).
>
> Form filter di view `admin/pesanan.blade.php` dikirim menggunakan metode `GET`. Di Controller, kita validasi parameter `cari`, `kategori`, `status`, `dari`, dan `sampai` — termasuk menolak bila tanggal awal lebih besar dari tanggal akhir.
>
> Lalu di Model `MadminPesanan.php` baris 125 sampai 151, seluruh kondisinya disusun rapi memakai Query Builder `->when(...)`. Jadi klausa `WHERE` kategori, status, rentang tanggal, dan pencarian `LIKE` hanya dijalankan kalau parameternya benar-benar diisi oleh pengguna.
>
> Di tampilan, setiap input menyimpan kembali nilai pilihan lewat `request('...')`, ada tombol **Reset Filter** untuk kembali ke semua data, dan jika hasilnya kosong, sistem menampilkan pesan informasi yang rapi.

---

### PRAKTEK 19 — API (REST API, Gemini AI, & Midtrans Snap) (±2 menit 30 detik)

**File & Baris:**
- `routes/api.php` (baris 1–15)
- `bootstrap/app.php` (baris 9–14, baris 20–24)
- `app/Http/Controllers/CapiPembayaran.php` (baris 27–45, baris 225–275, baris 515–680)
- `app/Http/Controllers/Cassistant.php` (baris 52–120)
- `routes/web.php` (baris 87–88 untuk return URL `/pesanan/pembayaran-selesai` & `/pesanan/pembayaran-gagal`)

**Aksi Layar:**
- `[JANGAN BUKA .env DI LAYAR]` — Ingatkan diri untuk tidak membuka `.env` saat menjelaskan API Key Gemini dan Server Key Midtrans!
- `[BUKA FILE]` `routes/api.php` & `bootstrap/app.php` → `[SOROT BARIS]` prefix `v1` dan pendaftaran `api: __DIR__.'/../routes/api.php'`.
- `[BUKA FILE]` `app/Http/Controllers/CapiPembayaran.php` → `[SOROT BARIS]` `jsonResponse()` (wrapper `status`, `message`, `data`, `JSON_PRETTY_PRINT`), `Validator::make()`, `Http::withBasicAuth(...)->withoutVerifying()`, dan verifikasi SHA-512 di `midtransCallback()`.
- `[BUKA FILE]` `app/Http/Controllers/Cassistant.php` → `[SOROT BARIS]` baris 52–100 (request ke endpoint Gemini Google AI Studio dengan `Http::withoutVerifying()`).
- `[DEMO BROWSER]`
  1. Buka `/assistant`, kirim 1 pertanyaan (misalnya: *"Paket 3D modelling apa saja yang tersedia?"*) → tunjukkan jawaban langsung dari Gemini AI + kartu rekomendasi layanan.
  2. Login Klien → buka `/pesanan/buat` → selesaikan sampai Langkah 5 → klik **Bayar dan Pesan** → tunjukkan popup **Midtrans Snap Sandbox** terbuka, lalu jelaskan redirect kembali ke `/pesanan/pembayaran-selesai` yang otomatis mengupdate status pembayaran menjadi `Lunas` di MySQL.

**Cuplikan Kode Acuan (`routes/api.php` L6–14):**
```php
Route::prefix('v1')->group(function () {
    Route::post('/pembayaran/snap', [CapiPembayaran::class, 'buatSnap'])->name('api.v1.pembayaran.snap');
    Route::get('/pembayaran/{no_pesanan}/status', [CapiPembayaran::class, 'cekStatus'])->name('api.v1.pembayaran.status');
    Route::post('/pembayaran/midtrans-callback', [CapiPembayaran::class, 'midtransCallback'])->name('api.v1.pembayaran.callback');
});
```

**Cuplikan Kode Acuan (`app/Http/Controllers/CapiPembayaran.php` L636–640):**
```php
$signatureValid = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);
if (!hash_equals($signatureValid, $signatureDiterima)) {
    return $this->jsonResponse('error', 'Signature key Midtrans tidak valid (Unauthorized).', null, 401);
}
```

**Skrip Bicara:**
> Terakhir kita masuk ke **Praktek 19 tentang API**, yang di Viz3D terbagi menjadi tiga hal: arsitektur REST API internal, integrasi Gemini AI, dan integrasi pembayaran Midtrans Snap API Sandbox.
>
> Pertama, seluruh endpoint REST API kita daftarkan di `routes/api.php` dengan prefix versi `v1` dan diaktifkan melalui `bootstrap/app.php`. Di `CapiPembayaran.php`, format responsnya mengikuti standar dosen menggunakan *Response Wrapper* `jsonResponse()` yang selalu mengembalikan kunci `status`, `message`, dan `data` dengan `JSON_PRETTY_PRINT`. Validasi inputnya memakai `Validator::make()` yang mengembalikan HTTP `422` jika tidak valid.
>
> Kedua, untuk **Chatbot Viz3D Assistant** di `Cassistant.php`, sistem memanggil REST API Google AI Studio (Gemini) menggunakan `Http::withoutVerifying()->post(...)` bawaan Laravel agar bebas dari masalah SSL lokal di Laragon Windows. Prompt sistemnya dikunci ke katalog layanan dan FAQ database, serta dilengkapi fallback lokal kalau internet sedang offline.
>
> Ketiga, untuk **Midtrans Snap API Sandbox** di `CapiPembayaran.php`: saat klien menekan tombol Bayar dan Pesan, frontend memanggil `POST /api/v1/pembayaran/snap`. Server menyimpan pesanan berstatus `Menunggu Pembayaran` via Query Builder, lalu meminta `snap_token` ke Midtrans Sandbox. Popup `window.snap.pay()` pun muncul di layar.
>
> Setelah pembayaran selesai, browser dialihkan kembali ke route aplikasi `/pesanan/pembayaran-selesai` (atau `/pesanan/pembayaran-gagal` jika gagal) dan statusnya diverifikasi ulang ke Midtrans Status API maupun webhook `midtrans-callback` yang diamankan verifikasi hash **SHA-512**. Jika statusnya `settlement` atau `capture`, status pembayaran di MySQL otomatis berubah menjadi `Lunas`.

---

## 5. Skrip Penutup (Outro — ±25 detik)

**Aksi Layar:**
- `[DEMO BROWSER]` Kembali ke halaman utama Viz3D atau Dashboard Panel Pemilik.

**Skrip Bicara:**
> Demikian penjelasan lengkap seluruh materi praktikum — mulai dari CRUD Routing Manual, Relasi Query Builder, Template, Notifikasi, Login & Middleware, Custom Helpers, Kode Otomatis, Upload File, Cetak PDF, Export Excel, Filter Data, sampai REST API Gemini dan Midtrans — pada proyek **Viz3D**.
>
> Terima kasih atas perhatiannya, mohon maaf jika ada kekurangan dalam penyampaian. Saya Ripa Mei Sandi Suryadinata, NIM 310124023848, pamit undur diri. Wassalamualaikum warahmatullahi wabarakatuh.
