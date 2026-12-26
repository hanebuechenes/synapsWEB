<?php
declare(strict_types=1);
require_once __DIR__ . '/../assets/layout.php';
render_header('Audio — synapsLABS');
?>
  <main class="section">
    <div class="wrap">
      <div class="hero">
        <div class="kicker">BINAURAL · 64-BAR-LOOPS</div>
        <h1>Audio</h1>
        <p class="lead">Kategorien und Live-Synthese — der 64-Bar-Player unten rechts läuft weiter.</p>
      </div>
      <section class="category-block">
        <div class="section-head">
          <h2>Kategorien</h2>
          <span class="mono muted">Binaural · Loops · Roadmap</span>
        </div>
        <div class="grid-3">
          <article class="card">
            <div><div class="card-tag">NEURO · LONGFORM</div><h3>Binaurale Beats</h3><p class="muted">Phasenstabile Frequenz-Schichtungen und morphingfähige Ambient-Streams aus synapsNEURO.</p></div>
            <div class="card-foot"><a class="btn" href="/downloads/?category=binaural" data-no-pjax="1" data-turbo="false">Binaural-Shop</a></div>
          </article>
          <article class="card">
            <div><div class="card-tag">64 BARS · 4 SETS</div><h3>Loops</h3><p class="muted">Dub 124, Acid 131, Drone 118 und Klik 127 — direkt im Player unten rechts umschaltbar.</p></div>
            <div class="card-foot"><a class="btn" href="/downloads/?cat=SAMPLE_PACK" data-no-pjax="1" data-turbo="false">Sample-Shop</a></div>
          </article>
          <article class="card">
            <div><div class="card-tag">ROADMAP</div><h3>Weitere Kategorien folgen</h3><p class="muted">Field Recordings, Dub-Chords und Multi-Track-Stems werden schrittweise ergänzt.</p></div>
            <div class="card-foot"><a class="btn" href="/">Startseite</a></div>
          </article>
        </div>
      </section>
    </div>
  </main>
<?php render_footer(); ?>
