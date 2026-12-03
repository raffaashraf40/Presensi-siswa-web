
<?php
session_start();

if (!isset($_SESSION["id_user"])) {
    header("Location: ../../login.php");
    exit;
}

if ($_SESSION["role"] !== "admin") {
    http_response_code(403);
    exit("Akses ditolak.");
}

require_once __DIR__ . "/../../config/koneksi.php";

function jumlahData($conn, $sql) {
    $result = $conn->query($sql);
    return $result ? (int) $result->fetch_row()[0] : 0;
}

$totalSiswa = jumlahData(
    $conn,
    "SELECT COUNT(*) FROM users WHERE role = 'siswa'"
);

$totalKelas = jumlahData(
    $conn,
    "SELECT COUNT(*) FROM kelas"
);

$totalPresensi = jumlahData(
    $conn,
    "SELECT COUNT(*) FROM presensi WHERE tanggal = CURDATE()"
);

$totalIzin = jumlahData(
    $conn,
    "SELECT COUNT(*) FROM pengajuan_izin"
);

$nama = htmlspecialchars($_SESSION["nama"] ?? "Admin");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin</title>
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
                <h1>Dashboard Admin</h1>
                <div class="muted">Ringkasan sistem presensi siswa.</div>
            </div>
            <div class="profile">👤 <?= $nama ?> · Admin</div>
        </header>

        <section class="welcome">
            <h2>Selamat datang, <?= $nama ?>! 👋</h2>
            <p>
                Kelola dan pantau data presensi serta pengajuan izin
                siswa melalui dashboard ini.
            </p>
        </section>

        <section class="stats">
            <div class="stat-card">
                <div class="stat-icon">🎓</div>
                <div class="stat-label">Total Siswa</div>
                <div class="stat-value"><?= $totalSiswa ?></div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">🏫</div>
                <div class="stat-label">Total Kelas</div>
                <div class="stat-value"><?= $totalKelas ?></div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">📋</div>
                <div class="stat-label">Presensi Hari Ini</div>
                <div class="stat-value"><?= $totalPresensi ?></div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">📝</div>
                <div class="stat-label">Total Pengajuan Izin</div>
                <div class="stat-value"><?= $totalIzin ?></div>
            </div>
        </section>

        <section class="panel">
            <h3>Informasi Sistem</h3>
            <p class="muted">
                Gunakan sistem ini untuk memantau jumlah akun siswa,
                kelas, catatan presensi, dan pengajuan izin atau sakit.
                Angka pada kartu akan mengikuti data di database.
            </p>
        </section>
    </main>
</div>
</body>
</html>