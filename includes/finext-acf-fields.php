<?php

if(!defined('ABSPATH')) exit;

add_action('acf/init', 'register_finext_acf_fields');

function register_finext_acf_fields() {
    if(!function_exists('acf_add_local_field_group')) return;

    acf_add_local_field_group(array(
        'key' => 'finext_partner_details',
        'title' => 'Partner Details',
        'fields' => array(
            array(
                'key' => 'field_partner_code',
                'label' => 'Code',
                'name' => 'code',
                'type' => 'text',
                'required' => 1,
                'wrapper' => array('width' => '50')
            )
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'partners'
                )
            )
        )
    ));
};