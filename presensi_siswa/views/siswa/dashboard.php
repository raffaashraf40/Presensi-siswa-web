
<?php
session_start();

if (!isset($_SESSION["id_user"])) {
    header("Location: ../../login.php");
    exit;
}

if ($_SESSION["role"] !== "siswa") {
    http_response_code(403);
    exit("Akses ditolak.");
}

require_once __DIR__ . "/../../config/koneksi.php";

$idUser = (int) $_SESSION["id_user"];

$stmt = $conn->prepare(
    "SELECT COUNT(*) FROM presensi WHERE id_user = ?"
);
$stmt->bind_param("i", $idUser);
$stmt->execute();
$totalPresensi = (int) $stmt->get_result()->fetch_row()[0];

$stmt = $conn->prepare(
    "SELECT COUNT(*) FROM presensi
     WHERE id_user = ? AND status_kehadiran = 'Hadir'"
);
$stmt->bind_param("i", $idUser);
$stmt->execute();
$totalHadir = (int) $stmt->get_result()->fetch_row()[0];

$stmt = $conn->prepare(
    "SELECT COUNT(*) FROM pengajuan_izin WHERE id_user = ?"
);
$stmt->bind_param("i", $idUser);
$stmt->execute();
$totalIzin = (int) $stmt->get_result()->fetch_row()[0];

$nama = htmlspecialchars($_SESSION["nama"] ?? "Siswa");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Siswa</title>
    <link rel="stylesheet" href="../../assets/dashboard.css">
</head>
<body>
<div class="layout">

    <aside class="sidebar">
        <div class="brand">📘 PresensiKu</div>
        <div class="brand-subtitle">
            Sistem Presensi dan Pengajuan Izin/Sakit Siswa
        </div>

        <div class="nav-label">Menu Utama</div>
        <a href="dashboard.php" class="nav-link active">▦ Dashboard</a>

        <div class="sidebar-bottom">
            <a href="../../logout.php" class="logout">↪ Logout</a>
        </div>
    </aside>

    <main class="main">
        <header class="topbar">
            <div>
                <h1>Dashboard Siswa</h1>
                <div class="muted">Ringkasan presensi pribadi kamu.</div>
            </div>
            <div class="profile">👤 <?= $nama ?> · Siswa</div>
        </header>

        <section class="welcome">
            <h2>Halo, <?= $nama ?>! 👋</h2>
            <p>
                Selamat datang di PresensiKu. Kamu dapat melihat
                ringkasan kehadiran dan pengajuan izin atau sakitmu.
            </p>
        </section>

        <section class="stats">
            <div class="stat-card">
                <div class="stat-icon">📋</div>
                <div class="stat-label">Total Catatan Presensi</div>
                <div class="stat-value"><?= $totalPresensi ?></div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">✅</div>
                <div class="stat-label">Total Kehadiran</div>
                <div class="stat-value"><?= $totalHadir ?></div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">📝</div>
                <div class="stat-label">Pengajuan Izin/Sakit</div>
                <div class="stat-value"><?= $totalIzin ?></div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">🔐</div>
                <div class="stat-label">Status Akun</div>
                <div class="stat-value">Aktif</div>
            </div>
        </section>

        <section class="panel">
            <h3>Informasi</h3>
            <p class="muted">
                Statistik di atas menunjukkan catatan yang tersimpan
                untuk akunmu. Pengajuan izin dan sakit akan dihitung
                setelah berhasil disimpan ke database.
            </p>
        </section>
    </main>
</div>
</body>
</html>