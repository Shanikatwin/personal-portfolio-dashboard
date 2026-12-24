# Black Spider Lily Portfolio

Personal portfolio website dengan tema Black Spider Lily, kenapa black spider lily karena itu bunga kesukaan saya. Disini saya membuat profil portofolio bisa untuk menyimpan project dan artikel serta hal-hal lainnya. Bisa di tampilkan melalui hp dan laptop.

## Teknologi yang Digunakan

- PHP
- MariaDB
- HTML5
- CSS3
- JavaScript
- Apache
- Debian Linux
- JavaScrip

  black-spider-lily-portfolio/
│
├── app/
│   ├── controllers/
│   ├── helpers/
│   │   └── activity-log.php
│   └── models/
│
├── config/
│   └── database.example.php
│
├── database/
│   └── schema.sql
│
├── public/
│   ├── admin/
│   │   ├── index.php
│   │   ├── login.php
│   │   ├── dashboard.php
│   │   ├── projects.php
│   │   ├── articles.php
│   │   ├── timeline.php
│   │   ├── media.php
│   │   ├── messages.php
│   │   └── statistics.php
│   │
│   ├── assets/
│   │   ├── css/
│   │   │   ├── style.css
│   │   │   └── admin.css
│   │   └── images/
│   │
│   └── index.php
│
├── storage/
│   └── uploads/
│
├── .gitignore
└── README.md

## Tangkapan Layar
![Page Depan](./page%20depan.png)
![Page Login](./page%20login%20admin.png)
![Page di HP](./1000407008.jpg)

## Vidio Demo Youtube

https://youtu.be/PDbfwsZm8Z0?si=Ql57VGqpI4Z-TjT4 


## Instalasi dan Pengaturan

Ikuti langkah-langkah berikut untuk menjalankan project ini secara lokal.

### 1. Clone Repository

Unduh repository menggunakan perintah:

```bash
git clone https://github.com/Shanikatwin/personal-portfolio-dashboard.git
```

Masuk ke direktori project:

```bash
cd personal-portfolio-dashboard
```

### 2. Instalasi Kebutuhan

Pastikan teknologi berikut sudah terpasang:

- PHP versi 8.2 atau lebih baru
- MariaDB / MySQL
- Apache Web Server
- Ekstensi PHP PDO MySQL

Pada Debian atau Ubuntu, jalankan perintah:

```bash
sudo apt update
sudo apt install apache2 mariadb-server php php-mysql
```

### 3. Membuat Database

Jalankan layanan MariaDB:

```bash
sudo systemctl start mariadb
```

Buat database baru:

```sql
CREATE DATABASE zahra_portfolio;
```

Impor struktur database dari file yang tersedia:

```bash
mariadb -u root -p zahra_portfolio < database/schema.sql
```

### 4. Konfigurasi Database

Salin file konfigurasi contoh:

```bash
cp config/database.example.php config/database.php
```

Buka file `config/database.php`, kemudian sesuaikan informasi koneksi database berikut:

- Host database
- Nama database
- Username database
- Password database

**Penting:** Jangan pernah mengunggah file `database.php` yang berisi informasi login database asli ke GitHub.

### 5. Menjalankan Website

Untuk menjalankan website dalam lingkungan pengembangan lokal, gunakan perintah:

```bash
php -S 127.0.0.1:8000 -t public
```

Buka browser dan kunjungi alamat berikut:

http://127.0.0.1:8000

Sebagai alternatif, kamu juga dapat mengatur Apache dengan menjadikan direktori `public/` sebagai DocumentRoot.

### 6. Dashboard Admin

Dashboard admin dapat diakses melalui alamat:

http://127.0.0.1:8000/admin/

Gunakan akun administrator yang sudah tersedia dan dikonfigurasi di database.

---

## 📝 Catatan

- Direktori `public/` merupakan direktori utama website (Document Root).
- Konfigurasi database disimpan secara terpisah dari file yang dapat diakses publik.
- Direktori `storage/uploads/` digunakan untuk menyimpan media yang diunggah melalui website.
- Website di rancang untuk penggunaan perangkat seperti hp, laptop, tablet untuk menampilkan page depan 
- Dashboard Admin di buat hanya untuk pemilik website yang ingin menambah kan project dll 
- Profil Portofolio hanya di tampilkan untung pengunjung website dan admin bisa melihat statistik pengunjung setiap saat, dan pengunjung bisa meninggalkan message untuk admin

## Features
- Public Portfolio
- Admin Dashboard
- Project Management
- Article Management
- Media Upload
- Activity Timeline
- Contact Form
- Visitor Statistics

## Installation
1. Install Apache2, PHP, dan MariaDB.
2. Buat database zahra_portfolio.
3. Import database/schema.sql.
4. Sesuaikan konfigurasi database.
5. Atur Apache DocumentRoot ke folder public.

## Pembuat

Zahra Shanika Twin, Siswi Magang Edusoft 2026 


