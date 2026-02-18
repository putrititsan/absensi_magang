-- Database Migration untuk Supabase (PostgreSQL)
-- Sistem Absensi Magang Disperindag
-- Tanggal: 18 Februari 2026

-- ========================================
-- 1. Table: institusi
-- ========================================
CREATE TABLE institusi (
    id SERIAL PRIMARY KEY,
    kode VARCHAR(50) NOT NULL,
    nama VARCHAR(150) NOT NULL,
    alamat TEXT NOT NULL,
    telp VARCHAR(20),
    email VARCHAR(100),
    website VARCHAR(100)
);

INSERT INTO institusi (id, kode, nama, alamat, telp, email, website) VALUES
(1, 'DISP-JATENG-2026', 'Dinas Perdagangan dan Perindustrian Provinsi Jawa Tengah', 
 'Jl. Pahlawan No. 4, Semarang - Jawa Tengah', 
 '(024) 8311708', 'dinperindag@jatengprov.go.id', 'disperindag.jatengprov.go.id');

SELECT setval('institusi_id_seq', (SELECT MAX(id) FROM institusi));

-- ========================================
-- 2. Table: divisi
-- ========================================
CREATE TABLE divisi (
    idd SERIAL PRIMARY KEY,
    id_institusi INTEGER NOT NULL,
    nama_divisi VARCHAR(100) NOT NULL,
    keterangan TEXT,
    FOREIGN KEY (id_institusi) REFERENCES institusi(id) ON DELETE CASCADE
);

INSERT INTO divisi (idd, id_institusi, nama_divisi, keterangan) VALUES
(1, 1, 'Perdagangan', 'Menangani regulasi dan pembinaan sektor perdagangan'),
(2, 1, 'Industri', 'Menangani pembinaan dan pengembangan sektor industri'),
(3, 1, 'Standardisasi dan Perlindungan Konsumen', 'Menangani standardisasi produk dan perlindungan konsumen'),
(4, 1, 'Pemasaran dan Ekspor', 'Menangani promosi dan ekspor produk lokal'),
(5, 1, 'Administrasi Umum', 'Menangani administrasi dan kepegawaian');

SELECT setval('divisi_idd_seq', (SELECT MAX(idd) FROM divisi));

-- ========================================
-- 3. Table: peserta_magang
-- ========================================
CREATE TABLE peserta_magang (
    idm SERIAL PRIMARY KEY,
    nim_nis VARCHAR(50) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    jk VARCHAR(2) NOT NULL CHECK (jk IN ('L', 'P')),
    asal_sekolah VARCHAR(150) NOT NULL,
    jurusan VARCHAR(100),
    alamat TEXT NOT NULL,
    id_divisi INTEGER NOT NULL,
    telp VARCHAR(20) NOT NULL,
    email VARCHAR(100),
    tanggal_mulai DATE NOT NULL,
    tanggal_selesai DATE NOT NULL,
    status VARCHAR(20) DEFAULT 'aktif' CHECK (status IN ('aktif', 'selesai', 'berhenti')),
    pass TEXT NOT NULL,
    FOREIGN KEY (id_divisi) REFERENCES divisi(idd) ON DELETE CASCADE
);

INSERT INTO peserta_magang (idm, nim_nis, nama, jk, asal_sekolah, jurusan, alamat, id_divisi, telp, email, tanggal_mulai, tanggal_selesai, status, pass) VALUES
(1, '2024010001', 'Andi Pratama', 'L', 'Universitas Diponegoro', 'Manajemen', 'Jl. Prof. Soedarto SH, Tembalang, Semarang', 1, '081234560001', 'andi.pratama@live.undip.ac.id', '2026-01-15', '2026-04-15', 'aktif', 'bcd724d15cde8c47650fda962968f102'),
(2, '2024010002', 'Siti Rahmawati', 'P', 'Universitas Negeri Semarang', 'Teknik Informatika', 'Jl. Sekaran, Gunungpati, Semarang', 2, '081234560002', 'siti.rahmawati@students.unnes.ac.id', '2026-01-15', '2026-04-15', 'aktif', 'bcd724d15cde8c47650fda962968f102'),
(3, '2024010003', 'Budi Setiawan', 'L', 'Universitas Islam Sultan Agung', 'Hukum', 'Jl. Kaligawe Raya KM 4, Semarang', 3, '081234560003', 'budi.setiawan@unissula.ac.id', '2026-01-15', '2026-04-15', 'aktif', 'bcd724d15cde8c47650fda962968f102'),
(4, '2024010004', 'Dewi Lestari', 'P', 'Universitas Diponegoro', 'Ekonomi', 'Jl. Erlangga Tengah No. 17, Semarang', 4, '081234560004', 'dewi.lestari@live.undip.ac.id', '2026-01-20', '2026-04-20', 'aktif', 'bcd724d15cde8c47650fda962968f102'),
(5, '2024010005', 'Rizki Firmansyah', 'L', 'SMK Negeri 1 Semarang', 'Administrasi Perkantoran', 'Jl. Dr. Cipto No. 121, Semarang', 5, '081234560005', 'rizki.firmansyah@smkn1smg.sch.id', '2026-02-01', '2026-05-01', 'aktif', 'bcd724d15cde8c47650fda962968f102'),
(6, '2024010006', 'Maya Anggraini', 'P', 'Universitas Dian Nuswantoro', 'Ilmu Komunikasi', 'Jl. Nakula I No. 5-11, Semarang', 4, '081234560006', 'maya.anggraini@dsn.dinus.ac.id', '2026-02-01', '2026-05-01', 'aktif', 'bcd724d15cde8c47650fda962968f102'),
(7, '2024010007', 'Irfan Hakim', 'L', 'Politeknik Negeri Semarang', 'Sistem Informasi', 'Jl. Prof. Sudarto SH, Tembalang, Semarang', 2, '081234560007', 'irfan.hakim@polines.ac.id', '2026-02-05', '2026-05-05', 'aktif', 'bcd724d15cde8c47650fda962968f102'),
(8, '2024010008', 'Laila Sari', 'P', 'Universitas Semarang', 'Akuntansi', 'Jl. Soekarno Hatta, Tlogosari, Semarang', 5, '081234560008', 'laila.sari@usm.ac.id', '2026-02-05', '2026-05-05', 'aktif', 'bcd724d15cde8c47650fda962968f102');

SELECT setval('peserta_magang_idm_seq', (SELECT MAX(idm) FROM peserta_magang));

-- ========================================
-- 4. Table: jenis_kegiatan
-- ========================================
CREATE TABLE jenis_kegiatan (
    idk SERIAL PRIMARY KEY,
    nama_kegiatan VARCHAR(100) NOT NULL,
    deskripsi TEXT
);

INSERT INTO jenis_kegiatan (idk, nama_kegiatan, deskripsi) VALUES
(1, 'Administrasi Umum', 'Kegiatan administrasi dan pengelolaan dokumen'),
(2, 'Survey Lapangan', 'Kegiatan survey ke lokasi usaha/industri'),
(3, 'Analisis Data', 'Kegiatan analisis dan pengolahan data'),
(4, 'Pembuatan Laporan', 'Kegiatan penyusunan laporan dan dokumentasi'),
(5, 'Pendampingan UMKM', 'Kegiatan pendampingan dan pembinaan UMKM'),
(6, 'Pengawasan Pasar', 'Kegiatan pengawasan dan monitoring pasar'),
(7, 'Penyuluhan', 'Kegiatan penyuluhan kepada pelaku usaha'),
(8, 'Input Database', 'Kegiatan input dan pemeliharaan database');

SELECT setval('jenis_kegiatan_idk_seq', (SELECT MAX(idk) FROM jenis_kegiatan));

-- ========================================
-- 5. Table: hari
-- ========================================
CREATE TABLE hari (
    idh SERIAL PRIMARY KEY,
    hari VARCHAR(15) NOT NULL
);

INSERT INTO hari (idh, hari) VALUES
(1, 'Senin'),
(2, 'Selasa'),
(3, 'Rabu'),
(4, 'Kamis'),
(5, 'Jumat');

SELECT setval('hari_idh_seq', (SELECT MAX(idh) FROM hari));

-- ========================================
-- 6. Table: jadwal_magang
-- ========================================
CREATE TABLE jadwal_magang (
    idj SERIAL PRIMARY KEY,
    idh INTEGER NOT NULL,
    id_divisi INTEGER NOT NULL,
    id_kegiatan INTEGER NOT NULL,
    jam_mulai TIME NOT NULL,
    jam_selesai TIME NOT NULL,
    tempat VARCHAR(150),
    aktif INTEGER NOT NULL DEFAULT 1,
    FOREIGN KEY (idh) REFERENCES hari(idh) ON DELETE CASCADE,
    FOREIGN KEY (id_divisi) REFERENCES divisi(idd) ON DELETE CASCADE,
    FOREIGN KEY (id_kegiatan) REFERENCES jenis_kegiatan(idk) ON DELETE CASCADE
);

INSERT INTO jadwal_magang (idj, idh, id_divisi, id_kegiatan, jam_mulai, jam_selesai, tempat, aktif) VALUES
(1, 1, 1, 1, '08:00:00', '16:00:00', 'Kantor Divisi Perdagangan', 1),
(2, 2, 2, 3, '08:00:00', '16:00:00', 'Kantor Divisi Industri', 1),
(3, 3, 3, 6, '08:00:00', '16:00:00', 'Pasar Tradisional', 1),
(4, 4, 4, 5, '08:00:00', '16:00:00', 'UMKM Binaan', 1),
(5, 5, 5, 1, '08:00:00', '16:00:00', 'Kantor Administrasi', 1);

SELECT setval('jadwal_magang_idj_seq', (SELECT MAX(idj) FROM jadwal_magang));

-- ========================================
-- 7. Table: absensi
-- ========================================
CREATE TABLE absensi (
    ida SERIAL PRIMARY KEY,
    id_peserta INTEGER NOT NULL,
    id_jadwal INTEGER NOT NULL,
    tanggal DATE NOT NULL,
    jam_masuk TIME,
    jam_keluar TIME,
    status VARCHAR(3) NOT NULL CHECK (status IN ('H', 'S', 'I', 'A', 'T')),
    keterangan TEXT,
    FOREIGN KEY (id_peserta) REFERENCES peserta_magang(idm) ON DELETE CASCADE,
    FOREIGN KEY (id_jadwal) REFERENCES jadwal_magang(idj) ON DELETE CASCADE
);

CREATE INDEX idx_absensi_tanggal ON absensi(tanggal);
CREATE INDEX idx_absensi_peserta ON absensi(id_peserta);
CREATE INDEX idx_absensi_status ON absensi(status);

INSERT INTO absensi (ida, id_peserta, id_jadwal, tanggal, jam_masuk, jam_keluar, status, keterangan) VALUES
(1, 1, 1, '2026-02-10', '08:05:00', '16:10:00', 'H', NULL),
(2, 2, 2, '2026-02-10', '08:00:00', '16:00:00', 'H', NULL),
(3, 3, 3, '2026-02-10', '08:10:00', '16:05:00', 'H', NULL),
(4, 4, 4, '2026-02-10', NULL, NULL, 'S', 'Sakit flu'),
(5, 5, 5, '2026-02-10', '08:15:00', '16:00:00', 'H', NULL),
(6, 1, 1, '2026-02-17', '08:00:00', '16:00:00', 'H', NULL),
(7, 2, 2, '2026-02-17', '08:20:00', '16:15:00', 'T', 'Terlambat 20 menit'),
(8, 3, 3, '2026-02-17', NULL, NULL, 'I', 'Izin keperluan keluarga'),
(9, 4, 4, '2026-02-17', '08:00:00', '16:00:00', 'H', NULL),
(10, 5, 5, '2026-02-17', NULL, NULL, 'A', NULL);

SELECT setval('absensi_ida_seq', (SELECT MAX(ida) FROM absensi));

-- ========================================
-- 8. Table: user
-- ========================================
CREATE TABLE "user" (
    idu SERIAL PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    pass TEXT NOT NULL,
    level VARCHAR(50) NOT NULL CHECK (level IN ('admin', 'peserta')),
    ref_id INTEGER,
    id_institusi INTEGER NOT NULL,
    FOREIGN KEY (id_institusi) REFERENCES institusi(id) ON DELETE CASCADE
);

INSERT INTO "user" (idu, username, pass, level, ref_id, id_institusi) VALUES
(1, 'admin', '21232f297a57a5a743894a0e4a801fc3', 'admin', NULL, 1),
(2, 'andi.pratama', 'bcd724d15cde8c47650fda962968f102', 'peserta', 1, 1),
(3, 'siti.rahmawati', 'bcd724d15cde8c47650fda962968f102', 'peserta', 2, 1),
(4, 'budi.setiawan', 'bcd724d15cde8c47650fda962968f102', 'peserta', 3, 1),
(5, 'dewi.lestari', 'bcd724d15cde8c47650fda962968f102', 'peserta', 4, 1);

SELECT setval('user_idu_seq', (SELECT MAX(idu) FROM "user"));

-- ========================================
-- Indexes untuk Performa
-- ========================================
CREATE INDEX idx_peserta_divisi ON peserta_magang(id_divisi);
CREATE INDEX idx_peserta_nim ON peserta_magang(nim_nis);
CREATE INDEX idx_peserta_status ON peserta_magang(status);
CREATE INDEX idx_jadwal_hari ON jadwal_magang(idh);
CREATE INDEX idx_jadwal_divisi ON jadwal_magang(id_divisi);
CREATE INDEX idx_divisi_institusi ON divisi(id_institusi);
CREATE INDEX idx_user_level ON "user"(level);

-- ========================================
-- CATATAN:
-- Status Absensi:
-- H = Hadir
-- S = Sakit
-- I = Izin
-- A = Alpa (Tanpa Keterangan)
-- T = Terlambat
--
-- Password default:
-- admin: admin (MD5: 21232f297a57a5a743894a0e4a801fc3)
-- peserta: peserta123 (MD5: bcd724d15cde8c47650fda962968f102)
--
-- Status Peserta Magang:
-- aktif = Sedang magang
-- selesai = Sudah selesai magang
-- berhenti = Berhenti sebelum selesai
--
-- SISTEM ABSENSI MANDIRI:
-- Peserta magang melakukan absensi sendiri melalui aplikasi
-- Tidak ada pembimbing, absensi dilakukan secara self-service
-- Admin dapat memonitor dan mengelola seluruh absensi
-- ========================================
