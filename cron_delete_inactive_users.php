<?php
/**
 * Auto-Delete Inactive Users Cron Job
 * 
 * This script automatically deletes user accounts that have been inactive for 30+ days.
 * Run this script daily via cron job or task scheduler.
 * 
 * Cron setup (run daily at 2 AM):
 * 0 2 * * * php /path/to/cron_delete_inactive_users.php
 * 
 * Windows Task Scheduler:
 * Program: C:\xampp\php\php.exe
 * Arguments: D:\xampp\htdocs\Absen_Magang1\cron_delete_inactive_users.php
 * Trigger: Daily at 2:00 AM
 */

// Prevent direct browser access
if (php_sapi_name() !== 'cli') {
    die('This script can only be run from command line');
}

define('ABSEN_ACCESS', true);
require_once __DIR__ . '/config.php';

// Log file
$logFile = __DIR__ . '/logs/auto_delete_inactive.log';
$logDir = dirname($logFile);
if (!file_exists($logDir)) {
    mkdir($logDir, 0755, true);
}

function logMessage($message) {
    global $logFile;
    $timestamp = date('Y-m-d H:i:s');
    file_put_contents($logFile, "[$timestamp] $message\n", FILE_APPEND);
    echo "[$timestamp] $message\n";
}

logMessage("=== Starting Auto-Delete Inactive Users ===");

try {
    // Calculate cutoff date (30 days ago)
    $thirtyDaysAgo = date('Y-m-d H:i:s', strtotime('-30 days'));
    logMessage("Cutoff date: $thirtyDaysAgo");
    
    // Get inactive users (excluding admins)
    $inactiveUsers = $supabase->select('users', 'id,username,email,last_login_at,role', [
        'role' => 'user'
    ]);
    
    if (isset($inactiveUsers['error'])) {
        throw new Exception("Failed to fetch users: " . $inactiveUsers['error']);
    }
    
    $deletedCount = 0;
    $skippedCount = 0;
    
    foreach ($inactiveUsers as $user) {
        // Skip if no last_login_at (shouldn't happen after migration)
        if (empty($user['last_login_at'])) {
            logMessage("Skipped user {$user['username']} (no last_login_at)");
            $skippedCount++;
            continue;
        }
        
        // Check if inactive for 30+ days
        $lastLogin = strtotime($user['last_login_at']);
        $daysSinceLogin = (time() - $lastLogin) / (60 * 60 * 24);
        
        if ($daysSinceLogin >= 30) {
            // Delete user
            $result = $supabase->delete('users', [
                'id' => $user['id']
            ]);
            
            if (isset($result['error'])) {
                logMessage("Failed to delete user {$user['username']}: " . $result['error']);
            } else {
                logMessage("Deleted user {$user['username']} (inactive for " . round($daysSinceLogin) . " days)");
                $deletedCount++;
            }
        } else {
            $daysRemaining = 30 - floor($daysSinceLogin);
            logMessage("User {$user['username']} will be deleted in $daysRemaining days");
            $skippedCount++;
        }
    }
    
    logMessage("=== Summary ===");
    logMessage("Deleted: $deletedCount users");
    logMessage("Active/Pending: $skippedCount users");
    logMessage("=== Completed Successfully ===");
    
} catch (Exception $e) {
    logMessage("ERROR: " . $e->getMessage());
    exit(1);
}

exit(0);
