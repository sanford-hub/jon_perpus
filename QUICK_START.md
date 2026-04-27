# 🚀 QUICK START - Sistem Perpustakaan

## Langkah-Langkah untuk Menjalankan

### 1️⃣ Buka Terminal di Folder Project
```bash
cd c:\projectbaru\jon_perpus
```

### 2️⃣ Install Dependencies
```bash
composer install
```

### 3️⃣ Jalankan Migrations
Ini akan membuat semua tabel di database:
```bash
php artisan migrate
```

### 4️⃣ (Opsional) Seed Data Sampel
Jika ingin menambahkan data buku sampel:
```bash
php artisan db:seed
```

**Atau untuk seed spesifik:**
```bash
php artisan db:seed --class=BookSeeder
```

### 5️⃣ Jalankan Development Server
```bash
php artisan serve
```

Aplikasi akan berjalan di: **http://localhost:8000**

---

## 🔐 Test Akun

Setelah menjalankan langkah di atas:

1. Buka browser: http://localhost:8000
2. Klik "Daftar Akun" dan isi form
3. **ATAU** jika sudah jalankan `db:seed`, gunakan:
   - Email: `test@example.com`
   - Password: `password`

---

## 📋 Fitur Tersedia

✅ Login & Register  
✅ Dashboard dengan statistik  
✅ Daftar buku  
✅ Tambah buku baru  
✅ Edit buku  
✅ Hapus buku  
✅ Lihat detail buku  
✅ Logout  

---

## 📦 Database

**Nama Database:** jon_perpus  
**Host:** 127.0.0.1  
**Port:** 3306  
**User:** root  
**Password:** (kosong)  

---

## 🎯 Route Utama

| Route | Deskripsi |
|-------|-----------|
| `/` | Home page |
| `/login` | Login page |
| `/register` | Register page |
| `/dashboard` | Dashboard (perlu login) |
| `/books` | Daftar semua buku |
| `/books/create` | Form tambah buku |
| `/books/{id}` | Lihat detail buku |
| `/books/{id}/edit` | Edit buku |
| `/logout` | Logout |

---

## ⚠️ Troubleshooting

**Error: "The database name is required"**
- Pastikan `.env` sudah dikonfigurasi dengan DB_DATABASE=jon_perpus
- Jalankan `php artisan config:cache`

**Error: "Database jon_perpus tidak ada"**
- Buat database di MySQL dengan nama `jon_perpus`
- Atau gunakan: `php artisan migrate:refresh` jika database sudah ada

**Error: "SQLSTATE[HY000]: General error: 1030"**
- Pastikan MySQL service sudah running
- Check connection di `.env` file

---

## 💡 Tips

- Gunakan `php artisan tinker` untuk quick testing di CLI
- Gunakan `php artisan migrate:fresh` untuk reset database
- Use `php artisan migrate:refresh --seed` untuk reset + seed data

---

**Selamat! Semoga aplikasi Anda berjalan dengan baik!** 🎉
