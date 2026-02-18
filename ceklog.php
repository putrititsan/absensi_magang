<?php
// File Cek Login - Sistem Absensi Magang

require_once 'config/conn_supabase_api.php';

// Ambil data dari form
$username = $_POST['username'];
$password = md5($_POST['password']);

// Cari user di database
$users = db_select('user', ['username' => $username, 'pass' => $password]);

if ($users && count($users) > 0) {
    // Login berhasil
    $user = $users[0];
    
    session_start();
    $_SESSION['idu'] = $user['idu'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['level'] = $user['level'];
    $_SESSION['ref_id'] = $user['ref_id'];
    $_SESSION['id_institusi'] = $user['id_institusi'];
    
    // Jika peserta, ambil data peserta magang
    if ($user['level'] == 'peserta' && $user['ref_id']) {
        $peserta = db_select('peserta_magang', ['idm' => $user['ref_id']]);
        if ($peserta && count($peserta) > 0) {
            $_SESSION['nama'] = $peserta[0]['nama'];
            $_SESSION['id_divisi'] = $peserta[0]['id_divisi'];
            $_SESSION['nim_nis'] = $peserta[0]['nim_nis'];
        } else {
            $_SESSION['nama'] = $username;
        }
    } else {
        $_SESSION['nama'] = 'Administrator';
    }
    
    header('location:media.php?module=home');
} else {
    // Login gagal
    header('location:login.php?error=' . urlencode('Username atau password salah!'));
}
?>
