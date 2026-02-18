<?php 
// Ambil data statistik dari database
$total_peserta = count(db_select('peserta_magang'));
$peserta_aktif = count(db_select('peserta_magang', ['status' => 'aktif']));
$total_absensi_hari_ini = count(db_select('absensi', ['tanggal' => date('Y-m-d')]));

// Hitung peserta hadir hari ini
$absensi_today = db_select('absensi', ['tanggal' => date('Y-m-d'), 'status' => 'H']);
$peserta_hadir = count($absensi_today ?? []);

// Ambil data institusi
$institusi = db_select('institusi', ['id' => $id_institusi]);
$nama_institusi = $institusi && count($institusi) > 0 ? $institusi[0]['nama'] : 'Disperindag Jawa Tengah';
?>

<style>
.action-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 15px 30px;
    border-radius: 12px;
    font-weight: 600;
    font-size: 15px;
    text-decoration: none;
    border: none;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
}
.action-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    text-decoration: none;
}
.action-btn i {
    font-size: 18px;
}
.btn-gradient-blue {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}
.btn-gradient-blue:hover {
    color: white;
}
.btn-gradient-green {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    color: white;
}
.btn-gradient-green:hover {
    color: white;
}
.btn-gradient-orange {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    color: white;
}
.btn-gradient-orange:hover {
    color: white;
}
.btn-gradient-cyan {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    color: white;
}
.btn-gradient-cyan:hover {
    color: white;
}
</style>

<?php if ($level == 'admin'): ?>
<!-- Dashboard Admin -->
<div style="margin-bottom: 2rem;">
    <h2 style="margin-bottom: 0.5rem;">Dashboard Administrator</h2>
    <p style="color: var(--text-secondary); margin: 0;">Sistem Absensi Magang - <?php echo $nama_institusi; ?></p>
</div>

<!-- Statistics Cards -->
<div class="stats-grid">
    <div class="stat-card blue fade-in">
        <div class="stat-content">
            <div class="stat-info">
                <h4>Total Peserta Magang</h4>
                <div class="stat-value"><?php echo $total_peserta; ?></div>
            </div>
            <div class="stat-icon">
                <i class="fa fa-users"></i>
            </div>
        </div>
        <a href="?module=siswa" style="margin-top: 1rem; display: block; font-size: 0.875rem; color: var(--primary-color);">
            Kelola Data Peserta <i class="fa fa-arrow-right"></i>
        </a>
    </div>
    
    <div class="stat-card green fade-in" style="animation-delay: 0.1s;">
        <div class="stat-content">
            <div class="stat-info">
                <h4>Peserta Aktif</h4>
                <div class="stat-value"><?php echo $peserta_aktif; ?></div>
            </div>
            <div class="stat-icon">
                <i class="fa fa-check-circle"></i>
            </div>
        </div>
        <a href="?module=siswa" style="margin-top: 1rem; display: block; font-size: 0.875rem; color: #10b981;">
            Lihat Daftar Lengkap <i class="fa fa-arrow-right"></i>
        </a>
    </div>
    
    <div class="stat-card orange fade-in" style="animation-delay: 0.2s;">
        <div class="stat-content">
            <div class="stat-info">
                <h4>Hadir Hari Ini</h4>
                <div class="stat-value"><?php echo $peserta_hadir; ?></div>
            </div>
            <div class="stat-icon">
                <i class="fa fa-user-check"></i>
            </div>
        </div>
        <a href="?module=absen" style="margin-top: 1rem; display: block; font-size: 0.875rem; color: #f59e0b;">
            Monitor Kehadiran <i class="fa fa-arrow-right"></i>
        </a>
    </div>
    
    <div class="stat-card red fade-in" style="animation-delay: 0.3s;">
        <div class="stat-content">
            <div class="stat-info">
                <h4>Total Absensi Hari Ini</h4>
                <div class="stat-value"><?php echo $total_absensi_hari_ini; ?></div>
            </div>
            <div class="stat-icon">
                <i class="fa fa-calendar-check-o"></i>
            </div>
        </div>
        <a href="?module=absen" style="margin-top: 1rem; display: block; font-size: 0.875rem; color: #ef4444;">
            Lihat Detail Absensi <i class="fa fa-arrow-right"></i>
        </a>
    </div>
</div>

<!-- Quick Actions -->
<div class="card-modern fade-in" style="animation-delay: 0.4s; margin-top: 2rem;">
    <div class="card-header-modern">
        <h3><i class="fa fa-bolt"></i> Menu Cepat Administrator</h3>
        <p style="margin: 5px 0 0 0; font-size: 14px; color: #666; font-weight: normal;">Akses fitur utama dengan cepat</p>
    </div>
    <div class="card-body-modern">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1rem;">
            <a href="?module=input_siswa&act=input" class="action-btn btn-gradient-blue">
                <i class="fa fa-user-plus"></i>
                <div>
                    <div style="font-size: 15px;">Tambah Peserta Baru</div>
                    <div style="font-size: 12px; opacity: 0.9; font-weight: 400;">Daftarkan peserta magang</div>
                </div>
            </a>
            <a href="?module=absen" class="action-btn btn-gradient-green">
                <i class="fa fa-check-square-o"></i>
                <div>
                    <div style="font-size: 15px;">Monitor Absensi</div>
                    <div style="font-size: 12px; opacity: 0.9; font-weight: 400;">Lihat kehadiran hari ini</div>
                </div>
            </a>
            <a href="?module=siswa" class="action-btn btn-gradient-orange">
                <i class="fa fa-users"></i>
                <div>
                    <div style="font-size: 15px;">Kelola Data Peserta</div>
                    <div style="font-size: 12px; opacity: 0.9; font-weight: 400;">Edit & hapus data peserta</div>
                </div>
            </a>
            <a href="?module=user" class="action-btn btn-gradient-cyan">
                <i class="fa fa-user-secret"></i>
                <div>
                    <div style="font-size: 15px;">Manajemen User</div>
                    <div style="font-size: 12px; opacity: 0.9; font-weight: 400;">Kelola akun pengguna</div>
                </div>
            </a>
        </div>
    </div>
</div>

<?php elseif ($level == 'peserta'): ?>
<!-- Dashboard Peserta -->
<div style="margin-bottom: 2rem;">
    <h2 style="margin-bottom: 0.5rem;">Dashboard Peserta Magang</h2>
    <p style="color: var(--text-secondary); margin: 0;">Selamat datang, <strong><?php echo $nama; ?></strong>! 👋</p>
</div>

<?php
if (isset($ref_id) && $ref_id) {
    $peserta = db_select('peserta_magang', ['idm' => $ref_id]);
    if ($peserta && count($peserta) > 0) {
        $p = $peserta[0];
        // Divisi sekarang text field
        $nama_divisi = $p['divisi'] ?? '-';
        
        // Get total absensi
        $my_absensi = db_select('absensi', ['id_peserta' => $ref_id]);
        $total_absensi = $my_absensi ? count($my_absensi) : 0;
        
        // Hitung kehadiran bulan ini
        $bulan_ini = date('Y-m');
        $absensi_bulan_ini = 0;
        if ($my_absensi) {
            foreach ($my_absensi as $abs) {
                if (substr($abs['tanggal'], 0, 7) == $bulan_ini) {
                    $absensi_bulan_ini++;
                }
            }
        }
        
        // Cek sudah absen hari ini?
        $absen_hari_ini = db_select('absensi', ['id_peserta' => $ref_id, 'tanggal' => date('Y-m-d')]);
        $sudah_absen = $absen_hari_ini && count($absen_hari_ini) > 0;
        ?>
        
        <!-- Profile Card -->
        <div class="card-modern fade-in">
            <div class="card-header-modern" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none;">
                <h3 style="color: white; margin: 0;"><i class="fa fa-id-card"></i> Profil Peserta Magang</h3>
            </div>
            <div class="card-body-modern">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
                    <div>
                        <div style="margin-bottom: 1rem;">
                            <label style="display: block; font-size: 0.875rem; color: var(--text-secondary); margin-bottom: 0.25rem;">
                                <i class="fa fa-id-badge"></i> NIM/NIS
                            </label>
                            <div style="font-weight: 600; font-size: 1.1rem; color: #2c3e50;"><?php echo $p['nim_nis']; ?></div>
                        </div>
                        <div style="margin-bottom: 1rem;">
                            <label style="display: block; font-size: 0.875rem; color: var(--text-secondary); margin-bottom: 0.25rem;">
                                <i class="fa fa-user"></i> Nama Lengkap
                            </label>
                            <div style="font-weight: 600; font-size: 1.1rem; color: #2c3e50;"><?php echo $p['nama']; ?></div>
                        </div>
                        <div style="margin-bottom: 1rem;">
                            <label style="display: block; font-size: 0.875rem; color: var(--text-secondary); margin-bottom: 0.25rem;">
                                <i class="fa fa-school"></i> Asal Sekolah/Universitas
                            </label>
                            <div style="font-weight: 600; font-size: 1.1rem; color: #2c3e50;"><?php echo $p['asal_sekolah']; ?></div>
                        </div>
                    </div>
                    <div>
                        <div style="margin-bottom: 1rem;">
                            <label style="display: block; font-size: 0.875rem; color: var(--text-secondary); margin-bottom: 0.25rem;">
                                <i class="fa fa-graduation-cap"></i> Program Studi
                            </label>
                            <div style="font-weight: 600; font-size: 1.1rem; color: #2c3e50;"><?php echo $p['jurusan']; ?></div>
                        </div>
                        <div style="margin-bottom: 1rem;">
                            <label style="display: block; font-size: 0.875rem; color: var(--text-secondary); margin-bottom: 0.25rem;">
                                <i class="fa fa-building"></i> Divisi Penempatan
                            </label>
                            <div style="font-weight: 600; font-size: 1.1rem; color: #2c3e50;"><?php echo $nama_divisi; ?></div>
                        </div>
                        <div style="margin-bottom: 1rem;">
                            <label style="display: block; font-size: 0.875rem; color: var(--text-secondary); margin-bottom: 0.25rem;">
                                <i class="fa fa-calendar-o"></i> Periode Magang
                            </label>
                            <div style="font-weight: 600; font-size: 1.1rem; color: #2c3e50;">
                                <?php echo date('d M Y', strtotime($p['tanggal_mulai'])); ?> - 
                                <?php echo date('d M Y', strtotime($p['tanggal_selesai'])); ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Statistics -->
                <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 2px solid #f0f0f0;">
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem;">
                        <div style="text-align: center; padding: 20px; background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); border-radius: 12px; color: white;">
                            <div style="font-size: 14px; opacity: 0.9; margin-bottom: 5px;">
                                <i class="fa fa-check-circle"></i> Status
                            </div>
                            <div style="font-size: 24px; font-weight: 700;">
                                <?php echo strtoupper($p['status']); ?>
                            </div>
                        </div>
                        <div style="text-align: center; padding: 20px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 12px; color: white;">
                            <div style="font-size: 14px; opacity: 0.9; margin-bottom: 5px;">
                                <i class="fa fa-calendar-check-o"></i> Total Absensi
                            </div>
                            <div style="font-size: 24px; font-weight: 700;">
                                <?php echo $total_absensi; ?> Hari
                            </div>
                        </div>
                        <div style="text-align: center; padding: 20px; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border-radius: 12px; color: white;">
                            <div style="font-size: 14px; opacity: 0.9; margin-bottom: 5px;">
                                <i class="fa fa-calendar"></i> Bulan Ini
                            </div>
                            <div style="font-size: 24px; font-weight: 700;">
                                <?php echo $absensi_bulan_ini; ?> Hari
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Status Absen Hari Ini -->
                <?php if ($sudah_absen): ?>
                <div style="margin-top: 1.5rem; padding: 15px 20px; background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%); border-radius: 10px; border-left: 5px solid #28a745;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <i class="fa fa-check-circle" style="font-size: 24px; color: #28a745;"></i>
                        <div>
                            <strong style="color: #155724;">✓ Anda sudah melakukan absensi hari ini</strong>
                            <p style="margin: 5px 0 0 0; font-size: 13px; color: #155724;">Terima kasih atas kehadiran Anda!</p>
                        </div>
                    </div>
                </div>
                <?php else: ?>
                <div style="margin-top: 1.5rem; padding: 15px 20px; background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%); border-radius: 10px; border-left: 5px solid #ffc107;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <i class="fa fa-exclamation-triangle" style="font-size: 24px; color: #856404;"></i>
                        <div>
                            <strong style="color: #856404;">⚠ Anda belum melakukan absensi hari ini</strong>
                            <p style="margin: 5px 0 0 0; font-size: 13px; color: #856404;">Segera lakukan absensi sebelum terlambat</p>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php
    }
}
?>

<!-- Quick Menu -->
<div style="margin-top: 2rem;">
    <h3 style="margin-bottom: 1.5rem;"><i class="fa fa-th-large"></i> Menu Cepat</h3>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem;">
        <a href="?module=absen" style="text-decoration: none;">
            <div class="card-modern" style="text-align: center; padding: 2.5rem; transition: all 0.3s ease;">
                <div style="width: 90px; height: 90px; margin: 0 auto 1.5rem; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 20px; display: flex; align-items: center; justify-content: center; color: white; font-size: 2.5rem; box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);">
                    <i class="fa fa-calendar-check-o"></i>
                </div>
                <h4 style="margin: 0; color: var(--text-primary); font-size: 18px; font-weight: 700;">Absensi Harian</h4>
                <p style="color: var(--text-secondary); font-size: 14px; margin: 0.5rem 0 0 0;">Isi kehadiran masuk & keluar</p>
                <div style="margin-top: 1rem; padding: 8px 20px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 20px; display: inline-block; font-size: 13px; font-weight: 600;">
                    Buka →
                </div>
            </div>
        </a>
        
        <a href="?module=rekap_peserta" style="text-decoration: none;">
            <div class="card-modern" style="text-align: center; padding: 2.5rem; transition: all 0.3s ease;">
                <div style="width: 90px; height: 90px; margin: 0 auto 1.5rem; background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); border-radius: 20px; display: flex; align-items: center; justify-content: center; color: white; font-size: 2.5rem; box-shadow: 0 10px 30px rgba(17, 153, 142, 0.3);">
                    <i class="fa fa-file-text-o"></i>
                </div>
                <h4 style="margin: 0; color: var(--text-primary); font-size: 18px; font-weight: 700;">Rekap Absensi</h4>
                <p style="color: var(--text-secondary); font-size: 14px; margin: 0.5rem 0 0 0;">Lihat riwayat kehadiran bulanan</p>
                <div style="margin-top: 1rem; padding: 8px 20px; background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: white; border-radius: 20px; display: inline-block; font-size: 13px; font-weight: 600;">
                    Buka →
                </div>
            </div>
        </a>
    </div>
</div>

<?php endif; ?>
