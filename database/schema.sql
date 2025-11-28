-- =====================================================
-- Sistem Informasi Pengelolaan Data Jemaat HKBP
-- Database Schema
-- =====================================================

SET FOREIGN_KEY_CHECKS = 0;

-- -----------------------------------------------------
-- Table: users (Admin & Petugas)
-- -----------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `nama` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('admin', 'petugas') DEFAULT 'petugas',
    `foto` VARCHAR(255) NULL,
    `is_active` TINYINT(1) DEFAULT 1,
    `last_login` DATETIME NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_email` (`email`),
    INDEX `idx_role` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Table: sektor (Wilayah/Sektor Jemaat)
-- -----------------------------------------------------
DROP TABLE IF EXISTS `sektor`;
CREATE TABLE `sektor` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `nama_sektor` VARCHAR(100) NOT NULL,
    `keterangan` TEXT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Table: keluarga (Data Kepala Keluarga)
-- -----------------------------------------------------
DROP TABLE IF EXISTS `keluarga`;
CREATE TABLE `keluarga` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `no_kk` VARCHAR(50) NULL,
    `nama_kepala_keluarga` VARCHAR(100) NOT NULL,
    `alamat` TEXT NOT NULL,
    `no_telepon` VARCHAR(20) NULL,
    `sektor_id` INT UNSIGNED NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`sektor_id`) REFERENCES `sektor`(`id`) ON DELETE SET NULL,
    INDEX `idx_sektor` (`sektor_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Table: jemaat (Data Anggota Jemaat)
-- -----------------------------------------------------
DROP TABLE IF EXISTS `jemaat`;
CREATE TABLE `jemaat` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `nik` VARCHAR(20) NULL,
    `nama_lengkap` VARCHAR(100) NOT NULL,
    `jenis_kelamin` ENUM('L', 'P') NOT NULL,
    `tempat_lahir` VARCHAR(100) NULL,
    `tanggal_lahir` DATE NULL,
    `golongan_darah` ENUM('A', 'B', 'AB', 'O', '-') DEFAULT '-',
    `status_pernikahan` ENUM('Belum Menikah', 'Menikah', 'Janda', 'Duda') DEFAULT 'Belum Menikah',
    `pekerjaan` VARCHAR(100) NULL,
    `pendidikan` VARCHAR(50) NULL,
    `no_telepon` VARCHAR(20) NULL,
    `email` VARCHAR(100) NULL,
    `alamat` TEXT NULL,
    `foto` VARCHAR(255) NULL,
    `keluarga_id` INT UNSIGNED NULL,
    `hubungan_keluarga` ENUM('Kepala Keluarga', 'Istri', 'Anak', 'Orang Tua', 'Lainnya') DEFAULT 'Lainnya',
    `status_baptis` TINYINT(1) DEFAULT 0,
    `tanggal_baptis` DATE NULL,
    `status_sidi` TINYINT(1) DEFAULT 0,
    `tanggal_sidi` DATE NULL,
    `status_menikah_gereja` TINYINT(1) DEFAULT 0,
    `tanggal_menikah_gereja` DATE NULL,
    `status_jemaat` ENUM('Aktif', 'Tidak Aktif', 'Pindah', 'Meninggal') DEFAULT 'Aktif',
    `tanggal_bergabung` DATE NULL,
    `keterangan` TEXT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`keluarga_id`) REFERENCES `keluarga`(`id`) ON DELETE SET NULL,
    INDEX `idx_keluarga` (`keluarga_id`),
    INDEX `idx_status` (`status_jemaat`),
    INDEX `idx_nama` (`nama_lengkap`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Table: kategori_kegiatan
-- -----------------------------------------------------
DROP TABLE IF EXISTS `kategori_kegiatan`;
CREATE TABLE `kategori_kegiatan` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `nama_kategori` VARCHAR(100) NOT NULL,
    `warna` VARCHAR(7) DEFAULT '#3B82F6',
    `icon` VARCHAR(50) DEFAULT 'calendar',
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Table: kegiatan (Jadwal Kegiatan Gereja)
-- -----------------------------------------------------
DROP TABLE IF EXISTS `kegiatan`;
CREATE TABLE `kegiatan` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `nama_kegiatan` VARCHAR(200) NOT NULL,
    `kategori_id` INT UNSIGNED NULL,
    `deskripsi` TEXT NULL,
    `tanggal` DATE NOT NULL,
    `waktu_mulai` TIME NOT NULL,
    `waktu_selesai` TIME NULL,
    `lokasi` VARCHAR(200) NULL,
    `penanggung_jawab` VARCHAR(100) NULL,
    `status` ENUM('Akan Datang', 'Berlangsung', 'Selesai', 'Batal') DEFAULT 'Akan Datang',
    `jumlah_peserta` INT DEFAULT 0,
    `catatan` TEXT NULL,
    `created_by` INT UNSIGNED NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`kategori_id`) REFERENCES `kategori_kegiatan`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL,
    INDEX `idx_tanggal` (`tanggal`),
    INDEX `idx_status` (`status`),
    INDEX `idx_kategori` (`kategori_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Table: sakramen (Catatan Sakramen)
-- -----------------------------------------------------
DROP TABLE IF EXISTS `sakramen`;
CREATE TABLE `sakramen` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `jemaat_id` INT UNSIGNED NOT NULL,
    `jenis_sakramen` ENUM('Baptis', 'Sidi', 'Nikah') NOT NULL,
    `tanggal` DATE NOT NULL,
    `tempat` VARCHAR(200) NULL,
    `pendeta` VARCHAR(100) NULL,
    `saksi_1` VARCHAR(100) NULL,
    `saksi_2` VARCHAR(100) NULL,
    `no_surat` VARCHAR(50) NULL,
    `pasangan_id` INT UNSIGNED NULL COMMENT 'Untuk sakramen nikah',
    `status` ENUM('Pending', 'Selesai', 'Batal') DEFAULT 'Pending',
    `keterangan` TEXT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`jemaat_id`) REFERENCES `jemaat`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`pasangan_id`) REFERENCES `jemaat`(`id`) ON DELETE SET NULL,
    INDEX `idx_jemaat` (`jemaat_id`),
    INDEX `idx_jenis` (`jenis_sakramen`),
    INDEX `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Table: kehadiran (Absensi Kegiatan)
-- -----------------------------------------------------
DROP TABLE IF EXISTS `kehadiran`;
CREATE TABLE `kehadiran` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `kegiatan_id` INT UNSIGNED NOT NULL,
    `jemaat_id` INT UNSIGNED NOT NULL,
    `waktu_hadir` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `keterangan` VARCHAR(200) NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`kegiatan_id`) REFERENCES `kegiatan`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`jemaat_id`) REFERENCES `jemaat`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `unique_hadir` (`kegiatan_id`, `jemaat_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Table: pengaturan (Settings)
-- -----------------------------------------------------
DROP TABLE IF EXISTS `pengaturan`;
CREATE TABLE `pengaturan` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `key` VARCHAR(100) NOT NULL UNIQUE,
    `value` TEXT NULL,
    `type` ENUM('text', 'number', 'boolean', 'json') DEFAULT 'text',
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- =====================================================
-- Insert Default Data
-- =====================================================

-- Default Admin User (password: admin123)
INSERT INTO `users` (`nama`, `email`, `password`, `role`) VALUES
('Admin User', 'admin@gereja.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Default Sektor
INSERT INTO `sektor` (`nama_sektor`, `keterangan`) VALUES
('Sektor 1', 'Wilayah Sektor 1'),
('Sektor 2', 'Wilayah Sektor 2'),
('Sektor 3', 'Wilayah Sektor 3'),
('Sektor 4', 'Wilayah Sektor 4'),
('Sektor 5', 'Wilayah Sektor 5');

-- Default Kategori Kegiatan
INSERT INTO `kategori_kegiatan` (`nama_kategori`, `warna`, `icon`) VALUES
('Ibadah Minggu', '#3B82F6', 'church'),
('Ibadah Sektor', '#10B981', 'users'),
('Sekolah Minggu', '#F59E0B', 'book-open'),
('Persekutuan Pemuda', '#8B5CF6', 'star'),
('Persekutuan Wanita', '#EC4899', 'heart'),
('Latihan Koor', '#6366F1', 'music'),
('Rapat Majelis', '#64748B', 'briefcase'),
('Perayaan Khusus', '#EF4444', 'gift');

-- Default Settings
INSERT INTO `pengaturan` (`key`, `value`, `type`) VALUES
('nama_gereja', 'HKBP Kota Pekanbaru', 'text'),
('alamat_gereja', 'Jalan Hangtuah No. 36, Kota Pekanbaru, Riau', 'text'),
('telepon_gereja', '0761-123456', 'text'),
('email_gereja', 'hkbp.pekanbaru@gmail.com', 'text'),
('nama_pendeta', 'Pdt. Nama Pendeta', 'text');

-- =====================================================
-- Sample Data untuk Testing
-- =====================================================

-- Sample Keluarga
INSERT INTO `keluarga` (`no_kk`, `nama_kepala_keluarga`, `alamat`, `no_telepon`, `sektor_id`) VALUES
('1471010101010001', 'Bapak Santoso', 'Jl. Sudirman No. 10, Pekanbaru', '08123456789', 1),
('1471010101010002', 'Bapak Paulus', 'Jl. Diponegoro No. 25, Pekanbaru', '08234567890', 1),
('1471010101010003', 'Bapak Siahaan', 'Jl. Ahmad Yani No. 15, Pekanbaru', '08345678901', 2),
('1471010101010004', 'Bapak Siregar', 'Jl. Kartini No. 30, Pekanbaru', '08456789012', 2);

-- Sample Jemaat
INSERT INTO `jemaat` (`nik`, `nama_lengkap`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `golongan_darah`, `status_pernikahan`, `pekerjaan`, `keluarga_id`, `hubungan_keluarga`, `status_baptis`, `status_sidi`, `status_jemaat`) VALUES
('3201234567890123', 'Petrus Santoso', 'L', 'Pekanbaru', '1975-03-15', 'A', 'Menikah', 'PNS', 1, 'Kepala Keluarga', 1, 1, 'Aktif'),
('3201234567890124', 'Maria Theresia', 'P', 'Medan', '1978-07-22', 'B', 'Menikah', 'Guru', 1, 'Istri', 1, 1, 'Aktif'),
('3201234567890125', 'Yohanes Paulus', 'L', 'Pekanbaru', '1980-01-10', 'O', 'Menikah', 'Wiraswasta', 2, 'Kepala Keluarga', 1, 1, 'Aktif'),
('3201234567890126', 'Fransiska Angela', 'P', 'Jakarta', '1982-05-18', 'AB', 'Menikah', 'Dokter', 2, 'Istri', 1, 1, 'Aktif'),
('3201234567890127', 'Andreas Siahaan', 'L', 'Balige', '1970-11-05', 'A', 'Menikah', 'Pengusaha', 3, 'Kepala Keluarga', 1, 1, 'Aktif'),
('3201234567890128', 'Ruth Siahaan', 'P', 'Pekanbaru', '1973-09-12', 'B', 'Menikah', 'Ibu Rumah Tangga', 3, 'Istri', 1, 1, 'Aktif'),
('3201234567890129', 'David Siregar', 'L', 'Tarutung', '1968-04-20', 'O', 'Menikah', 'Pensiunan', 4, 'Kepala Keluarga', 1, 1, 'Aktif'),
('3201234567890130', 'Elisabeth Siregar', 'P', 'Sibolga', '1970-12-25', 'A', 'Menikah', 'Ibu Rumah Tangga', 4, 'Istri', 1, 1, 'Aktif');

-- Sample Kegiatan
INSERT INTO `kegiatan` (`nama_kegiatan`, `kategori_id`, `deskripsi`, `tanggal`, `waktu_mulai`, `waktu_selesai`, `lokasi`, `penanggung_jawab`, `status`, `jumlah_peserta`, `created_by`) VALUES
('Ibadah Minggu', 1, 'Ibadah minggu rutin', DATE_ADD(CURDATE(), INTERVAL 3 DAY), '08:00:00', '10:00:00', 'Gereja Utama', 'Pdt. Nama Pendeta', 'Akan Datang', 450, 1),
('Sekolah Minggu', 3, 'Sekolah minggu anak-anak', DATE_ADD(CURDATE(), INTERVAL 3 DAY), '08:00:00', '09:30:00', 'Ruang Anak', 'Ibu Maria', 'Akan Datang', 85, 1),
('Persekutuan Pemuda', 4, 'Ibadah pemuda mingguan', DATE_ADD(CURDATE(), INTERVAL 5 DAY), '18:00:00', '20:00:00', 'Aula Gereja', 'Sdr. Yohanes', 'Akan Datang', 62, 1),
('Latihan Koor', 6, 'Latihan paduan suara', DATE_ADD(CURDATE(), INTERVAL 2 DAY), '19:00:00', '21:00:00', 'Ruang Latihan', 'Bpk. Andreas', 'Akan Datang', 30, 1);
