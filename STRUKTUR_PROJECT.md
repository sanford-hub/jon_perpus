# 📂 Struktur File Sistem Perpustakaan

## File yang Telah Dibuat/Dimodifikasi

### 📱 Controllers
```
app/Http/Controllers/
├── BookController.php           ✨ BARU - CRUD buku
└── AuthController.php           ✨ BARU - Login, Register, Logout
```

### 🎨 Views (Blade Templates)
```
resources/views/
├── layouts/
│   └── app.blade.php           ✨ BARU - Master layout
├── auth/
│   ├── login.blade.php         ✨ BARU - Form login
│   └── register.blade.php      ✨ BARU - Form register
├── books/
│   ├── index.blade.php         ✨ BARU - Daftar buku
│   ├── create.blade.php        ✨ BARU - Form tambah buku
│   ├── edit.blade.php          ✨ BARU - Form edit buku
│   └── show.blade.php          ✨ BARU - Detail buku
├── dashboard.blade.php         ✨ BARU - Dashboard
└── welcome_new.blade.php       ✨ BARU - Home page baru
```

### 📊 Models
```
app/Models/
├── User.php                    ✅ Sudah ada
└── Book.php                    ✨ BARU - Model buku
```

### 🗄️ Database
```
database/
├── migrations/
│   ├── 0001_01_01_000000_create_users_table.php         ✅ Sudah ada
│   ├── 0001_01_01_000001_create_cache_table.php         ✅ Sudah ada
│   ├── 0001_01_01_000002_create_jobs_table.php          ✅ Sudah ada
│   └── 2026_04_06_000000_create_books_table.php         ✨ BARU
├── seeders/
│   ├── DatabaseSeeder.php                              🔄 DIMODIFIKASI
│   └── BookSeeder.php                                  ✨ BARU - Data sampel buku
```

### 🛣️ Routes
```
routes/
└── web.php                     🔄 DIMODIFIKASI - Tambahan route auth & books
```

### 📄 Dokumentasi
```
Root Folder/
├── PANDUAN_SISTEM.md           ✨ BARU - Panduan lengkap
├── QUICK_START.md              ✨ BARU - Panduan cepat
└── STRUKTUR_PROJECT.md         ✨ BARU - File ini
```

---

## 🗂️ Struktur Database

### Tabel: `users` (sudah ada)
```sql
CREATE TABLE users (
    id BIGINT PRIMARY KEY,
    name VARCHAR(255),
    email VARCHAR(255) UNIQUE,
    email_verified_at TIMESTAMP,
    password VARCHAR(255),
    remember_token VARCHAR(100),
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

### Tabel: `books` (BARU)
```sql
CREATE TABLE books (
    id BIGINT PRIMARY KEY,
    title VARCHAR(255),
    author VARCHAR(255),
    description TEXT,
    isbn VARCHAR(255) UNIQUE,
    year_published INT,
    quantity INT DEFAULT 1,
    publisher VARCHAR(255),
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

### Tabel: `sessions` (untuk session driver)
```sql
CREATE TABLE sessions (
    id VARCHAR(255) PRIMARY KEY,
    user_id BIGINT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    payload LONGLONGTEXT,
    last_activity INT,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
```

---

## 🔄 Alur Data

### Authentication Flow
```
User visits /register
    ↓
Submit form → AuthController@register
    ↓
Validate & Create User
    ↓
Auto-login & Redirect to /dashboard
    ↓
User session simpan di database
```

### CRUD Flow
```
/books → BookController@index
    ↓ (View all books)

/books/create → BookController@create
    ↓ (Show form)
    ↓
POST /books → BookController@store
    ↓ (Save to database)
    ↓
Redirect to /books with success message

/books/{id} → BookController@show (View detail)
/books/{id}/edit → BookController@edit (Edit form)
PUT /books/{id} → BookController@update (Save changes)
DELETE /books/{id} → BookController@destroy (Delete)
```

---

## 🎯 Class & Method Reference

### AuthController
```php
- showLogin()      → Route: /login (GET)
- login()          → Route: /login (POST)
- showRegister()   → Route: /register (GET)
- register()       → Route: /register (POST)
- logout()         → Route: /logout (GET)
```

### BookController (RESTful)
```php
- index()          → Route: /books (GET)
- create()         → Route: /books/create (GET)
- store()          → Route: /books (POST)
- show($book)      → Route: /books/{id} (GET)
- edit($book)      → Route: /books/{id}/edit (GET)
- update()         → Route: /books/{id} (PUT)
- destroy()        → Route: /books/{id} (DELETE)
```

### Book Model
```php
protected $fillable = [
    'title',
    'author',
    'description',
    'isbn',
    'year_published',
    'quantity',
    'publisher',
];
```

---

## 🔐 Middleware & Protection

| Route | Middleware | Deskripsi |
|-------|-----------|-----------|
| `/books*` | auth | Hanya user yang login |
| `/dashboard` | auth | Hanya user yang login |
| `/login` | guest | Redirect ke dashboard jika sudah login |
| `/register` | guest | Redirect ke dashboard jika sudah login |
| `/logout` | auth | Hanya untuk user yang login |

---

## 📝 Validation Rules

### Register
```
name: required|string|max:255
email: required|email|unique:users
password: required|min:6|confirmed
```

### Create Book
```
title: required|string|max:255
author: required|string|max:255
description: nullable|string
isbn: required|string|unique:books
year_published: required|integer|min:1000|max:2026
quantity: required|integer|min:1
publisher: required|string|max:255
```

### Update Book
```
(sama seperti Create, tapi ISBN exclude current record)
```

---

## 🎨 Styling

Semua styling menggunakan **inline CSS** untuk kemudahan dan tidak perlu compile:
- Responsive design dengan CSS Grid & Flexbox
- Color scheme: Blue (#1e40af) sebagai primary
- Clean dan modern UI

---

## 🧪 Testing Data

Jika menjalankan `php artisan db:seed`, akan membuat:
- 1 test user (test@example.com / password)
- 10 contoh buku dengan data lengkap

---

**Last Updated:** April 6, 2026
