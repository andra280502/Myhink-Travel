<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
requireAdmin('../login.php');

$namaUser = $_SESSION['user'];
$packageColumns = $pdo->query('SHOW COLUMNS FROM packages')->fetchAll(PDO::FETCH_COLUMN);
$categoryColumns = $pdo->query('SHOW COLUMNS FROM categories')->fetchAll(PDO::FETCH_COLUMN);
$packageNameColumn = in_array('name', $packageColumns, true) ? 'name' : 'title';
$editId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$paketEdit = ['id' => '', 'category_id' => '', 'name' => '', 'destination' => '', 'price' => '', 'description' => '', 'image_path' => ''];
if ($editId) {
    $editColumns = ["p.id", 'c.id AS category_id', "p.{$packageNameColumn} AS name", 'p.price', 'p.description', 'p.image_path', 'c.name AS category_name'];
    if (in_array('destination', $packageColumns, true)) {
        $editColumns[] = 'p.destination';
    } else {
        $editColumns[] = "'' AS destination";
    }
    if (in_array('slug', $categoryColumns, true)) {
        $editColumns[] = 'c.slug AS category_slug';
        $editColumns[] = 'c.slug AS category_key';
    } else {
        $editColumns[] = 'c.name AS category_key';
    }
    $cari = $pdo->prepare('SELECT ' . implode(', ', $editColumns) . ' FROM packages p JOIN categories c ON c.id = p.category_id WHERE p.id = :id');
    $cari->execute(['id' => $editId]);
    $paketEdit = $cari->fetch();
    if (!$paketEdit) {
        header('Location: categories.php');
        exit;
    }
}
$categorySelect = ['id', 'name'];
if (in_array('slug', $categoryColumns, true)) {
    $categorySelect[] = 'slug';
}
$categories = $pdo->query('SELECT ' . implode(', ', $categorySelect) . ' FROM categories' . (in_array('is_active', $categoryColumns, true) ? ' WHERE is_active = 1' : '') . ' ORDER BY name')->fetchAll();
foreach ($categories as &$category) {
    $category['slug'] = $category['slug'] ?? '';
    $category['key'] = $category['slug'] !== '' ? $category['slug'] : $category['name'];
}
unset($category);
if ($editId && empty($paketEdit['category_id'])) {
    foreach ($categories as $category) {
        if (($paketEdit['category_key'] ?? '') === $category['key']) {
            $paketEdit['category_id'] = (int)$category['id'];
            break;
        }
    }
}
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entri Paket Wisata / Kategori - Myhink Travel</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .form-card {
            background: #ffffff;
            padding: 32px;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
            max-width: 650px;
        }
        .form-group {
            margin-bottom: 20px;
            display: flex;
            flex-direction: column;
        }
        .form-group label {
            font-size: 14px;
            font-weight: 600;
            color: #0f172a;
            margin-bottom: 8px;
        }
        .form-control {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            transition: 0.2s border-color;
            background: #ffffff;
        }
        .form-control:focus {
            border-color: #0ea5e9;
            box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.15);
        }
        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }
        .btn-group {
            display: flex;
            gap: 12px;
            margin-top: 24px;
        }
        .btn-secondary {
            background-color: #e2e8f0;
            color: #475569;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            display: inline-block;
            border: none;
            cursor: pointer;
        }
        .btn-secondary:hover {
            background-color: #cbd5e1;
        }
    </style>
</head>
<body>
    <div class="dashboard-layout">
        <!-- Sidebar Navigation -->
        <aside class="sidebar">
            <a href="../dashboard.php" class="logo">Myhink Admin</a>
            <ul class="sidebar-menu">
                <li><a href="../dashboard.php">Dashboard Utama</a></li>
                <li><a href="categories.php">Kategori &amp; Paket</a></li>
                <li><a href="categories-entry.php" class="active">Tambah Paket (Entry)</a></li>
                <li><a href="../transaction/transaction.php">Pemesanan</a></li>
                <li><a href="../index.php">Lihat Website</a></li>
                <li style="margin-top: 50px;">
                    <a href="../logout.php" style="color: #ef4444; font-weight: 600;">&larr; Keluar (Logout)</a>
                </li>
            </ul>
        </aside>

        <!-- Main Content Area -->
        <main class="main-content">
            <div class="dashboard-header">
                <div>
                    <h2><?php echo $editId ? 'Edit Paket Wisata' : 'Tambah Paket Wisata'; ?></h2>
                    <p style="color: #64748b; font-size: 14px; margin-top: 4px;">Kelola nama paket, kategori, harga, deskripsi, dan foto.</p>
                </div>
                <div style="display: flex; gap: 15px; align-items: center;">
                    <span style="font-weight: 600; color: #0f172a;"><?php echo htmlspecialchars($namaUser); ?></span>
                    <div style="width: 40px; height: 40px; background: #0ea5e9; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
                        <?php echo strtoupper(substr($namaUser, 0, 1)); ?>
                    </div>
                </div>
            </div>

            <div class="form-card">
                <form action="categories-proses.php" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                    <input type="hidden" name="id" value="<?php echo (int)$paketEdit['id']; ?>">
                    <div class="form-group">
                        <label for="category_id">Kategori</label>
                        <select name="category_id" id="category_id" class="form-control" required>
                            <option value="">Pilih kategori</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo (int)$category['id']; ?>" <?php echo (int)$paketEdit['category_id'] === (int)$category['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($category['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="name">Nama Paket Wisata</label>
                        <input type="text" name="name" id="name" class="form-control" maxlength="150" value="<?php echo htmlspecialchars($paketEdit['name']); ?>" placeholder="Contoh: Open Trip Bromo Sunrise" required>
                    </div>
                    <div class="form-group">
                        <label for="destination">Destinasi</label>
                        <input type="text" name="destination" id="destination" class="form-control" maxlength="150" value="<?php echo htmlspecialchars($paketEdit['destination']); ?>" placeholder="Contoh: Gunung Bromo" required>
                    </div>
                    <div class="form-group">
                        <label for="price">Harga Paket (Rp)</label>
                        <input type="number" name="price" id="price" class="form-control" min="1" step="1" value="<?php echo htmlspecialchars((string)$paketEdit['price']); ?>" placeholder="Contoh: 750000" required>
                    </div>
                    <div class="form-group">
                        <label for="description">Deskripsi Paket Wisata</label>
                        <textarea name="description" id="description" class="form-control" required><?php echo htmlspecialchars($paketEdit['description']); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="photo">Foto Brosur / Destinasi (JPG, PNG, WEBP)</label>
                        <input type="file" name="photo" id="photo" class="form-control" accept="image/jpeg,image/png,image/webp" <?php echo $editId ? '' : 'required'; ?>>
                        <?php if (!empty($paketEdit['image_path'])): ?><small>Foto saat ini: <?php echo htmlspecialchars($paketEdit['image_path']); ?>. Kosongkan bila tidak diganti.</small><?php endif; ?>
                    </div>
                    <div class="btn-group">
                        <button type="submit" name="simpan" class="btn-primary"><?php echo $editId ? 'Simpan Perubahan' : 'Tambah Paket'; ?></button>
                        <a href="categories.php" class="btn-secondary">Batal / Kembali</a>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
