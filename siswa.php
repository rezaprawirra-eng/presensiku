<?php
// Beranda siswa: ringkasan kehadiran, scan QR absensi, riwayat terbaru
require_once 'fungsi.php';
cek_login('siswa');
$siswa_id = $_SESSION['id'];

$me = ambil_satu("SELECT kelas FROM users WHERE id = ?", 'i', [$siswa_id]);
$rekap = ['hadir' => 0, 'terlambat' => 0, 'izin' => 0, 'sakit' => 0, 'alfa' => 0];
$baris = ambil_semua("SELECT status, COUNT(*) AS jml FROM presensi
                      WHERE siswa_id = ? AND DATE_FORMAT(waktu, '%Y-%m') = ? GROUP BY status", 'is', [$siswa_id, date('Y-m')]);
foreach ($baris as $b) $rekap[$b['status']] = (int)$b['jml'];
$total = array_sum($rekap);
$persen = $total ? round(($rekap['hadir'] + $rekap['terlambat']) / $total * 100) : 0;

$terbaru = ambil_semua("SELECT p.status, p.waktu, j.mapel, s.tanggal FROM presensi p
                        JOIN sesi s ON s.id = p.sesi_id JOIN jadwal j ON j.id = s.jadwal_id
                        WHERE p.siswa_id = ? ORDER BY p.waktu DESC LIMIT 5", 'i', [$siswa_id]);

$judul = 'Beranda Siswa';
$aktif = 'beranda';
$js_tambahan = '<script src="https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.8/html5-qrcode.min.js"></script>
<script src="scan.js"></script>';
require 'header.php';
?>
<div class="hero">
  <small>Kelas <?= h($me['kelas']) ?> · NIS <?= h($_SESSION['identitas']) ?></small>
  <h2><?= h($_SESSION['nama']) ?></h2>
  <div style="margin-top:10px"><b style="font-size:26px"><?= $persen ?>%</b> <small>kehadiran bulan <?= date('m/Y') ?></small></div>
  <button class="btn white" id="tombolScan" type="button" style="margin-top:12px"><?= icon('qr', 16) ?> Scan QR Absensi</button>
</div>

<div class="card" id="kartuScan" style="display:none">
  <h3>Pindai Kode QR</h3>
  <div id="pembaca" style="width:100%;max-width:360px;margin:auto"></div>
  <p class="muted small" style="text-align:center">Arahkan kamera ke QR yang ditampilkan guru.</p>
</div>

<!-- Form tersembunyi: dikirim otomatis oleh scan.js setelah QR terbaca -->
<form method="post" action="siswa_scan.php" id="formKode">
  <?= csrf_input() ?>
  <input type="hidden" name="kode" id="kode">
</form>

<div class="grid g4" style="margin-bottom:14px">
  <div class="stat c-green"><b><?= $rekap['hadir'] ?></b><span>Hadir</span></div>
  <div class="stat c-amb"><b><?= $rekap['terlambat'] ?></b><span>Terlambat</span></div>
  <div class="stat c-blue"><b><?= $rekap['izin'] + $rekap['sakit'] ?></b><span>Izin / Sakit</span></div>
  <div class="stat c-red"><b><?= $rekap['alfa'] ?></b><span>Alfa</span></div>
</div>

<div class="card">
  <div class="head" style="margin-bottom:4px"><h3 style="margin:0">Riwayat Kehadiran Terbaru</h3><a class="small" style="color:var(--navy);font-weight:700" href="siswa_riwayat.php">Lihat semua</a></div>
  <?php foreach ($terbaru as $r): ?>
    <div class="list-item"><div><b><?= h($r['mapel']) ?></b><br><span class="muted small"><?= h(tgl($r['tanggal'], false)) ?> · <?= h(date('H:i', strtotime($r['waktu']))) ?></span></div><div><?= badge($r['status']) ?></div></div>
  <?php endforeach; ?>
  <?php if (!$terbaru): ?><div class="empty">Belum ada riwayat presensi.</div><?php endif; ?>
</div>
<?php require 'footer.php'; ?>