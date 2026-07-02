// =====================================
// password.js
// Handles role toggle and UI for password/login form
// - Toggles between student/admin login
// - Updates form action and UI
// =====================================

document.addEventListener('DOMContentLoaded', function () {
    const loginOptions = document.querySelectorAll('.login-option');
    const roleInput = document.getElementById('role');
    const loginText = document.getElementById('loginText');
    const passwordForm = document.getElementById('passwordForm');

    // Only run this script if we're on a page with the required elements
    if (!roleInput || !loginText || !passwordForm || loginOptions.length === 0) {
        console.log('Password script: Required elements not found, skipping initialization');
        return;
    }

    // Function to update form based on selected role
    function updateForm(role) {
        // Update hidden role input
        roleInput.value = role;

        // Update button text
        loginText.textContent = `Login as ${role.charAt(0).toUpperCase() + role.slice(1)}`;

        // Update form action (using the same route for both roles)
        passwordForm.action = "/login";

        // Update active state of buttons
        loginOptions.forEach(option => {
            if (option.dataset.role === role) {
                option.classList.add('active');
            } else {
                option.classList.remove('active');
            }
        });
    }

    // Add click event listeners to role buttons
    loginOptions.forEach(option => {
        option.addEventListener('click', function () {
            const selectedRole = this.dataset.role;
            updateForm(selectedRole);
        });
    });

    // Initialize with student role (default)
    updateForm('student');
}); 