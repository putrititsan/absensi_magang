<?php
/**
 * Report API - Supabase Version
 * Sistem Absensi Magang
 */

define('ABSEN_ACCESS', true);
require_once '../config.php';

if (!isLoggedIn()) {
    die('Unauthorized');
}

$userId = getUserId();
$format = $_GET['format'] ?? 'html';

// Get user data
$users = $supabase->select('users', '*', ['id' => $userId]);
if (isset($users['error']) || empty($users)) {
    die('User not found');
}
$user = $users[0];

// Get attendance data
$attendances = $supabase->select('attendance', '*', ['user_id' => $userId]);
if (isset($attendances['error'])) {
    $attendances = [];
}

// Sort by date ascending
usort($attendances, function($a, $b) {
    return strtotime($a['date']) - strtotime($b['date']);
});

// Calculate statistics
$totalHadir = 0;
$totalIzin = 0;
foreach ($attendances as $att) {
    if ($att['status'] === 'hadir') $totalHadir++;
    if ($att['status'] === 'izin') $totalIzin++;
}

if ($format === 'csv') {
    // Generate CSV file
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="Laporan_Absensi_' . date('Y-m-d') . '.csv"');
    header('Cache-Control: no-cache, must-revalidate');
    header('Pragma: no-cache');
    
    // Add BOM for Excel UTF-8 compatibility
    echo "\xEF\xBB\xBF";
    
    // Open output stream
    $output = fopen('php://output', 'w');
    
    // Write header information
    fputcsv($output, ['LAPORAN ABSENSI MAGANG']);
    fputcsv($output, ['Dinas Perindustrian dan Perdagangan Provinsi Jawa Tengah']);
    fputcsv($output, ['']);
    fputcsv($output, ['Nama', $user['full_name']]);
    fputcsv($output, ['Username', $user['username']]);
    fputcsv($output, ['Total Hadir', $totalHadir . ' hari']);
    fputcsv($output, ['Total Izin', $totalIzin . ' hari']);
    fputcsv($output, ['Total Keseluruhan', ($totalHadir + $totalIzin) . ' hari']);
    fputcsv($output, ['']);
    
    // Write table headers
    fputcsv($output, ['No', 'Tanggal', 'Status', 'Keterangan']);
    
    // Write data rows
    $no = 1;
    foreach ($attendances as $att) {
        $status = $att['status'] === 'hadir' ? 'Hadir' : ucfirst($att['status']);
        $reason = $att['reason'] ?? '-';
        
        fputcsv($output, [
            $no++,
            date('d/m/Y', strtotime($att['date'])),
            $status,
            $reason
        ]);
    }
    
    fputcsv($output, ['']);
    fputcsv($output, ['Dibuat pada', date('d/m/Y H:i:s')]);
    
    fclose($output);
    exit;
}

if ($format === 'pdf' || $format === 'download') {
    // HTML for PDF/Print
    ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Rekap Absensi - <?php echo htmlspecialchars($user['full_name']); ?></title>
    <style>
        @page { margin: 2cm; }
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        .institution-header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #1e40af;
        }
        .institution-header h1 {
            margin: 0 0 5px 0;
            color: #1e3a8a;
            font-size: 18px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .institution-header h2 {
            margin: 0;
            color: #1e40af;
            font-size: 16px;
            font-weight: bold;
        }
        .institution-header p {
            margin: 3px 0;
            color: #64748b;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            padding: 15px;
            border-radius: 8px;
        }
        .header h1 {
            margin: 0;
            color: #1e40af;
            font-size: 22px;
        }
        .header p {
            margin: 5px 0;
            color: #475569;
            font-size: 13px;
        }
        .info-box {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            border-left: 4px solid #3498db;
        }
        .info-row {
            display: flex;
            margin-bottom: 10px;
        }
        .info-row strong {
            width: 200px;
            color: #2c3e50;
        }
        .stats {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            flex: 1;
            background: #ecf0f1;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
        }
        .stat-card h3 {
            margin: 0;
            font-size: 32px;
            color: #2c3e50;
        }
        .stat-card p {
            margin: 5px 0 0 0;
            color: #7f8c8d;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table th {
            background: #34495e;
            color: white;
            padding: 12px;
            text-align: left;
            font-weight: bold;
        }
        table td {
            padding: 10px;
            border-bottom: 1px solid #ecf0f1;
        }
        table tr:nth-child(even) {
            background: #f8f9fa;
        }
        .status-badge {
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
        }
        .status-hadir {
            background: #d4edda;
            color: #155724;
        }
        .status-izin {
            background: #fff3cd;
            color: #856404;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            color: #7f8c8d;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="institution-header">
        <h1>Dinas Perindustrian dan Perdagangan</h1>
        <h2>Provinsi Jawa Tengah</h2>
        <p>Jl. Pemuda No. 127-133, Semarang, Jawa Tengah 50132</p>
        <p>Telp: (024) 3545057 | Email: disperindag@jatengprov.go.id</p>
    </div>

    <div class="header">
        <h1>REKAP ABSENSI MAGANG</h1>
        <p>Periode: <?php echo date('F Y'); ?></p>
        <p>Dicetak pada: <?php echo date('d/m/Y H:i'); ?> WIB</p>
    </div>

    <div class="info-box">
        <div class="info-row">
            <strong>Nama Lengkap:</strong>
            <span><?php echo htmlspecialchars($user['full_name']); ?></span>
        </div>
        <div class="info-row">
            <strong>Username:</strong>
            <span><?php echo htmlspecialchars($user['username']); ?></span>
        </div>
        <div class="info-row">
            <strong>Email:</strong>
            <span><?php echo htmlspecialchars($user['email']); ?></span>
        </div>
        <?php if (!empty($user['division'])): ?>
        <div class="info-row">
            <strong>Divisi:</strong>
            <span><?php echo htmlspecialchars($user['division']); ?></span>
        </div>
        <?php endif; ?>
        <?php if (!empty($user['internship_start_date']) && !empty($user['internship_end_date'])): ?>
        <div class="info-row">
            <strong>Periode Magang:</strong>
            <span><?php echo date('d/m/Y', strtotime($user['internship_start_date'])); ?> - <?php echo date('d/m/Y', strtotime($user['internship_end_date'])); ?></span>
        </div>
        <?php endif; ?>
    </div>

    <div class="stats">
        <div class="stat-card">
            <h3><?php echo $totalHadir + $totalIzin; ?></h3>
            <p>Total Absensi</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $totalHadir; ?></h3>
            <p>Hadir</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $totalIzin; ?></h3>
            <p>Izin</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $totalHadir > 0 ? round($totalHadir / ($totalHadir + $totalIzin) * 100) : 0; ?>%</h3>
            <p>Persentase Hadir</p>
        </div>
    </div>

    <h2 style="color: #2c3e50; border-bottom: 2px solid #ecf0f1; padding-bottom: 10px;">Detail Absensi</h2>
    
    <?php if (empty($attendances)): ?>
        <p style="text-align: center; color: #7f8c8d; padding: 40px;">Belum ada data absensi</p>
    <?php else: ?>
    <table>
        <thead>
            <tr>
                <th style="width: 50px;">No</th>
                <th>Tanggal</th>
                <th>Hari</th>
                <th>Status</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            foreach ($attendances as $att): 
                $date = new DateTime($att['date']);
                $dayName = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'][$date->format('w')];
            ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $date->format('d/m/Y'); ?></td>
                <td><?php echo $dayName; ?></td>
                <td>
                    <span class="status-badge status-<?php echo $att['status']; ?>">
                        <?php echo ucfirst($att['status']); ?>
                    </span>
                </td>
                <td><?php echo htmlspecialchars($att['reason'] ?? '-'); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>

    <div class="footer">
        <p><strong>Dinas Perindustrian dan Perdagangan Provinsi Jawa Tengah</strong></p>
        <p>Dokumen ini dibuat secara otomatis oleh Sistem Absensi Magang</p>
        <p>&copy; <?php echo date('Y'); ?> Disperindag Jawa Tengah. All rights reserved.</p>
    </div>

    <?php if ($format === 'download'): ?>
    <script>
        window.onload = function() {
            window.print();
        };
    </script>
    <?php endif; ?>
</body>
</html>
    <?php
} else {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'data' => $attendances,
        'user' => $user,
        'stats' => [
            'total' => $totalHadir + $totalIzin,
            'hadir' => $totalHadir,
            'izin' => $totalIzin
        ]
    ]);
}
?>
