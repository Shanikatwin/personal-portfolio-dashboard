# Black Spider Lily Portfolio

Personal portfolio website dengan tema Black Spider Lily, kenapa black spider lily karena itu bunga kesukaan saya. Disini saya membuat profil portofolio bisa untuk menyimpan project dan artikel serta hal-hal lainnya. Bisa di tampilkan melalui hp dan laptop.

## Technology
- Debian 12
- Apache2
- PHP
- MariaDB
- HTML
- CSS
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

##Tangkapan Layar
![Page Depan](./page%20depan.png)
![Page Login](./page%20login%20admin.png)
![Page di HP](./1000407008.jpg)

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

## Developer
Zahra Shanika Twin
