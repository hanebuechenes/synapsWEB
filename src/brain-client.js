const FALLBACK_BOOTSTRAP = {
  version: 'offline-fallback',
  domain: 'www.synapslabs.de',
  home: {
    kicker: 'Independent Hardware · DSP · Visuals · Sound',
    lead: 'synapsLABS ist ein freies DIY- und Open-Source-Labor zwischen analoger Schaltungstechnik, embedded Firmware, tiefem Techno und Echtzeit-Shadern.',
    pillars: [],
    rotatingLeft: [],
    rotatingRight: [],
    drops: [],
    changelog: [],
  },
  modules: [],
};

async function callProxy(route, { method = 'GET', body = null, timeoutMs = 4500 } = {}) {
  const controller = new AbortController();
  const timer = setTimeout(() => controller.abort(), timeoutMs);
  const url = `/api/brain_proxy.php?route=${encodeURIComponent(route)}`;

  try {
    const res = await fetch(url, {
      method,
      credentials: 'include',
      headers: {
        Accept: 'application/json',
        ...(body !== null ? { 'Content-Type': 'application/json' } : {}),
      },
      body: body !== null ? JSON.stringify(body) : null,
      signal: controller.signal,
    });
    const payload = await res.json().catch(() => ({}));
    if (!res.ok) {
      throw new Error(payload.error || `Request failed (${res.status})`);
    }
    return payload;
  } finally {
    clearTimeout(timer);
  }
}

export async function loadBootstrap() {
  try {
    const data = await callProxy('bootstrap');
    return {
      ...FALLBACK_BOOTSTRAP,
      ...data,
      source: 'brain',
      home: { ...FALLBACK_BOOTSTRAP.home, ...(data.home || {}) },
      modules: Array.isArray(data.modules) ? data.modules : FALLBACK_BOOTSTRAP.modules,
    };
  } catch {
    return { ...FALLBACK_BOOTSTRAP, source: 'fallback' };
  }
}

export async function registerUser({ email, username, password, displayName, countryCode }) {
  return callProxy('auth/register', {
    method: 'POST',
    body: {
      email,
      username,
      password,
      display_name: displayName || username,
      country_code: countryCode || null,
    },
  });
}

export async function loginUser({ identifier, password }) {
  return callProxy('auth/login', {
    method: 'POST',
    body: { identifier, password },
  });
}

export async function fetchAccountOrders() {
  return callProxy('account/orders');
}
