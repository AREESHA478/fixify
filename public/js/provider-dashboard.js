document.addEventListener('DOMContentLoaded', function () {
    // Animate Progress Bars
    function animateProgressBars() {
        const progressBars = document.querySelectorAll('.pd-progress-fill');
        progressBars.forEach(bar => {
            const width = bar.getAttribute('data-width');
            if (width) {
                setTimeout(() => {
                    bar.style.width = width + '%';
                }, 200);
            }
        });
    }

    // Call it on load
    animateProgressBars();

    // Password Change Form Submission
    const passwordForm = document.querySelector('form[action*="password.change"]');
    if (passwordForm) {
        passwordForm.addEventListener('submit', async function (e) {
            e.preventDefault();
            const formData = new FormData(this);

            try {
                const response = await fetch(this.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    showToast(data.message, 'success');
                    this.reset();
                } else {
                    showToast(data.message, 'error');
                }
            } catch (error) {
                console.error('Error changing password:', error);
                showToast('Failed to change password.', 'error');
            }
        });
    }

    // Legacy Password Change Form Submission
    const passwordFormLegacy = document.querySelector('form[action*="change-password"]');
    if (passwordFormLegacy) {
        passwordFormLegacy.addEventListener('submit', function (e) {
            e.preventDefault();
            const formData = new FormData(this);

            fetch(this.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: formData
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        showToast(data.message, 'success');
                        // Reset form
                        passwordFormLegacy.reset();
                    } else {
                        showToast(data.message || 'Failed to change password', 'error');
                    }
                })
                .catch(err => {
                    console.error('Error:', err);
                    showToast('Failed to change password', 'error');
                });
        });
    }

    // Theme toggle handler (exact like user dashboard)
    const providerDarkToggle = document.getElementById('provider-dark-toggle');
    if (providerDarkToggle) {
        providerDarkToggle.addEventListener('change', function () {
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

    // Language select handler (exact like user dashboard)
    const providerLanguageSelect = document.getElementById('provider-language-select');
    if (providerLanguageSelect) {
        providerLanguageSelect.addEventListener('change', function () {
            const language = this.value;
            if (typeof window.applyDashboardLanguage === 'function') {
                window.applyDashboardLanguage(language, true);
            }
        });
    }

    // Service Request Form Submission
    const serviceRequestForm = document.getElementById('service-request-form');
    if (serviceRequestForm) {
        serviceRequestForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const formData = new FormData(this);
            const data = {};
            formData.forEach((value, key) => {
                data[key] = value;
            });

            fetch('/service-requests', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(data)
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        showToast(data.message, 'success');
                        // Reset form
                        serviceRequestForm.reset();
                        // Reload page to show the new request in the history
                        setTimeout(() => location.reload(), 500);
                    } else {
                        showToast(data.message || 'Failed to submit request', 'error');
                    }
                })
                .catch(err => {
                    console.error('Error submitting service request:', err);
                    showToast('Failed to submit service request', 'error');
                });
        });
    }

    // 1. Navigation & View Switching
    const navItems = document.querySelectorAll('.pd-nav-item, .pd-mobile-nav-item, .pd-nav-trigger');
    const views = document.querySelectorAll('.pd-view');

    function switchView(targetId) {
        if (targetId === 'pd-wallet') targetId = 'pd-earnings';
        if (targetId === 'pd-my-reviews') targetId = 'pd-reviews';
        if (targetId === 'pd-my-profile') targetId = 'pd-profile';

        views.forEach(v => v.classList.remove('active'));
        navItems.forEach(n => n.classList.remove('active'));

        const targetView = document.getElementById(targetId);
        if (targetView) {
            targetView.classList.add('active');
            // Update all nav items pointing to this target
            document.querySelectorAll(`[data-target="${targetId}"], [data-target="${targetId === 'pd-earnings' ? 'pd-wallet' : targetId}"]`).forEach(n => n.classList.add('active'));

            // Animate progress bars if we're going to overview or reviews
            if (targetId === 'pd-overview' || targetId === 'pd-reviews') {
                setTimeout(animateProgressBars, 100);
            }
        }
    }

    navItems.forEach(item => {
        item.addEventListener('click', function (e) {
            const targetId = this.getAttribute('data-target');
            if (targetId) {
                e.preventDefault();
                switchView(targetId);

                // Close mobile menu
                const sidebar = document.getElementById('pd-sidebar');
                const overlay = document.getElementById('pd-overlay');
                if (sidebar) sidebar.classList.remove('active');
                if (overlay) overlay.classList.remove('active');
            }
        });
    });

    // Mobile Toggle
    const mobileToggle = document.getElementById('pd-mobile-toggle');
    const sidebar = document.getElementById('pd-sidebar');
    const overlay = document.getElementById('pd-overlay');

    if (mobileToggle && sidebar) {
        mobileToggle.addEventListener('click', function () {
            sidebar.classList.add('active');
            if (overlay) overlay.classList.add('active');
        });
    }

    if (overlay) {
        overlay.addEventListener('click', function () {
            sidebar.classList.remove('active');
            overlay.classList.remove('active');
        });
    }

    // Notification Toggle
    const pdNotifBtn = document.getElementById('pd-notif-btn');
    const pdNotifPanel = document.getElementById('pd-notif-panel');

    if (pdNotifBtn && pdNotifPanel) {
        pdNotifBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            pdNotifPanel.classList.toggle('active');
        });

        document.addEventListener('click', function (e) {
            if (!pdNotifPanel.contains(e.target) && !pdNotifBtn.contains(e.target)) {
                pdNotifPanel.classList.remove('active');
            }
        });
    }

    // Single notification mark read handler → marks as read & removes from list
    document.addEventListener('click', function (e) {
        const markBtn = e.target.closest('.pd-mark-read-btn');
        if (markBtn) {
            e.stopPropagation();
            e.preventDefault();
            const notifId = markBtn.getAttribute('data-id');
            const notifItem = markBtn.closest('.pd-notif-item');
            fetch(`/api/notifications/${notifId}/mark-read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    if (notifItem) notifItem.remove();
                    fetch('/api/notifications')
                        .then(r => r.json())
                        .then(d => {
                            updateProviderNotificationBadge(d.unread_count);
                            const notifList = document.getElementById('pd-notif-list');
                            if (notifList && notifList.querySelectorAll('.pd-notif-item').length === 0) {
                                notifList.innerHTML = `
                                    <div style="text-align: center; padding: 40px; color: #94a3b8;">
                                        <i class="fa-regular fa-bell-slash" style="font-size: 2rem; margin-bottom: 10px;"></i>
                                        <p>No notifications yet</p>
                                    </div>
                                `;
                            }
                        });
                    showToast('Notification marked as read', 'success');
                }
            });
        }
    });

    // Single notification delete handler
    document.addEventListener('click', function (e) {
        const deleteBtn = e.target.closest('.pd-delete-notif-btn');
        if (deleteBtn) {
            e.stopPropagation();
            e.preventDefault();
            const notifId = deleteBtn.getAttribute('data-id');
            const notifItem = deleteBtn.closest('.pd-notif-item');
            fetch(`/api/notifications/${notifId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    if (notifItem) notifItem.remove();
                    updateProviderNotificationBadge(data.unread_count ?? 0);
                    const notifList = document.getElementById('pd-notif-list');
                    if (notifList && notifList.querySelectorAll('.pd-notif-item').length === 0) {
                        notifList.innerHTML = `
                            <div style="text-align: center; padding: 40px; color: #94a3b8;">
                                <i class="fa-regular fa-bell-slash" style="font-size: 2rem; margin-bottom: 10px;"></i>
                                <p>No notifications yet</p>
                            </div>
                        `;
                    }
                    showToast('Notification deleted', 'info');
                }
            });
        }
    });

    // Mark all notifications as read → marks all as read & removes all from list
    document.addEventListener('click', function (e) {
        const markAllTrigger = e.target.closest('#pd-clear-notifs, #pd-mark-all-read-btn');
        if (markAllTrigger) {
            e.stopPropagation();
            e.preventDefault();
            fetch('/api/notifications/mark-all-read', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json'
                }
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        const notifList = document.getElementById('pd-notif-list');
                        if (notifList) {
                            notifList.querySelectorAll('.pd-notif-item').forEach(item => item.remove());
                            notifList.innerHTML = `
                                <div style="text-align: center; padding: 40px; color: #94a3b8;">
                                    <i class="fa-regular fa-bell-slash" style="font-size: 2rem; margin-bottom: 10px;"></i>
                                    <p>No notifications yet</p>
                                </div>
                            `;
                        }
                        updateProviderNotificationBadge(0);
                        showToast('Notifications marked as read', 'success');
                    }
                });
        }
    });

    // 3. Mobile Top Notification System & Toast Function
    let topNotifTimer = null;

    window.showTopNotification = function (titleOrMessage, messageOrType = '', type = 'info', duration = 4500) {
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

    window.hideTopNotification = function () {
        const banner = document.getElementById('fixify-top-notification-banner');
        if (!banner) return;
        banner.classList.remove('top-notif-slide-in');
        banner.classList.add('top-notif-slide-out');
        setTimeout(() => {
            banner.style.display = 'none';
        }, 300);
    };

    // Map showToast to showTopNotification
    window.showToast = function (message, type = 'info') {
        window.showTopNotification(message, type);
    };

    // Delete Account Modal functions
    window.openDeleteAccountModal = function () {
        const modal = document.getElementById('delete-account-modal');
        if (modal) {
            modal.style.display = 'flex';
            setTimeout(() => modal.classList.add('active'), 10);
        }
    };

    window.closeDeleteAccountModal = function () {
        const modal = document.getElementById('delete-account-modal');
        if (modal) {
            modal.classList.remove('active');
            setTimeout(() => modal.style.display = 'none', 300);
        }
    };

    window.executeAccountDeletion = function () {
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
    window.pdSendMessageDynamic = function () {
        const bookingId = document.getElementById('pd-current-booking-id')?.value;
        const input = document.getElementById('pd-chat-input-dynamic');
        const message = input?.value.trim();
        const container = document.getElementById('pd-messages');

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
                    <div class="pd-msg provider-msg" style="padding:10px 14px; border-radius:12px; font-size:0.85rem; max-width:85%; align-self:flex-end; background:var(--primary); color:white;">
                        ${msg.message}
                        <div style="font-size:0.6rem; opacity:0.7; margin-top:3px; text-align:right;">${time}</div>
                    </div>
                `;

                    if (container) {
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
    const pdChatInput = document.getElementById('pd-chat-input-dynamic');
    if (pdChatInput) {
        pdChatInput.addEventListener('keypress', function (e) {
            if (e.key === 'Enter') {
                pdSendMessageDynamic();
            }
        });
    }

    // Helper: Update Online/Offline status UI elements in provider dashboard
    function updateUIOnlineStatus(isOnline, statusStr) {
        const statusBar = document.getElementById('pd-status-bar');
        const statusLabel = document.getElementById('pd-status-label');
        const onlineBadge = document.querySelector('.provider-online-badge');

        if (isOnline) {
            if (statusBar) statusBar.classList.remove('offline');
            if (statusLabel) statusLabel.textContent = 'Available for Jobs';
            if (onlineBadge) {
                onlineBadge.style.background = '#10b981';
                onlineBadge.innerHTML = '<i class="fa-solid fa-circle" style="font-size: 0.55rem; margin-right: 4px;"></i> Online';
            }
        } else {
            if (statusBar) statusBar.classList.add('offline');
            if (statusLabel) statusLabel.textContent = (statusStr === 'busy') ? 'Busy' : 'Offline';
            if (onlineBadge) {
                onlineBadge.style.background = '#64748b';
                onlineBadge.innerHTML = `<i class="fa-solid fa-circle" style="font-size: 0.55rem; margin-right: 4px;"></i> ${statusStr === 'busy' ? 'Busy' : 'Offline'}`;
            }
        }
    }

    // Sidebar status bar click handler for quick toggle
    const pdStatusBarEl = document.getElementById('pd-status-bar');
    if (pdStatusBarEl) {
        pdStatusBarEl.addEventListener('click', function(e) {
            e.preventDefault();
            const isCurrentlyOffline = pdStatusBarEl.classList.contains('offline');
            const nextStatus = isCurrentlyOffline ? 'available' : 'offline';

            fetch('/worker/availability', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    availability_status: nextStatus,
                    vacation_mode: false
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.is_online !== undefined) {
                    updateUIOnlineStatus(data.is_online, data.availability_status);
                    const statusSel = document.querySelector('select[name="availability_status"]');
                    if (statusSel) statusSel.value = data.availability_status;
                }
                showToast(data.is_online ? 'You are now Online (Available for Jobs)' : 'You are now Offline', data.is_online ? 'success' : 'info');
            });
        });
    }

    // 5. Availability Form Submission
    const availabilityForm = document.getElementById('availability-form');
    if (availabilityForm) {
        // Auto-save when availability_status or vacation_mode changes
        const statusSelectEl = availabilityForm.querySelector('select[name="availability_status"]');
        const vacationCheckEl = availabilityForm.querySelector('input[name="vacation_mode"]');
        if (statusSelectEl) {
            statusSelectEl.addEventListener('change', function() {
                availabilityForm.dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }));
            });
        }
        if (vacationCheckEl) {
            vacationCheckEl.addEventListener('change', function() {
                availabilityForm.dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }));
            });
        }

        availabilityForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const formData = new FormData(this);
            const data = {};
            formData.forEach((value, key) => {
                if (key.includes('working_hours')) {
                    // Handle nested working_hours object
                    const matches = key.match(/working_hours\[(.*?)\]\[(.*?)\]/);
                    if (matches) {
                        const day = matches[1];
                        const type = matches[2];
                        if (!data.working_hours) data.working_hours = {};
                        if (!data.working_hours[day]) data.working_hours[day] = {};
                        data.working_hours[day][type] = value;
                    }
                } else if (key === 'is_online' || key === 'vacation_mode') {
                    data[key] = true; // If present in FormData, it's checked
                } else {
                    data[key] = value;
                }
            });

            // Ensure checkboxes are handled correctly if not present in FormData (unchecked)
            if (!formData.has('is_online')) data.is_online = false;
            if (!formData.has('vacation_mode')) data.vacation_mode = false;

            fetch('/worker/availability', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(data)
            })
                .then(res => res.json())
                .then(data => {
                    if (data.is_online !== undefined) {
                        updateUIOnlineStatus(data.is_online, data.availability_status);
                    }
                    if (data.message) {
                        showToast(data.message, 'success');
                    } else {
                        showToast('Availability updated', 'success');
                    }
                })
                .catch(err => {
                    console.error('Error:', err);
                    showToast('Failed to update availability', 'error');
                });
        });
    }

    // 6. Session Messages
    const successMsg = document.querySelector('.session-success-msg');
    if (successMsg) showToast(successMsg.textContent, 'success');

    const errorMsg = document.querySelector('.session-error-msg');
    if (errorMsg) showToast(errorMsg.textContent, 'error');

    // Notification badge formatting helpers
    function formatBadgeDisplay(count) {
        const c = parseInt(count, 10) || 0;
        if (c <= 0) return '0';
        if (c > 99) return '99+';
        return String(c);
    }
    window.formatBadgeDisplay = formatBadgeDisplay;

    // For notification dot: show nothing when count=0 (different from sidebar badges)
    function formatNotifDotDisplay(count) {
        const c = parseInt(count, 10) || 0;
        if (c <= 0) return '';
        if (c > 99) return '99+';
        return String(c);
    }
    window.formatNotifDotDisplay = formatNotifDotDisplay;

    function applyPendingBadgeState(badgeEl, count) {
        if (!badgeEl) return;
        const c = parseInt(count, 10) || 0;
        badgeEl.classList.remove('pd-badge--zero', 'pd-badge--has-count');
        badgeEl.setAttribute('data-initial-count', String(c));
        const parentNav = badgeEl.closest('.pd-nav-item');
        if (parentNav) parentNav.setAttribute('data-latest-pending-count', String(c));
        if (c > 0) {
            badgeEl.classList.add('pd-badge--has-count');
            const txt = c > 99 ? '99+' : String(c);
            if (badgeEl.textContent !== txt) badgeEl.textContent = txt;
        } else {
            badgeEl.classList.add('pd-badge--zero');
            if (badgeEl.textContent !== '0') badgeEl.textContent = '0';
        }
    }
    window.applyPendingBadgeState = applyPendingBadgeState;

    function ensurePendingBadgeExists(navTarget) {
        if (!navTarget) return;
        let pb = navTarget.querySelector('.pd-badge');
        if (!pb) {
            pb = document.createElement('span');
            pb.className = 'pd-badge';
            navTarget.appendChild(pb);
        }
        const storedCount = parseInt(
            navTarget.getAttribute('data-latest-pending-count')
            || pb.getAttribute('data-initial-count')
            || '0',
            10
        ) || 0;
        applyPendingBadgeState(pb, storedCount);
        return pb;
    }
    window.ensurePendingBadgeExists = ensurePendingBadgeExists;

    function updateProviderNotificationBadge(unreadCount) {
        const display = formatNotifDotDisplay(unreadCount);
        const dot = document.querySelector('.pd-notif-dot');
        if (dot) {
            dot.textContent = display;
        }
        const c = parseInt(unreadCount, 10) || 0;
        const panel = document.getElementById('pd-notif-panel');
        if (panel) {
            const headerRow = panel.firstElementChild;
            if (headerRow) {
                let countLabel = document.getElementById('pd-notif-count');
                if (c > 0) {
                    if (!countLabel) {
                        countLabel = document.createElement('span');
                        countLabel.id = 'pd-notif-count';
                        countLabel.style.cssText = 'background: var(--primary-light); color: var(--primary-dark); padding: 2px 8px; border-radius: 10px; font-size: 0.8rem; font-weight: 700;';
                        headerRow.appendChild(countLabel);
                    }
                    countLabel.textContent = `${c > 99 ? '99+' : c} New`;
                } else {
                    if (countLabel) countLabel.remove();
                }
            }
            const existingFooter = document.getElementById('pd-clear-notifs');
            if (c > 0) {
                if (!existingFooter) {
                    const footer = document.createElement('div');
                    footer.id = 'pd-clear-notifs';
                    footer.style.cssText = 'padding: 16px; text-align: center; border-top: 1px solid var(--border-color);';
                    footer.innerHTML = `<button id="pd-mark-all-read-btn" style="background: none; border: none; color: var(--primary); text-decoration: none; font-size: 0.9rem; font-weight: 600; cursor: pointer;">Mark All as Read</button>`;
                    panel.appendChild(footer);
                }
            } else {
                if (existingFooter) existingFooter.remove();
            }
        }
    }
    window.updateProviderNotificationBadge = updateProviderNotificationBadge;

    (function initPendingBadgeFromServer() {
        const navTarget = document.querySelector('.pd-nav-item[data-target="pd-requests"]');
        if (!navTarget) return;
        const pendingBadge = navTarget.querySelector('.pd-badge');
        if (pendingBadge) {
            const initial = parseInt(pendingBadge.getAttribute('data-initial-count'), 10);
            if (!isNaN(initial)) {
                applyPendingBadgeState(pendingBadge, initial);
                navTarget.setAttribute('data-latest-pending-count', String(initial));
            }
        } else {
            ensurePendingBadgeExists(navTarget);
        }
    })();

    if (window.MutationObserver) {
        const navTarget = document.querySelector('.pd-nav-item[data-target="pd-requests"]');
        if (navTarget) {
            let badgeObserverScheduled = false;
            let badgeObserverSuppressed = false;
            window._runWithoutBadgeObserver = function (fn) {
                try {
                    badgeObserverSuppressed = true;
                    return fn && fn();
                } finally {
                    setTimeout(function () { badgeObserverSuppressed = false; }, 0);
                }
            };
            const origEnsure = ensurePendingBadgeExists;
            ensurePendingBadgeExists = function (t) {
                return window._runWithoutBadgeObserver(function () { return origEnsure(t); });
            };
            window.ensurePendingBadgeExists = ensurePendingBadgeExists;
            const origApply = applyPendingBadgeState;
            applyPendingBadgeState = function (el, c) {
                return window._runWithoutBadgeObserver(function () { return origApply(el, c); });
            };
            window.applyPendingBadgeState = applyPendingBadgeState;
            new MutationObserver(function () {
                if (badgeObserverSuppressed) return;
                if (badgeObserverScheduled) return;
                badgeObserverScheduled = true;
                setTimeout(function () {
                    badgeObserverScheduled = false;
                    if (badgeObserverSuppressed) return;
                    window._runWithoutBadgeObserver(function () {
                        ensurePendingBadgeExists(navTarget);
                    });
                }, 0);
            }).observe(navTarget, { childList: true, subtree: true });
        }
    }

    // Refresh notifications
    function refreshNotifications() {
        fetch('/api/notifications')
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    updateProviderNotificationBadge(data.unread_count);
                    const notifList = document.getElementById('pd-notif-list');
                    if (data.notifications.length === 0) {
                        notifList.innerHTML = `
                            <div style="text-align: center; padding: 40px; color: #94a3b8;">
                                <i class="fa-regular fa-bell-slash" style="font-size: 2rem; margin-bottom: 10px;"></i>
                                <p>No notifications yet</p>
                            </div>
                        `;
                    } else {
                        notifList.innerHTML = data.notifications.map(notification => {
                            const bgColor = notification.type === 'success' ? '#dcfce7' : (notification.type === 'error' ? '#eef2ff' : '#e0f2fe');
                            const textColor = notification.type === 'success' ? '#16a34a' : (notification.type === 'error' ? '#6366f1' : '#0284c7');
                            const icon = notification.type === 'success' ? 'check-circle' : 'info-circle';
                            const date = new Date(notification.created_at);
                            const now = new Date();
                            const diffMs = now - date;
                            let timeAgo = '';
                            const diffMins = Math.floor(diffMs / 60000);
                            const diffHours = Math.floor(diffMs / 3600000);
                            const diffDays = Math.floor(diffMs / 86400000);
                            if (diffMins < 1) timeAgo = 'just now';
                            else if (diffMins < 60) timeAgo = `${diffMins}m ago`;
                            else if (diffHours < 24) timeAgo = `${diffHours}h ago`;
                            else timeAgo = `${diffDays}d ago`;

                            const readBtn = !notification.read ? `
                                <button class="pd-mark-read-btn" data-id="${notification.id}" style="background: none; border: none; color: #0284c7; cursor: pointer; font-size: 0.8rem; font-weight: 600;">Mark as Read</button>
                            ` : '';

                            return `
                                <div class="pd-notif-item" data-notif-id="${notification.id}" style="opacity: ${notification.read ? '0.6' : '1'};">
                                    <div style="width: 40px; height: 40px; border-radius: 50%; background: ${bgColor}; color: ${textColor}; display: flex; align-items: center; justify-content: center;">
                                        <i class="fa-solid fa-${icon}"></i>
                                    </div>
                                    <div style="flex: 1;">
                                        <p style="margin: 0; font-size: 0.95rem; font-weight: 600; color: var(--text-dark);">${notification.title}</p>
                                        <p style="margin: 0; font-size: 0.85rem; color: var(--text-muted);">${notification.message || ''}</p>
                                        <p style="margin: 5px 0 0 0; font-size: 0.75rem; color: #94a3b8;">${timeAgo}</p>
                                    </div>
                                    <div style="display: flex; gap: 10px; align-items: center;">
                                        ${readBtn}
                                        <button class="pd-delete-notif-btn" data-id="${notification.id}" style="background: none; border: none; color: #64748b; cursor: pointer; font-size: 0.8rem; font-weight: 600;">Delete</button>
                                    </div>
                                </div>
                            `;
                        }).join('');
                    }
                }
                const navTarget = document.querySelector('.pd-nav-item[data-target="pd-requests"]');
                if (navTarget) ensurePendingBadgeExists(navTarget);
            });
    }

// Refresh live data
function refreshLiveData() {
    fetch('/api/provider/live-data')
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const heroStats = document.querySelectorAll('.pd-hero-stat h3');
                if (heroStats.length >= 3) {
                    heroStats[0].textContent = `Rs. ${Number(data.stats.earnings).toLocaleString()}`;
                    heroStats[1].textContent = data.stats.total_jobs;
                    heroStats[2].textContent = data.stats.pending;
                }
                const navTarget = document.querySelector('.pd-nav-item[data-target="pd-requests"]');
                const pendingBadge = navTarget ? ensurePendingBadgeExists(navTarget) : null;
                if (pendingBadge) {
                    applyPendingBadgeState(pendingBadge, data.stats.pending);
                }
                const quickStats = document.querySelectorAll('.pd-stat-card h3');
                if (quickStats.length >= 3) {
                    quickStats[0].textContent = `Rs.${Math.floor(data.stats.earnings / 1000)}k`;
                    quickStats[1].textContent = data.stats.total_jobs;
                    quickStats[2].textContent = data.stats.pending;
                }
            }
        });
}

// Booking Card Expand/Collapse
const bookingCards = document.querySelectorAll('.pd-req-card');
bookingCards.forEach(card => {
    const top = card.querySelector('.pd-req-top');
    if (top) {
        top.style.cursor = 'pointer';
        top.addEventListener('click', function () {
            const expand = card.querySelector('.pd-req-expand');
            if (expand) {
                expand.classList.toggle('open');
            }
        });
    }
});

// Service Modal (Add)
const serviceModal = document.getElementById('service-modal');
const openServiceBtn = document.getElementById('open-service-modal');
const closeServiceBtn = document.getElementById('close-service-modal');
if (serviceModal && openServiceBtn && closeServiceBtn) {
    openServiceBtn.addEventListener('click', function () {
        serviceModal.style.display = 'flex';
        setTimeout(() => serviceModal.classList.add('active'), 10);
    });

    closeServiceBtn.addEventListener('click', function () {
        serviceModal.classList.remove('active');
        setTimeout(() => serviceModal.style.display = 'none', 300);
    });

    serviceModal.addEventListener('click', function (e) {
        if (e.target === serviceModal) {
            serviceModal.classList.remove('active');
            setTimeout(() => serviceModal.style.display = 'none', 300);
        }
    });
}

// Edit Service Modal
const editServiceModal = document.getElementById('edit-service-modal');
const closeEditServiceBtn = document.getElementById('close-edit-service-modal');
if (editServiceModal && closeEditServiceBtn) {
    window.openEditServiceModal = function (service) {
        // Populate form fields
        document.getElementById('edit-category').value = service.category_id;
        document.getElementById('edit-title').value = service.title;
        document.getElementById('edit-price').value = service.price;
        document.getElementById('edit-price-type').value = service.price_type;
        document.getElementById('edit-description').value = service.description;

        // Set form action
        const editForm = document.getElementById('edit-service-form');
        if (editForm) {
            editForm.action = `/services/${service.id}`;
        }

        editServiceModal.style.display = 'flex';
        setTimeout(() => editServiceModal.classList.add('active'), 10);
    };

    closeEditServiceBtn.addEventListener('click', function () {
        editServiceModal.classList.remove('active');
        setTimeout(() => editServiceModal.style.display = 'none', 300);
    });

    editServiceModal.addEventListener('click', function (e) {
        if (e.target === editServiceModal) {
            editServiceModal.classList.remove('active');
            setTimeout(() => editServiceModal.style.display = 'none', 300);
        }
    });
}

// Add Service Form
const addServiceForm = document.getElementById('add-service-form');
if (addServiceForm) {
    addServiceForm.addEventListener('submit', function (e) {
        e.preventDefault();
        const submitBtn = this.querySelector('button[type="submit"]');
        if (submitBtn) submitBtn.disabled = true;

        const formData = new FormData(this);

        fetch('/services', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: formData
        })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message || 'Service added successfully!', 'success');
                    const serviceModal = document.getElementById('service-modal');
                    if (serviceModal) {
                        serviceModal.classList.remove('active');
                        setTimeout(() => serviceModal.style.display = 'none', 300);
                    }
                    addServiceForm.reset();
                    setTimeout(() => window.location.reload(), 400);
                } else {
                    if (submitBtn) submitBtn.disabled = false;
                    showToast(data.message || 'Failed to add service', 'error');
                }
            })
            .catch(err => {
                if (submitBtn) submitBtn.disabled = false;
                console.error('Error:', err);
                showToast('Failed to add service', 'error');
            });
    });
}

// Edit Service Form
const editServiceForm = document.getElementById('edit-service-form');
if (editServiceForm) {
    editServiceForm.addEventListener('submit', function (e) {
        e.preventDefault();
        const submitBtn = this.querySelector('button[type="submit"]');
        if (submitBtn) submitBtn.disabled = true;

        const formData = new FormData(this);
        formData.append('_method', 'PUT');

        fetch(this.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: formData
        })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message || 'Service updated successfully!', 'success');
                    const editServiceModal = document.getElementById('edit-service-modal');
                    if (editServiceModal) {
                        editServiceModal.classList.remove('active');
                        setTimeout(() => editServiceModal.style.display = 'none', 300);
                    }
                    setTimeout(() => window.location.reload(), 400);
                } else {
                    if (submitBtn) submitBtn.disabled = false;
                    showToast(data.message || 'Failed to update service', 'error');
                }
            })
            .catch(err => {
                if (submitBtn) submitBtn.disabled = false;
                console.error('Error:', err);
                showToast('Failed to update service', 'error');
            });
    });
}

// Delete Service Forms
document.querySelectorAll('.delete-service-form').forEach(form => {
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        if (confirm('Are you sure you want to delete this service?')) {
            const formData = new FormData(this);

            fetch(this.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: formData
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        showToast(data.message, 'success');
                        // Reload page to remove service

                    } else {
                        showToast(data.message || 'Failed to delete service', 'error');
                    }
                })
                .catch(err => {
                    console.error('Error:', err);
                    showToast('Failed to delete service', 'error');
                });
        }
    });
});

// Withdrawal Modal
const withdrawalModal = document.getElementById('withdrawal-modal');
const closeWithdrawalBtn = document.getElementById('close-withdrawal-modal');
if (withdrawalModal && closeWithdrawalBtn) {
    // Open modal function (called from button)
    window.openWithdrawalModal = function () {
        withdrawalModal.style.display = 'flex';
        setTimeout(() => withdrawalModal.classList.add('active'), 10);
    };

    // Close modal
    closeWithdrawalBtn.addEventListener('click', function () {
        withdrawalModal.classList.remove('active');
        setTimeout(() => withdrawalModal.style.display = 'none', 300);
    });

    // Close on outside click
    withdrawalModal.addEventListener('click', function (e) {
        if (e.target === withdrawalModal) {
            withdrawalModal.classList.remove('active');
            setTimeout(() => withdrawalModal.style.display = 'none', 300);
        }
    });
}

// Withdrawal Form
const withdrawalForm = document.querySelector('form[action*="withdrawals/request"]');
if (withdrawalForm) {
    withdrawalForm.addEventListener('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(this);

        fetch(this.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: formData
        })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message, 'success');

                    // Instantly update wallet balance on screen without requiring a page refresh
                    if (data.new_balance !== undefined) {
                        const newBalVal = parseFloat(data.new_balance);
                        const formattedBal = data.formatted_balance || ('Rs. ' + newBalVal.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
                        
                        // 1. Update main wallet balance on Earnings tab
                        const mainBalEl = document.getElementById('provider-wallet-balance');
                        if (mainBalEl) mainBalEl.textContent = formattedBal;
                        
                        // 2. Update modal wallet balance display
                        const modalBalEl = document.getElementById('modal-wallet-balance');
                        if (modalBalEl) modalBalEl.textContent = formattedBal;

                        // 3. Update modal balance hint
                        const hintBalEl = document.getElementById('withdrawal-balance-hint');
                        if (hintBalEl) hintBalEl.textContent = 'Available balance: ' + formattedBal;

                        // 4. Update input max attribute & validation handler
                        const amountInput = document.getElementById('withdrawal-amount');
                        if (amountInput) {
                            amountInput.max = newBalVal;
                            amountInput.setAttribute('oninput', `checkWithdrawalBalance(this, ${newBalVal})`);
                        }
                    }

                    // Close modal
                    const withdrawalModal = document.getElementById('withdrawal-modal');
                    if (withdrawalModal) {
                        withdrawalModal.classList.remove('active');
                        setTimeout(() => withdrawalModal.style.display = 'none', 300);
                    }
                    // Reset form
                    withdrawalForm.reset();

                } else {
                    showToast(data.message || 'Failed to submit withdrawal request', 'error');
                }
            })
            .catch(err => {
                console.error('Error:', err);
                showToast('Failed to submit withdrawal request', 'error');
            })
            .finally(() => {
                if (window._pdSubmitting) window._pdSubmitting.withdrawal = false;
                const submitBtn = document.getElementById('withdrawal-submit-btn');
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fa-solid fa-paper-plane" style="margin-right: 8px;"></i> Submit Withdrawal Request';
                }
            });
    });
}

// Payment Details Forms
document.querySelectorAll('form[action*="wallet/save-payment-details"]').forEach(form => {
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(this);

        fetch(this.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: formData
        })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message, 'success');
                } else {
                    showToast(data.message || 'Failed to save payment details', 'error');
                }
            })
            .catch(err => {
                console.error('Error:', err);
                showToast('Failed to save payment details', 'error');
            });
    });
});

// Profile Update Form
const profileForm = document.getElementById('provider-profile-form');
if (profileForm) {
    profileForm.addEventListener('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(this);

        fetch(this.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: formData
        })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message, 'success');
                    // Reload page

                } else {
                    showToast(data.message || 'Failed to update profile', 'error');
                }
            })
            .catch(err => {
                console.error('Error:', err);
                showToast('Failed to update profile', 'error');
            });
    });
}



// Booking status update forms (accept/reject, mark as on the way, etc.)
document.querySelectorAll('form[action*="/bookings/"][action*="/status"]').forEach(form => {
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(this);

        fetch(this.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: formData
        })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message, 'success');
                    // Refresh notifications and live data
                    refreshNotifications();
                    refreshLiveData();
                    // Reload page to update booking statuses
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showToast(data.message || 'Failed to update booking status', 'error');
                }
            })
            .catch(err => {
                console.error('Error:', err);
                showToast('Failed to update booking status', 'error');
            });
    });
});

// Confirm payment form
document.querySelectorAll('form[action*="/bookings/"][action*="/confirm-payment"]').forEach(form => {
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(this);

        fetch(this.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: formData
        })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message, 'success');
                    // Refresh notifications and live data
                    refreshNotifications();
                    refreshLiveData();
                    // Reload page to update booking statuses
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showToast(data.message || 'Failed to confirm payment', 'error');
                }
            })
            .catch(err => {
                console.error('Error:', err);
                showToast('Failed to confirm payment', 'error');
            });
    });
});

// Service Areas Management Logic
const serviceAreasForm = document.getElementById('pd-service-areas-form');
const selectedChipsContainer = document.getElementById('pd-selected-chips');
const noAreasMsg = document.getElementById('pd-no-areas-msg');
const areaSearchInput = document.getElementById('pd-area-search-input');
const addCustomAreaBtn = document.getElementById('pd-add-custom-area-btn');
const masterAreaBtns = document.querySelectorAll('.pd-master-area-btn');

function updateNoAreasMsg() {
    const chips = selectedChipsContainer ? selectedChipsContainer.querySelectorAll('.pd-area-chip') : [];
    if (noAreasMsg) {
        noAreasMsg.style.display = chips.length === 0 ? 'inline-block' : 'none';
    }
}

function addAreaChip(areaName) {
    if (!areaName || !selectedChipsContainer) return;
    areaName = areaName.trim();
    if (!areaName) return;

    // Check if already exists
    const existing = selectedChipsContainer.querySelector(`.pd-area-chip[data-area="${areaName}"]`);
    if (existing) return;

    const chip = document.createElement('span');
    chip.className = 'pd-area-chip active';
    chip.setAttribute('data-area', areaName);
    chip.style.cssText = 'background: var(--primary-light); color: var(--primary-dark); border: 1px solid var(--primary); padding: 6px 14px; border-radius: 50px; font-size: 0.85rem; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; cursor: pointer;';
    chip.innerHTML = `
            <i class="fa-solid fa-location-dot"></i> ${areaName}
            <i class="fa-solid fa-xmark pd-remove-chip" style="font-size: 0.75rem;"></i>
            <input type="hidden" name="areas[]" value="${areaName}">
        `;

    selectedChipsContainer.appendChild(chip);
    updateNoAreasMsg();

    // Update corresponding master button if present
    const masterBtn = document.querySelector(`.pd-master-area-btn[data-area="${areaName}"]`);
    if (masterBtn) {
        masterBtn.classList.add('selected');
        masterBtn.style.background = 'var(--primary-light)';
        masterBtn.style.color = 'var(--primary-dark)';
        masterBtn.style.borderColor = 'var(--primary)';
        masterBtn.innerHTML = `<i class="fa-solid fa-check" style="font-size: 0.75rem; margin-right: 4px;"></i> ${areaName}`;
    }
}

function removeAreaChip(areaName) {
    if (!selectedChipsContainer) return;
    const chip = selectedChipsContainer.querySelector(`.pd-area-chip[data-area="${areaName}"]`);
    if (chip) {
        chip.remove();
        updateNoAreasMsg();
    }

    // Update corresponding master button if present
    const masterBtn = document.querySelector(`.pd-master-area-btn[data-area="${areaName}"]`);
    if (masterBtn) {
        masterBtn.classList.remove('selected');
        masterBtn.style.background = 'transparent';
        masterBtn.style.color = 'var(--text-dark)';
        masterBtn.style.borderColor = 'var(--border-color)';
        masterBtn.innerHTML = `<i class="fa-solid fa-plus" style="font-size: 0.75rem; margin-right: 4px;"></i> ${areaName}`;
    }
}

// Toggle master area buttons
masterAreaBtns.forEach(btn => {
    btn.addEventListener('click', function (e) {
        e.preventDefault();
        const area = this.getAttribute('data-area');
        if (this.classList.contains('selected')) {
            removeAreaChip(area);
        } else {
            addAreaChip(area);
        }
    });
});

// Delegate remove chip click
if (selectedChipsContainer) {
    selectedChipsContainer.addEventListener('click', function (e) {
        if (e.target.classList.contains('pd-remove-chip') || e.target.closest('.pd-remove-chip')) {
            e.preventDefault();
            const chip = e.target.closest('.pd-area-chip');
            if (chip) {
                const area = chip.getAttribute('data-area');
                removeAreaChip(area);
            }
        }
    });
}

// Search filter for master areas
if (areaSearchInput) {
    areaSearchInput.addEventListener('input', function () {
        const query = this.value.toLowerCase().trim();
        masterAreaBtns.forEach(btn => {
            const area = btn.getAttribute('data-area').toLowerCase();
            if (query === '' || area.includes(query)) {
                btn.style.display = 'inline-flex';
            } else {
                btn.style.display = 'none';
            }
        });
    });

    // Add custom area on Enter key
    areaSearchInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            const val = this.value.trim();
            if (val) {
                addAreaChip(val);
                this.value = '';
                masterAreaBtns.forEach(b => b.style.display = 'inline-flex');
            }
        }
    });
}

// Add custom area button
if (addCustomAreaBtn && areaSearchInput) {
    addCustomAreaBtn.addEventListener('click', function (e) {
        e.preventDefault();
        const val = areaSearchInput.value.trim();
        if (val) {
            addAreaChip(val);
            areaSearchInput.value = '';
            masterAreaBtns.forEach(b => b.style.display = 'inline-flex');
        }
    });
}

// Handle Service Areas Form Submit
if (serviceAreasForm) {
    serviceAreasForm.addEventListener('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(this);
        const saveBtn = document.getElementById('pd-save-service-areas-btn');
        const originalBtnHtml = saveBtn ? saveBtn.innerHTML : '';

        if (saveBtn) {
            saveBtn.disabled = true;
            saveBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Saving...';
        }

        fetch('/provider/service-areas/bulk-update', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: formData
        })
            .then(res => res.json())
            .then(data => {
                if (saveBtn) {
                    saveBtn.disabled = false;
                    saveBtn.innerHTML = originalBtnHtml;
                }
                if (data.success) {
                    showToast("Service areas updated successfully.", 'success');
                } else {
                    showToast(data.message || 'Failed to update service areas', 'error');
                }
            })
            .catch(err => {
                console.error('Error updating service areas:', err);
                if (saveBtn) {
                    saveBtn.disabled = false;
                    saveBtn.innerHTML = originalBtnHtml;
                }
                showToast('Failed to update service areas', 'error');
            });
    });
}

    const navTargetFinal = document.querySelector('.pd-nav-item[data-target="pd-requests"]');
    if (navTargetFinal) ensurePendingBadgeExists(navTargetFinal);
    refreshNotifications();
    refreshLiveData();

// Refresh every 30 seconds
setInterval(() => {
    refreshNotifications();
    refreshLiveData();
}, 30000);
});
