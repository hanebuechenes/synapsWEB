(() => {
  const BARS = 64;
  const STEPS_PER_BAR = 16;
  const STORAGE_KEY = 'synaps_edge_shader_preset';

  const SHADER_PRESETS = [
    { id: 0, name: 'Neuronennetz' },
    { id: 1, name: 'Caustic Drift' },
    { id: 2, name: 'Sub Radar' },
    { id: 3, name: 'Phase Lattice' },
    { id: 4, name: 'Obsidian Rift' },
    { id: 5, name: 'Synaps Pulse' },
    { id: 6, name: 'Hex Relay' },
    { id: 7, name: 'Monolith Scan' },
    { id: 8, name: 'Ion Flux' },
    { id: 9, name: 'Void Matrix' }
  ];

  const ACID_SEQ_A = [
    [0, 1, 0, 1], [0, 0, 1, 1], [12, 1, 0, 1], [3, 0, 0, 1],
    [7, 0, 1, 1], [10, 1, 0, 1], [0, 0, 0, 0], [12, 1, 1, 1],
    [15, 1, 0, 1], [12, 0, 1, 1], [7, 1, 0, 1], [3, 0, 0, 1],
    [5, 0, 1, 1], [7, 1, 0, 1], [12, 0, 0, 1], [14, 1, 1, 1]
  ];
  const ACID_SEQ_B = [
    [0, 1, 0, 1], [12, 0, 1, 1], [15, 1, 0, 1], [0, 0, 0, 1],
    [3, 1, 1, 1], [7, 0, 0, 1], [12, 1, 1, 1], [17, 1, 0, 1],
    [12, 0, 0, 1], [7, 1, 1, 1], [5, 0, 0, 1], [3, 1, 0, 1],
    [0, 0, 1, 1], [7, 1, 0, 1], [10, 0, 1, 1], [12, 1, 0, 1]
  ];

  const SETS = [
    {
      id: 'dub124', label: 'Dub 124', bpm: 124, delayTime: 0.36, delayFb: 0.44,
      drumEngine: 'dub_kit', bassEngine: 'sub_pulse', synthEngine: 'chord_stab', fxEngine: 'tape_sweep',
      duckDepth: 0.48,
      kickPatterns: [[0, 4, 8, 12]],
      clapSteps: [4, 12], rimSteps: [3, 10, 14],
      hatPatterns: [[2, 6, 10, 14]],
      bassPatterns: [[0, 3, 6, 11]],
      synthPatterns: [[0, 6, 12]],
      chords: [[293.66, 349.23, 440.00], [261.63, 311.13, 392.00], [220.00, 261.63, 329.63], [233.08, 293.66, 349.23]]
    },
    {
      id: 'acid131', label: 'Acid 131', bpm: 131, delayTime: 0.24, delayFb: 0.34,
      drumEngine: 'acid_drive', bassEngine: 'tb303_real', synthEngine: 'acid_stab_seq', fxEngine: 'bit_crush',
      duckDepth: 0.56,
      kickPatterns: [[0, 4, 8, 12], [0, 4, 8, 12, 14], [0, 4, 8, 11, 12], [0, 4, 8, 12, 15]],
      clapSteps: [4, 12], rimSteps: [7, 15],
      hatPatterns: [[2, 6, 10, 14], [0, 2, 4, 6, 8, 10, 12, 14], [2, 5, 6, 10, 13, 14], [2, 6, 10, 14, 15]],
      bassPatterns: [[0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15]],
      synthPatterns: [[2, 10], [6, 14], [2, 8, 14], [10, 15]],
      chords: [[155.56, 311.13, 466.16], [138.59, 277.18, 415.30], [164.81, 329.63, 493.88], [146.83, 293.66, 440.00]]
    },
    {
      id: 'drone118', label: 'Drone 118', bpm: 118, delayTime: 0.54, delayFb: 0.52,
      drumEngine: 'sparse_poly', bassEngine: 'fm_growl', synthEngine: 'detune_pad', fxEngine: 'ring_mod',
      duckDepth: 0.42,
      kickPatterns: [[0, 10], [0, 8, 12]],
      clapSteps: [12], rimSteps: [5, 13],
      hatPatterns: [[4, 8, 15], [2, 6, 10, 14]],
      bassPatterns: [[0, 8]],
      synthPatterns: [[0, 8]],
      chords: [[196.00, 293.66, 349.23], [174.61, 261.63, 329.63], [146.83, 220.00, 293.66], [130.81, 196.00, 261.63]]
    },
    {
      id: 'deep125', label: 'Deep 125', bpm: 125, delayTime: 0.42, delayFb: 0.46,
      drumEngine: 'deep_hypno', bassEngine: 'deep_sub_glide', synthEngine: 'deep_chord_evo', fxEngine: 'tape_sweep',
      duckDepth: 0.52,
      kickPatterns: [[0, 4, 8, 12], [0, 4, 8, 12, 15]],
      clapSteps: [4, 12], rimSteps: [6, 14],
      hatPatterns: [[2, 6, 10, 14], [2, 5, 6, 10, 13, 14]],
      bassPatterns: [[0, 5, 10, 14], [0, 3, 7, 10, 14]],
      synthPatterns: [[0, 7, 12], [3, 10, 14]],
      chords: [[220.00, 261.63, 329.63, 392.00], [196.00, 246.94, 293.66, 392.00], [174.61, 220.00, 261.63, 349.23], [164.81, 196.00, 246.94, 329.63]]
    },
    {
      id: 'min128', label: 'Min 128', bpm: 128, delayTime: 0.28, delayFb: 0.30,
      drumEngine: 'min_klik', bassEngine: 'min_click_sub', synthEngine: 'min_blip', fxEngine: 'bit_crush',
      duckDepth: 0.45,
      kickPatterns: [[0, 4, 8, 12], [0, 4, 8, 12], [0, 4, 8, 11, 12], [0, 4, 8, 12]],
      clapSteps: [4, 12], rimSteps: [3, 6, 11, 14],
      hatPatterns: [[2, 6, 10, 14], [1, 2, 6, 9, 10, 14], [2, 6, 10, 14, 15]],
      bassPatterns: [[0, 7, 14], [0, 6, 10, 14], [0, 7, 11, 14]],
      synthPatterns: [[3, 11], [6, 14], [1, 9, 15]],
      chords: [[246.94, 293.66, 369.99], [220.00, 261.63, 329.63], [196.00, 246.94, 293.66], [207.65, 261.63, 311.13]]
    }
  ];

  const TRACKS = [
    { id: 'drums',   name: 'Drums',   sub: 'Lead Bus' },
    { id: 'bass',    name: 'Bass',    sub: 'Ducked' },
    { id: 'melody',  name: 'Melody',  sub: 'Stereo' },
    { id: 'effects', name: 'Effects', sub: 'Send' }
  ];

  let shaderPreset = 0;
  try {
    const saved = Number(localStorage.getItem(STORAGE_KEY) || '0');
    if (Number.isFinite(saved)) shaderPreset = ((saved % 10) + 10) % 10;
  } catch (_) {}

  let energy = 0.14;
  let kickFlash = 0.0;
  window.__synapsAudioEnergy = 0.14;
  window.__synapsAudioKick = 0.0;
  window.__synapsAudioSet = 0;
  window.__synapsAudioPlaying = 0;
  window.__synapsAudioStep = 0;
  window.__synapsShaderPreset = shaderPreset;
  window.__synapsMorphPulse = 0.0;

  // --- 1. AUDIO DOCK (IMMER ZUERST, FEHLERISOLIERT) ---
  const dock = document.createElement('aside');
  dock.className = 'synaps-audio-dock';
  dock.setAttribute('aria-label', 'synapsLABS 64-Bar Multi-Set Synth Player');
  dock.innerHTML = `
    <div class="synaps-dock-head">
      <span class="synaps-dock-title" data-role="status">Dub 124 · 124 BPM · Bar 1/${BARS}</span>
      <div class="synaps-dock-controls">
        <button type="button" class="synaps-dock-btn" data-action="play">Play</button>
        <button type="button" class="synaps-dock-btn" data-action="collapse">_</button>
      </div>
    </div>
    <div class="synaps-set-row">
      ${SETS.map((s, i) => `<button type="button" class="synaps-set-btn ${i === 0 ? 'is-active' : ''}" data-set="${s.id}">${s.label}</button>`).join('')}
    </div>
    <div class="synaps-dock-body">
      <div class="synaps-shader-row">
        <button type="button" class="synaps-shader-btn" data-action="shader-cycle">
          <span>Shader: <strong data-role="shader-name">${SHADER_PRESETS[shaderPreset].name}</strong></span>
          <span class="synaps-shader-badge" data-role="shader-idx">${shaderPreset + 1}/10</span>
        </button>
      </div>
      <div class="synaps-loop-grid">
        ${TRACKS.map((t) => `
          <button type="button" class="synaps-loop-btn" data-track="${t.id}" title="Klick: Mute · Shift+Klick: Solo">
            <div class="synaps-voice-top">
              <span><strong>${t.name}</strong> <span data-state="${t.id}" style="opacity:.75;">ON</span></span>
              <span class="synaps-voice-led" data-led="${t.id}" aria-hidden="true"></span>
            </div>
            <div data-sub="${t.id}" style="opacity:.68;font-size:9.5px;">${t.sub}</div>
            <div class="synaps-voice-meter" aria-hidden="true"><i data-meter="${t.id}"></i></div>
          </button>
        `).join('')}
      </div>
      <div class="synaps-vol-row">
        <span>Vol</span>
        <input type="range" min="0" max="100" value="60" data-role="vol" aria-label="Lautstärke">
        <span data-role="vol-txt">60%</span>
      </div>
    </div>
  `;
  document.body.appendChild(dock);

  const playBtn = dock.querySelector('[data-action="play"]');
  const collapseBtn = dock.querySelector('[data-action="collapse"]');
  const shaderBtn = dock.querySelector('[data-action="shader-cycle"]');
  const shaderNameEl = dock.querySelector('[data-role="shader-name"]');
  const shaderIdxEl = dock.querySelector('[data-role="shader-idx"]');
  const bodyEl = dock.querySelector('.synaps-dock-body');
  const statusEl = dock.querySelector('[data-role="status"]');
  const volInput = dock.querySelector('[data-role="vol"]');
  const volTxt = dock.querySelector('[data-role="vol-txt"]');
  const setBtns = Array.from(dock.querySelectorAll('[data-set]'));
  const trackBtns = Array.from(dock.querySelectorAll('[data-track]'));

  const syncShaderUI = () => {
    const pr = SHADER_PRESETS[shaderPreset] || SHADER_PRESETS[0];
    window.__synapsShaderPreset = shaderPreset;
    try { localStorage.setItem(STORAGE_KEY, String(shaderPreset)); } catch (_) {}
    if (shaderNameEl) shaderNameEl.textContent = pr.name;
    if (shaderIdxEl) shaderIdxEl.textContent = `${shaderPreset + 1}/10`;
  };
  shaderBtn.addEventListener('click', () => {
    shaderPreset = (shaderPreset + 1) % SHADER_PRESETS.length;
    window.__synapsMorphPulse = 1.0;
  
  const mountNeuronContour = () => {
    const wrap = document.querySelector('.page-content-shell > main.section > .wrap');
    if (!wrap || wrap.querySelector('.synaps-neuron-contour')) return;
    const ns = 'http://www.w3.org/2000/svg';
    const svg = document.createElementNS(ns, 'svg');
    svg.setAttribute('class', 'synaps-neuron-contour');
    svg.setAttribute('viewBox', '0 0 1200 700');
    svg.setAttribute('preserveAspectRatio', 'none');
    svg.innerHTML = `
      <defs>
        <linearGradient id="synapsGoldCyan" x1="0%" y1="0%" x2="100%" y2="100%">
          <stop offset="0%" stop-color="#38bdf8" stop-opacity="0.75"/>
          <stop offset="50%" stop-color="#facc15" stop-opacity="0.90"/>
          <stop offset="100%" stop-color="#0ea5e9" stop-opacity="0.70"/>
        </linearGradient>
      </defs>
      <path class="soma-outline" d="M110,120 C240,35 420,65 600,48 C790,32 970,58 1095,145 C1165,235 1152,445 1085,565 C965,655 765,642 590,658 C400,672 210,642 105,548 C42,438 52,228 110,120 Z"/>
      <path class="dendrite-ray" d="M600,48 L635,6 M1095,145 L1168,118 M1085,565 L1152,612 M105,548 L36,596 M110,120 L42,84"/>
    `;
    wrap.prepend(svg);
  };

  mountNeuronContour();
  syncShaderUI();
  });

  const state = { playing: false, setIndex: 0, muted: { drums: false, bass: false, melody: false, effects: false }, solo: null, stepTotal: 0 };
  let ac = null, masterGain = null, limiter = null, dcFilter = null;
  let drumsBus = null, bassBus = null, melodyBus = null, effectsBus = null;
  let duckGain = null, delayL = null, delayR = null, noiseBuf = null, satCurve = null;
  let timerId = null, nextTime = 0, last303Freq = 0;

  const currentSet = () => SETS[state.setIndex] || SETS[0];
  const isTrackAudible = (id) => (state.solo ? state.solo === id : !state.muted[id]);
  const pickSteps = (arr, bar, span = 2) => arr[Math.floor(bar / span) % arr.length];

  const makeCurve = (amount) => {
    const n = 1024, curve = new Float32Array(n);
    for (let i = 0; i < n; i++) {
      const x = (i * 2) / n - 1;
      curve[i] = Math.tanh(x * amount) / Math.tanh(amount);
    }
    return curve;
  };

  const ensureAudio = () => {
    if (ac) return;
    const AudioCtx = window.AudioContext || window.webkitAudioContext;
    ac = new AudioCtx();
    satCurve = makeCurve(2.6);
    dcFilter = ac.createBiquadFilter(); dcFilter.type = 'highpass'; dcFilter.frequency.value = 22;
    limiter = ac.createDynamicsCompressor();
    limiter.threshold.value = -7; limiter.knee.value = 12; limiter.ratio.value = 6;
    limiter.attack.value = 0.004; limiter.release.value = 0.14;
    masterGain = ac.createGain(); masterGain.gain.value = (Number(volInput.value) / 100) * 0.72;
    drumsBus = ac.createGain(); drumsBus.gain.value = 1.05;
    duckGain = ac.createGain(); duckGain.gain.value = 1.0;
    bassBus = ac.createGain(); bassBus.gain.value = 0.46;
    melodyBus = ac.createGain(); melodyBus.gain.value = 0.30;
    effectsBus = ac.createGain(); effectsBus.gain.value = 0.24;

    const splitter = ac.createChannelSplitter(2), merger = ac.createChannelMerger(2);
    delayL = ac.createDelay(1.0); delayR = ac.createDelay(1.0);
    const fbL = ac.createGain(); fbL.gain.value = 0.36;
    const fbR = ac.createGain(); fbR.gain.value = 0.36;
    const lpD = ac.createBiquadFilter(); lpD.type = 'lowpass'; lpD.frequency.value = 2400;
    melodyBus.connect(splitter); effectsBus.connect(splitter);
    splitter.connect(delayL, 0); splitter.connect(delayR, 1);
    delayL.connect(lpD); delayR.connect(lpD);
    lpD.connect(fbL); fbL.connect(delayR); lpD.connect(fbR); fbR.connect(delayL);
    delayL.connect(merger, 0, 0); delayR.connect(merger, 0, 1);
    merger.connect(duckGain);

    drumsBus.connect(dcFilter); bassBus.connect(duckGain); duckGain.connect(dcFilter);
    dcFilter.connect(limiter); limiter.connect(masterGain); masterGain.connect(ac.destination);

    noiseBuf = ac.createBuffer(1, ac.sampleRate * 2, ac.sampleRate);
    const ch = noiseBuf.getChannelData(0);
    for (let i = 0; i < ch.length; i++) ch[i] = Math.random() * 2 - 1;
    applySetUI();
  };

  const triggerSidechain = (t, depth) => {
    if (!duckGain) return;
    duckGain.gain.cancelScheduledValues(t);
    duckGain.gain.setValueAtTime(1.0, t);
    duckGain.gain.linearRampToValueAtTime(1.0 - depth, t + 0.012);
    duckGain.gain.exponentialRampToValueAtTime(1.0, t + 0.24);
  };

  const applySetUI = () => {
    const s = currentSet();
    window.__synapsAudioSet = state.setIndex;
    setBtns.forEach((b, i) => b.classList.toggle('is-active', i === state.setIndex));
    if (ac && delayL && delayR) {
      delayL.delayTime.setTargetAtTime(s.delayTime, ac.currentTime, 0.04);
      delayR.delayTime.setTargetAtTime(s.delayTime * 1.25, ac.currentTime, 0.04);
    }
    const bar = (Math.floor(state.stepTotal / STEPS_PER_BAR) % BARS) + 1;
    statusEl.textContent = `${s.label} · ${s.bpm} BPM · Bar ${bar}/${BARS}`;
  };


  const voiceLevel = { drums: 0, bass: 0, melody: 0, effects: 0 };
  const pulseVoice = (id, amt = 1.0) => {
    voiceLevel[id] = Math.min(1, Math.max(voiceLevel[id] || 0, amt));
  };
  const tickVoiceLeds = () => {
    for (const t of TRACKS) {
      const id = t.id;
      const audible = isTrackAudible(id) && state.playing;
      const lvl = audible ? voiceLevel[id] : 0;
      voiceLevel[id] *= 0.86;
      const led = dock.querySelector(`[data-led="${id}"]`);
      const meter = dock.querySelector(`[data-meter="${id}"]`);
      if (led) {
        const bright = Math.min(1, lvl * 1.15);
        led.style.background = bright > 0.12
          ? `rgba(250, 204, 21, ${(0.35 + bright * 0.65).toFixed(2)})`
          : (isTrackAudible(id) ? 'rgba(56, 189, 248, 0.45)' : 'rgba(148, 163, 184, 0.25)');
        led.style.boxShadow = bright > 0.12 ? `0 0 ${(6 + bright * 10).toFixed(1)}px rgba(250, 204, 21, 0.85)` : 'none';
        led.style.transform = `scale(${(1 + bright * 0.35).toFixed(2)})`;
      }
      if (meter) {
        meter.style.width = `${Math.round(lvl * 100)}%`;
      }
    }
    requestAnimationFrame(tickVoiceLeds);
  };
  requestAnimationFrame(tickVoiceLeds);

  const renderTrackButtons = () => {
    trackBtns.forEach((btn) => {
      const id = btn.dataset.track;
      const isSolo = state.solo === id;
      const isMuted = !isSolo && state.muted[id];
      btn.classList.toggle('is-solo', isSolo);
      btn.classList.toggle('is-muted', isMuted);
      const st = btn.querySelector(`[data-state="${id}"]`);
      if (st) st.textContent = isSolo ? 'SOLO' : (isMuted ? 'MUTE' : 'ON');
    });
  };

  const playKick = (t, engine, duckDepth) => {
    const o = ac.createOscillator(), g = ac.createGain();
    if (engine === 'acid_drive') {
      const sh = ac.createWaveShaper(); sh.curve = satCurve;
      o.type = 'sine'; o.frequency.setValueAtTime(170, t); o.frequency.exponentialRampToValueAtTime(43, t + 0.075);
      g.gain.setValueAtTime(1.0, t); g.gain.exponentialRampToValueAtTime(0.001, t + 0.23);
      o.connect(sh); sh.connect(g); g.connect(drumsBus); o.start(t); o.stop(t + 0.26);
    } else if (engine === 'min_klik') {
      o.type = 'sine'; o.frequency.setValueAtTime(145, t); o.frequency.exponentialRampToValueAtTime(46, t + 0.055);
      g.gain.setValueAtTime(0.95, t); g.gain.exponentialRampToValueAtTime(0.001, t + 0.16);
      o.connect(g); g.connect(drumsBus); o.start(t); o.stop(t + 0.18);
    } else {
      o.type = 'sine'; o.frequency.setValueAtTime(engine === 'deep_hypno' ? 115 : 125, t);
      o.frequency.exponentialRampToValueAtTime(engine === 'deep_hypno' ? 38 : 42, t + 0.14);
      g.gain.setValueAtTime(0.95, t); g.gain.exponentialRampToValueAtTime(0.001, t + 0.36);
      o.connect(g); g.connect(drumsBus); o.start(t); o.stop(t + 0.4);
    }
    triggerSidechain(t, duckDepth);
  };

  const playSnareOrRim = (t, engine, isClap) => {
    const src = ac.createBufferSource(); src.buffer = noiseBuf;
    const f = ac.createBiquadFilter(), g = ac.createGain();
    f.type = engine === 'min_klik' ? 'bandpass' : (isClap ? 'bandpass' : 'highpass');
    f.frequency.value = engine === 'min_klik' ? (isClap ? 1900 : 3800) : (isClap ? 1350 : 2100);
    g.gain.setValueAtTime(isClap ? 0.32 : 0.20, t); g.gain.exponentialRampToValueAtTime(0.001, t + 0.11);
    src.connect(f); f.connect(g); g.connect(drumsBus); src.start(t); src.stop(t + 0.14);
  };

  const playHat = (t, engine) => {
    const src = ac.createBufferSource(); src.buffer = noiseBuf;
    const hp = ac.createBiquadFilter(), g = ac.createGain();
    hp.type = 'highpass'; hp.frequency.value = engine === 'min_klik' ? 9800 : 7600;
    g.gain.setValueAtTime(engine === 'acid_drive' ? 0.26 : 0.18, t); g.gain.exponentialRampToValueAtTime(0.001, t + 0.05);
    src.connect(hp); hp.connect(g); g.connect(drumsBus); src.start(t); src.stop(t + 0.07);
  };

  const playBass = (t, baseFreq, engine, bar, step, dt) => {
    if (engine === 'tb303_real') {
      const seq = (bar % 4 === 3) ? ACID_SEQ_B : ACID_SEQ_A;
      const [semi, accent, slide, gate] = seq[step % 16];
      if (!gate) return;
      const freq = baseFreq * Math.pow(2, semi / 12);
      const o1 = ac.createOscillator(), o2 = ac.createOscillator();
      o1.type = 'sawtooth'; o2.type = 'square';
      const startF = (slide && last303Freq > 0) ? last303Freq : freq;
      o1.frequency.setValueAtTime(startF, t); o2.frequency.setValueAtTime(startF, t);
      if (slide && last303Freq > 0) {
        o1.frequency.exponentialRampToValueAtTime(freq, t + dt * 0.72);
        o2.frequency.exponentialRampToValueAtTime(freq, t + dt * 0.72);
      }
      last303Freq = freq;
      const f = ac.createBiquadFilter(); f.type = 'lowpass'; f.Q.value = accent ? 18 : 11.5;
      f.frequency.setValueAtTime(accent ? 4600 : 1950, t); f.frequency.exponentialRampToValueAtTime(240, t + (accent ? 0.26 : 0.14));
      const sh = ac.createWaveShaper(); sh.curve = satCurve;
      const g = ac.createGain(), g2 = ac.createGain(); g2.gain.value = 0.35;
      const dur = slide ? dt * 1.15 : dt * 0.85;
      g.gain.setValueAtTime(accent ? 0.78 : 0.52, t); g.gain.exponentialRampToValueAtTime(0.001, t + dur);
      o1.connect(f); o2.connect(g2); g2.connect(f); f.connect(sh); sh.connect(g); g.connect(bassBus);
      o1.start(t); o2.start(t); o1.stop(t + dur + 0.03); o2.stop(t + dur + 0.03);
      return;
    }
    const o = ac.createOscillator(), lp = ac.createBiquadFilter(), g = ac.createGain();
    o.type = engine === 'min_click_sub' ? 'triangle' : (engine === 'fm_growl' ? 'sawtooth' : 'sine');
    o.frequency.setValueAtTime(baseFreq * 0.5, t);
    lp.type = 'lowpass'; lp.frequency.setValueAtTime(engine === 'min_click_sub' ? 280 : 190, t);
    g.gain.setValueAtTime(0.001, t); g.gain.linearRampToValueAtTime(0.68, t + 0.015); g.gain.exponentialRampToValueAtTime(0.001, t + 0.34);
    o.connect(lp); lp.connect(g); g.connect(bassBus); o.start(t); o.stop(t + 0.38);
  };

  const playSynth = (t, chord, engine, step) => {
    const o = ac.createOscillator(), f = ac.createBiquadFilter(), g = ac.createGain();
    o.type = engine === 'min_blip' ? 'sine' : 'triangle';
    o.frequency.setValueAtTime(chord[step % chord.length], t);
    f.type = 'bandpass'; f.frequency.value = engine === 'min_blip' ? 2400 : 1100; f.Q.value = 3.2;
    g.gain.setValueAtTime(0.42, t); g.gain.exponentialRampToValueAtTime(0.001, t + 0.14);
    o.connect(f); f.connect(g); g.connect(melodyBus); o.start(t); o.stop(t + 0.16);
  };

  const playFx = (t, _engine, bar) => {
    const src = ac.createBufferSource(); src.buffer = noiseBuf;
    const f = ac.createBiquadFilter(), g = ac.createGain();
    f.type = 'bandpass'; f.frequency.setValueAtTime(700 + ((bar * 190) % 2400), t); f.Q.value = 3.0;
    g.gain.setValueAtTime(0.30, t); g.gain.exponentialRampToValueAtTime(0.001, t + 0.55);
    src.connect(f); f.connect(g); g.connect(effectsBus); src.start(t); src.stop(t + 0.6);
  };

  const scheduleStep = (stepGlobal, t, dt) => {
    const s = currentSet();
    const stepInPhrase = stepGlobal % (BARS * STEPS_PER_BAR);
    const bar = Math.floor(stepInPhrase / STEPS_PER_BAR);
    const step = stepInPhrase % STEPS_PER_BAR;
    const chord = s.chords[Math.floor(bar / 16) % s.chords.length];
    window.__synapsAudioStep = stepGlobal;

    const kicks = pickSteps(s.kickPatterns, bar, 2);
    const hats = pickSteps(s.hatPatterns, bar, 2);
    const bassSteps = pickSteps(s.bassPatterns, bar, 1);
    const synthSteps = pickSteps(s.synthPatterns, bar, 1);

    if (isTrackAudible('drums')) {
      if (kicks.includes(step)) { playKick(t, s.drumEngine, s.duckDepth); pulseVoice('drums', 1.0); energy = Math.min(1, energy + 0.34); kickFlash = 1.0; }
      if (s.clapSteps.includes(step) && bar % 2 === 1) { playSnareOrRim(t, s.drumEngine, true); pulseVoice('drums', 0.72); }
      if (s.rimSteps.includes(step)) { playSnareOrRim(t, s.drumEngine, false); pulseVoice('drums', 0.55); }
      if (hats.includes(step)) { playHat(t, s.drumEngine); pulseVoice('drums', 0.48); }
    }
    if (isTrackAudible('bass') && bassSteps.includes(step)) { playBass(t, chord[0], s.bassEngine, bar, step, dt); pulseVoice('bass', 0.92); energy = Math.min(1, energy + 0.16); }
    if (isTrackAudible('melody') && synthSteps.includes(step)) { playSynth(t, chord, s.synthEngine, step + bar); pulseVoice('melody', 0.85); energy = Math.min(1, energy + 0.12); }
    if (isTrackAudible('effects') && bar % 4 === 3 && step === 0) { playFx(t, s.fxEngine, bar); pulseVoice('effects', 0.95); energy = Math.min(1, energy + 0.14); }
    if (step === 0) statusEl.textContent = `${s.label} · ${s.bpm} BPM · Bar ${bar + 1}/${BARS}`;
  };

  const scheduler = () => {
    const s = currentSet(), dt = 60 / s.bpm / 4;
    while (nextTime < ac.currentTime + 0.12) { scheduleStep(state.stepTotal, nextTime, dt); nextTime += dt; state.stepTotal += 1; }
  };

  const start = async () => {
    ensureAudio();
    if (ac.state === 'suspended') await ac.resume();
    state.playing = true; window.__synapsAudioPlaying = 1;
    playBtn.textContent = 'Stop'; playBtn.classList.add('is-active');
    nextTime = ac.currentTime + 0.04; scheduler();
    timerId = window.setInterval(scheduler, 25);
  };
  const stop = () => {
    state.playing = false; window.__synapsAudioPlaying = 0;
    playBtn.textContent = 'Play'; playBtn.classList.remove('is-active');
    if (timerId) { clearInterval(timerId); timerId = null; }
  };

  playBtn.addEventListener('click', () => (state.playing ? stop() : start()));
  setBtns.forEach((btn, idx) => btn.addEventListener('click', () => { state.setIndex = idx; last303Freq = 0; applySetUI(); }));
  trackBtns.forEach((btn) => {
    btn.addEventListener('click', (ev) => {
      const id = btn.dataset.track;
      if (ev.shiftKey) state.solo = state.solo === id ? null : id;
      else { state.solo = null; state.muted[id] = !state.muted[id]; }
      renderTrackButtons();
    });
  });
  volInput.addEventListener('input', () => {
    const v = Number(volInput.value); volTxt.textContent = `${v}%`;
    if (masterGain && ac) masterGain.gain.setTargetAtTime((v / 100) * 0.72, ac.currentTime, 0.02);
  });
  collapseBtn.addEventListener('click', () => {
    const hidden = bodyEl.style.display === 'none';
    bodyEl.style.display = hidden ? '' : 'none';
  });


  // --- EDM Neural Network Background (Early Canvas Style, Audio-Synced) ---
  try {
    const netCanvas = document.createElement('canvas');
    netCanvas.className = 'synaps-edm-neural-bg';
    document.body.insertBefore(netCanvas, document.body.firstChild.nextSibling || null);
    const nctx = netCanvas.getContext('2d');
    if (nctx) {
      const count = 58;
      const nodes = Array.from({ length: count }, (_, i) => ({
        x: ((i * 73) % 1000) / 1000,
        y: ((i * 197 + 131) % 1000) / 1000,
        vx: (Math.cos(i * 2.1) * 0.00028),
        vy: (Math.sin(i * 1.7) * 0.00028),
        phase: (i * 0.37) % 1
      }));
      let nw = 1, nh = 1, nRaf = 0;
      const resizeNet = () => {
        const dpr = Math.min(window.devicePixelRatio || 1, 2);
        nw = Math.max(1, window.innerWidth);
        nh = Math.max(1, window.innerHeight);
        netCanvas.width = Math.floor(nw * dpr);
        netCanvas.height = Math.floor(nh * dpr);
        nctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      };
      resizeNet();
      window.addEventListener('resize', resizeNet, { passive: true });
      const drawNet = () => {
        const en = Number(window.__synapsAudioEnergy || 0.14);
        const kick = Number(window.__synapsAudioKick || 0);
        const playing = Number(window.__synapsAudioPlaying || 0);
        const speed = 0.65 + playing * 1.15 + en * 1.4;
        nctx.clearRect(0, 0, nw, nh);
        for (const n of nodes) {
          n.x += n.vx * speed; n.y += n.vy * speed;
          if (n.x < 0 || n.x > 1) n.vx *= -1;
          if (n.y < 0 || n.y > 1) n.vy *= -1;
          n.phase = (n.phase + 0.004 * speed) % 1;
        }
        const maxDist = Math.min(195, Math.max(115, nw * 0.14));
        for (let i = 0; i < count; i++) {
          const a = nodes[i], ax = a.x * nw, ay = a.y * nh;
          for (let j = i + 1; j < count; j++) {
            const b = nodes[j], bx = b.x * nw, by = b.y * nh;
            const d = Math.hypot(ax - bx, ay - by);
            if (d < maxDist) {
              const k = 1 - d / maxDist;
              const spike = Math.pow(Math.max(0, Math.sin((a.phase + b.phase) * Math.PI * 2)), 6);
              const alpha = k * (0.10 + en * 0.16 + spike * 0.22 + kick * 0.10);
              nctx.strokeStyle = spike > 0.45
                ? `rgba(250, 204, 21, ${alpha.toFixed(3)})`
                : `rgba(125, 211, 252, ${alpha.toFixed(3)})`;
              nctx.lineWidth = spike > 0.45 ? 1.15 : 0.75;
              nctx.beginPath(); nctx.moveTo(ax, ay); nctx.lineTo(bx, by); nctx.stroke();
            }
          }
          const fire = Math.pow(Math.max(0, Math.sin(a.phase * Math.PI * 2)), 8);
          const r = 1.4 + fire * 2.4 + kick * 1.6;
          nctx.fillStyle = fire > 0.4
            ? `rgba(253, 224, 71, ${(0.45 + fire * 0.5).toFixed(3)})`
            : `rgba(186, 230, 253, 0.45)`;
          nctx.beginPath(); nctx.arc(ax, ay, r, 0, Math.PI * 2); nctx.fill();
        }
        nRaf = requestAnimationFrame(drawNet);
      };
      nRaf = requestAnimationFrame(drawNet);
      window.addEventListener('pagehide', () => cancelAnimationFrame(nRaf));
    }
  } catch (_) {}

  // --- 2. UNIFIED FULL-VIEWPORT MORPH STAGE (ISOLIERT) ---
  try {
    const canvas = document.createElement('canvas');
    canvas.className = 'synaps-unified-stage';
    document.body.prepend(canvas);
    const gl = canvas.getContext('webgl2', { alpha: false, antialias: false });
    if (gl) {
      const vsSrc = `#version 300 es
        in vec2 a_pos;
        void main() { gl_Position = vec4(a_pos, 0.0, 1.0); }
      `;
      const fsSrc = `#version 300 es
        precision highp float;
        uniform vec2 u_res;
        uniform float u_time, u_energy, u_kick, u_set, u_playing, u_morph;
        uniform int u_preset;
        out vec4 fragColor;

        float hash21(vec2 p) {
          p = fract(p * vec2(234.34, 435.345));
          p += dot(p, p + 34.23);
          return fract(p.x * p.y);
        }
        float vnoise(vec2 p) {
          vec2 i = floor(p), f = fract(p);
          vec2 u = f * f * (3.0 - 2.0 * f);
          return mix(
            mix(hash21(i), hash21(i + vec2(1.0, 0.0)), u.x),
            mix(hash21(i + vec2(0.0, 1.0)), hash21(i + vec2(1.0, 1.0)), u.x),
            u.y
          );
        }
        float fbm(vec2 p) {
          float v = 0.0, a = 0.5;
          mat2 rot = mat2(0.80, 0.60, -0.60, 0.80);
          for (int i = 0; i < 4; i++) {
            v += a * vnoise(p);
            p = rot * p * 2.04 + 13.1;
            a *= 0.5;
          }
          return v;
        }
        vec3 setPalette(float s) {
          vec3 c0 = vec3(0.08, 0.36, 0.72);
          vec3 c1 = vec3(0.86, 0.66, 0.16);
          vec3 c2 = vec3(0.12, 0.56, 0.88);
          vec3 c3 = vec3(0.14, 0.72, 0.74);
          vec3 c4 = vec3(0.76, 0.74, 0.38);
          if (s < 1.0) return mix(c0, c1, s);
          if (s < 2.0) return mix(c1, c2, s - 1.0);
          if (s < 3.0) return mix(c2, c3, s - 2.0);
          return mix(c3, c4, clamp(s - 3.0, 0.0, 1.0));
        }
        float morphField(int id, vec2 p, float t) {
          vec2 q = vec2(fbm(p + t * 0.14), fbm(p + vec2(5.2, 1.3) - t * 0.11));
          float base = fbm(p * 1.35 + q * (1.35 + u_morph * 0.9));
          if (id == 0) return pow(smoothstep(0.32, 0.86, base), 1.6);
          if (id == 1) return pow(1.0 - abs(base * 2.0 - 1.0), 3.0);
          if (id == 2) return 0.5 + 0.5 * sin(length(p) * 5.2 - t * 1.4 + q.x * 3.0);
          return pow(smoothstep(0.28, 0.88, fbm(p * (1.1 + float(id % 3) * 0.35) + q)), 1.5);
        }
        void main() {
          vec2 uv = gl_FragCoord.xy / max(u_res, vec2(1.0));
          float aspect = u_res.x / max(u_res.y, 1.0);
          float t = u_time * mix(0.18, 0.44, u_playing);
          vec2 p = (uv - 0.5) * vec2(aspect * 1.9, 1.9);

          float m = clamp(u_morph, 0.0, 1.0);
          float f = mix(morphField(u_preset, p, t), morphField((u_preset + 1) % 10, p, t), m);
          vec3 tint = setPalette(u_set);
          vec3 gold = vec3(1.0, 0.80, 0.24) * pow(clamp(f, 0.0, 1.0), 3.4) * (0.22 + u_kick * 0.55);
          vec3 deep = vec3(0.012, 0.024, 0.046);
          float vig = smoothstep(1.45, 0.25, length((uv - 0.5) * vec2(aspect * 0.72, 1.0)));
          vec3 col = (deep + tint * f * (0.42 + u_energy * 0.52 + u_kick * 0.32) + gold) * (0.58 + 0.42 * vig);
          fragColor = vec4(col, 1.0);
        }
      `;
      const compile = (type, s) => { const sh = gl.createShader(type); gl.shaderSource(sh, s); gl.compileShader(sh); return gl.getShaderParameter(sh, gl.COMPILE_STATUS) ? sh : null; };
      const vs = compile(gl.VERTEX_SHADER, vsSrc), fs = compile(gl.FRAGMENT_SHADER, fsSrc);
      if (vs && fs) {
        const prog = gl.createProgram(); gl.attachShader(prog, vs); gl.attachShader(prog, fs); gl.linkProgram(prog);
        if (gl.getProgramParameter(prog, gl.LINK_STATUS)) {
          const quad = gl.createBuffer(); gl.bindBuffer(gl.ARRAY_BUFFER, quad);
          gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1,-1, 1,-1, -1,1, -1,1, 1,-1, 1,1]), gl.STATIC_DRAW);
          const u = (n) => gl.getUniformLocation(prog, n);
          const locPos = gl.getAttribLocation(prog, 'a_pos');
          let sSet = 0, sEn = 0.14, sKick = 0, sMorph = 0, raf = 0;
          const frame = (nowMs) => {
            energy *= 0.94; kickFlash *= 0.88;
            window.__synapsAudioEnergy = energy; window.__synapsAudioKick = kickFlash;
            window.__synapsMorphPulse = Math.max(0, Number(window.__synapsMorphPulse || 0) * 0.94);
            const dpr = Math.min(window.devicePixelRatio || 1, 2.0);
            const w = Math.max(1, Math.floor(window.innerWidth * dpr)), h = Math.max(1, Math.floor(window.innerHeight * dpr));
            if (canvas.width !== w || canvas.height !== h) { canvas.width = w; canvas.height = h; }
            gl.viewport(0, 0, w, h);
            sSet += (Number(window.__synapsAudioSet || 0) - sSet) * 0.08;
            sEn += (energy - sEn) * 0.15; sKick += (kickFlash - sKick) * 0.25;
            sMorph += (Number(window.__synapsMorphPulse || 0) - sMorph) * 0.18;
            gl.useProgram(prog); gl.bindBuffer(gl.ARRAY_BUFFER, quad);
            gl.enableVertexAttribArray(locPos); gl.vertexAttribPointer(locPos, 2, gl.FLOAT, false, 0, 0);
            gl.uniform2f(u('u_res'), w, h); gl.uniform1f(u('u_time'), nowMs * 0.001);
            gl.uniform1f(u('u_energy'), sEn); gl.uniform1f(u('u_kick'), sKick);
            gl.uniform1f(u('u_set'), sSet); gl.uniform1f(u('u_playing'), Number(window.__synapsAudioPlaying || 0));
            gl.uniform1f(u('u_morph'), sMorph); gl.uniform1i(u('u_preset'), Number(window.__synapsShaderPreset || 0));
            gl.drawArrays(gl.TRIANGLES, 0, 6);
            raf = requestAnimationFrame(frame);
          };
          raf = requestAnimationFrame(frame);
          window.addEventListener('pagehide', () => cancelAnimationFrame(raf));
        }
      }
    }
  } catch (_) {}

  // --- 3. 3D GLSL BRAIN CORTEX (ISOLIERT) ---
  const initBrain3D = () => {
    try {
      const canvas = document.getElementById('synapsIndexMatrix');
      const hud = document.getElementById('synapsMatrixFocus');
      if (!canvas) return;
      const panel = canvas.parentElement;
      let ptrX = 0, ptrY = 0, activeId = -1;
      const slugToId = { software: 0, samples: 1, shader: 2, audio: 3, eurorack: 4, about: 5, downloads: 6 };
      document.querySelectorAll('.index-cat-row[data-node]').forEach((row) => {
        const slug = row.dataset.node;
        row.addEventListener('mouseenter', () => { activeId = slugToId[slug] ?? -1; row.classList.add('is-focus'); if (hud) hud.textContent = `CORTEX -> ${slug.toUpperCase()}`; });
        row.addEventListener('mouseleave', () => { activeId = -1; row.classList.remove('is-focus'); if (hud) hud.textContent = '3D CORTEX · LIVE SYNC'; });
      });
      if (panel) {
        panel.addEventListener('pointermove', (e) => {
          const r = panel.getBoundingClientRect();
          ptrX = ((e.clientX - r.left) / Math.max(1, r.width)) * 2 - 1;
          ptrY = -(((e.clientY - r.top) / Math.max(1, r.height)) * 2 - 1);
        }, { passive: true });
        panel.addEventListener('pointerleave', () => { ptrX = 0; ptrY = 0; }, { passive: true });
      }
      const gl = canvas.getContext('webgl2', { alpha: true, antialias: false });
      if (!gl) return;
      const vsSrc = `#version 300 es
        in vec2 a_pos;
        void main() { gl_Position = vec4(a_pos, 0.0, 1.0); }
      `;
      const fsSrc = `#version 300 es
        precision highp float;
        uniform vec2 u_res;
        uniform float u_time, u_energy, u_kick, u_set, u_morph;
        uniform vec2 u_ptr;
        uniform int u_focus;
        out vec4 fragColor;
        mat2 rot(float a) { float c = cos(a), s = sin(a); return mat2(c, -s, s, c); }
        float gyroid(vec3 p) { return dot(sin(p), cos(p.yzx)); }
        float mapBrain(vec3 p, float t, float kick) {
          vec3 q = p;
          q.xz *= rot(t * 0.28 + u_ptr.x * 0.85);
          q.xy *= rot(sin(t * 0.18) * 0.2 + u_ptr.y * 0.65);
          vec3 h = vec3(abs(q.x) - 0.32, q.y * 1.15, q.z * 0.88);
          float lobes = length(h) - (0.76 + kick * 0.05);
          float folds = dot(sin(q * (7.2 + u_morph * 2.0) + t * 0.4), cos(q.yzx * 7.2)) * 0.055;
          return lobes + folds;
        }
        vec3 calcNormal(vec3 p, float t, float kick) {
          vec2 e = vec2(0.004, 0.0);
          return normalize(vec3(
            mapBrain(p + e.xyy, t, kick) - mapBrain(p - e.xyy, t, kick),
            mapBrain(p + e.yxy, t, kick) - mapBrain(p - e.yxy, t, kick),
            mapBrain(p + e.yyx, t, kick) - mapBrain(p - e.yyx, t, kick)
          ));
        }
        void main() {
          vec2 uv = (gl_FragCoord.xy - 0.5 * u_res) / max(u_res.y, 1.0);
          float t = u_time * (0.45 + u_energy * 0.55);
          vec3 ro = vec3(u_ptr.x * 0.4, u_ptr.y * 0.3, 3.05);
          vec3 rd = normalize(vec3(uv * 1.18, -1.38));

          float dist = 0.0; bool hit = false; vec3 p = ro;
          for (int i = 0; i < 64; i++) {
            p = ro + rd * dist;
            float d = mapBrain(p, t, u_kick);
            if (d < 0.0022) { hit = true; break; }
            dist += d * 0.82;
            if (dist > 7.0) break;
          }

          vec3 col = vec3(0.012, 0.020, 0.036);
          if (hit) {
            vec3 n = calcNormal(p, t, u_kick);
            float fres = pow(1.0 - max(dot(n, -rd), 0.0), 2.6);
            float sliceY = smoothstep(0.92, 0.995, abs(sin(p.y * 22.0 - t * 2.5)));
            float sliceX = smoothstep(0.94, 0.997, abs(cos(p.x * 18.0 + p.z * 14.0)));
            float wire = max(sliceY, sliceX);
            vec3 cyan = vec3(0.24, 0.76, 0.98);
            vec3 gold = vec3(1.0, 0.82, 0.26);
            float focus = (u_focus >= 0) ? 0.35 : 0.0;
            col = vec3(0.02, 0.035, 0.065)
                + cyan * (fres * (0.75 + u_energy * 0.45) + wire * 0.35)
                + gold * (wire * (0.28 + u_kick * 0.75 + focus));
          }
          fragColor = vec4(col, 0.96);
        }
      `;
      const compile = (type, s) => { const sh = gl.createShader(type); gl.shaderSource(sh, s); gl.compileShader(sh); return gl.getShaderParameter(sh, gl.COMPILE_STATUS) ? sh : null; };
      const vs = compile(gl.VERTEX_SHADER, vsSrc), fs = compile(gl.FRAGMENT_SHADER, fsSrc);
      if (!vs || !fs) return;
      const prog = gl.createProgram(); gl.attachShader(prog, vs); gl.attachShader(prog, fs); gl.linkProgram(prog);
      if (!gl.getProgramParameter(prog, gl.LINK_STATUS)) return;
      const quad = gl.createBuffer(); gl.bindBuffer(gl.ARRAY_BUFFER, quad);
      gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1,-1, 1,-1, -1,1, -1,1, 1,-1, 1,1]), gl.STATIC_DRAW);
      const locPos = gl.getAttribLocation(prog, 'a_pos'), u = (n) => gl.getUniformLocation(prog, n);
      let sEn = 0.14, sKick = 0, sSet = 0, sMorph = 0, sPx = 0, sPy = 0, raf = 0;
      const frame = (nowMs) => {
        if (!document.getElementById('synapsIndexMatrix')) { cancelAnimationFrame(raf); return; }
        const dpr = Math.min(window.devicePixelRatio || 1, 2.0);
        const w = Math.max(1, Math.floor((panel ? panel.clientWidth : canvas.clientWidth) * dpr));
        const h = Math.max(1, Math.floor((panel ? panel.clientHeight : canvas.clientHeight) * dpr));
        if (canvas.width !== w || canvas.height !== h) { canvas.width = w; canvas.height = h; }
        gl.viewport(0, 0, w, h);
        sEn += (Number(window.__synapsAudioEnergy || 0.14) - sEn) * 0.16;
        sKick += (Number(window.__synapsAudioKick || 0) - sKick) * 0.25;
        sSet += (Number(window.__synapsAudioSet || 0) - sSet) * 0.08;
        sMorph += (Number(window.__synapsMorphPulse || 0) - sMorph) * 0.16;
        sPx += (ptrX - sPx) * 0.08; sPy += (ptrY - sPy) * 0.08;
        gl.useProgram(prog); gl.bindBuffer(gl.ARRAY_BUFFER, quad);
        gl.enableVertexAttribArray(locPos); gl.vertexAttribPointer(locPos, 2, gl.FLOAT, false, 0, 0);
        gl.uniform2f(u('u_res'), w, h); gl.uniform1f(u('u_time'), nowMs * 0.001);
        gl.uniform1f(u('u_energy'), sEn); gl.uniform1f(u('u_kick'), sKick);
        gl.uniform1f(u('u_set'), sSet); gl.uniform1f(u('u_morph'), sMorph);
        gl.uniform2f(u('u_ptr'), sPx, sPy); gl.uniform1i(u('u_focus'), activeId);
        gl.drawArrays(gl.TRIANGLES, 0, 6);
        raf = requestAnimationFrame(frame);
      };
      raf = requestAnimationFrame(frame);
    } catch (_) {}
  };

  // --- 4. SOFT-NAVIGATION (OHNE /account/ & LOGOUT) ---
  const isSoftLink = (a) => {
    if (!a || a.target === '_blank' || a.hasAttribute('download') || a.hasAttribute('data-no-pjax') || a.getAttribute('data-turbo') === 'false') return false;
    const raw = a.getAttribute('href') || '';
    if (!raw || raw.startsWith('#') || raw.startsWith('mailto:') || raw.startsWith('javascript:')) return false;
    const url = new URL(a.href, window.location.origin);
    if (url.origin !== window.location.origin) return false;
    if (url.pathname.startsWith('/account')) return false;
    return true;
  };
  let navBusy = false;
  const softNavigate = async (urlStr, push = true) => {
    if (navBusy) return; navBusy = true;
    const curShell = document.querySelector('.page-content-shell');
    window.__synapsMorphPulse = 1.0;
    if (curShell) curShell.classList.add('is-morphing');
    try {
      const res = await fetch(urlStr, { credentials: 'same-origin' });
      if (!res.ok) { window.location.href = urlStr; return; }
      const html = await res.text();
      const doc = new DOMParser().parseFromString(html, 'text/html');
      const nextShell = doc.querySelector('.page-content-shell');
      if (!nextShell || !curShell) { window.location.href = urlStr; return; }
      curShell.innerHTML = nextShell.innerHTML;
      if (doc.title) document.title = doc.title;
      if (push) history.pushState({ url: urlStr }, '', urlStr);
      window.scrollTo({ top: 0, behavior: 'instant' });
      const inlineScripts = curShell.querySelectorAll('script:not([src])');
      for (const s of inlineScripts) {
        const code = s.textContent || '';
        if (!code.trim()) continue;
        try { (0, eval)(code); } catch (err) { console.error('synaps softnav script error:', err); }
      }
      document.dispatchEvent(new Event('synaps:route-change'));
      initBrain3D();
      mountNeuronContour();
    } catch (_) { window.location.href = urlStr; }
    finally {
      if (curShell) curShell.classList.remove('is-morphing');
      navBusy = false;
    }
  };
  document.addEventListener('click', (ev) => {
    if (ev.defaultPrevented || ev.button !== 0 || ev.metaKey || ev.ctrlKey || ev.shiftKey || ev.altKey) return;
    const a = ev.target.closest('a');
    if (!isSoftLink(a)) return;
    ev.preventDefault(); softNavigate(a.href, true);
  });
  window.addEventListener('popstate', () => softNavigate(window.location.href, false));


  const mountNeuronContour = () => {
    const wrap = document.querySelector('.page-content-shell > main.section > .wrap');
    if (!wrap || wrap.querySelector('.synaps-neuron-contour')) return;
    const ns = 'http://www.w3.org/2000/svg';
    const svg = document.createElementNS(ns, 'svg');
    svg.setAttribute('class', 'synaps-neuron-contour');
    svg.setAttribute('viewBox', '0 0 1200 700');
    svg.setAttribute('preserveAspectRatio', 'none');
    svg.innerHTML = `
      <defs>
        <linearGradient id="synapsGoldCyan" x1="0%" y1="0%" x2="100%" y2="100%">
          <stop offset="0%" stop-color="#38bdf8" stop-opacity="0.75"/>
          <stop offset="50%" stop-color="#facc15" stop-opacity="0.90"/>
          <stop offset="100%" stop-color="#0ea5e9" stop-opacity="0.70"/>
        </linearGradient>
      </defs>
      <path class="soma-outline" d="M110,120 C240,35 420,65 600,48 C790,32 970,58 1095,145 C1165,235 1152,445 1085,565 C965,655 765,642 590,658 C400,672 210,642 105,548 C42,438 52,228 110,120 Z"/>
      <path class="dendrite-ray" d="M600,48 L635,6 M1095,145 L1168,118 M1085,565 L1152,612 M105,548 L36,596 M110,120 L42,84"/>
    `;
    wrap.prepend(svg);
  };

  mountNeuronContour();
  syncShaderUI();
  renderTrackButtons();
  applySetUI();
  initBrain3D();
      mountNeuronContour();
})();
