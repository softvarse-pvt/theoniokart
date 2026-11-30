<?php
if (!defined('ABSPATH')) exit;

require_once get_template_directory() . '/template-parts/sections.php';

function neon_market_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    register_nav_menus(array('primary' => 'Primary Menu'));
}
add_action('after_setup_theme', 'neon_market_setup');

function neon_market_assets() {
    wp_enqueue_style(
        'neon-market-fonts',
        'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
        array(),
        null
    );
    $style_path = get_stylesheet_directory() . '/style.css';
    $style_ver  = file_exists($style_path) ? (string) filemtime($style_path) : '1.3';
    wp_enqueue_style('neon-market', get_stylesheet_uri(), array('neon-market-fonts'), $style_ver);

    if (onio_calendly_url() !== '') {
        wp_enqueue_style(
            'calendly-widget',
            'https://assets.calendly.com/assets/external/widget.css',
            array(),
            null
        );
        wp_enqueue_script(
            'calendly-widget',
            'https://assets.calendly.com/assets/external/widget.js',
            array(),
            null,
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'neon_market_assets');

function onio_calendly_url() {
    $default = 'https://calendly.com/softvarse/30min';
    $url = get_theme_mod('neon_calendly_url', $default);
    $url = $url !== '' ? esc_url_raw($url) : '';
    return $url !== '' ? $url : $default;
}

function neon_market_query_vars($vars) {
    $vars[] = 'neon_page';
    $vars[] = 'view';
    return $vars;
}
add_filter('query_vars', 'neon_market_query_vars');

function onio_is_spa_mode() {
    if (isset($_GET['view']) && $_GET['view'] === 'multipage') {
        return false;
    }
    if (isset($_GET['view']) && $_GET['view'] === 'spa') {
        return true;
    }
    if (is_page_template('page-spa.php')) {
        return true;
    }
    if (is_front_page() || is_home()) { return true; }
    return get_query_var('neon_page') === 'spa';
}

function onio_known_virtual_slugs() {
    return array('services', 'packages', 'marketplace', 'how-it-works', 'about', 'resources', 'faqs', 'book', 'contact', 'spa');
}

/**
 * Resolve virtual theme routes (/services, /packages, /spa, etc.) cleanly even when no DB page exists.
 */
function onio_handle_virtual_routes($template) {
    if (isset($_GET['view']) && $_GET['view'] === 'multipage') {
        return get_template_directory() . '/index.php';
    }
    if (isset($_GET['view']) && $_GET['view'] === 'spa') {
        $spa_tpl = get_template_directory() . '/page-spa.php';
        if (file_exists($spa_tpl)) {
            return $spa_tpl;
        }
    }

    if (is_404()) {
        $req_path = isset($_SERVER['REQUEST_URI']) ? (string) parse_url(wp_unslash($_SERVER['REQUEST_URI']), PHP_URL_PATH) : '';
        $home_path = (string) parse_url(home_url('/'), PHP_URL_PATH);
        $rel_path = trim(substr($req_path, strlen(rtrim($home_path, '/'))), '/');

        if (in_array($rel_path, onio_known_virtual_slugs(), true)) {
            global $wp_query;
            $wp_query->is_404 = false;
            status_header(200);
            set_query_var('neon_page', $rel_path);

            if ($rel_path === 'spa') {
                $spa_tpl = get_template_directory() . '/page-spa.php';
                if (file_exists($spa_tpl)) {
                    return $spa_tpl;
                }
            }
            return get_template_directory() . '/index.php';
        }
    }

    return $template;
}
add_filter('template_include', 'onio_handle_virtual_routes');

function neon_market_customizer($wp_customize) {
    $wp_customize->add_section('neon_integrations', array(
        'title' => 'Booking & Payments',
        'priority' => 30,
    ));
    $wp_customize->add_setting('neon_calendly_url', array(
        'default' => 'https://calendly.com/softvarse/30min',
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
