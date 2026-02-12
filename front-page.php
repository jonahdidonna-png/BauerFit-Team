<?php get_header(); ?>

<section class="hero" aria-label="Hero">
  <div class="container wrap">
    <div>
      <div class="kicker"><span class="dot" aria-hidden="true"></span> Allenati forte. Recupera meglio.</div>
      <h1>Il tuo spazio per <span class="accent">forza</span> e benessere.</h1>
      <p class="lead">
        Bauer Fitness (demo) è una palestra con corsi guidati, area pesi e appuntamenti speciali.
        Struttura ideale per esercitazione WordPress: archivio corsi + singolo corso, bollettino eventi + singolo evento.
      </p>
      <div class="actions">
        <a class="btn primary" href="<?php echo get_post_type_archive_link('corso'); ?>">Vedi corsi</a>
        <a class="btn" href="<?php echo get_post_type_archive_link('evento'); ?>">Bollettino eventi</a>
        <a class="btn" href="<?php echo get_permalink(get_page_by_path('contatti')); ?>">Prova gratuita (demo)</a>
      </div>
    </div>

    <aside class="panel">
      <div class="pad">
        <div class="badge">Orari (demo)</div>
        <p class="muted" style="margin:10px 0 0">
          Lun–Ven 07:00–22:00<br/>
          Sab 09:00–19:00 · Dom 09:00–13:00
        </p>
        <hr class="sep" />
        <div class="badge">In evidenza</div>
        <p class="muted" style="margin:10px 0 0">Open Day: prova corsi + consulenze con trainer.</p>
        <div style="margin-top:12px">
          <?php
          $eventi = new WP_Query(array(
            'post_type' => 'evento',
            'posts_per_page' => 1,
          ));
          if ($eventi->have_posts()) :
            while ($eventi->have_posts()) : $eventi->the_post();
          ?>
            <a class="btn primary" href="<?php the_permalink(); ?>">Apri evento →</a>
          <?php
            endwhile;
            wp_reset_postdata();
          endif;
          ?>
        </div>
      </div>
    </aside>
  </div>
</section>

<main class="container">
  <h2 class="section-title">Corsi</h2>
  <p class="muted" style="margin-top:0">Selezione corsi. Clicca per la pagina dettagli.</p>
  <div class="grid" aria-label="Corsi in evidenza">
    <?php
    $corsi = new WP_Query(array(
      'post_type' => 'corso',
      'posts_per_page' => 3,
    ));
    
    if ($corsi->have_posts()) :
      while ($corsi->have_posts()) : $corsi->the_post();
        get_template_part('template-parts/card', 'corso');
      endwhile;
      wp_reset_postdata();
    endif;
    ?>
  </div>
  <div style="margin-top:16px">
    <a class="btn" href="<?php echo get_post_type_archive_link('corso'); ?>">Tutti i corsi →</a>
  </div>

  <h2 class="section-title">Bollettino eventi speciali</h2>
  <p class="muted" style="margin-top:0">Date da segnare: challenge, open day, seminari.</p>
  <div class="grid" aria-label="Eventi speciali">
    <?php
    $eventi = new WP_Query(array(
      'post_type' => 'evento',
      'posts_per_page' => 3,
    ));
    
    if ($eventi->have_posts()) :
      while ($eventi->have_posts()) : $eventi->the_post();
        get_template_part('template-parts/card', 'evento');
      endwhile;
      wp_reset_postdata();
    endif;
    ?>
  </div>
  <div style="margin-top:16px">
    <a class="btn" href="<?php echo get_post_type_archive_link('evento'); ?>">Vai al bollettino →</a>
  </div>

  <h2 class="section-title">Servizi</h2>
  <div class="split">
    <div class="card"><div class="pad">
      <h3>Personal training</h3>
      <p class="muted">Percorso su misura: tecnica, progressione, obiettivi chiari.</p>
      <div class="meta-line"><span class="chip">🎯 Obiettivi</span><span class="chip">📈 Progressi</span></div>
    </div></div>
    <div class="card"><div class="pad">
      <h3>Valutazione iniziale</h3>
      <p class="muted">Test base + consigli per iniziare in sicurezza (demo).</p>
      <div class="meta-line"><span class="chip">🧾 Check</span><span class="chip">🫀 Sicurezza</span></div>
    </div></div>
  </div>
</main>

<?php get_footer(); ?>
