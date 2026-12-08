<?php
// Koneksi database - sesuaikan dengan server Anda
$host = "localhost";
$user = "root";
$pass = "";
$db   = "presensiku";

mysqli_report(MYSQLI_REPORT_OFF);
$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8mb4");
mysqli_query($conn, "SET time_zone = '+07:00'");
?>
