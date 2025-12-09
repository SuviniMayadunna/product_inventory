/**
 * Main JavaScript File
 * Common utilities and functions
 */

// API Base URL
const API_BASE = '/api';

// Utility Functions
const Utils = {
    // Show toast notification
    showToast(message, type = 'success') {
        const toast = document.createElement('div');
        toast.className = `alert alert-${type} alert-dismissible fade show`;
        toast.role = 'alert';
        toast.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        let container = document.querySelector('.toast-container');
        if (!container) {
            container = document.createElement('div');
            container.className = 'toast-container';
            document.body.appendChild(container);
        }
        
        container.appendChild(toast);
        
        setTimeout(() => {
            toast.remove();
        }, 5000);
    },
    
    // Format currency
    formatCurrency(amount) {
        return new Intl.NumberFormat('en-US', {
            style: 'currency',
            currency: 'USD'
        }).format(amount);
    },
    
    // Format date
    formatDate(dateString) {
        return new Date(dateString).toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        });
    },
    
    // Show loading spinner
    showLoader() {
        const loader = document.createElement('div');
        loader.className = 'spinner-overlay';
        loader.id = 'global-loader';
        loader.innerHTML = '<div class="spinner-border text-light" role="status"></div>';
        document.body.appendChild(loader);
    },
    
    // Hide loading spinner
    hideLoader() {
        const loader = document.getElementById('global-loader');
        if (loader) {
            loader.remove();
        }
    },
    
    // Confirm dialog
    confirm(message) {
        return window.confirm(message);
    },
    
    // Validate form
    validateForm(formId) {
        const form = document.getElementById(formId);
        if (!form.checkValidity()) {
            form.classList.add('was-validated');
            return false;
        }
        return true;
    },
    
    // Get form data as object
    getFormData(formId) {
        const form = document.getElementById(formId);
        const formData = new FormData(form);
        const data = {};
        
        for (let [key, value] of formData.entries()) {
            data[key] = value;
        }
        
        return data;
    },
    
    // Reset form
    resetForm(formId) {
        const form = document.getElementById(formId);
        form.reset();
        form.classList.remove('was-validated');
    },
    
    // Debounce function
    debounce(func, wait) {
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
};

// API Helper
const API = {
    // Generic API call
    async call(endpoint, method = 'GET', data = null) {
        try {
            const options = {
                method: method,
                headers: {}
            };
            
            if (data) {
                if (data instanceof FormData) {
                    options.body = data;
                } else {
                    options.headers['Content-Type'] = 'application/json';
                    options.body = JSON.stringify(data);
                }
            }
            
            const response = await fetch(endpoint, options);
            const result = await response.json();
            
            return result;
        } catch (error) {
            console.error('API Error:', error);
            return { success: false, message: 'Network error occurred' };
        }
    },
    
    // Product APIs
    products: {
        getAll(filters = {}) {
            const params = new URLSearchParams(filters);
            return API.call(`${API_BASE}/products.php?action=list&${params}`);
        },
        
        getById(id) {
            return API.call(`${API_BASE}/products.php?action=get&id=${id}`);
        },
        
        create(formData) {
            return API.call(`${API_BASE}/products.php?action=create`, 'POST', formData);
        },
        
        update(formData) {
            return API.call(`${API_BASE}/products.php?action=update`, 'POST', formData);
        },
        
        delete(id) {
            const formData = new FormData();
            formData.append('id', id);
            return API.call(`${API_BASE}/products.php?action=delete`, 'POST', formData);
        },
        
        deleteImage(imageId) {
            const formData = new FormData();
            formData.append('image_id', imageId);
            return API.call(`${API_BASE}/products.php?action=delete_image`, 'POST', formData);
        },
        
        getCategories() {
            return API.call(`${API_BASE}/products.php?action=categories`);
        },
        
        getStats() {
            return API.call(`${API_BASE}/products.php?action=stats`);
        },
        
        exportCSV() {
            window.location.href = `${API_BASE}/products.php?action=export_csv`;
        }
    },
    
    // User APIs
    users: {
        register(data) {
            const formData = new FormData();
            for (let key in data) {
                formData.append(key, data[key]);
            }
            return API.call(`${API_BASE}/users.php?action=register`, 'POST', formData);
        },
        
        login(email, password, rememberMe = false) {
            const formData = new FormData();
            formData.append('email', email);
            formData.append('password', password);
            if (rememberMe) {
                formData.append('remember_me', '1');
            }
            return API.call(`${API_BASE}/users.php?action=login`, 'POST', formData);
        },
        
        logout() {
            return API.call(`${API_BASE}/users.php?action=logout`);
        },
        
        getProfile() {
            return API.call(`${API_BASE}/users.php?action=profile`);
        },
        
        updateProfile(formData) {
            return API.call(`${API_BASE}/users.php?action=update_profile`, 'POST', formData);
        },
        
        changePassword(currentPassword, newPassword, confirmPassword) {
            const formData = new FormData();
            formData.append('current_password', currentPassword);
            formData.append('new_password', newPassword);
            formData.append('confirm_password', confirmPassword);
            return API.call(`${API_BASE}/users.php?action=change_password`, 'POST', formData);
        },
        
        checkSession() {
            return API.call(`${API_BASE}/users.php?action=check_session`);
        }
    }
};

// Dark Mode Toggle
const DarkMode = {
    init() {
        const darkModeToggle = document.getElementById('darkModeToggle');
        const isDarkMode = localStorage.getItem('darkMode') === 'true';
        
        if (isDarkMode) {
            document.body.classList.add('dark-mode');
            if (darkModeToggle) {
                darkModeToggle.checked = true;
            }
        }
        
        if (darkModeToggle) {
            darkModeToggle.addEventListener('change', () => {
                const isDark = darkModeToggle.checked;
                if (isDark) {
                    document.body.classList.add('dark-mode');
                } else {
                    document.body.classList.remove('dark-mode');
                }
                localStorage.setItem('darkMode', isDark);
            });
        }
    }
};

// Image Upload Handler
const ImageUpload = {
    previewImages(input, previewContainer) {
        const container = document.getElementById(previewContainer);
        container.innerHTML = '';
        
        if (input.files) {
            Array.from(input.files).forEach((file, index) => {
                const reader = new FileReader();
                
                reader.onload = (e) => {
                    const preview = document.createElement('div');
                    preview.className = 'image-preview';
                    preview.innerHTML = `
                        <img src="${e.target.result}" alt="Preview">
                        <button type="button" class="remove-image" onclick="ImageUpload.removePreview(this)">
                            <i class="bi bi-x"></i>
                        </button>
                    `;
                    container.appendChild(preview);
                };
                
                reader.readAsDataURL(file);
            });
        }
    },
    
    removePreview(button) {
        button.closest('.image-preview').remove();
    },
    
    setupDragDrop(dropZone, fileInput) {
        const zone = document.getElementById(dropZone);
        const input = document.getElementById(fileInput);
        
        if (!zone || !input) return;
        
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            zone.addEventListener(eventName, preventDefaults, false);
        });
        
        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }
        
        ['dragenter', 'dragover'].forEach(eventName => {
            zone.addEventListener(eventName, () => {
                zone.classList.add('dragover');
            }, false);
        });
        
        ['dragleave', 'drop'].forEach(eventName => {
            zone.addEventListener(eventName, () => {
                zone.classList.remove('dragover');
            }, false);
        });
        
        zone.addEventListener('drop', (e) => {
            const dt = e.dataTransfer;
            const files = dt.files;
            input.files = files;
            
            // Trigger change event
            const event = new Event('change', { bubbles: true });
            input.dispatchEvent(event);
        }, false);
    }
};

// Form Validation
const FormValidator = {
    validateEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    },
    
    validatePassword(password) {
        return password.length >= 6;
    },
    
    validateRequired(value) {
        return value.trim() !== '';
    },
    
    validateNumber(value) {
        return !isNaN(value) && parseFloat(value) >= 0;
    }
};

// Sidebar Toggle Functionality
const Sidebar = {
    init() {
        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebarClose = document.getElementById('sidebarClose');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        
        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', () => {
                sidebar.classList.add('active');
                sidebarOverlay.classList.add('active');
            });
        }
        
        if (sidebarClose) {
            sidebarClose.addEventListener('click', () => {
                sidebar.classList.remove('active');
                sidebarOverlay.classList.remove('active');
            });
        }
        
        if (sidebarOverlay) {
            sidebarOverlay.addEventListener('click', () => {
                sidebar.classList.remove('active');
                sidebarOverlay.classList.remove('active');
            });
        }
    }
};

// Logout Functionality
const Logout = {
    init() {
        const logoutBtn = document.getElementById('logoutBtn');
        if (logoutBtn) {
            logoutBtn.addEventListener('click', async (e) => {
                e.preventDefault();
                
                if (Utils.confirm('Are you sure you want to logout?')) {
                    Utils.showLoader();
                    const result = await API.users.logout();
                    Utils.hideLoader();
                    
                    if (result.success) {
                        window.location.href = 'login.php';
                    } else {
                        Utils.showToast(result.message || 'Logout failed', 'danger');
                    }
                }
            });
        }
    }
};

// Initialize dark mode on page load
document.addEventListener('DOMContentLoaded', () => {
    DarkMode.init();
    Sidebar.init();
    Logout.init();
});
