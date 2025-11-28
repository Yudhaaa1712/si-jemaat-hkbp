# SI Jemaat HKBP
## Sistem Informasi Pengelolaan Data Jemaat & Kegiatan

Sistem informasi berbasis web untuk mengelola data jemaat dan kegiatan di Gereja HKBP Kota Pekanbaru.

---

## 🚀 Fitur Utama

- **Dashboard** - Statistik jemaat, keluarga, kegiatan, dan grafik
- **Data Jemaat** - CRUD lengkap dengan filter dan search
- **Data Keluarga** - Pengelolaan data keluarga jemaat
- **Sakramen** - Catatan baptis, sidi, dan pernikahan
- **Kegiatan** - Jadwal ibadah dan kegiatan gereja
- **Laporan** - Generate laporan dalam format PDF

---

## 📋 Persyaratan Sistem

- PHP 8.0 atau lebih tinggi
- MySQL 5.7 atau lebih tinggi
- Apache/Nginx dengan mod_rewrite
- Ekstensi PHP: PDO, pdo_mysql, mbstring

---

## 🛠️ Instalasi

### 1. Clone/Extract Project
```bash
# Extract file zip ke folder htdocs (XAMPP) atau www (Laragon)
```

### 2. Buat Database
```bash
# Buka phpMyAdmin, buat database baru:
CREATE DATABASE si_jemaat;
```

### 3. Import Schema
```bash
# Import file database/schema.sql ke database si_jemaat
```

### 4. Konfigurasi Database
Edit file `config/database.php`:
```php
return [
    'host'     => 'localhost',
    'database' => 'si_jemaat',
    'username' => 'root',
    'password' => '',
    // ...
];
```

### 5. Jalankan Server
```bash
# Menggunakan PHP built-in server
cd public
php -S localhost:8000

# Atau akses melalui XAMPP/Laragon
http://localhost/si-jemaat/public
```

---

## 🔐 Login Default

| Email | Password |
|-------|----------|
| admin@gereja.com | password |

---

## 📁 Struktur Folder

```
si-jemaat/
├── config/              # Konfigurasi aplikasi
├── database/            # Schema SQL
├── public/              # Entry point & assets
│   ├── index.php
│   ├── .htaccess
│   └── uploads/
├── src/
│   ├── Controllers/     # Controller classes
│   ├── Core/            # Framework core
│   ├── Helpers/         # Helper functions
│   ├── Models/          # Model classes
│   └── Views/           # Template views
│       ├── auth/
│       ├── components/
│       ├── dashboard/
│       ├── jemaat/
│       ├── kegiatan/
│       ├── keluarga/
│       ├── laporan/
│       ├── layouts/
│       └── sakramen/
└── storage/
    └── logs/
```

---

## 🎨 Tech Stack

- **Backend**: PHP 8+ (Native MVC)
- **Database**: MySQL
- **Frontend**: Tailwind CSS (CDN)
- **Icons**: Lucide Icons
- **Charts**: Chart.js

---

## 📱 Screenshots

### Dashboard
- Statistik jemaat, keluarga, kegiatan
- Grafik kehadiran dan distribusi jemaat
- Daftar kegiatan terbaru

### Data Jemaat
- Tabel data dengan pagination
- Filter berdasarkan status dan sektor
- Form input lengkap (data pribadi, kontak, sakramen)

### Laporan
- Generate laporan per periode
- Export ke PDF (print-ready)

---

## ⚙️ Konfigurasi Tambahan

### Apache Virtual Host
```apache
<VirtualHost *:80>
    ServerName sijemaat.local
    DocumentRoot /path/to/si-jemaat/public
    
    <Directory /path/to/si-jemaat/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

### Nginx
```nginx
server {
    listen 80;
    server_name sijemaat.local;
    root /path/to/si-jemaat/public;
    index index.php;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.0-fpm.sock;
        fastcgi_index index.php;
        include fastcgi_params;
    }
}
```

---

## 📄 Lisensi

Project ini dikembangkan untuk keperluan skripsi.

---

## 👨‍💻 Developer

Ruth Leony Gabriella - Institut Bisnis dan Teknologi Pelita Indonesia

---

*SI Jemaat HKBP v1.0.0 - 2025*
