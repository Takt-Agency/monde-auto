<?php
/**
 * @Packge     : Kars
 * @Version    : 1.0
 * @Author     : Themeholy
 * @Author URI : https://themeforest.net/user/themeholy
 *
 */

    // Block direct access
    if( ! defined( 'ABSPATH' ) ){
        exit();
    }

    if( class_exists( 'ReduxFramework' ) && defined('ELEMENTOR_VERSION') ) {
        if( is_page() || is_page_template('template-builder.php') ) {
            $kars_post_id = get_the_ID();

            // Get the page settings manager
            $kars_page_settings_manager = \Elementor\Core\Settings\Manager::get_settings_managers( 'page' );

            // Get the settings model for current post
            $kars_page_settings_model = $kars_page_settings_manager->get_model( $kars_post_id );

            // Retrieve the color we added before
            $kars_header_style = $kars_page_settings_model->get_settings( 'kars_header_style' );
            $kars_header_builder_option = $kars_page_settings_model->get_settings( 'kars_header_builder_option' );

            if( $kars_header_style == 'header_builder'  ) {

                if( !empty( $kars_header_builder_option ) ) {
                    $karsheader = get_post( $kars_header_builder_option );
                    echo '<header class="header">';
                        echo \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $karsheader->ID );
                    echo '</header>';
                }
            } else {
                // global options
                $kars_header_builder_trigger = kars_opt('kars_header_options');
                if( $kars_header_builder_trigger == '2' ) {
                    echo '<header>';
                    $kars_global_header_select = get_post( kars_opt( 'kars_header_select_options' ) );
                    $header_post = get_post( $kars_global_header_select );
                    echo \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $header_post->ID );
                    echo '</header>';
                } else {
                    // wordpress Header
                    kars_global_header_option();
                }
            }
        } else {
            $kars_header_options = kars_opt('kars_header_options');
            if( $kars_header_options == '1' ) {
                kars_global_header_option();
            } else {
                $kars_header_select_options = kars_opt('kars_header_select_options');
                $karsheader = get_post( $kars_header_select_options );
                echo '<header class="header">';
                    echo \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $karsheader->ID );
                echo '</header>';
            }
        }
    } else {
        kars_global_header_option();
    }