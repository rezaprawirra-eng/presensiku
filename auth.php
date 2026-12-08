<?php
// Memproses login dari index.html
require_once 'fungsi.php';

$kode     = trim($_POST['kode'] ?? '');
$password = $_POST['password'] ?? '';
$role     = $_POST['role'] ?? 'siswa';

if ($kode === '' || $password === '' || !in_array($role, ['siswa', 'guru', 'admin'], true)) {
    header('Location: index.html?gagal=1&role=' . urlencode($role));
    exit;
}

$user = ambil_satu(
    "SELECT id, nama, identitas, password, role FROM users
     WHERE identitas = ? AND role = ? AND status = 'aktif' LIMIT 1",
    'ss', [$kode, $role]
);

if ($user && password_verify($password, $user['password'])) {
    session_regenerate_id(true);
    $_SESSION['login'] = true;
    $_SESSION['id'] = (int)$user['id'];
    $_SESSION['nama'] = $user['nama'];
    $_SESSION['identitas'] = $user['identitas'];
    $_SESSION['role'] = $user['role'];
    catat_log($user['nama'] . ' masuk ke sistem (' . $user['role'] . ')');

    if ($user['role'] === 'admin') {
        header('Location: admin.php');
    } elseif ($user['role'] === 'guru') {
        header('Location: guru.php');
    } else {
        header('Location: siswa.php');
    }
    exit;
}

header('Location: index.html?gagal=1&role=' . urlencode($role));
exit;
?>
