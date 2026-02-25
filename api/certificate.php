<?php
/**
 * Certificate API - Supabase Version
 * Sistem Absensi Magang
 */

define('ABSEN_ACCESS', true);
require_once '../config.php';

// Don't set JSON header for download action
$action = $_POST['action'] ?? $_GET['action'] ?? '';
if ($action !== 'download') {
    header('Content-Type: application/json');
}

if (!isLoggedIn()) {
    if ($action === 'download') {
        die('Unauthorized');
    }
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

switch ($action) {
    case 'upload':
        uploadCertificate();
        break;
    case 'get_user':
        getUserCertificates();
        break;
    case 'get_all':
        getAllCertificates();
        break;
    case 'delete':
        deleteCertificate();
        break;
    case 'download':
        downloadCertificate();
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}

function uploadCertificate() {
    global $supabase;
    
    if (!isAdmin()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        return;
    }
    
    $targetUserId = $_POST['user_id'] ?? '';
    
    if (empty($targetUserId)) {
        echo json_encode(['success' => false, 'message' => 'User harus dipilih']);
        return;
    }
    
    if (!isset($_FILES['certificate']) || $_FILES['certificate']['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['success' => false, 'message' => 'File tidak valid']);
        return;
    }
    
    $file = $_FILES['certificate'];
    $allowed = ['pdf', 'jpg', 'jpeg', 'png'];
    $filename = $file['name'];
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    
    if (!in_array($ext, $allowed)) {
        echo json_encode(['success' => false, 'message' => 'Format file tidak didukung. Gunakan PDF, JPG, atau PNG']);
        return;
    }
    
    if ($file['size'] > 10 * 1024 * 1024) {
        echo json_encode(['success' => false, 'message' => 'Ukuran file maksimal 10MB']);
        return;
    }
    
    // Generate unique filename
    $newFilename = 'certificate_' . $targetUserId . '_' . time() . '.' . $ext;
    
    // Upload to Supabase Storage (private bucket)
    $uploadResult = $supabase->uploadFile(BUCKET_CERTIFICATE, $newFilename, $file['tmp_name'], $file['type']);
    
    if (isset($uploadResult['error'])) {
        echo json_encode(['success' => false, 'message' => 'Gagal mengupload file: ' . ($uploadResult['message'] ?? 'Unknown error')]);
        return;
    }
    
    // Insert to database
    $uploadedBy = getUserId();
    $result = $supabase->insert('certificates', [
        'user_id' => (int)$targetUserId,
        'certificate_file' => $newFilename,
        'uploaded_by' => $uploadedBy
    ]);
    
    if (isset($result['error'])) {
        echo json_encode(['success' => false, 'message' => 'Gagal menyimpan ke database: ' . ($result['message'] ?? 'Unknown error')]);
        return;
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Sertifikat berhasil diupload'
    ]);
}

function getUserCertificates() {
    global $supabase;
    $userId = getUserId();
    
    // Get certificates with uploader info
    $certificates = $supabase->select('certificates', '*', ['user_id' => $userId]);
    
    if (isset($certificates['error'])) {
        echo json_encode(['success' => false, 'message' => 'Gagal mengambil data']);
        return;
    }
    
    $data = [];
    foreach ($certificates as $cert) {
        // Get uploader name
        $uploader = $supabase->select('users', 'full_name', ['id' => $cert['uploaded_by']]);
        $cert['uploaded_by_name'] = !empty($uploader) ? $uploader[0]['full_name'] : 'Unknown';
        
        // Get signed URL for private file (valid for 1 hour)
        $cert['certificate_url'] = $supabase->getSignedUrl(BUCKET_CERTIFICATE, $cert['certificate_file'], 3600);
        
        $data[] = $cert;
    }
    
    echo json_encode(['success' => true, 'data' => $data]);
}

function getAllCertificates() {
    global $supabase;
    
    if (!isAdmin()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        return;
    }
    
    // Get all certificates
    $certificates = $supabase->select('certificates', '*');
    
    if (isset($certificates['error'])) {
        echo json_encode(['success' => false, 'message' => 'Gagal mengambil data']);
        return;
    }
    
    $data = [];
    foreach ($certificates as $cert) {
        // Get user info
        $user = $supabase->select('users', 'full_name,username', ['id' => $cert['user_id']]);
        $cert['full_name'] = !empty($user) ? $user[0]['full_name'] : 'Unknown';
        $cert['username'] = !empty($user) ? $user[0]['username'] : 'Unknown';
        
        // Get uploader name
        $uploader = $supabase->select('users', 'full_name', ['id' => $cert['uploaded_by']]);
        $cert['uploaded_by_name'] = !empty($uploader) ? $uploader[0]['full_name'] : 'Unknown';
        
        // Get signed URL for private file
        $cert['certificate_url'] = $supabase->getSignedUrl(BUCKET_CERTIFICATE, $cert['certificate_file'], 3600);
        
        $data[] = $cert;
    }
    
    // Sort by uploaded_at descending
    usort($data, function($a, $b) {
        return strtotime($b['uploaded_at']) - strtotime($a['uploaded_at']);
    });
    
    echo json_encode(['success' => true, 'data' => $data]);
}

function deleteCertificate() {
    global $supabase;
    
    if (!isAdmin()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        return;
    }
    
    $certId = $_POST['id'] ?? '';
    
    if (empty($certId)) {
        echo json_encode(['success' => false, 'message' => 'ID tidak valid']);
        return;
    }
    
    // Get certificate file
    $certificates = $supabase->select('certificates', 'certificate_file', ['id' => $certId]);
    
    if (isset($certificates['error']) || empty($certificates)) {
        echo json_encode(['success' => false, 'message' => 'Sertifikat tidak ditemukan']);
        return;
    }
    
    $certFile = $certificates[0]['certificate_file'];
    
    // Delete from database
    $result = $supabase->delete('certificates', ['id' => $certId]);
    
    if (isset($result['error'])) {
        echo json_encode(['success' => false, 'message' => 'Gagal menghapus sertifikat']);
        return;
    }
    
    // Delete file from storage
    $supabase->deleteFile(BUCKET_CERTIFICATE, $certFile);
    
    echo json_encode([
        'success' => true,
        'message' => 'Sertifikat berhasil dihapus'
    ]);
}

function downloadCertificate() {
    global $supabase;
    $certId = $_GET['id'] ?? '';
    
    if (empty($certId)) {
        die('Invalid ID');
    }
    
    $certificates = $supabase->select('certificates', '*', ['id' => $certId]);
    
    if (isset($certificates['error']) || empty($certificates)) {
        die('Certificate not found');
    }
    
    $cert = $certificates[0];
    
    // Check permission
    if (!isAdmin() && $cert['user_id'] != getUserId()) {
        die('Unauthorized');
    }
    
    // Get signed URL
    $downloadUrl = $supabase->getSignedUrl(BUCKET_CERTIFICATE, $cert['certificate_file'], 60);
    
    // Fetch file from Supabase and stream to browser
    $fileContent = @file_get_contents($downloadUrl);
    
    if ($fileContent === false) {
        die('Failed to download file');
    }
    
    // Detect MIME type from filename
    $ext = strtolower(pathinfo($cert['certificate_file'], PATHINFO_EXTENSION));
    $mimeTypes = [
        'pdf' => 'application/pdf',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png'
    ];
    $mimeType = $mimeTypes[$ext] ?? 'application/octet-stream';
    
    // Set headers for forced download
    header('Content-Type: ' . $mimeType);
    header('Content-Disposition: attachment; filename="' . $cert['certificate_file'] . '"');
    header('Content-Length: ' . strlen($fileContent));
    header('Cache-Control: no-cache, must-revalidate');
    header('Pragma: no-cache');
    
    // Output file content
    echo $fileContent;
    exit;
}
?>
