<?php
// Kelola data siswa dan guru (tambah, tampil, ubah, hapus)
require_once 'fungsi.php';
cek_login('admin');

$peran = (($_GET['peran'] ?? '') === 'guru') ? 'guru' : 'siswa';
$label = ($peran === 'siswa') ? 'Siswa' : 'Guru';
$label_id = ($peran === 'siswa') ? 'NIS' : 'NIP';
$kolom = ($peran === 'siswa') ? 'kelas' : 'bidang';
$halaman = 'admin_pengguna.php?peran=' . $peran;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_cek();
    $aksi = $_POST['aksi'] ?? '';
    $id = (int)($_POST['id'] ?? 0);

    // HAPUS
    if ($aksi === 'hapus') {
        jalankan("DELETE FROM users WHERE id = ? AND role = ?", 'is', [$id, $peran]);
        catat_log("Menghapus data $peran #$id");
        pesan('ok', "Data $peran berhasil dihapus.");
        header("Location: $halaman");
        exit;
    }

    // TAMBAH / UBAH
    $nama = trim($_POST['nama'] ?? '');
    $ident = trim($_POST['identitas'] ?? '');
    $extra = trim($_POST['extra'] ?? '');
    $sandi = $_POST['password'] ?? '';
    $status = (($_POST['status'] ?? '') === 'nonaktif') ? 'nonaktif' : 'aktif';

    $salah = [];
    if (mb_strlen($nama) < 3) $salah[] = 'Nama minimal 3 karakter.';
    if (!preg_match('/^\d{5,20}$/', $ident)) $salah[] = "$label_id harus berupa angka 5-20 digit.";
    if ($extra === '') $salah[] = ($peran === 'siswa' ? 'Kelas' : 'Bidang') . ' wajib diisi.';
    if (($id === 0 || $sandi !== '') && strlen($sandi) < 6) $salah[] = 'Kata sandi minimal 6 karakter.';
    if (ambil_satu("SELECT id FROM users WHERE identitas = ? AND id <> ?", 'si', [$ident, $id])) {
        $salah[] = 'Nomor identitas sudah terdaftar.';
    }

    if ($salah) {
        pesan('err', implode(' ', $salah));
    } elseif ($id === 0) {
        jalankan("INSERT INTO users (nama, identitas, password, role, $kolom, status) VALUES (?,?,?,?,?,?)",
            'ssssss', [$nama, $ident, password_hash($sandi, PASSWORD_DEFAULT), $peran, $extra, $status]);
        catat_log("Menambah data $peran: $nama");
        pesan('ok', "Data $peran berhasil ditambahkan.");
    } else {
        jalankan("UPDATE users SET nama = ?, identitas = ?, $kolom = ?, status = ? WHERE id = ? AND role = ?",
            'ssssis', [$nama, $ident, $extra, $status, $id, $peran]);
        if ($sandi !== '') {
            jalankan("UPDATE users SET password = ? WHERE id = ?", 'si', [password_hash($sandi, PASSWORD_DEFAULT), $id]);
        }
        catat_log("Mengubah data $peran: $nama");
        pesan('ok', "Data $peran berhasil diperbarui.");
    }
    header("Location: $halaman");
    exit;
}

// TAMPIL (dengan pencarian dan filter status)
$cari = trim($_GET['q'] ?? '');
$filter = $_GET['status'] ?? '';
$sql = "SELECT * FROM users WHERE role = ?";
$tipe = 's';
$param = [$peran];
if ($cari !== '') {
    $sql .= " AND (nama LIKE ? OR identitas LIKE ? OR $kolom LIKE ?)";
    $tipe .= 'sss';
    array_push($param, "%$cari%", "%$cari%", "%$cari%");
}
if ($filter === 'aktif' || $filter === 'nonaktif') {
    $sql .= " AND status = ?";
    $tipe .= 's';
    $param[] = $filter;
}
$data = ambil_semua($sql . " ORDER BY nama", $tipe, $param);
$daftar_kelas = array_column(ambil_semua("SELECT DISTINCT kelas FROM jadwal UNION SELECT DISTINCT kelas FROM users WHERE kelas IS NOT NULL"), 'kelas');

$judul = "Kelola Data $label";
$aktif = $peran;
require 'header.php';
?>
<div class="head">
  <div><h2>Kelola Data <?= $label ?></h2><span class="muted small"><?= count($data) ?> data ditemukan</span></div>
  <button class="btn" data-open="dlgForm" data-title="Tambah <?= $label ?>"><?= icon('plus', 16) ?> Tambah</button>
</div>

<form class="tools" method="get">
  <input type="hidden" name="peran" value="<?= $peran ?>">
  <input type="search" name="q" value="<?= h($cari) ?>" placeholder="Cari nama, <?= $label_id ?>, atau <?= $kolom ?>...">
  <select name="status" onchange="this.form.submit()">
    <option value="">Semua status</option>
    <option value="aktif" <?= $filter === 'aktif' ? 'selected' : '' ?>>Aktif</option>
    <option value="nonaktif" <?= $filter === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
  </select>
  <button class="btn light" type="submit"><?= icon('search', 16) ?> Cari</button>
</form>

<div class="card" style="padding:8px 12px">
<table class="tbl">
  <thead><tr><th>Nama</th><th><?= ucfirst($kolom) ?></th><th>Status</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($data as $r): ?>
    <tr>
      <td><div class="who-cell"><span class="avatar"><?= h(inisial($r['nama'])) ?></span><div><b><?= h($r['nama']) ?></b><br><span class="muted small"><?= $label_id ?>: <?= h($r['identitas']) ?></span></div></div></td>
      <td data-l="<?= ucfirst($kolom) ?>"><?= h($r[$kolom]) ?></td>
      <td data-l="Status"><?= badge($r['status']) ?></td>
      <td class="acts">
        <button class="btn sm light" data-open="dlgForm" data-title="Ubah <?= $label ?>"
          data-f-id="<?= (int)$r['id'] ?>" data-f-nama="<?= h($r['nama']) ?>" data-f-identitas="<?= h($r['identitas']) ?>"
          data-f-extra="<?= h($r[$kolom]) ?>" data-f-status="<?= h($r['status']) ?>"><?= icon('edit', 14) ?> Ubah</button>
        <button class="btn sm danger" data-open="dlgHapus" data-title="<?= h($r['nama']) ?>" data-f-id="<?= (int)$r['id'] ?>"><?= icon('trash', 14) ?></button>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$data): ?><tr><td colspan="4" class="empty">Belum ada data.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>

<dialog id="dlgForm" class="dlg">
  <form method="post">
    <?= csrf_input() ?>
    <input type="hidden" name="aksi" value="simpan">
    <input type="hidden" name="id">
    <h3 data-title>Tambah</h3>
    <label>Nama Lengkap</label>
    <input name="nama" required minlength="3" maxlength="100" placeholder="Nama lengkap">
    <div class="row2">
      <div><label><?= $label_id ?></label><input name="identitas" required pattern="\d{5,20}" inputmode="numeric" title="Angka 5-20 digit" placeholder="<?= $label_id ?>"></div>
      <div><label><?= $peran === 'siswa' ? 'Kelas' : 'Bidang / Mapel' ?></label>
        <input name="extra" required maxlength="80" <?= $peran === 'siswa' ? 'list="daftarKelas"' : '' ?> placeholder="<?= $peran === 'siswa' ? 'XII IPA 1' : 'Matematika' ?>">
        <datalist id="daftarKelas"><?php foreach ($daftar_kelas as $k): ?><option value="<?= h($k) ?>"><?php endforeach; ?></datalist>
      </div>
    </div>
    <label>Kata Sandi</label>
    <input type="password" name="password" minlength="6" placeholder="Min. 6 karakter (kosongkan jika tidak diubah)">
    <label>Status</label>
    <select name="status"><option value="aktif">Aktif</option><option value="nonaktif">Nonaktif</option></select>
    <div class="row-btn"><button type="button" class="btn light" data-close>Batal</button><button class="btn" type="submit">Simpan</button></div>
  </form>
</dialog>
<?php dialog_hapus(); require 'footer.php'; ?>
