<?php
// Kelola jadwal & mata pelajaran (tambah, tampil, ubah, hapus)
require_once 'fungsi.php';
cek_login('admin');

$daftar_hari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_cek();
    $id = (int)($_POST['id'] ?? 0);

    if (($_POST['aksi'] ?? '') === 'hapus') {
        jalankan("DELETE FROM jadwal WHERE id = ?", 'i', [$id]);
        catat_log("Menghapus jadwal #$id");
        pesan('ok', 'Jadwal berhasil dihapus.');
        header('Location: admin_jadwal.php');
        exit;
    }

    $mapel = trim($_POST['mapel'] ?? '');
    $guru_id = (int)($_POST['guru_id'] ?? 0);
    $kelas = trim($_POST['kelas'] ?? '');
    $hari = $_POST['hari'] ?? '';
    $mulai = $_POST['jam_mulai'] ?? '';
    $selesai = $_POST['jam_selesai'] ?? '';
    $ruang = trim($_POST['ruang'] ?? '');

    $salah = [];
    if (mb_strlen($mapel) < 3) $salah[] = 'Nama mata pelajaran minimal 3 karakter.';
    if ($guru_id <= 0) $salah[] = 'Pilih guru pengajar.';
    if ($kelas === '') $salah[] = 'Kelas wajib diisi.';
    if (!in_array($hari, $daftar_hari, true)) $salah[] = 'Hari tidak valid.';
    if (!preg_match('/^\d{2}:\d{2}$/', $mulai) || !preg_match('/^\d{2}:\d{2}$/', $selesai)) {
        $salah[] = 'Jam tidak valid.';
    } elseif ($selesai <= $mulai) {
        $salah[] = 'Jam selesai harus lebih besar dari jam mulai.';
    }

    if ($salah) {
        pesan('err', implode(' ', $salah));
    } elseif ($id === 0) {
        jalankan("INSERT INTO jadwal (mapel, guru_id, kelas, hari, jam_mulai, jam_selesai, ruang) VALUES (?,?,?,?,?,?,?)",
            'sisssss', [$mapel, $guru_id, $kelas, $hari, $mulai, $selesai, $ruang]);
        catat_log("Menambah jadwal $mapel ($kelas)");
        pesan('ok', 'Jadwal berhasil ditambahkan.');
    } else {
        jalankan("UPDATE jadwal SET mapel = ?, guru_id = ?, kelas = ?, hari = ?, jam_mulai = ?, jam_selesai = ?, ruang = ? WHERE id = ?",
            'sisssssi', [$mapel, $guru_id, $kelas, $hari, $mulai, $selesai, $ruang, $id]);
        catat_log("Mengubah jadwal $mapel ($kelas)");
        pesan('ok', 'Jadwal berhasil diperbarui.');
    }
    header('Location: admin_jadwal.php');
    exit;
}

$filter_hari = $_GET['hari'] ?? '';
$sql = "SELECT j.*, u.nama AS guru FROM jadwal j LEFT JOIN users u ON u.id = j.guru_id";
$tipe = '';
$param = [];
if (in_array($filter_hari, $daftar_hari, true)) {
    $sql .= " WHERE j.hari = ?";
    $tipe = 's';
    $param[] = $filter_hari;
}
$data = ambil_semua($sql . " ORDER BY FIELD(j.hari,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'), j.jam_mulai", $tipe, $param);
$daftar_guru = ambil_semua("SELECT id, nama FROM users WHERE role = 'guru' AND status = 'aktif' ORDER BY nama");

$judul = 'Jadwal & Mata Pelajaran';
$aktif = 'jadwal';
require 'header.php';
?>
<div class="head">
  <div><h2>Jadwal & Mata Pelajaran</h2><span class="muted small"><?= count($data) ?> jadwal</span></div>
  <button class="btn" data-open="dlgForm" data-title="Tambah Jadwal"><?= icon('plus', 16) ?> Tambah</button>
</div>

<form class="tools" method="get">
  <select name="hari" onchange="this.form.submit()">
    <option value="">Semua hari</option>
    <?php foreach ($daftar_hari as $hr): ?><option <?= $filter_hari === $hr ? 'selected' : '' ?>><?= $hr ?></option><?php endforeach; ?>
  </select>
</form>

<div class="card" style="padding:8px 12px">
<table class="tbl">
  <thead><tr><th>Mata Pelajaran</th><th>Hari & Jam</th><th>Kelas</th><th>Guru</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($data as $r): ?>
    <tr>
      <td><b><?= h($r['mapel']) ?></b><br><span class="muted small"><?= h($r['ruang']) ?></span></td>
      <td data-l="Waktu"><?= h($r['hari']) ?>, <?= h(substr($r['jam_mulai'], 0, 5)) ?>-<?= h(substr($r['jam_selesai'], 0, 5)) ?></td>
      <td data-l="Kelas"><span class="chip"><?= h($r['kelas']) ?></span></td>
      <td data-l="Guru"><?= h($r['guru'] ?? '-') ?></td>
      <td class="acts">
        <button class="btn sm light" data-open="dlgForm" data-title="Ubah Jadwal" data-f-id="<?= (int)$r['id'] ?>" data-f-mapel="<?= h($r['mapel']) ?>"
          data-f-guru_id="<?= (int)$r['guru_id'] ?>" data-f-kelas="<?= h($r['kelas']) ?>" data-f-hari="<?= h($r['hari']) ?>"
          data-f-jam_mulai="<?= h(substr($r['jam_mulai'], 0, 5)) ?>" data-f-jam_selesai="<?= h(substr($r['jam_selesai'], 0, 5)) ?>" data-f-ruang="<?= h($r['ruang']) ?>"><?= icon('edit', 14) ?> Ubah</button>
        <button class="btn sm danger" data-open="dlgHapus" data-title="<?= h($r['mapel'] . ' - ' . $r['kelas']) ?>" data-f-id="<?= (int)$r['id'] ?>"><?= icon('trash', 14) ?></button>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$data): ?><tr><td colspan="5" class="empty">Belum ada jadwal.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>

<dialog id="dlgForm" class="dlg">
  <form method="post">
    <?= csrf_input() ?>
    <input type="hidden" name="aksi" value="simpan">
    <input type="hidden" name="id">
    <h3 data-title>Tambah Jadwal</h3>
    <label>Mata Pelajaran</label><input name="mapel" required minlength="3" maxlength="80" placeholder="Matematika Wajib">
    <label>Guru Pengajar</label>
    <select name="guru_id" required><option value="">- Pilih guru -</option>
      <?php foreach ($daftar_guru as $g): ?><option value="<?= (int)$g['id'] ?>"><?= h($g['nama']) ?></option><?php endforeach; ?>
    </select>
    <div class="row2">
      <div><label>Kelas</label><input name="kelas" required maxlength="20" placeholder="XII IPA 1"></div>
      <div><label>Hari</label><select name="hari" required><?php foreach ($daftar_hari as $hr): ?><option><?= $hr ?></option><?php endforeach; ?></select></div>
    </div>
    <div class="row2">
      <div><label>Jam Mulai</label><input type="time" name="jam_mulai" required></div>
      <div><label>Jam Selesai</label><input type="time" name="jam_selesai" required></div>
    </div>
    <label>Ruang</label><input name="ruang" maxlength="30" placeholder="R. 12">
    <div class="row-btn"><button type="button" class="btn light" data-close>Batal</button><button class="btn" type="submit">Simpan</button></div>
  </form>
</dialog>
<?php dialog_hapus(); require 'footer.php'; ?>
