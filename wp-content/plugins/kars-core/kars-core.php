<?php
/**
 * 
 * Plugin Name: Kars Core
 * Description: This is a helper plugin of kars theme
 * Version:     1.0
 * Author:      Themeholy
 * Author URI:  https://themeforest.net/user/themeholy 
 * License:     GPL2
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Domain Path: /languages
 * Text Domain: kars
 * 
 */

// Blocking direct access

if( ! defined( 'ABSPATH' ) ) {

    exit();

}

// Define Constant

define( 'KARS_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );

define( 'KARS_PLUGIN_INC_PATH', plugin_dir_path( __FILE__ ) . 'inc/' );
define( 'KARS_PLUGIN_CMB2EXT_PATH', plugin_dir_path( __FILE__ ) . 'cmb2-ext/' );

define( 'KARS_PLUGIN_WIDGET_PATH', plugin_dir_path( __FILE__ ) . 'inc/widgets/' );

define( 'KARS_PLUGDIRURI', plugin_dir_url( __FILE__ ) );

define( 'KARS_ADDONS', plugin_dir_path( __FILE__ ) .'addons/' );

define( 'KARS_ELEMENTOR_OPTIONS', plugin_dir_url( __FILE__ ) .'addons/elementor-options/' );

define( 'KARS_ASSETS', plugin_dir_url( __FILE__ ) .'assets/' );

define( 'KARS_CORE_PLUGIN_TEMP', plugin_dir_path( __FILE__ ) .'kars-template/' );

// load textdomain

add_action('init', function()
{
    load_plugin_textdomain('kars', false, basename( dirname( __FILE__ ) ) . '/languages');
});

//include file.

require_once KARS_PLUGIN_INC_PATH .'karscore-functions.php';
require_once KARS_PLUGIN_INC_PATH .'megamenu.php';
require_once KARS_PLUGIN_INC_PATH .'builder/builder.php';
require_once KARS_PLUGIN_INC_PATH . 'MCAPI.class.php';
require_once KARS_PLUGIN_INC_PATH .'karsajax.php';

require_once KARS_PLUGIN_CMB2EXT_PATH . 'cmb2ext-init.php';

//Widget

require_once KARS_PLUGIN_WIDGET_PATH . 'recent-post-widget.php';
// require_once KARS_PLUGIN_WIDGET_PATH . 'search-form.php';
// require_once KARS_PLUGIN_WIDGET_PATH . 'categories-lists.php';
require_once KARS_PLUGIN_WIDGET_PATH . 'about-us-widget.php';
require_once KARS_PLUGIN_WIDGET_PATH . 'about-us-widget2.php';
require_once KARS_PLUGIN_WIDGET_PATH . 'kars-newslater-widget.php';
// require_once KARS_PLUGIN_WIDGET_PATH . 'author-widget.php';
// require_once KARS_PLUGIN_WIDGET_PATH . 'offer-banner.php';
// require_once KARS_PLUGIN_WIDGET_PATH . 'kars-contact-author.php';

//addons

require_once KARS_ADDONS . 'addons.php';
require_once KARS_ADDONS . 'addons-style-functions.php';
require_once KARS_ADDONS . 'addons-field-functions.php';

// Register widget styles
add_action( 'elementor/editor/after_enqueue_scripts', 'widget_styles' );

function widget_styles() {

    wp_register_style( 'editor-style-1', plugins_url( 'assets/css/editor.css', __FILE__ ) );
    wp_enqueue_style( 'editor-style-1' );

}


