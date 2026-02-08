// Service Detail Page JavaScript
const tokenKey = 'petcare_token';

function getToken() {
  return localStorage.getItem(tokenKey);
}

async function api(path, options = {}) {
  const headers = { 'Content-Type': 'application/json', 'Accept': 'application/json' };
  if (options.needsAuth) {
    const token = getToken();
    if (token) headers['Authorization'] = 'Bearer ' + token;
  }
  const res = await fetch('/api' + path, {
    method: options.method || 'GET',
    headers,
    body: options.body ? JSON.stringify(options.body) : undefined
  });
  const data = await res.json().catch(() => ({}));
  return { ok: res.ok, data };
}

function badge(text, color) {
  const colors = {
    'green': 'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300',
    'red': 'bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-300',
    'yellow': 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-300'
  };
  return `<span class="${colors[color] || colors['green']} px-3 py-1 rounded-full text-xs font-semibold">${text}</span>`;
}

document.addEventListener('DOMContentLoaded', async () => {
  // Theme Management
  const html = document.documentElement;
  const themeToggle = document.getElementById('themeToggle');
  const savedTheme = localStorage.getItem('theme');

  if (savedTheme === 'dark') {
    html.classList.add('dark');
  }

  if (themeToggle) {
    themeToggle.addEventListener('click', () => {
      html.classList.toggle('dark');
      const newTheme = html.classList.contains('dark') ? 'dark' : 'light';
      localStorage.setItem('theme', newTheme);
    });
  }

  // Load Service Detail
  const uuid = window.SERVICE_UUID;
  if (!uuid) {
    showError();
    return;
  }

  const loadingState = document.getElementById('loadingState');
  const errorState = document.getElementById('errorState');
  const serviceDetail = document.getElementById('serviceDetail');

  try {
    const response = await api(`/services/${uuid}`);

    if (!response.ok || !response.data) {
      showError();
      return;
    }

    const service = response.data;

    // Icon mapping
    const iconMap = {
      'grooming': 'fa-cut',
      'vaccination': 'fa-syringe',
      'checkup': 'fa-stethoscope',
      'treatment': 'fa-pills',
      'pet hotel': 'fa-hotel',
      'visiting doctor': 'fa-user-md',
      'default': 'fa-paw'
    };
    const icon = iconMap[service.name.toLowerCase()] || iconMap['default'];

    // Update page content
    document.title = `${service.name} - PetCare`;
    document.getElementById('breadcrumbName').textContent = service.name;
    document.getElementById('serviceName').textContent = service.name;
    document.getElementById('servicePrice').textContent = `Rp ${Number(service.price || 0).toLocaleString()}`;
    document.getElementById('serviceDescription').textContent = service.description || 'Layanan berkualitas untuk hewan kesayangan Anda';
    document.getElementById('serviceStatus').innerHTML = badge(service.status === 'active' ? 'Tersedia' : 'Tidak Aktif', service.status === 'active' ? 'green' : 'red');
    document.getElementById('serviceIcon').innerHTML = `<i class="fas ${icon} text-indigo-600 dark:text-indigo-400 text-4xl"></i>`;

    // Show content
    loadingState.classList.add('hidden');
    serviceDetail.classList.remove('hidden');

    // Book Now Button
    const bookNowBtn = document.getElementById('bookNowBtn');
    if (bookNowBtn) {
      bookNowBtn.addEventListener('click', () => {
        // Redirect to booking section with pre-selected service
        // Rely on server-side auth; if not logged in, server will redirect.
        window.location.href = `/user/dashboard#booking`;
        // Store selected service in sessionStorage
        sessionStorage.setItem('selectedService', service.name);
      });
    }

  } catch (error) {
    console.error('Error loading service:', error);
    showError();
  }

  function showError() {
    loadingState.classList.add('hidden');
    errorState.classList.remove('hidden');
  }
});
