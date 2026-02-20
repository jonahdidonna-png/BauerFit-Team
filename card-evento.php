<?php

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
