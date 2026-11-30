<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
requireAdmin('../login.php');

function kembaliDenganPesan(string $pesan): void
{
    $_SESSION['package_flash'] = $pesan;
    header('Location: categories.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: categories.php');
    exit;
}

if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '')) {
    http_response_code(400);
    exit('Token keamanan tidak valid. Silakan kembali dan coba lagi.');
}

if (isset($_POST['hapus'])) {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if (!$id) {
        kembaliDenganPesan('ID paket tidak valid.');
    }
    $tableHasBookingPackage = $pdo->query("SELECT COUNT(*) FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'bookings' AND COLUMN_NAME = 'package_id'")->fetchColumn() > 0;
    $tableHasBookingDetails = $pdo->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'booking_details'")->fetchColumn() > 0;
    try {
        if ($tableHasBookingPackage) {
            $cekBooking = $pdo->prepare('SELECT id FROM bookings WHERE package_id = :id LIMIT 1');
            $cekBooking->execute(['id' => $id]);
            if ($cekBooking->fetch()) {
                kembaliDenganPesan('Paket sudah digunakan oleh pemesanan, tidak dapat dihapus.');
            }
        }
        if ($tableHasBookingDetails) {
            $cekDetail = $pdo->prepare('SELECT id FROM booking_details WHERE package_id = :id LIMIT 1');
            $cekDetail->execute(['id' => $id]);
            if ($cekDetail->fetch()) {
                kembaliDenganPesan('Paket sudah digunakan oleh detail pemesanan, tidak dapat dihapus.');
            }
        }
        $hapus = $pdo->prepare('DELETE FROM packages WHERE id = :id');
        $hapus->execute(['id' => $id]);
        kembaliDenganPesan($hapus->rowCount() ? 'Paket berhasil dihapus.' : 'Paket tidak ditemukan.');
    } catch (PDOException $exception) {
        header('Location: categories.php?error=used');
        exit;
    }
}

if (!isset($_POST['simpan'])) {
    header('Location: categories.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: null;
$categoryId = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);
$name = trim($_POST['name'] ?? '');
$destination = trim($_POST['destination'] ?? $name);
$packageColumns = $pdo->query('SHOW COLUMNS FROM packages')->fetchAll(PDO::FETCH_COLUMN);
$packageNameColumn = in_array('name', $packageColumns, true) ? 'name' : 'title';
$categoryColumns = $pdo->query('SHOW COLUMNS FROM categories')->fetchAll(PDO::FETCH_COLUMN);
$packageHasDestination = in_array('destination', $packageColumns, true);
$packageHasTitle = in_array('title', $packageColumns, true);
$packageHasName = in_array('name', $packageColumns, true);
$packageHasStatus = in_array('status', $packageColumns, true);
$packageHasDuration = in_array('duration_days', $packageColumns, true);
$packageHasQuota = in_array('quota', $packageColumns, true);
$packageHasActive = in_array('is_active', $packageColumns, true);
$categoryActiveCondition = in_array('is_active', $categoryColumns, true) ? ' AND is_active = 1' : '';
$priceRaw = trim($_POST['price'] ?? '');
$description = trim($_POST['description'] ?? '');

if (!$categoryId || $name === '' || strlen($name) > 150 || ($packageHasDestination && $destination === '') || $description === '' || !is_numeric($priceRaw) || (float)$priceRaw <= 0) {
    kembaliDenganPesan('Data tidak valid: isi seluruh field dan pastikan harga lebih dari nol.');
}

$cekKategori = $pdo->prepare('SELECT id FROM categories WHERE id = :id' . $categoryActiveCondition);
$cekKategori->execute(['id' => $categoryId]);
if (!$cekKategori->fetch()) {
    kembaliDenganPesan('Kategori yang dipilih tidak ditemukan.');
}

$imagePath = null;
$uploadPath = null;
if (isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
    if ($_FILES['photo']['error'] !== UPLOAD_ERR_OK || $_FILES['photo']['size'] > 5 * 1024 * 1024) {
        kembaliDenganPesan('Foto gagal diunggah atau melebihi batas 5 MB.');
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($_FILES['photo']['tmp_name']);
    $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($extensions[$mime])) {
        kembaliDenganPesan('Format foto harus JPG, PNG, atau WEBP.');
    }
    $directory = __DIR__ . '/../uploads/packages';
    if (!is_dir($directory) && !mkdir($directory, 0755, true)) {
        kembaliDenganPesan('Folder upload tidak dapat dibuat.');
    }
    $fileName = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
    $uploadPath = $directory . '/' . $fileName;
    $imagePath = 'uploads/packages/' . $fileName;
} elseif ($id) {
    $existing = $pdo->prepare('SELECT image_path FROM packages WHERE id = :id');
    $existing->execute(['id' => $id]);
    $imagePath = $existing->fetchColumn();
    if ($imagePath === false) {
        kembaliDenganPesan('Paket tidak ditemukan.');
    }
}

if ($uploadPath && !move_uploaded_file($_FILES['photo']['tmp_name'], $uploadPath)) {
    kembaliDenganPesan('Foto gagal disimpan ke folder upload.');
}

if (!$packageHasDestination) {
    $destination = '';
}
if ($packageHasTitle && $packageNameColumn === 'title') {
    $name = trim($_POST['name'] ?? '');
}

if ($id) {
    $updates = ['category_id = :category_id', "{$packageNameColumn} = :name", 'price = :price', 'description = :description', 'image_path = :image_path'];
    if ($packageHasTitle && $packageNameColumn !== 'title') {
        $updates[] = 'title = :name';
    }
    if ($packageHasDestination) {
        $updates[] = 'destination = :destination';
    }
    if ($packageHasStatus) {
        $updates[] = "status = 'active'";
    }
    if ($packageHasActive) {
        $updates[] = 'is_active = 1';
    }
    $statement = $pdo->prepare('UPDATE packages SET ' . implode(', ', $updates) . ' WHERE id = :id');
    $updateData = ['category_id' => $categoryId, 'name' => $name, 'price' => $priceRaw, 'description' => $description, 'image_path' => $imagePath, 'id' => $id];
    if ($packageHasDestination) {
        $updateData['destination'] = $destination;
    }
    $statement->execute($updateData);
    kembaliDenganPesan('Data paket berhasil diperbarui.');
}

$insertColumns = ['category_id', $packageNameColumn, 'price', 'description', 'image_path'];
$insertValues = [':category_id', ':name', ':price', ':description', ':image_path'];
$insertData = ['category_id' => $categoryId, 'name' => $name, 'price' => $priceRaw, 'description' => $description, 'image_path' => $imagePath];
if ($packageHasTitle && $packageNameColumn !== 'title') {
    $insertColumns[] = 'title';
    $insertValues[] = ':name';
}
if ($packageHasActive) {
    $insertColumns[] = 'is_active';
    $insertValues[] = '1';
}
if ($packageHasDestination) {
    $insertColumns[] = 'destination';
    $insertValues[] = ':destination';
    $insertData['destination'] = $destination;
}
if ($packageHasStatus) {
    $insertColumns[] = 'status';
    $insertValues[] = "'active'";
}
if ($packageHasDuration) {
    $insertColumns[] = 'duration_days';
    $insertValues[] = '1';
}
if ($packageHasQuota) {
    $insertColumns[] = 'quota';
    $insertValues[] = '10';
}
$statement = $pdo->prepare('INSERT INTO packages (' . implode(', ', $insertColumns) . ') VALUES (' . implode(', ', $insertValues) . ')');
$statement->execute($insertData);
kembaliDenganPesan('Paket baru berhasil ditambahkan.');
?>
            background: #ffffff;
            padding: 30px;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            max-width: 650px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
        }
        .code-display {
            background: #f8fafc;
            border-left: 4px solid #0ea5e9;
            padding: 20px;
            border-radius: 8px;
            font-family: inherit;
            line-height: 1.8;
            margin: 20px 0;
            color: #1e293b;
        }
        .code-display strong {
            color: #0369a1;
        }
        .btn-link {
            display: inline-block;
            margin-right: 10px;
            margin-top: 10px;
            text-decoration: none;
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
                    <h2>Data Paket Wisata Berhasil Diproses</h2>
                    <p style="color: #64748b; font-size: 14px; margin-top: 4px;">Script <code>categories-proses.php</code> mengeksekusi data form POST &amp; FILES.</p>
                </div>
            </div>

            <div class="result-box">
                <h3 style="color: #0f172a; margin-bottom: 10px;">Rincian Data yang Dikirim:</h3>

                <div class="code-display">
                    <?php 
                    if (isset($_POST['simpan'])) {
                        $categories  = htmlspecialchars($_POST['categories'] ?? '');
                        $price       = htmlspecialchars($_POST['price'] ?? '');
                        $description = htmlspecialchars($_POST['description'] ?? '');
                        $image       = htmlspecialchars($_FILES['photo']['name'] ?? 'Tidak ada file diunggah');

                        // Format persis seperti modul Bab V:
                        echo '<strong>Categories :</strong> ' . $categories . '<br>';
                        echo '<strong>Price :</strong> Rp ' . number_format((float)$price, 0, ',', '.') . '<br>';
                        echo '<strong>Description :</strong> ' . $description . '<br>';
                        echo '<strong>File name :</strong> ' . $image;
                    } else {
                        echo '<span style="color: #dc2626;">Tidak ada data yang dikirimkan. Silakan isi form terlebih dahulu.</span>';
                    }
                    ?>
                </div>

                <div style="margin-top: 25px;">
                    <a href="categories-entry.php" class="btn-primary btn-link">+ Entri Data Baru</a>
                    <a href="../dashboard.php" class="btn-primary btn-link" style="background-color: #64748b;">Kembali ke Dashboard</a>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
