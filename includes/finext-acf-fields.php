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
            ),
            array(
                'key' => 'field_partner_tier',
                'label' => 'Tier',
                'name' => 'tier',
                'type' => 'select',
                'required' => 1,
                'choices' => array(
                    'Bronze' => 'Bronze',
                    'Silver' => 'Silver',
                    'Gold' => 'Gold',
                    'Platinum' => 'Platinum'
                ),
                'wrapper' => array('width' => '50')
            ),
            array(
                'key'           => 'field_partner_services',
                'label'         => 'Services Provided',
                'name'          => 'services',
                'type'          => 'taxonomy',
                'taxonomy'      => 'partner_service',
                'field_type'    => 'checkbox',
                'return_format' => 'id',
                'add_term'      => true,
                'layout'        => 'horizontal',
            ),
            array(
                'key'          => 'field_partner_offices',
                'label'        => 'Offices',
                'name'         => 'offices',
                'type'         => 'repeater',
                'layout'       => 'block',
                'button_label' => 'Add Office',
                'min'          => 1,
                'sub_fields'   => array(
                    array(
                        'key'     => 'field_partner_office_city',
                        'label'   => 'City',
                        'name'    => 'city',
                        'type'    => 'text',
                        'wrapper' => array('width' => '30'),
                    ),
                    array(
                        'key'     => 'field_partner_office_country',
                        'label'   => 'Country',
                        'name'    => 'country',
                        'type'    => 'text',
                        'wrapper' => array('width' => '30'),
                    ),
                    array(
                        'key'     => 'field_partner_office_phone',
                        'label'   => 'Phone',
                        'name'    => 'phone',
                        'type'    => 'text',
                        'wrapper' => array('width' => '25'),
                    ),
                    array(
                        'key'     => 'field_partner_office_hq',
                        'label'   => 'Headquarters?',
                        'name'    => 'headquarters',
                        'type'    => 'true_false',
                        'ui'      => 1,
                        'wrapper' => array('width' => '15'),
                    ),
                ),
            ),

            // Flexible content: editors can add Rich Text or Stat blocks
            array(
                'key'          => 'field_partner_blocks',
                'label'        => 'Profile Content Blocks',
                'name'         => 'profile_blocks',
                'type'         => 'flexible_content',
                'button_label' => 'Add Block',
                'layouts'      => array(
                    'layout_partner_rich_text' => array(
                        'key'        => 'layout_partner_rich_text',
                        'name'       => 'rich_text',
                        'label'      => 'Rich Text',
                        'display'    => 'block',
                        'sub_fields' => array(
                            array(
                                'key'          => 'field_partner_block_content',
                                'label'        => 'Content',
                                'name'         => 'content',
                                'type'         => 'wysiwyg',
                                'tabs'         => 'all',
                                'toolbar'      => 'full',
                                'media_upload' => 1,
                            ),
                        ),
                    ),
                    'layout_partner_stat' => array(
                        'key'        => 'layout_partner_stat',
                        'name'       => 'stat_callout',
                        'label'      => 'Stat Callout',
                        'display'    => 'table',
                        'sub_fields' => array(
                            array(
                                'key'   => 'field_partner_stat_label',
                                'label' => 'Label',
                                'name'  => 'label',
                                'type'  => 'text',
                            ),
                            array(
                                'key'   => 'field_partner_stat_value',
                                'label' => 'Value',
                                'name'  => 'value',
                                'type'  => 'text',
                            ),
                        ),
                    ),
                ),
            ),

            // Related partners
            array(
                'key'           => 'field_partner_related',
                'label'         => 'Related Partners',
                'name'          => 'related_partners',
                'type'          => 'relationship',
                'post_type'     => array('partners'),
                'filters'       => array('search'),
                'elements'      => array('featured_image'),
                'return_format' => 'id',
            ),

            // Logo upload
            array(
                'key'           => 'field_partner_logo',
                'label'         => 'Logo',
                'name'          => 'logo',
                'type'          => 'image',
                'return_format' => 'array',
                'preview_size'  => 'medium',
                'library'       => 'all',
            ),
            array(
                'key'           => 'field_partner_score',
                'label'         => 'Completeness Score',
                'name'          => 'completeness_score',
                'type'          => 'number',
                'default_value' => 0,
                'readonly'      => true,
                'wrapper'       => array('width' => '50'),
            ),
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