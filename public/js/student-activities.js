// =====================================
// student-activities.js
// Handles accept/reject actions for student activities
// - Shows confirmation dialog
// - Hides row on action (demo only, replace with AJAX in production)
// =====================================
document.addEventListener('DOMContentLoaded', function () {
    function handleAction(btn, action) {
        btn.addEventListener('click', function () {
            const row = btn.closest('tr');
            const message = action === 'accept' ? 'Do you want to accept this activity?' : 'Do you want to reject this activity?';
            if (confirm(message)) {
                // TODO: AJAX call or form submission
                console.log((action === 'accept' ? 'Accepted' : 'Rejected') + ' activity');
                if (row) row.style.display = 'none';
            }
        });
    }
    document.querySelectorAll('.activity-btn.accept').forEach(function (btn) {
        handleAction(btn, 'accept');
    });
    document.querySelectorAll('.activity-btn.reject').forEach(function (btn) {
        handleAction(btn, 'reject');
    });
}); 