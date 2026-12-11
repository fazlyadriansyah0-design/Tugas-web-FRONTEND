CREATE DATABASE IF NOT EXISTS db_tugas
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE db_tugas;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Opsional: akun percobaan lama dengan password teks biasa.
-- Saat login berhasil, api_login.php otomatis mengubah password ini menjadi hash.
INSERT IGNORE INTO users (username, password)
VALUES ('admin', '12345');
