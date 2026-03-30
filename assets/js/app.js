/**
 * Smart Lecture Attendance Management System
 * Main JavaScript File
 */

// =============================================
// Global Configuration
// =============================================
const BASE_URL = document.querySelector('meta[name="base-url"]')?.content ||
    window.location.origin + '/lecture%20attendance';

// =============================================
// Sidebar Toggle
// =============================================
document.addEventListener('DOMContentLoaded', function () {
    const sidebarToggle = document.getElementById('sidebarToggle');
    const wrapper = document.getElementById('wrapper');

    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function (e) {
            e.preventDefault();
            wrapper.classList.toggle('toggled');
            localStorage.setItem('sidebarToggled', wrapper.classList.contains('toggled'));
        });

        // Restore sidebar state
        if (localStorage.getItem('sidebarToggled') === 'true' && window.innerWidth > 991) {
            wrapper.classList.add('toggled');
        }
    }

    // Mobile: close sidebar on overlay click
    const overlay = document.createElement('div');
    overlay.className = 'sidebar-overlay';
    overlay.addEventListener('click', function () {
        wrapper.classList.remove('toggled');
    });
    wrapper.appendChild(overlay);

    // Initialize DataTables
    initDataTables();

    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (el) {
        return new bootstrap.Tooltip(el);
    });

    // Auto-dismiss alerts
    setTimeout(function () {
        document.querySelectorAll('.alert-dismissible').forEach(function (alert) {
            var bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);
});

// =============================================
// Theme Toggle
// =============================================
const themeToggle = document.getElementById('themeToggle');
const themeIcon = document.getElementById('themeIcon');

if (themeToggle) {
    // Set initial icon
    const currentTheme = document.documentElement.getAttribute('data-bs-theme');
    if (currentTheme === 'dark') {
        themeIcon.className = 'bi bi-sun-fill';
    }

    themeToggle.addEventListener('click', function () {
        const html = document.documentElement;
        const current = html.getAttribute('data-bs-theme');
        const newTheme = current === 'dark' ? 'light' : 'dark';

        html.setAttribute('data-bs-theme', newTheme);
        themeIcon.className = newTheme === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill';

        // Save preference
        document.cookie = `theme=${newTheme};path=/;max-age=31536000`;

        // AJAX to save in settings
        fetch(`${BASE_URL}/index.php?page=api&action=theme`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ theme: newTheme })
        }).catch(() => { });
    });
}

// =============================================
// DataTables Initialization
// =============================================
function initDataTables() {
    document.querySelectorAll('.data-table').forEach(function (table) {
        if (!$.fn.DataTable.isDataTable(table)) {
            $(table).DataTable({
                pageLength: 15,
                responsive: true,
                dom: '<"row"<"col-sm-6"l><"col-sm-6"f>>rtip',
                language: {
                    search: '',
                    searchPlaceholder: 'Search...',
                    lengthMenu: 'Show _MENU_',
                    info: 'Showing _START_ to _END_ of _TOTAL_',
                    paginate: {
                        previous: '<i class="bi bi-chevron-left"></i>',
                        next: '<i class="bi bi-chevron-right"></i>'
                    }
                },
                order: []
            });
        }
    });
}

// =============================================
// Toast Notifications
// =============================================
function showToast(message, type = 'success', duration = 4000) {
    const container = document.getElementById('toastContainer');
    if (!container) return;

    const icons = {
        success: 'check-circle-fill',
        danger: 'exclamation-triangle-fill',
        warning: 'exclamation-circle-fill',
        info: 'info-circle-fill'
    };

    const toastEl = document.createElement('div');
    toastEl.className = `toast show align-items-center text-bg-${type} border-0`;
    toastEl.setAttribute('role', 'alert');
    toastEl.innerHTML = `
        <div class="d-flex">
            <div class="toast-body d-flex align-items-center gap-2">
                <i class="bi bi-${icons[type] || 'info-circle-fill'}"></i>
                ${message}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    `;

    container.appendChild(toastEl);

    // Auto remove
    setTimeout(() => {
        toastEl.classList.remove('show');
        setTimeout(() => toastEl.remove(), 300);
    }, duration);
}

// =============================================
// AJAX Helper
// =============================================
function ajaxRequest(url, method = 'GET', data = null) {
    const options = {
        method,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    };

    if (data) {
        if (data instanceof FormData) {
            options.body = data;
        } else {
            options.headers['Content-Type'] = 'application/json';
            options.body = JSON.stringify(data);
        }
    }

    return fetch(url, options).then(response => {
        if (!response.ok) throw new Error('Network response was not ok');
        return response.json();
    });
}

// =============================================
// Confirmation Dialog
// =============================================
function confirmAction(message, callback) {
    if (confirm(message)) {
        callback();
    }
}

// =============================================
// QR Code Generator
// =============================================
function generateQRCode(data, elementId, size = 8) {
    const element = document.getElementById(elementId);
    if (!element || typeof qrcode === 'undefined') return;

    const qr = qrcode(0, 'M');
    qr.addData(data);
    qr.make();

    element.innerHTML = qr.createImgTag(size, 2);
}

// =============================================
// Attendance Marking
// =============================================
function markAttendance(studentId, sessionId, status) {
    const csrfToken = document.querySelector('input[name="csrf_token"]')?.value || '';

    const formData = new FormData();
    formData.append('student_id', studentId);
    formData.append('session_id', sessionId);
    formData.append('status', status);
    formData.append('csrf_token', csrfToken);

    return ajaxRequest(`${BASE_URL}/index.php?page=api&action=mark-attendance`, 'POST', formData)
        .then(data => {
            if (data.success) {
                // Update UI
                updateAttendanceButton(studentId, status);
                showToast(data.message || 'Attendance updated', 'success');
            } else {
                showToast(data.message || 'Error updating attendance', 'danger');
            }
            return data;
        })
        .catch(err => {
            showToast('Error communicating with server', 'danger');
            throw err;
        });
}

function updateAttendanceButton(studentId, status) {
    const row = document.querySelector(`[data-student-id="${studentId}"]`);
    if (!row) return;

    row.querySelectorAll('.attendance-status-btn').forEach(btn => {
        btn.classList.remove('active-present', 'active-absent', 'active-late', 'active-excused');
    });

    const activeBtn = row.querySelector(`[data-status="${status}"]`);
    if (activeBtn) {
        activeBtn.classList.add(`active-${status}`);
    }
}

// =============================================
// File Upload Preview
// =============================================
function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    if (!preview || !input.files || !input.files[0]) return;

    const reader = new FileReader();
    reader.onload = function (e) {
        preview.src = e.target.result;
        preview.style.display = 'block';
    };
    reader.readAsDataURL(input.files[0]);
}

// =============================================
// Chart Helpers
// =============================================
function createAttendanceChart(canvasId, labels, datasets, type = 'bar') {
    const canvas = document.getElementById(canvasId);
    if (!canvas) return null;

    const ctx = canvas.getContext('2d');

    return new Chart(ctx, {
        type: type,
        data: { labels, datasets },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        padding: 20,
                        font: { family: 'Inter', size: 12 }
                    }
                }
            },
            scales: type !== 'doughnut' && type !== 'pie' ? {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(148, 163, 184, 0.1)' },
                    ticks: { font: { family: 'Inter', size: 11 } }
                },
                x: {
                    grid: { display: false },
                    ticks: { font: { family: 'Inter', size: 11 } }
                }
            } : undefined
        }
    });
}

// =============================================
// Export Functions
// =============================================
function exportToCSV(tableId, filename) {
    const table = document.getElementById(tableId);
    if (!table) return;

    let csv = [];
    const rows = table.querySelectorAll('tr');

    rows.forEach(row => {
        const cols = row.querySelectorAll('td, th');
        let rowData = [];
        cols.forEach(col => {
            let text = col.innerText.replace(/"/g, '""');
            rowData.push(`"${text}"`);
        });
        csv.push(rowData.join(','));
    });

    downloadFile(csv.join('\n'), filename + '.csv', 'text/csv');
}

function downloadFile(content, filename, mimeType) {
    const blob = new Blob([content], { type: mimeType });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = filename;
    a.click();
    URL.revokeObjectURL(url);
}

function printPage() {
    window.print();
}

// =============================================
// PIN Check-in
// =============================================
function submitPinCheckin(sessionId) {
    const pin = document.getElementById('pinInput')?.value;
    const csrfToken = document.querySelector('input[name="csrf_token"]')?.value || '';

    if (!pin || pin.length < 4) {
        showToast('Please enter your 4-digit PIN', 'warning');
        return;
    }

    const formData = new FormData();
    formData.append('session_id', sessionId);
    formData.append('pin', pin);
    formData.append('csrf_token', csrfToken);

    ajaxRequest(`${BASE_URL}/index.php?page=api&action=pin-checkin`, 'POST', formData)
        .then(data => {
            if (data.success) {
                showToast('Check-in successful!', 'success');
                setTimeout(() => location.reload(), 1500);
            } else {
                showToast(data.message || 'Check-in failed', 'danger');
            }
        })
        .catch(() => showToast('Error communicating with server', 'danger'));
}
