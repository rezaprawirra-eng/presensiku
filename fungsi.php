<?php
// Fungsi bantu yang dipakai di semua halaman
session_start();
date_default_timezone_set('Asia/Jakarta');
require_once 'koneksi.php';

// Menampilkan teks dengan aman (mencegah XSS)
function h($teks) {
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}

// Mengambil banyak baris data
function ambil_semua($sql, $tipe = '', $param = []) {
    global $conn;
    $stmt = mysqli_prepare($conn, $sql);
    if ($tipe !== '') {
        mysqli_stmt_bind_param($stmt, $tipe, ...$param);
    }
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $baris = $hasil ? mysqli_fetch_all($hasil, MYSQLI_ASSOC) : [];
    mysqli_stmt_close($stmt);
    return $baris;
}

// Mengambil satu baris data (atau null)
function ambil_satu($sql, $tipe = '', $param = []) {
    $baris = ambil_semua($sql, $tipe, $param);
    return $baris[0] ?? null;
}

// Menjalankan INSERT / UPDATE / DELETE
function jalankan($sql, $tipe = '', $param = []) {
    global $conn;
    $stmt = mysqli_prepare($conn, $sql);
    if ($tipe !== '') {
        mysqli_stmt_bind_param($stmt, $tipe, ...$param);
    }
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function id_terakhir() {
    global $conn;
    return mysqli_insert_id($conn);
}

// Wajib login dan sesuai peran, jika tidak kembali ke halaman login
function cek_login($peran) {
    if (empty($_SESSION['login']) || $_SESSION['role'] !== $peran) {
        header('Location: index.html');
        exit;
    }
}

// Pesan sekali tampil (berhasil / gagal)
function pesan($tipe, $isi) {
    $_SESSION['pesan'] = [$tipe, $isi];
}

// Token keamanan form (CSRF)
function csrf_input() {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}
function csrf_cek() {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        die('Token keamanan tidak valid. Muat ulang halaman.');
    }
}

function catat_log($teks) {
    jalankan("INSERT INTO log_aktivitas (teks, waktu) VALUES (?, NOW())", 's', [$teks]);
}

function pengaturan($kunci, $default = '') {
    $r = ambil_satu("SELECT nilai FROM pengaturan WHERE kunci = ?", 's', [$kunci]);
    return $r ? $r['nilai'] : $default;
}

function hari_ini() {
    $nama = ['', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
    return $nama[(int)date('N')];
}

function tgl($waktu, $dengan_jam = true) {
    return date($dengan_jam ? 'd/m/Y H:i' : 'd/m/Y', strtotime($waktu));
}

function badge($status) {
    return '<span class="badge b-' . h($status) . '">' . h(ucfirst($status)) . '</span>';
}

function inisial($nama) {
    $kata = preg_split('/\s+/', trim($nama));
    $huruf = mb_substr($kata[0], 0, 1);
    if (isset($kata[1])) $huruf .= mb_substr($kata[1], 0, 1);
    return strtoupper($huruf);
}
?>
