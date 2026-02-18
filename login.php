<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Absensi Magang</title>
    <link href="font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <link href="css/modern-style.css" rel="stylesheet">
</head>
<body>
    <?php
    require_once 'config/conn_supabase_api.php';
    $institusi = db_select('institusi', ['id' => 1]);
    $nama_institusi = $institusi && !empty($institusi) ? $institusi[0]['nama'] : 'Disperindag Jawa Tengah';
    
    // Check if there's an error message
    $error_msg = isset($_GET['error']) ? $_GET['error'] : '';
    ?>
    
    <div class="login-wrapper">
        <div class="login-container fade-in">
            <div class="login-header">
                <div class="logo">
                    <i class="fa fa-building"></i>
                </div>
                <h2>Sistem Absensi Magang</h2>
                <p><?php echo htmlspecialchars($nama_institusi); ?></p>
            </div>
            
            <div class="login-body">
                <?php if ($error_msg): ?>
                <div class="alert-login alert-danger">
                    <i class="fa fa-exclamation-circle"></i>
                    <span><?php echo htmlspecialchars($error_msg); ?></span>
                </div>
                <?php endif; ?>
                
                <form method="post" action="ceklog.php">
                    <div class="form-group">
                        <label for="username">
                            <i class="fa fa-user"></i> Username
                        </label>
                        <input 
                            type="text" 
                            id="username"
                            name="username" 
                            class="form-control-modern" 
                            placeholder="Masukkan username Anda"
                            required 
                            autofocus
                        >
                    </div>
                    
                    <div class="form-group">
                        <label for="password">
                            <i class="fa fa-lock"></i> Password
                        </label>
                        <input 
                            type="password" 
                            id="password"
                            name="password" 
                            class="form-control-modern" 
                            placeholder="Masukkan password Anda"
                            required
                        >
                    </div>
                    
                    <button type="submit" class="btn-login">
                        <i class="fa fa-sign-in"></i>
                        Login
                    </button>
                </form>
                
                <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--border-color); text-align: center; font-size: 0.875rem; color: var(--text-secondary);">
                    <p style="margin: 0 0 0.75rem 0;">
                        <i class="fa fa-info-circle"></i> 
                        Gunakan akun yang telah terdaftar untuk login
                    </p>
                    <p style="margin: 0;">
                        <strong>Belum punya akun?</strong> 
                        <a href="register.php" style="color: #1e3a8a; text-decoration: none; font-weight: 600;">
                            <i class="fa fa-user-plus"></i> Daftar di sini
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
