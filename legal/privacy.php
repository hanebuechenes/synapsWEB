<?php
declare(strict_types=1);
require_once __DIR__ . '/../assets/layout.php';
$legal = require '/var/www/synapslabs.de/private/config/legal.php';

render_header('Datenschutzerklärung — synapsLABS');
?>
  <main class="section">
    <div class="wrap">
      <div class="section-head">
        <h2>Datenschutzerklärung</h2>
      </div>

      <div class="panel">
        <h3>Verantwortlicher</h3>
        <p class="mono" style="color: var(--muted);">
          <?= e((string)$legal['full_name']) ?><br>
          <?= e((string)$legal['street']) ?>, <?= e((string)$legal['postal_city']) ?><br>
          E-Mail: <a href="mailto:<?= e((string)$legal['email']) ?>"><?= e((string)$legal['email']) ?></a>
        </p>

        <h3>Verarbeitete Daten &amp; Zweck</h3>
        <p style="color: var(--muted);">
          Beim Aufruf der Website fallen technisch notwendige Server-Logdaten an. Für Kundenkonten, Bestellungen und Downloads speichern wir
          E-Mail-Adresse, Name/Handle, Passwort-Hash, optionale Adressdaten sowie Bestell- und Download-Einträge zur Vertrags-/Download-Abwicklung
          und Missbrauchsvermeidung (Art. 6 Abs. 1 lit. b und f DSGVO). Für Session und CSRF-Schutz wird ein notwendiges Session-Cookie gesetzt.
        </p>

        <h3>Rechte betroffener Personen</h3>
        <p style="color: var(--muted); margin-bottom: 0;">
          Du hast das Recht auf Auskunft, Berichtigung, Löschung, Einschränkung der Verarbeitung, Datenübertragbarkeit sowie Beschwerde bei einer
          Datenschutz-Aufsichtsbehörde. Kontakt: <a href="mailto:<?= e((string)$legal['email']) ?>"><?= e((string)$legal['email']) ?></a>.
        </p>
      </div>
    </div>
  </main>
<?php render_footer(); ?>
