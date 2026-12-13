<?php
session_start();
require_once "../config/koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../login.php");
    exit;
}

$username = trim($_POST["username"] ?? "");
$password = $_POST["password"] ?? "";

if ($username === "" || $password === "") {
    $_SESSION["error"] = "Username dan password wajib diisi.";
    header("Location: ../login.php");
    exit;
}

$sql = "SELECT id_user, nama, username, password, role
        FROM users
        WHERE username = ?
        LIMIT 1";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user || !password_verify($password, $user["password"])) {
    $_SESSION["error"] = "Username atau password salah.";
    header("Location: ../login.php");
    exit;
}

session_regenerate_id(true);

$_SESSION["id_user"] = $user["id_user"];
$_SESSION["nama"] = $user["nama"];
$_SESSION["role"] = $user["role"];

header("Location: ../index.php");
exit;