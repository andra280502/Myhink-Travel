<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
requireAdmin('../login.php');

$currentUser = $_SESSION['user'];
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$flash = $_SESSION['package_flash'] ?? '';
unset($_SESSION['package_flash']);

$packageColumns = $pdo->query('SHOW COLUMNS FROM packages')->fetchAll(PDO::FETCH_COLUMN);
$packageNameColumn = in_array('name', $packageColumns, true) ? 'name' : 'title';
$packageDestinationColumn = in_array('destination', $packageColumns, true) ? 'p.destination' : "''";
$query = $pdo->query(
    "SELECT p.id, p.{$packageNameColumn} AS name, {$packageDestinationColumn} AS destination, p.price, p.description, p.image_path, c.name AS category_name
     FROM packages p JOIN categories c ON c.id = p.category_id
     ORDER BY p.id DESC"
);
$paketWisata = $query->fetchAll();

if (isset($_GET['status']) && $_GET['status'] === 'saved' && $flash === '') {
    $flash = 'Perubahan data paket berhasil disimpan.';
} elseif (isset($_GET['status']) && $_GET['status'] === 'deleted' && $flash === '') {
    $flash = 'Paket berhasil dihapus.';
} elseif (isset($_GET['error'])) {
    $flash = 'Tidak dapat menghapus paket yang sudah tercatat dalam pemesanan.';
} 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Paket Wisata - Myhink Travel</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .table-custom {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 14px;
        }
        .table-custom th, .table-custom td {
            padding: 12px 14px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }
        .table-custom th {
            background: #f8fafc;
            color: #475569;
            font-weight: 600;
        }
        .table-custom tr:hover {
            background-color: #f1f5f9;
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
                <li><a href="categories.php" class="active">Kategori &amp; Paket</a></li>
                <li><a href="categories-manage.php">Kelola Kategori</a></li>
                <li><a href="categories-entry.php">Tambah Paket (Entry)</a></li>
                <li><a href="categories-manage.php">Kelola Kategori</a></li>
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
                    <h2>Daftar Kategori &amp; Paket Wisata</h2>
                    <p style="color: #64748b; font-size: 14px; margin-top: 4px;">Kelola daftar paket perjalanan dan rental armada Myhink Travel.</p>
                </div>
                <div style="display: flex; gap: 15px; align-items: center;">
                    <span style="font-weight: 600; color: #0f172a;"><?php echo htmlspecialchars($currentUser); ?></span>
                    <div style="width: 40px; height: 40px; background: #0ea5e9; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
                        <?php echo strtoupper(substr($currentUser, 0, 1)); ?>
                    </div>
                </div>
            </div>

            <div style="background: white; padding: 24px; border-radius: 16px; border: 1px solid #f1f5f9; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                    <h3 style="color: #0f172a;">Paket Wisata</h3>
                    <div style="display:flex; gap:10px; flex-wrap:wrap;">
                        <a href="categories-entry.php" class="btn-primary" style="padding: 8px 16px; font-size: 13px;">+ Tambah Paket Baru</a>
                        <a href="http://localhost:8000/packages" class="btn-primary" style="padding: 8px 16px; font-size: 13px; background:#7c3aed;">Kelola via Laravel</a>
                        <a href="../reports/packages-pdf.php" class="btn-primary" style="padding: 8px 16px; font-size: 13px; background:#166534;">Cetak PDF</a>
                    </div>
                </div>
                <?php if ($flash !== ''): ?>
                    <p style="padding: 12px; background: #dcfce7; color: #166534; border-radius: 8px;"><?php echo htmlspecialchars($flash); ?></p>
                <?php endif; ?>

                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Paket / Kategori</th>
                            <th>Harga Satuan</th>
                            <th>Deskripsi</th>
                            <th>Foto</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($paketWisata as $p): ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><strong><?php echo htmlspecialchars($p['name']); ?></strong><br><small><?php echo htmlspecialchars($p['category_name']); ?><?php if ($p['destination'] !== ''): ?> · <?php echo htmlspecialchars($p['destination']); ?><?php endif; ?></small></td>
                            <td>Rp <?php echo number_format((float)$p['price'], 0, ',', '.'); ?></td>
                            <td style="max-width: 320px; color: #64748b;"><?php echo htmlspecialchars($p['description']); ?></td>
                            <td><code><?php echo htmlspecialchars($p['image_path'] ?? '-'); ?></code></td>
                            <td style="white-space: nowrap;">
                                <a class="btn-primary" style="padding: 6px 10px;" href="categories-entry.php?id=<?php echo (int)$p['id']; ?>">Edit</a>
                                <form action="categories-proses.php" method="post" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus paket ini?');">
                                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                                    <input type="hidden" name="id" value="<?php echo (int)$p['id']; ?>">
                                    <button type="submit" name="hapus" class="btn-primary" style="padding: 6px 10px; background:#dc2626;">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (!$paketWisata): ?><tr><td colspan="6">Belum ada paket wisata.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
