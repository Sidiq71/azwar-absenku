# Entity Relationship Diagram (ERD)

## Database Schema

```
┌─────────────────────────────────────────────────────────────────┐
│                         KARYAWAN                                 │
├─────────────────────────────────────────────────────────────────┤
│ id (PK, BigInt)                                                  │
│ nama (String, 255)                                               │
│ email (String, 255, UNIQUE)                                      │
│ nip (String, 255, UNIQUE)                                        │
│ jabatan (String, 255)                                            │
│ password (String, 255)                                           │
│ foto (String, 255, NULLABLE)                                     │
│ bidang_id (FK -> BIDANG.id)                                      │
│ role (Enum: 'admin', 'user', DEFAULT: 'user')                   │
│ created_at (Timestamp)                                           │
│ updated_at (Timestamp)                                           │
└─────────────────────────────────────────────────────────────────┘
              │
              │ (One-to-Many)
              │
              ▼
┌─────────────────────────────────────────────────────────────────┐
│                        ABSENSI                                   │
├─────────────────────────────────────────────────────────────────┤
│ id (PK, BigInt)                                                  │
│ karyawan_id (FK -> KARYAWAN.id, CASCADE)                         │
│ waktu_absen (DateTime, NULLABLE)                                 │
│ jenis_absen (Enum: 'Hadir', 'Pulang', 'Keterangan')             │
│ status (Enum: 'Hadir', 'Terlambat', 'Sakit', 'Izin',            │
│                'Tidak Hadir', NULLABLE)                          │
│ keterangan (Text, NULLABLE)                                      │
│ created_at (Timestamp)                                           │
│ updated_at (Timestamp)                                           │
└─────────────────────────────────────────────────────────────────┘
              │
              │ (Many-to-One)
              │
              ▼
┌─────────────────────────────────────────────────────────────────┐
│                        BIDANG                                    │
├─────────────────────────────────────────────────────────────────┤
│ id (PK, BigInt)                                                  │
│ nama_bidang (String, 255)                                        │
│ created_at (Timestamp)                                           │
│ updated_at (Timestamp)                                           │
└─────────────────────────────────────────────────────────────────┘
```

## Relasi Database

### 1. BIDANG ← → KARYAWAN
- **Type**: One-to-Many
- **Constraint**: Restrict on Delete
- **Deskripsi**: Satu bidang memiliki banyak karyawan. Bidang tidak bisa dihapus jika masih ada karyawan.

### 2. KARYAWAN ← → ABSENSI
- **Type**: One-to-Many
- **Constraint**: Cascade on Delete
- **Deskripsi**: Satu karyawan memiliki banyak record absensi. Jika karyawan dihapus, semua absensinya ikut terhapus.

## Penjelasan Kolom Penting

### KARYAWAN Table
| Kolom | Tipe | Keterangan |
|-------|------|-----------|
| `id` | BigInt | Primary key, auto-increment |
| `nama` | String(255) | Nama lengkap karyawan |
| `email` | String(255) | Email unik untuk login |
| `nip` | String(255) | Nomor Induk Pegawai (unik) |
| `jabatan` | String(255) | Posisi/jabatan karyawan |
| `password` | String(255) | Password terenkripsi (hashed) |
| `foto` | String(255) | Path ke foto profil (opsional) |
| `bidang_id` | BigInt FK | Referensi ke table BIDANG |
| `role` | Enum | 'admin' = administrator, 'user' = karyawan |

### ABSENSI Table
| Kolom | Tipe | Keterangan |
|-------|------|-----------|
| `id` | BigInt | Primary key, auto-increment |
| `karyawan_id` | BigInt FK | Referensi ke KARYAWAN |
| `waktu_absen` | DateTime | Waktu absensi (NULL untuk Sakit/Izin) |
| `jenis_absen` | Enum | Jenis: Hadir, Pulang, Keterangan |
| `status` | Enum | Status: Hadir, Terlambat, Sakit, Izin, Tidak Hadir |
| `keterangan` | Text | Alasan jika Sakit/Izin (opsional) |

### BIDANG Table
| Kolom | Tipe | Keterangan |
|-------|------|-----------|
| `id` | BigInt | Primary key, auto-increment |
| `nama_bidang` | String(255) | Nama departemen/bidang |

## Business Logic

### Status Absensi Berdasarkan Waktu
```
08:00 WIB
   ↓
   ├─→ Sebelum 08:00: Status = "Hadir" ✓
   │
   ├─→ Sesudah 08:00: Status = "Terlambat" ⚠
   │
   ├─→ Kirim Sakit: Status = "Sakit" 🏥
   │
   ├─→ Kirim Izin: Status = "Izin" 📋
   │
   └─→ Tidak absen sampai 17:00: Status = "Tidak Hadir" ✗
```

### Jenis Absensi
- **Hadir**: Absen masuk (08:00 batas)
- **Pulang**: Absen keluar (16:50 minimal)
- **Keterangan**: Sakit atau Izin

### Validasi Absensi
1. Tidak bisa absen hadir 2x dalam 1 hari
2. Tidak bisa absen pulang tanpa absen hadir
3. Absen pulang hanya setelah jam 16:50 WIB
4. Jika sudah sakit/izin, tidak bisa absen
5. Jika sudah absen, tidak bisa kirim sakit/izin
