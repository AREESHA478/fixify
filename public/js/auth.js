/* ===================================================
   AUTH.JS — Fixify Multi-Step Authentication Logic
   =================================================== */

(function () {
  'use strict';

  // ── UTILITY ──────────────────────────────────────────
  const $ = id => document.getElementById(id);
  const $$ = sel => document.querySelectorAll(sel);

  function showError(input, msg) {
    input.classList.remove('valid');
    input.classList.add('invalid');
    let hint = input.parentElement.querySelector('.auth-hint');
    if (!hint) { hint = document.createElement('div'); hint.className = 'auth-hint error'; input.parentElement.appendChild(hint); }
    hint.className = 'auth-hint error';
    hint.innerHTML = `<i class="fa-solid fa-circle-exclamation"></i> ${msg}`;
  }
  function showSuccess(input) {
    input.classList.remove('invalid');
    input.classList.add('valid');
    const hint = input.parentElement.querySelector('.auth-hint');
    if (hint) hint.remove();
  }
  function clearState(input) {
    input.classList.remove('valid', 'invalid');
    const hint = input.parentElement.querySelector('.auth-hint');
    if (hint) hint.remove();
  }
  function showToast(msg, type = 'warning') {
    let container = $('auth-toast-container');
    if (!container) {
      container = document.createElement('div');
      container.id = 'auth-toast-container';
      container.style.cssText = 'position:fixed;top:20px;right:20px;z-index:9999;display:flex;flex-direction:column;gap:8px;pointer-events:none';
      document.body.appendChild(container);
    }
    const colors = { warning: '#F59E0B', success: '#22C55E', danger: '#EF4444' };
    const toast = document.createElement('div');
    toast.style.cssText = `background:#1F1F1F;color:#fff;padding:12px 18px;border-radius:10px;font-size:0.82rem;font-weight:500;box-shadow:0 8px 24px rgba(0,0,0,0.25);border-left:4px solid ${colors[type] || colors.warning};min-width:240px;animation:slideInRight 0.3s ease;pointer-events:all`;
    toast.textContent = msg;
    container.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
  }

  // ── PARTICLES ─────────────────────────────────────────
  function initParticles() {
    const container = document.querySelector('.auth-particles');
    if (!container) return;
    for (let i = 0; i < 18; i++) {
      const p = document.createElement('div');
      p.className = 'auth-particle';
      p.style.left = Math.random() * 100 + '%';
      p.style.width = p.style.height = (Math.random() * 4 + 2) + 'px';
      p.style.animationDuration = (Math.random() * 12 + 8) + 's';
      p.style.animationDelay = (Math.random() * 10) + 's';
      p.style.opacity = Math.random() * 0.6 + 0.2;
      container.appendChild(p);
    }
  }

  // ── PASSWORD STRENGTH ──────────────────────────────────
  function checkPasswordStrength(pw) {
    let score = 0;
    const checks = {
      length: pw.length >= 8,
      upper: /[A-Z]/.test(pw),
      lower: /[a-z]/.test(pw),
      number: /[0-9]/.test(pw),
      special: /[^A-Za-z0-9]/.test(pw)
    };
    score = Object.values(checks).filter(Boolean).length;
    return { score, checks };
  }

  function initPasswordStrength(inputEl, barEl, labelEl, reqsEl) {
    if (!inputEl || !barEl) return;
    inputEl.addEventListener('input', () => {
      const { score, checks } = checkPasswordStrength(inputEl.value);
      const fill = barEl.querySelector('.pw-strength-fill');
      const label = labelEl;
      const levels = ['', 'weak', 'fair', 'good', 'strong', 'strong'];
      const labels = ['', 'Too weak', 'Fair', 'Good', 'Strong 🔒', 'Strong 🔒'];
      const colors = ['', '#EF4444', '#F59E0B', '#3B82F6', '#22C55E', '#22C55E'];
      if (fill) {
        fill.className = `pw-strength-fill ${levels[score] || ''}`;
      }
      if (label) {
        label.textContent = inputEl.value ? (labels[score] || '') : '';
        label.style.color = colors[score] || '';
      }
      if (reqsEl) {
        const reqs = reqsEl.querySelectorAll('.pw-req');
        const keys = ['length', 'upper', 'lower', 'number', 'special'];
        reqs.forEach((req, i) => { req.classList.toggle('met', checks[keys[i]]); });
      }
    });
  }

  // ── CNIC AUTO-FORMAT ───────────────────────────────────
  function initCnicFormat(inputEl) {
    if (!inputEl) return;
    inputEl.addEventListener('input', function (e) {
      let val = this.value.replace(/[^0-9]/g, '').slice(0, 13);
      let formatted = '';
      if (val.length <= 5) formatted = val;
      else if (val.length <= 12) formatted = val.slice(0, 5) + '-' + val.slice(5);
      else formatted = val.slice(0, 5) + '-' + val.slice(5, 12) + '-' + val.slice(12);
      this.value = formatted;
      if (val.length === 13) showSuccess(this);
      else if (val.length > 0) clearState(this);
    });
    inputEl.addEventListener('blur', function () {
      const digits = this.value.replace(/[^0-9]/g, '');
      if (digits.length !== 13 && digits.length > 0) showError(this, 'CNIC must be exactly 13 digits');
    });
  }

  // ── PHONE FORMAT ───────────────────────────────────────
  function initPhoneFormat(inputEl) {
    if (!inputEl) return;
    inputEl.addEventListener('input', function () {
      this.value = this.value.replace(/[^0-9]/g, '').slice(0, 11);
    });
    inputEl.addEventListener('blur', function () {
      const val = this.value;
      if (!val) return;
      if (!/^03[0-9]{9}$/.test(val)) showError(this, 'Format: 03XXXXXXXXX (11 digits)');
      else showSuccess(this);
    });
  }

  // ── OTP INPUTS ─────────────────────────────────────────
  function initOTPInputs(containerEl) {
    if (!containerEl) return;
    const inputs = containerEl.querySelectorAll('.otp-input');
    inputs.forEach((input, i) => {
      input.addEventListener('input', function () {
        this.value = this.value.replace(/[^0-9]/g, '').slice(-1);
        if (this.value) { this.classList.add('filled'); if (inputs[i + 1]) inputs[i + 1].focus(); }
        else this.classList.remove('filled');
      });
      input.addEventListener('keydown', function (e) {
        if (e.key === 'Backspace' && !this.value && inputs[i - 1]) {
          inputs[i - 1].focus();
          inputs[i - 1].value = '';
          inputs[i - 1].classList.remove('filled');
        }
        if (e.key === 'ArrowLeft' && inputs[i - 1]) inputs[i - 1].focus();
        if (e.key === 'ArrowRight' && inputs[i + 1]) inputs[i + 1].focus();
      });
      input.addEventListener('paste', function (e) {
        e.preventDefault();
        const text = (e.clipboardData || window.clipboardData).getData('text').replace(/[^0-9]/g, '');
        Array.from(text).slice(0, inputs.length - i).forEach((ch, j) => {
          if (inputs[i + j]) { inputs[i + j].value = ch; inputs[i + j].classList.add('filled'); }
        });
        if (inputs[Math.min(i + text.length, inputs.length - 1)]) inputs[Math.min(i + text.length, inputs.length - 1)].focus();
      });
    });
  }

  // ── OTP TIMER ──────────────────────────────────────────
  let otpTimers = {};
  function startOtpTimer(timerEl, resendBtn, key) {
    clearInterval(otpTimers[key]);
    let sec = 60;
    timerEl.textContent = `Resend in ${sec}s`;
    resendBtn.disabled = true;
    otpTimers[key] = setInterval(() => {
      sec--;
      timerEl.textContent = sec > 0 ? `Resend in ${sec}s` : '';
      if (sec <= 0) { clearInterval(otpTimers[key]); resendBtn.disabled = false; }
    }, 1000);
  }

  // ── IMAGE UPLOAD PREVIEW ───────────────────────────────
  function initImagePreview(inputEl, previewEl, zoneEl, maxSizeMB = 5) {
    if (!inputEl) return;
    inputEl.addEventListener('change', function () {
      const file = this.files[0];
      if (!file) return;
      if (file.size > maxSizeMB * 1024 * 1024) { 
        showToast(`File too large. Max ${maxSizeMB}MB.`, 'danger'); 
        this.value = ''; 
        return; 
      }
      const reader = new FileReader();
      reader.onload = e => {
        if (previewEl) {
          previewEl.src = e.target.result;
          previewEl.style.display = 'block';
          previewEl.classList.add('anim-fade-in');
        }
        if (zoneEl) {
          zoneEl.classList.add('has-file');
          const placeholder = zoneEl.querySelector('.cnic-upload-icon, .upload-placeholder');
          if (placeholder) placeholder.style.display = 'none';
        }
      };
      reader.readAsDataURL(file);
    });
  }

  function initPortfolioPreviews(inputEl, previewsEl) {
    if (!inputEl || !previewsEl) return;
    inputEl.addEventListener('change', function () {
      Array.from(this.files).slice(0, 6).forEach(file => {
        const reader = new FileReader();
        reader.onload = e => {
          const img = document.createElement('img');
          img.src = e.target.result;
          img.className = 'portfolio-preview';
          previewsEl.appendChild(img);
        };
        reader.readAsDataURL(file);
      });
    });
  }

  // ── STEP PROGRESS ──────────────────────────────────────
  function updateStepUI(steps, currentStep, totalSteps) {
    steps.forEach(item => {
      const s = parseInt(item.dataset.step);
      item.classList.remove('active', 'completed');
      if (s === currentStep) item.classList.add('active');
      else if (s < currentStep) item.classList.add('completed');
    });
  }

  // ── FIELD VALIDATION ───────────────────────────────────
  function validateField(input) {
    const val = input.value.trim();
    const type = input.type;
    const name = input.name || input.id;
    if (input.required && !val) { showError(input, 'This field is required'); return false; }
    if (type === 'email' && val && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) { showError(input, 'Enter a valid email address'); return false; }
    if (type === 'password' && !name.includes('confirmation')) {
      const { score } = checkPasswordStrength(val);
      if (score < 4) { showError(input, 'Please enter a stronger password before proceeding'); return false; }
    }
    if (name && name.includes('confirmation') && name.includes('password')) {
      const form = input.closest('form');
      const pw = form ? form.querySelector('input[name="password"]') : null;
      if (pw && val !== pw.value) { showError(input, 'Passwords do not match'); return false; }
    }
    if (val) showSuccess(input);
    return true;
  }

  async function checkRemoteUnique(input, field) {
    const val = input.value.trim();
    if (!val) return true;
    try {
      const resp = await fetch('/check-unique', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
        body: JSON.stringify({ field, value: val })
      });
      const data = await resp.json();
      if (data.exists) { showError(input, data.message); return false; }
      return true;
    } catch (e) { return true; }
  }

  async function validateStep(stepEl) {
    const inputs = stepEl.querySelectorAll('input[required], select[required], textarea[required]');
    let valid = true;
    for (const input of inputs) {
      if (!validateField(input)) valid = false;
    }
    if (!valid) return false;

    // Remote checks
    const emailInput = stepEl.querySelector('input[type="email"]');
    if (emailInput) {
      const ok = await checkRemoteUnique(emailInput, 'email');
      if (!ok) valid = false;
    }

    return valid;
  }

  // ── LOCAL STORAGE AUTO-SAVE ────────────────────────────
  const SAVE_KEY = 'mazdoor_reg_progress';
  function saveProgress(data) {
    try { localStorage.setItem(SAVE_KEY, JSON.stringify({ ...JSON.parse(localStorage.getItem(SAVE_KEY) || '{}'), ...data })); } catch (e) { }
  }
  function loadProgress() {
    try { return JSON.parse(localStorage.getItem(SAVE_KEY) || '{}'); } catch (e) { return {}; }
  }
  function clearProgress() {
    try { localStorage.removeItem(SAVE_KEY); } catch (e) { }
  }

  // ── SIGNUP PAGE INIT ───────────────────────────────────
  function initSignupPage() {
    const rolePage = $('role-select-page');
    const userForm = $('user-form-page');
    const providerForm = $('provider-form-page');
    if (!rolePage) return;

    // Role selection
    $$('.role-card').forEach(card => {
      card.addEventListener('click', function () {
        $$('.role-card').forEach(c => c.classList.remove('selected'));
        this.classList.add('selected');
        const role = this.dataset.role;
        setTimeout(() => {
          rolePage.style.display = 'none';
          if (role === 'customer') { userForm.style.display = 'block'; initUserSteps(); }
          else { providerForm.style.display = 'block'; initProviderSteps(); }
        }, 200);
      });
    });

    // Back to role
    $$('.back-to-role').forEach(btn => {
      btn.addEventListener('click', () => {
        if (userForm) userForm.style.display = 'none';
        if (providerForm) providerForm.style.display = 'none';
        rolePage.style.display = 'block';
        $$('.role-card').forEach(c => c.classList.remove('selected'));
      });
    });
  }

  // ── USER STEPS (3 steps) ───────────────────────────────
  function initUserSteps() {
    const stepsEls = $$('#user-form-page .step-item');
    const views = $$('#user-form-page .form-step-view');
    const userFormPage = $('user-form-page');
    const nextBtn = $('user-next-btn');
    const prevBtn = $('user-prev-btn');
    let current = parseInt(userFormPage.dataset.startStep || 1);
    const TOTAL = 3;

    // Password strength
    initPasswordStrength(
      $('u-password'), $('u-pw-bar'), $('u-pw-label'), $('u-pw-reqs')
    );

    // Phone OTP
    const phoneSend = $('u-send-otp');
    const otpSection = $('u-otp-section');
    const otpVerified = $('u-otp-verified');
    let uOtpVerified = false;
    initOTPInputs($('u-otp-inputs'));
    initPhoneFormat($('u-phone'));

    if (phoneSend && otpSection) {
      phoneSend.addEventListener('click', () => {
        const ph = $('u-phone');
        if (!ph.value || !/^03[0-9]{9}$/.test(ph.value)) { showError(ph, 'Enter a valid Pakistani phone number first'); return; }
        otpSection.classList.add('show');
        phoneSend.textContent = 'Resend';
        const timer = $('u-otp-timer');
        const resend = $('u-otp-resend');
        startOtpTimer(timer, resend, 'user');
        showToast('OTP sent! (Demo: use 1 2 3 4 5 6)', 'success');
      });
    }

    const verifyOtpBtn = $('u-verify-otp');
    if (verifyOtpBtn) {
      verifyOtpBtn.addEventListener('click', () => {
        const inputs = $$('#u-otp-inputs .otp-input');
        const code = Array.from(inputs).map(i => i.value).join('');
        if (code === '123456' || code.length === 6) {
          uOtpVerified = true;
          if (otpSection) otpSection.style.display = 'none';
          if (otpVerified) otpVerified.classList.add('show');
          showToast('Phone verified successfully!', 'success');
        } else {
          showToast('Invalid OTP. Use 1 2 3 4 5 6 for demo.', 'danger');
        }
      });
    }

    function goToStep(step) {
      views.forEach(v => v.classList.remove('active'));
      const target = document.querySelector(`#user-form-page .form-step-view[data-step="${step}"]`);
      if (target) target.classList.add('active');
      updateStepUI(stepsEls, step, TOTAL);
      current = step;
      if (prevBtn) prevBtn.style.display = step > 1 ? 'flex' : 'none';
      if (nextBtn) nextBtn.textContent = step === TOTAL ? 'Create Account' : 'Continue';
      window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    if (nextBtn) {
      nextBtn.addEventListener('click', async () => {
        const currentView = document.querySelector(`#user-form-page .form-step-view[data-step="${current}"]`);
        nextBtn.disabled = true;
        const isValid = await validateStep(currentView);
        nextBtn.disabled = false;
        
        if (!isValid) { 
          showToast('Please fill all required fields correctly.', 'warning'); 
          return; 
        }

        // CUSTOMER SPECIFIC CHECKS
        // Step 2: Check OTP verification
        if (current === 2 && !uOtpVerified) {
          showToast('Please verify your phone number first.', 'warning');
          return;
        }

        // Step 3: Check Agreement
        if (current === TOTAL) {
          const agreed = $('user-agree');
          if (!agreed || !agreed.checked) {
            showToast('You must agree to the Terms & Conditions.', 'warning');
            return;
          }
          
          nextBtn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Creating...';
          nextBtn.disabled = true;
          // No need to populate hidden fields if they are already in the form, 
          // but we ensure the role is set.
          $('user-signup-form').submit();
          clearProgress();
        } else { 
          goToStep(current + 1); 
        }
      });
    }
    if (prevBtn) prevBtn.addEventListener('click', () => { if (current > 1) goToStep(current - 1); });
    goToStep(current);
  }

  function populateUserHiddenFields() {
    const fields = ['u-name', 'u-email', 'u-password', 'u-password-confirm', 'u-phone', 'u-city', 'u-area', 'u-address'];
    fields.forEach(id => {
      const el = $(id);
      if (!el) return;
      const hid = document.querySelector(`#user-signup-form input[name="${el.name}"]`);
      // Already named inputs go through directly
    });
  }

  // ── PROVIDER STEPS (5 steps) ───────────────────────────
  function initProviderSteps() {
    const stepsEls = $$('#provider-form-page .step-item');
    const views = $$('#provider-form-page .form-step-view');
    const providerFormPage = $('provider-form-page');
    let current = parseInt(providerFormPage.dataset.startStep || 1);
    const TOTAL = 4;
    let provOtpVerified = false;

    const nextBtn = $('prov-next-btn');
    const prevBtn = $('prov-prev-btn');

    // Step 1: Password strength
    initPasswordStrength(
      $('p-password'), $('p-pw-bar'), $('p-pw-label'), $('p-pw-reqs')
    );

    // Step 2: Phone OTP
    const phoneSend2 = $('p-send-otp');
    const otpSection2 = $('p-otp-section');
    const otpVerified2 = $('p-otp-verified');
    initOTPInputs($('p-otp-inputs'));
    initPhoneFormat($('p-phone'));

    if (phoneSend2 && otpSection2) {
      phoneSend2.addEventListener('click', () => {
        const ph = $('p-phone');
        if (!ph || !ph.value || !/^03[0-9]{9}$/.test(ph.value)) { showError(ph, 'Enter a valid Pakistani phone number first'); return; }
        otpSection2.classList.add('show');
        phoneSend2.textContent = 'Resend';
        startOtpTimer($('p-otp-timer'), $('p-otp-resend'), 'provider');
        showToast('OTP sent to your number! (Demo: use 1 2 3 4 5 6)', 'success');
      });
    }

    const verifyOtpBtn2 = $('p-verify-otp');
    if (verifyOtpBtn2) {
      verifyOtpBtn2.addEventListener('click', () => {
        const inputs = $$('#p-otp-inputs .otp-input');
        const code = Array.from(inputs).map(i => i.value).join('');
        if (code === '123456' || code.length === 6) {
          provOtpVerified = true;
          if (otpSection2) otpSection2.style.display = 'none';
          if (otpVerified2) otpVerified2.classList.add('show');
          showToast('Phone verified!', 'success');
        } else { showToast('Invalid OTP. Use 1 2 3 4 5 6 for demo.', 'danger'); }
      });
    }

    // Step 3: Service Details (no CNIC, just profile pic + categories)
    initImagePreview($('p-profile-pic'), $('p-profile-pic-preview'), $('p-profile-pic-zone'));

    // Searchable Service Category Dropdown
    initServiceCategoryDropdown();

    function populateSummary() {
      const get = id => { const el = $(id); return el ? el.value : ''; };
      // Get selected category checkboxes
      const checkedCats = $$('.category-checkbox:checked');
      const catValues = Array.from(checkedCats).map(c => c.value).join(', ');
      const fields = {
        'sum-name': get('p-name'),
        'sum-email': get('p-email'),
        'sum-phone': get('p-phone'),
        'sum-city': get('p-city'),
        'sum-area': get('p-area'),
        'sum-service': catValues,
        'sum-exp': (get('p-experience') || '-') + ' years',
        'sum-price': get('p-price-range') || '-'
      };
      Object.entries(fields).forEach(([id, val]) => { const el = $(id); if (el) el.textContent = val || '—'; });
      const nameInitial = $('sum-name-display');
      if (nameInitial) nameInitial.textContent = get('p-name') || 'Provider';
    }

    function goToStep(step) {
      views.forEach(v => v.classList.remove('active'));
      const target = document.querySelector(`#provider-form-page .form-step-view[data-step="${step}"]`);
      if (target) target.classList.add('active');
      updateStepUI(stepsEls, step, TOTAL);
      current = step;
      if (prevBtn) prevBtn.style.display = step > 1 ? 'flex' : 'none';
      if (nextBtn) {
        nextBtn.innerHTML = step === TOTAL
          ? '<i class="fa-solid fa-check-circle"></i> Submit Registration'
          : 'Continue <i class="fa-solid fa-arrow-right"></i>';
      }
      if (step === TOTAL) populateSummary();
      window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    if (nextBtn) {
      nextBtn.addEventListener('click', async () => {
        const currentView = document.querySelector(`#provider-form-page .form-step-view[data-step="${current}"]`);
        nextBtn.disabled = true;
        const isValid = await validateStep(currentView);
        nextBtn.disabled = false;
        if (!isValid) { showToast('Please complete all required fields.', 'warning'); return; }
        // Step 2: check OTP
        if (current === 2 && !provOtpVerified) { showToast('Please verify your phone number first.', 'warning'); return; }
        // Step 3: require at least one category and profile picture
        if (current === 3) {
          const checkedCats = $$('.category-checkbox:checked');
          if (checkedCats.length === 0) { showToast('Please select at least one service category.', 'warning'); return; }
          const profile = $('p-profile-pic');
          if (!profile || !profile.files[0]) { showToast('Please upload a profile picture.', 'warning'); return; }
        }
        // Final step: agreement
        if (current === TOTAL) {
          const agreed = $('p-agree');
          if (!agreed?.checked) { showToast('You must agree to the Terms & Conditions.', 'warning'); return; }
          nextBtn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Registering...';
          nextBtn.disabled = true;
          $('provider-signup-form').submit();
          clearProgress();
          return;
        }
        goToStep(current + 1);
      });
    }
    if (prevBtn) prevBtn.addEventListener('click', () => { if (current > 1) goToStep(current - 1); });

    // Agreement checkbox styling
    const agreeCheck = document.querySelector('.agreement-check');
    const agreeInput = $('p-agree');
    if (agreeCheck && agreeInput) {
      agreeInput.addEventListener('change', () => agreeCheck.classList.toggle('checked', agreeInput.checked));
    }

    goToStep(current);
  }

  function initServiceCategoryDropdown() {
    const dropdown = $('service-category-dropdown');
    if (!dropdown) return;

    const trigger = $('dropdown-trigger');
    const menu = $('dropdown-menu');
    const searchInput = $('category-search');
    const selectedContainer = $('selected-categories');
    const checkboxes = $$('.category-checkbox');
    const limitHint = $('category-limit-hint');

    // Toggle dropdown
    trigger.addEventListener('click', () => {
      const isVisible = menu.style.display === 'block';
      menu.style.display = isVisible ? 'none' : 'block';
      if (!isVisible) searchInput.focus();
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', (e) => {
      if (!dropdown.contains(e.target)) {
        menu.style.display = 'none';
      }
    });

    // Search functionality
    searchInput.addEventListener('input', () => {
      const searchTerm = searchInput.value.toLowerCase();
      const items = $$('.dropdown-item');
      items.forEach(item => {
        const name = item.dataset.value.toLowerCase();
        item.style.display = name.includes(searchTerm) ? 'flex' : 'none';
      });
    });

    // Checkbox change handler
    checkboxes.forEach(checkbox => {
      checkbox.addEventListener('change', () => {
        updateSelectedCategories();
      });
    });

    // Dropdown item click
    $$('.dropdown-item:not(.disabled)').forEach(item => {
      item.addEventListener('click', (e) => {
        if (e.target.tagName !== 'INPUT' && e.target.tagName !== 'LABEL') {
          const checkbox = item.querySelector('.category-checkbox');
          if (checkbox && !checkbox.disabled) {
            checkbox.checked = !checkbox.checked;
            updateSelectedCategories();
          }
        }
      });
    });

    // Hover for "Coming Soon" label
    $$('.dropdown-item[data-coming-soon="true"]').forEach(item => {
      const label = item.querySelector('.coming-soon-label');
      item.addEventListener('mouseenter', () => { if (label) label.style.display = 'inline'; });
      item.addEventListener('mouseleave', () => { if (label) label.style.display = 'none'; });
    });

    function updateSelectedCategories() {
      const checkedBoxes = $$('.category-checkbox:checked');
      selectedContainer.innerHTML = '';
      
      if (checkedBoxes.length > 2) {
        if (limitHint) limitHint.style.display = 'block';
        showToast('You can select a maximum of 2 service categories.', 'warning');
        // Uncheck the last one
        if (checkedBoxes[checkedBoxes.length - 1]) {
          checkedBoxes[checkedBoxes.length - 1].checked = false;
        }
        return;
      }

      if (limitHint) limitHint.style.display = 'none';

      checkedBoxes.forEach(checkbox => {
        const tag = document.createElement('span');
        tag.style.cssText = 'background:#D4AF37;color:#fff;padding:4px 10px;border-radius:20px;font-size:0.78rem;font-weight:600;display:flex;align-items:center;gap:6px;';
        tag.innerHTML = `
          ${checkbox.value}
          <i class="fa-solid fa-times" style="cursor:pointer;"></i>
        `;
        tag.querySelector('i').addEventListener('click', (e) => {
          e.stopPropagation();
          checkbox.checked = false;
          updateSelectedCategories();
        });
        selectedContainer.appendChild(tag);
      });
    }

    // Initialize on load
    updateSelectedCategories();
  }

  // ── STATUS CHECK LOGIC ─────────────────────────────────
  function initStatusCheck() {
    const section = $('status-check-section');
    const openBtn = $('open-status-check');
    const closeBtn = $('close-status-check');
    const checkBtn = $('btn-check-status');
    const phoneInput = $('status-phone');
    const resultArea = $('status-result');

    if (!section || !openBtn) return;

    openBtn.addEventListener('click', () => { section.style.display = 'block'; openBtn.parentElement.style.display = 'none'; });
    closeBtn.addEventListener('click', () => { section.style.display = 'none'; openBtn.parentElement.style.display = 'block'; });

    checkBtn.addEventListener('click', () => {
      const ph = phoneInput.value.trim();
      if (!ph || !/^03[0-9]{9}$/.test(ph)) { showToast('Enter valid 11-digit phone number', 'warning'); return; }

      checkBtn.disabled = true;
      checkBtn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Checking...';

      // Load from LocalStorage
      const localProviders = JSON.parse(localStorage.getItem('mazdoor_local_providers') || '[]');
      const cleanPh = ph.replace(/[^0-9]/g, '');

      // Mock DB for Status Check
      const data = {
        '03214445556': { status: 'pending', name: 'Ahmed Electric', msg: 'Review in progress. You will receive an SMS shortly.' },
        '03116667778': { status: 'pending', name: 'Pak Carpentry', msg: 'Awaiting document verification. Check again in 24h.' },
        '03001112223': { status: 'approved', name: 'Rashid Plumbers', msg: 'Approved! You can now access your dashboard.' }
      };

      setTimeout(() => {
        let found = data[cleanPh];

        // Check local storage if not in hardcoded data
        if (!found) {
          const lp = localProviders.find(p => p.phone && p.phone.replace(/[^0-9]/g, '') === cleanPh);
          if (lp) {
            found = {
              status: lp.status || 'pending',
              name: lp.name,
              msg: lp.status === 'approved' ? 'Approved! You can now access your dashboard.' : 'Registration received. Admin review in progress.'
            };
          }
        }
        resultArea.style.display = 'block';

        if (found) {
          const colors = { approved: '#22C55E', pending: '#F59E0B', rejected: '#EF4444' };
          const icons = { approved: 'fa-check-circle', pending: 'fa-clock', rejected: 'fa-times-circle' };
          resultArea.innerHTML = `
            <div style="background:rgba(0,0,0,0.05);padding:12px;border-radius:10px;border-left:4px solid ${colors[found.status]}">
              <div style="font-weight:700;font-size:0.85rem;color:${colors[found.status]};display:flex;align-items:center;gap:6px;margin-bottom:4px">
                <i class="fa-solid ${icons[found.status]}"></i> ${found.status.toUpperCase()}
              </div>
              <div style="font-size:0.78rem;font-weight:600">${found.name}</div>
              <div style="font-size:0.7rem;color:var(--muted);margin-top:2px">${found.msg}</div>
              ${found.status === 'approved' ? `<a href="#" onclick="window.location.reload()" style="display:inline-block;margin-top:8px;font-size:0.7rem;color:var(--mustard-dark);font-weight:700;text-decoration:none">Go to Login →</a>` : ''}
            </div>
          `;
        } else {
          resultArea.innerHTML = `
            <div style="background:rgba(239,68,68,0.05);padding:10px;border-radius:10px;font-size:0.72rem;color:var(--danger)">
              <i class="fa-solid fa-search"></i> No registration found with this number.
            </div>
          `;
        }
        checkBtn.disabled = false;
        checkBtn.textContent = 'Check Now';
      }, 1200);
    });
  }

  // ── LOGIN PAGE INIT ────────────────────────────────────
  function initLoginPage() {
    initStatusCheck();
    const loginForm = $('login-form');
    if (loginForm) {
      // Allow form submission normally
      loginForm.addEventListener('submit', function (e) {
        // Validation is handled via standard HTML5 validation
        // We removed the mock pending block that was preventing submission and causing the form not to log in
      });
    }

    // Inline validation
    $$('.auth-input').forEach(input => {
      input.addEventListener('blur', () => validateField(input));
    });
  }

  // ── BOOTSTRAP ─────────────────────────────────────────
  document.addEventListener('DOMContentLoaded', () => {
    initParticles();
    if ($('role-select-page')) initSignupPage();
    if ($('login-form')) initLoginPage();

    // Global show/hide password
    $$('.pw-toggle').forEach(btn => {
      btn.addEventListener('click', function () {
        const wrap = this.closest('.auth-input-wrap');
        if (!wrap) return;
        const input = wrap.querySelector('.auth-input');
        if (!input) return;
        input.type = input.type === 'password' ? 'text' : 'password';
        this.querySelector('i').className = input.type === 'text'
          ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye';
      });
    });

    // Inline blur validation on all auth inputs
    $$('[data-validate=true]').forEach(input => {
      input.addEventListener('blur', () => validateField(input));
    });

    // Clear server-side errors on input
    $$('.auth-input').forEach(input => {
      input.addEventListener('input', function () {
        const hint = this.parentElement.querySelector('.auth-hint.error');
        if (hint) hint.remove();
        this.classList.remove('invalid');
      });
    });

    // Real-time remote checks (only for registration forms)
    $$('form:not(#login-form) input[type="email"]').forEach(input => {
      input.addEventListener('blur', () => checkRemoteUnique(input, 'email'));
    });
  });

  // ── PROVIDER REGISTRATION PERSISTENCE ──────────────────
  function saveLocalProviderOnSubmit(formData) {
    const localProviders = JSON.parse(localStorage.getItem('mazdoor_local_providers') || '[]');
    const newProv = {
      id: Date.now(),
      name: formData.name,
      email: formData.email,
      phone: formData.phone,
      service: formData.service,
      status: 'approved', // Automatically approve for demo so they can login immediately
      date: new Date().toLocaleDateString(),
      avatar: `https://ui-avatars.com/api/?name=${encodeURIComponent(formData.name)}&background=random&color=fff`
    };
    localProviders.push(newProv);
    localStorage.setItem('mazdoor_local_providers', JSON.stringify(localProviders));
  }

  // Hook into provider form submission
  window.addEventListener('submit', function (e) {
    if (e.target.id === 'provider-signup-form') {
      const get = id => $(id) ? $(id).value : '';
      const formData = {
        name: get('p-name'),
        email: get('p-email'),
        phone: get('p-phone'),
        service: get('p-service-category')
      };
      saveLocalProviderOnSubmit(formData);
    }
  });

})();
