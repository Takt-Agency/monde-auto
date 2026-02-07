<?php
/**
 * @Packge     : Kars
 * @Version    : 1.0
 * @Author     : Themeholy
 * @Author URI : https://themeforest.net/user/themeholy
 *
 */

// Block direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Include File
 *
 */

// Constants
require_once get_parent_theme_file_path() . '/inc/kars-constants.php';

//theme setup
require_once KARS_DIR_PATH_INC . 'theme-setup.php';

//essential scripts
require_once KARS_DIR_PATH_INC . 'essential-scripts.php';

// Woo Hooks
require_once KARS_DIR_PATH_INC . 'woo-hooks/kars-woo-extended-function.php';
require_once KARS_DIR_PATH_INC . 'woo-hooks/kars-woo-hooks.php';

// Woo Hooks Functions
require_once KARS_DIR_PATH_INC . 'woo-hooks/kars-woo-hooks-functions.php';

// plugin activation
require_once KARS_DIR_PATH_FRAM . 'plugins-activation/kars-active-plugins.php';

// theme dynamic css
require_once KARS_DIR_PATH_INC . 'kars-commoncss.php';

// meta options
require_once KARS_DIR_PATH_FRAM . 'kars-meta/kars-config.php';

// page breadcrumbs
require_once KARS_DIR_PATH_INC . 'kars-breadcrumbs.php';

// sidebar register
require_once KARS_DIR_PATH_INC . 'kars-widgets-reg.php';

//essential functions
require_once KARS_DIR_PATH_INC . 'kars-functions.php';

// helper function
require_once KARS_DIR_PATH_INC . 'wp-html-helper.php';

// Demo Data
require_once KARS_DEMO_DIR_PATH . 'demo-import.php';

// pagination
require_once KARS_DIR_PATH_INC . 'wp_bootstrap_pagination.php';



// hooks
require_once KARS_DIR_PATH_HOOKS . 'hooks.php';

// hooks funtion
require_once KARS_DIR_PATH_HOOKS . 'hooks-functions.php'; 


add_action('wp_ajax_update_cart_count', 'update_cart_count');
add_action('wp_ajax_nopriv_update_cart_count', 'update_cart_count');

function update_cart_count() {
    if (class_exists('woocommerce')) {
        global $woocommerce;
        $product_id = intval($_POST['product_id']);
        $woocommerce->cart->add_to_cart($product_id); // Add the product to the cart

        $cart_count = $woocommerce->cart->cart_contents_count;
        echo esc_html($cart_count);
    }
    wp_die();
}
function kars_register_block_patterns() {
    register_block_pattern(
        'kars/hero-section',
        array(
            'title'       => __( 'Hero Section', 'kars' ),
            'description' => _x( 'A custom hero section with image and text', 'Block pattern description', 'kars' ),
            'content'     => '<!-- wp:paragraph --><p>Your content here...</p><!-- /wp:paragraph -->',
        )
    );
}
add_action( 'init', 'kars_register_block_patterns' );