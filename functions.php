<?php
// functions.php - Theme setup and enqueue scripts/styles for Professional Theme 1

/**
 * Theme setup: supports, menus, etc.
 */
function professional_theme_1_setup() {

    // Let WordPress manage the <title> tag dynamically
    add_theme_support('title-tag');

    // Add support for post thumbnails if you want featured images later
    add_theme_support('post-thumbnails');

    // Register navigation menu locations
    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'professional-theme-1' ),
    ) );
}
add_action( 'after_setup_theme', 'professional_theme_1_setup' );

/**
 * Enqueue theme styles and scripts.
 */
function professional_theme_1_scripts() {

    // Main stylesheet (style.css in theme root)
    wp_enqueue_style(
        'professional-theme-1-style',
        get_stylesheet_uri(),
        array(),
        wp_get_theme()->get( 'Version' ) // cache-bust when version changes
    );
}
add_action( 'wp_enqueue_scripts', 'professional_theme_1_scripts' );