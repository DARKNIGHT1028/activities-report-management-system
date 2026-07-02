// JavaScript for API Documentation page

function toggleDoc(header) {
    const content = header.nextElementSibling;
    const isActive = content.classList.contains('active');
    // Close all other docs
    document.querySelectorAll('.doc-content').forEach(doc => {
        doc.classList.remove('active');
    });
    // Toggle current doc
    if (!isActive) {
        content.classList.add('active');
    }
}

function toggleModel(header) {
    const content = header.nextElementSibling;
    const isActive = content.classList.contains('active');
    // Close all other model contents
    document.querySelectorAll('.model-content').forEach(content => {
        content.classList.remove('active');
    });
    // Toggle current model content
    if (!isActive) {
        content.classList.add('active');
    }
}

function toggleTable(header) {
    const content = header.nextElementSibling;
    const isActive = content.classList.contains('active');
    // Close all other table contents
    document.querySelectorAll('.table-content').forEach(content => {
        content.classList.remove('active');
    });
    // Toggle current table content
    if (!isActive) {
        content.classList.add('active');
    }
}

function filterDocs(searchTerm) {
    const searchValue = searchTerm.toLowerCase();
    const docItems = document.querySelectorAll('.doc-item');

    docItems.forEach(item => {
        const searchData = item.getAttribute('data-search');
        if (searchData && searchData.includes(searchValue)) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}

function switchTab(tabName) {
    // Hide all content sections
    document.querySelectorAll('.content-section').forEach(section => {
        section.classList.remove('active');
    });

    // Remove active class from all tabs
    document.querySelectorAll('.nav-tab').forEach(tab => {
        tab.classList.remove('active');
    });

    // Show selected content section
    const selectedSection = document.getElementById(tabName);
    if (selectedSection) {
        selectedSection.classList.add('active');
    }

    // Add active class to selected tab
    const selectedTab = document.querySelector(`[data-tab="${tabName}"]`);
    if (selectedTab) {
        selectedTab.classList.add('active');
    }
}

function generateDocs() {
    const btn = event.target;
    const originalText = btn.innerHTML;
    btn.innerHTML = '<div class="spinner"></div> Generating...';
    btn.disabled = true;
    // Get CSRF token from meta tag
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    fetch('/generate-docs', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Content-Type': 'application/json',
            'Accept': 'application/json',
        }
    })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                alert('Documentation generated successfully!');
                location.reload();
            } else {
                alert('Error generating documentation: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error generating documentation: ' + error.message);
        })
        .finally(() => {
            btn.innerHTML = originalText;
            btn.disabled = false;
        });
}

// Add event listeners for tab switching
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.nav-tab').forEach(tab => {
        tab.addEventListener('click', function () {
            switchTab(this.getAttribute('data-tab'));
        });
    });
}); 