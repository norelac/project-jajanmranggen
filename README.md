# 🍜 JajanMranggen - Website Review & Promosi Kuliner Mranggen

JajanMranggen adalah aplikasi berbasis web yang dirancang khusus untuk memetakan, mengulas, dan mempromosikan UMKM kuliner di wilayah Kecamatan Mranggen, Kabupaten Demak. Menggunakan framework **CodeIgniter 4**, integrasi peta **Leaflet.js**, payment gateway **Midtrans**, dan WhatsApp gateway **Fonnte**.

---

## 👥 Tim & Pembagian Tugas (Tugas Akhir)

*   **Mahasiswa A (Back-End Lead)**:
    *   M1: Setup Docker + Install CodeIgniter 4
    *   M2: Database Migrations & Seeds
    *   M3: Autentikasi Session, Filters, & Routing Multi-Role
    *   M6: REST API Server terproteksi API Key
    *   M7: Midtrans Webhook Handler & WhatsApp Notifikasi (Fonnte API)
*   **Mahasiswa B (Front-End Lead / Pengaju Tugas)**:
    *   M4: CRUD Form Kuliner (Dashboard Admin & Contributor)
    *   M5: Integrasi Peta Leaflet.js (Radius Proximity, Geocoding, & Click-to-Pin)
    *   M7: Antarmuka Checkout Pembayaran & Integrasi Midtrans Snap JS
    *   M8: Desain Antarmuka & Responsive Styling (Bootstrap 5, Glassmorphism, Custom HSL Themes)
    *   M9: Automated Testing (AuthTest & ReviewRatingTest)
    *   M10: Dokumentasi README & Git Repository Setup

---

## ⚡ Fitur Utama

1.  **Multi-Role Authentication**: Dashboard terpisah untuk Admin dan Contributor (Mitra Kuliner).
2.  **Geopoint Mapping (Leaflet.js)**:
    *   Pemetaan pin lokasi seluruh kuliner aktif pada peta utama beranda.
    *   Pencarian kuliner terdekat berdasarkan lokasi GPS pengguna saat ini (Proximity Radius Search).
    *   Pencarian koordinat peta otomatis (Geocoding) menggunakan API OpenStreetMap Nominatim.
    *   Penunjuk arah rute perjalanan langsung terhubung ke Google Maps.
3.  **Sponsorship & Promosi (Midtrans)**:
    *   Contributor dapat mempromosikan tempat makannya agar selalu tampil di halaman teratas (Featured).
    *   Integrasi pembayaran menggunakan Midtrans Snap JS (Sandbox & Mode Simulasi Lunas offline).
    *   Webhook notifikasi otomatis mengubah status promo dan memicu notifikasi WhatsApp lunas.
4.  **Ulasan & Rating**: Sistem rating bintang dan komentar tepercaya untuk meminimalisir ulasan palsu.
5.  **REST API Publik**: Menyediakan endpoint JSON publik yang diamankan dengan `X-API-KEY`.

---

## 🚀 Panduan Setup & Instalasi Lokal (XAMPP)

### Prerequisites
*   PHP >= 8.2 (dengan extension `intl`, `mbstring`, `mysqli`, `curl` aktif)
*   MySQL Server (XAMPP)
*   Composer

### Langkah Instalasi
1.  **Clone / Salin Folder Proyek** ke direktori kerja Anda.
2.  **Konfigurasi `.env`**:
    Pastikan file `.env` di dalam folder root proyek telah dikonfigurasi menggunakan MySQL lokal Anda:
    ```env
    database.default.hostname = localhost
    database.default.database = jajanmranggen
    database.default.username = root
    database.default.password = 
    database.default.DBDriver = MySQLi
    database.default.port = 3306
    ```
3.  **Persiapan Database**:
    Buat database baru bernama `jajanmranggen` di MySQL/phpMyAdmin Anda.
4.  **Jalankan Migrasi & Seeder**:
    Buka terminal di root folder proyek (`jajanmranggen`), lalu jalankan perintah berikut:
    ```bash
    php spark migrate
    php spark db:seed MainSeeder
    ```
5.  **Jalankan Server Lokal**:
    Jalankan server pengembangan bawaan CodeIgniter:
    ```bash
    php spark serve
    ```
6.  **Akses Aplikasi**:
    Buka browser Anda dan navigasikan ke: [http://localhost:8080/](http://localhost:8080/)

---

## 🔑 Akun Uji Coba (Seeders)

Anda dapat menggunakan akun bawaan berikut untuk menguji sistem:
*   **Akun Administrator**:
    *   Email: `admin@jajanmranggen.com`
    *   Password: `admin123`
*   **Akun Contributor (Mitra)**:
    *   Email: `kontributor1@gmail.com`
    *   Password: `pass123`
    *   Email: `kontributor2@gmail.com`
    *   Password: `pass123`

---

## 🧪 Pengujian Unit (Testing)

Untuk melakukan pengujian unit (PHPUnit):
1.  Buat database terpisah bernama `jajanmranggen_test` di MySQL Anda.
2.  Jalankan perintah pengujian:
    ```bash
    php spark test
    ```
    *Tes meliputi otentikasi role, proteksi rute halaman, dan kalkulasi rating otomatis.*
