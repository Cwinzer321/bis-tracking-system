# ⚡ UPDATE ADMIN CREDENTIALS SEKARANG

Data admin di database masih menggunakan username `admin` (lowercase), padahal validasi baru mengharuskan username harus ada huruf besar.

## 🚀 Cara Cepat Update (Pilih salah satu):

### Opsi 1: Via SQL (Paling Cepat) ⭐

1. Buka **phpMyAdmin** atau MySQL client
2. Pilih database Anda (biasanya `bis_tracking_db`)
3. Klik tab **SQL**
4. Copy dan paste script berikut:

```sql
-- Update username dari 'admin' menjadi 'Admin'
UPDATE users 
SET username = 'Admin'
WHERE role = 'admin' 
  AND username = 'admin';

-- Update password ke 'Admin123!'
UPDATE users 
SET password = '$2y$12$5y152GlpjH7okvtYg7KTSeaUApvI4UxBwKd3z93/mYKQxMgh5NGdO'
WHERE role = 'admin';

-- Verifikasi
SELECT id, name, username, email, role, status 
FROM users 
WHERE role = 'admin';
```

5. Klik **Go** atau **Jalankan**
6. Selesai! ✅

**File SQL lengkap:** `Bis-BE-Admin/database/update_admin_quick.sql`

---

### Opsi 2: Via Artisan Command

Jalankan di terminal/command prompt:

```bash
cd Bis-BE-Admin
php artisan admin:update-credentials
```

---

### Opsi 3: Update Manual di phpMyAdmin

1. Buka phpMyAdmin
2. Pilih database → tabel `users`
3. Cari baris dengan `role = 'admin'`
4. Klik **Edit**
5. Update:
   - **username**: `admin` → `Admin`
   - **password**: Copy hash ini → `$2y$12$5y152GlpjH7okvtYg7KTSeaUApvI4UxBwKd3z93/mYKQxMgh5NGdO`
6. Klik **Go**

---

## ✅ Setelah Update

Login dengan credentials baru:
- **Username:** `Admin` (dengan huruf besar A)
- **Password:** `Admin123!`

---

## 🔍 Verifikasi

Setelah update, cek di database:
```sql
SELECT username, role FROM users WHERE role = 'admin';
```

Username harus menampilkan: `Admin` (bukan `admin`)

---

## ⚠️ Catatan

- Hash password di atas adalah untuk password: `Admin123!`
- Password ini memenuhi semua kriteria validasi
- Setelah login pertama, segera ganti password default!

