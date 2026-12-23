<?php
declare(strict_types=1);
require_once __DIR__ . '/../assets/layout.php';

$projects = [
    [
        'tag'    => 'DSP · SYNTHESIS ENGINES',
        'name'   => 'Procedural & Modular Audio',
        'desc'   => 'Synthese-Engines, modulare Klangstrukturen, Sample-Workflows und prozedurale Soundscapes ohne Einheitsbrei.',
        'github' => 'https://github.com/hanebuechenes',
        'label'  => 'GitHub Code',
    ],
    [
        'tag'    => 'OPENGL / GLSL',
        'name'   => 'Audio-Reactive Visualizers',
        'desc'   => 'Echtzeit-Shader und visuelle Engines mit kräftigen, kontrastreichen Farbpaletten für Live-Einsatz und Demos.',
        'github' => 'https://github.com/hanebuechenes',
        'label'  => 'GitHub Shader',
    ],
    [
        'tag'    => 'INTERACTIVE · C++',
        'name'   => 'synapsCELLS & Patch Worlds',
        'desc'   => 'Interaktive audio-reaktive Systeme, zelluläre Dynamiken und spielerische Klang-/Patch-Konzepte.',
        'github' => 'https://github.com/hanebuechenes',
        'label'  => 'GitHub Repo',
    ],
];

render_header('Audio & Visuals — synapsLABS');
?>
  <main class="section">
    <div class="wrap">
      <div class="section-head">
        <h2>Audio, DSP &amp; Visuals</h2>
        <div class="actions">
          <button class="btn" type="button" data-synth-mode="drone">Synth Drone</button>
          <button class="btn" type="button" data-synth-mode="air">Air / Sturm</button>
          <button class="btn" type="button" data-synth-mode="stop">Stop</button>
        </div>
      </div>
      <p class="section-sub">
        Klanggenerierung, Echtzeit-Shader und interaktive Audio-Konzepte — direkt im Browser testbar oder als Pakete &amp; Quellcode verfügbar.
      </p>
      <div class="grid">
        <?php foreach ($projects as $p): ?>
          <article class="card">
            <div>
              <div class="card-tag"><?= e($p['tag']) ?></div>
              <h3><?= e($p['name']) ?></h3>
              <p><?= e($p['desc']) ?></p>
            </div>
            <div class="card-foot">
              <a href="<?= e($p['github']) ?>" target="_blank" rel="noopener"><?= e($p['label']) ?> &nearr;</a>
              <a href="/downloads/">Pakete &rarr;</a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </main>
<?php render_footer(); ?>
