# REST API Province, City, and District

Project ini dibuat untuk memenuhi Tugas Pemrograman Web Service menggunakan Laravel 13.

## Identitas Mahasiswa

- **Nama:** Alvin Jatmiko
- **NIM:** 24010110089
- **Nomor Provinsi:** (89 mod 38) + 1 = 14
- **Provinsi:** DI Yogyakarta
- **Kode Provinsi:** DIY

## Teknologi

- Laravel 13
- PHP
- MySQL / MariaDB
- REST API
- Postman

## Fitur API

Project menyediakan REST API untuk mengelola data Province, City, dan District.

### 1. Province

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/provinces` | Menampilkan semua provinsi |
| POST | `/api/provinces` | Menambahkan provinsi |
| GET | `/api/provinces/{province}` | Detail provinsi |
| PUT/PATCH | `/api/provinces/{province}` | Mengubah provinsi |
| DELETE | `/api/provinces/{province}` | Menghapus provinsi |

### 2. City

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/cities` | Menampilkan semua kota/kabupaten |
| POST | `/api/cities` | Menambahkan kota/kabupaten |
| GET | `/api/cities/{city}` | Detail kota/kabupaten |
| PUT/PATCH | `/api/cities/{city}` | Mengubah kota/kabupaten |
| DELETE | `/api/cities/{city}` | Menghapus kota/kabupaten |
| GET | `/api/provinces/{province}/cities` | Menampilkan kota berdasarkan provinsi |

### 3. District

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/districts` | Menampilkan semua kecamatan |
| POST | `/api/districts` | Menambahkan kecamatan |
| GET | `/api/districts/{district}` | Detail kecamatan |
| PUT/PATCH | `/api/districts/{district}` | Mengubah kecamatan |
| DELETE | `/api/districts/{district}` | Menghapus kecamatan |
| GET | `/api/cities/{city}/districts` | Menampilkan kecamatan berdasarkan kota/kabupaten |

## Menjalankan Project

1. Clone repository:
   ```bash
   git clone https://github.com/alvinjatmiko42-bot/pws-24010110089.git
   ```

2. Masuk ke folder project:
   ```bash
   cd pws-24010110089
   ```

3. Install dependencies:
   ```bash
   composer install
   ```

4. Salin `.env.example` menjadi `.env`, lalu sesuaikan konfigurasi database.

5. Generate application key:
   ```bash
   php artisan key:generate
   ```

6. Jalankan migration dan seeder:
   ```bash
   php artisan migrate --seed
   ```

7. Jalankan server:
   ```bash
   php artisan serve
   ```

API dapat diakses melalui:
`http://127.0.0.1:8000/api`

## Catatan

- Data City dan District menggunakan relasi dengan tabel induknya.
- Data ditampilkan menggunakan pagination sebanyak 10 data per halaman.
- Penghapusan data menggunakan Soft Delete.
- Province tidak dapat dihapus jika masih memiliki City.
- City tidak dapat dihapus jika masih memiliki District.
- Validasi diterapkan pada proses POST, PUT, dan PATCH.
