// Main JavaScript file for Legal Aid Portal

// Check authentication status on page load
document.addEventListener('DOMContentLoaded', function() {
    checkAuthAndUpdateUI();
    loadComponents();
});

// Check authentication and update UI accordingly
function checkAuthAndUpdateUI() {
    const isLoggedIn = localStorage.getItem('isLoggedIn');
    const userRole = localStorage.getItem('userRole');
    const authButtons = document.getElementById('authButtons');
    
    if (authButtons) {
        if (isLoggedIn === 'true') {
            const dashboardLink = userRole === 'admin' ? 'admin.html' : 'dashboard.html';
            authButtons.innerHTML = `
                <a href="${dashboardLink}" class="btn-dashboard">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <button onclick="logout()" class="btn-logout">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            `;
        } else {
            authButtons.innerHTML = `
                <a href="login.html" class="btn-login">Login</a>
                <a href="register.html" class="btn-register">Register</a>
            `;
        }
    }
    
    // Protect routes
    protectRoutes();
}

// Protect sensitive routes
function protectRoutes() {
    const currentPage = window.location.pathname.split('/').pop();
    const protectedPages = ['dashboard.html', 'admin.html', 'tracker.html', 'chatbot.html'];
    const isLoggedIn = localStorage.getItem('isLoggedIn');
    const userRole = localStorage.getItem('userRole');
    
    if (protectedPages.includes(currentPage) && isLoggedIn !== 'true') {
        window.location.href = 'login.html';
    }
    
    // Admin route protection
    if (currentPage === 'admin.html' && userRole !== 'admin') {
        alert('Access denied. Admin privileges required.');
        window.location.href = 'dashboard.html';
    }
}

// Load reusable components
function loadComponents() {
    // Load navbar if element exists
    const navbarPlaceholder = document.getElementById('navbar');
    if (navbarPlaceholder) {
        fetch('components/navbar.html')
            .then(response => response.text())
            .then(data => {
                navbarPlaceholder.innerHTML = data;
                checkAuthAndUpdateUI();
            })
            .catch(error => console.error('Error loading navbar:', error));
    }
    
    // Load footer if element exists
    const footerPlaceholder = document.getElementById('footer');
    if (footerPlaceholder) {
        fetch('components/footer.html')
            .then(response => response.text())
            .then(data => {
                footerPlaceholder.innerHTML = data;
            })
            .catch(error => console.error('Error loading footer:', error));
    }
}

// Global logout function
window.logout = function() {
    localStorage.removeItem('isLoggedIn');
    localStorage.removeItem('userRole');
    localStorage.removeItem('userEmail');
    localStorage.removeItem('userData');
    localStorage.removeItem('userName');
    window.location.href = 'index.html';
};

// Helper function to show notifications
function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <div class="notification-content">
            <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i>
            <span>${message}</span>
        </div>
    `;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.classList.add('show');
    }, 100);
    
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => {
            notification.remove();
        }, 300);
    }, 3000);
}

// Add loading spinner
function showLoading(element) {
    const loader = document.createElement('div');
    loader.className = 'loading-spinner';
    loader.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
    element.appendChild(loader);
    return loader;
}

function hideLoading(loader) {
    if (loader) loader.remove();
}

// Form validation helper
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function validatePassword(password) {
    return password.length >= 6;
}

// API call helper (mock for now, replace with actual API)
async function apiCall(endpoint, method = 'GET', data = null) {
    // Mock API - replace with actual API endpoint
    const baseUrl = 'https://your-api.com/api';
    
    const options = {
        method: method,
        headers: {
            'Content-Type': 'application/json',
            'Authorization': `Bearer ${localStorage.getItem('token')}`
        }
    };
    
    if (data) {
        options.body = JSON.stringify(data);
    }
    
    try {
        const response = await fetch(`${baseUrl}${endpoint}`, options);
        const result = await response.json();
        
        if (!response.ok) {
            throw new Error(result.message || 'Something went wrong');
        }
        
        return result;
    } catch (error) {
        console.error('API Error:', error);
        showNotification(error.message, 'error');
        throw error;
    }
}

// Export functions for use in other files
window.showNotification = showNotification;
window.validateEmail = validateEmail;
window.validatePassword = validatePassword;
window.apiCall = apiCall;