<?php
/**
 * Theme Setup
 *
 * @package LuisPortfolio
 */

if (!defined('ABSPATH')) {
    exit;
}

function luis_portfolio_theme_setup() {

    // Let WordPress manage the page title
    add_theme_support('title-tag');

    // Enable featured images
    add_theme_support('post-thumbnails');

    // Enable HTML5 markup
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));

    // Enable custom logo
    add_theme_support('custom-logo', array(
        'height'      => 100,
        'width'       => 100,
        'flex-height' => true,
        'flex-width'  => true,
    ));

    // Register navigation menu
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'luis-portfolio'),
    ));
}

add_action('after_setup_theme', 'luis_portfolio_theme_setup');