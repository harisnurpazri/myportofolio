# Cyber Security Portfolio Website

Website portofolio profesional bertema Cyber Security dengan desain Cyberpunk/Dark Matrix yang sangat kompleks, interaktif, modern, dan futuristik.

## 🎯 Fitur Utama

### Design & Theme
- **Cyberpunk/Dark Matrix Theme** - Desain futuristik dengan neon blue/green glowing effects
- **Matrix Background Animation** - Animasi matrix rain di background
- **Scanline Effect** - Efek scanline untuk nuansa retro-futuristik
- **Glitch Effects** - Efek glitch pada teks dan elemen
- **Neon Glow Effects** - Glow effects pada border, text, dan buttons
- **3D Card Interactions** - Kartu dengan efek 3D saat hover
- **Fully Responsive** - Optimal di semua perangkat

### Interaktivitas
- **Parallax Scrolling** - Efek parallax pada berbagai elemen
- **Smooth Scroll** - Scroll halus antar section
- **Typing Effect** - Efek typing otomatis di hero section
- **Animated Counters** - Counter yang beranimasi untuk statistik
- **Animated Skill Bars** - Progress bar dengan animasi
- **3D Card Tilt** - Kartu yang miring mengikuti mouse
- **Project Filtering** - Filter projek berdasarkan kategori
- **Modal Popups** - Modal untuk detail projek

### Halaman
1. **Home** - Landing page dengan hero section futuristik
2. **About Me** - Informasi lengkap tentang expertise (Penetration Testing, Network Security, Exploit Development, Digital Forensics)
3. **Projects** - Grid card 3D interaktif dengan data dari JSON
4. **Services** - Layanan cyber security (Vulnerability Assessment, Security Hardening, SOC Consulting, dll)
5. **Certifications** - Timeline animatif untuk sertifikasi
6. **Tools & Tech Stack** - Icon SVG dengan efek glow
7. **Contact** - Form kontak dengan PHP mailer

## 📁 Struktur Folder

```
myproject_portofolio/
│
├── core/                    # Core system files
│   ├── config.php          # Konfigurasi aplikasi
│   ├── router.php          # Routing system
│   └── utils.php           # Utility functions
│
├── layouts/                 # Layout templates
│   ├── header.php          # Header template
│   └── footer.php          # Footer template
│
├── components/              # Reusable components
│   ├── navbar.php          # Navigation bar
│   ├── footer.php          # Footer component
│   ├── hero.php            # Hero section
│   ├── card.php            # Card component
│   └── button.php          # Button component
│
├── pages/                   # Page templates
│   ├── home.php            # Home page
│   ├── about.php          # About page
│   ├── projects.php       # Projects page
│   ├── services.php       # Services page
│   ├── certifications.php # Certifications page
│   ├── tools.php          # Tools page
│   └── contact.php        # Contact page
│
├── static/                  # Static JSON data (menggantikan database)
│   ├── projects.json       # Data projek
│   ├── services.json       # Data layanan
│   ├── certifications.json # Data sertifikasi
│   ├── tools.json          # Data tools
│   ├── personal-info.json  # Info personal
│   ├── expertise.json      # Data expertise
│   └── experience.json     # Data pengalaman
│
├── assets/                  # Assets
│   ├── css/
│   │   ├── main.css        # Main stylesheet
│   │   └── animations.css  # Animations
│   ├── js/
│   │   ├── main.js         # Main JavaScript
│   │   ├── animations.js   # Animation functions
│   │   ├── matrix.js       # Matrix background
│   │   └── parallax.js     # Parallax effects
│   └── images/             # Images
│
└── index.php                # Main entry point dengan routing
```

## 🚀 Instalasi & Setup

### 1. Persiapan
- Pastikan Anda menggunakan Laragon (Windows) atau server PHP lainnya
- PHP 7.4 atau lebih tinggi
- Web server (Apache/Nginx)

### 2. Setup di Laragon
1. Pastikan file berada di `C:\laragon\www\myproject_portofolio\`
2. Buka browser dan akses: `http://myproject_portofolio.test`
3. Website siap digunakan!

### 3. Konfigurasi Email (Contact Form)
Edit file `core/config.php`:
```php
define('CONTACT_EMAIL', 'your-email@example.com');
define('CONTACT_NAME', 'Portfolio Contact Form');
```

**Catatan:** Untuk production, gunakan SMTP mailer (PHPMailer) karena `mail()` PHP mungkin tidak berfungsi di semua server.

## 🎨 Kustomisasi

### Mengubah Data Personal
Edit file JSON di folder `static/`:
- `personal-info.json` - Informasi personal
- `expertise.json` - Keahlian
- `experience.json` - Pengalaman kerja
- `projects.json` - Projek portfolio
- `services.json` - Layanan
- `certifications.json` - Sertifikasi
- `tools.json` - Tools & tech stack

### Mengubah Warna Theme
Edit CSS variables di `assets/css/main.css`:
```css
:root {
    --cyber-blue: #00f0ff;
    --cyber-green: #00ff41;
    --cyber-purple: #b026ff;
    /* ... */
}
```

### Menambah Halaman Baru
1. Tambahkan route di `core/router.php`:
```php
'newpage' => [
    'file' => 'newpage.php',
    'title' => 'New Page Title',
    'description' => 'Page description'
]
```

2. Buat file `pages/newpage.php`
3. Tambahkan link di `components/navbar.php`

## 🔧 Routing System

Routing menggunakan parameter GET `page`:
- `/?page=home` - Home page
- `/?page=about` - About page
- `/?page=projects` - Projects page
- `/?page=services` - Services page
- `/?page=certifications` - Certifications page
- `/?page=tools` - Tools page
- `/?page=contact` - Contact page

Default route (tanpa parameter) adalah `home`.

## 📝 Prinsip Kode

- **DRY (Don't Repeat Yourself)** - Komponen reusable
- **Clean Code** - Kode yang mudah dibaca dan dipelihara
- **Modular** - Struktur folder yang terorganisir
- **Separation of Concerns** - Pemisahan logic, presentation, dan data
- **Commented Code** - Setiap file memiliki komentar penjelas

## 🎯 Fitur Teknis

### Security
- CSRF Token protection untuk form
- Input sanitization
- XSS prevention
- Session management

### Performance
- Optimized CSS/JS
- Lazy loading untuk animasi
- Efficient routing
- Minimal dependencies

### Browser Support
- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)

## 📱 Responsive Breakpoints

- **Desktop**: > 968px
- **Tablet**: 768px - 968px
- **Mobile**: < 768px
- **Small Mobile**: < 480px

## 🐛 Troubleshooting

### Email tidak terkirim
- Pastikan PHP `mail()` function aktif
- Untuk production, gunakan PHPMailer dengan SMTP
- Check spam folder

### Animasi tidak berjalan
- Pastikan JavaScript enabled
- Check browser console untuk errors
- Pastikan semua file JS ter-load

### Routing tidak bekerja
- Pastikan `.htaccess` (jika ada) tidak conflict
- Check `core/router.php` untuk route yang benar
- Pastikan file page ada di folder `pages/`

## 📄 Lisensi

Project ini bebas digunakan untuk keperluan personal maupun komersial.

## 👨‍💻 Author

Dibuat dengan ❤️ untuk Cyber Security Portfolio

## 🙏 Credits

- **Fonts**: Orbitron & Rajdhani (Google Fonts)
- **Icons**: Font Awesome
- **Design Inspiration**: Cyberpunk 2077, Matrix, Tron

---

**Selamat menggunakan!** 🚀

Jika ada pertanyaan atau butuh bantuan, jangan ragu untuk menghubungi.