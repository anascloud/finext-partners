<?php
/**
 * Plugin Name: Finext Partners
 * Description: Display Finext Partners
 * Version: 1.0
 * Author: Md Anisur Rahaman, A Finext Team Member
 * License: GPL2
 * Text Domain: finext-partners
 */

if(!defined('ABSPATH')) exit;

register_activation_hook(__FILE__, 'finext_partners_activation');
register_deactivation_hook(__FILE__, 'finext_partners_deactivation');
require_once(__DIR__ . '/includes/finext-partners-functions.php');
require_once(__DIR__ . '/includes/finext-partners-post-types.php');
require_once(__DIR__ . '/includes/finext-acf-fields.php');
require_once(__DIR__ . '/includes/seeder.php');
require_once(__DIR__ . '/includes/template-partners.php');
add_action('wp_enqueue_scripts', 'finext_partnerts_scripts');
add_shortcode('partners', 'get_partners');