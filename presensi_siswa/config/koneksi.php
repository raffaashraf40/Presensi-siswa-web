<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_presensi_siswa";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    error_log($conn->connect_error);
    die("Koneksi database gagal.");
}

$conn->set_charset("utf8mb4");
?>