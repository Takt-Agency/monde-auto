<?php
/**
 * @Packge     : Kars
 * @Version    : 1.0
 * @Author     : Themeholy
 * @Author URI : https://themeforest.net/user/themeholy
 *
 */

    // Block direct access
    if( !defined( 'ABSPATH' ) ){
        exit();
    }

    if( class_exists( 'ReduxFramework' ) ) {
        $kars404title     = kars_opt( 'kars_error_title' );
        $kars404description  = kars_opt( 'kars_error_description' );
        $kars404btntext      = kars_opt( 'kars_error_btn_text' );
    } else {
        $kars404title     = __( 'Oops! Page Not Found', 'kars' );
        $kars404description  = __( 'We appologize for any distruction to the space-time continuum. Feel free to journey back to our homepage', 'kars' );
        $kars404btntext      = __( 'Go Back Home', 'kars');

    }

    // get header //
    get_header(); 
        echo '<section class="space">';
            echo '<div class="container">';
                echo '<div class="error-img">';
                    if(!empty(kars_opt('kars_error_img', 'url' ) )){
                        echo '<img src="'.esc_url( kars_opt('kars_error_img', 'url' ) ).'" alt="'.esc_attr__('404 image', 'kars').'">';
                    }else{
                        echo '<img src="'.get_template_directory_uri().'/assets/img/error.svg" alt="'.esc_attr__('404 image', 'kars').'">';
                    }
                echo '</div>';
                echo '<div class="error-content">';
                    if(!empty($kars404title)){
                        echo '<h2 class="error-title">'.esc_html( $kars404title ).'</h2>';
                    }
                    if(!empty($kars404description)){
                        echo '<p class="error-text">'.esc_html( $kars404description ).'</p>';
                    }
                    echo '<a href="'.esc_url( home_url('/') ).'" class="th-btn left-icon"><i class="fal fa-home me-2"></i>'.esc_html( $kars404btntext ).'</a>';
                echo '</div>';
            echo '</div>';
        echo '</section>';
    //footer
    get_footer();