# Kebutuhan Sistem Aplikasi (Persyaratan Fungsional) — Viz3D

> **Sumber Acuan:** Diolah rapi dari `viz3d-app/docs/New_fungsional.md` sebagai dokumen acuan utama pengujian dan validasi fungsional sistem Viz3D (Role **S1 Pemilik**, **S2 Admin**, **S3 Desainer**, **S4 Klien**, **S5 Pengunjung**).

---

## Catatan Audit Penomoran & Inkonsistensi pada Dokumen Sumber

Beberapa temuan penomoran/typo dari dokumen sumber dicatat di bawah ini agar tidak membingungkan saat pengujian (kode asli tetap dipertahankan untuk keterlacakan):

1. **Typo `S2-5.de`:** Pada kelompok **S2-5**, poin kelima tertulis `5.de` (seharusnya `5.e`).
2. **Penomoran ganda `S3-4.c`:** Pada kelompok **S3-4**, terdapat **dua poin `4.c`**:
   - `4.c` pertama: menampilkan sisa kuota revisi yang berlaku.
   - `4.c` kedua: mengirim notifikasi kepada desainer saat klien mengajukan revisi atau komplain (seharusnya `4.d`).
   - Ditemukan juga typo spasi pada `S3-4.b`: *"hasil revisiuntuk"* → *"hasil revisi untuk"*.
3. **`S4-12` dan `S5-5` belum ada di kolom Pernyataan Kebutuhan User:**
   - Pada kolom *Pernyataan Persyaratan/Kebutuhan Fungsional* sudah tercantum `S4-12` (`12.a`–`12.d`) dan `S5-5` (`5.a`–`5.d`) terkait tampilan daftar review, skor rating bintang, pencarian/filter bintang, dan rata-rata rating desainer, namun **belum dituliskan** pada kolom *Pernyataan Kebutuhan User*.
4. **Typo minor teks sumber:**
   - `S4-11`: tertulis `S4-11): Dapat merubahan peran...` (tanda kurung tutup & typo *"merubahan"*).
   - `S5-1`: tertulis `harga,,` (koma ganda).

---

## S1 — Pemilik (Owner)

### Pernyataan Kebutuhan User
- **S1-1:** Dapat menampilkan laporan jumlah pesanan secara harian dan akumulasi total pesanan secara bulanan.
- **S1-2:** Dapat mengalkulasi dan menyajikan laporan omzet serta keuntungan bersih secara otomatis berdasarkan pesanan yang selesai.
- **S1-3:** Dapat melihat dashboard ringkasan performa bisnis untuk mengevaluasi bisnis.
- **S1-4:** Dapat memantau status pengerjaan proyek, termasuk proyek yang melewati deadline, komplain, serta refund dan re-assign sebagai bahan evaluasi.
- **S1-5:** Dapat melakukan login untuk mengakses dashboard dan laporan bisnis.

### Persyaratan / Kebutuhan Fungsional
- **S1-1**
  - **1.a:** Sistem harus dapat menghitung jumlah pesanan yang masuk setiap hari secara otomatis.
  - **1.b:** Sistem harus dapat mengakumulasi total pesanan setiap bulan secara otomatis.
  - **1.c:** Sistem harus dapat menampilkan laporan jumlah pesanan harian dan bulanan kepada Pemilik.
  - **1.d:** Sistem harus dapat memfilter laporan berdasarkan tanggal atau bulan yang dipilih.
- **S1-2**
  - **2.a:** Sistem harus dapat menghitung omzet secara otomatis dari total pembayaran pesanan yang berstatus selesai.
  - **2.b:** Sistem harus dapat menghitung keuntungan bersih dari omzet dikurangi biaya yang tercatat (misalnya biaya komisi desainer, refund, dll.).
  - **2.c:** Sistem harus dapat menampilkan laporan omzet dan keuntungan bersih secara harian dan bulanan.
  - **2.d:** Sistem harus dapat mengurangi omzet secara otomatis jika terjadi pengembalian dana (refund).
- **S1-3**
  - **3.a:** Sistem harus dapat menampilkan dashboard ringkasan berisi jumlah pesanan, omzet, dan keuntungan bersih.
  - **3.b:** Sistem harus dapat menampilkan grafik perkembangan pesanan dan omzet per periode.
  - **3.c:** Sistem harus dapat memperbarui data dashboard secara otomatis setiap ada transaksi baru.
- **S1-4**
  - **4.a:** Sistem harus dapat menampilkan status pengerjaan seluruh proyek (menunggu, dikerjakan, revisi, selesai).
  - **4.b:** Sistem harus dapat menandai dan menampilkan proyek yang melewati batas waktu (deadline).
  - **4.c:** Sistem harus dapat menampilkan daftar komplain beserta statusnya (diterima, diproses, selesai).
  - **4.d:** Sistem harus dapat menampilkan riwayat refund dan re-assign proyek yang dilakukan Admin.
- **S1-5**
  - **5.a:** Sistem harus dapat menyediakan form login (email/username dan kata sandi).
  - **5.b:** Sistem harus dapat memvalidasi kredensial akun dan mengarahkan pengguna ke dashboard sesuai hak akses perannya (Pemilik).
  - **5.c:** Sistem harus dapat menolak akses jika email/username dan kata sandi tidak sesuai.

---

## S2 — Admin

### Pernyataan Kebutuhan User
- **S2-1:** Dapat mengelola operasional data pemesanan klien, termasuk meneruskan pesanan.
- **S2-2:** Dapat mengelola (menambah, mengubah, dan menghapus) katalog layanan, termasuk harga dan estimasi waktu pengerjaan, serta mengawasi portofolio yang diunggah desainer.
- **S2-3:** Dapat mengatur dan memantau sistem ChatBot.
- **S2-4:** Dapat mengelola dan memantau status pesanan klien.
- **S2-5:** Dapat menangani komplain klien serta melakukan pengembalian dana (refund) atau mengalihkan proyek (re-assign) ke desainer lain.
- **S2-6:** Dapat melakukan login untuk mengakses halaman pengelolaan sistem, dll.
- **S2-7:** Dapat memverifikasi pendaftaran Desainer Freelance beserta persentase bagi hasil (komisi), serta mengelola dan menonaktifkan akun desainer yang melanggar ketentuan.

### Persyaratan / Kebutuhan Fungsional
- **S2-1**
  - **1.a:** Sistem harus dapat menampilkan daftar pesanan baru yang masuk beserta detail pesanan (deskripsi, referensi, deadline, layanan yang dipilih).
  - **1.b:** Sistem harus dapat mencatat dan menyimpan data pesanan, termasuk data klien, jenis layanan, harga, dan status pembayaran.
  - **1.c:** Sistem menugaskan pesanan otomatis (pilihan klien, atau berdasarkan keahlian dan beban kerja), serta memasukkan ke antrean dan memberi tahu Admin bila tidak ada desainer tersedia.
  - **1.d:** Sistem harus dapat memberikan akses kepada Admin untuk memilih desainer dan meneruskan pesanan kepadanya (jika sistem error / antrean).
  - **1.e:** Sistem harus dapat mengirim notifikasi pesanan baru kepada Admin dan notifikasi penugasan kepada desainer.
- **S2-2**
  - **2.a:** Sistem harus dapat menambah layanan baru beserta jenis layanan, deskripsi, harga, dan estimasi waktu pengerjaan.
  - **2.b:** Sistem harus dapat mengubah dan menghapus data layanan.
  - **2.c:** Sistem harus dapat menampilkan seluruh karya portofolio yang diunggah desainer kepada Admin beserta nama desainer dan waktu unggah.
  - **2.d:** Sistem harus dapat memberikan akses kepada Admin untuk menghapus karya portofolio yang tidak pantas atau salah unggah.
- **S2-3**
  - **3.a:** Sistem harus dapat menambah, mengubah, dan menghapus data pertanyaan dan jawaban yang digunakan ChatBot.
  - **3.b:** Sistem harus dapat mengaktifkan dan menonaktifkan ChatBot.
- **S2-4**
  - **4.a:** Sistem harus dapat memberikan akses kepada Admin untuk memperbarui status pesanan.
  - **4.b:** Sistem harus dapat menandai pesanan yang melewati deadline dan mengirim peringatan otomatis kepada desainer yang menangani.
  - **4.c:** Sistem harus dapat menampilkan status seluruh pesanan (menunggu, dikerjakan, revisi, selesai).
- **S2-5**
  - **5.a:** Sistem harus dapat menampilkan daftar komplain klien beserta nomor pesanan dan statusnya (diterima, diproses, selesai, atau ditolak jika komplain tidak valid).
  - **5.b:** Sistem harus dapat memberikan akses kepada Admin untuk mengisi tanggapan atas komplain klien dan memperbarui status komplain (diproses atau selesai).
  - **5.c:** Sistem harus dapat memberikan akses kepada Admin untuk melakukan pengembalian dana (refund) dan mencatatnya pada data transaksi.
  - **5.d:** Sistem harus dapat memberikan akses kepada Admin untuk mengalihkan proyek (re-assign) ke desainer lain dan mencatat riwayat perpindahannya.
  - **5.de** *(catatan: typo sumber, seharusnya `5.e`)*: Sistem harus dapat mengirim notifikasi kepada klien dan desainer terkait setiap perubahan hasil penanganan komplain.
- **S2-6**
  - **6.a:** Sistem harus dapat menyediakan form login (email/username dan kata sandi).
  - **6.b:** Sistem harus dapat memvalidasi kredensial akun dan mengarahkan pengguna ke dashboard sesuai hak akses perannya (Admin).
  - **6.c:** Sistem harus dapat menolak akses jika email/username dan kata sandi tidak sesuai.
- **S2-7**
  - **7.a:** Sistem harus dapat menampilkan daftar pengajuan pendaftaran Desainer Freelance beserta sampel portofolionya.
  - **7.b:** Sistem harus dapat memberikan akses kepada Admin untuk menyetujui atau menolak pendaftaran Desainer Freelance, serta mengirim notifikasi hasil verifikasi melalui website dan WhatsApp.
  - **7.c:** Sistem harus dapat menyimpan besaran persentase komisi/fee untuk Desainer Freelance.
  - **7.d:** Sistem harus dapat memberikan akses kepada Admin untuk menonaktifkan atau menghapus akses akun desainer yang melanggar ketentuan, selama desainer tersebut tidak memiliki pesanan aktif yang sedang dikerjakan.

---

## S3 — Desainer (Grafis & 3D)

### Pernyataan Kebutuhan User
- **S3-1:** Dapat melihat detail pesanan atau tugas (brief) yang harus dikerjakan, beserta deadline-nya.
- **S3-2:** Dapat mengubah status progres pengerjaan.
- **S3-3:** Dapat mengunggah hasil pekerjaan desain atau 3D ke dalam sistem.
- **S3-4:** Dapat melihat catatan perbaikan (revisi) dari klien.
- **S3-5:** Dapat menerima review dan rating dari klien.
- **S3-6:** Dapat menerima peringatan otomatis jika proyek melewati batas waktu (deadline).
- **S3-7:** Dapat mengunggah dan mengelola karya miliknya pada portofolio.
- **S3-8:** Dapat mengatur spesialisasi dan status ketersediaan.
- **S3-9:** Dapat melakukan login untuk mengakses daftar tugas dan portofolio.

### Persyaratan / Kebutuhan Fungsional
- **S3-1**
  - **1.a:** Sistem harus dapat menampilkan daftar pesanan yang ditugaskan kepada desainer yang sedang login.
  - **1.b:** Sistem harus dapat menampilkan detail pesanan (nomor pesanan, jenis layanan, deskripsi, file referensi, dan deadline).
  - **1.c:** Sistem harus membatasi akses desainer hanya pada pesanan yang ditugaskan kepadanya.
  - **1.d:** Sistem harus dapat mengirim notifikasi kepada desainer saat ada pesanan baru yang ditugaskan.
- **S3-2**
  - **2.a:** Sistem harus dapat memberikan akses kepada desainer untuk memperbarui status pengerjaan (dikerjakan, revisi, selesai).
  - **2.b:** Sistem harus dapat menampilkan status terbaru kepada klien secara real-time dan mengirim notifikasi perubahan status kepada klien.
- **S3-3**
  - **3.a:** Sistem harus dapat menerima unggahan file hasil awal untuk bisa dilihat klien.
  - **3.b:** Sistem harus dapat menerima unggahan file final berukuran besar (render 3D dan source file desain grafis).
  - **3.c:** Sistem harus dapat mengaitkan setiap file yang diunggah dengan nomor pesanan terkait.
  - **3.d:** Sistem harus dapat mengirim notifikasi kepada klien saat hasil pekerjaan diunggah.
- **S3-4**
  - **4.a:** Sistem harus dapat menampilkan catatan revisi dari klien pada detail pesanan terkait.
  - **4.b:** Sistem harus dapat menerima unggahan file hasil revisi untuk bisa dilihat klien lagi.
  - **4.c (1):** Sistem harus dapat menampilkan sisa kuota revisi yang berlaku untuk pesanan tersebut.
  - **4.c (2)** *(catatan: nomor dobel di sumber, seharusnya `4.d`)*: Sistem harus dapat mengirim notifikasi kepada desainer saat klien mengajukan revisi atau komplain.
- **S3-5**
  - **5.a:** Sistem harus dapat menampilkan review dan rating dari klien pada pesanan yang telah selesai.
  - **5.b:** Sistem harus membatasi desainer hanya dapat melihat review (tidak dapat mengubah atau menghapusnya).
- **S3-6**
  - **6.a:** Sistem harus dapat memeriksa deadline setiap pesanan yang berstatus belum selesai secara otomatis.
  - **6.b:** Sistem harus dapat mengirim peringatan deadline kepada desainer.
  - **6.c:** Sistem harus dapat menandai pesanan yang terlambat pada daftar tugas desainer.
- **S3-7**
  - **7.a:** Sistem harus dapat memberikan akses kepada desainer untuk menambah karya baru ke portofolio (gambar atau hasil render, judul, deskripsi, dan kategori desain grafis atau 3D).
  - **7.b:** Sistem harus dapat memberikan akses kepada desainer untuk mengubah dan menghapus karya miliknya sendiri.
  - **7.c:** Sistem harus membatasi desainer hanya dapat mengelola karya yang ia unggah sendiri.
- **S3-8**
  - **8.a:** Sistem harus dapat memberikan akses kepada desainer untuk mengatur spesialisasi (desain grafis, 3D, atau keduanya).
  - **8.b:** Sistem harus dapat memberikan akses kepada desainer untuk mengubah status ketersediaan (tersedia atau tidak tersedia).
  - **8.c:** Sistem harus dapat menampilkan jumlah pesanan aktif desainer beserta batas maksimalnya.
- **S3-9**
  - **9.a:** Sistem harus dapat menyediakan form login (email/username dan kata sandi, opsi Login dengan akun Google).
  - **9.b:** Sistem harus dapat memvalidasi kredensial akun dan mengarahkan pengguna ke dashboard sesuai hak akses perannya (Desainer).
  - **9.c:** Sistem harus dapat menolak akses jika email/username dan kata sandi tidak sesuai.

---

## S4 — Klien

### Pernyataan Kebutuhan User
- **S4-1:** Dapat melihat layanan, portofolio, harga, dan estimasi waktu pengerjaan secara jelas dan transparan.
- **S4-2:** Dapat melakukan pemesanan dan pembayaran desain grafis dan 3D modelling.
- **S4-3:** Dapat memantau status pesanan secara real-time dengan memasukkan nomor pesanan.
- **S4-4:** Dapat memperoleh bantuan informasi dan rekomendasi layanan melalui ChatBot.
- **S4-5:** Dapat memberikan review (ulasan) jika pesanan sudah selesai.
- **S4-6:** Dapat mengakses dan mengunduh file final (`.obj`, `.blend`, `.psd`, dan sebagainya) berukuran besar langsung dari website tanpa kompresi.
- **S4-7:** Dapat mengajukan komplain atau revisi yang terhubung dengan nomor pesanan dan memantau statusnya.
- **S4-8:** Dapat memilih desainer atau minta sistem yang memilih.
- **S4-9:** Dapat mengisi ulang kuota revisi jika kuota revisi sudah habis.
- **S4-10:** Dapat melakukan login untuk melakukan pemesanan, dll.
- **S4-11:** Dapat mengubah peran menjadi Desainer Freelance dengan melampirkan portofolio untuk diverifikasi Admin.
- **S4-12** *(belum ada di kolom Pernyataan Kebutuhan User pada sumber)*: Dapat melihat daftar review (ulasan), skor rating bintang, pencarian/filter bintang, dan rata-rata rating desainer.

### Persyaratan / Kebutuhan Fungsional
- **S4-1**
  - **1.a:** Sistem harus dapat menampilkan daftar layanan desain grafis dan 3D modelling beserta deskripsi, harga, dan estimasi waktu pengerjaan.
  - **1.b:** Sistem harus dapat menampilkan portofolio hasil karya beserta kategorinya.
  - **1.c:** Sistem harus dapat menampilkan informasi layanan dan portofolio terbaru sesuai yang dikelola Admin.
- **S4-2**
  - **2.a:** Sistem harus mengharuskan klien login sebelum melakukan pemesanan.
  - **2.b:** Sistem harus dapat menyediakan form pemesanan (pilihan layanan, deskripsi kebutuhan, file referensi, dan deadline).
  - **2.c:** Sistem harus dapat menghasilkan nomor pesanan yang unik untuk setiap pesanan.
  - **2.d:** Sistem harus dapat menyediakan pilihan metode pembayaran (transfer, e-wallet, dan sebagainya).
  - **2.e:** Sistem harus dapat memverifikasi status pembayaran secara otomatis dan menampilkannya kepada klien.
  - **2.f:** Sistem harus dapat mengirim notifikasi konfirmasi pesanan dan pembayaran kepada klien.
- **S4-3**
  - **3.a:** Sistem harus dapat menyediakan kolom input nomor pesanan untuk melihat status pengerjaan.
  - **3.b:** Sistem harus dapat menampilkan status terkini pesanan (menunggu, dikerjakan, revisi, selesai) secara real-time.
  - **3.c:** Sistem harus dapat mengirim notifikasi kepada klien melalui website dan WhatsApp setiap status pesanan berubah.
  - **3.d:** Sistem harus dapat menampilkan hasil awal untuk ditinjau klien pada pesanan terkait.
- **S4-4**
  - **4.a:** Sistem harus dapat menyediakan ChatBot yang dapat diakses klien.
  - **4.b:** Sistem harus dapat memberikan rekomendasi layanan berdasarkan kebutuhan klien (jenis desain, tujuan, dan budget).
  - **4.c:** Sistem harus dapat memberikan respons otomatis mengenai jenis layanan, harga, dan estimasi waktu pengerjaan.
- **S4-5**
  - **5.a:** Sistem harus dapat menyediakan formulir ulasan (rating dan komentar) hanya untuk pesanan yang berstatus selesai.
  - **5.b:** Sistem harus membatasi satu ulasan untuk setiap pesanan.
  - **5.c:** Sistem harus dapat menyimpan ulasan.
- **S4-6**
  - **6.a:** Sistem harus dapat menyediakan tautan unduhan file final pada pesanan terkait.
  - **6.b:** Sistem harus dapat mengirim notifikasi kepada klien saat file final siap diunduh.
- **S4-7**
  - **7.a:** Sistem harus dapat menyediakan formulir pengajuan revisi dan komplain yang terhubung dengan nomor pesanan.
  - **7.b:** Sistem harus dapat membatasi pengajuan revisi sesuai kuota revisi yang berlaku dan menawarkan isi ulang kuota bila kuota habis.
  - **7.c:** Sistem harus dapat menampilkan status revisi atau komplain (diterima, diproses, selesai) kepada klien.
  - **7.d:** Sistem harus dapat mengirim notifikasi kepada klien saat ada tanggapan atau perubahan status atas revisi atau komplain.
- **S4-8**
  - **8.a:** Sistem harus dapat memberikan pilihan kepada klien untuk memilih desainer sendiri atau memilih "Pilihkan otomatis".
  - **8.b:** Sistem harus dapat memberi tahu klien jika desainer pilihannya tidak tersedia atau pesanan aktifnya penuh, lalu menawarkan desainer lain atau penugasan otomatis.
- **S4-9**
  - **9.a:** Sistem harus dapat menawarkan isi ulang kuota revisi kepada klien ketika pengajuan revisi ditolak karena kuota habis.
  - **9.b:** Sistem harus dapat menampilkan paket isi ulang beserta jumlah revisi tambahan dan harganya.
  - **9.c:** Sistem harus dapat menyediakan pilihan metode pembayaran dan memverifikasi pembayaran isi ulang secara otomatis.
  - **9.d:** Sistem harus dapat menambah sisa kuota revisi pesanan setelah pembayaran isi ulang terverifikasi.
  - **9.e:** Sistem harus dapat mengirim notifikasi konfirmasi isi ulang kepada klien melalui website dan WhatsApp.
- **S4-10**
  - **10.a:** Sistem harus dapat menyediakan form login (email/username dan kata sandi, dan opsi Login dengan akun Google).
  - **10.b:** Sistem harus dapat memvalidasi kredensial akun dan mengarahkan pengguna ke dashboard sesuai hak akses perannya (Klien).
  - **10.c:** Sistem harus dapat menolak akses jika email/username dan kata sandi tidak sesuai.
- **S4-11**
  - **11.a:** Sistem harus dapat menyediakan fitur pengajuan menjadi Desainer Freelance pada akun Klien (mengisi spesialisasi dan mengunggah sampel portofolio).
  - **11.b:** Sistem harus dapat menyimpan pengajuan tersebut dengan status "Menunggu Verifikasi Admin" dan mengubah peran akun menjadi Desainer Freelance setelah disetujui Admin.
- **S4-12**
  - **12.a:** Sistem harus dapat menampilkan daftar review (ulasan) dan skor rating bintang yang telah diberikan oleh klien lain pada halaman utama maupun profil desainer.
  - **12.b:** Sistem harus dapat menampilkan rincian setiap ulasan yang memuat nama klien pemberi ulasan, nama desainer yang dinilai, skor rating (1–5 bintang), serta isi komentar ulasan.
  - **12.c:** Sistem harus dapat menyediakan fitur pencarian ulasan dan penyaringan (filter) berdasarkan jumlah bintang (1 hingga 5 bintang).
  - **12.d:** Sistem harus dapat menampilkan rata-rata skor rating masing-masing desainer sebagai bahan pertimbangan klien sebelum memilih desainer saat melakukan pemesanan.

---

## S5 — Pengunjung Website (Guest)

### Pernyataan Kebutuhan User
- **S5-1:** Dapat mengakses informasi layanan, harga, dan portofolio tanpa perlu login.
- **S5-2:** Dapat berinteraksi awal melalui ChatBot untuk bertanya seputar layanan dan mendapat rekomendasi.
- **S5-3:** Dapat mendaftar akun untuk melakukan pemesanan.
- **S5-4:** Dapat mendaftar sebagai Desainer Freelance dengan melampirkan portofolio untuk diverifikasi Admin.
- **S5-5** *(belum ada di kolom Pernyataan Kebutuhan User pada sumber)*: Dapat melihat daftar review (ulasan), skor rating bintang, pencarian/filter bintang, dan rata-rata rating desainer.

### Persyaratan / Kebutuhan Fungsional
- **S5-1**
  - **1.a:** Sistem harus dapat menampilkan daftar layanan desain grafis dan 3D modelling beserta deskripsi, harga, dan estimasi waktu pengerjaan.
  - **1.b:** Sistem harus dapat menampilkan portofolio hasil karya beserta kategorinya (desain grafis dan 3D).
  - **1.c:** Sistem harus dapat menampilkan tombol untuk registrasi ketika pengunjung ingin melakukan pemesanan.
  - **1.d:** Sistem harus dapat menampilkan halaman layanan dan portofolio kepada pengunjung tanpa mengharuskan login.
- **S5-2**
  - **2.a:** Sistem harus menampilkan widget Chatbot yang dapat merespons sapaan pengunjung dan memberikan panduan atau informasi dasar secara otomatis.
  - **2.b:** Sistem harus dapat memberikan respons otomatis atas pertanyaan pengunjung mengenai jenis layanan, harga, dan estimasi waktu pengerjaan.
  - **2.c:** Sistem harus dapat memberikan rekomendasi layanan berdasarkan kebutuhan yang disampaikan pengunjung (jenis desain, tujuan, dan budget).
  - **2.d:** Sistem harus dapat memberikan respons alternatif jika pertanyaan pengunjung di luar cakupan data ChatBot.
  - **2.e:** Sistem harus dapat menampilkan halaman chatbot kepada pengunjung tanpa mengharuskan login.
- **S5-3**
  - **3.a:** Sistem harus dapat menyediakan formulir registrasi akun (nama, email, nomor WhatsApp, dan kata sandi) serta opsi daftar menggunakan akun Google.
  - **3.b:** Sistem harus dapat mengarahkan klien yang sudah terdaftar untuk login.
  - **3.c:** Sistem harus dapat menyimpan data akun baru dan mengubah status pengunjung menjadi klien setelah registrasi berhasil.
- **S5-4**
  - **4.a:** Sistem harus dapat menyediakan formulir pendaftaran Desainer Freelance (nama, email/akun Google, nomor WhatsApp, spesialisasi, dan sampel portofolio/CV).
  - **4.b:** Sistem harus dapat menyimpan pengajuan pendaftaran Desainer Freelance dengan status "Menunggu Verifikasi Admin".
  - **4.c:** Sistem harus dapat mengubah peran pengguna menjadi Desainer Freelance setelah pendaftaran disetujui oleh Admin.
- **S5-5**
  - **5.a:** Sistem harus dapat menampilkan daftar review (ulasan) dan skor rating bintang yang diberikan oleh klien.
  - **5.b:** Sistem harus dapat menampilkan rincian setiap ulasan yang memuat nama klien pemberi ulasan, nama desainer yang dinilai, skor rating (1–5 bintang), serta isi komentar ulasan.
  - **5.c:** Sistem harus dapat menyediakan fitur pencarian ulasan dan penyaringan (filter) berdasarkan jumlah bintang (1 hingga 5 bintang) bagi pengunjung.
  - **5.d:** Sistem harus dapat menampilkan rata-rata skor rating masing-masing desainer pada kartu profil desainer dan portofolio sebagai bahan pertimbangan pengunjung sebelum mendaftar dan melakukan pemesanan.
