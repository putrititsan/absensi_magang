<!DOCTYPE html>
<html>
<head>
    <title>Hapus Tabel jadwal_magang - Instruksi</title>
    <style>
        body { 
            font-family: 'Segoe UI', Arial, sans-serif; 
            max-width: 900px; 
            margin: 50px auto; 
            padding: 20px;
            background: #f5f7fa;
        }
        .card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .info { 
            background: #d1ecf1; 
            color: #0c5460; 
            padding: 20px; 
            border-radius: 8px; 
            margin: 15px 0;
            border-left: 4px solid #0c5460;
        }
        .warning { 
            background: #fff3cd; 
            color: #856404; 
            padding: 20px; 
            border-radius: 8px; 
            margin: 15px 0;
            border-left: 4px solid #ffc107;
        }
        .sql-box {
            background: #1e293b;
            color: #e2e8f0;
            padding: 20px;
            border-radius: 8px;
            margin: 15px 0;
            font-family: 'Courier New', monospace;
            font-size: 14px;
            overflow-x: auto;
        }
        .sql-box code {
            color: #22d3ee;
        }
        h1 {
            color: #1e3a8a;
            margin-top: 0;
        }
        h2 {
            color: #3b82f6;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 10px;
        }
        ol {
            line-height: 2;
        }
        ol li {
            margin-bottom: 10px;
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: #1e3a8a;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            margin-top: 20px;
            transition: background 0.3s;
        }
        .btn:hover {
            background: #3b82f6;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>🗑️ Hapus Tabel jadwal_magang dari Supabase</h1>
        
        <div class="warning">
            <strong>⚠️ PERHATIAN:</strong><br>
            REST API Supabase tidak mendukung DDL (Data Definition Language) seperti DROP TABLE.<br>
            Anda perlu menjalankan SQL berikut secara manual di Supabase Dashboard.
        </div>

        <h2>📋 Langkah-langkah:</h2>
        <ol>
            <li>Buka <strong>Supabase Dashboard</strong>: <a href="https://supabase.com/dashboard" target="_blank">https://supabase.com/dashboard</a></li>
            <li>Pilih project: <code>mcwpvmowfrliukvizzgf</code></li>
            <li>Klik menu <strong>"SQL Editor"</strong> di sidebar kiri</li>
            <li>Copy & paste SQL berikut ke editor:</li>
        </ol>

        <div class="sql-box">
<code>-- Hapus kolom id_jadwal dari tabel absensi (foreign key)
ALTER TABLE absensi 
DROP COLUMN IF EXISTS id_jadwal CASCADE;

-- Hapus tabel jadwal_magang
DROP TABLE IF EXISTS jadwal_magang CASCADE;

-- Hapus tabel jenis_kegiatan (tidak dipakai)
DROP TABLE IF EXISTS jenis_kegiatan CASCADE;

-- Hapus tabel hari (tidak dipakai)
DROP TABLE IF EXISTS hari CASCADE;

-- Hapus tabel divisi (divisi jadi text di peserta_magang)
DROP TABLE IF EXISTS divisi CASCADE;

-- Update tabel peserta_magang: ubah id_divisi jadi divisi (text)
ALTER TABLE peserta_magang
DROP COLUMN IF EXISTS id_divisi;

ALTER TABLE peserta_magang
ADD COLUMN IF NOT EXISTS divisi VARCHAR(100);

-- Verifikasi: cek tabel yang tersisa (harus 4 tabel)
SELECT table_name 
FROM information_schema.tables 
WHERE table_schema = 'public' 
ORDER BY table_name;</code>
        </div>

        <ol start="5">
            <li>Klik tombol <strong>"Run"</strong> (atau tekan Ctrl+Enter)</li>
            <li>Pastikan tidak ada error dan tabel jadwal_magang sudah tidak ada di list</li>
        </ol>

        <div class="info">
            <strong>ℹ️ Perubahan pada Sistem:</strong><br>
            • Tabel <code>jadwal_magang</code> dihapus dari database<br>
            • Tabel <code>jenis_kegiatan</code> dihapus (tidak dipakai)<br>
            • Tabel <code>hari</code> dihapus (diganti logika PHP)<br>
            • Tabel <code>divisi</code> dihapus (divisi jadi text field di peserta_magang)<br>
            • Modul jadwal, jenis kegiatan, divisi, dan institusi dihapus dari aplikasi<br>
            • <strong>Sistem absensi baru:</strong> Senin - Jumat selalu aktif (kecuali tanggal merah/libur nasional)<br>
            • <strong>Registrasi peserta:</strong> Self-registration tanpa approval<br>
            • <strong>Database final: 4 tabel</strong> (institusi, peserta_magang, user, absensi)
        </div>

        <h2>✅ Setelah Selesai:</h2>
        <p>File PHP dan routing sudah diupdate otomatis. Setelah menjalankan SQL di atas, sistem siap digunakan.</p>

        <a href="login.php" class="btn">← Kembali ke Login</a>
    </div>
</body>
</html>
