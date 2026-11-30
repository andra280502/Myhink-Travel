<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
requireAdmin('../login.php');

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$flash = $_SESSION['category_flash'] ?? '';
unset($_SESSION['category_flash']);
$editId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$categoryEdit = ['id' => '', 'name' => '', 'slug' => '', 'description' => ''];
$categoryColumns = $pdo->query('SHOW COLUMNS FROM categories')->fetchAll(PDO::FETCH_COLUMN);
$hasSlug = in_array('slug', $categoryColumns, true);
$hasDescription = in_array('description', $categoryColumns, true);
$selectSlug = $hasSlug ? 'slug' : "'' AS slug";
$selectDescription = $hasDescription ? 'description' : "'' AS description";
$editQuery = $pdo->prepare("SELECT id, name, {$selectSlug}, {$selectDescription} FROM categories WHERE id = :id");

if ($editId) {
    $editQuery->execute(['id' => $editId]);
    $categoryEdit = $editQuery->fetch();
    if (!$categoryEdit) {
        $_SESSION['category_flash'] = 'Kategori tidak ditemukan.';
        header('Location: categories-manage.php');
        exit;
    }
}

$selectActive = in_array('is_active', $categoryColumns, true) ? 'c.is_active' : '1 AS is_active';
$groupActive = in_array('is_active', $categoryColumns, true) ? ', c.is_active' : '';
$categories = $pdo->query(
    "SELECT c.id, c.name, c.slug, c.description, {$selectActive}, COUNT(p.id) AS package_count
     FROM categories c LEFT JOIN packages p ON p.category_id = c.id
     GROUP BY c.id, c.name, c.slug, c.description{$groupActive}
     ORDER BY c.name"
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori - Myhink Travel</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .category-layout { max-width: 1100px; margin: 36px auto; padding: 0 20px; }
        .category-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 24px; margin-bottom: 24px; box-shadow: 0 4px 15px rgba(0,0,0,.04); }
        .category-grid { display: grid; grid-template-columns: repeat(auto-fit,minmax(220px,1fr)); gap: 14px; }
        .category-grid label { display:block; font-weight:600; margin-bottom:6px; }
        .category-grid input,.category-grid textarea { width:100%; box-sizing:border-box; padding:11px; border:1px solid #cbd5e1; border-radius:8px; }
        .category-grid textarea { min-height:44px; }
        .category-table { width:100%; border-collapse:collapse; margin-top:16px; }
        .category-table th,.category-table td { text-align:left; padding:12px; border-bottom:1px solid #e2e8f0; }
        .message { background:#dcfce7; color:#166534; border-radius:8px; padding:12px; margin:12px 0; }
        .action-link { display:inline-block; text-decoration:none; border-radius:6px; padding:7px 10px; background:#0284c7; color:#fff; }
        .danger-button { border:0; border-radius:6px; padding:7px 10px; background:#dc2626; color:#fff; cursor:pointer; }
    </style>
</head>
<body>
    <nav>
        <a href="../dashboard.php" class="logo">Myhink Admin</a>
        <ul>
            <li><a href="../dashboard.php">Dashboard</a></li>
            <li><a href="categories.php">Paket Wisata</a></li>
            <li><a href="categories-manage.php" class="btn-primary">Kelola Kategori</a></li>
            <li><a href="../logout.php">Logout</a></li>
        </ul>
    </nav>
    <main class="category-layout">
        <h1>Kelola Kategori Wisata</h1>
        <p>CRUD kategori ini merupakan data tambahan yang berbeda dari CRUD paket wisata.</p>
        <?php if ($flash !== ''): ?><div class="message"><?php echo htmlspecialchars($flash); ?></div><?php endif; ?>

        <section class="category-card">
            <h2><?php echo $editId ? 'Edit Kategori' : 'Tambah Kategori'; ?></h2>
            <form action="categories-manage-proses.php" method="post">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                <input type="hidden" name="id" value="<?php echo (int)$categoryEdit['id']; ?>">
                <div class="category-grid">
                    <div>
                        <label for="name">Nama Kategori</label>
                        <input id="name" name="name" maxlength="100" required value="<?php echo htmlspecialchars($categoryEdit['name']); ?>" placeholder="Contoh: Wisata Keluarga">
                    </div>
                    <?php if ($hasSlug): ?>
                    <div>
                        <label for="slug">Slug (opsional)</label>
                        <input id="slug" name="slug" maxlength="120" value="<?php echo htmlspecialchars($categoryEdit['slug']); ?>" placeholder="wisata-keluarga">
                    </div>
                    <?php endif; ?>
                    <?php if ($hasDescription): ?>
                    <div>
                        <label for="description">Deskripsi</label>
                        <textarea id="description" name="description" placeholder="Deskripsi singkat kategori"><?php echo htmlspecialchars($categoryEdit['description'] ?? ''); ?></textarea>
                    </div>
                    <?php endif; ?>
                </div>
                <p style="margin-top:16px;">
                    <button class="btn-primary" type="submit" name="simpan"><?php echo $editId ? 'Simpan Perubahan' : 'Tambah Kategori'; ?></button>
                    <?php if ($editId): ?><a class="action-link" href="categories-manage.php" style="background:#64748b;">Batal</a><?php endif; ?>
                </p>
            </form>
        </section>

        <section class="category-card">
            <h2>Daftar Kategori</h2>
            <table class="category-table">
                <thead><tr><th>No</th><th>Nama</th><th>Slug</th><th>Jumlah Paket</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php foreach ($categories as $number => $category): ?>
                    <tr>
                        <td><?php echo $number + 1; ?></td>
                        <td><?php echo htmlspecialchars($category['name']); ?></td>
                        <td><?php echo htmlspecialchars($category['slug']); ?></td>
                        <td><?php echo (int)$category['package_count']; ?></td>
                        <td style="white-space:nowrap;">
                            <a class="action-link" href="categories-manage.php?id=<?php echo (int)$category['id']; ?>">Edit</a>
                            <form action="categories-manage-proses.php" method="post" style="display:inline;" onsubmit="return confirm('Hapus kategori ini? Pastikan belum memiliki paket.');">
                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                                <input type="hidden" name="id" value="<?php echo (int)$category['id']; ?>">
                                <button class="danger-button" type="submit" name="hapus">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$categories): ?><tr><td colspan="5">Belum ada kategori.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>
