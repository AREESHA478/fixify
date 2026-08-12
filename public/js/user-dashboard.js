document.addEventListener('DOMContentLoaded', function() {
    // Navigation Logic
    const navTriggers = document.querySelectorAll('.ud-nav-item, .ud-nav-trigger, .ud-mobile-nav-item');
    const views = document.querySelectorAll('.ud-view');

    function switchView(targetId) {
        views.forEach(v => v.classList.remove('active'));
        navTriggers.forEach(t => t.classList.remove('active'));

        const targetView = document.getElementById(targetId);
        if (targetView) {
            targetView.classList.add('active');
            // Update all triggers pointing to this target
            document.querySelectorAll(`[data-target="${targetId}"]`).forEach(t => t.classList.add('active'));
        }
    }

    // Auto-switch view if hash or query param is present
    const currentHash = window.location.hash ? window.location.hash.replace('#', '') : '';
    const urlParams = new URLSearchParams(window.location.search);
    const viewParam = urlParams.get('view') || urlParams.get('tab');

    if (currentHash && document.getElementById(currentHash)) {
        switchView(currentHash);
    } else if (viewParam) {
        const targetId = viewParam.endsWith('-view') ? viewParam : (viewParam + '-view');
        if (document.getElementById(targetId)) {
            switchView(targetId);
        }
    }

    navTriggers.forEach(trigger => {
        trigger.addEventListener('click', function(e) {
            const target = this.getAttribute('data-target');
            if (target) {
                e.preventDefault();
                switchView(target);
                window.location.hash = target;
                
                // Close mobile menu if open
                const sidebar = document.getElementById('ud-sidebar');
                if (sidebar) sidebar.classList.remove('active');
                const overlay = document.getElementById('ud-overlay');
                if (overlay) overlay.classList.remove('active');
            }
        });
    });

    // Mobile Menu Toggle
    const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
    const sidebar = document.getElementById('ud-sidebar');
    const overlay = document.getElementById('ud-overlay');

    if (mobileMenuToggle && sidebar) {
        mobileMenuToggle.addEventListener('click', function() {
            sidebar.classList.add('active');
            if (overlay) overlay.classList.add('active');
        });
    }

    if (overlay) {
        overlay.addEventListener('click', function() {
            sidebar.classList.remove('active');
            overlay.classList.remove('active');
        });
    }

    // Notification Panel Toggle
    const notifToggle = document.getElementById('notif-toggle');
    const notifPanel = document.getElementById('ud-notif-panel');

    if (notifToggle && notifPanel) {
        notifToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            notifPanel.classList.toggle('active');
        });

        document.addEventListener('click', function(e) {
            if (!notifPanel.contains(e.target) && !notifToggle.contains(e.target)) {
                notifPanel.classList.remove('active');
            }
        });
    }

    // Review Modal Logic
    const reviewModal = document.getElementById('review-modal');
    const reviewBookingId = document.getElementById('review-booking-id');
    const reviewProviderText = document.getElementById('review-provider-text');
    
    if (reviewModal) {
        document.querySelectorAll('.open-review-modal').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const bookingId = this.getAttribute('data-booking-id');
                const providerName = this.getAttribute('data-provider-name');
                
                reviewBookingId.value = bookingId;
                reviewProviderText.textContent = `How was your experience with ${providerName}?`;
                reviewModal.classList.add('active');
            });
        });

        // Auto-open review modal if trigger_review is in URL
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('trigger_review')) {
            const bookingId = urlParams.get('booking_id');
            
            // Switch to booking detail view first
            switchView('booking-detail-view');

            // We need provider name, but for auto-trigger we can just say "the professional"
            // Or try to find the button that corresponds to this booking
            const btn = document.querySelector(`.open-review-modal[data-booking-id="${bookingId}"]`);
            if (btn) {
                btn.click();
            } else {
                reviewBookingId.value = bookingId;
                reviewProviderText.textContent = `How was your experience with the professional?`;
                reviewModal.classList.add('active');
            }
        }
    }

    // Clear Notifications
    const clearNotifBtn = document.getElementById('clear-notifications');
    if (clearNotifBtn) {
        clearNotifBtn.addEventListener('click', function() {
            fetch('/notifications/clear', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const panel = document.getElementById('ud-notif-panel');
                    const badge = document.querySelector('.ud-badge');
                    if (panel) panel.querySelector('div:nth-child(2)').innerHTML = `
                        <div style="padding: 40px 20px; text-align: center; color: var(--text-muted);">
                            <i class="fa-solid fa-bell-slash" style="font-size: 2rem; opacity: 0.3; margin-bottom: 10px; display: block;"></i>
                            <p style="margin: 0; font-size: 0.9rem;">No new notifications</p>
                        </div>
                    `;
                    if (badge) badge.textContent = '';
                    if (clearNotifBtn.parentElement) clearNotifBtn.parentElement.remove();
                    showToast('Notifications cleared', 'success');
                }
            });
        });
    }

    // Mobile Top Notification System & Toast Function
    let topNotifTimer = null;

    window.showTopNotification = function(titleOrMessage, messageOrType = '', type = 'info', duration = 4500) {
        let title = 'FIXIFY Update';
        let message = '';
        
        if (typeof messageOrType === 'string' && (messageOrType === 'success' || messageOrType === 'error' || messageOrType === 'info' || messageOrType === 'warning')) {
            type = messageOrType;
            message = titleOrMessage;
            title = type === 'success' ? 'Action Successful ✨' : (type === 'error' ? 'Notice ⚠️' : 'FIXIFY Notification 🔔');
        } else if (messageOrType) {
            title = titleOrMessage;
            message = messageOrType;
        } else {
            message = titleOrMessage;
        }

        const banner = document.getElementById('fixify-top-notification-banner');
        const titleEl = document.getElementById('top-notif-title-text');
        const bodyEl = document.getElementById('top-notif-body-text');
        const timeEl = document.getElementById('top-notif-time-text');

        if (!banner) {
            console.log(title, message);
            return;
        }

        if (titleEl) titleEl.textContent = title;
        if (bodyEl) bodyEl.textContent = message;
        if (timeEl) timeEl.textContent = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });

        banner.style.display = 'block';
        banner.classList.remove('top-notif-slide-out');
        banner.classList.add('top-notif-slide-in');

        if (topNotifTimer) clearTimeout(topNotifTimer);
        topNotifTimer = setTimeout(() => {
            window.hideTopNotification();
        }, duration);
    };

    window.hideTopNotification = function() {
        const banner = document.getElementById('fixify-top-notification-banner');
        if (!banner) return;
        banner.classList.remove('top-notif-slide-in');
        banner.classList.add('top-notif-slide-out');
        setTimeout(() => {
            banner.style.display = 'none';
        }, 300);
    };

    // Map showToast to showTopNotification
    window.showToast = function(message, type = 'info') {
        window.showTopNotification(message, type);
    };

    // Delete Account Modal functions
    window.openDeleteAccountModal = function() {
        const modal = document.getElementById('delete-account-modal');
        if (modal) {
            modal.style.display = 'flex';
            setTimeout(() => modal.classList.add('active'), 10);
        }
    };

    window.closeDeleteAccountModal = function() {
        const modal = document.getElementById('delete-account-modal');
        if (modal) {
            modal.classList.remove('active');
            setTimeout(() => modal.style.display = 'none', 300);
        }
    };

    window.executeAccountDeletion = function() {
        const btn = document.getElementById('confirm-delete-account-btn');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-1"></i> Deleting...';
        }

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

        fetch('/account/delete', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                window.showTopNotification('Account Deleted', 'Your account has been deleted successfully.', 'success', 3000);
                setTimeout(() => {
                    window.location.href = '/login';
                }, 1200);
            } else {
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = 'Yes, Delete';
                }
                window.showTopNotification('Error', data.message || 'Could not delete account.', 'error');
            }
        })
        .catch(err => {
            console.error('Error deleting account:', err);
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = 'Yes, Delete';
            }
            window.showTopNotification('Error', 'An error occurred while deleting your account.', 'error');
        });
    };

    // Messaging Logic
    window.sendMessage = function() {
        const bookingId = document.getElementById('current-booking-id')?.value;
        const input = document.getElementById('chat-input');
        const message = input?.value.trim();
        const container = document.getElementById('chat-messages-container');

        if (!bookingId || !message) return;

        fetch(`/bookings/${bookingId}/messages`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ message: message })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const msg = data.data;
                const time = new Date(msg.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', hour12: false });
                
                const msgHtml = `
                    <div class="ud-message user" style="padding: 10px 15px; max-width: 80%; border-radius: 12px; align-self: flex-end; background: var(--primary); color: white;">
                        ${msg.message}
                        <div style="font-size: 0.65rem; opacity: 0.7; margin-top: 4px; text-align: right;">${time}</div>
                    </div>
                `;
                
                if (container) {
                    // Remove "No messages yet" if it exists
                    const emptyMsg = container.querySelector('p');
                    if (emptyMsg && emptyMsg.textContent.includes('No messages yet')) emptyMsg.remove();
                    
                    container.insertAdjacentHTML('beforeend', msgHtml);
                    container.scrollTop = container.scrollHeight;
                }
                input.value = '';
            } else {
                showToast(data.message || 'Error sending message', 'error');
            }
        })
        .catch(err => {
            console.error('Error:', err);
            showToast('Failed to send message', 'error');
        });
    };

    // Chat Enter Key
    const chatInput = document.getElementById('chat-input');
    if (chatInput) {
        chatInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                sendMessage();
            }
        });
    }

    // Settings Inner Tab switching logic
    const settingsNavItems = document.querySelectorAll('.ud-settings-nav-item');
    const settingsSections = document.querySelectorAll('.ud-settings-section');

    settingsNavItems.forEach(item => {
        item.addEventListener('click', function() {
            settingsNavItems.forEach(i => i.classList.remove('active'));
            settingsSections.forEach(s => s.classList.remove('active'));

            this.classList.add('active');
            const sectionId = this.getAttribute('data-section');
            const targetSection = document.getElementById(sectionId);
            if (targetSection) {
                targetSection.classList.add('active');
            }
        });
    });

    // Profile photo instant preview logic
    const profileFileInput = document.getElementById('profile-file-input');
    const profilePreviewImg = document.getElementById('profile-preview-img');

    if (profileFileInput && profilePreviewImg) {
        profileFileInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                if (file.size > 2 * 1024 * 1024) {
                    showToast('Profile image size must not exceed 2MB', 'error');
                    this.value = '';
                    return;
                }
                const reader = new FileReader();
                reader.onload = function(e) {
                    profilePreviewImg.src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        });
    }

    // Notification Handling
    function formatBadgeDisplay(count) {
        const c = parseInt(count, 10) || 0;
        if (c <= 0) return '';
        if (c > 99) return '99+';
        return String(c);
    }
    window.formatBadgeDisplay = formatBadgeDisplay;

    function updateUnreadCount(count) {
        const display = formatBadgeDisplay(count);
        const badge = document.querySelector('.ud-badge');
        if (display) {
            if (!badge) {
                const newBadge = document.createElement('span');
                newBadge.className = 'ud-badge';
                newBadge.textContent = display;
                const toggle = document.getElementById('notif-toggle');
                if (toggle) toggle.appendChild(newBadge);
            } else {
                badge.textContent = display;
            }
        } else {
            if (badge) badge.textContent = '';
        }
    }
    window.updateUnreadCount = updateUnreadCount;

    // Mark single notification as read
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('mark-notif-read')) {
            const id = e.target.getAttribute('data-id');
            const notifItem = e.target.closest('.ud-notif-item');
            
            fetch(`/api/notifications/${id}/mark-read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    notifItem.style.opacity = '0.6';
                    e.target.remove();
                    fetch('/api/notifications')
                        .then(res => res.json())
                        .then(d => updateUnreadCount(d.unread_count));
                }
            });
        }
    });

    // Mark all as read
    const markAllReadBtn = document.getElementById('mark-all-read');
    if (markAllReadBtn) {
        markAllReadBtn.addEventListener('click', function() {
            fetch('/api/notifications/mark-all-read', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    document.querySelectorAll('.ud-notif-item').forEach(item => item.style.opacity = '0.6');
                    document.querySelectorAll('.mark-notif-read').forEach(btn => btn.remove());
                    if (markAllReadBtn.parentElement) markAllReadBtn.parentElement.remove();
                    updateUnreadCount(0);
                }
            });
        });
    }

    // Delete notification
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('delete-notif')) {
            const id = e.target.getAttribute('data-id');
            const notifItem = e.target.closest('.ud-notif-item');
            
            fetch(`/api/notifications/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    notifItem.remove();
                    updateUnreadCount(data.unread_count);
                }
            });
        }
    });

    // Initialize unread count
    updateUnreadCount(window.initialUnreadCount || 0);

    // Profile update form submission
    const userProfileForm = document.getElementById('user-profile-form');
    if (userProfileForm) {
        userProfileForm.addEventListener('submit', function(e) {
            e.preventDefault();
            e.stopPropagation();
            e.stopImmediatePropagation();
            const submitBtn = userProfileForm.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Saving...';
            }
            const formData = new FormData(userProfileForm);
            
            fetch(userProfileForm.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: formData,
            })
            .then(response => response.json())
            .then(data => {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                }
                if (data.success) {
                    showToast(data.message, 'success');
                    // Refresh same page immediately to reflect avatar/name changes — NEVER redirect elsewhere
                    location.reload();
                } else {
                    showToast(data.message || 'Failed to update profile.', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                }
                showToast('An error occurred. Please try again.', 'error');
            });
            return false;
        });
    }

    // Change password form submission
    const userChangePasswordForm = document.getElementById('user-change-password-form');
    if (userChangePasswordForm) {
        userChangePasswordForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(userChangePasswordForm);
            
            fetch(userChangePasswordForm.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: formData,
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message, 'success');
                    userChangePasswordForm.reset();
                } else {
                    showToast(data.message || 'Failed to update password.', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('An error occurred. Please try again.', 'error');
            });
        });
    }

    // Show toast for session success/error if exists
    const successMsg = document.querySelector('.session-success-msg');
    if (successMsg) showToast(successMsg.textContent, 'success');
    
    const errorMsg = document.querySelector('.session-error-msg');
    if (errorMsg) showToast(errorMsg.textContent, 'error');

    // Theme toggle handler
    const themeToggle = document.getElementById('theme-toggle');
    if (themeToggle) {
        themeToggle.addEventListener('change', function() {
            const isDark = this.checked;
            if (isDark) {
                document.body.classList.add('dark-mode');
            } else {
                document.body.classList.remove('dark-mode');
            }

            // Save preference to server
            fetch('/save-preferences', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    dark_theme: isDark
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showToast('Theme preference saved!', 'success');
                }
            })
            .catch(err => {
                console.error('Error saving theme preference:', err);
            });
        });
    }

    // Language select handler
    const languageSelect = document.getElementById('language-select');
    if (languageSelect) {
        languageSelect.addEventListener('change', function() {
            const language = this.value;
            if (typeof window.applyDashboardLanguage === 'function') {
                window.applyDashboardLanguage(language, true);
            }
        });
    }
});
