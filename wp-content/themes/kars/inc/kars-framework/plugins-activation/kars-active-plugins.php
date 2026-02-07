<?php

/**
 * This file represents an example of the code that themes would use to register
 * the required plugins.
 *
 * It is expected that theme authors would copy and paste this code into their
 * functions.php file, and amend to suit.
 *
 * @see http://tgmpluginactivation.com/configuration/ for detailed documentation.
 *
 * @package    TGM-Plugin-Activation
 * @subpackage Example
 * @version    2.6.1 for parent theme ecohost for publication on Themeforest
 * @author     Thomas Griffin, Gary Jones, Juliette Reinders Folmer
 * @copyright  Copyright (c) 2011, Thomas Griffin
 * @license    http://opensource.org/licenses/gpl-2.0.php GPL v2 or later
 * @link       https://github.com/TGMPA/TGM-Plugin-Activation
 */



/**
 * Include the TGM_Plugin_Activation class.
 */
require_once KARS_DIR_PATH_FRAM . 'plugins-activation/class-tgm-plugin-activation.php';

add_action( 'tgmpa_register', 'kars_register_required_plugins' );
function kars_register_required_plugins() {

    /*
    * Array of plugin arrays. Required keys are name and slug.
    * If the source is NOT from the .org repo, then source is also required.
    */

    $plugins = array(

        array(
            'name'                  => esc_html__( 'Kars Core', 'kars' ),
            'slug'                  => 'kars-core',
            'version'               => '1.0',
            'source'                => 'https://wordpress.themehour.net/kars/demo/kars-core.zip',
            'required'              => true,
        ),
        array(
            'name'      => esc_html__( 'Directorist - Business Directory Plugin', 'kars' ),
            'slug'      => 'directorist',
            'version'   => '',
            'required'  => true,
        ),

        array(
            'name'                  => esc_html__( 'One Click Demo Importer', 'kars' ),
            'slug'                  => 'one-click-demo-import',
            'required'              => true,
        ),

        array(
            'name'      => esc_html__( 'Elementor', 'kars' ),
            'slug'      => 'elementor',
            'version'   => '',
            'required'  => true,
        ),

        array(
            'name'      => esc_html__( 'Redux Framework', 'kars' ),
            'slug'      => 'redux-framework',
            'version'   => '',
            'required'  => true,
        ),

        array(
            'name'      => esc_html__( 'CMB2', 'kars' ),
            'slug'      => 'cmb2',
            'required'  => true,
        ),

        array(
            'name'      => esc_html__( 'Contact Form 7', 'kars' ),
            'slug'      => 'contact-form-7',
            'version'   => '',
            'required'  => true,
        ),
        
        array(
            'name'      => esc_html__( 'GTranslate', 'kars' ),
            'slug'      => 'gtranslate',
            'version'   => '',
            'required'  => true,
        ),
        array(
            'name'      => esc_html__( 'WooCommerce', 'kars' ),
            'slug'      => 'woocommerce',
            'version'   => '',
            'required'  => true,
        ),
        array(
            'name'      => esc_html__('Woo Smart Quick View', 'kars'),
            'slug'      => 'woo-smart-quick-view',
            'version'   => '',
            'required'  => false,
        ),
        array(
            'name'      => esc_html__( 'WPC Smart Wishlist for WooCommerce', 'kars' ),
            'slug'      => 'woo-smart-wishlist',
            'version'   => '',
            'required'  => false,
        ),
        array(
            'name'      => esc_html__( 'Directorist AddonsKit for Elementor', 'kars' ),
            'slug'      => 'addonskit-for-elementor',
            'version'   => '',
            'required'  => true,
        ),
    );

    $config = array(
        'id'           => 'kars',
        'default_path' => '',
        'menu'         => 'tgmpa-install-plugins',
        'has_notices'  => true,
        'dismissable'  => true,
        'dismiss_msg'  => '',
        'is_automatic' => false,
        'message'      => '',
    );

    tgmpa( $plugins, $config );
}