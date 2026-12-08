<?php
require_once 'fungsi.php';
cek_login('siswa');

$cari = trim($_GET['q'] ?? '');
$filter = $_GET['status'] ?? '';
$sql = "SELECT p.status, p.waktu, j.mapel, s.tanggal FROM presensi p
        JOIN sesi s ON s.id = p.sesi_id JOIN jadwal j ON j.id = s.jadwal_id WHERE p.siswa_id = ?";
$tipe = 'i';
$param = [$_SESSION['id']];
if ($cari !== '') {
    $sql .= " AND j.mapel LIKE ?";
    $tipe .= 's';
    $param[] = "%$cari%";
}
if (in_array($filter, ['hadir', 'terlambat', 'izin', 'sakit', 'alfa'], true)) {
    $sql .= " AND p.status = ?";
    $tipe .= 's';
    $param[] = $filter;
}
$data = ambil_semua($sql . " ORDER BY s.tanggal DESC, p.waktu DESC", $tipe, $param);

$judul = 'Riwayat Presensi';
$aktif = 'riwayat';
require 'header.php';
?>
<div class="head"><h2>Riwayat Presensi</h2><span class="muted small"><?= count($data) ?> catatan</span></div>
<form class="tools" method="get">
  <input type="search" name="q" value="<?= h($cari) ?>" placeholder="Cari mata pelajaran...">
  <select name="status" onchange="this.form.submit()">
    <option value="">Semua status</option>
    <?php foreach (['hadir', 'terlambat', 'izin', 'sakit', 'alfa'] as $o): ?>
      <option value="<?= $o ?>" <?= $filter === $o ? 'selected' : '' ?>><?= ucfirst($o) ?></option>
    <?php endforeach; ?>
  </select>
  <button class="btn light" type="submit"><?= icon('search', 16) ?> Cari</button>
</form>
<div class="card" style="padding:8px 12px">
<table class="tbl">
  <thead><tr><th>Mata Pelajaran</th><th>Tanggal</th><th>Jam</th><th>Status</th></tr></thead>
  <tbody>
  <?php foreach ($data as $r): ?>
    <tr>
      <td><b><?= h($r['mapel']) ?></b></td>
      <td data-l="Tanggal"><?= h(tgl($r['tanggal'], false)) ?></td>
      <td data-l="Jam"><?= h(date('H:i', strtotime($r['waktu']))) ?></td>
      <td data-l="Status"><?= badge($r['status']) ?></td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$data): ?><tr><td colspan="4" class="empty">Tidak ada data.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>
<?php require 'footer.php'; ?>
