<?php
declare(strict_types=1);
require_once __DIR__ . '/../assets/layout.php';
render_header('Software — synapsLABS');
?>
  <main class="section">
    <div class="wrap">
      <div class="hero">
        <div class="kicker">C++17 · DSP · PIPELINES</div>
        <h1>Software</h1>
        <p class="lead">Modulare Engines, Sample-Pipelines und Backend-Dienste aus synapsBRAIN.</p>
      </div>
      <section class="category-block">
        <div class="section-head">
          <h2>Kern-Architektur</h2>
          <span class="mono muted">Shared Objects · Worker · API</span>
        </div>
        <div class="grid-3">
          <article class="card">
            <div><div class="card-tag">C++17 · 135+ ENGINES</div><h3>synapsDSP</h3><p class="muted">Modulare Synthese- und Effekt-Bibliothek mit Shared-Object-Engines, Audit-Pipeline und DSP Studio.</p></div>
            <div class="card-foot"><a class="btn" href="/downloads/">Downloads</a></div>
          </article>
          <article class="card">
            <div><div class="card-tag">SAMPLE PIPELINE · RMS</div><h3>synapsSAMPLE</h3><p class="muted">Automatisierte Sample-Generierung, RMS-Post-Processing und kuratierte Deep-Techno-Releases.</p></div>
            <div class="card-foot"><a class="btn" href="/downloads/">Packs</a></div>
          </article>
          <article class="card">
            <div><div class="card-tag">NEURAL CORE · API</div><h3>synapsBRAIN</h3><p class="muted">Zentraler Kern für Telemetrie, Loop-Kuratierung, Bestellungen und Tickets.</p></div>
            <div class="card-foot"><a class="btn" href="/account/">Konto</a></div>
          </article>
        </div>
      </section>
    </div>
  </main>
<?php render_footer(); ?>
