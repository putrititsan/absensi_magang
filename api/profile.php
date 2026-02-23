<?php
/**
 * Profile API - Supabase Version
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

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {
    case 'get':
        getProfile();
        break;
    case 'update':
        updateProfile();
        break;
    case 'upload_photo':
        uploadPhoto();
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}

function getProfile() {
    global $supabase;
    $userId = getUserId();
    
    $users = $supabase->select('users', 'id,username,email,full_name,division,internship_start_date,internship_end_date,profile_photo,role,created_at', [
        'id' => $userId
    ]);
    
    if (isset($users['error']) || empty($users)) {
        echo json_encode(['success' => false, 'message' => 'User tidak ditemukan']);
        return;
    }
    
    $data = $users[0];
    
    // Get profile photo URL from Supabase Storage
    if ($data['profile_photo'] !== 'default.jpg') {
        $data['profile_photo_url'] = $supabase->getPublicUrl('profiles', $data['profile_photo']);
    } else {
        $data['profile_photo_url'] = BASE_URL . 'assets/images/default-avatar.png';
    }
    
    echo json_encode(['success' => true, 'data' => $data]);
}

function updateProfile() {
    global $supabase;
    $userId = getUserId();
    
    $full_name = $_POST['full_name'] ?? '';
    $division = $_POST['division'] ?? null;
    $internship_start_date = $_POST['internship_start_date'] ?? null;
    $internship_end_date = $_POST['internship_end_date'] ?? null;
    
    // Get user role
    $users = $supabase->select('users', 'role', ['id' => $userId]);
    $isAdmin = !empty($users) && $users[0]['role'] === 'admin';
    
    // Validation: admin tidak perlu division dan internship dates
    if (empty($full_name)) {
        echo json_encode(['success' => false, 'message' => 'Nama lengkap harus diisi']);
        return;
    }
    
    if (!$isAdmin && (empty($division) || empty($internship_start_date) || empty($internship_end_date))) {
        echo json_encode(['success' => false, 'message' => 'Semua field harus diisi']);
        return;
    }
    
    // Validate dates for non-admin
    if (!$isAdmin && strtotime($internship_start_date) >= strtotime($internship_end_date)) {
        echo json_encode(['success' => false, 'message' => 'Tanggal selesai harus lebih besar dari tanggal mulai']);
        return;
    }
    
    // Prepare update data based on role
    $updateData = ['full_name' => $full_name];
    
    // Only update division and dates for non-admin users
    if (!$isAdmin) {
        $updateData['division'] = $division;
        $updateData['internship_start_date'] = $internship_start_date;
        $updateData['internship_end_date'] = $internship_end_date;
    }
    
    $result = $supabase->update('users', $updateData, [
        'id' => $userId
    ]);
    
    if (isset($result['error'])) {
        // Return detailed error for debugging
        $errorMsg = isset($result['data']) ? json_decode($result['data'], true) : $result;
        echo json_encode(['success' => false, 'message' => 'Gagal memperbarui profile', 'error' => $errorMsg]);
        return;
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Profile berhasil diperbarui'
    ]);
}

function uploadPhoto() {
    global $supabase;
    $userId = getUserId();
    
    if (!isset($_FILES['photo']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
        $errorMsg = isset($_FILES['photo']) ? 'Upload error code: ' . $_FILES['photo']['error'] : 'No file uploaded';
        echo json_encode(['success' => false, 'message' => 'File tidak valid', 'debug' => $errorMsg]);
        return;
    }
    
    $file = $_FILES['photo'];
    $allowed = ['jpg', 'jpeg', 'png', 'gif'];
    $filename = $file['name'];
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    
    if (!in_array($ext, $allowed)) {
        echo json_encode(['success' => false, 'message' => 'Format file tidak didukung. Gunakan JPG, PNG, atau GIF']);
        return;
    }
    
    if ($file['size'] > 5 * 1024 * 1024) {
        echo json_encode(['success' => false, 'message' => 'Ukuran file maksimal 5MB']);
        return;
    }
    
    // Generate unique filename
    $newFilename = 'profile_' . $userId . '_' . time() . '.' . $ext;
    
    // Get old profile photo
    $users = $supabase->select('users', 'profile_photo', ['id' => $userId]);
    $oldPhoto = !empty($users) && isset($users[0]['profile_photo']) ? $users[0]['profile_photo'] : 'default.jpg';
    
    // Upload to Supabase Storage
    $uploadResult = $supabase->uploadFile(BUCKET_PROFILE, $newFilename, $file['tmp_name'], $file['type']);
    
    if (isset($uploadResult['error'])) {
        echo json_encode([
            'success' => false, 
            'message' => 'Gagal mengupload file ke storage',
            'error_detail' => $uploadResult['message'] ?? 'Unknown error',
            'response' => $uploadResult['response'] ?? null
        ]);
        return;
    }
    
    // Update database
    $result = $supabase->update('users', [
        'profile_photo' => $newFilename
    ], [
        'id' => $userId
    ]);
    
    if (isset($result['error'])) {
        echo json_encode(['success' => false, 'message' => 'Gagal menyimpan ke database']);
        return;
    }
    
    // Delete old photo if not default
    if ($oldPhoto !== 'default.jpg') {
        $supabase->deleteFile(BUCKET_PROFILE, $oldPhoto);
    }
    
    $photoUrl = $supabase->getPublicUrl(BUCKET_PROFILE, $newFilename);
    
    echo json_encode([
        'success' => true,
        'message' => 'Foto profile berhasil diperbarui',
        'photo_url' => $photoUrl
    ]);
}
?>
