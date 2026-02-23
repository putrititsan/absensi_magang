<?php
/**
 * Admin Settings API - Supabase Version
 * Sistem Absensi Magang
 */

// Enable error reporting for debugging (comment out in production)
error_reporting(E_ALL);
ini_set('display_errors', 0); // Don't display errors, log them instead
ini_set('log_errors', 1);

define('ABSEN_ACCESS', true);
require_once '../config.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

// Check if user is admin
$userData = $_SESSION['user_data'] ?? null;
if (!$userData || $userData['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Access denied. Admin only.']);
    exit;
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {
    case 'change_username':
        changeUsername();
        break;
    case 'change_password':
        changePassword();
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}

function changeUsername() {
    global $supabase;
    $userId = getUserId();
    
    $currentPassword = $_POST['current_password'] ?? '';
    $newUsername = trim($_POST['new_username'] ?? '');
    
    // Validate input
    if (empty($currentPassword) || empty($newUsername)) {
        echo json_encode(['success' => false, 'message' => 'Semua field harus diisi']);
        return;
    }
    
    // Validate username format
    if (!preg_match('/^[a-zA-Z0-9_]{3,50}$/', $newUsername)) {
        echo json_encode(['success' => false, 'message' => 'Username hanya boleh mengandung huruf, angka, dan underscore (3-50 karakter)']);
        return;
    }
    
    // Get current user data
    $users = $supabase->select('users', 'id,username,password_hash', [
        'id' => $userId
    ]);
    
    if (isset($users['error']) || empty($users)) {
        echo json_encode(['success' => false, 'message' => 'User tidak ditemukan']);
        return;
    }
    
    $user = $users[0];
    
    // Verify current password
    if (!password_verify($currentPassword, $user['password_hash'])) {
        echo json_encode(['success' => false, 'message' => 'Password saat ini salah']);
        return;
    }
    
    // Check if new username already exists
    $existingUser = $supabase->select('users', 'id', [
        'username' => $newUsername
    ]);
    
    if (!empty($existingUser) && $existingUser[0]['id'] != $userId) {
        echo json_encode(['success' => false, 'message' => 'Username sudah digunakan']);
        return;
    }
    
    // Update username
    $result = $supabase->update('users', [
        'username' => $newUsername,
        'updated_at' => date('Y-m-d H:i:s')
    ], [
        'id' => $userId
    ]);
    
    if (isset($result['error'])) {
        echo json_encode(['success' => false, 'message' => 'Gagal mengubah username: ' . $result['error']]);
        return;
    }
    
    // Update session
    $_SESSION['user_data']['username'] = $newUsername;
    
    echo json_encode([
        'success' => true,
        'message' => 'Username berhasil diubah',
        'new_username' => $newUsername
    ]);
}

function changePassword() {
    global $supabase;
    $userId = getUserId();
    
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    // Validate input
    if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
        echo json_encode(['success' => false, 'message' => 'Semua field harus diisi']);
        return;
    }
    
    // Validate password match
    if ($newPassword !== $confirmPassword) {
        echo json_encode(['success' => false, 'message' => 'Password baru dan konfirmasi password tidak cocok']);
        return;
    }
    
    // Validate password strength
    if (strlen($newPassword) < 8) {
        echo json_encode(['success' => false, 'message' => 'Password minimal 8 karakter']);
        return;
    }
    
    // Get current user data
    $users = $supabase->select('users', 'id,password_hash', [
        'id' => $userId
    ]);
    
    if (isset($users['error']) || empty($users)) {
        echo json_encode(['success' => false, 'message' => 'User tidak ditemukan']);
        return;
    }
    
    $user = $users[0];
    
    // Verify current password
    if (!password_verify($currentPassword, $user['password_hash'])) {
        echo json_encode(['success' => false, 'message' => 'Password saat ini salah']);
        return;
    }
    
    // Hash new password
    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
    
    // Update password
    $result = $supabase->update('users', [
        'password_hash' => $hashedPassword,
        'updated_at' => date('Y-m-d H:i:s')
    ], [
        'id' => $userId
    ]);
    
    if (isset($result['error'])) {
        echo json_encode(['success' => false, 'message' => 'Gagal mengubah password: ' . $result['error']]);
        return;
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Password berhasil diubah'
    ]);
}
