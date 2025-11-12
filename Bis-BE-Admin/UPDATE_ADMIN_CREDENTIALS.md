# Update Admin Credentials

File ini menjelaskan cara memperbarui credentials admin yang sudah ada di database agar sesuai dengan validasi baru.

## Validasi Baru

### Username
- Harus mengandung **minimal satu huruf besar** (A-Z)

### Password
- Minimal **8 karakter**
- Minimal **satu huruf besar** (A-Z)
- Minimal **satu huruf kecil** (a-z)
- Minimal **satu angka** (0-9)
- Minimal **satu karakter khusus** (!@#$%^&*)

## Cara Update Data Admin

### Opsi 1: Menggunakan Artisan Command (Recommended)

Jalankan command berikut di terminal:

```bash
cd Bis-BE-Admin
php artisan admin:update-credentials
```

Command ini akan:
- Mengupdate username admin agar ada huruf besar (jika belum ada)
- Mengupdate password admin menjadi `Admin123!` (memenuhi semua kriteria)

**Credentials baru:**
- Username: `Admin` (atau sesuai yang diupdate)
- Password: `Admin123!`

### Opsi 2: Menggunakan SQL Script

Jalankan file SQL berikut di phpMyAdmin atau MySQL client:

```sql
-- File: Bis-BE-Admin/database/update_admin_credentials.sql
```

**Catatan:** Hash password di SQL file adalah contoh. Untuk mendapatkan hash yang benar, gunakan command artisan atau jalankan:

```php
php artisan tinker
Hash::make('Admin123!')
```

### Opsi 3: Update Manual via phpMyAdmin

1. Buka phpMyAdmin
2. Pilih database `bis_tracking_db` (atau nama database Anda)
3. Buka tabel `users`
4. Cari user dengan `role = 'admin'`
5. Update:
   - `username`: Ubah menjadi `Admin` (atau username lain yang ada huruf besar)
   - `password`: Generate hash dari `Admin123!` menggunakan Laravel Hash atau gunakan command artisan

## Verifikasi

Setelah update, coba login dengan:
- Username: `Admin`
- Password: `Admin123!`

## Catatan Penting

⚠️ **PENTING:** Setelah login pertama kali, segera ganti password default `Admin123!` dengan password yang lebih aman!

## Data Baru (Seeder)

Untuk data baru yang dibuat melalui seeder, credentials sudah otomatis sesuai validasi:
- Username: `Admin`
- Password: `Admin123!`

