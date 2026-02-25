<?php
/**
 * Authentication API - Supabase Version
 * Sistem Absensi Magang
 */

define('ABSEN_ACCESS', true);
require_once '../config.php';

header('Content-Type: application/json');

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {
    case 'login':
        login();
        break;
    case 'register':
        register();
        break;
    case 'logout':
        logout();
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}

function login() {
    global $supabase;
    
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'Username dan password harus diisi']);
        return;
    }
    
    // Query user from Supabase (auto-detect role)
    $users = $supabase->select('users', '*', [
        'username' => $username
    ]);
    
    if (isset($users['error']) || empty($users)) {
        echo json_encode(['success' => false, 'message' => 'Username atau password salah']);
        return;
    }
    
    $user = $users[0];
    
    // Verify password
    if (!password_verify($password, $user['password'])) {
        echo json_encode(['success' => false, 'message' => 'Username atau password salah']);
        // Debug log: failed login attempt
        @file_put_contents(__DIR__ . "/../logs/auth_debug.log", date('Y-m-d H:i:s') . " FAILED LOGIN: username={$username} (wrong password)\n", FILE_APPEND);
        return;
    }
    
    // Update last login timestamp
    $supabase->update('users', [
        'last_login_at' => date('Y-m-d H:i:s')
    ], [
        'id' => $user['id']
    ]);
    
    // Set session
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['full_name'] = $user['full_name'];

    // Debug log: successful login, record session id and headers
    try {
        $log = date('Y-m-d H:i:s') . " SUCCESS LOGIN: username={$username} id={$user['id']} session_id=" . session_id() . "\n";
        $log .= "SESSION DATA: " . json_encode($_SESSION) . "\n";
        $log .= "COOKIE: " . ($_COOKIE['PHPSESSID'] ?? 'NOT SET') . "\n---\n";
        @file_put_contents(__DIR__ . "/../logs/auth_debug.log", $log, FILE_APPEND);
    } catch (Exception $e) {
        // ignore
    }
    
    // Send success response
    echo json_encode([
        'success' => true,
        'message' => 'Login berhasil',
        'redirect' => 'dashboard.php',
        'session_id' => session_id(),
        'user_id' => $user['id']
    ]);
}

function register() {
    global $supabase;
    
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $full_name = $_POST['full_name'] ?? '';
    $division = $_POST['division'] ?? '';
    $internship_start_date = $_POST['internship_start_date'] ?? '';
    $internship_end_date = $_POST['internship_end_date'] ?? '';
    
    // Validation
    if (empty($username) || empty($email) || empty($password) || empty($full_name) || empty($division) || empty($internship_start_date) || empty($internship_end_date)) {
        echo json_encode(['success' => false, 'message' => 'Semua field harus diisi']);
        return;
    }
    
    if (strlen($password) < 6) {
        echo json_encode(['success' => false, 'message' => 'Password minimal 6 karakter']);
        return;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Format email tidak valid']);
        return;
    }
    
    // Validate dates
    if (strtotime($internship_start_date) >= strtotime($internship_end_date)) {
        echo json_encode(['success' => false, 'message' => 'Tanggal selesai harus lebih besar dari tanggal mulai']);
        return;
    }
    
    // Check if username exists
    $existingUser = $supabase->select('users', 'id', ['username' => $username]);
    if (!isset($existingUser['error']) && !empty($existingUser)) {
        echo json_encode(['success' => false, 'message' => 'Username sudah terdaftar']);
        return;
    }
    
    // Check if email exists
    $existingEmail = $supabase->select('users', 'id', ['email' => $email]);
    if (!isset($existingEmail['error']) && !empty($existingEmail)) {
        echo json_encode(['success' => false, 'message' => 'Email sudah terdaftar']);
        return;
    }
    
    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert user to Supabase
    $result = $supabase->insert('users', [
        'username' => $username,
        'email' => $email,
        'password' => $hashed_password,
        'full_name' => $full_name,
        'division' => $division,
        'internship_start_date' => $internship_start_date,
        'internship_end_date' => $internship_end_date,
        'role' => 'user'
    ]);
    
    if (isset($result['error'])) {
        echo json_encode(['success' => false, 'message' => 'Registrasi gagal. Silakan coba lagi.']);
    } else {
        echo json_encode([
            'success' => true,
            'message' => 'Registrasi berhasil! Silakan login dengan akun Anda.'
        ]);
    }
}

function logout() {
    session_destroy();
    echo json_encode([
        'success' => true,
        'message' => 'Logout berhasil',
        'redirect' => 'index.php'
    ]);
}
?>
