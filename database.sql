-- Buat database terlebih dahulu (jika belum ada)
CREATE DATABASE IF NOT EXISTS simulasi_login;
USE simulasi_login;

-- Tabel users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    npm VARCHAR(50) NOT NULL
);

-- Contoh data: Username = Nama, Password = NPM
INSERT INTO users (nama, npm) VALUES
('Muhammad Rifky Risdyawan', '202343501000'),
('Syafikurahman', '202343500922'),
('Aditya Fahlevi', '202343500881'),
('Ardianto', '202343501037'),
('Aldo Dwi Erlangga', '202343500921'),
('Ahmad Mutolib', '202343500904'),
('Rizqi Indra Cahyadi', '202343501038'),
('Rasyid Muhammad Zakiy', '202343500967'),
('Muhammad Alfian Nugraha', '202343500794');
