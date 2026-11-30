-- Database Myhink Travel
-- Jalankan melalui phpMyAdmin (tab SQL) atau MySQL CLI.

CREATE DATABASE IF NOT EXISTS db_myhink_travel
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE db_myhink_travel;

-- 1. Pengguna untuk login/register; password disimpan dalam bentuk hash.
CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NULL,
    role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Kategori layanan wisata.
-- Slug membantu instalasi yang memakai schema awal Myhink Travel.
CREATE TABLE IF NOT EXISTS categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    slug VARCHAR(120) NOT NULL UNIQUE,
    description TEXT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 3. Paket wisata/rental yang ditawarkan; tiap paket berada dalam satu kategori.
CREATE TABLE IF NOT EXISTS packages (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id INT UNSIGNED NOT NULL,
    title VARCHAR(150) NOT NULL,
    name VARCHAR(150) NULL,
    destination VARCHAR(150) NOT NULL,
    price DECIMAL(12,2) UNSIGNED NOT NULL,
    duration_days INT UNSIGNED NOT NULL DEFAULT 1,
    quota INT UNSIGNED NOT NULL DEFAULT 10,
    description TEXT NULL,
    image_path VARCHAR(255) NULL,
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_packages_category
        FOREIGN KEY (category_id) REFERENCES categories(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_packages_category (category_id),
    INDEX idx_packages_active (is_active)
) ENGINE=InnoDB;

-- 4. Header transaksi pemesanan milik satu pengguna.
CREATE TABLE IF NOT EXISTS bookings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    booking_code VARCHAR(30) NOT NULL UNIQUE,
    user_id INT UNSIGNED NOT NULL,
    package_id INT UNSIGNED NOT NULL,
    booking_date TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    travel_date DATE NULL,
    departure_date DATE NULL,
    participants INT UNSIGNED NOT NULL DEFAULT 1,
    status ENUM('pending', 'confirmed', 'paid', 'cancelled') NOT NULL DEFAULT 'pending',
    subtotal DECIMAL(12,2) UNSIGNED NOT NULL DEFAULT 0,
    discount_amount DECIMAL(12,2) UNSIGNED NOT NULL DEFAULT 0,
    total_amount DECIMAL(12,2) UNSIGNED NOT NULL DEFAULT 0,
    total_price DECIMAL(12,2) UNSIGNED NOT NULL DEFAULT 0,
    notes TEXT NULL,
    CONSTRAINT fk_bookings_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_bookings_package
        FOREIGN KEY (package_id) REFERENCES packages(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_bookings_user_date (user_id, booking_date),
    INDEX idx_bookings_status (status)
) ENGINE=InnoDB;

-- 5. Detail item pada pemesanan. Nama dan harga disalin sebagai snapshot
--    agar riwayat transaksi tidak berubah saat data paket diperbarui.
CREATE TABLE IF NOT EXISTS booking_details (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    booking_id INT UNSIGNED NOT NULL,
    package_id INT UNSIGNED NOT NULL,
    package_name_snapshot VARCHAR(150) NOT NULL,
    unit_price DECIMAL(12,2) UNSIGNED NOT NULL,
    quantity INT UNSIGNED NOT NULL,
    line_subtotal DECIMAL(12,2) UNSIGNED NOT NULL,
    CONSTRAINT fk_booking_details_booking
        FOREIGN KEY (booking_id) REFERENCES bookings(id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_booking_details_package
        FOREIGN KEY (package_id) REFERENCES packages(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_booking_details_booking (booking_id),
    INDEX idx_booking_details_package (package_id)
) ENGINE=InnoDB;

-- 6. Catatan pembayaran; satu booking dapat memiliki beberapa percobaan pembayaran.
CREATE TABLE IF NOT EXISTS payments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    booking_id INT UNSIGNED NOT NULL,
    payment_method VARCHAR(50) NULL,
    amount DECIMAL(12,2) UNSIGNED NOT NULL,
    status ENUM('pending', 'paid', 'failed', 'refunded') NOT NULL DEFAULT 'pending',
    reference_number VARCHAR(100) NULL UNIQUE,
    paid_at DATETIME NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_payments_booking
        FOREIGN KEY (booking_id) REFERENCES bookings(id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    INDEX idx_payments_booking (booking_id),
    INDEX idx_payments_status (status)
) ENGINE=InnoDB;

-- Data awal kategori dan paket. Aman dijalankan ulang tanpa menggandakan data.
INSERT INTO categories (name, slug, description) VALUES
    ('Open Trip', 'open-trip', 'Paket perjalanan bersama peserta lain.'),
    ('Private Trip', 'private-trip', 'Paket perjalanan privat sesuai kebutuhan.'),
    ('Rental Armada', 'rental-armada', 'Penyewaan kendaraan untuk perjalanan.')
ON DUPLICATE KEY UPDATE name = VALUES(name), description = VALUES(description);

UPDATE categories SET name = slug WHERE name REGEXP '^[a-z0-9]+(-[a-z0-9]+)*$';

INSERT INTO packages (category_id, title, name, destination, description, price, image_path)
SELECT c.id, p.package_title, p.package_title, p.destination, p.description, p.price, p.image_path
FROM categories AS c
JOIN (
    SELECT 'Open Trip' AS category_name,
           'Bromo' AS destination,
           'Open Trip Bromo Sunrise' AS package_title,
           'Kunjungan ke Penanjakan, Kawah Bromo, dan Pasir Berbisik.' AS description,
           750000.00 AS price,
           'bromo.jpg' AS image_path
    UNION ALL
    SELECT 'Private Trip',
           'Nusa Penida',
           'Private Tour Nusa Penida 1 Hari' AS package_title,
           'Kelingking Beach, Broken Beach, Angel Billabong, dan Crystal Bay.',
           1250000.00,
           'penida.jpg'
    UNION ALL
    SELECT 'Open Trip',
           'Labuan Bajo',
           'Eksplorasi Labuan Bajo 3D2N' AS package_title,
           'Wisata Pulau Padar, Komodo Island, Pink Beach, dan Manta Point.',
           4250000.00,
           'labuan-bajo.jpg'
    UNION ALL
    SELECT 'Rental Armada',
           'Indonesia',
           'Rental HiAce Premio Luxury (1 Hari)' AS package_title,
           'Kendaraan kapasitas 12 orang dengan supir dan BBM.',
           1400000.00,
           'hiace.jpg'
) AS p ON p.category_name = c.name
WHERE NOT EXISTS (
    SELECT 1 FROM packages AS existing
    WHERE existing.title = p.package_title
) AND c.name = p.category_name;

UPDATE packages
SET destination = CASE title
    WHEN 'Open Trip Bromo Sunrise' THEN 'Bromo'
    WHEN 'Private Tour Nusa Penida 1 Hari' THEN 'Nusa Penida'
    WHEN 'Eksplorasi Labuan Bajo 3D2N' THEN 'Labuan Bajo'
    WHEN 'Rental HiAce Premio Luxury (1 Hari)' THEN 'Indonesia'
    ELSE destination
END
WHERE title IN ('Open Trip Bromo Sunrise', 'Private Tour Nusa Penida 1 Hari', 'Eksplorasi Labuan Bajo 3D2N', 'Rental HiAce Premio Luxury (1 Hari)');

UPDATE packages
SET destination = CASE title
    WHEN 'Open Trip Bromo Sunrise' THEN 'Bromo'
    WHEN 'Private Tour Nusa Penida 1 Hari' THEN 'Nusa Penida'
    WHEN 'Eksplorasi Labuan Bajo 3D2N' THEN 'Labuan Bajo'
    WHEN 'Rental HiAce Premio Luxury (1 Hari)' THEN 'Indonesia'
    ELSE destination
END
WHERE title IN ('Open Trip Bromo Sunrise', 'Private Tour Nusa Penida 1 Hari', 'Eksplorasi Labuan Bajo 3D2N', 'Rental HiAce Premio Luxury (1 Hari)');

-- Catatan: akun dibuat melalui fitur register. Simpan password menggunakan
-- password_hash() PHP dan validasi dengan password_verify(), jangan simpan plaintext.
