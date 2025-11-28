-- =====================================================
-- SI JEMAAT HKBP - USER MANAGEMENT SYSTEM
-- =====================================================

-- 1. Tabel yang Sudah Ada
-- users (tabel pengguna dasar sudah ada)

-- 2. Tabel Baru untuk Multi-User System
-- roles (tabel peran pengguna)
-- user_roles (tabel hubungan peran dan role)

-- 3. Tabel Tambahan untuk Enhanced Features
-- user_profiles (tabel profile lengkap pengguna)
-- user_permissions (tabel permission per sistem)
-- user_sessions (tabel sesi login pengguna)
-- activity_log (tabel log aktivitas pengguna)

-- =====================================================

-- Migrasi dan Enhancement Tabel Users
CREATE TABLE IF NOT EXISTS `user_roles_backup` LIKE `user_roles`;

-- Tabel Roles (Enhanced)
CREATE TABLE `roles` (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL UNIQUE,
  display_name VARCHAR(100) NOT NULL,
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Struktur Tabel User Baru (Multi-User)
CREATE TABLE `users_enhanced` (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  full_name VARCHAR(100) NOT NULL,
  phone VARCHAR(20),
  address TEXT,
  photo VARCHAR(255),
  role_id INT NOT NULL DEFAULT 2,
  is_active BOOLEAN DEFAULT TRUE,
  email_verified_at TIMESTAMP NULL,
  last_login TIMESTAMP NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  created_by INT NULL,
  updated_by INT NULL,

  FOREIGN KEY (role_id) REFERENCES roles(id),
  FOREIGN KEY (created_by) REFERENCES users_enhanced(id),
  FOREIGN KEY (updated_by) REFERENCES users_enhanced(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel User Profiles
CREATE TABLE `user_profiles` (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL UNIQUE,
  bio TEXT,
  birth_date DATE,
  join_date DATE,
  church_sector VARCHAR(50),
  marital_status ENUM('single', 'married', 'divorced', 'widowed'),
  education_level VARCHAR(50),
  occupation VARCHAR(100),
  skills TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  FOREIGN KEY (user_id) REFERENCES users_enhanced(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Permissions
CREATE TABLE `permissions` (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL UNIQUE,
  resource VARCHAR(100) NOT NULL,
  action VARCHAR(50) NOT NULL,
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel User Roles (Many-to-Many)
CREATE TABLE `user_roles` (
  user_id INT NOT NULL,
  role_id INT NOT NULL,
  assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  assigned_by INT NOT NULL,

  PRIMARY KEY (user_id, role_id),
  FOREIGN KEY (user_id) REFERENCES users_enhanced(id) ON DELETE CASCADE,
  FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE,
  FOREIGN KEY (assigned_by) REFERENCES users_enhanced(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel User Sessions
CREATE TABLE `user_sessions` (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  session_token VARCHAR(255) NOT NULL UNIQUE,
  ip_address VARCHAR(45),
  user_agent TEXT,
  expires_at TIMESTAMP NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

  FOREIGN KEY (user_id) REFERENCES users_enhanced(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Activity Log
CREATE TABLE `activity_log` (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  action VARCHAR(100) NOT NULL,
  resource VARCHAR(100),
  details TEXT,
  ip_address VARCHAR(45),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

  FOREIGN KEY (user_id) REFERENCES users_enhanced(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================

-- 4. Data Awal untuk Multi-User System

-- Migrasi users ke tabel enhanced
INSERT INTO users_enhanced (username, email, password, full_name, phone, address, photo, role_id, is_active, created_by, updated_by)
SELECT
    'admin',
    'admin@gereja.com',
    '$2y$10$12G7s6pUbkqdLjUpjDyqQ', -- Hash for 'password123'
    'Administrator',
    '+62812345678',
    'Jl. MH. Sin. No. 123, Jakarta Pusat',
    NULL,
    TRUE,
    1,
    1;

-- Default Roles
INSERT INTO roles (name, display_name, description) VALUES
('super_admin', 'Super Admin', 'Akses penuh ke sistem'),
('admin', 'Administrator', 'Akses administratif lengkap'),
('user_manager', 'User Manager', 'Kelola pengguna lain'),
('jemaat_admin', 'Jemaat Admin', 'Kelola data jemaat'),
('kegiatan_admin', 'Kegiatan Admin', 'Kelola kegiatan gereja'),
('laporan_viewer', 'Laporan Viewer', 'Melihat laporan saja'),
('laporan_admin', 'Laporan Admin', 'Kelola dan generate laporan');

-- Default Permissions
INSERT INTO permissions (name, resource, action, description) VALUES
('user.view', 'users', 'Melihat data pengguna'),
('user.create', 'users', 'Membuat pengguna baru'),
('user.edit', 'users', 'Mengedit data pengguna'),
('user.delete', 'users', 'Menghapus pengguna'),
('user.manage_roles', 'user_roles', 'Mengelola role pengguna'),
('profile.view', 'profiles', 'Melihat profile pengguna'),
('profile.edit', 'profiles', 'Mengedit profile pengguna'),
('system.admin', 'system', 'Akses penuh sistem'),
('system.logs', 'activity_log', 'Melihat log aktivitas');

-- =====================================================

-- 5. Stored Procedures untuk User Management
DELIMITER //

-- Procedure untuk mendapatkan user dengan role
CREATE PROCEDURE GetUserByRole(IN role_name VARCHAR(50), IN limit_num INT, IN offset_num INT)
BEGIN
    SELECT u.*, r.display_name as role_name, r.name as role_display
    FROM users_enhanced u
    LEFT JOIN roles r ON u.role_id = r.id
    WHERE r.name = role_name
    ORDER BY u.created_at DESC
    LIMIT limit_num OFFSET offset_num;
END //

-- Procedure untuk search user
CREATE PROCEDURE SearchUsers(
    IN search_term VARCHAR(100),
    IN search_by ENUM('username', 'email', 'full_name'),
    IN limit_num INT,
    IN offset_num INT
)
BEGIN
    SET @sql = '';

    IF search_by = 'username' THEN
        SET @sql = CONCAT('SELECT u.*, r.display_name as role_name FROM users_enhanced u LEFT JOIN roles r ON u.role_id = r.id WHERE u.username LIKE ? ORDER BY u.username');
    SET @param = CONCAT('%', search_term, '%');
    ELSEIF search_by = 'email' THEN
        SET @sql = CONCAT('SELECT u.*, r.display_name as role_name FROM users_enhanced u LEFT JOIN roles r ON u.role_id = r.id WHERE u.email LIKE ? ORDER BY u.email');
        SET @param = CONCAT('%', search_term, '%');
    ELSE
        SET @sql = CONCAT('SELECT u.*, r.display_name as role_name FROM users_enhanced u LEFT JOIN roles r ON u.role_id = r.id WHERE u.full_name LIKE ? ORDER BY u.full_name');
        SET @param = CONCAT('%', search_term, '%');
    END IF;

    SET @final_sql = CONCAT(@sql, ' LIMIT ? OFFSET ?');

    PREPARE stmt FROM @final_sql;
    SET @search_param = search_term;
    SET @limit_param = limit_num;
    SET @offset_param = offset_num;

    EXECUTE stmt USING @search_param, @limit_param, @offset_param;
END //

DELIMITER ;