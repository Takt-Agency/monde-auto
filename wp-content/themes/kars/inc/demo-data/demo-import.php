<?php
// Do not allow directly accessing this file.
if ( ! defined( 'ABSPATH' ) ) {
    exit( );
}
/**
 * @Packge    : kars
 * @version   : 1.0
 * @Author    : Themeholy
 * @Author URI: https://themeforest.net/user/themeholy
 */

// demo import file
function kars_import_files() {

	$demoImg = '<img src="'. KARS_DEMO_DIR_URI  .'screen-image.png" alt="'.esc_attr__('Demo Preview Imgae','kars').'" />';

    return array(
        array(
            'import_file_name'             => esc_html__('Kars Demo','kars'),
            'local_import_file'            =>  KARS_DEMO_DIR_PATH  . 'kars-demo.xml',
            'local_import_widget_file'     =>  KARS_DEMO_DIR_PATH  . 'kars-widgets-demo.json',
            'local_import_redux'           => array(
                array(
                    'file_path'   =>  KARS_DEMO_DIR_PATH . 'redux_options_demo.json',
                    'option_name' => 'kars_opt',
                ),
            ),
            'import_notice' => $demoImg,
        ),
    );
}
add_filter( 'pt-ocdi/import_files', 'kars_import_files' );

// demo import setup
function kars_after_import_setup() {
	// Assign menus to their locations.

	$primary_menu  		= get_term_by( 'name', 'Primary Menu', 'nav_menu' );


	set_theme_mod( 'nav_menu_locations', array(
			'primary-menu'   	=> $primary_menu->term_id, 
		)
	);

	// Assign front page and posts page (blog page).
	$front_page_id 	= get_page_by_title( 'Car Dealership' );
	$blog_page_id  	= get_page_by_title( 'Blog' );

	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $front_page_id->ID );
	update_option( 'page_for_posts', $blog_page_id->ID );




	//woocommerce page added 

	$woocommerce_shop = get_page_by_title('Kars Shop');
	$woocommerce_checkout = get_page_by_title('Kars Checkout');
	$woocommerce_cart = get_page_by_title('Kars Cart');
	$woocommerce_myaccount = get_page_by_title('Kars My Account');

	update_option('woocommerce_cart', $woocommerce_cart->ID);
	update_option('woocommerce_checkout_page_id', $woocommerce_checkout->ID);
	update_option('woocommerce_cart_page_id', $woocommerce_cart->ID);
	update_option('woocommerce_myaccount_page_id', $woocommerce_myaccount->ID);
	update_option('woocommerce_shop_page_id', $woocommerce_shop->ID);



	//Get entire array


	$woosw_settings = get_option( 'woosw_settings' );

	$woosw_settings['button_type'] = 'button';
	$woosw_settings['button_icon'] = 'only';
	$woosw_settings['button_class'] = 'icon-btn';
	$woosw_settings['button_position_archive'] = '0';
	$woosw_settings['button_position_single'] = '0';
	$woosw_settings['page_copy'] = 'no';


	update_option( 'woosw_settings', $woosw_settings );




	// Elementor setting update
	update_option( 'elementor_global_image_lightbox', 'yes' );
	update_option( 'elementor_disable_color_schemes', 'yes' );
	update_option( 'elementor_disable_typography_schemes', 'yes' );
	update_option( 'elementor_container_width', 1350 );
	update_option( 'elementor_container_padding', 0 );
	update_option( 'elementor_space_between_widgets', 0 );
	update_option( 'elementor_experiment-e_font_icon_svg', 'inactive' );

	// Element kit
	$kit_page_id = get_page_by_title( 'Default Kit', OBJECT, 'elementor_library' );
	update_option( 'elementor_active_kit', $kit_page_id->ID );



	$enabled_post_types = get_option('elementor_cpt_support', []);

	if (!is_array($enabled_post_types)) {
	    $enabled_post_types = [];
	}

	$custom_post_types = ['at_biz_dir', 'kars_project', 'kars_footerbuild', 'kars_header', 'kars_tab_builder', 'kars_megamenu', 'page'];

	foreach ($custom_post_types as $post_type) {
	    if (!in_array($post_type, $enabled_post_types)) {
	        $enabled_post_types[] = $post_type;
	    }
	}

	update_option('elementor_cpt_support', $enabled_post_types);


	
    
}
add_action( 'pt-ocdi/after_import', 'kars_after_import_setup' );


//disable the branding notice after successful demo import
add_filter( 'pt-ocdi/disable_pt_branding', '__return_true' );

//change the location, title and other parameters of the plugin page
function kars_import_plugin_page_setup( $default_settings ) {
	$default_settings['parent_slug'] = 'themes.php';
	$default_settings['page_title']  = esc_html__( 'Kars Demo Import' , 'kars' );
	$default_settings['menu_title']  = esc_html__( 'Import Demo Data' , 'kars' );
	$default_settings['capability']  = 'import';
	$default_settings['menu_slug']   = 'kars-demo-import';

	return $default_settings;
}
add_filter( 'pt-ocdi/plugin_page_setup', 'kars_import_plugin_page_setup' );

// Enqueue scripts
function kars_demo_import_custom_scripts(){
	if( isset( $_GET['page'] ) && $_GET['page'] == 'kars-demo-import' ){
		// style
		wp_enqueue_style( 'kars-demo-import', KARS_DEMO_DIR_URI.'css/kars.demo.import.css', array(), '1.0', false );
	}
}
add_action( 'admin_enqueue_scripts', 'kars_demo_import_custom_scripts' );