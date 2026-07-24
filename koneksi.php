<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "web_db"; // Pastikan yang tertulis di sini web_db, bukan db_web

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>