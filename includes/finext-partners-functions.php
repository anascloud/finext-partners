<?php

if(!defined('ABSPATH')) exit;

function finext_partners_activation(){
    register_finext_partners_post_types();
    finext_partners_create_table();
    flush_rewrite_rules();
}

function finext_partners_create_table(){
    global $wpdb;
    $table_name = $wpdb->prefix . 'finext_partners';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE IF NOT EXISTS $table_name (
        partner_id INT NOT NULL AUTO_INCREMENT , 
        partner_code VARCHAR(50) NOT NULL , 
        tier VARCHAR(20) NOT NULL , 
        completeness_score INT NOT NULL DEFAULT '0' , 
        PRIMARY KEY (partner_id), 
        INDEX (partner_code), 
        INDEX (tier),
        INDEX (completeness_score)
    ) $charset_collate;";

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta($sql);
}


function finext_partners_deactivation(){
    global $wpdb;
    $table_name = $wpdb->prefix . 'finext_partners';
    $sql = "TRUNCATE TABLE $table_name;";
    $wpdb->query($sql);
    flush_rewrite_rules();
}

function finext_partnerts_scripts() {
    wp_enqueue_style('bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css');
}

function get_partners() {
    ob_start();
    the_partners_listing();
    return ob_get_clean();
}