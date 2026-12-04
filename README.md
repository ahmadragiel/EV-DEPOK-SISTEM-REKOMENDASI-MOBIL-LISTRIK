# EV Depok: Sistem Rekomendasi Mobil Listrik

Aplikasi web untuk membantu warga Depok memilih mobil listrik dengan metode Simple Additive Weighting (SAW). Ada dua peran: administrator yang mengelola data, dan pengunjung publik yang mencari, membandingkan, serta meminta rekomendasi tanpa registrasi.

> **Catatan katalog.** Seed memuat kendaraan komersial dengan sumber resmi yang diperiksa pada 29 November 2026. Data ini adalah snapshot, bukan konfirmasi bahwa harga atau ketersediaan masih berlaku hari ini. Harga Wuling New BinguoEV Lite masih memiliki konflik dan tidak masuk SAW. Lihat [register sumber data](docs/sumber-data-mobil.md) sebelum memakai angka.

## Daftar isi

- [Fitur](#fitur)
- [Teknologi](#teknologi)
- [Kebutuhan sistem](#kebutuhan-sistem)
- [Instalasi di Windows dengan XAMPP](#instalasi-di-windows-dengan-xampp)
- [Membuat akun administrator](#membuat-akun-administrator)
- [Alur pemakaian](#alur-pemakaian)
- [Metode SAW](#metode-saw)
- [Data kendaraan dan kelayakan SAW](#data-kendaraan-dan-kelayakan-saw)
- [Sumber data](docs/sumber-data-mobil.md)
- [Struktur database](#struktur-database)
- [Pengujian](#pengujian)
- [Keamanan](#keamanan)
- [Struktur direktori](#struktur-direktori)
- [Pemecahan masalah](#pemecahan-masalah)
- [Batasan dan pekerjaan berikutnya](#batasan-dan-pekerjaan-berikutnya)

## Fitur

### Halaman publik

- Beranda dengan ringkasan kriteria aktif, kendaraan unggulan, dan penjelasan batasan data.
- Katalog dengan pencarian, filter anggaran, filter jarak tempuh, filter baterai, pengurutan, dan paginasi.
- Halaman detail kendaraan berisi spesifikasi, harga, status verifikasi, dan penilaian per kriteria.
- Formulir rekomendasi berisi batas anggaran, jarak minimum, tipe baterai, standar jarak, dan wilayah.
- Halaman hasil menampilkan peringkat, nilai preferensi, kondisi perbandingan, serta alasan data yang dilewati.
- Rincian perhitungan menampilkan matriks awal, normalisasi, kontribusi bobot, dan snapshot kriteria.
- Halaman metode menjelaskan formula SAW, bobot aktif, ties, standar jarak, dan batasan perbandingan.

### Halaman administrator

- Login, logout, dan pembatasan percobaan login.
- Dashboard berisi ringkasan data, status konfigurasi bobot, dan permintaan terbaru.
- Data mobil: kelola identitas, harga, spesifikasi EV, garansi, layanan, verifikasi, dan tanggal pemeriksaan. Kendaraan dapat dinonaktifkan tanpa menghapus riwayat.
- Galeri kendaraan: unggah gambar, isi alt text, sumber dan lisensi, atur urutan, pilih gambar utama, serta hapus gambar.
- Sumber atribut: buat, ubah, dan hapus sumber untuk nilai spesifikasi dan harga.
- Riwayat harga menyimpan tanggal, kota, status, sumber, dan catatan.
- Kriteria dan bobot: tambah, ubah, aktifkan atau nonaktifkan, serta simpan bobot sekaligus.
- Subkriteria memuat rubrik 1 sampai 5 untuk penilaian kualitatif C4.
- Penilaian mengelola nilai per mobil dan kriteria, sumber, tanggal, serta status verifikasi.
- Pratinjau SAW menjelaskan kendaraan yang dihitung dan yang dilewati tanpa menyimpan permintaan.
- Riwayat permintaan menyimpan snapshot hasil dan bobot yang dipakai.
- Dashboard menampilkan kesiapan SAW, konflik harga, freshness data, dan antrean verifikasi.
- Pengaturan akun mencakup profil dan password administrator.

## Teknologi

- Laravel 12 dan PHP 8.2
- MySQL atau MariaDB
- Bootstrap 5.3, Vite 6, dan Sass
- Plus Jakarta Sans yang disajikan sendiri lewat paket font
- Bootstrap Icons
- PHPUnit untuk pengujian

Versi yang dipakai saat pengujian: PHP 8.2.12, Composer 2.9.7, Node.js 24.12.0, npm 11.6.2, MySQL dari XAMPP.

## Kebutuhan sistem

- PHP 8.2 atau lebih baru dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `tokenizer`, `xml`, `ctype`, dan `json`.
- Composer.
- Node.js 20 atau lebih baru dan npm.
- MySQL 8 atau MariaDB 10.4 atau lebih baru. Panduan ini memakai MySQL dari XAMPP di Windows.
- Git opsional untuk mengunduh repositori.

## Instalasi di Windows dengan XAMPP

Semua perintah di bawah dijalankan di PowerShell dari folder proyek.

### 1. Pasang dependensi

```powershell
composer install
npm install
```

### 2. Siapkan file environment

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

Buka `.env`, lalu sesuaikan bagian database:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ev_depok
DB_USERNAME=root
DB_PASSWORD=
```

Konfigurasi di atas memakai akun bawaan XAMPP. Jika MySQL Anda memakai password, isi `DB_PASSWORD`.

### 3. Jalankan MySQL dan buat database

Buka XAMPP Control Panel, lalu klik **Start** pada modul MySQL. Apache tidak wajib karena aplikasi dijalankan dengan `php artisan serve`.

Buat dua database: satu untuk aplikasi dan satu untuk pengujian.

```powershell
C:\xampp\mysql\bin\mysql.exe -u root -e "CREATE DATABASE ev_depok CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci; CREATE DATABASE ev_depok_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

Cara lain: buka `http://localhost/phpmyadmin`, lalu buat database `ev_depok` dan `ev_depok_test` dengan collation `utf8mb4_unicode_ci`.

### 4. Migrasi dan isi data awal

```powershell
php artisan migrate --seed
php artisan storage:link
```

Seeder mengisi lima kriteria, rubrik C4, empat kendaraan bersumber resmi, penilaian per kriteria, sumber per atribut, galeri foto lokal beserta metadata sumber, dan riwayat harga. BinguoEV Lite tetap berstatus perlu verifikasi harga dan dilewati SAW.

Untuk database `ev_depok`, gunakan migrasi biasa. **Jangan jalankan `migrate:fresh` pada `ev_depok`**, karena perintah itu menghapus seluruh tabel dan data. Jika perlu menguji instalasi bersih, gunakan database disposable terpisah seperti `ev_depok_test` dan arahkan koneksi hanya ke database itu.

### 5. Build aset frontend

```powershell
npm run build
```

Untuk pengembangan dengan hot reload, jalankan `npm run dev` di terminal terpisah. Halaman Blade membutuhkan manifest Vite, jadi `npm run build` atau `npm run dev` harus sudah dijalankan sebelum membuka aplikasi.

### 6. Jalankan aplikasi

```powershell
php artisan serve
```

Buka `http://127.0.0.1:8000`. Halaman administrator ada di `http://127.0.0.1:8000/admin/login`.

## Membuat akun administrator

Repositori ini tidak menyimpan password administrator bawaan. Buat akun pertama lewat perintah interaktif:

```powershell
php artisan admin:create
```

Perintah akan meminta nama, username, password minimal 8 karakter, dan konfirmasi password. Password disimpan dalam bentuk hash. Username hanya boleh berisi huruf, angka, titik, garis bawah, atau tanda hubung.

Jika password akun lama hilang, buat akun administrator baru dengan username berbeda. Untuk mengganti password akun yang sudah ada, jalankan:

```powershell
php artisan tinker
```

```php
$admin = App\Models\Admin::where('username', 'username-anda')->first();
$admin->password = Illuminate\Support\Facades\Hash::make('password-baru-yang-kuat');
$admin->save();
```

## Alur pemakaian

### Pengunjung publik

1. Buka beranda atau katalog untuk melihat kendaraan yang aktif.
2. Gunakan pencarian dan filter di katalog untuk mempersempit pilihan.
3. Buka detail kendaraan untuk memeriksa spesifikasi dan penilaian.
4. Buka formulir rekomendasi, isi batas anggaran dan kebutuhan lain, lalu kirim.
5. Sistem menyaring kendaraan, menghitung SAW, dan menampilkan peringkat.
6. Buka rincian perhitungan untuk melihat matriks dan kontribusi setiap kriteria.

Pengunjung tidak perlu membuat akun. Setiap permintaan rekomendasi disimpan dengan kode unik agar hasilnya dapat dibuka kembali dan diaudit administrator.

### Administrator

1. Masuk lewat halaman login.
2. Periksa dashboard untuk melihat status data dan bobot.
3. Lengkapi data mobil, kriteria, subkriteria, dan penilaian.
4. Pastikan total bobot aktif tepat 1,0000.
5. Buka **Perhitungan SAW** untuk pratinjau sebelum data dipakai publik.
6. Periksa **Riwayat rekomendasi** untuk melihat permintaan yang masuk beserta snapshot perhitungannya.
7. Gunakan **Pengaturan akun** untuk memperbarui profil atau password.

## Metode SAW

SAW menghitung nilai preferensi setiap alternatif dengan menjumlahkan kontribusi seluruh kriteria setelah nilai dinormalisasi.

### Formula

Kriteria benefit:

```text
r_ij = x_ij / max(x_j)
```

Kriteria cost:

```text
r_ij = min(x_j) / x_ij
```

Nilai preferensi:

```text
V_i = jumlah (w_j * r_ij)
```

Keterangan:

- `x_ij` adalah nilai alternatif `i` pada kriteria `j`.
- `r_ij` adalah nilai normalisasi.
- `w_j` adalah bobot kriteria.
- `V_i` adalah nilai preferensi alternatif `i`.

### Kriteria SAW

| Kode | Kriteria | Jenis | Bobot | Satuan |
| --- | --- | --- | --- | --- |
| C1 | Harga pembelian | Cost | 0,30 | Rupiah |
| C2 | Jarak tempuh | Benefit | 0,25 | km dengan standar asli |
| C3 | Garansi kendaraan | Benefit | 0,15 | tahun |
| C4 | Dukungan layanan purna jual | Benefit | 0,15 | skor 1 sampai 5 |
| C5 | Waktu pengisian DC | Cost | 0,15 | menit dengan kondisi SOC/charger |

C3 memakai garansi kendaraan umum. Garansi baterai ditampilkan terpisah. Total bobot aktif harus 1,0000 dengan toleransi 0,0001.

### Peringkat seed yang siap SAW

Pratinjau tanpa filter konsumen menghitung tiga kendaraan yang datanya memenuhi syarat:

| Kode | Nilai preferensi | Peringkat |
| --- | ---: | ---: |
| CHERY-E5 | 0,916420 | 1 |
| CLOUD-LITE | 0,854085 | 2 |
| IONIQ5-PRIME-LR | 0,771213 | 3 |

Wuling New BinguoEV Lite dilewati karena konflik harga membuat status harga dan C1 belum terverifikasi. Filter anggaran, jarak, baterai, serta standar jarak dapat mengurangi alternatif pada permintaan tertentu.

### Aturan perhitungan

- Sistem tidak membulatkan nilai di tengah proses. Hasil tampilan memakai enam desimal.
- Nilai seri dalam toleransi `0,000000001` menerima peringkat bersama, lalu peringkat berikutnya melompat sesuai jumlah alternatif seri.
- Total bobot tidak valid, nilai kosong, nilai bukan angka, nilai negatif, dan pembagian dengan nol ditangani sebelum peringkat dibuat.
- Hanya mobil aktif, terverifikasi, lengkap, memiliki harga final, penilaian lengkap, dan sumber yang lolos kelayakan yang masuk ke matriks.
- Mobil yang dilewati disertai alasan pada pratinjau dan metadata permintaan.
- WLTP, CLTC, dan NEDC tidak dikonversi. Kondisi SOC dan daya charger DC ditampilkan per kendaraan dan tidak disetarakan.

## Data kendaraan dan kelayakan SAW

Dataset dan tautan resmi dicatat di [docs/sumber-data-mobil.md](docs/sumber-data-mobil.md). Data kendaraan diperiksa 29 November 2026 dan foto diakses 4 Desember 2026; keduanya merupakan snapshot yang perlu dicek ulang sebelum pembelian.

Seed berisi Wuling New BinguoEV Lite, Wuling New Cloud EV Lite non-SE, Chery E5 Regular, dan Hyundai IONIQ 5 Prime Long Range. Tiga kendaraan terakhir memenuhi kelengkapan data SAW pada seed. BinguoEV Lite tetap tampil dengan konflik harga Rp289 juta versus sekitar Rp318 jutaan, tetapi sistem menandai harganya perlu verifikasi dan melewati C1.

Katalog memakai 12 foto WebP lokal dari halaman produsen untuk empat kendaraan. Hak redistribusi belum dikonfirmasi, sehingga lisensi ditandai `pending`, foto tidak disebut sebagai foto resmi, dan sumber per gambar tercatat di `mobil_gambars` serta [docs/sumber-data-mobil.md](docs/sumber-data-mobil.md).
## Struktur database

| Tabel | Isi |
| --- | --- |
| `admins` | Akun administrator, password hash, dan waktu login terakhir. |
| `mobils` | Identitas varian, harga/kota/tanggal, spesifikasi, status aktif dan verifikasi, freshness, sumber utama, serta foto utama. |
| `mobil_gambars` | Galeri gambar, alt text, urutan, sumber, lisensi, dan penanda gambar utama. |
| `mobil_sumber_data` | Sumber, nilai, tanggal akses/publikasi, status, dan catatan per atribut. |
| `mobil_harga_riwayats` | Snapshot harga, kota, tanggal, status, sumber, dan catatan perubahan. |
| `kriterias` | Kode, nama, jenis cost atau benefit, bobot, satuan, status aktif, dan admin pembuat. |
| `subkriterias` | Rubrik skor 1 sampai 5 untuk kriteria yang dinilai secara kualitatif, terutama C4. |
| `penilaians` | Nilai per mobil per kriteria, sumber data, URL sumber, tanggal, dan status verifikasi. Pasangan mobil dan kriteria bersifat unik. |
| `permintaan_rekomendasis` | Kode permintaan, filter, snapshot kriteria, catatan kelayakan dan komparabilitas. |
| `hasil_rekomendasis` | Peringkat, nilai preferensi, dan snapshot nilai, normalisasi, serta kontribusi per mobil. |
| `sessions`, `cache`, `jobs` | Tabel infrastruktur Laravel untuk sesi, cache, dan antrean. |

Relasi utama:

- Satu mobil memiliki banyak penilaian.
- Satu kriteria memiliki banyak penilaian dan banyak subkriteria.
- Satu permintaan rekomendasi memiliki banyak hasil rekomendasi.
- Setiap hasil menyimpan snapshot agar riwayat tidak berubah ketika data master diperbarui.

## Pengujian

Pengujian memakai MySQL, bukan SQLite. Konfigurasi ada di `phpunit.xml` dan mengarah ke database `ev_depok_test`.

### Siapkan database pengujian

Jika belum ada:

```powershell
C:\xampp\mysql\bin\mysql.exe -u root -e "CREATE DATABASE ev_depok_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### Jalankan seluruh pengujian

```powershell
php artisan test
```

Hasil terakhir: **103 tes lulus, 478 assertion** pada 4 Desember 2026. Cakupan meliputi:

- Unit: perhitungan SAW, normalisasi, peringkat seri, validasi bobot, dan format angka.
- Feature publik: beranda, katalog, detail, formulir, hasil, rincian perhitungan, dan halaman metode.
- Feature autentikasi: login, logout, throttling, dan hash password.
- Feature administrator: mobil, kriteria, subkriteria, penilaian, pratinjau SAW, riwayat, dan pengaturan akun.
- Feature rekomendasi: filter anggaran/jarak/baterai/standar, kelayakan data, bobot, komparabilitas, dan snapshot riwayat.

### Pemeriksaan sintaks PHP

```powershell
Get-ChildItem -Recurse -Filter *.php |
    Where-Object { $_.FullName -notmatch '\\vendor\\|\\node_modules\\' } |
    ForEach-Object { php -l $_.FullName }
```

### Build aset

```powershell
npm run build
```

Build harus selesai tanpa error sebelum aplikasi dipakai. Jika muncul pesan `Vite manifest not found`, jalankan `npm run build` atau `npm run dev`.

## Keamanan

- Password administrator disimpan sebagai hash bcrypt. Tidak ada password bawaan di kode sumber atau README.
- Semua rute administrator selain halaman login dilindungi middleware `auth` dan pemeriksaan akun administrator.
- Login memakai regenerasi sesi. Logout menghapus sesi dan token CSRF.
- Percobaan login dibatasi lima kali per menit untuk kombinasi username dan alamat IP.
- Formulir memakai token CSRF.
- Input divalidasi lewat Form Request, termasuk batas panjang, rentang angka, format kode, dan keunikan.
- Query memakai Eloquent dan parameter binding.
- Output Blade di-escape secara otomatis.
- Unggahan galeri dibatasi ke JPG, JPEG, PNG, atau WEBP dengan ukuran maksimal 4 MB. Alt text, sumber, dan lisensi wajib dicatat.
- File `.env` tidak masuk repositori. Jangan commit kredensial database atau password.
- Tidak ada registrasi publik. Akun administrator hanya dibuat lewat perintah `admin:create`.

## Struktur direktori

```text
app/
  Console/Commands/
  Exceptions/
  Http/Controllers/
  Http/Requests/
  Models/
  Services/
  Support/Format.php
database/
  factories/
  migrations/
  seeders/
docs/
  sumber-data-mobil.md
resources/
  css/app.scss
  js/app.js
  views/
routes/web.php
tests/
  Unit/
  Feature/
DESIGN.md
AGENTS.md
AI_CONTEXT.md
```

## Pemecahan masalah

### Tidak bisa terhubung ke MySQL

Pastikan modul MySQL di XAMPP sudah berjalan. Uji dengan:

```powershell
C:\xampp\mysql\bin\mysqladmin.exe -u root ping
```

Periksa `DB_HOST`, `DB_PORT`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env`.

### Halaman error karena manifest Vite

Jalankan:

```powershell
npm run build
```

Untuk pengembangan, jalankan `npm run dev` dan biarkan terminal tetap terbuka.

### Foto mobil tidak tampil

Jalankan:

```powershell
php artisan storage:link
```

Pastikan folder `public/storage` mengarah ke `storage/app/public`.

### Error 419 saat mengirim formulir

Sesi atau token CSRF sudah kedaluwarsa. Muat ulang halaman, lalu kirim formulir lagi. Pastikan `SESSION_DRIVER=database` dan tabel `sessions` sudah dibuat lewat migrasi.

### Perubahan tampilan tidak muncul

Bersihkan cache tampilan dan konfigurasi:

```powershell
php artisan view:clear
php artisan config:clear
php artisan cache:clear
```

Jika aset baru diubah, jalankan ulang `npm run build`.

### Pengujian gagal karena database pengujian tidak ada

Buat database `ev_depok_test` seperti pada bagian [Pengujian](#pengujian). Jangan mengarahkan `phpunit.xml` ke database aplikasi utama karena pengujian memakai `RefreshDatabase` dan akan mengosongkan tabel.

## Batasan dan pekerjaan berikutnya

- Harga BinguoEV Lite belum layak untuk C1 sampai konflik harga pada sumber resmi dikonfirmasi.
- Katalog adalah snapshot yang diperiksa 29 November 2026. Tidak ada sinkronisasi otomatis dengan halaman produsen atau dealer.
- Tidak ada registrasi atau akun publik. Pengunjung dapat membuat permintaan rekomendasi tanpa akun.
- Foto produsen dipakai dengan status lisensi `pending`; jangan menyebutnya foto resmi sampai hak penggunaan dikonfirmasi. Unggahan galeri memerlukan sumber dan catatan lisensi.
- Perbandingan WLTP, CLTC, dan NEDC diberi label, tidak dikonversi. Kondisi pengisian DC dapat berbeda per SOC dan daya charger.
- Foto unggahan disimpan pada disk lokal `public`, belum memakai object storage.
- Belum ada notifikasi email atau WhatsApp untuk permintaan rekomendasi.
- Hasil SAW adalah alat bantu banding, bukan konfirmasi harga, ketersediaan, atau kesesuaian untuk tiap pengguna.
