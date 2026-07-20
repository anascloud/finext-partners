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

require_once(__DIR__ . '/includes/finext-partners-functions.php');
register_activation_hook(__FILE__, 'finext_partners_activation');
register_deactivation_hook(__FILE__, 'finext_partners_deactivation');