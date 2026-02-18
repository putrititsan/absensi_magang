<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Peserta Magang - Sistem Absensi</title>
    <link href="font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <link href="css/modern-style.css" rel="stylesheet">
    <style>
        .register-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            padding: 2rem 1rem;
        }
        
        .register-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 600px;
            width: 100%;
            overflow: hidden;
        }
        
        .register-header {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            color: white;
            padding: 2rem;
            text-align: center;
        }
        
        .register-header .logo {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        .register-header h2 {
            margin: 0 0 0.5rem 0;
            font-size: 1.75rem;
            font-weight: 700;
        }
        
        .register-header p {
            margin: 0;
            opacity: 0.9;
            font-size: 0.95rem;
        }
        
        .register-body {
            padding: 2rem;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        
        @media (max-width: 640px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }
        
        .register-footer {
            text-align: center;
            padding: 1.5rem;
            background: #f8fafc;
            border-top: 1px solid #e5e7eb;
        }
        
        .register-footer a {
            color: #1e3a8a;
            text-decoration: none;
            font-weight: 600;
        }
        
        .register-footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <?php
    require_once 'config/conn_supabase_api.php';
    
    // Get institusi info
    $institusi = db_select('institusi', ['id' => 1]);
    $nama_institusi = $institusi && !empty($institusi) ? $institusi[0]['nama'] : 'Disperindag Jawa Tengah';
    
    // Check if there's a message
    $success_msg = isset($_GET['success']) ? $_GET['success'] : '';
    $error_msg = isset($_GET['error']) ? $_GET['error'] : '';
    ?>
    
    <div class="register-wrapper">
        <div class="register-container fade-in">
            <div class="register-header">
                <div class="logo">
                    <i class="fa fa-user-plus"></i>
                </div>
                <h2>Registrasi Peserta Magang</h2>
                <p><?php echo htmlspecialchars($nama_institusi); ?></p>
            </div>
            
            <div class="register-body">
                <?php if ($success_msg): ?>
                <div class="alert-login alert-success">
                    <i class="fa fa-check-circle"></i>
                    <span><?php echo htmlspecialchars($success_msg); ?></span>
                </div>
                <div style="text-align: center; margin-top: 1rem;">
                    <a href="login.php" class="btn-modern btn-primary">
                        <i class="fa fa-sign-in"></i> Login Sekarang
                    </a>
                </div>
                <?php else: ?>
                
                <?php if ($error_msg): ?>
                <div class="alert-login alert-danger">
                    <i class="fa fa-exclamation-circle"></i>
                    <span><?php echo htmlspecialchars($error_msg); ?></span>
                </div>
                <?php endif; ?>
                
                <form method="post" action="register_process.php" id="registerForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="nama">
                                <i class="fa fa-user"></i> Nama Lengkap <span style="color: red;">*</span>
                            </label>
                            <input 
                                type="text" 
                                id="nama"
                                name="nama" 
                                class="form-control-modern" 
                                placeholder="Nama lengkap"
                                required 
                                autofocus
                            >
                        </div>
                        
                        <div class="form-group">
                            <label for="nim_nis">
                                <i class="fa fa-id-card"></i> NIM/NIS <span style="color: red;">*</span>
                            </label>
                            <input 
                                type="text" 
                                id="nim_nis"
                                name="nim_nis" 
                                class="form-control-modern" 
                                placeholder="Nomor induk"
                                required
                            >
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">
                            <i class="fa fa-envelope"></i> Email <span style="color: red;">*</span>
                        </label>
                        <input 
                            type="email" 
                            id="email"
                            name="email" 
                            class="form-control-modern" 
                            placeholder="email@example.com"
                            required
                        >
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="asal_sekolah">
                                <i class="fa fa-graduation-cap"></i> Asal Sekolah/Kampus <span style="color: red;">*</span>
                            </label>
                            <input 
                                type="text" 
                                id="asal_sekolah"
                                name="asal_sekolah" 
                                class="form-control-modern" 
                                placeholder="Nama sekolah/universitas"
                                required
                            >
                        </div>
                        
                        <div class="form-group">
                            <label for="jurusan">
                                <i class="fa fa-book"></i> Jurusan
                            </label>
                            <input 
                                type="text" 
                                id="jurusan"
                                name="jurusan" 
                                class="form-control-modern" 
                                placeholder="Jurusan (opsional)"
                            >
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="divisi">
                            <i class="fa fa-building"></i> Divisi Penempatan <span style="color: red;">*</span>
                        </label>
                        <select id="divisi" name="divisi" class="form-control-modern" required>
                            <option value="">-- Pilih Divisi --</option>
                            <option value="Perdagangan">Perdagangan</option>
                            <option value="Industri">Industri</option>
                            <option value="Standardisasi">Standardisasi</option>
                            <option value="Pemasaran">Pemasaran</option>
                            <option value="Administrasi">Administrasi</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="tanggal_mulai">
                                <i class="fa fa-calendar"></i> Tanggal Mulai <span style="color: red;">*</span>
                            </label>
                            <input 
                                type="date" 
                                id="tanggal_mulai"
                                name="tanggal_mulai" 
                                class="form-control-modern" 
                                required
                            >
                        </div>
                        
                        <div class="form-group">
                            <label for="tanggal_selesai">
                                <i class="fa fa-calendar-check-o"></i> Tanggal Selesai <span style="color: red;">*</span>
                            </label>
                            <input 
                                type="date" 
                                id="tanggal_selesai"
                                name="tanggal_selesai" 
                                class="form-control-modern" 
                                required
                            >
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="username">
                            <i class="fa fa-user-circle"></i> Username <span style="color: red;">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="username"
                            name="username" 
                            class="form-control-modern" 
                            placeholder="Username untuk login"
                            required
                            pattern="[a-zA-Z0-9._]+"
                            title="Hanya huruf, angka, titik, dan underscore"
                        >
                        <small style="color: #6b7280; font-size: 0.875rem;">Username untuk login (tanpa spasi)</small>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="password">
                                <i class="fa fa-lock"></i> Password <span style="color: red;">*</span>
                            </label>
                            <input 
                                type="password" 
                                id="password"
                                name="password" 
                                class="form-control-modern" 
                                placeholder="Minimal 6 karakter"
                                required
                                minlength="6"
                            >
                        </div>
                        
                        <div class="form-group">
                            <label for="password_confirm">
                                <i class="fa fa-lock"></i> Konfirmasi Password <span style="color: red;">*</span>
                            </label>
                            <input 
                                type="password" 
                                id="password_confirm"
                                name="password_confirm" 
                                class="form-control-modern" 
                                placeholder="Ketik ulang password"
                                required
                            >
                        </div>
                    </div>
                    
                    <button type="submit" class="btn-modern btn-primary" style="width: 100%; margin-top: 1rem;">
                        <i class="fa fa-check"></i> Daftar Sekarang
                    </button>
                </form>
                
                <?php endif; ?>
            </div>
            
            <div class="register-footer">
                <p>Sudah punya akun? <a href="login.php"><i class="fa fa-sign-in"></i> Login di sini</a></p>
            </div>
        </div>
    </div>
    
    <script>
        // Validate password confirmation
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            var password = document.getElementById('password').value;
            var confirm = document.getElementById('password_confirm').value;
            
            if (password !== confirm) {
                e.preventDefault();
                alert('Password dan konfirmasi password tidak cocok!');
                return false;
            }
            
            // Validate dates
            var mulai = new Date(document.getElementById('tanggal_mulai').value);
            var selesai = new Date(document.getElementById('tanggal_selesai').value);
            
            if (selesai <= mulai) {
                e.preventDefault();
                alert('Tanggal selesai harus lebih besar dari tanggal mulai!');
                return false;
            }
        });
    </script>
</body>
</html>
