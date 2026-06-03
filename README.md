# PlayBook API

Sistem Rental PlayStation Berbasis Flutter dan PHP Native.

---

## Struktur Project

```
playbook_api/
├── auth/
│   ├── register.php
│   ├── login.php
│   ├── profile.php
│   ├── update_profile.php
│   └── logout.php
├── config/
│   └── database.php
├── middleware/
│   ├── auth.php
│   ├── admin_only.php
│   └── user_only.php
├── rental_units/
│   ├── list.php
│   ├── detail.php
│   ├── get_units.php
│   ├── add_unit.php
│   ├── update_unit.php
│   └── delete_unit.php
├── rental_packages/
│   ├── list.php
│   ├── get_packages.php
│   ├── add_package.php
│   ├── update_package.php
│   └── delete_package.php
├── rentals/
│   ├── create_rental.php
│   ├── get_my_rentals.php
│   ├── get_all_rentals.php
│   ├── confirm_rental.php
│   ├── start_rental.php
│   ├── complete_rental.php
│   ├── cancel_rental.php
│   ├── check_availability.php
│   └── track_remaining_time.php
├── payments/
│   ├── create_payment.php
│   ├── get_payments.php
│   └── update_payment_status.php
├── fines/
│   ├── create_fine.php
│   ├── get_fines.php
│   └── pay_fine.php
├── users/
│   ├── get_users.php
│   ├── get_user.php
│   ├── update_user.php
│   └── delete_user.php
├── reports/
│   ├── dashboard_summary.php
│   └── transaction_report.php
├── permissions/
│   └── get_permissions.php
└── database/
    └── db_playbook_final.sql
```

---

## Backend

PHP Native + MySQL

---

## Database

Import file berikut ke phpMyAdmin atau MySQL:

```
database/db_playbook_final.sql
```

Tabel utama yang digunakan:

| Tabel | Fungsi |
|---|---|
| users | Data pengguna |
| roles | Data role (Admin/User) |
| permissions | Daftar permission |
| role_permissions | Relasi role dan permission |
| rental_units | Data unit PlayStation |
| rental_unit_images | Gambar unit rental |
| rental_packages | Paket durasi rental |
| rentals | Data reservasi rental |
| payments | Data pembayaran |
| fines | Data denda |

---

## Frontend

Flutter + Dart

---

## Teknologi

| Layer | Teknologi |
|---|---|
| Backend | PHP Native, REST API |
| Database | MySQL, phpMyAdmin |
| Frontend | Flutter, Dart |
| Tools | VS Code, Postman, XAMPP |

---

## Base URL

### Local / XAMPP

```
http://localhost/playbook_api
```

### Android Emulator

```
http://10.0.2.2/playbook_api
```

### Device Fisik (Jaringan yang Sama)

```
http://<IP_ADDRESS>/playbook_api
```

---

## Authentication

Sistem menggunakan **Bearer Token Authentication**.

Token diperoleh setelah login dan wajib dikirim melalui header pada setiap endpoint yang memerlukan autentikasi.

```
Authorization: Bearer <TOKEN>
```

---

## Role Pengguna

| Role | role_id | Keterangan |
|---|---|---|
| Admin | 1 | Mengelola seluruh sistem |
| User | 2 | Pelanggan rental PlayStation |

---

## Flow Sistem

### Flow Login

```
Input Email & Password
        ↓
  Validasi Pengguna
        ↓
   Generate Token
        ↓
 Token Disimpan ke DB
        ↓
  Cek role_id
        ↓
Dashboard Sesuai Role
```

### Flow User

```
Login
  ↓
Lihat Daftar Unit PlayStation     → GET /rental_units/list.php
  ↓
Lihat Daftar Paket Rental         → GET /rental_packages/list.php
  ↓
Buat Reservasi Rental             → POST /rentals/create_rental.php
  ↓
Status: pending
  ↓
Tunggu Konfirmasi Admin
  ↓
Status: confirmed
  ↓
Lakukan Pembayaran                → POST /payments/create_payment.php
  ↓
Rental Berjalan (ongoing)
  ↓
Rental Selesai (completed)
  ↓
Cek Denda (jika ada)              → GET /fines/get_fines.php
  ↓
Logout
```

### Flow Admin

```
Login
  ↓
Dashboard Summary                 → GET /reports/dashboard_summary.php
  ↓
Kelola Data Unit                  → /rental_units/
  ↓
Kelola Paket Rental               → /rental_packages/
  ↓
Lihat Semua Rental                → GET /rentals/get_all_rentals.php
  ↓
Konfirmasi Rental                 → POST /rentals/confirm_rental.php
  ↓
Mulai Rental                      → POST /rentals/start_rental.php
  ↓
Selesaikan Rental                 → POST /rentals/complete_rental.php
  ↓
Verifikasi Pembayaran             → POST /payments/update_payment_status.php
  ↓
Buat Denda (jika ada)             → POST /fines/create_fine.php
  ↓
Laporan Transaksi                 → GET /reports/transaction_report.php
  ↓
Logout
```

### Flow Rental Lifecycle

```
User Buat Reservasi
        ↓
   Status: pending
        ↓
Admin Konfirmasi Rental
        ↓
  Status: confirmed
        ↓
  Admin Mulai Rental
        ↓
   Status: ongoing
   pickup: picked_up
   unit: rented
        ↓
Admin Selesaikan Rental
        ↓
  Status: completed
   pickup: returned
   unit: available
```

> Rental juga dapat dibatalkan sebelum status `ongoing`:
> `pending → cancelled`

### Flow Pembayaran

```
Reservasi Dibuat
      ↓
 Payment Dibuat
      ↓
Status: unpaid
      ↓
Admin Verifikasi
      ↓
  Status: paid
```

> Jika verifikasi gagal: `Status: failed`

### Flow Denda

```
Rental Selesai
      ↓
Admin Buat Denda
      ↓
Status: unpaid
      ↓
User Bayar Denda
      ↓
 Status: paid
```

---

## Daftar Endpoint

### AUTH

| Method | Endpoint | Role | Auth |
|---|---|---|---|
| POST | /auth/register.php | Public | Tidak |
| POST | /auth/login.php | Public | Tidak |
| GET | /auth/profile.php | Admin/User | Ya |
| POST | /auth/update_profile.php | Admin/User | Ya |
| POST | /auth/logout.php | Admin/User | Ya |

### RENTAL UNITS

| Method | Endpoint | Role | Auth |
|---|---|---|---|
| GET | /rental_units/list.php | Public | Tidak |
| GET | /rental_units/detail.php?id={id} | Public | Tidak |
| GET | /rental_units/get_units.php | Admin | Ya |
| POST | /rental_units/add_unit.php | Admin | Ya |
| POST | /rental_units/update_unit.php | Admin | Ya |
| POST | /rental_units/delete_unit.php | Admin | Ya |

### RENTAL PACKAGES

| Method | Endpoint | Role | Auth |
|---|---|---|---|
| GET | /rental_packages/list.php | Public | Tidak |
| GET | /rental_packages/get_packages.php | Admin | Ya |
| POST | /rental_packages/add_package.php | Admin | Ya |
| POST | /rental_packages/update_package.php | Admin | Ya |
| POST | /rental_packages/delete_package.php | Admin | Ya |

### RENTALS

| Method | Endpoint | Role | Auth |
|---|---|---|---|
| POST | /rentals/create_rental.php | User | Ya |
| GET | /rentals/get_my_rentals.php | User | Ya |
| GET | /rentals/get_all_rentals.php | Admin | Ya |
| POST | /rentals/confirm_rental.php | Admin | Ya |
| POST | /rentals/start_rental.php | Admin | Ya |
| POST | /rentals/complete_rental.php | Admin | Ya |
| POST | /rentals/cancel_rental.php | User | Ya |
| GET | /rentals/check_availability.php | User/Admin | Ya |
| GET | /rentals/track_remaining_time.php | User | Ya |

### PAYMENTS

| Method | Endpoint | Role | Auth |
|---|---|---|---|
| POST | /payments/create_payment.php | User | Ya |
| GET | /payments/get_payments.php | User | Ya |
| POST | /payments/update_payment_status.php | Admin | Ya |

### FINES

| Method | Endpoint | Role | Auth |
|---|---|---|---|
| POST | /fines/create_fine.php | Admin | Ya |
| GET | /fines/get_fines.php | User | Ya |
| POST | /fines/pay_fine.php | User | Ya |

### USERS

| Method | Endpoint | Role | Auth |
|---|---|---|---|
| GET | /users/get_users.php | Admin | Ya |
| GET | /users/get_user.php?id={id} | Admin | Ya |
| POST | /users/update_user.php | Admin | Ya |
| POST | /users/delete_user.php | Admin | Ya |

### REPORTS

| Method | Endpoint | Role | Auth |
|---|---|---|---|
| GET | /reports/dashboard_summary.php | Admin | Ya |
| GET | /reports/transaction_report.php | Admin | Ya |

### PERMISSIONS

| Method | Endpoint | Role | Auth |
|---|---|---|---|
| GET | /permissions/get_permissions.php | Admin/User | Ya |

---

## Status Referensi

### Rental Status

| Status | Keterangan |
|---|---|
| pending | Menunggu konfirmasi admin |
| confirmed | Sudah dikonfirmasi admin |
| ongoing | Rental sedang berjalan |
| completed | Rental selesai |
| cancelled | Rental dibatalkan |

### Pickup Status

| Status | Keterangan |
|---|---|
| waiting_pickup | Menunggu pengambilan unit |
| picked_up | Unit sudah diambil |
| returned | Unit sudah dikembalikan |

### Unit Status

| Status | Keterangan |
|---|---|
| available | Unit tersedia untuk disewa |
| rented | Unit sedang digunakan |
| maintenance | Unit sedang dalam perawatan |
| inactive | Unit tidak aktif (soft delete) |

### Condition Status

| Status | Keterangan |
|---|---|
| good | Kondisi baik |
| damaged | Mengalami kerusakan |
| maintenance | Dalam proses perbaikan |

### Payment Status

| Status | Keterangan |
|---|---|
| unpaid | Belum dibayar |
| paid | Pembayaran berhasil |
| failed | Pembayaran gagal |

### Fine Status

| Status | Keterangan |
|---|---|
| unpaid | Denda belum dibayar |
| paid | Denda sudah dibayar |

### User Status

| Status | Keterangan |
|---|---|
| active | Akun aktif |
| inactive | Akun tidak aktif |

---

## Format Response

### Response Berhasil

```json
{
  "success": true,
  "message": "Data fetched successfully",
  "data": {}
}
```

### Response Gagal

```json
{
  "success": false,
  "message": "Error message"
}
```

### Response Token Tidak Valid

```json
{
  "success": false,
  "message": "Invalid or inactive token"
}
```

### Response Tanpa Token

```json
{
  "success": false,
  "message": "Authorization token required"
}
```

---

## Dokumentasi API

Dokumentasi lengkap endpoint tersedia pada folder `docs/`.
