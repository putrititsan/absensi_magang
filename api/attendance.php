<?php
/**
 * Attendance API - Supabase Version
 * Sistem Absensi Magang
 */

// Set timezone to Indonesia (WIB)
date_default_timezone_set('Asia/Jakarta');

define('ABSEN_ACCESS', true);
require_once '../config.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {
    case 'submit':
        submitAttendance();
        break;
    case 'get':
        getAttendance();
        break;
    case 'get_today':
        getTodayAttendance();
        break;
    case 'get_stats':
        getStats();
        break;
    case 'get_all':
        getAllAttendance();
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}

function submitAttendance() {
    global $supabase;
    $userId = getUserId();
    $status = $_POST['status'] ?? '';
    $reason = $_POST['reason'] ?? null;
    $date = date('Y-m-d');
    $time = date('H:i:s');
    $dayOfWeek = date('N'); // 1 (Monday) to 7 (Sunday)
    
    // Validate weekday (Monday-Friday only)
    // Uncomment below line to disable weekend validation for testing
    // $dayOfWeek = 1; // Force weekday for testing
    
    if ($dayOfWeek >= 6) { // 6 = Saturday, 7 = Sunday
        echo json_encode([
            'success' => false, 
            'message' => 'Absensi hanya dapat dilakukan pada hari Senin - Jumat',
            'debug' => ['day_of_week' => $dayOfWeek, 'current_date' => $date]
        ]);
        return;
    }
    
    if (empty($status)) {
        echo json_encode(['success' => false, 'message' => 'Status harus dipilih']);
        return;
    }
    
    // Validate izin status
    if ($status === 'izin') {
        if (empty($reason)) {
            echo json_encode(['success' => false, 'message' => 'Alasan izin harus diisi']);
            return;
        }
        
        if (!isset($_FILES['proof_file']) || $_FILES['proof_file']['error'] === UPLOAD_ERR_NO_FILE) {
            echo json_encode(['success' => false, 'message' => 'Bukti pendukung harus diupload untuk status izin']);
            return;
        }
    }
    
    // Check if already submitted today using RPC function
    $hasAttendance = $supabase->rpc('has_attendance_today', ['p_user_id' => $userId]);
    
    if (!isset($hasAttendance['error']) && $hasAttendance === true) {
        echo json_encode(['success' => false, 'message' => 'Anda sudah melakukan absensi hari ini']);
        return;
    }
    
    // Handle file upload if izin
    $proofFileName = null;
    if ($status === 'izin' && isset($_FILES['proof_file']) && $_FILES['proof_file']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['proof_file'];
        $allowed = ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx'];
        $filename = $file['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (!in_array($ext, $allowed)) {
            echo json_encode(['success' => false, 'message' => 'Format file tidak didukung. Gunakan JPG, PNG, PDF, DOC, atau DOCX']);
            return;
        }
        
        if ($file['size'] > 5 * 1024 * 1024) {
            echo json_encode(['success' => false, 'message' => 'Ukuran file maksimal 5MB']);
            return;
        }
        
        // Generate unique filename
        $proofFileName = 'proof_' . $userId . '_' . time() . '.' . $ext;
        
        // Upload to Supabase Storage (Profil bucket - public and already exists)
        $uploadResult = $supabase->uploadFile(BUCKET_ATTENDANCE, $proofFileName, $file['tmp_name'], $file['type']);
        
        if (isset($uploadResult['error'])) {
            // Log detailed error for debugging
            error_log('Upload Error: ' . print_r($uploadResult, true));
            
            $errorMsg = 'Gagal mengupload file bukti: ' . ($uploadResult['message'] ?? 'Unknown error');
            
            // Add more details if available
            if (isset($uploadResult['response'])) {
                $errorMsg .= ' - Response: ' . $uploadResult['response'];
            }
            if (isset($uploadResult['url'])) {
                $errorMsg .= ' - URL: ' . $uploadResult['url'];
            }
            
            echo json_encode(['success' => false, 'message' => $errorMsg, 'debug' => $uploadResult]);
            return;
        }
    }
    
    // Insert attendance
    $attendanceData = [
        'user_id' => $userId,
        'date' => $date,
        'time' => $time,
        'status' => $status,
        'reason' => $reason,
        'proof_file' => $proofFileName
    ];
    
    $result = $supabase->insert('attendance', $attendanceData);
    
    if (isset($result['error'])) {
        // Delete uploaded file if database insert fails
        if ($proofFileName) {
            $supabase->deleteFile(BUCKET_ATTENDANCE, $proofFileName);
        }
        
        $errorMsg = $result['error']['message'] ?? 'Gagal menyimpan absensi';
        echo json_encode(['success' => false, 'message' => $errorMsg, 'debug' => $result['error']]);
    } else {
        echo json_encode([
            'success' => true,
            'message' => 'Absensi berhasil disimpan'
        ]);
    }
}

function getAttendance() {
    global $supabase;
    $userId = getUserId();
    $month = $_GET['month'] ?? date('m');
    $year = $_GET['year'] ?? date('Y');
    
    // Get attendance for specific month using SQL-like query
    $attendance = $supabase->select('attendance', '*', [
        'user_id' => $userId
        // Note: Month/Year filtering will need custom endpoint or RPC
        // For now, we'll filter in PHP
    ]);
    
    if (isset($attendance['error'])) {
        echo json_encode(['success' => false, 'message' => 'Gagal memuat data']);
        return;
    }
    
    // Filter by month and year in PHP
    $filtered = array_filter($attendance, function($item) use ($month, $year) {
        $itemDate = strtotime($item['date']);
        return date('m', $itemDate) == $month && date('Y', $itemDate) == $year;
    });
    
    // Re-index array and sort by date DESC
    $filtered = array_values($filtered);
    usort($filtered, function($a, $b) {
        return strtotime($b['date']) - strtotime($a['date']);
    });
    
    echo json_encode(['success' => true, 'data' => $filtered]);
}

function getTodayAttendance() {
    global $supabase;
    $userId = getUserId();
    $date = date('Y-m-d');
    
    $attendance = $supabase->select('attendance', '*', [
        'user_id' => $userId,
        'date' => $date
    ]);
    
    if (isset($attendance['error']) || empty($attendance)) {
        echo json_encode(['success' => true, 'hasAttendance' => false]);
    } else {
        echo json_encode([
            'success' => true, 
            'data' => $attendance[0], 
            'hasAttendance' => true
        ]);
    }
}

function getStats() {
    global $supabase;
    $userId = getUserId();
    
    // Use RPC function for better performance
    $stats = $supabase->rpc('get_user_attendance_stats', ['p_user_id' => $userId]);
    
    if (isset($stats['error']) || empty($stats)) {
        // Fallback: calculate in PHP
        $allAttendance = $supabase->select('attendance', '*', ['user_id' => $userId]);
        
        if (isset($allAttendance['error'])) {
            echo json_encode(['success' => false, 'message' => 'Gagal memuat statistik']);
            return;
        }
        
        $hadir = count(array_filter($allAttendance, fn($a) => $a['status'] === 'hadir'));
        $izin = count(array_filter($allAttendance, fn($a) => $a['status'] === 'izin'));
        
        echo json_encode([
            'success' => true,
            'data' => [
                'hadir' => $hadir,
                'izin' => $izin,
                'total' => $hadir + $izin
            ]
        ]);
    } else {
        $stat = $stats[0];
        echo json_encode([
            'success' => true,
            'data' => [
                'hadir' => $stat['total_hadir'],
                'izin' => $stat['total_izin'],
                'total' => $stat['total_attendance']
            ]
        ]);
    }
}

function getAllAttendance() {
    global $supabase;
    
    if (!isAdmin()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        return;
    }
    
    // Use manual query (more reliable for now)
    // RPC can be used after migration_update_rpc_functions_fixed.sql is run
    $attendances = $supabase->select('attendance', '*');
    
    if (isset($attendances['error'])) {
        echo json_encode(['success' => false, 'message' => 'Gagal memuat data']);
        return;
    }
    
    // Sort by created_at descending
    usort($attendances, function($a, $b) {
        return strtotime($b['created_at']) - strtotime($a['created_at']);
    });
    
    // Get user info for each attendance (limit to 100 for performance)
    $data = [];
    for ($i = 0; $i < min(100, count($attendances)); $i++) {
        $att = $attendances[$i];
        
        // Get user info including division
        $user = $supabase->select('users', 'full_name,username,division', ['id' => $att['user_id']]);
        if (!isset($user['error']) && !empty($user)) {
            $att['full_name'] = $user[0]['full_name'];
            $att['username'] = $user[0]['username'];
            $att['division'] = $user[0]['division'] ?? null;
        } else {
            $att['full_name'] = 'Unknown';
            $att['username'] = 'unknown';
            $att['division'] = null;
        }
        
        // Format time consistently: use 'time' field if exists, else extract from created_at
        if (isset($att['time']) && !empty($att['time'])) {
            // Keep the time field as is
            $timeValue = $att['time'];
        } elseif (isset($att['created_at'])) {
            // Extract time from timestamp (HH:MM:SS format)
            $timestamp = strtotime($att['created_at']);
            $timeValue = date('H:i:s', $timestamp);
        } else {
            $timeValue = null;
        }
        
        $data[] = [
            'id' => $att['id'],
            'user_id' => $att['user_id'],
            'full_name' => $att['full_name'],
            'username' => $att['username'],
            'division' => $att['division'],
            'date' => $att['date'],
            'time' => $timeValue,
            'status' => $att['status'],
            'reason' => $att['reason'] ?? null,
            'proof_file' => $att['proof_file'] ?? null,
            'proof_url' => !empty($att['proof_file']) ? $supabase->getPublicUrl(BUCKET_ATTENDANCE, $att['proof_file']) : null,
            'created_at' => $att['created_at']
        ];
    }
    
    echo json_encode(['success' => true, 'data' => $data]);
}
?>
