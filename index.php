<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>SubSense — Smart Subscription Analyzer</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<style>
  :root {
    --bg:       #f5f4f0;
    --surface:  #ffffff;
    --card:     #ffffff;
    --border:   #e8e4dd;
    --accent:   #2d6a4f;
    --accent2:  #c1440e;
    --accent3:  #1a4a7a;
    --accent4:  #b5860d;
    --text:     #1a1a1a;
    --muted:    #888880;
  }
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  body { background: var(--bg); color: var(--text); font-family: 'Inter', sans-serif; min-height: 100vh; }

  /* SIDEBAR */
  .sidebar {
    position: fixed; left: 0; top: 0; bottom: 0; width: 220px;
    background: var(--surface); border-right: 1px solid var(--border);
    display: flex; flex-direction: column; padding: 28px 0; z-index: 10;
    box-shadow: 2px 0 12px rgba(0,0,0,0.04);
  }
  .logo { padding: 0 24px 32px; font-family: 'Playfair Display', serif; font-weight: 700; font-size: 22px; }
  .logo span { color: var(--accent); }
  .logo sub { font-size: 9px; color: var(--muted); font-weight: 400; display: block; margin-top: 2px; letter-spacing: 2px; text-transform: uppercase; font-family: 'Inter', sans-serif; }
  .nav-section { padding: 0 12px 8px; }
  .nav-label { font-size: 9px; letter-spacing: 2px; color: var(--muted); text-transform: uppercase; padding: 0 12px 8px; }
  .nav-item { display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 8px; font-size: 13px; color: var(--muted); cursor: pointer; transition: all 0.2s; margin-bottom: 2px; font-weight: 500; }
  .nav-item:hover, .nav-item.active { background: rgba(45,106,79,0.08); color: var(--accent); }
  .nav-item .icon { font-size: 15px; width: 20px; text-align: center; }
  .sidebar-footer { margin-top: auto; padding: 0 24px; font-size: 11px; color: var(--muted); }
  .status-dot { display: inline-block; width: 6px; height: 6px; background: var(--accent); border-radius: 50%; margin-right: 6px; animation: pulse 2s infinite; }
  @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:0.3} }

  /* MAIN */
  .main { margin-left: 220px; padding: 36px 40px; }
  .header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 36px; }
  .page-title { font-family: 'Playfair Display', serif; font-weight: 700; font-size: 30px; }
  .page-sub { color: var(--muted); font-size: 12px; margin-top: 5px; }
  .header-right { display: flex; align-items: center; gap: 12px; }
  .btn-add { background: var(--accent); color: #fff; border: none; padding: 10px 20px; border-radius: 8px; font-size: 13px; font-family: 'Inter', sans-serif; font-weight: 600; cursor: pointer; transition: all 0.2s; }
  .btn-add:hover { background: #235a40; }
  .user-chip { background: var(--card); border: 1px solid var(--border); padding: 8px 16px; border-radius: 8px; font-size: 12px; display: flex; align-items: center; gap: 8px; }
  .avatar { width: 26px; height: 26px; border-radius: 50%; background: linear-gradient(135deg, var(--accent), var(--accent3)); display: flex; align-items: center; justify-content: center; font-size: 10px; font-weight: 700; color: #fff; }

  /* STAT CARDS */
  .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 28px; }
  .stat-card { background: var(--card); border: 1px solid var(--border); border-radius: 14px; padding: 22px 24px; position: relative; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.05); animation: fadeUp 0.5s ease both; }
  @keyframes fadeUp { from{opacity:0;transform:translateY(16px)} to{opacity:1;transform:translateY(0)} }
  .stat-card::after { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px; border-radius: 14px 14px 0 0; }
  .stat-card.green::after { background: var(--accent); }
  .stat-card.red::after { background: var(--accent2); }
  .stat-card.blue::after { background: var(--accent3); }
  .stat-card.yellow::after { background: var(--accent4); }
  .stat-label { font-size: 10px; letter-spacing: 1.5px; text-transform: uppercase; color: var(--muted); margin-bottom: 10px; font-weight: 500; }
  .stat-value { font-family: 'Playfair Display', serif; font-size: 32px; font-weight: 700; }
  .stat-value.green { color: var(--accent); }
  .stat-value.red { color: var(--accent2); }
  .stat-value.blue { color: var(--accent3); }
  .stat-value.yellow { color: var(--accent4); }
  .stat-delta { font-size: 11px; color: var(--muted); margin-top: 6px; }

  /* SECTION */
  .section { background: var(--card); border: 1px solid var(--border); border-radius: 14px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); margin-bottom: 20px; }
  .section-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
  .section-title { font-family: 'Playfair Display', serif; font-weight: 600; font-size: 16px; }
  .section-badge { background: rgba(45,106,79,0.08); color: var(--accent); border: 1px solid rgba(45,106,79,0.2); padding: 4px 10px; border-radius: 20px; font-size: 10px; letter-spacing: 1px; font-weight: 500; }

  /* TABLE */
  .result-table { width: 100%; border-collapse: collapse; font-size: 13px; }
  .result-table th { text-align: left; padding: 10px 14px; color: var(--muted); font-weight: 500; font-size: 10px; letter-spacing: 1px; text-transform: uppercase; border-bottom: 2px solid var(--border); }
  .result-table td { padding: 12px 14px; border-bottom: 1px solid var(--border); }
  .result-table tr:last-child td { border-bottom: none; }
  .result-table tr:hover td { background: var(--bg); }

  /* PILLS */
  .pill { display: inline-flex; align-items: center; padding: 3px 10px; border-radius: 20px; font-size: 10px; font-weight: 500; }
  .pill.active { background: rgba(45,106,79,0.1); color: var(--accent); }
  .pill.trial { background: rgba(181,134,13,0.1); color: var(--accent4); }
  .pill.cancelled { background: rgba(136,136,128,0.12); color: var(--muted); }
  .pill.paused { background: rgba(136,136,128,0.12); color: var(--muted); }

  /* ACTION BUTTONS */
  .btn-edit { background: rgba(26,74,122,0.1); color: var(--accent3); border: none; padding: 5px 12px; border-radius: 6px; font-size: 11px; cursor: pointer; font-weight: 500; margin-right: 4px; }
  .btn-edit:hover { background: rgba(26,74,122,0.2); }
  .btn-delete { background: rgba(193,68,14,0.1); color: var(--accent2); border: none; padding: 5px 12px; border-radius: 6px; font-size: 11px; cursor: pointer; font-weight: 500; }
  .btn-delete:hover { background: rgba(193,68,14,0.2); }

  /* MODAL */
  .modal-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.4); z-index: 100; align-items: center; justify-content: center; }
  .modal-overlay.open { display: flex; }
  .modal { background: var(--card); border-radius: 16px; padding: 32px; width: 480px; box-shadow: 0 20px 60px rgba(0,0,0,0.15); animation: fadeUp 0.3s ease; }
  .modal-title { font-family: 'Playfair Display', serif; font-size: 22px; font-weight: 700; margin-bottom: 24px; }
  .form-group { margin-bottom: 16px; }
  .form-label { font-size: 11px; font-weight: 600; color: var(--muted); letter-spacing: 1px; text-transform: uppercase; display: block; margin-bottom: 6px; }
  .form-input, .form-select { width: 100%; padding: 10px 14px; border: 1px solid var(--border); border-radius: 8px; font-size: 13px; font-family: 'Inter', sans-serif; background: var(--bg); color: var(--text); outline: none; transition: border 0.2s; }
  .form-input:focus, .form-select:focus { border-color: var(--accent); }
  .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
  .modal-actions { display: flex; gap: 10px; margin-top: 24px; justify-content: flex-end; }
  .btn-cancel { background: var(--bg); border: 1px solid var(--border); color: var(--muted); padding: 10px 20px; border-radius: 8px; font-size: 13px; cursor: pointer; font-family: 'Inter', sans-serif; font-weight: 500; }
  .btn-save { background: var(--accent); color: #fff; border: none; padding: 10px 24px; border-radius: 8px; font-size: 13px; cursor: pointer; font-family: 'Inter', sans-serif; font-weight: 600; }
  .btn-save:hover { background: #235a40; }

  /* TOAST */
  .toast { position: fixed; bottom: 24px; right: 24px; background: var(--accent); color: #fff; padding: 12px 20px; border-radius: 10px; font-size: 13px; font-weight: 500; z-index: 200; display: none; animation: fadeUp 0.3s ease; box-shadow: 0 4px 20px rgba(0,0,0,0.15); }
  .toast.error { background: var(--accent2); }
  .toast.show { display: block; }

  /* LOADING */
  .loading { text-align: center; padding: 40px; color: var(--muted); font-size: 13px; }

  ::-webkit-scrollbar { width: 4px; height: 4px; }
  ::-webkit-scrollbar-track { background: transparent; }
  ::-webkit-scrollbar-thumb { background: var(--border); border-radius: 2px; }
</style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
  <div class="logo">Sub<span>Sense</span><sub>Expense Analyzer</sub></div>
  <div class="nav-section">
    <div class="nav-label">Overview</div>
    <div class="nav-item active" onclick="showTab('dashboard',this)"><span class="icon">▦</span> Dashboard</div>
    <div class="nav-item" onclick="showTab('subscriptions',this)"><span class="icon">◈</span> Subscriptions</div>
  </div>
  <div class="sidebar-footer">
    <span class="status-dot"></span>DB Connected<br>
    <span style="font-size:10px;margin-top:4px;display:block">MySQL 8.0 · subscription_db</span>
  </div>
</aside>

<!-- MAIN -->
<main class="main">
  <div class="header">
    <div>
      <div class="page-title">Smart Subscription Analyzer</div>
      <div class="page-sub">DBMS Project · Arjun Sharma</div>
    </div>
    <div class="header-right">
      <button class="btn-add" onclick="openAddModal()">+ Add Subscription</button>
      <div class="user-chip"><div class="avatar">AS</div> Arjun Sharma</div>
    </div>
  </div>

  <!-- DASHBOARD TAB -->
  <div id="tab-dashboard">
    <div class="stats-grid">
      <div class="stat-card green">
        <div class="stat-label">Active Subscriptions</div>
        <div class="stat-value green" id="stat-total">--</div>
        <div class="stat-delta">From database</div>
      </div>
      <div class="stat-card red">
        <div class="stat-label">Monthly Spend</div>
        <div class="stat-value red" id="stat-monthly">--</div>
        <div class="stat-delta">Active monthly subs</div>
      </div>
      <div class="stat-card blue">
        <div class="stat-label">Annual Estimate</div>
        <div class="stat-value blue" id="stat-annual">--</div>
        <div class="stat-delta">Projected yearly cost</div>
      </div>
      <div class="stat-card yellow">
        <div class="stat-label">Renewals This Week</div>
        <div class="stat-value yellow" id="stat-renewals">--</div>
        <div class="stat-delta">Next 7 days</div>
      </div>
    </div>

    <div class="section">
      <div class="section-head">
        <div class="section-title">All Subscriptions</div>
        <div class="section-badge">LIVE FROM DB</div>
      </div>
      <div id="subs-table-container">
        <div class="loading">Loading subscriptions...</div>
      </div>
    </div>
  </div>

  <!-- SUBSCRIPTIONS TAB -->
  <div id="tab-subscriptions" style="display:none">
    <div class="section">
      <div class="section-head">
        <div class="section-title">Manage Subscriptions</div>
        <button class="btn-add" onclick="openAddModal()">+ Add New</button>
      </div>
      <div id="manage-table-container">
        <div class="loading">Loading...</div>
      </div>
    </div>
  </div>

</main>

<!-- ADD/EDIT MODAL -->
<div class="modal-overlay" id="modal">
  <div class="modal">
    <div class="modal-title" id="modal-title">Add Subscription</div>
    <input type="hidden" id="edit-id"/>

    <div class="form-group">
      <label class="form-label">Service Name</label>
      <input type="text" class="form-input" id="service-name" placeholder="e.g. Netflix"/>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Category</label>
        <select class="form-select" id="category-id">
          <option value="">Select category</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Cost (₹)</label>
        <input type="number" class="form-input" id="cost" placeholder="e.g. 649"/>
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Billing Cycle</label>
        <select class="form-select" id="billing-cycle">
          <option value="Monthly">Monthly</option>
          <option value="Quarterly">Quarterly</option>
          <option value="Yearly">Yearly</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Status</label>
        <select class="form-select" id="status">
          <option value="Active">Active</option>
          <option value="Trial">Trial</option>
          <option value="Paused">Paused</option>
          <option value="Cancelled">Cancelled</option>
        </select>
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Start Date</label>
        <input type="date" class="form-input" id="start-date"/>
      </div>
      <div class="form-group">
        <label class="form-label">Renewal Date</label>
        <input type="date" class="form-input" id="renewal-date"/>
      </div>
    </div>

    <div class="modal-actions">
      <button class="btn-cancel" onclick="closeModal()">Cancel</button>
      <button class="btn-save" onclick="saveSubscription()">Save</button>
    </div>
  </div>
</div>

<!-- TOAST -->
<div class="toast" id="toast"></div>

<script>
const API = 'http://localhost/subsense/api.php';

// ── LOAD STATS ──
async function loadStats() {
  try {
    const res = await fetch(`${API}?action=getStats`);
    const data = await res.json();
    document.getElementById('stat-total').textContent = data.total_subscriptions || 0;
    document.getElementById('stat-monthly').textContent = '₹' + Number(data.monthly_spend || 0).toLocaleString('en-IN');
    document.getElementById('stat-annual').textContent = '₹' + Number((data.monthly_spend || 0) * 12).toLocaleString('en-IN');
    document.getElementById('stat-renewals').textContent = data.renewals_this_week || 0;
  } catch(e) { console.error(e); }
}

// ── LOAD SUBSCRIPTIONS ──
async function loadSubscriptions() {
  try {
    const res = await fetch(`${API}?action=getAll`);
    const data = await res.json();
    renderTable(data, 'subs-table-container');
    renderTable(data, 'manage-table-container');
  } catch(e) {
    document.getElementById('subs-table-container').innerHTML = '<div class="loading">Error loading data. Make sure XAMPP is running.</div>';
  }
}

// ── RENDER TABLE ──
function renderTable(data, containerId) {
  if (!data.length) {
    document.getElementById(containerId).innerHTML = '<div class="loading">No subscriptions found. Add one!</div>';
    return;
  }
  let html = `<table class="result-table">
    <thead><tr>
      <th>Service</th><th>Category</th><th>Cost</th>
      <th>Cycle</th><th>Renewal Date</th><th>Status</th><th>Actions</th>
    </tr></thead><tbody>`;

  data.forEach(s => {
    const statusClass = s.status.toLowerCase();
    const cost = Number(s.cost).toLocaleString('en-IN');
    html += `<tr>
      <td><strong>${s.service_name}</strong></td>
      <td>${s.category_name}</td>
      <td style="font-weight:600;color:var(--accent)">₹${cost}</td>
      <td>${s.billing_cycle}</td>
      <td>${s.renewal_date}</td>
      <td><span class="pill ${statusClass}">${s.status}</span></td>
      <td>
        <button class="btn-edit" onclick="openEditModal(${JSON.stringify(s).split('"').join("'")})">✏ Edit</button>
        <button class="btn-delete" onclick="deleteSubscription(${s.subscription_id})">🗑 Delete</button>
      </td>
    </tr>`;
  });
  html += '</tbody></table>';
  document.getElementById(containerId).innerHTML = html;
}

// ── LOAD CATEGORIES ──
async function loadCategories() {
  const res = await fetch(`${API}?action=getCategories`);
  const data = await res.json();
  const select = document.getElementById('category-id');
  data.forEach(c => {
    select.innerHTML += `<option value="${c.category_id}">${c.category_name}</option>`;
  });
}

// ── OPEN ADD MODAL ──
function openAddModal() {
  document.getElementById('modal-title').textContent = 'Add Subscription';
  document.getElementById('edit-id').value = '';
  document.getElementById('service-name').value = '';
  document.getElementById('cost').value = '';
  document.getElementById('billing-cycle').value = 'Monthly';
  document.getElementById('status').value = 'Active';
  document.getElementById('start-date').value = new Date().toISOString().split('T')[0];
  document.getElementById('renewal-date').value = '';
  document.getElementById('category-id').value = '';
  document.getElementById('modal').classList.add('open');
}

// ── OPEN EDIT MODAL ──
function openEditModal(s) {
  document.getElementById('modal-title').textContent = 'Edit Subscription';
  document.getElementById('edit-id').value = s.subscription_id;
  document.getElementById('service-name').value = s.service_name;
  document.getElementById('cost').value = s.cost;
  document.getElementById('billing-cycle').value = s.billing_cycle;
  document.getElementById('status').value = s.status;
  document.getElementById('start-date').value = s.start_date;
  document.getElementById('renewal-date').value = s.renewal_date;
  document.getElementById('category-id').value = s.category_id;
  document.getElementById('modal').classList.add('open');
}

// ── CLOSE MODAL ──
function closeModal() {
  document.getElementById('modal').classList.remove('open');
}

// ── SAVE SUBSCRIPTION ──
async function saveSubscription() {
  const id = document.getElementById('edit-id').value;
  const payload = {
    subscription_id: id,
    service_name: document.getElementById('service-name').value,
    category_id: document.getElementById('category-id').value,
    cost: document.getElementById('cost').value,
    billing_cycle: document.getElementById('billing-cycle').value,
    status: document.getElementById('status').value,
    start_date: document.getElementById('start-date').value,
    renewal_date: document.getElementById('renewal-date').value
  };

  if (!payload.service_name || !payload.category_id || !payload.cost || !payload.renewal_date) {
    showToast('Please fill all fields!', true);
    return;
  }

  const method = id ? 'PUT' : 'POST';
  const action = id ? 'edit' : 'add';

  const res = await fetch(`${API}?action=${action}`, {
    method: method,
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(payload)
  });
  const data = await res.json();

  if (data.success) {
    closeModal();
    showToast(id ? '✅ Subscription updated!' : '✅ Subscription added!');
    loadSubscriptions();
    loadStats();
  } else {
    showToast('Error: ' + data.error, true);
  }
}

// ── DELETE ──
async function deleteSubscription(id) {
  if (!confirm('Are you sure you want to delete this subscription?')) return;
  const res = await fetch(`${API}?action=delete&id=${id}`, { method: 'DELETE' });
  const data = await res.json();
  if (data.success) {
    showToast('🗑 Subscription deleted!');
    loadSubscriptions();
    loadStats();
  } else {
    showToast('Error: ' + data.error, true);
  }
}

// ── SHOW TOAST ──
function showToast(msg, isError = false) {
  const toast = document.getElementById('toast');
  toast.textContent = msg;
  toast.className = 'toast show' + (isError ? ' error' : '');
  setTimeout(() => toast.className = 'toast', 3000);
}

// ── SHOW TAB ──
function showTab(name, el) {
  document.querySelectorAll('[id^="tab-"]').forEach(t => t.style.display = 'none');
  document.getElementById('tab-' + name).style.display = 'block';
  document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
  el.classList.add('active');
}

// ── CLOSE MODAL ON OUTSIDE CLICK ──
document.getElementById('modal').addEventListener('click', function(e) {
  if (e.target === this) closeModal();
});

// ── INIT ──
loadCategories();
loadStats();
loadSubscriptions();
</script>
</body>
</html>