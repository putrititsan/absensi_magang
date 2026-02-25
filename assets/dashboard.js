/**
 * Sistem Presensi Magang - Dashboard JavaScript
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
    
    // Update active state in sidebar navigation
    document.querySelectorAll('.nav-item').forEach(nav => {
        nav.classList.remove('active');
        if (nav.getAttribute('data-page') === page) {
            nav.classList.add('active');
        }
    });
    
    // Update page title
    const titles = {
        'absensi': { title: 'Presensi', subtitle: 'Kelola kehadiran Anda' },
        'rekap': { title: 'Rekap Presensi', subtitle: 'Lihat riwayat kehadiran Anda' },
        'sertifikat-user': { title: 'Sertifikat Saya', subtitle: 'Lihat dan unduh sertifikat' },
        'panduan': { title: 'Panduan Penggunaan', subtitle: 'Tutorial menggunakan sistem presensi' },
        'profile': { title: 'Profile', subtitle: 'Kelola informasi akun Anda' },
        'dashboard-admin': { title: 'Dashboard Admin', subtitle: 'Ringkasan sistem' },
        'kelola-user': { title: 'Kelola User', subtitle: 'Manajemen pengguna' },
        'kelola-absensi': { title: 'Data Presensi', subtitle: 'Lihat semua data presensi' },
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
            
            showNotificationModal(
                warningMessage,
                daysRemaining <= 7 ? 'error' : 'warning',
                {
                    title: daysRemaining <= 7 ? '🚨 URGENT!' : '📋 Informasi Penting'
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
                <h2 class="box-title"><i class="fas fa-book-open"></i> Panduan Presensi Magang</h2>
            </div>
            
            <div style="padding: 20px; text-align: center;">
                <div style="margin-bottom: 30px;">
                    <h2 style="font-size: 1.5rem; font-weight: 700; color: var(--gray-900); margin: 0;">
                        Panduan Sistem Presensi Magang Disperindag Jateng
                    </h2>
                </div>
                
                <div style="margin: 30px auto; max-width: 1000px;">
                    <img src="assets/PANDUAN PRESENSI MAGANG REV.png" 
                         alt="Panduan Presensi Magang" 
                         style="width: 100%; height: auto; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); border: 1px solid #e5e7eb;"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                    <div id="panduanImageError" style="display: none; padding: 40px; background: #f8f9fa; border-radius: 8px; border: 2px dashed #d1d5db;">
                        <i class="fas fa-image" style="font-size: 48px; color: #9ca3af; margin-bottom: 15px;"></i>
                        <h3 style="color: #6b7280; margin: 10px 0;">File gambar panduan belum tersedia</h3>
                        <p style="color: #9ca3af; margin: 10px 0;">Silakan letakkan file <strong>PANDUAN PRESENSI MAGANG REV.png</strong> di folder <code>assets/</code></p>
                    </div>
                </div>
            </div>
        </div>
    `;
}

// Presensi Page
async function loadAbsensiPage() {
    const content = document.getElementById('contentArea');
    
    // Check if already submitted today
    const response = await fetch('api/attendance.php?action=get_today');
    const data = await response.json();
    
    if (data.hasAttendance) {
        content.innerHTML = `
            <div class="box">
                <div class="box-header">
                    <h2 class="box-title"><i class="fas fa-check-circle"></i> Presensi Hari Ini</h2>
                </div>
                <div class="empty-state">
                    <i class="fas fa-check-circle" style="color: var(--secondary-color);"></i>
                    <h3>Anda sudah melakukan presensi hari ini</h3>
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
                <h2 class="box-title"><i class="fas fa-calendar-check"></i> Form Presensi</h2>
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
                        <i class="fas fa-comment"></i> Alasan Izin <span class="required">*</span>
                    </label>
                    <textarea id="reason" name="reason" rows="3" placeholder="Jelaskan alasan izin Anda..."></textarea>
                </div>
                
                <div class="form-group hidden" id="proofGroup">
                    <label for="proofFile">
                        <i class="fas fa-file-upload"></i> Bukti Pendukung <span class="required">*</span>
                    </label>
                    <div class="file-upload-wrapper">
                        <input type="file" id="proofFile" name="proof_file" accept="image/*,.pdf,.doc,.docx" style="display: none;">
                        <button type="button" class="btn btn-secondary" onclick="document.getElementById('proofFile').click()">
                            <i class="fas fa-paperclip"></i> Pilih File
                        </button>
                        <span id="fileName" class="file-name-display">Belum ada file dipilih</span>
                    </div>
                    <small class="form-hint">
                        <i class="fas fa-info-circle"></i> Format yang didukung: Foto (JPG, PNG), PDF, atau Dokumen (DOC, DOCX). Maksimal 5MB.
                    </small>
                </div>
                
                <div style="display: flex; justify-content: center; margin-top: var(--space-md);">
                    <button type="submit" class="btn btn-primary" style="padding: 0.75rem 2rem; font-size: 0.95rem;">
                        <i class="fas fa-save"></i> Simpan Presensi
                    </button>
                </div>
            </form>
        </div>
        
        <div class="box">
            <div class="box-header">
                <h2 class="box-title"><i class="fas fa-chart-line"></i> Statistik Presensi</h2>
            </div>
            <div class="cards-grid" id="statsCards">
                <div class="card">
                    <div class="card-icon primary">
                        <i class="fas fa-calendar"></i>
                    </div>
                    <p class="card-title">Total Presensi</p>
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
            
            // Show/hide reason and proof fields
            const reasonGroup = document.getElementById('reasonGroup');
            const proofGroup = document.getElementById('proofGroup');
            const reasonTextarea = document.getElementById('reason');
            const proofFile = document.getElementById('proofFile');
            
            if (status === 'izin') {
                reasonGroup.classList.remove('hidden');
                proofGroup.classList.remove('hidden');
                reasonTextarea.setAttribute('required', 'required');
                proofFile.setAttribute('required', 'required');
            } else {
                reasonGroup.classList.add('hidden');
                proofGroup.classList.add('hidden');
                reasonTextarea.removeAttribute('required');
                proofFile.removeAttribute('required');
                reasonTextarea.value = '';
                proofFile.value = '';
                document.getElementById('fileName').textContent = 'Belum ada file dipilih';
            }
        });
    });
    
    // File upload handler
    document.getElementById('proofFile').addEventListener('change', function(e) {
        const fileName = document.getElementById('fileName');
        if (this.files.length > 0) {
            const file = this.files[0];
            const maxSize = 5 * 1024 * 1024; // 5MB
            
            if (file.size > maxSize) {
                showNotificationModal('Ukuran file maksimal 5MB!', 'error', { title: '❌ File Terlalu Besar' });
                this.value = '';
                fileName.textContent = 'Belum ada file dipilih';
                return;
            }
            
            fileName.textContent = file.name;
            fileName.style.color = '#10b981';
        } else {
            fileName.textContent = 'Belum ada file dipilih';
            fileName.style.color = '#64748b';
        }
    });
    
    // Form submission
    document.getElementById('absensiForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        formData.append('action', 'submit');
        
        const loading = showLoading('Mengirim presensi...', 'Menyimpan data kehadiran Anda');
        
        try {
            const response = await fetch('api/attendance.php', {
                method: 'POST',
                body: formData
            });
            
            const data = await response.json();
            
            loading.close();
            
            if (data.success) {
                // Show success notification
                showNotificationModal(
                    data.message || 'Presensi Anda telah berhasil disimpan!',
                    'success',
                    {
                        title: '✅ Presensi Berhasil Disimpan'
                    }
                );
                
                // Reset form to default state
                document.getElementById('absensiForm').reset();
                document.querySelectorAll('[data-status]').forEach(b => b.classList.remove('active'));
                document.querySelector('[data-status="hadir"]').classList.add('active');
                document.getElementById('attendanceStatus').value = 'hadir';
                document.getElementById('reasonGroup').classList.add('hidden');
                document.getElementById('proofGroup').classList.add('hidden');
                document.getElementById('reason').removeAttribute('required');
                document.getElementById('proofFile').removeAttribute('required');
                document.getElementById('fileName').textContent = 'Belum ada file dipilih';
                
                setTimeout(() => loadPage('absensi'), 1500);
            } else {
                showNotificationModal(
                    data.message || 'Gagal menyimpan presensi. Silakan coba lagi.',
                    'error',
                    {
                        title: '❌ Penyimpanan Gagal'
                    }
                );
            }
        } catch (error) {
            loading.close();
            showNotificationModal(
                'Terjadi kesalahan koneksi. Pastikan Anda terhubung ke internet.',
                'error',
                {
                    title: '❌ Kesalahan Sistem'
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

// Rekap Presensi Page
async function loadRekapPage() {
    const content = document.getElementById('contentArea');
    
    content.innerHTML = `
        <div class="box">
            <div class="box-header">
                <h2 class="box-title"><i class="fas fa-chart-bar"></i> Rekap Presensi</h2>
                <div>
                    <button class="btn btn-primary btn-sm" onclick="downloadReportPDF()" style="margin-right: 8px;">
                        <i class="fas fa-file-pdf"></i> Download PDF
                    </button>
                    <button class="btn btn-success btn-sm" onclick="downloadReportCSV()">
                        <i class="fas fa-file-excel"></i> Download Excel/CSV
                    </button>
                </div>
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
                            <th>Bukti Izin</th>
                        </tr>
                    </thead>
                    <tbody id="rekapTable">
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
        const response = await fetch('api/attendance.php?action=get');
        const data = await response.json();
        
        const tbody = document.getElementById('rekapTable');
        
        if (data.success && data.data.length > 0) {
            tbody.innerHTML = data.data.map((item, index) => {
                let proofCell = '-';
                if (item.status === 'izin' && item.proof_file) {
                    const proofUrl = SUPABASE_URL + '/storage/v1/object/public/' + BUCKET_ATTENDANCE + '/' + item.proof_file;
                    const fileExt = item.proof_file.split('.').pop().toLowerCase();
                    if (['jpg', 'jpeg', 'png', 'gif'].includes(fileExt)) {
                        proofCell = `<a href="${proofUrl}" target="_blank" style="color: #3498db; text-decoration: none;"><i class="fas fa-image"></i> Lihat</a>`;
                    } else if (fileExt === 'pdf') {
                        proofCell = `<a href="${proofUrl}" target="_blank" style="color: #e74c3c; text-decoration: none;"><i class="fas fa-file-pdf"></i> Lihat</a>`;
                    } else {
                        proofCell = `<a href="${proofUrl}" target="_blank" style="color: #95a5a6; text-decoration: none;"><i class="fas fa-file"></i> Lihat</a>`;
                    }
                }
                return `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${formatDateIndo(item.date)}</td>
                        <td>${formatTime(item.time)}</td>
                        <td><span class="status-${item.status}">${item.status === 'hadir' ? 'Hadir' : 'Izin'}</span></td>
                        <td>${item.reason || '-'}</td>
                        <td>${proofCell}</td>
                    </tr>
                `;
            }).join('');
        } else {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center">Belum ada data presensi</td></tr>';
        }
    } catch (error) {
        document.getElementById('rekapTable').innerHTML = '<tr><td colspan="6" class="text-center">Gagal memuat data</td></tr>';
    }
}

// Download report
// Download report as PDF (print to PDF)
function downloadReportPDF() {
    window.open('api/report.php?format=download', '_blank');
}

// Download report as CSV/Excel
async function downloadReportCSV() {
    try {
        const response = await fetch('api/report.php?format=csv');
        
        if (!response.ok) {
            throw new Error('Gagal mendownload laporan');
        }
        
        // Get the blob from response
        const blob = await response.blob();
        
        // Create download link
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.style.display = 'none';
        a.href = url;
        
        // Set filename with current date
        const today = new Date().toISOString().split('T')[0];
        a.download = `Laporan_Presensi_${today}.csv`;
        
        document.body.appendChild(a);
        a.click();
        
        // Clean up
        window.URL.revokeObjectURL(url);
        document.body.removeChild(a);
        
        showNotificationModal(
            'Laporan Excel berhasil diunduh ke device Anda! Bisa dibuka dengan Excel atau Google Sheets.',
            'success',
            {
                title: '✅ Download Berhasil'
            }
        );
    } catch (error) {
        console.error('Download error:', error);
        showNotificationModal(
            'Gagal mengunduh laporan. Silakan coba lagi.',
            'error',
            {
                title: '❌ Download Gagal'
            }
        );
    }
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
                <div style="background: ${daysRemaining <= 7 ? '#dc3545' : '#ffc107'}; color: white; padding: 20px; margin-top: 20px; border-radius: 8px; border-left: 5px solid ${daysRemaining <= 7 ? '#a71d2a' : '#d39e00'};">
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
            
            container.innerHTML = data.data.map(cert => `
                <div class="certificate-card">
                    <div class="certificate-info">
                        <h3>Sertifikat Magang</h3>
                        <p>Diupload oleh: ${cert.uploaded_by_name}</p>
                        <p>Tanggal: ${formatDateIndo(cert.uploaded_at)}</p>
                    </div>
                    <div class="table-actions" style="display: flex; gap: 8px; align-items: center;">
                        <button class="btn btn-primary btn-sm" onclick="window.open('${cert.certificate_url}', '_blank')" style="flex: 1; min-width: 90px;">
                            <i class="fas fa-eye"></i> Lihat
                        </button>
                        <button class="btn btn-secondary btn-sm" onclick="downloadCertificateFile(${cert.id}, '${cert.certificate_file}')" style="flex: 1; min-width: 110px;">
                            <i class="fas fa-download"></i> Download
                        </button>
                    </div>
                </div>
            `).join('') + warningBanner;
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
            
            <div style="text-align: center; margin-bottom: 30px;">
                <div class="image-preview" style="display: inline-block; margin: 0 auto; width: 180px; height: 180px; border-radius: 50%; overflow: hidden; border: 4px solid #e0e0e0;">
                    <img src="${userData.profile_photo ? SUPABASE_URL + '/storage/v1/object/public/' + BUCKET_PROFILE + '/' + userData.profile_photo : 'assets/default-avatar.svg'}" id="profilePreview" alt="Profile" onerror="this.src='assets/default-avatar.svg'" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <form id="photoForm" class="mt-2">
                    <input type="file" name="photo" id="photoInput" accept="image/*" style="display: none;">
                    <button type="button" class="btn btn-outline" onclick="document.getElementById('photoInput').click()">
                        <i class="fas fa-upload"></i> Ganti Foto
                    </button>
                </form>
            </div>
            
            <div style="max-width: 800px; margin: 0 auto;">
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
                showNotificationModal(
                    'Foto profil berhasil diperbarui dengan gambar terbaru.',
                    'success',
                    {
                        title: '✅ Upload Berhasil'
                    }
                );
                // Update topbar avatar
                const topbarAvatar = document.querySelector('.topbar-user-avatar img');
                if (topbarAvatar) {
                    topbarAvatar.src = data.photo_url;
                }
            } else {
                showNotificationModal(data.message || 'Gagal mengupload foto profil.', 'error', { title: '❌ Upload Gagal' });
            }
        } catch (error) {
            loading.close();
            showNotificationModal('Terjadi kesalahan saat mengupload foto. Silakan coba lagi.', 'error', { title: '❌ Upload Gagal' });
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
                showNotificationModal(
                    'Profil Anda telah berhasil diperbarui dengan data terbaru.',
                    'success',
                    {
                        title: '✅ Profil Berhasil Diperbarui'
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
                showNotificationModal(
                    data.message || 'Gagal menyimpan perubahan profil. Silakan coba lagi.',
                    'error',
                    {
                        title: '❌ Penyimpanan Gagal'
                    }
                );
            }
        } catch (error) {
            showNotificationModal(
                'Terjadi kesalahan saat menyimpan. Periksa koneksi internet Anda.',
                'error',
                {
                    title: '❌ Kesalahan Sistem'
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
                showNotificationModal(
                    'Username Anda telah berhasil diperbarui. Silakan login kembali dengan username baru.',
                    'success',
                    {
                        title: '✅ Username Berhasil Diperbarui'
                    }
                );
                // Redirect to login after 2 seconds
                setTimeout(() => {
                    window.location.href = 'index.php';
                }, 2000);
            } else {
                showNotificationModal(data.message || 'Gagal mengubah username. Silakan coba lagi.', 'error', { title: '❌ Perubahan Gagal' });
            }
        } catch (error) {
            loading.close();
            showNotificationModal('Terjadi kesalahan saat mengubah username. Silakan coba lagi.', 'error', { title: '❌ Kesalahan Sistem' });
        }
    });
    
    // Password form submission
    document.getElementById('passwordForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const newPassword = document.getElementById('newPassword').value;
        const confirmPassword = document.getElementById('confirmPassword').value;
        
        // Validate password match
        if (newPassword !== confirmPassword) {
            showNotificationModal('Password baru dan konfirmasi password tidak cocok. Pastikan keduanya sama.', 'error', { title: '❌ Validasi Gagal' });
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
                showNotificationModal(
                    'Password Anda telah berhasil diperbarui. Silakan login kembali dengan password baru.',
                    'success',
                    {
                        title: '✅ Password Berhasil Diperbarui'
                    }
                );
                // Redirect to login after 2 seconds
                setTimeout(() => {
                    window.location.href = 'index.php';
                }, 2000);
            } else {
                showNotificationModal(data.message || 'Gagal mengubah password. Silakan coba lagi.', 'error', { title: '❌ Perubahan Gagal' });
            }
        } catch (error) {
            loading.close();
            showNotificationModal('Terjadi kesalahan saat mengubah password. Silakan coba lagi.', 'error', { title: '❌ Kesalahan Sistem' });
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
                <p class="card-title">Presensi Hari Ini</p>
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
                <p class="card-title">Presensi Bulan Ini</p>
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
                            <th>Bukti Izin</th>
                        </tr>
                    </thead>
                    <tbody id="recentActivities">
                        <tr>
                            <td colspan="6" class="text-center">Memuat data...</td>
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
                tbody.innerHTML = data.data.recent_activities.map(item => {
                    let proofCell = '-';
                    if (item.status === 'izin' && item.proof_file) {
                        // Gunakan proof_url jika ada, fallback ke proof_file
                        const url = item.proof_url || (window.SUPABASE_PUBLIC_URL ? `${window.SUPABASE_PUBLIC_URL}/storage/v1/object/public/attendance-proofs/${item.proof_file}` : `https://YOUR_PROJECT.supabase.co/storage/v1/object/public/attendance-proofs/${item.proof_file}`);
                        proofCell = `<a href="${url}" target="_blank" class="btn btn-sm btn-info">Lihat</a>`;
                    }
                    return `
                        <tr>
                            <td>${item.full_name}</td>
                            <td>${formatDateIndo(item.date)}</td>
                            <td>${formatTime(item.time)}</td>
                            <td><span class="status-${item.status}">${item.status === 'hadir' ? 'Hadir' : 'Izin'}</span></td>
                            <td>${item.reason || '-'}</td>
                            <td>${proofCell}</td>
                        </tr>
                    `;
                }).join('');
            } else {
                tbody.innerHTML = '<tr><td colspan="6" class="text-center">Belum ada aktivitas</td></tr>';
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
                            <th>Total Presensi</th>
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
            showNotificationModal(
                'User telah berhasil dihapus dari sistem.',
                'success',
                {
                    title: '🗑️ User Berhasil Dihapus'
                }
            );
            loadKelolaUserPage();
        } else {
            showNotificationModal(data.message || 'Gagal menghapus user. Silakan coba lagi.', 'error', { title: '❌ Penghapusan Gagal' });
        }
    } catch (error) {
        showNotificationModal('Terjadi kesalahan saat menghapus user. Silakan coba lagi.', 'error', { title: '❌ Kesalahan Sistem' });
    }
}

// Kelola Presensi Page
async function loadKelolaAbsensiPage() {
    const content = document.getElementById('contentArea');
    
    content.innerHTML = `
        <div class="box">
            <div class="box-header">
                <h2 class="box-title"><i class="fas fa-clipboard-list"></i> Data Presensi</h2>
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
                            <th>Bukti</th>
                        </tr>
                    </thead>
                    <tbody id="absensiTable">
                        <tr>
                            <td colspan="7" class="text-center">Memuat data...</td>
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
                    <td>
                        ${item.proof_url 
                            ? `<button class="btn btn-secondary btn-sm" onclick="window.open('${item.proof_url}', '_blank')" title="Lihat Bukti">
                                <i class="fas fa-file-alt"></i> Lihat
                            </button>`
                            : '<span style="color: #94a3b8;">-</span>'
                        }
                    </td>
                </tr>
            `).join('');
        } else {
            tbody.innerHTML = '<tr><td colspan="7" class="text-center">Belum ada data</td></tr>';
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
                showNotificationModal(
                    'Sertifikat berhasil diupload dan tersimpan di sistem.',
                    'success',
                    {
                        title: '✅ Upload Berhasil'
                    }
                );
                this.reset();
                loadCertificatesTable();
            } else {
                showNotificationModal(data.message || 'Gagal mengupload sertifikat.', 'error', { title: '❌ Upload Gagal' });
            }
        } catch (error) {
            loading.close();
            showNotificationModal('Terjadi kesalahan saat mengupload sertifikat. Silakan coba lagi.', 'error', { title: '❌ Upload Gagal' });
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
                            <button class="btn btn-primary btn-sm" onclick="window.open('${cert.certificate_url}', '_blank')" title="Lihat">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-secondary btn-sm" onclick="downloadCertificateFile(${cert.id}, '${cert.certificate_file}')" title="Download">
                                <i class="fas fa-download"></i>
                            </button>
                            <button class="btn btn-danger btn-sm" onclick="deleteCertificate(${cert.id})" title="Hapus">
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
            showNotificationModal(
                'Sertifikat telah berhasil dihapus dari sistem.',
                'success',
                {
                    title: '🗑️ Sertifikat Berhasil Dihapus'
                }
            );
            loadCertificatesTable();
        } else {
            showNotificationModal(data.message || 'Gagal menghapus sertifikat.', 'error', { title: '❌ Penghapusan Gagal' });
        }
    } catch (error) {
        showNotificationModal('Terjadi kesalahan saat menghapus sertifikat. Silakan coba lagi.', 'error', { title: '❌ Kesalahan Sistem' });
    }
}

// Download certificate file
async function downloadCertificateFile(certId, filename) {
    try {
        // Fetch the download URL
        const response = await fetch(`api/certificate.php?action=download&id=${certId}`);
        
        if (!response.ok) {
            throw new Error('Gagal mengunduh file');
        }
        
        // Get the blob from response
        const blob = await response.blob();
        
        // Create a temporary URL for the blob
        const url = window.URL.createObjectURL(blob);
        
        // Create a temporary anchor element and trigger download
        const a = document.createElement('a');
        a.style.display = 'none';
        a.href = url;
        a.download = filename; // Set the filename
        
        // Append to body, click, and remove
        document.body.appendChild(a);
        a.click();
        
        // Clean up
        window.URL.revokeObjectURL(url);
        document.body.removeChild(a);
        
        // Show success message
        showNotificationModal(
            'Sertifikat berhasil diunduh ke device Anda!',
            'success',
            {
                title: '✅ Download Berhasil'
            }
        );
    } catch (error) {
        console.error('Download error:', error);
        showNotificationModal(
            'Gagal mengunduh sertifikat. Silakan coba lagi.',
            'error',
            {
                title: '❌ Download Gagal'
            }
        );
    }
}
