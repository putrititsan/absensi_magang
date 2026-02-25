<?php
/**
 * Supabase Configuration
 * Sistem Absensi Magang
 * 
 * Setup Guide:
 * 1. Create account at https://supabase.com
 * 2. Create new project
 * 3. Get your API credentials from Settings > API
 * 4. Update the credentials below
 * 5. Run supabase_schema.sql in SQL Editor
 */

// Prevent direct access
defined('ABSEN_ACCESS') or define('ABSEN_ACCESS', true);

// Supabase Configuration
define('SUPABASE_URL', 'https://nhmgvlbnzmohfqqrjnze.supabase.co');
define('SUPABASE_ANON_KEY', 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im5obWd2bGJuem1vaGZxcXJqbnplIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NzE1MjM1NzAsImV4cCI6MjA4NzA5OTU3MH0.4VnCHYoxqEUOnumCPgMmNLmVpnOJNQZrD7MH2OWmrr8'); // Get from Supabase Dashboard if different
define('SUPABASE_SERVICE_KEY', 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im5obWd2bGJuem1vaGZxcXJqbnplIiwicm9sZSI6InNlcnZpY2Vfcm9sZSIsImlhdCI6MTc3MTUyMzU3MCwiZXhwIjoyMDg3MDk5NTcwfQ.YXD3iOMNCugwu5LlIi5_QB4CGzUXbzcWfTNYbuy9cww'); // For admin operations

// Application Configuration
define('BASE_URL', 'http://localhost:8000/');

// Supabase Storage Configuration
// Bucket names: 'Profil' (public) dan 'Sertifikat' (private)
// IMPORTANT: Nama bucket CASE-SENSITIVE! Harus match persis dengan nama di Supabase Dashboard
define('UPLOAD_URL', SUPABASE_URL . '/storage/v1/object/public/');
define('BUCKET_PROFILE', 'Profil');
define('BUCKET_CERTIFICATE', 'Sertifikat');
define('BUCKET_ATTENDANCE', 'attendance-proofs'); // New bucket for attendance proof files

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    // Set session cookie parameters for localhost:8000
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => false,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}

/**
 * Supabase REST API Client Class
 */
class SupabaseClient {
    private $url;
    private $key;
    
    public function __construct($url = SUPABASE_URL, $key = SUPABASE_SERVICE_KEY) {
        $this->url = rtrim($url, '/');
        $this->key = $key;
    }
    
    /**
     * Make HTTP request to Supabase
     */
    private function request($method, $endpoint, $data = null, $headers = []) {
        $url = $this->url . '/rest/v1/' . $endpoint;
        
        $defaultHeaders = [
            'apikey: ' . $this->key,
            'Authorization: Bearer ' . $this->key,
            'Content-Type: application/json',
            'Prefer: return=representation'
        ];
        
        $allHeaders = array_merge($defaultHeaders, $headers);
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $allHeaders);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
        
        if ($data !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode >= 400) {
            return ['error' => true, 'message' => 'Request failed', 'data' => $response];
        }
        
        return json_decode($response, true);
    }
    
    /**
     * SELECT query
     */
    public function select($table, $columns = '*', $filters = []) {
        $endpoint = $table . '?select=' . $columns;
        
        foreach ($filters as $key => $value) {
            if (is_array($value)) {
                // Support for operators like eq, gt, lt, etc.
                $operator = $value['op'] ?? 'eq';
                $val = $value['value'];
                $endpoint .= '&' . $key . '=' . $operator . '.' . urlencode($val);
            } else {
                $endpoint .= '&' . $key . '=eq.' . urlencode($value);
            }
        }
        
        return $this->request('GET', $endpoint);
    }
    
    /**
     * INSERT query
     */
    public function insert($table, $data) {
        return $this->request('POST', $table, $data);
    }
    
    /**
     * UPDATE query
     */
    public function update($table, $data, $filters = []) {
        $endpoint = $table;
        $first = true;
        
        foreach ($filters as $key => $value) {
            $endpoint .= ($first ? '?' : '&') . $key . '=eq.' . urlencode($value);
            $first = false;
        }
        
        return $this->request('PATCH', $endpoint, $data);
    }
    
    /**
     * DELETE query
     */
    public function delete($table, $filters = []) {
        $endpoint = $table;
        $first = true;
        
        foreach ($filters as $key => $value) {
            $endpoint .= ($first ? '?' : '&') . $key . '=eq.' . urlencode($value);
            $first = false;
        }
        
        return $this->request('DELETE', $endpoint);
    }
    
    /**
     * Upload file to Supabase Storage
     * @param string $bucket - Bucket name
     * @param string $path - File path in bucket
     * @param string $filePath - Local file path or tmp_name
     * @param string $contentType - MIME type
     */
    public function uploadFile($bucket, $path, $filePath, $contentType = 'application/octet-stream') {
        $url = $this->url . '/storage/v1/object/' . $bucket . '/' . $path;
        
        // Check if file exists
        if (!file_exists($filePath)) {
            return ['error' => true, 'message' => 'File not found: ' . $filePath];
        }
        
        // Detect content type if not provided
        if ($contentType === 'application/octet-stream' && file_exists($filePath)) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $contentType = finfo_file($finfo, $filePath);
            finfo_close($finfo);
        }
        
        $headers = [
            'apikey: ' . $this->key,
            'Authorization: Bearer ' . $this->key,
            'Content-Type: ' . $contentType,
            'x-upsert: true' // Allow overwriting existing files
        ];
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, file_get_contents($filePath));
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);
        
        if ($httpCode >= 400) {
            return [
                'error' => true, 
                'message' => 'Upload failed with HTTP ' . $httpCode,
                'response' => $response,
                'curl_error' => $curlError,
                'url' => $url
            ];
        }
        
        return json_decode($response, true) ?: ['success' => true];
    }
    
    /**
     * Get public URL for file
     */
    public function getPublicUrl($bucket, $path) {
        return $this->url . '/storage/v1/object/public/' . $bucket . '/' . $path;
    }
    
    /**
     * Get signed URL for private file
     * @param string $bucket - Bucket name
     * @param string $path - File path
     * @param int $expiresIn - Expiration time in seconds (default: 3600 = 1 hour)
     */
    public function getSignedUrl($bucket, $path, $expiresIn = 3600) {
        $url = $this->url . '/storage/v1/object/sign/' . $bucket . '/' . $path;
        
        $headers = [
            'apikey: ' . $this->key,
            'Authorization: Bearer ' . $this->key,
            'Content-Type: application/json'
        ];
        
        $data = json_encode(['expiresIn' => $expiresIn]);
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode >= 400) {
            return null;
        }
        
        $result = json_decode($response, true);
        
        // Return full signed URL
        if (isset($result['signedURL'])) {
            return $this->url . '/storage/v1' . $result['signedURL'];
        }
        
        return null;
    }
    
    /**
     * Delete file from storage
     */
    public function deleteFile($bucket, $path) {
        $url = $this->url . '/storage/v1/object/' . $bucket . '/' . $path;
        
        $headers = [
            'apikey: ' . $this->key,
            'Authorization: Bearer ' . $this->key
        ];
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
        
        $response = curl_exec($ch);
        curl_close($ch);
        
        return json_decode($response, true);
    }
    
    /**
     * Execute RPC (Remote Procedure Call) function
     */
    public function rpc($functionName, $params = []) {
        $endpoint = 'rpc/' . $functionName;
        return $this->request('POST', $endpoint, $params);
    }
}

// Initialize Supabase client with SERVICE ROLE key (required for full access)
$supabase = new SupabaseClient(SUPABASE_URL, SUPABASE_SERVICE_KEY);

// Helper function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Helper function to check if user is admin
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// Helper function to get current user ID
function getUserId() {
    return $_SESSION['user_id'] ?? null;
}

// Helper function to redirect
function redirect($url) {
    header("Location: " . BASE_URL . $url);
    exit;
}

/**
 * Example Usage:
 * 
 * // Select
 * $users = $supabase->select('users', '*', ['role' => 'user']);
 * 
 * // Insert
 * $supabase->insert('users', [
 *     'username' => 'john',
 *     'email' => 'john@example.com',
 *     'password' => password_hash('password', PASSWORD_DEFAULT)
 * ]);
 * 
 * // Update
 * $supabase->update('users', 
 *     ['full_name' => 'John Doe'], 
 *     ['id' => 1]
 * );
 * 
 * // Delete
 * $supabase->delete('users', ['id' => 1]);
 * 
 * // RPC Function
 * $stats = $supabase->rpc('get_user_attendance_stats', ['p_user_id' => 1]);
 * 
 * // Upload File
 * $supabase->uploadFile('profiles', 'user_1.jpg', $_FILES['photo']);
 * 
 * // Get Public URL
 * $url = $supabase->getPublicUrl('profiles', 'user_1.jpg');
 */
?>
