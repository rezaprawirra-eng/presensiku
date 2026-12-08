<?php
require_once 'fungsi.php';
cek_login('siswa');

$p = ambil_satu(
    "SELECT p.waktu, p.status, j.mapel, j.kelas FROM presensi p
     JOIN sesi s ON s.id = p.sesi_id JOIN jadwal j ON j.id = s.jadwal_id
     WHERE p.id = ? AND p.siswa_id = ?",
    'ii', [(int)($_GET['id'] ?? 0), $_SESSION['id']]
);
if (!$p) {
    header('Location: siswa.php');
    exit;
}

$judul = 'Konfirmasi Presensi';
$aktif = 'beranda';
require 'header.php';
?>
<div class="card success" style="max-width:480px;margin:auto">
  <div class="big"><?= icon('check', 36) ?></div>
  <h2>Presensi Tercatat</h2>
  <p class="muted">Kehadiran Anda telah berhasil disimpan.</p>
  <div style="text-align:left;margin:14px 0">
    <div class="list-item"><span class="muted">Mata pelajaran</span><b><?= h($p['mapel']) ?></b></div>
    <div class="list-item"><span class="muted">Kelas</span><b><?= h($p['kelas']) ?></b></div>
    <div class="list-item"><span class="muted">Waktu</span><b><?= h(tgl($p['waktu'])) ?> WIB</b></div>
    <div class="list-item"><span class="muted">Status</span><?= badge($p['status']) ?></div>
  </div>
  <a class="btn block" href="siswa.php">Kembali ke Beranda Siswa</a>
  <a class="btn light block" href="siswa_riwayat.php">Lihat Riwayat Kehadiran</a>
</div>
<?php require 'footer.php'; ?>
