# Aplikasi Content Management System (CMS)

Aplikasi website sederhana dengan fitur lengkap untuk mengelola konten dengan multi-role user (Admin & User).

## 📋 Fitur

### Autentikasi
- ✅ Login dan Register
- ✅ Multi-role (Admin & User)
- ✅ Session management
- ✅ Password hashing

### Fitur Admin
- ✅ Dashboard dengan statistik
- ✅ CRUD Konten (Create, Read, Update, Delete)
- ✅ Melihat semua konten yang ada
- ✅ Mengelola konten

### Fitur User
- ✅ Halaman beranda dengan daftar konten
- ✅ Membaca konten detail
- ✅ Mengomentari konten
- ✅ Menambahkan konten ke favorit
- ✅ Melihat daftar konten favorit

## 🛠️ Teknologi

- **Backend**: PHP (Native)
- **Database**: MySQL
- **Frontend**: HTML, CSS (Custom)

## 📁 Struktur Folder

```
BNSP/
├── admin/
│   ├── dashboard.php       # Dashboard admin
│   ├── add_content.php     # Tambah konten
│   ├── edit_content.php    # Edit konten
│   └── delete_content.php  # Hapus konten
├── user/
│   ├── index.php           # Beranda user
│   ├── view_content.php    # Detail konten
│   ├── favorites.php       # Daftar favorit
│   └── toggle_favorite.php # Toggle favorit
├── config.php              # Konfigurasi database
├── login.php               # Halaman login
├── register.php            # Halaman register
├── logout.php              # Proses logout
├── style.css               # Stylesheet
├── database.sql            # Database schema
├── index.php               # Redirect ke login
└── README.md               # Dokumentasi
```

## 🚀 Cara Instalasi

### 1. Persiapan Environment
Pastikan Anda memiliki:
- **XAMPP** / **WAMP** / **LAMP** (PHP 7.4+ dan MySQL)
- Web browser

### 2. Setup Database

1. Buka **phpMyAdmin** (http://localhost/phpmyadmin)
2. Buat database baru atau import file `database.sql`:
   - Klik tab **SQL**
   - Copy paste isi file `database.sql`
   - Klik **Go**

### 3. Konfigurasi Database

Edit file `config.php` jika diperlukan:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'cms_app');
```

### 4. Jalankan Aplikasi

1. Copy folder project ke `htdocs` (untuk XAMPP) atau `www` (untuk WAMP)
2. Start Apache dan MySQL dari XAMPP/WAMP Control Panel
3. Buka browser dan akses: `http://localhost/BNSP/`

## 👤 Akun Demo

### Admin
- **Username**: `admin`
- **Password**: `password`

### User
- **Username**: `user`
- **Password**: `password`

## 📊 Struktur Database

### Tabel `users`
- id (PRIMARY KEY)
- username (UNIQUE)
- email (UNIQUE)
- password (HASHED)
- role (admin/user)
- created_at

### Tabel `content`
- id (PRIMARY KEY)
- title
- description
- body
- image
- created_by (FOREIGN KEY -> users.id)
- created_at
- updated_at

### Tabel `comments`
- id (PRIMARY KEY)
- content_id (FOREIGN KEY -> content.id)
- user_id (FOREIGN KEY -> users.id)
- comment
- created_at

### Tabel `favorites`
- id (PRIMARY KEY)
- user_id (FOREIGN KEY -> users.id)
- content_id (FOREIGN KEY -> content.id)
- created_at
- UNIQUE(user_id, content_id)

## 🔐 Keamanan

- ✅ Password di-hash menggunakan `password_hash()`
- ✅ Input di-sanitize untuk mencegah SQL injection
- ✅ Session-based authentication
- ✅ Role-based access control
- ✅ XSS protection dengan `htmlspecialchars()`

## 📱 Fitur Tambahan

- Responsive design (mobile-friendly)
- Clean dan modern UI
- Real-time statistics untuk admin
- Comment system
- Favorite system
- User-friendly alerts dan notifications

## 🔄 Alur Aplikasi

1. User mengakses aplikasi → Redirect ke login
2. User login dengan credentials
3. Sistem cek role:
   - **Admin** → Dashboard admin (kelola konten)
   - **User** → Beranda user (lihat konten)
4. User bisa:
   - Membaca konten
   - Menambah komentar
   - Menambah/hapus favorit
5. Admin bisa:
   - Create, Read, Update, Delete konten
   - Melihat statistik

## 📝 Catatan

- Pastikan ekstensi `mysqli` aktif di PHP
- Untuk production, gunakan HTTPS
- Ganti password default admin setelah instalasi
- Backup database secara berkala

## 🐛 Troubleshooting

### Error "Connection failed"
- Cek apakah MySQL sudah running
- Pastikan kredensial database benar di `config.php`

### Error "Session already started"
- Clear browser cache dan cookies
- Restart Apache server

### Halaman blank / white screen
- Enable error reporting dengan menambahkan di `config.php`:
  ```php
  ini_set('display_errors', 1);
  error_reporting(E_ALL);
  ```

## 📧 Kontak

Jika ada pertanyaan atau issue, silakan hubungi developer.

---

**Developed with ❤️ for BNSP**
