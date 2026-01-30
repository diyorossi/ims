# 🚀 Quick Start Guide

## Instalasi Cepat

### 1️⃣ Install Dependencies
```bash
composer install
```

### 2️⃣ Setup Environment
```bash
cp .env.example .env
php artisan key:generate
```

### 3️⃣ Konfigurasi Database
Edit file `.env`:
```env
DB_DATABASE=image_management
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 4️⃣ Buat Database
```sql
CREATE DATABASE image_management;
```

### 5️⃣ Migrasi & Seed
```bash
php artisan migrate
php artisan db:seed
php artisan storage:link
```

### 6️⃣ Install Frontend
```bash
npm install
npm run dev
```

### 7️⃣ Jalankan Server
```bash
php artisan serve
```

## 🔐 Login

Buka browser: **http://localhost:8000**

**Master Account:**
- Email: `master@example.com`
- Password: `password`

## 📸 Cara Upload Gambar

1. Login dengan akun master atau admin
2. Klik menu **"Images"**
3. Klik tombol **"Upload New Image"**
4. Pilih gambar (JPG, PNG, GIF, atau WebP)
5. Klik **"Upload Image"**
6. Gambar akan muncul di gallery dengan URL publik

## 🔗 Copy Link Gambar

Di halaman gallery, setiap gambar memiliki:
- **Input box** dengan URL publik
- Tombol **"Copy"** untuk copy URL ke clipboard
- URL dapat diakses tanpa login!

## 👥 Cara Buat User Baru (Master Only)

1. Login sebagai Master
2. Klik menu **"Users"**
3. Klik **"Create New User"**
4. Isi form (Name, Email, Password)
5. User baru akan memiliki role "Admin"

## 🎯 Perbedaan Role

### Master
- ✅ Upload & delete semua gambar
- ✅ Manage users (create, edit, delete)
- ✅ Akses penuh ke semua fitur

### Admin
- ✅ Upload gambar
- ✅ Delete gambar sendiri saja
- ❌ Tidak bisa manage users

## 📁 Struktur Folder Upload

Gambar tersimpan di:
```
storage/app/public/images/
```

Akses publik via:
```
http://localhost:8000/cdn/{filename}
```

## 🛠️ Troubleshooting

### Gambar tidak muncul?
```bash
php artisan storage:link
```

### Cache error?
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### Permission error?
```bash
chmod -R 775 storage bootstrap/cache
```

## 📚 Dokumentasi Lengkap

Lihat **README.md** untuk dokumentasi lengkap dan detail teknis.

---

**Selamat menggunakan Image Management System! 🎉**
