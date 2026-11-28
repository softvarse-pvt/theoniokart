<?php
$page_slug = get_query_var('neon_page', is_front_page() ? 'home' : '');
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<header class="site-header">
  <div class="shell header-inner">
    <a class="brand logo-link" href="<?php echo esc_url(home_url('/')); ?>" aria-label="ONIO home">
      <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/onio-logo.jpg'); ?>" alt="ONIO">
    </a>
    <button class="menu-toggle" type="button" aria-label="Menu">☰</button>
    <nav class="nav" aria-label="Primary navigation">
      <a class="<?php echo $page_slug === 'services' ? 'active' : ''; ?>" href="<?php echo esc_url(home_url('/services')); ?>">Services</a>
      <a class="<?php echo $page_slug === 'packages' ? 'active' : ''; ?>" href="<?php echo esc_url(home_url('/packages')); ?>">Packages</a>
      <a class="<?php echo $page_slug === 'about' ? 'active' : ''; ?>" href="<?php echo esc_url(home_url('/about')); ?>">About</a>
      <a class="<?php echo $page_slug === 'how-it-works' ? 'active' : ''; ?>" href="<?php echo esc_url(home_url('/how-it-works')); ?>">How It Works</a>
      <button class="btn btn-neon pay-open" type="button">Get Started →</button>
    </nav>
  </div>
</header>
