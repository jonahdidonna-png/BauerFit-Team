<?php
/**
 * Template Name: Chi siamo
 */
get_header(); ?>

<main class="container">
  <div class="breadcrumb"><a href="<?php echo home_url(); ?>">Home</a> <span>›</span> <span>Chi siamo</span></div>
  <h2 class="section-title">Chi siamo</h2>

  <div class="split">
    <div class="card"><div class="pad">
      <h3>Metodo</h3>
      <p class="muted">Tecnica, progressione e un ambiente dove allenarsi bene conta più del "tutto e subito".</p>
      <div class="meta-line"><span class="chip">✅ Tecnica</span><span class="chip">📈 Progressione</span><span class="chip">🫶 Community</span></div>
    </div></div>

    <div class="card"><div class="pad">
      <h3>Team</h3>
      <ul class="muted" style="margin:0; padding-left:18px; display:grid; gap:8px">
        <li><strong>Elena</strong> — Functional & forza</li>
        <li><strong>Marco</strong> — HIIT & conditioning</li>
        <li><strong>Sara</strong> — Yoga & mobilità</li>
        <li><strong>Luca</strong> — Boxe conditioning</li>
      </ul>
      <hr class="sep" />
      <a class="btn primary" href="<?php echo get_permalink( get_page_by_path('contatti') ); ?>">Prenota una prova →</a>
    </div></div>
  </div>
</main>

<?php get_footer(); ?>
