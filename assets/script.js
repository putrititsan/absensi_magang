/**
 * Sistem Absensi Magang - Main JavaScript
 * General functions and utilities
 */

// Toggle password visibility
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const button = input.nextElementSibling;
    const icon = button.querySelector('i');
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// Switch between login and register tabs
function switchTab(tabName) {
    event.preventDefault();
    
    // Remove active class from all tabs
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.remove('active');
    });
    
    // Add active class to selected tab
    const targetBtn = document.querySelector(`[data-tab="${tabName}"]`);
    const targetContent = document.getElementById(tabName);
    
    if (targetBtn) targetBtn.classList.add('active');
    if (targetContent) targetContent.classList.add('active');
}

/* ===================================
   NOTIFICATION SYSTEM
   =================================== */

// Enhanced Toast Notification
function showAlert(message, type = 'success', options = {}) {
    const container = document.getElementById('alertContainer');
    if (!container) return;
    
    const alert = document.createElement('div');
    alert.className = `alert alert-${type}`;
    
    const iconMap = {
        'success': 'fa-check-circle',
        'error': 'fa-exclamation-circle',
        'warning': 'fa-exclamation-triangle',
        'info': 'fa-info-circle'
    };
    
    const titleMap = {
        'success': 'Berhasil!',
        'error': 'Gagal!',
        'warning': 'Perhatian!',
        'info': 'Informasi'
    };
    
    const title = options.title || titleMap[type];
    const duration = options.duration || 4000;
    const closable = options.closable !== false;
    
    alert.innerHTML = `
        <div class="alert-icon">
            <i class="fas ${iconMap[type] || iconMap.info}"></i>
        </div>
        <div class="alert-content">
            <div class="alert-title">${title}</div>
            <div class="alert-message">${message}</div>
        </div>
        ${closable ? '<button class="alert-close"><i class="fas fa-times"></i></button>' : ''}
    `;
    
    container.appendChild(alert);
    
    // Close button handler
    if (closable) {
        alert.querySelector('.alert-close').addEventListener('click', () => {
            removeAlert(alert);
        });
    }
    
    // Click to close
    alert.addEventListener('click', (e) => {
        if (!e.target.closest('.alert-close')) {
            removeAlert(alert);
        }
    });
    
    // Auto remove after duration
    if (duration > 0) {
        setTimeout(() => {
            removeAlert(alert);
        }, duration);
    }
}

function removeAlert(alert) {
    alert.style.animation = 'slideOutRight 0.3s ease';
    setTimeout(() => alert.remove(), 300);
}

// Banner Notification (Full Width)
function showBanner(message, type = 'info', options = {}) {
    // Remove existing banner if any
    const existingBanner = document.querySelector('.notification-banner');
    if (existingBanner) {
        existingBanner.remove();
    }
    
    const banner = document.createElement('div');
    banner.className = `notification-banner banner-${type}`;
    
    const iconMap = {
        'success': 'fa-check-circle',
        'error': 'fa-times-circle',
        'warning': 'fa-exclamation-triangle',
        'info': 'fa-info-circle'
    };
    
    const titleMap = {
        'success': 'Operasi Berhasil',
        'error': 'Terjadi Kesalahan',
        'warning': 'Perhatian',
        'info': 'Informasi Penting'
    };
    
    const title = options.title || titleMap[type];
    const duration = options.duration || 5000;
    
    banner.innerHTML = `
        <div class="banner-icon">
            <i class="fas ${iconMap[type]}"></i>
        </div>
        <div class="banner-content">
            <div class="banner-title">${title}</div>
            <div class="banner-message">${message}</div>
        </div>
        <button class="banner-close">
            <i class="fas fa-times"></i>
        </button>
    `;
    
    document.body.appendChild(banner);
    
    // Close button
    banner.querySelector('.banner-close').addEventListener('click', () => {
        removeBanner(banner);
    });
    
    // Auto remove
    if (duration > 0) {
        setTimeout(() => {
            removeBanner(banner);
        }, duration);
    }
}

function removeBanner(banner) {
    banner.style.animation = 'slideOutUp 0.3s ease';
    setTimeout(() => banner.remove(), 300);
}

// Modal Notification (Center)
function showNotificationModal(message, type = 'success', options = {}) {
    return new Promise((resolve) => {
        const overlay = document.createElement('div');
        overlay.className = 'notification-modal-overlay';
        
        const iconMap = {
            'success': 'fa-check-circle',
            'error': 'fa-times-circle',
            'warning': 'fa-exclamation-triangle',
            'info': 'fa-info-circle'
        };
        
        const titleMap = {
            'success': 'Sukses!',
            'error': 'Gagal!',
            'warning': 'Peringatan!',
            'info': 'Informasi'
        };
        
        const buttonTextMap = {
            'success': 'Oke',
            'error': 'Tutup',
            'warning': 'Mengerti',
            'info': 'Baik'
        };
        
        const title = options.title || titleMap[type];
        const buttonText = options.buttonText || buttonTextMap[type];
        
        overlay.innerHTML = `
            <div class="notification-modal modal-${type}">
                <div class="modal-icon">
                    <i class="fas ${iconMap[type]}"></i>
                </div>
                <h3 class="modal-title">${title}</h3>
                <p class="modal-message">${message}</p>
                <button class="modal-button">${buttonText}</button>
            </div>
        `;
        
        document.body.appendChild(overlay);
        document.body.classList.add('no-scroll');
        
        const closeModal = () => {
            overlay.style.animation = 'fadeOut 0.3s ease';
            setTimeout(() => {
                overlay.remove();
                document.body.classList.remove('no-scroll');
                resolve();
            }, 300);
        };
        
        // Button click
        overlay.querySelector('.modal-button').addEventListener('click', closeModal);
        
        // Click outside
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) {
                closeModal();
            }
        });
        
        // ESC key
        const escHandler = (e) => {
            if (e.key === 'Escape') {
                closeModal();
                document.removeEventListener('keydown', escHandler);
            }
        };
        document.addEventListener('keydown', escHandler);
        
        // Auto close
        if (options.autoClose) {
            setTimeout(closeModal, options.autoClose);
        }
    });
}

// Loading Notification
function showLoading(text = 'Memproses...', subtext = 'Mohon tunggu sebentar') {
    // Remove existing loading if any
    const existingLoading = document.getElementById('notificationLoadingOverlay');
    if (existingLoading) {
        existingLoading.remove();
    }
    
    const overlay = document.createElement('div');
    overlay.className = 'notification-loading-overlay';
    overlay.id = 'notificationLoadingOverlay';
    
    overlay.innerHTML = `
        <div class="notification-loading">
            <div class="loading-spinner"></div>
            <p class="loading-text">${text}</p>
            <p class="loading-subtext">${subtext}</p>
        </div>
    `;
    
    document.body.appendChild(overlay);
    document.body.classList.add('no-scroll');
    
    return {
        close: () => {
            overlay.style.animation = 'fadeOut 0.2s ease';
            setTimeout(() => {
                overlay.remove();
                document.body.classList.remove('no-scroll');
            }, 200);
        },
        updateText: (newText, newSubtext) => {
            const textEl = overlay.querySelector('.loading-text');
            const subtextEl = overlay.querySelector('.loading-subtext');
            if (textEl) textEl.textContent = newText;
            if (subtextEl && newSubtext) subtextEl.textContent = newSubtext;
        }
    };
}

function hideLoading() {
    const loading = document.getElementById('notificationLoadingOverlay');
    if (loading) {
        loading.style.animation = 'fadeOut 0.2s ease';
        setTimeout(() => {
            loading.remove();
            document.body.classList.remove('no-scroll');
        }, 200);
    }
}

// Format date to Indonesian
function formatDateIndo(dateString) {
    const date = new Date(dateString);
    const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    
    const dayName = days[date.getDay()];
    const day = date.getDate();
    const month = months[date.getMonth()];
    const year = date.getFullYear();
    
    return `${dayName}, ${day} ${month} ${year}`;
}

// Format time to HH:MM
function formatTime(timeString) {
    if (!timeString) return '-';
    
    // If timeString is full timestamp (e.g., "2024-01-15T10:30:00")
    if (timeString.includes('T')) {
        const date = new Date(timeString);
        const hours = String(date.getHours()).padStart(2, '0');
        const minutes = String(date.getMinutes()).padStart(2, '0');
        return `${hours}:${minutes}`;
    }
    
    // If timeString is just time (e.g., "10:30:00")
    const parts = timeString.split(':');
    if (parts.length >= 2) {
        return `${parts[0]}:${parts[1]}`;
    }
    
    return timeString;
}

// Update current date display
function updateCurrentDate() {
    const dateElement = document.getElementById('currentDate');
    if (dateElement) {
        dateElement.textContent = formatDateIndo(new Date());
    }
}

// Initialize date update
if (document.getElementById('currentDate')) {
    updateCurrentDate();
    setInterval(updateCurrentDate, 60000); // Update every minute
}

// Tab button click handlers
document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const tabName = this.getAttribute('data-tab');
        switchTab(tabName);
    });
});

// Role selector removed - auto-detect role from database
// Login will automatically detect user role

// Login form submission
const loginForm = document.getElementById('loginForm');
if (loginForm) {
    loginForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        formData.append('action', 'login');
        
        // Show loading
        const loading = showLoading('Memproses login...', 'Memverifikasi kredensial Anda');
        
        try {
            const response = await fetch('api/auth.php', {
                method: 'POST',
                body: formData,
                credentials: 'same-origin'
            });
            
            const data = await response.json();
            
            loading.close();
            
            if (data.success) {
                // Show banner success
                showBanner(
                    `Selamat datang, ${formData.get('username')}! Mengalihkan ke dashboard...`,
                    'success',
                    {
                        title: '✅ Login Berhasil!',
                        duration: 2000
                    }
                );
                
                setTimeout(() => {
                    window.location.href = data.redirect;
                }, 1500);
            } else {
                // Show banner error for failed login
                showBanner(
                    data.message || 'Username atau password yang Anda masukkan salah. Silakan coba lagi.',
                    'error',
                    {
                        title: '❌ Login Gagal',
                        duration: 4000
                    }
                );
            }
        } catch (error) {
            loading.close();
            showBanner(
                'Terjadi kesalahan koneksi. Pastikan Anda terhubung ke internet dan coba lagi.',
                'error',
                {
                    title: '⚠️ Kesalahan Sistem',
                    duration: 4000
                }
            );
        }
    });
}

// Register form submission
const registerForm = document.getElementById('registerForm');
if (registerForm) {
    registerForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        formData.append('action', 'register');
        
        // Show loading
        const loading = showLoading('Mendaftarkan akun...', 'Membuat akun baru untuk Anda');
        
        try {
            const response = await fetch('api/auth.php', {
                method: 'POST',
                body: formData,
                credentials: 'same-origin'
            });
            
            const data = await response.json();
            
            loading.close();
            
            if (data.success) {
                // Show success banner
                showBanner(
                    'Akun berhasil dibuat! Silakan login menggunakan kredensial Anda.',
                    'success',
                    {
                        title: '🎉 Registrasi Berhasil!',
                        duration: 4000
                    }
                );
                
                registerForm.reset();
                
                // Auto switch to login after 2 seconds
                setTimeout(() => {
                    switchTab('login');
                }, 2000);
            } else {
                // Show error banner
                showBanner(
                    data.message || 'Gagal mendaftarkan akun. Periksa kembali data yang Anda masukkan.',
                    'error',
                    {
                        title: '❌ Registrasi Gagal',
                        duration: 5000
                    }
                );
            }
        } catch (error) {
            loading.close();
            showBanner(
                'Terjadi kesalahan koneksi. Pastikan Anda terhubung ke internet dan coba lagi.',
                'error',
                {
                    title: '⚠️ Kesalahan Sistem',
                    duration: 4000
                }
            );
        }
    });
}

// Sidebar toggle for mobile
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    if (sidebar) {
        sidebar.classList.toggle('active');
    }
}

// Show confirmation modal
function showConfirmModal(options) {
    return new Promise((resolve) => {
        const modal = document.createElement('div');
        modal.className = 'modal-overlay';
        modal.innerHTML = `
            <div class="modal modal-confirm">
                <div class="modal-header">
                    <h3 class="modal-title">
                        <i class="fas ${options.icon || 'fa-question-circle'}"></i>
                        ${options.title || 'Konfirmasi'}
                    </h3>
                </div>
                <div class="modal-body">
                    <p>${options.message || 'Apakah Anda yakin?'}</p>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" id="cancelBtn">
                        <i class="fas fa-times"></i> ${options.cancelText || 'Batal'}
                    </button>
                    <button class="btn ${options.confirmClass || 'btn-primary'}" id="confirmBtn">
                        <i class="fas fa-check"></i> ${options.confirmText || 'Ya'}
                    </button>
                </div>
            </div>
        `;
        
        document.body.appendChild(modal);
        
        // Focus confirm button
        setTimeout(() => {
            modal.querySelector('#confirmBtn')?.focus();
        }, 100);
        
        // Handle clicks
        modal.querySelector('#cancelBtn').addEventListener('click', () => {
            modal.remove();
            resolve(false);
        });
        
        modal.querySelector('#confirmBtn').addEventListener('click', () => {
            modal.remove();
            resolve(true);
        });
        
        // Close on overlay click
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.remove();
                resolve(false);
            }
        });
        
        // Close on ESC key
        const escHandler = (e) => {
            if (e.key === 'Escape') {
                modal.remove();
                resolve(false);
                document.removeEventListener('keydown', escHandler);
            }
        };
        document.addEventListener('keydown', escHandler);
    });
}

// Logout function with modal confirmation
async function logout() {
    const confirmed = await showConfirmModal({
        title: 'Konfirmasi Logout',
        message: 'Apakah Anda yakin ingin keluar dari sistem?',
        icon: 'fa-sign-out-alt',
        confirmText: 'Logout',
        cancelText: 'Batal',
        confirmClass: 'btn-danger'
    });
    
    if (confirmed) {
        try {
            const response = await fetch('api/auth.php?action=logout', { credentials: 'same-origin' });
            const data = await response.json();
            
            if (data.success) {
                showBanner(data.message || 'Anda telah berhasil keluar dari sistem', 'success', {
                    title: '✅ Logout Berhasil',
                    duration: 2000
                });
                setTimeout(() => {
                    window.location.href = data.redirect;
                }, 1000);
            }
        } catch (error) {
            showBanner('Terjadi kesalahan saat logout.', 'error', {
                title: '❌ Error',
                duration: 3000
            });
        }
    }
}
