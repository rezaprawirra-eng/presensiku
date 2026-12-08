<?php
// Sesi presensi: menampilkan kode, memantau kehadiran, ubah status, menyelesaikan sesi
require_once 'fungsi.php';
cek_login('guru');
$guru_id = $_SESSION['id'];
$sesi_id = (int)($_GET['id'] ?? 0);

$s = ambil_satu(
    "SELECT s.*, j.mapel, j.kelas FROM sesi s JOIN jadwal j ON j.id = s.jadwal_id WHERE s.id = ? AND j.guru_id = ?",
    'ii', [$sesi_id, $guru_id]
);
if (!$s) {
    pesan('err', 'Sesi tidak ditemukan.');
    header('Location: guru.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_cek();
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'status') {
        $siswa_id = (int)($_POST['siswa_id'] ?? 0);
        $status = $_POST['status'] ?? '';
        $ada = ambil_satu("SELECT id FROM users WHERE id = ? AND role = 'siswa' AND kelas = ?", 'is', [$siswa_id, $s['kelas']]);
        if ($ada && in_array($status, ['hadir', 'terlambat', 'izin', 'sakit', 'alfa'], true)) {
            jalankan("INSERT INTO presensi (sesi_id, siswa_id, waktu, status) VALUES (?, ?, NOW(), ?)
                      ON DUPLICATE KEY UPDATE status = VALUES(status)", 'iis', [$sesi_id, $siswa_id, $status]);
            pesan('ok', 'Status presensi diperbarui.');
        }
    } elseif ($aksi === 'selesai' && $s['status'] === 'aktif') {
        // siswa yang belum presensi dicatat alfa
        jalankan("INSERT INTO presensi (sesi_id, siswa_id, waktu, status)
                  SELECT ?, u.id, NOW(), 'alfa' FROM users u
                  WHERE u.role = 'siswa' AND u.status = 'aktif' AND u.kelas = ?
                  AND u.id NOT IN (SELECT siswa_id FROM presensi WHERE sesi_id = ?)", 'isi', [$sesi_id, $s['kelas'], $sesi_id]);
        jalankan("UPDATE sesi SET status = 'selesai' WHERE id = ?", 'i', [$sesi_id]);
        catat_log($_SESSION['nama'] . ' menyelesaikan sesi ' . $s['mapel'] . ' ' . $s['kelas']);
        pesan('ok', 'Sesi selesai. Siswa yang belum presensi dicatat alfa.');
    }
    header('Location: guru_sesi.php?id=' . $sesi_id);
    exit;
}

$siswa = ambil_semua(
    "SELECT u.id, u.nama, u.identitas, p.status, p.waktu FROM users u
     LEFT JOIN presensi p ON p.siswa_id = u.id AND p.sesi_id = ?
     WHERE u.role = 'siswa' AND u.status = 'aktif' AND u.kelas = ? ORDER BY u.nama",
    'is', [$sesi_id, $s['kelas']]
);
$total = count($siswa);
$n = ['hadir' => 0, 'terlambat' => 0, 'izin' => 0, 'sakit' => 0, 'alfa' => 0];
foreach ($siswa as $r) if ($r['status']) $n[$r['status']]++;
$jml_hadir = $n['hadir'] + $n['terlambat'];
$sesi_aktif = ($s['status'] === 'aktif');

$judul = 'Sesi Absensi';
$aktif = 'beranda';
$js_tambahan = $sesi_aktif ? '<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>new QRCode(document.getElementById("qr"), {text: ' . json_encode($s['kode']) . ', width: 200, height: 200});</script>' : '';
require 'header.php';
?>
<div class="head">
  <div><h2>Sesi Absensi</h2><span class="muted small"><?= h($s['mapel']) ?> · <?= h($s['kelas']) ?> · <?= h(tgl($s['tanggal'], false)) ?></span></div>
  <div style="display:flex;gap:8px">
    <a class="btn light sm" href="guru_sesi.php?id=<?= $sesi_id ?>">Segarkan</a>
    <a class="btn light sm" href="guru.php">← Kembali</a>
  </div>
</div>

<div class="cols">
  <div>
    <?php if ($sesi_aktif): ?>
    <div class="card">
      <h3>Kode Absensi <span class="badge b-hadir">Sesi Aktif</span></h3>
      <div class="qrbox"><div id="qr"></div><div class="code"><?= h($s['kode']) ?></div><span class="muted small">Siswa memasukkan kode ini di portal siswa</span></div>
    </div>
    <?php endif; ?>
    <div class="grid g4">
      <div class="stat"><b><?= $total ?></b><span>Total siswa</span></div>
      <div class="stat c-green"><b><?= $n['hadir'] ?></b><span>Hadir</span></div>
      <div class="stat c-amb"><b><?= $n['terlambat'] ?></b><span>Terlambat</span></div>
      <div class="stat c-red"><b><?= $n['alfa'] ?></b><span>Alfa</span></div>
    </div>
  </div>

  <div class="card" style="margin-top:14px">
    <h3>Kehadiran Siswa (<?= $jml_hadir ?>/<?= $total ?>)</h3>
    <div class="bar"><i style="width:<?= $total ? round($jml_hadir / $total * 100) : 0 ?>%"></i></div>
    <div style="margin-top:8px">
    <?php foreach ($siswa as $r): ?>
      <div class="list-item" style="align-items:center">
        <div><b><?= h($r['nama']) ?></b><br><span class="muted small">NIS <?= h($r['identitas']) ?><?= $r['waktu'] ? ' · ' . h(date('H:i', strtotime($r['waktu']))) : '' ?></span></div>
        <form method="post">
          <?= csrf_input() ?>
          <input type="hidden" name="aksi" value="status">
          <input type="hidden" name="siswa_id" value="<?= (int)$r['id'] ?>">
          <select name="status" style="width:auto;padding:6px 8px" onchange="this.form.submit()">
            <?php if (!$r['status']): ?><option value="" selected disabled>Belum</option><?php endif; ?>
            <?php foreach (['hadir', 'terlambat', 'izin', 'sakit', 'alfa'] as $o): ?>
              <option value="<?= $o ?>" <?= $r['status'] === $o ? 'selected' : '' ?>><?= ucfirst($o) ?></option>
            <?php endforeach; ?>
          </select>
        </form>
      </div>
    <?php endforeach; ?>
    <?php if (!$siswa): ?><div class="empty">Belum ada siswa di kelas ini.</div><?php endif; ?>
    </div>

    <?php if ($sesi_aktif): ?>
    <form method="post" onsubmit="return confirm('Selesaikan sesi? Siswa yang belum presensi akan dicatat alfa.')">
      <?= csrf_input() ?>
      <input type="hidden" name="aksi" value="selesai">
      <button class="btn block" type="submit"><?= icon('check', 16) ?> Selesai & Simpan</button>
    </form>
    <?php else: ?>
      <p class="muted small" style="margin-bottom:0">Sesi telah selesai. Status masih dapat diubah manual.</p>
    <?php endif; ?>
  </div>
</div>
<?php require 'footer.php'; ?>
