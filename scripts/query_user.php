<?php
require_once __DIR__ . '/../config.php';
$username = $argv[1] ?? 'mzaydan';
$res = $supabase->select('users', 'id,username,password,role,full_name,email', ['username' => $username]);
var_export($res);
echo "\n";