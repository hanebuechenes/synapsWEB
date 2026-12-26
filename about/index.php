<?php
declare(strict_types=1);
require_once __DIR__ . '/../assets/layout.php';
render_header('Über uns — synapsLABS');
?>
  <main class="section">
    <div class="wrap">
      <div class="hero">
        <div class="kicker">SYNAPSLABS · ARCHITEKTUR</div>
        <h1>Über uns</h1>
        <p class="lead">
          Wir entwickeln Klang- und Bildsysteme als lebende Architektur: von C++17-Engines und
          RMS-kalibrierten Deep-Techno-Packs über GLSL-Welten bis zum Patch-Konzept – direkt aus synapsBRAIN.
        </p>
      </div>
      <section class="category-block">
        <div class="section-head">
          <h2>Kein Baukasten aus Konserven</h2>
          <span class="mono muted">Self-Hosted · Deterministisch</span>
        </div>
        <div class="grid-3">
          <article class="card">
            <div>
              <div class="card-tag">DSP &amp; PIPELINES</div>
              <h3>Eigene Engines</h3>
              <p class="muted">C++17-Shared-Objects, Audit-Pipelines und reproduzierbare Renders ohne Drittanbieter-Bloat.</p>
            </div>
            <div class="card-foot"><a class="btn" href="/software/">Software</a></div>
          </article>
          <article class="card">
            <div>
              <div class="card-tag">KATALOG &amp; SHOP</div>
              <h3>synapsBRAIN Kern</h3>
              <p class="muted">Zentrales Backend für Releases, Bestellungen, Freischaltungen und Support-Tickets.</p>
            </div>
            <div class="card-foot"><a class="btn" href="/downloads/">Downloads</a></div>
          </article>
          <article class="card">
            <div>
              <div class="card-tag">SUPPORT</div>
              <h3>Direkter Draht</h3>
              <p class="muted">Rückfragen, Bugreports und Feature-Wünsche laufen direkt über dein Konto.</p>
            </div>
            <div class="card-foot"><a class="btn" href="/account/tickets.php">Tickets</a></div>
          </article>
        </div>
      </section>
    </div>
  </main>
<?php render_footer(); ?>
