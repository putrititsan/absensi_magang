# Sistem Absensi Magang - Disperindag Jawa Tengah

Sistem absensi sederhana untuk peserta magang di Dinas Perdagangan dan Perindustrian Provinsi Jawa Tengah dengan **self-registration**.

## 🎯 Fitur Utama

### 👥 Peserta Magang
- **Self-Registration**: Daftar sendiri tanpa approval admin
- **Absensi Harian**: Masuk & keluar (Senin-Jumat otomatis)
- **Rekap Absensi**: Lihat histori kehadiran bulanan
- **Profil**: Update data pribadi

### 👨‍💼 Admin
- **Dashboard**: Statistik absensi real-time
- **Kelola Peserta**: View & edit data peserta magang
- **Monitor Absensi**: Lihat absensi harian semua peserta
- **Laporan**: Rekap absensi per peserta
- **User Management**: Kelola akun user

## 🚀 Quick Start

### Untuk Peserta Magang:
1. Buka: `http://localhost/absensi_magang/register.php`
2. Isi form registrasi lengkap
3. Login dengan username & password yang dibuat
4. Lakukan absensi harian (Senin-Jumat)

### Untuk Admin:
1. Login: `http://localhost/absensi_magang/`
2. Username: `admin` / Password: `admin`
3. Kelola data peserta dan monitor absensi

## 📁 Struktur Folder

```
absensi_magang/
├── config/              # Konfigurasi sistem
│   ├── conn_supabase_api.php  # Koneksi REST API Supabase
│   └── fungsi.php       # Helper functions
├── css/                 # Stylesheet
│   └── modern-style.css # Design system modern
├── docs/                # Dokumentasi lengkap
│   ├── README.md        # Panduan lengkap
│   ├── README_DATABASE.md     # Dokumentasi database
│   ├── QUICKSTART_SUPABASE.md # Setup Supabase
│   └── supabase_migration.sql # SQL schema
├── font-awesome/        # Icon library
├── fonts/               # Web fonts
├── js/                  # JavaScript libraries
├── module/              # Modul aplikasi
│   ├── absen/          # Absensi harian (Senin-Jumat)
│   ├── home.php        # Dashboard
│   ├── laporan/        # Laporan & rekap absensi
│   ├── simpan.php      # CRUD handler
│   ├── siswa/          # Data peserta magang (admin)
│   └── user/           # Management user (admin)
├── register.php     # Halaman registrasi peserta
├── register_process.php # Proses registrasi
├── login.php        # Halaman login
├── ceklog.php          # Login handler
├── content.php         # Routing system
├── index.php           # Entry point
├── login.php           # Halaman login
├── logout.php          # Logout handler
└── media.php           # Main layout

```

## 🔧 Teknologi

- **Frontend**: HTML5, CSS3 (Modern Design System), JavaScript, jQuery
- **Backend**: PHP 7.4+
- **Database**: Supabase PostgreSQL (Cloud)
- **Connection**: REST API via cURL
- **Icons**: Font Awesome 4.x
- **Tables**: DataTables (Indonesian language)

## 📊 Database

**4 tabel sederhana:**
1. `institusi` - Data Disperindag Jawa Tengah (read-only)
2. `peserta_magang` - Data peserta (self-register)
3. `user` - Akun login (admin & peserta)
4. `absensi` - Record kehadiran harian

**Catatan Penting:**
- `divisi` sekarang berupa **text field** di tabel peserta_magang (bukan foreign key)
- Tidak ada tabel jadwal, jenis kegiatan, atau hari
- Absensi otomatis aktif Senin-Jumat (logika PHP)

## 🎨 Fitur Design

- ✅ Modern clean interface
- ✅ Gradient colors (Navy blue, Green, Orange, Red)
- ✅ Smooth animations & transitions
- ✅ Responsive design
- ✅ Card-based layout
- ✅ Icon-rich components
- ✅ Professional typography

## 📝 Catatan Penting

- Sistem menggunakan **Supabase Cloud Database**
- Koneksi via **REST API** (bukan direct PostgreSQL)
- Password di-hash dengan **MD5** (untuk production, gunakan bcrypt)
- Session-based authentication
- DataTables dengan bahasa Indonesia

## 🔒 Keamanan

- Session validation di setiap halaman
- Input sanitization di routing
- API key tersimpan di config
- Role-based access (admin & peserta)

## 📞 Support

Untuk dokumentasi lengkap, lihat folder `docs/`.

---

**Dinas Perdagangan dan Perindustrian Provinsi Jawa Tengah**  
Jl. Pahlawan No. 4, Semarang - Jawa Tengah  
📞 (024) 8311708 | 📧 dinperindag@jatengprov.go.id
