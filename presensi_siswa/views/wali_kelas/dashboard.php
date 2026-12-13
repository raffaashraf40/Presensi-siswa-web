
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

$sql = "SELECT
            p.id_pengajuan,
            p.jenis_izin,
            p.alasan,
            p.bukti,
            u.nama,
            k.nama_kelas
        FROM pengajuan_izin p
        INNER JOIN users u
            ON p.id_user = u.id_user
        LEFT JOIN kelas k
            ON u.id_kelas = k.id_kelas
        ORDER BY p.id_pengajuan DESC";

$result = $conn->query($sql);

if (!$result) {
    die("Gagal mengambil data pengajuan.");
}

$totalIzin = $result->num_rows;

$nama = htmlspecialchars($_SESSION["nama"] ?? "Wali Kelas");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Pengajuan Izin | PresensiKu</title>

    <link rel="stylesheet" href="../../assets/dashboard.css">

    <style>
        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #2563eb;
            text-decoration: none;
            font-size: 14px;
        }

        .table-container {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 750px;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            font-size: 13px;
            vertical-align: middle;
        }

        th {
            background: #eff6ff;
            color: #1e40af;
        }

        tr:hover td {
            background: #f8fafc;
        }

        .badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            background: #dbeafe;
            color: #1d4ed8;
            font-size: 12px;
        }

        .photo-link {
            color: #2563eb;
            text-decoration: none;
            font-weight: bold;
        }

        .photo-link:hover {
            text-decoration: underline;
        }

        .empty {
            padding: 35px;
            text-align: center;
            color: #64748b;
        }

        .total-box {
            margin-top: 15px;
            padding: 15px;
            border-radius: 8px;
            background: #eff6ff;
            color: #1e40af;
            font-size: 14px;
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

        <a href="dashboard.php" class="nav-link">
            ▦ Dashboard
        </a>

        <a href="pengajuan_izin.php" class="nav-link active">
            📝 Pengajuan Izin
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
                <h1>Pengajuan Izin Siswa</h1>

                <div class="muted">
                    Pantau pengajuan izin dan sakit dari siswa.
                </div>
            </div>

            <div class="profile">
                👤 <?= $nama ?> · Wali Kelas
            </div>

        </header>

        <a href="dashboard.php" class="back-link">
            ← Kembali ke Dashboard
        </a>

        <section class="welcome">

            <h2>Data Pengajuan Izin/Sakit 📝</h2>

            <p>
                Berikut merupakan daftar pengajuan izin dan sakit
                yang telah dikirimkan oleh siswa.
            </p>

        </section>

        <section class="panel">

            <h3>Daftar Pengajuan Siswa</h3>

            <div class="total-box">
                Total Pengajuan:
                <strong><?= $totalIzin ?> data</strong>
            </div>

            <div class="table-container">

                <table>

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Jenis Pengajuan</th>
                            <th>Alasan</th>
                            <th>Foto Bukti</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if ($totalIzin > 0): ?>

                        <?php $no = 1; ?>

                        <?php while ($row = $result->fetch_assoc()): ?>

                            <tr>

                                <td><?= $no++ ?></td>

                                <td>
                                    <?= htmlspecialchars($row["nama"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row["nama_kelas"] ?? "-") ?>
                                </td>

                                <td>
                                    <span class="badge">
                                        <?= htmlspecialchars($row["jenis_izin"]) ?>
                                    </span>
                                </td>

                                <td>
                                    <?= nl2br(htmlspecialchars($row["alasan"])) ?>
                                </td>

                                <td>
                                    <?php if (!empty($row["bukti"])): ?>

                                        <?php
                                        $namaFile = basename($row["bukti"]);
                                        $lokasiFoto = __DIR__
                                            . "/../../uploads/bukti_izin/"
                                            . $namaFile;
                                        ?>

                                        <?php if (is_file($lokasiFoto)): ?>

                                            <a
                                                class="photo-link"
                                                href="../../uploads/bukti_izin/<?= rawurlencode($namaFile) ?>"
                                                target="_blank"
                                                rel="noopener"
                                            >
                                                🖼️ Lihat Foto
                                            </a>

                                        <?php else: ?>

                                            <span class="muted">
                                                Foto tidak ditemukan
                                            </span>

                                        <?php endif; ?>

                                    <?php else: ?>

                                        <span class="muted">-</span>

                                    <?php endif; ?>
                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6" class="empty">
                                Belum ada pengajuan izin atau sakit dari siswa.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

    </main>

</div>

</body>
</html>