# DoubleTap Agency - Client Dashboard

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)

Ini adalah repositori untuk proyek **DoubleTap Agency**, sebuah dashboard klien yang dibangun menggunakan Laravel. Aplikasi ini berfungsi sebagai portal bagi klien untuk melihat statistik performa media sosial mereka dan bagi admin untuk mengelola akun-akun klien.

## Tentang Proyek

DoubleTap Agency adalah agensi manajemen media sosial yang berfokus pada UMKM di Kalimantan Selatan, khususnya di industri F&B dan Fashion. Aplikasi web ini dibuat untuk memberikan transparansi dan kemudahan akses data bagi klien, serta efisiensi bagi admin dalam mengelola data pengguna.

## Fitur Utama

Aplikasi ini memiliki dua peran utama: **Member (Klien)** dan **Admin**.

### Untuk Member (Klien)
- **Halaman Statistik**: Klien dapat login untuk melihat data statistik performa akun media sosial mereka. Data yang ditampilkan saat ini masih berupa data dummy yang di-hardcode.
- **Tampilan Responsif**: Didesain agar dapat diakses dengan baik melalui desktop maupun perangkat mobile.
- **Autentikasi Aman**: Proses login dan logout yang aman menggunakan sistem autentikasi bawaan Laravel.

### Untuk Admin
- **Dashboard Admin**: Halaman khusus untuk admin yang menampilkan ringkasan data dan informasi penting.
- **Manajemen User (CRUD)**: Admin memiliki hak akses penuh untuk membuat, membaca, memperbarui, dan menghapus (CRUD) data pengguna (klien).
- **Validasi & Keamanan**: Username bersifat read-only dan password tidak ditampilkan untuk menjaga keamanan data.

## Tampilan Aplikasi

Berikut adalah beberapa tangkapan layar dari aplikasi ini.

*(Anda dapat menambahkan screenshot di sini. Cukup drag & drop gambar ke area ini atau gunakan sintaks Markdown untuk gambar.)*

**Contoh Placeholder Screenshot:**
`![Nama Screenshot](link_atau_path_ke_gambar.png)`

---

### Halaman Login
*(Tempat untuk screenshot halaman login)*

### Dashboard Statistik Member
*(Tempat untuk screenshot dashboard member)*

### Dashboard Admin & Manajemen User
*(Tempat untuk screenshot halaman admin)*

---

## Struktur & Konsep

Aplikasi ini dibagi menjadi beberapa bagian utama:

1.  **Halaman Publik**: Halaman landas yang berisi informasi umum tentang agensi, paket layanan, dan testimoni. Dapat diakses oleh siapa saja (guest).
2.  **Area Member**: Halaman privat yang hanya bisa diakses setelah klien login. Berisi data statistik performa media sosial.
3.  **Area Admin**: Halaman super-privat yang hanya bisa diakses oleh pengguna dengan peran 'admin'. Berisi fitur untuk mengelola semua pengguna terdaftar.

## Instalasi & Setup Lokal

Untuk menjalankan proyek ini di lingkungan lokal, ikuti langkah-langkah berikut:

1.  **Clone Repositori**
    ```bash
    git clone https://github.com/username/doubletap.git
    cd doubletap
    ```

2.  **Install Dependencies**
    ```bash
    composer install
    npm install
    ```

3.  **Setup Environment**
    - Salin file `.env.example` menjadi `.env`.
    - Buat database baru untuk aplikasi ini.
    - Konfigurasikan koneksi database di file `.env`.
    ```
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=doubletap
    DB_USERNAME=root
    DB_PASSWORD=
    ```

4.  **Generate Key & Migrasi Database**
    ```bash
    php artisan key:generate
    php artisan migrate
    ```

5.  **Seed Database (Opsional)**
    Untuk mengisi database dengan data awal (user admin dan beberapa member), jalankan seeder:
    ```bash
    php artisan db:seed
    ```
    User default yang akan dibuat:
    - **Admin**: `admin@doubletap.id` | password: `password`
    - **Member**: `kopi@example.com` | password: `password`

6.  **Jalankan Aplikasi**
    ```bash
    php artisan serve
    ```
    Aplikasi akan berjalan di `http://127.0.0.1:8000`.

## Kontribusi

Saat ini proyek ini dikelola secara internal. Untuk saran atau laporan bug, silakan buka *Issue* di repositori ini.
