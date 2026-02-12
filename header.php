<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header>
  <div class="container nav">
    <a class="brand" href="<?php echo home_url(); ?>" aria-label="Home Bauer Fitness">
      <span class="logo" aria-hidden="true">BF</span>
      <span class="title">
        <strong><?php bloginfo('name'); ?></strong>
        <span><?php bloginfo('description'); ?></span>
      </span>
    </a>
    <nav class="navlinks" aria-label="Menu">
      <a class="<?php echo is_front_page() ? 'active' : ''; ?>" href="<?php echo home_url(); ?>">Home</a>
      <a class="<?php echo (is_post_type_archive('corso') || is_singular('corso')) ? 'active' : ''; ?>" href="<?php echo get_post_type_archive_link('corso'); ?>">Corsi</a>
      <a class="<?php echo (is_post_type_archive('evento') || is_singular('evento')) ? 'active' : ''; ?>" href="<?php echo get_post_type_archive_link('evento'); ?>">Bollettino</a>
      <a class="<?php echo is_page('chi-siamo') ? 'active' : ''; ?>" href="<?php echo get_permalink(get_page_by_path('chi-siamo')); ?>">Chi siamo</a>
      <a class="<?php echo is_page('contatti') ? 'active' : ''; ?>" href="<?php echo get_permalink(get_page_by_path('contatti')); ?>">Contatti</a>
    </nav>
  </div>
</header>
