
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

$error = $_SESSION["error"] ?? "";
$success = $_SESSION["success"] ?? "";

unset($_SESSION["error"], $_SESSION["success"]);

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $jenisIzin = $_POST["jenis_izin"] ?? "";
    $alasan = trim($_POST["alasan"] ?? "");

    if (!in_array($jenisIzin, ["Izin", "Sakit"], true)) {
        $error = "Silakan pilih jenis pengajuan yang benar.";

    } elseif ($alasan === "") {
        $error = "Alasan pengajuan wajib diisi.";

    } elseif (
        !isset($_FILES["bukti"]) ||
        $_FILES["bukti"]["error"] !== UPLOAD_ERR_OK
    ) {
        $error = "Foto surat izin/sakit wajib diunggah.";

    } elseif ($_FILES["bukti"]["size"] > 2 * 1024 * 1024) {
        $error = "Ukuran foto maksimal 2 MB.";

    } else {

        $fileTmp = $_FILES["bukti"]["tmp_name"];

        // Memeriksa tipe file sebenarnya
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($fileTmp);

        $formatDiizinkan = [
            "image/jpeg" => "jpg",
            "image/png"  => "png",
            "image/webp" => "webp"
        ];

        if (!isset($formatDiizinkan[$mime])) {
            $error = "Format foto harus JPG, PNG, atau WEBP.";

        } elseif (getimagesize($fileTmp) === false) {
            $error = "File yang diunggah bukan gambar yang valid.";

        } else {

            $folder = __DIR__ . "/../../uploads/bukti_izin/";

            if (!is_dir($folder)) {
                mkdir($folder, 0755, true);
            }

            $namaFile = bin2hex(random_bytes(16))
                . "." . $formatDiizinkan[$mime];

            $lokasiFile = $folder . $namaFile;

            if (move_uploaded_file($fileTmp, $lokasiFile)) {

                $idUser = (int) $_SESSION["id_user"];

                $stmt = $conn->prepare(
                    "INSERT INTO pengajuan_izin
                    (id_user, jenis_izin, alasan, bukti)
                    VALUES (?, ?, ?, ?)"
                );

                $stmt->bind_param(
                    "isss",
                    $idUser,
                    $jenisIzin,
                    $alasan,
                    $namaFile
                );

                if ($stmt->execute()) {
                    $_SESSION["success"] =
                        "Pengajuan berhasil dikirim dengan foto bukti!";
                    header("Location: ajukan_izin.php");
                    exit;
                } else {
                    unlink($lokasiFile);
                    $error = "Pengajuan gagal disimpan ke database.";
                }

            } else {
                $error = "Foto gagal diunggah. Silakan coba lagi.";
            }
        }
    }
}

$nama = htmlspecialchars($_SESSION["nama"] ?? "Siswa");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ajukan Izin | PresensiKu</title>

    <link rel="stylesheet" href="../../assets/dashboard.css">

    <style>
        .form-panel {
            max-width: 750px;
        }

        .form-group {
            margin-top: 22px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 9px;
        }

        .form-group select,
        .form-group textarea,
        .form-group input[type="file"] {
            width: 100%;
            padding: 13px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-family: Arial, sans-serif;
            font-size: 14px;
            background: white;
        }

        .form-group textarea {
            min-height: 140px;
            resize: vertical;
        }

        .file-info {
            display: block;
            margin-top: 8px;
            color: #64748b;
            font-size: 12px;
        }

        .submit-btn {
            margin-top: 22px;
            padding: 13px 20px;
            border: none;
            border-radius: 8px;
            background: #2563eb;
            color: white;
            font-size: 14px;
            cursor: pointer;
        }

        .submit-btn:hover {
            background: #1d4ed8;
        }

        .message {
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .error {
            background: #fee2e2;
            color: #b91c1c;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #2563eb;
            text-decoration: none;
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

        <a href="ajukan_izin.php" class="nav-link active">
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
                <h1>Pengajuan Izin/Sakit</h1>
                <div class="muted">
                    Isi formulir untuk mengajukan izin atau sakit.
                </div>
            </div>

            <div class="profile">
                👤 <?= $nama ?> · Siswa
            </div>
        </header>

        <a href="dashboard.php" class="back-link">
            ← Kembali ke Dashboard
        </a>

        <section class="welcome">
            <h2>Formulir Pengajuan 📝</h2>
            <p>
                Silakan isi jenis pengajuan, alasan, dan
                lampirkan foto surat izin atau sakit.
            </p>
        </section>

        <section class="panel form-panel">

            <h3>Form Pengajuan Izin/Sakit</h3>

            <p class="muted">
                Pastikan semua informasi dan foto bukti sudah benar.
            </p>

            <?php if ($error !== ""): ?>
                <div class="message error">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <?php if ($success !== ""): ?>
                <div class="message success">
                    <?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">

                <div class="form-group">
                    <label for="jenis_izin">
                        Jenis Pengajuan
                    </label>

                    <select name="jenis_izin" id="jenis_izin" required>
                        <option value="">
                            -- Pilih Jenis Pengajuan --
                        </option>

                        <option value="Izin">Izin</option>
                        <option value="Sakit">Sakit</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="alasan">
                        Alasan Pengajuan
                    </label>

                    <textarea
                        name="alasan"
                        id="alasan"
                        placeholder="Tuliskan alasan izin atau sakit..."
                        required
                    ></textarea>
                </div>

                <div class="form-group">
                    <label for="bukti">
                        Foto Surat Izin/Sakit
                    </label>

                    <input
                        type="file"
                        name="bukti"
                        id="bukti"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                        required
                    >

                    <span class="file-info">
                        Format JPG, JPEG, PNG, atau WEBP.
                        Maksimal ukuran foto 2 MB.
                    </span>
                </div>

                <button type="submit" class="submit-btn">
                    Kirim Pengajuan
                </button>

            </form>

        </section>

    </main>

</div>

</body>
</html>