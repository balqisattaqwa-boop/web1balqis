<?php
session_start();

// Jika session id_login belum ada, tendang kembali ke halaman login.php
if (!isset($_SESSION['id_login'])) {
    header('Location: login.php');
    exit;
}
?>