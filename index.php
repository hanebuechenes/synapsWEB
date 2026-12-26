<?php
declare(strict_types=1);
require_once __DIR__ . '/assets/layout.php';
render_header('synapsLABS');

$categories = [
  [
    'slug' => 'software',
    'title' => 'Software',
    'meta' => 'C++17 · DSP · Pipelines',
    'desc' => 'Modulare Shared-Object-Engines, automatisierte Sample-Pipelines und der synapsBRAIN-Kern für Telemetrie, Katalog und Betrieb.',
    'href' => '/software/',
    'cta' => 'Software öffnen',
  ],
  [
    'slug' => 'samples',
    'title' => 'Samples',
    'meta' => 'RMS · Packs · Releases',
    'desc' => 'Kuratiertes Deep-Techno-, Dub- und Acid-Material aus synapsSAMPLE – kalibriert für Hardware-Sampler, DAWs und Live-Sets.',
    'href' => '/samples/',
    'cta' => 'Samples ansehen',
  ],
  [
    'slug' => 'downloads',
    'title' => 'Downloads',
    'meta' => 'Shop · Lizenzen · Archive',
    'desc' => 'Direkter Zugriff auf freigeschaltete Bundles, Firmware-Pakete und Bestellungen über dein Konto.',
    'href' => '/downloads/',
    'cta' => 'Zu den Downloads',
  ],
  [
    'slug' => 'shader',
    'title' => 'Shader',
    'meta' => 'GLSL · OpenGL · AV-Pipes',
    'desc' => 'Audio-reaktive Echtzeit-Visuals, fraktale Fragment-Shader und Frame-Pipes für Streams, Bühnen und Desktop-Tools.',
    'href' => '/shader/',
    'cta' => 'Shader entdecken',
  ],
  [
    'slug' => 'audio',
    'title' => 'Audio',
    'meta' => '64 Bars · Sets · Binaural',
    'desc' => 'Live-Sequencer, umschaltbare Loop-Sets im Dock und langformige binaurale Renderings mit Parameter-Morphing.',
    'href' => '/audio/',
    'cta' => 'Audio öffnen',
  ],
  [
    'slug' => 'eurorack',
    'title' => 'Eurorack',
    'meta' => '10-Pin · Bus · Bridges',
    'desc' => 'Offene Patch-Konzepte, lokale Stromversorgung und CV/MIDI-Schnittstellen als Ergänzung zur DSP-Architektur.',
    'href' => '/eurorack/',
    'cta' => 'Eurorack ansehen',
  ],
  [
    'slug' => 'about',
    'title' => 'Über uns',
    'meta' => 'Architektur · Self-Hosted',
    'desc' => 'Hintergrund zur Arbeitsweise, deterministischen Renders, direktem Ticket-Support und der Infrastruktur hinter synapsLABS.',
    'href' => '/about/',
    'cta' => 'Mehr erfahren',
  ],
];
?>
  <main class="section">
    <div class="wrap">
      <section class="hero index-hero">
        <div class="index-hero-copy">
          <div class="kicker">SYNAPSLABS · INDEX</div>
          <h1>Synthese, die weiterdenkt.</h1>
          <p class="lead">
            Klare Einstiegspunkte in Engines, Samples, Shader, Audio-Sets und Hardware-Konzepte –
            verbunden über einen persistenten 64-Bar-Player.
          </p>
        </div>
        <div class="synaps-matrix-panel" aria-label="Interaktive Signal-Matrix">
          <canvas id="synapsIndexMatrix" class="synaps-matrix-canvas"></canvas>
          <div class="synaps-matrix-hud">
            <span class="mono">SIGNAL-MATRIX · AUDIO-SYNC</span>
            <span class="mono muted" id="synapsMatrixFocus">BRAIN &lt;-&gt; ALL NODES</span>
          </div>
        </div>
      </section>

      <section class="index-cat-list" aria-label="Kategorien">
        <?php foreach ($categories as $cat): ?>
          <article class="index-cat-row" data-node="<?= e($cat['slug']) ?>">
            <div class="index-cat-main">
              <div class="index-cat-head">
                <h2><a href="<?= e($cat['href']) ?>"><?= e($cat['title']) ?></a></h2>
                <span class="mono muted"><?= e($cat['meta']) ?></span>
              </div>
              <p class="muted"><?= e($cat['desc']) ?></p>
            </div>
            <div class="index-cat-action">
              <a class="btn" href="<?= e($cat['href']) ?>"><?= e($cat['cta']) ?></a>
            </div>
          </article>
        <?php endforeach; ?>
      </section>
    </div>
  </main>
<?php render_footer(); ?>
