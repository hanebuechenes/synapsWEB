window.SYNAPS_SHADER_SETS_CONFIG = {
  rotationSec: 60,
  mode: "session",
  fixedSet: "abyss_bubbles",
  order: ["abyss_bubbles", "legacy_topbar_set", "original_topbar_legacy", "trench_magenta"],
  sets: {
    abyss_bubbles: {
      label: "Abyss Bubbles",
      header: { renderer: "bubbles", seedOffset: 17.0, invertY: true, gradientMode: "top-dark", bubbleScale: 1.45, bubbleAlpha: 0.55, pillarFreqA: 14.0, pillarFreqB: 29.0, deepNavy: [0.025, 0.085, 0.22], electricBlue: [0.08, 0.32, 0.62], magTint: [0.38, 0.05, 0.24], audioMix: 1.0 },
      footer: { renderer: "bubbles", seedOffset: 58.3, invertY: false, gradientMode: "bottom-dark", bubbleScale: 1.0, bubbleAlpha: 0.52, pillarFreqA: 14.0, pillarFreqB: 29.0, deepNavy: [0.02, 0.07, 0.19], electricBlue: [0.07, 0.28, 0.56], magTint: [0.32, 0.04, 0.2], audioMix: 1.0 }
    },
    legacy_topbar_set: {
      label: "Legacy Plasma",
      header: { renderer: "legacy_plasma", seedOffset: 3.14, invertY: true, gradientMode: "top-dark", bubbleScale: 0.0, bubbleAlpha: 0.0, pillarFreqA: 7.0, pillarFreqB: 15.0, deepNavy: [0.04, 0.02, 0.12], electricBlue: [0.58, 0.1, 0.4], magTint: [0.82, 0.16, 0.48], audioMix: 1.0 },
      footer: { renderer: "legacy_plasma", seedOffset: 44.5, invertY: false, gradientMode: "bottom-dark", bubbleScale: 0.0, bubbleAlpha: 0.0, pillarFreqA: 7.0, pillarFreqB: 15.0, deepNavy: [0.03, 0.02, 0.09], electricBlue: [0.46, 0.09, 0.34], magTint: [0.68, 0.13, 0.4], audioMix: 1.0 }
    },
    original_topbar_legacy: {
      label: "Original Topbar Shader",
      header: { renderer: "original_frag", seedOffset: 0.0, invertY: true, alpha: 0.92, audioMix: 1.0 },
      footer: { renderer: "original_frag", seedOffset: 19.7, invertY: false, alpha: 0.9, audioMix: 1.0 }
    },
    trench_magenta: {
      label: "Trench Magenta",
      header: { renderer: "bubbles", seedOffset: 103.7, invertY: true, gradientMode: "top-dark", bubbleScale: 1.55, bubbleAlpha: 0.45, pillarFreqA: 11.0, pillarFreqB: 23.0, deepNavy: [0.04, 0.03, 0.12], electricBlue: [0.22, 0.12, 0.45], magTint: [0.55, 0.07, 0.32], audioMix: 1.15 },
      footer: { renderer: "bubbles", seedOffset: 149.1, invertY: false, gradientMode: "bottom-dark", bubbleScale: 1.1, bubbleAlpha: 0.48, pillarFreqA: 16.0, pillarFreqB: 31.0, deepNavy: [0.015, 0.04, 0.11], electricBlue: [0.12, 0.26, 0.48], magTint: [0.42, 0.05, 0.25], audioMix: 1.05 }
    }
  }
};
