<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
requireAdmin('../login.php');

$autoload = __DIR__ . '/../vendor/autoload.php';
if (!is_file($autoload)) {
    http_response_code(503);
    exit('Library PDF belum terpasang. Jalankan composer install dari folder project.');
}
require_once $autoload;

$columns = $pdo->query('SHOW COLUMNS FROM packages')->fetchAll(PDO::FETCH_COLUMN);
$nameColumn = in_array('name', $columns, true) ? 'name' : 'title';
$destinationColumn = in_array('destination', $columns, true) ? 'p.destination' : "''";
$statusColumn = in_array('status', $columns, true) ? 'p.status' : (in_array('is_active', $columns, true) ? "CASE WHEN p.is_active = 1 THEN 'active' ELSE 'inactive' END" : "'active'");
$sql = "SELECT p.id, p.{$nameColumn} AS package_name, {$destinationColumn} AS destination, p.price, p.description, {$statusColumn} AS package_status, c.name AS category_name FROM packages p JOIN categories c ON c.id = p.category_id ORDER BY c.name, p.{$nameColumn}";
$packages = $pdo->query($sql)->fetchAll();

$escape = static function ($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};

$html = '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><style>
body{font-family:DejaVu Sans,sans-serif;color:#1e293b;font-size:10px}h1{color:#0369a1;margin-bottom:4px}.meta{color:#64748b;margin-bottom:16px}table{width:100%;border-collapse:collapse}th{background:#0284c7;color:#fff}th,td{border:1px solid #cbd5e1;padding:7px;text-align:left;vertical-align:top}.price{text-align:right;white-space:nowrap}.status{text-transform:capitalize}
</style></head><body><h1>Laporan Paket Wisata - Myhink Travel</h1><div class="meta">Dicetak: ' . $escape(date('d-m-Y H:i')) . ' | Total data: ' . count($packages) . ' paket</div><table><thead><tr><th>No</th><th>Nama Paket</th><th>Kategori</th><th>Destinasi</th><th>Harga</th><th>Status</th><th>Deskripsi</th></tr></thead><tbody>';
foreach ($packages as $index => $package) {
    $html .= '<tr><td>' . ($index + 1) . '</td><td>' . $escape($package['package_name']) . '</td><td>' . $escape($package['category_name']) . '</td><td>' . $escape($package['destination']) . '</td><td class="price">Rp ' . number_format((float)$package['price'], 0, ',', '.') . '</td><td class="status">' . $escape($package['package_status']) . '</td><td>' . $escape($package['description']) . '</td></tr>';
}
if (!$packages) {
    $html .= '<tr><td colspan="7">Belum ada data paket.</td></tr>';
}
$html .= '</tbody></table></body></html>';

$options = new \Dompdf\Options();
$options->set('isRemoteEnabled', false);
$options->set('defaultFont', 'DejaVu Sans');
$dompdf = new \Dompdf\Dompdf($options);
$dompdf->loadHtml($html, 'UTF-8');
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream('laporan-paket-wisata-' . date('Ymd-His') . '.pdf', ['Attachment' => true]);
exit;
