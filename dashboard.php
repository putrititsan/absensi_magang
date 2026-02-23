<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

define('ABSEN_ACCESS', true);
require_once 'config.php';

// Check if logged in
if (!isLoggedIn()) {
    redirect('index.php');
}

// Get user data from Supabase
$userId = getUserId();
$users = $supabase->select('users', '*', ['id' => $userId]);

if (isset($users['error']) || empty($users)) {
    // User not found, logout
    session_destroy();
    redirect('index.php');
}

$user = $users[0];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta name="theme-color" content="#1E3A5F">
    <meta name="description" content="Dashboard Sistem Absensi Magang Disperindag Jawa Tengah">
    <meta name="author" content="Disperindag Jawa Tengah">
    <title>Dashboard - Sistem Absensi Magang Disperindag Jateng</title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="dashboard-page">
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="brand">
                <i class="fas fa-building"></i>
                <div class="brand-text">
                    <h2>Absensi Magang</h2>
                    <span class="brand-subtitle">Disperindag Jateng</span>
                </div>
            </div>
            <button class="sidebar-toggle" onclick="toggleSidebar()">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="user-info">
            <div class="user-avatar">
                <?php 
                $avatarUrl = !empty($user['profile_photo']) 
                    ? UPLOAD_URL . BUCKET_PROFILE . '/' . $user['profile_photo']
                    : 'assets/default-avatar.svg';
                ?>
                <img src="<?php echo $avatarUrl; ?>" alt="Profile" id="sidebarAvatar" onerror="this.src='assets/default-avatar.svg'">
            </div>
            <div class="user-details">
                <h3><?php echo htmlspecialchars($user['full_name']); ?></h3>
                <span class="badge badge-<?php echo $user['role']; ?>">
                    <?php echo $user['role'] === 'admin' ? 'Admin' : 'User'; ?>
                </span>
            </div>
        </div>

        <nav class="sidebar-nav">
            <?php if ($user['role'] === 'user'): ?>
            <!-- User Menu -->
            <a href="#" class="nav-item active" data-page="absensi">
                <i class="fas fa-calendar-check"></i>
                <span>Absensi</span>
            </a>
            <a href="#" class="nav-item" data-page="rekap">
                <i class="fas fa-chart-bar"></i>
                <span>Rekap Absensi</span>
            </a>
            <a href="#" class="nav-item" data-page="sertifikat-user">
                <i class="fas fa-certificate"></i>
                <span>Sertifikat Saya</span>
            </a>
            <a href="#" class="nav-item" data-page="panduan">
                <i class="fas fa-book-open"></i>
                <span>Panduan</span>
            </a>
            <a href="#" class="nav-item" data-page="profile">
                <i class="fas fa-user-circle"></i>
                <span>Profile</span>
            </a>
            <?php else: ?>
            <!-- Admin Menu -->
            <a href="#" class="nav-item active" data-page="dashboard-admin">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
            <a href="#" class="nav-item" data-page="kelola-user">
                <i class="fas fa-users"></i>
                <span>Kelola User</span>
            </a>
            <a href="#" class="nav-item" data-page="kelola-absensi">
                <i class="fas fa-clipboard-list"></i>
                <span>Data Absensi</span>
            </a>
            <a href="#" class="nav-item" data-page="kelola-sertifikat">
                <i class="fas fa-certificate"></i>
                <span>Kelola Sertifikat</span>
            </a>
            <a href="#" class="nav-item" data-page="admin-settings">
                <i class="fas fa-cog"></i>
                <span>Pengaturan</span>
            </a>
            <a href="#" class="nav-item" data-page="profile">
                <i class="fas fa-user-circle"></i>
                <span>Profile</span>
            </a>
            <?php endif; ?>
        </nav>

        <div class="sidebar-footer">
            <button class="btn btn-secondary btn-block" onclick="logout()">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </button>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Professional Topbar -->
        <header class="topbar">
            <div class="topbar-left">
                <button class="menu-toggle" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>
                <h1 class="page-title" id="pageTitle">Dashboard</h1>
            </div>
            <div class="topbar-right">
                <div class="topbar-date">
                    <i class="fas fa-calendar-alt"></i>
                    <span id="currentDate"></span>
                </div>
                <div class="topbar-user">
                    <div class="topbar-user-avatar">
                        <img src="<?php echo $avatarUrl; ?>" alt="Profile" onerror="this.src='assets/default-avatar.svg'">
                    </div>
                    <div class="topbar-user-info">
                        <strong><?php echo htmlspecialchars($user['full_name']); ?></strong>
                        <small><?php echo $user['role'] === 'admin' ? 'Administrator' : 'Peserta Magang'; ?></small>
                    </div>
                </div>
            </div>
        </header>

        <!-- Content Container -->
        <div class="content-container" id="contentArea">
            <!-- Content will be loaded dynamically here -->
        </div>
    </main>

    <!-- Alert Container -->
    <div id="alertContainer"></div>

    <!-- User Data -->
    <script>
        const userData = <?php echo json_encode($user); ?>;
        const SUPABASE_URL = '<?php echo SUPABASE_URL; ?>';
        const BUCKET_PROFILE = '<?php echo BUCKET_PROFILE; ?>';
        const BUCKET_CERTIFICATE = '<?php echo BUCKET_CERTIFICATE; ?>';
    </script>
    <script src="assets/script.js"></script>
    <script src="assets/dashboard.js"></script>
</body>
</html>
