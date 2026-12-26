<?php
declare(strict_types=1);

require_once __DIR__ . '/../assets/layout.php';
require_once __DIR__ . '/../../private/lib/orders_client.php';

if (session_status() !== PHP_SESSION_ACTIVE && !headers_sent()) {
    @session_start();
}

$user = function_exists('current_user') ? current_user() : null;
$isLoggedIn = is_array($user) && !empty($user);
$csrf = function_exists('csrf_token') ? csrf_token() : '';

$bearer = isset($_SESSION['brain_token']) && is_string($_SESSION['brain_token'])
    ? $_SESSION['brain_token']
    : null;

$errors = [];
$messages = [];

$catalog = function_exists('synaps_fetch_catalog') ? synaps_fetch_catalog($bearer) : [];
if (!is_array($catalog)) {
    $catalog = [];
}

$bySku = [];
foreach ($catalog as $p) {
    if (!is_array($p)) {
        continue;
    }
    $skuKey = trim((string)($p['sku'] ?? ''));
    if ($skuKey !== '') {
        $bySku[$skuKey] = $p;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'order_product') {
    if (function_exists('verify_csrf') && !verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Ungültiges CSRF-Token.';
    } elseif (!$isLoggedIn) {
        $errors[] = 'Bitte zuerst einloggen oder registrieren, um Downloads zu bestellen/freizuschalten.';
    } else {
        $sku = trim((string)($_POST['sku'] ?? ''));
        if ($sku === '' || !isset($bySku[$sku])) {
            $errors[] = 'Ungültiges Produkt.';
        } elseif (function_exists('synaps_create_order')) {
            $res = synaps_create_order($bearer, $sku);
            if (!empty($res['ok'])) {
                $messages[] = 'Freischaltung / Bestellung für ' . $sku . ' wurde erfasst.';
            } else {
                $errors[] = (string)($res['error'] ?? 'Bestellung fehlgeschlagen.');
            }
        } else {
            $errors[] = 'Order-Client nicht verfügbar.';
        }
    }
}

$initialItems = [];
$catCounts = [];
$paidCount = 0;
$freeCount = 0;

foreach ($catalog as $p) {
    if (!is_array($p)) {
        continue;
    }
    $priceCents = isset($p['price_cents']) ? (int)$p['price_cents'] : (int)round(((float)($p['price'] ?? 0)) * 100);
    $isFree = !empty($p['is_free']) || (($p['license_type'] ?? '') === 'free') || $priceCents <= 0;
    if ($isFree) {
        $freeCount++;
    } else {
        $paidCount++;
    }
    $cat = strtoupper(trim((string)($p['category'] ?? 'RELEASE')));
    if ($cat === '') {
        $cat = 'RELEASE';
    }
    $catCounts[$cat] = ($catCounts[$cat] ?? 0) + 1;

    $initialItems[] = [
        'sku' => (string)($p['sku'] ?? ''),
        'slug' => (string)($p['slug'] ?? ($p['sku'] ?? '')),
        'title' => (string)($p['title'] ?? $p['name'] ?? 'Release'),
        'description' => (string)($p['short_desc'] ?? $p['description'] ?? ''),
        'category' => $cat,
        'format' => (string)($p['format'] ?? ''),
        'price_cents' => $priceCents,
        'is_free' => $isFree,
        'license_type' => $isFree ? 'free' : 'paid',
    ];
}
ksort($catCounts);

render_header('Downloads & Digitale Produkte — synapsLABS');
?>
<main class="section" data-no-pjax="1" data-turbo="false">
  <div class="wrap synaps-dl-wrap">
    <div class="synaps-dl-head">
      <div>
        <div class="eyebrow">RELEASE ARCHIV · SYNAPSBRAIN</div>
        <h1>Downloads &amp; Digitale Produkte</h1>
        <p class="lead">Kaufprodukte und kostenlose Releases getrennt — filterbar nach Kategorie, Format und Suchbegriff.</p>
      </div>
      <div class="synaps-dl-head-actions">
        <a class="btn ghost" href="/account/">Zum Konto &rarr;</a>
      </div>
    </div>

    <?php foreach ($errors as $err): ?>
      <div class="notice error"><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endforeach; ?>
    <?php foreach ($messages as $msg): ?>
      <div class="notice ok"><?= htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endforeach; ?>

    <div class="synaps-dl-toolbar" role="region" aria-label="Filter und Sortierung">
      <div class="synaps-dl-tabs" role="tablist" aria-label="Lizenztyp">
        <button type="button" class="synaps-tab is-active" data-license="all" role="tab" aria-selected="true">
          Alle <span class="count" data-count="all"><?= count($initialItems) ?></span>
        </button>
        <button type="button" class="synaps-tab" data-license="paid" role="tab" aria-selected="false">
          Kaufprodukte <span class="count" data-count="paid"><?= $paidCount ?></span>
        </button>
        <button type="button" class="synaps-tab" data-license="free" role="tab" aria-selected="false">
          Free Downloads <span class="count" data-count="free"><?= $freeCount ?></span>
        </button>
      </div>

      <div class="synaps-dl-controls">
        <input type="search" id="dlSearch" placeholder="Suche: SKU, Titel, Kategorie, Format…" autocomplete="off" />
        <select id="dlSort" aria-label="Sortierung">
          <option value="newest">Standard (Katalog)</option>
          <option value="price_asc">Preis: aufsteigend</option>
          <option value="price_desc">Preis: absteigend</option>
          <option value="title_asc">Titel: A–Z</option>
        </select>
        <div class="synaps-view-toggle" role="group" aria-label="Ansicht">
          <button type="button" class="synaps-view-btn is-active" data-view="grid">Grid</button>
          <button type="button" class="synaps-view-btn" data-view="list">Liste</button>
        </div>
      </div>
    </div>

    <div class="synaps-dl-cats" id="dlCategories" aria-label="Kategorien">
      <button type="button" class="synaps-chip is-active" data-cat="">Alle Kategorien</button>
    </div>

    <div id="dlStatus" class="synaps-dl-status" aria-live="polite"></div>
    <div id="dlSections"></div>
    <nav id="dlPagination" class="synaps-dl-pagination" aria-label="Seitennavigation"></nav>
  </div>
</main>

<style>
.synaps-dl-wrap { display: flex; flex-direction: column; gap: 18px; }
.synaps-dl-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; flex-wrap: wrap; }
.synaps-dl-head h1 { margin: 4px 0 6px; }
.synaps-dl-toolbar { display: flex; flex-direction: column; gap: 12px; padding: 14px; border-radius: 16px; background: rgba(5, 11, 22, 0.72); border: 1px solid rgba(125, 211, 252, 0.22); }
.synaps-dl-tabs { display: flex; gap: 8px; flex-wrap: wrap; }
.synaps-tab { display: inline-flex; align-items: center; gap: 8px; padding: 8px 14px; border-radius: 10px; border: 1px solid rgba(125, 211, 252, 0.24); background: rgba(9, 18, 34, 0.75); color: #cbd5e1; cursor: pointer; font-size: 0.92rem; }
.synaps-tab.is-active { border-color: rgba(250, 204, 21, 0.75); background: rgba(250, 204, 21, 0.14); color: #fef08a; }
.synaps-tab .count { font-size: 0.78rem; padding: 1px 7px; border-radius: 999px; background: rgba(148, 163, 184, 0.16); color: #e2e8f0; }
.synaps-dl-controls { display: grid; grid-template-columns: minmax(220px, 1fr) 245px auto; gap: 10px; align-items: center; }
.synaps-view-toggle { display: inline-flex; border: 1px solid rgba(125, 211, 252, 0.24); border-radius: 10px; overflow: hidden; }
.synaps-view-btn { padding: 8px 12px; border: 0; background: rgba(9, 18, 34, 0.75); color: #cbd5e1; cursor: pointer; }
.synaps-view-btn.is-active { background: rgba(125, 211, 252, 0.2); color: #fff; }
.synaps-dl-cats { display: flex; gap: 8px; flex-wrap: wrap; }
.synaps-chip { padding: 6px 12px; border-radius: 999px; border: 1px solid rgba(125, 211, 252, 0.22); background: rgba(5, 11, 22, 0.65); color: #cbd5e1; font-size: 0.84rem; cursor: pointer; }
.synaps-chip.is-active { border-color: rgba(125, 211, 252, 0.75); color: #f8fafc; background: rgba(14, 116, 144, 0.28); }
.synaps-dl-status { font-size: 0.86rem; color: #94a3b8; }
.synaps-dl-section { margin-top: 8px; }
.synaps-dl-section-head { display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 12px; padding-bottom: 6px; border-bottom: 1px solid rgba(125, 211, 252, 0.16); }
.synaps-dl-section-head h2 { margin: 0; font-size: 1.05rem; letter-spacing: 0.04em; text-transform: uppercase; }
.synaps-dl-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; }
.synaps-dl-list { display: flex; flex-direction: column; gap: 8px; }
.synaps-item-card { display: flex; flex-direction: column; justify-content: space-between; gap: 12px; padding: 16px; border-radius: 16px; background: rgba(5, 11, 22, 0.78); border: 1px solid rgba(125, 211, 252, 0.22); min-width: 0; }
.synaps-dl-list .synaps-item-card { flex-direction: row; align-items: center; padding: 12px 16px; }
.synaps-item-meta { display: flex; align-items: center; justify-content: space-between; gap: 8px; font-size: 0.74rem; letter-spacing: 0.08em; text-transform: uppercase; color: #94a3b8; min-width: 0; }
.synaps-item-sku { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 150px; color: #7dd3fc; }
.synaps-item-title { margin: 4px 0; font-size: 1.05rem; line-height: 1.3; }
.synaps-item-desc { margin: 0; font-size: 0.9rem; color: #cbd5e1; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
.synaps-dl-list .synaps-item-desc { -webkit-line-clamp: 1; max-width: 52ch; }
.synaps-item-foot { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-top: auto; }
.synaps-inline-form { margin: 0; }
.synaps-price-tag { font-weight: 600; font-size: 0.92rem; }
.synaps-price-tag.is-free { color: #facc15; }
.synaps-dl-pagination { display: flex; justify-content: center; gap: 8px; flex-wrap: wrap; margin-top: 10px; }
.notice { padding: 10px 14px; border-radius: 12px; border: 1px solid rgba(125, 211, 252, 0.3); }
.notice.error { border-color: rgba(248, 113, 113, 0.6); color: #fecaca; }
.notice.ok { border-color: rgba(74, 222, 128, 0.6); color: #bbf7d0; }
@media (max-width: 960px) {
  .synaps-dl-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  .synaps-dl-controls { grid-template-columns: 1fr; }
}
@media (max-width: 640px) {
  .synaps-dl-grid { grid-template-columns: 1fr; }
}
</style>

<script>
(() => {
  var SEED = <?= json_encode($initialItems, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
  var CSRF = <?= json_encode($csrf, JSON_UNESCAPED_UNICODE) ?>;
  var IS_LOGGED_IN = <?= $isLoggedIn ? 'true' : 'false' ?>;

  const normalizeCat = (raw) => {
    const k = String(raw || '').trim().toUpperCase().replace(/-/g, '_');
    const map = {
      'BINAURAL_BEATS': 'BINAURAL',
      'BINAURAL_SHOP': 'BINAURAL',
      'SAMPLES': 'SAMPLE_PACK',
      'SAMPLE_SHOP': 'SAMPLE_PACK',
      'LOOPS': 'SAMPLE_PACK',
      'FIRMWARE_PACK': 'FIRMWARE',
    };
    return map[k] || k;
  };

  const readStateFromUrl = () => {
    const qp = new URLSearchParams(location.search);
    return {
      license: qp.get('type') || 'all',
      category: normalizeCat(qp.get('cat') || qp.get('category') || ''),
      q: (qp.get('q') || '').trim(),
      sort: qp.get('sort') || 'newest',
      page: Math.max(1, parseInt(qp.get('page') || '1', 10) || 1),
    };
  };

  const state = {
    ...readStateFromUrl(),
    view: localStorage.getItem('synaps_dl_view') || 'grid',
    limit: 24,
  };

  let items = Array.isArray(SEED) ? SEED.slice() : [];
  let facets = {
    counts: null,
    categories: null,
    total: null,
    pages: null,
  };
  let activeController = null;
  let apiAvailable = true;

  const getEls = () => ({
    search: document.getElementById('dlSearch'),
    sort: document.getElementById('dlSort'),
    cats: document.getElementById('dlCategories'),
    status: document.getElementById('dlStatus'),
    sections: document.getElementById('dlSections'),
    pagination: document.getElementById('dlPagination'),
  });

  const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({
    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
  }[c]));

  const syncUrl = () => {
    try {
      const p = new URLSearchParams();
      if (state.license !== 'all') p.set('type', state.license);
      if (state.category) p.set('cat', state.category);
      if (state.q) p.set('q', state.q);
      if (state.sort !== 'newest') p.set('sort', state.sort);
      if (state.page > 1) p.set('page', String(state.page));
      const qs = p.toString();
      const target = qs ? `?${qs}` : location.pathname;
      if (location.pathname + location.search !== target) {
        history.replaceState(null, '', target);
      }
    } catch (_) {}
  };

  const isFreeItem = (i) => Boolean(i && (i.is_free || i.license_type === 'free' || i.access === 'free' || Number(i.price_cents ?? 0) <= 0));

  const fmtPrice = (i) => {
    if (isFreeItem(i)) return '<span class="synaps-price-tag is-free">KOSTENLOS</span>';
    const eur = Number(i.price_cents ?? 0) / 100;
    return `<span class="synaps-price-tag">${eur.toFixed(2).replace('.', ',')} EUR</span>`;
  };

  const renderCard = (i) => {
    const free = isFreeItem(i);
    const sku = i.sku || i.slug || i.id || '';
    const cat = String(i.category || 'RELEASE').toUpperCase();
    const fmt = i.format ? ` · ${esc(i.format)}` : '';
    const label = free ? 'Download freischalten' : 'Jetzt bestellen';
    const btnClass = free ? 'btn ghost' : 'btn';

    const actionHtml = IS_LOGGED_IN
      ? `<form method="post" class="synaps-inline-form">
           <input type="hidden" name="csrf_token" value="${esc(CSRF)}" />
           <input type="hidden" name="action" value="order_product" />
           <input type="hidden" name="sku" value="${esc(sku)}" />
           <button type="submit" class="${btnClass}">${label}</button>
         </form>`
      : `<a class="${btnClass}" href="/account/?next=${encodeURIComponent('/downloads/')}">${label}</a>`;

    return `
      <article class="synaps-item-card">
        <div>
          <div class="synaps-item-meta">
            <span>${esc(cat)}${fmt}</span>
            <span class="synaps-item-sku" title="${esc(sku)}">${esc(sku)}</span>
          </div>
          <h3 class="synaps-item-title">${esc(i.title)}</h3>
          <p class="synaps-item-desc">${esc(i.description)}</p>
        </div>
        <div class="synaps-item-foot">
          ${fmtPrice(i)}
          ${actionHtml}
        </div>
      </article>
    `;
  };

  const renderSection = (title, list, totalHint) => {
    if (!list.length) return '';
    const cls = state.view === 'list' ? 'synaps-dl-list' : 'synaps-dl-grid';
    return `
      <section class="synaps-dl-section">
        <div class="synaps-dl-section-head">
          <h2>${esc(title)}</h2>
          <span class="muted">${totalHint ?? list.length} Einträge</span>
        </div>
        <div class="${cls}">${list.map(renderCard).join('')}</div>
      </section>
    `;
  };

  const renderCategories = (els, list) => {
    if (!els.cats) return;
    const chips = [];
    if (Array.isArray(facets.categories) && facets.categories.length) {
      const totalAll = facets.counts && typeof facets.counts.all === 'number' ? facets.counts.all : list.length;
      chips.push(`<button type="button" class="synaps-chip ${state.category === '' ? 'is-active' : ''}" data-cat="">Alle Kategorien (${totalAll})</button>`);
      let matched = false;
      for (const cObj of facets.categories) {
        const slug = normalizeCat(cObj.slug || cObj.label || '');
        const label = String(cObj.label || slug).toUpperCase();
        const cnt = Number(cObj.count ?? 0);
        const active = state.category === slug;
        if (active) matched = true;
        chips.push(`<button type="button" class="synaps-chip ${active ? 'is-active' : ''}" data-cat="${esc(slug)}">${esc(label)} (${cnt})</button>`);
      }
      if (state.category && !matched) {
        chips.push(`<button type="button" class="synaps-chip is-active" data-cat="">Filter ${esc(state.category)} (0) &times;</button>`);
      }
    } else {
      const counts = {};
      for (const i of list) {
        const c = normalizeCat(i.category || 'RELEASE') || 'RELEASE';
        counts[c] = (counts[c] || 0) + 1;
      }
      chips.push(`<button type="button" class="synaps-chip ${state.category === '' ? 'is-active' : ''}" data-cat="">Alle Kategorien (${list.length})</button>`);
      for (const c of Object.keys(counts).sort()) {
        chips.push(`<button type="button" class="synaps-chip ${state.category === c ? 'is-active' : ''}" data-cat="${esc(c)}">${esc(c)} (${counts[c]})</button>`);
      }
    }
    els.cats.innerHTML = chips.join('');
  };

  const renderLocal = () => {
    const els = getEls();
    if (!els.sections) return;
    syncUrl();

    document.querySelectorAll('.synaps-tab').forEach((b) => {
      const active = b.dataset.license === state.license;
      b.classList.toggle('is-active', active);
      b.setAttribute('aria-selected', active ? 'true' : 'false');
    });
    document.querySelectorAll('.synaps-view-btn').forEach((b) => {
      b.classList.toggle('is-active', b.dataset.view === state.view);
    });

    const paidAll = items.filter((i) => !isFreeItem(i));
    const freeAll = items.filter((i) => isFreeItem(i));
    const cAll = document.querySelector('[data-count="all"]');
    const cPaid = document.querySelector('[data-count="paid"]');
    const cFree = document.querySelector('[data-count="free"]');

    if (facets.counts) {
      if (cAll) cAll.textContent = String(facets.counts.all ?? items.length);
      if (cPaid) cPaid.textContent = String(facets.counts.paid ?? paidAll.length);
      if (cFree) cFree.textContent = String(facets.counts.free ?? freeAll.length);
    } else {
      if (cAll) cAll.textContent = String(items.length);
      if (cPaid) cPaid.textContent = String(paidAll.length);
      if (cFree) cFree.textContent = String(freeAll.length);
    }

    renderCategories(els, items);

    const q = state.q.toLowerCase();
    const filtered = items.filter((i) => {
      if (state.license === 'paid' && isFreeItem(i)) return false;
      if (state.license === 'free' && !isFreeItem(i)) return false;
      if (state.category && normalizeCat(i.category || '') !== state.category) return false;
      if (q) {
        const hay = `${i.sku || ''} ${i.title || ''} ${i.category || ''} ${i.format || ''} ${i.description || ''}`.toLowerCase();
        if (!hay.includes(q)) return false;
      }
      return true;
    });

    if (state.sort === 'price_asc') filtered.sort((a, b) => Number(a.price_cents ?? 0) - Number(b.price_cents ?? 0));
    if (state.sort === 'price_desc') filtered.sort((a, b) => Number(b.price_cents ?? 0) - Number(a.price_cents ?? 0));
    if (state.sort === 'title_asc') filtered.sort((a, b) => String(a.title || '').localeCompare(String(b.title || '')));

    const total = typeof facets.total === 'number' ? facets.total : filtered.length;
    const pages = typeof facets.pages === 'number' ? Math.max(1, facets.pages) : Math.max(1, Math.ceil(filtered.length / state.limit));
    if (state.page > pages) state.page = pages;

    const pageItems = typeof facets.total === 'number'
      ? filtered
      : filtered.slice((state.page - 1) * state.limit, state.page * state.limit);

    if (state.license === 'all' && !q && !state.category && state.page === 1 && typeof facets.total !== 'number') {
      const paidSec = pageItems.filter((i) => !isFreeItem(i));
      const freeSec = pageItems.filter((i) => isFreeItem(i));
      els.sections.innerHTML =
        renderSection('Kaufprodukte', paidSec, paidAll.length) +
        renderSection('Free Downloads', freeSec, freeAll.length);
    } else {
      const title = state.license === 'paid' ? 'Kaufprodukte' : state.license === 'free' ? 'Free Downloads' : 'Ergebnisse';
      els.sections.innerHTML = pageItems.length
        ? renderSection(title, pageItems, total)
        : '<div class="card"><p class="muted">Keine passenden Releases gefunden. <button type="button" class="btn ghost" id="dlResetBtn">Filter zurücksetzen</button></p></div>';
      const resetBtn = document.getElementById('dlResetBtn');
      if (resetBtn) {
        resetBtn.addEventListener('click', () => {
          state.license = 'all'; state.category = ''; state.q = ''; state.page = 1;
          if (els.search) els.search.value = '';
          refresh(true);
        });
      }
    }

    const activeFilter = state.category ? ` · Kategorie: ${state.category}` : '';
    if (els.status) els.status.textContent = `${total} Treffer${activeFilter} · Seite ${state.page} / ${pages}`;

    if (els.pagination) {
      if (pages > 1) {
        let pHtml = '';
        for (let p = 1; p <= pages; p++) {
          pHtml += `<button type="button" class="btn ${p === state.page ? '' : 'ghost'}" data-page="${p}">${p}</button>`;
        }
        els.pagination.innerHTML = pHtml;
      } else {
        els.pagination.innerHTML = '';
      }
    }
  };

  const fetchReleases = async () => {
    if (!apiAvailable) return false;
    if (activeController) activeController.abort();
    activeController = new AbortController();

    const params = new URLSearchParams();
    params.set('type', state.license || 'all');
    if (state.category) params.set('cat', state.category);
    if (state.q) params.set('q', state.q);
    if (state.sort && state.sort !== 'newest') params.set('sort', state.sort);
    params.set('page', String(state.page));
    params.set('limit', String(state.limit));

    try {
      const res = await fetch(`/api/releases.php?${params.toString()}`, {
        signal: activeController.signal,
        headers: { 'Accept': 'application/json' },
        credentials: 'same-origin',
      });
      if (!res.ok) throw new Error(`HTTP ${res.status}`);
      const data = await res.json();
      const list = Array.isArray(data.releases) ? data.releases : (Array.isArray(data.items) ? data.items : null);
      if (!list) throw new Error('Invalid releases payload');

      items = list.map((row) => ({
        id: row.id || '',
        sku: row.sku || row.slug || row.id || '',
        slug: row.slug || row.sku || row.id || '',
        title: row.title || 'Release',
        description: row.description || '',
        category: normalizeCat(row.category || 'RELEASE') || 'RELEASE',
        format: row.format || '',
        price_cents: Number(row.price_cents ?? 0),
        is_free: Boolean(row.is_free || row.access === 'free' || Number(row.price_cents ?? 0) <= 0),
        license_type: row.license_type || (Number(row.price_cents ?? 0) <= 0 ? 'free' : 'paid'),
      }));

      facets = {
        counts: data.counts && typeof data.counts === 'object' ? data.counts : null,
        categories: Array.isArray(data.categories) ? data.categories : null,
        total: typeof data.total === 'number' ? data.total : items.length,
        pages: typeof data.pages === 'number' ? data.pages : 1,
      };
      return true;
    } catch (err) {
      if (err && err.name === 'AbortError') return true;
      return false;
    }
  };

  const refresh = async (useApi = true) => {
    const els = getEls();
    if (els.search && document.activeElement !== els.search) els.search.value = state.q;
    if (els.sort) els.sort.value = state.sort;

    try {
      renderLocal();
      if (useApi && apiAvailable) {
        const ok = await fetchReleases();
        if (ok) renderLocal();
      }
    } catch (err) {
      console.error('synaps downloads render error:', err);
      if (els.status) els.status.textContent = 'Render-Fehler: ' + (err && err.message ? err.message : String(err));
    }
  };

  const bindEvents = () => {
    const root = document.querySelector('.synaps-dl-wrap');
    if (!root || root.dataset.bound === '1') return;
    root.dataset.bound = '1';

    document.querySelectorAll('.synaps-tab').forEach((btn) => {
      btn.addEventListener('click', () => { state.license = btn.dataset.license || 'all'; state.page = 1; refresh(true); });
    });
    document.querySelectorAll('.synaps-view-btn').forEach((btn) => {
      btn.addEventListener('click', () => { state.view = btn.dataset.view || 'grid'; localStorage.setItem('synaps_dl_view', state.view); renderLocal(); });
    });
    const els = getEls();
    if (els.cats) {
      els.cats.addEventListener('click', (e) => {
        const chip = e.target.closest('.synaps-chip');
        if (!chip) return;
        state.category = normalizeCat(chip.dataset.cat || '');
        state.page = 1;
        refresh(true);
      });
    }
    if (els.pagination) {
      els.pagination.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-page]');
        if (!btn) return;
        state.page = Number(btn.dataset.page) || 1;
        refresh(true);
      });
    }
    if (els.sort) els.sort.addEventListener('change', () => { state.sort = els.sort.value; state.page = 1; refresh(true); });
    let t = null;
    if (els.search) {
      els.search.addEventListener('input', () => {
        clearTimeout(t);
        t = setTimeout(() => { state.q = els.search.value.trim(); state.page = 1; refresh(true); }, 180);
      });
    }
  };

  const boot = () => {
    Object.assign(state, readStateFromUrl());
    bindEvents();
    refresh(true);
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot, { once: true });
  } else {
    boot();
  }
  window.addEventListener('pageshow', boot);
  window.__synapsDownloadsBoot = boot;
  window.addEventListener('popstate', boot);
  document.addEventListener('synaps:route-change', boot);
  setTimeout(() => {
    const sec = document.getElementById('dlSections');
    if (sec && !sec.innerHTML.trim()) boot();
  }, 120);
})();
</script>
<?php
render_footer();
