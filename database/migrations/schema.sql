-- =================================================================
-- SCHEMA DATABASE CMS GAJAH TUNGGAL PLANT A
-- File: database/migrations/schema.sql
-- =================================================================

CREATE DATABASE IF NOT EXISTS `db_topantai_cms` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `db_topantai_cms`;

-- 1. Tabel Departemen
CREATE TABLE IF NOT EXISTS `departemen` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kode` varchar(20) NOT NULL UNIQUE,
  `nama_departemen` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Tabel Users
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nik` varchar(50) NOT NULL UNIQUE,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL UNIQUE,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Admin','Karyawan','User') NOT NULL DEFAULT 'Karyawan',
  `departemen_id` int(11) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `avatar` varchar(255) DEFAULT 'default-avatar.png',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_users_departemen` (`departemen_id`),
  CONSTRAINT `fk_users_departemen` FOREIGN KEY (`departemen_id`) REFERENCES `departemen` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Tabel Pengumuman
CREATE TABLE IF NOT EXISTS `pengumuman` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `kategori` varchar(100) NOT NULL DEFAULT 'Umum',
  `prioritas` enum('Biasa','Normal','Penting','Mendesak') NOT NULL DEFAULT 'Normal',
  `jangkauan` varchar(100) NOT NULL DEFAULT 'Seluruh Karyawan Plant A',
  `isi` longtext NOT NULL,
  `ringkasan` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `lampiran` varchar(255) DEFAULT NULL,
  `nama_lampiran` varchar(255) DEFAULT NULL,
  `status` enum('Terbit','Draft','Arsip') NOT NULL DEFAULT 'Terbit',
  `tanggal_publikasi` date DEFAULT NULL,
  `penulis_id` int(11) DEFAULT NULL,
  `penulis_nama` varchar(100) DEFAULT 'Admin Plant A',
  `views_count` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_pengumuman_penulis` (`penulis_id`),
  CONSTRAINT `fk_pengumuman_penulis` FOREIGN KEY (`penulis_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

