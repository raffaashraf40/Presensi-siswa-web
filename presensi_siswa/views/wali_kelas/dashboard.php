
<?php
session_start();

if (!isset($_SESSION["id_user"])) {
    header("Location: ../../login.php");
    exit;
}

if ($_SESSION["role"] !== "wali_kelas") {
    http_response_code(403);
    exit("Akses ditolak.");
}

require_once __DIR__ . "/../../config/koneksi.php";

// Menghitung jumlah data
function jumlahData($conn, $sql) {
    $result = $conn->query($sql);

    if (!$result) {
        return 0;
    }

    return (int) $result->fetch_row()[0];
}

// Statistik dashboard
$totalSiswa = jumlahData(
    $conn,
    "SELECT COUNT(*) FROM users WHERE role = 'siswa'"
);

$totalHadir = jumlahData(
    $conn,
    "SELECT COUNT(*) FROM presensi
     WHERE tanggal = CURDATE()
     AND status_kehadiran = 'Hadir'"
);

$totalPresensi = jumlahData(
    $conn,
    "SELECT COUNT(*) FROM presensi
     WHERE tanggal = CURDATE()"
);

$totalIzin = jumlahData(
    $conn,
    "SELECT COUNT(*) FROM pengajuan_izin"
);

$nama = htmlspecialchars(
    $_SESSION["nama"] ?? "Wali Kelas"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Dashboard Wali Kelas</title>

    <link rel="stylesheet" href="../../assets/dashboard.css">

    <style>
        .stat-card {
            display: block;
            text-decoration: none;
            color: inherit;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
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

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            📘 PresensiKu
        </div>

        <div class="brand-subtitle">
            Sistem Presensi dan Pengajuan Izin/Sakit Siswa
        </div>

        <div class="nav-label">
            Menu Utama
        </div>

        <a href="dashboard.php" class="nav-link active">
            ▦ Dashboard
        </a>

        <a href="pengajuan_izin.php" class="nav-link">
            📝 Pengajuan Izin
        </a>

        <div class="sidebar-bottom">
            <a href="../../logout.php" class="logout">
                ↪ Logout
            </a>
        </div>

    </aside>


    <!-- KONTEN UTAMA -->
    <main class="main">

        <!-- HEADER -->
        <header class="topbar">

            <div>
                <h1>Dashboard Wali Kelas</h1>

                <div class="muted">
                    Pantau ringkasan kehadiran siswa.
                </div>
            </div>

            <div class="profile">
                👤 <?= $nama ?> · Wali Kelas
            </div>

        </header>


        <!-- SAMBUTAN -->
        <section class="welcome">

            <h2>
                Selamat datang, <?= $nama ?>! 👋
            </h2>

            <p>
                Pantau ringkasan kehadiran dan pengajuan izin
                atau sakit siswa melalui halaman ini.
            </p>

        </section>


        <!-- STATISTIK -->
        <section class="stats">

            <!-- TOTAL SISWA -->
            <div class="stat-card">

                <div class="stat-icon">
                    🎓
                </div>

                <div class="stat-label">
                    Total Siswa
                </div>

                <div class="stat-value">
                    <?= $totalSiswa ?>
                </div>

            </div>


            <!-- TOTAL HADIR -->
            <div class="stat-card">

                <div class="stat-icon">
                    ✅
                </div>

                <div class="stat-label">
                    Hadir Hari Ini
                </div>

                <div class="stat-value">
                    <?= $totalHadir ?>
                </div>

            </div>


            <!-- TOTAL PRESENSI -->
            <div class="stat-card">

                <div class="stat-icon">
                    📋
                </div>

                <div class="stat-label">
                    Catatan Presensi Hari Ini
                </div>

                <div class="stat-value">
                    <?= $totalPresensi ?>
                </div>

            </div>


            <!-- TOTAL PENGAJUAN IZIN -->
            <a href="pengajuan_izin.php" class="stat-card">

                <div class="stat-icon">
                    📝
                </div>

                <div class="stat-label">
                    Total Pengajuan Izin
                </div>

                <div class="stat-value">
                    <?= $totalIzin ?>
                </div>

                <div class="stat-more">
                    Klik untuk melihat pengajuan →
                </div>

            </a>

        </section>


        <!-- RINGKASAN -->
        <section class="panel">

            <h3>
                Ringkasan Kehadiran
            </h3>

            <p class="muted">
                Data ini merupakan ringkasan seluruh siswa
                yang tercatat di database. Pengelompokan
                berdasarkan kelas dapat ditambahkan setelah
                data kelas wali kelas diatur.
            </p>

        </section>

    </main>

</div>

</body>
</html>