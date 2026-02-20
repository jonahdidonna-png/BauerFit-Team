<?php get_header(); ?>

<main class="container">
  <div class="breadcrumb">
    <a href="<?php echo home_url(); ?>">Home</a>
    <span>›</span>
    <span>Bollettino</span>
  </div>

  <h2 class="section-title">Bollettino eventi speciali</h2>
  <p class="muted" style="margin-top:0">Date da segnare: challenge, open day, seminari.</p>

  <div class="grid" aria-label="Elenco eventi">
    <?php
    $eventi = new WP_Query( array(
      'post_type'      => 'evento',
      'posts_per_page' => -1,
      'orderby'        => 'meta_value',
      'meta_key'       => 'evento_data',
      'order'          => 'ASC',
    ) );

    if ( $eventi->have_posts() ) :
      while ( $eventi->have_posts() ) : $eventi->the_post();
        $tipo  = get_post_meta( get_the_ID(), 'evento_tipo', true );
        $data  = get_post_meta( get_the_ID(), 'evento_data', true );
        $luogo = get_post_meta( get_the_ID(), 'evento_luogo', true );
    ?>
    <a class="card" href="<?php the_permalink(); ?>" aria-label="Apri evento: <?php the_title(); ?>">
      <div class="pad">
        <div class="badge">
          📣 <?php echo $tipo ? esc_html( $tipo ) : 'Evento'; ?>
          <?php if ( $data ) : ?> · 📅 <?php echo esc_html( $data ); ?><?php endif; ?>
        </div>
        <h3 style="margin-top:12px"><?php the_title(); ?></h3>
        <p class="muted"><?php the_excerpt(); ?></p>
        <div class="meta-line">
          <?php if ( $data )  : ?><span class="pill">📅 <?php echo esc_html( $data );  ?></span><?php endif; ?>
          <?php if ( $luogo ) : ?><span class="pill">📍 <?php echo esc_html( $luogo ); ?></span><?php endif; ?>
        </div>
        <hr class="sep" />
        <span class="btn">Dettagli evento →</span>
      </div>
    </a>
    <?php
      endwhile;
      wp_reset_postdata();
    else :
    ?>
    <p class="muted">Nessun evento trovato.</p>
    <?php endif; ?>
  </div>
</main>

<?php get_footer(); ?>
