<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#contenuto">Salta al contenuto</a>
<header class="site-header">
  <div class="container header-inner">
    <a class="brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php bloginfo('name'); ?>">
      <span class="brand-mark">N<span>.</span></span>
      <span class="brand-name"><?php echo esc_html(get_theme_mod('naw_artist_name', 'Nico Vento')); ?><small>OFFICIAL WEBSITE</small></span>
    </a>
    <button class="menu-toggle" aria-expanded="false" aria-controls="primary-menu"><span></span><span></span><span></span><b class="screen-reader-text">Apri menu</b></button>
    <nav class="primary-nav" id="primary-menu" aria-label="Menu principale">
      <?php wp_nav_menu(array('theme_location'=>'primary','container'=>false,'fallback_cb'=>'naw_fallback_menu')); ?>
      <a class="nav-cta" href="<?php echo esc_url(home_url('/#booking')); ?>">Booking <span>↗</span></a>
    </nav>
  </div>
</header>
