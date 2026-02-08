const tokenKey = 'jwt_token';
const getToken = () => localStorage.getItem(tokenKey);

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

async function initWelcomeNavbar() {
  const guestMenu = document.getElementById('guestMenu');
  const userMenu = document.getElementById('userMenu');
  const userNameSpan = document.getElementById('userName');

  // If there is no token at all, keep guest menu
  if (!getToken()) return;

  try {
    const r = await api('/auth/me', { needsAuth: true });
    const isLogged = r.ok && r.data?.name;
    if (isLogged) {
      if (guestMenu) guestMenu.classList.add('hidden');
      if (userMenu) userMenu.classList.remove('hidden');
      if (userNameSpan) userNameSpan.textContent = r.data.name;
    }
  } catch (e) {
    // fail silently, keep guest menu
  }
}

document.addEventListener('DOMContentLoaded', initWelcomeNavbar);
