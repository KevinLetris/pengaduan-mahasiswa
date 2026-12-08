# Aplikasi Pengaduan Mahasiswa

## Identitas Pengembang

- **Nama:** Kevin Khalifah Firdaus
- **NIM:** 231011400872
- **Kelas:** 07TPLP021
- **Mata Kuliah:** Pemrograman Web 2
- **Program Studi:** S1 Teknik Informatika
- **Universitas:** Universitas Pamulang

## Deskripsi Aplikasi

Aplikasi Pengaduan Mahasiswa merupakan sistem informasi berbasis web yang digunakan untuk membantu mahasiswa menyampaikan pengaduan terkait lingkungan kampus maupun layanan akademik.

Aplikasi ini memungkinkan mahasiswa mengirimkan pengaduan disertai lampiran foto, memantau status pengaduan, dan melihat tanggapan dari petugas. Admin dapat mengelola data pengguna, kategori pengaduan, serta laporan pengaduan. Petugas dapat memproses pengaduan dan memberikan tanggapan kepada mahasiswa.

Aplikasi dikembangkan menggunakan Laravel, PHP, dan MySQL dengan tiga hak akses pengguna, yaitu Admin, Petugas, dan Mahasiswa.

## Teknologi yang Digunakan

- PHP 8.4.28
- Laravel
- MySQL
- Blade
- HTML dan CSS
- JavaScript
- Laravel Breeze
- DomPDF

## Fitur Aplikasi

### 1. Admin
- Login dan logout.
- Melihat dashboard pengaduan.
- Mengelola data kategori pengaduan.
- Mengelola data pengguna.
- Melihat seluruh pengaduan.
- Mengubah status pengaduan.
- Memberikan tanggapan.
- Melihat dan mencetak laporan pengaduan PDF.
- Mengelola profil.

### 2. Petugas
- Login dan logout.
- Melihat dashboard.
- Melihat seluruh pengaduan.
- Mengubah status pengaduan.
- Memberikan tanggapan kepada mahasiswa.
- Melihat riwayat tanggapan.
- Mengelola profil.

### 3. Mahasiswa
- Registrasi dan login.
- Membuat pengaduan.
- Mengunggah foto sebagai lampiran.
- Melihat pengaduan milik sendiri.
- Memantau status pengaduan.
- Melihat tanggapan petugas.
- Mengubah atau menghapus pengaduan sesuai ketentuan sistem.
- Mengelola profil.

## Persyaratan Instalasi

Pastikan perangkat sudah memiliki:

- PHP 8.4.28
- Composer
- MySQL atau MariaDB
- Node.js dan NPM
- Git

## Langkah Instalasi

1. Salin atau clone source code proyek ke komputer.
2. Buka terminal pada folder proyek.
3. Instal dependency Laravel:

   ```bash
   composer install
   ```

4. Salin file konfigurasi:

   ```bash
   cp .env.example .env
   ```

   Untuk Windows Command Prompt:

   ```cmd
   copy .env.example .env
   ```

5. Buat database MySQL dengan nama:

   ```text
   pengaduan_mahasiswa
   ```

6. Atur konfigurasi database pada file `.env`:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=pengaduan_mahasiswa
   DB_USERNAME=root
   DB_PASSWORD=
   ```

7. Generate application key:

   ```bash
   php artisan key:generate
   ```

8. Jalankan migration dan seeder:

   ```bash
   php artisan migrate --seed
   ```

   Jika menggunakan file database `.sql`, impor database melalui phpMyAdmin sesuai petunjuk pengumpulan.

9. Instal dependency frontend:

   ```bash
   npm install
   npm run build
   ```

10. Jalankan aplikasi:

    ```bash
    php artisan serve
    ```

11. Buka aplikasi melalui browser:

    ```text
    http://127.0.0.1:8000
    ```

## Akun Login Contoh

### Admin

- **Email:** admin@gmail.com
- **Password:** admin12345
- **Role:** Admin

### Petugas

- **Email:** petugas@gmail.com
- **Password:** petugas123
- **Role:** Petugas

### Mahasiswa

- **Email:** mahasiswa@gmail.com
- **Password:** mahasiswa123
- **Role:** Mahasiswa

## Informasi Tambahan

- Setiap pengguna memiliki hak akses sesuai dengan role masing-masing.
- Mahasiswa hanya dapat mengakses pengaduan miliknya sendiri.
- Admin memiliki hak akses pengelolaan data aplikasi.
- Petugas bertugas memproses pengaduan dan memberikan tanggapan.
- Source code proyek dikumpulkan tanpa folder `vendor` dan file `.env`.
- File `.env.example` tetap disertakan dalam source code.
