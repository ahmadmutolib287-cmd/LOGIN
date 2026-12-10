# Simulasi Login PHP (Aman)

Project sederhana untuk praktik simulasi login sesuai ketentuan:
- Username = Nama
- Password = NPM

## Cara Menjalankan di Localhost (XAMPP/Laragon)

1. Copy folder ini ke `htdocs` (XAMPP) atau `www` (Laragon).
2. Buka phpMyAdmin, lalu import file `database.sql` (atau jalankan query di dalamnya).
3. Sesuaikan data koneksi di `login.php` jika perlu (`$host`, `$db`, `$user`, `$pass`).
4. Jalankan Apache & MySQL, lalu buka `http://localhost/<nama_folder>/login.php`.

## Cara Menjalankan di GitHub (Codespaces)

1. Buat repository **Private**, lalu upload semua isi folder ini (termasuk folder `.devcontainer`).
2. Di halaman repository klik **Code** → **Codespaces** → **Create codespace on main**.
3. Tunggu sampai selesai (pertama kali beberapa menit). Database otomatis terisi.
4. Buka tab **Ports**, lalu klik ikon globe pada port **8000**.

Jika `database.sql` diubah, jalankan **Rebuild Container**. Jika data lama masih muncul, hapus codespace lalu buat lagi.

> GitHub Pages tidak bisa dipakai karena tidak menjalankan PHP/MySQL.

## Alur Halaman

`login.php` → `welcome.php` (layar sambutan, otomatis lanjut setelah 5 detik atau klik tombol) → `dashboard.php`

## Data Login Contoh

- Username: `Muhammad Rifky Risdyawan`
- Password: `202343501000`

## Catatan Keamanan

Query login menggunakan **prepared statement** (`mysqli->prepare` + `bind_param`),
sehingga **aman dari SQL Injection**. Ini cocok untuk simulasi tiga skenario:

1. Tahu password, tidak tahu username → gagal login
2. Tahu username, tidak tahu password → gagal login
3. Tidak tahu keduanya → gagal login

Ketiga skenario akan selalu ditolak oleh sistem karena validasi dilakukan
dengan aman di sisi server.
