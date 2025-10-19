-- Hapus database lama kalau ada
DROP DATABASE IF EXISTS db_karyawan;
DROP DATABASE IF EXISTS db_uts;

-- Buat database baru
CREATE DATABASE IF NOT EXISTS db_uts;
USE db_uts;

-- Hapus tabel lama jika ada
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS employees;

-- Tabel users
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  email VARCHAR(100) UNIQUE,
  password VARCHAR(255)
);

-- Tabel employees
CREATE TABLE IF NOT EXISTS employees (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  position VARCHAR(100),
  phone VARCHAR(15),
  email VARCHAR(100),
  address TEXT
);

-- Tambahkan data awal users
INSERT INTO users (name, email, password) VALUES
('Administrator', 'admin@company.com', MD5('admin123')),
('Viona Mahardika', 'viona@email.com', MD5('viona123'));

-- Tambahkan data awal employees
INSERT INTO employees (name, position, phone, email, address) VALUES
('Budi Santoso', 'Software Engineer', '081234567890', 'budi@office.com', 'Jl. Merdeka No.10, Padang'),
('Ani Rahmawati', 'Project Manager', '081298765432', 'ani@office.com', 'Jl. Sudirman No.5, Padang'),
('Rizki Pratama', 'UI/UX Designer', '081367891234', 'rizki@office.com', 'Jl. Veteran No.20, Padang');

-- Buat user database untuk PHP app
CREATE USER IF NOT EXISTS 'app_user'@'%' IDENTIFIED BY 'password123';
GRANT ALL PRIVILEGES ON db_uts.* TO 'app_user'@'%';
FLUSH PRIVILEGES;
