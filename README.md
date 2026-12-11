# ELab Frontend

Frontend untuk **Sistem Informasi Laboratorium Fakultas Teknik Universitas Tidar (ELab FT)**.
Dibangun dengan [CodeIgniter 4](https://codeigniter.com) dan berkomunikasi dengan backend
`elab.api` melalui REST API.

## Stack

- PHP >= 8.2
- CodeIgniter 4
- Bootstrap 5
- Google Fonts (Plus Jakarta Sans, Source Sans Pro)
- Bootstrap Icons

## Instalasi

```bash
cd elab.front
composer install
cp env .env
```

Sesuaikan file `.env` dengan `baseURL` dan pengaturan sesi.

## Menjalankan Server

```bash
php -S localhost:8091 -t public vendor/codeigniter4/framework/system/rewrite.php
```

Pastikan server backend `elab.api` berjalan di `localhost:8090`.

## Halaman Utama

| Route | Keterangan |
|-------|------------|
| `/` | Landing page publik |
| `/login` | Halaman login |
| `/dashboard` | Dashboard setelah login |
| `/logout` | Logout dan hapus sesi |

## Akun Default

Gunakan akun admin bawaan untuk pertama kali login:

- Email: `admin@elab.local`
- Password: `admin123`

## Lisensi

MIT License — ELab FT Untidar 2026.
