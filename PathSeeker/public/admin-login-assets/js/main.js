// Admin Dashboard Main JavaScript
class AdminDashboard {
    constructor() {
        this.currentUser = null;
        this.sidebarCollapsed = false;
        this.init();
    }

    init() {
        this.checkAuth();
        this.setupEventListeners();
        this.initializePage();
    }

    // Authentication Management
    checkAuth() {
        const user = sessionStorage.getItem('adminUser');
        if (!user && window.location.pathname !== '/login.html' && window.location.pathname !== '/') {
            // window.location.href = 'login.html';
            return true;
        }
        if (user) {
            this.currentUser = JSON.parse(user);
            this.updateUserInfo();
        }
        return true;
    }

    login(username, password) {
        // Simple authentication for demo - in real app, this would call an API
        if (username === 'admin' && password === '123') {
            const user = {
                id: 1,
                username: 'admin',
                role: 'Admin',
                name: 'Administrator'
            };
            sessionStorage.setItem('adminUser', JSON.stringify(user));
            this.currentUser = user;
            return true;
        }
        return false;
    }

    logout() {
        sessionStorage.removeItem('adminUser');
        window.location.href = 'login.html';
    }

    updateUserInfo() {
        const userNameEl = document.getElementById('userName');
        const userAvatarEl = document.getElementById('userAvatar');
        
        if (userNameEl && this.currentUser) {
            userNameEl.textContent = this.currentUser.name;
        }
        if (userAvatarEl && this.currentUser) {
            userAvatarEl.textContent = this.currentUser.name.charAt(0).toUpperCase();
        }
    }

    // Sidebar Management
    setupEventListeners() {
        // Sidebar toggle
        const sidebarToggle = document.getElementById('sidebarToggle');
        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', () => this.toggleSidebar());
        }

        // Logout button
        const logoutBtn = document.getElementById('logoutBtn');
        if (logoutBtn) {
            logoutBtn.addEventListener('click', () => this.logout());
        }

        // Navigation links
        this.setActiveNavLink();

        // Modal close buttons
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('modal-close') || e.target.classList.contains('modal')) {
                this.closeModal(e.target.closest('.modal'));
            }
        });

        // Form submissions
        document.addEventListener('submit', (e) => {
            if (e.target.classList.contains('ajax-form')) {
                e.preventDefault();
                this.handleFormSubmit(e.target);
            }
        });
    }

    toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('mainContent');
        
        if (sidebar && mainContent) {
            this.sidebarCollapsed = !this.sidebarCollapsed;
            
            if (this.sidebarCollapsed) {
                sidebar.classList.add('collapsed');
                mainContent.classList.add('expanded');
            } else {
                sidebar.classList.remove('collapsed');
                mainContent.classList.remove('expanded');
            }
        }
    }

    setActiveNavLink() {
        const currentPage = window.location.pathname.split('/').pop() || 'dashboard.html';
        const navLinks = document.querySelectorAll('.nav-link');
        
        navLinks.forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('href') === currentPage) {
                link.classList.add('active');
            }
        });
    }

    // API Helper Methods
    async apiCall(endpoint, method = 'GET', data = null) {
        const options = {
            method: method,
            headers: {
                'Content-Type': 'application/json',
            }
        };

        if (data) {
            options.body = JSON.stringify(data);
        }

        try {
            const response = await fetch(`tables/${endpoint}`, options);
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            if (method === 'DELETE') {
                return { success: true };
            }
            
            return await response.json();
        } catch (error) {
            console.error('API call failed:', error);
            this.showAlert('error', 'An error occurred. Please try again.');
            throw error;
        }
    }

    // CRUD Operations
    async loadTableData(tableName, page = 1, limit = 10, search = '') {
        let endpoint = `${tableName}?page=${page}&limit=${limit}`;
        if (search) {
            endpoint += `&search=${encodeURIComponent(search)}`;
        }
        return await this.apiCall(endpoint);
    }

    async createRecord(tableName, data) {
        return await this.apiCall(tableName, 'POST', data);
    }

    async updateRecord(tableName, id, data) {
        return await this.apiCall(`${tableName}/${id}`, 'PUT', data);
    }

    async deleteRecord(tableName, id) {
        return await this.apiCall(`${tableName}/${id}`, 'DELETE');
    }

    async getRecord(tableName, id) {
        return await this.apiCall(`${tableName}/${id}`);
    }

    // UI Helper Methods
    showAlert(type, message, duration = 5000) {
        const alertContainer = document.getElementById('alertContainer') || this.createAlertContainer();
        
        const alert = document.createElement('div');
        alert.className = `alert alert-${type}`;
        alert.innerHTML = `
            <i class="fas fa-${this.getAlertIcon(type)}"></i>
            <span>${message}</span>
        `;
        
        alertContainer.appendChild(alert);
        
        setTimeout(() => {
            alert.remove();
        }, duration);
    }

    createAlertContainer() {
        const container = document.createElement('div');
        container.id = 'alertContainer';
        container.style.cssText = 'position: fixed; top: 20px; right: 20px; z-index: 3000; max-width: 400px;';
        document.body.appendChild(container);
        return container;
    }

    getAlertIcon(type) {
        const icons = {
            'success': 'check-circle',
            'danger': 'exclamation-triangle',
            'warning': 'exclamation-circle',
            'info': 'info-circle'
        };
        return icons[type] || 'info-circle';
    }

    showModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.add('show');
            document.body.style.overflow = 'hidden';
        }
    }

    closeModal(modal) {
        if (typeof modal === 'string') {
            modal = document.getElementById(modal);
        }
        if (modal) {
            modal.classList.remove('show');
            document.body.style.overflow = '';
        }
    }

    // Form Handling
    async handleFormSubmit(form) {
        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());
        const action = form.dataset.action;
        const tableName = form.dataset.table;
        const recordId = form.dataset.recordId;

        try {
            this.showLoading(form);

            let result;
            if (action === 'create') {
                result = await this.createRecord(tableName, data);
                this.showAlert('success', 'Record created successfully!');
            } else if (action === 'update') {
                result = await this.updateRecord(tableName, recordId, data);
                this.showAlert('success', 'Record updated successfully!');
            }

            this.closeModal(form.closest('.modal'));
            form.reset();
            
            // Refresh the current page data
            if (window.currentPageManager && window.currentPageManager.loadData) {
                window.currentPageManager.loadData();
            }

        } catch (error) {
            this.showAlert('danger', 'Operation failed. Please try again.');
        } finally {
            this.hideLoading(form);
        }
    }

    showLoading(element) {
        const submitBtn = element.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="loading"></span> Processing...';
        }
    }

    hideLoading(element) {
        const submitBtn = element.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = submitBtn.dataset.originalText || 'Save';
        }
    }

    // Table Management
    renderTable(data, columns, actions = []) {
        const tbody = document.querySelector('#dataTable tbody');
        if (!tbody) return;

        tbody.innerHTML = '';

        if (data.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="${columns.length + (actions.length > 0 ? 1 : 0)}" class="text-center">
                        No data available
                    </td>
                </tr>
            `;
            return;
        }

        data.forEach(row => {
            const tr = document.createElement('tr');
            
            columns.forEach(col => {
                const td = document.createElement('td');
                if (col.render) {
                    td.innerHTML = col.render(row[col.key], row);
                } else {
                    td.textContent = row[col.key] || '';
                }
                tr.appendChild(td);
            });

            if (actions.length > 0) {
                const actionTd = document.createElement('td');
                actionTd.innerHTML = actions.map(action => 
                    `<button class="btn btn-sm btn-${action.class}" onclick="${action.onclick}('${row.id}')" title="${action.title}">
                        <i class="fas fa-${action.icon}"></i>
                    </button>`
                ).join(' ');
                tr.appendChild(actionTd);
            }

            tbody.appendChild(tr);
        });
    }

    // Pagination
    renderPagination(currentPage, totalPages, onPageChange) {
        const paginationEl = document.getElementById('pagination');
        if (!paginationEl) return;

        let html = '';
        
        // Previous button
        html += `<button ${currentPage <= 1 ? 'disabled' : ''} onclick="${onPageChange}(${currentPage - 1})">
            <i class="fas fa-chevron-left"></i>
        </button>`;

        // Page numbers
        let startPage = Math.max(1, currentPage - 2);
        let endPage = Math.min(totalPages, currentPage + 2);

        if (startPage > 1) {
            html += `<button onclick="${onPageChange}(1)">1</button>`;
            if (startPage > 2) {
                html += '<span>...</span>';
            }
        }

        for (let i = startPage; i <= endPage; i++) {
            html += `<button class="${i === currentPage ? 'active' : ''}" onclick="${onPageChange}(${i})">
                ${i}
            </button>`;
        }

        if (endPage < totalPages) {
            if (endPage < totalPages - 1) {
                html += '<span>...</span>';
            }
            html += `<button onclick="${onPageChange}(${totalPages})">${totalPages}</button>`;
        }

        // Next button
        html += `<button ${currentPage >= totalPages ? 'disabled' : ''} onclick="${onPageChange}(${currentPage + 1})">
            <i class="fas fa-chevron-right"></i>
        </button>`;

        paginationEl.innerHTML = html;
    }

    // Utility Methods
    formatDate(dateString) {
        if (!dateString) return '';
        const date = new Date(dateString);
        return date.toLocaleDateString() + ' ' + date.toLocaleTimeString();
    }

    formatCurrency(amount) {
        return new Intl.NumberFormat('en-US', {
            style: 'currency',
            currency: 'USD'
        }).format(amount);
    }

    initializePage() {
        // Set page title in breadcrumb
        const pageTitle = document.title.split(' - ')[0];
        const pageTitleEl = document.querySelector('.page-title span');
        if (pageTitleEl) {
            pageTitleEl.textContent = pageTitle;
        }
    }
}

// Initialize dashboard when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.dashboard = new AdminDashboard();
});

// Common utility functions
function confirmDelete(message = 'Are you sure you want to delete this record?') {
    return confirm(message);
}

function formatStatus(status) {
    const statusMap = {
        'active': 'success',
        'inactive': 'secondary',
        'paid': 'success',
        'pending': 'warning',
        'late': 'danger',
        'completed': 'success',
        'in_progress': 'info'
    };
    
    const badgeClass = statusMap[status.toLowerCase()] || 'secondary';
    return `<span class="badge badge-${badgeClass}">${status}</span>`;
}

function truncateText(text, length = 50) {
    if (!text) return '';
    return text.length > length ? text.substring(0, length) + '...' : text;
}