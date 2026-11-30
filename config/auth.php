<?php
function requireAdmin(string $loginPath): void
{
    if (empty($_SESSION['user_id'])) {
        header('Location: ' . $loginPath . '?pesan=belum_login');
        exit;
    }

    if (!in_array($_SESSION['role'] ?? '', ['admin', 'administrator'], true)) {
        http_response_code(403);
        exit('Akses ditolak. Fitur pengelolaan hanya untuk admin.');
    }
}
