// Login form validation
document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;
            
            if (!email || !password) {
                e.preventDefault();
                showError('Please fill in all fields');
                return false;
            }
            
            if (!validateEmail(email)) {
                e.preventDefault();
                showError('Please enter a valid email');
                return false;
            }
            
            if (password.length < 5) {
                e.preventDefault();
                showError('Password must be at least 5 characters long');
                return false;
            }
        });
    }

    // Password visibility toggles
    const toggleIcons = document.querySelectorAll('.toggle-password-icon');
    toggleIcons.forEach(icon => {
        icon.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            const input = document.getElementById(targetId);
            if (input) {
                if (input.type === 'password') {
                    input.type = 'text';
                    this.classList.add('active');
                } else {
                    input.type = 'password';
                    this.classList.remove('active');
                }
            }
        });
    });
    
    // Auto-hide messages after 5 seconds
    setTimeout(hideMessages, 5000);
});

function showError(message) {
    const errorDiv = document.querySelector('.error-message');
    if (errorDiv) {
        errorDiv.textContent = message;
        errorDiv.classList.add('show');
    }
}

function hideMessages() {
    const messages = document.querySelectorAll('.error-message, .success-message');
    messages.forEach(msg => {
        if (msg.textContent) {
            msg.classList.remove('show');
        }
    });
}

// Close message when clicked
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('error-message') || 
        e.target.classList.contains('success-message')) {
        e.target.classList.remove('show');
    }
});

// Table sorting function
function sortTable(n) {
    const table = document.querySelector('table');
    let switching = true;
    let shouldSwitch = false;
    let switchcount = 0;
    let dir = "asc";
    
    while (switching) {
        switching = false;
        const rows = table.querySelectorAll('tbody tr');
        
        for (let i = 0; i < rows.length - 1; i++) {
            shouldSwitch = false;
            const x = rows[i].getElementsByTagName('td')[n].textContent;
            const y = rows[i + 1].getElementsByTagName('td')[n].textContent;
            
            if (dir === "asc") {
                if (x > y) {
                    shouldSwitch = true;
                    break;
                }
            } else if (dir === "desc") {
                if (x < y) {
                    shouldSwitch = true;
                    break;
                }
            }
        }
        
        if (shouldSwitch) {
            rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
            switching = true;
            switchcount++;
        } else {
            if (switchcount === 0 && dir === "asc") {
                dir = "desc";
                switching = true;
            }
        }
    }
}

// Search functionality
function searchTable(inputId, tableId) {
    const input = document.getElementById(inputId);
    const filter = input.value.toUpperCase();
    const table = document.getElementById(tableId);
    const tr = table.getElementsByTagName('tr');
    
    for (let i = 1; i < tr.length; i++) {
        const td = tr[i].getElementsByTagName('td');
        let found = false;
        
        for (let j = 0; j < td.length; j++) {
            if (td[j].textContent.toUpperCase().indexOf(filter) > -1) {
                found = true;
                break;
            }
        }
        
        tr[i].style.display = found ? '' : 'none';
    }
}

// Confirm delete action
function confirmDelete(message = 'Are you sure you want to delete this record?') {
    return confirm(message);
}

// Toggle sidebar on mobile
function toggleSidebar() {
    const sidebar = document.querySelector('.sidebar');
    if (sidebar) {
        sidebar.classList.toggle('show');
    }
}

// Format date
function formatDate(dateString) {
    const options = { year: 'numeric', month: 'short', day: 'numeric' };
    return new Date(dateString).toLocaleDateString('en-US', options);
}

// Calculate percentage
function calculatePercentage(obtained, total) {
    return ((obtained / total) * 100).toFixed(2);
}

// Validate email
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

// Validate phone number
function validatePhone(phone) {
    const re = /^[0-9\-\+\(\)\s]+$/;
    return re.test(phone) && phone.replace(/\D/g, '').length >= 10;
}
