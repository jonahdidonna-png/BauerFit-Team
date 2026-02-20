<?php get_header(); ?>

<main class="container">
  <div class="breadcrumb">
    <a href="<?php echo home_url(); ?>">Home</a>
    <span>›</span>
    <a href="<?php echo get_post_type_archive_link('corso'); ?>">Corsi</a>
    <span>›</span>
    <span><?php the_title(); ?></span>
  </div>

  <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>

  <article class="article" aria-label="Dettaglio corso">
    <div class="content">

      <?php
        $categoria  = get_post_meta( get_the_ID(), 'corso_categoria', true );
        $livello    = get_post_meta( get_the_ID(), 'corso_livello', true );
        $durata     = get_post_meta( get_the_ID(), 'corso_durata', true );
        $orari      = get_post_meta( get_the_ID(), 'corso_orari', true );
      ?>

      <div class="badge">
        <?php if ( $categoria ) : ?>🏷️ <?php echo esc_html( $categoria ); ?> · <?php endif; ?>
        <?php if ( $livello )   : ?>🎯 <?php echo esc_html( $livello );   ?> · <?php endif; ?>
        <?php if ( $durata )    : ?>⏱️ <?php echo esc_html( $durata );    ?><?php endif; ?>
      </div>

      <h1 style="margin-top:12px"><?php the_title(); ?></h1>
      <p class="muted"><?php the_excerpt(); ?></p>

      <?php if ( $orari ) : ?>
      <h2 class="section-title">Orari</h2>
      <p class="muted"><?php echo nl2br( esc_html( $orari ) ); ?></p>
      <?php endif; ?>

      <div class="article-body">
        <?php the_content(); ?>
      </div>

      <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:24px">
        <a class="btn" href="<?php echo get_post_type_archive_link('corso'); ?>">← Tutti i corsi</a>
        <a class="btn primary" href="<?php echo get_permalink( get_page_by_path('contatti') ); ?>">Prenota una prova →</a>
      </div>

    </div>
  </article>

  <?php endwhile; endif; ?>
</main>

<?php get_footer(); ?>
