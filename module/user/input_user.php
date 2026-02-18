<?php
$act = isset($_GET['act']) ? $_GET['act'] : '';
$idu = isset($_GET['idu']) ? $_GET['idu'] : '';

// Untuk edit, ambil data user
$edit_data = null;
if ($act == 'edit' && $idu) {
    $user_data = db_select('user', ['idu' => $idu]);
    if ($user_data && count($user_data) > 0) {
        $edit_data = $user_data[0];
    }
}

$page_title = ($act == 'edit') ? 'Edit User' : 'Tambah User Baru';
$page_icon = ($act == 'edit') ? 'fa-edit' : 'fa-plus-circle';
?>

<style>
.form-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 30px;
    border-radius: 15px;
    color: white;
    margin-bottom: 30px;
    box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
}
.form-header h2 {
    margin: 0;
    font-size: 32px;
    font-weight: 700;
}
.form-header .subtitle {
    opacity: 0.9;
    font-size: 16px;
    margin-top: 5px;
}
.form-container {
    background: white;
    border-radius: 15px;
    padding: 40px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
}
.form-section {
    margin-bottom: 35px;
}
.form-section h4 {
    color: #2c3e50;
    font-weight: 700;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 3px solid #667eea;
    display: inline-block;
}
.form-group {
    margin-bottom: 25px;
}
.form-group label {
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 10px;
    display: block;
}
.form-group label i {
    color: #667eea;
    margin-right: 5px;
}
.form-group label .required {
    color: #f5576c;
    margin-left: 3px;
}
.form-control-modern {
    border-radius: 10px;
    border: 2px solid #e8e8e8;
    padding: 12px 18px;
    font-size: 15px;
    transition: all 0.3s ease;
    width: 100%;
}
.form-control-modern:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    outline: none;
}
.help-text {
    font-size: 13px;
    color: #999;
    margin-top: 8px;
    display: block;
}
.help-text i {
    margin-right: 5px;
}
.btn-submit {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    color: white;
    padding: 15px 40px;
    border-radius: 10px;
    border: none;
    font-weight: 600;
    font-size: 16px;
    transition: all 0.3s ease;
    cursor: pointer;
}
.btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(17, 153, 142, 0.3);
}
.btn-cancel {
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
    display: inline-block;
}
.btn-cancel:hover {
    background: #e0e0e0;
    color: #666;
    text-decoration: none;
}
.info-box-form {
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 25px;
}
.info-box-form h5 {
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 15px;
}
.info-box-form ul {
    padding-left: 20px;
    margin: 0;
}
.info-box-form li {
    margin-bottom: 8px;
    color: #555;
}
</style>

<div class="form-header">
    <div class="row">
        <div class="col-md-8">
            <h2><i class="fa <?php echo $page_icon; ?>"></i> <?php echo $page_title; ?></h2>
            <p class="subtitle">Kelola data akun pengguna sistem</p>
        </div>
        <div class="col-md-4 text-right">
            <a href="?module=user" class="btn-cancel" style="background: rgba(255,255,255,0.2); color: white;">
                <i class="fa fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="form-container">
            <form method="post" action="module/simpan.php?act=<?php echo $act == 'edit' ? 'edit_user' : 'input_user'; ?>" onsubmit="return validateForm()">
                
                <?php if ($act == 'edit'): ?>
                <input type="hidden" name="idu" value="<?php echo $idu; ?>">
                <?php endif; ?>
                
                <div class="form-section">
                    <h4><i class="fa fa-user-circle"></i> Informasi Akun</h4>
                    
                    <div class="form-group">
                        <label>
                            <i class="fa fa-id-badge"></i> Username
                            <span class="required">*</span>
                        </label>
                        <input type="text" name="username" class="form-control-modern" 
                               value="<?php echo $edit_data ? $edit_data['username'] : ''; ?>" 
                               placeholder="Masukkan username (tanpa spasi)" 
                               required
                               pattern="[a-zA-Z0-9_]+"
                               <?php echo $act == 'edit' ? 'readonly' : ''; ?>>
                        <small class="help-text">
                            <i class="fa fa-info-circle"></i> 
                            Username hanya boleh huruf, angka, dan underscore (_)
                            <?php if ($act == 'edit'): ?>
                            <strong style="color: #f5576c;"> • Username tidak bisa diubah</strong>
                            <?php endif; ?>
                        </small>
                    </div>
                    
                    <div class="form-group">
                        <label>
                            <i class="fa fa-lock"></i> Password
                            <?php if ($act != 'edit'): ?><span class="required">*</span><?php endif; ?>
                        </label>
                        <input type="password" name="password" id="password" class="form-control-modern" 
                               placeholder="<?php echo $act == 'edit' ? 'Kosongkan jika tidak ingin mengubah password' : 'Masukkan password (minimal 6 karakter)'; ?>" 
                               <?php echo $act == 'edit' ? '' : 'required'; ?>
                               minlength="6">
                        <small class="help-text">
                            <i class="fa fa-shield"></i> 
                            <?php if ($act == 'edit'): ?>
                                Kosongkan jika tidak ingin mengubah password
                            <?php else: ?>
                                Password minimal 6 karakter untuk keamanan
                            <?php endif; ?>
                        </small>
                    </div>
                    
                    <div class="form-group">
                        <label>
                            <i class="fa fa-lock"></i> Konfirmasi Password
                            <?php if ($act != 'edit'): ?><span class="required">*</span><?php endif; ?>
                        </label>
                        <input type="password" name="password_confirm" id="password_confirm" class="form-control-modern" 
                               placeholder="Ketik ulang password untuk konfirmasi" 
                               <?php echo $act == 'edit' ? '' : 'required'; ?>>
                        <small class="help-text">
                            <i class="fa fa-check-circle"></i> Ketik ulang password yang sama untuk verifikasi
                        </small>
                    </div>
                </div>
                
                <div class="form-section">
                    <h4><i class="fa fa-cog"></i> Pengaturan User</h4>
                    
                    <div class="form-group">
                        <label>
                            <i class="fa fa-user-secret"></i> Level User
                            <span class="required">*</span>
                        </label>
                        <select name="level" id="level" class="form-control-modern" required onchange="togglePesertaSelect()">
                            <option value="">-- Pilih Level User --</option>
                            <option value="admin" <?php echo ($edit_data && $edit_data['level'] == 'admin') ? 'selected' : ''; ?>>
                                👨‍💼 Administrator (Full Access)
                            </option>
                            <option value="peserta" <?php echo ($edit_data && $edit_data['level'] == 'peserta') ? 'selected' : ''; ?>>
                                👤 Peserta Magang (Limited Access)
                            </option>
                        </select>
                        <small class="help-text">
                            <i class="fa fa-info-circle"></i> 
                            <strong>Admin:</strong> Akses penuh ke semua fitur • 
                            <strong>Peserta:</strong> Hanya absensi dan rekap
                        </small>
                    </div>
                    
                    <div class="form-group" id="peserta_select_group" style="display: none;">
                        <label>
                            <i class="fa fa-user"></i> Pilih Peserta Magang
                            <span class="required">*</span>
                        </label>
                        <select name="ref_id" id="ref_id" class="form-control-modern">
                            <option value="">-- Pilih Peserta --</option>
                            <?php
                            // Ambil semua peserta yang belum punya akun user (kecuali saat edit)
                            $all_peserta = db_select('peserta_magang');
                            if ($all_peserta) {
                                foreach ($all_peserta as $p) {
                                    // Cek apakah peserta sudah punya user
                                    $existing_user = db_select('user', ['ref_id' => $p['idm'], 'level' => 'peserta']);
                                    
                                    // Tampilkan jika belum punya user ATAU sedang edit user ini
                                    if (!$existing_user || ($edit_data && $edit_data['ref_id'] == $p['idm'])) {
                                        $selected = ($edit_data && $edit_data['ref_id'] == $p['idm']) ? 'selected' : '';
                                        echo "<option value='{$p['idm']}' {$selected}>{$p['nama']} - {$p['nim_nis']}</option>";
                                    }
                                }
                            }
                            ?>
                        </select>
                        <small class="help-text">
                            <i class="fa fa-link"></i> Hubungkan akun user dengan data peserta magang
                        </small>
                    </div>
                    
                    <div class="form-group">
                        <label>
                            <i class="fa fa-building"></i> Institusi
                            <span class="required">*</span>
                        </label>
                        <select name="id_institusi" class="form-control-modern" required>
                            <?php
                            $institusi_list = db_select('institusi');
                            if ($institusi_list) {
                                foreach ($institusi_list as $inst) {
                                    $selected = ($edit_data && $edit_data['id_institusi'] == $inst['id']) ? 'selected' : '';
                                    if (!$edit_data && !isset($selected_any)) {
                                        $selected = 'selected';
                                        $selected_any = true;
                                    }
                                    echo "<option value='{$inst['id']}' {$selected}>{$inst['nama']}</option>";
                                }
                            }
                            ?>
                        </select>
                        <small class="help-text">
                            <i class="fa fa-info-circle"></i> Pilih institusi/organisasi user ini berasal
                        </small>
                    </div>
                </div>
                
                <div style="padding-top: 20px; border-top: 2px solid #f0f0f0;">
                    <button type="submit" class="btn-submit">
                        <i class="fa fa-save"></i> <?php echo $act == 'edit' ? 'Update Data User' : 'Simpan User Baru'; ?>
                    </button>
                    <a href="?module=user" class="btn-cancel" style="margin-left: 10px;">
                        <i class="fa fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="info-box-form">
            <h5><i class="fa fa-info-circle"></i> Informasi</h5>
            <p style="color: #555; margin-bottom: 15px;"><strong>Tentang Level User:</strong></p>
            <ul style="list-style: none; padding-left: 0;">
                <li style="padding: 10px; background: white; margin-bottom: 8px; border-radius: 8px; border-left: 4px solid #f5576c;">
                    <strong style="color: #f5576c;">👨‍💼 Administrator</strong><br>
                    <small>Akses penuh: kelola peserta, user, lihat semua absensi</small>
                </li>
                <li style="padding: 10px; background: white; margin-bottom: 8px; border-radius: 8px; border-left: 4px solid #4facfe;">
                    <strong style="color: #4facfe;">👤 Peserta Magang</strong><br>
                    <small>Akses terbatas: absensi harian dan rekap pribadi saja</small>
                </li>
            </ul>
        </div>
        
        <div class="info-box-form">
            <h5><i class="fa fa-shield"></i> Keamanan</h5>
            <ul style="color: #555;">
                <li>Password akan di-enkripsi (MD5)</li>
                <li>Username bersifat unik dan tidak bisa diubah</li>
                <li>Peserta harus didaftarkan terlebih dahulu</li>
                <li>Satu peserta hanya bisa punya satu akun user</li>
            </ul>
        </div>
        
        <?php if ($act == 'edit'): ?>
        <div class="info-box-form" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
            <h5 style="color: white;"><i class="fa fa-warning"></i> Perhatian</h5>
            <ul style="color: white;">
                <li><strong>Username tidak bisa diubah</strong> untuk menjaga konsistensi data</li>
                <li>Kosongkan password jika tidak ingin mengubahnya</li>
                <li>Perubahan akan langsung berlaku setelah disimpan</li>
            </ul>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
function togglePesertaSelect() {
    var level = document.getElementById('level').value;
    var pesertaGroup = document.getElementById('peserta_select_group');
    var refIdSelect = document.getElementById('ref_id');
    
    if (level == 'peserta') {
        pesertaGroup.style.display = 'block';
        refIdSelect.required = true;
    } else {
        pesertaGroup.style.display = 'none';
        refIdSelect.required = false;
        refIdSelect.value = '';
    }
}

function validateForm() {
    var password = document.getElementById('password').value;
    var password_confirm = document.getElementById('password_confirm').value;
    var level = document.getElementById('level').value;
    var ref_id = document.getElementById('ref_id').value;
    
    // Validasi password match (jika diisi)
    if (password || password_confirm) {
        if (password !== password_confirm) {
            alert('⚠️ Password dan Konfirmasi Password tidak sama!\n\nPastikan Anda mengetik password yang sama di kedua field.');
            return false;
        }
        
        if (password.length < 6) {
            alert('⚠️ Password terlalu pendek!\n\nPassword harus minimal 6 karakter untuk keamanan.');
            return false;
        }
    }
    
    // Validasi peserta harus dipilih jika level peserta
    if (level == 'peserta' && !ref_id) {
        alert('⚠️ Pilih Peserta Magang!\n\nUntuk level Peserta, Anda harus memilih peserta magang yang akan dihubungkan dengan akun ini.');
        return false;
    }
    
    return true;
}

// Initialize on page load
<?php if ($edit_data && $edit_data['level'] == 'peserta'): ?>
togglePesertaSelect();
<?php endif; ?>
</script>
