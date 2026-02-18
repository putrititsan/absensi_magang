<?php
/**
 * File Koneksi Supabase menggunakan REST API
 * Sistem Absensi Magang Disperindag
 * 
 * KEUNTUNGAN:
 * - Tidak perlu PostgreSQL extension
 * - Tidak perlu IPv6
 * - Mudah digunakan seperti query biasa
 */

// ========================================
// KONFIGURASI SUPABASE API
// ========================================
define('SUPABASE_URL', 'https://mcwpvmowfrliukvizzgf.supabase.co');
define('SUPABASE_API_KEY', 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im1jd3B2bW93ZnJsaXVrdml6emdmIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NzE0MTM4MDIsImV4cCI6MjA4Njk4OTgwMn0.P7cbQjI33ACNEw3nl8e-tQYbFfI9AO7tvSuHgmapk28');
define('SUPABASE_SERVICE_KEY', 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im1jd3B2bW93ZnJsaXVrdml6emdmIiwicm9sZSI6InNlcnZpY2Vfcm9sZSIsImlhdCI6MTc3MTQxMzgwMiwiZXhwIjoyMDg2OTg5ODAyfQ.mz7penvCwyYeVEGEV85tnqCn6_wWBATi1J35IJgdd30');

// ========================================
// HELPER FUNCTIONS
// ========================================

/**
 * Fungsi untuk request ke Supabase REST API
 * 
 * @param string $method HTTP method (GET, POST, PATCH, DELETE)
 * @param string $endpoint Endpoint path (contoh: '/rest/v1/user')
 * @param array $data Data untuk POST/PATCH (optional)
 * @param array $params Query parameters (optional)
 * @return array Response dari API
 */
function supabase_request($method, $endpoint, $data = null, $params = []) {
    $url = SUPABASE_URL . $endpoint;
    
    // Tambahkan query parameters
    if (!empty($params)) {
        $url .= '?' . http_build_query($params);
    }
    
    // Setup cURL
    $ch = curl_init($url);
    
    // Headers
    $headers = [
        'apikey: ' . SUPABASE_SERVICE_KEY,
        'Authorization: Bearer ' . SUPABASE_SERVICE_KEY,
        'Content-Type: application/json',
    ];
    
    // Untuk INSERT/UPDATE, return data yang baru
    if ($method === 'POST' || $method === 'PATCH') {
        $headers[] = 'Prefer: return=representation';
    }
    
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
    
    // Jika ada data, kirim sebagai JSON
    if ($data !== null) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    }
    
    // Execute
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    // Handle error
    if ($error) {
        return ['error' => true, 'message' => $error];
    }
    
    // Parse response
    $result = json_decode($response, true);
    
    // Check HTTP error
    if ($httpCode >= 400) {
        return ['error' => true, 'message' => $result['message'] ?? 'HTTP Error ' . $httpCode, 'code' => $httpCode];
    }
    
    return ['error' => false, 'data' => $result];
}

/**
 * SELECT - Ambil data dari tabel
 * 
 * Contoh:
 * - db_select('user') // SELECT * FROM user
 * - db_select('user', ['username' => 'admin']) // WHERE username = 'admin'
 * - db_select('user', ['level' => 'peserta'], 'nama,email') // SELECT nama,email WHERE level='peserta'
 * 
 * @param string $table Nama tabel
 * @param array $where Kondisi WHERE (optional)
 * @param string $select Kolom yang diambil, default '*' (optional)
 * @param array $options Options tambahan: limit, order, etc (optional)
 * @return array Result array
 */
function db_select($table, $where = [], $select = '*', $options = []) {
    $params = [];
    
    // Select columns
    if ($select !== '*') {
        $params['select'] = $select;
    }
    
    // WHERE conditions
    foreach ($where as $key => $value) {
        if ($value === null) {
            $params[$key] = 'is.null';
        } else {
            $params[$key] = 'eq.' . $value;
        }
    }
    
    // Limit
    if (isset($options['limit'])) {
        $params['limit'] = $options['limit'];
    }
    
    // Order
    if (isset($options['order'])) {
        $params['order'] = $options['order'];
    }
    
    $result = supabase_request('GET', '/rest/v1/' . $table, null, $params);
    
    return $result['error'] ? [] : $result['data'];
}

/**
 * INSERT - Tambah data baru
 * 
 * Contoh:
 * db_insert('user', ['username' => 'john', 'pass' => md5('password'), 'level' => 'admin'])
 * 
 * @param string $table Nama tabel
 * @param array $data Data yang akan diinsert
 * @return array|false Inserted row atau false jika gagal
 */
function db_insert($table, $data) {
    $result = supabase_request('POST', '/rest/v1/' . $table, $data);
    
    if ($result['error']) {
        return false;
    }
    
    return $result['data'][0] ?? true;
}

/**
 * UPDATE - Update data
 * 
 * Contoh:
 * db_update('user', ['pass' => md5('newpass')], ['idu' => 1])
 * 
 * @param string $table Nama tabel
 * @param array $data Data yang akan diupdate
 * @param array $where Kondisi WHERE
 * @return bool Success or not
 */
function db_update($table, $data, $where) {
    $params = [];
    
    // WHERE conditions
    foreach ($where as $key => $value) {
        $params[$key] = 'eq.' . $value;
    }
    
    $result = supabase_request('PATCH', '/rest/v1/' . $table, $data, $params);
    
    return !$result['error'];
}

/**
 * DELETE - Hapus data
 * 
 * Contoh:
 * db_delete('user', ['idu' => 5])
 * 
 * @param string $table Nama tabel
 * @param array $where Kondisi WHERE
 * @return bool Success or not
 */
function db_delete($table, $where) {
    $params = [];
    
    // WHERE conditions
    foreach ($where as $key => $value) {
        $params[$key] = 'eq.' . $value;
    }
    
    $result = supabase_request('DELETE', '/rest/v1/' . $table, null, $params);
    
    return !$result['error'];
}

/**
 * COUNT - Hitung jumlah row
 * 
 * Contoh:
 * db_count('user') // Total user
 * db_count('user', ['level' => 'peserta']) // Total peserta
 * 
 * @param string $table Nama tabel
 * @param array $where Kondisi WHERE (optional)
 * @return int Jumlah row
 */
function db_count($table, $where = []) {
    $params = [];
    
    // WHERE conditions
    foreach ($where as $key => $value) {
        $params[$key] = 'eq.' . $value;
    }
    
    $ch = curl_init(SUPABASE_URL . '/rest/v1/' . $table . '?' . http_build_query($params));
    
    $headers = [
        'apikey: ' . SUPABASE_SERVICE_KEY,
        'Authorization: Bearer ' . SUPABASE_SERVICE_KEY,
        'Content-Type: application/json',
        'Prefer: count=exact',
    ];
    
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HEADER, true);
    curl_setopt($ch, CURLOPT_NOBODY, true); // HEAD request
    
    curl_exec($ch);
    $headers_response = curl_getinfo($ch, CURLINFO_HEADER_OUT);
    $response_headers = curl_getinfo($ch);
    curl_close($ch);
    
    // Extract Content-Range header untuk count
    $ch = curl_init(SUPABASE_URL . '/rest/v1/' . $table . '?' . http_build_query($params));
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HEADER, true);
    
    $response = curl_exec($ch);
    curl_close($ch);
    
    if (preg_match('/content-range: \d+-\d+\/(\d+)/i', $response, $matches)) {
        return (int)$matches[1];
    }
    
    return 0;
}

/**
 * QUERY Custom - Untuk query kompleks dengan join, dll
 * Gunakan Supabase PostgREST syntax
 * 
 * Contoh:
 * - db_query('peserta_magang', ['select' => '*,divisi(nama_divisi)'])
 * - db_query('absensi', ['select' => '*,peserta_magang(nama)', 'tanggal' => 'eq.2026-02-10'])
 * 
 * @param string $table Nama tabel
 * @param array $params Query parameters
 * @return array Result array
 */
function db_query($table, $params = []) {
    $result = supabase_request('GET', '/rest/v1/' . $table, null, $params);
    
    return $result['error'] ? [] : $result['data'];
}

/**
 * Test koneksi ke Supabase
 * 
 * @return bool True jika berhasil connect
 */
function test_connection() {
    $result = supabase_request('GET', '/rest/v1/');
    return !$result['error'];
}

// ========================================
// CONTOH PENGGUNAAN
// ========================================

/*

// SELECT semua user
$users = db_select('user');
foreach ($users as $user) {
    echo $user['username'] . '<br>';
}

// SELECT dengan WHERE
$admin = db_select('user', ['username' => 'admin']);
print_r($admin);

// SELECT dengan kolom tertentu
$peserta = db_select('user', ['level' => 'peserta'], 'idu,username,level');

// INSERT
$new_user = db_insert('user', [
    'username' => 'testuser',
    'pass' => md5('testpass'),
    'level' => 'peserta',
    'id_institusi' => 1
]);

// UPDATE
$success = db_update('user', 
    ['pass' => md5('newpassword')], 
    ['idu' => 5]
);

// DELETE
$success = db_delete('user', ['idu' => 5]);

// COUNT
$total_peserta = db_count('peserta_magang', ['status' => 'aktif']);

// QUERY dengan JOIN
$result = db_query('peserta_magang', [
    'select' => '*,divisi(nama_divisi)',
    'status' => 'eq.aktif'
]);

*/
