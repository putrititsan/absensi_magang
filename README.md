# Sistem Absensi Magang

Sistem absensi magang yang modern, responsif, dan user-friendly dengan fitur lengkap untuk user dan admin.

## 🌟 Fitur Utama

### Untuk User:
- ✅ **Absensi Harian** - Submit kehadiran dengan status Hadir atau Izin
- 📊 **Rekap Absensi** - Lihat riwayat kehadiran lengkap
- 📥 **Download Laporan** - Export rekap absensi ke PDF
- 🎓 **Sertifikat** - Lihat dan download sertifikat dari admin
- 👤 **Manajemen Profile** - Update foto profile dan data diri

### Untuk Admin:
- 📈 **Dashboard** - Statistik lengkap sistem
- 👥 **Kelola User** - Manajemen pengguna
- 📋 **Data Absensi** - Lihat semua data kehadiran
- 🎓 **Kelola Sertifikat** - Upload sertifikat untuk user

## 🎨 Design Features

- **Modern & Clean UI** - Desain profesional dan elegan
- **Responsive Design** - Sempurna di semua device (Mobile, Tablet, Desktop)
- **User-Friendly** - Mudah digunakan dan intuitif
- **Single Page Application (SPA)** - Navigasi cepat tanpa reload halaman
- **Real-time Updates** - Data terupdate secara otomatis

## 📋 Requirement

- PHP 7.4 atau lebih tinggi
- MySQL 5.7 atau lebih tinggi
- Apache Web Server (XAMPP/WAMP/LAMP)
- Browser modern (Chrome, Firefox, Edge, Safari)

## 🚀 Instalasi

### 1. Clone/Download Project

```bash
# Clone repository atau download ZIP
# Extract ke folder htdocs XAMPP
d:\xampp\htdocs\Absen_Magang1
```

### 2. Buat Database

1. Buka phpMyAdmin (http://localhost/phpmyadmin)
2. Import file `database.sql` yang ada di root project
3. Database `absen_magang` akan otomatis terbuat

Atau jalankan SQL secara manual:

```sql
CREATE DATABASE absen_magang;
USE absen_magang;
-- Copy paste isi file database.sql
```

### 3. Konfigurasi Database

Edit file `config.php` jika diperlukan (default sudah sesuai):

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'absen_magang');
```

### 4. Setup Folder Uploads

Folder uploads akan otomatis dibuat saat aplikasi pertama kali dijalankan. Pastikan folder memiliki permission yang tepat:

```
uploads/
├── profiles/     # Foto profile user
└── certificates/ # File sertifikat
```

### 5. Akses Aplikasi

Buka browser dan akses:
```
http://localhost/Absen_Magang1/
```

## 👤 Default Account

### Admin Account:
- **Username:** admin
- **Password:** admin123
- **Role:** Admin

### Test User:
Anda bisa membuat user baru melalui form registrasi di halaman login.

## 📁 Struktur Project

```
Absen_Magang1/
├── api/                      # Backend API files
│   ├── auth.php             # Authentication
│   ├── attendance.php       # Absensi management
│   ├── profile.php          # Profile management
│   ├── certificate.php      # Certificate management
│   ├── report.php           # Report generator
│   └── users.php            # User management (admin)
├── assets/                   # Frontend assets
│   ├── style.css            # Main stylesheet
│   ├── script.js            # General JavaScript
│   └── dashboard.js         # Dashboard functionality
├── uploads/                  # Upload directory
│   ├── profiles/            # Profile photos
│   └── certificates/        # Certificate files
├── config.php               # Database configuration
├── index.php                # Landing & login page
├── dashboard.php            # Main dashboard (SPA)
├── database.sql             # Database schema
└── README.md               # Documentation
```

## 🔒 Security Features

- Password hashing menggunakan PHP password_hash()
- Session management yang aman
- SQL injection prevention dengan prepared statements
- File upload validation
- XSS protection dengan htmlspecialchars()
- CSRF protection ready

## 💡 Cara Penggunaan

### Untuk User:

1. **Registrasi**
   - Klik tab "Daftar" di halaman login
   - Isi semua data yang diperlukan
   - Klik "Daftar Sekarang"

2. **Login**
   - Pilih role "User"
   - Masukkan username dan password
   - Klik "Login"

3. **Absensi**
   - Pilih menu "Absensi"
   - Pilih status (Hadir/Izin)
   - Jika izin, isi alasan
   - Klik "Simpan Absensi"

4. **Lihat Rekap**
   - Pilih menu "Rekap Absensi"
   - Lihat riwayat kehadiran
   - Klik "Download PDF" untuk export

5. **Update Profile**
   - Pilih menu "Profile"
   - Upload foto profile
   - Edit data yang diperlukan
   - Klik "Simpan Perubahan"

### Untuk Admin:

1. **Login sebagai Admin**
   - Pilih role "Admin"
   - Username: admin
   - Password: admin123

2. **Kelola User**
   - Lihat semua user terdaftar
   - Hapus user jika diperlukan

3. **Upload Sertifikat**
   - Pilih menu "Kelola Sertifikat"
   - Pilih user tujuan
   - Upload file sertifikat (PDF/JPG/PNG)
   - Klik "Upload Sertifikat"

4. **Monitor Absensi**
   - Dashboard menampilkan statistik real-time
   - Lihat data absensi semua user

## 🎯 Best Practices

1. **Backup Database** secara berkala
2. **Update password admin** setelah instalasi
3. **Bersihkan file upload** yang tidak terpakai
4. **Monitoring aktivitas user** secara rutin
5. **Update data profile** user secara berkala

## 🐛 Troubleshooting

### Database Connection Error
- Pastikan MySQL sudah running
- Cek konfigurasi di config.php
- Pastikan database sudah diimport

### Upload Error
- Cek permission folder uploads/
- Pastikan ukuran file sesuai limit
- Format file harus sesuai yang diizinkan

### Login Error
- Clear browser cache
- Cek credentials
- Pastikan session PHP berfungsi

## 📞 Support

Jika menemukan bug atau butuh bantuan, silakan hubungi developer.

## 📝 Changelog

### Version 1.0.0 (2026-02-20)
- ✨ Initial release
- 🎨 Modern UI/UX design
- 📱 Full responsive layout
- 🔐 Complete authentication system
- 📊 Attendance management
- 🎓 Certificate management
- 👤 Profile management
- 📈 Admin dashboard

## 📄 License

© 2026 Sistem Absensi Magang. All rights reserved.

---

**Developed with ❤️ by Professional Developer**

> "Clean Code, Professional Design, User-Friendly Experience"
