<?php get_header(); ?>

<main class="container">
  <div class="breadcrumb">
    <a href="<?php echo home_url(); ?>">Home</a>
    <span>›</span>
    <a href="<?php echo get_post_type_archive_link('evento'); ?>">Bollettino</a>
    <span>›</span>
    <span><?php the_title(); ?></span>
  </div>

  <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>

  <article class="article" aria-label="Dettaglio evento">
    <div class="content">

      <?php
        $tipo  = get_post_meta( get_the_ID(), 'evento_tipo', true );
        $data  = get_post_meta( get_the_ID(), 'evento_data', true );
        $luogo = get_post_meta( get_the_ID(), 'evento_luogo', true );
      ?>

      <div class="badge">
        📣 <?php echo $tipo ? esc_html( $tipo ) : 'Evento'; ?>
        <?php if ( $data ) : ?> · 📅 <?php echo esc_html( $data ); ?><?php endif; ?>
      </div>

      <h1 style="margin-top:12px"><?php the_title(); ?></h1>

      <div class="meta-line" style="margin-top:10px">
        <?php if ( $data )  : ?><span class="pill">📅 <?php echo esc_html( $data );  ?></span><?php endif; ?>
        <?php if ( $luogo ) : ?><span class="pill">📍 <?php echo esc_html( $luogo ); ?></span><?php endif; ?>
      </div>

      <hr class="sep" />

      <p class="muted"><?php the_excerpt(); ?></p>

      <div class="article-body">
        <?php the_content(); ?>
      </div>

      <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:24px">
        <a class="btn" href="<?php echo get_post_type_archive_link('evento'); ?>">← Torna al bollettino</a>
        <a class="btn primary" href="<?php echo get_permalink( get_page_by_path('contatti') ); ?>">Prenota →</a>
      </div>

    </div>
  </article>

  <?php endwhile; endif; ?>
</main>

<?php get_footer(); ?>
