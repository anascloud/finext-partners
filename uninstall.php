<?php
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

global $wpdb;

$post_ids = $wpdb->get_col("SELECT ID FROM {$wpdb->posts} WHERE post_type = 'partners'");
if (!empty($post_ids)) {
    $ids = implode(',', array_map('intval', $post_ids));
    $wpdb->query("DELETE FROM {$wpdb->postmeta} WHERE post_id IN ($ids)");
    $wpdb->query("DELETE FROM {$wpdb->term_relationships} WHERE object_id IN ($ids)");
    $wpdb->query("DELETE FROM {$wpdb->posts} WHERE ID IN ($ids)");
}

$wpdb->query("DELETE FROM {$wpdb->term_taxonomy} WHERE taxonomy = 'partner_service'");
$wpdb->query("DELETE t FROM {$wpdb->terms} t LEFT JOIN {$wpdb->term_taxonomy} tt ON t.term_id = tt.term_id WHERE tt.term_id IS NULL");

$table_name = $wpdb->prefix . 'partners';
$wpdb->query("DROP TABLE IF EXISTS `$table_name`");