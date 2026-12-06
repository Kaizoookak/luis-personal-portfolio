<?php
/**
 * Luis Personal Portfolio Theme Functions
 *
 * @package LuisPortfolio
 */

if (!defined('ABSPATH')) {
    exit;
}

// Load theme setup
require_once get_theme_file_path('/includes/theme-setup.php');

// Load CSS and JavaScript
require_once get_theme_file_path('/includes/enqueue.php');

// Load custom post types
require_once get_theme_file_path('/includes/custom-post-types.php');