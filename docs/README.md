# Sistem Absensi Magang - Disperindag Provinsi Jawa Tengah

Sistem manajemen absensi untuk peserta magang di Dinas Perdagangan dan Perindustrian (Disperindag) Provinsi Jawa Tengah.

## 🚀 Teknologi

- **Backend**: PHP 7.4+
- **Database**: Supabase (PostgreSQL Cloud)
- **API**: REST API via cURL
- **Frontend**: Bootstrap 3 + jQuery
- **Server**: Apache (XAMPP)

## 📦 Fitur

### Admin
- Dashboard dengan statistik real-time
- Manajemen peserta magang (CRUD)
- Manajemen divisi
- Monitor absensi harian
- Laporan dan rekap absensi
- Manajemen user sistem

### Peserta Magang
- Absensi mandiri (self-service)
- Absen masuk & keluar (Senin-Jumat otomatis)
- Rekap absensi pribadi

## 🔧 Instalasi & Setup

1. **Copy project ke XAMPP**
   ```
   d:\xampp\htdocs\absensi_magang\
   ```

2. **Setup Database Supabase**
   - Buka `QUICKSTART_SUPABASE.md` untuk panduan lengkap
   - Import `supabase_migration.sql` ke Supabase
   - Update API keys di `config/conn_supabase_api.php`

3. **Akses Aplikasi**
   ```
   http://localhost/absensi_magang/
   ```

## 🔑 Login Default

**Admin:**
- Username: `admin`
- Password: `admin`

**Peserta (Testing):**
- Username: `andi.pratama`
- Password: `peserta123`

## 📁 Struktur Project

```
absensi_magang/
├── config/
│   ├── conn_supabase_api.php    # REST API Connection
│   ├── fungsi.php               # Helper functions
│   └── html2pdf/                # PDF Library
├── module/
│   ├── home.php                 # Dashboard
│   ├── siswa/                   # Peserta magang module
│   ├── absen/                   # Absensi module
│   ├── user/                    # User management
│   ├── kelas/                   # Divisi module
│   ├── sekolah/                 # Data institusi
│   ├── laporan/                 # Laporan & rekap
│   └── simpan.php               # CRUD handler
├── css/                         # Bootstrap styles
├── js/                          # JavaScript & jQuery
├── font-awesome/                # Icons
├── login.php                    # Login page
├── media.php                    # Main layout
├── content.php                  # Router
└── ceklog.php                   # Auth handler
```

## 📊 Database Schema

5 Tabel utama:

1. **institusi** - Data Disperindag Jawa Tengah2. **divisi** - Divisi penempatan (Perdagangan, Industri, Standardisasi, Pemasaran, Administrasi)
3. **peserta_magang** - Data peserta magang
4. **user** - User sistem (admin & peserta)
5. **absensi** - Record absensi harian (otomatis Senin-Jumat)

**Sistem Absensi:**
- Aktif otomatis **Senin - Jumat**
- Tidak ada pembatasan per divisi
- Weekend otomatis non-aktif
- Logika hari kerja menggunakan PHP (tanpa database)

**Status Absensi:**
- `H` = Hadir
- `S` = Sakit
- `I` = Izin
- `A` = Alpa (tanpa keterangan)
- `T` = Terlambat

## ⚙️ API Functions

Helper functions di `config/conn_supabase_api.php`:

```php
// SELECT with filter
$peserta = db_select('peserta_magang', ['status' => 'aktif']);

// SELECT all
$all_users = db_select('user');

// INSERT
$new_absen = db_insert('absensi', [
    'id_peserta' => 1,
    'id_jadwal' => 1,
    'tanggal' => date('Y-m-d'),
    'jam_masuk' => date('H:i:s'),
    'status' => 'H'
]);

// UPDATE
db_update('peserta_magang', 
    ['status' => 'selesai'], 
    ['idm' => 1]
);

// DELETE
db_delete('user', ['idu' => 5]);

// COUNT
$total = db_count('peserta_magang', ['status' => 'aktif']);
```

## 🧪 Testing

Test koneksi REST API:
```
http://localhost/absensi_magang/test_supabase_api.php
```

Akan menampilkan:
- ✅ Koneksi ke Supabase
- ✅ Test akses 8 tabel
- ✅ Data sample
- ✅ CRUD operations
- ✅ Statistik database

## 📝 Dokumentasi Lengkap

- **QUICKSTART_SUPABASE.md** - Panduan cepat setup database
- **README_DATABASE.md** - Dokumentasi struktur & relasi database
- **supabase_migration.sql** - SQL schema untuk import

## 🔐 Keamanan

- Password di-hash dengan MD5 (untuk production gunakan bcrypt)
- Session-based authentication
- API menggunakan Supabase service_role key via HTTPS
- Input validation & sanitization

## 🐛 Troubleshooting

**Error: Cannot connect to Supabase**
- Cek koneksi internet
- Verify API keys di `config/conn_supabase_api.php`
- Test dengan `test_supabase_api.php`

**Error: mysql_query() undefined**
- Pastikan semua file sudah update ke REST API
- Cek tidak ada sisa mysql_* functions

**Absensi tidak tersimpan**
- Cek jadwal magang sudah dibuat untuk divisi & hari yang sesuai
- Verify peserta sudah terdaftar di divisi

## 💡 Tips Penggunaan

1. **Admin** harus membuat jadwal magang terlebih dahulu sebelum peserta bisa absen
2. **Peserta** hanya bisa absen pada hari & divisi yang sudah dijadwalkan
3. Absen keluar hanya bisa dilakukan setelah absen masuk (status Hadir)
4. Password default peserta: `peserta123` - disarankan diganti setelah login pertama

## 📞 Support

Untuk bantuan teknis:
- Lihat dokumentasi di file `.md`
- Test koneksi via `test_supabase_api.php`
- Cek PHP error log di `d:\xampp\apache\logs\error.log`

---

**Version**: 2.0 (Supabase Cloud)  
**Last Update**: 18 Februari 2026  
**Developer**: Sistem Informasi Disperindag Jawa Tengah
