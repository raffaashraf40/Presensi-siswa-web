
<?php
session_start();
require_once __DIR__ . "/config/koneksi.php";

$error = $_SESSION["error"] ?? "";
unset($_SESSION["error"]);

$daftarKelas = [
    "XI PPLG 1",
    "XI PPLG 2",
    "XI DKV 1",
    "XI DKV 2",
    "XI PH 1",
    "XI PH 2",
    "XI AKL 1",
    "XI AKL 2",
    "XI TO 1",
    "XI TO 2",
    "XI TO 3",
    "XI TO 4"
];

$kelasDatabase = [];
$hasil = $conn->query(
    "SELECT id_kelas, nama_kelas FROM kelas ORDER BY nama_kelas"
);

if ($hasil) {
    while ($baris = $hasil->fetch_assoc()) {
        $kelasDatabase[$baris["nama_kelas"]] = $baris["id_kelas"];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register Siswa | PresensiKu</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            padding: 24px 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
        }

        .container {
            width: 380px;
            max-width: 92%;
            padding: 30px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .1);
        }

        h2 {
            margin: 0 0 8px;
            color: #2563eb;
            text-align: center;
        }

        .subtitle {
            margin: 0 0 24px;
            color: #64748b;
            text-align: center;
            font-size: 14px;
            line-height: 1.5;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-size: 14px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 11px;
            margin-bottom: 17px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: #fff;
            font-size: 14px;
        }

        input:focus, select:focus {
            outline: 2px solid #93c5fd;
            border-color: #2563eb;
        }

        button {
            width: 100%;
            padding: 12px;
            border: 0;
            border-radius: 6px;
            background: #2563eb;
            color: white;
            font-size: 15px;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        .error {
            margin-bottom: 16px;
            padding: 10px;
            border-radius: 6px;
            background: #fee2e2;
            color: #b91c1c;
            font-size: 14px;
        }

        .footer {
            margin-top: 20px;
            text-align: center;
            color: #64748b;
            font-size: 14px;
        }

        a {
            color: #2563eb;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
<div class="container">
    <h2>Register Siswa</h2>
    <p class="subtitle">
        Buat akun untuk menggunakan sistem presensi siswa
    </p>

    <?php if ($error !== ""): ?>
        <div class="error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form action="actions/proses_register.php" method="POST">
        <label for="nama">Nama Lengkap</label>
        <input
            type="text"
            id="nama"
            name="nama"
            maxlength="100"
            placeholder="Masukkan nama lengkap"
            required
        >

        <label for="username">Username</label>
        <input
            type="text"
            id="username"
            name="username"
            maxlength="50"
            placeholder="Buat username"
            required
        >

        <label for="password">Password</label>
        <input
            type="password"
            id="password"
            name="password"
            minlength="8"
            placeholder="Minimal 8 karakter"
            autocomplete="new-password"
            required
        >

        <label for="id_kelas">Kelas</label>
        <select id="id_kelas" name="id_kelas" required>
            <option value="">-- Pilih Kelas --</option>

            <?php foreach ($daftarKelas as $namaKelas): ?>
                <?php if (isset($kelasDatabase[$namaKelas])): ?>
                    <option value="<?= (int) $kelasDatabase[$namaKelas] ?>">
                        <?= htmlspecialchars($namaKelas) ?>
                    </option>
                <?php endif; ?>
            <?php endforeach; ?>
        </select>

        <?php if (count($kelasDatabase) === 0): ?>
            <div class="error">
                Data kelas belum tersedia di database. Pendaftaran
                belum bisa dilakukan sampai data kelas ditambahkan.
            </div>
        <?php endif; ?>

        <button type="submit">Daftar Sekarang</button>
    </form>

    <div class="footer">
        Sudah punya akun?
        <a href="login.php">Login di sini</a>
    </div>
</div>
</body>
</html>
