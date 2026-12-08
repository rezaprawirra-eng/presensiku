<?php
// Beranda guru: daftar jadwal mengajar dan tombol buka sesi presensi
require_once 'fungsi.php';
cek_login('guru');
$guru_id = $_SESSION['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'buka') {
    csrf_cek();
    $jadwal_id = (int)($_POST['jadwal_id'] ?? 0);
    $j = ambil_satu("SELECT * FROM jadwal WHERE id = ? AND guru_id = ?", 'ii', [$jadwal_id, $guru_id]);
    if (!$j) {
        pesan('err', 'Jadwal tidak ditemukan.');
        header('Location: guru.php');
        exit;
    }
    // Pakai sesi yang masih aktif hari ini, atau buat baru
    $sesi = ambil_satu("SELECT id FROM sesi WHERE jadwal_id = ? AND tanggal = CURDATE() AND status = 'aktif'", 'i', [$jadwal_id]);
    if ($sesi) {
        $sesi_id = $sesi['id'];
    } else {
        $kode = strtoupper(bin2hex(random_bytes(4)));
        jalankan("INSERT INTO sesi (jadwal_id, kode, tanggal, dibuka, status) VALUES (?, ?, CURDATE(), NOW(), 'aktif')", 'is', [$jadwal_id, $kode]);
        $sesi_id = id_terakhir();
        catat_log($_SESSION['nama'] . ' membuka sesi presensi ' . $j['mapel'] . ' ' . $j['kelas']);
    }
    header('Location: guru_sesi.php?id=' . $sesi_id);
    exit;
}

$jadwal = ambil_semua(
    "SELECT j.*,
        (SELECT s.id FROM sesi s WHERE s.jadwal_id = j.id AND s.tanggal = CURDATE() AND s.status = 'aktif' LIMIT 1) AS sesi_aktif,
        (SELECT COUNT(*) FROM users WHERE role = 'siswa' AND kelas = j.kelas AND status = 'aktif') AS jml_siswa
     FROM jadwal j WHERE j.guru_id = ?
     ORDER BY FIELD(j.hari,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'), j.jam_mulai",
    'i', [$guru_id]
);
$hari = hari_ini();
$kelas_hari_ini = 0;
foreach ($jadwal as $j) if ($j['hari'] === $hari) $kelas_hari_ini++;

$judul = 'Beranda Guru';
$aktif = 'beranda';
require 'header.php';
?>
<div class="hero">
  <small><?= h($hari) ?>, <?= date('d/m/Y') ?></small>
  <h2><?= h($_SESSION['nama']) ?></h2>
  <small>NIP: <?= h($_SESSION['identitas']) ?> · <?= $kelas_hari_ini ?> kelas hari ini</small>
</div>

<h3 style="margin-bottom:10px">Daftar Kelas & Mata Pelajaran</h3>
<?php foreach ($jadwal as $j): $hari_ini_ya = ($j['hari'] === $hari); ?>
  <div class="sched <?= $hari_ini_ya ? 'today' : '' ?>">
    <div>
      <b><?= h($j['mapel']) ?></b> <span class="chip"><?= h($j['kelas']) ?></span>
      <?= $hari_ini_ya ? '<span class="badge b-hadir">Hari ini</span>' : '' ?><br>
      <span class="muted small"><?= h($j['hari']) ?>, <?= h(substr($j['jam_mulai'], 0, 5)) ?>-<?= h(substr($j['jam_selesai'], 0, 5)) ?> · <?= h($j['ruang']) ?> · <?= (int)$j['jml_siswa'] ?> siswa</span>
    </div>
    <form method="post">
      <?= csrf_input() ?>
      <input type="hidden" name="aksi" value="buka">
      <input type="hidden" name="jadwal_id" value="<?= (int)$j['id'] ?>">
      <button class="btn sm <?= $j['sesi_aktif'] ? 'green' : '' ?>" type="submit"><?= icon('qr', 14) ?> <?= $j['sesi_aktif'] ? 'Lanjutkan Sesi' : 'Buka Sesi Absensi' ?></button>
    </form>
  </div>
<?php endforeach; ?>
<?php if (!$jadwal): ?><div class="card empty">Belum ada jadwal mengajar. Hubungi admin.</div><?php endif; ?>
<?php require 'footer.php'; ?>
