// Team Members by Role Page JavaScript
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

  // Get role from window
  const role = window.TEAM_ROLE;

  // Role configuration
  const roleConfig = {
    'dokter-hewan': {
      role: 'dokter_hewan',
      icon: 'fa-user-md',
      color: 'from-blue-500 to-indigo-600',
      bg: 'bg-gradient-to-br from-blue-100 to-indigo-100 dark:from-blue-900/30 dark:to-indigo-900/30',
      title: 'Veterinarian',
      subtitle: 'Dokter Hewan',
      description: 'Tim dokter hewan profesional yang siap merawat hewan kesayangan Anda'
    },
    'groomer': {
      role: 'groomer',
      icon: 'fa-cut',
      color: 'from-purple-500 to-pink-600',
      bg: 'bg-gradient-to-br from-purple-100 to-pink-100 dark:from-purple-900/30 dark:to-pink-900/30',
      title: 'Groomer',
      subtitle: 'Pet Groomer',
      description: 'Tim groomer berpengalaman untuk perawatan dan kecantikan hewan peliharaan Anda'
    },
    'vaksinasi': {
      role: 'vaksinasi',
      icon: 'fa-syringe',
      color: 'from-green-500 to-teal-600',
      bg: 'bg-gradient-to-br from-green-100 to-teal-100 dark:from-green-900/30 dark:to-teal-900/30',
      title: 'Vaccination',
      subtitle: 'Vaksinasi',
      description: 'Tim spesialis vaksinasi untuk menjaga kesehatan dan imunitas hewan kesayangan Anda'
    },
    'perawat-hewan': {
      role: 'perawat_hewan',
      icon: 'fa-heart',
      color: 'from-red-500 to-pink-600',
      bg: 'bg-gradient-to-br from-red-100 to-pink-100 dark:from-red-900/30 dark:to-pink-900/30',
      title: 'Care',
      subtitle: 'Perawat Hewan',
      description: 'Tim perawat hewan yang penuh kasih sayang dan perhatian'
    }
  };

  const config = roleConfig[role];

  console.log('TEAM_ROLE:', role);
  console.log('Config:', config);

  if (!config) {
    console.error('Config not found for role:', role);
    showEmpty();
    return;
  }

  // Update page header
  document.title = `${config.title} - Our Team - PetCare`;
  document.getElementById('breadcrumbRole').textContent = config.title;
  document.getElementById('roleIcon').className = `w-24 h-24 mx-auto mb-6 ${config.bg} rounded-full flex items-center justify-center`;
  document.getElementById('roleIcon').innerHTML = `<i class="fas ${config.icon} text-4xl" style="background: linear-gradient(to right, var(--tw-gradient-stops)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; --tw-gradient-from: #3b82f6; --tw-gradient-to: #6366f1;"></i>`;
  document.getElementById('roleTitle').textContent = config.title;
  document.getElementById('roleDescription').textContent = config.description;

  // Load team members
  const loadingState = document.getElementById('loadingState');
  const teamGrid = document.getElementById('teamGrid');
  const emptyState = document.getElementById('emptyState');

  try {
    // Remove status filter temporarily to debug
    const apiUrl = `/teams?role=${config.role}&limit=50&sortBy=id&orderBy=asc`;
    console.log('API URL:', apiUrl);
    console.log('Looking for role:', config.role);

    const response = await api(apiUrl);
    console.log('API Response:', response);
    console.log('Response OK:', response.ok);
    console.log('Response Data:', response.data);

    const items = Array.isArray(response.data?.data) ? response.data.data : (Array.isArray(response.data) ? response.data : []);
    console.log('Team members found:', items.length, items);

    loadingState.classList.add('hidden');

    if (!items.length) {
      console.warn('No team members found for role:', config.role);
      showEmpty();
      return;
    }

    // Display team members
    teamGrid.classList.remove('hidden');
    items.forEach(member => {
      console.log('Adding member:', member.name, 'role:', member.role);
      teamGrid.insertAdjacentHTML('beforeend', teamMemberCard(member, config));
    });

  } catch (error) {
    console.error('Error loading team members:', error);
    loadingState.classList.add('hidden');
    showEmpty();
  }

  function showEmpty() {
    loadingState.classList.add('hidden');
    emptyState.classList.remove('hidden');
  }

  function teamMemberCard(t, config) {
    const photoSrc = t.photo ? `/${t.photo}` : '/images/default-avatar.png';
    const slug = t.name.toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9-]/g, '');
    const detailUrl = `/team/${slug}/${t.uuid}`;

    return `<div class="bg-white dark:bg-gray-800 rounded-2xl border-2 border-gray-200 dark:border-gray-600 p-6 shadow-lg hover:shadow-2xl transition-all duration-300 text-center">
      <div class="relative mb-4 inline-block">
        <img src="${photoSrc}" alt="${t.name}" class="w-32 h-32 rounded-full object-cover border-4 border-white dark:border-gray-700 shadow-lg mx-auto" onerror="this.src='/images/default-avatar.png'">
        <div class="absolute bottom-0 right-0 w-10 h-10 bg-gradient-to-br ${config.color} rounded-full flex items-center justify-center border-4 border-white dark:border-gray-800">
          <i class="fas ${config.icon} text-white text-sm"></i>
        </div>
      </div>
      <h3 class="font-bold text-xl text-gray-900 dark:text-white mb-1">${t.name}</h3>
      <div class="text-sm font-medium bg-gradient-to-r ${config.color} bg-clip-text text-transparent mb-2">${config.subtitle}</div>
      ${t.specialization ? `<p class="text-sm text-gray-600 dark:text-gray-400 mb-2"><i class="fas fa-star text-yellow-500 mr-1"></i>${t.specialization}</p>` : ''}
      ${t.experience_years > 0 ? `<p class="text-xs text-gray-500 dark:text-gray-500 mb-3"><i class="fas fa-clock mr-1"></i>${t.experience_years} tahun pengalaman</p>` : ''}
      ${t.bio ? `<p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed line-clamp-3 mb-4">${t.bio}</p>` : '<div class="mb-4"></div>'}
      <a href="${detailUrl}" class="inline-block w-full bg-gradient-to-r ${config.color} text-white px-5 py-2.5 rounded-lg hover:shadow-lg transition font-medium">
        <i class="fas fa-user-circle mr-2"></i>Lihat Profil
      </a>
    </div>`;
  }
});
