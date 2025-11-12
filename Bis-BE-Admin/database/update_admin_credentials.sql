-- Script untuk update credentials admin yang sudah ada di database
-- Username: harus ada huruf besar (ubah 'admin' menjadi 'Admin')
-- Password: harus memenuhi kriteria (ubah menjadi 'Admin123!')

-- Update username admin (jika username belum ada huruf besar)
UPDATE users 
SET username = 'Admin'
WHERE role = 'admin' 
  AND username NOT REGEXP '[A-Z]'
  AND NOT EXISTS (
    SELECT 1 FROM users u2 
    WHERE u2.username = 'Admin' 
    AND u2.id != users.id
  );

-- Jika username 'Admin' sudah ada, gunakan alternatif
UPDATE users 
SET username = CONCAT('Admin', UPPER(LEFT(username, 1)), SUBSTRING(username, 2))
WHERE role = 'admin' 
  AND username NOT REGEXP '[A-Z]'
  AND EXISTS (
    SELECT 1 FROM users u2 
    WHERE u2.username = 'Admin' 
    AND u2.id != users.id
  );

-- Update password admin ke 'Admin123!' (password yang memenuhi semua kriteria)
-- Password: Admin123! (8 karakter, huruf besar, huruf kecil, angka, karakter khusus)
UPDATE users 
SET password = '$2y$12$5y152GlpjH7okvtYg7KTSeaUApvI4UxBwKd3z93/mYKQxMgh5NGdO' -- Hash dari 'Admin123!' (generated)
WHERE role = 'admin';

-- Catatan: Hash di atas adalah contoh. 
-- Untuk mendapatkan hash yang benar, jalankan di Laravel:
-- php artisan tinker
-- Hash::make('Admin123!')
-- 
-- Atau gunakan command: php artisan admin:update-credentials

-- Verifikasi update
SELECT id, name, username, role, status 
FROM users 
WHERE role = 'admin';

