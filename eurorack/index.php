<?php
declare(strict_types=1);
require_once __DIR__ . '/../assets/layout.php';
render_header('Eurorack — synapsLABS');
?>
  <main class="section">
    <div class="wrap">
      <div class="hero">
        <div class="kicker">10-PIN · MODULAR HARDWARE</div>
        <h1>Eurorack</h1>
        <p class="lead">Offene Patch- und Bus-Konzepte als Ergänzung zur DSP-Architektur.</p>
      </div>
      <section class="category-block">
        <div class="section-head">
          <h2>Hardware &amp; Bridges</h2>
          <span class="mono muted">10-Pin · +5V · CV/MIDI</span>
        </div>
        <div class="grid-3">
          <article class="card">
            <div><div class="card-tag">10-PIN HARDWARE</div><h3>Bus &amp; Power</h3><p class="muted">Offene Module mit SMD-Fokus und lokaler +5V-Versorgung als Ergänzung zur DSP-Welt.</p></div>
            <div class="card-foot"><a class="btn" href="/about/">Über uns</a></div>
          </article>
          <article class="card">
            <div><div class="card-tag">MODULATION</div><h3>CV / MIDI Bridges</h3><p class="muted">Schnittstellen zwischen Sequencer-Patterns, MIDI und analogen Signalwegen.</p></div>
            <div class="card-foot"><a class="btn" href="/account/tickets.php">Tickets</a></div>
          </article>
          <article class="card">
            <div><div class="card-tag">DOCS</div><h3>Revisions &amp; Docs</h3><p class="muted">Dokumentation, Revisionen und Support-Anfragen im Konto-Bereich.</p></div>
            <div class="card-foot"><a class="btn" href="/account/">Konto</a></div>
          </article>
        </div>
      </section>
    </div>
  </main>
<?php render_footer(); ?>
