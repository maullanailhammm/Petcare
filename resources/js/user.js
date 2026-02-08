const tokenKey = 'jwt_token';
const getToken = () => localStorage.getItem(tokenKey);

const status = (id, msg) => { const el = document.getElementById(id); if (el) el.textContent = msg; };

function badge(text, color = 'gray') {
  const map = {
    gray: 'bg-gray-100 text-gray-700',
    blue: 'bg-blue-100 text-blue-700',
    green: 'bg-green-100 text-green-700',
    yellow: 'bg-yellow-100 text-yellow-700',
    red: 'bg-red-100 text-red-700',
    indigo: 'bg-indigo-100 text-indigo-700',
  };
  return `<span class="px-2 py-0.5 rounded text-xs ${map[color] || map.gray}">${text}</span>`;
}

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

function serviceCard(s) {
  const iconMap = {
    'grooming': 'fa-cut',
    'vaccination': 'fa-syringe',
    'checkup': 'fa-stethoscope',
    'treatment': 'fa-pills',
    'default': 'fa-paw'
  };
  const icon = iconMap[s.name.toLowerCase()] || iconMap['default'];

  // Generate slug from service name
  const slug = s.name.toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9-]/g, '');
  const detailUrl = `/service/${slug}/${s.uuid}`;

  return `<div class="bg-white dark:bg-gray-800 rounded-2xl border-2 border-gray-200 dark:border-gray-600 p-6 shadow-lg hover:shadow-2xl transition-all duration-300">
    <div class="flex items-center justify-between mb-4">
      <div class="w-14 h-14 bg-gradient-to-br from-indigo-100 to-purple-100 dark:from-indigo-900/30 dark:to-purple-900/30 rounded-xl flex items-center justify-center">
        <i class="fas ${icon} text-indigo-600 dark:text-indigo-400 text-2xl"></i>
      </div>
      ${badge(s.status, s.status === 'active' ? 'green' : 'red')}
    </div>
    <a href="${detailUrl}" class="block group">
      <h3 class="font-bold text-xl text-gray-900 dark:text-white mb-2 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition">${s.name}</h3>
    </a>
    <p class="text-sm text-gray-600 dark:text-gray-400 mb-4 min-h-[40px]">${s.description || 'Layanan berkualitas untuk hewan kesayangan Anda'}</p>
    <div class="flex items-center justify-between pt-4 border-t border-gray-200 dark:border-gray-600">
      <div>
        <div class="text-sm text-gray-500 dark:text-gray-400">Mulai dari</div>
        <div class="text-gray-900 dark:text-white font-bold text-xl">Rp ${Number(s.price || 0).toLocaleString()}</div>
      </div>
      <a href="${detailUrl}" class="bg-gradient-to-r from-indigo-600 to-purple-600 dark:from-indigo-500 dark:to-purple-500 text-white px-5 py-2.5 rounded-lg hover:from-indigo-700 hover:to-purple-700 transition shadow-md font-medium">
        <i class="fas fa-calendar-plus mr-1"></i> Book
      </a>
    </div>
  </div>`;
}

function teamMemberCard(t) {
  const roleMap = {
    'dokter_hewan': { icon: 'fa-user-md', color: 'from-blue-500 to-indigo-600', label: 'Dokter Hewan' },
    'groomer': { icon: 'fa-cut', color: 'from-purple-500 to-pink-600', label: 'Groomer' },
    'vaksinasi': { icon: 'fa-syringe', color: 'from-green-500 to-teal-600', label: 'Vaksinasi' },
    'perawat_hewan': { icon: 'fa-heart', color: 'from-red-500 to-pink-600', label: 'Perawat Hewan' }
  };
  const roleInfo = roleMap[t.role] || { icon: 'fa-user', color: 'from-gray-500 to-gray-600', label: t.role };
  const photoSrc = t.photo ? `/${t.photo}` : '/images/default-avatar.png';

  // Generate slug from name
  const slug = t.name.toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9-]/g, '');
  const detailUrl = `/team/${slug}/${t.uuid}`;

  return `<div class="bg-white dark:bg-gray-800 rounded-2xl border-2 border-gray-200 dark:border-gray-600 p-6 shadow-lg hover:shadow-2xl transition-all duration-300 text-center">
    <div class="relative mb-4 inline-block">
      <img src="${photoSrc}" alt="${t.name}" class="w-32 h-32 rounded-full object-cover border-4 border-white dark:border-gray-700 shadow-lg mx-auto" onerror="this.src='/images/default-avatar.png'">
      <div class="absolute bottom-0 right-0 w-10 h-10 bg-gradient-to-br ${roleInfo.color} rounded-full flex items-center justify-center border-4 border-white dark:border-gray-800">
        <i class="fas ${roleInfo.icon} text-white text-sm"></i>
      </div>
    </div>
    <h3 class="font-bold text-xl text-gray-900 dark:text-white mb-1">${t.name}</h3>
    <div class="text-sm font-medium bg-gradient-to-r ${roleInfo.color} bg-clip-text text-transparent mb-2">${roleInfo.label}</div>
    ${t.specialization ? `<p class="text-sm text-gray-600 dark:text-gray-400 mb-2"><i class="fas fa-star text-yellow-500 mr-1"></i>${t.specialization}</p>` : ''}
    ${t.experience_years > 0 ? `<p class="text-xs text-gray-500 dark:text-gray-500 mb-3"><i class="fas fa-clock mr-1"></i>${t.experience_years} tahun pengalaman</p>` : ''}
    ${t.bio ? `<p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed line-clamp-3 mb-4">${t.bio}</p>` : '<div class="mb-4"></div>'}
    <a href="${detailUrl}" class="inline-block w-full bg-gradient-to-r ${roleInfo.color} text-white px-5 py-2.5 rounded-lg hover:shadow-lg transition font-medium">
      <i class="fas fa-user-circle mr-2"></i>Lihat Profil
    </a>
  </div>`;
}

async function loadTeamMembers() {
  const r = await api('/teams?limit=50&sortBy=id&orderBy=asc&status=active');
  const items = Array.isArray(r.data?.data) ? r.data.data : (Array.isArray(r.data) ? r.data : []);
  const grid = document.getElementById('teamGrid');
  if (!grid) return;

  grid.innerHTML = '';
  if (!items.length) {
    grid.innerHTML = '<div class="col-span-full text-center text-gray-600 dark:text-gray-400 py-8">Belum ada anggota tim.</div>';
  } else {
    items.forEach(t => {
      grid.insertAdjacentHTML('beforeend', teamMemberCard(t));
    });
  }
}

async function loadServices() {
  status('userServicesStatus', 'Loading...');
  const r = await api('/services?limit=50&sortBy=id&orderBy=asc');
  const items = Array.isArray(r.data?.data) ? r.data.data : (Array.isArray(r.data) ? r.data : []);
  const grid = document.getElementById('servicesGrid');
  const pricing = document.getElementById('pricingGrid');
  grid.innerHTML = '';
  pricing.innerHTML = '';
  if (!items.length) {
    grid.innerHTML = '<div class="text-gray-600">No services available.</div>';
    pricing.innerHTML = '<div class="text-gray-600">No pricing available.</div>';
  } else {
    items.forEach(s => {
      grid.insertAdjacentHTML('beforeend', serviceCard(s));
      pricing.insertAdjacentHTML('beforeend', `<div class="border-2 border-gray-200 dark:border-gray-600 rounded-2xl p-6 bg-white dark:bg-gray-800 shadow-lg hover:shadow-2xl transition-all duration-300">
        <div class="text-center mb-4">
          <div class="w-16 h-16 mx-auto bg-gradient-to-br from-indigo-100 to-purple-100 dark:from-indigo-900/30 dark:to-purple-900/30 rounded-full flex items-center justify-center mb-3">
            <i class="fas fa-tag text-indigo-600 dark:text-indigo-400 text-2xl"></i>
          </div>
          <h3 class="font-bold text-xl text-gray-900 dark:text-white mb-2">${s.name}</h3>
          <p class="text-gray-600 dark:text-gray-400 text-sm mb-4">${s.description || 'Layanan berkualitas tinggi'}</p>
        </div>
        <div class="text-center py-4 border-t border-b border-gray-200 dark:border-gray-600">
          <div class="text-3xl font-bold text-indigo-600 dark:text-indigo-400">Rp ${Number(s.price||0).toLocaleString()}</div>
          <div class="text-sm text-gray-500 dark:text-gray-400 mt-1">per sesi</div>
        </div>
        <div class="mt-4">
          <button class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 dark:from-indigo-500 dark:to-purple-500 text-white px-4 py-3 rounded-lg hover:from-indigo-700 hover:to-purple-700 transition shadow-md font-semibold" data-service="${s.name}">
            <i class="fas fa-shopping-cart mr-2"></i> Pilih Paket
          </button>
        </div>
      </div>`);
    });
  }
  status('userServicesStatus', items.length ? `${items.length} service(s)` : '');

  // Populate booking select
  const bookingSelect = document.getElementById('bookingServiceSelect');
  if (bookingSelect) {
    bookingSelect.innerHTML = items.map(s => `<option value="${s.name}">${s.name}</option>`).join('');
  }

  // Bind book buttons
  document.querySelectorAll('[data-service]').forEach(btn => {
    btn.addEventListener('click', () => {
      if (!getToken()) {
        window.location.replace('/login');
        return;
      }
      document.getElementById('booking').classList.remove('hidden');
      document.getElementById('bookingServiceSelect').value = btn.getAttribute('data-service');
      window.location.hash = 'booking';
    });
  });

  // Auto-select service from sessionStorage (from detail page)
  const selectedService = sessionStorage.getItem('selectedService');
  if (selectedService) {
    const bookingSelect = document.getElementById('bookingServiceSelect');
    if (bookingSelect) {
      bookingSelect.value = selectedService;
      document.getElementById('booking').classList.remove('hidden');
      window.location.hash = 'booking';
    }
    sessionStorage.removeItem('selectedService');
  }
}

async function loadUserAndToggleBooking() {
  const r = await api('/auth/me', { needsAuth: true });
  const isLogged = r.ok && r.data?.name;
  const bookingSection = document.getElementById('booking');
  const cta = document.getElementById('ctaBookNow');
  const guestMenu = document.getElementById('guestMenu');
  const userMenu = document.getElementById('userMenu');
  const userNameNav = document.getElementById('userNameNav');
  if (isLogged) {
    if (bookingSection) bookingSection.classList.remove('hidden');
    if (cta) cta.setAttribute('href', '#booking');
    if (guestMenu) guestMenu.classList.add('hidden');
    if (userMenu) userMenu.classList.remove('hidden');
    if (userNameNav) userNameNav.textContent = r.data.name;
    await loadAppointments();
  } else {
    if (bookingSection) bookingSection.classList.add('hidden');
    if (cta) cta.setAttribute('href', '/login');
    if (guestMenu) guestMenu.classList.remove('hidden');
    if (userMenu) userMenu.classList.add('hidden');
  }
}

async function loadAppointments() {
  const r = await api('/appointments?limit=25&sortBy=id&orderBy=desc', { needsAuth: true });
  if (!r.ok) {
    const list = document.getElementById('userAppointments');
    list.innerHTML = '<div class="text-red-600">Tidak dapat memuat riwayat booking.</div>';
    return;
  }
  const items = Array.isArray(r.data?.data) ? r.data.data : (Array.isArray(r.data) ? r.data : []);
  const list = document.getElementById('userAppointments');
  list.innerHTML = '';
  if (!items.length) {
    list.innerHTML = '<div class="text-gray-600">Belum ada booking.</div>';
  } else {
    items.forEach(a => {
      const color = a.status === 'done' ? 'green' : (a.status === 'in_progress' ? 'yellow' : (a.status === 'canceled' ? 'red' : 'gray'));
      const label = a.status === 'pending' ? 'MENUNGGU' : (a.status === 'in_progress' ? 'DIPROSES' : (a.status === 'done' ? 'SELESAI' : (a.status === 'canceled' ? 'DIBATALKAN' : a.status)));
      const iconMap = {
        pending: 'fa-clock',
        in_progress: 'fa-spinner',
        done: 'fa-check-circle',
        canceled: 'fa-times-circle'
      };
      const icon = iconMap[a.status] || 'fa-calendar';

      list.insertAdjacentHTML('beforeend', `<div class="border-2 border-gray-200 dark:border-gray-600 rounded-xl p-4 bg-white dark:bg-gray-700 flex items-center justify-between shadow-md hover:shadow-lg transition-all duration-300">
        <div class="flex items-center flex-1">
          <div class="w-12 h-12 bg-${color}-100 dark:bg-${color}-900/30 rounded-full flex items-center justify-center mr-4">
            <i class="fas ${icon} text-${color}-600 dark:text-${color}-400"></i>
          </div>
          <div>
            <div class="font-semibold text-gray-900 dark:text-white text-lg">${a.service}</div>
            <div class="text-sm text-gray-600 dark:text-gray-400">
              <i class="fas fa-calendar-alt mr-1"></i> ${a.scheduled_at}
            </div>
            <div class="text-sm font-semibold text-indigo-600 dark:text-indigo-400">
              <i class="fas fa-money-bill-wave mr-1"></i> Rp ${Number(a.price).toLocaleString()}
            </div>
          </div>
        </div>
        <div class="ml-4">
          ${badge(label, color)}
        </div>
      </div>`);
    });
  }
}

function formToObject(form) {
  const o = {};
  new FormData(form).forEach((v,k)=>o[k]=v);
  return o;
}

document.addEventListener('DOMContentLoaded', () => {
  // Theme Toggle Functionality
  const themeToggle = document.getElementById('themeToggle');
  const html = document.documentElement;

  // Check for saved theme preference or default to light mode
  const currentTheme = localStorage.getItem('theme') || 'light';
  if (currentTheme === 'dark') {
    html.classList.add('dark');
  }

  // Toggle theme on button click
  if (themeToggle) {
    themeToggle.addEventListener('click', () => {
      html.classList.toggle('dark');
      const newTheme = html.classList.contains('dark') ? 'dark' : 'light';
      localStorage.setItem('theme', newTheme);
    });
  }

  // Load public services
  loadServices();
  // Toggle booking visibility based on login
  loadUserAndToggleBooking();
  // Load user's pets for booking dropdown (if logged in)
  loadUserPets();

  // Handle URL hash for direct navigation to booking section
  const handleBookingHash = () => {
    if (window.location.hash === '#booking') {
      const bookingSection = document.getElementById('booking');
      if (bookingSection) {
        bookingSection.classList.remove('hidden');
        setTimeout(() => {
          bookingSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }, 100);
      }
    }
  };
  handleBookingHash();
  window.addEventListener('hashchange', handleBookingHash);

  // Date/Time validation to prevent past bookings
  const bookingDate = document.getElementById('bookingDate');
  const bookingTime = document.getElementById('bookingTime');
  const timeWarning = document.getElementById('timeWarning');

  if (bookingDate && bookingTime && timeWarning) {
    // Set minimum date to today
    const updateMinDate = () => {
      const today = new Date().toISOString().split('T')[0];
      bookingDate.min = today;

      // If selected date is before today, clear it
      if (bookingDate.value && bookingDate.value < today) {
        bookingDate.value = '';
        bookingTime.value = '';
        timeWarning.classList.add('hidden');
      }
    };

    // Validate time when date or time changes
    const validateTime = () => {
      const selectedDate = bookingDate.value;
      const selectedTime = bookingTime.value;

      if (!selectedDate || !selectedTime) {
        timeWarning.classList.add('hidden');
        return true;
      }

      const now = new Date();
      const today = new Date().toISOString().split('T')[0];

      // Only validate time if date is today
      if (selectedDate === today) {
        const [hours, minutes] = selectedTime.split(':');
        const selectedDateTime = new Date();
        selectedDateTime.setHours(parseInt(hours), parseInt(minutes), 0, 0);

        // Add 15 minutes buffer to current time
        const minAllowedTime = new Date(now.getTime() + 15 * 60000);

        if (selectedDateTime <= minAllowedTime) {
          timeWarning.classList.remove('hidden');
          return false;
        }
      }

      timeWarning.classList.add('hidden');
      return true;
    };

    // Initialize min date
    updateMinDate();

    // Update min date every minute (in case user keeps page open past midnight)
    setInterval(updateMinDate, 60000);

    // Validate on date/time change
    bookingDate.addEventListener('change', validateTime);
    bookingTime.addEventListener('change', validateTime);
    bookingTime.addEventListener('input', validateTime);
  }

  const bookingForm = document.getElementById('userBookingForm');
  if (bookingForm) bookingForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    const payload = formToObject(bookingForm);
    const scheduled_date = (payload.scheduled_date || '').trim();
    const scheduled_time = (payload.scheduled_time || '').trim();
    if (!scheduled_date || !scheduled_time) {
      alert('Silakan pilih tanggal dan jam');
      return;
    }

    // Validate time one more time on submit
    if (bookingDate && bookingTime && timeWarning) {
      const now = new Date();
      const today = new Date().toISOString().split('T')[0];

      if (scheduled_date === today) {
        const [hours, minutes] = scheduled_time.split(':');
        const selectedDateTime = new Date();
        selectedDateTime.setHours(parseInt(hours), parseInt(minutes), 0, 0);
        const minAllowedTime = new Date(now.getTime() + 15 * 60000);

        if (selectedDateTime <= minAllowedTime) {
          alert('Jam yang dipilih sudah terlewati. Silakan pilih waktu minimal 15 menit dari sekarang.');
          return;
        }
      }
    }
    // Normalise service name to match backend enum (grooming, vaccination, checkup, treatment)
    const serviceKey = (payload.service || '').toLowerCase();

    const body = {
      service: serviceKey,
      scheduled_at: `${scheduled_date} ${scheduled_time}:00`,
      notes: payload.notes || null,
    };
    if (!payload.pet_uuid) {
      alert('Pilih hewan terlebih dahulu (UUID) dari daftar');
      return;
    }
    body.pet_uuid = payload.pet_uuid;
    const r = await api('/appointments', { method: 'POST', needsAuth: true, body });
    if (r.ok) {
      bookingForm.reset();
      await loadUserPets();
      await loadAppointments();
      alert('Booking berhasil! Status: MENUNGGU');
    } else {
      alert('Gagal booking: ' + (r.data?.message || JSON.stringify(r.data)));
    }
  });

  // Logout handler
  const logoutBtn = document.getElementById('userLogoutBtn');
  if (logoutBtn) logoutBtn.addEventListener('click', async () => {
    const res = await fetch('/api/auth/logout', { method: 'POST', headers: { 'Authorization': 'Bearer ' + (getToken() || '') } });
    // Clear token regardless of response to avoid stale session
    localStorage.removeItem(tokenKey);
    window.location.replace('/login');
  });
});

async function loadUserPets() {
  const sel = document.getElementById('bookingPetSelect');
  if (!sel) return;
  const t = getToken();
  if (!t) {
    sel.innerHTML = '<option value="">— Login untuk melihat hewan —</option>';
    return;
  }
  status('userServicesStatus', 'Memuat hewan...');
  try {
    const r = await api('/pets?limit=50&sortBy=created_at&orderBy=desc', { needsAuth: true });
    const items = Array.isArray(r.data?.data) ? r.data.data : (Array.isArray(r.data) ? r.data : []);
    // Build map for quick owner lookup
    window.userPetsMap = {};
    items.forEach(p => { window.userPetsMap[p.uuid] = p; });
    if (!items.length) {
      sel.innerHTML = '<option value="">— Tidak ada hewan Anda —</option>';
    } else {
      sel.innerHTML = '<option value="">— Pilih hewan Anda (UUID) —</option>' +
        items.map(p => `<option value="${p.uuid}">${(p.name || '(tanpa nama)')} ${(p.species ? '('+p.species+')' : '')} — UUID: ${p.uuid}</option>`).join('');
    }
    // Set owner display on change
    sel.addEventListener('change', updateOwnerDisplay);
    updateOwnerDisplay();
  } catch (err) {
    sel.innerHTML = '<option value="">Gagal memuat daftar hewan</option>';
  }
}

function updateOwnerDisplay() {
  const ownerInput = document.getElementById('bookingOwnerDisplay');
  const sel = document.getElementById('bookingPetSelect');
  if (!ownerInput || !sel) return;
  const uuid = sel.value;
  if (uuid && window.userPetsMap && window.userPetsMap[uuid]) {
    ownerInput.value = window.userPetsMap[uuid].owner_name || 'Anda';
  } else {
    ownerInput.value = '';
  }
}
