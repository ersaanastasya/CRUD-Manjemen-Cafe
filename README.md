<p align="center">
  <a href="https://laravel.com" target="_blank">
    <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo">
  </a>
</p>

Manajemen Menu Cafe (Laravel CRUD)

## Deskripsi
Aplikasi Manajemen Menu Cafe adalah aplikasi web sederhana berbasis Laravel yang dirancang untuk mengelola daftar menu di sebuah cafe secara efisien. Proyek ini menerapkan konsep **CRUD** (*Create, Read, Update, Delete*) yang terhubung dengan database MySQL.

Aplikasi ini mencakup fitur untuk mencatat nama menu serta harga secara dinamis. Proyek ini dikembangkan sebagai bagian dari tugas praktikum untuk memahami alur kerja **MVC** (*Model, View, Controller*) dan sistem *routing* pada framework Laravel.

---

## Tujuan
- Memahami implementasi dasar CRUD menggunakan Laravel.
- Mengimplementasikan alur *routing* dan penggunaan *Controller* untuk memproses data.
- Melatih integrasi database melalui sistem *Migration* Laravel.
- Mempelajari penggunaan *Blade Template* untuk menampilkan data secara dinamis ke pengguna.

---

## Spesifikasi Teknologi & Versi
Berikut adalah detail lingkungan pengembangan yang digunakan dalam proyek ini:

* **Framework**: Laravel 10 (atau versi terbaru yang terinstal melalui Composer).
* **Bahasa Pemrograman**: PHP Versi 8.0.30 (Lingkungan lokal XAMPP).
* **Database Management System**: MySQL (via XAMPP Control Panel).
* **Dependency Manager**: Composer (dengan penyesuaian bypass `platform_check.php` untuk kompatibilitas versi PHP).
* **Web Server**: Artisan Development Server (Localhost).
* **Tools**: Visual Studio Code (Text Editor & Terminal).

---

## Fitur Utama
- **Tampil Menu**: Melihat daftar lengkap menu dan harga yang tersedia.
- **Tambah Menu**: Menambahkan menu baru ke dalam daftar melalui form input.
- **Edit Menu**: Memperbarui informasi nama menu atau harga yang sudah ada.
- **Hapus Menu**: Menghilangkan data menu dari sistem dengan konfirmasi keamanan.
- **Notifikasi**: Menampilkan pesan sukses setelah data berhasil dimanipulasi.

---

## Cara Menjalankan Project
1. Pastikan **Apache** dan **MySQL** di XAMPP sudah dalam status **Running**.
2. Buka terminal di VS Code, lalu jalankan perintah:
   ```bash
   php artisan serve
   ```
3. Akses aplikasi melalui browser di alamat: `http://127.0.0.1:8000/menu`
4. Lakukan pengelolaan data menggunakan tombol **Tambah**, **Edit**, atau **Hapus** yang tersedia.

---

## Struktur Database

Tabel: `menus`

- `id`: Primary Key (Auto Increment)
- `nama_menu`: String / Varchar
- `harga`: Integer
- `created_at`: Timestamp
- `updated_at`: Timestamp

---

## Struktur Alamat (Routing)
- `/menu` (GET) → Halaman utama daftar menu.
- `/menu` (POST) → Menyimpan data menu baru.
- `/menu/{id}/edit` (GET) → Form edit data menu.
- `/menu/{id}` (PUT) → Memproses pembaruan data.
- `/menu/{id}` (DELETE) → Menghapus data menu.

---

## Author
- **Nama**: Ersa Anastasya
- **Kelas**: A3
- **Program Studi**: Sistem Informasi