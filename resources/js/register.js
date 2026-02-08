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
  const form = document.getElementById('registerForm');
  const msg = document.getElementById('msg');
  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    msg.textContent = 'Registering...';
    const body = Object.fromEntries(new FormData(form).entries());
    const r = await api('/auth/register', body);
    if (r.ok) {
      msg.textContent = 'Register sukses. Silakan login.';
      setTimeout(() => window.location.replace('/login'), 800);
    } else {
      msg.textContent = r.data?.message || 'Register gagal';
    }
  });
});
