<?php
/**
 * Custom Post Types
 *
 * @package LuisPortfolio
 */

if (!defined('ABSPATH')) {
    exit;
}

function luis_portfolio_register_project_post_type() {

    $labels = array(
        'name'                  => __('Projects', 'luis-portfolio'),
        'singular_name'         => __('Project', 'luis-portfolio'),
        'menu_name'             => __('Projects', 'luis-portfolio'),
        'add_new'               => __('Add New', 'luis-portfolio'),
        'add_new_item'          => __('Add New Project', 'luis-portfolio'),
        'edit_item'             => __('Edit Project', 'luis-portfolio'),
        'new_item'              => __('New Project', 'luis-portfolio'),
        'view_item'             => __('View Project', 'luis-portfolio'),
        'search_items'          => __('Search Projects', 'luis-portfolio'),
        'not_found'             => __('No projects found', 'luis-portfolio'),
        'not_found_in_trash'    => __('No projects found in Trash', 'luis-portfolio'),
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'show_in_rest'       => true,
        'menu_icon'          => 'dashicons-portfolio',
        'has_archive'        => true,
        'rewrite'            => array('slug' => 'projects'),
        'supports'           => array(
            'title',
            'editor',
            'thumbnail',
            'excerpt',
        ),
    );

    register_post_type('project', $args);
}

add_action('init', 'luis_portfolio_register_project_post_type');