# Naskah Narasi Presentasi Video Praktikum PBP — Proyek Viz3D

Halo, Assalamualaikum warahmatullahi wabarakatuh. Di video ini saya akan menjelaskan implementasi seluruh materi praktikum Pemrograman Berbasis Platform pada proyek Laravel **Viz3D**, yaitu aplikasi layanan Desain Grafis dan 3D Modelling berbasis Laravel 13 dan MySQL. Seluruh modul inti pada proyek ini dibangun menggunakan Query Builder murni lewat `DB::table` tanpa Eloquent ORM, serta seluruh validasi inputnya diletakkan langsung di Controller. Langsung saja kita bahas satu per satu secara berurutan.

---

## PRAKTEK CRUD 2 (Routing Manual) — Fokus: Portofolio Desainer

Untuk materi CRUD dengan routing manual, contoh utamanya ada pada fitur Portofolio Desainer. Untuk menampilkan data portofolio milik desainer yang sedang login, sistem mengambil data dari tabel `mengelola_portofolio` melalui method `index()` pada Controller `CdesainerPorto`. Data karya tersebut diurutkan dari yang terbaru berdasarkan `created_at` dan dikirim ke view `desainer.portofolio.view` menggunakan `compact()`.

Secara penamaan, proyek ini memakai awalan `C` untuk Controller dan `M` untuk Model. Pada fitur ini pasangannya adalah `CdesainerPorto.php` di folder `app/Http/Controllers/` dan `MdesainerPorto.php` di folder `app/Models/`.

Di dalam Model `MdesainerPorto`, class-nya adalah class PHP biasa tanpa mewarisi Eloquent `Model` dan tanpa `$fillable`. Seluruh kuerinya menggunakan Query Builder `DB::table('mengelola_portofolio')`. Di dalamnya terdapat method `ambilSemuaByDesainer()` untuk membaca daftar karya, `cariMilikDesainer()` untuk mengambil satu karya berdasarkan `id` dan `id_desainer`, `simpan()` untuk menyisipkan data baru dengan `insertGetId()`, `ubah()` untuk memperbarui data dengan `update()`, `hapus()` untuk menghapus baris dengan `delete()`, serta `ambilProfilDesainer()` dan `perbaruiKetersediaan()`. Dari sisi keamanan, method `cariMilikDesainer()`, `ubah()`, dan `hapus()` selalu menambahkan syarat `where('id_desainer', $idDesainer)`, sehingga seorang desainer tidak akan bisa mengubah atau menghapus karya milik desainer lain walaupun mencoba mengganti angka ID di alamat web.

Untuk routing manualnya di `routes/web.php`, seluruh rute fitur ini ditulis satu per satu secara eksplisit di dalam grup `middleware(['auth', 'role:desainer'])`, bukan memakai `Route::resource`. Rutenya terdiri dari `GET /desainer/portofolio` bernama `desainer.portofolio` ke `index`, `GET /desainer/portofolio/tambah` bernama `desainer.portofolio.tambah` ke `create`, `POST /desainer/portofolio/simpan` bernama `desainer.portofolio.simpan` ke `store`, `GET /desainer/portofolio/{id}/edit` bernama `desainer.portofolio.edit` ke `edit`, `PUT /desainer/portofolio/{id}/update` bernama `desainer.portofolio.update` ke `update`, `DELETE /desainer/portofolio/{id}/hapus` bernama `desainer.portofolio.hapus` ke `destroy`, serta `PUT /desainer/portofolio/ketersediaan` bernama `desainer.portofolio.ketersediaan` ke `updateKetersediaan`.

Di dalam Controller `CdesainerPorto`, masing-masing method punya tugas yang jelas. Method `create()` menyiapkan nomor kode portofolio otomatis lewat `kodePortofolio()` lalu menampilkan halaman `desainer.portofolio.tambah`. Method `store()` memvalidasi input `kategori`, `nama`, `deskripsi`, dan file `gambar`, mengecek ekstensinya, memindahkan file ke disk, lalu menyimpan data lewat `MdesainerPorto::simpan()`. Method `edit($id)` memverifikasi kepemilikan karya lewat `cariMilikDesainer()`, menyiapkan variabel pendukung seperti URL aset dan tipe file, lalu menampilkannya ke `desainer.portofolio.edit`. Method `update($request, $id)` memvalidasi input, mengganti file lama jika desainer mengunggah file baru, lalu memanggil `MdesainerPorto::ubah()`. Terakhir, method `destroy($id)` memverifikasi kepemilikan, menghapus file fisik dari server dengan `File::delete()`, lalu menghapus baris datanya lewat `MdesainerPorto::hapus()`.

Untuk tampilan Blade-nya, halaman fitur ini dipecah rapi ke dalam folder `resources/views/desainer/portofolio/` yang berisi tiga file: `view.blade.php`, `tambah.blade.php`, dan `edit.blade.php`. Pada `view.blade.php`, daftar karya dirender menggunakan perulangan `@foreach ($daftarKarya as $d)` lengkap dengan nomor urut `{{ $loop->iteration }}`, tombol link tambah yang mengarah ke `route('desainer.portofolio.tambah')`, link ubah ke `route('desainer.portofolio.edit', $d->id)`, serta tombol hapus yang dibungkus `<form method="POST">` ke `route('desainer.portofolio.hapus', $d->id)` dengan `@csrf`, `@method('DELETE')`, dan konfirmasi `onsubmit="return confirm('Yakin ingin menghapus data ini?');"`. Sementara pada `tambah.blade.php` dipakai `@csrf`, dan pada `edit.blade.php` dipakai `@csrf` sekaligus `@method('PUT')` karena formulir HTML standar hanya mendukung metode GET dan POST.

---

## PRAKTEK 6 (Relasi dengan Query Builder) — Fokus: AdminPortofolio & Beranda

Untuk materi relasi database dengan Query Builder, kita bisa melihatnya pada modul Admin Portofolio dan halaman Beranda. Di struktur database MySQL, tabel `mengelola_portofolio` memiliki kolom foreign key `id_desainer` yang terhubung ke primary key `id` pada tabel `users`. Sementara pada halaman Beranda, selain relasi portofolio ke desainer, tabel `pesanan` juga terhubung melalui foreign key `id_klien` dan `id_desainer` ke tabel `users`, serta `id_layanan` ke tabel `katalog_layanan`.

Pada fitur Kelola Portofolio Admin (`CadminPorto` dan `MadminPorto::ambilSemua()`), relasinya dibangun memakai `DB::table('mengelola_portofolio')->leftJoin('users', 'mengelola_portofolio.id_desainer', '=', 'users.id')`. Di bagian `select()`, kolom `users.name` diberi alias menjadi `nama_desainer` dan `file_karya` diberi alias `gambar_karya` supaya tidak terjadi bentrok nama kolom dan lebih mudah dibaca. Pola yang sama juga diterapkan pada halaman Beranda di `Cberanda` melalui `Mpublik::portofolioPublik()`, yang menggabungkan `mengelola_portofolio` dengan `users` memakai `leftJoin` lalu menyaring agar hanya karya dari desainer berstatus aktif yang tampil ke publik. Selain itu, pada `CdesainerPorto::index()` dan `CadminPesanan::index()`, kueri `DB::table(...)->leftJoin(...)` juga ditulis langsung di Controller.

Alasan kami memilih `leftJoin` dibanding `join` biasa (inner join) atau `rightJoin` adalah untuk menjaga agar data utama di tabel sebelah kiri — seperti `mengelola_portofolio` atau `pesanan` — tetap muncul meskipun pasangan relasinya di tabel kanan bernilai kosong atau `NULL`, misalnya pada pesanan antrean yang belum memiliki desainer. Sebagai perbandingan, `join` atau inner join hanya menampilkan baris yang memiliki pasangan cocok di kedua tabel, sedangkan `rightJoin` adalah kebalikannya yang mempertahankan seluruh baris di tabel kanan.

Pada sisi View Blade seperti `resources/views/admin/portofolio.blade.php` dan `resources/views/publik/beranda.blade.php`, kolom hasil join tersebut cukup dipanggil langsung seperti properti objek biasa, misalnya `{{ $d->nama_desainer }}` untuk menampilkan nama asli pembuat karya, bukan angka `id_desainer` mentah.

---

## PRAKTEK 8 (Template)

Pada penerapan Blade Templating, seluruh aset statis diletakkan terpusat di dalam folder `public/assets/`. Di dalamnya dipisah lagi ke dalam empat subfolder: `public/assets/css/` untuk file gaya seperti `main.css`, `admin.css`, dan `klien&pengguna.css`; `public/assets/images/` untuk logo dan gambar; `public/assets/3D/` untuk file model 3D berformat `.glb`; serta `public/assets/js/` untuk skrip JavaScript per modul. Di dalam Blade, semua aset tersebut dipanggil memakai helper `{{ asset('assets/...') }}` supaya path URL tetap benar walaupun diakses dari halaman dengan segmen rute yang dalam.

Untuk penunjuk lokasi halaman atau breadcrumbs, kami memasang elemen `<nav aria-label="Breadcrumb">` dengan daftar `<ol class="ad-breadcrumb">` di ketiga layout panel: `layout/admin.blade.php`, `layout/desainer.blade.php`, dan `layout/pemilik.blade.php`. Secara default, layout menampilkan jalur dua tingkat berupa nama panel diikuti `@yield('judul')`. Lalu jika sebuah halaman turunan seperti `desainer/portofolio/tambah.blade.php` atau `admin/layanan/edit.blade.php` mendefinisikan `@section('breadcrumb')`, maka layout mendeteksinya lewat `@hasSection('breadcrumb')` dan merender `@yield('breadcrumb')` untuk menampilkan jalur tiga tingkat yang bisa diklik kembali.

Di dalam layout master — baik `layout/publik.blade.php`, `layout/admin.blade.php`, `layout/desainer.blade.php`, maupun `layout/pemilik.blade.php` — fungsi `@yield('konten')` adalah sebagai penanda slot kosong tempat isi utama dari setiap halaman anak akan disisipkan. Selain `@yield('konten')`, kami juga menggunakan `@yield('judul')` untuk judul tab browser dan `@stack('skrip')` untuk menyisipkan skrip khusus di bagian bawah halaman.

Pada setiap view turunan, baris paling atas selalu memanggil `@extends('layout.publik')`, `@extends('layout.admin')`, `@extends('layout.desainer')`, atau `@extends('layout.pemilik')`, lalu mengisi kontennya di antara `@section('konten')` dan `@endsection`. Dengan begitu, header, sidebar, footer, serta pemuatan CSS dan library eksternal tidak perlu ditulis berulang di setiap file.

Untuk halaman utama atau dashboard pengguna dan klien, halamannya berada di `resources/views/publik/beranda.blade.php` yang ditangani oleh `Cberanda::index()` pada rute `/`. Halaman ini mewarisi `layout.publik`, dan menampilkan statistik ringkas dari database, daftar layanan Desain Grafis dan 3D Modelling yang aktif, galeri portofolio publik, daftar desainer aktif beserta rating rata-ratanya, ulasan klien, serta akses cepat ke Viz3D Assistant. Saat klien sudah masuk ke akun, navbar pada `layout.publik` otomatis menyesuaikan menampilkan menu pesanan dan komplain khusus klien.

---

## PRAKTEK 9 (Notifikasi)

Mekanisme notifikasi di Viz3D memanfaatkan *flash session* bawaan Laravel yang dikombinasikan dengan library **SweetAlert2**. Setiap kali aksi simpan, ubah, atau hapus selesai dijalankan di Controller — contohnya pada `CdesainerPorto` atau `CadminLayanan` — Controller mengembalikan redirect dengan membawa data flash session bernama `status`, seperti `->with('status', ['judul' => 'Berhasil', 'pesan' => 'Karya portofolio baru berhasil ditambahkan.', 'icon' => 'success'])`. Khusus saat hapus karya di `CdesainerPorto::destroy()`, kita juga bisa menyertakan warna latar merah pada array `status` tersebut.

Data flash session ini sifatnya sementara dan hanya bertahan untuk satu kali permintaan halaman berikutnya. Di sisi View — baik secara global di layout master (`admin.blade.php`, `desainer.blade.php`, `pemilik.blade.php`, `publik.blade.php`) maupun di `desainer/portofolio/view.blade.php` — terdapat pengecekan `@if (session('status'))`. Jika flash session tersedia, blok JavaScript langsung mengeksekusi `Swal.fire(...)` dengan mengisi judul, pesan, dan ikon secara dinamis dari session. Apabila terjadi kegagalan validasi form, blok `@if ($errors->any())` di layout juga otomatis merender seluruh daftar error ke dalam popup SweetAlert2. Sementara sebelum data benar-benar dihapus, form hapus memunculkan dialog konfirmasi `confirm('Yakin ingin menghapus data ini?')` atau konfirmasi SweetAlert2 agar pengguna tidak menghapus data secara tidak sengaja.

---

## PRAKTEK 10 (Login)

Untuk sistem autentikasi dan login, langkah pertamanya adalah menyiapkan akun awal melalui `database/seeders/UserSeeder.php`. Di dalam seeder ini terdapat lima akun yang mewakili keempat peran di Viz3D: akun Pemilik (`pemilik@viz3d.id`), akun Admin (`admin@viz3d.id`), akun Desainer Internal aktif (`raka@viz3d.id`), akun Desainer Freelance berstatus menunggu verifikasi (`nadia@viz3d.id`), dan akun Klien (`klien1@viz3d.id`). Seluruh password awalnya dienkripsi menggunakan `Hash::make('password')` dan dimasukkan ke tabel `users` menggunakan Query Builder `DB::table('users')`.

Pada sisi routing di `routes/web.php`, rute dibagi tegas antara halaman publik dan halaman terproteksi. Halaman beranda, portofolio publik, chatbot, halaman register klien maupun desainer, serta halaman login (`GET /login` dan `POST /login`) dibuka untuk umum. Sementara fitur yang butuh identitas akun dibungkus dengan middleware `auth` dan `role` sesuai perannya, yaitu grup `role:admin` untuk `/admin/*`, grup `role:klien` untuk `/pesanan/*` dan `/komplain`, grup `role:desainer` untuk `/desainer/*`, dan grup `role:pemilik` untuk `/pemilik/*`.

Proses loginnya sendiri ditangani oleh `Cregistrasi::prosesLogin()` yang mencari pengguna berdasarkan email atau username di tabel `users`, mencocokkan password lewat `Hash::check()`, mengecek status akun, lalu membuat sesi dengan `Auth::loginUsingId()` dan `$request->session()->regenerate()`.

Untuk alur logout, rutenya adalah `POST /logout` dengan middleware `auth` yang mengarah ke `Cregistrasi::logout()`. Di dalamnya sistem memanggil `Auth::logout()` untuk mengeluarkan identitas pengguna, diikuti `$request->session()->invalidate()` untuk menghancurkan seluruh data sesi lama, dan `$request->session()->regenerateToken()` untuk memperbarui token CSRF agar sesi lama tidak bisa dipakai ulang. Setelah itu pengguna diarahkan kembali ke halaman beranda publik dengan notifikasi flash berhasil keluar.

---

## PRAKTEK 11 (Middleware)

Untuk pembatasan hak akses multi-role, kami membuat satu middleware kustom bernama `CekRole` di `app/Http/Middleware/CekRole.php`. Karena proyek ini menggunakan Laravel 13, pendaftaran alias middleware dilakukan di file `bootstrap/app.php` di dalam blok `->withMiddleware(...)` dengan mendaftarkan alias `'role' => \App\Http\Middleware\CekRole::class`.

Di dalam method `handle(Request $request, Closure $next, string ...$roles)` milik `CekRole`, terdapat tiga tahap pemeriksaan. Pertama, middleware mengecek `Auth::check()`; jika pengguna belum login, ia langsung diarahkan ke rute `login` dengan pesan peringatan. Kedua, khusus jika level pengguna adalah `desainer`, middleware mengecek status akun terkininya langsung ke database melalui `MadminKelolaDesainer::apakahDesainerNonaktif()` dan `ambilStatusAkunLive()`. Jadi apabila Admin menonaktifkan akun seorang desainer saat ia masih dalam keadaan login, middleware langsung memaksa logout (`Auth::logout()`, `invalidate()`, `regenerateToken()`) dan menolaknya kembali ke halaman login. Ketiga, middleware memeriksa apakah `level` pengguna ada di dalam daftar `$roles` yang diizinkan oleh rute. Jika tidak cocok, permintaan ditolak dan pengguna diarahkan kembali ke halaman panel perannya masing-masing dengan notifikasi akses ditolak.

Cara penerapannya di `routes/web.php` cukup dengan membungkus grup rute menggunakan `Route::middleware(['auth', 'role:admin'])`, `role:klien`, `role:desainer`, atau `role:pemilik`.

---

## PRAKTEK 12 (Helpers)

Pada proyek Viz3D, kami membuat file helper kustom di `app/Helpers/Viz3dHelper.php`. Supaya seluruh fungsi di dalamnya bisa dipanggil secara global dari Controller, Model, maupun Blade view tanpa perlu melakukan `use` atau `require` manual, file ini didaftarkan di dalam `composer.json` pada bagian `"autoload"` di dalam array `"files": ["app/Helpers/Viz3dHelper.php"]`, lalu diaktifkan dengan menjalankan perintah `composer dump-autoload` di terminal.

Di dalam `Viz3dHelper.php`, setiap fungsi dibungkus dengan pengecekan `if (!function_exists('...'))` agar aman dari bentrok nama. Ada lima fungsi penting di dalamnya: `formatRupiah($nominal)` untuk memformat angka nominal menjadi tampilan mata uang Rupiah seperti `Rp 150.000`; `tanggalIndo($tanggal, $denganWaktu)` untuk mengubah tanggal MySQL menjadi format Indonesia lengkap seperti `25 Desember 2026`; `formatTanggalIndo($tanggal)` dan `formatWaktuIndo($waktu)` untuk format tanggal dan timestamp ringkas seperti `25 Des 2026, 15:55 WIB` yang dipakai terpusat oleh seluruh Model agar tidak ada duplikasi kode pemformatan tanggal; serta `kelasBadgeStatus($status)` yang memetakan nama status pesanan dan komplain ke nama kelas CSS badge yang sesuai.

---

## PRAKTEK 14 (Kode atau Nomor Otomatis)

Untuk pembuatan kode atau nomor otomatis, implementasinya diletakkan langsung sebagai `private function` di masing-masing Controller menggunakan Query Builder `DB::table`. Ada empat format kode otomatis yang berjalan di proyek ini: `kodePortofolio()` di `CdesainerPorto` untuk format `PRT-0001`, `kodeLayanan()` di `CadminLayanan` untuk format `LYN-0001`, `kodeKomplain()` di `CklienKomplain` untuk format bulanan `KMP-YYMM0001`, serta `kodePesanan()` di `CapiPembayaran` dan `no_pesanan()` di `Cpesanan` untuk format bulanan `ORD-YYMM0001`.

Alur kerjanya langkah demi langkah sangat terstruktur. Pertama, sistem menentukan awalan prefix-nya — misalnya `PRT-` untuk portofolio atau `ORD-` ditambah `date('ym')` untuk pesanan agar nomor urutnya otomatis reset setiap ganti bulan. Kedua, sistem mengecek tabel di database dan mencari kode terbesar yang berawalan prefix tersebut menggunakan `DB::table(...)->where($kolom, 'like', $awalan . '%')->orderByDesc($kolom)->value($kolom)`. Ketiga, jika belum ada data sama sekali, fungsi langsung mengembalikan kode pertama seperti `PRT-0001` atau `ORD-26120001`. Keempat, jika kode terakhir ditemukan — misalnya `PRT-0005` — sistem memotong bagian angka di belakang prefix memakai `substr()`, mengubahnya menjadi integer, menambahkannya dengan angka `1`, lalu memformat ulang menjadi 4 digit memakai `str_pad(..., 4, '0', STR_PAD_LEFT)` sehingga otomatis menghasilkan `PRT-0006`. Pada form tambah portofolio dan tambah layanan, hasil kode otomatis ini juga langsung dikirim dari method `create()` ke input `readonly` di view.

---

## PRAKTEK 15 (Upload File)

Seluruh file fisik yang diunggah pengguna di proyek Viz3D disimpan di dalam folder `public/uploads/` dan dipisah sesuai kebutuhannya, yaitu `public/uploads/portofolio/` untuk karya desainer, `public/uploads/hasil_desain/` untuk pratinjau revisi/hasil awal, `public/uploads/hasil_final/` untuk file master final proyek, `public/uploads/referensi/` untuk berkas referensi pesanan klien, `public/uploads/berkas_desainer/` untuk sampel pendaftaran desainer freelance, dan `public/uploads/komplain/` untuk bukti komplain.

Di dalam database MySQL, kami tidak menyimpan file biner, melainkan hanya menyimpan string path relatif filenya. Contohnya kolom `file_karya` pada tabel `mengelola_portofolio` yang menyimpan teks seperti `uploads/portofolio/20261225_676a...png`, atau kolom `file_hasil_final` pada tabel `pesanan` yang menyimpan path file di `uploads/hasil_final/`.

Alurnya dimulai dari View — seperti di `resources/views/desainer/portofolio/tambah.blade.php` dan `edit.blade.php` — di mana tag `<form>` wajib mencantumkan atribut `enctype="multipart/form-data"` agar browser mengirimkan data file. Selanjutnya di Controller `CdesainerPorto`, method `store()` dan `update()` memvalidasi ukuran file maksimal 25 MB dan memeriksa ekstensinya agar hanya menerima format yang diizinkan (`png`, `jpg`, `jpeg`, `webp`, `svg`, `glb`, `gltf`). File kemudian diberi nama unik memakai kombinasi `date('YmdHis') . '_' . uniqid() . '.' . $ekstensi` supaya tidak saling menimpa, lalu dipindahkan ke folder tujuan memakai `$file->move($folderTujuan, $namaFile)`. Khusus saat update dengan file baru atau saat menghapus karya di `destroy()`, file lama yang tersimpan di disk otomatis dihapus memakai `File::delete(public_path($karya->file_karya))`. Terakhir, string path filenya disimpan ke tabel `mengelola_portofolio` melalui `MdesainerPorto::simpan()` atau `ubah()`.

---

## PRAKTEK 16 (Cetak)

Fitur cetak laporan ke PDF sudah tersedia pada Panel Pemilik melalui Controller `CpemilikLaporan`, tepatnya pada method `pemesananPdf()` di rute `/pemilik/pemesanan/pdf` dan `keuanganPdf()` di rute `/pemilik/keuangan/pdf`. Keduanya tetap membaca parameter filter tanggal `dari`, `sampai`, dan kata kunci `cari` yang sedang aktif, mengambil data dari `MpemilikLaporan`, lalu merendernya ke view khusus cetak `resources/views/pemilik/cetak-pemesanan.blade.php` dan `cetak-keuangan.blade.php`. Di dalam view cetak tersebut disiapkan kop laporan, aturan CSS `@media print` untuk menyembunyikan tombol non-cetak (`.no-print`), serta skrip `window.print()` otomatis saat halaman dimuat sehingga Pemilik bisa langsung menyimpannya sebagai PDF atau mencetaknya tanpa memerlukan library PDF eksternal.

---

## PRAKTEK 17 (Export ke Excel)

Fitur export data ke Excel juga sudah tersedia pada Panel Pemilik melalui Controller `CpemilikLaporan`, yaitu pada method `pemesananExcel()` di rute `/pemilik/pemesanan/excel` dan `keuanganExcel()` di rute `/pemilik/keuangan/excel`. Tanpa menambah package Composer eksternal, keduanya menggunakan `response()->streamDownload(...)` bawaan Laravel dengan header `Content-Type: application/vnd.ms-excel; charset=UTF-8`, nama file berstempel waktu berakhiran `.xls`, serta menyisipkan karakter BOM UTF-8 (`\xEF\xBB\xBF`) sebelum mencetak tabel HTML bersih berisi ringkasan dan rincian data sehingga file langsung terunduh dan terbuka rapi di Microsoft Excel.

---

## PRAKTEK 18 (Filter Data)

Implementasi filter dan pencarian data server-side berjalan di beberapa modul utama, seperti Kelola Pesanan Admin (`CadminPesanan` & `MadminPesanan`), Kelola Komplain Admin (`CadminKomplain` & `MadminKomplain`), Laporan Pemilik (`CpemilikLaporan` & `MpemilikLaporan`), serta Portofolio Desainer (`CdesainerPorto`).

Alurnya dimulai dari View — misalnya `resources/views/admin/pesanan.blade.php` — yang menyediakan `<form method="GET">` berisi input pencarian `cari`, dropdown `kategori`, dropdown `status`, serta rentang tanggal `dari` dan `sampai`. Setiap input menyimpan kembali nilai pilihan pengguna dengan `request('...')`, dan jika ada filter yang aktif, sistem menampilkan tombol Reset Filter.

Saat form dikirim, Controller `CadminPesanan::index()` memvalidasi parameter GET tersebut — termasuk menolak jika tanggal `dari` lebih besar dari `sampai` — lalu membangun query relasi `DB::table('pesanan')->leftJoin(...)` dan memanggil `MadminPesanan::terapkanFilter()`. Di dalam Model, filter diterapkan memakai `whereBetween('pesanan.created_at', [...])` untuk rentang tanggal, `where` untuk kategori dan status, serta `where` dengan operator `like` untuk pencarian multi-kolom. Sementara di `MadminKomplain::terapkanFilter()` dan `MpemilikLaporan`, kondisi penyaringan dirangkai memakai method Query Builder `->when(...)` sehingga klausa `WHERE` hanya dieksekusi apabila parameter filternya benar-benar diisi oleh pengguna.

---

## PRAKTEK 19 (API)

Untuk materi API, proyek Viz3D memiliki REST API internal yang didaftarkan di `routes/api.php` dan diaktifkan melalui `bootstrap/app.php` dengan prefix `/api` dan paksaan respons JSON untuk semua rute `/api/*`. Di dalam `routes/api.php`, terdapat grup versioning `prefix('v1')` yang terhubung ke Controller `CapiPembayaran`: yaitu `POST /api/v1/pembayaran/snap` (`buatSnap`), `GET /api/v1/pembayaran/{no_pesanan}/status` (`cekStatus`), dan `POST /api/v1/pembayaran/midtrans-callback` (`midtransCallback`). Seluruh responsnya dibungkus format JSON konsisten melalui helper `jsonResponse()` (`status`, `message`, `data` dengan `JSON_PRETTY_PRINT`) serta divalidasi memakai `Validator::make()` yang mengembalikan kode `422` jika input tidak valid.

Integrasi eksternal pertama adalah **Google Gemini AI Studio** untuk fitur Viz3D Assistant yang ditangani oleh `Cassistant::kirimPesan()` pada rute `POST /assistant/tanya`. Saat pengguna mengirim pertanyaan dari halaman `/assistant`, Controller mengecek dulu status operasional chatbot di database lewat `Massistant::statusOperasional()`. Jika aktif dan `GEMINI_API_KEY` tersedia di konfigurasi `services.gemini`, server membangun instruksi sistem yang terkunci pada katalog layanan dan FAQ database lewat `Massistant::bangunSystemInstruction()`, lalu mengirim POST request ke endpoint `generativelanguage.googleapis.com` menggunakan `Http::withoutVerifying()->timeout(15)->acceptJson()->post(...)` agar bebas dari kendala SSL lokal di Laragon Windows. Teks balasan AI dari `candidates.0.content.parts.0.text` kemudian dikembalikan dalam bentuk JSON bersama kartu rekomendasi layanan yang relevan, dan jika API sedang offline, sistem otomatis memakai fallback pencocokan kata kunci lokal dari database.

Integrasi eksternal kedua adalah **Midtrans Snap API (Mode Sandbox)** pada `CapiPembayaran` dan `Cpesanan`. Saat klien menyelesaikan formulir pemesanan di Langkah 5, frontend mengirim permintaan ke `POST /api/v1/pembayaran/snap`. `CapiPembayaran::buatSnap()` menyimpan pesanan awal berstatus `Menunggu Pembayaran` dan baris pembayaran `Pending` via Query Builder, lalu meminta `snap_token` ke `https://app.sandbox.midtrans.com/snap/v1/transactions` menggunakan `Http::withBasicAuth($serverKey, '')->withoutVerifying()` beserta parameter `callbacks.finish` (`/pesanan/pembayaran-selesai`) dan `callbacks.error` (`/pesanan/pembayaran-gagal`). Token tersebut dipakai frontend untuk membuka popup pembayaran `window.snap.pay()`. Setelah pembayaran selesai, statusnya diverifikasi ulang langsung ke Midtrans Status API melalui `CapiPembayaran::cekStatus()` atau saat browser diarahkan kembali ke `Cpesanan::pembayaranSelesai()`, serta mendukung webhook otomatis `POST /api/v1/pembayaran/midtrans-callback` yang diamankan verifikasi hash **SHA-512** (`hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey)`). Begitu status transaksi bernilai `settlement` atau `capture`, status pembayaran di MySQL otomatis diperbarui menjadi `Lunas`.

---

## PRAKTEK 20 (Form Modal)

Penggunaan Form Modal di proyek Viz3D memanfaatkan elemen HTML5 native `<dialog>` dengan kelas `.ad-dlg` di panel internal dan `.dlg-publik` di halaman klien. Salah satu contoh utamanya adalah modal **Atur Ketersediaan** (`#modal-ketersediaan`) yang berada di `resources/views/desainer/portofolio/view.blade.php`.

Modal ini dipakai oleh desainer untuk mengubah status ketersediaan (`Tersedia` atau `Sibuk`) dan bidang spesialisasinya (`Desain Grafis` dan/atau `3D Modelling`) tanpa perlu berpindah ke halaman baru. Di dalam elemen `<dialog id="modal-ketersediaan">`, dibungkus sebuah `<form id="form-ketersediaan">` dengan `method="POST"`, atribut `action="{{ route('desainer.portofolio.ketersediaan') }}"`, token `@csrf`, serta `@method('PUT')`. Pilihan statusnya menggunakan input radio dan spesialisasinya menggunakan array checkbox `spesialisasi[]` yang otomatis tercentang sesuai data profil terkini lewat direktif `@checked(...)`.

Saat desainer memicu modal ini, JavaScript pada `desainer-portofolio.js` memanggil `dialog.showModal()` untuk menampilkannya melayang di tengah layar dengan efek backdrop, dan `dialog.close()` saat dibatalkan. Ketika formulir disubmit, data dikirim ke method `CdesainerPorto::updateKetersediaan()`, divalidasi langsung di Controller, diperbarui ke database melalui `MdesainerPorto::perbaruiKetersediaan()`, lalu desainer diarahkan kembali ke halaman Portofolio Saya dengan notifikasi SweetAlert2 bahwa perubahan berhasil disimpan. Pola Form Modal `<dialog>` yang sama juga diterapkan pada modal Ubah Riwayat Status (`#modalUbahRiwayat`) dan Tugaskan Desainer (`#modalTugaskanDesainer`) di `admin/pesanan.blade.php`, serta modal Pengajuan Komplain (`#dlgAjukanKomplain`) di `klien/komplain.blade.php`.

Demikian penjelasan lengkap seluruh materi praktikum pada proyek Viz3D. Terima kasih atas perhatiannya, Wassalamualaikum warahmatullahi wabarakatuh.
