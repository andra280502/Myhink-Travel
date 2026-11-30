# CRUD Paket Wisata dengan Laravel

Modul paket wisata versi Laravel berada di folder `laravel/`. CRUD native di folder `categories/` tetap tersedia. Aplikasi Laravel memakai tabel `packages` dan `categories` dari database `db_myhink_travel` yang sama.

## Menjalankan

1. Pastikan MySQL aktif dan database `db_myhink_travel` sudah dibuat menggunakan `database/myhink_travel.sql`.
2. Pastikan kredensial database di `laravel/.env` sesuai konfigurasi MySQL lokal.
3. Dari folder proyek Laravel, jalankan:

   ```powershell
   cd laravel
   php artisan serve --host=localhost --port=8000
   ```

4. Login sebagai admin di aplikasi Myhink Travel seperti biasa, lalu buka **Kelola via Laravel** di halaman daftar paket. URL CRUD langsung: `http://localhost:8000/packages`.

Upload gambar baru disimpan pada `laravel/storage/app/public/packages` dan dilayani melalui symbolic link `laravel/public/storage`. Paket lama yang memiliki foreign key booking tidak dapat dihapus.
