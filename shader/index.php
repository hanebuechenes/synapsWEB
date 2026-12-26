<?php
declare(strict_types=1);
require_once __DIR__ . '/../assets/layout.php';
render_header('Shader — synapsLABS');
?>
  <main class="section">
    <div class="wrap">
      <div class="hero">
        <div class="kicker">GLSL · OPENGL · VISUALS</div>
        <h1>Shader</h1>
        <p class="lead">Echtzeit-Visuals, mathematische Fragment-Shader und Audio-Reactive-Pipes.</p>
      </div>
      <section class="category-block">
        <div class="section-head">
          <h2>Visual Engines</h2>
          <span class="mono muted">GLSL · Frame-Pipes</span>
        </div>
        <div class="grid-3">
          <article class="card">
            <div><div class="card-tag">GLSL · OPENGL</div><h3>tingle / mover</h3><p class="muted">Audio-reaktiver Echtzeit-Shader-Visualizer mit mathematischen und fraktalen Fragment-Shaders.</p></div>
            <div class="card-foot"><a class="btn" href="/audio/">Audio</a></div>
          </article>
          <article class="card">
            <div><div class="card-tag">AV GAME · GLSL</div><h3>synapsCELLS</h3><p class="muted">Interaktiver zellulärer Audiovisual-Synthesizer für Linux, Web und Android.</p></div>
            <div class="card-foot"><a class="btn" href="/software/">Software</a></div>
          </article>
          <article class="card">
            <div><div class="card-tag">AV DJ ENGINE</div><h3>synapsMIX</h3><p class="muted">Automatisierter Audio-Visual-Mixer mit Frame- und Shader-Pipe-Rendering für Sets und Streams.</p></div>
            <div class="card-foot"><a class="btn" href="/audio/">Sets</a></div>
          </article>
        </div>
      </section>
    </div>
  </main>
<?php render_footer(); ?>
