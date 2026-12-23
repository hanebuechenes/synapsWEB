<?php
declare(strict_types=1);
require_once __DIR__ . '/../assets/layout.php';
$modules = require __DIR__ . '/catalog.php';

$slug = strtolower(trim((string)($_GET['slug'] ?? '')));
$mod = $modules[$slug] ?? null;
if ($mod === null) {
    http_response_code(404);
}

render_header($mod ? ($mod['name'] . ' — synapsLABS') : 'Modul nicht gefunden — synapsLABS');
?>
  <main class="section">
    <div class="wrap">
      <?php if ($mod === null): ?>
        <div class="panel">
          <h2>404 — Modul nicht gefunden</h2>
          <p class="lead">Dieses Modul ist im Katalog noch nicht eingetragen.</p>
          <a class="btn" href="/modules/">Zurück zur Modul-Übersicht</a>
        </div>
      <?php else: ?>
        <div class="kicker"><?= e($mod['category']) ?></div>
        <h1 style="margin-top:8px;"><?= e($mod['name']) ?></h1>
        <p class="lead"><?= e($mod['summary']) ?></p>

        <div class="detail-grid">
          <div class="panel">
            <h3>Beschreibung &amp; Patch-Rolle</h3>
            <p style="color: var(--text); margin-top: 0;"><?= e((string)($mod['overview'] ?? $mod['summary'])) ?></p>
            <ul style="margin:12px 0 0; padding-left:20px; color:var(--muted);">
              <?php foreach ($mod['details'] as $item): ?>
                <li style="margin-bottom:8px;"><?= e($item) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>

          <div class="panel">
            <h3>Technische Spezifikationen</h3>
            <p class="mono" style="color:var(--warn); margin-top:0; margin-bottom:12px;">
              <?= e($mod['status']) ?>
            </p>
            <table class="spec-table">
              <tbody>
                <tr>
                  <th>Stromversorgung</th>
                  <td><?= e($mod['power']) ?></td>
                </tr>
                <?php if (!empty($mod['format'])): ?>
                  <tr>
                    <th>Bauform / Layout</th>
                    <td><?= e((string)$mod['format']) ?></td>
                  </tr>
                <?php endif; ?>
                <?php foreach (($mod['specs'] ?? []) as $k => $v): ?>
                  <tr>
                    <th><?= e((string)$k) ?></th>
                    <td><?= e((string)$v) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>

        <div class="panel" style="margin-bottom:22px;">
          <h3>Quellen, Downloads &amp; Sound-Test</h3>
          <p style="color:var(--muted); margin-top:0;">
            Alle Hardware- und Software-Quellen sind auf echten Open-Source-Workflow ausgelegt. Ergänzende Pakete oder Firmware-Downloads findest du im Downloads-Bereich.
          </p>
          <div class="actions">
            <?php if (!empty($mod['github'])): ?>
              <a class="btn btn-primary" href="<?= e((string)$mod['github']) ?>" target="_blank" rel="noopener">GitHub Repo (<?= e($mod['name']) ?>)</a>
            <?php endif; ?>
            <a class="btn" href="https://github.com/hanebuechenes" target="_blank" rel="noopener">Alle Repos (hanebuechenes)</a>
            <a class="btn" href="/downloads/">Downloads &amp; Pakete</a>
            <a class="btn" href="/modules/">Alle Module</a>
            <button class="btn" type="button" data-synth-mode="drone">Sound: Drone</button>
            <button class="btn" type="button" data-synth-mode="air">Sound: Air/Wind</button>
            <button class="btn" type="button" data-synth-mode="stop">Stop</button>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </main>
<?php render_footer(); ?>
