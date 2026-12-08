<?php
require_once 'fungsi.php';
if (!empty($_SESSION['login'])) {
    catat_log($_SESSION['nama'] . ' keluar dari sistem');
}
$_SESSION = [];
session_destroy();
header('Location: index.html');
exit;
?>
