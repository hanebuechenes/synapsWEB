<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';

function render_header(string $pageTitle): void
{
    $user = current_user();
    if (!$user && !empty($_SESSION['brain_user']) && is_array($_SESSION['brain_user'])) {
        $user = [
            'id'           => (string)($_SESSION['brain_user']['id'] ?? ''),
            'email'        => (string)($_SESSION['brain_user']['email'] ?? ''),
            'display_name' => (string)($_SESSION['brain_user']['username'] ?? $_SESSION['brain_user']['email'] ?? ''),
            'role'         => (string)($_SESSION['brain_user']['role'] ?? 'customer'),
        ];
    }
    $isAdmin = ($user && function_exists('is_admin_user')) ? is_admin_user($user) : false;
    ?>
<!DOCTYPE html>
<html lang="de">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?></title>
  <link rel="stylesheet" href="/assets/css/style.css">
  <style>
    .synaps-neural-bg {
      position: fixed;
      inset: 0;
      z-index: -2;
      pointer-events: none;
      opacity: .22;
      background:
        radial-gradient(circle at 18% 12%, rgba(168, 24, 92, .22), transparent 42%),
        radial-gradient(circle at 84% 28%, rgba(28, 56, 110, .28), transparent 48%),
        linear-gradient(180deg, #060911 0%, #070b14 55%, #05080f 100%);
    }
    .topbar { width: 100%; }
    .topbar-inner { max-width: 1180px; width: 100%; margin-inline: auto; }
    .footer-shell {
      position: relative;
      overflow: hidden;
      width: 100%;
      margin-top: 32px;
      border-top: 1px solid rgba(86, 148, 214, .18);
      background: #04070d;
    }
    .footer-shader {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      z-index: 0;
      opacity: .92;
    }
    .footer {
      position: relative;
      z-index: 1;
      max-width: 1180px;
      width: 100%;
      margin-inline: auto;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 16px;
      flex-wrap: wrap;
    }
    .nav { display: flex; align-items: center; gap: 14px; flex-wrap: wrap; }
    .synaps-audio-dock {
      position: fixed;
      right: 16px;
      bottom: 16px;
      z-index: 60;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 6px 10px;
      border-radius: 999px;
      background: rgba(9, 13, 22, .88);
      border: 1px solid rgba(255, 255, 255, .14);
      font-size: 12px;
    }
    .synaps-audio-dock button {
      background: transparent;
      color: inherit;
      border: 1px solid rgba(255, 255, 255, .16);
      border-radius: 999px;
      padding: 3px 9px;
      font: inherit;
      cursor: pointer;
    }
    .synaps-audio-dock button.is-active {
      border-color: #d9b84a;
      color: #d9b84a;
    }
  </style>
</head>
<body>
  <div class="synaps-neural-bg" aria-hidden="true">
    <svg viewBox="0 0 1440 900" width="100%" height="100%" preserveAspectRatio="xMidYMid slice">
      <g stroke="rgba(148,176,225,.28)" stroke-width="1" fill="none">
        <line x1="120" y1="180" x2="420" y2="120"/>
        <line x1="420" y1="120" x2="760" y2="260"/>
        <line x1="760" y1="260" x2="1180" y2="160"/>
        <line x1="420" y1="120" x2="560" y2="520"/>
        <line x1="760" y1="260" x2="960" y2="610"/>
        <line x1="1180" y1="160" x2="1310" y2="540"/>
        <line x1="220" y1="640" x2="560" y2="520"/>
        <line x1="560" y1="520" x2="960" y2="610"/>
      </g>
      <g fill="rgba(225,85,155,.55)">
        <circle cx="120" cy="180" r="2.5"/>
        <circle cx="420" cy="120" r="3"/>
        <circle cx="760" cy="260" r="2.5"/>
        <circle cx="1180" cy="160" r="3"/>
        <circle cx="560" cy="520" r="2.5"/>
        <circle cx="960" cy="610" r="2.5"/>
      </g>
    </svg>
  </div>
  <header class="topbar">
    <canvas id="synaps-shader" class="topbar-shader" aria-hidden="true"></canvas>
    <div class="wrap topbar-inner">
      <a class="brand" href="/">synaps<span class="labs">LABS</span></a>
      <nav class="nav">
        <a href="/software/synapsdsp">Software</a>
        <a href="/downloads/">Samples</a>
        <a href="/audio-visuals/">Audio &amp; Shader</a>
        <a href="/modules/">Eurorack</a>
        <a href="/about/">Über uns</a>
        <a href="https://github.com/hanebuechenes" target="_blank" rel="noopener">GitHub</a>
        <?php if ($isAdmin): ?>
          <a href="/admin/tickets.php">Tickets</a>
          <a href="/account/admin.php">Orders</a>
        <?php endif; ?>
        <a class="nav-pill" href="/account/"><?= $user ? e((string)$user['display_name']) : 'Konto / Login' ?></a>
      </nav>
    </div>
  </header>
    <?php
}

function render_footer(): void
{
    ?>
  <div class="footer-shell" style="min-height:112px;">
    <canvas id="synaps-footer-shader" class="footer-shader" aria-hidden="true"></canvas>
    <footer class="wrap footer">
      <div>synapsLABS · Software, Samples, Audio, Shader &amp; Eurorack</div>
      <div>
        <a href="/software/synapsdsp">Software</a> ·
        <a href="/downloads/">Samples</a> ·
        <a href="/audio-visuals/">Audio &amp; Shader</a> ·
        <a href="/modules/">Eurorack</a> ·
        <a href="/about/">Über uns</a> ·
        <a href="/account/">Konto</a> ·
        <a href="/legal/imprint">Impressum</a> ·
        <a href="/legal/privacy">Datenschutz</a> ·
        <a href="https://github.com/hanebuechenes" target="_blank" rel="noopener">GitHub</a>
      </div>
    </footer>
  </div>
  <div class="synaps-audio-dock" id="synaps-audio-overlay" aria-label="Audio-Vorschau">
    <span>Audio</span>
    <button type="button" data-mode="drone">Drone</button>
    <button type="button" data-mode="air">Air</button>
    <button type="button" data-mode="stop">Stop</button>
    <span style="opacity:.35;">|</span>
    <button type="button" id="synaps-shader-cycle" title="Shader-Set wechseln">Shader</button>
  </div>
  <script src="/assets/js/synaps-shader-sets.js"></script>
  <script src="/assets/js/synaps-shader-legacy-original.js"></script>
  <script src="/assets/js/synaps-fx.js" defer></script>
  <script>
  (() => {
    let ctx = null, nodes = [], analyser = null, freqData = null, meterRaf = null;
    window.__synapsAudioLevel = 0;
    window.__synapsAudioBand = { low: 0, mid: 0, high: 0 };
    const btns = [...document.querySelectorAll('#synaps-audio-overlay [data-mode]')];
    const setActive = (m) => btns.forEach(b => b.classList.toggle('is-active', b.dataset.mode === m && m !== 'stop'));
    const startMeter = () => {
      if (meterRaf) cancelAnimationFrame(meterRaf);
      const step = () => {
        if (analyser && freqData) {
          analyser.getByteFrequencyData(freqData);
          const n = freqData.length;
          let low = 0, mid = 0, high = 0;
          for (let i = 0; i < n; i++) {
            const v = freqData[i] / 255;
            if (i < n * 0.2) low += v;
            else if (i < n * 0.6) mid += v;
            else high += v;
          }
          low /= Math.max(1, Math.floor(n * 0.2));
          mid /= Math.max(1, Math.floor(n * 0.4));
          high /= Math.max(1, Math.floor(n * 0.4));
          window.__synapsAudioBand = { low, mid, high };
          window.__synapsAudioLevel = Math.min(1, low * 0.65 + mid * 0.35);
        } else {
          window.__synapsAudioLevel *= 0.9;
          window.__synapsAudioBand.low *= 0.9;
          window.__synapsAudioBand.mid *= 0.9;
          window.__synapsAudioBand.high *= 0.9;
        }
        meterRaf = requestAnimationFrame(step);
      };
      meterRaf = requestAnimationFrame(step);
    };
    const stopAudio = () => {
      nodes.forEach(n => { try { n.stop?.(); n.disconnect?.(); } catch (_) {} });
      nodes = []; analyser = null; freqData = null;
      setActive('stop');
    };
    const startMode = (mode) => {
      if (mode === 'stop') return stopAudio();
      stopAudio();
      ctx = ctx || new (window.AudioContext || window.webkitAudioContext)();
      if (ctx.state === 'suspended') ctx.resume();
      const master = ctx.createGain();
      master.gain.value = 0.06;
      analyser = ctx.createAnalyser();
      analyser.fftSize = 256;
      analyser.smoothingTimeConstant = 0.82;
      freqData = new Uint8Array(analyser.frequencyBinCount);
      master.connect(analyser);
      analyser.connect(ctx.destination);
      startMeter();
      if (mode === 'drone') {
        [55, 110.5].forEach((hz, i) => {
          const osc = ctx.createOscillator(), g = ctx.createGain();
          osc.type = i === 0 ? 'sawtooth' : 'triangle';
          osc.frequency.value = hz;
          g.gain.value = i === 0 ? 0.4 : 0.2;
          osc.connect(g).connect(master);
          osc.start();
          nodes.push(osc, g);
        });
      } else {
        const buf = ctx.createBuffer(1, ctx.sampleRate * 2, ctx.sampleRate);
        const ch = buf.getChannelData(0);
        for (let i = 0; i < ch.length; i++) ch[i] = (Math.random() * 2 - 1) * 0.35;
        const src = ctx.createBufferSource();
        src.buffer = buf; src.loop = true;
        const lp = ctx.createBiquadFilter();
        lp.type = 'bandpass'; lp.frequency.value = 420; lp.Q.value = 0.8;
        src.connect(lp).connect(master);
        src.start();
        nodes.push(src, lp);
      }
      nodes.push(master);
      setActive(mode);
    };
    btns.forEach(b => b.addEventListener('click', () => startMode(b.dataset.mode)));
  })();

  (() => {
    const cfg = window.SYNAPS_SHADER_SETS_CONFIG || {};
    const sets = cfg.sets || {};
    const keys = (Array.isArray(cfg.order) && cfg.order.length ? cfg.order.filter(k => sets[k]) : Object.keys(sets));
    if (!keys.length) return;

    const pickInitialKey = () => {
      if (cfg.mode === 'fixed' && sets[cfg.fixedSet]) return cfg.fixedSet;
      try {
        const saved = sessionStorage.getItem('synaps_shader_set');
        if (saved && sets[saved]) return saved;
      } catch (_) {}
      const k = keys[Math.floor(Math.random() * keys.length)];
      try { sessionStorage.setItem('synaps_shader_set', k); } catch (_) {}
      return k;
    };

    let activeKey = pickInitialKey();
    const baseSeed = Math.random() * 1000.0 + 17.0;

    const vsSrc = `
      attribute vec2 a_pos;
      void main() { gl_Position = vec4(a_pos, 0.0, 1.0); }
    `;
    const fsSrc = `
      precision mediump float;
      uniform vec2 u_res;
      uniform float u_time;
      uniform float u_seed;
      uniform float u_audio;
      uniform float u_low;
      uniform float u_high;
      uniform float u_invert_y;
      uniform float u_grad_mode;
      uniform float u_bub_scale;
      uniform float u_bub_alpha;
      uniform float u_freq_a;
      uniform float u_freq_b;
      uniform vec3 u_deep_navy;
      uniform vec3 u_elec_blue;
      uniform vec3 u_mag_tint;

      float h1(float n) { return fract(sin(n * 127.1 + u_seed * 31.7) * 43758.5453); }

      float bubble(vec2 uv, float i, float t, float aspect) {
        float rX = h1(i * 3.1 + 1.0);
        float rY = h1(i * 7.7 + 2.0);
        float rS = h1(i * 13.3 + 3.0);
        float rR = h1(i * 19.9 + 4.0);

        float radius = mix(0.38, 1.65, pow(rR, 1.6)) * u_bub_scale * (1.0 + u_low * 0.35);
        float speed  = mix(0.04, 0.14, rS) * (1.0 + u_audio * 0.7);
        float x = mix(-0.35, 1.35, rX) + sin(t * 0.3 + i * 2.1) * 0.06;
        float y = mix(-radius * 0.9, 1.0 + radius * 0.8, fract(rY + t * speed));

        float d = length(vec2((uv.x - x) * aspect, uv.y - y));
        float rim = smoothstep(radius + 0.05, radius - 0.01, d) * smoothstep(radius - 0.16, radius - 0.02, d);
        float glow = smoothstep(radius * 1.15, radius * 0.3, d) * 0.25;
        return rim * 1.1 + glow;
      }

      void main() {
        vec2 uv = gl_FragCoord.xy / max(u_res, vec2(1.0));
        if (u_invert_y > 0.5) uv.y = 1.0 - uv.y;
        float aspect = u_res.x / max(u_res.y, 1.0);
        float t = u_time;

        float col1 = 0.5 + 0.5 * sin(uv.x * u_freq_a + u_seed + sin(uv.y * 2.2 - t * 0.4) * 1.2);
        float col2 = 0.5 + 0.5 * cos(uv.x * u_freq_b - t * 0.35 + u_seed * 0.5);
        float pillars = pow(col1, 1.8) * 0.75 + pow(col2, 2.5) * 0.45;

        vec3 black = vec3(0.002, 0.003, 0.007);
        float bias = (u_grad_mode > 1.5)
          ? (0.55 + 0.45 * sin(uv.x * 5.0 + u_time * 0.45 + u_seed))
          : ((u_grad_mode > 0.5)
            ? smoothstep(0.98, 0.08, uv.y)
            : smoothstep(0.05, 0.95, uv.y));

        vec3 col = mix(black, u_deep_navy, bias * pillars);
        col += u_elec_blue * pillars * bias * (0.35 + u_audio * 0.6);
        col += u_mag_tint * pow(col1 * col2, 1.5) * bias * (0.22 + u_high * 0.4);

        float b = 0.0;
        for (int i = 0; i < 8; i++) {
          b += bubble(uv, float(i) + 1.0, t, aspect);
        }
        col += vec3(0.14, 0.46, 0.78) * clamp(b, 0.0, 1.6) * (u_bub_alpha + u_low * 0.55);

        float edgeMask = (u_grad_mode > 0.5)
          ? smoothstep(1.0, 0.76, uv.y)
          : smoothstep(0.0, 0.38, uv.y);
        col *= mix(0.08, 1.0, edgeMask);

        if (u_grad_mode > 1.5) {
          float wave = 0.5 + 0.5 * sin(uv.x * u_freq_a * 1.3 + t * 0.7 + cos(uv.y * 9.0 - t * 1.1 + u_seed) * 2.2);
          float ridge = pow(wave, 2.4);
          vec3 plasma = mix(u_deep_navy, u_elec_blue, ridge * (0.55 + u_audio * 0.45));
          plasma += u_mag_tint * pow(0.5 + 0.5 * cos(uv.x * u_freq_b - t * 0.5 + u_seed), 3.0) * (0.45 + u_high * 0.5);
          col = plasma * mix(0.35, 1.0, edgeMask);
        }
        gl_FragColor = vec4(col, 1.0);
      }
    `;


    const buildOrigProg = (gl) => {
      const fSrc = window.SYNAPS_ORIGINAL_HEADER_FRAG;
      if (!fSrc) return null;
      const comp = (type, sSrc) => {
        const s = gl.createShader(type);
        gl.shaderSource(s, sSrc);
        gl.compileShader(s);
        if (!gl.getShaderParameter(s, gl.COMPILE_STATUS)) return null;
        return s;
      };
      const v = comp(gl.VERTEX_SHADER, vsSrc);
      const f = comp(gl.FRAGMENT_SHADER, fSrc);
      if (!v || !f) return null;
      const pr = gl.createProgram();
      gl.attachShader(pr, v);
      gl.attachShader(pr, f);
      gl.linkProgram(pr);
      if (!gl.getProgramParameter(pr, gl.LINK_STATUS)) return null;
      return {
        prog: pr,
        pos: gl.getAttribLocation(pr, 'a_pos'),
        res: gl.getUniformLocation(pr, 'u_res'),
        time: gl.getUniformLocation(pr, 'u_time'),
        amp: gl.getUniformLocation(pr, 'u_amp'),
        alpha: gl.getUniformLocation(pr, 'u_alpha'),
      };
    };

    const createSlot = (canvasId, role) => {
      const canvas = document.getElementById(canvasId);
      if (!canvas) return null;
      const host = canvas.parentElement;
      const gl = canvas.getContext('webgl', { alpha: true, antialias: false, premultipliedAlpha: true });
      if (!gl) return null;

      const compile = (type, srcText) => {
        const s = gl.createShader(type);
        gl.shaderSource(s, srcText);
        gl.compileShader(s);
        if (!gl.getShaderParameter(s, gl.COMPILE_STATUS)) {
          console.warn(canvasId + ' shader error:', gl.getShaderInfoLog(s));
        }
        return s;
      };
      const prog = gl.createProgram();
      gl.attachShader(prog, compile(gl.VERTEX_SHADER, vsSrc));
      gl.attachShader(prog, compile(gl.FRAGMENT_SHADER, fsSrc));
      gl.linkProgram(prog);
      gl.useProgram(prog);

      const buf = gl.createBuffer();
      gl.bindBuffer(gl.ARRAY_BUFFER, buf);
      gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1,-1, 1,-1, -1,1, -1,1, 1,-1, 1,1]), gl.STATIC_DRAW);
      const locPos = gl.getAttribLocation(prog, 'a_pos');
      gl.enableVertexAttribArray(locPos);
      gl.vertexAttribPointer(locPos, 2, gl.FLOAT, false, 0, 0);

      const locs = {
        res: gl.getUniformLocation(prog, 'u_res'),
        time: gl.getUniformLocation(prog, 'u_time'),
        seed: gl.getUniformLocation(prog, 'u_seed'),
        audio: gl.getUniformLocation(prog, 'u_audio'),
        low: gl.getUniformLocation(prog, 'u_low'),
        high: gl.getUniformLocation(prog, 'u_high'),
        inv: gl.getUniformLocation(prog, 'u_invert_y'),
        grad: gl.getUniformLocation(prog, 'u_grad_mode'),
        bScale: gl.getUniformLocation(prog, 'u_bub_scale'),
        bAlpha: gl.getUniformLocation(prog, 'u_bub_alpha'),
        freqA: gl.getUniformLocation(prog, 'u_freq_a'),
        freqB: gl.getUniformLocation(prog, 'u_freq_b'),
        navy: gl.getUniformLocation(prog, 'u_deep_navy'),
        blue: gl.getUniformLocation(prog, 'u_elec_blue'),
        mag: gl.getUniformLocation(prog, 'u_mag_tint'),
      };
      return { canvas, host, gl, prog, locs, orig: buildOrigProg(gl), buf, locPos, role };
    };

    const slots = [
      createSlot('synaps-shader', 'header'),
      createSlot('synaps-footer-shader', 'footer'),
    ].filter(Boolean);

    const t0 = performance.now();
    const draw = (now) => {
      const setObj = sets[activeKey] || sets[keys[0]];
      const t = (now - t0) * 0.001;
      const lvl = window.__synapsAudioLevel || 0;
      const low = (window.__synapsAudioBand && window.__synapsAudioBand.low) || 0;
      const high = (window.__synapsAudioBand && window.__synapsAudioBand.high) || 0;

      slots.forEach((slot) => {
        const pCfg = setObj[slot.role] || setObj.footer || setObj.header;
        const dpr = Math.min(window.devicePixelRatio || 1, 2);
        const w = Math.max(1, slot.host.clientWidth);
        const h = Math.max(1, slot.host.clientHeight);
        if (slot.canvas.width !== Math.floor(w * dpr) || slot.canvas.height !== Math.floor(h * dpr)) {
          slot.canvas.width = Math.floor(w * dpr);
          slot.canvas.height = Math.floor(h * dpr);
        }
        const gl = slot.gl;
        gl.viewport(0, 0, slot.canvas.width, slot.canvas.height);
        if (pCfg.renderer === 'original_frag' && slot.orig) {
          gl.useProgram(slot.orig.prog);
          gl.bindBuffer(gl.ARRAY_BUFFER, slot.buf);
          if (slot.orig.pos >= 0) {
            gl.enableVertexAttribArray(slot.orig.pos);
            gl.vertexAttribPointer(slot.orig.pos, 2, gl.FLOAT, false, 0, 0);
          }
          if (slot.orig.res) gl.uniform2f(slot.orig.res, slot.canvas.width, slot.canvas.height);
          if (slot.orig.time) gl.uniform1f(slot.orig.time, t + (pCfg.seedOffset || 0));
          if (slot.orig.amp) gl.uniform1f(slot.orig.amp, lvl * (pCfg.audioMix || 1));
          if (slot.orig.alpha) gl.uniform1f(slot.orig.alpha, pCfg.alpha || 0.92);
          gl.drawArrays(gl.TRIANGLES, 0, 6);
          return;
        }
        gl.useProgram(slot.prog);
        gl.bindBuffer(gl.ARRAY_BUFFER, slot.buf);
        gl.enableVertexAttribArray(slot.locPos);
        gl.vertexAttribPointer(slot.locPos, 2, gl.FLOAT, false, 0, 0);
        gl.uniform2f(slot.locs.res, slot.canvas.width, slot.canvas.height);
        gl.uniform1f(slot.locs.time, t);
        gl.uniform1f(slot.locs.seed, baseSeed + (pCfg.seedOffset || 0));
        gl.uniform1f(slot.locs.audio, lvl * (pCfg.audioMix || 1));
        gl.uniform1f(slot.locs.low, low * (pCfg.audioMix || 1));
        gl.uniform1f(slot.locs.high, high * (pCfg.audioMix || 1));
        gl.uniform1f(slot.locs.inv, pCfg.invertY ? 1.0 : 0.0);
        const gradVal = pCfg.renderer === 'legacy_plasma' ? (pCfg.gradientMode === 'top-dark' ? 2.0 : 3.0) : (pCfg.gradientMode === 'top-dark' ? 1.0 : 0.0);
        gl.uniform1f(slot.locs.grad, gradVal);
        gl.uniform1f(slot.locs.bScale, pCfg.bubbleScale || 1.0);
        gl.uniform1f(slot.locs.bAlpha, pCfg.bubbleAlpha || 0.45);
        gl.uniform1f(slot.locs.freqA, pCfg.pillarFreqA || 14.0);
        gl.uniform1f(slot.locs.freqB, pCfg.pillarFreqB || 29.0);
        const dn = pCfg.deepNavy || [0.02, 0.07, 0.19];
        const eb = pCfg.electricBlue || [0.08, 0.32, 0.62];
        const mt = pCfg.magTint || [0.35, 0.05, 0.22];
        gl.uniform3f(slot.locs.navy, dn[0], dn[1], dn[2]);
        gl.uniform3f(slot.locs.blue, eb[0], eb[1], eb[2]);
        gl.uniform3f(slot.locs.mag, mt[0], mt[1], mt[2]);
        gl.drawArrays(gl.TRIANGLES, 0, 6);
      });
      requestAnimationFrame(draw);
    };
    requestAnimationFrame(draw);

    const rotSec = Number(cfg.rotationSec || 0);
    if (rotSec > 0 && keys.length > 1) {
      setInterval(() => {
        const idx = keys.indexOf(activeKey);
        activeKey = keys[(idx + 1) % keys.length];
        try { sessionStorage.setItem('synaps_shader_set', activeKey); } catch (_) {}
      }, rotSec * 1000);
    }

    window.synapsSetShader = (key) => {
      if (!sets[key]) return false;
      activeKey = key;
      try { sessionStorage.setItem('synaps_shader_set', key); } catch (_) {}
      return true;
    };
    const syncShaderBtn = () => {
      const btn = document.getElementById('synaps-shader-cycle');
      if (!btn) return;
      const cur = sets[activeKey];
      btn.title = 'Shader: ' + ((cur && cur.label) || activeKey);
      btn.classList.toggle('is-active', activeKey != 'abyss_bubbles');
    };
    const prevSetShader = window.synapsSetShader;
    window.synapsSetShader = (key) => {
      const ok = prevSetShader(key);
      if (ok) syncShaderBtn();
      return ok;
    };
    window.synapsCycleShader = () => {
      if (!keys.length) return;
      const next = keys[(keys.indexOf(activeKey) + 1) % keys.length];
      window.synapsSetShader(next);
    };
    const cycleBtn = document.getElementById
('synaps-shader-cycle');
    if (cycleBtn) cycleBtn.addEventListener('click', () => window.synapsCycleShader());
    syncShaderBtn();
  })();  </script>
</body>
</html>
    <?php
}
