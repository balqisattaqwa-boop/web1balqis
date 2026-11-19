<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "web1_pertemuan09"; // Sesuai dengan nama database di praktikum.sql

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>