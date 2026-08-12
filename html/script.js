document.addEventListener('DOMContentLoaded', () => {
    
    // ----------------------------------------------------
    // HELPER: CUSTOM MODALS (Replaces Alert/Prompt)
    // ----------------------------------------------------
    const showCustomModal = (title, message, type = 'info', onConfirm = null, showCancel = false) => {
        const modal = document.createElement('div');
        modal.className = 'modal-overlay';
        let icon = '<i class="fa-solid fa-circle-info"></i>';
        let color = '#3b82f6';

        if(type === 'success') { icon = '<i class="fa-solid fa-circle-check"></i>'; color = '#22c55e'; }
        if(type === 'error') { icon = '<i class="fa-solid fa-circle-xmark"></i>'; color = '#ef4444'; }
        if(type === 'warning') { icon = '<i class="fa-solid fa-triangle-exclamation"></i>'; color = '#f59e0b'; }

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
            if(onConfirm) onConfirm();
        });

        if(cancelBtn) {
            cancelBtn.addEventListener('click', () => modal.remove());
        }
    };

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
            if(val) { modal.remove(); onConfirm(val); }
        });
        modal.querySelector('.cancel').addEventListener('click', () => modal.remove());
    };

    // ----------------------------------------------------
    // 0. Navbar Auth State & Logout Logic
    // ----------------------------------------------------
    const updateNavbarAuth = () => {
        const authButtons = document.querySelector('.auth-buttons');
        // Don't update on login/signup pages to avoid confusion
        if (!authButtons || window.location.pathname.includes('login.html') || window.location.pathname.includes('signup.html')) return;

        const userName = localStorage.getItem('mazdoor_user_name');
        const providerName = localStorage.getItem('mazdoor_provider_name');
        
        let isLoggedIn = false;
        let dashboardLink = '';
        let profileImg = 'https://img.freepik.com/free-photo/young-bearded-man-with-striped-shirt_273609-5677.jpg'; // Default user img

        if (userName) {
            isLoggedIn = true;
            dashboardLink = 'user-dashboard.html';
            const savedPic = localStorage.getItem('mazdoor_profile_pic_user-dash-container');
            if(savedPic) profileImg = savedPic;
        } else if (providerName) {
            isLoggedIn = true;
            dashboardLink = 'provider-dashboard.html';
            profileImg = 'https://img.freepik.com/free-photo/plumber-with-his-arms-crossed_1368-5513.jpg'; // Default provider img
            const savedPic = localStorage.getItem('mazdoor_profile_pic_provider-dash-container');
            if(savedPic) profileImg = savedPic;
        }

        if (isLoggedIn) {
            authButtons.innerHTML = `
                <a href="${dashboardLink}" class="nav-profile-link" title="Go to Dashboard">
                    <img src="${profileImg}" alt="Profile" class="nav-profile-img">
                </a>
            `;
        }
    };
    updateNavbarAuth();

    // Handle Logout clicks globally
    document.querySelectorAll('.logout-link').forEach(link => {
        link.addEventListener('click', () => {
            localStorage.removeItem('mazdoor_user_name');
            localStorage.removeItem('mazdoor_provider_name');
            localStorage.removeItem('mazdoor_current_email');
        });
    });

    // ----------------------------------------------------
    // 1. Navigation & Hamburger Toggle
    // ----------------------------------------------------
    const hamburger = document.querySelector('.hamburger');
    const navLinks = document.querySelector('.nav-links');
    const authButtons = document.querySelector('.auth-buttons');

    if (hamburger) {
        hamburger.addEventListener('click', () => {
            navLinks.style.display = navLinks.style.display === 'flex' ? 'none' : 'flex';
            
            // For mobile styling of dropdown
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
        });
    }

    // Smooth Scrolling for Anchors
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            
            // If it's just "#" or empty, handle as scroll to top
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
                // Silently ignore invalid selectors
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
        header.addEventListener('click', () => {
            // Close others
            accordions.forEach(otherItem => {
                if (otherItem !== item) otherItem.classList.remove('active');
            });
            // Toggle current
            item.classList.toggle('active');
        });
    });

    // ----------------------------------------------------
    // 5. Worker Detail Page Logic (Dynamic Data)
    // ----------------------------------------------------
    const urlParams = new URLSearchParams(window.location.search);
    const workerId = urlParams.get('id');

    if (workerId) {
        // Mock Data for workers
        const workers = {
            '1': {
                name: 'Ali Ahmed',
                profession: 'Expert Electrician',
                location: 'Gulberg, Lahore',
                exp: '5 Years',
                rating: 4.9,
                img: 'https://img.freepik.com/free-photo/young-handsome-electrician-working-switchboard_1303-26123.jpg',
                skills: ['Wiring', 'UPS Installation', 'Circuit Breakers', 'Load Calculation'],
                about: 'I am a certified electrician with over 5 years of experience in residential and commercial wiring. I specialize in troubleshooting complex electrical issues and UPS installations.'
            },
            '2': {
                name: 'Usman Khan',
                profession: 'Master Plumber',
                location: 'DHA, Lahore',
                exp: '7 Years',
                rating: 4.8,
                img: 'https://img.freepik.com/free-photo/plumber-with-his-arms-crossed_1368-5513.jpg',
                skills: ['Pipe Fitting', 'Leakage Repair', 'Geyser Installation', 'Motor Pump'],
                about: 'Experienced plumber providing quick and reliable services. From small leakages to complete bathroom sanitary fittings, I handle it all.'
            },
            '3': {
                name: 'Sana Malik',
                profession: 'Interior Specialist',
                location: 'Johar Town, Lahore',
                exp: '4 Years',
                rating: 5.0,
                img: 'https://img.freepik.com/free-photo/young-woman-painting-wall-her-new-apartment_1303-27313.jpg',
                skills: ['Interior Design', 'Color Consultation', 'Space Planning', 'Renovation'],
                about: 'Passionate interior specialist helping you transform your living spaces. I focus on modern aesthetics and functional designs.'
            },
            '4': {
                name: 'Bilal Hassan',
                profession: 'AC Technician',
                location: 'Model Town, Lahore',
                exp: '6 Years',
                rating: 4.7,
                img: 'https://img.freepik.com/free-photo/repairman-doing-air-conditioner-service_1303-26569.jpg',
                skills: ['AC Service', 'Gas Refill', 'Compressor Repair', 'Installation'],
                about: 'Certified HVAC technician. Keep your cooling systems running efficiently with my maintenance services.'
            }
        };

        const worker = workers[workerId];
        if (worker) {
            document.getElementById('worker-name').innerText = worker.name;
            document.getElementById('worker-profession').innerText = worker.profession;
            document.getElementById('worker-location').innerText = worker.location;
            document.getElementById('worker-experience').innerText = worker.exp;
            document.getElementById('worker-rating').innerText = worker.rating;
            document.getElementById('worker-img').src = worker.img;
            document.getElementById('worker-about').innerText = worker.about;

            // Populate skills
            const skillsContainer = document.getElementById('worker-skills');
            if(skillsContainer) {
                skillsContainer.innerHTML = '';
                worker.skills.forEach(skill => {
                    const span = document.createElement('span');
                    span.classList.add('skill-tag');
                    span.innerText = skill;
                    skillsContainer.appendChild(span);
                });
            }
        }
    }

    // ----------------------------------------------------
    // 6. Booking Form & Success Screen Logic
    // ----------------------------------------------------
    const bookingForm = document.getElementById('booking-form');
    
    if (bookingForm) {
        // Update button text if not logged in
        if (!localStorage.getItem('mazdoor_user_name')) {
            const submitBtn = bookingForm.querySelector('button[type="submit"]');
            if(submitBtn) submitBtn.innerText = 'Login to Book';
        }

        bookingForm.addEventListener('submit', (e) => {
            e.preventDefault();

            // CHECK LOGIN STATUS
            if (!localStorage.getItem('mazdoor_user_name')) {
                showCustomModal('Login Required', 'Please login to book a worker.', 'warning', () => {
                window.location.href = 'login.html';
                });
                return;
            }

            // 1. Get Data from Form & DOM
            const date = bookingForm.querySelector('input[type="date"]').value || 'Tomorrow';
            const time = bookingForm.querySelector('input[type="time"]').value || '10:00 AM';
            const location = bookingForm.querySelector('input[type="text"]').value || 'Lahore';
            
            // Get Worker Details from the page
            const workerName = document.getElementById('worker-name').innerText;
            const workerImgSrc = document.getElementById('worker-img').src;
            const workerRating = document.getElementById('worker-rating').innerText;
            const bookingID = 'MZ-' + Math.floor(Math.random() * 9000 + 1000);

            // 2. Show Loading State
            const submitBtn = bookingForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerText;
            submitBtn.innerText = 'Processing Request...';
            submitBtn.disabled = true;
            submitBtn.style.opacity = '0.7';

            // SAVE BOOKING DATA (Simulating Backend)
            const newBooking = {
                id: bookingID,
                workerId: workerId,
                workerName: workerName,
                workerImg: workerImgSrc,
                service: document.getElementById('worker-profession').innerText,
                date: date,
                time: time,
                location: location,
                status: 'pending', // pending -> accepted -> completed
                price: '1500',
                paymentStatus: 'unpaid'
            };
            localStorage.setItem('mazdoor_active_booking', JSON.stringify(newBooking));

            // 3. Simulate Server Delay & Show Success Screen
            setTimeout(() => {
                const bookingCard = document.querySelector('.booking-card');
                
                // Generate Success HTML
                bookingCard.innerHTML = `
                    <div class="success-view">
                        <div class="success-header">
                            <div class="check-icon"><i class="fa-solid fa-check"></i></div>
                            <h3 style="color: #0f172a; margin-bottom: 5px;">Booking Confirmed!</h3>
                           
                        </div>
                        
                        <div class="booking-id">Booking ID: #${bookingID}</div>

                        <!-- Live Status Tracker -->
                        <div class="status-track">
                            <div class="track-step active">
                                <div class="dot"></div>
                                <span>Pending</span>
                            </div>
                            <div class="track-step" id="step-accepted">
                                <div class="dot"></div>
                                <span>Accepted</span>
                            </div>
                            <div class="track-step">
                                <div class="dot"></div>
                                <span>On Way</span>
                            </div>
                            <div class="track-step">
                                <div class="dot"></div>
                                <span>Working</span>
                            </div>
                        </div>

                        <!-- Worker Card -->
                        <div class="worker-snippet">
                            <img src="${workerImgSrc}" alt="Worker">
                            <div class="ws-info">
                                <h4>${workerName}</h4>
                                <div class="ws-rating"><i class="fa-solid fa-star"></i> ${workerRating}</div>
                                <span class="verified-badge"><i class="fa-solid fa-shield-halved"></i> CNIC Verified</span>
                            </div>
                            <div class="ws-actions">
                                <button class="btn-icon call" title="Call"><i class="fa-solid fa-phone"></i></button>
                                <button class="btn-icon chat" title="Chat"><i class="fa-solid fa-comment"></i></button>
                            </div>
                        </div>

                        <!-- Details -->
                        <div class="booking-summary">
                            <div class="bs-row"><i class="fa-regular fa-calendar"></i> <span>${date} at ${time}</span></div>
                            <div class="bs-row"><i class="fa-solid fa-location-dot"></i> <span>${location}</span></div>
                            <div class="bs-row"><i class="fa-solid fa-wallet"></i> <span>Est. Charges: Rs. 1,500</span></div>
                        </div>

                        <div style="margin-top: 20px; text-align: center;">
                            <a href="user-dashboard.html" class="btn btn-primary" style="width: 100%;">Go to Dashboard</a>
                        </div>
                    </div>
                `;

                // ------------------------------------------------
                // Activate Call & Chat Buttons
                // ------------------------------------------------
                
                // 1. Call Button Logic
                const callBtn = bookingCard.querySelector('.btn-icon.call');
                if(callBtn) {
                    callBtn.addEventListener('click', () => {
                        // Opens phone dialer
                        window.location.href = 'tel:+923001234567';
                    });
                }

                // 2. Chat Button Logic
                const chatBtn = bookingCard.querySelector('.btn-icon.chat');
                if(chatBtn) {
                    chatBtn.addEventListener('click', () => {
                        // Check if chat is already open
                        if(document.querySelector('.chat-widget')) return;

                        const chatHTML = `
                            <div class="chat-widget">
                                <div class="chat-header">
                                    <div class="chat-header-user">
                                        <img src="${workerImgSrc}" alt="User">
                                        <div>
                                            <h4 style="font-size:0.95rem; margin:0;">${workerName}</h4>
                                            <span style="font-size:0.7rem; opacity:0.8;">Online</span>
                                        </div>
                                    </div>
                                    <i class="fa-solid fa-xmark" style="cursor:pointer; font-size:1.2rem;" onclick="this.closest('.chat-widget').remove()"></i>
                                </div>
                                <div class="chat-body" id="chat-body">
                                    <div class="chat-message received">Hello! Thanks for booking. I'll be there on time.</div>
                                </div>
                                <div class="chat-footer">
                                    <input type="text" class="chat-input" id="chat-input" placeholder="Type a message...">
                                    <button class="btn-send" id="btn-send"><i class="fa-solid fa-paper-plane"></i></button>
                                </div>
                            </div>
                        `;
                        document.body.insertAdjacentHTML('beforeend', chatHTML);

                        // Chat Interaction Logic
                        const input = document.getElementById('chat-input');
                        const sendBtn = document.getElementById('btn-send');
                        const chatBody = document.getElementById('chat-body');

                        const sendMessage = () => {
                            const text = input.value.trim();
                            if(text) {
                                chatBody.innerHTML += `<div class="chat-message sent">${text}</div>`;
                                input.value = '';
                                chatBody.scrollTop = chatBody.scrollHeight;

                                // Auto Reply Simulation
                                setTimeout(() => {
                                    chatBody.innerHTML += `<div class="chat-message received">Okay, noted!</div>`;
                                    chatBody.scrollTop = chatBody.scrollHeight;
                                }, 1500);
                            }
                        };

                        sendBtn.addEventListener('click', sendMessage);
                        input.addEventListener('keypress', (e) => {
                            if(e.key === 'Enter') sendMessage();
                        });
                    });
                }

                // ------------------------------------------------
                // 5. Cancel, Reschedule & Payment Logic
                // ------------------------------------------------
                
                // Helper to create modal
                const showModal = (contentHTML) => {
                    const modal = document.createElement('div');
                    modal.className = 'modal-overlay';
                    modal.innerHTML = `<div class="modal-card">${contentHTML}</div>`;
                    document.body.appendChild(modal);
                    return modal;
                };

                // CANCEL Logic
                const cancelBtn = bookingCard.querySelector('.btn-action.cancel');
                if(cancelBtn) {
                    cancelBtn.addEventListener('click', () => {
                        const modal = showModal(`
                            <div style="color: #ef4444; font-size: 3rem; margin-bottom: 10px;"><i class="fa-solid fa-circle-exclamation"></i></div>
                            <h3>Cancel Booking?</h3>
                            <p><strong>Cancellation Policy:</strong> Cancellation within 15 mins is free. After that, a 5% service fee may apply.</p>
                            <div class="modal-actions">
                                <button class="btn-modal cancel" onclick="this.closest('.modal-overlay').remove()">No, Keep it</button>
                                <button class="btn-modal danger" id="confirm-cancel">Yes, Cancel</button>
                            </div>
                        `);
                        
                        document.getElementById('confirm-cancel').addEventListener('click', () => {
                            modal.remove();
                            bookingCard.innerHTML = `
                                <div style="text-align:center; padding:40px 20px;">
                                    <div style="font-size:3rem; color:#ef4444; margin-bottom:15px;"><i class="fa-solid fa-ban"></i></div>
                                    <h3>Booking Cancelled</h3>
                                    <p style="color:#64748b;">Your booking has been cancelled successfully.</p>
                                    <a href="index.html" class="btn btn-outline" style="margin-top:20px;">Back to Home</a>
                                </div>
                            `;
                        });
                    });
                }

                // RESCHEDULE Logic
                const rescheduleBtn = bookingCard.querySelector('.btn-action.reschedule');
                if(rescheduleBtn) {
                    rescheduleBtn.addEventListener('click', () => {
                        const modal = showModal(`
                            <h3>Reschedule Booking</h3>
                            <p>Select a new date and time for your service.</p>
                            <input type="date" class="form-control" style="margin-bottom:10px;" id="new-date">
                            <input type="time" class="form-control" style="margin-bottom:20px;" id="new-time">
                            <div class="modal-actions">
                                <button class="btn-modal cancel" onclick="this.closest('.modal-overlay').remove()">Close</button>
                                <button class="btn-modal confirm" id="confirm-reschedule">Update</button>
                            </div>
                        `);

                        document.getElementById('confirm-reschedule').addEventListener('click', () => {
                            const newDate = document.getElementById('new-date').value;
                            const newTime = document.getElementById('new-time').value;
                            if(newDate && newTime) {
                                modal.remove();
                                showCustomModal('Success', `Booking rescheduled to ${newDate} at ${newTime}`, 'success');
                                // In a real app, update the UI date here
                            }
                        });
                    });
                }

                // 4. Simulate "Accepted" Notification after 3 seconds
                setTimeout(() => {
                    const acceptedStep = document.getElementById('step-accepted');
                    if(acceptedStep) {
                        // Show Toast Notification
                        const toast = document.createElement('div');
                        toast.className = 'toast-notification';
                        toast.innerHTML = `<i class="fa-solid fa-bell"></i> Your request has been sent. We will let you know when they respond.`;
                        document.body.appendChild(toast);
                        
                        setTimeout(() => toast.remove(), 4000);
                    }
                }, 3000);

            }, 1500);
        });
    }

    // ----------------------------------------------------
    // 9. DASHBOARD LOGIC (LINKING USER, PROVIDER & ADMIN)
    // ----------------------------------------------------
    
    // Check which dashboard is currently open
    const isUserDash = document.getElementById('user-dash-container');
    const isProviderDash = document.getElementById('provider-dash-container');
    const isAdminDash = document.getElementById('admin-dash-container');

    // --- USER DASHBOARD LOGIC ---
    if (isUserDash) {
        const bookingContainer = document.getElementById('user-active-booking');
        
        // Load User Name
        const userNameEl = document.getElementById('dashboard-username');
        const storedName = localStorage.getItem('mazdoor_user_name');
        if (userNameEl && storedName) {
            userNameEl.innerText = storedName;
        }

        // Load User Email
        const userEmailEl = document.getElementById('user-email-display');
        const storedEmail = localStorage.getItem('mazdoor_current_email');
        if (userEmailEl && storedEmail) {
            userEmailEl.value = storedEmail;
        }

        // Profile Update Logic
        const profileForm = document.getElementById('user-profile-form');
        if (profileForm) {
            const nameInput = document.getElementById('user-name-input');
            if (nameInput && storedName) nameInput.value = storedName;

            profileForm.addEventListener('submit', (e) => {
                e.preventDefault();
                const newName = nameInput.value;
                if (newName) {
                    localStorage.setItem('mazdoor_user_name', newName);
                    if (userNameEl) userNameEl.innerText = newName;
                    showCustomModal('Success', 'Profile Updated Successfully!', 'success');
                }
            });
        }

        const storedBooking = JSON.parse(localStorage.getItem('mazdoor_active_booking'));

        if (storedBooking && storedBooking.status !== 'cancelled') {
            // Determine Status Color/Text
            let statusColor = '#f59e0b'; // pending (orange)
            let statusText = 'Pending Approval';
            let progressWidth = '10%';
            let trackingUI = ''; // New variable for tracking
            let paymentUI = ''; // New variable for payment

            if (storedBooking.status === 'completed') {
                statusColor = '#166534'; 
                statusText = 'Job Completed';
                progressWidth = '100%';
                trackingUI = ''; // Stop tracking
            } else if (storedBooking.status === 'accepted') {
                statusColor = '#22c55e'; // green
                statusText = 'Worker Arriving';
                progressWidth = '60%';
                
                // Tracking UI HTML
                trackingUI = `
                    <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #f1f5f9;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                            <span style="font-size: 0.9rem; font-weight: 600; color: #334155;"><i class="fa-solid fa-location-crosshairs" style="color: #ef4444;"></i> Live Tracking</span>
                            <span style="font-size: 0.85rem; color: #22c55e; font-weight: 600;" id="eta-text">15 mins away</span>
                        </div>
                        <div style="position: relative; height: 8px; background: #e2e8f0; border-radius: 4px; margin: 15px 0;">
                            <div id="track-progress" style="position: absolute; left: 0; top: 0; height: 100%; width: 0%; background: #22c55e; border-radius: 4px; transition: width 0.5s linear;"></div>
                            <div id="track-icon" style="position: absolute; left: 0%; top: -12px; transform: translateX(-50%); transition: left 0.5s linear; color: #22c55e; font-size: 1rem; background: white; border-radius: 50%; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 5px rgba(0,0,0,0.15);">
                                <i class="fa-solid fa-motorcycle"></i>
                            </div>
                        </div>
                        <p style="font-size: 0.8rem; color: #64748b; display: flex; align-items: center; gap: 8px;">
                            <i class="fa-solid fa-map-pin" style="color: #64748b;"></i> Current Location: <span id="worker-loc" style="color: #334155; font-weight: 500;">Kalma Chowk</span>
                        </p>
                    </div>
                `;
            }

            // Payment UI Logic
            if (storedBooking.paymentStatus === 'paid') {
                paymentUI = `<div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #f1f5f9; display:flex; justify-content:space-between; align-items:center;">
                                <span style="font-weight:600; color:#334155;">Payment Status</span>
                                <span class="payment-status-badge"><i class="fa-solid fa-check"></i> Paid</span>
                             </div>`;
            } else {
                paymentUI = `<div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #f1f5f9; display:flex; justify-content:space-between; align-items:center;">
                                <div>
                                    <span style="font-weight:600; color:#334155; display:block;">Total: Rs. ${storedBooking.price || 1500}</span>
                                    <small style="color:#64748b;">Pending Payment</small>
                                </div>
                                <button class="btn btn-primary" id="dash-pay-btn" style="padding: 8px 20px; font-size: 0.9rem;">Pay Now</button>
                             </div>`;
            }

            bookingContainer.innerHTML = `
                <div class="active-booking-card">
                    <div class="abc-header">
                        <span style="color: #64748b;">Booking ID: #${storedBooking.id}</span>
                        <span style="color: ${statusColor}; font-weight: 600; background: ${statusColor}20; padding: 2px 8px; border-radius: 4px;">${statusText}</span>
                    </div>
                    <div class="abc-body">
                        <div style="display: flex; align-items: center; gap: 15px; flex: 1; cursor: pointer;" onclick="window.location.href='worker-detail.html?id=${storedBooking.workerId || 1}'" title="View Profile">
                            <img src="${storedBooking.workerImg}" alt="Worker">
                            <div class="abc-info">
                                <h4>${storedBooking.workerName}</h4>
                                <p style="font-size: 0.9rem; color: #64748b;">${storedBooking.service} • ${storedBooking.date} at ${storedBooking.time || '10:00 AM'}</p>
                                ${storedBooking.status !== 'accepted' ? `<div class="live-track-bar"><div class="fill" style="width: ${progressWidth}; background: ${statusColor}"></div></div>` : ''}
                            </div>
                        </div>
                        <div style="display: flex; gap: 10px; margin-left: auto;">
                            <button class="btn-icon-dash btn-call-dash" style="background: #dcfce7; color: #16a34a; border: none;" title="Call Worker"><i class="fa-solid fa-phone"></i></button>
                            <button class="btn-icon-dash btn-chat-dash" style="background: #dbeafe; color: #2563eb; border: none;" title="Chat with Worker"><i class="fa-solid fa-comment"></i></button>
                            <button class="btn-icon-dash btn-reschedule-dash" style="background: #fef3c7; color: #d97706; border: none;" title="Reschedule Booking"><i class="fa-solid fa-calendar-days"></i></button>
                            <button class="btn-icon-dash btn-cancel-dash" style="background: #fee2e2; color: #ef4444; border: none;" title="Cancel Booking"><i class="fa-solid fa-xmark"></i></button>
                        </div>
                    </div>
                    ${trackingUI}
                    ${paymentUI}
                </div>
            `;

            // Dashboard Payment Button Logic
            const dashPayBtn = document.getElementById('dash-pay-btn');
            if (dashPayBtn) {
                dashPayBtn.addEventListener('click', () => {
                    const modal = document.createElement('div');
                    modal.className = 'modal-overlay';
                    modal.innerHTML = `
                        <div class="modal-card">
                            <h3>Select Payment Method</h3>
                            <p>Total Amount: <strong>Rs. ${storedBooking.price || 1500}</strong></p>
                            <div class="payment-options">
                                <label class="payment-option"><input type="radio" name="pay" value="jazzcash"> JazzCash</label>
                                <label class="payment-option"><input type="radio" name="pay" value="easypaisa"> Easypaisa</label>
                                <label class="payment-option"><input type="radio" name="pay" value="card"> Credit/Debit Card</label>
                            </div>
                            <div class="modal-actions">
                                <button class="btn-modal cancel" onclick="this.closest('.modal-overlay').remove()">Cancel</button>
                                <button class="btn-modal confirm" id="confirm-dash-payment">Pay Now</button>
                            </div>
                        </div>
                    `;
                    document.body.appendChild(modal);

                    document.getElementById('confirm-dash-payment').addEventListener('click', () => {
                        const price = parseInt(storedBooking.price || 1500);
                        let userBal = parseInt(localStorage.getItem('mazdoor_user_balance') || 2500);
                        
                        if (userBal < price) {
                            modal.remove();
                            showCustomModal('Insufficient Balance', 'Please top up your wallet to pay.', 'error');
                            return;
                        }

                        // Transfer Funds: Deduct from User, Add to Provider
                        userBal -= price;
                        localStorage.setItem('mazdoor_user_balance', userBal);
                        
                        let provBal = parseInt(localStorage.getItem('mazdoor_provider_balance') || 15400);
                        provBal += price;
                        localStorage.setItem('mazdoor_provider_balance', provBal);

                        storedBooking.paymentStatus = 'paid';
                        storedBooking.status = 'completed'; // Mark as completed
                        localStorage.setItem('mazdoor_active_booking', JSON.stringify(storedBooking));
                        modal.remove();
                        showCustomModal('Payment Successful', 'Amount transferred to worker. Job Completed.', 'success', () => location.reload());
                    });
                });
            }
            
            // Simulation Logic for Tracking
            if (storedBooking.status === 'accepted') {
                let progress = 0;
                const trackBar = document.getElementById('track-progress');
                const trackIcon = document.getElementById('track-icon');
                const etaText = document.getElementById('eta-text');
                const locText = document.getElementById('worker-loc');
                
                if(trackBar && trackIcon) {
                    // Clear any existing interval
                    if(window.trackingInterval) clearInterval(window.trackingInterval);

                    window.trackingInterval = setInterval(() => {
                        progress += 0.2; // Speed of simulation
                        if(progress > 100) progress = 100;
                        
                        trackBar.style.width = `${progress}%`;
                        trackIcon.style.left = `${progress}%`;
                        
                        // Update ETA & Location based on progress
                        if(progress < 20) {
                            etaText.innerText = "15 mins away";
                            if(locText) locText.innerText = "Kalma Chowk";
                        } else if (progress < 40) {
                            etaText.innerText = "12 mins away";
                            if(locText) locText.innerText = "Garden Town";
                        } else if (progress < 60) {
                            etaText.innerText = "8 mins away";
                            if(locText) locText.innerText = "Ferozepur Road";
                        } else if (progress < 80) {
                            etaText.innerText = "5 mins away";
                            if(locText) locText.innerText = "Model Town Entrance";
                        } else if (progress < 98) {
                            etaText.innerText = "Arriving soon";
                            if(locText) locText.innerText = "Near your street";
                        } else {
                            etaText.innerText = "Arrived";
                            if(locText) locText.innerText = "At your doorstep";
                            clearInterval(window.trackingInterval);
                        }
                    }, 200);
                }
            }
        } else {
            bookingContainer.innerHTML = `
                <div style="text-align: center; padding: 30px; background: white; border-radius: 15px; border: 1px dashed #cbd5e1;">
                    <i class="fa-regular fa-calendar-xmark" style="font-size: 2rem; color: #cbd5e1; margin-bottom: 10px;"></i>
                    <p style="color: #64748b;">No active bookings found.</p>
                    <a href="index.html#workers" class="btn btn-primary" style="margin-top: 10px; font-size: 0.8rem; padding: 8px 20px;">Book Now</a>
                </div>
            `;
        }
    }

    // --- PROVIDER DASHBOARD LOGIC ---
    if (isProviderDash) {
        const requestsContainer = document.getElementById('provider-requests-container');
        
        // Load Provider Name
        const providerNameEl = document.getElementById('provider-username');
        const storedProvName = localStorage.getItem('mazdoor_provider_name');
        if (providerNameEl && storedProvName) {
            providerNameEl.innerText = storedProvName;
        }

        // Profile Update Logic
        const provProfileForm = document.getElementById('provider-profile-form');
        if (provProfileForm) {
            const provNameInput = document.getElementById('provider-name-input');
            if (provNameInput && storedProvName) provNameInput.value = storedProvName;

            provProfileForm.addEventListener('submit', (e) => {
                e.preventDefault();
                const newName = provNameInput.value;
                if (newName) {
                    localStorage.setItem('mazdoor_provider_name', newName);
                    if (providerNameEl) providerNameEl.innerText = newName;
                    alert('Profile Updated Successfully!');
                }
            });
        }

        const storedBooking = JSON.parse(localStorage.getItem('mazdoor_active_booking'));

        // Only show if status is pending
        if (storedBooking && storedBooking.status === 'pending') {
            requestsContainer.innerHTML = `
                <div class="active-booking-card" style="border-left-color: #22c55e; animation: slideUp 0.5s ease;">
                    <div class="abc-header">
                        <span><i class="fa-solid fa-location-dot"></i> ${storedBooking.location}</span>
                        <span style="background: #dcfce7; color: #166534; padding: 2px 10px; border-radius: 10px; font-size: 0.8rem;">New Request</span>
                    </div>
                    <div class="abc-body" style="align-items: flex-start;">
                        <div class="abc-info">
                            <h4>${storedBooking.service} Required</h4>
                            <p style="font-size: 0.9rem; color: #64748b; margin-bottom: 10px;">Customer: Areesha • Est. Earnings: Rs. ${storedBooking.price}</p>
                            <div style="display: flex; gap: 10px;">
                                <button class="btn btn-primary" id="btn-accept-job" style="padding: 8px 20px; font-size: 0.9rem;">Accept</button>
                                <button class="btn btn-outline" id="btn-decline-job" style="padding: 8px 20px; font-size: 0.9rem; border-color: #ef4444; color: #ef4444;">Decline</button>
                            </div>
                        </div>
                    </div>
                </div>
            `;

            // Add Event Listeners for Accept/Decline
            document.getElementById('btn-accept-job').addEventListener('click', () => {
                storedBooking.status = 'accepted';
                localStorage.setItem('mazdoor_active_booking', JSON.stringify(storedBooking));
                showCustomModal('Job Accepted', 'The user has been notified.', 'success', () => location.reload());
            });

            document.getElementById('btn-decline-job').addEventListener('click', () => {
                localStorage.removeItem('mazdoor_active_booking');
                showCustomModal('Job Declined', 'You have declined this job request.', 'info', () => location.reload());
            });

        } else {
            requestsContainer.innerHTML = `
                <div style="text-align: center; padding: 40px; color: #94a3b8;">
                    <i class="fa-solid fa-mug-hot" style="font-size: 2rem; margin-bottom: 10px;"></i>
                    <p>No new job requests at the moment.</p>
                </div>
            `;
        }
    }

    // --- ADMIN DASHBOARD LOGIC ---
    if (isAdminDash) {
        const verificationList = document.getElementById('admin-verification-list');
        
        // We use event delegation for the dynamic buttons
        if(verificationList) {
            verificationList.addEventListener('click', (e) => {
                if(e.target.classList.contains('btn-approve')) {
                    const item = e.target.closest('.fav-item');
                    item.style.background = '#dcfce7';
                    e.target.innerText = 'Approved';
                    e.target.disabled = true;
                    setTimeout(() => item.remove(), 1000); // Remove after 1 sec
                    
                    // Update stats (Simulated)
                    const workerCount = document.getElementById('stat-workers');
                    if(workerCount) workerCount.innerText = parseInt(workerCount.innerText) + 1;
                }
                
                if(e.target.classList.contains('btn-reject')) {
                    const item = e.target.closest('.fav-item');
                    item.style.background = '#fee2e2';
                    setTimeout(() => item.remove(), 1000);
                }
            });
        }

        // Global function for inline table deletes
        window.confirmDelete = (btn) => {
            showCustomModal('Confirm Delete', 'Are you sure you want to delete this record?', 'warning', () => {
                btn.closest('tr').remove();
            }, true);
        };

        // 1. Populate Users Table
        const usersTableBody = document.querySelector('#users-table tbody');
        if (usersTableBody) {
            const users = [
                { name: 'Ali Khan', email: 'ali@example.com', role: 'User', status: 'Active' },
                { name: 'Areesha Asif', email: 'areesha@example.com', role: 'User', status: 'Active' },
                { name: 'John Doe', email: 'john@test.com', role: 'User', status: 'Blocked' },
                { name: 'Fatima Bibi', email: 'fatima@example.com', role: 'User', status: 'Active' }
            ];
            users.forEach(user => {
                usersTableBody.innerHTML += `
                    <tr>
                        <td><div style="display:flex; align-items:center; gap:10px;"><img src="https://ui-avatars.com/api/?name=${user.name}&background=random" style="width:30px;height:30px;border-radius:50%;"> ${user.name}</div></td>
                        <td>${user.email}</td>
                        <td>${user.role}</td>
                        <td><span class="badge-status ${user.status.toLowerCase()}">${user.status}</span></td>
                        <td><button class="btn-sm-action delete" onclick="confirmDelete(this)"><i class="fa-solid fa-trash"></i></button></td>
                    </tr>
                `;
            });
        }

        // 2. Populate Workers Table
        const workersTableBody = document.querySelector('#workers-table tbody');
        if (workersTableBody) {
            const workers = [
                { name: 'Usman Khan', profession: 'Plumber', earnings: 'Rs. 15,400', status: 'Active' },
                { name: 'Sana Malik', profession: 'Interior', earnings: 'Rs. 45,000', status: 'Active' },
                { name: 'Bilal Hassan', profession: 'AC Tech', earnings: 'Rs. 8,200', status: 'Active' },
                { name: 'Rashid Minhas', profession: 'Carpenter', earnings: 'Rs. 0', status: 'Blocked' }
            ];
            workers.forEach(worker => {
                workersTableBody.innerHTML += `
                    <tr>
                        <td><div style="display:flex; align-items:center; gap:10px;"><img src="https://ui-avatars.com/api/?name=${worker.name}&background=random" style="width:30px;height:30px;border-radius:50%;"> ${worker.name}</div></td>
                        <td>${worker.profession}</td>
                        <td>${worker.earnings}</td>
                        <td><span class="badge-status ${worker.status.toLowerCase()}">${worker.status}</span></td>
                        <td>
                            <button class="btn-sm-action view"><i class="fa-solid fa-eye"></i></button>
                            <button class="btn-sm-action delete" onclick="confirmDelete(this)"><i class="fa-solid fa-trash"></i></button>
                        </td>
                    </tr>
                `;
            });
        }

        // 3. Populate Finances Table
        const financesTableBody = document.querySelector('#finances-table tbody');
        if (financesTableBody) {
            const transactions = [
                { id: '#TRX-9981', user: 'Ali Khan', amount: 'Rs. 1,500', date: '15 Oct 2024', status: 'Completed' },
                { id: '#TRX-9982', user: 'Areesha', amount: 'Rs. 800', date: '14 Oct 2024', status: 'Completed' },
                { id: '#TRX-9983', user: 'John Doe', amount: 'Rs. 2,200', date: '12 Oct 2024', status: 'Pending' },
                { id: '#TRX-9984', user: 'Fatima', amount: 'Rs. 5,000', date: '10 Oct 2024', status: 'Completed' }
            ];
            transactions.forEach(trx => {
                financesTableBody.innerHTML += `
                    <tr>
                        <td>${trx.id}</td>
                        <td>${trx.user}</td>
                        <td>${trx.amount}</td>
                        <td>${trx.date}</td>
                        <td><span class="badge-status ${trx.status === 'Completed' ? 'active' : 'pending'}">${trx.status}</span></td>
                    </tr>
                `;
            });
        }

        // Reset System Button (For Demo Purposes)
        const resetBtn = document.createElement('button');
        resetBtn.innerText = 'Reset System Data';
        resetBtn.className = 'btn btn-secondary';
        resetBtn.style.marginTop = '20px';
        resetBtn.style.fontSize = '0.8rem';
        resetBtn.onclick = () => {
            localStorage.removeItem('mazdoor_active_booking');
            showCustomModal('System Reset', 'All bookings cleared.', 'success', () => location.reload());
        };
        const sidebar = document.querySelector('.dash-sidebar');
        if(sidebar) sidebar.appendChild(resetBtn);
    }

    // ----------------------------------------------------
    // 7. Dashboard Specific Logic
    // ----------------------------------------------------
    const dashEmergencyBtn = document.getElementById('dash-emergency-btn');
    if (dashEmergencyBtn) {
        dashEmergencyBtn.addEventListener('click', () => {
            // Reusing the modal logic
            const modal = document.createElement('div');
            modal.className = 'modal-overlay';
            modal.innerHTML = `
                <div class="modal-card">
                    <div style="color: #dc2626; font-size: 3rem; margin-bottom: 10px;"><i class="fa-solid fa-triangle-exclamation"></i></div>
                    <h3 style="color: #dc2626;">Emergency Assistance</h3>
                    <p>Who do you want to contact?</p>
                    <div style="display: flex; flex-direction: column; gap: 10px; margin-bottom: 20px;">
                        <a href="tel:15" style="padding: 12px; background: #fee2e2; color: #dc2626; border-radius: 8px; text-decoration: none; font-weight: 600; display: flex; align-items: center; justify-content: center; gap: 10px;">
                            <i class="fa-solid fa-shield-halved"></i> Police (15)
                        </a>
                        <a href="tel:1122" style="padding: 12px; background: #dcfce7; color: #166534; border-radius: 8px; text-decoration: none; font-weight: 600; display: flex; align-items: center; justify-content: center; gap: 10px;">
                            <i class="fa-solid fa-truck-medical"></i> Rescue (1122)
                        </a>
                    </div>
                    <button class="btn-modal cancel" onclick="this.closest('.modal-overlay').remove()" style="width: 100%;">Close</button>
                </div>
            `;
            document.body.appendChild(modal);
        });
    }

    // ----------------------------------------------------
    // 8. Login Form Logic
    // ----------------------------------------------------
    // NOTE: The frontend-only login and signup logic has been removed.
    // Form submissions are now correctly handled by the Laravel backend (AuthController),
    // which was being prevented by the old JavaScript code.

    // ----------------------------------------------------
    // 10. GLOBAL DASHBOARD FUNCTIONALITIES (Wallet & Menus)
    // ----------------------------------------------------

    // --- Wallet Logic (User & Provider) ---
    const updateBalanceUI = (role, elementId) => {
        const balanceEl = document.getElementById(elementId);
        if (!balanceEl) return;

        let balance = localStorage.getItem(`mazdoor_${role}_balance`);
        if (!balance) {
            // Default balances if not set
            balance = role === 'user' ? 2500 : 15400;
            localStorage.setItem(`mazdoor_${role}_balance`, balance);
        }
        balanceEl.innerText = `Rs. ${parseInt(balance).toLocaleString()}`;
    };

    // Initialize Balances
    updateBalanceUI('user', 'user-balance');
    updateBalanceUI('provider', 'provider-balance');

    // User: Top Up Functionality
    const topUpBtns = document.querySelectorAll('.btn-top-up');
    topUpBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            showInputModal('Add Funds', 'Enter amount to add to wallet (Rs):', '500', (amount) => {
                if (amount && !isNaN(amount) && parseInt(amount) > 0) {
                let current = parseInt(localStorage.getItem('mazdoor_user_balance') || 2500);
                current += parseInt(amount);
                localStorage.setItem('mazdoor_user_balance', current);
                updateBalanceUI('user', 'user-balance');
                showCustomModal('Success', `Rs. ${amount} added to your wallet.`, 'success');
                }
            });
        });
    });

    // Provider: Withdraw Functionality
    const withdrawBtn = document.getElementById('btn-withdraw');
    if (withdrawBtn) {
        withdrawBtn.addEventListener('click', () => {
            let current = parseInt(localStorage.getItem('mazdoor_provider_balance') || 15400);
            showInputModal('Withdraw Funds', `Available Balance: Rs. ${current}\nEnter amount to withdraw:`, current, (amount) => {
                if (amount && !isNaN(amount) && parseInt(amount) > 0) {
                if (parseInt(amount) > current) {
                    showCustomModal('Error', 'Insufficient balance!', 'error');
                } else {
                    current -= parseInt(amount);
                    localStorage.setItem('mazdoor_provider_balance', current);
                    updateBalanceUI('provider', 'provider-balance');
                    showCustomModal('Success', `Withdrawal request for Rs. ${amount} submitted successfully.`, 'success');
                }
                }
            });
        });
    }

    // ----------------------------------------------------
    // 11. DASHBOARD VIEW SWITCHING
    // ----------------------------------------------------
    const dashboardContainerForViews = document.querySelector('.dashboard-container');
    if (dashboardContainerForViews) {
        const menuItems = dashboardContainerForViews.querySelectorAll('.dash-menu a');
        const views = dashboardContainerForViews.querySelectorAll('.dash-view');

        const switchView = (viewId) => {
            views.forEach(view => view.style.display = 'none');
            const targetView = document.getElementById(viewId);
            if (targetView) {
                targetView.style.display = 'block';
            }
        };

        menuItems.forEach(item => {
            item.addEventListener('click', (e) => {
                if (item.classList.contains('logout-link') || item.getAttribute('href') !== '#') return;
                e.preventDefault();

                menuItems.forEach(i => i.classList.remove('active'));
                item.classList.add('active');

                const targetViewId = 'view-' + item.id.split('-')[1];
                switchView(targetViewId);
            });
        });

        // On page load, ensure the correct view is shown
        const activeOnLoad = dashboardContainerForViews.querySelector('.dash-menu a.active');
        if (activeOnLoad) {
            const initialViewId = 'view-' + activeOnLoad.id.split('-')[1];
            switchView(initialViewId);
        }

        // Make quick action history button work
        const historyActionBtn = document.getElementById('action-history');
        const bookingsMenuBtn = document.getElementById('menu-bookings');
        if(historyActionBtn && bookingsMenuBtn) {
            historyActionBtn.addEventListener('click', () => {
                bookingsMenuBtn.click(); // Simulate a click on the "My Bookings" menu item
            });
        }
    }

    // ----------------------------------------------------
    // 12. DYNAMIC PROFILE PICTURE UPLOAD
    // ----------------------------------------------------
    const profilePicInput = document.getElementById('profile-pic-input');
    const profilePicImg = document.getElementById('profile-pic-img');
    const dashContainer = document.querySelector('.dashboard-container');

    if (profilePicInput && profilePicImg && dashContainer) {
        const dashboardId = dashContainer.id || 'generic_dashboard'; // e.g., 'user-dash-container'
        const storageKey = `mazdoor_profile_pic_${dashboardId}`;

        // Load saved picture from localStorage
        const savedPic = localStorage.getItem(storageKey);
        if (savedPic) {
            profilePicImg.src = savedPic;
        }

        profilePicInput.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (event) => {
                    const imgDataUrl = event.target.result;
                    profilePicImg.src = imgDataUrl;
                    // Save to localStorage for persistence
                    localStorage.setItem(storageKey, imgDataUrl);
                };
                reader.readAsDataURL(file);
            }
        });
    }

    // ----------------------------------------------------
    // 13. FAVORITES BOOKING
    // ----------------------------------------------------
    const allFavoritesLists = document.querySelectorAll('.fav-list');
    allFavoritesLists.forEach(list => {
        list.addEventListener('click', (e) => {
            const bookButton = e.target.closest('.btn-sm-book');
            if (bookButton) {
                const workerId = bookButton.dataset.workerId;
                if (workerId) {
                    window.location.href = `worker-detail.html?id=${workerId}`;
                }
            }
        });
    });

    // ----------------------------------------------------
    // 14. DASHBOARD INTERACTIONS (NOTIFICATIONS, CALL, CHAT)
    // ----------------------------------------------------

    // --- Notification Panel ---
    const notificationBtn = document.getElementById('notification-btn');
    if (notificationBtn) {
        notificationBtn.addEventListener('click', (e) => {
            e.stopPropagation(); // Prevent click from closing panel immediately

            // Remove existing panel if any
            const existingPanel = document.querySelector('.notifications-panel');
            if (existingPanel) {
                existingPanel.remove();
                return;
            }
            
            // Create and show panel
            const panel = document.createElement('div');
            panel.className = 'notifications-panel';
            panel.innerHTML = `
                <div class="notifications-header">
                    <span>Notifications</span>
                    <span style="font-size: 0.8rem; cursor: pointer;">Mark all as read</span>
                </div>
                <div class="notifications-body">
                    <div class="notification-item">
                        <div class="notification-icon success"><i class="fa-solid fa-check"></i></div>
                        <div class="notification-content">
                            <p><strong>Usman Khan</strong> accepted your booking for Plumbing.</p>
                            <small>2 minutes ago</small>
                        </div>
                    </div>
                    <div class="notification-item">
                        <div class="notification-icon warning"><i class="fa-solid fa-wallet"></i></div>
                        <div class="notification-content">
                            <p>Your wallet balance is low. Please add funds.</p>
                            <small>1 hour ago</small>
                        </div>
                    </div>
                </div>
                <div class="notifications-footer">
                    <a href="#">View All Notifications</a>
                </div>
            `;
            document.body.appendChild(panel);

            // Close on outside click
            document.addEventListener('click', function closePanel(event) {
                if (!panel.contains(event.target) && !notificationBtn.contains(event.target)) {
                    panel.remove();
                    document.removeEventListener('click', closePanel);
                }
            });
        });
    }

    // --- Call & Chat Functionality (Event Delegation) ---
    document.body.addEventListener('click', (e) => {
        // Call Button
        const callBtn = e.target.closest('.btn-call-dash');
        if (callBtn) {
            window.location.href = 'tel:+923001234567';
        }

        // Chat Button
        const chatBtn = e.target.closest('.btn-chat-dash');
        if (chatBtn) {
            if (document.querySelector('.chat-widget')) return;

            const storedBooking = JSON.parse(localStorage.getItem('mazdoor_active_booking'));
            if (!storedBooking) {
                showCustomModal('No Active Booking', 'No active booking found to start a chat.', 'info');
                return;
            }
            
            const workerName = storedBooking.workerName;
            const workerImgSrc = storedBooking.workerImg;

            // Re-using the chat widget logic from booking success
            const chatHTML = `<div class="chat-widget"><div class="chat-header"><div class="chat-header-user"><img src="${workerImgSrc}" alt="User"><div><h4 style="font-size:0.95rem; margin:0;">${workerName}</h4><span style="font-size:0.7rem; opacity:0.8;">Online</span></div></div><i class="fa-solid fa-xmark" style="cursor:pointer; font-size:1.2rem;" onclick="this.closest('.chat-widget').remove()"></i></div><div class="chat-body" id="chat-body"><div class="chat-message received">Hello! I'm on my way.</div></div><div class="chat-footer"><input type="text" class="chat-input" id="chat-input" placeholder="Type a message..."><button class="btn-send" id="btn-send"><i class="fa-solid fa-paper-plane"></i></button></div></div>`;
            document.body.insertAdjacentHTML('beforeend', chatHTML);

            const input = document.getElementById('chat-input');
            const sendBtn = document.getElementById('btn-send');
            const chatBody = document.getElementById('chat-body');

            const sendMessage = () => {
                const text = input.value.trim();
                if(text) {
                    chatBody.innerHTML += `<div class="chat-message sent">${text}</div>`;
                    input.value = '';
                    chatBody.scrollTop = chatBody.scrollHeight;
                    setTimeout(() => { chatBody.innerHTML += `<div class="chat-message received">Okay, see you soon.</div>`; chatBody.scrollTop = chatBody.scrollHeight; }, 1500);
                }
            };

            sendBtn.addEventListener('click', sendMessage);
            input.addEventListener('keypress', (e) => { if(e.key === 'Enter') sendMessage(); });
        }

        // Cancel Button
        const cancelBtn = e.target.closest('.btn-cancel-dash');
        if (cancelBtn) {
            showCustomModal('Cancel Booking?', 'Are you sure you want to cancel this booking?', 'warning', () => {
                const storedBooking = JSON.parse(localStorage.getItem('mazdoor_active_booking'));
                if (storedBooking) {
                    storedBooking.status = 'cancelled';
                    localStorage.setItem('mazdoor_active_booking', JSON.stringify(storedBooking));
                }
                showCustomModal('Cancelled', 'Booking cancelled successfully.', 'info', () => location.reload());
            }, true);
        }

        // Reschedule Button
        const rescheduleBtn = e.target.closest('.btn-reschedule-dash');
        if (rescheduleBtn) {
            const storedBooking = JSON.parse(localStorage.getItem('mazdoor_active_booking'));
            if (storedBooking) {
                const modal = document.createElement('div');
                modal.className = 'modal-overlay';
                modal.innerHTML = `
                    <div class="modal-card">
                        <h3>Reschedule Booking</h3>
                        <p style="margin-bottom: 15px;">Current: <strong>${storedBooking.date}</strong> at <strong>${storedBooking.time || '10:00 AM'}</strong></p>
                        <div class="form-group" style="text-align: left;">
                            <label>New Date</label>
                            <input type="date" id="reschedule-date" class="form-control" value="${storedBooking.date}">
                        </div>
                        <div class="form-group" style="text-align: left;">
                            <label>New Time</label>
                            <input type="time" id="reschedule-time" class="form-control" value="${storedBooking.time || '10:00'}">
                        </div>
                        <div class="modal-actions">
                            <button class="btn-modal cancel" onclick="this.closest('.modal-overlay').remove()">Cancel</button>
                            <button class="btn-modal confirm" id="confirm-reschedule-dash">Update</button>
                        </div>
                    </div>
                `;
                document.body.appendChild(modal);

                document.getElementById('confirm-reschedule-dash').addEventListener('click', () => {
                    const newDate = document.getElementById('reschedule-date').value;
                    const newTime = document.getElementById('reschedule-time').value;
                    
                    if(newDate && newTime) {
                        storedBooking.date = newDate;
                        storedBooking.time = newTime;
                        localStorage.setItem('mazdoor_active_booking', JSON.stringify(storedBooking));
                        modal.remove();
                        showCustomModal('Success', 'Booking rescheduled successfully!', 'success', () => location.reload());
                    } else {
                        showCustomModal('Error', 'Please select both date and time.', 'error');
                    }
                });
            }
        }
    });

    // ----------------------------------------------------
    // 15. SLIDING AUTH ANIMATION
    // ----------------------------------------------------
    const signUpButton = document.getElementById('signUp');
    const signInButton = document.getElementById('signIn');
    const authContainer = document.getElementById('auth-container');
    const mobileSignUp = document.getElementById('mobile-signup-link');
    const mobileSignIn = document.getElementById('mobile-signin-link');

    if (authContainer) {
        if(signUpButton) signUpButton.addEventListener('click', () => authContainer.classList.add("right-panel-active"));
        if(signInButton) signInButton.addEventListener('click', () => authContainer.classList.remove("right-panel-active"));
        
        // Mobile Toggles
        if(mobileSignUp) mobileSignUp.addEventListener('click', () => authContainer.classList.add("right-panel-active"));
        if(mobileSignIn) mobileSignIn.addEventListener('click', () => authContainer.classList.remove("right-panel-active"));
    }

    // ----------------------------------------------------
    // 16. CLOSE AUTH BUTTON (Redirect Back)
    // ----------------------------------------------------
    const closeAuthBtn = document.getElementById('close-auth');
    if (closeAuthBtn) {
        closeAuthBtn.addEventListener('click', (e) => {
            e.preventDefault();
            if (document.referrer && document.referrer.indexOf(window.location.host) !== -1) {
                window.history.back();
            } else {
                window.location.href = 'index.html';
            }
        });
    }
});
