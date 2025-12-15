# 🚀 Cara Running Website Cyber Security Portfolio

## Metode 1: Menggunakan Laragon (Recommended)

### Langkah-langkah:

1. **Pastikan Laragon Berjalan**
   - Buka aplikasi Laragon
   - Klik tombol "Start All" atau pastikan Apache dan MySQL sudah running
   - Status harus hijau (running)

2. **Akses Website di Browser**
   
   **Opsi A - Menggunakan Virtual Host:**
   ```
   http://myproject_portofolio.test
   ```
   
   **Opsi B - Menggunakan localhost:**
   ```
   http://localhost/myproject_portofolio
   ```
   
   **Opsi C - Menggunakan IP:**
   ```
   http://127.0.0.1/myproject_portofolio
   ```

3. **Jika Virtual Host Belum Terdaftar:**
   
   - Buka Laragon
   - Klik menu "Menu" → "Tools" → "Quick add" → "Domain"
   - Atau edit file: `C:\laragon\etc\apache2\sites-enabled\myproject_portofolio.test.conf`
   - Tambahkan konfigurasi:
   ```apache
   <VirtualHost *:80>
       ServerName myproject_portofolio.test
       DocumentRoot "C:/laragon/www/myproject_portofolio"
       <Directory "C:/laragon/www/myproject_portofolio">
           Options Indexes FollowSymLinks
           AllowOverride All
           Require all granted
       </Directory>
   </VirtualHost>
   ```
   - Restart Apache di Laragon

## Metode 2: Menggunakan PHP Built-in Server

Jika Laragon tidak berfungsi, gunakan PHP built-in server:

1. **Buka Terminal/Command Prompt**
   - Tekan `Win + R`
   - Ketik `cmd` dan Enter

2. **Masuk ke Folder Project**
   ```bash
   cd C:\laragon\www\myproject_portofolio
   ```

3. **Jalankan PHP Server**
   ```bash
   php -S localhost:8000
   ```

4. **Akses di Browser**
   ```
   http://localhost:8000
   ```

## Metode 3: Menggunakan XAMPP/WAMP

1. **Copy folder project ke htdocs**
   - XAMPP: `C:\xampp\htdocs\myproject_portofolio`
   - WAMP: `C:\wamp64\www\myproject_portofolio`

2. **Start Apache di XAMPP/WAMP**

3. **Akses di Browser**
   ```
   http://localhost/myproject_portofolio
   ```

## ✅ Checklist Sebelum Running

- [ ] PHP 7.4 atau lebih tinggi terinstall
- [ ] Apache/Nginx running
- [ ] File `index.php` ada di root folder
- [ ] Folder `core/`, `pages/`, `layouts/`, `components/`, `static/`, `assets/` ada
- [ ] Tidak ada error di browser console (F12)

## 🔧 Troubleshooting

### Error: "Page not found" atau 404
- Pastikan file `index.php` ada di root folder
- Cek apakah Apache running
- Coba akses dengan path lengkap: `http://localhost/myproject_portofolio/index.php`

### Error: "Fatal error: Class 'Router' not found"
- Pastikan file `core/router.php` ada
- Cek path di `index.php` sudah benar

### Error: "Failed to open stream: No such file or directory"
- Pastikan semua folder (`core/`, `pages/`, dll) ada
- Cek permission folder (harus readable)

### Website tampil tapi tidak ada styling
- Buka Developer Tools (F12)
- Cek tab Network, pastikan file CSS/JS ter-load
- Pastikan path di `layouts/header.php` untuk assets sudah benar

### Contact form tidak mengirim email
- Edit `core/config.php` dan set email Anda:
  ```php
  define('CONTACT_EMAIL', 'your-email@example.com');
  ```
- Untuk production, gunakan PHPMailer dengan SMTP

## 📝 Catatan Penting

1. **PHP Version**: Minimal PHP 7.4
2. **Session**: Pastikan session bisa write (check folder `tmp/` atau `session.save_path`)
3. **Error Reporting**: Di production, set `error_reporting(0)` di `core/config.php`

## 🎯 Quick Test

Setelah website running, test halaman-halaman berikut:
- ✅ `http://myproject_portofolio.test/` - Home
- ✅ `http://myproject_portofolio.test/?page=about` - About
- ✅ `http://myproject_portofolio.test/?page=projects` - Projects
- ✅ `http://myproject_portofolio.test/?page=services` - Services
- ✅ `http://myproject_portofolio.test/?page=certifications` - Certifications
- ✅ `http://myproject_portofolio.test/?page=tools` - Tools
- ✅ `http://myproject_portofolio.test/?page=contact` - Contact

## 💡 Tips

- Gunakan **Chrome DevTools** (F12) untuk debug
- Cek **Console** untuk JavaScript errors
- Cek **Network** tab untuk melihat file yang ter-load
- Gunakan **Laragon** karena lebih mudah dan sudah include semua yang dibutuhkan

---

**Selamat! Website Anda sudah siap digunakan!** 🎉

