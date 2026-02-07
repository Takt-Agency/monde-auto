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

    if( defined( 'CMB2_LOADED' )  ){
        if( !empty( kars_meta('page_breadcrumb_area') ) ) {
            $kars_page_breadcrumb_area  = kars_meta('page_breadcrumb_area');
        } else {
            $kars_page_breadcrumb_area = '1';
        }
    }else{
        $kars_page_breadcrumb_area = '1';
    }
    
    $allowhtml = array(
        'p'         => array(
            'class'     => array()
        ),
        'span'      => array(
            'class'     => array(),
        ),
        'a'         => array(
            'href'      => array(),
            'title'     => array()
        ),
        'br'        => array(),
        'em'        => array(),
        'strong'    => array(),
        'b'         => array(),
        'sub'       => array(),
        'sup'       => array(),
    );
    
    if(  is_page() || is_page_template( 'template-builder.php' )  ) {
        if( $kars_page_breadcrumb_area == '1' ) {
            echo '<!-- Page title 2 -->';
            
            if( class_exists( 'ReduxFramework' ) ){
                $ex_class = '';
            }else{
                $ex_class = ' th-breadcumb';   
            }
            echo '<div class="breadcumb-wrapper '. esc_attr($ex_class).'" data-overlay="black" data-opacity="3">';
                echo '<div class="container">';
                    echo '<div class="row justify-content-left">';
                        echo '<div class="col-xl-9">';
                            echo '<div class="breadcumb-content">';
                                if( defined('CMB2_LOADED') || class_exists('ReduxFramework') ) {
                                    if( !empty( kars_meta('page_breadcrumb_settings') ) ) {
                                        if( kars_meta('page_breadcrumb_settings') == 'page' ) {
                                            $kars_page_title_switcher = kars_meta('page_title');
                                        } else {
                                            $kars_page_title_switcher = kars_opt('kars_page_title_switcher');
                                        }
                                    } else {
                                        $kars_page_title_switcher = '1';
                                    }
                                } else {
                                    $kars_page_title_switcher = '1';
                                }

                                if( $kars_page_title_switcher ){
                                    if( class_exists( 'ReduxFramework' ) ){
                                        $kars_page_title_tag    = kars_opt('kars_page_title_tag');
                                    }else{
                                        $kars_page_title_tag    = 'h1';
                                    }

                                    if( defined( 'CMB2_LOADED' )  ){
                                        if( !empty( kars_meta('page_title_settings') ) ) {
                                            $kars_custom_title = kars_meta('page_title_settings');
                                        } else {
                                            $kars_custom_title = 'default';
                                        }
                                    }else{
                                        $kars_custom_title = 'default';
                                    }

                                    if( $kars_custom_title == 'default' ) {
                                        echo kars_heading_tag(
                                            array(
                                                "tag"   => esc_attr( $kars_page_title_tag ),
                                                "text"  => esc_html( get_the_title( ) ),
                                                'class' => 'breadcumb-title'
                                            )
                                        );
                                    } else {
                                        echo kars_heading_tag(
                                            array(
                                                "tag"   => esc_attr( $kars_page_title_tag ),
                                                "text"  => esc_html( kars_meta('custom_page_title') ),
                                                'class' => 'breadcumb-title'
                                            )
                                        );
                                    }

                                }
                                if( defined('CMB2_LOADED') || class_exists('ReduxFramework') ) {

                                    if( kars_meta('page_breadcrumb_settings') == 'page' ) {
                                        $kars_breadcrumb_switcher = kars_meta('page_breadcrumb_trigger');
                                    } else {
                                        $kars_breadcrumb_switcher = kars_opt('kars_enable_breadcrumb');
                                    }

                                } else {
                                    $kars_breadcrumb_switcher = '1';
                                }

                                if( $kars_breadcrumb_switcher == '1' && (  is_page() || is_page_template( 'template-builder.php' ) )) {
                                        kars_breadcrumbs(
                                            array(
                                                'breadcrumbs_classes' => '',
                                            )
                                        );
                                }
                            echo '</div>';
                        echo '</div>';
                    echo '</div>';
                echo '</div>';

            echo '</div>';
            echo '<!-- End of Page title -->';
            
        }
    } else {
        echo '<!-- Page title 3 -->';
         if( class_exists( 'ReduxFramework' ) ){
            $ex_class = '';
            if (class_exists( 'woocommerce' ) && is_shop()){
            $breadcumb_bg_class = 'custom-woo-class';
            }elseif(is_404()){
                $breadcumb_bg_class = 'custom-error-class';
            }elseif(is_search()){
                $breadcumb_bg_class = 'custom-search-class';
            }elseif(is_archive()){
                $breadcumb_bg_class = 'custom-archive-class';
            }else{
                $breadcumb_bg_class = '';
            }
        }else{
            $breadcumb_bg_class = ''; 
            $ex_class = ' th-breadcumb';     
        }

        $blog_page_title = kars_opt('kars_breadcrumb_bp_title') ? kars_opt('kars_breadcrumb_bp_title') : 'Latest News';
        $search_page_title = kars_opt('kars_breadcrumb_sr_title') ? kars_opt('kars_breadcrumb_sr_title') : 'Search Result';
        $error_page_title = kars_opt('kars_breadcrumb_er_title') ? kars_opt('kars_breadcrumb_er_title') : 'Error Page';

            
        echo '<div class="breadcumb-wrapper '. esc_attr($breadcumb_bg_class . $ex_class).'" data-overlay="black" data-opacity="3">'; 
            echo '<div class="container">';
                echo '<div class="row justify-content-left">';
                    echo '<div class="col-xl-9">';
                        echo '<div class="breadcumb-content">';
                            if( class_exists( 'ReduxFramework' )  ){
                                $kars_page_title_switcher  = kars_opt('kars_page_title_switcher');
                            }else{
                                $kars_page_title_switcher = '1';
                            }

                            if( $kars_page_title_switcher ){
                                if( class_exists( 'ReduxFramework' ) ){
                                    $kars_page_title_tag    = kars_opt('kars_page_title_tag');
                                }else{
                                    $kars_page_title_tag    = 'h1';
                                }
                                if( class_exists('woocommerce') && is_shop() ) {
                                    echo kars_heading_tag(
                                        array(
                                            "tag"   => esc_attr( $kars_page_title_tag ),
                                            "text"  => wp_kses( woocommerce_page_title( false ), $allowhtml ),
                                            'class' => 'breadcumb-title'
                                        )
                                    );
                                }elseif ( is_archive() ){
                                    echo kars_heading_tag(
                                        array(
                                            "tag"   => esc_attr( $kars_page_title_tag ),
                                            "text"  => wp_kses( get_the_archive_title(), $allowhtml ),
                                            'class' => 'breadcumb-title'
                                        )
                                    );
                                }elseif ( is_home() ){
                                    $kars_blog_page_title_setting = kars_opt('kars_blog_page_title_setting');
                                    $kars_blog_page_title_switcher = kars_opt('kars_blog_page_title_switcher');
                                    $kars_blog_page_custom_title = kars_opt('kars_blog_page_custom_title');
                                    if( class_exists('ReduxFramework') ){
                                        if( $kars_blog_page_title_switcher ){
                                            echo kars_heading_tag(
                                                array(
                                                    "tag"   => esc_attr( $kars_page_title_tag ),
                                                    "text"  => !empty( $kars_blog_page_custom_title ) && $kars_blog_page_title_setting == 'custom' ? esc_html( $kars_blog_page_custom_title) : $blog_page_title,
                                                    'class' => 'breadcumb-title'
                                                )
                                            );
                                        }
                                    }else{
                                        echo kars_heading_tag(
                                            array(
                                                "tag"   => "h1",
                                                "text"  => $blog_page_title,
                                                'class' => 'breadcumb-title',
                                            )
                                        );
                                    }
                                }elseif( is_search() ){
                                    echo kars_heading_tag(
                                        array(
                                            "tag"   => esc_attr( $kars_page_title_tag ),
                                            "text"  => $search_page_title,
                                            'class' => 'breadcumb-title'
                                        )
                                    );
                                }elseif( is_404() ){
                                    echo kars_heading_tag(
                                        array(
                                            "tag"   => esc_attr( $kars_page_title_tag ),
                                            "text"  => $error_page_title,
                                            'class' => 'breadcumb-title'
                                        )
                                    );
                                }elseif( is_singular( 'product' ) ){
                                    $posttitle_position  = kars_opt('kars_product_details_title_position');
                                    $postTitlePos = false;
                                    if( class_exists( 'ReduxFramework' ) ){
                                        if( $posttitle_position && $posttitle_position != 'header' ){
                                            $postTitlePos = true;
                                        }
                                    }else{
                                        $postTitlePos = false;
                                    }

                                    if( $postTitlePos != true ){
                                        echo kars_heading_tag(
                                            array(
                                                "tag"   => esc_attr( $kars_page_title_tag ),
                                                "text"  => wp_kses( get_the_title( ), $allowhtml ),
                                                'class' => 'breadcumb-title'
                                            )
                                        );
                                    } else {
                                        if( class_exists( 'ReduxFramework' ) ){
                                            $kars_post_details_custom_title  = kars_opt('kars_product_details_custom_title');
                                        }else{
                                            $kars_post_details_custom_title = __( 'Shop Details','kars' );
                                        }

                                        if( !empty( $kars_post_details_custom_title ) ) {
                                            echo kars_heading_tag(
                                                array(
                                                    "tag"   => esc_attr( $kars_page_title_tag ),
                                                    "text"  => wp_kses( $kars_post_details_custom_title, $allowhtml ),
                                                    'class' => 'breadcumb-title'
                                                )
                                            );
                                        }
                                    }
                                }else{
                                    $posttitle_position  = kars_opt('kars_post_details_title_position');
                                    $postTitlePos = false;
                                    if( is_single() ){
                                        if( class_exists( 'ReduxFramework' ) ){
                                            if( $posttitle_position && $posttitle_position != 'header' ){
                                                $postTitlePos = true;
                                            }
                                        }else{
                                            $postTitlePos = false;
                                        }
                                    }
                                    if( is_singular( 'product' ) ){
                                        $posttitle_position  = kars_opt('kars_product_details_title_position');
                                        $postTitlePos = false;
                                        if( class_exists( 'ReduxFramework' ) ){
                                            if( $posttitle_position && $posttitle_position != 'header' ){
                                                $postTitlePos = true;
                                            }
                                        }else{
                                            $postTitlePos = false;
                                        }
                                    }

                                    if( $postTitlePos != true ){
                                        echo kars_heading_tag(
                                            array(
                                                "tag"   => esc_attr( $kars_page_title_tag ),
                                                "text"  => wp_kses( get_the_title( ), $allowhtml ),
                                                'class' => 'breadcumb-title'
                                            )
                                        );
                                    } else {
                                        if( class_exists( 'ReduxFramework' ) ){
                                            $kars_post_details_custom_title  = kars_opt('kars_post_details_custom_title');
                                        }else{
                                            $kars_post_details_custom_title = __( 'Blog Details','kars' );
                                        }

                                        if( !empty( $kars_post_details_custom_title ) ) {
                                            echo kars_heading_tag(
                                                array(
                                                    "tag"   => esc_attr( $kars_page_title_tag ),
                                                    "text"  => wp_kses( $kars_post_details_custom_title, $allowhtml ),
                                                    'class' => 'breadcumb-title'
                                                )
                                            );
                                        }
                                    }
                                }
                            }
                            if( class_exists('ReduxFramework') ) {
                                $kars_breadcrumb_switcher = kars_opt( 'kars_enable_breadcrumb' );
                            } else {
                                $kars_breadcrumb_switcher = '1';
                            }
                            if( $kars_breadcrumb_switcher == '1' ) {
                                if(kars_breadcrumbs()){
                                echo '<div>';
                                    kars_breadcrumbs(
                                        array(
                                            'breadcrumbs_classes' => 'nav',
                                        )
                                    );
                                echo '</div>';
                                }
                            }
                        echo '</div>';
                    echo '</div>';
                echo '</div>';
            echo '</div>';

        echo '</div>';
        echo '<!-- End of Page title -->';
    }

