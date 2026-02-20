<?php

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
