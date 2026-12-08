# PresensiKu - Absensi Digital Sekolah

Sistem informasi presensi siswa berbasis web untuk tugas UAS **Administrasi Digital** (Pendidikan Teknologi Informasi, Universitas Lampung). Tampilan mengikuti desain Figma PresensiKu.

## Deskripsi
Tiga peran pengguna dalam satu aplikasi:
- **Admin** - mengelola data siswa, guru, jadwal & mata pelajaran, dan pengaturan sistem.
- **Guru** - membuka sesi presensi (kode + QR), memantau kehadiran siswa, mengubah status manual, menyelesaikan sesi.
- **Siswa** - memasukkan kode absensi, melihat konfirmasi dan riwayat kehadiran.

## Teknologi
HTML, CSS, JavaScript, PHP 8 (mysqli), MySQL/MariaDB. Pustaka: qrcodejs (cdnjs), font Plus Jakarta Sans (Google Fonts).

## Fitur
- Login 3 peran dan logout (dengan konfirmasi), password di-hash, proteksi CSRF
- Dashboard untuk admin, guru, dan siswa
- CRUD (tambah, tampil, ubah, hapus) data Siswa, Guru, dan Jadwal, dengan pencarian dan filter
- Validasi input di sisi browser dan server
- Presensi dengan kode: status otomatis Hadir/Terlambat, cegah presensi ganda dan beda kelas
- Pengaturan sistem (toleransi terlambat, durasi sesi) dan log aktivitas
- Tampilan responsif (ponsel dan desktop)

## Instalasi
1. Salin folder ke `htdocs` (XAMPP), misalnya `htdocs/presensiku`.
2. Buka phpMyAdmin, buat database kosong bernama `presensiku`, pilih database itu, lalu **Import** `database.sql`.
3. Sesuaikan `koneksi.php` jika username/password MySQL Anda berbeda.
4. Buka `http://localhost/presensiku/`.

Akun contoh (kata sandi semua: `password`):

| Peran | Username |
|-------|----------|
| Admin | `admin` |
| Guru  | `198001012005011001` |
| Siswa | `2025001` |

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
siswa_scan.php           proses kode absensi
siswa_konfirmasi.php     konfirmasi presensi
siswa_riwayat.php        riwayat kehadiran
style.css, app.js        tampilan dan dialog
database.sql             struktur dan data contoh
```

## Tangkapan Layar
Tambahkan screenshot pada folder `docs/` lalu tautkan di sini.
