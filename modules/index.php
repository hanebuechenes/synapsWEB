<?php
declare(strict_types=1);
require_once __DIR__ . '/../assets/layout.php';
$modules = require __DIR__ . '/catalog.php';

render_header('Eurorack-Module — synapsLABS');
?>
  <main class="section">
    <div class="wrap">
      <div class="section-head">
        <h2>synaps Eurorack-Module</h2>
        <span class="mono" style="color: var(--muted);">10-Pin Power · Full KiCad Source</span>
      </div>
      <p class="section-sub">
        Modulare Synthesizer-Hardware mit vollständigen KiCad- und CAD-Quelldateien, SMD-Fokus und kompakten Layouts.
      </p>
      <div class="grid">
        <?php foreach ($modules as $m): ?>
          <article class="card">
            <div>
              <div class="card-tag"><?= e($m['category']) ?></div>
              <h3><?= e($m['name']) ?></h3>
              <p><?= e($m['summary']) ?></p>
            </div>
            <div class="card-foot">
              <span style="color: var(--muted); font-size: 0.78rem;"><?= e($m['status']) ?></span>
              <a href="/modules/<?= e($m['slug']) ?>/">Details &rarr;</a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </main>
<?php render_footer(); ?>
