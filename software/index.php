<?php
declare(strict_types=1);

require_once __DIR__ . '/../assets/layout.php';
require_once __DIR__ . '/../../private/lib/support_client.php';

$slug = preg_replace('/[^a-z0-9_-]/', '', strtolower((string)($_GET['slug'] ?? '')));
$catalogAll = synaps_catalog(null);
$allData = ($catalogAll['ok'] ?? false) ? ($catalogAll['data'] ?? []) : [];
$softwareList = is_array($allData['software'] ?? null) ? $allData['software'] : [];

$item = null;
if ($slug !== '') {
    $res = synaps_catalog($slug);
    if (!empty($res['ok']) && is_array($res['data']['software'] ?? null)) {
        $item = $res['data']['software'];
    }
}
if (!$item && $softwareList) {
    $item = $softwareList[0];
}

render_header('synapsLABS — ' . ($item['name'] ?? 'Software'));
?>
<main class="wrap">
  <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:20px;">
    <a class="btn secondary" href="/">← Startseite</a>
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
      <?php foreach ($softwareList as $sw): ?>
        <?php $s = (string)($sw['slug'] ?? ''); ?>
        <a class="btn <?= $s === ($item['slug'] ?? '') ? '' : 'secondary' ?>" href="/software/<?= e($s) ?>"><?= e((string)($sw['name'] ?? $s)) ?></a>
      <?php endforeach; ?>
    </div>
  </div>

  <?php if ($item): ?>
    <section class="card" style="margin-bottom:20px;">
      <div class="muted" style="letter-spacing:.08em;font-size:.82rem;"><?= e((string)($item['tag'] ?? 'SOFTWARE')) ?></div>
      <h1 style="margin:6px 0 10px;"><?= e((string)($item['name'] ?? '')) ?></h1>
      <p style="font-size:1.08rem;max-width:70ch;"><?= e((string)($item['summary'] ?? '')) ?></p>
      <p class="muted" style="max-width:70ch;"><?= e((string)($item['vision'] ?? '')) ?></p>
      <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:16px;">
        <a class="btn" href="<?= e((string)($item['cta_href'] ?? '/account/')) ?>"><?= e((string)($item['cta_label'] ?? 'Mehr')) ?></a>
        <span class="badge"><?= e((string)($item['stack'] ?? 'synapsLABS')) ?></span>
      </div>
    </section>

    <section class="card">
      <h2>Kernfeatures</h2>
      <ul style="margin:10px 0 0;padding-left:18px;display:grid;gap:8px;">
        <?php foreach (($item['highlights'] ?? []) as $h): ?>
          <li><?= e((string)$h) ?></li>
        <?php endforeach; ?>
      </ul>
    </section>
  <?php else: ?>
    <section class="card"><h1>Software nicht gefunden</h1><p class="muted">In synapsBRAIN ist kein Eintrag für diesen Slug hinterlegt.</p></section>
  <?php endif; ?>
</main>
<?php render_footer(); ?>
