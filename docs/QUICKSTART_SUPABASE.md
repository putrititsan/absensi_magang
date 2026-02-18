# 🚀 Quick Start Guide - Migrasi ke Supabase

## Sistem Absensi Magang Disperindag

## Langkah Cepat (5 Menit)

### 1️⃣ Buat Project Supabase
- Kunjungi [supabase.com](https://supabase.com)
- Sign up → New Project
- Nama: **Sistem Absensi Magang Disperindag**
- Simpan **password database**!

### 2️⃣ Import Database
- Buka **SQL Editor** di Supabase Dashboard
- Copy isi file `supabase_migration.sql`
- Paste & Run

### 3️⃣ Konfigurasi PHP
1. Edit `config/conn_supabase.php`:
   ```php
   $SUPABASE_HOST = 'db.xxxxx.supabase.co';
   $SUPABASE_PASSWORD = 'password_anda';
   ```

2. Aktifkan extension di `php.ini`:
   ```ini
   extension=pdo_pgsql
   extension=pgsql
   ```

3. Restart Apache

### 4️⃣ Test Koneksi
Buka: `http://localhost/absensi_magang/test_supabase.php`

✅ **Selesai!** Lihat `PANDUAN_MIGRASI_SUPABASE.md` untuk detail lengkap.

---

## 📁 File Penting

| File | Deskripsi |
|------|-----------|
| `supabase_migration.sql` | SQL untuk import ke Supabase |
| `config/conn_supabase.php` | File koneksi database |
| `test_supabase.php` | Testing koneksi |
| `PANDUAN_MIGRASI_SUPABASE.md` | Panduan lengkap |

---

## 📊 Struktur Database

### Tabel Utama:
- **institusi** - Data Disperindag
- **divisi** - Divisi/bagian (Perdagangan, Industri, dll)
- **peserta_magang** - Data peserta magang
- **user** - Akun login sistem
- **absensi** - Catatan kehadiran (H/S/I/A/T) - Senin-Jumat otomatis

**Total: 5 Tabel** (Sistem disederhanakan)

### Login Default:
- **Admin**: username: `admin`, password: `admin`
- **Peserta**: password: `peserta123`

### Catatan:
- **Absensi Mandiri**: Peserta magang melakukan absensi sendiri
- **Tidak Ada Pembimbing**: Sistem self-service tanpa approval

---

## 🆘 Butuh Bantuan?

**Error Extension?**
```bash
# Cek php.ini lokasi
php --ini

# Edit dan uncomment:
extension=pdo_pgsql
```

**Error Koneksi?**
- Cek password benar
- Pastikan internet aktif
- Verifikasi kredensial di Supabase Dashboard

**Query Error?**
- Ganti `mysql_query()` → `db_select()` / `db_execute()`
- Lihat contoh di `config/conn_supabase.php`

---

## 🎯 Kredensial Anda

**Simpan informasi ini:**
```
Supabase URL: https://_______.supabase.co
Host: db._______.supabase.co
Database: postgres
User: postgres
Password: _______________
```

Dapatkan di: **Supabase Dashboard → Settings → Database**
