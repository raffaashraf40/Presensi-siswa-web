
<?php
require_once "config/koneksi.php";

$nama = "Siswa Tes";
$username = "siswa";
$password = password_hash("Siswa123!", PASSWORD_DEFAULT);
$role = "siswa";

$stmt = $conn->prepare(
    "INSERT INTO users (nama, username, password, role)
     VALUES (?, ?, ?, ?)"
);

$stmt->bind_param(
    "ssss", $nama, $username, $password, $role
);

if ($stmt->execute()) {
    echo "Akun Siswa berhasil dibuat!";
} else {
    echo "Gagal membuat akun: " . $stmt->error;
}
?>
