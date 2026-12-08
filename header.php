<?php
// Bagian atas halaman (menu + judul). Dipakai semua halaman setelah login.
// Halaman yang memanggil mengisi $judul dan $aktif terlebih dulu.
function icon($nama, $ukuran = 20) {
    $path = [
        'home' => '<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>',
        'users' => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        'user' => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
        'book' => '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>',
        'cal' => '<rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>',
        'set' => '<line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/><line x1="1" y1="14" x2="7" y2="14"/><line x1="9" y1="8" x2="15" y2="8"/><line x1="17" y1="16" x2="23" y2="16"/>',
        'out' => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>',
        'qr' => '<rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><path d="M14 14h3v3h-3zM20 14v7h-3"/>',
        'plus' => '<line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>',
        'edit' => '<path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>',
        'trash' => '<polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/>',
        'check' => '<polyline points="20 6 9 17 4 12"/>',
        'search' => '<circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>',
    ];
    return '<svg width="' . $ukuran . '" height="' . $ukuran . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' . ($path[$nama] ?? '') . '</svg>';
}

// Dialog konfirmasi hapus (dipakai halaman CRUD)
function dialog_hapus() { ?>
<dialog id="dlgHapus" class="dlg center">
  <form method="post">
    <?= csrf_input() ?>
    <input type="hidden" name="aksi" value="hapus">
    <input type="hidden" name="id">
    <div class="dlg-icon red"><?= icon('trash', 26) ?></div>
    <h3>Hapus data?</h3>
    <p class="muted">Anda akan menghapus <b data-title></b>. Tindakan ini tidak dapat dibatalkan.</p>
    <button class="btn danger block" type="submit">Ya, Hapus</button>
    <button class="btn light block" type="button" data-close>Batal</button>
  </form>
</dialog>
<?php }

$peran = $_SESSION['role'];
$semua_menu = [
    'admin' => [
        ['Beranda', 'admin.php', 'home', 'beranda'],
        ['Siswa', 'admin_pengguna.php?peran=siswa', 'users', 'siswa'],
        ['Guru', 'admin_pengguna.php?peran=guru', 'user', 'guru'],
        ['Jadwal', 'admin_jadwal.php', 'book', 'jadwal'],
        ['Pengaturan', 'admin_pengaturan.php', 'set', 'pengaturan'],
    ],
    'guru' => [['Beranda', 'guru.php', 'home', 'beranda']],
    'siswa' => [['Beranda', 'siswa.php', 'home', 'beranda'], ['Riwayat', 'siswa_riwayat.php', 'cal', 'riwayat']],
];
$menu = $semua_menu[$peran];
$nama_portal = ['admin' => 'Portal Admin', 'guru' => 'Portal Guru', 'siswa' => 'Portal Siswa'][$peran];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= h($judul) ?> - PresensiKu</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar"><div class="topbar-in">
  <a class="brand" href="<?= $menu[0][1] ?>">
    <span class="logo"><?= icon('check', 18) ?></span>
    <span><b><?= h($nama_portal) ?></b><small>Absensi Digital Sekolah</small></span>
  </a>
  <?php if (count($menu) > 1): ?>
  <nav class="nav">
    <?php foreach ($menu as $m): ?>
      <a href="<?= $m[1] ?>" class="<?= $aktif === $m[3] ? 'on' : '' ?>"><?= icon($m[2]) ?><span><?= h($m[0]) ?></span></a>
    <?php endforeach; ?>
  </nav>
  <?php endif; ?>
  <div class="who">
    <span class="avatar" title="<?= h($_SESSION['nama']) ?>"><?= h(inisial($_SESSION['nama'])) ?></span>
    <button class="iconbtn red" data-open="dlgLogout" title="Keluar"><?= icon('out', 18) ?></button>
  </div>
</div></header>
<main class="wrap">
<?php if (!empty($_SESSION['pesan'])): [$tipe_pesan, $isi_pesan] = $_SESSION['pesan']; unset($_SESSION['pesan']); ?>
  <div class="alert <?= $tipe_pesan === 'ok' ? 'ok' : 'err' ?>"><?= h($isi_pesan) ?></div>
<?php endif; ?>
