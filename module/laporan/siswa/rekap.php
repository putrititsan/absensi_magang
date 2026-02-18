<?php
/**
 * Rekap Absensi Peserta Magang
 */

// Get peserta ID
$id_peserta = $level == 'peserta' ? $ref_id : (isset($_GET['idm']) ? $_GET['idm'] : null);

// Get filter tanggal
$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');

// Get data peserta
if ($id_peserta) {
    $peserta = db_select('peserta_magang', ['idm' => $id_peserta]);
    if (!$peserta || count($peserta) == 0) {
        echo "<div class='alert-modern alert-danger'>Data peserta tidak ditemukan</div>";
        return;
    }
    $data_peserta = $peserta[0];
    
    // Get divisi (text field)
    $nama_divisi = $data_peserta['divisi'] ?: '-';
} else {
    // Untuk admin, tampilkan pilihan peserta
    $data_peserta = null;
}

// Nama bulan
$nama_bulan = [
    '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
    '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
    '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
];
?>

<style>
.btn-filter-rekap {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    color: white;
    padding: 12px 30px;
    border-radius: 10px;
    border: none;
    font-weight: 600;
    font-size: 15px;
    transition: all 0.3s ease;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}
.btn-filter-rekap:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(79, 172, 254, 0.3);
}
</style>

<div style="margin-bottom: 1.5rem;">
    <h2 style="margin: 0 0 0.5rem 0;">
        <i class="fa fa-file-text"></i> Rekap Absensi
        <?php echo $level == 'peserta' ? 'Saya' : 'Peserta Magang'; ?>
    </h2>
    <p style="color: var(--text-secondary); margin: 0;">
        Rekap kehadiran bulan <?php echo $nama_bulan[$bulan]; ?> <?php echo $tahun; ?>
    </p>
</div>

<?php if ($level == 'admin' && !$id_peserta): ?>
    <!-- Filter Peserta untuk Admin -->
    <div class="card-modern fade-in">
        <div class="card-body-modern">
            <form method="GET" action="">
                <input type="hidden" name="module" value="rekap_peserta">
                <div class="form-row">
                    <div class="form-group-modern">
                        <label><i class="fa fa-user"></i> Pilih Peserta</label>
                        <select name="idm" class="form-control-modern" required>
                            <option value="">-- Pilih Peserta --</option>
                            <?php
                            $peserta_list = db_select('peserta_magang');
                            if ($peserta_list) {
                                foreach ($peserta_list as $p) {
                                    echo "<option value='{$p['idm']}'>{$p['nama']} - {$p['nim_nis']}</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>
                    
                    <div class="form-group-modern">
                        <label><i class="fa fa-calendar"></i> Bulan</label>
                        <select name="bulan" class="form-control-modern">
                            <?php
                            foreach ($nama_bulan as $key => $val) {
                                $selected = $bulan == $key ? 'selected' : '';
                                echo "<option value='$key' $selected>$val</option>";
                            }
                            ?>
                        </select>
                    </div>
                    
                    <div class="form-group-modern">
                        <label><i class="fa fa-calendar-o"></i> Tahun</label>
                        <select name="tahun" class="form-control-modern">
                            <?php
                            $tahun_sekarang = date('Y');
                            for ($i = $tahun_sekarang - 2; $i <= $tahun_sekarang + 1; $i++) {
                                $selected = $tahun == $i ? 'selected' : '';
                                echo "<option value='$i' $selected>$i</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>
                
                <button type="submit" class="btn-filter-rekap">
                    <i class="fa fa-search"></i> Tampilkan Rekap
                </button>
            </form>
        </div>
    </div>

<?php elseif ($data_peserta): ?>
    
    <!-- Info Peserta -->
    <div class="card-modern fade-in">
        <div class="card-header-modern" style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); color: white; border: none;">
            <h3 style="color: white; margin: 0;">
                <i class="fa fa-user"></i> Informasi Peserta
            </h3>
        </div>
        <div class="card-body-modern">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem;">
                <div>
                    <strong style="color: var(--text-secondary); font-size: 0.875rem;">NIM/NIS:</strong>
                    <div style="font-size: 1rem; font-weight: 600;"><?php echo $data_peserta['nim_nis']; ?></div>
                </div>
                <div>
                    <strong style="color: var(--text-secondary); font-size: 0.875rem;">Nama:</strong>
                    <div style="font-size: 1rem; font-weight: 600;"><?php echo $data_peserta['nama']; ?></div>
                </div>
                <div>
                    <strong style="color: var(--text-secondary); font-size: 0.875rem;">Divisi:</strong>
                    <div style="font-size: 1rem; font-weight: 600;"><?php echo $nama_divisi; ?></div>
                </div>
                <div>
                    <strong style="color: var(--text-secondary); font-size: 0.875rem;">Asal Sekolah:</strong>
                    <div style="font-size: 1rem; font-weight: 600;"><?php echo $data_peserta['asal_sekolah']; ?></div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Filter Bulan/Tahun untuk Peserta -->
    <?php if ($level == 'peserta'): ?>
    <div class="card-modern fade-in" style="margin-top: 1.5rem;">
        <div class="card-body-modern">
            <form method="GET" action="" style="display: flex; gap: 1rem; align-items: end;">
                <input type="hidden" name="module" value="rekap_peserta">
                
                <div class="form-group-modern" style="margin-bottom: 0; flex: 1;">
                    <label><i class="fa fa-calendar"></i> Bulan</label>
                    <select name="bulan" class="form-control-modern">
                        <?php
                        foreach ($nama_bulan as $key => $val) {
                            $selected = $bulan == $key ? 'selected' : '';
                            echo "<option value='$key' $selected>$val</option>";
                        }
                        ?>
                    </select>
                </div>
                
                <div class="form-group-modern" style="margin-bottom: 0; flex: 1;">
                    <label><i class="fa fa-calendar-o"></i> Tahun</label>
                    <select name="tahun" class="form-control-modern">
                        <?php
                        $tahun_sekarang = date('Y');
                        for ($i = $tahun_sekarang - 2; $i <= $tahun_sekarang + 1; $i++) {
                            $selected = $tahun == $i ? 'selected' : '';
                            echo "<option value='$i' $selected>$i</option>";
                        }
                        ?>
                    </select>
                </div>
                
                <button type="submit" class="btn-filter-rekap" style="margin-bottom: 0;">
                    <i class="fa fa-search"></i> Filter
                </button>
            </form>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Rekap Absensi -->
    <div class="card-modern fade-in" style="margin-top: 1.5rem;">
        <div class="card-header-modern">
            <h3><i class="fa fa-calendar-check-o"></i> Data Absensi - <?php echo $nama_bulan[$bulan]; ?> <?php echo $tahun; ?></h3>
        </div>
        <div class="card-body-modern">
            <?php
            // Get absensi data untuk bulan & tahun tertentu
            $start_date = "$tahun-$bulan-01";
            $end_date = date("Y-m-t", strtotime($start_date)); // last day of month
            
            // Query absensi
            $absensi_list = db_select('absensi', ['id_peserta' => $id_peserta]);
            
            // Filter berdasarkan tanggal
            $absensi_filtered = [];
            if ($absensi_list) {
                foreach ($absensi_list as $absen) {
                    if ($absen['tanggal'] >= $start_date && $absen['tanggal'] <= $end_date) {
                        $absensi_filtered[] = $absen;
                    }
                }
            }
            
            // Hitung statistik
            $total_hadir = 0;
            $total_sakit = 0;
            $total_izin = 0;
            $total_alpa = 0;
            $total_terlambat = 0;
            
            if ($absensi_filtered) {
                foreach ($absensi_filtered as $absen) {
                    switch ($absen['status']) {
                        case 'H': $total_hadir++; break;
                        case 'S': $total_sakit++; break;
                        case 'I': $total_izin++; break;
                        case 'A': $total_alpa++; break;
                        case 'T': $total_terlambat++; break;
                    }
                }
            }
            
            $total_absensi = count($absensi_filtered);
            ?>
            
            <!-- Statistik -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1rem; margin-bottom: 2rem;">
                <div style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); padding: 1.5rem; border-radius: 12px; text-align: center; color: white;">
                    <div style="font-size: 2rem; font-weight: 700; margin-bottom: 0.5rem;"><?php echo $total_hadir; ?></div>
                    <div style="font-size: 0.875rem; opacity: 0.9;">Hadir</div>
                </div>
                <div style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); padding: 1.5rem; border-radius: 12px; text-align: center; color: white;">
                    <div style="font-size: 2rem; font-weight: 700; margin-bottom: 0.5rem;"><?php echo $total_sakit; ?></div>
                    <div style="font-size: 0.875rem; opacity: 0.9;">Sakit</div>
                </div>
                <div style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); padding: 1.5rem; border-radius: 12px; text-align: center; color: white;">
                    <div style="font-size: 2rem; font-weight: 700; margin-bottom: 0.5rem;"><?php echo $total_izin; ?></div>
                    <div style="font-size: 0.875rem; opacity: 0.9;">Izin</div>
                </div>
                <div style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); padding: 1.5rem; border-radius: 12px; text-align: center; color: white;">
                    <div style="font-size: 2rem; font-weight: 700; margin-bottom: 0.5rem;"><?php echo $total_alpa; ?></div>
                    <div style="font-size: 0.875rem; opacity: 0.9;">Alpa</div>
                </div>
                <div style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); padding: 1.5rem; border-radius: 12px; text-align: center; color: white;">
                    <div style="font-size: 2rem; font-weight: 700; margin-bottom: 0.5rem;"><?php echo $total_terlambat; ?></div>
                    <div style="font-size: 0.875rem; opacity: 0.9;">Terlambat</div>
                </div>
            </div>
            
            <!-- Tabel Detail -->
            <?php if ($total_absensi > 0): ?>
            <div style="overflow-x: auto;">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th style="width: 60px; text-align: center;">No</th>
                            <th style="width: 120px;">Tanggal</th>
                            <th style="width: 100px; text-align: center;">Status</th>
                            <th style="width: 100px; text-align: center;">Jam Masuk</th>
                            <th style="width: 100px; text-align: center;">Jam Keluar</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        foreach ($absensi_filtered as $absen) {
                            // Status badge
                            $status_badge = 'badge-success';
                            $status_text = 'HADIR';
                            switch ($absen['status']) {
                                case 'H': 
                                    $status_badge = 'badge-success'; 
                                    $status_text = 'HADIR';
                                    break;
                                case 'S': 
                                    $status_badge = 'badge-warning'; 
                                    $status_text = 'SAKIT';
                                    break;
                                case 'I': 
                                    $status_badge = 'badge-info'; 
                                    $status_text = 'IZIN';
                                    break;
                                case 'A': 
                                    $status_badge = 'badge-danger'; 
                                    $status_text = 'ALPA';
                                    break;
                                case 'T': 
                                    $status_badge = 'badge-warning'; 
                                    $status_text = 'TERLAMBAT';
                                    break;
                            }
                            
                            echo "<tr>";
                            echo "<td style='text-align: center;'>{$no}</td>";
                            echo "<td>" . date('d/m/Y', strtotime($absen['tanggal'])) . "</td>";
                            echo "<td style='text-align: center;'><span class='badge-modern {$status_badge}'>{$status_text}</span></td>";
                            echo "<td style='text-align: center;'>" . ($absen['jam_masuk'] ?: '-') . "</td>";
                            echo "<td style='text-align: center;'>" . ($absen['jam_keluar'] ?: '-') . "</td>";
                            echo "<td>" . ($absen['keterangan'] ?: '-') . "</td>";
                            echo "</tr>";
                            $no++;
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div style="text-align: center; padding: 3rem; color: var(--text-secondary);">
                <i class="fa fa-inbox" style="font-size: 3rem; display: block; margin-bottom: 1rem; opacity: 0.3;"></i>
                <strong>Belum ada data absensi</strong><br>
                <small>Untuk bulan <?php echo $nama_bulan[$bulan]; ?> <?php echo $tahun; ?></small>
            </div>
            <?php endif; ?>
            
            <!-- Keterangan -->
            <div style="margin-top: 2rem; padding: 1.5rem; background: #f8fafc; border-radius: 12px;">
                <h4 style="margin: 0 0 1rem 0; font-size: 1rem;">
                    <i class="fa fa-info-circle"></i> Keterangan Status
                </h4>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; font-size: 0.875rem;">
                    <div><span class="badge-modern badge-success">H</span> = Hadir</div>
                    <div><span class="badge-modern badge-warning">S</span> = Sakit</div>
                    <div><span class="badge-modern badge-info">I</span> = Izin</div>
                    <div><span class="badge-modern badge-danger">A</span> = Alpa (Tanpa Keterangan)</div>
                    <div><span class="badge-modern badge-warning">T</span> = Terlambat</div>
                </div>
            </div>
        </div>
    </div>
    
<?php endif; ?>
                    <!-- /.panel -->
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
