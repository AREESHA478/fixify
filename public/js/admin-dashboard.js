/* ===== ADMIN DASHBOARD JS ===== */

// ── MOCK DATA ─────────────────────────────────────────────────────────────────
const mockUsers = [
  { id: 1, name: 'Ali Hassan', email: 'ali@email.com', phone: '0300-1234567', bookings: 12, reviews: 8, status: 'active', avatar: 'https://ui-avatars.com/api/?name=Ali+Hassan&background=3B82F6&color=fff' },
  { id: 2, name: 'Sara Khan', email: 'sara@email.com', phone: '0311-9876543', bookings: 5, reviews: 3, status: 'active', avatar: 'https://ui-avatars.com/api/?name=Sara+Khan&background=8B5CF6&color=fff' },
  { id: 3, name: 'Usman Malik', email: 'usman@email.com', phone: '0321-4567890', bookings: 20, reviews: 15, status: 'suspended', avatar: 'https://ui-avatars.com/api/?name=Usman+Malik&background=EF4444&color=fff' },
  { id: 4, name: 'Fatima Rizvi', email: 'fatima@email.com', phone: '0333-7654321', bookings: 7, reviews: 4, status: 'active', avatar: 'https://ui-avatars.com/api/?name=Fatima+Rizvi&background=22C55E&color=fff' },
  { id: 5, name: 'Bilal Ahmed', email: 'bilal@email.com', phone: '0345-1112223', bookings: 3, reviews: 1, status: 'active', avatar: 'https://ui-avatars.com/api/?name=Bilal+Ahmed&background=F59E0B&color=fff' },
  { id: 6, name: 'Zara Siddiqui', email: 'zara@email.com', phone: '0300-5556667', bookings: 9, reviews: 6, status: 'active', avatar: 'https://ui-avatars.com/api/?name=Zara+Siddiqui&background=EC4899&color=fff' },
];

const mockProviders = [
  {
    id: 1, name: 'Rashid Plumbers', service: 'Plumbing', rating: 4.8, jobs: 142, revenue: 285000, status: 'approved',
    avatar: 'https://ui-avatars.com/api/?name=Rashid+P&background=D4A017&color=fff',
    phone: '0300-1112223', email: 'rashid@example.com', cnic: '42101-1234567-1', area: 'DHA, Phase 6',
    experience: '8 years', description: 'Expert in all types of pipe leakage and installation works.',
    cnicFront: 'https://images.unsplash.com/photo-1633158829585-23ba8f7c8caf?auto=format&fit=crop&q=80&w=400',
    cnicBack: 'https://images.unsplash.com/photo-1589118949245-7d38baf380d6?auto=format&fit=crop&q=80&w=400'
  },
  {
    id: 2, name: 'Ahmed Electric', service: 'Electrician', rating: 4.6, jobs: 98, revenue: 196000, status: 'pending',
    avatar: 'https://ui-avatars.com/api/?name=Ahmed+E&background=3B82F6&color=fff',
    phone: '0321-4445556', email: 'ahmed.electric@example.com', cnic: '35202-9876543-2', area: 'Gulberg, Block B',
    experience: '5 years', description: 'Certified electrician for home and industrial wiring.',
    cnicFront: 'https://images.unsplash.com/photo-1633158829585-23ba8f7c8caf?auto=format&fit=crop&q=80&w=400',
    cnicBack: 'https://images.unsplash.com/photo-1589118949245-7d38baf380d6?auto=format&fit=crop&q=80&w=400'
  },
  {
    id: 6, name: 'Pak Carpentry', service: 'Carpentry', rating: 4.7, jobs: 55, revenue: 137500, status: 'pending',
    avatar: 'https://ui-avatars.com/api/?name=Pak+C&background=F97316&color=fff',
    phone: '0311-6667778', email: 'pak.carpentry@example.com', cnic: '42201-5554443-1', area: 'F-7, Islamabad',
    experience: '10 years', description: 'Custom furniture and wood repair specialist.',
    cnicFront: 'https://images.unsplash.com/photo-1633158829585-23ba8f7c8caf?auto=format&fit=crop&q=80&w=400',
    cnicBack: 'https://images.unsplash.com/photo-1589118949245-7d38baf380d6?auto=format&fit=crop&q=80&w=400'
  },
];

// ... rest of mock data remains same ...

// ── APPROVAL ACTIONS ──────────────────────────────────────────────────────────
function approveProvider(id) {
  const p = mockProviders.find(x => x.id == id);
  if (!p) return;
  p.status = 'approved';

  // Simulate Activity
  const activity = {
    type: 'reg',
    icon: 'fa-check-circle',
    text: `<strong>Provider Approved</strong>`,
    sub: `${p.name} has been verified and active.`,
    time: 'Just now'
  };
  feedItems.unshift(activity);
  renderFeed();

  // Update localStorage if it's a local provider
  const localProviders = JSON.parse(localStorage.getItem('mazdoor_local_providers') || '[]');
  const lpIndex = localProviders.findIndex(lp => lp.id == id);
  if (lpIndex !== -1) {
    localProviders[lpIndex].status = 'approved';
    localStorage.setItem('mazdoor_local_providers', JSON.stringify(localProviders));
  }

  // Update UI
  renderProviders(mockProviders);
  showToast(`${p.name} approved! Confirmation email sent to ${p.email}`, 'success');

  // Simulate SMS Dispatch
  setTimeout(() => {
    showToast(`SMS Verification: Credentials dispatched to ${p.phone}`, 'success');
  }, 800);

  // Also update counter if they match dashboard metrics logic
  const ctr = document.getElementById('ctr-providers');
  if (ctr) {
    const current = parseInt(ctr.textContent.replace(/[^0-9]/g, ''));
    animateCounter(ctr, current + 1);
  }
}

function rejectProvider(id) {
  const p = mockProviders.find(x => x.id == id);
  if (!p) return;
  p.status = 'rejected';
  renderProviders(mockProviders);
  showToast(`${p.name} registration rejected.`, 'danger');
}

const mockBookings = [
  { id: 'BK-2401', user: 'Ali Hassan', provider: 'Rashid Plumbers', service: 'Pipe Fixing', time: 'Today, 10:30 AM', price: 'Rs. 2,500', status: 'confirmed', location: 'Karachi, DHA', issue: 'Leaking pipe under sink', userAvatar: 'https://ui-avatars.com/api/?name=Ali+Hassan&background=3B82F6&color=fff', provAvatar: 'https://ui-avatars.com/api/?name=Rashid+P&background=D4A017&color=fff' },
  { id: 'BK-2402', user: 'Sara Khan', provider: 'Ahmed Electric', service: 'Wiring Fix', time: 'Today, 12:00 PM', price: 'Rs. 3,800', status: 'pending', location: 'Lahore, Gulberg', issue: 'Short circuit in bedroom', userAvatar: 'https://ui-avatars.com/api/?name=Sara+Khan&background=8B5CF6&color=fff', provAvatar: 'https://ui-avatars.com/api/?name=Ahmed+E&background=3B82F6&color=fff' },
  { id: 'BK-2403', user: 'Fatima Rizvi', provider: 'Cool AC Repair', service: 'AC Servicing', time: 'Yesterday, 3:00 PM', price: 'Rs. 1,800', status: 'completed', location: 'Islamabad, F-7', issue: 'AC not cooling properly', userAvatar: 'https://ui-avatars.com/api/?name=Fatima+Rizvi&background=22C55E&color=fff', provAvatar: 'https://ui-avatars.com/api/?name=Cool+AC&background=22C55E&color=fff' },
  { id: 'BK-2404', user: 'Bilal Ahmed', provider: 'Clean Masters', service: 'Deep Cleaning', time: 'Mar 5, 9:00 AM', price: 'Rs. 5,000', status: 'cancelled', location: 'Karachi, Clifton', issue: 'Full apartment deep clean', userAvatar: 'https://ui-avatars.com/api/?name=Bilal+Ahmed&background=F59E0B&color=fff', provAvatar: 'https://ui-avatars.com/api/?name=Clean+M&background=8B5CF6&color=fff' },
  { id: 'BK-2405', user: 'Zara Siddiqui', provider: 'Fix-It Appliances', service: 'Washing Machine Repair', time: 'Mar 4, 2:00 PM', price: 'Rs. 1,500', status: 'confirmed', location: 'Lahore, Johar Town', issue: 'Machine not spinning', userAvatar: 'https://ui-avatars.com/api/?name=Zara+Siddiqui&background=EC4899&color=fff', provAvatar: 'https://ui-avatars.com/api/?name=Fix+It&background=EF4444&color=fff' },
];

const mockReviews = [
  { id: 1, user: 'Ali Hassan', provider: 'Rashid Plumbers', rating: 5, text: 'Excellent service! Very professional and fixed the issue quickly. Highly recommended.', date: '2 hours ago', userAvatar: 'https://ui-avatars.com/api/?name=Ali+Hassan&background=3B82F6&color=fff', flagged: false },
  { id: 2, user: 'Sara Khan', provider: 'Ahmed Electric', rating: 4, text: 'Good work done. Arrived on time and resolved the wiring issue efficiently.', date: '5 hours ago', userAvatar: 'https://ui-avatars.com/api/?name=Sara+Khan&background=8B5CF6&color=fff', flagged: false },
  { id: 3, user: 'Usman Malik', provider: 'Clean Masters', rating: 2, text: 'This service is terrible! They came late and did not even clean properly. Total waste.', date: '1 day ago', userAvatar: 'https://ui-avatars.com/api/?name=Usman+Malik&background=EF4444&color=fff', flagged: true },
  { id: 4, user: 'Fatima Rizvi', provider: 'Cool AC Repair', rating: 5, text: 'Amazing technician! AC is working perfectly now. Will definitely book again.', date: '2 days ago', userAvatar: 'https://ui-avatars.com/api/?name=Fatima+Rizvi&background=22C55E&color=fff', flagged: false },
];

const mockTickets = [
  { id: 'TK-001', user: 'Bilal Ahmed', category: 'Payment Issue', bookingId: 'BK-2404', status: 'open', priority: 'high', created: '1 hour ago', desc: 'I was charged but service was cancelled. Please refund.' },
  { id: 'TK-002', user: 'Zara Siddiqui', category: 'Provider Behavior', bookingId: 'BK-2405', status: 'in-progress', priority: 'medium', created: '3 hours ago', desc: 'Provider arrived 2 hours late and was rude.' },
  { id: 'TK-003', user: 'Usman Malik', category: 'App Issue', bookingId: 'BK-2390', status: 'resolved', priority: 'low', created: '1 day ago', desc: 'Cannot upload photos in the job request form.' },
  { id: 'TK-004', user: 'Ali Hassan', category: 'Service Quality', bookingId: 'BK-2380', status: 'open', priority: 'high', created: '2 days ago', desc: 'Plumber left without completing the work but marked it done.' },
];

const mockContacts = [
  { id: 1, name: 'Ahmed Khan', email: 'ahmed@example.com', message: 'I want to know about your services', created_at: '2 hours ago' },
  { id: 2, name: 'Maria Iqbal', email: 'maria@example.com', message: 'How can I become a provider?', created_at: '5 hours ago' },
  { id: 3, name: 'Zeeshan Ali', email: 'zeeshan@example.com', message: 'My booking is not showing up', created_at: '1 day ago' },
  { id: 4, name: 'Sara Farooq', email: 'sara.f@example.com', message: 'Need help with payment', created_at: '2 days ago' },
];


const serviceCategories = [
  { icon: '🔧', name: 'Plumbing', jobs: 342 },
  { icon: '⚡', name: 'Electrician', jobs: 289 },
  { icon: '❄️', name: 'AC Repair', jobs: 421 },
  { icon: '🧹', name: 'Cleaning', jobs: 198 },
  { icon: '🔌', name: 'Appliance Repair', jobs: 167 },
  { icon: '🪚', name: 'Carpentry', jobs: 95 },
  { icon: '🎨', name: 'Painting', jobs: 112 },
  { icon: '🔒', name: 'Locksmith', jobs: 78 },
];

const sentNotifications = [
  { icon: '📢', title: 'Eid Discount Announced', target: 'All Users', time: '2 hours ago', text: '20% off on all services this Eid!' },
  { icon: '🔧', title: 'Maintenance Alert', target: 'All', time: '1 day ago', text: 'Scheduled maintenance on March 7, 2AM–4AM.' },
  { icon: '💰', title: 'Commission Update', target: 'Providers', time: '3 days ago', text: 'New commission rates effective from March 1.' },
];

// ── HELPERS ───────────────────────────────────────────────────────────────────
function showToast(msg, type = 'success') {
  const container = document.getElementById('toast-container');
  const toast = document.createElement('div');
  toast.className = `toast toast-${type}`;
  const icon = type === 'success' ? '✓' : type === 'danger' ? '✗' : 'ℹ';
  toast.innerHTML = `<span>${icon}</span><span>${msg}</span>`;
  container.appendChild(toast);
  setTimeout(() => toast.remove(), 3100);
}

function statusBadge(s) {
  const map = { confirmed: 'success', pending: 'warning', completed: 'info', cancelled: 'danger', active: 'success', suspended: 'danger', approved: 'success', open: 'danger', 'in-progress': 'warning', resolved: 'success' };
  return `<span class="badge badge-${map[s] || 'muted'}">${s.charAt(0).toUpperCase() + s.slice(1)}</span>`;
}

function stars(n) {
  let s = '';
  for (let i = 1; i <= 5; i++) s += `<i class="fa-${i <= n ? 'solid' : 'regular'} fa-star"></i>`;
  return s;
}

function animateCounter(el, target, prefix = '', suffix = '', duration = 1500) {
  const startTime = performance.now();
  const isFloat = target % 1 !== 0;
  function update(now) {
    const prog = Math.min((now - startTime) / duration, 1);
    const cur = prog * target;
    el.textContent = prefix + (isFloat ? cur.toFixed(1) : Math.floor(cur).toLocaleString()) + suffix;
    if (prog < 1) requestAnimationFrame(update);
  }
  requestAnimationFrame(update);
}

// ── SIDEBAR ───────────────────────────────────────────────────────────────────
function initSidebar() {
  const sidebar = document.getElementById('adm-sidebar');
  const collapseBtn = document.getElementById('sidebar-collapse-btn');
  if (!sidebar || !collapseBtn) return;
  collapseBtn.addEventListener('click', () => {
    sidebar.classList.toggle('collapsed');
  });

  document.querySelectorAll('.nav-item[data-view]').forEach(item => {
    item.addEventListener('click', () => {
      document.querySelectorAll('.nav-item').forEach(i => i.classList.remove('active'));
      item.classList.add('active');
      const view = item.dataset.view;
      document.querySelectorAll('.adm-view').forEach(v => v.classList.remove('active'));
      const target = document.getElementById('view-' + view);
      if (target) {
        target.classList.add('active');
        document.querySelector('.topbar-title').textContent = item.querySelector('span').textContent.trim();
        onViewActivated(view);
      }
    });
  });

  document.querySelectorAll('.adm-mobile-nav-item[data-view]').forEach(item => {
    item.addEventListener('click', () => {
      document.querySelectorAll('.adm-mobile-nav-item').forEach(i => i.classList.remove('active'));
      item.classList.add('active');
      const view = item.dataset.view;
      document.querySelectorAll('.nav-item[data-view="' + view + '"]').forEach(n => n.click());
    });
  });
}

function onViewActivated(view) {
  if (view === 'dashboard') { initChartRevenue(); initChartHealth(); }
  if (view === 'payments') { initChartRevenueMain(); initChartMonthly(); initChartTopEarners(); }
  if (view === 'reports') { initChartPeakHours(); buildHeatmap(); }
}

// ── CHARTS ────────────────────────────────────────────────────────────────────
let chartCache = {};
function safeChart(id, config) {
  if (chartCache[id]) { chartCache[id].destroy(); }
  const el = document.getElementById(id);
  if (!el) return;
  chartCache[id] = new Chart(el.getContext('2d'), config);
}

const mustardGradient = (ctx, h) => {
  const g = ctx.createLinearGradient(0, 0, 0, h);
  g.addColorStop(0, 'rgba(212,160,23,0.35)');
  g.addColorStop(1, 'rgba(212,160,23,0.02)');
  return g;
};

function initChartRevenue() {
  const el = document.getElementById('chart-revenue-mini');
  if (!el) return;
  const ctx = el.getContext('2d');
  safeChart('chart-revenue-mini', {
    type: 'line',
    data: {
      labels: ['M', 'T', 'W', 'T', 'F', 'S', 'S'],
      datasets: [{ data: [42000, 58000, 51000, 67000, 72000, 89000, 95000], borderColor: '#D4A017', backgroundColor: mustardGradient(ctx, 220), tension: 0.4, fill: true, pointRadius: 4, pointBackgroundColor: '#D4A017', borderWidth: 2.5 }]
    },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false }, tooltip: { callbacks: { label: c => 'Rs. ' + c.raw.toLocaleString() } } }, scales: { x: { display: true, grid: { display: false }, ticks: { font: { size: 10 } } }, y: { display: true, grid: { color: '#f0f0f0' }, ticks: { font: { size: 10 }, callback: v => 'Rs.' + (v / 1000).toFixed(0) + 'k' } } } }
  });
}

function initChartHealth() {
  safeChart('chart-health-ring', {
    type: 'doughnut',
    data: { datasets: [{ data: [87, 13], backgroundColor: ['#D4A017', '#F0F0F0'], borderWidth: 0, hoverOffset: 0 }] },
    options: { cutout: '80%', responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false }, tooltip: { enabled: false } } }
  });
}

function initChartRevenueMain() {
  const el = document.getElementById('chart-revenue');
  if (!el) return;
  const ctx = el.getContext('2d');
  safeChart('chart-revenue', {
    type: 'line',
    data: {
      labels: ['Jan 1', 'Jan 5', 'Jan 10', 'Jan 15', 'Jan 20', 'Jan 25', 'Jan 30', 'Feb 5', 'Feb 10', 'Feb 15', 'Feb 20', 'Feb 25', 'Mar 1', 'Mar 5'],
      datasets: [{ label: 'Revenue (Rs.)', data: [150000, 175000, 142000, 198000, 220000, 185000, 240000, 195000, 265000, 280000, 255000, 310000, 290000, 335000], borderColor: '#D4A017', backgroundColor: mustardGradient(ctx, 220), tension: 0.4, fill: true, pointRadius: 4, pointBackgroundColor: '#D4A017', borderWidth: 2.5 }]
    },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false }, tooltip: { callbacks: { label: c => 'Rs. ' + c.raw.toLocaleString() } } }, scales: { x: { grid: { display: false }, ticks: { font: { size: 10 } } }, y: { grid: { color: '#f5f5f5' }, ticks: { font: { size: 10 }, callback: v => 'Rs.' + (v / 1000).toFixed(0) + 'k' } } } }
  });
}

function initChartMonthly() {
  safeChart('chart-monthly', {
    type: 'bar',
    data: {
      labels: ['Oct', 'Nov', 'Dec', 'Jan', 'Feb', 'Mar'],
      datasets: [{ label: 'Revenue', data: [1.8, 2.1, 2.8, 2.5, 3.1, 3.4], backgroundColor: ['rgba(212,160,23,0.6)', 'rgba(212,160,23,0.6)', 'rgba(212,160,23,0.6)', 'rgba(212,160,23,0.6)', 'rgba(212,160,23,0.6)', '#D4A017'], borderRadius: 8, borderSkipped: false }]
    },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false }, tooltip: { callbacks: { label: c => 'Rs. ' + c.raw + 'M' } } }, scales: { x: { grid: { display: false } }, y: { grid: { color: '#f5f5f5' }, ticks: { callback: v => v + 'M' } } } }
  });
}

function initChartTopEarners() {
  safeChart('chart-top-earners', {
    type: 'doughnut',
    data: {
      labels: ['AC Repair', 'Plumbing', 'Electrician', 'Cleaning', 'Others'],
      datasets: [{ data: [34, 26, 21, 12, 7], backgroundColor: ['#D4A017', '#B8860B', '#F0C040', '#FFF6DA', '#E5E5E5'], borderWidth: 0, hoverOffset: 8 }]
    },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { font: { size: 11 }, padding: 12 } } }, cutout: '65%' }
  });
}

function initChartPeakHours() {
  safeChart('chart-peak-hours', {
    type: 'bar',
    data: {
      labels: ['6AM', '7AM', '8AM', '9AM', '10AM', '11AM', '12PM', '1PM', '2PM', '3PM', '4PM', '5PM', '6PM', '7PM', '8PM'],
      datasets: [{ label: 'Bookings', data: [8, 15, 32, 56, 78, 82, 71, 54, 63, 74, 88, 92, 76, 58, 34], backgroundColor: (ctx) => { const v = ctx.dataset.data[ctx.dataIndex]; return v >= 80 ? '#D4A017' : v >= 60 ? '#F0C040' : 'rgba(212,160,23,0.35)'; }, borderRadius: 6, borderSkipped: false }]
    },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { grid: { display: false }, ticks: { font: { size: 10 } } }, y: { grid: { color: '#f5f5f5' } } } }
  });
}

// ── SPARKLINES ────────────────────────────────────────────────────────────────
function drawSparkline(canvasId, data, color) {
  const el = document.getElementById(canvasId);
  if (!el) return;
  const w = el.width, h = el.height;
  const ctx = el.getContext('2d');
  ctx.clearRect(0, 0, w, h);
  const max = Math.max(...data), min = Math.min(...data);
  const pts = data.map((v, i) => [i * (w / (data.length - 1)), h - ((v - min) / (max - min || 1)) * (h - 4)]);
  ctx.beginPath();
  ctx.moveTo(pts[0][0], pts[0][1]);
  for (let i = 1; i < pts.length; i++) {
    const cx = (pts[i - 1][0] + pts[i][0]) / 2;
    ctx.bezierCurveTo(cx, pts[i - 1][1], cx, pts[i][1], pts[i][0], pts[i][1]);
  }
  ctx.strokeStyle = color;
  ctx.lineWidth = 2;
  ctx.stroke();
  const last = pts[pts.length - 1];
  ctx.beginPath();
  ctx.arc(last[0], last[1], 3, 0, Math.PI * 2);
  ctx.fillStyle = color;
  ctx.fill();
}

// ── BOOKINGS ─────────────────────────────────────────────────────────────────
function renderBookings(data) {
  const container = document.getElementById('bookings-list');
  if (!container) return;
  if (!data.length) { container.innerHTML = '<div class="empty-state"><i class="fa-solid fa-calendar-xmark"></i><p>No bookings found</p></div>'; return; }
  container.innerHTML = data.map(b => `
    <div class="booking-card" id="bk-${b.id}">
      <div class="booking-card-header" onclick="toggleBooking('bk-${b.id}')">
        <span class="booking-id">${b.id}</span>
        <div class="booking-people">
          <img src="${b.userAvatar}" class="booking-avatar" alt="">
          <div class="booking-names"><strong>${b.user}</strong><br><span>→ ${b.provider}</span></div>
        </div>
        <span class="booking-service">${b.service}</span>
        <span class="booking-price">${b.price}</span>
        <span class="booking-time">${b.time}</span>
        ${statusBadge(b.status)}
        <i class="fa-solid fa-chevron-down booking-expand-icon"></i>
      </div>
      <div class="booking-details">
        <div class="booking-details-grid">
          <div class="bdet"><span>Location</span><strong>${b.location}</strong></div>
          <div class="bdet"><span>Issue</span><strong>${b.issue}</strong></div>
          <div class="bdet"><span>Amount</span><strong>${b.price}</strong></div>
        </div>
        <div class="booking-actions">
          <button class="btn btn-sm btn-success" onclick="adminAction('Booking approved','success')"><i class="fa-solid fa-check"></i> Approve</button>
          <button class="btn btn-sm btn-danger" onclick="adminAction('Booking cancelled','danger')"><i class="fa-solid fa-times"></i> Cancel</button>
          <button class="btn btn-sm btn-outline" onclick="adminAction('Provider assigned','success')"><i class="fa-solid fa-user-plus"></i> Assign Provider</button>
          <button class="btn btn-sm btn-outline" onclick="openDetailPanel('booking','${b.id}')"><i class="fa-solid fa-eye"></i> Details</button>
        </div>
      </div>
    </div>
  `).join('');
}

function toggleBooking(id) {
  const card = document.getElementById(id);
  if (card) card.classList.toggle('expanded');
}

function filterBookings() {
  const q = (document.getElementById('bk-search')?.value || '').toLowerCase();
  const status = document.getElementById('bk-status')?.value || '';
  const service = document.getElementById('bk-service')?.value || '';
  let data = mockBookings.filter(b => {
    const matchQ = !q || b.user.toLowerCase().includes(q) || b.provider.toLowerCase().includes(q) || b.id.toLowerCase().includes(q);
    const matchStatus = !status || b.status === status;
    const matchService = !service || b.service.toLowerCase().includes(service.toLowerCase());
    return matchQ && matchStatus && matchService;
  });
  renderBookings(data);
}

// ── USERS ─────────────────────────────────────────────────────────────────────
function renderUsers(data) {
  const container = document.getElementById('users-grid');
  if (!container) return;
  container.innerHTML = data.map(u => `
    <div class="user-card">
      <div class="user-card-top">
        <img src="${u.avatar}" class="user-card-avatar" alt="">
        <div class="user-card-info">
          <h4>${u.name}</h4>
          <span>${u.email}</span><br>
          <span style="font-size:0.7rem;color:#888">${u.phone}</span>
        </div>
        ${statusBadge(u.status)}
      </div>
      <div class="user-card-stats">
        <div class="ustat"><strong>${u.bookings}</strong><small>Bookings</small></div>
        <div class="ustat"><strong>${u.reviews}</strong><small>Reviews</small></div>
        <div class="ustat"><strong>${u.status === 'active' ? '✓' : '✗'}</strong><small>Active</small></div>
      </div>
      <div class="user-card-actions">
        <button class="btn btn-sm btn-outline" onclick="openDetailPanel('user','${u.id}')"><i class="fa-solid fa-eye"></i> View</button>
        ${u.status === 'active'
      ? `<button class="btn btn-sm btn-danger" onclick="adminAction('User suspended','danger')"><i class="fa-solid fa-ban"></i> Suspend</button>`
      : `<button class="btn btn-sm btn-success" onclick="adminAction('User restored','success')"><i class="fa-solid fa-circle-check"></i> Restore</button>`}
        <button class="btn btn-sm btn-danger btn-icon" onclick="adminAction('User deleted','danger')" title="Delete"><i class="fa-solid fa-trash"></i></button>
      </div>
    </div>
  `).join('');
}

function filterUsers() {
  const q = (document.getElementById('user-search')?.value || '').toLowerCase();
  const status = document.getElementById('user-status-filter')?.value || '';
  let data = mockUsers.filter(u => {
    const matchQ = !q || u.name.toLowerCase().includes(q) || u.email.toLowerCase().includes(q);
    const matchStatus = !status || u.status === status;
    return matchQ && matchStatus;
  });
  renderUsers(data);
}

// ── PROVIDERS ─────────────────────────────────────────────────────────────────
function renderProviders(data) {
  const container = document.getElementById('providers-grid');
  if (!container) return;
  container.innerHTML = data.map(p => `
    <div class="provider-card">
      <div class="provider-card-banner"></div>
      <div class="provider-card-body">
        <div class="provider-avatar-wrap">
          <img src="${p.avatar}" class="provider-avatar" alt="">
          ${p.status === 'pending' ? '<span class="provider-pending-badge"><i class="fa-solid fa-clock"></i></span>' : ''}
        </div>
        <div class="provider-name">${p.name}</div>
        <div class="provider-service">${p.service} • ${statusBadge(p.status)}</div>
        <div class="provider-stars">${stars(Math.round(p.rating))} <span style="font-size:0.72rem;color:#888;margin-left:4px">${p.rating}</span></div>
        <div class="provider-stats">
          <div class="pstat"><strong>${p.jobs}</strong><small>Jobs</small></div>
          <div class="pstat"><strong>${p.rating}</strong><small>Rating</small></div>
          <div class="pstat"><strong>Rs.${(p.revenue / 1000).toFixed(0)}k</strong><small>Revenue</small></div>
        </div>
        <div class="provider-card-actions">
          ${p.status === 'pending' ? `<button class="btn btn-sm btn-success" onclick="approveProvider(${p.id})"><i class="fa-solid fa-check"></i> Approve</button><button class="btn btn-sm btn-danger" onclick="rejectProvider(${p.id})"><i class="fa-solid fa-times"></i> Reject</button>` : `<button class="btn btn-sm btn-danger" onclick="adminAction('Provider suspended','danger')"><i class="fa-solid fa-ban"></i> Suspend</button>`}
          <button class="btn btn-sm btn-outline" onclick="openDetailPanel('provider','${p.id}')"><i class="fa-solid fa-eye"></i> View</button>
        </div>
      </div>
    </div>
  `).join('');
}

function filterProviders() {
  const q = (document.getElementById('prov-search')?.value || '').toLowerCase();
  const status = document.getElementById('prov-status-filter')?.value || '';
  let data = mockProviders.filter(p => {
    const matchQ = !q || p.name.toLowerCase().includes(q) || p.service.toLowerCase().includes(q);
    const matchStatus = !status || p.status === status;
    return matchQ && matchStatus;
  });
  renderProviders(data);
}

// ── REVIEWS ───────────────────────────────────────────────────────────────────
function renderReviews() {
  const container = document.getElementById('reviews-list');
  if (!container) return;
  container.innerHTML = mockReviews.map(r => `
    <div class="review-card ${r.flagged ? 'border-danger' : ''}" id="rev-${r.id}">
      <div class="review-card-top">
        <img src="${r.userAvatar}" class="review-avatar" alt="">
        <div class="review-info">
          <h5>${r.user}</h5>
          <small>→ ${r.provider} • ${r.date}</small>
        </div>
        <div class="review-stars">${stars(r.rating)}</div>
        ${r.flagged ? '<span class="badge badge-danger">Flagged</span>' : ''}
      </div>
      <p class="review-text">"${r.text}"</p>
      <div class="review-actions">
        <button class="btn btn-sm btn-outline" onclick="adminAction('Review flagged for moderation','warning')"><i class="fa-solid fa-flag"></i> Flag</button>
        <button class="btn btn-sm btn-danger" onclick="document.getElementById('rev-${r.id}').remove();showToast('Review deleted','danger')"><i class="fa-solid fa-trash"></i> Delete</button>
      </div>
    </div>
  `).join('');
}

// ── TICKETS ───────────────────────────────────────────────────────────────────
function renderTickets() {
  const container = document.getElementById('tickets-list');
  if (!container) return;
  const priorityClass = { high: 'priority-high', medium: 'priority-medium', low: 'priority-low' };
  container.innerHTML = mockTickets.map(t => `
    <div class="ticket-card">
      <div class="ticket-priority ${priorityClass[t.priority] || ''}"></div>
      <div class="ticket-icon"><i class="fa-solid fa-headset"></i></div>
      <div class="ticket-body">
        <h5>${t.user} — ${t.category}</h5>
        <p>${t.desc}</p>
        <p style="margin-top:4px;"><small class="text-muted">Booking: ${t.bookingId} • ${t.created}</small></p>
      </div>
      <div class="ticket-meta">
        <span class="ticket-id">${t.id}</span>
        ${statusBadge(t.status)}
        <div class="ticket-actions" style="margin-top:8px">
          <button class="btn btn-sm btn-primary" onclick="adminAction('Reply sent','success')"><i class="fa-solid fa-reply"></i> Reply</button>
          <button class="btn btn-sm btn-success btn-icon" onclick="adminAction('Ticket resolved','success')" title="Resolve"><i class="fa-solid fa-check"></i></button>
        </div>
      </div>
    </div>
  `).join('');
}

// ── SERVICES ─────────────────────────────────────────────────────────────────
function renderServices() {
  const container = document.getElementById('services-grid');
  if (!container) return;
  const cards = serviceCategories.map(s => `
    <div class="service-cat-card">
      <div class="cat-icon">${s.icon}</div>
      <h4>${s.name}</h4>
      <span>${s.jobs} jobs</span>
      <div class="cat-actions">
        <button class="btn btn-sm btn-outline btn-icon" onclick="adminAction('Category updated','success')" title="Edit"><i class="fa-solid fa-pen"></i></button>
        <button class="btn btn-sm btn-danger btn-icon" onclick="adminAction('Category deleted','danger')" title="Delete"><i class="fa-solid fa-trash"></i></button>
      </div>
    </div>
  `).join('');
  const addCard = `<div class="service-cat-card add-cat-card" onclick="document.getElementById('modal-add-cat').classList.add('open')"><i class="fa-solid fa-plus"></i><span>Add Category</span></div>`;
  container.innerHTML = cards + addCard;
}

// ── DETAIL PANEL ──────────────────────────────────────────────────────────────
function openDetailPanel(type, id) {
  const overlay = document.getElementById('panel-overlay');
  const panel = document.getElementById('slide-panel');
  const title = document.getElementById('panel-title');
  const body = document.getElementById('panel-body');
  let content = '';
  if (type === 'user') {
    const u = mockUsers.find(x => x.id == id);
    if (!u) return;
    title.textContent = 'User Details';
    content = `<div style="text-align:center;margin-bottom:20px"><img src="${u.avatar}" style="width:72px;height:72px;border-radius:50%;border:3px solid var(--mustard);margin-bottom:12px"><div style="font-size:1.1rem;font-weight:700">${u.name}</div><div style="color:var(--muted);font-size:0.8rem">${u.email}</div></div>
    <div class="detail-row"><span>Phone</span><span>${u.phone}</span></div>
    <div class="detail-row"><span>Status</span><span>${statusBadge(u.status)}</span></div>
    <div class="detail-row"><span>Total Bookings</span><span>${u.bookings}</span></div>
    <div class="detail-row"><span>Reviews Given</span><span>${u.reviews}</span></div>
    <div class="detail-row"><span>Account ID</span><span>#USR-00${u.id}</span></div>
    <div style="margin-top:20px;display:flex;gap:10px">
      <button class="btn btn-primary" onclick="adminAction('Email sent to user','success');closePanelOverlay()"><i class="fa-solid fa-envelope"></i> Message User</button>
      <button class="btn btn-danger" onclick="adminAction('User suspended','danger');closePanelOverlay()"><i class="fa-solid fa-ban"></i> Suspend</button>
    </div>`;
  } else if (type === 'provider') {
    const p = mockProviders.find(x => x.id == id);
    if (!p) return;
    title.textContent = 'Provider Details';
    content = `<div style="text-align:center;margin-bottom:20px"><img src="${p.avatar}" style="width:72px;height:72px;border-radius:50%;border:3px solid var(--mustard);margin-bottom:12px"><div style="font-size:1.1rem;font-weight:700">${p.name}</div><div style="color:var(--muted);font-size:0.8rem">${p.service}</div></div>
    
    <div class="detail-section-label">Verification Details</div>
    <div class="detail-row"><span>Status</span><span>${statusBadge(p.status)}</span></div>
    <div class="detail-row"><span>CNIC</span><span>${p.cnic || '—'}</span></div>
    <div class="detail-row"><span>Area/Address</span><span>${p.area || '—'}</span></div>
    <div class="detail-row"><span>Experience</span><span>${p.experience || '—'}</span></div>
    
    <div class="detail-section-label">Contact Info</div>
    <div class="detail-row"><span>Email</span><span>${p.email || '—'}</span></div>
    <div class="detail-row"><span>Phone</span><span>${p.phone || '—'}</span></div>

    <div class="detail-section-label">Service Description</div>
    <p style="font-size:0.82rem;color:var(--muted);background:rgba(0,0,0,0.02);padding:10px;border-radius:8px;margin-bottom:15px">${p.description || 'No description provided.'}</p>

    <div class="detail-section-label">Identity Documents (CNIC)</div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:20px">
      <div style="text-align:center">
        <div style="font-size:0.65rem;color:var(--muted);margin-bottom:4px">Front Side</div>
        <img src="${p.cnicFront}" style="width:100%;border-radius:6px;cursor:zoom-in" onclick="window.open(this.src)">
      </div>
      <div style="text-align:center">
        <div style="font-size:0.65rem;color:var(--muted);margin-bottom:4px">Back Side</div>
        <img src="${p.cnicBack}" style="width:100%;border-radius:6px;cursor:zoom-in" onclick="window.open(this.src)">
      </div>
    </div>

    <div class="detail-section-label">Performance</div>
    <div class="detail-row"><span>Rating</span><span>${stars(Math.round(p.rating))} ${p.rating}</span></div>
    <div class="detail-row"><span>Completed Jobs</span><span>${p.jobs}</span></div>
    <div class="detail-row"><span>Total Revenue</span><span>Rs. ${p.revenue.toLocaleString()}</span></div>

    <div style="margin-top:24px;display:flex;gap:10px;flex-wrap:wrap">
      ${p.status === 'pending' ? `
        <button class="btn btn-success" style="flex:1" onclick="approveProvider(${p.id});closePanelOverlay()"><i class="fa-solid fa-check"></i> Approve Provider</button>
        <button class="btn btn-danger" style="flex:1" onclick="rejectProvider(${p.id});closePanelOverlay()"><i class="fa-solid fa-times"></i> Reject</button>
      ` : `
        <button class="btn btn-danger" style="flex:1" onclick="adminAction('Provider suspended','danger');closePanelOverlay()"><i class="fa-solid fa-ban"></i> Suspend Account</button>
        <button class="btn btn-outline" style="flex:1" onclick="adminAction('Message sent to provider','success')"><i class="fa-solid fa-message"></i> Send Message</button>
      `}
    </div>`;
  } else if (type === 'booking') {
    const b = mockBookings.find(x => x.id == id);
    if (!b) return;
    title.textContent = 'Booking Details';
    content = `<div class="detail-row"><span>Booking ID</span><span>${b.id}</span></div>
    <div class="detail-row"><span>Customer</span><span><img src="${b.userAvatar}" style="width:24px;height:24px;border-radius:50%;vertical-align:middle;margin-right:6px">${b.user}</span></div>
    <div class="detail-row"><span>Provider</span><span>${b.provider}</span></div>
    <div class="detail-row"><span>Service</span><span>${b.service}</span></div>
    <div class="detail-row"><span>Date & Time</span><span>${b.time}</span></div>
    <div class="detail-row"><span>Location</span><span>${b.location}</span></div>
    <div class="detail-row"><span>Issue</span><span>${b.issue}</span></div>
    <div class="detail-row"><span>Amount</span><span>${b.price}</span></div>
    <div class="detail-row"><span>Status</span><span>${statusBadge(b.status)}</span></div>
    <div style="margin-top:20px;display:flex;gap:10px;flex-wrap:wrap">
      <button class="btn btn-success" onclick="adminAction('Booking approved','success');closePanelOverlay()"><i class="fa-solid fa-check"></i> Approve</button>
      <button class="btn btn-danger" onclick="adminAction('Booking cancelled','danger');closePanelOverlay()"><i class="fa-solid fa-times"></i> Cancel</button>
    </div>`;
  }
  body.innerHTML = content;
  overlay.classList.add('open');
  panel.classList.add('open');
  document.body.style.overflow = 'hidden';
}

function closePanelOverlay() {
  document.getElementById('panel-overlay')?.classList.remove('open');
  document.getElementById('slide-panel')?.classList.remove('open');
  document.body.style.overflow = '';
}

// ── HEATMAP ───────────────────────────────────────────────────────────────────
function buildHeatmap() {
  const container = document.getElementById('heatmap-grid');
  if (!container) return;
  const days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
  const heatData = Array.from({ length: 7 }, () => Array.from({ length: 7 }, () => Math.floor(Math.random() * 100)));
  container.innerHTML = heatData.map((row, di) => row.map((val, hi) => {
    const intensity = val / 100;
    const bg = `rgba(212,160,23,${0.1 + intensity * 0.9})`;
    return `<div class="heatmap-cell" style="background:${bg}" title="${days[di]} ${6 + hi}:00 — ${val} bookings">${val > 60 ? val : ''}</div>`;
  }).join('')).join('');
}

// ── NOTIFICATIONS ─────────────────────────────────────────────────────────────
function initNotifications() {
  document.querySelectorAll('.notif-type-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('.notif-type-btn').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
    });
  });
  const sendBtn = document.getElementById('send-notif-btn');
  if (sendBtn) {
    sendBtn.addEventListener('click', () => {
      const title = document.getElementById('notif-title-input')?.value.trim();
      const msg = document.getElementById('notif-msg-input')?.value.trim();
      if (!title || !msg) { showToast('Please fill all fields', 'danger'); return; }
      showToast('Notification sent successfully!', 'success');
      document.getElementById('notif-title-input').value = '';
      document.getElementById('notif-msg-input').value = '';
    });
  }
}

// ── COMMISSION ────────────────────────────────────────────────────────────────
function initCommission() {
  const slider = document.getElementById('commission-slider');
  const val = document.getElementById('commission-val');
  if (slider && val) {
    slider.addEventListener('input', () => { val.textContent = slider.value + '%'; });
  }
}

// ── ADMIN ACTION ──────────────────────────────────────────────────────────────
function adminAction(msg, type) { showToast(msg, type); }

// ── LIVE ACTIVITY FEED ────────────────────────────────────────────────────────
const activityTemplates = [
  { type: 'reg', icon: 'fa-user-plus', text: (n) => `<strong>New user registered</strong><p>${n} signed up</p>` },
  { type: 'book', icon: 'fa-calendar-plus', text: (n) => `<strong>New booking request</strong><p>${n} requested a service</p>` },
  { type: 'done', icon: 'fa-circle-check', text: (n) => `<strong>Service completed</strong><p>Job finished for ${n}</p>` },
  { type: 'pay', icon: 'fa-credit-card', text: (n) => `<strong>Payment received</strong><p>Rs. ${n} processed</p>` },
  { type: 'review', icon: 'fa-star', text: (n) => `<strong>New review posted</strong><p>${n} left a review</p>` },
  { type: 'cancel', icon: 'fa-calendar-xmark', text: (n) => `<strong>Booking cancelled</strong><p>${n} cancelled request</p>` },
];
const names = ['Ali Hassan', 'Sara Khan', 'Ahmed', 'Fatima', 'Bilal', 'Zara', '1,800', '3,500', '2,200'];
let feedItems = [
  { type: 'reg', icon: 'fa-user-plus', text: '<strong>New user registered</strong>', sub: 'Ali Hassan joined the platform', time: 'Just now' },
  { type: 'book', icon: 'fa-calendar-plus', text: '<strong>New booking request</strong>', sub: 'Sara Khan booked AC Repair', time: '2 min ago' },
  { type: 'pay', icon: 'fa-credit-card', text: '<strong>Payment received</strong>', sub: 'Rs. 3,800 for wiring fix', time: '5 min ago' },
  { type: 'done', icon: 'fa-circle-check', text: '<strong>Service completed</strong>', sub: 'Plumbing job closed by Rashid', time: '12 min ago' },
  { type: 'review', icon: 'fa-star', text: '<strong>Review posted</strong>', sub: 'Fatima gave 5 stars to Cool AC', time: '18 min ago' },
];

function renderFeed() {
  const container = document.getElementById('activity-feed');
  if (!container) return;
  container.innerHTML = feedItems.slice(0, 6).map(f => `
    <div class="activity-item">
      <div class="activity-dot ${f.type}"><i class="fa-solid ${f.icon}"></i></div>
      <div class="activity-text">${f.text}<p>${f.sub}</p></div>
      <span class="activity-time">${f.time}</span>
    </div>
  `).join('');
}

function simulateLiveActivity() {
  setInterval(() => {
    const tpl = activityTemplates[Math.floor(Math.random() * activityTemplates.length)];
    const n = names[Math.floor(Math.random() * names.length)];
    const inner = tpl.text(n);
    feedItems.unshift({ type: tpl.type, icon: tpl.icon, text: inner.split('<p>')[0], sub: inner.match(/<p>(.*?)<\/p>/)?.[1] || '', time: 'Just now' });
    feedItems = feedItems.slice(0, 8);
    feedItems.forEach((f, i) => { if (i > 0) { const t = parseInt(f.time) || 0; if (f.time === 'Just now') f.time = '1 min ago'; else if (f.time.includes('min')) { const m = parseInt(f.time) + 2; f.time = m + ' min ago'; } } });
    renderFeed();
    const dot = document.querySelector('.live-dot');
    if (dot) { dot.style.opacity = '1'; }
  }, 8000);
}

// ── INIT ──────────────────────────────────────────────────────────────────────
// ── GLOBAL SEARCH ─────────────────────────────────────────────────────────────
function performGlobalSearch(query) {
  const q = query.toLowerCase().trim();
  if (!q) {
    // Reset all filters
    if (typeof filterUsers === 'function') filterUsers();
    if (typeof filterProviders === 'function') filterProviders();
    if (typeof filterBookings === 'function') filterBookings();
    if (typeof filterContacts === 'function') filterContacts();
    return;
  }

  // Search users
  const filteredUsers = mockUsers.filter(u => 
    u.name.toLowerCase().includes(q) || u.email.toLowerCase().includes(q)
  );
  if (document.getElementById('users-grid')) renderUsers(filteredUsers);

  // Search providers
  const filteredProviders = mockProviders.filter(p => 
    p.name.toLowerCase().includes(q) || p.service.toLowerCase().includes(q)
  );
  if (document.getElementById('providers-grid')) renderProviders(filteredProviders);

  // Search bookings
  const filteredBookings = mockBookings.filter(b => 
    b.user.toLowerCase().includes(q) || b.provider.toLowerCase().includes(q) || b.id.toLowerCase().includes(q)
  );
  if (document.getElementById('bookings-list')) renderBookings(filteredBookings);

  // Search contacts
  if (typeof filterContacts === 'function') {
    // Temporarily set the contacts search input value to q
    const contactsSearchInput = document.getElementById('contacts-search');
    if (contactsSearchInput) {
      contactsSearchInput.value = query;
    }
    filterContacts();
  }
}

document.addEventListener('DOMContentLoaded', () => {
  initSidebar();
  initNotifications();
  initCommission();

  // Counters
  const counterData = [
    { id: 'ctr-users', val: 1240, prefix: '', suffix: '' },
    { id: 'ctr-providers', val: 350, prefix: '', suffix: '' },
    { id: 'ctr-bookings', val: 4920, prefix: '', suffix: '' },
    { id: 'ctr-revenue', val: 2.5, prefix: 'Rs.', suffix: 'M' },
  ];
  counterData.forEach(c => {
    const el = document.getElementById(c.id);
    if (el) animateCounter(el, c.val, c.prefix, c.suffix);
  });

  // Sparklines
  drawSparkline('spark-users', [30, 45, 38, 52, 48, 61, 72], '#3B82F6');
  drawSparkline('spark-providers', [12, 18, 15, 22, 19, 28, 35], '#D4A017');
  drawSparkline('spark-bookings', [80, 95, 88, 110, 102, 125, 142], '#22C55E');
  drawSparkline('spark-revenue', [150, 175, 160, 210, 195, 240, 280], '#EF4444');

  // Initial charts
  setTimeout(() => {
    initChartRevenue();
    initChartHealth();
  }, 100);

  // Render lists
  renderFeed();
  renderBookings(mockBookings);
  renderUsers(mockUsers);
  renderProviders(mockProviders);
  renderReviews();
  renderTickets();
  renderServices();

  // Live feed
  simulateLiveActivity();

  // Overlay close
  document.getElementById('panel-overlay')?.addEventListener('click', closePanelOverlay);
  document.getElementById('panel-close-btn')?.addEventListener('click', closePanelOverlay);

  // Modal close
  document.querySelectorAll('.modal-overlay').forEach(overlay => {
    overlay.addEventListener('click', (e) => {
      if (e.target === overlay) overlay.classList.remove('open');
    });
  });
  document.querySelectorAll('[data-modal-close]').forEach(btn => {
    btn.addEventListener('click', () => {
      document.getElementById(btn.dataset.modalClose)?.classList.remove('open');
    });
  });

  // Add category submit
  document.getElementById('add-cat-submit')?.addEventListener('click', () => {
    const name = document.getElementById('cat-name-input')?.value.trim();
    const icon = document.getElementById('cat-icon-input')?.value.trim() || '🔧';
    if (!name) { showToast('Enter category name', 'danger'); return; }
    serviceCategories.unshift({ icon, name, jobs: 0 });
    renderServices();
    document.getElementById('modal-add-cat')?.classList.remove('open');
    document.getElementById('cat-name-input').value = '';
    showToast('Category added!', 'success');
  });

  // Booking/user/provider filters
  ['bk-search', 'bk-status', 'bk-service'].forEach(id => document.getElementById(id)?.addEventListener('input', filterBookings));
  ['user-search', 'user-status-filter'].forEach(id => document.getElementById(id)?.addEventListener('input', filterUsers));
  ['prov-search', 'prov-status-filter'].forEach(id => document.getElementById(id)?.addEventListener('input', filterProviders));
  document.getElementById('bk-reset')?.addEventListener('click', () => {
    ['bk-search', 'bk-status', 'bk-service'].forEach(id => { const el = document.getElementById(id); if (el) el.value = ''; });
    renderBookings(mockBookings);
  });

  // Topbar global search
  const topbarSearch = document.getElementById('admin-topbar-search');
  if (topbarSearch) {
    topbarSearch.addEventListener('input', (e) => {
      performGlobalSearch(e.target.value);
    });
  }

  // ── LOAD LOCAL PROVIDERS ──
  (function loadLocalProviders() {
    const localProviders = JSON.parse(localStorage.getItem('mazdoor_local_providers') || '[]');
    localProviders.forEach(lp => {
      if (!mockProviders.some(p => p.email === lp.email)) {
        mockProviders.unshift(lp);
      }
    });
    if (document.getElementById('view-providers')?.classList.contains('active')) {
      renderProviders(mockProviders);
    }
  })();
});
