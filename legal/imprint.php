<?php
declare(strict_types=1);
require_once __DIR__ . '/../assets/layout.php';
$legal = require '/var/www/synapslabs.de/private/config/legal.php';

render_header('Impressum — synapsLABS');
?>
  <main class="section">
    <div class="wrap">
      <div class="section-head">
        <h2>Impressum</h2>
      </div>

      <div class="panel">
        <p class="mono" style="color: var(--text); margin-top: 0;">
          <?= e((string)$legal['full_name']) ?><br>
          <?= e((string)$legal['street']) ?><br>
          <?= e((string)$legal['postal_city']) ?>
        </p>

        <p class="mono" style="color: var(--muted);">
          E-Mail: <a href="mailto:<?= e((string)$legal['email']) ?>"><?= e((string)$legal['email']) ?></a>
          <?php if (!empty($legal['phone'])): ?>
            <br>Telefon: <?= e((string)$legal['phone']) ?>
          <?php endif; ?>
        </p>

        <?php if (!empty($legal['vat_or_reg_id'])): ?>
          <p class="mono" style="color: var(--muted); margin-bottom: 0;">
            <?= e((string)$legal['vat_or_reg_id']) ?>
          </p>
        <?php endif; ?>
      </div>
    </div>
  </main>
<?php render_footer(); ?>
