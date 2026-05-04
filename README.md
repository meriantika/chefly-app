# 🍳 Chefly App

Aplikasi web resep masakan berbasis PHP & MySQL.

---

## 🚀 Cara Instalasi

1. Clone repository
```bash
git clone https://github.com/meriantika/chefly-app.git

2. Pindahkan ke folder server
Laragon: C:\laragon\www\chefly-app

3. Buat database
- Buka phpMyAdmin
- Buat database: chefly_db

4. Import database
- Klik database chefly_db
- Tab Import
- Pilih file: database/chefly_db.sql
- Klik Go

⚠️ Jika error "table already exists":
- Drop database dulu
- Buat ulang lalu import lagi

5. Konfigurasi database
Edit file config/db.
php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "chefly_db";

6. Jalankan aplikasi
Buka browser:
http://localhost/chefly-app
