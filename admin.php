<?php
require_once 'fungsi.php';
cek_login('admin');

$jml_siswa  = ambil_satu("SELECT COUNT(*) AS n FROM users WHERE role = 'siswa'")['n'];
$jml_guru   = ambil_satu("SELECT COUNT(*) AS n FROM users WHERE role = 'guru'")['n'];
$jml_jadwal = ambil_satu("SELECT COUNT(*) AS n FROM jadwal")['n'];
$hadir_hari_ini = ambil_satu("SELECT COUNT(*) AS n FROM presensi WHERE DATE(waktu) = CURDATE() AND status IN ('hadir','terlambat')")['n'];
$log = ambil_semua("SELECT teks, waktu FROM log_aktivitas ORDER BY id DESC LIMIT 6");

$judul = 'Beranda Admin';
$aktif = 'beranda';
require 'header.php';
?>
<div class="hero">
  <small>Tahun ajaran <?= h(pengaturan('tahun_ajaran')) ?></small>
  <h2><?= h(pengaturan('nama_sekolah')) ?></h2>
  <small>Selamat datang, <?= h($_SESSION['nama']) ?> · <?= h(hari_ini()) ?>, <?= date('d/m/Y') ?></small>
</div>

<div class="grid g4" style="margin-bottom:14px">
  <div class="stat"><b><?= $jml_siswa ?></b><span>Total siswa</span></div>
  <div class="stat"><b><?= $jml_guru ?></b><span>Total guru</span></div>
  <div class="stat c-blue"><b><?= $jml_jadwal ?></b><span>Jadwal pelajaran</span></div>
  <div class="stat c-green"><b><?= $hadir_hari_ini ?></b><span>Presensi hari ini</span></div>
</div>

<div class="cols">
  <div>
    <h3 style="margin-bottom:10px">Pengelolaan Data</h3>
    <div class="grid g2">
      <a class="tile" href="admin_pengguna.php?peran=siswa"><span class="ic"><?= icon('users') ?></span><span><b>Data Siswa</b><small>Tambah, ubah, hapus</small></span></a>
      <a class="tile" href="admin_pengguna.php?peran=guru"><span class="ic"><?= icon('user') ?></span><span><b>Data Guru</b><small>Kelola akun guru</small></span></a>
      <a class="tile" href="admin_jadwal.php"><span class="ic"><?= icon('book') ?></span><span><b>Jadwal & Mapel</b><small>Atur jadwal kelas</small></span></a>
      <a class="tile" href="admin_pengaturan.php"><span class="ic"><?= icon('set') ?></span><span><b>Pengaturan</b><small>Toleransi & durasi sesi</small></span></a>
    </div>
  </div>
  <div class="card" style="margin-top:14px">
    <h3>Log Aktivitas Sistem Terbaru</h3>
    <?php foreach ($log as $l): ?>
      <div class="list-item"><span><?= h($l['teks']) ?></span><span class="muted small" style="white-space:nowrap"><?= h(tgl($l['waktu'])) ?></span></div>
    <?php endforeach; ?>
    <?php if (!$log): ?><div class="empty">Belum ada aktivitas.</div><?php endif; ?>
  </div>
</div>
<?php require 'footer.php'; ?>
