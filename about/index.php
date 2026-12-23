<?php
declare(strict_types=1);
require_once __DIR__ . '/../assets/layout.php';

render_header('Über uns — synapsLABS');
?>
  <main class="section">
    <div class="wrap">
      <div class="kicker">WER WIR SIND · PHILOSOPHIE &amp; WERKSTATT</div>
      <h1 style="margin-top:8px;">Echte Open-Source-Hardware statt Blackbox.</h1>
      <p class="lead">
        Hinter <strong>synapsLABS</strong> steht handfeste Tüftelei an eigener Hardware, Firmware, DSP und Echtzeit-Visuals —
        mit editierbaren Quelldateien, praxistauglichen Schaltungen und eigenem Systembetrieb.
      </p>

      <div class="detail-grid">
        <div class="panel">
          <h3>Was uns antreibt</h3>
          <p style="color: var(--muted); margin-top: 0;">
            Open Source bedeutet hier nicht nur eine schöne Überschrift, sondern echte Nachvollziehbarkeit:
            KiCad-Schaltpläne und Layouts, 3D-/CAD-Teile, Firmware und Audio-/Shader-Projekte sollen sich verstehen,
            anpassen und weiterbauen lassen.
          </p>
          <p style="color: var(--muted); margin-bottom: 0;">
            Statt überladener Abhängigkeiten oder blasser Oberflächen setzen wir auf klare Signalwege, kompakte SMD-Platinen,
            10-Pin-Eurorack-Versorgung (mit lokaler +5V-Erzeugung bei Bedarf) und kräftige Kontraste.
          </p>
        </div>

        <div class="panel">
          <h3>Arbeitsweise &amp; Schwerpunkte</h3>
          <table class="spec-table">
            <tbody>
              <tr>
                <th>Modular-Hardware</th>
                <td>Eurorack-Module, VCOs, FX, Mixer, Noise, Utility &amp; DSP</td>
              </tr>
              <tr>
                <th>Audio &amp; Visuals</th>
                <td>Synthese-Engines, Sample-Workflows, GLSL-Shader &amp; interaktive Tools</td>
              </tr>
              <tr>
                <th>Werkzeuge</th>
                <td>KiCad, CAD/3D-Druck, Mikrocontroller/DSP, Linux &amp; eigene Server</td>
              </tr>
              <tr>
                <th>Quellen</th>
                <td><a href="https://github.com/hanebuechenes" target="_blank" rel="noopener">github.com/hanebuechenes</a></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <div class="actions">
        <a class="btn btn-primary" href="/modules/">Eurorack-Module ansehen</a>
        <a class="btn" href="/audio-visuals/">Audio &amp; Visuals</a>
        <a class="btn" href="/downloads/">Downloads &amp; Shop</a>
        <a class="btn" href="/legal/imprint">Impressum</a>
      </div>
    </div>
  </main>
<?php render_footer(); ?>
