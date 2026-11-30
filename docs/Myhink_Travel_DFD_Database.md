# DFD dan Rancangan Database Myhink Travel
Dokumen ini mengikuti tema project **Myhink Travel**: pengelolaan paket wisata/rental, akun pengguna, pemesanan, dan pembayaran. SQL lengkap tersedia di [`../database/myhink_travel.sql`](../database/myhink_travel.sql).

> **Integrasi project:** autentikasi dan CRUD paket pada halaman admin menggunakan PDO dan tabel MySQL. Jalankan SQL terlebih dahulu dan sesuaikan kredensial pada `config/database.php`. Modul booking/pembayaran pada project masih berupa simulasi dan belum disimpan ke tabel `bookings`/`payments`.

## 1. DFD Level 1
Level 1 memecah sistem utama menjadi proses besar. Entitas luar: **Pengunjung/Pelanggan** dan **Admin**.

```mermaid
flowchart LR
    P[Pelanggan / Pengunjung]
    A[Admin]
    P1((1.0 Autentikasi Pengguna))
    P2((2.0 Kelola Kategori & Paket))
    P3((3.0 Proses Pemesanan))
    P4((4.0 Proses Pembayaran))
    P5((5.0 Laporan & Dashboard))
    D1[(D1 Data Pengguna)]
    D2[(D2 Data Kategori)]
    D3[(D3 Data Paket)]
    D4[(D4 Data Pemesanan)]
    D5[(D5 Data Pembayaran)]

    P -->|Data registrasi / login| P1
    P1 -->|Hasil login, nama pengguna, session| P
    P1 <-->|Simpan / verifikasi akun| D1
    A -->|Tambah / ubah paket dan kategori| P2
    P2 -->|Daftar paket / hasil pengelolaan| A
    P2 <-->|Data kategori| D2
    P2 <-->|Data paket| D3
    P -->|Pilih paket, jumlah, tanggal perjalanan| P3
    P3 -->|Rincian, diskon, total, status pemesanan| P
    P3 -->|Baca harga paket| D3
    P3 <-->|Simpan header dan detail pemesanan| D4
    P3 -->|Konteks pengguna| D1
    P -->|Konfirmasi / data pembayaran| P4
    P4 -->|Status pembayaran| P
    P4 <-->|Simpan transaksi pembayaran| D5
    P4 -->|Perbarui status booking| D4
    A -->|Permintaan ringkasan| P5
    P5 -->|Ringkasan booking, pendapatan, status| A
    P5 -->|Baca data| D1
    P5 -->|Baca data| D3
    P5 -->|Baca data| D4
    P5 -->|Baca data| D5
```

### Keterangan proses level 1
| Proses | Input utama | Output utama | Data store |
|---|---|---|---|
| 1.0 Autentikasi Pengguna | Nama, email, password | Hasil registrasi/login, data sesi | D1 Pengguna |
| 2.0 Kelola Kategori & Paket | Data kategori/paket dari admin | Daftar dan hasil perubahan paket | D2 Kategori, D3 Paket |
| 3.0 Proses Pemesanan | Paket, jumlah, tanggal, pengguna | Rincian subtotal, diskon, total, status | D1, D3, D4 Pemesanan |
| 4.0 Proses Pembayaran | Booking dan metode pembayaran | Status dan bukti pembayaran | D4, D5 Pembayaran |
| 5.0 Laporan & Dashboard | Permintaan ringkasan admin | Daftar transaksi dan ringkasan pendapatan | D1, D3, D4, D5 |

## 2. DFD Level 2 — Proses 3.0 Proses Pemesanan
DFD level 2 merinci proses pemesanan yang mencakup validasi, perhitungan diskon 10% bila subtotal lebih dari Rp100.000, penyimpanan, dan hasil untuk pelanggan.

```mermaid
flowchart LR
    P[Pelanggan]
    A[Admin]
    P31((3.1 Terima Data Pemesanan))
    P32((3.2 Validasi Data))
    P33((3.3 Ambil Data Paket & Harga))
    P34((3.4 Hitung Subtotal, Diskon, Total))
    P35((3.5 Simpan Booking & Detail))
    P36((3.6 Tampilkan Konfirmasi / Riwayat))
    D1[(D1 Data Pengguna)]
    D3[(D3 Data Paket)]
    D4[(D4 Data Pemesanan)]

    P -->|Paket, jumlah, tanggal, catatan| P31
    P31 -->|Data pemesanan| P32
    D1 -->|Validasi identitas pengguna| P32
    P32 -->|Data tidak valid / pesan kesalahan| P
    P32 -->|Data valid| P33
    D3 -->|Nama paket dan harga aktif| P33
    P33 -->|Harga + jumlah| P34
    P34 -->|Subtotal, diskon, total bayar| P35
    P35 -->|Booking dan detail tersimpan| D4
    P35 -->|Kode booking, rincian biaya, status| P36
    D4 -->|Data booking tersimpan| P36
    P36 -->|Konfirmasi / riwayat pemesanan| P
    A -->|Permintaan daftar dan status booking| P36
    P36 -->|Daftar pemesanan untuk dikelola| A
```

**Aturan validasi dan perhitungan:** seluruh field wajib tersedia; jumlah dan harga harus numerik serta lebih besar dari 0. `subtotal = jumlah × harga satuan`. Jika `subtotal > 100000`, maka `diskon = subtotal × 10%`; selain itu diskon 0. `total bayar = subtotal − diskon`.

## 3. Relasi Tabel (ERD)

```mermaid
erDiagram
    USERS ||--o{ BOOKINGS : membuat
    CATEGORIES ||--o{ PACKAGES : memiliki
    BOOKINGS ||--|{ BOOKING_DETAILS : memuat
    PACKAGES ||--o{ BOOKING_DETAILS : dipesan
    BOOKINGS ||--o{ PAYMENTS : dibayar_dengan
    USERS {
        bigint id PK
        varchar name
        varchar email UK
        varchar password_hash
        enum role
        timestamp created_at
    }
    CATEGORIES {
        bigint id PK
        varchar name UK
        text description
        boolean is_active
    }
    PACKAGES {
        bigint id PK
        bigint category_id FK
        varchar name
        text description
        decimal price
        varchar image_path
        boolean is_active
    }
    BOOKINGS {
        bigint id PK
        varchar booking_code UK
        bigint user_id FK
        timestamp booking_date
        date travel_date
        enum status
        decimal subtotal
        decimal discount_amount
        decimal total_amount
    }
    BOOKING_DETAILS {
        bigint id PK
        bigint booking_id FK
        bigint package_id FK
        varchar package_name_snapshot
        decimal unit_price
        int quantity
        decimal line_subtotal
    }
    PAYMENTS {
        bigint id PK
        bigint booking_id FK
        varchar payment_method
        decimal amount
        enum status
        varchar reference_number UK
        datetime paid_at
    }
```

### Makna relasi
- `users (1) — (N) bookings`: seorang pengguna dapat membuat banyak pemesanan.
- `categories (1) — (N) packages`: satu kategori dapat memiliki banyak paket.
- `bookings (1) — (N) booking_details`: satu pemesanan dapat memuat satu atau beberapa item paket.
- `packages (1) — (N) booking_details`: satu paket dapat dipesan berkali-kali.
- `bookings (1) — (N) payments`: satu booking dapat memiliki beberapa catatan/percobaan pembayaran.
- `package_name_snapshot` dan `unit_price` menyimpan salinan nama dan harga pada waktu transaksi, supaya riwayat tidak berubah saat data paket diperbarui.

## 4. Langkah Membuat Database dan Tabel
### Cara A — phpMyAdmin (disarankan untuk XAMPP atau Laragon)

1. Jalankan **Apache** dan **MySQL** di XAMPP Control Panel.
2. Buka `http://localhost/phpmyadmin`.
3. Buka tab **SQL**, lalu salin dan jalankan perintah pembuatan database berikut (nama database: `db_myhink_travel`):

   ```sql
   CREATE DATABASE IF NOT EXISTS db_myhink_travel
       CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   USE db_myhink_travel;
   ```

4. Klik database `db_myhink_travel` pada panel kiri.
5. Buka tab **Import** → **Choose File / Pilih File**, lalu pilih `database/myhink_travel.sql` dari folder project.
6. Pastikan format yang dipilih adalah **SQL**, lalu klik **Import / Go**. Script membuat enam tabel: `users`, `categories`, `packages`, `bookings`, `booking_details`, dan `payments`, beserta foreign key serta data awal kategori/paket.
7. Periksa hasil di panel kiri atau tab **Structure**. Semua tabel menggunakan InnoDB agar foreign key aktif.
8. Untuk mencoba ulang, script menggunakan `IF NOT EXISTS` dan data paket awal tidak diduplikasi. Jika ingin menghapus database dan membuat ulang, lakukan hanya bila data di dalamnya memang boleh dihapus.
9. Pastikan file `config/database.php` menggunakan host, nama database, username, dan password MySQL yang benar. Untuk XAMPP bawaan, nilai default file sudah memakai database `db_myhink_travel`, user `root`, dan password kosong.
10. Buka `register.php` untuk membuat akun. Akun baru mendapat role pengguna biasa secara default.
11. Untuk memberi akses admin, ubah role akun yang ditunjuk melalui phpMyAdmin pada tabel `users` menjadi `admin`. Jangan sediakan pilihan role admin pada formulir registrasi publik.
12. Login tersedia di `login.php`. Pengguna biasa diarahkan ke beranda; admin dapat membuka dashboard.
13. Setelah login sebagai admin, pilih menu **Kategori & Paket** untuk melihat data. Gunakan **Tambah Paket**, **Edit**, dan **Hapus** untuk mencoba CRUD. Paket yang sudah direferensikan transaksi tidak dapat dihapus.
14. Jika database sudah pernah dibuat dengan schema lain, jalankan script pada database kosong yang baru atau sesuaikan migrasi kolom terlebih dahulu. `CREATE TABLE IF NOT EXISTS` tidak mengubah otomatis tabel yang sudah ada.

> Alternatifnya, buka tab **SQL**, kemudian jalankan seluruh isi file `database/myhink_travel.sql` satu kali. File tersebut sudah berisi `CREATE DATABASE`, `USE`, seluruh `CREATE TABLE`, serta contoh data kategori/paket.

### Cara B — MySQL Command Line
Dari terminal yang memiliki MySQL CLI, jalankan:

```text
mysql -u root -p < database/myhink_travel.sql
```

Masukkan password MySQL saat diminta (XAMPP biasanya user `root` dan password kosong secara default, tetapi ikuti konfigurasi lokal Anda).

## 5. Urutan dan fungsi tabel
1. **`users`** — akun pelanggan/admin; email unik. Password harus disimpan dengan `password_hash()` PHP, bukan teks biasa.
2. **`categories`** — kategori seperti Open Trip, Private Trip, Rental Armada.
3. **`packages`** — paket, deskripsi, harga, foto, status aktif; `category_id` mengacu ke `categories.id`.
4. **`bookings`** — informasi utama transaksi, pemilik, tanggal, status, subtotal, diskon, dan jumlah akhir.
5. **`booking_details`** — paket, kuantitas, harga satuan saat transaksi, subtotal per item; menghubungkan booking dengan paket.
6. **`payments`** — satu atau lebih catatan pembayaran per booking, termasuk metode, jumlah, status, dan nomor referensi.

Session login dibuat setelah kredensial diverifikasi terhadap tabel `users`; password tersimpan sebagai hash. CRUD paket tersedia pada `categories/categories.php`, `categories/categories-entry.php`, dan `categories/categories-proses.php`. CRUD kategori tambahan (berbeda dari paket) tersedia pada `categories/categories-manage.php` dan `categories/categories-manage-proses.php`. Dashboard memiliki widget total paket, kategori, dan pengguna. Laporan paket dapat dicetak melalui `reports/packages-pdf.php` menggunakan Dompdf yang dipasang melalui Composer. Booking dan pembayaran tetap menjadi rancangan tabel sampai modul pemesanan dihubungkan ke database.
