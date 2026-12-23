(() => {
  const { apiGet, apiPost, formatEur } = window.SynapsBrain || {};
  if (!apiGet) return;

  async function loadAccount() {
    const box = document.querySelector('[data-account="panel"]');
    if (!box) return;

    const me = await apiGet('account/me');
    if (me.status !== 200) {
      box.innerHTML = `
        <form id="sl-login-form" class="sl-card">
          <h3>Login</h3>
          <input name="identifier" type="text" placeholder="E-Mail oder Username" required />
          <input name="password" type="password" placeholder="Passwort" required />
          <button type="submit">Einloggen</button>
          <div id="sl-login-msg"></div>
        </form>
      `;
      document.getElementById('sl-login-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const fd = new FormData(e.currentTarget);
        const res = await apiPost('auth/login', {
          identifier: fd.get('identifier'),
          password: fd.get('password'),
        });
        const msg = document.getElementById('sl-login-msg');
        if (res.status === 200 && res.data?.session_token) {
          localStorage.setItem('synaps_session_token', res.data.session_token);
          await loadAccount();
        } else {
          msg.textContent = res.data?.error || 'Login fehlgeschlagen';
        }
      });
      return;
    }

    const ordersRes = await apiGet('account/orders');
    const orders = Array.isArray(ordersRes.data?.orders) ? ordersRes.data.orders : [];
    const downloads = Array.isArray(me.data?.downloads) ? me.data.downloads : [];

    box.innerHTML = `
      <div class="sl-card">
        <div>Angemeldet als <strong>${me.data.user?.username || me.data.user?.email}</strong></div>
        <button id="sl-logout-btn" type="button">Logout</button>
      </div>
      <div class="sl-card">
        <h3>Freigeschaltete Downloads</h3>
        ${downloads.length ? downloads.map(d => `
          <div>
            <strong>${d.title}</strong> (${d.sku}) –
            <a href="/downloads/download.php?token=${encodeURIComponent(d.download_token)}">Download</a>
            (${d.download_count}/${d.max_downloads})
          </div>
        `).join('') : '<p>Noch keine Downloads freigeschaltet.</p>'}
      </div>
      <div class="sl-card">
        <h3>Bestellungen</h3>
        ${orders.length ? orders.map(o => `
          <div>${o.order_number} · ${o.status} · ${formatEur(o.total_cents, o.currency)}</div>
        `).join('') : '<p>Keine Bestellungen vorhanden.</p>'}
      </div>
    `;

    document.getElementById('sl-logout-btn').addEventListener('click', () => {
      localStorage.removeItem('synaps_session_token');
      loadAccount();
    });
  }

  document.addEventListener('DOMContentLoaded', loadAccount);
})();
