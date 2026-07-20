<?php

if(!defined('ABSPATH')) exit;

function register_finext_partners_post_types(){
    $labels = array(
        'name' => 'Partners',
        'singular_name' => 'Partner',
        'menu_name' => 'Parrtners',
        'name_admin_bar' => 'Partners',
        'add_new' => 'Add New',
        'add_new_item' => 'Add new Partner',
        'new_item' => 'New Partner',
        'edit_item' => 'Edit Partner',
        'view_item' => 'View Partner',
        'all_items' => 'All Partners',
        'search_items' => 'Search Partners',
        'parent_item_colon' => 'Parent Partners:',
        'not_found' => 'No partners found',
        'not_found_in_trash' => 'No partners found in trash.'
    );

    $options = array(
        'labels'             => $labels,
        'description'        => 'A list of my partners',
        'hierarchical'       => false,
        'menu_icon'          => 'dashicons-businessman',
        'show_ui'            => true,
        'show_in_menu'       => true,
        'capability_type'    => 'post',
        'map_meta_cap'       => true,
        'query_var'          => true,
        'public'             => true,
        'has_archive'        => true,
        'supports'           => array('title', 'thumbnail'),
        'rewrite'            => array('slug' => 'partners'),
        'show_in_rest'       => true,
        'publicly_queryable' => true,
    );

    register_post_type('partners', $options);
}
add_action('init', 'register_finext_partners_post_types');