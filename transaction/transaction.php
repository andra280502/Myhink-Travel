<?php
session_start();

// Baca identitas dari session hasil login yang sudah tervalidasi.
$isLoggedIn = isset($_SESSION['user_id']);
$currentUser = $_SESSION['user'] ?? '';

// FUNCTION: Menghitung total harga beserta diskon 10% jika total di atas Rp 100.000 (Tugas Praktikum Poin 3)
function hitungTotalHarga($jumlah, $harga): array {
    $subtotal = $jumlah * $harga;
    $persenDiskon = 0;
    $diskon = 0;

    // Ketentuan modul: diskon 10% jika subtotal di atas Rp 100.000
    if ($subtotal > 100000) {
        $persenDiskon = 10;
        $diskon = 0.10 * $subtotal;
    }

    $totalBayar = $subtotal - $diskon;

    return [
        'subtotal'     => $subtotal,
        'persenDiskon' => $persenDiskon,
        'diskon'       => $diskon,
        'totalBayar'   => $totalBayar
    ];
}

$pesanError = '';
$hasilPerhitungan = null;
$namaPemesan = $currentUser;
$produk = '';
$jumlah = '';
$harga = '';

// Proses form saat tombol "Hitung Total" ditekan
if (isset($_POST['btn_proses'])) {
    $namaPemesan = trim($_POST['nama_pemesan'] ?? '');
    $produk = trim($_POST['produk'] ?? '');
    $jumlahRaw = trim($_POST['jumlah'] ?? '');
    $hargaRaw = trim($_POST['harga'] ?? '');

    // 1. VALIDASI IF-ELSE: Semua field wajib diisi
    if ($namaPemesan === '' || $produk === '' || $jumlahRaw === '' || $hargaRaw === '') {
        $pesanError = 'Semua field wajib diisi! Silakan lengkapi nama pemesan, nama paket, jumlah, dan harga satuan.';
    } elseif (!is_numeric($jumlahRaw) || !is_numeric($hargaRaw)) {
        $pesanError = 'Jumlah tiket/pax dan harga satuan harus berupa angka yang valid!';
    } else {
        $jumlah = (float)$jumlahRaw;
        $harga = (float)$hargaRaw;

        // 2. VALIDASI IF-ELSE: Jumlah dan harga tidak boleh bernilai negatif atau nol
        if ($jumlah <= 0 || $harga <= 0) {
            $pesanError = 'Jumlah dan harga satuan tidak boleh bernilai negatif atau nol (harus lebih besar dari 0)!';
        } else {
            // Lolos validasi: Panggil function untuk kalkulasi total bayar & diskon
            $hasilPerhitungan = hitungTotalHarga($jumlah, $harga);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan Paket Wisata - Myhink Travel</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .page-container {
            max-width: 800px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .form-card {
            background: #ffffff;
            padding: 32px;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04);
        }
        .form-title {
            color: #0f172a;
            font-size: 24px;
            margin-bottom: 8px;
        }
        .form-desc {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 24px;
        }
        .form-group {
            margin-bottom: 18px;
            display: flex;
            flex-direction: column;
        }
        .form-group label {
            font-size: 14px;
            font-weight: 600;
            color: #0f172a;
            margin-bottom: 6px;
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
        .btn-group {
            display: flex;
            gap: 12px;
            margin-top: 24px;
        }
        .btn-reset {
            background-color: #94a3b8;
            color: #ffffff;
            padding: 10px 24px;
            border-radius: 8px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: 0.3s;
        }
        .btn-reset:hover {
            background-color: #64748b;
        }
        .alert-error {
            background-color: #fee2e2;
            color: #991b1b;
            padding: 14px;
            border-radius: 8px;
            border: 1px solid #f87171;
            font-size: 14px;
            margin-bottom: 20px;
        }
        /* Tabel Hasil Perhitungan */
        .table-result-box {
            margin-top: 32px;
            padding-top: 24px;
            border-top: 2px dashed #e2e8f0;
        }
        .table-result {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
            background: #ffffff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            margin-top: 14px;
        }
        .table-result th,
        .table-result td {
            padding: 12px 16px;
            border: 1px solid #e2e8f0;
            text-align: left;
        }
        .table-result th {
            background-color: #0ea5e9;
            color: #ffffff;
            font-weight: 600;
        }
        .table-result tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .table-result .text-right {
            text-align: right;
        }
        .table-result .row-total {
            background-color: #e0f2fe !important;
            font-weight: bold;
            font-size: 16px;
            color: #0369a1;
        }
        .badge-discount {
            background: #dcfce7;
            color: #166534;
            padding: 2px 8px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }
        .badge-no-discount {
            background: #f1f5f9;
            color: #64748b;
            padding: 2px 8px;
            border-radius: 6px;
            font-size: 12px;
            display: inline-block;
        }
    </style>
</head>
<body>
    <nav>
        <a href="../index.php" class="logo">Myhink Travel</a>
        <ul>
            <li><a href="../index.php">Beranda</a></li>
            <li><a href="../categories/categories-entry.php">Tambah Paket</a></li>
            <li><a href="transaction.php" style="color: #0ea5e9; font-weight: 600;">Pemesanan</a></li>
            <?php if ($isLoggedIn): ?>
                <li><a href="../dashboard.php" class="btn-primary">Dashboard</a></li>
                <li><a href="../logout.php" style="color: #ef4444; font-weight: 500;">Logout</a></li>
            <?php else: ?>
                <li><a href="../login.php" class="btn-primary">Masuk</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <div class="page-container">
        <div class="form-card">
            <h1 class="form-title">Form Pemesanan Paket Wisata</h1>
            <p class="form-desc">Pesan paket perjalanan atau sewa armada dengan sistem kalkulasi otomatis &amp; diskon 10% untuk transaksi di atas Rp 100.000.</p>

            <?php if (!empty($pesanError)): ?>
                <div class="alert-error">
                    <strong>Peringatan Validasi:</strong><br>
                    <?php echo htmlspecialchars($pesanError); ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="form-group">
                    <label for="nama_pemesan">Nama Pemesan / Traveler</label>
                    <input type="text" name="nama_pemesan" id="nama_pemesan" class="form-control" value="<?php echo htmlspecialchars($namaPemesan); ?>" placeholder="Masukkan nama pemesan" required>
                </div>

                <div class="form-group">
                    <label for="produk">Paket Wisata / Layanan Travel</label>
                    <input type="text" name="produk" id="produk" class="form-control" value="<?php echo htmlspecialchars($produk); ?>" placeholder="Contoh: Open Trip Bromo Sunrise atau Rental HiAce" required>
                </div>

                <div class="form-group">
                    <label for="jumlah">Jumlah Tiket / Pax / Hari</label>
                    <input type="number" name="jumlah" id="jumlah" class="form-control" step="any" value="<?php echo htmlspecialchars($jumlah); ?>" placeholder="Contoh: 2" required>
                </div>

                <div class="form-group">
                    <label for="harga">Harga Satuan (Rp)</label>
                    <input type="number" name="harga" id="harga" class="form-control" step="any" value="<?php echo htmlspecialchars($harga); ?>" placeholder="Contoh: 75000" required>
                </div>

                <div class="btn-group">
                    <button type="submit" name="btn_proses" class="btn-primary">Hitung Total Pesanan</button>
                    <a href="transaction.php" class="btn-reset">Hapus / Reset</a>
                </div>
            </form>

            <?php if ($hasilPerhitungan !== null): ?>
                <div class="table-result-box">
                    <h3 style="color: #0f172a; margin-bottom: 6px;">Rincian Perhitungan Pemesanan</h3>
                    <p style="color: #64748b; font-size: 13px;">Berikut adalah tabel rincian transaksi hasil eksekusi function PHP:</p>

                    <table class="table-result">
                        <thead>
                            <tr>
                                <th>Keterangan</th>
                                <th class="text-right">Rincian Data</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Nama Pemesan</td>
                                <td class="text-right"><strong><?php echo htmlspecialchars($namaPemesan); ?></strong></td>
                            </tr>
                            <tr>
                                <td>Nama Produk / Paket</td>
                                <td class="text-right"><strong><?php echo htmlspecialchars($produk); ?></strong></td>
                            </tr>
                            <tr>
                                <td>Jumlah Tiket / Pax</td>
                                <td class="text-right"><?php echo number_format($jumlah, 0, ',', '.'); ?> pax</td>
                            </tr>
                            <tr>
                                <td>Harga Satuan</td>
                                <td class="text-right">Rp <?php echo number_format($harga, 0, ',', '.'); ?></td>
                            </tr>
                            <tr>
                                <td>Subtotal Pembelian</td>
                                <td class="text-right">Rp <?php echo number_format($hasilPerhitungan['subtotal'], 0, ',', '.'); ?></td>
                            </tr>
                            <tr>
                                <td>
                                    Diskon Promosi (10% jika &gt; Rp 100.000)<br>
                                    <?php if ($hasilPerhitungan['persenDiskon'] > 0): ?>
                                        <span class="badge-discount">Diskon 10% Diterapkan</span>
                                    <?php else: ?>
                                        <span class="badge-no-discount">Tidak Ada Diskon (&le; Rp 100.000)</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-right" style="color: <?php echo $hasilPerhitungan['diskon'] > 0 ? '#16a34a' : '#64748b'; ?>;">
                                    <?php if ($hasilPerhitungan['diskon'] > 0): ?>
                                        - Rp <?php echo number_format($hasilPerhitungan['diskon'], 0, ',', '.'); ?>
                                    <?php else: ?>
                                        Rp 0
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr class="row-total">
                                <td>TOTAL PEMBAYARAN</td>
                                <td class="text-right">Rp <?php echo number_format($hasilPerhitungan['totalBayar'], 0, ',', '.'); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
