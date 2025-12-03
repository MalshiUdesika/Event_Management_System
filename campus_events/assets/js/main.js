/**
 * Campus Event Management System
 * Main JavaScript File
 * File: assets/js/main.js
 * Location: C:\xampp\htdocs\campus_events\assets\js\main.js
 */

// ========================================
// Document Ready
// ========================================
document.addEventListener('DOMContentLoaded', function() {
    // Initialize all functions
    initAlerts();
    initConfirmDialogs();
    initFormValidation();
    initNavigation();
    initAnimations();
    initDateTimeValidation();
    initSearch();
    initTooltips();
});

// ========================================
// Auto-hide Alerts
// ========================================
function initAlerts() {
    const alerts = document.querySelectorAll('.alert');
    
    alerts.forEach(function(alert) {
        // Add fade-in animation
        alert.classList.add('fade-in-up');
        
        // Auto-dismiss after 5 seconds
        setTimeout(function() {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            bsAlert.close();
        }, 5000);
    });
}

// ========================================
// Confirmation Dialogs
// ========================================
function initConfirmDialogs() {
    // Delete confirmations
    const deleteLinks = document.querySelectorAll('a[href*="delete"]');
    deleteLinks.forEach(function(link) {
        link.addEventListener('click', function(e) {
            const message = link.getAttribute('data-confirm') || 'Are you sure you want to delete this item? This action cannot be undone.';
            if (!confirm(message)) {
                e.preventDefault();
                return false;
            }
        });
    });
    
    // Logout confirmations
    const logoutLinks = document.querySelectorAll('a[href*="logout"]');
    logoutLinks.forEach(function(link) {
        link.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to logout?')) {
                e.preventDefault();
                return false;
            }
        });
    });
}

// ========================================
// Form Validation
// ========================================
function initFormValidation() {
    const forms = document.querySelectorAll('form');
    
    forms.forEach(function(form) {
        form.addEventListener('submit', function(e) {
            if (!form.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });
}

// ========================================
// Navigation Active State
// ========================================
function initNavigation() {
    const currentPath = window.location.pathname;
    const navLinks = document.querySelectorAll('.nav-link');
    
    navLinks.forEach(function(link) {
        const href = link.getAttribute('href');
        if (href && currentPath.includes(href)) {
            link.classList.add('active');
        }
    });
}

// ========================================
// Scroll Animations
// ========================================
function initAnimations() {
    const cards = document.querySelectorAll('.card');
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('fade-in-up');
            }
        });
    }, {
        threshold: 0.1
    });
    
    cards.forEach(function(card) {
        observer.observe(card);
    });
}

// ========================================
// Date and Time Validation
// ========================================
function initDateTimeValidation() {
    const dateInputs = document.querySelectorAll('input[type="date"]');
    const today = new Date().toISOString().split('T')[0];
    
    dateInputs.forEach(function(input) {
        // Set minimum date to today
        if (!input.hasAttribute('min')) {
            input.setAttribute('min', today);
        }
        
        // Validate on change
        input.addEventListener('change', function() {
            const selectedDate = new Date(input.value);
            const todayDate = new Date(today);
            
            if (selectedDate < todayDate) {
                showNotification('Event date cannot be in the past', 'error');
                input.value = today;
            }
        });
    });
}

// ========================================
// Search Functionality
// ========================================
function initSearch() {
    const searchInputs = document.querySelectorAll('input[name="search"]');
    
    searchInputs.forEach(function(input) {
        // Add search icon
        const icon = document.createElement('i');
        icon.className = 'fas fa-search';
        
        // Add clear button when text is entered
        input.addEventListener('input', function() {
            if (input.value.length > 0) {
                input.style.paddingRight = '40px';
            } else {
                input.style.paddingRight = '20px';
            }
        });
    });
}

// ========================================
// Initialize Tooltips
// ========================================
function initTooltips() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
}

// ========================================
// Show Notification
// ========================================
function showNotification(message, type = 'info') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    const container = document.querySelector('.container-main') || document.body;
    container.insertBefore(alertDiv, container.firstChild);
    
    setTimeout(function() {
        const bsAlert = bootstrap.Alert.getOrCreateInstance(alertDiv);
        bsAlert.close();
    }, 5000);
}

// ========================================
// Export Table to CSV
// ========================================
function exportTableToCSV(tableId, filename = 'export.csv') {
    const table = document.getElementById(tableId);
    if (!table) {
        showNotification('Table not found', 'error');
        return;
    }
    
    let csv = [];
    
    // Get headers
    const headers = [];
    table.querySelectorAll('thead th').forEach(function(th) {
        headers.push(th.textContent.trim());
    });
    csv.push(headers.join(','));
    
    // Get data rows
    table.querySelectorAll('tbody tr').forEach(function(tr) {
        const row = [];
        tr.querySelectorAll('td').forEach(function(td) {
            let text = td.textContent.trim();
            text = text.replace(/\n/g, ' ').replace(/,/g, ';');
            row.push('"' + text + '"');
        });
        csv.push(row.join(','));
    });
    
    // Create download
    const csvContent = csv.join('\n');
    const blob = new Blob([csvContent], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = filename;
    a.click();
    window.URL.revokeObjectURL(url);
    
    showNotification('CSV exported successfully', 'success');
}

// ========================================
// Print Page
// ========================================
function printPage() {
    window.print();
}

// ========================================
// Copy to Clipboard
// ========================================
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        showNotification('Copied to clipboard', 'success');
    }).catch(function() {
        showNotification('Failed to copy', 'error');
    });
}

// ========================================
// Format Date
// ========================================
function formatDate(dateString) {
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', options);
}

// ========================================
// Format Time
// ========================================
function formatTime(timeString) {
    const [hours, minutes] = timeString.split(':');
    const hour = parseInt(hours);
    const ampm = hour >= 12 ? 'PM' : 'AM';
    const hour12 = hour % 12 || 12;
    return `${hour12}:${minutes} ${ampm}`;
}

// ========================================
// Time Ago
// ========================================
function timeAgo(dateString) {
    const date = new Date(dateString);
    const now = new Date();
    const seconds = Math.floor((now - date) / 1000);
    
    if (seconds < 60) return 'just now';
    if (seconds < 3600) return Math.floor(seconds / 60) + ' minutes ago';
    if (seconds < 86400) return Math.floor(seconds / 3600) + ' hours ago';
    if (seconds < 604800) return Math.floor(seconds / 86400) + ' days ago';
    
    return formatDate(dateString);
}

// ========================================
// Debounce Function
// ========================================
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// ========================================
// Live Search (for tables)
// ========================================
function initLiveSearch(inputId, tableId) {
    const input = document.getElementById(inputId);
    const table = document.getElementById(tableId);
    
    if (!input || !table) return;
    
    const searchFunction = debounce(function() {
        const filter = input.value.toLowerCase();
        const rows = table.querySelectorAll('tbody tr');
        
        rows.forEach(function(row) {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(filter) ? '' : 'none';
        });
    }, 300);
    
    input.addEventListener('input', searchFunction);
}

// ========================================
// Counter Animation
// ========================================
function animateCounter(element, target, duration = 1000) {
    const start = 0;
    const increment = target / (duration / 16);
    let current = start;
    
    const timer = setInterval(function() {
        current += increment;
        if (current >= target) {
            element.textContent = target;
            clearInterval(timer);
        } else {
            element.textContent = Math.floor(current);
        }
    }, 16);
}

// ========================================
// Loading Spinner
// ========================================
function showLoading(element) {
    const spinner = document.createElement('div');
    spinner.className = 'spinner-border text-primary';
    spinner.setAttribute('role', 'status');
    spinner.innerHTML = '<span class="visually-hidden">Loading...</span>';
    element.appendChild(spinner);
}

function hideLoading(element) {
    const spinner = element.querySelector('.spinner-border');
    if (spinner) {
        spinner.remove();
    }
}

// ========================================
// Confirm Action Modal
// ========================================
function confirmAction(message, onConfirm, onCancel) {
    const modal = document.createElement('div');
    modal.className = 'modal fade';
    modal.innerHTML = `
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Action</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>${message}</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="confirmBtn">Confirm</button>
                </div>
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
    const bsModal = new bootstrap.Modal(modal);
    bsModal.show();
    
    document.getElementById('confirmBtn').addEventListener('click', function() {
        if (onConfirm) onConfirm();
        bsModal.hide();
    });
    
    modal.addEventListener('hidden.bs.modal', function() {
        if (onCancel) onCancel();
        modal.remove();
    });
}

// ========================================
// Image Preview
// ========================================
function previewImage(input, previewElement) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            previewElement.src = e.target.result;
            previewElement.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// ========================================
// Smooth Scroll
// ========================================
function smoothScroll(target) {
    const element = document.querySelector(target);
    if (element) {
        element.scrollIntoView({ behavior: 'smooth' });
    }
}

// ========================================
// Back to Top Button
// ========================================
function initBackToTop() {
    const button = document.createElement('button');
    button.innerHTML = '<i class="fas fa-arrow-up"></i>';
    button.className = 'btn btn-primary back-to-top';
    button.style.cssText = 'position: fixed; bottom: 80px; right: 20px; display: none; z-index: 1000; border-radius: 50%; width: 50px; height: 50px;';
    document.body.appendChild(button);
    
    window.addEventListener('scroll', function() {
        if (window.pageYOffset > 300) {
            button.style.display = 'block';
        } else {
            button.style.display = 'none';
        }
    });
    
    button.addEventListener('click', function() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
}

// Initialize back to top on page load
initBackToTop();

// ========================================
// Form Auto-save (Draft)
// ========================================
function initAutoSave(formId, storageKey) {
    const form = document.getElementById(formId);
    if (!form) return;
    
    // Load saved data
    const savedData = localStorage.getItem(storageKey);
    if (savedData) {
        const data = JSON.parse(savedData);
        Object.keys(data).forEach(function(key) {
            const input = form.querySelector(`[name="${key}"]`);
            if (input) input.value = data[key];
        });
    }
    
    // Save on input
    const inputs = form.querySelectorAll('input, textarea, select');
    inputs.forEach(function(input) {
        input.addEventListener('input', debounce(function() {
            const formData = {};
            inputs.forEach(function(inp) {
                if (inp.name) formData[inp.name] = inp.value;
            });
            localStorage.setItem(storageKey, JSON.stringify(formData));
        }, 500));
    });
    
    // Clear on submit
    form.addEventListener('submit', function() {
        localStorage.removeItem(storageKey);
    });
}

// ========================================
// Console Welcome Message
// ========================================
console.log('%c Campus Event Management System ', 'background: linear-gradient(135deg, #5a189a, #7b2cbf); color: white; font-size: 20px; padding: 10px; border-radius: 5px;');
console.log('%c Powered by PHP, MySQL & Bootstrap ', 'background: #e0aaff; color: #10002b; font-size: 14px; padding: 5px; border-radius: 3px;');

// ========================================
// Export functions to global scope
// ========================================
window.CampusEvents = {
    showNotification,
    exportTableToCSV,
    printPage,
    copyToClipboard,
    formatDate,
    formatTime,
    timeAgo,
    confirmAction,
    previewImage,
    smoothScroll,
    animateCounter,
    initLiveSearch,
    initAutoSave
};