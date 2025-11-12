# Panduan Setup WhatsApp API untuk Pengiriman Otomatis

## Opsi 1: WhatsApp Business API (Meta/Facebook) - GRATIS untuk Testing

### Langkah-langkah Setup:

1. **Daftar Meta Business Account**
   - Kunjungi: https://business.facebook.com/
   - Login dengan Facebook account
   - Buat Meta Business Account

2. **Setup WhatsApp Business Account**
   - Di Meta Business Manager, pilih "WhatsApp" > "Getting Started"
   - Ikuti proses verifikasi nomor WhatsApp
   - Setelah verifikasi, dapatkan:
     - **Access Token** (dari Graph API Explorer)
     - **Phone Number ID** (dari WhatsApp Business Account settings)
     - **Verify Token** (buat sendiri untuk webhook)

3. **Dapatkan Access Token**
   - Buka: https://developers.facebook.com/tools/explorer/
   - Pilih app Anda
   - Generate token dengan permission: `whatsapp_business_messaging`
   - Copy token yang dihasilkan

4. **Dapatkan Phone Number ID**
   - Di Meta Business Manager
   - WhatsApp > API Setup
   - Copy "Phone number ID"

5. **Konfigurasi di .env**
   ```env
   WHATSAPP_API_URL=https://graph.facebook.com/v17.0
   WHATSAPP_API_TOKEN=EAAxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
   WHATSAPP_PHONE_NUMBER_ID=123456789012345
   WHATSAPP_WEBHOOK_VERIFY_TOKEN=your_random_verify_token_here
   ```

6. **Clear Cache**
   ```bash
   php artisan config:clear
   ```

---

## Opsi 2: Menggunakan Service Pihak Ketiga (Lebih Mudah)

### 2A. Menggunakan Wati.io (Recommended)

1. Daftar di: https://wati.io/
2. Dapatkan API Token dari dashboard
3. Update `.env`:
   ```env
   WHATSAPP_API_URL=https://api.wati.io/v1
   WHATSAPP_API_TOKEN=your_wati_api_token
   WHATSAPP_PHONE_NUMBER_ID=your_wati_whatsapp_number
   ```
4. Update `WhatsAppService.php` untuk menggunakan format Wati API

### 2B. Menggunakan ChatAPI

1. Daftar di: https://www.chatapi.com/
2. Dapatkan API Token
3. Update `.env`:
   ```env
   WHATSAPP_API_URL=https://api.chatapi.com/v1
   WHATSAPP_API_TOKEN=your_chatapi_token
   WHATSAPP_PHONE_NUMBER_ID=your_whatsapp_number
   ```

### 2C. Menggunakan Whapi.id

1. Daftar di: https://whapi.id/
2. Dapatkan API Key
3. Update `.env`:
   ```env
   WHATSAPP_API_URL=https://gate.whapi.cloud
   WHATSAPP_API_TOKEN=your_whapi_key
   WHATSAPP_PHONE_NUMBER_ID=your_phone_number
   ```

---

## Opsi 3: Setup Manual (Tanpa API - Link WhatsApp)

Jika tidak ingin setup API, sistem akan otomatis menggunakan link WhatsApp:
- Admin klik "Kirim Pesan"
- Sistem membuat link `wa.me/628xxx?text=pesan`
- Admin klik link untuk membuka WhatsApp
- Pesan sudah terisi, admin tinggal klik kirim

**Kelebihan:** Tidak perlu setup, langsung bisa digunakan
**Kekurangan:** Admin harus klik link secara manual

---

## Testing

Setelah setup, test dengan:
1. Login sebagai admin
2. Klik "Kirim WA" di header
3. Pilih sopir dan tulis pesan
4. Klik "Kirim Pesan"
5. Jika API berhasil, akan muncul: "✅ Pesan berhasil dikirim ke sopir"
6. Jika API belum setup, akan muncul link WhatsApp untuk dibuka manual

---

## Troubleshooting

### Error: "Invalid access token"
- Pastikan token masih valid (refresh jika perlu)
- Pastikan token memiliki permission yang benar

### Error: "Phone number ID not found"
- Pastikan Phone Number ID sudah benar
- Cek di Meta Business Manager > WhatsApp > API Setup

### Error: "Recipient phone number not valid"
- Pastikan nomor sopir di database sudah benar
- Format: 6281234567890 (tanpa +, dengan 62)

### Cek Log
```bash
tail -f storage/logs/laravel.log
```
Cari log dengan keyword "WhatsApp" untuk melihat detail error.

---

## Catatan Penting

1. **WhatsApp Business API (Meta)**: GRATIS untuk testing, tapi perlu verifikasi bisnis untuk production
2. **Service Pihak Ketiga**: Biasanya berbayar setelah trial, tapi lebih mudah setup
3. **Link WhatsApp**: GRATIS, tapi tidak otomatis (admin harus klik link)

**Rekomendasi:** Untuk awal, gunakan Link WhatsApp. Jika sudah production dan butuh otomatis, setup WhatsApp Business API atau gunakan service pihak ketiga.

