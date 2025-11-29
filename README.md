# 🏢 Sistem Absensi Diskominfo

Aplikasi web untuk manajemen absensi karyawan Diskominfo dengan fitur lengkap: absensi masuk/keluar, sakit/izin, admin dashboard, dan laporan harian.

**Status**: ✅ Fully Functional | **Version**: 1.0.0 | **Tech Stack**: Laravel 11, MySQL, Bootstrap 5

---

## 📋 Daftar Isi

1. [Deskripsi Sistem](#deskripsi-sistem)
2. [Fitur Utama](#fitur-utama)
3. [Setup & Instalasi](#setup--instalasi)
4. [Struktur Database (ERD)](#struktur-database)
5. [Arsitektur Sistem (UML)](#arsitektur-sistem)
6. [Panduan Penggunaan](#panduan-penggunaan)
7. [API Documentation](#api-documentation)
8. [Troubleshooting](#troubleshooting)

---

## 🎯 Deskripsi Sistem

Sistem Absensi Diskominfo adalah aplikasi berbasis web yang dirancang untuk:
- ✅ Mencatat kehadiran karyawan dengan status otomatis (Hadir/Terlambat)
- ✅ Mengelola cuti, sakit, dan izin
- ✅ Menampilkan dashboard real-time untuk admin
- ✅ Membuat laporan absensi otomatis
- ✅ Mendukung multi-departemen dengan kontrol akses

**Live Demo**: Akses melalui `http://localhost:8000`

---

## ✨ Fitur Utama

### 🔐 Fitur Karyawan
- ✅ Login dengan email & password
- ✅ Dashboard pribadi dengan profil
- ✅ **Absen Hadir** (sebelum 08:00 = Hadir, sesudah 08:00 = Terlambat)
- ✅ **Absen Pulang** (minimal 16:50 WIB)
- ✅ **Kirim Keterangan Sakit/Izin** dengan alasan
- ✅ Riwayat absensi harian real-time

### 👨‍💼 Fitur Admin
- ✅ Dashboard dengan statistik harian
- ✅ 3 Section: Hadir/Terlambat, Sakit, Izin
- ✅ Manajemen Data Karyawan (CRUD)
- ✅ Manajemen Departemen/Bidang
- ✅ Laporan Sakit & Izin dengan detail keterangan
- ✅ Kontrol pembatasan akses per departemen

### 🤖 Fitur Sistem
- ✅ **Auto Status Absensi**: Sistem otomatis tentukan Hadir/Terlambat
- ✅ **Auto "Tidak Hadir"**: Jam 17:00 WIB otomatis buat record untuk yg tidak absen
- ✅ **Timezone**: Asia/Jakarta (WIB)
- ✅ **Validasi Ketat**: Mencegah duplikasi & abuse
- ✅ **Session Management**: Login dengan guard kustom

---

## 🚀 Setup & Instalasi

### Prerequisites
- PHP 8.2+
- MySQL 8.0+
- Composer
- Node.js & npm (optional, untuk asset compilation)

### Langkah 1: Clone & Setup

```bash
# Clone repository
git clone <repo-url> Azwar-Absen
cd Azwar-Absen

# Install dependencies
composer install

# Copy .env file
cp .env.example .env

# Generate app key
php artisan key:generate
```

### Langkah 2: Database Configuration

Edit `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=azwar_absen
DB_USERNAME=root
DB_PASSWORD=

APP_TIMEZONE=Asia/Jakarta
```

### Langkah 3: Database Setup

```bash
# Create database
mysql -u root -e "CREATE DATABASE azwar_absen;"

# Run migrations & seeder
php artisan migrate:fresh --seed

# Create storage symlink
php artisan storage:link
```

### Langkah 4: Jalankan Server

```bash
# Start development server
php artisan serve

# Terminal lain: Setup scheduler (untuk auto tidak hadir)
php artisan schedule:work
```

Akses di: `http://127.0.0.1:8000`

---

## 📊 Struktur Database

### Entity Relationship Diagram (ERD)

Lihat file lengkap: **[ERD.md](./ERD.md)**

```
BIDANG (1) ──→ (Many) KARYAWAN (1) ──→ (Many) ABSENSI
```

#### Tabel KARYAWAN
| Field | Type | Nullable | Unique |
|-------|------|----------|--------|
| id | BigInt | ✗ | PK |
| nama | String(255) | ✗ | |
| email | String(255) | ✗ | ✓ |
| nip | String(255) | ✗ | ✓ |
| jabatan | String(255) | ✗ | |
| password | String(255) | ✗ | |
| foto | String(255) | ✓ | |
| bidang_id | BigInt (FK) | ✗ | |
| role | Enum('admin','user') | ✗ | |

#### Tabel ABSENSI
| Field | Type | Nullable | Default |
|-------|------|----------|---------|
| id | BigInt | ✗ | PK |
| karyawan_id | BigInt (FK) | ✗ | |
| waktu_absen | DateTime | ✓ | |
| jenis_absen | Enum('Hadir','Pulang','Keterangan') | ✗ | 'Hadir' |
| status | Enum('Hadir','Terlambat','Sakit','Izin','Tidak Hadir') | ✓ | |
| keterangan | Text | ✓ | |

#### Tabel BIDANG
| Field | Type | Nullable |
|-------|------|----------|
| id | BigInt | ✗ |
| nama_bidang | String(255) | ✗ |

---

## 🏗️ Arsitektur Sistem

### UML Diagram

Lihat file lengkap: **[UML.md](./UML.md)**

#### Controllers
```
AuthController
  ├─ showLogin()
  ├─ login()
  └─ logout()

AbsensiController
  ├─ store() [Absen Hadir]
  ├─ storeAbsenPulang()
  ├─ storeKeterangan() [Sakit/Izin]
  └─ getAbsenHariIni() [API JSON]

AdminController
  ├─ dashboard()
  ├─ sakit()
  └─ izin()

KaryawanController (CRUD)
BidangController (CRUD)
```

#### Models
```
Karyawan
  ├─ Authenticatable (trait)
  ├─ belongsTo: Bidang
  └─ hasMany: Absensi

Absensi
  └─ belongsTo: Karyawan

Bidang
  └─ hasMany: Karyawan
```

#### Middleware
```
auth:karyawan  → Authentikasi guard karyawan
admin          → Validasi role = 'admin'
```

---

## 📖 Panduan Penggunaan

### Login & Dashboard Karyawan

```
1. Akses: http://localhost:8000/login
2. Login dengan:
   - Email: budi@diskominfo.local (Karyawan)
   - Email: admin@diskominfo.local (Admin)
   - Password: password123 (semua)
3. Klik "ABSEN HADIR" untuk absen masuk
4. Tunggu 16:50 WIB, klik "ABSEN PULANG" untuk absen keluar
5. Atau kirim Sakit/Izin dengan form alternatif
```

### Status Absensi

| Waktu | Status | Catatan |
|-------|--------|---------|
| 00:00 - 08:00 | Hadir ✓ | Absen tepat waktu |
| 08:01 - 17:00 | Terlambat ⚠ | Absen terlambat |
| Kapan saja | Sakit 🏥 | Kirim alasan sakit |
| Kapan saja | Izin 📋 | Kirim alasan izin |
| 17:00 (auto) | Tidak Hadir ✗ | Jika tidak absen |

### Admin Dashboard

```
1. Login sebagai admin
2. Akses: /admin/dashboard
3. Lihat 3 section:
   - Hadir & Terlambat: Karyawan yang sudah absen
   - Sakit: Karyawan yang kirim sakit hari ini
   - Izin: Karyawan yang kirim izin hari ini
4. Klik "Daftar Sakit" atau "Daftar Izin" untuk detail lengkap
```

---

## 🔌 API Documentation

### Authentication API

#### POST /login
```http
POST /login HTTP/1.1
Content-Type: application/x-www-form-urlencoded

email=budi@diskominfo.local&password=password123
```

#### POST /logout
```http
POST /logout HTTP/1.1
```

### Absensi API

#### GET /api/absensi-hari-ini
Mendapatkan status absensi hari ini (JSON)

**Response Success (200)**:
```json
{
  "absen_hadir": {
    "id": 1,
    "karyawan_id": 2,
    "waktu_absen": "2025-11-29 07:30:00",
    "jenis_absen": "Hadir",
    "status": "Hadir",
    "keterangan": null
  },
  "absen_pulang": null,
  "sakit": null,
  "izin": null,
  "jam_sekarang": "13:45",
  "bisa_absen_pulang": false
}
```

#### POST /absensi
Absen hadir dengan auto-status

**Request**:
```http
POST /absensi HTTP/1.1
```

**Response**: Redirect dengan flash message

#### POST /absensi-pulang
Absen pulang (minimal 16:50 WIB)

**Request**:
```http
POST /absensi-pulang HTTP/1.1
```

#### POST /absensi-keterangan
Submit Sakit/Izin

**Request**:
```http
POST /absensi-keterangan HTTP/1.1
Content-Type: application/x-www-form-urlencoded

jenis=Sakit&keterangan=Demam tinggi dan pusing
```

---

## 🗄️ Database Migrations

| File | Deskripsi |
|------|-----------|
| `0001_01_01_000000_create_users_table.php` | Default Laravel users table |
| `2025_01_01_000003_create_bidang_table.php` | Tabel departemen |
| `2025_01_01_000004_create_karyawan_table.php` | Tabel karyawan dengan auth |
| `2025_01_01_000005_create_absensi_table.php` | Tabel absensi |
| `2025_11_29_121619_update_absensi_table_add_status.php` | Tambah jenis_absen & status |
| `2025_11_29_130000_add_keterangan_to_absensi_table.php` | Tambah kolom keterangan |
| `2025_11_29_140000_make_waktu_absen_nullable.php` | Make waktu_absen nullable |
| `2025_11_29_150000_update_enum_values.php` | Update enum values |

---

## 📁 Struktur Folder

```
Azwar-Absen/
├── app/
│   ├── Console/
│   │   └── Commands/
│   │       └── CheckAbsenTidakHadir.php    [Auto create tidak hadir]
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php
│   │   │   ├── AbsensiController.php
│   │   │   ├── AdminController.php
│   │   │   ├── KaryawanController.php
│   │   │   └── BidangController.php
│   │   └── Middleware/
│   │       └── IsAdmin.php
│   └── Models/
│       ├── Karyawan.php
│       ├── Absensi.php
│       └── Bidang.php
├── database/
│   ├── migrations/          [8 files]
│   └── seeders/
│       └── DatabaseSeeder.php
├── resources/
│   ├── views/
│   │   ├── auth/
│   │   │   └── login.blade.php
│   │   ├── admin/
│   │   │   ├── dashboard.blade.php
│   │   │   ├── sakit.blade.php
│   │   │   ├── izin.blade.php
│   │   │   ├── bidang/
│   │   │   └── karyawan/
│   │   ├── user/
│   │   │   └── dashboard.blade.php
│   │   └── layouts/
│   │       └── app.blade.php
│   └── css/
│       └── app.css
├── routes/
│   └── web.php
├── config/
│   └── app.php             [Timezone: Asia/Jakarta]
├── ERD.md                  [Entity Relationship Diagram]
├── UML.md                  [UML & Architecture Diagram]
└── README.md               [File ini]
```

---

## ⚙️ Konfigurasi Penting

### Timezone (config/app.php)
```php
'timezone' => 'Asia/Jakarta',  // WIB (UTC+7)
```

### Validasi Waktu (app/Http/Controllers/AbsensiController.php)
```php
$status = $jam < '08:00' ? 'Hadir' : 'Terlambat';  // Batas 08:00
$bisaAbsenPulang = $jamSekarang >= '16:50';         // Minimal 16:50
```

### Scheduler (app/Console/Kernel.php)
```php
$schedule->command('app:check-absen-tidak-hadir')
    ->dailyAt('17:00')
    ->timezone('Asia/Jakarta');
```

---

## 🧪 Testing

### Test Data (Database Seeder)
```
Admin Account:
- Email: admin@diskominfo.local
- Password: password123
- Role: Admin

Employee Accounts:
- budi@diskominfo.local (Senior Developer)
- siti@diskominfo.local (Kepala Keuangan)
- ahmad@diskominfo.local (Staff HR)
- diana@diskominfo.local (Staff Administrasi)
```

### Manual Testing Checklist

```
✓ Login dengan akun karyawan
✓ Absen Hadir sebelum 08:00 → Status "Hadir"
✓ Absen Hadir sesudah 08:00 → Status "Terlambat"
✓ Coba absen hadir 2x → Error "sudah absen"
✓ Absen Pulang sebelum 16:50 → Error "terlalu awal"
✓ Absen Pulang sesudah 16:50 → Success
✓ Kirim Sakit → Buttons disable
✓ Kirim Izin → Buttons disable
✓ Jika sudah absen, coba kirim Sakit → Error
✓ Login sebagai Admin
✓ Lihat dashboard → 3 sections muncul
✓ Klik "Daftar Sakit" → Detail karyawan sakit
✓ Klik "Daftar Izin" → Detail karyawan izin
```

---

## 🐛 Troubleshooting

### Error: SQLSTATE[HY000]: General error: 1030 Got error

**Solusi**: Database corrupt
```bash
php artisan migrate:fresh --seed
```

### Error: Column 'waktu_absen' cannot be null

**Solusi**: Sudah di-fix di migration, jalankan:
```bash
php artisan migrate
```

### Foto karyawan tidak muncul

**Solusi**: Storage symlink belum dibuat
```bash
php artisan storage:link
```

### Scheduler (auto tidak hadir) tidak jalan

**Solusi**: Jalankan di terminal terpisah
```bash
php artisan schedule:work
```

### Timezone tidak sesuai WIB

**Solusi**: Check `config/app.php`
```php
'timezone' => 'Asia/Jakarta',
```

---

## 📝 File Dokumentasi Tambahan

- **[ERD.md](./ERD.md)** - Entity Relationship Diagram lengkap
- **[UML.md](./UML.md)** - UML Diagram & Architecture

---

## 📞 Support & Contact

Untuk pertanyaan atau issue, silakan hubungi tim development.

---

## 📄 License

MIT License - Sistem Absensi Diskominfo

---

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
