// =====================================
// login-role.js
// Handles role toggle and accessibility for login form
// - Toggles between student/admin login
// - Updates UI, form action, and hidden input
// - Handles keyboard accessibility
// =====================================
// Remade JS for login role toggle with accessibility improvements
document.addEventListener('DOMContentLoaded', function () {
    const loginForm = document.getElementById('loginForm');
    const loginOptions = document.querySelectorAll('.login-option');
    const roleInput = document.getElementById('role');
    const loginText = document.getElementById('loginText');

    // Only run this script if we're on a page with the required elements
    if (!loginForm || !roleInput || !loginText || loginOptions.length === 0) {
        console.log('Login role script: Required elements not found, skipping initialization');
        return;
    }

    // Helper to update UI for selected role
    function setActiveRole(role) {
        loginOptions.forEach(option => {
            const isActive = option.getAttribute('data-role') === role;
            option.classList.toggle('active', isActive);
            option.setAttribute('aria-pressed', isActive);
            option.setAttribute('tabindex', isActive ? "0" : "-1");
        });
        roleInput.value = role;
        loginText.textContent = `Login as ${role.charAt(0).toUpperCase() + role.slice(1)}`;
        // Update form action based on role
        if (loginForm) {
            loginForm.action = role === 'admin' ? '/admin/login' : '/login';
        }
    }

    // Initial state: set based on hidden input value
    setActiveRole(roleInput.value);

    // Click and keyboard event listeners
    loginOptions.forEach(option => {
        option.addEventListener('click', function () {
            setActiveRole(this.getAttribute('data-role'));
        });
        option.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                setActiveRole(this.getAttribute('data-role'));
            }
        });
    });

    // Form submission
    if (loginForm) {
        loginForm.addEventListener('submit', function (e) {
            // Form validation can be added here
            console.log('Login form submitted');
        });
    }
});