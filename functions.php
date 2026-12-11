<?php
function otra_latitud_theme_setup() {
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  add_theme_support('align-wide');
  add_theme_support('wp-block-styles');
  add_theme_support('responsive-embeds');
}
add_action('after_setup_theme', 'otra_latitud_theme_setup');

function otra_latitud_register_elementor_locations($elementor_theme_manager) {
  $elementor_theme_manager->register_all_core_location();
}
add_action('elementor/theme/register_locations', 'otra_latitud_register_elementor_locations');

function otra_latitud_enqueue_assets() {
  wp_enqueue_style('otra-latitud-style', get_stylesheet_uri(), array(), '1.0.0');
  wp_enqueue_script(
    'otra-latitud-app',
    get_template_directory_uri() . '/app.js',
    array(),
    '1.0.0',
    true
  );
}
add_action('wp_enqueue_scripts', 'otra_latitud_enqueue_assets');