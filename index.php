<?php
declare(strict_types=1);

require_once __DIR__ . '/assets/layout.php';
require_once __DIR__ . '/../private/lib/support_client.php';

$catRes   = synaps_catalog(null);
$catData  = ($catRes['ok'] ?? false) ? ($catRes['data'] ?? []) : [];
$blocks   = is_array($catData['blocks'] ?? null) ? $catData['blocks'] : [];
$home     = is_array($blocks['home_v1']['payload'] ?? null) ? $blocks['home_v1']['payload'] : [];
$software = is_array($catData['software'] ?? null) ? $catData['software'] : [];
$products = is_array($catData['products'] ?? null) ? $catData['products'] : [];
$bundles  = (int)($catData['stats']['track_bundles'] ?? 0);

render_header('synapsLABS');
?>
<style>
  .synaps-grid-3 {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
  }
  .synaps-grid-3 > .card {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    min-width: 0;
  }
  .synaps-grid-3 > .card .btn {
    width: fit-content;
    margin-top: auto;
  }
  @media (max-width: 960px) {
    .synaps-grid-3 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  }
  @media (max-width: 640px) {
    .synaps-grid-3 { grid-template-columns: 1fr; }
  }
</style>
<main class="wrap">
  <section class="section-head" style="margin-top:24px;">
    <div>
      <div class="muted" style="font-size:12px;letter-spacing:.08em;">
        <?= e((string)($home['kicker'] ?? 'SOFTWARE · SAMPLES · AUDIO · SHADER · EURORACK')) ?>
      </div>
      <h1 style="margin:6px 0 8px;"><?= e((string)($home['headline'] ?? 'Synthese, die weiterdenkt.')) ?></h1>
      <p class="muted" style="max-width:66ch;margin:0;">
        <?= e((string)($home['lead'] ?? '')) ?>
      </p>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
      <a class="btn" href="/software/synapsdsp">Software</a>
      <a class="btn secondary" href="/downloads/">Samples</a>
      <a class="btn secondary" href="/modules/">Eurorack</a>
    </div>
  </section>

  <section style="margin-top:26px;">
    <div class="section-head">
      <h2>Software</h2>
      <span class="muted"><?= number_format($bundles, 0, ',', '.') ?> Bundles · synapsBRAIN</span>
    </div>
    <div class="synaps-grid-3">
      <?php foreach ($software as $sw): ?>
        <article class="card">
          <div>
            <div class="muted" style="font-size:11px;letter-spacing:.06em;"><?= e((string)($sw['tag'] ?? '')) ?></div>
            <h3 style="margin:6px 0;"><?= e((string)($sw['name'] ?? '')) ?></h3>
            <p class="muted" style="margin:0 0 14px;"><?= e((string)($sw['summary'] ?? '')) ?></p>
          </div>
          <a class="btn secondary" href="/software/<?= e((string)($sw['slug'] ?? '')) ?>">Details</a>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="synaps-grid-3" style="margin-top:26px;">
    <article class="card">
      <div>
        <div class="muted" style="font-size:11px;">SAMPLES</div>
        <h3 style="margin:6px 0;">Releases &amp; Packs</h3>
        <?php foreach ($products as $pr): ?>
          <div style="border-top:1px solid rgba(255,255,255,.08);padding:8px 0;">
            <div><strong><?= e((string)$pr['title']) ?></strong></div>
            <div class="muted" style="font-size:13px;"><?= number_format(((int)$pr['price_cents'])/100, 2, ',', '.') ?> <?= e((string)$pr['currency']) ?></div>
          </div>
        <?php endforeach; ?>
      </div>
      <a class="btn secondary" href="/downloads/">Alle Packs</a>
    </article>

    <article class="card">
      <div>
        <div class="muted" style="font-size:11px;">AUDIO &amp; SHADER</div>
        <h3 style="margin:6px 0;"><?= e((string)($home['manifesto_title'] ?? 'Vision')) ?></h3>
        <p class="muted" style="margin:0 0 14px;"><?= e((string)($home['manifesto_body'] ?? '')) ?></p>
      </div>
      <a class="btn secondary" href="/audio-visuals/">Shader &amp; Sets</a>
    </article>

    <article class="card">
      <div>
        <div class="muted" style="font-size:11px;">EURORACK</div>
        <h3 style="margin:6px 0;">10-Pin-Hardware</h3>
        <p class="muted" style="margin:0 0 14px;">Offene Module mit SMD-Fokus und lokaler +5 V bei Bedarf – als Ergänzung zur DSP-Welt.</p>
      </div>
      <a class="btn secondary" href="/modules/">Alle Module</a>
    </article>
  </section>
</main>
<?php render_footer(); ?>
