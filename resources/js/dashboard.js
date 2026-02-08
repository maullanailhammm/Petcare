const tokenKey = 'jwt_token';
const setToken = (t) => localStorage.setItem(tokenKey, t);
const getToken = () => localStorage.getItem(tokenKey);
const clearToken = () => localStorage.removeItem(tokenKey);

const status = (id, msg) => { const el = document.getElementById(id); if (el) el.textContent = msg; };
// Simple debounce helper for input events
function debounce(fn, delay = 300) {
  let t;
  return (...args) => {
    clearTimeout(t);
    t = setTimeout(() => fn(...args), delay);
  };
}

const badge = (text, color = 'gray') => {
  const map = {
    gray: 'bg-gray-100 text-gray-700',
    blue: 'bg-blue-100 text-blue-700',
    green: 'bg-green-100 text-green-700',
    yellow: 'bg-yellow-100 text-yellow-700',
    red: 'bg-red-100 text-red-700',
    indigo: 'bg-indigo-100 text-indigo-700',
  };
  return `<span class="px-2 py-0.5 rounded text-xs ${map[color] || map.gray}">${text}</span>`;
};

async function api(path, { method = 'GET', body = null, needsAuth = false } = {}) {
  const headers = { 'Content-Type': 'application/json' };
  if (needsAuth) {
    const t = getToken();
    if (t) headers['Authorization'] = 'Bearer ' + t;
  }
  const res = await fetch('/api' + path, { method, headers, body: body ? JSON.stringify(body) : undefined });
  const data = await res.json().catch(() => ({}));
  return { ok: res.ok, data };
}

function petRow(p, idx = 0) {
  const tr = document.createElement('tr');
  const statusColor = p.status === 'done' ? 'green' : (p.status === 'in_progress' ? 'yellow' : (p.status === 'canceled' ? 'red' : 'gray'));
  tr.className = 'hover:bg-blue-50 transition';
  const number = ((petsPage - 1) * petsLimit) + (idx + 1);
  tr.innerHTML = `
    <td class="py-3 px-4 text-center font-semibold text-gray-600">${number}</td>
    <td class="py-3 px-4 font-mono text-xs text-gray-500 admin-only-cell hidden">${p.uuid}</td>
    <td class="py-3 px-4 font-semibold text-gray-900">${p.name}</td>
    <td class="py-3 px-4">${badge(p.species, 'indigo')}</td>
    <td class="py-3 px-4 text-gray-700">${p.owner_name ? p.owner_name : '<span class="text-gray-400 italic">No owner</span>'}</td>
    <td class="py-3 px-4">${badge(p.status || 'pending', statusColor)}</td>
    <td class="py-3 px-4 text-center">
      <button class="rounded-lg bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1.5 mr-1 transition shadow-sm" data-action="update" title="Edit">
        <i class="fas fa-edit"></i>
      </button>
      <button class="rounded-lg bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 transition shadow-sm" data-action="delete" title="Delete">
        <i class="fas fa-trash"></i>
      </button>
    </td>`;
  // Jika role saat ini admin, tampilkan sel UUID agar kolom tidak bergeser
  if (window.currentUserRole === 'admin') {
    tr.querySelectorAll('.admin-only-cell').forEach(c => c.classList.remove('hidden'));
  }
  tr.querySelector('[data-action="delete"]').addEventListener('click', async () => {
    if (!confirm('Are you sure you want to delete this pet?')) return;
    const r = await api(`/pets/${p.uuid}`, { method: 'DELETE', needsAuth: true });
    if (r.ok) loadPets();
  });
  tr.querySelector('[data-action="update"]').addEventListener('click', async () => {
    const newStatus = prompt('Update status (pending, in_progress, done, canceled):', p.status || 'pending');
    if (!newStatus) return;
    const trimmedStatus = newStatus.trim().toLowerCase().replace(/\s+/g, '_');
    if (!['pending', 'in_progress', 'done', 'canceled'].includes(trimmedStatus)) {
      alert('Invalid status. Use: pending, in_progress, done, or canceled');
      return;
    }
    try {
      const r = await api(`/pets/${p.uuid}`, { method: 'PATCH', needsAuth: true, body: { status: trimmedStatus } });
      if (r.ok) {
        await loadPets();
        alert('Pet status updated successfully!');
      } else {
        console.error('Update failed:', r.data);
        alert('Failed to update: ' + (r.data?.message || JSON.stringify(r.data)));
      }
    } catch (e) {
      console.error('Error:', e);
      alert('Network error: ' + e.message);
    }
  });
  return tr;
}

function appointmentRow(a, idx = 0) {
  const tr = document.createElement('tr');
  const statusColor = a.status === 'done' ? 'green' : (a.status === 'in_progress' ? 'yellow' : (a.status === 'canceled' ? 'red' : 'gray'));
  tr.className = 'hover:bg-purple-50 transition';
  const number = ((appointmentsPage - 1) * appointmentsLimit) + (idx + 1);
  tr.innerHTML = `
    <td class="py-3 px-4 text-center font-semibold text-gray-600">${number}</td>
    <td class="py-3 px-4 font-mono text-xs text-gray-500 admin-only-cell hidden">${a.uuid}</td>
    <td class="py-3 px-4">${badge(a.service, 'blue')}</td>
    <td class="py-3 px-4 font-semibold text-gray-900">Rp ${Number(a.price || 0).toLocaleString()}</td>
    <td class="py-3 px-4 text-gray-700">${a.scheduled_at}</td>
    <td class="py-3 px-4">${badge(a.status, statusColor)}</td>
    <td class="py-3 px-4 text-gray-700">${a.pet?.name || '<span class="text-gray-400 italic">-</span>'}</td>
    <td class="py-3 px-4 text-gray-700">${a.user?.name || '<span class="text-gray-400 italic">-</span>'}</td>
    <td class="py-3 px-4 text-gray-700">${a.notes ? a.notes : '<span class="text-gray-400 italic">-</span>'}</td>
    <td class="py-3 px-4 text-center">
      <button class="rounded-lg bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1.5 mr-1 transition shadow-sm" data-action="update" title="Edit">
        <i class="fas fa-edit"></i>
      </button>
      <button class="rounded-lg bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 transition shadow-sm" data-action="delete" title="Delete">
        <i class="fas fa-trash"></i>
      </button>
    </td>`;
  tr.querySelector('[data-action="delete"]').addEventListener('click', async () => {
    if (!confirm('Are you sure you want to delete this appointment?')) return;
    const r = await api(`/appointments/${a.uuid}`, { method: 'DELETE', needsAuth: true });
    if (r.ok) loadAppointments();
  });
  tr.querySelector('[data-action="update"]').addEventListener('click', async () => {
    const role = window.currentUserRole || 'user';

    let body = {};

    // Admin can also update service type
    if (role === 'admin') {
      const newService = prompt('Update service (grooming, vaccination, checkup, treatment):', a.service);
      if (newService) {
        const trimmedService = newService.trim().toLowerCase();
        const allowedServices = ['grooming', 'vaccination', 'checkup', 'treatment'];
        if (!allowedServices.includes(trimmedService)) {
          alert('Invalid service. Use: grooming, vaccination, checkup, or treatment');
          return;
        }
        body.service = trimmedService;
      }
    }

    const newStatus = prompt('Update status (pending, in_progress, done, canceled):', a.status || 'pending');
    if (!newStatus) return;
    const trimmedStatus = newStatus.trim().toLowerCase().replace(/\s+/g, '_');
    if (!['pending', 'in_progress', 'done', 'canceled'].includes(trimmedStatus)) {
      alert('Invalid status. Use: pending, in_progress, done, or canceled');
      return;
    }
    body.status = trimmedStatus;
    try {
      const r = await api(`/appointments/${a.uuid}`, { method: 'PATCH', needsAuth: true, body });
      if (r.ok) {
        await loadAppointments();
        alert('Appointment status updated successfully!');
      } else {
        console.error('Update failed:', r.data);
        alert('Failed to update: ' + (r.data?.message || JSON.stringify(r.data)));
      }
    } catch (e) {
      console.error('Error:', e);
      alert('Network error: ' + e.message);
    }
  });

  // Jika role saat ini admin, tampilkan sel UUID
  if (window.currentUserRole === 'admin') {
    tr.querySelectorAll('.admin-only-cell').forEach(c => c.classList.remove('hidden'));
  }
  return tr;
}

let petsPage = 1;
let petsLimit = 5;
let petsLastPage = 1;
let petsSearch = '';
let petsSortBy = 'id';
let petsOrderBy = 'desc';

let appointmentsPage = 1;
let appointmentsLimit = 5;
let appointmentsLastPage = 1;
let appointmentsSearch = '';
let appointmentsSortBy = 'id';
let appointmentsOrderBy = 'desc';

let servicesPage = 1;
let servicesLimit = 5;
let servicesLastPage = 1;
let servicesSearch = '';
let servicesSortBy = 'id';
let servicesOrderBy = 'desc';

async function loadPets() {
  status('petsStatus', 'Loading...');
  let qs = `?limit=${petsLimit}&page=${petsPage}&sortBy=${encodeURIComponent(petsSortBy)}&orderBy=${encodeURIComponent(petsOrderBy)}`;
  if (petsSearch) qs += `&search=${encodeURIComponent(petsSearch)}`;
  const r = await api(`/pets${qs}`);
  const tbody = document.getElementById('petsTableBody');
  tbody.innerHTML = '';
  const items = Array.isArray(r.data?.data) ? r.data.data : (Array.isArray(r.data) ? r.data : []);

  // Meta pagination dari Laravel paginator
  const meta = r.data || {};
  const currentPage = meta.current_page || petsPage;
  const perPage = meta.per_page || petsLimit;
  const total = meta.total ?? items.length;
  const lastPage = meta.last_page || 1;
  petsPage = currentPage;
  petsLimit = perPage;
  petsLastPage = lastPage;

  if (!items.length) {
    const tr = document.createElement('tr');
    const visibleCols = (window.currentUserRole === 'admin') ? 7 : 6; // No + (UUID if admin) + Name + Species + Owner + Status + Actions
    tr.innerHTML = `<td class="py-8 text-center text-gray-500" colspan="${visibleCols}">
      <i class="fas fa-inbox text-4xl text-gray-300 mb-2"></i><br>
      No pets yet. Create your first pet above.
    </td>`;
    tbody.appendChild(tr);
  } else {
    items.forEach((p, idx) => tbody.appendChild(petRow(p, idx)));
  }

  // Update controls
  const perPageSelect = document.getElementById('petsPerPage');
  const prevBtn = document.getElementById('petsPrev');
  const nextBtn = document.getElementById('petsNext');
  const pageInfo = document.getElementById('petsPageInfo');
  if (perPageSelect) perPageSelect.value = String(perPage);
  if (pageInfo) pageInfo.textContent = `Page ${currentPage}/${lastPage}`;
  if (prevBtn) prevBtn.disabled = currentPage <= 1;
  if (nextBtn) nextBtn.disabled = currentPage >= lastPage;
  const sortInfo = `sorted by ${petsSortBy} (${petsOrderBy})`;
  const filterInfo = petsSearch ? ` • filtered` : '';
  status('petsStatus', total ? `${total} total • ${perPage} per page • ${sortInfo}${filterInfo}` : '');
}

async function loadAppointments() {
  status('appointmentsStatus', 'Loading...');
  let qs = `?limit=${appointmentsLimit}&page=${appointmentsPage}&sortBy=${encodeURIComponent(appointmentsSortBy)}&orderBy=${encodeURIComponent(appointmentsOrderBy)}`;
  if (appointmentsSearch) qs += `&search=${encodeURIComponent(appointmentsSearch)}`;
  const r = await api(`/appointments${qs}`, { needsAuth: true });
  const tbody = document.getElementById('appointmentsTableBody');
  tbody.innerHTML = '';
  const items = Array.isArray(r.data?.data) ? r.data.data : (Array.isArray(r.data) ? r.data : []);

  // Meta pagination dari Laravel paginator
  const meta = r.data || {};
  const currentPage = meta.current_page || appointmentsPage;
  const perPage = meta.per_page || appointmentsLimit;
  const total = meta.total ?? items.length;
  const lastPage = meta.last_page || 1;
  appointmentsPage = currentPage;
  appointmentsLimit = perPage;
  appointmentsLastPage = lastPage;

  if (!items.length) {
    const tr = document.createElement('tr');
    const visibleCols = (window.currentUserRole === 'admin') ? 10 : 9; // No + (UUID if admin) + Service + Price + Scheduled + Status + Pet + User + Notes + Actions
    tr.innerHTML = `<td class="py-8 text-center text-gray-500" colspan="${visibleCols}">
      <i class="fas fa-calendar-times text-4xl text-gray-300 mb-2"></i><br>
      No appointments yet. Schedule your first appointment above.
    </td>`;
    tbody.appendChild(tr);
  } else {
    items.forEach((a, idx) => tbody.appendChild(appointmentRow(a, idx)));
  }

  // Update controls
  const perPageSelect = document.getElementById('appointmentsPerPage');
  const prevBtn = document.getElementById('appointmentsPrev');
  const nextBtn = document.getElementById('appointmentsNext');
  const pageInfo = document.getElementById('appointmentsPageInfo');
  if (perPageSelect) perPageSelect.value = String(perPage);
  if (pageInfo) pageInfo.textContent = `Page ${currentPage}/${lastPage}`;
  if (prevBtn) prevBtn.disabled = currentPage <= 1;
  if (nextBtn) nextBtn.disabled = currentPage >= lastPage;
  const sortInfo = `sorted by ${appointmentsSortBy} (${appointmentsOrderBy})`;
  const filterInfo = appointmentsSearch ? ` • filtered` : '';
  status('appointmentsStatus', total ? `${total} total • ${perPage} per page • ${sortInfo}${filterInfo}` : '');
}

function formToObject(form) {
  const o = {};
  new FormData(form).forEach((v, k) => (o[k] = v));
  return o;
}

function serviceRow(s, idx = 0) {
  const tr = document.createElement('tr');
  const statusColor = s.status === 'active' ? 'green' : 'red';
  tr.className = 'hover:bg-orange-50 transition';
  const number = ((servicesPage - 1) * servicesLimit) + (idx + 1);
  tr.innerHTML = `
    <td class="py-3 px-4 text-center font-semibold text-gray-600">${number}</td>
    <td class="py-3 px-4 font-semibold text-gray-900">${s.name}</td>
    <td class="py-3 px-4 text-gray-700">Rp ${s.price.toLocaleString()}</td>
    <td class="py-3 px-4">${badge(s.status, statusColor)}</td>
    <td class="py-3 px-4 text-center">
      <button class="rounded-lg bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1.5 mr-1 transition shadow-sm" data-action="update" title="Edit">
        <i class="fas fa-edit"></i>
      </button>
      <button class="rounded-lg bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 transition shadow-sm" data-action="delete" title="Delete">
        <i class="fas fa-trash"></i>
      </button>
    </td>`;
  tr.querySelector('[data-action="delete"]').addEventListener('click', async () => {
    if (!confirm('Are you sure you want to delete this service?')) return;
    const r = await api(`/admin/services/${s.uuid}`, { method: 'DELETE', needsAuth: true });
    if (r.ok) loadServices();
  });
  tr.querySelector('[data-action="update"]').addEventListener('click', async () => {
    const newPrice = prompt('Update price (Rp):', s.price);
    if (!newPrice) return;
    const newStatus = prompt('Update status (active/inactive):', s.status);
    if (!newStatus || !['active', 'inactive'].includes(newStatus)) {
      alert('Invalid status. Use: active or inactive');
      return;
    }
    try {
      const r = await api(`/admin/services/${s.uuid}`, {
        method: 'PATCH',
        needsAuth: true,
        body: { price: parseInt(newPrice), status: newStatus }
      });
      if (r.ok) {
        await loadServices();
        alert('Service updated successfully!');
      } else {
        console.error('Update failed:', r.data);
        alert('Failed to update: ' + (r.data?.message || JSON.stringify(r.data)));
      }
    } catch (e) {
      console.error('Error:', e);
      alert('Network error: ' + e.message);
    }
  });
  return tr;
}

async function loadServices() {
  status('servicesStatus', 'Loading...');
  let qs = `?limit=${servicesLimit}&page=${servicesPage}&sortBy=${encodeURIComponent(servicesSortBy)}&orderBy=${encodeURIComponent(servicesOrderBy)}`;
  if (servicesSearch) qs += `&search=${encodeURIComponent(servicesSearch)}`;
  const r = await api(`/admin/services${qs}`, { needsAuth: true });
  const tbody = document.getElementById('servicesTableBody');
  tbody.innerHTML = '';
  const items = Array.isArray(r.data?.data) ? r.data.data : (Array.isArray(r.data) ? r.data : []);

  // Meta pagination dari Laravel paginator
  const meta = r.data || {};
  const currentPage = meta.current_page || servicesPage;
  const perPage = meta.per_page || servicesLimit;
  const total = meta.total ?? items.length;
  const lastPage = meta.last_page || 1;
  servicesPage = currentPage;
  servicesLimit = perPage;
  servicesLastPage = lastPage;

  if (!items.length) {
    const tr = document.createElement('tr');
    tr.innerHTML = `<td class="py-8 text-center text-gray-500" colspan="5">
      <i class="fas fa-cogs text-4xl text-gray-300 mb-2"></i><br>
      No services yet. Create your first service above.
    </td>`;
    tbody.appendChild(tr);
  } else {
    items.forEach((s, idx) => tbody.appendChild(serviceRow(s, idx)));
  }

  // Update controls
  const perPageSelect = document.getElementById('servicesPerPage');
  const prevBtn = document.getElementById('servicesPrev');
  const nextBtn = document.getElementById('servicesNext');
  const pageInfo = document.getElementById('servicesPageInfo');
  if (perPageSelect) perPageSelect.value = String(perPage);
  if (pageInfo) pageInfo.textContent = `Page ${currentPage}/${lastPage}`;
  if (prevBtn) prevBtn.disabled = currentPage <= 1;
  if (nextBtn) nextBtn.disabled = currentPage >= lastPage;
  const sortInfo = `sorted by ${servicesSortBy} (${servicesOrderBy})`;
  const filterInfo = servicesSearch ? ` • filtered` : '';
  status('servicesStatus', total ? `${total} total • ${perPage} per page • ${sortInfo}${filterInfo}` : '');
}

async function loadCurrentUser() {
  const r = await api('/auth/me', { needsAuth: true });
  if (r.ok && r.data?.name) {
    const userName = r.data.name;
    const userRole = r.data.role || 'user';

    // Simpan role global untuk logika UI berbasis role
    window.currentUserRole = userRole;

    document.getElementById('userName').textContent = userName;
    document.getElementById('welcomeMessage').textContent = `Selamat datang, ${userName}!`;

    // Tampilkan badge role
    const roleBadge = userRole === 'admin'
      ? '<i class="fas fa-crown text-yellow-300 mr-1"></i> Admin'
      : '<i class="fas fa-user mr-1"></i> User';
    document.getElementById('userBadge').innerHTML = `<div class="bg-white/20 backdrop-blur-sm rounded-lg px-4 py-2">${roleBadge}</div>`;

    // Jika admin, tampilkan services section
    if (userRole === 'admin') {
      document.getElementById('servicesSection').classList.remove('hidden');
      document.getElementById('teamsSection').classList.remove('hidden');
      loadServices();
      loadTeams();
    }

    // Tampilkan kolom UUID hanya untuk admin
    const adminEls = document.querySelectorAll('.admin-only-column, .admin-only-cell');
    adminEls.forEach(el => {
      if (userRole === 'admin') el.classList.remove('hidden');
      else el.classList.add('hidden');
    });

    return userRole;
  }
  return null;
}

document.addEventListener('DOMContentLoaded', () => {
  if (!getToken()) {
    window.location.replace('/login');
    return;
  }

  const logoutBtn = document.getElementById('logoutBtn');
  const createPetForm = document.getElementById('createPetForm');
  const createServiceForm = document.getElementById('createServiceForm');
  const reloadPetsBtn = document.getElementById('loadPets');
  const petsPerPageSelect = document.getElementById('petsPerPage');
  const petsPrevBtn = document.getElementById('petsPrev');
  const petsNextBtn = document.getElementById('petsNext');
  const petsSearchInput = document.getElementById('petsSearch');
  const petsSortBySelect = document.getElementById('petsSortBy');
  const petsOrderBySelect = document.getElementById('petsOrderBy');
  const reloadAppointmentsBtn = document.getElementById('loadAppointments');
  const appointmentsPerPageSelect = document.getElementById('appointmentsPerPage');
  const appointmentsPrevBtn = document.getElementById('appointmentsPrev');
  const appointmentsNextBtn = document.getElementById('appointmentsNext');
  const appointmentsSearchInput = document.getElementById('appointmentsSearch');
  const appointmentsSortBySelect = document.getElementById('appointmentsSortBy');
  const appointmentsOrderBySelect = document.getElementById('appointmentsOrderBy');
  const reloadServicesBtn = document.getElementById('loadServices');
  const servicesPerPageSelect = document.getElementById('servicesPerPage');
  const servicesPrevBtn = document.getElementById('servicesPrev');
  const servicesNextBtn = document.getElementById('servicesNext');
  const servicesSearchInput = document.getElementById('servicesSearch');
  const servicesSortBySelect = document.getElementById('servicesSortBy');
  const servicesOrderBySelect = document.getElementById('servicesOrderBy');

  if (logoutBtn) logoutBtn.addEventListener('click', async () => {
    const r = await api('/auth/logout', { method: 'POST', needsAuth: true });
    if (r.ok) { clearToken(); window.location.replace('/login'); }
  });

  if (createPetForm) createPetForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    const payload = formToObject(createPetForm);
    const body = { name: payload.name, species: payload.species, owner_name: payload.owner_name || null };
    console.log('Creating pet with payload:', body);
    const r = await api('/pets', { method: 'POST', needsAuth: true, body });
    console.log('Create pet response:', r);
    if (r.ok) {
      createPetForm.reset();
      loadPets();
      alert('Pet created successfully!');
    }
    else {
      console.error('Failed to create pet:', r.data);
      alert('Failed to create pet: ' + (r.data?.message || r.data?.error || JSON.stringify(r.data)));
    }
  });

  if (createServiceForm) createServiceForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    const payload = formToObject(createServiceForm);
    const body = {
      name: payload.name,
      description: payload.description || null,
      price: parseInt(payload.price),
      status: payload.status || 'active'
    };
    const r = await api('/admin/services', { method: 'POST', needsAuth: true, body });
    if (r.ok) { createServiceForm.reset(); loadServices(); }
    else { alert('Failed to create service: ' + (r.data?.message || JSON.stringify(r.data))); }
  });

  if (reloadPetsBtn) reloadPetsBtn.addEventListener('click', loadPets);
  if (petsPerPageSelect) petsPerPageSelect.addEventListener('change', () => {
    const v = parseInt(petsPerPageSelect.value, 10);
    petsLimit = [5, 25, 50].includes(v) ? v : 5;
    petsPage = 1; // reset ke halaman awal saat mengganti limit
    loadPets();
  });
  if (petsPrevBtn) petsPrevBtn.addEventListener('click', () => {
    if (petsPage > 1) { petsPage -= 1; loadPets(); }
  });
  if (petsNextBtn) petsNextBtn.addEventListener('click', () => {
    if (petsPage < petsLastPage) { petsPage += 1; loadPets(); }
  });
  if (petsSearchInput) petsSearchInput.addEventListener('input', debounce(() => {
    petsSearch = petsSearchInput.value.trim();
    petsPage = 1;
    loadPets();
  }, 300));
  if (petsSortBySelect) petsSortBySelect.addEventListener('change', () => {
    petsSortBy = petsSortBySelect.value;
    petsPage = 1;
    loadPets();
  });
  if (petsOrderBySelect) petsOrderBySelect.addEventListener('change', () => {
    petsOrderBy = petsOrderBySelect.value;
    petsPage = 1;
    loadPets();
  });

  // Appointments event listeners
  if (reloadAppointmentsBtn) reloadAppointmentsBtn.addEventListener('click', loadAppointments);
  if (appointmentsPerPageSelect) appointmentsPerPageSelect.addEventListener('change', () => {
    const v = parseInt(appointmentsPerPageSelect.value, 10);
    appointmentsLimit = [5, 25, 50].includes(v) ? v : 5;
    appointmentsPage = 1;
    loadAppointments();
  });
  if (appointmentsPrevBtn) appointmentsPrevBtn.addEventListener('click', () => {
    if (appointmentsPage > 1) { appointmentsPage -= 1; loadAppointments(); }
  });
  if (appointmentsNextBtn) appointmentsNextBtn.addEventListener('click', () => {
    if (appointmentsPage < appointmentsLastPage) { appointmentsPage += 1; loadAppointments(); }
  });
  if (appointmentsSearchInput) appointmentsSearchInput.addEventListener('input', debounce(() => {
    appointmentsSearch = appointmentsSearchInput.value.trim();
    appointmentsPage = 1;
    loadAppointments();
  }, 300));
  if (appointmentsSortBySelect) appointmentsSortBySelect.addEventListener('change', () => {
    appointmentsSortBy = appointmentsSortBySelect.value;
    appointmentsPage = 1;
    loadAppointments();
  });
  if (appointmentsOrderBySelect) appointmentsOrderBySelect.addEventListener('change', () => {
    appointmentsOrderBy = appointmentsOrderBySelect.value;
    appointmentsPage = 1;
    loadAppointments();
  });

  // Services event listeners
  if (reloadServicesBtn) reloadServicesBtn.addEventListener('click', loadServices);
  if (servicesPerPageSelect) servicesPerPageSelect.addEventListener('change', () => {
    const v = parseInt(servicesPerPageSelect.value, 10);
    servicesLimit = [5, 25, 50].includes(v) ? v : 5;
    servicesPage = 1;
    loadServices();
  });
  if (servicesPrevBtn) servicesPrevBtn.addEventListener('click', () => {
    if (servicesPage > 1) { servicesPage -= 1; loadServices(); }
  });
  if (servicesNextBtn) servicesNextBtn.addEventListener('click', () => {
    if (servicesPage < servicesLastPage) { servicesPage += 1; loadServices(); }
  });
  if (servicesSearchInput) servicesSearchInput.addEventListener('input', debounce(() => {
    servicesSearch = servicesSearchInput.value.trim();
    servicesPage = 1;
    loadServices();
  }, 300));
  if (servicesSortBySelect) servicesSortBySelect.addEventListener('change', () => {
    servicesSortBy = servicesSortBySelect.value;
    servicesPage = 1;
    loadServices();
  });
  if (servicesOrderBySelect) servicesOrderBySelect.addEventListener('change', () => {
    servicesOrderBy = servicesOrderBySelect.value;
    servicesPage = 1;
    loadServices();
  });

  // ==== TEAM MANAGEMENT ====
  let teamsPage = 1, teamsLimit = 5, teamsSearch = '', teamsSortBy = 'id', teamsOrderBy = 'desc', teamsLastPage = 1;
  const teamsPerPageSelect = document.getElementById('teamsPerPage');
  const teamsPrevBtn = document.getElementById('teamsPrev');
  const teamsNextBtn = document.getElementById('teamsNext');
  const teamsSearchInput = document.getElementById('teamsSearch');
  const teamsSortBySelect = document.getElementById('teamsSortBy');
  const teamsOrderBySelect = document.getElementById('teamsOrderBy');
  const reloadTeamsBtn = document.getElementById('loadTeams');

  async function loadTeams() {
    status('teamsStatus', 'Loading...');
    const qs = `?page=${teamsPage}&limit=${teamsLimit}&sortBy=${teamsSortBy}&orderBy=${teamsOrderBy}`;
    const r = await api(`/admin/teams${qs}`, { needsAuth: true });
    if (!r.ok) { status('teamsStatus', 'Failed'); return; }
    const items = Array.isArray(r.data?.data) ? r.data.data : [];
    teamsLastPage = r.data?.last_page || 1;
    const tbody = document.getElementById('teamsTableBody');
    tbody.innerHTML = '';
    if (!items.length) {
      tbody.innerHTML = '<tr><td colspan="6" class="py-8 text-center text-gray-500">No team members found</td></tr>';
    } else {
      items.forEach((t, i) => tbody.insertAdjacentHTML('beforeend', teamRow(t, i)));
    }
    document.getElementById('teamsPageInfo').textContent = `Page ${teamsPage}/${teamsLastPage}`;
    teamsPrevBtn.disabled = teamsPage === 1;
    teamsNextBtn.disabled = teamsPage >= teamsLastPage;
    status('teamsStatus', `${items.length} of ${r.data?.total || 0} total`);
  }

  function teamRow(t, idx) {
    const number = ((teamsPage - 1) * teamsLimit) + (idx + 1);
    const roleMap = {
      'dokter_hewan': 'Dokter Hewan',
      'groomer': 'Groomer',
      'vaksinasi': 'Vaksinasi',
      'perawat_hewan': 'Perawat Hewan'
    };
    const photoHtml = t.photo ?
      `<img src="/${t.photo}" alt="${t.name}" class="w-12 h-12 rounded-full object-cover border-2 border-gray-200" onerror="this.src='/images/default-avatar.png'">` :
      `<div class="w-12 h-12 rounded-full bg-gray-200 flex items-center justify-center"><i class="fas fa-user text-gray-400"></i></div>`;

    return `<tr class="hover:bg-blue-50 transition">
      <td class="py-3 px-4 text-center font-semibold text-gray-600">${number}</td>
      <td class="py-3 px-4">${photoHtml}</td>
      <td class="py-3 px-4 font-semibold text-gray-900">${t.name}</td>
      <td class="py-3 px-4">${badge(roleMap[t.role] || t.role, 'blue')}</td>
      <td class="py-3 px-4">${badge(t.status === 'active' ? 'Active' : 'Inactive', t.status === 'active' ? 'green' : 'red')}</td>
      <td class="py-3 px-4 text-center">
        <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-lg text-xs transition shadow-sm" onclick="deleteTeam('${t.uuid}', '${t.name}')">
          <i class="fas fa-trash"></i>
        </button>
      </td>
    </tr>`;
  }

  window.deleteTeam = async (uuid, name) => {
    if (!confirm(`Delete team member "${name}"?`)) return;
    const r = await api(`/admin/teams/${uuid}`, { method: 'DELETE', needsAuth: true });
    if (r.ok) loadTeams();
    else alert('Failed to delete: ' + (r.data?.message || JSON.stringify(r.data)));
  };

  const createTeamForm = document.getElementById('createTeamForm');
  if (createTeamForm) createTeamForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = new FormData(createTeamForm);

    // Send as multipart/form-data for file upload
    const token = getToken();
    const res = await fetch('/api/admin/teams', {
      method: 'POST',
      headers: token ? { 'Authorization': 'Bearer ' + token } : {},
      body: formData
    });
    const r = await res.json().catch(() => ({}));
    if (res.ok) {
      createTeamForm.reset();
      loadTeams();
      alert('Team member added successfully!');
    } else {
      alert('Failed: ' + (r.message || JSON.stringify(r.errors || r)));
    }
  });

  // Team event listeners
  if (reloadTeamsBtn) reloadTeamsBtn.addEventListener('click', loadTeams);
  if (teamsPerPageSelect) teamsPerPageSelect.addEventListener('change', () => {
    const v = parseInt(teamsPerPageSelect.value, 10);
    teamsLimit = [5, 25, 50].includes(v) ? v : 5;
    teamsPage = 1;
    loadTeams();
  });
  if (teamsPrevBtn) teamsPrevBtn.addEventListener('click', () => {
    if (teamsPage > 1) { teamsPage -= 1; loadTeams(); }
  });
  if (teamsNextBtn) teamsNextBtn.addEventListener('click', () => {
    if (teamsPage < teamsLastPage) { teamsPage += 1; loadTeams(); }
  });
  if (teamsSearchInput) teamsSearchInput.addEventListener('input', debounce(() => {
    teamsSearch = teamsSearchInput.value.trim();
    teamsPage = 1;
    loadTeams();
  }, 300));
  if (teamsSortBySelect) teamsSortBySelect.addEventListener('change', () => {
    teamsSortBy = teamsSortBySelect.value;
    teamsPage = 1;
    loadTeams();
  });
  if (teamsOrderBySelect) teamsOrderBySelect.addEventListener('change', () => {
    teamsOrderBy = teamsOrderBySelect.value;
    teamsPage = 1;
    loadTeams();
  });

  loadCurrentUser();
  loadPets();
  loadAppointments();
  loadTeams();
});
