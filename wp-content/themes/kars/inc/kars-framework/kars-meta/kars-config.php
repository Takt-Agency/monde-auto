<?php

/**
 * Include and setup custom metaboxes and fields. (make sure you copy this file to outside the CMB2 directory)
 *
 * Be sure to replace all instances of 'yourprefix_' with your project's prefix.
 * http://nacin.com/2010/05/11/in-wordpress-prefix-everything/
 *
 * @category YourThemeOrPlugin
 * @package  Demo_CMB2
 * @license  http://www.opensource.org/licenses/gpl-license.php GPL v2.0 (or later)
 * @link     https://github.com/WebDevStudios/CMB2
 */

 /**
 * Only return default value if we don't have a post ID (in the 'post' query variable)
 *
 * @param  bool  $default On/Off (true/false)
 * @return mixed          Returns true or '', the blank default
 */
function kars_set_checkbox_default_for_new_post( $default ) {
	return isset( $_GET['post'] ) ? '' : ( $default ? (string) $default : '' );
}

add_action( 'cmb2_admin_init', 'kars_register_metabox' );

/**
 * Hook in and add a demo metabox. Can only happen on the 'cmb2_admin_init' or 'cmb2_init' hook.
 */

function kars_register_metabox() {

	$prefix = '_kars_';

	$prefixpage = '_karspage_';
	
	$kars_post_meta = new_cmb2_box( array(
		'id'            => $prefixpage . 'blog_post_control',
		'title'         => esc_html__( 'Post Thumb Controller', 'kars' ),
		'object_types'  => array( 'post' ), // Post type
		'closed'        => true
	) );

    $kars_post_meta->add_field( array(
        'name' => esc_html__( 'Post Format Video', 'kars' ),
        'desc' => esc_html__( 'Use This Field When Post Format Video', 'kars' ),
        'id'   => $prefix . 'post_format_video',
        'type' => 'text_url',
    ) );

	$kars_post_meta->add_field( array(
		'name' => esc_html__( 'Post Format Audio', 'kars' ),
		'desc' => esc_html__( 'Use This Field When Post Format Audio', 'kars' ),
		'id'   => $prefix . 'post_format_audio',
        'type' => 'oembed',
    ) );
	$kars_post_meta->add_field( array(
		'name' => esc_html__( 'Post Thumbnail For Slider', 'kars' ),
		'desc' => esc_html__( 'Use This Field When You Want A Slider In Post Thumbnail', 'kars' ),
		'id'   => $prefix . 'post_format_slider',
        'type' => 'file_list',
    ) );
	
	$kars_page_meta = new_cmb2_box( array(
		'id'            => $prefixpage . 'page_meta_section',
		'title'         => esc_html__( 'Page Meta / Breadcrumb Settings', 'kars' ),
		'object_types'  => array( 'page','post','trip'), // Post type
        'closed'        => true
    ) );

    $kars_page_meta->add_field( array(
		'name' => esc_html__( 'Page Breadcrumb Area', 'kars' ),
		'desc' => esc_html__( 'check to display page breadcrumb area.', 'kars' ),
		'id'   => $prefix . 'page_breadcrumb_area',
        'type' => 'select',
        'default' => '1',
        'options'   => array(
            '1'   => esc_html__('Show','kars'),
            '2'     => esc_html__('Hide','kars'),
        )
    ) );


    $kars_page_meta->add_field( array(
		'name' => esc_html__( 'Page Breadcrumb Settings', 'kars' ),
		'id'   => $prefix . 'page_breadcrumb_settings',
        'type' => 'select',
        'default'   => 'global',
        'options'   => array(
            'global'   => esc_html__('Global Settings','kars'),
            'page'     => esc_html__('Page Settings','kars'),
        )
	) );

    $kars_page_meta->add_field( array(
        'name'    => esc_html__( 'Breadcumb Image', 'kars' ),
        'desc'    => esc_html__( 'Upload an image or enter an URL.', 'kars' ),
        'id'      => $prefix . 'breadcumb_image',
        'type'    => 'file',
        // Optional:
        'options' => array(
            'url' => false, // Hide the text input for the url
        ),
        'text'    => array(
            'add_upload_file_text' => __( 'Add File', 'kars' ) // Change upload button text. Default: "Add or Upload File"
        ),
        'preview_size' => 'large', // Image size to use when previewing in the admin.
    ) );

    $kars_page_meta->add_field( array(
		'name' => esc_html__( 'Page Title', 'kars' ),
		'desc' => esc_html__( 'check to display Page Title.', 'kars' ),
		'id'   => $prefix . 'page_title',
        'type' => 'select',
        'default' => '1',
        'options'   => array(
            '1'   => esc_html__('Show','kars'),
            '2'     => esc_html__('Hide','kars'),
        )
	) );

    $kars_page_meta->add_field( array(
		'name' => esc_html__( 'Page Title Settings', 'kars' ),
		'id'   => $prefix . 'page_title_settings',
        'type' => 'select',
        'options'   => array(
            'default'  => esc_html__('Default Title','kars'),
            'custom'  => esc_html__('Custom Title','kars'),
        ),
        'default'   => 'default'
    ) );

    $kars_page_meta->add_field( array(
		'name' => esc_html__( 'Custom Page Title', 'kars' ),
		'id'   => $prefix . 'custom_page_title',
        'type' => 'text'
    ) );

    $kars_page_meta->add_field( array(
		'name' => esc_html__( 'Breadcrumb', 'kars' ),
		'desc' => esc_html__( 'Select Show to display breadcrumb area', 'kars' ),
		'id'   => $prefix . 'page_breadcrumb_trigger',
        'type' => 'switch_btn',
        'default' => kars_set_checkbox_default_for_new_post( true ),
    ) );

    $kars_layout_meta = new_cmb2_box( array(
		'id'            => $prefixpage . 'page_layout_section',
		'title'         => esc_html__( 'Page Layout', 'kars' ),
        'context' 		=> 'side',
        'priority' 		=> 'high',
        'object_types'  => array( 'page', ), // Post type
        'closed'        => true
	) );

	$kars_layout_meta->add_field( array(
		'desc'       => esc_html__( 'Set page layout container,container fluid,fullwidth or both. It\'s work only in template builder page.', 'kars' ),
		'id'         => $prefix . 'custom_page_layout',
		'type'       => 'radio',
        'options' => array(
            '1' => esc_html__( 'Container', 'kars' ),
            '2' => esc_html__( 'Container Fluid', 'kars' ),
            '3' => esc_html__( 'Fullwidth', 'kars' ),
        ),
	) );

	// code for body class//

    $kars_layout_meta->add_field( array(
    	'name' => esc_html__( 'Insert Your Body Class', 'kars' ),
    	'id'   => $prefix . 'custom_body_class',
    	'type' => 'text'
    ) );


    $kars_extra_listing_meta = new_cmb2_box( array(
        'id'            => $prefixpage . 'listingmeta_section',
        'title'         => esc_html__( 'Page Breadcrum Settings', 'kars' ),
        'object_types'  => array( 'at_biz_dir' ), // Post type
        'closed'        => true,
        'context'       => 'side',
        'priority'      => 'default'
    ) );

    $kars_extra_listing_meta->add_field( array(
        'desc'       => esc_html__( 'Set Single Listing Page Breadcrumb', 'kars' ),
        'id'         => $prefix . 'listing_breadcrumb_layout',
        'type'       => 'radio',
        'options' => array(
            '1' => esc_html__( 'Default Breadcrumb', 'kars' ),
            '2' => esc_html__( 'One line Breadceumb', 'kars' ),
        ),
    ) );
    

}

add_action( 'cmb2_admin_init', 'kars_register_taxonomy_metabox' );
/**
 * Hook in and add a metabox to add fields to taxonomy terms
 */
function kars_register_taxonomy_metabox() {

    $prefix = '_kars_';
	/**
	 * Metabox to add fields to categories and tags
	 */
	$kars_term_meta = new_cmb2_box( array(
		'id'               => $prefix.'term_edit',
		'title'            => esc_html__( 'Category Metabox', 'kars' ),
		'object_types'     => array( 'term' ),
		'taxonomies'       => array( 'category'),
	) );
	$kars_term_meta->add_field( array(
		'name'     => esc_html__( 'Extra Info', 'kars' ),
		'id'       => $prefix.'term_extra_info',
		'type'     => 'title',
		'on_front' => false,
	) );
	$kars_term_meta->add_field( array(
		'name' => esc_html__( 'Category Image', 'kars' ),
		'desc' => esc_html__( 'Set Category Image', 'kars' ),
		'id'   => $prefix.'term_avatar',
        'type' => 'file',
        'text'    => array(
			'add_upload_file_text' => esc_html__('Add Image','kars') // Change upload button text. Default: "Add or Upload File"
		),
	) );


	/**
	 * Metabox for the user profile screen
	 */
	$kars_user = new_cmb2_box( array(
		'id'               => $prefix.'user_edit',
		'title'            => esc_html__( 'User Profile Metabox', 'kars' ), // Doesn't output for user boxes
		'object_types'     => array( 'user' ), // Tells CMB2 to use user_meta as post_meta
		'show_names'       => true,
		'new_user_section' => 'add-new-user', // where form will show on new user page. 'add-existing-user' is only other valid option.
	) );
    $kars_user->add_field( array(
		'name' => esc_html__( 'Author Designation', 'kars' ),
		'desc' => esc_html__( 'Use This Field When Author Designation', 'kars' ),
		'id'   => $prefix . 'author_desig',
        'type' => 'text',
    ) );
	$kars_user->add_field( array(
		'name'     => esc_html__( 'Social Profile', 'kars' ),
		'id'       => $prefix.'user_extra_info',
		'type'     => 'title',
		'on_front' => false,
	) );

	$group_field_id = $kars_user->add_field( array(
        'id'          => $prefix .'social_profile_group',
        'type'        => 'group',
        'description' => __( 'Social Profile', 'kars' ),
        'options'     => array(
            'group_title'       => __( 'Social Profile {#}', 'kars' ), // since version 1.1.4, {#} gets replaced by row number
            'add_button'        => __( 'Add Another Social Profile', 'kars' ),
            'remove_button'     => __( 'Remove Social Profile', 'kars' ),
            'closed'         => true
        ),
    ) );

    $kars_user->add_group_field( $group_field_id, array(
        'name'        => __( 'Icon Class', 'kars' ),
        'id'          => $prefix .'social_profile_icon',
        'type'        => 'text', // This field type
    ) );

    $kars_user->add_group_field( $group_field_id, array(
        'desc'       => esc_html__( 'Set social profile link.', 'kars' ),
        'id'         => $prefix . 'lawyer_social_profile_link',
        'name'       => esc_html__( 'Social Profile link', 'kars' ),
        'type'       => 'text'
    ) );
}
