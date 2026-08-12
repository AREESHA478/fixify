function showToast(message, type = 'info') {
    const toast = document.createElement('div');
    let bgColor = '#3b82f6';
    let icon = 'fa-circle-info';
    
    if (type === 'success') { bgColor = '#22c55e'; icon = 'fa-circle-check'; }
    if (type === 'error') { bgColor = '#ef4444'; icon = 'fa-circle-xmark'; }
    if (type === 'warning') { bgColor = '#f59e0b'; icon = 'fa-triangle-exclamation'; }
    
    toast.style.cssText = `
        position: fixed;
        top: 100px;
        right: 20px;
        background: ${bgColor};
        color: white;
        padding: 16px 24px;
        border-radius: 12px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        display: flex;
        align-items: center;
        gap: 12px;
        z-index: 9999;
        animation: slideInRight 0.3s ease;
    `;
    
    toast.innerHTML = `
        <i class="fas ${icon}"></i>
        <span style="font-weight: 500;">${message}</span>
    `;
    
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.style.animation = 'slideOutRight 0.3s ease';
        setTimeout(() => toast.remove(), 300);
    }, 4000);
}
window.showToast = showToast;

const style = document.createElement('style');
style.textContent = `
    @keyframes slideInRight {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideOutRight {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }
`;
document.head.appendChild(style);

document.addEventListener('DOMContentLoaded', () => {

    // ----------------------------------------------------
    // HELPER: CUSTOM MODALS (Replaces Alert/Prompt)
    // ----------------------------------------------------
    const showCustomModal = (title, message, type = 'info', onConfirm = null, showCancel = false) => {
        const modal = document.createElement('div');
        modal.className = 'modal-overlay';
        let icon = '<i class="fa-solid fa-circle-info"></i>';
        let color = '#3b82f6';

        if (type === 'success') { icon = '<i class="fa-solid fa-circle-check"></i>'; color = '#22c55e'; }
        if (type === 'error') { icon = '<i class="fa-solid fa-circle-xmark"></i>'; color = '#ef4444'; }
        if (type === 'warning') { icon = '<i class="fa-solid fa-triangle-exclamation"></i>'; color = '#f59e0b'; }

        modal.innerHTML = `
            <div class="modal-card" style="animation: slideUp 0.3s ease;">
                <div style="font-size: 3rem; color: ${color}; margin-bottom: 15px;">${icon}</div>
                <h3 style="margin-bottom: 10px; color: #1e293b;">${title}</h3>
                <p style="color: #64748b; margin-bottom: 25px;">${message}</p>
                <div class="modal-actions">
                    ${showCancel ? `<button class="btn-modal cancel">Cancel</button>` : ''}
                    <button class="btn-modal confirm" style="background: ${color}; color: white;">OK</button>
                </div>
            </div>
        `;
        document.body.appendChild(modal);

        const confirmBtn = modal.querySelector('.confirm');
        const cancelBtn = modal.querySelector('.cancel');

        confirmBtn.addEventListener('click', () => {
            modal.remove();
            if (onConfirm) onConfirm();
        });

        if (cancelBtn) {
            cancelBtn.addEventListener('click', () => modal.remove());
        }
    };

    window.showCustomModal = showCustomModal; // Export to global

    const showInputModal = (title, message, placeholder, onConfirm) => {
        const modal = document.createElement('div');
        modal.className = 'modal-overlay';
        modal.innerHTML = `
            <div class="modal-card" style="animation: slideUp 0.3s ease;">
                <h3 style="margin-bottom: 10px; color: #1e293b;">${title}</h3>
                <p style="color: #64748b; margin-bottom: 15px;">${message}</p>
                <input type="number" class="form-control modal-input" placeholder="${placeholder}" style="margin-bottom: 20px;">
                <div class="modal-actions">
                    <button class="btn-modal cancel">Cancel</button>
                    <button class="btn-modal confirm" style="background: var(--primary-color); color: var(--secondary-color);">Submit</button>
                </div>
            </div>
        `;
        document.body.appendChild(modal);

        const input = modal.querySelector('.modal-input');
        input.focus();

        modal.querySelector('.confirm').addEventListener('click', () => {
            const val = input.value;
            if (val) { modal.remove(); onConfirm(val); }
        });
        modal.querySelector('.cancel').addEventListener('click', () => modal.remove());
    };

    // ----------------------------------------------------
    // 0. Navbar Auth State & Logout Logic
    // ----------------------------------------------------
    // Handle Logout clicks globally
    document.querySelectorAll('.logout-link').forEach(link => {
        link.addEventListener('click', () => {
            localStorage.removeItem('fixify_user_name');
            localStorage.removeItem('fixify_provider_name');
            localStorage.removeItem('fixify_current_email');
        });
    });

    // ----------------------------------------------------
    // 1. Navigation & Hamburger Toggle
    // ----------------------------------------------------
    const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
    const mobileMenuDrawer = document.getElementById('mobile-menu-drawer');
    if (mobileMenuToggle && mobileMenuDrawer) {
        mobileMenuToggle.addEventListener('click', () => {
            mobileMenuDrawer.classList.toggle('hidden');
            const icon = mobileMenuToggle.querySelector('i');
            if (icon) {
                if (mobileMenuDrawer.classList.contains('hidden')) {
                    icon.className = 'fa-solid fa-bars text-2xl';
                } else {
                    icon.className = 'fa-solid fa-xmark text-2xl';
                }
            }
        });
    }

    const hamburger = document.querySelector('.hamburger');
    const navLinks = document.querySelector('.nav-links');

    if (hamburger) {
        hamburger.addEventListener('click', () => {
            if (navLinks) {
                navLinks.style.display = navLinks.style.display === 'flex' ? 'none' : 'flex';
                if (navLinks.style.display === 'flex') {
                    navLinks.style.flexDirection = 'column';
                    navLinks.style.position = 'absolute';
                    navLinks.style.top = '70px';
                    navLinks.style.left = '0';
                    navLinks.style.width = '100%';
                    navLinks.style.background = 'rgba(15, 23, 42, 0.98)';
                    navLinks.style.padding = '20px';
                    navLinks.style.textAlign = 'center';
                }
            }
        });
    }

    // Smooth Scrolling for Anchors
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            
            // If it's just "#" or empty, don't do anything or handle as scroll to top
            if (href === "#") {
                e.preventDefault();
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
                return;
            }

            // For other IDs, try to find the element
            try {
                const target = document.querySelector(href);
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                    // Close menu on mobile click
                    if (window.innerWidth < 992 && navLinks) {
                        navLinks.style.display = 'none';
                    }
                }
            } catch (err) {
                // If querySelector fails (e.g. invalid ID), just let default browser behavior happen
                console.warn('Invalid selector:', href);
            }
        });
    });

    // ----------------------------------------------------
    // 2. Scroll Animations (Intersection Observer)
    // ----------------------------------------------------
    const revealElements = document.querySelectorAll('.reveal');

    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
                revealObserver.unobserve(entry.target); // Only animate once
            }
        });
    }, {
        threshold: 0.15,
        rootMargin: "0px 0px -50px 0px"
    });

    revealElements.forEach(el => revealObserver.observe(el));

    // ----------------------------------------------------
    // 3. Counter Animation (Stats)
    // ----------------------------------------------------
    const counters = document.querySelectorAll('.counter');

    const counterObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const counter = entry.target;
                const target = +counter.getAttribute('data-target');
                const duration = 2000; // ms
                const increment = target / (duration / 16); // 60fps

                let current = 0;
                const updateCounter = () => {
                    current += increment;
                    if (current < target) {
                        counter.innerText = Math.ceil(current);
                        requestAnimationFrame(updateCounter);
                    } else {
                        counter.innerText = target + (target > 100 ? '+' : '');
                    }
                };
                updateCounter();
                observer.unobserve(counter);
            }
        });
    });

    counters.forEach(counter => counterObserver.observe(counter));

    // ----------------------------------------------------
    // 4. Accordion Logic
    // ----------------------------------------------------
    const accordions = document.querySelectorAll('.accordion-item');
    accordions.forEach(item => {
        const header = item.querySelector('.accordion-header');
        if (header) {
            header.addEventListener('click', () => {
                // Close others
                accordions.forEach(otherItem => {
                    if (otherItem !== item) otherItem.classList.remove('active');
                });
                // Toggle current
                item.classList.toggle('active');
            });
        }
    });

    // ----------------------------------------------------
    // 16. CLOSE AUTH BUTTON (Redirect Back)
    // ----------------------------------------------------
    const closeAuthBtn = document.getElementById('close-auth');
    if (closeAuthBtn) {
        closeAuthBtn.addEventListener('click', (e) => {
            e.preventDefault();
            // Try to go back if there is a history, otherwise go home
            if (window.history.length > 1 && document.referrer.indexOf(window.location.host) !== -1) {
                window.history.back();
            } else {
                window.location.href = '/';
            }
        });
    }
});

// Additional: Filters for Services/Workers pages
document.addEventListener('DOMContentLoaded', () => {
    const filterBar = document.querySelector('.filter-bar');
    if (!filterBar) return;

    const tags = filterBar.querySelectorAll('.tag');
    const searchInput = filterBar.querySelector('.search-input');
    const servicesGrid = document.querySelector('.services-grid');
    const workersGrid = document.querySelector('.workers-grid');

    const getActiveCategory = () => {
        const active = filterBar.querySelector('.tag.active');
        const text = active ? active.textContent.trim().toLowerCase() : '';
        return text === 'all' ? '' : text;
    };

    const filterServices = () => {
        if (!servicesGrid) return;
        const q = (searchInput && searchInput.value || '').trim().toLowerCase();
        const cat = getActiveCategory();
        servicesGrid.querySelectorAll('.service-card').forEach(card => {
            const titleEl = card.querySelector('h3');
            const descEl = card.querySelector('p');
            const title = titleEl ? titleEl.textContent.trim().toLowerCase() : '';
            const desc = descEl ? descEl.textContent.trim().toLowerCase() : '';
            const datasetCat = (card.dataset.category || '').toLowerCase();
            const catMatch = !cat || datasetCat.includes(cat);
            const searchMatch = !q || title.includes(q) || desc.includes(q);
            card.style.display = (catMatch && searchMatch) ? '' : 'none';
        });
    };

    const filterWorkers = () => {
        if (!workersGrid) return;
        const q = (searchInput && searchInput.value || '').trim().toLowerCase();
        const cat = getActiveCategory();
        workersGrid.querySelectorAll('.worker-card').forEach(card => {
            const nameEl = card.querySelector('.worker-info h3');
            const profEl = card.querySelector('.worker-info p');
            const name = nameEl ? nameEl.textContent.trim().toLowerCase() : '';
            const prof = profEl ? profEl.textContent.trim().toLowerCase() : '';
            const datasetCat = (card.dataset.category || '').toLowerCase();
            const searchMatch = !q || name.includes(q) || prof.includes(q);
            const catMatch = !cat || datasetCat.includes(cat);
            card.style.display = (catMatch && searchMatch) ? '' : 'none';
        });
    };

    const runFilters = () => {
        filterServices();
        filterWorkers();
    };

    tags.forEach(tag => {
        tag.addEventListener('click', () => {
            tags.forEach(t => t.classList.remove('active'));
            tag.classList.add('active');
            runFilters();
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', runFilters);
    }

    runFilters();
});
