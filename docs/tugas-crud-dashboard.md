# Tugas CRUD Lanjutan — Myhink Travel
## 1. CRUD data berbeda dari tugas sebelumnya
CRUD sebelumnya mengelola **Paket Wisata**. Pada tugas ini ditambahkan CRUD terpisah untuk data **Kategori Wisata** (`categories`):

- **Create:** form tambah kategori di `categories/categories-manage.php`.
- **Read:** daftar kategori dan jumlah paket terkait di halaman yang sama.
- **Update:** tombol Edit mengisi kembali form, lalu menyimpan perubahan kategori.
- **Delete:** tombol Hapus; penghapusan ditolak bila kategori masih memiliki paket.
- Operasi dibatasi ke admin, menggunakan prepared statements, validasi slug, dan token CSRF.

## 2. Widget hitung data pada dashboard admin
`dashboard.php` mengambil jumlah langsung dari database dan menampilkan widget:

- Total paket wisata (`packages`)
- Total kategori (`categories`)
- Total pengguna (`users`)

Angka diperbarui berdasarkan isi tabel saat halaman dashboard dibuka.

## 3. Cetak PDF laporan paket
Tautan **Cetak Laporan PDF** tersedia di dashboard dan **Cetak PDF** di halaman daftar paket. Endpoint `reports/packages-pdf.php` membuat laporan seluruh paket dengan kategori, destinasi, harga, status, dan deskripsi. PDF dibuat memakai Dompdf.

## 4. Composer dan dependensi
Composer terdeteksi di komputer kerja (lihat `composer-install-proof.md`). Project memerlukan Dompdf, yang didefinisikan pada `composer.json`.

Di PowerShell, dari direktori project jalankan:

```powershell
composer install --no-interaction --prefer-dist
composer --version
composer show dompdf/dompdf
```

Folder `vendor/` dan `vendor/autoload.php` dihasilkan Composer. Composer dan dependensi PDF harus ada agar ekspor PDF aktif. Jika belum terpasang di komputer lain, unduh installer Windows dari https://getcomposer.org/download/ lalu ikuti panduan instalasi Composer.

## 5. Cara uji fitur
1. Pastikan MySQL aktif dan database dari `database/myhink_travel.sql` sudah dibuat.
2. Sesuaikan kredensial MySQL di `config/database.php`.
3. Login menggunakan akun yang rolenya `admin`.
4. Dashboard harus menampilkan jumlah paket, kategori, dan pengguna.
5. Buka **Kelola Kategori**, buat satu kategori uji, edit namanya/deskripsinya, lalu hapus setelah tidak memiliki paket.
6. Buka **Kategori & Paket**, klik **Cetak PDF**. Pastikan browser mengunduh laporan PDF.
7. Untuk bukti Composer tugas, buka PowerShell terminal, jalankan `composer --version` dan `composer show dompdf/dompdf`, lalu ambil screenshot hasil kedua perintah.

**Bukti Composer:** `docs/composer-install-proof.md` menyimpan output versi teks dari proses kerja. Jika dosen meminta bukti screenshot, lampirkan screenshot terminal sendiri; dokumen ini tidak mengklaim sebagai screenshot.
