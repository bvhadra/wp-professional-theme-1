<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); // Hook for plugins and WordPress to add additional code ?>
</head>
<body <?php body_class(); ?>>
  <header class="site-header">
  <h1>
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="color: white; text-decoration: none;">
      Professional Theme 1
    </a>
  </h1>
</header>

  <nav class="site-navigation">
    <?php
    wp_nav_menu([
        'theme_location' => 'primary',
        'container'      => false, // prevents extra <div> wrapper
        'menu_class'     => '',     // remove extra default classes
    ]);
    ?>
</nav>
