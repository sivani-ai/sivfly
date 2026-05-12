// ============================================
// script.js - Passport Application Tracker
// ============================================

document.addEventListener('DOMContentLoaded', function () {

    // ---- Bootstrap form validation ----
    const forms = document.querySelectorAll('.needs-validation');
    forms.forEach(form => {
        form.addEventListener('submit', function (e) {
            if (!form.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });

    // ---- Password strength & match ----
    const passInput = document.getElementById('password');
    const confirmPass = document.getElementById('confirm_password');
    const strengthBar = document.getElementById('strength-bar');
    const strengthText = document.getElementById('strength-text');

    if (passInput && strengthBar) {
        passInput.addEventListener('input', function () {
            const val = passInput.value;
            let strength = 0;
            if (val.length >= 8) strength++;
            if (/[A-Z]/.test(val)) strength++;
            if (/[0-9]/.test(val)) strength++;
            if (/[^A-Za-z0-9]/.test(val)) strength++;

            const colors = ['#ef4444', '#f97316', '#eab308', '#22c55e'];
            const labels = ['Weak', 'Fair', 'Good', 'Strong'];
            const widths = ['25%', '50%', '75%', '100%'];

            if (val.length === 0) {
                strengthBar.style.width = '0%';
                strengthText.textContent = '';
            } else {
                const idx = strength - 1;
                strengthBar.style.width = widths[idx] || '25%';
                strengthBar.style.background = colors[idx] || '#ef4444';
                strengthText.textContent = labels[idx] || 'Weak';
                strengthText.style.color = colors[idx] || '#ef4444';
            }
        });
    }

    if (confirmPass && passInput) {
        confirmPass.addEventListener('input', function () {
            if (confirmPass.value !== passInput.value) {
                confirmPass.setCustomValidity('Passwords do not match');
            } else {
                confirmPass.setCustomValidity('');
            }
        });
    }

    // ---- Application number copy ----
    const copyBtn = document.getElementById('copy-app-num');
    if (copyBtn) {
        copyBtn.addEventListener('click', function () {
            const num = this.dataset.num;
            navigator.clipboard.writeText(num).then(() => {
                copyBtn.textContent = '✅ Copied!';
                setTimeout(() => { copyBtn.textContent = '📋 Copy'; }, 2000);
            });
        });
    }

    // ---- Admin search filter ----
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const query = this.value.toLowerCase();
            document.querySelectorAll('.app-row').forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(query) ? '' : 'none';
            });
        });
    }

    // ---- Status filter ----
    const statusFilter = document.getElementById('statusFilter');
    if (statusFilter) {
        statusFilter.addEventListener('change', function () {
            const val = this.value.toLowerCase();
            document.querySelectorAll('.app-row').forEach(row => {
                const status = row.querySelector('.status-cell')?.textContent.toLowerCase() || '';
                row.style.display = (!val || status.includes(val)) ? '' : 'none';
            });
        });
    }

    // ---- Auto-dismiss alerts ----
    setTimeout(() => {
        document.querySelectorAll('.auto-dismiss').forEach(el => {
            el.style.transition = 'opacity 0.5s';
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 500);
        });
    }, 4000);

    // ---- Mobile sidebar toggle ----
    const toggleBtn = document.getElementById('sidebarToggle');
    const sidebar = document.querySelector('.sidebar');
    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', () => sidebar.classList.toggle('open'));
        document.addEventListener('click', (e) => {
            if (!sidebar.contains(e.target) && !toggleBtn.contains(e.target)) {
                sidebar.classList.remove('open');
            }
        });
    }

    // ---- Animate stat numbers on load ----
    document.querySelectorAll('.stat-num-anim').forEach(el => {
        const target = parseInt(el.dataset.target) || 0;
        let current = 0;
        const duration = 800;
        const step = target / (duration / 16);
        const timer = setInterval(() => {
            current = Math.min(current + step, target);
            el.textContent = Math.floor(current);
            if (current >= target) clearInterval(timer);
        }, 16);
    });
});
