<?php
// Memproses kode absensi yang dikirim siswa
require_once 'fungsi.php';
cek_login('siswa');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: siswa.php');
    exit;
}
csrf_cek();
$siswa_id = $_SESSION['id'];
$kode = strtoupper(trim($_POST['kode'] ?? ''));

function kembali($isi) {
    pesan('err', $isi);
    header('Location: siswa.php');
    exit;
}

if (!preg_match('/^[A-Z0-9]{6,12}$/', $kode)) kembali('Format kode tidak valid.');

$s = ambil_satu(
    "SELECT s.id, j.kelas, TIMESTAMPDIFF(MINUTE, s.dibuka, NOW()) AS menit
     FROM sesi s JOIN jadwal j ON j.id = s.jadwal_id WHERE s.kode = ? AND s.status = 'aktif'",
    's', [$kode]
);
if (!$s) kembali('Kode tidak valid atau sesi sudah ditutup.');

$me = ambil_satu("SELECT kelas FROM users WHERE id = ?", 'i', [$siswa_id]);
if ($me['kelas'] !== $s['kelas']) kembali('Sesi ini bukan untuk kelas Anda.');
if ((int)$s['menit'] > (int)pengaturan('durasi_menit', '60')) kembali('Sesi presensi sudah kedaluwarsa.');

$sudah = ambil_satu("SELECT id FROM presensi WHERE sesi_id = ? AND siswa_id = ?", 'ii', [$s['id'], $siswa_id]);
if ($sudah) {
    pesan('err', 'Presensi Anda sudah tercatat pada sesi ini.');
    header('Location: siswa_konfirmasi.php?id=' . $sudah['id']);
    exit;
}

$status = ((int)$s['menit'] <= (int)pengaturan('toleransi_menit', '10')) ? 'hadir' : 'terlambat';
jalankan("INSERT INTO presensi (sesi_id, siswa_id, waktu, status) VALUES (?, ?, NOW(), ?)", 'iis', [$s['id'], $siswa_id, $status]);
header('Location: siswa_konfirmasi.php?id=' . id_terakhir());
exit;
?>
