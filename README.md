# Gym Management System

Aplikasi Gym Management berbasis Web yang dibangun menggunakan **Laravel**. Aplikasi ini masih dalam tahap pengembangan (WIP - Work in Progress) dan belum mencapai versi rilis penuh (Full Version). Meskipun begitu, beberapa fitur inti sudah dapat digunakan.

## Fitur Saat Ini
Berikut adalah beberapa fitur yang sudah berjalan dalam versi ini:
- Manajemen Member (Pendaftaran, melihat data, dsb)
- Manajemen Tipe Kelas (Class Type)
- Laporan (Report) dan Pembayaran (Payments)
- *(Fitur lainnya akan terus diperbarui)*

## Fitur yang Akan Datang
- [ ] Dashboard lengkap dengan statistik dan grafik
- [ ] Pengingat otomatis untuk member yang masa aktifnya habis
- [ ] Integrasi payment gateway
- *(Rencana pengembangan lebih lanjut)*

## Persyaratan (Requirements)
- PHP >= 8.2
- Composer
- MySQL / MariaDB
- Node.js & NPM (Opsional untuk asset bundling)

## Cara Instalasi (Local Development)

1. Clone repositori ini:
   ```bash
   git clone https://github.com/username-kamu/nama-repo-kamu.git
   ```
2. Masuk ke folder proyek:
   ```bash
   cd nama-repo-kamu
   ```
3. Install dependensi PHP (Composer):
   ```bash
   composer install
   ```
4. Install dependensi frontend (opsional jika menggunakan Vite/Mix):
   ```bash
   npm install && npm run build
   ```
5. Salin file environment dan atur koneksi database:
   ```bash
   cp .env.example .env
   ```
   *Buka file `.env` dan sesuaikan `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` dengan database lokal kamu.*
6. Generate application key:
   ```bash
   php artisan key:generate
   ```
7. Jalankan migrasi untuk database:
   ```bash
   php artisan migrate
   ```
8. Jalankan local server:
   ```bash
   php artisan serve
   ```
Aplikasi bisa diakses di `http://localhost:8000`

---
*Dibuat untuk keperluan manajemen Gym.*
