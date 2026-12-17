
<?php
/**
 * Load Theme CSS and JavaScript
 *
 * @package LuisPortfolio
 */

if (!defined('ABSPATH')) {
    exit;
}

function luis_portfolio_enqueue_assets() {

    $theme_version = wp_get_theme()->get('Version');


    // Google Fonts: Space Grotesk + DM Sans
    wp_enqueue_style(
        'luis-portfolio-fonts',
        'https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap',
        array(),
        null
    );


    // Main theme stylesheet
    wp_enqueue_style(
        'luis-portfolio-style',
        get_stylesheet_uri(),
        array(),
        $theme_version
    );

    // Main CSS
    wp_enqueue_style(
        'luis-portfolio-main',
        get_theme_file_uri('/assets/css/main.css'),
        array('luis-portfolio-style', 'luis-portfolio-fonts'),
        file_exists(get_theme_file_path('/assets/css/main.css'))
            ? filemtime(get_theme_file_path('/assets/css/main.css'))
            : $theme_version
    );

// Responsive CSS
wp_enqueue_style(
    'luis-portfolio-responsive',
    get_theme_file_uri('/assets/css/responsive.css'),
    array('luis-portfolio-main'),
    file_exists(get_theme_file_path('/assets/css/responsive.css'))
        ? filemtime(get_theme_file_path('/assets/css/responsive.css'))
        : $theme_version
);

    // Animations CSS
    wp_enqueue_style(
        'luis-portfolio-animations',
        get_theme_file_uri('/assets/css/animations.css'),
        array('luis-portfolio-main'),
        $theme_version
    );

    // Redesign layer (loads last)
    wp_enqueue_style(
        'luis-portfolio-redesign',
        get_theme_file_uri('/assets/css/redesign.css'),
        array('luis-portfolio-responsive', 'luis-portfolio-animations'),
        filemtime(get_theme_file_path('/assets/css/redesign.css'))
    );

    wp_enqueue_script(
        'luis-portfolio-hero-network',
        get_theme_file_uri('/assets/js/hero-network.js'),
        array(),
        filemtime(get_theme_file_path('/assets/js/hero-network.js')),
        true
    );

    // Navigation JavaScript
    wp_enqueue_script(
        'luis-portfolio-navigation',
        get_theme_file_uri('/assets/js/navigation.js'),
        array(),
        $theme_version,
        true
    );

    // Main JavaScript (Dark Mode and other interactions)
    wp_enqueue_script(
        'luis-portfolio-main-js',
        get_theme_file_uri('/assets/js/main.js'),
        array('luis-portfolio-navigation'),
        file_exists(get_theme_file_path('/assets/js/main.js'))
            ? filemtime(get_theme_file_path('/assets/js/main.js'))
            : $theme_version,
        true
    );

    // Contact Form AJAX Configuration
    wp_localize_script(
        'luis-portfolio-main-js',
        'luisContact',
        array(
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce'   => wp_create_nonce('luis_contact_form')
        )
    );
}

add_action('wp_enqueue_scripts', 'luis_portfolio_enqueue_assets');

