<?php
session_start();
require_once __DIR__ . '/config/database.php';

// Jika sudah login, arahkan sesuai peran pengguna.
if (isset($_SESSION['user_id'])) {
    header(($_SESSION['role'] ?? '') === 'admin' ? 'Location: dashboard.php' : 'Location: index.php');
    exit;
}

$error = '';
$pesan = '';

if (isset($_GET['pesan'])) {
    if ($_GET['pesan'] === 'logout') {
        $pesan = 'Anda telah berhasil logout. Session telah dihapus.';
    } elseif ($_GET['pesan'] === 'belum_login') {
        $error = 'Silakan login terlebih dahulu untuk mengakses dashboard!';
    } elseif ($_GET['pesan'] === 'registered') {
        $pesan = 'Pendaftaran berhasil! Silakan login.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn_login'])) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Email dan password wajib diisi!';
    } else {
        $passwordColumn = $userPasswordColumn === 'password_hash' ? 'password_hash' : 'password';
        $cariUser = $pdo->prepare("SELECT id, name, email, {$passwordColumn} AS password_hash, role FROM users WHERE email = :email LIMIT 1");
        $cariUser->execute(['email' => strtolower($username)]);
        $user = $cariUser->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            $error = 'Email atau password salah.';
        } else {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$user['id'];
            $_SESSION['user'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['login_time'] = date('d-m-Y H:i:s');

            if ($user['role'] === 'admin') {
                header('Location: dashboard.php');
            } else {
                header('Location: index.php');
            }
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
    <title>Login - Myhink Travel</title>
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
        .alert-success {
            background-color: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <a href="index.php" class="logo" style="display: block; margin-bottom: 15px;">Myhink Travel</a>
            <h2>Selamat Datang</h2>

            <?php if (!empty($error)): ?>
                <div class="alert-box alert-error">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($pesan)): ?>
                <div class="alert-box alert-success">
                    <?php echo htmlspecialchars($pesan); ?>
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST">
                <input type="email" name="username" class="input-group" placeholder="Email" required value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
                <input type="password" name="password" class="input-group" placeholder="Password" required>
                <button type="submit" name="btn_login" class="btn-primary" style="width: 100%;">Log In</button>
            </form>
            <p>Belum punya akun? <a href="register.php">Daftar sekarang</a></p>
            <p style="margin-top: 10px;"><a href="index.php">&larr; Kembali ke Beranda</a></p>
        </div>
    </div>
</body>
</html>
