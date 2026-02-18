<?php
$act = isset($_GET['act']) ? $_GET['act'] : '';
$idm = isset($_GET['idm']) ? $_GET['idm'] : '';

// Untuk edit, ambil data peserta
$edit_data = null;
if ($act == 'edit' && $idm) {
    $peserta_data = db_select('peserta_magang', ['idm' => $idm]);
    if ($peserta_data && count($peserta_data) > 0) {
        $edit_data = $peserta_data[0];
    }
}

$page_title = ($act == 'edit') ? 'Edit Data Peserta' : 'Tambah Peserta Magang';
$page_icon = ($act == 'edit') ? 'fa-edit' : 'fa-user-plus';
?>

<style>
.form-header-peserta {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 30px;
    border-radius: 15px;
    color: white;
    margin-bottom: 30px;
    box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
}
.form-header-peserta h2 {
    margin: 0;
    font-size: 32px;
    font-weight: 700;
}
.form-header-peserta .subtitle {
    opacity: 0.9;
    font-size: 16px;
    margin-top: 5px;
}
.form-container-peserta {
    background: white;
    border-radius: 15px;
    padding: 40px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
}
.form-section-peserta {
    margin-bottom: 35px;
}
.form-section-peserta h4 {
    color: #2c3e50;
    font-weight: 700;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 3px solid #667eea;
    display: inline-block;
}
.form-group-peserta {
    margin-bottom: 25px;
}
.form-group-peserta label {
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 10px;
    display: block;
}
.form-group-peserta label i {
    color: #667eea;
    margin-right: 5px;
}
.form-group-peserta label .required {
    color: #f5576c;
    margin-left: 3px;
}
.form-control-peserta {
    border-radius: 10px;
    border: 2px solid #e8e8e8;
    padding: 12px 18px;
    font-size: 15px;
    transition: all 0.3s ease;
    width: 100%;
}
.form-control-peserta:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    outline: none;
}
.radio-group-modern {
    display: flex;
    gap: 20px;
    margin-top: 10px;
}
.radio-item-modern {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    border: 2px solid #e8e8e8;
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.3s ease;
}
.radio-item-modern:hover {
    border-color: #667eea;
    background: #f8f9ff;
}
.radio-item-modern input[type="radio"] {
    width: 18px;
    height: 18px;
    cursor: pointer;
}
.radio-item-modern.checked {
    border-color: #667eea;
    background: linear-gradient(135deg, #f8f9ff 0%, #e8ecff 100%);
}
.help-text-peserta {
    font-size: 13px;
    color: #999;
    margin-top: 8px;
    display: block;
}
.help-text-peserta i {
    margin-right: 5px;
}
.btn-submit-peserta {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    color: white;
    padding: 15px 40px;
    border-radius: 10px;
    border: none;
    font-weight: 600;
    font-size: 16px;
    transition: all 0.3s ease;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 10px;
}
.btn-submit-peserta:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(17, 153, 142, 0.3);
}
.btn-cancel-peserta {
    background: #f0f0f0;
    color: #666;
    padding: 15px 40px;
    border-radius: 10px;
    border: none;
    font-weight: 600;
    font-size: 16px;
    transition: all 0.3s ease;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 10px;
}
.btn-cancel-peserta:hover {
    background: #e0e0e0;
    color: #666;
    text-decoration: none;
}
.info-box-peserta {
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 25px;
}
.info-box-peserta h5 {
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 15px;
}
.info-box-peserta ul {
    padding-left: 20px;
    margin: 0;
}
.info-box-peserta li {
    margin-bottom: 8px;
    color: #555;
}
</style>

<div class="form-header-peserta">
    <div class="row">
        <div class="col-md-8">
            <h2><i class="fa <?php echo $page_icon; ?>"></i> <?php echo $page_title; ?></h2>
            <p class="subtitle">Kelola data peserta magang yang terdaftar</p>
        </div>
        <div class="col-md-4 text-right">
            <a href="?module=siswa" class="btn-cancel-peserta" style="background: rgba(255,255,255,0.2); color: white;">
                <i class="fa fa-arrow-left"></i> Kembali ke Daftar
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="form-container-peserta">
            <form method="post" action="module/simpan.php?act=<?php echo $act == 'edit' ? 'edit_siswa' : 'input_siswa'; ?>" onsubmit="return validatePesertaForm()">
                
                <?php if ($act == 'edit'): ?>
                <input type="hidden" name="idm" value="<?php echo $idm; ?>">
                <?php endif; ?>
                
                <div class="form-section-peserta">
                    <h4><i class="fa fa-user"></i> Data Pribadi</h4>
                    
                    <div class="form-group-peserta">
                        <label>
                            <i class="fa fa-id-card"></i> NIM/NIS
                            <span class="required">*</span>
                        </label>
                        <input type="text" name="nim_nis" class="form-control-peserta" 
                               value="<?php echo $edit_data ? $edit_data['nim_nis'] : ''; ?>" 
                               placeholder="Masukkan NIM atau NIS" 
                               required>
                        <small class="help-text-peserta">
                            <i class="fa fa-info-circle"></i> 
                            Nomor Induk Mahasiswa atau Nomor Induk Siswa
                        </small>
                    </div>
                    
                    <div class="form-group-peserta">
                        <label>
                            <i class="fa fa-user"></i> Nama Lengkap
                            <span class="required">*</span>
                        </label>
                        <input type="text" name="nama" class="form-control-peserta" 
                               value="<?php echo $edit_data ? $edit_data['nama'] : ''; ?>" 
                               placeholder="Masukkan nama lengkap peserta" 
                               required>
                        <small class="help-text-peserta">
                            <i class="fa fa-info-circle"></i> 
                            Nama sesuai identitas resmi
                        </small>
                    </div>
                    
                    <div class="form-group-peserta">
                        <label>
                            <i class="fa fa-venus-mars"></i> Jenis Kelamin
                            <span class="required">*</span>
                        </label>
                        <div class="radio-group-modern">
                            <label class="radio-item-modern <?php echo (!$edit_data || $edit_data['jk'] == 'L') ? 'checked' : ''; ?>">
                                <input type="radio" name="jk" value="L" 
                                       <?php echo (!$edit_data || $edit_data['jk'] == 'L') ? 'checked' : ''; ?> 
                                       required 
                                       onchange="updateRadioStyle(this)">
                                <i class="fa fa-male" style="color: #4facfe;"></i> Laki-laki
                            </label>
                            <label class="radio-item-modern <?php echo ($edit_data && $edit_data['jk'] == 'P') ? 'checked' : ''; ?>">
                                <input type="radio" name="jk" value="P" 
                                       <?php echo ($edit_data && $edit_data['jk'] == 'P') ? 'checked' : ''; ?> 
                                       required 
                                       onchange="updateRadioStyle(this)">
                                <i class="fa fa-female" style="color: #f5576c;"></i> Perempuan
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-group-peserta">
                        <label>
                            <i class="fa fa-envelope"></i> Email
                            <span class="required">*</span>
                        </label>
                        <input type="email" name="email" class="form-control-peserta" 
                               value="<?php echo $edit_data ? $edit_data['email'] : ''; ?>" 
                               placeholder="contoh@email.com" 
                               required>
                        <small class="help-text-peserta">
                            <i class="fa fa-info-circle"></i> 
                            Email aktif untuk komunikasi
                        </small>
                    </div>
                    
                    <div class="form-group-peserta">
                        <label>
                            <i class="fa fa-map-marker"></i> Alamat Lengkap
                            <span class="required">*</span>
                        </label>
                        <textarea name="alamat" class="form-control-peserta" rows="3" 
                                  placeholder="Masukkan alamat lengkap" 
                                  required><?php echo $edit_data ? $edit_data['alamat'] : ''; ?></textarea>
                        <small class="help-text-peserta">
                            <i class="fa fa-info-circle"></i> 
                            Jalan, RT/RW, Kelurahan, Kecamatan, Kota/Kabupaten
                        </small>
                    </div>
                    
                    <div class="form-group-peserta">
                        <label>
                            <i class="fa fa-phone"></i> No. Telepon
                            <span class="required">*</span>
                        </label>
                        <input type="tel" name="telp" class="form-control-peserta" 
                               value="<?php echo $edit_data ? $edit_data['telp'] : ''; ?>" 
                               placeholder="08xxxxxxxxxx atau +62" 
                               required>
                        <small class="help-text-peserta">
                            <i class="fa fa-info-circle"></i> 
                            Nomor HP/WA yang aktif
                        </small>
                    </div>
                </div>
                
                <div class="form-section-peserta">
                    <h4><i class="fa fa-graduation-cap"></i> Data Pendidikan</h4>
                    
                    <div class="form-group-peserta">
                        <label>
                            <i class="fa fa-school"></i> Asal Sekolah/Universitas
                            <span class="required">*</span>
                        </label>
                        <input type="text" name="asal_sekolah" class="form-control-peserta" 
                               value="<?php echo $edit_data ? $edit_data['asal_sekolah'] : ''; ?>" 
                               placeholder="Nama sekolah atau universitas" 
                               required>
                        <small class="help-text-peserta">
                            <i class="fa fa-info-circle"></i> 
                            Contoh: SMK Negeri 1 Semarang atau Universitas Diponegoro
                        </small>
                    </div>
                    
                    <div class="form-group-peserta">
                        <label>
                            <i class="fa fa-book"></i> Program Studi/Jurusan
                            <span class="required">*</span>
                        </label>
                        <input type="text" name="jurusan" class="form-control-peserta" 
                               value="<?php echo $edit_data ? $edit_data['jurusan'] : ''; ?>" 
                               placeholder="Nama jurusan atau program studi" 
                               required>
                        <small class="help-text-peserta">
                            <i class="fa fa-info-circle"></i> 
                            Contoh: Teknik Informatika, Akuntansi, Administrasi Perkantoran
                        </small>
                    </div>
                </div>
                
                <div class="form-section-peserta">
                    <h4><i class="fa fa-briefcase"></i> Data Magang</h4>
                    
                    <div class="form-group-peserta">
                        <label>
                            <i class="fa fa-building"></i> Divisi Penempatan
                            <span class="required">*</span>
                        </label>
                        <select name="divisi" class="form-control-peserta" required>
                            <option value="">-- Pilih Divisi --</option>
                            <option value="Perdagangan" <?php echo ($edit_data && $edit_data['divisi'] == 'Perdagangan') ? 'selected' : ''; ?>>Perdagangan</option>
                            <option value="Industri" <?php echo ($edit_data && $edit_data['divisi'] == 'Industri') ? 'selected' : ''; ?>>Industri</option>
                            <option value="Standardisasi" <?php echo ($edit_data && $edit_data['divisi'] == 'Standardisasi') ? 'selected' : ''; ?>>Standardisasi</option>
                            <option value="Pemasaran" <?php echo ($edit_data && $edit_data['divisi'] == 'Pemasaran') ? 'selected' : ''; ?>>Pemasaran</option>
                            <option value="Administrasi" <?php echo ($edit_data && $edit_data['divisi'] == 'Administrasi') ? 'selected' : ''; ?>>Administrasi</option>
                            <option value="Lainnya" <?php echo ($edit_data && $edit_data['divisi'] == 'Lainnya') ? 'selected' : ''; ?>>Lainnya</option>
                        </select>
                        <small class="help-text-peserta">
                            <i class="fa fa-info-circle"></i> 
                            Divisi/bagian tempat peserta akan ditempatkan
                        </small>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group-peserta">
                                <label>
                                    <i class="fa fa-calendar-o"></i> Tanggal Mulai
                                    <span class="required">*</span>
                                </label>
                                <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control-peserta" 
                                       value="<?php echo $edit_data ? $edit_data['tanggal_mulai'] : ''; ?>" 
                                       required>
                                <small class="help-text-peserta">
                                    <i class="fa fa-info-circle"></i> Hari pertama magang
                                </small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group-peserta">
                                <label>
                                    <i class="fa fa-calendar-check-o"></i> Tanggal Selesai
                                    <span class="required">*</span>
                                </label>
                                <input type="date" name="tanggal_selesai" id="tanggal_selesai" class="form-control-peserta" 
                                       value="<?php echo $edit_data ? $edit_data['tanggal_selesai'] : ''; ?>" 
                                       required>
                                <small class="help-text-peserta">
                                    <i class="fa fa-info-circle"></i> Hari terakhir magang
                                </small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group-peserta">
                        <label>
                            <i class="fa fa-info-circle"></i> Status Peserta
                            <span class="required">*</span>
                        </label>
                        <select name="status" class="form-control-peserta" required>
                            <option value="aktif" <?php echo (!$edit_data || $edit_data['status'] == 'aktif') ? 'selected' : ''; ?>>✓ Aktif</option>
                            <option value="selesai" <?php echo ($edit_data && $edit_data['status'] == 'selesai') ? 'selected' : ''; ?>>✓ Selesai</option>
                            <option value="berhenti" <?php echo ($edit_data && $edit_data['status'] == 'berhenti') ? 'selected' : ''; ?>>✗ Berhenti</option>
                        </select>
                        <small class="help-text-peserta">
                            <i class="fa fa-info-circle"></i> 
                            Status saat ini: Aktif (sedang magang), Selesai (telah selesai), Berhenti (mengundurkan diri)
                        </small>
                    </div>
                </div>
                
                <div style="padding-top: 20px; border-top: 2px solid #f0f0f0;">
                    <button type="submit" class="btn-submit-peserta">
                        <i class="fa fa-save"></i> 
                        <span><?php echo $act == 'edit' ? 'Update Data Peserta' : 'Simpan Data Peserta'; ?></span>
                    </button>
                    <a href="?module=siswa" class="btn-cancel-peserta" style="margin-left: 10px;">
                        <i class="fa fa-times"></i> 
                        <span>Batal</span>
                    </a>
                </div>
            </form>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="info-box-peserta">
            <h5><i class="fa fa-info-circle"></i> Panduan Pengisian</h5>
            <ul style="color: #555;">
                <li>Pastikan semua field yang bertanda <span style="color: #f5576c;">*</span> sudah terisi</li>
                <li>Email harus berformat valid (contoh@email.com)</li>
                <li>NIM/NIS harus unik (tidak boleh sama)</li>
                <li>Tanggal selesai harus lebih besar dari tanggal mulai</li>
            </ul>
        </div>
        
        <div class="info-box-peserta">
            <h5><i class="fa fa-calendar"></i> Periode Magang</h5>
            <ul style="color: #555;">
                <li><strong>Aktif:</strong> Peserta sedang menjalani magang</li>
                <li><strong>Selesai:</strong> Peserta telah menyelesaikan periode magang</li>
                <li><strong>Berhenti:</strong> Peserta mengundurkan diri sebelum selesai</li>
            </ul>
        </div>
        
        <div class="info-box-peserta">
            <h5><i class="fa fa-building"></i> Divisi Tersedia</h5>
            <ul style="color: #555; list-style: none; padding-left: 0;">
                <li style="padding: 5px 0;"><i class="fa fa-check" style="color: #11998e;"></i> Perdagangan</li>
                <li style="padding: 5px 0;"><i class="fa fa-check" style="color: #11998e;"></i> Industri</li>
                <li style="padding: 5px 0;"><i class="fa fa-check" style="color: #11998e;"></i> Standardisasi</li>
                <li style="padding: 5px 0;"><i class="fa fa-check" style="color: #11998e;"></i> Pemasaran</li>
                <li style="padding: 5px 0;"><i class="fa fa-check" style="color: #11998e;"></i> Administrasi</li>
                <li style="padding: 5px 0;"><i class="fa fa-check" style="color: #11998e;"></i> Lainnya</li>
            </ul>
        </div>
    </div>
</div>

<script>
function updateRadioStyle(radio) {
    // Remove checked class from all radio items
    document.querySelectorAll('.radio-item-modern').forEach(function(item) {
        item.classList.remove('checked');
    });
    
    // Add checked class to parent of selected radio
    if (radio.checked) {
        radio.parentElement.classList.add('checked');
    }
}

function validatePesertaForm() {
    var tanggal_mulai = document.getElementById('tanggal_mulai').value;
    var tanggal_selesai = document.getElementById('tanggal_selesai').value;
    
    // Validasi tanggal
    if (tanggal_mulai && tanggal_selesai) {
        var mulai = new Date(tanggal_mulai);
        var selesai = new Date(tanggal_selesai);
        
        if (selesai <= mulai) {
            alert('⚠️ Tanggal Selesai harus lebih besar dari Tanggal Mulai!\n\nPastikan periode magang Anda benar.');
            return false;
        }
    }
    
    return true;
}

// Initialize radio buttons style
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.radio-item-modern input[type="radio"]').forEach(function(radio) {
        if (radio.checked) {
            radio.parentElement.classList.add('checked');
        }
    });
});
</script>
