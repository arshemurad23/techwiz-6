// Admin Dashboard JavaScript

class AdminDashboard {
  constructor() {
    this.sidebar = document.querySelector('.sidebar');
    this.sidebarToggle = document.querySelector('.sidebar-toggle');
    this.currentPage = this.getCurrentPage();
    this.init();
  }

  init() {
    this.setupSidebarToggle();
    this.setupNavigation();
    this.setupModals();
    this.setupTables();
    this.setupForms();
    this.updateActiveNavItem();
  }

  getCurrentPage() {
    const path = window.location.pathname;
    return path.substring(path.lastIndexOf('/') + 1) || 'index.html';
  }

  setupSidebarToggle() {
    if (this.sidebarToggle) {
      this.sidebarToggle.addEventListener('click', () => {
        this.sidebar.classList.toggle('collapsed');
        this.saveColumnState();
      });
    }

    // Load saved sidebar state
    const isCollapsed = localStorage.getItem('sidebar-collapsed') === 'true';
    if (isCollapsed) {
      this.sidebar.classList.add('collapsed');
    }
  }

  saveColumnState() {
    const isCollapsed = this.sidebar.classList.contains('collapsed');
    localStorage.setItem('sidebar-collapsed', isCollapsed);
  }

  setupNavigation() {
    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
      link.addEventListener('click', (e) => {
        // Remove active class from all links
        navLinks.forEach(l => l.classList.remove('active'));
        // Add active class to clicked link
        e.target.classList.add('active');
      });
    });
  }

  updateActiveNavItem() {
    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
      const href = link.getAttribute('href');
      if (href && href.includes(this.currentPage)) {
        link.classList.add('active');
      }
    });
  }

  setupModals() {
    // Close modal when clicking outside
    document.addEventListener('click', (e) => {
      if (e.target.classList.contains('modal')) {
        this.closeModal(e.target);
      }
    });

    // Close modal buttons
    document.addEventListener('click', (e) => {
      if (e.target.classList.contains('modal-close') || e.target.closest('.modal-close')) {
        const modal = e.target.closest('.modal');
        this.closeModal(modal);
      }
    });

    // Escape key to close modal
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        const openModal = document.querySelector('.modal.show');
        if (openModal) {
          this.closeModal(openModal);
        }
      }
    });
  }

  showModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
      modal.classList.add('show');
      document.body.style.overflow = 'hidden';
    }
  }

  closeModal(modal) {
    if (modal) {
      modal.classList.remove('show');
      document.body.style.overflow = '';
    }
  }

  setupTables() {
    // Setup delete confirmation
    document.addEventListener('click', (e) => {
      if (e.target.classList.contains('btn-delete') || e.target.closest('.btn-delete')) {
        e.preventDefault();
        this.showDeleteConfirmation(e.target);
      }
    });

    // Setup table sorting (basic)
    document.addEventListener('click', (e) => {
      if (e.target.classList.contains('sortable')) {
        this.sortTable(e.target);
      }
    });
  }

  showDeleteConfirmation(button) {
    const item = button.dataset.item || 'item';
    const id = button.dataset.id || '';
    
    if (confirm(`Are you sure you want to delete this ${item}? This action cannot be undone.`)) {
      this.deleteItem(button, id);
    }
  }

  deleteItem(button, id) {
    // Get the table row
    const row = button.closest('tr');
    if (row) {
      // Add fade out animation
      row.style.transition = 'opacity 0.3s ease';
      row.style.opacity = '0';
      
      // Remove after animation
      setTimeout(() => {
        row.remove();
        this.showToast('Item deleted successfully', 'success');
      }, 300);
    }
  }

  sortTable(header) {
    const table = header.closest('table');
    const tbody = table.querySelector('tbody');
    const rows = Array.from(tbody.querySelectorAll('tr'));
    const columnIndex = Array.from(header.parentNode.children).indexOf(header);
    const isAscending = !header.classList.contains('sort-asc');

    // Sort rows
    rows.sort((a, b) => {
      const aText = a.cells[columnIndex].textContent.trim();
      const bText = b.cells[columnIndex].textContent.trim();
      
      if (isAscending) {
        return aText.localeCompare(bText, undefined, { numeric: true });
      } else {
        return bText.localeCompare(aText, undefined, { numeric: true });
      }
    });

    // Update header classes
    header.parentNode.querySelectorAll('th').forEach(th => {
      th.classList.remove('sort-asc', 'sort-desc');
    });
    header.classList.add(isAscending ? 'sort-asc' : 'sort-desc');

    // Reorder rows in DOM
    rows.forEach(row => tbody.appendChild(row));
  }

  setupForms() {
    // Form validation
    document.addEventListener('submit', (e) => {
      const form = e.target;
      if (form.classList.contains('needs-validation')) {
        if (!this.validateForm(form)) {
          e.preventDefault();
          e.stopPropagation();
        }
      }
    });

    // Auto-resize textareas
    document.addEventListener('input', (e) => {
      if (e.target.tagName === 'TEXTAREA') {
        e.target.style.height = 'auto';
        e.target.style.height = e.target.scrollHeight + 'px';
      }
    });
  }

  validateForm(form) {
    let isValid = true;
    const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
    
    inputs.forEach(input => {
      if (!input.value.trim()) {
        this.showFieldError(input, 'This field is required');
        isValid = false;
      } else {
        this.clearFieldError(input);
      }
    });

    return isValid;
  }

  showFieldError(field, message) {
    this.clearFieldError(field);
    field.classList.add('is-invalid');
    
    const errorDiv = document.createElement('div');
    errorDiv.className = 'invalid-feedback';
    errorDiv.textContent = message;
    field.parentNode.appendChild(errorDiv);
  }

  clearFieldError(field) {
    field.classList.remove('is-invalid');
    const existingError = field.parentNode.querySelector('.invalid-feedback');
    if (existingError) {
      existingError.remove();
    }
  }

  showToast(message, type = 'info') {
    // Create toast container if it doesn't exist
    let container = document.querySelector('.toast-container');
    if (!container) {
      container = document.createElement('div');
      container.className = 'toast-container';
      container.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 3000;
      `;
      document.body.appendChild(container);
    }

    // Create toast
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.style.cssText = `
      background: white;
      border-left: 4px solid var(--color-${type === 'success' ? 'success' : type === 'error' ? 'danger' : 'info'});
      padding: 1rem 1.5rem;
      margin-bottom: 0.5rem;
      border-radius: 0.5rem;
      box-shadow: var(--shadow-lg);
      animation: slideInRight 0.3s ease;
      max-width: 300px;
    `;
    toast.textContent = message;

    container.appendChild(toast);

    // Auto remove after 3 seconds
    setTimeout(() => {
      toast.style.animation = 'slideOutRight 0.3s ease';
      setTimeout(() => {
        if (toast.parentNode) {
          toast.parentNode.removeChild(toast);
        }
      }, 300);
    }, 3000);
  }

  // Chart helpers
  initChart(canvasId, config) {
    const ctx = document.getElementById(canvasId);
    if (ctx && typeof Chart !== 'undefined') {
      return new Chart(ctx, config);
    }
  }

  // Sample data generators
  generateSampleData() {
    return {
      userRegistrations: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        data: [120, 150, 180, 220, 260, 290]
      },
      careerPopularity: {
        labels: ['Software Engineer', 'Data Scientist', 'Product Manager', 'UX Designer', 'DevOps'],
        data: [35, 25, 20, 12, 8]
      },
      feedbackTypes: {
        labels: ['Suggestions', 'Bug Reports', 'Queries', 'Compliments'],
        data: [40, 25, 20, 15]
      }
    };
  }
}

// Utility functions
function formatDate(date) {
  return new Date(date).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric'
  });
}

function formatNumber(num) {
  return new Intl.NumberFormat().format(num);
}

function truncateText(text, length = 50) {
  return text.length > length ? text.substring(0, length) + '...' : text;
}

// Initialize dashboard when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
  window.dashboard = new AdminDashboard();
});

// Add CSS animations
const style = document.createElement('style');
style.textContent = `
  @keyframes slideInRight {
    from {
      transform: translateX(100%);
      opacity: 0;
    }
    to {
      transform: translateX(0);
      opacity: 1;
    }
  }
  
  @keyframes slideOutRight {
    from {
      transform: translateX(0);
      opacity: 1;
    }
    to {
      transform: translateX(100%);
      opacity: 0;
    }
  }
  
  .is-invalid {
    border-color: var(--color-danger) !important;
  }
  
  .invalid-feedback {
    color: var(--color-danger);
    font-size: 0.75rem;
    margin-top: 0.25rem;
  }
  
  .sortable {
    cursor: pointer;
    user-select: none;
    position: relative;
  }
  
  .sortable:hover {
    background-color: var(--color-border-light);
  }
  
  .sortable::after {
    content: '↕';
    opacity: 0.5;
    margin-left: 0.5rem;
  }
  
  .sortable.sort-asc::after {
    content: '↑';
    opacity: 1;
  }
  
  .sortable.sort-desc::after {
    content: '↓';
    opacity: 1;
  }
`;
document.head.appendChild(style);