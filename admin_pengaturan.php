<?php
require_once 'fungsi.php';
cek_login('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_cek();
    $sekolah = trim($_POST['nama_sekolah'] ?? '');
    $tahun = trim($_POST['tahun_ajaran'] ?? '');
    $toleransi = (int)($_POST['toleransi_menit'] ?? 0);
    $durasi = (int)($_POST['durasi_menit'] ?? 0);

    $salah = [];
    if (mb_strlen($sekolah) < 3) $salah[] = 'Nama sekolah minimal 3 karakter.';
    if ($tahun === '') $salah[] = 'Tahun ajaran wajib diisi.';
    if ($toleransi < 1 || $toleransi > 60) $salah[] = 'Toleransi hadir harus 1-60 menit.';
    if ($durasi < 5 || $durasi > 180) $salah[] = 'Durasi sesi harus 5-180 menit.';

    if ($salah) {
        pesan('err', implode(' ', $salah));
    } else {
        $isi = ['nama_sekolah' => $sekolah, 'tahun_ajaran' => $tahun, 'toleransi_menit' => $toleransi, 'durasi_menit' => $durasi];
        foreach ($isi as $kunci => $nilai) {
            jalankan("REPLACE INTO pengaturan (kunci, nilai) VALUES (?, ?)", 'ss', [$kunci, (string)$nilai]);
        }
        catat_log('Admin memperbarui pengaturan sistem');
        pesan('ok', 'Pengaturan berhasil disimpan.');
    }
    header('Location: admin_pengaturan.php');
    exit;
}

$judul = 'Pengaturan Sistem';
$aktif = 'pengaturan';
require 'header.php';
?>
<div class="head"><h2>Pengaturan Sistem</h2></div>
<form method="post" class="card" style="max-width:560px">
  <?= csrf_input() ?>
  <h3>Identitas Sekolah</h3>
  <label>Nama Sekolah</label><input name="nama_sekolah" required minlength="3" value="<?= h(pengaturan('nama_sekolah')) ?>">
  <label>Tahun Ajaran / Semester</label><input name="tahun_ajaran" required value="<?= h(pengaturan('tahun_ajaran')) ?>">
  <h3 style="margin-top:20px">Jam & Toleransi Presensi</h3>
  <div class="row2">
    <div><label>Toleransi Tepat Waktu (menit)</label><input type="number" name="toleransi_menit" min="1" max="60" required value="<?= h(pengaturan('toleransi_menit', '10')) ?>"></div>
    <div><label>Durasi Sesi (menit)</label><input type="number" name="durasi_menit" min="5" max="180" required value="<?= h(pengaturan('durasi_menit', '60')) ?>"></div>
  </div>
  <p class="muted small">Siswa yang mengisi kode dalam batas toleransi sejak sesi dibuka dicatat <b>Hadir</b>, setelahnya <b>Terlambat</b>. Setelah durasi sesi habis, kode tidak bisa dipakai.</p>
  <button class="btn block" type="submit">Simpan Konfigurasi Sistem</button>
</form>
<?php require 'footer.php'; ?>
