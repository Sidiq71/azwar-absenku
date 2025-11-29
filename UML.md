# UML Diagram & Architecture

## Use Case Diagram

```
                          ┌─────────────────────┐
                          │   Sistem Absensi    │
                          └─────────────────────┘
                                     │
                    ┌────────────────┼────────────────┐
                    │                │                │
                    ▼                ▼                ▼
              ┌──────────┐      ┌──────────┐    ┌──────────┐
              │ Karyawan │      │  Admin   │    │  System  │
              └──────────┘      └──────────┘    └──────────┘
                    │                │              │
        ┌───────────┼───────────┐    │              │
        │           │           │    │              │
        ▼           ▼           ▼    │              │
    ┌─────┐   ┌─────────┐ ┌───────┐ │              │
    │Login│   │Absen    │ │Kirim  │ │              │
    └─────┘   │Hadir    │ │Sakit/ │ │              │
              │/Pulang  │ │Izin   │ │              │
              └─────────┘ └───────┘ │              │
                    │                │              │
                    ├────────────────┤              │
                    │                │              │
                    ▼                ▼              ▼
              ┌──────────────┐ ┌──────────────┐ ┌──────────┐
              │View Dashboard│ │Manage Users  │ │Auto Create│
              │             │ │& Departments │ │Tidak Hadir│
              └──────────────┘ └──────────────┘ └──────────┘
                    │                │              │
                    ├────────────────┴──────────────┤
                    │                               │
                    ▼                               ▼
              ┌──────────────┐         ┌──────────────────────┐
              │View Absensi  │         │Database (MySQL)      │
              │Daily Report  │         │(Karyawan, Absensi,   │
              └──────────────┘         │ Bidang)              │
                                       └──────────────────────┘
```

## Class Diagram

```
┌────────────────────────────────────────┐
│         Authenticatable (Trait)        │
├────────────────────────────────────────┤
│ + authenticate()                       │
│ + login()                              │
│ + logout()                             │
└────────────────────────────────────────┘
              ▲
              │ Implements
              │
┌─────────────────────────────────────────────┐
│              Karyawan (Model)               │
├─────────────────────────────────────────────┤
│ Properties:                                  │
│ - id: bigint (PK)                           │
│ - nama: string                              │
│ - email: string (UNIQUE)                    │
│ - nip: string (UNIQUE)                      │
│ - jabatan: string                           │
│ - password: string (hashed)                 │
│ - foto: string (nullable)                   │
│ - bidang_id: bigint (FK)                    │
│ - role: enum('admin', 'user')              │
│                                              │
│ Methods:                                     │
│ + bidang(): BelongsTo                       │
│ + absensi(): HasMany                        │
│ + isBidangEmpty(): bool                     │
│ + isAdmin(): bool                           │
└─────────────────────────────────────────────┘
       │                              │
       │ HasMany                      │ BelongsTo
       │                              │
       ▼                              ▼
┌─────────────────────┐    ┌──────────────────┐
│   Absensi (Model)   │    │  Bidang (Model)  │
├─────────────────────┤    ├──────────────────┤
│ Properties:         │    │ Properties:      │
│ - id: bigint        │    │ - id: bigint     │
│ - karyawan_id: FK   │    │ - nama_bidang: s │
│ - waktu_absen: DT   │    │                  │
│ - jenis_absen: enum │    │ Methods:         │
│ - status: enum      │    │ + karyawan():    │
│ - keterangan: text  │    │   HasMany        │
│                     │    └──────────────────┘
│ Methods:            │
│ + karyawan():       │
│   BelongsTo         │
└─────────────────────┘


Controller Layer:
┌───────────────────────────────────────────────────┐
│          AuthController                           │
├───────────────────────────────────────────────────┤
│ + showLogin(): View                               │
│ + login(Request): Redirect                        │
│ + logout(): Redirect                              │
└───────────────────────────────────────────────────┘

┌───────────────────────────────────────────────────┐
│          AbsensiController                        │
├───────────────────────────────────────────────────┤
│ + store(Request): Redirect      [POST /absensi]   │
│ + storeAbsenPulang(Request): Redirect             │
│ + storeKeterangan(Request): Redirect              │
│ + getAbsenHariIni(): JsonResponse                 │
└───────────────────────────────────────────────────┘

┌───────────────────────────────────────────────────┐
│          AdminController                          │
├───────────────────────────────────────────────────┤
│ + dashboard(): View                               │
│ + sakit(): View                                   │
│ + izin(): View                                    │
└───────────────────────────────────────────────────┘

┌───────────────────────────────────────────────────┐
│          KaryawanController (CRUD)                │
├───────────────────────────────────────────────────┤
│ + index(): View                                   │
│ + create(): View                                  │
│ + store(Request): Redirect                        │
│ + show(id): View                                  │
│ + edit(id): View                                  │
│ + update(Request, id): Redirect                   │
│ + destroy(id): Redirect                           │
└───────────────────────────────────────────────────┘

┌───────────────────────────────────────────────────┐
│          BidangController (CRUD)                  │
├───────────────────────────────────────────────────┤
│ + index(): View                                   │
│ + create(): View                                  │
│ + store(Request): Redirect                        │
│ + edit(id): View                                  │
│ + update(Request, id): Redirect                   │
│ + destroy(id): Redirect (with validation)         │
└───────────────────────────────────────────────────┘
```

## Sequence Diagram - Absen Hadir

```
Karyawan            Dashboard           Controller         Database
    │                   │                    │                 │
    │  Click Absen      │                    │                 │
    │  Hadir Button     │                    │                 │
    ├──────────────────>│                    │                 │
    │                   │                    │                 │
    │                   │  POST /absensi     │                 │
    │                   ├───────────────────>│                 │
    │                   │                    │                 │
    │                   │                    │ Check: Sudah    │
    │                   │                    │ Absen Hadir?    │
    │                   │                    ├────────────────>│
    │                   │                    │<────────────────┤
    │                   │                    │ No              │
    │                   │                    │                 │
    │                   │                    │ Check: Sudah    │
    │                   │                    │ Sakit/Izin?     │
    │                   │                    ├────────────────>│
    │                   │                    │<────────────────┤
    │                   │                    │ No              │
    │                   │                    │                 │
    │                   │                    │ Tentukan Status │
    │                   │                    │ (Hadir/Terlambat)
    │                   │                    │                 │
    │                   │                    │ Create Record   │
    │                   │                    ├────────────────>│
    │                   │                    │<────────────────┤
    │                   │                    │ Success         │
    │                   │                    │                 │
    │                   │ Success Message    │                 │
    │                   │<───────────────────┤                 │
    │<──────────────────┤                    │                 │
    │                   │                    │                 │
```

## Sequence Diagram - Kirim Sakit/Izin

```
Karyawan            Form                Controller         Database
    │                   │                    │                 │
    │  Pilih Sakit      │                    │                 │
    ├──────────────────>│                    │                 │
    │                   │                    │                 │
    │  Input Keterangan │                    │                 │
    ├──────────────────>│                    │                 │
    │                   │                    │                 │
    │  Submit Form      │                    │                 │
    │                   │  POST /absensi-    │                 │
    │                   │  keterangan        │                 │
    │                   ├───────────────────>│                 │
    │                   │                    │                 │
    │                   │                    │ Validate Input  │
    │                   │                    │ (jenis, length) │
    │                   │                    │                 │
    │                   │                    │ Check: Sudah    │
    │                   │                    │ Absen Hadir?    │
    │                   │                    ├────────────────>│
    │                   │                    │<────────────────┤
    │                   │                    │ No              │
    │                   │                    │                 │
    │                   │                    │ Check: Sudah    │
    │                   │                    │ Sakit/Izin?     │
    │                   │                    ├────────────────>│
    │                   │                    │<────────────────┤
    │                   │                    │ No              │
    │                   │                    │                 │
    │                   │                    │ Create Record   │
    │                   │                    │ jenis_absen=    │
    │                   │                    │ 'Keterangan'    │
    │                   │                    │ waktu_absen=NULL│
    │                   │                    │ status=Sakit/Izin
    │                   │                    ├────────────────>│
    │                   │                    │<────────────────┤
    │                   │                    │ Success         │
    │                   │                    │                 │
    │                   │ Success Message    │                 │
    │                   │<───────────────────┤                 │
    │<──────────────────┤                    │                 │
    │                   │                    │                 │
```

## State Machine - Absensi Harian

```
                START (Hari Baru)
                       │
                       ▼
            ┌──────────────────┐
            │   Belum Absen    │
            └──────────────────┘
                       │
         ┌─────────────┼─────────────┐
         │             │             │
         ▼             ▼             ▼
    ┌────────┐  ┌────────┐  ┌────────────┐
    │Absen   │  │Kirim   │  │17:00 WIB  │
    │Hadir   │  │Sakit   │  │(Scheduled)│
    │(08:00) │  │(Anytime)│  │           │
    └────────┘  └────────┘  └────────────┘
         │             │             │
         │ Hadir       │ Sakit       │ Tidak Hadir
         │             │             │
         ▼             ▼             ▼
    ┌────────┐  ┌────────┐  ┌────────────┐
    │Status: │  │Status: │  │Status:     │
    │Hadir   │  │Sakit   │  │Tidak Hadir │
    └────────┘  └────────┘  └────────────┘
         │             │             │
         │ (16:50 WIB) │             │
         ▼             │             │
    ┌────────┐         │             │
    │Absen   │         │             │
    │Pulang  │         │             │
    │(16:50)─┤         │             │
    └────────┘         │             │
         │             │             │
         └─────────────┴─────────────┘
                       │
                       ▼
                  END (Hari Selesai)
```
