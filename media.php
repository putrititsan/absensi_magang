<?php
session_start();
if(!empty($_SESSION['nama'])){
$uidi=$_SESSION['idu'];
$usre=$_SESSION['username'];
$level=$_SESSION['level'];
$nama=$_SESSION['nama'];
$ref_id=$_SESSION['ref_id'];
$id_institusi=$_SESSION['id_institusi'];

require_once "config/conn_supabase_api.php";
require_once "config/fungsi.php";

// Get institusi data
$institusi_data = db_select('institusi', ['id' => $id_institusi]);
$nama_institusi = $institusi_data && count($institusi_data) > 0 ? $institusi_data[0]['nama'] : 'Disperindag Jawa Tengah';

// Get divisi for peserta
$nama_divisi = '';
if ($level == 'peserta' && isset($ref_id) && $ref_id) {
    $peserta_data = db_select('peserta_magang', ['idm' => $ref_id]);
    if ($peserta_data && count($peserta_data) > 0) {
        $divisi_data = db_select('divisi', ['idd' => $peserta_data[0]['id_divisi']]);
        if ($divisi_data && count($divisi_data) > 0) {
            $nama_divisi = $divisi_data[0]['nama_divisi'];
        }
    }
}

// Get current page
$current_module = isset($_GET['module']) ? $_GET['module'] : 'home';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Absensi Magang - <?php echo $nama_institusi; ?></title>
    
    <link href="font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <link href="css/plugins/dataTables/dataTables.bootstrap.css" rel="stylesheet">
    <link href="css/modern-style.css" rel="stylesheet">
    
    <script type="text/javascript">
      var detik=<?php echo date('s'); ?>;
      var menit=<?php echo date('i'); ?>;
      var jam=<?php echo date('H'); ?>;
      function clock() {
        if (detik!=0 && detik%60==0) {
          menit++;
          detik=0;
        }
        second = detik;

        if (menit!=0 && menit%60==0) {
          jam++;
          menit=0;
        }
        minute=menit;

        if (jam!=0 && jam%24==0) {
          jam=0;
        }
        hour=jam;

        if (detik<10) {
          second='0'+detik;
        }
        if (menit<10) {
          minute='0'+menit;
        }
        if (jam<10) {
          hour='0'+jam;
        }
        waktu=hour+':'+minute+':'+second;

        document.getElementById("clock").innerHTML=waktu;
        detik++;
      }
      setInterval(clock,1000);
    </script>
</head>

<body>
    <div id="wrapper">
        <!-- Sidebar -->
        <nav class="sidebar-modern">
            <div class="sidebar-brand">
                <div class="sidebar-brand-icon">
                    <i class="fa fa-building"></i>
                </div>
                <div class="sidebar-brand-text">
                    <h3>DISPERINDAG</h3>
                    <p>Sistem Absensi Magang</p>
                </div>
            </div>
            
            <!-- User Panel -->
            <div class="user-panel">
                <div class="user-panel-info">
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($nama, 0, 1)); ?>
                    </div>
                    <div class="user-details">
                        <h4><?php echo htmlspecialchars($nama); ?></h4>
                        <p><?php echo $level == 'admin' ? 'Administrator' : 'Peserta Magang'; ?></p>
                    </div>
                </div>
            </div>
            
            <!-- Navigation Menu -->
            <div class="nav-modern">
                <a href="media.php?module=home" class="nav-modern-item <?php echo $current_module == 'home' ? 'active' : ''; ?>">
                    <i class="fa fa-dashboard"></i>
                    <span>Dashboard</span>
                </a>
                
                <?php if($level == 'admin'){ ?>
                
                <a href="media.php?module=siswa" class="nav-modern-item <?php echo in_array($current_module, ['siswa', 'input_siswa']) ? 'active' : ''; ?>">
                    <i class="fa fa-users"></i>
                    <span>Peserta Magang</span>
                </a>
                
                <a href="media.php?module=absen" class="nav-modern-item <?php echo $current_module == 'absen' ? 'active' : ''; ?>">
                    <i class="fa fa-check-square"></i>
                    <span>Absensi Hari Ini</span>
                </a>
                
                <a href="media.php?module=rekap_peserta" class="nav-modern-item <?php echo $current_module == 'rekap_peserta' ? 'active' : ''; ?>">
                    <i class="fa fa-file-text"></i>
                    <span>Rekap Absensi</span>
                </a>
                
                <a href="media.php?module=user" class="nav-modern-item <?php echo $current_module == 'user' ? 'active' : ''; ?>">
                    <i class="fa fa-user"></i>
                    <span>Manajemen User</span>
                </a>
                
                <?php } else { // Peserta Menu ?>
                
                <a href="media.php?module=absen" class="nav-modern-item <?php echo $current_module == 'absen' ? 'active' : ''; ?>">
                    <i class="fa fa-check-square"></i>
                    <span>Absensi</span>
                </a>
                
                <a href="media.php?module=rekap_peserta" class="nav-modern-item <?php echo $current_module == 'rekap_peserta' ? 'active' : ''; ?>">
                    <i class="fa fa-file-text"></i>
                    <span>Rekap Absensi</span>
                </a>
                
                <?php } ?>
                
                <a href="logout.php" class="nav-modern-item" style="margin-top: 2rem; color: var(--accent-color);">
                    <i class="fa fa-sign-out"></i>
                    <span>Logout</span>
                </a>
            </div>
        </nav>
        
        <!-- Main Content -->
        <div class="content-wrapper">
            <!-- Top Navbar -->
            <div class="topbar-modern">
                <div class="topbar-title">
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <i class="fa fa-building" style="color: var(--primary-color); font-size: 1.75rem;"></i>
                        <div>
                            <h1 style="margin: 0; font-size: 1.25rem;"><?php echo htmlspecialchars($nama_institusi); ?></h1>
                            <p style="margin: 0; font-size: 0.875rem; color: var(--text-secondary);">
                                <?php 
                                $tgl_lengkap = tgl_ina(date("Y-m-d"));
                                $hhari = hari_ina(date("l"));
                                echo "$hhari, $tgl_lengkap";
                                ?>
                                <span style="margin-left: 0.75rem; font-weight: 600;">
                                    <i class="fa fa-clock-o"></i> <span id="clock"></span>
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="topbar-actions">
                    <?php if($level == 'peserta' && $nama_divisi): ?>
                    <div style="padding: 0.5rem 1rem; background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%); color: white; border-radius: 8px; font-size: 0.875rem; font-weight: 600;">
                        <i class="fa fa-building-o"></i> <?php echo htmlspecialchars($nama_divisi); ?>
                    </div>
                    <?php endif; ?>
                    
                    <a href="logout.php" class="btn-logout">
                        <i class="fa fa-sign-out"></i>
                        Logout
                    </a>
                </div>
            </div>
            
            <!-- Main Content Area -->
            <div class="main-content fade-in">
                <?php include "content.php"; ?>
            </div>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="js/jquery-1.10.2.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/plugins/dataTables/jquery.dataTables.js"></script>
    <script src="js/plugins/dataTables/dataTables.bootstrap.js"></script>
    
    <script>
    $(document).ready(function() {
        // DataTables
        $('#dataTables-example').dataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
            }
        });
        
        // Mobile sidebar toggle (optional for responsive)
        $('.sidebar-toggle').click(function() {
            $('.sidebar-modern').toggleClass('active');
        });
    });
    </script>
</body>
</html>

<?php }
else {
  echo "<!DOCTYPE html>
<html lang='id'>
<head>
    <meta charset='utf-8'>
    <title>Akses Ditolak</title>
    <link href='css/modern-style.css' rel='stylesheet'>
</head>
<body>
    <div class='login-wrapper'>
        <div class='login-container fade-in'>
            <div class='login-header'>
                <div class='logo'>
                    <i class='fa fa-lock'></i>
                </div>
                <h2>Akses Ditolak</h2>
            </div>
            <div class='login-body' style='text-align: center;'>
                <div class='alert-login alert-danger'>
                    <i class='fa fa-exclamation-triangle'></i>
                    <span>Anda harus login terlebih dahulu untuk mengakses halaman ini.</span>
                </div>
                <a href='login.php' class='btn-login' style='display: inline-block; text-decoration: none;'>
                    <i class='fa fa-sign-in'></i> Login Sekarang
                </a>
            </div>
        </div>
    </div>
</body>
</html>";
}
?>
