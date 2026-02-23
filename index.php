<?php
define('ABSEN_ACCESS', true);
require_once 'config.php';

// Redirect if already logged in
if (function_exists('isLoggedIn') && isLoggedIn()) {
    redirect('dashboard.php');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta name="theme-color" content="#1E3A5F">
    <meta name="description" content="Sistem Absensi Magang Dinas Perindustrian dan Perdagangan Provinsi Jawa Tengah">
    <meta name="author" content="Disperindag Jawa Tengah">
    <title>Sistem Absensi Magang - Disperindag Jawa Tengah</title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="landing-page">
    <div class="auth-container">
        <div class="auth-header">
            <img src="assets/logo absen.png" alt="Logo Disperindag" class="auth-logo">
            <i class="fas fa-clipboard-check"></i>
            <h1>Sistem Absensi Magang</h1>
            <p class="institution-name">Dinas Perindustrian dan Perdagangan</p>
            <p class="institution-region">Provinsi Jawa Tengah</p>
        </div>

        <div class="auth-tabs">
            <button class="tab-btn active" data-tab="login">Login</button>
            <button class="tab-btn" data-tab="register">Daftar</button>
        </div>

        <div class="auth-body">
            <div class="tab-content active" id="login">
                <form id="loginForm" action="api/auth.php" method="post">
                    <input type="hidden" name="action" value="login">
                    <div class="form-group">
                        <label for="loginUsername"><i class="fas fa-user"></i> Username</label>
                        <input type="text" id="loginUsername" name="username" required placeholder="Masukkan username">
                    </div>

                    <div class="form-group password-input">
                        <label for="loginPassword"><i class="fas fa-lock"></i> Password</label>
                        <input type="password" id="loginPassword" name="password" required placeholder="Masukkan password">
                        <button type="button" class="toggle-password" onclick="togglePassword('loginPassword')">👁️</button>
                    </div>

                    <button type="submit" class="btn btn-primary"><i class="fas fa-sign-in-alt"></i> Login</button>

                    <div class="form-footer">
                        <p>Belum punya akun? <a href="#" class="link" onclick="switchTab('register')">Daftar sekarang</a></p>
                    </div>
                </form>
            </div>

            <div class="tab-content" id="register">
                <form id="registerForm" action="api/auth.php" method="post">
                    <input type="hidden" name="action" value="register">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="regFullName"><i class="fas fa-id-card"></i> Nama Lengkap</label>
                            <input type="text" id="regFullName" name="full_name" required placeholder="Nama lengkap Anda">
                        </div>

                        <div class="form-group">
                            <label for="regUsername"><i class="fas fa-user"></i> Username</label>
                            <input type="text" id="regUsername" name="username" required placeholder="Pilih username">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="regEmail"><i class="fas fa-envelope"></i> Email</label>
                            <input type="email" id="regEmail" name="email" required placeholder="Email Anda">
                        </div>

                        <div class="form-group password-input">
                            <label for="regPassword"><i class="fas fa-lock"></i> Password</label>
                            <input type="password" id="regPassword" name="password" required placeholder="Buat password">
                            <button type="button" class="toggle-password" onclick="togglePassword('regPassword')">👁️</button>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="regDivision"><i class="fas fa-building"></i> Divisi</label>
                            <input type="text" id="regDivision" name="division" required placeholder="Divisi Anda">
                        </div>

                        <div class="form-group">
                            <label for="regDates"><i class="fas fa-calendar-alt"></i> Periode Magang</label>
                            <input type="date" id="regStart" name="internship_start_date" required>
                            <input type="date" id="regEnd" name="internship_end_date" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Daftar</button>
                </form>
            </div>
        </div>
    </div>

    <script src="assets/script.js"></script>
</body>
</html>
