<?php
// Konfigurasi koneksi MySQL untuk Myhink Travel.
$host = 'localhost';
$database = 'db_myhink_travel';
$username = 'root';
$password = '';
$charset = 'utf8mb4';

$dsn = "mysql:host={$host};dbname={$database};charset={$charset}";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);

    $userColumns = $pdo->query('SHOW COLUMNS FROM users')->fetchAll(PDO::FETCH_COLUMN);
    $userPasswordColumn = in_array('password_hash', $userColumns, true) ? 'password_hash' : 'password';
    if (in_array('password_hash', $userColumns, true) && in_array('password', $userColumns, true)) {
        $pdo->exec('UPDATE users SET password_hash = password WHERE password_hash IS NULL');
    }
    $packageColumns = $pdo->query('SHOW COLUMNS FROM packages')->fetchAll(PDO::FETCH_COLUMN);
    $packageNameColumn = in_array('name', $packageColumns, true) ? 'name' : 'title';
    if (in_array('name', $packageColumns, true) && in_array('title', $packageColumns, true)) {
        $pdo->exec('UPDATE packages SET name = title WHERE name IS NULL OR name = \'\'');
    }
} catch (PDOException $exception) {
    http_response_code(500);
    exit('Koneksi database gagal. Pastikan MySQL aktif dan database db_myhink_travel sudah dibuat.');
}
