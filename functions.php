<?php
if (!defined('ABSPATH')) exit;

function neon_market_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    register_nav_menus(array('primary' => 'Primary Menu'));
}
add_action('after_setup_theme', 'neon_market_setup');

function neon_market_assets() {
    wp_enqueue_style('neon-market', get_stylesheet_uri(), array(), '1.0');
}
add_action('wp_enqueue_scripts', 'neon_market_assets');

function neon_market_customizer($wp_customize) {
    $wp_customize->add_section('neon_integrations', array(
        'title' => 'Booking & Payments',
        'priority' => 30,
    ));
    $wp_customize->add_setting('neon_calendly_url', array(
        'default' => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('neon_calendly_url', array(
        'label' => 'Calendly URL',
        'section' => 'neon_integrations',
        'type' => 'url',
    ));
    $wp_customize->add_setting('neon_paypal_url', array(
        'default' => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('neon_paypal_url', array(
        'label' => 'PayPal hosted checkout or PayPal.me URL',
        'section' => 'neon_integrations',
        'type' => 'url',
    ));
}
add_action('customize_register', 'neon_market_customizer');
