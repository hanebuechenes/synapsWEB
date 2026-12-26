<?php
declare(strict_types=1);
require_once __DIR__ . '/../assets/layout.php';
require_once __DIR__ . '/../../private/lib/orders_client.php';

$bearer = isset($_SESSION['brain_token']) && is_string($_SESSION['brain_token'])
    ? $_SESSION['brain_token']
    : null;
$catalog = function_exists('synaps_fetch_catalog') ? synaps_fetch_catalog($bearer) : [];

render_header('Samples — synapsLABS');
?>
  <main class="section">
    <div class="wrap">
      <div class="hero">
        <div class="kicker">SAMPLE PIPELINE · RMS · CATALOG</div>
        <h1>Samples</h1>
        <p class="lead">Kuratiert aus synapsBRAIN: RMS-kalibrierte Deep-Techno-Packs, Firmware-Bundles und Archive.</p>
      </div>
      <section class="category-block">
        <div class="section-head">
          <h2>Releases &amp; Packs</h2>
          <span class="mono muted"><?= count($catalog) ?> Einträge · synapsBRAIN</span>
        </div>
        <div class="grid-3">
          <article class="card">
            <div>
              <div class="card-tag">FIRMWARE · SL-ESP-001</div>
              <h3>synapsESP Starter &amp; Firmware Pack</h3>
              <p class="muted">Firmware, Schematics und Patch-Starter direkt aus dem synapsBRAIN-Katalog.</p>
            </div>
            <div class="card-foot"><a class="btn" href="/downloads/">Zu Downloads</a></div>
          </article>
          <article class="card">
            <div>
              <div class="card-tag">SAMPLE PACK · SL-SMP-002</div>
              <h3>Deep Techno RMS Sample Pack (p02)</h3>
              <p class="muted">Kalibrierte Kicks, Subs, Chords und Drones aus synapsSAMPLE.</p>
            </div>
            <div class="card-foot"><a class="btn" href="/downloads/">Zu Downloads</a></div>
          </article>
          <article class="card">
            <div>
              <div class="card-tag">AUDIO · 64 BARS</div>
              <h3>Live Loop Sets</h3>
              <p class="muted">Dub 124, Acid 131, Drone 118 und Klik 127 direkt im Player unten rechts testen.</p>
            </div>
            <div class="card-foot"><a class="btn" href="/audio/">Zu Audio</a></div>
          </article>
        </div>
      </section>
    </div>
  </main>
<?php render_footer(); ?>
