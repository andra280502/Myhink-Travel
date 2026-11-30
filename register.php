<?php
session_start();
require_once __DIR__ . '/config/database.php';

$error = '';
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn_register'])) {
    $nama = trim($_POST['nama'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi_password'] ?? '';

    // Validasi menggunakan IF ELSE sebelum menyimpan akun ke database.
    if ($nama === '' || $email === '' || $password === '' || $konfirmasi === '') {
        $error = 'Semua field formulir wajib diisi!';
    } elseif (strlen($nama) > 100) {
        $error = 'Nama maksimal 100 karakter.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format alamat email tidak valid!';
    } elseif (strlen($password) < 4) {
        $error = 'Password minimal terdiri dari 4 karakter!';
    } elseif ($password !== $konfirmasi) {
        $error = 'Konfirmasi password tidak cocok dengan password yang dimasukkan!';
    } else {
        $cekEmail = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
        $cekEmail->execute(['email' => $email]);

        if ($cekEmail->fetch()) {
            $error = 'Email tersebut sudah terdaftar. Silakan login atau gunakan email lain.';
        } else {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            if (in_array('password', $userColumns, true) && in_array('password_hash', $userColumns, true)) {
                $simpanUser = $pdo->prepare('INSERT INTO users (name, email, password, password_hash) VALUES (:name, :email, :password, :password_hash)');
            } elseif ($userPasswordColumn === 'password_hash') {
                $simpanUser = $pdo->prepare('INSERT INTO users (name, email, password_hash) VALUES (:name, :email, :password_hash)');
            } else {
                $simpanUser = $pdo->prepare('INSERT INTO users (name, email, password) VALUES (:name, :email, :password_hash)');
            }
            $simpanData = [
                'name' => $nama,
                'email' => $email,
                'password_hash' => $passwordHash,
            ];
            if (in_array('password', $userColumns, true) && in_array('password_hash', $userColumns, true)) {
                $simpanData['password'] = $passwordHash;
            }
            $simpanUser->execute($simpanData);

            header('Location: login.php?pesan=registered');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Myhink Travel</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .alert-box {
            padding: 12px;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 20px;
            text-align: left;
        }
        .alert-error {
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #f87171;
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <a href="index.php" class="logo" style="display: block; margin-bottom: 15px;">Myhink Travel</a>
            <h2>Buat Akun Baru</h2>

            <?php if (!empty($error)): ?>
                <div class="alert-box alert-error">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form action="register.php" method="POST">
                <input type="text" name="nama" class="input-group" placeholder="Nama Lengkap" required value="<?php echo htmlspecialchars($_POST['nama'] ?? ''); ?>">
                <input type="email" name="email" class="input-group" placeholder="Email Address" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                <input type="password" name="password" class="input-group" placeholder="Password" required>
                <input type="password" name="konfirmasi_password" class="input-group" placeholder="Konfirmasi Password" required>
                <button type="submit" name="btn_register" class="btn-primary" style="width: 100%;">Daftar Sekarang</button>
            </form>
            <p>Sudah punya akun? <a href="login.php">Masuk sekarang</a></p>
            <p style="margin-top: 10px;"><a href="index.php">&larr; Kembali ke Beranda</a></p>
        </div>
    </div>
</body>
</html>
