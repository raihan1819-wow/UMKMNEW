# Sistem Manajemen UMKM & Produk Lokal

Sistem berbasis web untuk membantu pendataan dan promosi UMKM beserta produk lokal, dibangun dengan Laravel 12.

## Fitur Utama

### 🏪 Manajemen UMKM
- CRUD data UMKM (nama, alamat, kontak, deskripsi, logo)
- Status aktif/nonaktif

### 📦 Manajemen Produk
- CRUD produk lokal dengan relasi ke UMKM
- Multi-foto dengan validasi (max 2MB per foto)
- Harga dan stok

### 🏷️ Kategori Produk
- Pengelolaan kategori
- Setiap produk dapat memiliki multiple kategori (many-to-many)

### 🔍 Pencarian Produk
- Cari berdasarkan nama produk
- Filter berdasarkan kategori dan UMKM
- Sorting berdasarkan harga dan tanggal

### 📊 Dashboard Admin
- Statistik jumlah UMKM, produk, dan kategori
- Data UMKM dan produk terbaru
- Akses penuh ke seluruh fitur

### 🔐 Autentikasi
- **Admin**: Akses penuh ke seluruh data dan fitur
- **Pemilik UMKM**: Hanya mengelola UMKM dan produk miliknya sendiri

## Teknologi

- **Backend**: Laravel 12
- **Database**: SQLite (default) / MySQL
- **Frontend**: Blade Templates + Vanilla CSS
- **Design**: Dark theme dengan glassmorphism

## Instalasi

### 1. Clone Repository
```bash
cd "c:\Users\ahmad\OneDrive\Desktop\file dokumen tugas\UMKMNEW"
```

### 2. Install Dependencies
```bash
composer install
```

### 3. Konfigurasi Environment
```bash
copy .env.example .env
php artisan key:generate
```

### 4. Database
Aplikasi menggunakan SQLite secara default. File database akan otomatis dibuat.

Jika ingin menggunakan MySQL, ubah konfigurasi di file `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=umkm_db
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Migrasi & Seed Database
```bash
php artisan migrate --seed
```

### 6. Link Storage
```bash
php artisan storage:link
```

### 7. Jalankan Server
```bash
php artisan serve
```

Buka http://localhost:8000 di browser.

## Default Login

### Admin
- **Email**: admin@admin.com
- **Password**: password

### Pemilik UMKM (Sample)
- **Email**: owner@example.com
- **Password**: password

Atau:
- **Email**: siti@example.com
- **Password**: password

## Struktur Database

```
users
├── id
├── name
├── email
├── password
├── role (admin / umkm_owner)
└── timestamps

umkms
├── id
├── user_id (FK → users)
├── nama_usaha
├── alamat
├── telepon
├── email
├── deskripsi
├── logo
├── is_active
└── timestamps

categories
├── id
├── nama_kategori
├── slug
├── deskripsi
└── timestamps

products
├── id
├── umkm_id (FK → umkms)
├── nama_produk
├── deskripsi
├── harga
├── stok
├── is_active
└── timestamps

category_product (pivot)
├── category_id (FK)
└── product_id (FK)

product_photos
├── id
├── product_id (FK → products)
├── photo_path
├── is_primary
└── timestamps
```

## Screenshot

Setelah berhasil install, kunjungi:
- **Landing Page**: http://localhost:8000
- **Login**: http://localhost:8000/login
- **Register UMKM**: http://localhost:8000/register
- **Admin Dashboard**: http://localhost:8000/admin/dashboard
- **Owner Dashboard**: http://localhost:8000/owner/dashboard

## Lisensi

MIT License
