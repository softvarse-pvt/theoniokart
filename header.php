<?php
$is_spa    = function_exists('onio_is_spa_mode') ? onio_is_spa_mode() : false;
$page_slug = get_query_var('neon_page', '');
if ($page_slug === '') {
    if (is_singular()) {
        $page_slug = get_post_field('post_name', get_queried_object_id());
    }
    if (is_front_page() || (!$page_slug && is_home())) {
        $page_slug = 'home';
    }
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class($is_spa ? 'onio-spa-mode' : 'onio-multipage-mode'); ?>>
<header class="site-header">
  <div class="shell header-inner">
    <a class="brand logo-link" href="<?php echo esc_url(onio_nav_url('home', $is_spa)); ?>"<?php echo $is_spa ? ' data-spa-link="home"' : ''; ?> aria-label="ONIO home">
      <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/onio-logo.jpg'); ?>" alt="ONIO">
    </a>
    <button class="menu-toggle" type="button" aria-label="Menu" aria-expanded="false">☰</button>
    <nav class="nav" aria-label="Primary navigation">
      <div class="nav-links">
        <a class="<?php echo !$is_spa && $page_slug === 'services' ? 'active' : ''; ?>" href="<?php echo esc_url(onio_nav_url('services', $is_spa)); ?>"<?php echo $is_spa ? ' data-spa-link="services"' : ''; ?>>Services</a>
        <a class="<?php echo !$is_spa && ($page_slug === 'packages' || $page_slug === 'marketplace') ? 'active' : ''; ?>" href="<?php echo esc_url(onio_nav_url('packages', $is_spa)); ?>"<?php echo $is_spa ? ' data-spa-link="packages"' : ''; ?>>Packages</a>
        <a class="<?php echo !$is_spa && $page_slug === 'about' ? 'active' : ''; ?>" href="<?php echo esc_url(onio_nav_url('about', $is_spa)); ?>"<?php echo $is_spa ? ' data-spa-link="about"' : ''; ?>>About</a>
        <a class="<?php echo !$is_spa && $page_slug === 'resources' ? 'active' : ''; ?>" href="<?php echo esc_url(onio_nav_url('resources', $is_spa)); ?>"<?php echo $is_spa ? ' data-spa-link="resources"' : ''; ?>>Resources</a>
      </div>
      <button class="btn btn-neon btn-nav pay-open" type="button" data-plan="Get Started — Choose your package">Get Started <span aria-hidden="true">→</span></button>
    </nav>
  </div>
</header>
