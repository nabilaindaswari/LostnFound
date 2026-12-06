# LostnFound

Platform web **lost and found** untuk lingkungan kampus. Pengguna dapat melaporkan barang temuan maupun barang hilang, mencari barang, dan melakukan verifikasi kepemilikan sebelum informasi kontak pelapor ditampilkan.

Proyek ini dibuat sebagai tugas Mata Kuliah Pemrograman Web dengan framework Laravel.

* __NABILA INDASWARI__
* __D1041241021__

## Fitur Utama

- **Autentikasi pengguna** — registrasi (nama, NIM, email, nomor telepon) dan login. NIM dan email bersifat unik sehingga satu mahasiswa hanya memiliki satu akun.
- **Barang temuan (`found`)** — pelapor mengunggah foto utama beserta hingga 4 foto tambahan dan menyusun 4 pertanyaan verifikasi, masing-masing dengan 3 pilihan jawaban. Deskripsi barang sengaja dibuat umum agar tidak membocorkan jawaban.
- **Klaim barang** — pencari menjawab 4 pertanyaan. Jawaban harus seluruhnya benar untuk melihat kontak pelapor dan informasi pengambilan (`kept_by`: barang disimpan di mana, oleh siapa, dan siapa yang boleh mengambil). Maksimal 2 percobaan per barang, tidak dapat mengklaim barang sendiri, dan klaim ditolak bila status postingan sudah `done` atau `closed`. Riwayat percobaan klaim tersimpan pada halaman profil.
- **Barang hilang (`lost`)** — pemilik membuat postingan tanpa pertanyaan verifikasi (foto opsional hingga 5 foto). Kontak pemilik langsung dapat dilihat oleh pengguna yang sudah login.
- **Status postingan** — `open`, `claimed`, `done`, dan `closed`. Pembuat postingan hanya dapat menandai `done` (terkunci setelah selesai), sedangkan status `closed` diberikan oleh admin untuk menangguhkan postingan bermasalah dan menyembunyikannya dari katalog publik.
- **Pencarian, filter, dan pengurutan** — pencarian berdasarkan nama atau deskripsi barang, filter kategori, lokasi kampus, dan status, serta pengurutan berdasarkan waktu posting maupun tanggal kejadian.
- **Pelaporan postingan** — pengguna yang sudah login dapat melaporkan postingan orang lain yang dinilai tidak sesuai atau mencurigakan untuk ditinjau admin.
- **Panel admin** — terintegrasi pada halaman profil admin, mencakup ringkasan statistik, lima lokasi teratas, pemantauan klaim mencurigakan, peninjauan laporan masuk, pemblokiran pengguna, serta penutupan maupun pembukaan kembali postingan.
- **Penonaktifan akun** — pengguna diblokir lewat kolom `banned_at`, tidak pernah dihapus, supaya postingan dan riwayat klaim tetap tersimpan. Di tampilan publik identitasnya diganti pesan "Pengguna telah dinonaktifkan" disertai disclaimer bahwa interaksi di luar aplikasi menjadi tanggung jawab pengguna.

Per 6 Des 2026, seluruh fitur utama dan tambahan aplikasi telah tersedia: autentikasi, pelaporan dan katalog barang temuan maupun hilang dengan galeri hingga lima foto, verifikasi klaim, pelaporan postingan bermasalah, pencarian beserta filter dan pengurutan, notifikasi klaim dan laporan masuk, serta panel admin yang terintegrasi pada halaman profil dengan pembeda warna tipe dan status laporan.

## Teknologi

- PHP 8.2 ke atas
- Laravel 12
- MySQL
- Tailwind CSS v4 melalui Vite
- Alpine.js
- Composer dan npm

## Instalasi

1. Pastikan PHP minimal 8.2, Composer, Node.js/npm, dan MySQL sudah tersedia. Pada lingkungan lokal, MySQL dapat dijalankan melalui Laragon.
2. Buat database MySQL dengan nama `lostnfound`.
3. Clone repository lalu masuk ke direktori proyek:

   ```bash
   git clone <url-repository> LostnFound
   cd LostnFound
   ```

4. Install dependency PHP dan JavaScript:

   ```bash
   composer install
   npm install
   ```

5. Salin file `.env.example` menjadi `.env`, lalu buat kunci aplikasi:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   Pada Windows, perintah salin dapat ditulis `copy .env.example .env`.

6. Atur koneksi database di file `.env`:

   ```env
   DB_CONNECTION=mysql
   DB_DATABASE=lostnfound
   ```

   Isi `DB_USERNAME` dan `DB_PASSWORD` sesuai konfigurasi MySQL lokal Anda.

7. Jalankan migrasi tabel:

   ```bash
   php artisan migrate
   ```

   Tambahkan opsi `--seed` jika ingin mengisi data awal: `php artisan migrate --seed`.

8. Buat symbolic link untuk folder penyimpanan foto:

   ```bash
   php artisan storage:link
   ```

9. Build aset frontend untuk produksi:

   ```bash
   npm run build
   ```

## Menjalankan Aplikasi

Jalankan server Laravel dan Vite dalam dua terminal terpisah:

```bash
php artisan serve
npm run dev
```

Selanjutnya buka `http://127.0.0.1:8000` di browser.

Sebagai alternatif, satu perintah berikut menjalankan server web, queue worker, pencatat log, dan Vite secara bersamaan:

```bash
composer dev
```

## Perintah Berguna

| Perintah | Fungsi |
|---|---|
| `php artisan migrate:fresh --seed` | Mengulang seluruh migrasi dan mengisi data awal dari awal |
| `php artisan test` | Menjalankan seluruh test |
| `php artisan test --filter=nama_test` | Menjalankan satu test tertentu |
| `npm run build` | Membuild aset frontend untuk produksi |
| `vendor/bin/pint` | Merapikan format kode PHP |

## Tabel Progress

| No | Tanggal | Milestone | Progress |
|----|---------|-----------|------------------------------|
| 1 | 9 Nov 2026 | Tahap 1 | Inisialisasi proyek Laravel 12. |
| 2 | 11 Nov 2026 | | Penambahan palet warna, layout dasar berbasis Tailwind, pemisahan `head` menjadi komponen tersendiri dengan penerusan judul dan nama melalui slot, serta menu navigasi responsif untuk tampilan mobile. |
| 3 | 20 Nov 2026 | | Pembersihan struktur proyek: komponen kosong, SASS, CSS lama, dan dependensi Bootstrap dihapus. Tailwind v4 diintegrasikan melalui Vite, palet warna dipindahkan ke `@theme`, dan brand diambil dari konfigurasi. README mulai diisi seiring proses integrasi pull request pertama. Migration domain dibuat untuk `users` dan tabel-tabel terkait, dengan kolom `kept_at` diganti menjadi `kept_by`. Tabel progress serta keterangan penonaktifan akun diperbarui sebelum pull request kedua diintegrasikan. |
| 4 | 22 Nov 2026 | Tahap 2 | Pembuatan model Eloquent untuk user, kategori, lokasi, barang, pertanyaan, dan klaim beserta relasinya. Jawaban benar disembunyikan dari browser. Data awal diisi dengan 15 kategori, 16 lokasi, akun admin dan user, serta satu barang contoh. Kategori dan lokasi tidak menggunakan kolom waktu. |
| 5 | 26 Nov 2026 | | Alur autentikasi diselesaikan. formulir registrasi dengan validasi data mahasiswa, proses masuk dan keluar, pembatasan akses bagi tamu dan pengguna yang telah masuk, pemblokiran akun, serta penyiapan pembatasan hak admin. Halaman dan navigasi kini menyesuaikan status pengguna, dan tampilan halaman masuk dirapikan. |
| 6 | 27 Nov 2026 | | Fitur barang temuan dibangun. Pengendali beserta empat rute yang ditulis terpisah, formulir pelaporan dengan unggah foto wajib dan empat pertanyaan verifikasi, penyimpanan barang dan pertanyaan dalam satu transaksi, katalog kartu yang menampilkan status, serta halaman detail yang menyembunyikan kontak pelapor dan lokasi penyimpanan sampai klaim dinyatakan benar. Model pertanyaan dan seeder disesuaikan, tautan navigasi dan slot layout diperbaiki agar seluruh halaman tersambung. |
| 7 | 28 Nov 2026 | Tahap 3 | Alur klaim diselesaikan. Pengendali klaim beserta validasi di sisi server, formulir pada halaman detail tersambung ke rute klaim, dan kontak pelapor serta informasi pengambilan baru ditampilkan setelah klaim dinyatakan benar. Percobaan dibatasi dua kali per pengguna, sedangkan klaim atas barang sendiri atau postingan yang telah selesai ditolak. Tautan navigasi "Penemuan" diperbaiki agar menuju katalog barang temuan. |
| 8 | 29 Nov 2026 | | Keterangan keberhasilan ditambahkan pada halaman detail setelah pengguna menjawab seluruh pertanyaan dengan benar. |
| 9 | 30 Nov 2026 | | Fitur barang hilang ditambahkan, mencakup katalog, formulir pelaporan dengan foto opsional, dan halaman detail yang hanya dapat diakses pengguna yang telah masuk. Halaman "Postingan Saya" tersedia untuk menampilkan laporan milik pengguna, mengubah status menjadi selesai atau dibatalkan, serta melihat daftar pengklaim yang jawabannya benar. Tautan profil pada navigasi diarahkan ke halaman tersebut. |
| 10 | 1 Des 2026 | | Pencarian dan filter ditambahkan pada katalog barang temuan dan barang hilang berdasarkan nama atau deskripsi, kategori, lokasi, status, serta tipe barang; pilihan filter tetap terbawa saat berpindah halaman. Panel admin disediakan untuk meninjau pengguna, memblokir dan membuka blokir akun, mengelola seluruh postingan termasuk yang telah dihapus, serta memantau aktivitas klaim yang mencurigakan. Notifikasi tersimpan di database ketika klaim dinyatakan benar, lengkap dengan penanda notifikasi yang belum dibaca. Komponen pesan flash dan halaman kesalahan 403 ditambahkan, sementara beberapa tampilan katalog, detail, dan daftar pengklaim dirapikan. Laporan barang hilang tanpa foto kini ditangani dengan baik, konten beranda dilengkapi, dan bilah pencarian pada navigasi disesuaikan. |
| 11 | 3 Des 2026 | | Penambahan riwayat klaim pada halaman profil dengan penomoran percobaan serta pagination terpisah dari daftar postingan. Penambahan statistik lanjutan dan daftar lima lokasi teratas pada panel admin. Penambahan dukungan hingga empat foto tambahan per barang pada laporan temuan maupun kehilangan dengan tampilan galeri pada halaman detail, serta fitur pelaporan postingan bermasalah beserta halaman peninjauan laporan untuk admin. |
| 12 | 4 Des 2026 | | Penyempurnaan alur autentikasi dan status: akun yang diblokir langsung ditolak saat mencoba masuk maupun saat mengakses halaman publik, opsi ingat saya dihapus, penguncian status selesai oleh pelapor serta pembatasan penutupan dan pembukaan kembali postingan khusus untuk admin. Pengamanan batas klaim terhadap pengiriman ganda, penambahan opsi pengurutan dan reset filter pada katalog, perbaikan arah tautan kembali, penggantian dialog konfirmasi bawaan browser menjadi modal sesuai tema aplikasi, penggabungan panel admin dan laporan masuk langsung ke halaman profil admin, notifikasi laporan baru untuk admin, penyesuaian tampilan redup pada barang berstatus selesai, serta penambahan latar kampus pada halaman masuk dan daftar. |
| 13 | 6 Des 2026 | Tahap 4 | Penambahan pembeda warna pada halaman admin berdasarkan tipe laporan (`lost`/`found`) serta status laporan (`open`, `claimed`, `done`, `closed`) melalui komponen badge terpusat agar informasi lebih mudah dikenali secara visual pada daftar postingan, detail pengguna, dan laporan masuk. |

## Rancangan Database
Struktur tabel, relasi, dan aturan bisnis aplikasi dijelaskan lebih lengkap di file `rancangan.md`.
