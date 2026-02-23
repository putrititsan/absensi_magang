<?php
require_once __DIR__ . '/config.php';

echo "Checking Supabase connection (using SERVICE KEY)...\n";

try {
    $res = $supabase->select('users', 'id,username', []);
} catch (Exception $e) {
    echo "Exception: " . $e->getMessage() . "\n";
    exit(2);
}

if (is_array($res) && isset($res['error']) && $res['error'] === true) {
    echo "ERROR: Request failed\n";
    echo "Response: \n";
    print_r($res);
    exit(1);
}

if (empty($res)) {
    echo "OK: Connected, query returned no rows (empty result)\n";
    exit(0);
}

echo "OK: Connected, sample rows:\n";
foreach ($res as $row) {
    echo " - id=" . ($row['id'] ?? '') . " username=" . ($row['username'] ?? '') . "\n";
}

exit(0);
