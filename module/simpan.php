<?php
/**
 * CRUD Handler - Sistem Absensi Magang
 * Menangani semua operasi Create, Read, Update, Delete
 */

session_start();
require_once '../config/conn_supabase_api.php';

// Validasi session
if (empty($_SESSION['nama'])) {
    header('location:../../login.php');
    exit;
}

$act = isset($_GET['act']) ? $_GET['act'] : '';

// Routing berdasarkan action
switch($act) {
    // ==================== PESERTA MAGANG ====================
    case 'input_siswa':
    case 'input_peserta':
        $data = [
            'nim_nis' => $_POST['nim_nis'],
            'nama' => $_POST['nama'],
            'jk' => $_POST['jk'],
            'asal_sekolah' => $_POST['asal_sekolah'],
            'jurusan' => $_POST['jurusan'],
            'alamat' => $_POST['alamat'],
            'divisi' => $_POST['divisi'],
            'telp' => $_POST['telp'],
            'email' => $_POST['email'],
            'tanggal_mulai' => $_POST['tanggal_mulai'],
            'tanggal_selesai' => $_POST['tanggal_selesai'],
            'status' => $_POST['status']
        ];
        
        $result = db_insert('peserta_magang', $data);
        if ($result) {
            header("location:../../media.php?module=siswa&info=berhasil_tambah");
        } else {
            header("location:../../media.php?module=siswa&info=gagal_tambah");
        }
        break;
    
    case 'edit_siswa':
    case 'edit_peserta':
        $idm = $_POST['idm'];
        $data = [
            'nim_nis' => $_POST['nim_nis'],
            'nama' => $_POST['nama'],
            'jk' => $_POST['jk'],
            'asal_sekolah' => $_POST['asal_sekolah'],
            'jurusan' => $_POST['jurusan'],
            'alamat' => $_POST['alamat'],
            'divisi' => $_POST['divisi'],
            'telp' => $_POST['telp'],
            'email' => $_POST['email'],
            'tanggal_mulai' => $_POST['tanggal_mulai'],
            'tanggal_selesai' => $_POST['tanggal_selesai'],
            'status' => $_POST['status']
        ];
        
        $result = db_update('peserta_magang', $data, ['idm' => $idm]);
        if ($result) {
            header("location:../../media.php?module=siswa&info=berhasil_edit");
        } else {
            header("location:../../media.php?module=siswa&info=gagal_edit");
        }
        break;
    
    case 'hapus_peserta':
    case 'hapus_siswa':
        $idm = $_GET['idm'];
        $result = db_delete('peserta_magang', ['idm' => $idm]);
        if ($result) {
            header("location:../../media.php?module=siswa&info=berhasil_hapus");
        } else {
            header("location:../../media.php?module=siswa&info=gagal_hapus");
        }
        break;
    
    // ==================== USER ====================
    case 'input_user':
        $data = [
            'username' => $_POST['username'],
            'pass' => md5($_POST['password']),
            'level' => $_POST['level'],
            'ref_id' => $_POST['ref_id'] ?? null,
            'id_institusi' => $_SESSION['id_institusi']
        ];
        
        $result = db_insert('user', $data);
        if ($result) {
            header("location:../../media.php?module=user&info=berhasil_tambah");
        } else {
            header("location:../../media.php?module=user&info=gagal_tambah");
        }
        break;
    
    case 'edit_user':
        $idu = $_POST['idu'];
        $data = [
            'username' => $_POST['username'],
            'level' => $_POST['level'],
            'ref_id' => $_POST['ref_id'] ?? null
        ];
        
        // Update password jika diisi
        if (!empty($_POST['password'])) {
            $data['pass'] = md5($_POST['password']);
        }
        
        $result = db_update('user', $data, ['idu' => $idu]);
        if ($result) {
            header("location:../../media.php?module=user&info=berhasil_edit");
        } else {
            header("location:../../media.php?module=user&info=gagal_edit");
        }
        break;
    
    case 'hapus_user':
        $idu = $_GET['idu'];
        $result = db_delete('user', ['idu' => $idu]);
        if ($result) {
            header("location:../../media.php?module=user&info=berhasil_hapus");
        } else {
            header("location:../../media.php?module=user&info=gagal_hapus");
        }
        break;
    
    // ==================== ABSENSI ====================
    case 'input_absensi':
    case 'absen_masuk':
        $data = [
            'id_peserta' => $_SESSION['ref_id'],
            'tanggal' => date('Y-m-d'),
            'jam_masuk' => date('H:i:s'),
            'status' => $_POST['status'] ?? 'H',
            'keterangan' => $_POST['keterangan'] ?? null
        ];
        
        $result = db_insert('absensi', $data);
        if ($result) {
            header("location:../../media.php?module=absen&info=berhasil_absen");
        } else {
            header("location:../../media.php?module=absen&info=gagal_absen");
        }
        break;
    
    case 'absen_keluar':
        $ida = $_POST['ida'];
        $data = [
            'jam_keluar' => date('H:i:s')
        ];
        
        $result = db_update('absensi', $data, ['ida' => $ida]);
        if ($result) {
            header("location:../../media.php?module=absen&info=berhasil_absen_keluar");
        } else {
            header("location:../../media.php?module=absen&info=gagal_absen_keluar");
        }
        break;
    
    // Default
    default:
        header("location:../../media.php?module=home&info=action_not_found");
        break;
}
?>
