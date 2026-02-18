<style>
.absensi-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 30px;
    border-radius: 15px;
    color: white;
    margin-bottom: 30px;
    box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
}
.absensi-header h2 {
    margin: 0;
    font-size: 32px;
    font-weight: 700;
}
.absensi-header .subtitle {
    opacity: 0.9;
    font-size: 16px;
    margin-top: 5px;
}
.clock-widget {
    background: rgba(255, 255, 255, 0.2);
    padding: 15px 25px;
    border-radius: 10px;
    display: inline-block;
    margin-top: 15px;
}
.clock-widget .time {
    font-size: 36px;
    font-weight: 700;
    letter-spacing: 2px;
}
.clock-widget .date {
    font-size: 14px;
    opacity: 0.9;
    margin-top: 5px;
}
.info-card {
    background: white;
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
    margin-bottom: 20px;
}
.info-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
}
.info-card .icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    margin-bottom: 15px;
}
.info-card.primary .icon {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}
.info-card.success .icon {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    color: white;
}
.info-card.warning .icon {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    color: white;
}
.info-card.info .icon {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    color: white;
}
.info-card h4 {
    font-size: 14px;
    color: #8b8b8b;
    margin: 0 0 5px 0;
    font-weight: 600;
    text-transform: uppercase;
}
.info-card .value {
    font-size: 24px;
    font-weight: 700;
    color: #2c3e50;
}
.absen-form {
    background: white;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
}
.absen-form .form-control {
    border-radius: 8px;
    border: 2px solid #e8e8e8;
    padding: 12px 15px;
    font-size: 15px;
    transition: all 0.3s ease;
}
.absen-form .form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}
.btn-absen {
    padding: 15px 40px;
    font-size: 16px;
    font-weight: 600;
    border-radius: 10px;
    border: none;
    transition: all 0.3s ease;
}
.btn-absen.success {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    color: white;
}
.btn-absen.success:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(17, 153, 142, 0.3);
}
.btn-absen.primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}
.btn-absen.primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
}
.status-card {
    background: white;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
    border-left: 5px solid #11998e;
}
.status-table {
    margin-top: 20px;
}
.status-table tr {
    border-bottom: 1px solid #f0f0f0;
}
.status-table th {
    padding: 15px 10px;
    font-weight: 600;
    color: #666;
    width: 150px;
}
.status-table td {
    padding: 15px 10px;
    color: #2c3e50;
    font-weight: 500;
}
.info-box {
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 20px;
}
.info-box h5 {
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 15px;
}
.info-box ul {
    padding-left: 20px;
    margin: 0;
}
.info-box li {
    margin-bottom: 8px;
    color: #555;
}
.weekend-alert {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    color: white;
    padding: 30px;
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 10px 30px rgba(240, 147, 251, 0.3);
}
.weekend-alert i {
    font-size: 64px;
    margin-bottom: 20px;
}
.weekend-alert h3 {
    margin: 0 0 10px 0;
    font-weight: 700;
}
</style>

<div class="absensi-header">
    <div class="row">
        <div class="col-md-8">
            <h2><i class="fa fa-calendar-check-o"></i> Absensi Harian</h2>
            <p class="subtitle">Sistem pencatatan kehadiran peserta magang</p>
        </div>
        <div class="col-md-4 text-right">
            <div class="clock-widget">
                <div class="time" id="clock-time">00:00:00</div>
                <div class="date" id="clock-date">Loading...</div>
            </div>
        </div>
    </div>
</div>

<?php
$today = date('Y-m-d');
$current_time = date('H:i:s');
$day_of_week = date('N'); // 1=Senin, 7=Minggu
$hari_ini = hari_ina(date("l")); // Nama hari dalam bahasa Indonesia

// Cek apakah hari kerja (Senin-Jumat)
if ($day_of_week >= 6) {
    echo "<div class='weekend-alert'>";
    echo "<i class='fa fa-calendar-times-o'></i>";
    echo "<h3>Hari Libur (Weekend)</h3>";
    echo "<p style='font-size: 16px; opacity: 0.95;'>Absensi hanya tersedia pada hari Senin - Jumat.<br>Selamat menikmati akhir pekan Anda!</p>";
    echo "</div>";
    return;
}

// Cek apakah user adalah peserta
if ($level == 'peserta' && isset($ref_id)) {
    // Ambil data peserta
    $peserta = db_select('peserta_magang', ['idm' => $ref_id]);
    if (!$peserta || count($peserta) == 0) {
        echo "<div class='alert alert-danger'>Data peserta tidak ditemukan!</div>";
        return;
    }
    $peserta_data = $peserta[0];
    
    // Ambil nama divisi (sekarang text field, bukan FK)
    $nama_divisi = $peserta_data['divisi'] ?? '-';
    
    // Cek apakah sudah absen hari ini
    $absensi_hari_ini = db_select('absensi', [
        'id_peserta' => $ref_id,
        'tanggal' => $today
    ]);
    
    if ($absensi_hari_ini && count($absensi_hari_ini) > 0) {
        $absen = $absensi_hari_ini[0];
        
        // Hitung durasi kerja jika sudah absen keluar
        $durasi_kerja = '';
        if ($absen['jam_masuk'] && $absen['jam_keluar']) {
            $masuk = strtotime($absen['jam_masuk']);
            $keluar = strtotime($absen['jam_keluar']);
            $diff = $keluar - $masuk;
            $hours = floor($diff / 3600);
            $minutes = floor(($diff % 3600) / 60);
            $durasi_kerja = $hours . ' jam ' . $minutes . ' menit';
        }
        ?>
        <div class="row">
            <!-- Info Cards -->
            <div class="col-md-3 col-sm-6">
                <div class="info-card success">
                    <div class="icon"><i class="fa fa-check-circle"></i></div>
                    <h4>Status Absensi</h4>
                    <div class="value">Sudah Absen</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="info-card primary">
                    <div class="icon"><i class="fa fa-clock-o"></i></div>
                    <h4>Jam Masuk</h4>
                    <div class="value"><?php echo $absen['jam_masuk'] ?? '-'; ?></div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="info-card warning">
                    <div class="icon"><i class="fa fa-sign-out"></i></div>
                    <h4>Jam Keluar</h4>
                    <div class="value"><?php echo $absen['jam_keluar'] ?? '-'; ?></div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="info-card info">
                    <div class="icon"><i class="fa fa-hourglass-half"></i></div>
                    <h4>Durasi Kerja</h4>
                    <div class="value" style="font-size: 16px;"><?php echo $durasi_kerja ? $durasi_kerja : '-'; ?></div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-lg-12">
                <div class="status-card">
                    <h3 style="margin-top: 0; color: #2c3e50; font-weight: 700;">
                        <i class="fa fa-check-circle" style="color: #11998e;"></i> 
                        Detail Absensi Hari Ini
                    </h3>
                    
                    <table class="status-table" width="100%">
                        <tr>
                            <th><i class="fa fa-user"></i> Nama</th>
                            <td><?php echo $peserta_data['nama']; ?></td>
                        </tr>
                        <tr>
                            <th><i class="fa fa-building"></i> Divisi</th>
                            <td><?php echo $nama_divisi; ?></td>
                        </tr>
                        <tr>
                            <th><i class="fa fa-calendar"></i> Tanggal</th>
                            <td><?php echo hari_ina(date('l', strtotime($absen['tanggal']))) . ', ' . date('d F Y', strtotime($absen['tanggal'])); ?></td>
                        </tr>
                        <tr>
                            <th><i class="fa fa-clock-o"></i> Jam Masuk</th>
                            <td><strong style="color: #11998e; font-size: 18px;"><?php echo $absen['jam_masuk'] ?? '-'; ?></strong></td>
                        </tr>
                        <tr>
                            <th><i class="fa fa-sign-out"></i> Jam Keluar</th>
                            <td><strong style="color: #f5576c; font-size: 18px;"><?php echo $absen['jam_keluar'] ?? '-'; ?></strong></td>
                        </tr>
                        <tr>
                            <th><i class="fa fa-info-circle"></i> Status</th>
                            <td>
                                <?php
                                $status_text = [
                                    'H' => '<span class="label label-success" style="font-size: 13px; padding: 5px 15px;">✓ HADIR</span>',
                                    'S' => '<span class="label label-warning" style="font-size: 13px; padding: 5px 15px;">✗ SAKIT</span>',
                                    'I' => '<span class="label label-info" style="font-size: 13px; padding: 5px 15px;">ⓘ IZIN</span>',
                                    'A' => '<span class="label label-danger" style="font-size: 13px; padding: 5px 15px;">✗ ALPA</span>',
                                    'T' => '<span class="label label-warning" style="font-size: 13px; padding: 5px 15px;">⚠ TERLAMBAT</span>'
                                ];
                                echo $status_text[$absen['status']];
                                ?>
                            </td>
                        </tr>
                        <?php if ($absen['keterangan']): ?>
                        <tr>
                            <th><i class="fa fa-comment"></i> Keterangan</th>
                            <td><?php echo $absen['keterangan']; ?></td>
                        </tr>
                        <?php endif; ?>
                        <?php if ($durasi_kerja): ?>
                        <tr>
                            <th><i class="fa fa-hourglass-half"></i> Durasi</th>
                            <td><strong style="color: #667eea;"><?php echo $durasi_kerja; ?></strong></td>
                        </tr>
                        <?php endif; ?>
                    </table>
                    
                    <?php if (!$absen['jam_keluar'] && $absen['status'] == 'H'): ?>
                    <div style="margin-top: 30px; padding: 20px; background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); border-radius: 12px; color: white;">
                        <h4 style="margin: 0 0 10px 0; font-weight: 700;">
                            <i class="fa fa-exclamation-circle"></i> Jangan Lupa!
                        </h4>
                        <p style="margin: 0 0 20px 0; opacity: 0.95;">
                            Pastikan Anda melakukan absen keluar saat selesai bekerja hari ini.
                        </p>
                        <form method="post" action="module/simpan.php?act=absen_keluar" style="margin: 0;">
                            <input type="hidden" name="ida" value="<?php echo $absen['ida']; ?>">
                            <button type="submit" class="btn-absen primary" style="background: white; color: #4facfe;">
                                <i class="fa fa-sign-out"></i> Absen Keluar Sekarang
                            </button>
                        </form>
                    </div>
                    <?php else: ?>
                    <div style="margin-top: 30px; padding: 20px; background: #f5f7fa; border-radius: 12px; text-align: center;">
                        <i class="fa fa-check-circle" style="font-size: 48px; color: #11998e; margin-bottom: 10px;"></i>
                        <h4 style="color: #2c3e50; font-weight: 700; margin: 0;">Absensi Hari Ini Selesai!</h4>
                        <p style="color: #666; margin: 10px 0 0 0;">Terima kasih atas kehadiran Anda hari ini.</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php
    } else {
        // Form absensi
        ?>
        <div class="row">
            <!-- Info Cards -->
            <div class="col-md-3 col-sm-6">
                <div class="info-card primary">
                    <div class="icon"><i class="fa fa-user"></i></div>
                    <h4>Nama Peserta</h4>
                    <div class="value" style="font-size: 18px;"><?php echo $peserta_data['nama']; ?></div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="info-card info">
                    <div class="icon"><i class="fa fa-building"></i></div>
                    <h4>Divisi</h4>
                    <div class="value" style="font-size: 18px;"><?php echo $nama_divisi; ?></div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="info-card success">
                    <div class="icon"><i class="fa fa-calendar"></i></div>
                    <h4>Hari</h4>
                    <div class="value" style="font-size: 18px;"><?php echo $hari_ini; ?></div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="info-card warning">
                    <div class="icon"><i class="fa fa-clock-o"></i></div>
                    <h4>Waktu Sekarang</h4>
                    <div class="value" id="current-time" style="font-size: 18px;">--:--:--</div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-lg-7">
                <div class="absen-form">
                    <h3 style="margin-top: 0; color: #2c3e50; font-weight: 700;">
                        <i class="fa fa-edit"></i> Form Absensi Masuk
                    </h3>
                    <p style="color: #666; margin-bottom: 30px;">Silakan isi form di bawah untuk melakukan absensi masuk</p>
                    
                    <form method="post" action="module/simpan.php?act=absen_masuk">
                        <input type="hidden" name="id_peserta" value="<?php echo $ref_id; ?>">
                        <input type="hidden" name="tanggal" value="<?php echo $today; ?>">
                        
                        <div class="form-group">
                            <label style="font-weight: 600; color: #2c3e50; margin-bottom: 10px;">
                                <i class="fa fa-info-circle"></i> Status Kehadiran <span style="color: red;">*</span>
                            </label>
                            <select name="status" class="form-control" required onchange="toggleKeterangan(this)">
                                <option value="">-- Pilih Status Kehadiran --</option>
                                <option value="H">✓ Hadir - Datang tepat waktu</option>
                                <option value="T">⚠ Terlambat - Datang terlambat</option>
                                <option value="S">✗ Sakit - Tidak masuk karena sakit</option>
                                <option value="I">ⓘ Izin - Tidak masuk dengan izin</option>
                            </select>
                        </div>
                        
                        <div class="form-group" id="keterangan_group" style="display: none;">
                            <label style="font-weight: 600; color: #2c3e50; margin-bottom: 10px;">
                                <i class="fa fa-comment"></i> Keterangan
                            </label>
                            <textarea name="keterangan" class="form-control" rows="3" placeholder="Masukkan keterangan atau alasan (wajib untuk status Sakit/Izin/Terlambat)"></textarea>
                            <small class="text-muted">
                                <i class="fa fa-lightbulb-o"></i> Berikan penjelasan singkat mengenai kondisi Anda
                            </small>
                        </div>
                        
                        <div class="form-group">
                            <label style="font-weight: 600; color: #2c3e50; margin-bottom: 10px;">
                                <i class="fa fa-clock-o"></i> Jam Masuk <span style="color: red;">*</span>
                            </label>
                            <input type="time" name="jam_masuk" class="form-control" value="<?php echo date('H:i'); ?>" required>
                            <small class="text-muted">
                                <i class="fa fa-info-circle"></i> Waktu saat ini: <strong id="help-time"><?php echo date('H:i:s'); ?></strong>
                            </small>
                        </div>
                        
                        <div style="margin-top: 30px; padding-top: 20px; border-top: 2px solid #f0f0f0;">
                            <button type="submit" class="btn-absen success">
                                <i class="fa fa-check"></i> Submit Absensi Masuk
                            </button>
                            <a href="?module=home" class="btn btn-default btn-lg" style="margin-left: 10px; padding: 15px 40px; border-radius: 10px;">
                                <i class="fa fa-times"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="col-lg-5">
                <div class="info-box">
                    <h5><i class="fa fa-info-circle"></i> Informasi Absensi</h5>
                    <p style="color: #555; margin-bottom: 15px;"><strong>Ketentuan Status Kehadiran:</strong></p>
                    <ul style="list-style: none; padding-left: 0;">
                        <li style="padding: 10px; background: white; margin-bottom: 8px; border-radius: 8px; border-left: 4px solid #11998e;">
                            <strong style="color: #11998e;">✓ Hadir (H)</strong><br>
                            <small>Datang tepat waktu sesuai jadwal</small>
                        </li>
                        <li style="padding: 10px; background: white; margin-bottom: 8px; border-radius: 8px; border-left: 4px solid #f5576c;">
                            <strong style="color: #f5576c;">⚠ Terlambat (T)</strong><br>
                            <small>Datang terlambat dari jam masuk (wajib isi keterangan)</small>
                        </li>
                        <li style="padding: 10px; background: white; margin-bottom: 8px; border-radius: 8px; border-left: 4px solid #FFA500;">
                            <strong style="color: #FFA500;">✗ Sakit (S)</strong><br>
                            <small>Tidak masuk karena sakit (wajib isi keterangan)</small>
                        </li>
                        <li style="padding: 10px; background: white; margin-bottom: 8px; border-radius: 8px; border-left: 4px solid #4facfe;">
                            <strong style="color: #4facfe;">ⓘ Izin (I)</strong><br>
                            <small>Tidak masuk dengan izin (wajib isi keterangan)</small>
                        </li>
                    </ul>
                </div>
                
                <div class="info-box">
                    <h5><i class="fa fa-exclamation-triangle"></i> Perhatian</h5>
                    <ul style="color: #555;">
                        <li>Pastikan status kehadiran sesuai dengan kondisi Anda</li>
                        <li>Absen masuk dilakukan saat tiba di kantor</li>
                        <li>Absen keluar dilakukan saat selesai bekerja</li>
                        <li>Keterangan wajib diisi untuk status Sakit, Izin, atau Terlambat</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <script>
        function toggleKeterangan(select) {
            var keteranganGroup = document.getElementById('keterangan_group');
            var keteranganField = keteranganGroup.querySelector('textarea');
            
            if (select.value == 'S' || select.value == 'I' || select.value == 'T') {
                keteranganGroup.style.display = 'block';
                keteranganField.required = true;
            } else {
                keteranganGroup.style.display = 'none';
                keteranganField.required = false;
                keteranganField.value = '';
            }
        }
        
        // Update waktu real-time
        function updateTime() {
            var now = new Date();
            var hours = String(now.getHours()).padStart(2, '0');
            var minutes = String(now.getMinutes()).padStart(2, '0');
            var seconds = String(now.getSeconds()).padStart(2, '0');
            var timeString = hours + ':' + minutes + ':' + seconds;
            
            document.getElementById('current-time').textContent = timeString;
            document.getElementById('help-time').textContent = timeString;
        }
        
        setInterval(updateTime, 1000);
        updateTime();
        </script>
        <?php
    }
    
} elseif ($level == 'admin') {
    // Admin view - bisa lihat semua absensi hari ini
    ?>
    <div class="row">
        <!-- Summary Cards -->
        <?php
        $all_absensi = db_select('absensi', ['tanggal' => $today]);
        $total_hadir = 0;
        $total_terlambat = 0;
        $total_izin = 0;
        $total_sakit = 0;
        
        if ($all_absensi && count($all_absensi) > 0) {
            foreach ($all_absensi as $a) {
                if ($a['status'] == 'H') $total_hadir++;
                if ($a['status'] == 'T') $total_terlambat++;
                if ($a['status'] == 'I') $total_izin++;
                if ($a['status'] == 'S') $total_sakit++;
            }
        }
        ?>
        <div class="col-md-3 col-sm-6">
            <div class="info-card success">
                <div class="icon"><i class="fa fa-check-circle"></i></div>
                <h4>Hadir</h4>
                <div class="value"><?php echo $total_hadir; ?> orang</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="info-card warning">
                <div class="icon"><i class="fa fa-clock-o"></i></div>
                <h4>Terlambat</h4>
                <div class="value"><?php echo $total_terlambat; ?> orang</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="info-card info">
                <div class="icon"><i class="fa fa-info-circle"></i></div>
                <h4>Izin</h4>
                <div class="value"><?php echo $total_izin; ?> orang</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="info-card primary">
                <div class="icon"><i class="fa fa-medkit"></i></div>
                <h4>Sakit</h4>
                <div class="value"><?php echo $total_sakit; ?> orang</div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-lg-12">
            <div class="absen-form">
                <h3 style="margin-top: 0; color: #2c3e50; font-weight: 700;">
                    <i class="fa fa-list"></i> Daftar Absensi Hari Ini
                </h3>
                <p style="color: #666; margin-bottom: 25px;">
                    <?php echo $hari_ini . ', ' . date('d F Y'); ?> • 
                    Total: <strong style="color: #667eea;"><?php echo count($all_absensi); ?> peserta</strong>
                </p>
                
                <div class="table-responsive">
                    <table class="table table-hover" style="margin-bottom: 0;">
                        <thead style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                            <tr>
                                <th style="border: none; padding: 15px;">No</th>
                                <th style="border: none; padding: 15px;">Nama Peserta</th>
                                <th style="border: none; padding: 15px;">Divisi</th>
                                <th style="border: none; padding: 15px;">Jam Masuk</th>
                                <th style="border: none; padding: 15px;">Jam Keluar</th>
                                <th style="border: none; padding: 15px; text-align: center;">Status</th>
                                <th style="border: none; padding: 15px;">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        if ($all_absensi && count($all_absensi) > 0) {
                            $no = 1;
                            foreach ($all_absensi as $abs) {
                                $peserta = db_select('peserta_magang', ['idm' => $abs['id_peserta']]);
                                if ($peserta && count($peserta) > 0) {
                                    $p = $peserta[0];
                                    $nama_divisi_admin = $p['divisi'] ?? '-';
                                    
                                    $status_badge = [
                                        'H' => '<span class="label label-success" style="font-size: 12px; padding: 5px 12px;">✓ HADIR</span>',
                                        'S' => '<span class="label label-warning" style="font-size: 12px; padding: 5px 12px;">✗ SAKIT</span>',
                                        'I' => '<span class="label label-info" style="font-size: 12px; padding: 5px 12px;">ⓘ IZIN</span>',
                                        'T' => '<span class="label label-warning" style="font-size: 12px; padding: 5px 12px;">⚠ TERLAMBAT</span>',
                                        'A' => '<span class="label label-danger" style="font-size: 12px; padding: 5px 12px;">✗ ALPA</span>'
                                    ];
                                    
                                    echo "<tr style='border-bottom: 1px solid #f0f0f0;'>";
                                    echo "<td style='padding: 15px; vertical-align: middle;'>{$no}</td>";
                                    echo "<td style='padding: 15px; vertical-align: middle;'><strong style='color: #2c3e50;'>{$p['nama']}</strong></td>";
                                    echo "<td style='padding: 15px; vertical-align: middle;'>{$nama_divisi_admin}</td>";
                                    echo "<td style='padding: 15px; vertical-align: middle;'><span style='color: #11998e; font-weight: 600;'>" . ($abs['jam_masuk'] ? $abs['jam_masuk'] : '-') . "</span></td>";
                                    echo "<td style='padding: 15px; vertical-align: middle;'><span style='color: #f5576c; font-weight: 600;'>" . ($abs['jam_keluar'] ? $abs['jam_keluar'] : '-') . "</span></td>";
                                    echo "<td style='padding: 15px; vertical-align: middle; text-align: center;'>{$status_badge[$abs['status']]}</td>";
                                    echo "<td style='padding: 15px; vertical-align: middle;'>" . ($abs['keterangan'] ? $abs['keterangan'] : '-') . "</td>";
                                    echo "</tr>";
                                    $no++;
                                }
                            }
                        } else {
                            echo "<tr><td colspan='7' style='text-align: center; padding: 40px; color: #999;'>";
                            echo "<i class='fa fa-inbox' style='font-size: 48px; display: block; margin-bottom: 15px; opacity: 0.5;'></i>";
                            echo "<strong>Belum ada absensi hari ini</strong>";
                            echo "</td></tr>";
                        }
                        ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php
}
?>

<script>
// Clock Widget
function updateClock() {
    var now = new Date();
    
    // Format waktu
    var hours = String(now.getHours()).padStart(2, '0');
    var minutes = String(now.getMinutes()).padStart(2, '0');
    var seconds = String(now.getSeconds()).padStart(2, '0');
    
    // Format tanggal
    var days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    var months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    
    var dayName = days[now.getDay()];
    var date = now.getDate();
    var monthName = months[now.getMonth()];
    var year = now.getFullYear();
    
    // Update elemen
    var timeElement = document.getElementById('clock-time');
    var dateElement = document.getElementById('clock-date');
    
    if (timeElement) {
        timeElement.textContent = hours + ':' + minutes + ':' + seconds;
    }
    
    if (dateElement) {
        dateElement.textContent = dayName + ', ' + date + ' ' + monthName + ' ' + year;
    }
}

// Update setiap detik
setInterval(updateClock, 1000);
updateClock();
</script>
