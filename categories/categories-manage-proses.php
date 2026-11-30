<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
requireAdmin('../login.php');

function categoryRedirect(string $message): void
{
    $_SESSION['category_flash'] = $message;
    header('Location: categories-manage.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: categories-manage.php');
    exit;
}

if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '')) {
    http_response_code(400);
    exit('Token keamanan tidak valid. Muat ulang halaman dan coba kembali.');
}

if (isset($_POST['hapus'])) {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if (!$id) {
        categoryRedirect('ID kategori tidak valid.');
    }
    $check = $pdo->prepare('SELECT COUNT(*) FROM packages WHERE category_id = :id');
    $check->execute(['id' => $id]);
    if ((int)$check->fetchColumn() > 0) {
        categoryRedirect('Kategori tidak bisa dihapus karena masih memiliki paket wisata.');
    }
    $delete = $pdo->prepare('DELETE FROM categories WHERE id = :id');
    $delete->execute(['id' => $id]);
    categoryRedirect($delete->rowCount() ? 'Kategori berhasil dihapus.' : 'Kategori tidak ditemukan.');
}

if (!isset($_POST['simpan'])) {
    header('Location: categories-manage.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: null;
$name = trim($_POST['name'] ?? '');
$slug = strtolower(trim($_POST['slug'] ?? ''));
$description = trim($_POST['description'] ?? '');
if ($slug === '') {
    $slug = trim(preg_replace('/[^a-z0-9]+/i', '-', strtolower($name)), '-');
}

if ($name === '' || strlen($name) > 100 || $slug === '' || strlen($slug) > 120 || !preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slug)) {
    categoryRedirect('Nama kategori wajib diisi dan slug hanya boleh berisi huruf kecil, angka, serta tanda hubung.');
}

try {
    if ($id) {
        $update = $pdo->prepare('UPDATE categories SET name = :name, slug = :slug, description = :description WHERE id = :id');
        $update->execute(['name' => $name, 'slug' => $slug, 'description' => $description, 'id' => $id]);
        categoryRedirect('Kategori berhasil diperbarui.');
    }
    $insert = $pdo->prepare('INSERT INTO categories (name, slug, description) VALUES (:name, :slug, :description)');
    $insert->execute(['name' => $name, 'slug' => $slug, 'description' => $description]);
    categoryRedirect('Kategori berhasil ditambahkan.');
} catch (PDOException $exception) {
    if ($exception->getCode() === '23000') {
        categoryRedirect('Nama kategori atau slug sudah digunakan.');
    }
    throw $exception;
}
