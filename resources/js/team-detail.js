// Team Member Detail Page JavaScript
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

  // Load Team Member Detail
  const uuid = window.TEAM_UUID;
  if (!uuid) {
    showError();
    return;
  }

  const loadingState = document.getElementById('loadingState');
  const errorState = document.getElementById('errorState');
  const teamDetail = document.getElementById('teamDetail');

  try {
    const response = await api(`/teams/${uuid}`);

    if (!response.ok || !response.data) {
      showError();
      return;
    }

    const member = response.data;

    // Role mapping with colors and icons
    const roleMap = {
      'dokter_hewan': {
        icon: 'fa-user-md',
        color: 'from-blue-500 to-indigo-600',
        label: 'Dokter Hewan',
        bg: 'bg-gradient-to-r from-blue-500 to-indigo-600'
      },
      'groomer': {
        icon: 'fa-cut',
        color: 'from-purple-500 to-pink-600',
        label: 'Groomer',
        bg: 'bg-gradient-to-r from-purple-500 to-pink-600'
      },
      'vaksinasi': {
        icon: 'fa-syringe',
        color: 'from-green-500 to-teal-600',
        label: 'Vaksinasi',
        bg: 'bg-gradient-to-r from-green-500 to-teal-600'
      },
      'perawat_hewan': {
        icon: 'fa-heart',
        color: 'from-red-500 to-pink-600',
        label: 'Perawat Hewan',
        bg: 'bg-gradient-to-r from-red-500 to-pink-600'
      }
    };
    const roleInfo = roleMap[member.role] || {
      icon: 'fa-user',
      color: 'from-gray-500 to-gray-600',
      label: member.role,
      bg: 'bg-gradient-to-r from-gray-500 to-gray-600'
    };

    // Update page content
    document.title = `${member.name} - ${roleInfo.label} - PetCare`;
    document.getElementById('breadcrumbName').textContent = member.name;
    document.getElementById('memberName').textContent = member.name;
    document.getElementById('memberRole').textContent = roleInfo.label;
    document.getElementById('memberRole').className = `text-lg font-medium bg-gradient-to-r ${roleInfo.color} bg-clip-text text-transparent mb-3`;

    // Photo
    const photoSrc = member.photo ? `/${member.photo}` : '/images/default-avatar.png';
    document.getElementById('memberPhoto').src = photoSrc;
    document.getElementById('memberPhoto').alt = member.name;

    // Role icon
    document.getElementById('roleIcon').innerHTML = `<i class="fas ${roleInfo.icon} text-white text-lg"></i>`;
    document.getElementById('roleIcon').className = `absolute bottom-2 right-2 w-12 h-12 bg-gradient-to-br ${roleInfo.color} rounded-full flex items-center justify-center border-4 border-white dark:border-gray-800 shadow-lg`;

    // Header gradient
    document.getElementById('headerGradient').className = `h-32 ${roleInfo.bg}`;

    // CTA Section gradient
    document.getElementById('ctaSection').className = `${roleInfo.bg} rounded-2xl shadow-xl p-8 text-center text-white`;

    // Specialization
    if (member.specialization) {
      document.getElementById('memberSpecialization').classList.remove('hidden');
      document.getElementById('specializationText').textContent = member.specialization;
    }

    // Experience
    if (member.experience_years && member.experience_years > 0) {
      document.getElementById('memberExperience').classList.remove('hidden');
      document.getElementById('experienceText').textContent = member.experience_years;
    }

    // Status
    document.getElementById('memberStatus').innerHTML = badge(
      member.status === 'active' ? 'Active' : 'Inactive',
      member.status === 'active' ? 'green' : 'red'
    );

    // Bio
    const bioText = member.bio || 'Anggota tim profesional kami yang berdedikasi untuk memberikan perawatan terbaik bagi hewan kesayangan Anda.';
    document.getElementById('memberBio').textContent = bioText;

    // Show content
    loadingState.classList.add('hidden');
    teamDetail.classList.remove('hidden');

  } catch (error) {
    console.error('Error loading team member:', error);
    showError();
  }

  function showError() {
    loadingState.classList.add('hidden');
    errorState.classList.remove('hidden');
  }
});
