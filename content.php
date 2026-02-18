<?php
// Validasi dan sanitasi input module
$module = isset($_GET['module']) ? $_GET['module'] : 'home';

// Routing module dengan switch statement
switch ($module) {
    // Home
    case 'home':
        include "module/home.php";
        break;
    
    // Module Peserta Magang (mapping dari siswa)
    case 'siswa':
    case 'peserta':
    case 'peserta_magang':
        include "module/siswa/siswa.php";
        break;
    case 'tampil':
        include "module/siswa/tampil.php";
        break;
    case 'input_siswa':
    case 'input_peserta':
        include "module/siswa/input_siswa.php";
        break;
    case 'siswa_det':
    case 'peserta_det':
        include "module/siswa/siswa_det.php";
        break;
    case 'detail_siswa':
    case 'detail_peserta':
        include "module/siswa/detail_siswa.php";
        break;
    
    // Module Absensi
    case 'absen':
    case 'absensi':
        include "module/absen/absen.php";
        break;
    case 'input_absen':
        include "module/absen/input_absen.php";
        break;
    
    // Module Laporan
    case 'rekap_s':
    case 'rekap_peserta':
        include "module/laporan/siswa/rekap.php";
        break;
    
    // Module User
    case 'user':
        include "module/user/user.php";
        break;
    case 'input_user':
        include "module/user/input_user.php";
        break;
    
    // Module Simpan
    case 'simpan':
        include "module/simpan.php";
        break;
    
    // Default - jika module tidak ditemukan
    default:
        include "module/home.php";
        break;
}
?>
