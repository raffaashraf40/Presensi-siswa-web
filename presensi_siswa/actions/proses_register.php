<?php
session_start();
require_once "../config/koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../register.php");
    exit;
}

$nama = trim($_POST["nama"] ?? "");
$username = trim($_POST["username"] ?? "");
$password = $_POST["password"] ?? "";
$id_kelas = filter_var(
    $_POST["id_kelas"] ?? "",
    FILTER_VALIDATE_INT
);

if (
    $nama === "" ||
    $username === "" ||
    strlen($password) < 8 ||
    $id_kelas === false ||
    $id_kelas === null ||
    $id_kelas < 1
) {
    $_SESSION["error"] = "Lengkapi semua data. Password minimal 8 karakter.";
    header("Location: ../register.php");
    exit;
}

// Pastikan kelas tersedia di database
$stmt = $conn->prepare(
    "SELECT id_kelas FROM kelas WHERE id_kelas = ?"
);
$stmt->bind_param("i", $id_kelas);
$stmt->execute();

if (!$stmt->get_result()->fetch_assoc()) {
    $_SESSION["error"] = "Kelas tidak ditemukan.";
    header("Location: ../register.php");
    exit;
}

// Periksa apakah username sudah digunakan
$stmt = $conn->prepare(
    "SELECT id_user FROM users WHERE username = ?"
);
$stmt->bind_param("s", $username);
$stmt->execute();

if ($stmt->get_result()->fetch_assoc()) {
    $_SESSION["error"] = "Username sudah digunakan.";
    header("Location: ../register.php");
    exit;
}

// Simpan akun dengan role siswa
$password_hash = password_hash($password, PASSWORD_DEFAULT);
$role = "siswa";

$stmt = $conn->prepare(
    "INSERT INTO users
    (nama, username, password, role, id_kelas)
    VALUES (?, ?, ?, ?, ?)"
);

$stmt->bind_param(
    "ssssi",
    $nama,
    $username,
    $password_hash,
    $role,
    $id_kelas
);

if ($stmt->execute()) {
    $_SESSION["success"] = "Registrasi berhasil. Silakan login.";
    header("Location: ../login.php");
    exit;
}

$_SESSION["error"] = "Registrasi gagal. Silakan coba kembali.";
header("Location: ../register.php");
exit;   