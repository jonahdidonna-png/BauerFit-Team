<?php get_header(); ?>

<main class="container">
  <div class="breadcrumb">
    <a href="<?php echo home_url(); ?>">Home</a>
    <span>›</span>
    <span>Corsi</span>
  </div>

  <h2 class="section-title">Corsi</h2>
  <p class="muted" style="margin-top:0">Tutti i nostri corsi: scegli quello più adatto a te.</p>

  <div class="grid" aria-label="Elenco corsi">
    <?php
    $corsi = new WP_Query( array(
      'post_type'      => 'corso',
      'posts_per_page' => -1,
      'orderby'        => 'menu_order',
      'order'          => 'ASC',
    ) );

    if ( $corsi->have_posts() ) :
      while ( $corsi->have_posts() ) : $corsi->the_post();
        $categoria = get_post_meta( get_the_ID(), 'corso_categoria', true );
        $durata    = get_post_meta( get_the_ID(), 'corso_durata', true );
        $livello   = get_post_meta( get_the_ID(), 'corso_livello', true );
        $orari     = get_post_meta( get_the_ID(), 'corso_orari', true );
    ?>
    <a class="card" href="<?php the_permalink(); ?>" aria-label="Apri corso: <?php the_title(); ?>">
      <div class="pad">
        <div class="badge">
          <?php if ( $categoria ) : ?>🏷️ <?php echo esc_html( $categoria ); ?><?php endif; ?>
          <?php if ( $durata )    : ?> · ⏱️ <?php echo esc_html( $durata );  ?><?php endif; ?>
        </div>
        <h3 style="margin-top:12px"><?php the_title(); ?></h3>
        <p class="muted"><?php the_excerpt(); ?></p>
        <div class="meta-line">
          <?php if ( $orari )   : ?><span class="chip">🗓️ <?php echo esc_html( $orari );   ?></span><?php endif; ?>
          <?php if ( $livello ) : ?><span class="chip">🎯 <?php echo esc_html( $livello ); ?></span><?php endif; ?>
        </div>
        <hr class="sep" />
        <span class="btn primary">Dettagli corso →</span>
      </div>
    </a>
    <?php
      endwhile;
      wp_reset_postdata();
    else :
    ?>
    <p class="muted">Nessun corso trovato.</p>
    <?php endif; ?>
  </div>
</main>

<?php get_footer(); ?>
