# Panduan Manajemen Role

## Ringkasan Perubahan

Sistem manajemen user telah ditingkatkan dengan fitur manajemen role yang fleksibel. Sekarang Anda dapat:

✅ Memilih role saat menambahkan user (tidak otomatis admin)  
✅ Mengelola role dengan mudah (tambah, edit, hapus)  
✅ Menambahkan role baru tanpa batas  
✅ Default role: Master dan Admin  

## Cara Menggunakan

### 1. Jalankan Migrasi Database

**PENTING:** Sistem membutuhkan PHP 8.2 atau lebih tinggi. Gunakan salah satu cara berikut:

#### Dengan Docker:
```bash
docker-compose exec app php artisan migrate:fresh --seed
```

#### Dengan PHP CLI (pastikan PHP 8.2+):
```bash
php artisan migrate:fresh --seed
```

### 2. Login Sebagai Master User

- **Email:** master@example.com
- **Password:** password

### 3. Kelola Role

#### Menambah Role Baru:
1. Klik menu **"Roles"** di navigasi
2. Klik tombol **"Add Role"**
3. Isi nama role (contoh: Editor, Viewer, Manager, dll)
4. Isi deskripsi (opsional)
5. Klik **"Create Role"**

#### Mengedit Role:
1. Buka menu **"Roles"**
2. Klik tombol **Edit** pada role yang ingin diubah
3. **Catatan:** Role "Master" tidak bisa diedit untuk keamanan

#### Menghapus Role:
1. Buka menu **"Roles"**
2. Klik tombol **Delete** pada role yang ingin dihapus
3. **Batasan:** 
   - Role "Master" dan "Admin" tidak bisa dihapus (role sistem)
   - Role yang masih memiliki user tidak bisa dihapus

### 4. Mengelola User dengan Role

#### Menambah User:
1. Klik menu **"Users"** di navigasi
2. Klik tombol **"Add User"**
3. Isi data user (nama, email, password)
4. **Pilih Role** dari dropdown (Master tidak tersedia untuk keamanan)
5. Klik **"Create User"**

#### Mengubah Role User:
1. Buka menu **"Users"**
2. Klik tombol **Edit** pada user yang ingin diubah
3. Ubah pilihan di dropdown **"User Role"**
4. Klik **"Update User"**
5. **Catatan:** User dengan role Master tidak bisa diedit

## Struktur Database

### Tabel: `roles`
| Field | Type | Description |
|-------|------|-------------|
| id | bigint | Primary key |
| name | varchar | Nama role (contoh: Admin, Editor) |
| slug | varchar | Slug unik untuk identifikasi (contoh: admin, editor) |
| description | text | Deskripsi role (opsional) |
| created_at | timestamp | Waktu dibuat |
| updated_at | timestamp | Waktu diupdate |

### Tabel: `users` (perubahan)
- Field `role` (enum) **DIHAPUS**
- Field `role_id` (foreign key) **DITAMBAHKAN**
- Relasi: `users.role_id` → `roles.id`

## Fitur Keamanan

### Role Master:
- ✅ Dapat mengelola semua role
- ✅ Dapat mengelola semua user
- ❌ Tidak bisa diedit atau dihapus
- ❌ Tidak bisa di-assign ke user baru
- ❌ Tidak muncul di dropdown saat create/edit user

### Role Admin:
- ✅ Dapat di-assign ke user
- ✅ Dapat diedit (nama dan deskripsi)
- ❌ Tidak bisa dihapus (role sistem)

### Role Custom (User-defined):
- ✅ Dapat dibuat tanpa batas
- ✅ Dapat diedit
- ✅ Dapat dihapus (jika tidak ada user yang menggunakan)
- ✅ Dapat di-assign ke user

## File yang Dimodifikasi/Dibuat

### Models:
- ✅ `app/Models/Role.php` (BARU)
- ✅ `app/Models/User.php` (DIUBAH - tambah relasi role)

### Controllers:
- ✅ `app/Http/Controllers/RoleController.php` (BARU)
- ✅ `app/Http/Controllers/UserController.php` (DIUBAH - handle role_id)
- ✅ `app/Http/Controllers/HomeController.php` (DIUBAH - query role)

### Migrations:
- ✅ `database/migrations/2026_01_30_062336_create_roles_table.php` (BARU)
- ✅ `database/migrations/2026_01_30_062337_modify_users_table_for_role_id.php` (BARU)

### Seeders:
- ✅ `database/seeders/RoleSeeder.php` (BARU)
- ✅ `database/seeders/MasterUserSeeder.php` (DIUBAH)
- ✅ `database/seeders/DatabaseSeeder.php` (DIUBAH)

### Views:
- ✅ `resources/views/roles/index.blade.php` (BARU)
- ✅ `resources/views/roles/create.blade.php` (BARU)
- ✅ `resources/views/roles/edit.blade.php` (BARU)
- ✅ `resources/views/users/create.blade.php` (DIUBAH - tambah dropdown role)
- ✅ `resources/views/users/edit.blade.php` (DIUBAH - tambah dropdown role)
- ✅ `resources/views/users/index.blade.php` (DIUBAH - tampilkan nama role)
- ✅ `resources/views/home.blade.php` (DIUBAH - tampilkan nama role)
- ✅ `resources/views/layouts/app.blade.php` (DIUBAH - tambah menu Roles)

### Routes:
- ✅ `routes/web.php` (DIUBAH - tambah role routes)

## Contoh Penggunaan

### Skenario 1: Menambah Role "Editor"
1. Login sebagai Master
2. Menu **Roles** → **Add Role**
3. Nama: `Editor`
4. Deskripsi: `User yang dapat mengedit konten tetapi tidak dapat menghapus`
5. Klik **Create Role**

### Skenario 2: Membuat User dengan Role Editor
1. Menu **Users** → **Add User**
2. Nama: `John Doe`
3. Email: `john@example.com`
4. Password: `password123`
5. Role: Pilih **Editor** dari dropdown
6. Klik **Create User**

### Skenario 3: Mengubah Role User
1. Menu **Users** → Klik **Edit** pada user
2. Ubah dropdown **User Role** ke role yang diinginkan
3. Klik **Update User**

## Troubleshooting

### Error: "Composer detected issues in your platform"
**Solusi:** Gunakan PHP 8.2 atau lebih tinggi. Jika menggunakan Docker, pastikan container menggunakan PHP 8.2+.

### Error: "Cannot create master user"
**Solusi:** Ini adalah fitur keamanan. Role Master hanya untuk user system dan tidak bisa dibuat melalui UI.

### Error: "Cannot delete role with assigned users"
**Solusi:** Ubah role dari semua user yang menggunakan role tersebut terlebih dahulu, baru hapus rolenya.

## API Methods (untuk Developer)

### User Model:
```php
// Cek apakah user adalah Master
$user->isMaster(); // boolean

// Cek apakah user adalah Admin
$user->isAdmin(); // boolean

// Cek apakah user memiliki role tertentu
$user->hasRole('editor'); // boolean

// Akses role
$user->role; // Role object
$user->role->name; // string
$user->role->slug; // string
```

### Role Model:
```php
// Ambil semua user dengan role ini
$role->users; // Collection

// Hitung jumlah user
$role->users()->count(); // int
```

## Kesimpulan

Sistem manajemen role telah berhasil diimplementasikan dengan fitur:
- ✅ Flexible role management (tambah/edit/hapus role)
- ✅ Role selection saat create/edit user
- ✅ Protected system roles (Master & Admin)
- ✅ Keamanan penuh untuk mencegah manipulasi Master role
- ✅ User-friendly interface dengan Bootstrap styling

Untuk pertanyaan lebih lanjut, silakan hubungi administrator sistem.
