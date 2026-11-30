<?php
session_start();

// Hapus seluruh data sesi dan cookie session.
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
}
session_destroy();

// Bersihkan cookie user lama dari versi project sebelumnya.
if (isset($_COOKIE['user'])) {
    setcookie('user', '', time() - 3600, '/');
}

// Redirect ke halaman login dengan parameter pemberitahuan
header("Location: login.php?pesan=logout");
exit;
