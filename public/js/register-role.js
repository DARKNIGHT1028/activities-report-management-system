// =====================================
// register-role.js
// Handles role toggle and accessibility for registration form
// - Toggles between student/admin registration
// - Updates UI and hidden input
// - Handles keyboard accessibility
// =====================================

// Remade JS for register role toggle with accessibility improvements
document.addEventListener('DOMContentLoaded', function () {
    const registerOptions = document.querySelectorAll('.register-option');
    const roleInput = document.getElementById('registerRole');
    const registerText = document.getElementById('registerText');

    // Only run this script if we're on a page with the required elements
    if (!roleInput || !registerText || registerOptions.length === 0) {
        console.log('Register role script: Required elements not found, skipping initialization');
        return;
    }

    function setActiveRole(role) {
        registerOptions.forEach(option => {
            const isActive = option.getAttribute('data-role') === role;
            option.classList.toggle('active', isActive);
            option.setAttribute('aria-pressed', isActive);
            option.setAttribute('tabindex', isActive ? "0" : "-1");
        });
        roleInput.value = role;
        registerText.textContent = `Register as ${role.charAt(0).toUpperCase() + role.slice(1)}`;
    }

    // Initial state: set based on hidden input value
    setActiveRole(roleInput.value);

    // Click and keyboard event listeners
    registerOptions.forEach(option => {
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
    const registerForm = document.querySelector('.register-form');
    if (registerForm) {
        registerForm.addEventListener('submit', function (e) {
            // Form validation can be added here
            console.log('Register form submitted');
        });
    }
}); 