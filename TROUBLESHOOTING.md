# 🔧 Troubleshooting Guide

Panduan mengatasi masalah umum dalam sistem BIS.

## 🚨 **Error yang Sering Terjadi**

### 1. **Frontend Error: Cannot find module**

#### **Error:**
```
ERROR in src/App.tsx:3:32
TS2307: Cannot find module 'react-toastify' or its corresponding type declarations.
```

#### **Solusi:**
```bash
# Hapus file App.tsx yang salah (jika ada)
rm src/App.tsx

# Pastikan menggunakan App.jsx
# Install dependencies
npm install

# Atau install dengan flag legacy
npm install --legacy-peer-deps
```

### 2. **Port Already in Use**

#### **Error:**
```
Something is already running on port 3000.
```

#### **Solusi:**
```bash
# Gunakan port berbeda
PORT=3001 npm start

# Atau kill process yang menggunakan port
lsof -Pi :3000 -sTCP:LISTEN -t | xargs kill -9
```

### 3. **Dependency Conflicts**

#### **Error:**
```
npm error ERESOLVE could not resolve
```

#### **Solusi:**
```bash
# Hapus node_modules dan install ulang
rm -rf node_modules package-lock.json
npm install --legacy-peer-deps

# Atau update package.json dengan versi yang kompatibel
```

### 4. **Database Connection Error**

#### **Error:**
```
SQLSTATE[HY000] [2002] Connection refused
```

#### **Solusi:**
```bash
# Pastikan MySQL running
sudo systemctl start mysql

# Check database credentials di .env
# Test connection
php artisan tinker
>>> DB::connection()->getPdo();
```

## 🛠️ **Setup Ulang Sistem**

### **1. Backend (Laravel)**
```bash
cd Bis-BE-Admin

# Hapus cache
php artisan config:clear
php artisan cache:clear
php artisan route:clear

# Setup database
./setup-database.sh

# Start server
php artisan serve
```

### **2. Frontend (React)**
```bash
cd Bis-FE-Sopir

# Hapus node_modules
rm -rf node_modules package-lock.json

# Install dependencies
npm install

# Start frontend
PORT=3001 npm start
```

### **3. Full System Reset**
```bash
# Stop semua service
./stop-system.sh

# Start ulang
./start-system.sh
```

## 📋 **Checklist Troubleshooting**

### **Backend Issues:**
- [ ] MySQL service running
- [ ] Database credentials correct
- [ ] .env file exists and configured
- [ ] Laravel dependencies installed
- [ ] Storage permissions correct

### **Frontend Issues:**
- [ ] Node.js version compatible (16+)
- [ ] Dependencies installed
- [ ] Port available (3000/3001)
- [ ] API URL correct in .env
- [ ] No TypeScript errors

### **Database Issues:**
- [ ] MySQL service running
- [ ] Database exists
- [ ] Migrations run successfully
- [ ] Seeders executed
- [ ] User permissions correct

## 🔍 **Debug Commands**

### **Check Services:**
```bash
# Check MySQL
sudo systemctl status mysql

# Check Laravel
php artisan --version

# Check Node.js
node --version
npm --version

# Check ports
netstat -tulpn | grep :3000
netstat -tulpn | grep :8000
```

### **Check Logs:**
```bash
# Laravel logs
tail -f storage/logs/laravel.log

# Nginx logs (if using)
tail -f /var/log/nginx/error.log

# System logs
journalctl -u mysql
```

### **Test API:**
```bash
# Test backend API
curl http://localhost:8000/api

# Test specific endpoint
curl http://localhost:8000/api/bus

# Test with authentication
curl -H "Authorization: Bearer token" http://localhost:8000/api/bus
```

## 🚀 **Quick Fixes**

### **1. Frontend Won't Start:**
```bash
cd Bis-FE-Sopir
rm -rf node_modules package-lock.json
npm install --legacy-peer-deps
PORT=3001 npm start
```

### **2. Backend Won't Start:**
```bash
cd Bis-BE-Admin
php artisan config:clear
php artisan cache:clear
php artisan migrate --force
php artisan serve
```

### **3. Database Issues:**
```bash
cd Bis-BE-Admin
php artisan migrate:fresh --seed
```

### **4. Permission Issues:**
```bash
sudo chown -R www-data:www-data storage/
sudo chmod -R 775 storage/
```

## 📞 **Getting Help**

### **Check System Status:**
```bash
# Run system check
./start-system.sh

# Check individual components
cd Bis-BE-Admin && php artisan --version
cd Bis-FE-Sopir && npm --version
```

### **Common Solutions:**
1. **Restart services** - Seringkali restart bisa menyelesaikan masalah
2. **Clear cache** - Hapus cache Laravel dan browser
3. **Check logs** - Lihat error log untuk detail masalah
4. **Update dependencies** - Pastikan semua package terbaru
5. **Check permissions** - Pastikan file permission benar

### **Still Having Issues?**
1. Check error logs
2. Verify all services running
3. Test API endpoints manually
4. Check browser console for errors
5. Verify database connection

---

**BIS Troubleshooting Guide** | For more help, check the main README.md
