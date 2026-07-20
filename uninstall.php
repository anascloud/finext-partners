<?php

if(!defined('ABSPATH')) exit;

if(!defined('WP_UNINSTALL_PLUGIN')) exit;

global $wpdb;
$table_name = $wpdb->prefix . 'finext_partners';
$sql = "DROP TABLE IF EXISTS $table_name;";
$wpdb->query($sql);

delete_options('finext_partners');
flush_rewrite_rules();