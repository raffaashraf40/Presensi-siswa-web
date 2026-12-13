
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

// Menghitung total pengajuan milik siswa yang sedang login
$stmt = $conn->prepare(
    "SELECT COUNT(*) AS total
     FROM pengajuan_izin
     WHERE id_user = ?"
);
$stmt->bind_param("i", $idUser);
$stmt->execute();
$totalIzin = (int) $stmt->get_result()->fetch_assoc()["total"];

// Menghitung presensi siswa hari ini
$stmt = $conn->prepare(
    "SELECT COUNT(*) AS total
     FROM presensi
     WHERE id_user = ? AND tanggal = CURDATE()"
);
$stmt->bind_param("i", $idUser);
$stmt->execute();
$totalPresensi = (int) $stmt->get_result()->fetch_assoc()["total"];

// Menghitung jumlah kehadiran siswa
$stmt = $conn->prepare(
    "SELECT COUNT(*) AS total
     FROM presensi
     WHERE id_user = ? AND status_kehadiran = 'Hadir'"
);
$stmt->bind_param("i", $idUser);
$stmt->execute();
$totalHadir = (int) $stmt->get_result()->fetch_assoc()["total"];

$nama = htmlspecialchars($_SESSION["nama"] ?? "Siswa");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Siswa | PresensiKu</title>

    <link rel="stylesheet" href="../../assets/dashboard.css">

    <style>
        .stat-card {
            display: block;
            text-decoration: none;
            color: inherit;
            transition: transform .2s, box-shadow .2s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0,0,0,.08);
        }

        .stat-more {
            color: #2563eb;
            font-size: 12px;
            margin-top: 12px;
        }
    </style>
</head>

<body>

<div class="layout">

    <aside class="sidebar">

        <div class="brand">📘 PresensiKu</div>

        <div class="brand-subtitle">
            Sistem Presensi dan Pengajuan Izin/Sakit Siswa
        </div>

        <div class="nav-label">Menu Utama</div>

        <a href="dashboard.php" class="nav-link active">
            ▦ Dashboard
        </a>

        <a href="ajukan_izin.php" class="nav-link">
            📝 Pengajuan Izin/Sakit
        </a>

        <div class="sidebar-bottom">
            <a href="../../logout.php" class="logout">
                ↪ Logout
            </a>
        </div>

    </aside>

    <main class="main">

        <header class="topbar">

            <div>
                <h1>Dashboard Siswa</h1>

                <div class="muted">
                    Pantau informasi presensi dan pengajuan izin kamu.
                </div>
            </div>

            <div class="profile">
                👤 <?= $nama ?> · Siswa
            </div>

        </header>

        <section class="welcome">

            <h2>Selamat datang, <?= $nama ?>! 👋</h2>

            <p>
                Selamat datang di sistem PresensiKu.
                Kamu dapat melihat ringkasan presensi dan
                mengajukan izin atau sakit melalui halaman ini.
            </p>

        </section>

        <section class="stats">

            <div class="stat-card">

                <div class="stat-icon">✅</div>

                <div class="stat-label">
                    Hadir
                </div>

                <div class="stat-value">
                    <?= $totalHadir ?>
                </div>

            </div>

            <div class="stat-card">

                <div class="stat-icon">📋</div>

                <div class="stat-label">
                    Presensi Hari Ini
                </div>

                <div class="stat-value">
                    <?= $totalPresensi ?>
                </div>

            </div>

            <a href="ajukan_izin.php" class="stat-card">

                <div class="stat-icon">📝</div>

                <div class="stat-label">
                    Pengajuan Izin/Sakit
                </div>

                <div class="stat-value">
                    <?= $totalIzin ?>
                </div>

                <div class="stat-more">
                    Klik untuk mengajukan izin →
                </div>

            </a>

        </section>

        <section class="panel">

            <h3>Informasi</h3>

            <p class="muted">
                Jika kamu tidak dapat mengikuti kegiatan belajar
                di sekolah karena izin atau sakit, silakan gunakan
                menu Pengajuan Izin/Sakit dan lampirkan foto surat
                sebagai bukti pengajuan.
            </p>

        </section>

    </main>

</div>

</body>
</html>