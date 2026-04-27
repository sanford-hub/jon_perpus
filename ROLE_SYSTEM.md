# Sistem Role (Admin & User)

## 📝 Overview

Sistem ini sekarang memiliki 2 role dengan berbagai privilege:

### **1. Admin** 👑
- Akses penuh ke semua fitur
- Bisa mengelola buku (Create, Read, Update, Delete)
- Bisa mengelola user (mengubah role user)
- Tidak bisa menghapus user lain (security)
- Tidak bisa mengubah role diri sendiri
- Melihat statistik lengkap di dashboard
- Akses ke halaman "Kelola User"

### **2. User** 👤
- Akses ke fitur buku (Create, Read, Update, Delete)
- Melihat halaman Books
- Melihat dashboard dengan statistik dasar
- Tidak bisa mengakses halaman admin
- Tidak bisa mengelola user lain

---

## 🔐 Database Schema

### Tabel `users` - Kolom Baru Added:
```sql
ALTER TABLE users ADD COLUMN role ENUM('admin', 'user') DEFAULT 'user' AFTER email;
```

---

## 🛣️ Routes

### Public Routes (Guest)
```
GET  /login                      → AuthController@showLogin
POST /login                      → AuthController@login
GET  /register                   → AuthController@showRegister
POST /register                   → AuthController@register (dengan pilihan role)
```

### Protected Routes (Authenticated)
```
GET  /logout                     → AuthController@logout
GET  /dashboard                  → Home page
GET  /books                      → BookController@index
GET  /books/create               → BookController@create
POST /books                      → BookController@store
GET  /books/{id}                 → BookController@show
GET  /books/{id}/edit            → BookController@edit
PUT  /books/{id}                 → BookController@update
DELETE /books/{id}               → BookController@destroy
```

### Admin-Only Routes (Middleware: admin)
```
GET    /admin/users              → UserController@index (Kelola User)
GET    /admin/users/{id}/edit    → UserController@edit (Edit Role)
PUT    /admin/users/{id}         → UserController@update (Update Role)
DELETE /admin/users/{id}         → UserController@destroy (Delete User)
```

---

## 👥 Default Test Accounts

Setelah `php artisan db:seed`, tersedia 2 akun:

### Admin Account
```
Email:    admin@example.com
Password: password
Role:     Admin
```

### User Account
```
Email:    test@example.com
Password: password
Role:     User
```

---

## 📂 File yang Diubah/Ditambah

### ✨ File Baru
- `app/Http/Controllers/UserController.php` - Management user
- `app/Http/Middleware/IsAdmin.php` - Middleware untuk protect admin routes
- `database/migrations/2026_04_06_000003_add_role_to_users_table.php` - Add role column
- `resources/views/admin/users/index.blade.php` - Daftar user
- `resources/views/admin/users/edit.blade.php` - Edit role user

### 🔄 File Dimodifikasi
- `app/Models/User.php` - Tambah 'role' ke fillable
- `app/Http/Controllers/AuthController.php` - Tambah role di register
- `bootstrap/app.php` - Register middleware 'admin'
- `routes/web.php` - Tambah admin routes
- `resources/views/auth/register.blade.php` - Tambah field pilih role
- `resources/views/layouts/app.blade.php` - Tampilan role di navbar + link admin
- `resources/views/dashboard.blade.php` - Dashboard berbeda untuk admin/user
- `database/seeders/DatabaseSeeder.php` - Create admin & user by default

---

## 🔧 Middleware Registration

Di `bootstrap/app.php`:

```php
->withMiddleware(function (Middleware $middleware): void {
    $middleware->alias([
        'admin' => \App\Http\Middleware\IsAdmin::class,
    ]);
})
```

Middleware ini mengecek apakah user yang login adalah admin, jika tidak redirect ke dashboard dengan pesan error.

---

## 🎨 UI Features

### Navigation Bar
- Menampilkan nama user
- Badge role (👑 Admin atau 👤 User)
- Admin bisa klik "Kelola User" di navbar

### Register Form
Sekarang ada dropdown untuk memilih:
- User Biasa
- Admin

### Dashboard
Berbeda tampilan untuk Admin:
- Admin: Melihat Total User & User Admin card tambahan
- User: Hanya melihat Total Buku & Stok

### User Management Page (Admin Only)
- Tabel semua user dengan role
- Edit role user
- Delete user
- Proteksi: Admin tidak bisa edit/delete diri sendiri

---

## 🛡️ Security Features

1. **Middleware Protection** - Hanya admin yang bisa akses `/admin/*`
2. **Self-Protection** - Admin tidak bisa ubah/hapus akun diri sendiri
3. **Role Validation** - Validasi role harus 'admin' atau 'user'
4. **CSRF Protection** - Semua form protected dengan CSRF token
5. **Authorization** - Cek di controller apakah user current = user yang ingin diubah

---

## 📋 Validasi Register

```php
'name' => 'required|string|max:255',
'email' => 'required|email|unique:users',
'password' => 'required|min:6|confirmed',
'role' => 'required|in:admin,user',  // NEW
```

---

## 💡 Penggunaan

### Cara Login sebagai Admin
1. Buka `/register`
2. Isi form dengan data:
   - Nama: Admin Baru
   - Email: admin_baru@example.com
   - Password: password123
   - Password Confirmation: password123
   - **Pilih: Admin**
3. Click register → otomatis login
4. Akses `/admin/users` untuk kelola user

### Cara Login sebagai User
1. Sama seperti admin, tapi pilih "User Biasa" di dropdown role
2. User tidak akan melihat menu "Kelola User" di navbar
3. User tidak bisa akses `/admin/*`

---

**Last Updated:** April 6, 2026
