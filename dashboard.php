<?php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth.php';
requireAdmin('login.php');

$namaPengguna = $_SESSION['user'];
$emailPengguna = $_SESSION['email'] ?? '';
$waktuLogin = $_SESSION['login_time'] ?? date('d-m-Y H:i:s');

$totalPaket = (int)$pdo->query('SELECT COUNT(*) FROM packages')->fetchColumn();
$totalKategori = (int)$pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn();
$totalPengguna = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();

// Data simulasi transaksi menggunakan Array Multidimensi PHP (Materi Pertemuan V)
$daftarTransaksi = [
    [
        'kode'      => 'TRX-MYH01',
        'paket'     => 'Eksplorasi Labuan Bajo 3D2N',
        'kategori'  => 'Open Trip',
        'tgl'       => '01-11-2026',
        'total'     => 4250000,
        'status'    => 'Lunas'
    ],
    [
        'kode'      => 'TRX-MYH02',
        'paket'     => 'Bromo Golden Sunrise Tour',
        'kategori'  => 'Private Trip',
        'tgl'       => '02-11-2026',
        'total'     => 1750000,
        'status'    => 'Lunas'
    ],
    [
        'kode'      => 'TRX-MYH03',
        'paket'     => 'Sewa Toyota HiAce Premio (3 Hari)',
        'kategori'  => 'Rental Armada',
        'tgl'       => '03-11-2026',
        'total'     => 3600000,
        'status'    => 'Proses'
    ],
    [
        'kode'      => 'TRX-MYH04',
        'paket'     => 'Wisata Budaya & Candi Yogyakarta',
        'kategori'  => 'City Tour',
        'tgl'       => '03-11-2026',
        'total'     => 850000,
        'status'    => 'Lunas'
    ]
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Myhink Travel</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .user-greeting {
            background: linear-gradient(135deg, #e0f2fe, #bae6fd);
            border-left: 5px solid #0ea5e9;
            padding: 16px 20px;
            border-radius: 12px;
            margin-bottom: 30px;
            color: #0369a1;
        }
        .user-greeting strong {
            color: #0c4a6e;
        }
        .user-badge {
            background-color: #0ea5e9;
            color: white;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 12px;
            margin-left: 8px;
            font-weight: 500;
        }
        .table-custom {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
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
        .status-badge {
            padding: 4px 10px;
            border-radius: 9999px;
            font-size: 12px;
            font-weight: 600;
        }
        .status-lunas {
            background-color: #dcfce7;
            color: #166534;
        }
        .status-proses {
            background-color: #fef9c3;
            color: #854d0e;
        }
        .btn-action {
            display: inline-block;
            padding: 6px 12px;
            background-color: #0ea5e9;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 500;
        }
        .btn-action:hover {
            background-color: #0284c7;
        }
    </style>
</head>
<body>
    <div class="dashboard-layout">
        <!-- Sidebar Navigation -->
        <aside class="sidebar">
            <a href="dashboard.php" class="logo">Myhink Admin</a>
            <ul class="sidebar-menu">
                <li><a href="dashboard.php" class="active">Dashboard Utama</a></li>
                <li><a href="categories/categories.php">Kategori &amp; Paket</a></li>
                <li><a href="categories/categories-entry.php">Tambah Paket (Entry)</a></li>
                <li><a href="categories/categories-manage.php">Kelola Kategori</a></li>
                <li><a href="reports/packages-pdf.php">Cetak Laporan Paket PDF</a></li>
                <li><a href="transaction/transaction.php">Pemesanan</a></li>
                <li><a href="index.php">Lihat Website</a></li>
                <li style="margin-top: 50px;">
                    <a href="logout.php" style="color: #ef4444; font-weight: 600;" onclick="return confirm('Apakah Anda yakin ingin logout? Session akan dihapus.');">
                        &larr; Keluar (Logout)
                    </a>
                </li>
            </ul>
        </aside>

        <!-- Main Content Area -->
        <main class="main-content">
            <div class="dashboard-header">
                <div>
                    <h2>Overview Sistem</h2>
                    <p style="color: #64748b; font-size: 14px; margin-top: 4px;">Selamat datang kembali di panel administrasi reservasi.</p>
                </div>
                <div style="display: flex; gap: 15px; align-items: center;">
                    <div style="text-align: right;">
                        <!-- Menampilkan nama pengguna yang login dari SESSION -->
                        <div style="font-weight: 600; color: #0f172a;">
                            <?php echo htmlspecialchars($namaPengguna); ?>
                            <span class="user-badge">Session Aktif</span>
                        </div>
                        <small style="color: #64748b; font-size: 12px;"><?php echo htmlspecialchars($emailPengguna); ?></small>
                    </div>
                    <div style="width: 44px; height: 44px; background: #0ea5e9; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 18px;">
                        <?php echo strtoupper(substr($namaPengguna, 0, 1)); ?>
                    </div>
                </div>
            </div>

            <!-- Banner Sambutan Session -->
            <div class="user-greeting">
                <strong>Halo, <?php echo htmlspecialchars($namaPengguna); ?>!</strong><br>
                Sesi login Anda berhasil disimpan di server melalui <strong>PHP Session</strong> (Waktu login: <?php echo $waktuLogin; ?>).
                Jika Anda ingin keluar dan membersihkan sesi ini, silakan klik menu <strong><a href="logout.php" style="color: #0369a1; text-decoration: underline;">Logout</a></strong> di sidebar.
            </div>

            <!-- Widget jumlah data dari tabel database -->
            <div class="stat-cards">
                <div class="stat-card">
                    <h4>Total Paket Wisata</h4>
                    <h2><?php echo number_format($totalPaket); ?> Paket</h2>
                </div>
                <div class="stat-card">
                    <h4>Total Kategori</h4>
                    <h2><?php echo number_format($totalKategori); ?> Kategori</h2>
                </div>
                <div class="stat-card">
                    <h4>Total Pengguna</h4>
                    <h2><?php echo number_format($totalPengguna); ?> Pengguna</h2>
                </div>
            </div>

            <!-- Tabel Transaksi Terkini yang di-render secara dinamis dengan Foreach PHP -->
            <div style="background: white; padding: 24px; border-radius: 16px; border: 1px solid #f1f5f9; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                    <div>
                        <h3 style="color: #0f172a;">Daftar Transaksi Terkini</h3>
                        <p style="color: #64748b; font-size: 13px;">Data dirender menggunakan perulangan <code>foreach</code> PHP.</p>
                    </div>
                    <div style="display:flex; gap:10px; flex-wrap:wrap;">
                        <a href="categories/categories-entry.php" class="btn-action">+ Tambah Paket Baru</a>
                        <a href="categories/categories-manage.php" class="btn-action">Kelola Kategori</a>
                        <a href="reports/packages-pdf.php" class="btn-action">Cetak Laporan PDF</a>
                    </div>
                </div>

                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Transaksi</th>
                            <th>Nama Paket / Layanan</th>
                            <th>Kategori</th>
                            <th>Tanggal</th>
                            <th>Total Biaya</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        foreach ($daftarTransaksi as $item): 
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><strong><?php echo htmlspecialchars($item['kode']); ?></strong></td>
                            <td><?php echo htmlspecialchars($item['paket']); ?></td>
                            <td><?php echo htmlspecialchars($item['kategori']); ?></td>
                            <td><?php echo htmlspecialchars($item['tgl']); ?></td>
                            <td>Rp <?php echo number_format($item['total'], 0, ',', '.'); ?></td>
                            <td>
                                <?php if ($item['status'] === 'Lunas'): ?>
                                    <span class="status-badge status-lunas">Lunas</span>
                                <?php else: ?>
                                    <span class="status-badge status-proses">Diproses</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
