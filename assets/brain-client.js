(() => {
  const PROXY = '/api/brain_proxy.php';

  function authHeaders() {
    const tok = localStorage.getItem('synaps_session_token') || '';
    const h = { 'Content-Type': 'application/json' };
    if (tok) h['Authorization'] = `Bearer ${tok}`;
    return h;
  }

  async function apiGet(route) {
    const r = await fetch(`${PROXY}?route=${encodeURIComponent(route)}`, {
      cache: 'no-store',
      headers: authHeaders(),
    });
    return { status: r.status, data: await r.json().catch(() => ({})) };
  }

  async function apiPost(route, body) {
    const r = await fetch(`${PROXY}?route=${encodeURIComponent(route)}`, {
      method: 'POST',
      headers: authHeaders(),
      body: JSON.stringify(body || {}),
    });
    return { status: r.status, data: await r.json().catch(() => ({})) };
  }

  function formatEur(cents, currency = 'EUR') {
    return `${(Number(cents || 0) / 100).toFixed(2)} ${currency}`;
  }

  function renderCatalog(products) {
    const el = document.querySelector('[data-brain="products"]');
    if (!el || !Array.isArray(products)) return;
    el.innerHTML = products.map((p) => `
      <article class="sl-card" data-sku="${p.sku}">
        <div class="sl-meta">${p.sku} // ${p.category}</div>
        <h3>${p.title}</h3>
        <p>${p.summary}</p>
        <div class="sl-price">${formatEur(p.price_cents, p.currency)}</div>
        <a class="sl-btn" href="/account/?buy=${encodeURIComponent(p.sku)}">Im Account anfordern</a>
      </article>
    `).join('');
  }

  async function hydrateHome() {
    const { status, data } = await apiGet('bootstrap');
    if (status !== 200 || !data) return;

    const lead = document.querySelector('[data-brain="lead"]');
    const kicker = document.querySelector('[data-brain="kicker"]');
    if (lead && data.home?.lead) lead.textContent = data.home.lead;
    if (kicker && data.home?.kicker) kicker.textContent = data.home.kicker;

    if (Array.isArray(data.products) && data.products.length) {
      renderCatalog(data.products);
    } else {
      const cat = await apiGet('catalog');
      if (cat.status === 200 && Array.isArray(cat.data?.products)) {
        renderCatalog(cat.data.products);
      }
    }
  }

  window.SynapsBrain = { apiGet, apiPost, formatEur, hydrateHome };
  document.addEventListener('DOMContentLoaded', hydrateHome);
})();
