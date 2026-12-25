# Skrip Video Demo Praktikum (2 Pembicara — 40 Menit) — Proyek Viz3D

**Nama Proyek:** Viz3D (Platform Jasa Desain Grafis & 3D Modelling)  
**Pembicara 1:** Rudi  
**Pembicara 2:** Ripa Mei Sandi Suryadinata (NIM 310124023848)  
**Target Durasi Total:** **40 menit 00 detik** (batas maksimal 45 menit)  
**Stack & Standar Proyek:** Laravel 13, PHP 8.3, MySQL (Laragon), **100% Query Builder (`DB::table`)** tanpa Eloquent ORM, validasi langsung di Controller (tanpa FormRequest), SweetAlert2, Chart.js, Google Gemini API, dan Midtrans Snap API (Sandbox) dengan `Http::withoutVerifying()`.

> **Catatan Pembagian Materi:**
> - **Rudi (7 materi, ±19 menit):** Praktek `CRUD 2`, `6`, `10`, `12`, `15`, `16`, `17`.
> - **Ripa (7 materi, ±19 menit):** Praktek `8`, `9`, `11`, `14`, `18`, `19`, `20`.
> - *(Praktek 14 — Kode/Nomor Otomatis — dimasukkan ke sesi Ripa agar beban materi seimbang 7 vs 7 dan pas 40 menit. Bila ingin ditukar ke Rudi tepat setelah Praktek 12, cukup tukar urutan bloknya saja.)*

---

## 1. Checklist Persiapan Sebelum Rekam (2 Orang)

- [ ] **Nyalakan Laragon** — pastikan **MySQL** (`127.0.0.1:3306`, database `viz3d`) berjalan.
- [ ] **Jalankan server Laravel:** `php artisan serve` (`http://127.0.0.1:8000`).
- [ ] **Tutup & sembunyikan file `.env` di editor!** `[JANGAN BUKA .env DI LAYAR]` agar `MIDTRANS_SERVER_KEY`, `GEMINI_API_KEY`, dan password database tidak ikut terekam.
- [ ] **Siapkan 4 akun uji** (dari `UserSeeder`, password default: `password`):
  - **Admin:** `admin@viz3d.id` (username: `admin`)
  - **Desainer Aktif:** `raka@viz3d.id` (username: `desainer`)
  - **Klien:** `klien1@viz3d.id` (username: `klien1`)
  - **Pemilik:** `pemilik@viz3d.id` (username: `pemilik`)
- [ ] **Siapkan file uji untuk demo upload (Rudi — Praktek 15):** 1 gambar `.png`/`.jpg` atau model 3D `.glb` (< 25 MB) dan 1 file `.zip` kecil untuk demo unggah hasil final.
- [ ] **Siapkan tab browser:**
  1. `http://127.0.0.1:8000` (Beranda Publik / Klien)
  2. `http://127.0.0.1:8000/login` (Halaman Login)
  3. `http://localhost/phpmyadmin` (Database `viz3d`: tabel `pesanan`, `katalog_layanan`, `users`, `komplain`, `mengelola_portofolio`)
  4. `http://127.0.0.1:8000/assistant` (Chatbot Gemini)
- [ ] **Atur giliran bicara:** Rudi menyelesaikan Sesi 1 (menit `01:00–20:00`), lalu estafet ke Ripa untuk Sesi 2 (menit `20:00–39:00`), dan ditutup bersama (`39:00–40:00`).

---

## 2. Tabel Peta Demo Cepat & Timecode (40 Menit)

| Timecode | Durasi | Pembicara | Praktek / Segmen | File Utama yang Dibuka |
| :--- | :---: | :---: | :--- | :--- |
| `00:00–01:00` | 1:00 | Ripa & Rudi | Pembukaan & Pengenalan Viz3D | Browser (`/`), VS Code |
| `01:00–04:30` | 3:30 | **Rudi** | **CRUD 2** — Routing Manual | `routes/web.php`, `MadminLayanan.php`, `CadminLayanan.php`, `admin/layanan/{view,tambah,edit}.blade.php` |
| `04:30–07:30` | 3:00 | **Rudi** | **Praktek 6** — Relasi Query Builder | `CadminPesanan.php` (L45–63), `admin/pesanan.blade.php` |
| `07:30–10:30` | 3:00 | **Rudi** | **Praktek 10** — Login & Seeder | `UserSeeder.php`, `routes/web.php`, `Cregistrasi.php` |
| `10:30–13:00` | 2:30 | **Rudi** | **Praktek 12** — Helpers | `app/Helpers/Viz3dHelper.php`, `composer.json`, `pemilik/dashboard.blade.php` |
| `13:00–16:00` | 3:00 | **Rudi** | **Praktek 15** — Upload File | `CdesainerHasilFinal.php`, `CdesainerPorto.php`, `desainer/portofolio/tambah.blade.php` |
| `16:00–18:00` | 2:00 | **Rudi** | **Praktek 16** — Cetak / PDF | `CpemilikLaporan.php`, `pemilik/cetak-keuangan.blade.php` |
| `18:00–20:00` | 2:00 | **Rudi** | **Praktek 17** — Export ke Excel | `CpemilikLaporan.php` (`pemesananExcel`, `keuanganExcel`) |
| `20:00–22:30` | 2:30 | **Ripa** | **Praktek 8** — Template & Breadcrumbs | `layout/publik.blade.php`, `layout/admin.blade.php`, `admin/layanan/tambah.blade.php`, `publik/beranda.blade.php` |
| `22:30–24:30` | 2:00 | **Ripa** | **Praktek 9** — Notifikasi | `CadminLayanan.php`, `layout/admin.blade.php`, `public/assets/js/admin-panel.js` |
| `24:30–27:00` | 2:30 | **Ripa** | **Praktek 11** — Middleware | `CekRole.php`, `bootstrap/app.php`, `routes/web.php` |
| `27:00–29:30` | 2:30 | **Ripa** | **Praktek 14** — Kode/Nomor Otomatis | `CadminLayanan.php`, `CdesainerPorto.php`, `CklienKomplain.php`, `CapiPembayaran.php` |
| `29:30–32:30` | 3:00 | **Ripa** | **Praktek 18** — Filter Data (di Model) | `MadminPesanan.php` (`terapkanFilter`), `MadminKomplain.php`, `admin/pesanan.blade.php` |
| `32:30–36:30` | 4:00 | **Ripa** | **Praktek 19** — API (REST, Gemini, Midtrans) | `routes/api.php`, `bootstrap/app.php`, `CapiPembayaran.php`, `Cassistant.php` |
| `36:30–39:00` | 2:30 | **Ripa** | **Praktek 20** — Modal (Form Modal) | `admin/pesanan.blade.php`, `klien/komplain.blade.php`, `desainer/hasil-final.blade.php` |
| `39:00–40:00` | 1:00 | Ripa & Rudi | Penutup & Kesimpulan | Browser (`/` atau `/pemilik/dashboard`) |

---

## 3. Pembukaan Bersama (`00:00 – 01:00` | 1 menit)

**Aksi Layar:**
- `[DEMO BROWSER]` Buka `http://127.0.0.1:8000`, scroll perlahan menampilkan katalog layanan, pratinjau model 3D, dan ulasan klien.

**Skrip Bicara — RIPA:**
> Halo, Assalamualaikum warahmatullahi wabarakatuh. Perkenalkan nama saya Ripa Mei Sandi Suryadinata, NIM 310124023848, bersama rekan saya Rudi.
>
> Pada video ini kami berdua akan menjelaskan secara lengkap seluruh implementasi praktikum pada proyek web **Viz3D** — sebuah platform layanan Desain Grafis dan 3D Modelling berbasis Laravel 13 dan MySQL yang memiliki empat peran pengguna: Klien/Pengunjung, Desainer, Admin, dan Pemilik.

**Skrip Bicara — RUDI:**
> Halo, saya Rudi. Sebagai informasi awal, seluruh proyek Viz3D ini kami bangun mengikuti standar praktikum dosen: **100% menggunakan Query Builder (`DB::table`)** tanpa Eloquent ORM, seluruh validasi ditulis langsung di Controller tanpa FormRequest terpisah, dan seluruh data sudah terhubung penuh ke MySQL tanpa data dummy.
>
> Video ini akan dibagi dua sesi: saya akan menjelaskan materi pertama yaitu Praktek CRUD 2, Relasi Query Builder, Login, Helpers, Upload File, Cetak PDF, dan Export Excel. Setelah itu dilanjutkan oleh Ripa untuk Template, Notifikasi, Middleware, Kode Otomatis, Filter Data, API, dan Form Modal. Langsung saja kita mulai dari Praktek CRUD 2!

---

# BAGIAN 1 — SESI RUDI (`01:00 – 20:00` | 19 Menit)

---

### 1. PRAKTEK CRUD 2 — Routing Manual (`01:00 – 04:30` | 3 menit 30 detik) — RUDI

**File & Baris:**
- `routes/web.php` (baris 46–52 untuk Katalog Layanan Admin; baris 58–66 Chatbot; baris 128–134 Portofolio Desainer)
- `app/Models/MadminLayanan.php` (baris 13–104)
- `app/Http/Controllers/CadminLayanan.php` (baris 14–114)
- Folder `resources/views/admin/layanan/` (`view.blade.php`, `tambah.blade.php`, `edit.blade.php`)

**Aksi Layar:**
- `[BUKA FILE]` `routes/web.php` → `[SOROT BARIS]` baris 46–52.
- `[BUKA FILE]` `app/Models/MadminLayanan.php` → `[SOROT BARIS]` baris 22–104 (`ambilSemua`, `cariById`, `simpan`, `ubah`, `hapus`).
- `[BUKA FILE]` `app/Http/Controllers/CadminLayanan.php` → `[SOROT BARIS]` baris 14–114 (`index`, `create`, `store`, `edit`, `update`, `destroy`).
- `[BUKA FILE]` Buka folder `resources/views/admin/layanan/` → tunjukkan `view.blade.php` (`@foreach`, `@method('DELETE')`), `tambah.blade.php` (`@csrf`), dan `edit.blade.php` (`@csrf`, `@method('PUT')`).
- `[DEMO BROWSER]` Login sebagai Admin (`admin@viz3d.id` / `password`), buka `/admin/layanan` → klik **Tambah Layanan** (`/admin/layanan/tambah`), isi form, simpan → klik **Ubah** (`/admin/layanan/{id}/edit`), ubah harga, simpan → klik **Hapus** untuk membuktikan CRUD penuh berjalan ke MySQL.

**Cuplikan Kode Acuan (`routes/web.php` L46–52):**
```php
Route::get('/admin/layanan', [CadminLayanan::class, 'index'])->name('admin.layanan');
Route::get('/admin/layanan/tambah', [CadminLayanan::class, 'create'])->name('admin.layanan.tambah');
Route::post('/admin/layanan/simpan', [CadminLayanan::class, 'store'])->name('admin.layanan.simpan');
Route::get('/admin/layanan/{id}/edit', [CadminLayanan::class, 'edit'])->name('admin.layanan.edit');
Route::put('/admin/layanan/{id}/update', [CadminLayanan::class, 'update'])->name('admin.layanan.update');
Route::delete('/admin/layanan/{id}/hapus', [CadminLayanan::class, 'destroy'])->name('admin.layanan.hapus');
```

**Skrip Bicara — RUDI:**
> Kita mulai dari **Praktek CRUD 2 dengan Routing Manual**. Di proyek Viz3D, penamaan Controller dan Model dibuat seragam dengan awalan huruf `C` untuk Controller dan `M` untuk Model. Sebagai contoh utama, kita lihat modul Kelola Katalog Layanan Admin yaitu `CadminLayanan.php` dan `MadminLayanan.php`.
>
> Pertama kita lihat `routes/web.php` baris 46 sampai 52. Di sini seluruh enam jalur CRUD didaftarkan secara manual, bukan memakai `Route::resource`. Ada `Route::get` untuk menampilkan daftar (`index`), `Route::get` untuk membuka halaman form tambah (`create`), `Route::post` untuk menyimpan data baru (`store`), `Route::get` dengan parameter `{id}` untuk halaman ubah (`edit`), `Route::put` untuk memperbarui (`update`), dan `Route::delete` untuk menghapus (`destroy`). Semuanya diberi nama lewat `->name(...)` agar mudah dipanggil di Blade dan redirect. Pola folder dan route manual yang sama juga kami terapkan di `admin/chatbot` dan `desainer/portofolio`.
>
> Sekarang kita buka Model `MadminLayanan.php`. Perhatikan di baris 13: class ini adalah class PHP biasa, tidak meng-`extends Model` milik Eloquent dan tidak memakai `$fillable`. Semua operasi database murni memakai Query Builder `DB::table('katalog_layanan')`. Method `ambilSemua()` mengambil data berurutan dari yang terbaru, `cariById()` mengambil satu baris dengan `where('id', $id)->first()`, `simpan()` memasukkan data lewat `insertGetId()` di dalam `DB::transaction()`, `ubah()` memperbarui baris dengan `update()`, dan `hapus()` menghapus dengan `delete()`.
>
> Lanjut ke Controller `CadminLayanan.php`. Di method `index()`, kita panggil `$mlayanan->ambilSemua()` lalu kirim ke view `admin.layanan.view`. Di `create()` kita tampilkan form tambah, lalu saat dikirim ke `store()`, seluruh aturan validasi seperti `kategori` harus `Desain Grafis` atau `3D Modelling`, `harga` minimal `1000`, dan `estimasi` 1 sampai 60 hari ditulis langsung di Controller memakai `$request->validate([...])` lengkap dengan pesan bahasa Indonesia — tanpa file FormRequest terpisah. Hal yang sama juga berlaku di `edit($id)`, `update($request, $id)`, dan `destroy($id)`.
>
> Untuk bagian View, setiap modul Admin dan Desainer yang punya fitur tambah dan edit sudah kami pecah ke dalam satu folder berisi tiga file: `view.blade.php`, `tambah.blade.php`, dan `edit.blade.php`. Kami sampaikan secara jujur bahwa tampilan HTML, CSS, dan Blade-nya dibantu oleh AI/Antigravity mengikuti wireframe proyek. Di `view.blade.php` kita pakai `@foreach` untuk meloop data layanan, di `tambah.blade.php` kita pakai `@csrf`, dan di `edit.blade.php` kita pakai `@csrf` plus `@method('PUT')` karena form HTML standar hanya mendukung GET dan POST.
>
> Sekarang mari kita demo langsung di browser: saya buka `/admin/layanan`, klik **Tambah Layanan**, isi data uji, klik **Simpan** — langsung masuk ke tabel dan MySQL. Lalu klik **Ubah**, ganti harganya, simpan — langsung berubah. Dan terakhir klik **Hapus**, konfirmasi, dan data langsung terhapus.

---

### 2. PRAKTEK 6 — Relasi dengan Query Builder (`04:30 – 07:30` | 3 menit) — RUDI

**File & Baris:**
- `app/Http/Controllers/CadminPesanan.php` (baris 45–63 — Query Builder `DB::table('pesanan')->leftJoin(...)` langsung di Controller sesuai `Materi All V8.pdf` hal. 59)
- `resources/views/admin/pesanan.blade.php` (baris 125–155)

**Aksi Layar:**
- `[BUKA PHPMYADMIN]` Tampilkan struktur tabel `pesanan` (sorot PK `id` dan FK `id_klien`, `id_layanan`, `id_desainer`) lalu bandingkan dengan tabel `users` dan `katalog_layanan`.
- `[BUKA FILE]` `app/Http/Controllers/CadminPesanan.php` → `[SOROT BARIS]` baris 45–63.
- `[BUKA FILE]` `resources/views/admin/pesanan.blade.php` → `[SOROT BARIS]` baris 125–155.
- `[DEMO BROWSER]` Buka `/admin/pesanan`, tunjukkan kolom Klien, Layanan, dan Desainer menampilkan nama lengkap hasil join (bukan angka ID).

**Cuplikan Kode Acuan (`app/Http/Controllers/CadminPesanan.php` L47–62):**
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
    ->orderBy('pesanan.created_at', 'DESC');
```

**Skrip Bicara — RUDI:**
> Berikutnya **Praktek 6 tentang Relasi Database menggunakan Query Builder**. Pertama kita lihat struktur databasenya di phpMyAdmin. Pada tabel `pesanan`, Primary Key-nya adalah `id`. Tabel ini terhubung ke tiga referensi lewat Foreign Key: `id_klien` menunjuk ke `users.id`, `id_desainer` juga menunjuk ke `users.id`, dan `id_layanan` menunjuk ke `katalog_layanan.id`.
>
> Mengikuti persis pola pada `Materi All V8.pdf` halaman 59, penggabungan tabel dengan Query Builder kita tulis **langsung di Controller** `CadminPesanan.php` di dalam method `index()` baris 47 sampai 62. Di sini kita melakukan `DB::table('pesanan')` lalu `leftJoin` ke tabel `users` dua kali dengan alias berbeda — `users as klien` dan `users as desainer` — supaya nama kolom `name`-nya tidak bentrok, lalu `leftJoin` juga ke `katalog_layanan`.
>
> Kenapa di seluruh Model Viz3D seperti `MadminPesanan`, `MadminKomplain`, dan `MpemilikLaporan` kami memilih `leftJoin`? Karena pada pesanan baru yang masih berstatus Antrean, kolom `id_desainer` masih boleh bernilai `NULL`. Kalau kita pakai `join` biasa atau *inner join*, maka pesanan yang belum punya desainer akan hilang dan tidak tampil di daftar Admin.
>
> Sebagai perbandingan tiga jenis join di Query Builder: pertama `join` (*inner join*) hanya mengambil baris yang punya pasangan cocok di tabel kiri maupun kanan. Kedua `leftJoin` — yang kita pakai di kode ini — mempertahankan seluruh data dari tabel utama di sebelah kiri (`pesanan`) walaupun pasangan di kanannya kosong. Ketiga `rightJoin` adalah kebalikan dari `leftJoin`, yaitu mempertahankan semua baris di tabel kanan. Di proyek ini `rightJoin` memang tidak dipakai langsung karena tabel transaksi utamanya selalu ditaruh di sebelah kiri.
>
> Di bagian `select()`, kita beri alias seperti `klien.name as nama_klien` dan `desainer.name as nama_desainer`, lalu Controller mengirimkannya ke view `admin/pesanan.blade.php`. Jadi di browser, Admin melihat langsung nama klien, nama paket layanan, dan nama desainer secara utuh — bukan angka ID mentah.

---

### 3. PRAKTEK 10 — Login (`07:30 – 10:30` | 3 menit) — RUDI

**File & Baris:**
- `database/seeders/UserSeeder.php` (baris 15–112)
- `routes/web.php` (baris 25–45)
- `app/Http/Controllers/Cregistrasi.php` (baris 245–360)

**Aksi Layar:**
- `[JANGAN BUKA .env DI LAYAR]`
- `[BUKA FILE]` `database/seeders/UserSeeder.php` → `[SOROT BARIS]` baris 17–40 dan baris 98–112 (Query Builder `DB::table('users')` + `Hash::make('password')`).
- `[BUKA FILE]` `routes/web.php` → `[SOROT BARIS]` baris 25–45 (pemisahan route publik vs route ber-middleware).
- `[BUKA FILE]` `app/Http/Controllers/Cregistrasi.php` → `[SOROT BARIS]` `prosesLogin()` dan `logout()`.
- `[DEMO BROWSER]` Buka `/login`, coba masukkan password salah (tunjukkan pesan error), lalu login benar sebagai Admin (`admin@viz3d.id`) → otomatis masuk `/admin/layanan`, lalu klik **Keluar** (Logout) → kembali ke beranda.

**Cuplikan Kode Acuan (`app/Http/Controllers/Cregistrasi.php` L255–305 & L345–355):**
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

**Skrip Bicara — RUDI:**
> Sekarang kita masuk ke **Praktek 10 tentang Sistem Login**. Pertama kita lihat `database/seeders/UserSeeder.php`. Di sini sudah disiapkan lima akun awal untuk keempat peran Viz3D: akun Pemilik (`pemilik@viz3d.id`), Admin (`admin@viz3d.id`), Desainer Internal (`raka@viz3d.id`), Desainer Freelance yang statusnya menunggu verifikasi (`nadia@viz3d.id`), dan Klien (`klien1@viz3d.id`). Semua password-nya dienkripsi memakai `Hash::make('password')` dan penyimpanannya ke database juga murni pakai Query Builder `DB::table('users')`.
>
> Selanjutnya di `routes/web.php`, rute kita bagi dengan tegas. Halaman publik seperti beranda (`/`), portofolio, chatbot, register, dan login bisa dibuka siapa saja. Sedangkan fitur panel Admin, Desainer, Pemilik, dan pemesanan Klien wajib melewati middleware autentikasi dan peran.
>
> Proses loginnya ada di `Cregistrasi.php` method `prosesLogin()`. Pengguna bisa masuk memakai email maupun username. Sistem mencarinya lewat `DB::table('users')`, lalu mencocokkan password menggunakan `Hash::check()`. Sebelum membuat sesi, sistem juga mengecek status akun — misalnya kalau desainer dinonaktifkan Admin atau masih menunggu verifikasi, loginnya langsung ditolak dengan pesan yang jelas.
>
> Jika valid, kita jalankan `Auth::loginUsingId()` diikuti `$request->session()->regenerate()` untuk mencegah *session fixation*, lalu pengguna diarahkan otomatis sesuai levelnya: Pemilik ke `/pemilik/dashboard`, Admin ke `/admin/layanan`, Desainer ke `/desainer/portofolio`, dan Klien ke beranda.
>
> Terakhir untuk proses keluar di method `logout()`, kita panggil `Auth::logout()`, `$request->session()->invalidate()`, dan `$request->session()->regenerateToken()` supaya sesi lama dan token CSRF benar-benar hangus. Mari kita coba langsung di browser: login gagal dulu, lalu login sukses, lalu logout.

---

### 4. PRAKTEK 12 — Helpers (`10:30 – 13:00` | 2 menit 30 detik) — RUDI

**File & Baris:**
- `app/Helpers/Viz3dHelper.php` (baris 1–116)
- `composer.json` (baris 21–29)
- `resources/views/admin/pesanan.blade.php` (baris 121, 146, 155) & `resources/views/pemilik/dashboard.blade.php` (baris 34, 39, 98)

**Aksi Layar:**
- `[BUKA FILE]` `app/Helpers/Viz3dHelper.php` → `[SOROT BARIS]` ke-4 fungsi global: `formatRupiah()`, `tanggalIndo()`, `kelasBadgeStatus()`, dan `buatKodeOtomatis()`.
- `[BUKA FILE]` `composer.json` → `[SOROT BARIS]` baris 21–26 (`"autoload" -> "files"`).
- `[BUKA FILE]` `resources/views/pemilik/dashboard.blade.php` & `resources/views/admin/pesanan.blade.php` → sorot pemanggilan langsung `{{ formatRupiah(...) }}` dan `{{ kelasBadgeStatus(...) }}`.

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

**Skrip Bicara — RUDI:**
> Masuk ke **Praktek 12 tentang Custom Helpers**. Supaya kode pemformatan yang sering dipakai tidak ditulis berulang-ulang di banyak file, kami membuat satu file helper global di `app/Helpers/Viz3dHelper.php`. Setiap fungsinya dibungkus `if (!function_exists(...))` agar aman dari bentrok nama fungsi.
>
> Di dalamnya ada tiga fungsi utama: pertama `formatRupiah($nominal)` yang mengubah angka seperti `150000` menjadi `Rp 150.000`. Kedua `tanggalIndo($tanggal, $denganWaktu)` untuk mengubah format tanggal MySQL menjadi bahasa Indonesia, misalnya `24 Desember 2026`. Ketiga `kelasBadgeStatus($status)` yang memetakan status seperti `Dikerjakan`, `Revisi`, atau `Selesai` ke kelas CSS badge yang sesuai.
>
> Supaya Laravel otomatis mengenali file ini secara global tanpa perlu `use` atau `require`, kita daftarkan `"app/Helpers/Viz3dHelper.php"` di dalam `composer.json` pada blok `"autoload" -> "files"`, lalu kita jalankan `composer dump-autoload` di terminal — tanpa menambah package Composer baru.
>
> Contoh penerapannya bisa dilihat langsung di `pemilik/dashboard.blade.php`, `pemilik/keuangan.blade.php`, `admin/layanan/view.blade.php`, dan `admin/pesanan.blade.php`, di mana kita cukup memanggil `{{ formatRupiah($p['harga']) }}`, `{{ tanggalIndo(now(), true) }}`, dan `{{ kelasBadgeStatus($p['status']) }}`.

---

### 5. PRAKTEK 15 — Upload File (`13:00 – 16:00` | 3 menit) — RUDI

**File & Baris:**
- Folder fisik `public/uploads/` (`portofolio/`, `berkas_desainer/`, `hasil_desain/`, `hasil_final/`, `referensi/`, `komplain/`)
- `resources/views/desainer/portofolio/tambah.blade.php` (baris 40 — `enctype="multipart/form-data"`)
- `app/Http/Controllers/CdesainerPorto.php` (baris 88–137)
- `app/Http/Controllers/CdesainerHasilFinal.php` (baris 64–144)

**Aksi Layar:**
- `[BUKA FILE]` Tunjukkan folder `public/uploads/` di sidebar VS Code.
- `[BUKA PHPMYADMIN]` Tampilkan tabel `mengelola_portofolio` kolom `file_karya` (atau tabel `pesanan` kolom `file_hasil_final`) untuk membuktikan yang disimpan ke database hanyalah teks path file.
- `[BUKA FILE]` `resources/views/desainer/portofolio/tambah.blade.php` → sorot `enctype="multipart/form-data"`.
- `[BUKA FILE]` `app/Http/Controllers/CdesainerPorto.php` → `[SOROT BARIS]` baris 88–130 (validasi ukuran & ekstensi, penamaan unik `date('YmdHis') . '_' . uniqid()`, dan `$file->move($folderTujuan, $namaFile)`).
- `[DEMO BROWSER]` Login sebagai Desainer (`raka@viz3d.id`), buka `/desainer/portofolio/tambah`, unggah 1 gambar atau file 3D `.glb`, klik **Simpan** → tunjukkan hasilnya langsung tampil di galeri Portofolio Saya.

**Cuplikan Kode Acuan (`app/Http/Controllers/CdesainerPorto.php` L112–128):**
```php
$namaFile = date('YmdHis') . '_' . uniqid() . '.' . $ekstensi;
$folderTujuan = public_path('uploads/portofolio');
if (!File::isDirectory($folderTujuan)) {
    File::makeDirectory($folderTujuan, 0755, true);
}
$file->move($folderTujuan, $namaFile);

$mporto->simpan([
    ...
    'file_karya' => 'uploads/portofolio/' . $namaFile,
]);
```

**Skrip Bicara — RUDI:**
> Lanjut ke **Praktek 15 tentang Upload File**. Di Viz3D, seluruh file fisik yang diunggah oleh pengguna disimpan rapi di dalam folder `public/uploads/` dan dipisahkan sesuai modulnya: ada `uploads/portofolio` untuk karya desainer, `uploads/berkas_desainer` untuk pendaftaran freelance, `uploads/hasil_desain` dan `uploads/hasil_final` untuk file proyek, serta `uploads/komplain` untuk bukti komplain klien.
>
> Hal penting yang kita terapkan: file biner tidak pernah disimpan ke dalam tabel MySQL. Di database, seperti kolom `file_karya` pada tabel `mengelola_portofolio` atau `file_hasil_final` pada tabel `pesanan`, yang disimpan hanyalah string path relatifnya, misalnya `uploads/portofolio/20261224_676a...png`.
>
> Alurnya dari depan ke belakang: pertama di View `desainer/portofolio/tambah.blade.php`, tag `<form>` wajib menambahkan atribut `enctype="multipart/form-data"` agar browser bisa mengirim data biner file.
>
> Kedua di Controller `CdesainerPorto.php` (dan pola yang sama di `CdesainerHasilFinal.php`), file divalidasi ukuran maksimalnya dan ekstensinya dicek ketat — misalnya untuk portofolio hanya mengizinkan `.png`, `.jpg`, `.jpeg`, `.webp`, `.svg`, dan model 3D `.glb`/`.gltf`. Kemudian file diberi nama unik memakai kombinasi timestamp `date('YmdHis')` dan `uniqid()` agar tidak saling menimpa, lalu dipindahkan ke folder tujuan dengan `$file->move($folderTujuan, $namaFile)`. Kalau desainer menghapus atau mengganti karya, file lama di disk juga otomatis dibersihkan dengan `File::delete()`.
>
> Ketiga di Model `MdesainerPorto.php`, path teksnya disimpan ke MySQL lewat Query Builder `DB::table('mengelola_portofolio')->insertGetId(...)`. Mari kita coba unggah satu file karya di browser sekarang.

---

### 6. PRAKTEK 16 — Cetak Laporan / PDF (`16:00 – 18:00` | 2 menit) — RUDI

**File & Baris:**
- `routes/web.php` (baris 158, 161)
- `app/Http/Controllers/CpemilikLaporan.php` (baris 85–102 dan baris 168–185)
- `resources/views/pemilik/cetak-pemesanan.blade.php` & `resources/views/pemilik/cetak-keuangan.blade.php`

**Aksi Layar:**
- `[BUKA FILE]` `app/Http/Controllers/CpemilikLaporan.php` → `[SOROT BARIS]` `pemesananPdf()` (baris 85–102) & `keuanganPdf()` (baris 168–185).
- `[BUKA FILE]` `resources/views/pemilik/cetak-keuangan.blade.php` → sorot kop laporan, `@media print` (`.no-print { display: none !important; }`), `tanggalIndo(now(), true)`, dan `window.print()`.
- `[DEMO BROWSER]` Login sebagai Pemilik (`pemilik@viz3d.id`), buka `/pemilik/keuangan`, klik tombol **Download PDF** → tampilkan halaman cetak rapi yang otomatis membuka dialog Print / Save as PDF.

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

**Skrip Bicara — RUDI:**
> Berikutnya **Praktek 16 tentang Cetak Laporan ke PDF**. Di Panel Pemilik, fitur ini ada di halaman Laporan Pemesanan dan Laporan Keuangan, dan sengaja kami bangun ringan tanpa menambah package Composer tambahan.
>
> Di `CpemilikLaporan.php`, method `pemesananPdf()` dan `keuanganPdf()` tetap menerima parameter filter tanggal `dari`, `sampai`, dan `cari` yang sedang aktif di layar, lalu mengambil data aktualnya dari MySQL lewat `MpemilikLaporan` dan mengirimkannya ke tampilan cetak khusus: `cetak-pemesanan.blade.php` dan `cetak-keuangan.blade.php`.
>
> Di dalam view cetak tersebut sudah disusun kop laporan Viz3D Studio, periode filter, waktu cetak memakai helper `tanggalIndo()`, tabel ringkasan perhitungan laba bersih, dan daftar transaksi. Kita gunakan aturan CSS `@media print` untuk menyembunyikan tombol cetak (`.no-print`) saat dicetak, dan begitu halaman selesai dimuat, `window.print()` otomatis terpanggil sehingga Pemilik tinggal pilih **Save as PDF** atau langsung cetak ke printer.

---

### 7. PRAKTEK 17 — Export ke Excel (`18:00 – 20:00` | 2 menit) — RUDI

**File & Baris:**
- `routes/web.php` (baris 159, 162)
- `app/Http/Controllers/CpemilikLaporan.php` (baris 107–142 dan baris 190–225)

**Aksi Layar:**
- `[BUKA FILE]` `app/Http/Controllers/CpemilikLaporan.php` → `[SOROT BARIS]` `keuanganExcel()` (baris 190–225).
- `[DEMO BROWSER]` Di halaman `/pemilik/keuangan` dan `/pemilik/pemesanan`, klik tombol **Download Excel** → tunjukkan file `.xls` berstempel waktu langsung terunduh di browser.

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

**Skrip Bicara — RUDI:**
> Terakhir di sesi saya adalah **Praktek 17 tentang Export ke Excel**. Masih di `CpemilikLaporan.php`, untuk method `pemesananExcel()` dan `keuanganExcel()`, kami memakai fitur bawaan Laravel yaitu `response()->streamDownload()` tanpa perlu instal library eksternal.
>
> Nama filenya otomatis diberi stempel waktu, misalnya `laporan-keuangan-20261225-153000.xls`, dengan header `Content-Type: application/vnd.ms-excel; charset=UTF-8` dan awalan BOM UTF-8 (`\xEF\xBB\xBF`) agar karakter teks tidak berantakan saat dibuka di Microsoft Excel.
>
> Di dalam callback-nya, kita cetak tabel HTML rapi mulai dari judul laporan, rentang tanggal filter, ringkasan Omzet Kotor, Komisi Desainer, Refund, Biaya Operasional, Laba Bersih, sampai seluruh baris transaksi. Mari kita klik tombol **Download Excel** di browser — file `.xls` langsung terunduh.
>
> Sekian tujuh materi dari saya. Selanjutnya, materi Template, Notifikasi, Middleware, Kode Otomatis, Filter Data, API, dan Form Modal akan dijelaskan oleh Ripa. Silakan, Ripa!

---

# BAGIAN 2 — SESI RIPA (`20:00 – 39:00` | 19 Menit)

---

### 8. PRAKTEK 8 — Template (`20:00 – 22:30` | 2 menit 30 detik) — RIPA

**File & Baris:**
- Folder `public/assets/` (`css/`, `images/`, `3D/`, `js/`)
- `resources/views/layout/publik.blade.php` (baris 1–30, baris 271)
- `resources/views/layout/admin.blade.php` (baris 9–17, baris 104–117)
- `resources/views/admin/layanan/tambah.blade.php` (baris 1–12)
- `resources/views/publik/beranda.blade.php` (baris 1–12)

**Aksi Layar:**
- `[BUKA FILE]` Tunjukkan folder `public/assets/` di sidebar VS Code (`css`, `images`, `3D` berisi file `.glb`, `js`).
- `[BUKA FILE]` `resources/views/layout/admin.blade.php` → `[SOROT BARIS]` pemanggilan `{{ asset('assets/...') }}`, `@yield('judul')`, blok `<nav aria-label="Breadcrumb">` (`@hasSection('breadcrumb')`), dan `@yield('konten')`.
- `[BUKA FILE]` `resources/views/admin/layanan/tambah.blade.php` → `[SOROT BARIS]` `@extends('layout.admin')`, `@section('judul')`, `@section('breadcrumb')`, dan `@section('konten')`.
- `[DEMO BROWSER]` Tampilkan breadcrumb 2 tingkat di `/admin/layanan` (`Panel Admin > Kelola Katalog Layanan`), klik **Tambah Layanan** → tunjukkan breadcrumb 3 tingkat (`Panel Admin > Kelola Katalog Layanan > Tambah Layanan`), lalu tunjukkan halaman beranda Klien (`/`).

**Cuplikan Kode Acuan (`resources/views/layout/admin.blade.php` L103–117):**
```blade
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

**Skrip Bicara — RIPA:**
> Terima kasih Rudi! Sekarang saya lanjutkan ke **Praktek 8 tentang Template Blade**. Pertama, untuk penempatan asset statis, semuanya dikelompokkan rapi di dalam folder `public/assets/`: ada `css` untuk `main.css`, `admin.css`, dan `klien&pengguna.css`, folder `images` untuk logo dan gambar, folder `3D` berisi file model `.glb`, dan folder `js` untuk skrip interaksi. Semuanya dipanggil di Blade memakai helper `{{ asset('assets/...') }}` supaya alamatnya selalu akurat di route apa pun.
>
> Untuk layout master, Viz3D memiliki empat kerangka utama di folder `resources/views/layout/`: `publik.blade.php`, `admin.blade.php`, `desainer.blade.php`, dan `pemilik.blade.php`. Di dalam layout master ini, kita sediakan slot `@yield('judul')` untuk title tab browser, `@yield('breadcrumb')` untuk jalur navigasi, `@yield('konten')` untuk isi utama halaman, serta `@stack('skrip')` untuk menyisipkan file JS khusus halaman tertentu.
>
> Khusus untuk **breadcrumbs**, sudah kami pasang otomatis di ketiga layout panel (`admin`, `desainer`, dan `pemilik`) memakai `<nav aria-label="Breadcrumb">`. Secara default ia menampilkan jalur 2 tingkat seperti `Panel Admin > Kelola Katalog Layanan`. Nah, pada halaman form anak seperti `admin/layanan/tambah.blade.php` atau `desainer/portofolio/tambah.blade.php`, kita cukup menimpa `@section('breadcrumb')` sehingga otomatis tampil jalur 3 tingkat yang bisa diklik kembali.
>
> Lalu pada setiap view anak — termasuk halaman utama pengguna dan klien di `publik/beranda.blade.php` — kita tinggal menulis `@extends('layout.publik')` dan mengisi `@section('konten')`, sehingga navbar, footer, dan CSS cukup dikelola di satu tempat saja.

---

### 9. PRAKTEK 9 — Notifikasi (`22:30 – 24:30` | 2 menit) — RIPA

**File & Baris:**
- `app/Http/Controllers/CadminLayanan.php` (baris 65–114)
- `resources/views/layout/admin.blade.php` (baris 135–168)
- `public/assets/js/admin-panel.js` (handler konfirmasi hapus SweetAlert2)

**Aksi Layar:**
- `[BUKA FILE]` `app/Http/Controllers/CadminLayanan.php` → `[SOROT BARIS]` `->with('status', [...])` pada `store()`, `update()`, dan `destroy()`.
- `[BUKA FILE]` `resources/views/layout/admin.blade.php` → `[SOROT BARIS]` blok `@if (session('status'))` dan `@if ($errors->any())` yang memanggil `Swal.fire(...)`.
- `[DEMO BROWSER]` Tunjukkan notifikasi validasi gagal (submit form kosong), notifikasi sukses simpan/ubah, serta popup konfirmasi SweetAlert2 saat klik tombol **Hapus** atau **Keluar**.

**Cuplikan Kode Acuan (`resources/views/layout/admin.blade.php` L142–155):**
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

**Skrip Bicara — RIPA:**
> Lanjut ke **Praktek 9 yaitu Notifikasi**. Di proyek Viz3D, mekanisme notifikasi dibagi dua: notifikasi hasil aksi (*session flash message*) dan dialog konfirmasi sebelum aksi destruktif.
>
> Setiap kali Controller selesai memproses simpan, ubah, atau hapus — seperti di `CadminLayanan.php` — kita mengirimkan session flash memakai `->with('status', ['judul' => ..., 'pesan' => ..., 'icon' => 'success'])`. Pesan ini hanya hidup untuk satu kali request berikutnya.
>
> Kemudian di seluruh layout master seperti `layout/admin.blade.php`, kita pasang pengecekan `@if (session('status'))` yang otomatis memicu popup **SweetAlert2** sesuai ikon dan warna panduannya. Begitu juga jika validasi Controller gagal, blok `@if ($errors->any())` otomatis mengumpulkan semua pesan error dan menampilkannya rapi dalam satu popup peringatan.
>
> Sementara untuk aksi hapus data atau tombol keluar, tombol tersebut tidak langsung men-submit form, melainkan dicegat dulu oleh JavaScript untuk menampilkan dialog konfirmasi *"Yakin ingin menghapus?"*. Baru setelah pengguna menekan tombol konfirmasi, form `DELETE` atau `POST /logout` dikirim ke server.

---

### 10. PRAKTEK 11 — Middleware (`24:30 – 27:00` | 2 menit 30 detik) — RIPA

**File & Baris:**
- `app/Http/Middleware/CekRole.php` (baris 16–81)
- `bootstrap/app.php` (baris 15–19)
- `routes/web.php` (baris 44, 95, 126, 156)

**Aksi Layar:**
- `[BUKA FILE]` `app/Http/Middleware/CekRole.php` → `[SOROT BARIS]` pengecekan `Auth::check()` (baris 18), pengecekan live desainer nonaktif (baris 29–61), dan pengecekan array `$roles` (baris 63–78).
- `[BUKA FILE]` `bootstrap/app.php` → `[SOROT BARIS]` baris 15–19 (`$middleware->alias(['role' => CekRole::class])`).
- `[DEMO BROWSER]` Login sebagai Klien (`klien1@viz3d.id`), lalu ketik manual di address bar `http://127.0.0.1:8000/admin/layanan` dan `http://127.0.0.1:8000/pemilik/dashboard` → tunjukkan langsung diblokir dengan notifikasi *"Akses Ditolak"*.

**Cuplikan Kode Acuan (`app/Http/Middleware/CekRole.php` L29–44):**
```php
if ($levelUser === 'desainer') {
    $idUser = (int) ($user->id ?? 0);
    $email  = isset($user->email) ? (string) $user->email : null;

    if ($idUser > 0 && MadminKelolaDesainer::apakahDesainerNonaktif($idUser, $email)) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('status', [...]);
    }
}
```

**Skrip Bicara — RIPA:**
> Sekarang **Praktek 11 tentang Middleware**. Untuk membatasi hak akses empat peran di Viz3D, saya membuat middleware kustom `CekRole.php` di folder `app/Http/Middleware/`. Karena ini Laravel 13 yang sudah tidak memakai `Kernel.php`, pendaftarannya dilakukan di `bootstrap/app.php` baris 16 menggunakan `$middleware->alias(['role' => CekRole::class])`.
>
> Setelah terdaftar, di `routes/web.php` kita cukup membungkus grup rute dengan `Route::middleware(['auth', 'role:admin'])`, `role:desainer`, `role:klien`, atau `role:pemilik`.
>
> Di dalam `CekRole.php` ada tiga lapisan keamanan: pertama mengecek apakah pengguna sudah login lewat `Auth::check()`. Kedua — fitur khusus untuk kebutuhan S2-7-d — jika yang sedang login adalah `desainer`, middleware mengecek langsung status terkininya ke database MySQL lewat Query Builder `MadminKelolaDesainer::apakahDesainerNonaktif()`. Jadi apabila Admin menonaktifkan akun desainer saat ia masih aktif bekerja, sesinya langsung di-logout paksa di request berikutnya. Ketiga, middleware mencocokkan `$levelUser` dengan daftar `$roles` yang diizinkan; jika tidak cocok, langsung diarahkan balik ke halaman perannya dengan pesan *"Akses Ditolak"*.

---

### 11. PRAKTEK 14 — Kode atau Nomor Otomatis (`27:00 – 29:30` | 2 menit 30 detik) — RIPA

**File & Baris:**
- `app/Http/Controllers/CadminLayanan.php` (`kodeLayanan()` -> `LYN-0001`)
- `app/Http/Controllers/CdesainerPorto.php` (`kodePortofolio()` -> `PRT-0001`)
- `app/Http/Controllers/CklienKomplain.php` (`kodeKomplain()` -> `KMP-YYMM0001`)
- `app/Http/Controllers/CapiPembayaran.php` (`kodePesanan()` -> `ORD-YYMM0001`) & `Cpesanan.php` (`no_pesanan()`)

**Aksi Layar:**
- `[BUKA FILE]` `app/Http/Controllers/CadminLayanan.php` → `[SOROT BARIS]` `private function kodeLayanan()` dan `create()`.
- `[BUKA FILE]` `app/Http/Controllers/CapiPembayaran.php` → `[SOROT BARIS]` `private function kodePesanan()` (format reset per bulan `ORD-YYMM0001`).
- `[DEMO BROWSER]` Buka `/admin/layanan/tambah` → tunjukkan input `ID Layanan (Otomatis)` sudah terisi otomatis `LYN-...` secara `readonly`.

**Cuplikan Kode Acuan (`app/Http/Controllers/CapiPembayaran.php` — `kodePesanan()`):**
```php
private function kodePesanan(): string
{
    $awalan = 'ORD-' . date('ym');
    $terakhir = DB::table('pesanan')
        ->where('no_pesanan', 'like', $awalan . '%')
        ->orderByDesc('no_pesanan')
        ->value('no_pesanan');

    $nomorBaru = empty($terakhir) ? 1 : (((int) substr((string) $terakhir, strlen($awalan))) + 1);
    return $awalan . str_pad((string) $nomorBaru, 4, '0', STR_PAD_LEFT);
}
```

**Skrip Bicara — RIPA:**
> Masuk ke **Praktek 14 tentang Kode atau Nomor Otomatis**. Mengikuti persis pola `Materi All V8.pdf` halaman 88 sampai 89, fungsi pembuatan kode otomatisnya saya letakkan langsung sebagai `private function` di masing-masing Controller: `kodeLayanan()` di `CadminLayanan` (`LYN-0001`), `kodePortofolio()` di `CdesainerPorto` (`PRT-0001`), `kodeKomplain()` di `CklienKomplain` (`KMP-YYMM0001`), dan `kodePesanan()` di `CapiPembayaran` (`ORD-YYMM0001`).
>
> Alur logikanya memakai Query Builder: kita ambil kode terakhir yang diawali prefix-nya dengan `orderByDesc()->value()`, lalu kita potong angka belakangnya dengan `substr()`, kita tambah `1`, dan kita format ulang menjadi 4 digit memakai `str_pad(..., 4, '0', STR_PAD_LEFT)`.
>
> Dan saat membuka form tambah seperti `/admin/layanan/tambah`, Controller langsung mengirimkan `$kodeLayanan` ke input `readonly` di view sehingga admin langsung melihat nomor kode berikutnya sebelum menyimpan.

---

### 12. PRAKTEK 18 — Filter Data (`29:30 – 32:30` | 3 menit) — RIPA

**File & Baris:**
- `app/Models/MadminPesanan.php` (`terapkanFilter()` — `whereBetween`, kategori, status, dan `LIKE`)
- `app/Models/MadminKomplain.php` (`terapkanFilter()`)
- `app/Http/Controllers/CadminPesanan.php` (pemanggilan `$mpesanan->terapkanFilter(...)`)
- `resources/views/admin/pesanan.blade.php` (form `<form method="GET">` dengan `request('...')` dan tombol Reset Filter)

**Aksi Layar:**
- `[BUKA FILE]` `app/Models/MadminPesanan.php` → `[SOROT BARIS]` method `terapkanFilter()` (`whereBetween` untuk rentang tanggal, kategori, status, dan pencarian `LIKE`).
- `[BUKA FILE]` `app/Http/Controllers/CadminPesanan.php` → `[SOROT BARIS]` pemanggilan `$mpesanan->terapkanFilter($query, $dari, $sampai, $katFilter, $statFilter, $kataCari)`.
- `[DEMO BROWSER]` Buka `/admin/pesanan`, isi filter kategori `3D Modelling` + rentang tanggal, klik **Filter** → tunjukkan URL query string dan nilai input tetap terisi. Coba cari kata kunci yang tidak ada → tampil pesan kosong ramah. Lalu klik **Reset Filter**.

**Cuplikan Kode Acuan (`app/Models/MadminPesanan.php` — `terapkanFilter()`):**
```php
if ($dari && $sampai) {
    $query->whereBetween('pesanan.created_at', [
        $dari . ' 00:00:00',
        $sampai . ' 23:59:59',
    ]);
}
```

**Skrip Bicara — RIPA:**
> Selanjutnya **Praktek 18 tentang Filter Data Server-Side**. Di proyek Viz3D, query relasi `leftJoin` dibuat di Controller `CadminPesanan::index()`, lalu proses penyaringan atau filter datanya dipisahkan rapi ke dalam Model `MadminPesanan::terapkanFilter()` — pola yang sama juga kami pakai di `MadminKomplain::terapkanFilter()` dan `MpemilikLaporan`.
>
> Di view `admin/pesanan.blade.php`, toolbar filternya dibungkus `<form method="GET">`. Di Model `MadminPesanan.php`, jika tanggal `dari` dan `sampai` diisi, dijalankan `$query->whereBetween('pesanan.created_at', [...])`, ditambah filter kategori, status pengerjaan, dan pencarian kata kunci `LIKE`.
>
> Di sisi tampilan, setiap kolom input menyimpan kembali nilai pilihan lewat `request('...')`, tersedia tombol **Reset Filter**, dan kalau hasil kosong muncul tampilan pesan ramah.

---

### 13. PRAKTEK 19 — API (REST API, Gemini AI, & Midtrans Snap) (`32:30 – 36:30` | 4 menit) — RIPA

**File & Baris:**
- `routes/api.php` (baris 1–15)
- `bootstrap/app.php` (baris 9–14, baris 20–24)
- `app/Http/Controllers/CapiPembayaran.php` (baris 27–45, baris 225–275, baris 515–680)
- `app/Http/Controllers/Cassistant.php` (baris 52–120)
- `routes/web.php` (baris 91–92 untuk return URL `/pesanan/pembayaran-selesai` & `/pesanan/pembayaran-gagal`)

**Aksi Layar:**
- `[JANGAN BUKA .env DI LAYAR]` — Ingatkan pemirsa bahwa key diambil aman lewat `config/services.php` dan `.env` tidak dibuka demi keamanan.
- `[BUKA FILE]` `routes/api.php` & `bootstrap/app.php` → `[SOROT BARIS]` versioning `/api/v1/pembayaran/...` dan `shouldRenderJsonWhen`.
- `[BUKA FILE]` `app/Http/Controllers/CapiPembayaran.php` → `[SOROT BARIS]` `jsonResponse()` (wrapper `status`, `message`, `data`, `JSON_PRETTY_PRINT`), `Validator::make()` (HTTP 422), `Http::withBasicAuth(...)->withoutVerifying()`, dan verifikasi signature **SHA-512** di `midtransCallback()`.
- `[BUKA FILE]` `app/Http/Controllers/Cassistant.php` → `[SOROT BARIS]` request ke Google Gemini API dengan `Http::withoutVerifying()`.
- `[DEMO BROWSER]`
  1. Buka `/assistant`, kirim pertanyaan (misalnya: *"Paket 3D Modelling apa saja yang ada dan berapa harganya?"*) → tunjukkan jawaban langsung dari Gemini AI plus kartu rekomendasi paket dari database.
  2. Login sebagai Klien (`klien1@viz3d.id`) → buka `/pesanan/buat` → isi sampai Langkah 5 → klik **Bayar dan Pesan** → tunjukkan popup **Midtrans Snap Sandbox** terbuka, lakukan simulasi bayar (VA/QRIS Sandbox), lalu tunjukkan redirect otomatis ke `/pesanan/pembayaran-selesai` yang langsung mengubah status pesanan di MySQL menjadi `Lunas`.

**Cuplikan Kode Acuan (`routes/api.php` L6–14 & `CapiPembayaran.php` L636–640):**
```php
Route::prefix('v1')->group(function () {
    Route::post('/pembayaran/snap', [CapiPembayaran::class, 'buatSnap'])->name('api.v1.pembayaran.snap');
    Route::get('/pembayaran/{no_pesanan}/status', [CapiPembayaran::class, 'cekStatus'])->name('api.v1.pembayaran.status');
    Route::post('/pembayaran/midtrans-callback', [CapiPembayaran::class, 'midtransCallback'])->name('api.v1.pembayaran.callback');
});
```
```php
$signatureValid = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);
if (!hash_equals($signatureValid, $signatureDiterima)) {
    return $this->jsonResponse('error', 'Signature key Midtrans tidak valid (Unauthorized).', null, 401);
}
```

**Skrip Bicara — RIPA:**
> Sekarang **Praktek 19 tentang API**, yang di proyek Viz3D mencakup tiga bagian: arsitektur REST API internal sesuai standar dosen, integrasi Google Gemini AI untuk Chatbot, dan integrasi pembayaran Midtrans Snap API mode Sandbox.
>
> Pertama, seluruh endpoint REST API didaftarkan di `routes/api.php` dengan versioning `prefix('v1')`, dan diaktifkan di `bootstrap/app.php` lengkap dengan paksaan respons JSON untuk semua rute `/api/*`. Di `CapiPembayaran.php`, semua respons dibungkus lewat helper `jsonResponse()` yang selalu konsisten mengembalikan `status`, `message`, dan `data` dengan `JSON_PRETTY_PRINT`, serta memakai `Validator::make()` yang mengembalikan kode `422` bila input tidak valid.
>
> Kedua, integrasi **Gemini Google AI Studio** di `Cassistant.php`. Saat klien bertanya di halaman `/assistant`, server membaca API Key dari konfigurasi `services.gemini` (file `.env` tidak saya buka di layar demi keamanan) lalu mengirim POST request ke endpoint Gemini memakai `Http::withoutVerifying()` bawaan Laravel agar bebas dari kendala sertifikat SSL lokal di Laragon Windows. Prompt sistemnya dikunci ke katalog layanan dan FAQ database, serta punya fallback lokal jika internet sedang offline.
>
> Ketiga, integrasi **Midtrans Snap API Sandbox** di `CapiPembayaran.php`. Saat Klien menekan tombol **Bayar dan Pesan** di Langkah 5, browser memanggil `POST /api/v1/pembayaran/snap`. Server menyimpan pesanan berstatus `Menunggu Pembayaran` via Query Builder, lalu meminta `snap_token` ke Midtrans Sandbox sambil mengirimkan `callbacks.finish` dan `callbacks.error` dinamis.
>
> Popup `window.snap.pay()` pun muncul di layar. Setelah pembayaran selesai, browser diarahkan kembali ke `/pesanan/pembayaran-selesai`, lalu status transaksi diverifikasi langsung ke Midtrans Status API maupun webhook `POST /api/v1/pembayaran/midtrans-callback` yang diamankan pengecekan hash **SHA-512**. Begitu statusnya `settlement` atau `capture`, status pembayaran di MySQL otomatis berubah menjadi `Lunas`. Mari kita demo langsung Chatbot Gemini dan pembayaran Midtrans-nya!

---

### 14. PRAKTEK 20 — Modal (Form Modal) (`36:30 – 39:00` | 2 menit 30 detik) — RIPA

**File & Baris:**
- `resources/views/admin/pesanan.blade.php` (baris 297–379: `#modalUbahRiwayat` & `#modalTugaskanDesainer`)
- `resources/views/klien/komplain.blade.php` (baris 160–248: `#dlgAjukanKomplain`)
- `resources/views/desainer/hasil-final.blade.php` (baris 184–285: `#dlgUploadFinal`)
- `public/assets/css/admin.css` (baris 129–149: styling `.ad-dlg` & `::backdrop`)

**Aksi Layar:**
- `[BUKA FILE]` `resources/views/admin/pesanan.blade.php` → `[SOROT BARIS]` baris 297–340 (`<dialog class="ad-dlg kecil" id="modalUbahRiwayat">` berisi `<form>` dengan `@csrf` dan `@method('PUT')`).
- `[BUKA FILE]` `resources/views/klien/komplain.blade.php` → `[SOROT BARIS]` baris 160–210 (`<dialog id="dlgAjukanKomplain">` berisi `<form method="POST" enctype="multipart/form-data">`).
- `[DEMO BROWSER]`
  1. Di `/admin/pesanan`, klik **Lihat Detail** → klik **Ubah Status / Riwayat** atau **Tugaskan Desainer** → tunjukkan form modal muncul melayang dengan backdrop blur, ubah status lalu klik **Simpan** tanpa perlu pindah halaman.
  2. (Opsional cepat) Di akun Klien `/komplain`, klik **Ajukan Komplain** → tunjukkan form modal pengajuan komplain lengkap dengan dropdown pesanan dan unggah bukti.

**Cuplikan Kode Acuan (`resources/views/admin/pesanan.blade.php` L297–310):**
```blade
<dialog class="ad-dlg kecil" id="modalUbahRiwayat" aria-labelledby="judulUbahRiwayat">
    <form id="formUbahRiwayat" action="#" method="POST" novalidate>
        @csrf
        @method('PUT')
        <div class="ad-dlg-kepala">
            <h2 id="judulUbahRiwayat">Ubah Riwayat</h2>
            <button type="button" class="ad-ikon" data-tutup-dlg aria-label="Tutup">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        ...
    </form>
</dialog>
```

**Skrip Bicara — RIPA:**
> Materi terakhir adalah **Praktek 20 tentang Form Modal**. Di Viz3D, untuk aksi cepat yang tidak perlu membuat pengguna berpindah halaman penuh — seperti mengubah status pesanan, menugaskan desainer, mengajukan komplain, proses refund, atau mengunggah hasil final — kami menggunakan elemen HTML5 native `<dialog>` dengan kelas `.ad-dlg` di panel internal dan `.dlg-publik` di halaman klien.
>
> Kita lihat contohnya di `admin/pesanan.blade.php` baris 297 (`#modalUbahRiwayat`) dan baris 343 (`#modalTugaskanDesainer`), serta di `klien/komplain.blade.php` baris 160 (`#dlgAjukanKomplain`). Di dalam elemen `<dialog>` ini kita bungkus tag `<form>` lengkap dengan `@csrf`, `@method('PUT')` untuk update, atau `enctype="multipart/form-data"` bila ada upload file.
>
> Cara kerjanya dengan JavaScript sangat ringan: saat tombol pemicu diklik, JS membaca atribut `data-*` dari baris tabel yang dipilih, mengisi nilai awal field di dalam modal serta mengatur atribut `action` form-nya secara dinamis sesuai ID pesanan, lalu memanggil `dialog.showModal()`. Saat tombol **Tutup** atau **Tidak** ditekan, JS memanggil `dialog.close()`.
>
> Keunggulannya, pengguna tetap berada di halaman daftar pesanan, latar belakang otomatis meredup lewat CSS `::backdrop`, dan begitu tombol **Simpan** ditekan, data langsung diproses Controller, disimpan via Query Builder ke MySQL, dan kembali dengan notifikasi SweetAlert2. Mari kita lihat demo form modalnya di `/admin/pesanan` sekarang!

---

## 4. Penutup Bersama (`39:00 – 40:00` | 1 menit)

**Aksi Layar:**
- `[DEMO BROWSER]` Tampilkan halaman Dashboard Panel Pemilik (`/pemilik/dashboard`) atau Beranda Utama (`/`).

**Skrip Bicara — RIPA:**
> Baik, demikian seluruh penjelasan 14 materi praktikum — mulai dari CRUD Routing Manual, Relasi Query Builder, Template & Breadcrumbs, Notifikasi, Login & Middleware, Custom Helpers, Kode Otomatis, Upload File, Cetak PDF, Export Excel, Filter Data, REST API Gemini & Midtrans, hingga Form Modal — yang sudah kami terapkan secara nyata di proyek **Viz3D**.

**Skrip Bicara — RUDI:**
> Terima kasih banyak kepada Bapak/Ibu dosen atas perhatiannya. Mohon maaf apabila ada kekurangan dalam penyampaian kami berdua. Saya Rudi...

**Skrip Bicara — RIPA:**
> ...dan saya Ripa Mei Sandi Suryadinata, NIM 310124023848, pamit undur diri. Wassalamualaikum warahmatullahi wabarakatuh!
