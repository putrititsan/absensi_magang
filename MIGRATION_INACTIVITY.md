# Instruksi Migration: Sistem Auto-Delete Berdasarkan Inaktivitas

## Perubahan Sistem

Sistem penghapusan akun telah diubah dari:
- **Sebelumnya**: Akun dihapus H+30 setelah sertifikat dikirim
- **Sekarang**: Akun dihapus setelah 30 hari tanpa aktivitas login

## Cara Menjalankan Migration

### 1. Jalankan Migration di Supabase

Login ke dashboard Supabase Anda:
1. Buka **SQL Editor**
2. Buka file `migration_add_last_login.sql`
3. Copy seluruh isi file
4. Paste ke SQL Editor Supabase
5. Klik **Run** untuk menjalankan migration

### 2. Verifikasi Migration Berhasil

Jalankan query berikut untuk memastikan kolom `last_login_at` sudah ada:

```sql
SELECT column_name, data_type 
FROM information_schema.columns 
WHERE table_name = 'users' AND column_name = 'last_login_at';
```

Anda harus melihat hasil:
- column_name: `last_login_at`
- data_type: `timestamp with time zone`

### 3. Cek Data User

```sql
SELECT id, username, last_login_at, created_at 
FROM users 
ORDER BY last_login_at DESC 
LIMIT 10;
```

Semua user existing akan memiliki `last_login_at` = `created_at` (nilai awal).

### 4. Test Login

Setelah migration:
1. Logout dari sistem
2. Login kembali
3. Cek database, `last_login_at` untuk user Anda harus terupdate ke waktu sekarang

```sql
SELECT id, username, last_login_at 
FROM users 
WHERE username = 'your_username';
```

## Cara Kerja Sistem Baru

### Tracking Login
- Setiap kali user login sukses, kolom `last_login_at` akan diupdate ke timestamp saat ini
- File yang diubah: `api/auth.php` baris 56-59

### Warning Banner
- User akan melihat warning banner jika akun akan dihapus dalam 30 hari ke depan
- Warna **MERAH** jika tersisa ≤ 7 hari
- Warna **KUNING** jika tersisa 8-30 hari
- Banner akan menunjukkan:
  - Countdown hari tersisa
  - Tanggal pasti penghapusan
  - Link ke halaman sertifikat (jika ada)

### Perhitungan Auto-Delete
```
Tanggal Penghapusan = Last Login + 30 hari
Hari Tersisa = Tanggal Penghapusan - Hari Ini
```

Contoh:
- Last login: 1 Februari 2026
- Tanggal penghapusan: 3 Maret 2026
- Jika hari ini 25 Februari: Tersisa 6 hari (WARNING URGENT!)

## Implementasi Auto-Delete (Opsional)

Migration ini hanya menambahkan tracking. Untuk benar-benar menghapus akun secara otomatis, Anda perlu:

### Opsi 1: Cron Job (Recommended)

Buat file `cron/auto_delete_inactive_users.php`:

```php
<?php
define('ABSEN_ACCESS', true);
require_once '../config.php';

// Delete users inactive for 30+ days
$thirtyDaysAgo = date('Y-m-d H:i:s', strtotime('-30 days'));

$result = $supabase->delete('users', [
    'last_login_at' => ['lt' => $thirtyDaysAgo],
    'role' => 'user' // Don't delete admin accounts
]);

echo "Deleted inactive users: " . json_encode($result);
```

Setup cron job untuk menjalankan setiap hari:
```bash
0 2 * * * php /path/to/cron/auto_delete_inactive_users.php
```

### Opsi 2: Supabase Database Function

```sql
CREATE OR REPLACE FUNCTION delete_inactive_users()
RETURNS void AS $$
BEGIN
    DELETE FROM users
    WHERE role = 'user'
    AND last_login_at < NOW() - INTERVAL '30 days';
END;
$$ LANGUAGE plpgsql;

-- Schedule dengan pg_cron extension
SELECT cron.schedule('delete-inactive-users', '0 2 * * *', 'SELECT delete_inactive_users();');
```

## Rollback (Jika Diperlukan)

Untuk membatalkan migration:

```sql
-- Remove column
ALTER TABLE users DROP COLUMN IF EXISTS last_login_at;

-- Remove index
DROP INDEX IF EXISTS idx_users_last_login_at;
```

## Catatan Penting

⚠️ **Pesan ke user tidak diubah**
- Notifikasi dan halaman panduan tetap menyebutkan "H+30 setelah sertifikat dikirim"
- Ini untuk menghindari kebingungan user yang sudah terbiasa dengan pesan tersebut
- Logika backend sudah berubah menjadi berbasis inaktivitas login

⚠️ **User harus login berkala**
- User perlu login minimal sekali dalam 30 hari untuk mempertahankan akun
- Setiap login akan reset countdown penghapusan

⚠️ **Admin accounts**
- Pastikan implementasi auto-delete tidak menghapus akun admin
- Gunakan filter `role = 'user'` dalam query delete

## File Yang Diubah

1. `migration_add_last_login.sql` - Migration SQL
2. `api/auth.php` - Update last_login_at saat login
3. `assets/dashboard.js` - Update logika warning banner
4. `MIGRATION_INACTIVITY.md` - Dokumentasi ini

## Support

Jika ada masalah:
1. Cek error log Supabase
2. Verifikasi kolom `last_login_at` sudah ada
3. Test login untuk memastikan timestamp terupdate
4. Cek browser console untuk error JavaScript
