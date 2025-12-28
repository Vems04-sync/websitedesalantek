/**
 * Admin Panel JavaScript
 * Script untuk sidebar dan navigasi admin
 */

(function() {
    'use strict';

    // Sidebar Toggle
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.querySelector('.admin-sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    
    // Initialize sidebar state from localStorage
    const sidebarState = localStorage.getItem('sidebarCollapsed');
    if (sidebarState === 'true' && sidebar) {
        sidebar.classList.add('collapsed');
    }

    // Toggle sidebar
    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', function(e) {
            e.preventDefault();
            sidebar.classList.toggle('collapsed');
            
            // Save state to localStorage
            localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
            
            // Toggle overlay on mobile
            if (window.innerWidth <= 768) {
                if (!sidebarOverlay) {
                    createOverlay();
                }
                sidebar.classList.toggle('show');
                if (sidebarOverlay) {
                    sidebarOverlay.classList.toggle('show');
                }
            }
        });
    }

    // Create overlay for mobile
    function createOverlay() {
        const overlay = document.createElement('div');
        overlay.id = 'sidebarOverlay';
        overlay.className = 'sidebar-overlay';
        document.body.appendChild(overlay);
        
        overlay.addEventListener('click', function() {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        });
    }

    // Close sidebar on mobile when clicking outside
    if (window.innerWidth <= 768) {
        document.addEventListener('click', function(e) {
            if (sidebar && sidebar.classList.contains('show')) {
                if (!sidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
                    sidebar.classList.remove('show');
                    if (sidebarOverlay) {
                        sidebarOverlay.classList.remove('show');
                    }
                }
            }
        });
    }

    // Handle window resize
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768) {
            if (sidebar) {
                sidebar.classList.remove('show');
            }
            if (sidebarOverlay) {
                sidebarOverlay.classList.remove('show');
            }
        }
    });

    // Smooth scroll for sidebar navigation
    const navItems = document.querySelectorAll('.nav-item');
    navItems.forEach(item => {
        item.addEventListener('click', function() {
            // Close sidebar on mobile after navigation
            if (window.innerWidth <= 768 && sidebar) {
                setTimeout(() => {
                    sidebar.classList.remove('show');
                    if (sidebarOverlay) {
                        sidebarOverlay.classList.remove('show');
                    }
                }, 300);
            }
        });
    });

    // Update page title dynamically
    const pageTitle = document.getElementById('pageTitle');
    if (pageTitle) {
        const h2 = document.querySelector('h2');
        if (h2 && !pageTitle.textContent) {
            pageTitle.textContent = h2.textContent;
        }
    }

    // Add loading state to navigation links
    navItems.forEach(item => {
        item.addEventListener('click', function(e) {
            // Only add loading for internal links
            if (this.href && !this.href.includes('#')) {
                const originalText = this.innerHTML;
                this.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Loading...';
                
                // Reset after 2 seconds if page doesn't change
                setTimeout(() => {
                    if (this.innerHTML.includes('Loading')) {
                        this.innerHTML = originalText;
                    }
                }, 2000);
            }
        });
    });

})();

