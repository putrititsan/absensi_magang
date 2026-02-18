<style>
.user-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 30px;
    border-radius: 15px;
    color: white;
    margin-bottom: 30px;
    box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
}
.user-header h2 {
    margin: 0;
    font-size: 32px;
    font-weight: 700;
}
.user-header .subtitle {
    opacity: 0.9;
    font-size: 16px;
    margin-top: 5px;
}
.btn-add-user {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    color: white;
    padding: 12px 30px;
    border-radius: 10px;
    border: none;
    font-weight: 600;
    transition: all 0.3s ease;
    display: inline-block;
    text-decoration: none;
}
.btn-add-user:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(17, 153, 142, 0.3);
    color: white;
    text-decoration: none;
}
.users-container {
    background: white;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
}
.users-table {
    margin-top: 20px;
}
.users-table thead {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}
.users-table thead th {
    border: none !important;
    padding: 15px !important;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 12px;
    letter-spacing: 0.5px;
}
.users-table tbody tr {
    border-bottom: 1px solid #f0f0f0;
    transition: all 0.2s ease;
}
.users-table tbody tr:hover {
    background: #f8f9ff;
    transform: scale(1.01);
}
.users-table tbody td {
    padding: 15px;
    vertical-align: middle;
}
.level-badge {
    padding: 6px 15px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.5px;
    display: inline-block;
}
.level-badge.admin {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    color: white;
}
.level-badge.peserta {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    color: white;
}
.btn-action {
    padding: 8px 15px;
    border-radius: 8px;
    border: none;
    font-size: 13px;
    font-weight: 600;
    transition: all 0.3s ease;
    margin: 0 3px;
}
.btn-action.edit {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    color: white;
}
.btn-action.edit:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(79, 172, 254, 0.4);
}
.btn-action.delete {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    color: white;
}
.btn-action.delete:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(245, 87, 108, 0.4);
}
.stats-cards {
    display: flex;
    gap: 20px;
    margin-bottom: 30px;
}
.stat-card {
    flex: 1;
    background: white;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
    display: flex;
    align-items: center;
    gap: 15px;
}
.stat-card .icon {
    width: 50px;
    height: 50px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
}
.stat-card.total .icon {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}
.stat-card.admin .icon {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    color: white;
}
.stat-card.peserta .icon {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    color: white;
}
.stat-card .info h4 {
    margin: 0;
    font-size: 13px;
    color: #8b8b8b;
    font-weight: 600;
    text-transform: uppercase;
}
.stat-card .info .value {
    font-size: 28px;
    font-weight: 700;
    color: #2c3e50;
    margin-top: 5px;
}
</style>

<div class="user-header">
    <div class="row">
        <div class="col-md-8">
            <h2><i class="fa fa-users"></i> Manajemen User</h2>
            <p class="subtitle">Kelola akun pengguna sistem absensi magang</p>
        </div>
        <div class="col-md-4 text-right">
            <?php if ($level == 'admin'): ?>
            <a href="?module=input_user&act=tambah" class="btn-add-user">
                <i class="fa fa-plus-circle"></i> Tambah User Baru
            </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
// Hitung statistik
$all_users = db_select('user');
$total_users = is_array($all_users) ? count($all_users) : 0;
$total_admin = 0;
$total_peserta = 0;

if ($all_users) {
    foreach ($all_users as $u) {
        if ($u['level'] == 'admin') $total_admin++;
        if ($u['level'] == 'peserta') $total_peserta++;
    }
}
?>

<div class="stats-cards">
    <div class="stat-card total">
        <div class="icon"><i class="fa fa-users"></i></div>
        <div class="info">
            <h4>Total User</h4>
            <div class="value"><?php echo $total_users; ?></div>
        </div>
    </div>
    <div class="stat-card admin">
        <div class="icon"><i class="fa fa-user-secret"></i></div>
        <div class="info">
            <h4>Administrator</h4>
            <div class="value"><?php echo $total_admin; ?></div>
        </div>
    </div>
    <div class="stat-card peserta">
        <div class="icon"><i class="fa fa-user"></i></div>
        <div class="info">
            <h4>Peserta Magang</h4>
            <div class="value"><?php echo $total_peserta; ?></div>
        </div>
    </div>
</div>

<div class="users-container">
    <h3 style="margin-top: 0; color: #2c3e50; font-weight: 700;">
        <i class="fa fa-list"></i> Daftar User Sistem
    </h3>
    <p style="color: #666; margin-bottom: 25px;">
        Total: <strong style="color: #667eea;"><?php echo $total_users; ?> user</strong> terdaftar
    </p>
    
    <div class="table-responsive">
        <table class="table users-table" id="dataTables-example">
            <thead>
                <tr>
                    <th class="text-center" style="width: 50px;">No</th>
                    <th style="width: 150px;">Username</th>
                    <th class="text-center" style="width: 120px;">Level</th>
                    <th>Nama Lengkap</th>
                    <th>Institusi</th>
                    <th class="text-center" style="width: 150px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
<?php
$no = 1;

// Query users
$users = db_select('user');

if ($users && count($users) > 0) {
    foreach ($users as $user) {
        // Skip user dengan idu = 1 (superadmin) kecuali yang login adalah idu 1
        if ($user['idu'] == 1 && $uidi != 1) {
            continue;
        }
        
        // Ambil data institusi
        $institusi = db_select('institusi', ['id' => $user['id_institusi']]);
        $nama_institusi = $institusi && count($institusi) > 0 ? $institusi[0]['nama'] : '-';
        
        // Ambil nama lengkap berdasarkan level
        $nama_lengkap = '-';
        if ($user['level'] == 'peserta' && $user['ref_id']) {
            $peserta = db_select('peserta_magang', ['idm' => $user['ref_id']]);
            if ($peserta && count($peserta) > 0) {
                $nama_lengkap = $peserta[0]['nama'];
            }
        } elseif ($user['level'] == 'admin') {
            $nama_lengkap = 'Administrator';
        }
        
        // Level badge
        $level_class = $user['level'] == 'admin' ? 'admin' : 'peserta';
        $level_icon = $user['level'] == 'admin' ? 'fa-user-secret' : 'fa-user';
        
        echo "<tr>";
        echo "<td class='text-center' style='font-weight: 600; color: #666;'>{$no}</td>";
        echo "<td><strong style='color: #2c3e50;'><i class='fa fa-id-badge' style='color: #667eea; margin-right: 5px;'></i>{$user['username']}</strong></td>";
        echo "<td class='text-center'><span class='level-badge {$level_class}'><i class='fa {$level_icon}'></i> " . strtoupper($user['level']) . "</span></td>";
        echo "<td style='color: #555;'>{$nama_lengkap}</td>";
        echo "<td style='color: #555;'><i class='fa fa-building' style='color: #4facfe; margin-right: 5px;'></i>{$nama_institusi}</td>";
        echo "<td class='text-center'>";
        
        if ($level == 'admin') {
            echo "<a href='?module=input_user&act=edit&idu={$user['idu']}' class='btn-action edit' title='Edit User'>";
            echo "<i class='fa fa-edit'></i> Edit</a>";
            
            // Jangan tampilkan tombol hapus untuk user sendiri
            if ($user['idu'] != $uidi) {
                echo " <a href='module/simpan.php?act=hapus_user&idu={$user['idu']}' class='btn-action delete' ";
                echo "onclick='return confirm(\"⚠️ Apakah Anda yakin ingin menghapus user ini?\n\nUsername: {$user['username']}\nLevel: {$user['level']}\n\nData yang dihapus tidak dapat dikembalikan!\")' title='Hapus User'>";
                echo "<i class='fa fa-trash'></i> Hapus</a>";
            } else {
                echo " <span style='color: #999; font-size: 12px;'><i class='fa fa-lock'></i> Anda sendiri</span>";
            }
        } else {
            echo "<span style='color: #999;'>-</span>";
        }
        
        echo "</td>";
        echo "</tr>";
        $no++;
    }
} else {
    echo "<tr><td colspan='6' class='text-center' style='padding: 40px;'>";
    echo "<i class='fa fa-inbox' style='font-size: 48px; color: #ddd; display: block; margin-bottom: 15px;'></i>";
    echo "<strong style='color: #999;'>Belum ada data user</strong>";
    echo "</td></tr>";
}
?>
            </tbody>
        </table>
    </div>
    
    <?php if ($total_users > 0): ?>
    <div style="margin-top: 25px; padding: 20px; background: #f8f9ff; border-radius: 10px;">
        <div class="row">
            <div class="col-md-6">
                <p style="margin: 0; color: #666;">
                    <i class="fa fa-info-circle" style="color: #667eea;"></i>
                    <strong>Tips:</strong> Klik tombol Edit untuk mengubah data user, atau Hapus untuk menghapus akun.
                </p>
            </div>
            <div class="col-md-6 text-right">
                <p style="margin: 0; color: #666;">
                    <i class="fa fa-shield" style="color: #11998e;"></i>
                    User yang sedang login tidak bisa dihapus (keamanan sistem)
                </p>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-info-circle"></i> Informasi User Level
            </div>
            <div class="panel-body">
                <ul>
                    <li><strong>Admin:</strong> Memiliki akses penuh ke seluruh sistem, dapat mengelola data peserta, divisi, jadwal, dan laporan.</li>
                    <li><strong>Peserta:</strong> Dapat melakukan absensi, melihat jadwal, dan melihat rekap absensi pribadi.</li>
                </ul>
                <div class="alert alert-warning">
                    <i class="fa fa-warning"></i> <strong>Catatan:</strong> 
                    Password default untuk peserta baru adalah <code>peserta123</code>. 
                    Peserta disarankan untuk mengubah password setelah login pertama kali.
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#dataTables-example').DataTable({
        responsive: true,
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
        }
    });
});
</script>
