# PresensiKu - Absensi Digital Sekolah

Sistem informasi presensi siswa berbasis web untuk tugas UAS **Administrasi Digital** (Pendidikan Teknologi Informasi, Universitas Lampung). Tampilan mengikuti desain Figma PresensiKu.

## Deskripsi

PresensiKu membantu sekolah mencatat kehadiran siswa secara digital menggunakan kode absensi dan QR. Aplikasi memiliki tiga peran pengguna dalam satu sistem:

- **Admin** - mengelola data siswa, guru, jadwal & mata pelajaran, serta pengaturan sistem.
- **Guru** - membuka sesi presensi (kode + QR), memantau kehadiran siswa, mengubah status secara manual, dan menyelesaikan sesi.
- **Siswa** - memasukkan kode absensi, melihat konfirmasi, dan melihat riwayat kehadiran.

## Teknologi

| Kategori | Teknologi |
|----------|-----------|
| Frontend | HTML, CSS, JavaScript |
| Backend | PHP 8 (mysqli) |
| Database | MySQL / MariaDB |
| Pustaka | [qrcodejs](https://cdnjs.com/libraries/qrcodejs) (cdnjs), font Plus Jakarta Sans (Google Fonts) |
| Lingkungan lokal | XAMPP (Apache + MariaDB) |

## Fitur

- Login 3 peran (Admin, Guru, Siswa) dan logout dengan konfirmasi
- Password disimpan dalam bentuk hash dan dilindungi token CSRF
- Dashboard terpisah untuk admin, guru, dan siswa
- CRUD (tambah, tampil, ubah, hapus) data Siswa, Guru, dan Jadwal, dilengkapi pencarian dan filter
- Validasi input di sisi browser dan server
- Presensi dengan kode atau QR:
  - status otomatis **Hadir** / **Terlambat**
  - mencegah presensi ganda
  - mencegah presensi dari kelas yang berbeda
- Pengaturan sistem (toleransi keterlambatan dan durasi sesi) serta log aktivitas
- Tampilan responsif untuk ponsel dan desktop

## Tangkapan Layar

| Halaman Login | Dashboard Admin |
|:---:|:---:|
| ![Login](login.png) | ![Dashboard Admin](admin.png) |

| Sesi Presensi (Guru) | Dashboard Siswa |
|:---:|:---:|
| ![Dasboard Guru](guru.png) | ![Dashboard Siswa](siswa.php) |

## Instalasi

**Prasyarat:** XAMPP (PHP 8 dan MySQL/MariaDB) atau server lokal setara.

1. Unduh atau clone repositori ini:
   ```bash
   git clone https://github.com/<username>/presensiku.git
   ```
2. Salin folder `presensiku` ke direktori `htdocs` XAMPP, sehingga menjadi `htdocs/presensiku`.
3. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
4. Buka phpMyAdmin (`http://localhost/phpmyadmin`), buat database kosong bernama `presensiku`, pilih database tersebut, lalu **Import** file `database.sql`.
5. Sesuaikan `koneksi.php` jika username atau password MySQL Anda berbeda dari bawaan XAMPP (`root` tanpa password).
6. Buka aplikasi di `http://localhost/presensiku/`.

## Akun Contoh

Akun berikut hanya untuk keperluan demo. Kata sandi semua akun: `password`.

| Peran | Username |
|-------|----------|
| Admin | `admin` |
| Guru  | `123456780` |
| Siswa | `2025001` |

> Ubah atau hapus akun contoh ini jika aplikasi dipasang di server yang dapat diakses publik.

## Cara Penggunaan

1. **Admin** login, lalu mengisi data siswa, guru, dan jadwal pada menu yang tersedia. Toleransi keterlambatan dan durasi sesi diatur di menu Pengaturan.
2. **Guru** login, membuka sesi presensi pada jadwal yang aktif, lalu membagikan kode atau QR yang tampil kepada siswa. Guru dapat memantau kehadiran, mengubah status secara manual, dan menyelesaikan sesi.
3. **Siswa** login, memasukkan kode absensi (atau memindai QR), lalu melihat konfirmasi presensi. Riwayat kehadiran tersedia pada menu Riwayat.

## Struktur Berkas

```
index.html, login.js     halaman login
auth.php, logout.php     proses login dan keluar
koneksi.php, fungsi.php  koneksi database dan fungsi bantu
header.php, footer.php   kerangka halaman (menu, dialog keluar)
admin.php                dashboard admin
admin_pengguna.php       CRUD siswa dan guru
admin_jadwal.php         CRUD jadwal & mata pelajaran
admin_pengaturan.php     pengaturan sistem
guru.php, guru_sesi.php  dashboard guru, sesi presensi
siswa.php                dashboard siswa
siswa_scan.php, scan.js  proses kode absensi
siswa_konfirmasi.php     konfirmasi presensi
siswa_riwayat.php        riwayat kehadiran
style.css, app.js        tampilan dan dialog
database.sql             struktur dan data contoh
.png                     tangkapan layar aplikasi
```

## Keamanan

- Password pengguna disimpan dengan `password_hash()` dan diverifikasi dengan `password_verify()`.
- Query database memakai prepared statement.
- Repositori ini tidak berisi password server, API key, atau informasi rahasia lainnya. Konfigurasi `koneksi.php` hanya memakai pengaturan bawaan XAMPP untuk lingkungan lokal.

## Pengembang
Antika Maharani	2513025010
Reza Prawira Adijaya	2513025052
Al Rifqii Sulthaan Pradhana	2513025068
