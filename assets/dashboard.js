/**
 * Sistem Absensi Magang - Dashboard JavaScript
 * SPA functionality and dashboard features
 */

// Current page state
let currentPage = userData.role === 'admin' ? 'dashboard-admin' : 'absensi';

// Initialize dashboard
document.addEventListener('DOMContentLoaded', function() {
    loadPage(currentPage);
    
    // Check certificate warning for users
    if (userData.role === 'user') {
        checkCertificateWarning();
    }
    
    // Navigation click handlers
    document.querySelectorAll('.nav-item').forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            const page = this.getAttribute('data-page');
            
            // Update active state
            document.querySelectorAll('.nav-item').forEach(nav => nav.classList.remove('active'));
            this.classList.add('active');
            
            // Load page
            loadPage(page);
            
            // Close sidebar on mobile
            if (window.innerWidth < 768) {
                toggleSidebar();
            }
        });
    });
});

// Load page content
async function loadPage(page) {
    currentPage = page;
    const contentArea = document.getElementById('contentArea');
    
    // Update page title
    const titles = {
        'absensi': { title: 'Absensi', subtitle: 'Kelola kehadiran Anda' },
        'rekap': { title: 'Rekap Absensi', subtitle: 'Lihat riwayat kehadiran Anda' },
        'sertifikat-user': { title: 'Sertifikat Saya', subtitle: 'Lihat dan unduh sertifikat' },
        'panduan': { title: 'Panduan Penggunaan', subtitle: 'Tutorial menggunakan sistem absensi' },
        'profile': { title: 'Profile', subtitle: 'Kelola informasi akun Anda' },
        'dashboard-admin': { title: 'Dashboard Admin', subtitle: 'Ringkasan sistem' },
        'kelola-user': { title: 'Kelola User', subtitle: 'Manajemen pengguna' },
        'kelola-absensi': { title: 'Data Absensi', subtitle: 'Lihat semua data absensi' },
        'kelola-sertifikat': { title: 'Kelola Sertifikat', subtitle: 'Upload dan kelola sertifikat' },
        'admin-settings': { title: 'Pengaturan Admin', subtitle: 'Kelola username dan password' }
    };
    
    const pageInfo = titles[page] || { title: 'Dashboard' };
    const pageTitleElement = document.getElementById('pageTitle');
    if (pageTitleElement) {
        pageTitleElement.textContent = pageInfo.title;
    }
    
    // Load content
    switch(page) {
        case 'absensi':
            loadAbsensiPage();
            break;
        case 'rekap':
            loadRekapPage();
            break;
        case 'sertifikat-user':
            loadSertifikatUserPage();
            break;
        case 'panduan':
            loadPanduanPage();
            break;
        case 'profile':
            loadProfilePage();
            break;
        case 'dashboard-admin':
            loadDashboardAdminPage();
            break;
        case 'kelola-user':
            loadKelolaUserPage();
            break;
        case 'kelola-absensi':
            loadKelolaAbsensiPage();
            break;
        case 'kelola-sertifikat':
            loadKelolaSertifikatPage();
            break;
        case 'admin-settings':
            loadAdminSettingsPage();
            break;
        default:
            contentArea.innerHTML = '<div class="empty-state"><i class="fas fa-exclamation-circle"></i><h3>Halaman tidak ditemukan</h3></div>';
    }
}

// ===== USER PAGES =====

// Check Certificate Warning
async function checkCertificateWarning() {
    try {
        // Check if user has last_login_at (for inactivity-based deletion)
        if (!userData.last_login_at) {
            return; // No last login data, skip warning
        }
        
        // Calculate deletion date based on last login (30 days of inactivity)
        const lastLogin = new Date(userData.last_login_at);
        const deleteDate = new Date(lastLogin);
        deleteDate.setDate(deleteDate.getDate() + 30); // 30 days after last login
        
        const today = new Date();
        const daysRemaining = Math.ceil((deleteDate - today) / (1000 * 60 * 60 * 24));
        
        // Only show warning if account will be deleted soon
        if (daysRemaining > 0 && daysRemaining <= 30) {
            // Check if user has certificate (to determine message urgency)
            const response = await fetch('api/certificate.php?action=get_user');
            const data = await response.json();
            const hasCertificate = data.success && data.data.length > 0;
            
            // Show warning banner
            const warningMessage = daysRemaining <= 7 
                ? `<strong>PERHATIAN!</strong> Akun Anda akan dihapus otomatis dalam <strong>${daysRemaining} hari</strong>! ${hasCertificate ? 'Segera download sertifikat Anda sekarang. <a href="#" onclick="loadPage(\'sertifikat-user\'); return false;" style="color: white; text-decoration: underline; font-weight: bold;">Lihat Sertifikat &raquo;</a>' : 'Login secara berkala untuk mempertahankan akun Anda.'}`
                : `<strong>INFO:</strong> Akun akan dihapus otomatis pada <strong>${deleteDate.toLocaleDateString('id-ID')}</strong> (${daysRemaining} hari lagi) karena tidak ada aktivitas login. ${hasCertificate ? 'Segera download sertifikat Anda! <a href="#" onclick="loadPage(\'sertifikat-user\'); return false;" style="color: white; text-decoration: underline;">Lihat Sertifikat &raquo;</a>' : 'Login secara berkala untuk mempertahankan akun.'}`;
            
            showBanner(
                warningMessage,
                daysRemaining <= 7 ? 'error' : 'warning',
                {
                    title: daysRemaining <= 7 ? '🚨 URGENT!' : '📋 Informasi Penting',
                    duration: 0, // Don't auto-close
                    persistent: true
                }
            );
        }
    } catch (error) {
        console.error('Failed to check certificate warning:', error);
    }
}

// Panduan Page
function loadPanduanPage() {
    const content = document.getElementById('contentArea');
    
    content.innerHTML = `
        <div class="box">
            <div class="box-header">
                <h2 class="box-title"><i class="fas fa-book-open"></i> Panduan Penggunaan Sistem</h2>
            </div>
            
            <div style="padding: 20px;">
                <div style="background: #fff3cd; border-left: 4px solid #ffc107; padding: 15px; margin-bottom: 30px; border-radius: 4px;">
                    <h3 style="margin-top: 0; color: #856404;"><i class="fas fa-exclamation-triangle"></i> Peringatan Penting!</h3>
                    <p style="margin-bottom: 0; color: #856404; line-height: 1.6;">
                        <strong>Sistem akan otomatis menghapus akun Anda pada H+30 setelah sertifikat dikirim oleh admin.</strong><br>
                        Pastikan Anda segera <strong>download sertifikat</strong> setelah menerimanya untuk menghindari kehilangan data.
                    </p>
                </div>
                
                <div class="panduan-section">
                    <h3><i class="fas fa-calendar-check" style="color: #1a3a52;"></i> 1. Melakukan Absensi</h3>
                    <ol style="line-height: 1.8;">
                        <li>Klik menu <strong>"Absensi"</strong> di sidebar</li>
                        <li>Pilih status kehadiran:
                            <ul>
                                <li><strong>Hadir</strong> - Jika Anda hadir/bekerja hari ini</li>
                                <li><strong>Izin</strong> - Jika Anda berhalangan hadir (wajib isi alasan)</li>
                            </ul>
                        </li>
                        <li>Jika memilih "Izin", isi alasan pada kolom keterangan</li>
                        <li>Klik tombol <strong>"Simpan Absensi"</strong></li>
                        <li><em>Catatan: Absensi hanya bisa dilakukan 1x per hari</em></li>
                    </ol>
                </div>
                
                <div class="panduan-section" style="margin-top: 30px;">
                    <h3><i class="fas fa-chart-bar" style="color: #1a3a52;"></i> 2. Melihat Rekap Absensi</h3>
                    <ol style="line-height: 1.8;">
                        <li>Klik menu <strong>"Rekap Absensi"</strong> di sidebar</li>
                        <li>Anda dapat melihat:
                            <ul>
                                <li>Total kehadiran, izin, dan persentase</li>
                                <li>Riwayat absensi per tanggal</li>
                                <li>Status dan keterangan setiap absensi</li>
                            </ul>
                        </li>
                        <li>Klik tombol <strong>"📄 Download PDF"</strong> untuk export rekap dalam format PDF</li>
                    </ol>
                </div>
                
                <div class="panduan-section" style="margin-top: 30px;">
                    <h3><i class="fas fa-certificate" style="color: #1a3a52;"></i> 3. Sertifikat Magang</h3>
                    <ol style="line-height: 1.8;">
                        <li>Klik menu <strong>"Sertifikat Saya"</strong> di sidebar</li>
                        <li>Jika admin sudah mengupload, sertifikat akan muncul di halaman ini</li>
                        <li>Klik <strong>"Lihat"</strong> untuk melihat preview sertifikat</li>
                        <li>Klik <strong>"Download"</strong> untuk menyimpan sertifikat ke komputer Anda</li>
                        <li><strong style="color: #dc3545;">⚠️ PENTING: Segera download setelah menerima! Akun akan dihapus H+30 setelah sertifikat dikirim.</strong></li>
                    </ol>
                </div>
                
                <div class="panduan-section" style="margin-top: 30px;">
                    <h3><i class="fas fa-user-circle" style="color: #1a3a52;"></i> 4. Mengatur Profile</h3>
                    <ol style="line-height: 1.8;">
                        <li>Klik menu <strong>"Profile"</strong> di sidebar</li>
                        <li>Untuk mengubah foto profil:
                            <ul>
                                <li>Klik tombol <strong>"Ganti Foto"</strong></li>
                                <li>Pilih file gambar (JPG, PNG, max 2MB)</li>
                                <li>Foto akan langsung ter-upload</li>
                            </ul>
                        </li>
                        <li>Untuk mengubah data profil:
                            <ul>
                                <li>Edit <strong>Nama Lengkap, Divisi, Tanggal Mulai/Selesai Magang</strong></li>
                                <li>Klik tombol <strong>"Simpan Perubahan"</strong></li>
                            </ul>
                        </li>
                        <li><em>Catatan: Username dan Email tidak dapat diubah</em></li>
                    </ol>
                </div>
                
                <div style="background: #d1ecf1; border-left: 4px solid #0c5460; padding: 15px; margin-top: 30px; border-radius: 4px;">
                    <h3 style="margin-top: 0; color: #0c5460;"><i class="fas fa-info-circle"></i> Tips & Catatan</h3>
                    <ul style="line-height: 1.8; color: #0c5460; margin-bottom: 0;">
                        <li>Pastikan melakukan absensi setiap hari kerja</li>
                        <li>Hubungi admin jika ada kendala atau pertanyaan</li>
                        <li>Simpan username dan password Anda dengan aman</li>
                        <li>Download sertifikat segera setelah tersedia</li>
                        <li>Data akun akan terhapus permanen setelah H+30 sertifikat dikirim</li>
                    </ul>
                </div>
                
                <div style="text-align: center; margin-top: 40px; padding: 20px; background: #f8f9fa; border-radius: 8px;">
                    <i class="fas fa-question-circle" style="font-size: 48px; color: #1a3a52; margin-bottom: 15px;"></i>
                    <h3 style="margin: 10px 0;">Butuh Bantuan?</h3>
                    <p style="color: #6c757d;">Hubungi administrator jika mengalami kesulitan menggunakan sistem</p>
                </div>
            </div>
        </div>
    `;
}

// Absensi Page
async function loadAbsensiPage() {
    const content = document.getElementById('contentArea');
    
    // Check if already submitted today
    const response = await fetch('api/attendance.php?action=get_today');
    const data = await response.json();
    
    if (data.hasAttendance) {
        content.innerHTML = `
            <div class="box">
                <div class="box-header">
                    <h2 class="box-title"><i class="fas fa-check-circle"></i> Absensi Hari Ini</h2>
                </div>
                <div class="empty-state">
                    <i class="fas fa-check-circle" style="color: var(--secondary-color);"></i>
                    <h3>Anda sudah melakukan absensi hari ini</h3>
                    <p>Status: <strong>${data.data.status === 'hadir' ? 'Hadir' : 'Izin'}</strong></p>
                    ${data.data.reason ? `<p>Alasan: ${data.data.reason}</p>` : ''}
                    <button class="btn btn-outline mt-2" onclick="loadPage('rekap')">
                        <i class="fas fa-chart-bar"></i> Lihat Rekap
                    </button>
                </div>
            </div>
        `;
        return;
    }
    
    content.innerHTML = `
        <div class="box">
            <div class="box-header">
                <h2 class="box-title"><i class="fas fa-calendar-check"></i> Form Absensi</h2>
            </div>
            
            <form id="absensiForm">
                <div class="role-selector">
                    <label>Pilih Status Kehadiran:</label>
                    <div class="role-buttons">
                        <button type="button" class="role-btn active" data-status="hadir">
                            <i class="fas fa-check-circle"></i>
                            <span>Hadir</span>
                        </button>
                        <button type="button" class="role-btn" data-status="izin">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>Izin</span>
                        </button>
                    </div>
                    <input type="hidden" name="status" id="attendanceStatus" value="hadir">
                </div>
                
                <div class="form-group hidden" id="reasonGroup">
                    <label for="reason">
                        <i class="fas fa-comment"></i> Alasan Izin
                    </label>
                    <textarea id="reason" name="reason" rows="3" placeholder="Jelaskan alasan izin Anda..."></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-save"></i> Simpan Absensi
                </button>
            </form>
        </div>
        
        <div class="box">
            <div class="box-header">
                <h2 class="box-title"><i class="fas fa-chart-line"></i> Statistik Absensi</h2>
            </div>
            <div class="cards-grid" id="statsCards">
                <div class="card">
                    <div class="card-icon primary">
                        <i class="fas fa-calendar"></i>
                    </div>
                    <p class="card-title">Total Absensi</p>
                    <h3 class="card-value">-</h3>
                </div>
                <div class="card">
                    <div class="card-icon success">
                        <i class="fas fa-check"></i>
                    </div>
                    <p class="card-title">Hadir</p>
                    <h3 class="card-value">-</h3>
                </div>
                <div class="card">
                    <div class="card-icon warning">
                        <i class="fas fa-exclamation"></i>
                    </div>
                    <p class="card-title">Izin</p>
                    <h3 class="card-value">-</h3>
                </div>
            </div>
        </div>
    `;
    
    // Load stats
    loadAttendanceStats();
    
    // Status button handlers
    document.querySelectorAll('[data-status]').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('[data-status]').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            const status = this.getAttribute('data-status');
            document.getElementById('attendanceStatus').value = status;
            
            // Show/hide reason field
            const reasonGroup = document.getElementById('reasonGroup');
            const reasonTextarea = document.getElementById('reason');
            if (status === 'izin') {
                reasonGroup.classList.remove('hidden');
                reasonTextarea.setAttribute('required', 'required');
            } else {
                reasonGroup.classList.add('hidden');
                reasonTextarea.removeAttribute('required');
                reasonTextarea.value = ''; // Clear value when hidden
            }
        });
    });
    
    // Form submission
    document.getElementById('absensiForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        formData.append('action', 'submit');
        
        const loading = showLoading('Mengirim absensi...', 'Menyimpan data kehadiran Anda');
        
        try {
            const response = await fetch('api/attendance.php', {
                method: 'POST',
                body: formData
            });
            
            const data = await response.json();
            
            loading.close();
            
            if (data.success) {
                // Show banner success
                showBanner(
                    data.message || 'Absensi Anda telah berhasil disimpan!',
                    'success',
                    {
                        title: '✅ Absensi Berhasil Disimpan',
                        duration: 3000
                    }
                );
                
                // Reset form to default state
                document.getElementById('absensiForm').reset();
                document.querySelectorAll('[data-status]').forEach(b => b.classList.remove('active'));
                document.querySelector('[data-status="hadir"]').classList.add('active');
                document.getElementById('attendanceStatus').value = 'hadir';
                document.getElementById('reasonGroup').classList.add('hidden');
                document.getElementById('reason').removeAttribute('required');
                
                setTimeout(() => loadPage('absensi'), 1500);
            } else {
                showBanner(
                    data.message || 'Gagal menyimpan absensi. Silakan coba lagi.',
                    'error',
                    {
                        title: '❌ Gagal Menyimpan',
                        duration: 4000
                    }
                );
            }
        } catch (error) {
            loading.close();
            showBanner(
                'Terjadi kesalahan koneksi. Pastikan Anda terhubung ke internet.',
                'error',
                {
                    title: '⚠️ Kesalahan Sistem',
                    duration: 4000
                }
            );
        }
    });
}

// Load attendance stats
async function loadAttendanceStats() {
    try {
        const response = await fetch('api/attendance.php?action=get_stats');
        const data = await response.json();
        
        if (data.success) {
            const cards = document.querySelectorAll('#statsCards .card-value');
            cards[0].textContent = data.data.total;
            cards[1].textContent = data.data.hadir;
            cards[2].textContent = data.data.izin;
        }
    } catch (error) {
        console.error('Error loading stats:', error);
    }
}

// Rekap Absensi Page
async function loadRekapPage() {
    const content = document.getElementById('contentArea');
    
    content.innerHTML = `
        <div class="box">
            <div class="box-header">
                <h2 class="box-title"><i class="fas fa-chart-bar"></i> Rekap Absensi</h2>
                <button class="btn btn-primary" onclick="downloadReport()">
                    <i class="fas fa-download"></i> Download PDF
                </button>
            </div>
            
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody id="rekapTable">
                        <tr>
                            <td colspan="5" class="text-center">Memuat data...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    `;
    
    // Load attendance data
    try {
        const response = await fetch('api/attendance.php?action=get');
        const data = await response.json();
        
        const tbody = document.getElementById('rekapTable');
        
        if (data.success && data.data.length > 0) {
            tbody.innerHTML = data.data.map((item, index) => `
                <tr>
                    <td>${index + 1}</td>
                    <td>${formatDateIndo(item.date)}</td>
                    <td>${formatTime(item.time)}</td>
                    <td><span class="status-${item.status}">${item.status === 'hadir' ? 'Hadir' : 'Izin'}</span></td>
                    <td>${item.reason || '-'}</td>
                </tr>
            `).join('');
        } else {
            tbody.innerHTML = '<tr><td colspan="5" class="text-center">Belum ada data absensi</td></tr>';
        }
    } catch (error) {
        document.getElementById('rekapTable').innerHTML = '<tr><td colspan="5" class="text-center">Gagal memuat data</td></tr>';
    }
}

// Download report
function downloadReport() {
    window.open('api/report.php?format=download', '_blank');
}

// Sertifikat User Page
async function loadSertifikatUserPage() {
    const content = document.getElementById('contentArea');
    
    content.innerHTML = `
        <div class="box">
            <div class="box-header">
                <h2 class="box-title"><i class="fas fa-certificate"></i> Sertifikat Saya</h2>
            </div>
            <div id="certificateList">
                <p class="text-center">Memuat data...</p>
            </div>
        </div>
    `;
    
    // Load certificates
    try {
        const response = await fetch('api/certificate.php?action=get_user');
        const data = await response.json();
        
        const container = document.getElementById('certificateList');
        
        if (data.success && data.data.length > 0) {
            // Calculate deletion date based on last login (not certificate upload)
            const lastLogin = new Date(userData.last_login_at || new Date());
            const deleteDate = new Date(lastLogin);
            deleteDate.setDate(deleteDate.getDate() + 30);
            const daysRemaining = Math.ceil((deleteDate - new Date()) / (1000 * 60 * 60 * 24));
            
            // Warning banner HTML
            const warningBanner = daysRemaining > 0 ? `
                <div style="background: ${daysRemaining <= 7 ? '#dc3545' : '#ffc107'}; color: white; padding: 20px; margin-bottom: 20px; border-radius: 8px; border-left: 5px solid ${daysRemaining <= 7 ? '#a71d2a' : '#d39e00'};">
                    <h3 style="margin: 0 0 10px 0; font-size: 18px;">
                        <i class="fas fa-exclamation-triangle"></i> 
                        ${daysRemaining <= 7 ? 'PERHATIAN URGENT!' : 'Informasi Penting'}
                    </h3>
                    <p style="margin: 0; line-height: 1.6;">
                        ${daysRemaining <= 7 
                            ? `<strong>Akun Anda akan dihapus otomatis dalam ${daysRemaining} hari!</strong> Segera download sertifikat Anda sekarang juga untuk menghindari kehilangan data.`
                            : `Akun akan dihapus otomatis pada <strong>${deleteDate.toLocaleDateString('id-ID')}</strong> (${daysRemaining} hari lagi). Pastikan Anda sudah mendownload sertifikat ini.`
                        }
                    </p>
                </div>
            ` : '';
            
            container.innerHTML = warningBanner + data.data.map(cert => `
                <div class="certificate-card">
                    <div class="certificate-icon">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <div class="certificate-info">
                        <h3>Sertifikat Magang</h3>
                        <p>Diupload oleh: ${cert.uploaded_by_name}</p>
                        <p>Tanggal: ${formatDateIndo(cert.uploaded_at)}</p>
                    </div>
                    <div class="table-actions">
                        <button class="btn btn-primary btn-sm" onclick="window.open('${cert.certificate_url}', '_blank')">
                            <i class="fas fa-eye"></i> Lihat
                        </button>
                        <button class="btn btn-secondary btn-sm" onclick="window.location.href='api/certificate.php?action=download&id=${cert.id}'">
                            <i class="fas fa-download"></i> Download
                        </button>
                    </div>
                </div>
            `).join('');
        } else {
            container.innerHTML = `
                <div class="empty-state">
                    <i class="fas fa-certificate"></i>
                    <h3>Belum ada sertifikat</h3>
                    <p>Sertifikat akan muncul di sini setelah admin mengunggahnya</p>
                </div>
            `;
        }
    } catch (error) {
        document.getElementById('certificateList').innerHTML = '<p class="text-center">Gagal memuat data</p>';
    }
}

// Profile Page
async function loadProfilePage() {
    const content = document.getElementById('contentArea');
    
    content.innerHTML = `
        <div class="box">
            <div class="box-header">
                <h2 class="box-title"><i class="fas fa-user-circle"></i> Informasi Profile</h2>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 30px;">
                <div>
                    <div class="image-preview">
                        <img src="${userData.profile_photo ? SUPABASE_URL + '/storage/v1/object/public/' + BUCKET_PROFILE + '/' + userData.profile_photo : 'assets/default-avatar.svg'}" id="profilePreview" alt="Profile" onerror="this.src='assets/default-avatar.svg'">
                    </div>
                    <form id="photoForm" class="mt-2">
                        <input type="file" name="photo" id="photoInput" accept="image/*" style="display: none;">
                        <button type="button" class="btn btn-outline btn-block" onclick="document.getElementById('photoInput').click()">
                            <i class="fas fa-upload"></i> Ganti Foto
                        </button>
                    </form>
                </div>
                
                <div>
                    <form id="profileForm">
                        <div class="form-group">
                            <label><i class="fas fa-user"></i> Username</label>
                            <input type="text" value="${userData.username}" disabled>
                            <small style="color: #7f8c8d;">Username tidak dapat diubah</small>
                        </div>
                        
                        <div class="form-group">
                            <label><i class="fas fa-envelope"></i> Email</label>
                            <input type="email" value="${userData.email}" disabled>
                            <small style="color: #7f8c8d;">Email tidak dapat diubah</small>
                        </div>
                        
                        <div class="form-group">
                            <label><i class="fas fa-id-card"></i> Nama Lengkap</label>
                            <input type="text" name="full_name" value="${userData.full_name}" required>
                        </div>
                        
                        ${userData.role === 'user' ? `
                        <div class="form-group">
                            <label><i class="fas fa-building"></i> Divisi</label>
                            <input type="text" name="division" value="${userData.division || ''}" required>
                        </div>
                        
                        <div class="form-group">
                            <label><i class="fas fa-calendar-alt"></i> Tanggal Mulai Magang</label>
                            <input type="date" name="internship_start_date" value="${userData.internship_start_date || ''}" required>
                        </div>
                        
                        <div class="form-group">
                            <label><i class="fas fa-calendar-check"></i> Tanggal Selesai Magang</label>
                            <input type="date" name="internship_end_date" value="${userData.internship_end_date || ''}" required>
                        </div>
                        ` : ''}
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    `;
    
    // Photo upload handler
    document.getElementById('photoInput').addEventListener('change', async function() {
        const file = this.files[0];
        if (!file) return;
        
        // Preview
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('profilePreview').src = e.target.result;
        };
        reader.readAsDataURL(file);
        
        // Upload
        const formData = new FormData();
        formData.append('photo', file);
        formData.append('action', 'upload_photo');
        
        const loading = showLoading('Mengupload foto...', 'Menyimpan foto profil Anda');
        
        try {
            const response = await fetch('api/profile.php', {
                method: 'POST',
                body: formData
            });
            
            const data = await response.json();
            
            loading.close();
            
            if (data.success) {
                showBanner('Foto profil berhasil diperbarui!', 'success', {
                    title: '📸 Upload Berhasil',
                    duration: 3000
                });
                // Update sidebar avatar
                document.getElementById('sidebarAvatar').src = data.photo_url;
            } else {
                showBanner(data.message, 'error', { title: '❌ Upload Gagal!', duration: 4000 });
            }
        } catch (error) {
            loading.close();
            showBanner('Gagal mengupload foto', 'error', { title: '❌ Error!', duration: 4000 });
        }
    });
    
    // Profile form submission
    document.getElementById('profileForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        formData.append('action', 'update');
        
        try {
            const response = await fetch('api/profile.php', {
                method: 'POST',
                body: formData
            });
            
            const data = await response.json();
            
            if (data.success) {
                showBanner(
                    'Profil Anda telah berhasil diperbarui dengan data terbaru.',
                    'success',
                    {
                        title: '✨ Profil Diperbarui!',
                        duration: 3000
                    }
                );
                
                // Update userData
                userData.full_name = formData.get('full_name');
                if (userData.role === 'user') {
                    userData.division = formData.get('division');
                    userData.internship_start_date = formData.get('internship_start_date');
                    userData.internship_end_date = formData.get('internship_end_date');
                }
            } else {
                showBanner(
                    data.message || 'Gagal menyimpan perubahan profil. Silakan coba lagi.',
                    'error',
                    {
                        title: '❌ Gagal Menyimpan',
                        duration: 4000
                    }
                );
            }
        } catch (error) {
            showBanner(
                'Terjadi kesalahan saat menyimpan. Periksa koneksi internet Anda.',
                'error',
                {
                    title: '⚠️ Kesalahan Sistem',
                    duration: 4000
                }
            );
        }
    });
}

// ===== ADMIN PAGES =====

// Admin Settings Page
async function loadAdminSettingsPage() {
    const content = document.getElementById('contentArea');
    
    content.innerHTML = `
        <div style="max-width: 800px; margin: 0 auto;">
            <div class="box">
                <div class="box-header">
                    <h2 class="box-title"><i class="fas fa-user-cog"></i> Ubah Username</h2>
                </div>
                
                <form id="usernameForm" style="padding: 0 20px 20px;">
                    <div class="form-group">
                        <label><i class="fas fa-lock"></i> Password Saat Ini</label>
                        <input type="password" name="current_password" required placeholder="Masukkan password saat ini">
                        <small style="color: #7f8c8d;">Diperlukan untuk verifikasi</small>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Username Baru</label>
                        <input type="text" name="new_username" value="${userData.username}" required minlength="3" maxlength="50" placeholder="Username baru">
                        <small style="color: #7f8c8d;">Minimal 3 karakter, hanya huruf, angka, dan underscore</small>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Ubah Username
                    </button>
                </form>
            </div>
            
            <div class="box mt-3">
                <div class="box-header">
                    <h2 class="box-title"><i class="fas fa-key"></i> Ubah Password</h2>
                </div>
                
                <form id="passwordForm" style="padding: 0 20px 20px;">
                    <div class="form-group">
                        <label><i class="fas fa-lock"></i> Password Saat Ini</label>
                        <input type="password" name="current_password" required placeholder="Masukkan password saat ini">
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-key"></i> Password Baru</label>
                        <input type="password" name="new_password" id="newPassword" required minlength="8" placeholder="Minimal 8 karakter">
                        <small style="color: #7f8c8d;">Minimal 8 karakter, disarankan kombinasi huruf, angka, dan simbol</small>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-check-circle"></i> Konfirmasi Password Baru</label>
                        <input type="password" name="confirm_password" id="confirmPassword" required minlength="8" placeholder="Ketik ulang password baru">
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Ubah Password
                    </button>
                </form>
            </div>
        </div>
    `;
    
    // Username form submission
    document.getElementById('usernameForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        formData.append('action', 'change_username');
        
        const loading = showLoading('Mengubah username...', 'Memperbarui username Anda');
        
        try {
            const response = await fetch('api/admin-settings.php', {
                method: 'POST',
                body: formData
            });
            
            const data = await response.json();
            
            loading.close();
            
            if (data.success) {
                showBanner(
                    'Username Anda telah berhasil diperbarui. Silakan login kembali dengan username baru.',
                    'success',
                    {
                        title: '✅ Username Diperbarui!',
                        duration: 5000
                    }
                );
                // Redirect to login after 2 seconds
                setTimeout(() => {
                    window.location.href = 'index.php';
                }, 2000);
            } else {
                showBanner(data.message || 'Gagal mengubah username', 'error', { title: '❌ Gagal!', duration: 4000 });
            }
        } catch (error) {
            loading.close();
            showBanner('Terjadi kesalahan saat mengubah username', 'error', { title: '❌ Error!', duration: 4000 });
        }
    });
    
    // Password form submission
    document.getElementById('passwordForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const newPassword = document.getElementById('newPassword').value;
        const confirmPassword = document.getElementById('confirmPassword').value;
        
        // Validate password match
        if (newPassword !== confirmPassword) {
            showBanner('Password baru dan konfirmasi password tidak cocok', 'error', { title: '❌ Validasi Gagal!', duration: 4000 });
            return;
        }
        
        const formData = new FormData(this);
        formData.append('action', 'change_password');
        
        const loading = showLoading('Mengubah password...', 'Memperbarui password Anda');
        
        try {
            const response = await fetch('api/admin-settings.php', {
                method: 'POST',
                body: formData
            });
            
            const data = await response.json();
            
            loading.close();
            
            if (data.success) {
                showBanner(
                    'Password Anda telah berhasil diperbarui. Silakan login kembali dengan password baru.',
                    'success',
                    {
                        title: '✅ Password Diperbarui!',
                        duration: 5000
                    }
                );
                // Redirect to login after 2 seconds
                setTimeout(() => {
                    window.location.href = 'index.php';
                }, 2000);
            } else {
                showBanner(data.message || 'Gagal mengubah password', 'error', { title: '❌ Gagal!', duration: 4000 });
            }
        } catch (error) {
            loading.close();
            showBanner('Terjadi kesalahan saat mengubah password', 'error', { title: '❌ Error!', duration: 4000 });
        }
    });
}

// Dashboard Admin Page
async function loadDashboardAdminPage() {
    const content = document.getElementById('contentArea');
    
    content.innerHTML = `
        <div class="cards-grid" id="adminStats">
            <div class="card">
                <div class="card-icon primary">
                    <i class="fas fa-users"></i>
                </div>
                <p class="card-title">Total User</p>
                <h3 class="card-value">-</h3>
            </div>
            <div class="card">
                <div class="card-icon success">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <p class="card-title">Absensi Hari Ini</p>
                <h3 class="card-value">-</h3>
            </div>
            <div class="card">
                <div class="card-icon warning">
                    <i class="fas fa-certificate"></i>
                </div>
                <p class="card-title">Total Sertifikat</p>
                <h3 class="card-value">-</h3>
            </div>
            <div class="card">
                <div class="card-icon danger">
                    <i class="fas fa-chart-line"></i>
                </div>
                <p class="card-title">Absensi Bulan Ini</p>
                <h3 class="card-value">-</h3>
            </div>
        </div>
        
        <div class="box">
            <div class="box-header">
                <h2 class="box-title"><i class="fas fa-history"></i> Aktivitas Terbaru</h2>
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody id="recentActivities">
                        <tr>
                            <td colspan="5" class="text-center">Memuat data...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    `;
    
    // Load stats
    try {
        const response = await fetch('api/users.php?action=get_stats');
        const data = await response.json();
        
        if (data.success) {
            const cards = document.querySelectorAll('#adminStats .card-value');
            cards[0].textContent = data.data.total_users;
            cards[1].textContent = data.data.today_attendance;
            cards[2].textContent = data.data.total_certificates;
            cards[3].textContent = data.data.month_attendance;
            
            // Recent activities
            const tbody = document.getElementById('recentActivities');
            if (data.data.recent_activities.length > 0) {
                tbody.innerHTML = data.data.recent_activities.map(item => `
                    <tr>
                        <td>${item.full_name}</td>
                        <td>${formatDateIndo(item.date)}</td>
                        <td>${formatTime(item.time)}</td>
                        <td><span class="status-${item.status}">${item.status === 'hadir' ? 'Hadir' : 'Izin'}</span></td>
                        <td>${item.reason || '-'}</td>
                    </tr>
                `).join('');
            } else {
                tbody.innerHTML = '<tr><td colspan="5" class="text-center">Belum ada aktivitas</td></tr>';
            }
        }
    } catch (error) {
        console.error('Error loading admin stats:', error);
    }
}

// Kelola User Page
async function loadKelolaUserPage() {
    const content = document.getElementById('contentArea');
    
    content.innerHTML = `
        <div class="box">
            <div class="box-header">
                <h2 class="box-title"><i class="fas fa-users"></i> Daftar User</h2>
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Username</th>
                            <th>Nama Lengkap</th>
                            <th>Email</th>
                            <th>Divisi</th>
                            <th>Total Absensi</th>
                            <th>Sertifikat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="userTable">
                        <tr>
                            <td colspan="7" class="text-center">Memuat data...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    `;
    
    // Load users
    try {
        const response = await fetch('api/users.php?action=get_all');
        const data = await response.json();
        
        const tbody = document.getElementById('userTable');
        
        if (data.success && data.data.length > 0) {
            tbody.innerHTML = data.data.map(user => `
                <tr>
                    <td>${user.username}</td>
                    <td>${user.full_name}</td>
                    <td>${user.email}</td>
                    <td>${user.division || '-'}</td>
                    <td>${user.total_attendance}</td>
                    <td>${user.total_certificates}</td>
                    <td>
                        <button class="btn btn-danger btn-sm" onclick="deleteUser(${user.id}, '${user.username}')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `).join('');
        } else {
            tbody.innerHTML = '<tr><td colspan="7" class="text-center">Belum ada user</td></tr>';
        }
    } catch (error) {
        document.getElementById('userTable').innerHTML = '<tr><td colspan="7" class="text-center">Gagal memuat data</td></tr>';
    }
}

// Delete user
async function deleteUser(userId, username) {
    const confirmed = await showConfirmModal({
        title: 'Hapus User',
        message: `Apakah Anda yakin ingin menghapus user "${username}"? Tindakan ini tidak dapat dibatalkan.`,
        icon: 'fa-trash-alt',
        confirmText: 'Hapus',
        cancelText: 'Batal',
        confirmClass: 'btn-danger'
    });
    
    if (!confirmed) return;
    
    const formData = new FormData();
    formData.append('action', 'delete');
    formData.append('id', userId);
    
    try {
        const response = await fetch('api/users.php', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            showBanner(
                'User telah berhasil dihapus dari sistem.',
                'success',
                {
                    title: '🗑️ User Berhasil Dihapus',
                    duration: 3000
                }
            );
            loadKelolaUserPage();
        } else {
            showBanner(data.message, 'error', { title: '❌ Gagal!', duration: 4000 });
        }
    } catch (error) {
        showBanner('Gagal menghapus user', 'error', { title: '❌ Error!', duration: 4000 });
    }
}

// Kelola Absensi Page
async function loadKelolaAbsensiPage() {
    const content = document.getElementById('contentArea');
    
    content.innerHTML = `
        <div class="box">
            <div class="box-header">
                <h2 class="box-title"><i class="fas fa-clipboard-list"></i> Data Absensi</h2>
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Divisi</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody id="absensiTable">
                        <tr>
                            <td colspan="6" class="text-center">Memuat data...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    `;
    
    // Load attendance data
    try {
        const response = await fetch('api/attendance.php?action=get_all');
        const data = await response.json();
        
        const tbody = document.getElementById('absensiTable');
        
        if (data.success && data.data.length > 0) {
            tbody.innerHTML = data.data.map(item => `
                <tr>
                    <td>${item.full_name}</td>
                    <td>${item.division || '-'}</td>
                    <td>${formatDateIndo(item.date)}</td>
                    <td>${formatTime(item.time)}</td>
                    <td><span class="status-${item.status}">${item.status === 'hadir' ? 'Hadir' : 'Izin'}</span></td>
                    <td>${item.reason || '-'}</td>
                </tr>
            `).join('');
        } else {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center">Belum ada data</td></tr>';
        }
    } catch (error) {
        document.getElementById('absensiTable').innerHTML = '<tr><td colspan="6" class="text-center">Gagal memuat data</td></tr>';
    }
}

// Kelola Sertifikat Page
async function loadKelolaSertifikatPage() {
    const content = document.getElementById('contentArea');
    
    content.innerHTML = `
        <div class="box">
            <div class="box-header">
                <h2 class="box-title"><i class="fas fa-upload"></i> Upload Sertifikat</h2>
            </div>
            
            <form id="uploadCertForm">
                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Pilih User</label>
                        <select name="user_id" required id="userSelect">
                            <option value="">Memuat...</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-file"></i> File Sertifikat (PDF/JPG/PNG)</label>
                        <input type="file" name="certificate" accept=".pdf,.jpg,.jpeg,.png" required>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-upload"></i> Upload Sertifikat
                </button>
            </form>
        </div>
        
        <div class="box">
            <div class="box-header">
                <h2 class="box-title"><i class="fas fa-certificate"></i> Daftar Sertifikat</h2>
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>File</th>
                            <th>Diupload Oleh</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="certTable">
                        <tr>
                            <td colspan="5" class="text-center">Memuat data...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    `;
    
    // Load users for select
    try {
        const response = await fetch('api/users.php?action=get_all');
        const data = await response.json();
        
        if (data.success) {
            const select = document.getElementById('userSelect');
            select.innerHTML = '<option value="">-- Pilih User --</option>' +
                data.data.map(user => `<option value="${user.id}">${user.full_name} (${user.username})</option>`).join('');
        }
    } catch (error) {
        console.error('Error loading users:', error);
    }
    
    // Load certificates
    loadCertificatesTable();
    
    // Form submission
    document.getElementById('uploadCertForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        formData.append('action', 'upload');
        
        const loading = showLoading('Mengupload sertifikat...', 'Menyimpan file PDF ke server');
        
        try {
            const response = await fetch('api/certificate.php', {
                method: 'POST',
                body: formData
            });
            
            const data = await response.json();
            
            loading.close();
            
            if (data.success) {
                showBanner(
                    'Sertifikat berhasil diupload dan tersimpan di sistem.',
                    'success',
                    {
                        title: '📄 Upload Berhasil!',
                        duration: 3000
                    }
                );
                this.reset();
                loadCertificatesTable();
            } else {
                showBanner(data.message, 'error', { title: '❌ Upload Gagal!', duration: 4000 });
            }
        } catch (error) {
            loading.close();
            showBanner('Gagal mengupload sertifikat', 'error', { title: '❌ Error!', duration: 4000 });
        }
    });
}

// Load certificates table
async function loadCertificatesTable() {
    try {
        const response = await fetch('api/certificate.php?action=get_all');
        const data = await response.json();
        
        const tbody = document.getElementById('certTable');
        
        if (data.success && data.data.length > 0) {
            tbody.innerHTML = data.data.map(cert => `
                <tr>
                    <td>${cert.full_name}</td>
                    <td>${cert.certificate_file}</td>
                    <td>${cert.uploaded_by_name}</td>
                    <td>${formatDateIndo(cert.uploaded_at)}</td>
                    <td>
                        <div class="table-actions">
                            <button class="btn btn-primary btn-sm" onclick="window.open('${cert.certificate_url}', '_blank')">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-danger btn-sm" onclick="deleteCertificate(${cert.id})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `).join('');
        } else {
            tbody.innerHTML = '<tr><td colspan="5" class="text-center">Belum ada sertifikat</td></tr>';
        }
    } catch (error) {
        document.getElementById('certTable').innerHTML = '<tr><td colspan="5" class="text-center">Gagal memuat data</td></tr>';
    }
}

// Delete certificate
async function deleteCertificate(certId) {
    const confirmed = await showConfirmModal({
        title: 'Hapus Sertifikat',
        message: 'Apakah Anda yakin ingin menghapus sertifikat ini? Tindakan ini tidak dapat dibatalkan.',
        icon: 'fa-trash-alt',
        confirmText: 'Hapus',
        cancelText: 'Batal',
        confirmClass: 'btn-danger'
    });
    
    if (!confirmed) return;
    
    const formData = new FormData();
    formData.append('action', 'delete');
    formData.append('id', certId);
    
    try {
        const response = await fetch('api/certificate.php', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            showBanner(
                'Sertifikat telah berhasil dihapus dari sistem.',
                'success',
                {
                    title: '🗑️ Sertifikat Dihapus',
                    duration: 3000
                }
            );
            loadCertificatesTable();
        } else {
            showBanner(data.message, 'error', { title: '❌ Gagal!', duration: 4000 });
        }
    } catch (error) {
        showBanner('Gagal menghapus sertifikat', 'error', { title: '❌ Error!', duration: 4000 });
    }
}
