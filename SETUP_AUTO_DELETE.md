# Setup Auto-Delete Inactive Users

## Langkah Cepat

### 1. Jalankan Migration Database

Buka **Supabase SQL Editor** dan jalankan file:
```
migration_add_last_login.sql
```

### 2. Setup Cron Job (Opsional)

Jika ingin sistem otomatis menghapus akun inactive:

#### Windows - Task Scheduler:
1. Buka **Task Scheduler**
2. Create Basic Task:
   - Name: Delete Inactive Users
   - Trigger: Daily at 2:00 AM
   - Action: Start a program
   - Program: `C:\xampp\php\php.exe`
   - Arguments: `D:\xampp\htdocs\Absen_Magang1\cron_delete_inactive_users.php`

#### Linux/Mac - Crontab:
```bash
# Edit crontab
crontab -e

# Add this line (run daily at 2 AM)
0 2 * * * php /path/to/Absen_Magang1/cron_delete_inactive_users.php
```

### 3. Test Manual

```bash
php cron_delete_inactive_users.php
```

Cek log di: `logs/auto_delete_inactive.log`

## Cara Kerja

- User harus **login minimal sekali dalam 30 hari**
- Jika 30 hari tidak login → akun otomatis terhapus
- Warning muncul saat tersisa ≤ 30 hari
- Admin accounts **tidak akan dihapus**

## File Penting

- `migration_add_last_login.sql` - Database migration
- `cron_delete_inactive_users.php` - Auto-delete script
- `MIGRATION_INACTIVITY.md` - Dokumentasi lengkap
- `logs/auto_delete_inactive.log` - Log file

## Tanpa Cron Job

Jika tidak setup cron job, sistem hanya akan:
- ✅ Track last login setiap user
- ✅ Tampilkan warning countdown
- ❌ **Tidak** otomatis menghapus akun

Anda bisa hapus manual via Supabase atau tambahkan cron job nanti.
