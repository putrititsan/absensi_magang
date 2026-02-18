# 📋 Sistem Absensi Magang Disperindag

Sistem informasi untuk mengelola absensi dan kegiatan peserta magang di Dinas Perdagangan dan Perindustrian (Disperindag).

---

## 🎯 Fitur Utama

### Admin
- ✅ Kelola data peserta magang
- ✅ Kelola divisi
- ✅ Lihat rekapitulasi absensi
- ✅ Cetak laporan
- ✅ Kelola user sistem

### Peserta Magang
- ✅ Absensi harian (Senin-Jumat otomatis)
- ✅ Lihat histori absensi
- ✅ Lihat rekap kehadiran bulanan

---

## 📊 Struktur Database

### Tabel Utama

#### 1. **institusi**
Data instansi tempat magang (Disperindag)
```sql
- id (PK)
- kode
- nama
- alamat
- telp
- email
- website
```

#### 2. **divisi**
Divisi/bagian di Disperindag
```sql
- idd (PK)
- id_institusi (FK → institusi)
- nama_divisi
- keterangan
```

Contoh divisi:
- Perdagangan
- Industri
- Standardisasi dan Perlindungan Konsumen
- Pemasaran dan Ekspor
- Administrasi Umum

#### 3. **pembimbing**
Pembimbing lapangan dari pegawai Disperindag
```sql
- idp (PK)
- nip (UNIQUE)
- nama
- jk (L/P)
- jabatan
- id_divisi (FK → divisi)
- telp
- email
- pass (MD5 hash)
```

#### 4. **peserta_magang**
Data peserta magang
```sql
- idm (PK)
- nim_nis (UNIQUE)
- nama
- jk (L/P)
- asal_sekolah (universitas/sekolah)
- jurusan
- alamat
- id_divisi (FK → divisi)
- telp
- email
- tanggal_mulai
- tanggal_selesai
- status (aktif/selesai/berhenti)
- pass (MD5 hash)
```

#### 5. **jenis_kegiatan**
Jenis kegiatan magang
```sql
- idk (PK)
- nama_kegiatan
- deskripsi
```

Contoh kegiatan:
- Administrasi Umum
- Survey Lapangan
- Analisis Data
- Pembuatan Laporan
- Pendampingan UMKM
- Pengawasan Pasar
- Penyuluhan
- Input Database

#### 4. **user**
Akun pengguna sistem
```sql
- idu (PK)
- username (UNIQUE)
- pass (MD5 hash)
- level (admin/peserta)
- ref_id (ID reference ke tabel terkait)
- id_institusi (FK → institusi)
```

#### 5. **absensi**
Catatan kehadiran peserta magang (Senin-Jumat otomatis, kecuali tanggal merah)
```sql
- ida (PK)
- id_peserta (FK → peserta_magang)
- tanggal
- jam_masuk
- jam_keluar
- status (H/S/I/A/T)
- keterangan
```

**Sistem Absensi:**
- Peserta dapat absen **Senin - Jumat** secara otomatis
- Tidak ada pembatasan per divisi
- Weekend (Sabtu-Minggu) tidak dapat absen
- Tanggal merah/libur nasional perlu diatur manual
- **Logika hari kerja menggunakan PHP** (date('N') untuk cek weekday)
- Tidak perlu tabel `hari` atau `jenis_kegiatan` lagi

**Status Absensi:**
- `H` = Hadir
- `S` = Sakit
- `I` = Izin
- `A` = Alpa (Tanpa Keterangan)
- `T` = Terlambat

---

## 🔗 Relasi Database

```
institusi (1) ←→ (M) divisi
divisi (1) ↔→ (M) peserta_magang

peserta_magang (1) ↔→ (M) absensi

institusi (1) ↔→ (M) user
```

**Database Final: 5 Tabel**
1. institusi
2. divisi
3. peserta_magang
4. user
5. absensi

**Catatan:**
- Sistem absensi tidak lagi menggunakan `jadwal_magang`, `jenis_kegiatan`, atau `hari`
- Absensi aktif otomatis untuk Senin-Jumat menggunakan logika PHP
- Setiap peserta dapat absen tanpa pembatasan divisi

---

## 🚀 Instalasi

### 1. Requirements
- PHP 7.4 atau lebih tinggi
- Extension: `pdo_pgsql`, `pgsql`
- Supabase account (gratis)

### 2. Setup Database

#### Option A: Menggunakan Supabase (Cloud - Recommended)
1. Ikuti panduan di [QUICKSTART_SUPABASE.md](QUICKSTART_SUPABASE.md)
2. Import file `supabase_migration.sql`
3. Konfigurasi `config/conn_supabase.php`

#### Option B: Menggunakan MySQL (Local)
1. Import file `sisabsi.sql` ke MySQL
2. Konfigurasi `config/conn.php`

### 3. Login Default

| Level | Username | Password |
|-------|----------|----------|
| Admin | admin | admin |
| Pembimbing | budi.santoso | pembimbing123 |
| Peserta | andi.pratama | peserta123 |

**⚠️ PENTING**: Ganti password default setelah login pertama kali!

---

## 📁 Struktur Folder

```
absensi_magang/
├── config/
│   ├── conn.php              # Koneksi MySQL
│   ├── conn_supabase.php     # Koneksi Supabase/PostgreSQL
│   ├── fungsi.php            # Helper functions
│   └── html2pdf/             # Library PDF
├── module/
│   ├── home.php
│   ├── absen/                # Modul absensi
│   ├── guru/                 # Modul pembimbing (legacy)
│   ├── siswa/                # Modul peserta (legacy)
│   ├── jadwal/               # Modul jadwal
│   ├── kelas/                # Modul divisi (legacy)
│   ├── laporan/              # Modul laporan
│   └── user/                 # Modul user
├── css/                      # Bootstrap & custom CSS
├── js/                       # jQuery & plugins
├── font-awesome/             # Icons
├── index.php                 # Entry point
├── login.php                 # Halaman login
├── media.php                 # Dashboard
├── content.php               # Router module
├── ceklog.php               # Proses login
├── logout.php               # Logout
├── supabase_migration.sql    # SQL untuk Supabase
├── test_supabase.php         # Test koneksi Supabase
├── PANDUAN_MIGRASI_SUPABASE.md
├── QUICKSTART_SUPABASE.md
└── README_DATABASE.md        # File ini
```

---

## 💻 Teknologi

- **Backend**: PHP 7.4+
- **Database**: PostgreSQL (Supabase) / MySQL
- **Frontend**: HTML, CSS, Bootstrap 3
- **JavaScript**: jQuery
- **Icons**: Font Awesome
- **PDF**: HTML2PDF

---

## 📝 Catatan Pengembangan

### Nama Tabel Legacy vs Baru

| Legacy (MySQL) | Baru (Supabase) | Keterangan |
|----------------|-----------------|------------|
| sekolah | institusi | Data instansi |
| kelas | divisi | Bagian/divisi |
| siswa | peserta_magang | Peserta magang |
| absen | absensi | Data absensi |

**Catatan:**
- `guru` (pembimbing), `mata_pelajaran` (jenis_kegiatan), `jadwal`, dan `hari` dihapus
- Sistem self-service sederhana tanpa jadwal
- Absensi aktif otomatis Senin-Jumat dengan logika PHP

### Kolom yang Berbeda

**peserta_magang** (vs siswa):
- Menambah: `asal_sekolah`, `jurusan`, `email`, `tanggal_mulai`, `tanggal_selesai`, `status`
- Menghapus: `bapak`, `k_bapak`, `ibu`, `k_ibu` (tidak relevan untuk magang)

**absensi** (vs absen):
- Menambah: `jam_masuk`, `jam_keluar`, `keterangan`
- Mengubah: `tgl` → `tanggal` (DATE type), `ket` → `status`
- Status tambahan: `T` (Terlambat)

**user**:
- Mengubah: `nama` → `username`
- Menambah: `ref_id` (foreign key dinamis)

---

## 🔐 Keamanan

1. **Password**: Gunakan MD5 untuk development. Untuk production, ganti ke `password_hash()` PHP
2. **SQL Injection**: Semua query menggunakan prepared statements
3. **Session**: Validasi session di setiap halaman yang membutuhkan login
4. **Input Validation**: Validasi semua input dari user
5. **File Upload**: Validasi tipe dan ukuran file

---

## 📞 Support

Untuk pertanyaan atau bantuan:
- Lihat [PANDUAN_MIGRASI_SUPABASE.md](PANDUAN_MIGRASI_SUPABASE.md) untuk migrasi
- Lihat [QUICKSTART_SUPABASE.md](QUICKSTART_SUPABASE.md) untuk quick start
- Dokumentasi Supabase: https://supabase.com/docs

---

## 📄 License

Internal use only - Dinas Perdagangan dan Perindustrian Provinsi Jawa Tengah

---

**Version**: 2.0  
**Last Updated**: 18 Februari 2026  
**Database**: PostgreSQL (Supabase)
