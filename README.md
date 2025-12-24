# UMKM Management System

Sistem manajemen UMKM dan produk lokal berbasis web menggunakan Laravel 12.

## Fitur Utama

- ✅ **Manajemen Data UMKM** - CRUD lengkap untuk data UMKM
- ✅ **Manajemen Produk** - CRUD produk dengan relasi UMKM
- ✅ **Kategori Produk** - Pengelolaan kategori dengan relasi many-to-many
- ✅ **Upload Foto Produk** - Multiple foto dengan validasi tipe dan ukuran
- ✅ **Pencarian Produk** - Filter berdasarkan nama, kategori, UMKM, harga
- ✅ **Dashboard Admin** - Statistik dan chart dengan akses penuh
- ✅ **Dashboard UMKM Owner** - Akses terbatas ke data sendiri
- ✅ **Autentikasi** - Login & Register dengan role-based access

## Persyaratan Sistem

- PHP >= 8.2
- Composer
- MySQL / MariaDB / SQLite
- Node.js (optional, untuk asset compilation)

## Instalasi

### 1. Clone Repository

```bash
git clone <repository-url>
cd UMKMNEW
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Konfigurasi Environment

```bash
cp .env.example .env
php artisan key:generate
```

Edit file `.env` dan sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=umkm_db
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Jalankan Migrasi & Seeder

```bash
php artisan migrate --seed
```

### 5. Storage Link

```bash
php artisan storage:link
```

### 6. Jalankan Server

```bash
php artisan serve
```

Akses aplikasi di: http://localhost:8000

## Akun Demo

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@umkm.test | password |
| UMKM Owner | budi@umkm.test | password |
| UMKM Owner | siti@umkm.test | password |

## Struktur Database

```
users
├── id
├── name
├── email
├── password
├── role (admin / umkm_owner)
└── timestamps

umkm
├── id
├── user_id (FK)
├── name, slug, address
├── phone, email, description
├── logo, is_active
└── timestamps

categories
├── id
├── name, slug
├── description, icon
└── timestamps

products
├── id
├── umkm_id (FK)
├── name, slug, description
├── price, stock, is_active
└── timestamps

category_product (pivot)
├── product_id (FK)
└── category_id (FK)

product_images
├── id
├── product_id (FK)
├── image_path
├── is_primary, sort_order
└── timestamps
```

## Screenshot

### Homepage
![Homepage](/screenshots/home.png)

### Admin Dashboard
![Admin Dashboard](/screenshots/admin-dashboard.png)

### UMKM Owner Dashboard
![Owner Dashboard](/screenshots/owner-dashboard.png)

## Teknologi

- **Framework**: Laravel 12
- **Database**: MySQL
- **CSS**: Custom CSS (No Framework)
- **Icons**: Remix Icon
- **Charts**: Chart.js
- **Fonts**: Inter (Google Fonts)

## Lisensi

MIT License
