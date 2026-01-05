<?php
/**
 * Functions and definitions
 */

function digitalaccesstheme_setup() {
  add_theme_support( 'title-tag' );
  add_theme_support( 'post-thumbnails' );
  register_nav_menus( array( 'primary' => __( 'Primary Menu', 'digitalaccesstheme' ) ) );
  add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ) );
  add_theme_support( 'accessibility-ready' );
}
add_action( 'after_setup_theme', 'digitalaccesstheme_setup' );

function digitalaccesstheme_scripts() {
  wp_enqueue_style( 'digitalaccesstheme-style', get_stylesheet_uri() );
  wp_enqueue_script( 'chartjs', 'https://cdn.jsdelivr.net/npm/chart.js', array(), '4.4.1', true );
}
add_action( 'wp_enqueue_scripts', 'digitalaccesstheme_scripts' );
?>