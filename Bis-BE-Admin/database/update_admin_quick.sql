-- Script CEPAT untuk update admin credentials
-- Jalankan script ini di phpMyAdmin atau MySQL client

-- 1. Update username dari 'admin' menjadi 'Admin'
UPDATE users 
SET username = 'Admin'
WHERE role = 'admin' 
  AND username = 'admin';

-- 2. Update password ke 'Admin123!' (hash yang benar)
UPDATE users 
SET password = '$2y$12$5y152GlpjH7okvtYg7KTSeaUApvI4UxBwKd3z93/mYKQxMgh5NGdO'
WHERE role = 'admin';

-- 3. Verifikasi hasil update
SELECT id, name, username, email, role, status 
FROM users 
WHERE role = 'admin';

-- Setelah update, login dengan:
-- Username: Admin
-- Password: Admin123!

