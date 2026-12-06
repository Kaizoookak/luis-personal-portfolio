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
        array('luis-portfolio-style'),
        file_exists(get_theme_file_path('/assets/css/main.css'))
            ? filemtime(get_theme_file_path('/assets/css/main.css'))
            : $theme_version
    );

    // Responsive CSS
    wp_enqueue_style(
        'luis-portfolio-responsive',
        get_theme_file_uri('/assets/css/responsive.css'),
        array('luis-portfolio-main'),
        $theme_version
    );

    // Animations CSS
    wp_enqueue_style(
        'luis-portfolio-animations',
        get_theme_file_uri('/assets/css/animations.css'),
        array('luis-portfolio-main'),
        $theme_version
    );

    // Navigation JavaScript
    wp_enqueue_script(
        'luis-portfolio-navigation',
        get_theme_file_uri('/assets/js/navigation.js'),
        array(),
        $theme_version,
        true
    );
}

add_action('wp_enqueue_scripts', 'luis_portfolio_enqueue_assets');