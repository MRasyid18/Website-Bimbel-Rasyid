# Proyek Website Bimbingan Belajar (CRUD Siswa)

Aplikasi PHP Native sederhana untuk manajemen data siswa bimbingan belajar. Proyek ini dibuat untuk melatih pembuatan aplikasi CRUD dasar.

## Fitur

* **Create:** Menambah data siswa baru (nama, email, telepon, alamat).
* **Read:** Menampilkan daftar semua siswa dengan paginasi (5 data per halaman).
* **Read (Detail):** Melihat detail lengkap satu siswa.
* **Update:** Mengedit data siswa yang sudah ada.
* **Delete:** Menghapus data siswa dengan konfirmasi.
* **Search:** Pencarian data siswa berdasarkan nama.
* **Keamanan:**
    * Menggunakan **PDO** dengan *Prepared Statements* untuk mencegah SQL Injection.
    * Menggunakan `htmlspecialchars()` saat menampilkan data untuk mencegah XSS.
* **Validasi:** Validasi input sederhana di sisi server.
* **Pesan Status:** Menampilkan pesan sukses atau gagal setelah setiap aksi.

## Kebutuhan Sistem

* PHP 8.0 atau lebih baru
* Database MySQL atau MariaDB
* Server lokal (direkomendasikan Laragon)
* Browser Web

## Cara Instalasi dan Konfigurasi

1.  **Clone Repository:**
    ```bash
    git clone [https://github.com/USERNAME/NAMA-REPO.git](https://github.com/USERNAME/NAMA-REPO.git) bimbingan-belajar
    ```
    Atau unduh ZIP dan ekstrak ke `C:\laragon\www\bimbingan-belajar`.

2.  **Database:**
    * Buka phpMyAdmin (via Laragon).
    * Buat database baru dengan nama `db_bimbingan_belajar`.
    * Impor file `.sql` (jika Anda menyediakannya) atau jalankan kueri manual di bawah ini:
      ```sql
      CREATE TABLE siswa (
          id INT AUTO_INCREMENT PRIMARY KEY,
          nama VARCHAR(255) NOT NULL,
          email VARCHAR(255) NOT NULL UNIQUE,
          telepon VARCHAR(20),
          alamat TEXT,
          created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
      );
      ```

3.  **Konfigurasi Environment:**
    * Salin file `config.example.php` menjadi `config.php`.
    * Buka `config.php` dan sesuaikan pengaturan database jika perlu (standar Laragon biasanya sudah sesuai).

    **Contoh `config.php` (Environment Config):**
    ```php
    <?php
    $host = 'localhost';
    $dbname = 'db_bimbingan_belajar';
    $user = 'root'; // User default Laragon
    $pass = '';     // Password default Laragon
    
    // ... (sisa kode koneksi) ...
    ```

4.  **Jalankan Aplikasi:**
    * Pastikan Laragon sedang berjalan ("Start All").
    * Buka browser dan kunjungi:  `http://localhost/bimbelrsd`

## Struktur Folder
-bimbelrsd
--program

![alt text](image.png)