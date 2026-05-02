/**
 * App.js - Interaction logic for NHS Application (Premium Version)
 */

document.addEventListener('DOMContentLoaded', () => {
    // ---- Sidebar Toggle Logic ----
    const sidebarToggle = document.getElementById('sidebarToggle');
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    const body = document.body;

    function toggleSidebar() {
        body.classList.toggle('sidebar-open');
        if (sidebarOverlay) {
            sidebarOverlay.classList.toggle('show');
        }
    }

    if (mobileMenuBtn) {
        mobileMenuBtn.addEventListener('click', toggleSidebar);
    }

    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', toggleSidebar);
    }
    
    // Add Glassmorphism effect to header on scroll
    const header = document.querySelector('header');
    if (header) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 10) {
                header.classList.add('glass-card');
                header.classList.remove('bg-white');
            } else {
                header.classList.remove('glass-card');
                header.classList.add('bg-white');
            }
        });
    }

    // Convert old PHP alerts to Toasts
    const oldAlerts = document.querySelectorAll('.bg-red-50.text-red-800, .bg-green-50.text-green-800, .bg-blue-50.text-blue-800');
    oldAlerts.forEach(alert => {
        const text = alert.innerText.trim();
        const type = alert.classList.contains('text-red-800') ? 'error' : 
                     (alert.classList.contains('text-green-800') ? 'success' : 'info');
                     
        if (text) {
            Toast.show(text, type);
            alert.style.display = 'none'; // Hide original
        }
    });

    // Check for session flash messages rendered as hidden inputs
    const sessionMsg = document.getElementById('sessionFlashMsg');
    if (sessionMsg && sessionMsg.value) {
        Toast.show(sessionMsg.value, sessionMsg.dataset.type || 'success');
    }
    
    // Form Validation Polish
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        const submitBtn = form.querySelector('button[type="submit"]');
        if (submitBtn) {
            form.addEventListener('submit', function() {
                // Change button state to loading
                const originalHtml = submitBtn.innerHTML;
                submitBtn.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i> Processing...';
                submitBtn.classList.add('opacity-80', 'cursor-not-allowed');
                // We don't prevent default, just show loading state while waiting for PHP redirect
            });
        }
    });
});

/**
 * Toast Notification System
 */
const Toast = {
    container: null,
    
    init() {
        if (!this.container) {
            this.container = document.createElement('div');
            this.container.className = 'toast-container';
            document.body.appendChild(this.container);
        }
    },
    
    show(message, type = 'success', duration = 5000) {
        this.init();
        
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        
        let iconClass = 'fa-check-circle';
        let title = 'Success';
        
        if (type === 'error') {
            iconClass = 'fa-exclamation-circle';
            title = 'Error';
        } else if (type === 'info') {
            iconClass = 'fa-info-circle';
            title = 'Notice';
        }
        
        toast.innerHTML = `
            <div class="toast-icon">
                <i class="fas ${iconClass}"></i>
            </div>
            <div class="toast-content">
                <div class="toast-title">${title}</div>
                <div class="toast-message">${message}</div>
            </div>
            <div class="toast-close">
                <i class="fas fa-times"></i>
            </div>
        `;
        
        this.container.appendChild(toast);
        
        // Trigger reflow to animate
        void toast.offsetWidth;
        toast.classList.add('show');
        
        // Close event
        const closeBtn = toast.querySelector('.toast-close');
        closeBtn.addEventListener('click', () => this.dismiss(toast));
        
        // Auto dismiss
        if (duration > 0) {
            setTimeout(() => this.dismiss(toast), duration);
        }
    },
    
    dismiss(toast) {
        toast.classList.remove('show');
        toast.classList.add('hide');
        setTimeout(() => toast.remove(), 400); // Wait for transition
    }
};
