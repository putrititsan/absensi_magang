<?php
/**
 * Users API - Supabase Version
 * Sistem Absensi Magang
 */

// Set timezone to Indonesia (WIB)
date_default_timezone_set('Asia/Jakarta');

define('ABSEN_ACCESS', true);
require_once '../config.php';

header('Content-Type: application/json');

if (!isLoggedIn() || !isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {
    case 'get_all':
        getAllUsers();
        break;
    case 'get_stats':
        getDashboardStats();
        break;
    case 'delete':
        deleteUser();
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}

function getAllUsers() {
    global $supabase;
    
    // Get all users with role = 'user'
    $users = $supabase->select('users', '*', ['role' => 'user']);
    
    if (isset($users['error'])) {
        echo json_encode(['success' => false, 'message' => 'Gagal mengambil data']);
        return;
    }
    
    $data = [];
    foreach ($users as $user) {
        // Get attendance count
        $attendance = $supabase->select('attendance', 'id', ['user_id' => $user['id']]);
        $user['total_attendance'] = isset($attendance['error']) ? 0 : count($attendance);
        
        // Get certificates count
        $certificates = $supabase->select('certificates', 'id', ['user_id' => $user['id']]);
        $user['total_certificates'] = isset($certificates['error']) ? 0 : count($certificates);
        
        // Get profile photo URL
        if ($user['profile_photo'] !== 'default.jpg') {
            $user['profile_photo_url'] = $supabase->getPublicUrl(BUCKET_PROFILE, $user['profile_photo']);
        } else {
            $user['profile_photo_url'] = BASE_URL . 'assets/images/default-avatar.png';
        }
        
        $data[] = $user;
    }
    
    // Sort by created_at descending
    usort($data, function($a, $b) {
        return strtotime($b['created_at']) - strtotime($a['created_at']);
    });
    
    echo json_encode(['success' => true, 'data' => $data]);
}

function getDashboardStats() {
    global $supabase;
    
    // Total users (role = 'user')
    $users = $supabase->select('users', 'id', ['role' => 'user']);
    $totalUsers = isset($users['error']) ? 0 : count($users);
    
    // Total attendance today
    $today = date('Y-m-d');
    $todayAttendance = $supabase->select('attendance', 'id', ['date' => $today]);
    $todayAttendanceCount = isset($todayAttendance['error']) ? 0 : count($todayAttendance);
    
    // Total certificates
    $certificates = $supabase->select('certificates', 'id');
    $totalCertificates = isset($certificates['error']) ? 0 : count($certificates);
    
    // Total attendance this month
    $firstDayOfMonth = date('Y-m-01');
    $lastDayOfMonth = date('Y-m-t');
    
    // Get all attendance this month (Supabase doesn't have BETWEEN in simple select, so we filter in PHP)
    $allAttendance = $supabase->select('attendance', 'date');
    $monthAttendanceCount = 0;
    
    if (!isset($allAttendance['error'])) {
        foreach ($allAttendance as $att) {
            $attDate = $att['date'];
            if ($attDate >= $firstDayOfMonth && $attDate <= $lastDayOfMonth) {
                $monthAttendanceCount++;
            }
        }
    }
    
    // Recent activities (last 10)
    $attendances = $supabase->select('attendance', '*');
    
    $recentActivities = [];
    if (!isset($attendances['error'])) {
        // Sort by created_at descending
        usort($attendances, function($a, $b) {
            return strtotime($b['created_at']) - strtotime($a['created_at']);
        });
        
        // Get top 10 with user info
        for ($i = 0; $i < min(10, count($attendances)); $i++) {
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
                $att['time'] = $att['time'];
            } elseif (isset($att['created_at'])) {
                // Extract time from timestamp (HH:MM:SS format)
                $timestamp = strtotime($att['created_at']);
                $att['time'] = date('H:i:s', $timestamp);
            } else {
                $att['time'] = null;
            }
            
            $recentActivities[] = $att;
        }
    }
    
    echo json_encode([
        'success' => true,
        'data' => [
            'total_users' => $totalUsers,
            'today_attendance' => $todayAttendanceCount,
            'total_certificates' => $totalCertificates,
            'month_attendance' => $monthAttendanceCount,
            'recent_activities' => $recentActivities
        ]
    ]);
}

function deleteUser() {
    global $supabase;
    
    $userId = $_POST['id'] ?? '';
    
    if (empty($userId)) {
        echo json_encode(['success' => false, 'message' => 'ID tidak valid']);
        return;
    }
    
    // Get user data
    $users = $supabase->select('users', '*', ['id' => $userId]);
    
    if (isset($users['error']) || empty($users)) {
        echo json_encode(['success' => false, 'message' => 'User tidak ditemukan']);
        return;
    }
    
    $user = $users[0];
    
    // Prevent deleting admin
    if ($user['role'] === 'admin') {
        echo json_encode(['success' => false, 'message' => 'Tidak dapat menghapus admin']);
        return;
    }
    
    // Delete user (CASCADE will delete related records)
    $result = $supabase->delete('users', ['id' => $userId]);
    
    if (isset($result['error'])) {
        echo json_encode(['success' => false, 'message' => 'Gagal menghapus user']);
        return;
    }
    
    // Delete profile photo if not default
    if ($user['profile_photo'] !== 'default.jpg') {
        $supabase->deleteFile(BUCKET_PROFILE, $user['profile_photo']);
    }
    
    // Delete user's certificates from storage
    $certificates = $supabase->select('certificates', 'certificate_file', ['user_id' => $userId]);
    if (!isset($certificates['error'])) {
        foreach ($certificates as $cert) {
            $supabase->deleteFile(BUCKET_CERTIFICATE, $cert['certificate_file']);
        }
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'User berhasil dihapus'
    ]);
}
?>
