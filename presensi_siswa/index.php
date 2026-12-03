<?php
session_start();

if (!isset($_SESSION["id_user"])) {
    header("Location: login.php");
    exit;
}

$role = $_SESSION["role"];

if ($role === "admin") {
    header("Location: views/admin/dashboard.php");
    exit;
}

if ($role === "wali_kelas") {
    header("Location: views/wali_kelas/dashboard.php");
    exit;
}

if ($role === "siswa") {
    header("Location: views/siswa/dashboard.php");
    exit;
}

session_unset();
session_destroy();

header("Location: login.php");
exit;