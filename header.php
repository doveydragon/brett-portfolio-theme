<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<header class="site-header">
  <div class="container header-inner">
    <div class="site-title">
      <a href="<?php echo esc_url(home_url('/')); ?>">
        Brett Dovey
      </a>
    </div>

    <nav class="site-nav">
      <?php
      wp_nav_menu(array(
        'theme_location' => 'primary',
        'container'      => false,
        'fallback_cb'    => false
      ));
      ?>
    </nav>
  </div>
</header>
