<?php
/**
 * Process registrasi peserta magang baru
 */

require_once 'config/conn_supabase_api.php';

// Validate POST data
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: register.php?error=Invalid request");
    exit();
}

// Get form data
$nama = trim($_POST['nama']);
$nim_nis = trim($_POST['nim_nis']);
$email = trim($_POST['email']);
$asal_sekolah = trim($_POST['asal_sekolah']);
$jurusan = trim($_POST['jurusan']) ?: null;
$divisi = trim($_POST['divisi']);
$tanggal_mulai = $_POST['tanggal_mulai'];
$tanggal_selesai = $_POST['tanggal_selesai'];
$username = trim($_POST['username']);
$password = $_POST['password'];
$password_confirm = $_POST['password_confirm'];

// Validate required fields
if (empty($nama) || empty($nim_nis) || empty($email) || empty($asal_sekolah) || 
    empty($divisi) || empty($tanggal_mulai) || empty($tanggal_selesai) || 
    empty($username) || empty($password)) {
    header("Location: register.php?error=Semua field wajib harus diisi!");
    exit();
}

// Validate password match
if ($password !== $password_confirm) {
    header("Location: register.php?error=Password dan konfirmasi password tidak cocok!");
    exit();
}

// Validate password length
if (strlen($password) < 6) {
    header("Location: register.php?error=Password minimal 6 karakter!");
    exit();
}

// Validate email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: register.php?error=Format email tidak valid!");
    exit();
}

// Validate dates
$date_mulai = strtotime($tanggal_mulai);
$date_selesai = strtotime($tanggal_selesai);
if ($date_selesai <= $date_mulai) {
    header("Location: register.php?error=Tanggal selesai harus lebih besar dari tanggal mulai!");
    exit();
}

// Check if username already exists
$existing_user = db_select('user', ['username' => $username]);
if ($existing_user && count($existing_user) > 0) {
    header("Location: register.php?error=Username sudah digunakan! Pilih username lain.");
    exit();
}

// Check if NIM/NIS already exists
$existing_peserta = db_select('peserta_magang', ['nim_nis' => $nim_nis]);
if ($existing_peserta && count($existing_peserta) > 0) {
    header("Location: register.php?error=NIM/NIS sudah terdaftar!");
    exit();
}

// Check if email already exists
$existing_email = db_select('peserta_magang', ['email' => $email]);
if ($existing_email && count($existing_email) > 0) {
    header("Location: register.php?error=Email sudah terdaftar!");
    exit();
}

// Hash password
$password_hash = md5($password);

// Insert peserta_magang
$data_peserta = [
    'nim_nis' => $nim_nis,
    'nama' => $nama,
    'email' => $email,
    'asal_sekolah' => $asal_sekolah,
    'jurusan' => $jurusan,
    'divisi' => $divisi,
    'tanggal_mulai' => $tanggal_mulai,
    'tanggal_selesai' => $tanggal_selesai,
    'status' => 'aktif'
];

$result_peserta = db_insert('peserta_magang', $data_peserta);

if (!$result_peserta) {
    header("Location: register.php?error=Gagal menyimpan data peserta! Coba lagi.");
    exit();
}

// Get the created peserta ID
$peserta = db_select('peserta_magang', ['nim_nis' => $nim_nis]);
if (!$peserta || count($peserta) == 0) {
    header("Location: register.php?error=Gagal mendapatkan ID peserta!");
    exit();
}
$id_peserta = $peserta[0]['idm'];

// Get institusi ID (default 1)
$institusi = db_select('institusi', ['id' => 1]);
$id_institusi = $institusi && count($institusi) > 0 ? $institusi[0]['id'] : 1;

// Insert user account
$data_user = [
    'username' => $username,
    'pass' => $password_hash,
    'level' => 'peserta',
    'ref_id' => $id_peserta,
    'id_institusi' => $id_institusi
];

$result_user = db_insert('user', $data_user);

if (!$result_user) {
    // Rollback - delete peserta
    db_delete('peserta_magang', ['idm' => $id_peserta]);
    header("Location: register.php?error=Gagal membuat akun user! Coba lagi.");
    exit();
}

// Success - redirect to login with success message
header("Location: register.php?success=Registrasi berhasil! Silakan login dengan username dan password Anda.");
exit();
?>
