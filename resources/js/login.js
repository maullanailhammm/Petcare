const tokenKey = 'jwt_token';
const setToken = (t) => localStorage.setItem(tokenKey, t);

async function api(path, body) {
  const res = await fetch('/api' + path, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(body),
  });
  const data = await res.json().catch(() => ({}));
  return { ok: res.ok, data };
}

document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('loginForm');
  const msg = document.getElementById('msg');
  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    msg.textContent = 'Logging in...';
    const body = Object.fromEntries(new FormData(form).entries());
    const r = await api('/auth/login', body);
    if (r.ok && r.data?.access_token) {
      setToken(r.data.access_token);
      try {
        const meRes = await fetch('/api/auth/me', {
          headers: { 'Authorization': 'Bearer ' + r.data.access_token }
        });
        const me = await meRes.json();
        const role = me?.role || 'user';
        const dest = role === 'admin' ? '/admin/dashboard' : '/user/dashboard';
        window.location.replace(dest);
      } catch (e) {
        window.location.replace('/user/dashboard');
      }
    } else {
      msg.textContent = r.data?.error || 'Login gagal';
    }
  });
});
