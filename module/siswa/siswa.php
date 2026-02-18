<style>
.btn-action-table {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 8px 15px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    border: none;
    transition: all 0.3s ease;
    margin: 0 3px;
}
.btn-action-table.edit {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    color: white;
}
.btn-action-table.edit:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(79, 172, 254, 0.4);
    color: white;
}
.btn-action-table.delete {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    color: white;
}
.btn-action-table.delete:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(245, 87, 108, 0.4);
    color: white;
}
.btn-add-main {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 12px 25px;
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    color: white;
    border-radius: 10px;
    font-weight: 600;
    font-size: 15px;
    text-decoration: none;
    border: none;
    transition: all 0.3s ease;
    box-shadow: 0 4px 10px rgba(17, 153, 142, 0.3);
}
.btn-add-main:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(17, 153, 142, 0.4);
    color: white;
    text-decoration: none;
}
</style>

<div style="margin-bottom: 1.5rem; display: flex; align-items: center; justify-content: space-between;">
    <div>
        <h2 style="margin: 0 0 0.5rem 0;"><i class="fa fa-users"></i> Data Peserta Magang</h2>
        <p style="color: var(--text-secondary); margin: 0;">Kelola data peserta magang yang terdaftar di sistem</p>
    </div>
    <?php if ($level == 'admin'): ?>
    <a href="?module=input_siswa&act=tambah" class="btn-add-main">
        <i class="fa fa-user-plus"></i> 
        <span>Tambah Peserta Baru</span>
    </a>
    <?php endif; ?>
</div>

<div class="card-modern fade-in">
    <div class="card-body-modern">
        <div style="overflow-x: auto;">
            <table class="table-modern" id="dataTables-example">
                <thead>
                    <tr>
                        <th style="width: 60px; text-align: center;">No</th>
                        <th style="width: 120px; text-align: center;">NIM/NIS</th>
                        <th>Nama Lengkap</th>
                        <th style="width: 100px; text-align: center;">JK</th>
                        <th>Asal Sekolah/Universitas</th>
                        <th style="width: 150px;">Divisi</th>
                        <th style="width: 100px; text-align: center;">Status</th>
                        <th style="width: 130px; text-align: center;">No Telp</th>
                        <?php if ($level == 'admin'): ?>
                        <th style="width: 200px; text-align: center;">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
<?php
$no = 1;

// Query semua peserta (divisi sekarang text field, bukan FK)
$peserta_list = db_select('peserta_magang');

if ($peserta_list && count($peserta_list) > 0) {
    foreach ($peserta_list as $peserta) {
        // Divisi sekarang text field langsung
        $nama_divisi = $peserta['divisi'] ?? '-';
        
        // Status badge
        $status_badge = 'badge-success';
        $status_text = 'AKTIF';
        if ($peserta['status'] == 'selesai') {
            $status_badge = 'badge-info';
            $status_text = 'SELESAI';
        } elseif ($peserta['status'] == 'berhenti') {
            $status_badge = 'badge-danger';
            $status_text = 'BERHENTI';
        }
        
        echo "<tr>";
        echo "<td style='text-align: center;'><strong>{$no}</strong></td>";
        echo "<td style='text-align: center;'><strong style='color: #667eea;'>{$peserta['nim_nis']}</strong></td>";
        echo "<td><strong style='color: #2c3e50;'>{$peserta['nama']}</strong></td>";
        echo "<td style='text-align: center;'>" . ($peserta['jk'] == 'L' ? '<span style="color: #4facfe;"><i class="fa fa-male"></i> Laki-laki</span>' : '<span style="color: #f5576c;"><i class="fa fa-female"></i> Perempuan</span>') . "</td>";
        echo "<td style='color: #555;'>{$peserta['asal_sekolah']}</td>";
        echo "<td style='color: #555;'><i class='fa fa-building' style='color: #11998e; margin-right: 5px;'></i>{$nama_divisi}</td>";
        echo "<td style='text-align: center;'><span class='badge-modern {$status_badge}'>{$status_text}</span></td>";
        echo "<td style='text-align: center;'><i class='fa fa-phone' style='color: #4facfe; margin-right: 5px;'></i>{$peserta['telp']}</td>";
        
        if ($level == 'admin') {
            echo "<td style='text-align: center;'>";
            echo "<a href='?module=input_siswa&act=edit&idm={$peserta['idm']}' class='btn-action-table edit' title='Edit data peserta'>";
            echo "<i class='fa fa-edit'></i> Edit</a>";
            echo "<a href='module/simpan.php?act=hapus_peserta&idm={$peserta['idm']}' class='btn-action-table delete' title='Hapus data peserta' ";
            echo "onclick='return confirm(\"⚠️ Apakah Anda yakin ingin menghapus peserta ini?\\n\\nNama: {$peserta['nama']}\\nNIM/NIS: {$peserta['nim_nis']}\\n\\nData yang dihapus tidak dapat dikembalikan!\")'>";
            echo "<i class='fa fa-trash'></i> Hapus</a>";
            echo "</td>";
        }
        
        echo "</tr>";
        $no++;
    }
} else {
    $colspan = ($level == 'admin') ? 9 : 8;
    echo "<tr><td colspan='{$colspan}' style='text-align: center; padding: 3rem; color: var(--text-secondary);'>";
    echo "<i class='fa fa-inbox' style='font-size: 3rem; display: block; margin-bottom: 1rem; opacity: 0.3;'></i>";
    echo "<strong style='font-size: 16px;'>Tidak ada data peserta magang</strong><br>";
    echo "<small style='color: #999;'>Klik tombol \"Tambah Peserta Baru\" untuk mendaftarkan peserta magang</small>";
    echo "</td></tr>";
}
?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#dataTables-example').DataTable({
        responsive: true,
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
        },
        "pageLength": 25
    });
});
</script>
