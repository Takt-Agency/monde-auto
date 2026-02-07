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

    kars_setPostViews( get_the_ID() );

    ?>
    <div <?php post_class(); ?>>
    <?php
        if( class_exists('ReduxFramework') ) {
            $kars_post_details_title_position = kars_opt('kars_post_details_title_position');
        } else {
            $kars_post_details_title_position = 'header';
        }

        $allowhtml = array(
            'p'         => array(
                'class'     => array()
            ),
            'span'      => array(),
            'a'         => array(
                'href'      => array(),
                'title'     => array()
            ),
            'br'        => array(),
            'em'        => array(),
            'strong'    => array(),
            'b'         => array(),
        );
        // Blog Post Thumbnail
        do_action( 'kars_blog_post_thumb' );
        
        echo '<div class="blog-content">';
            // Blog Post Meta
            do_action( 'kars_blog_post_meta' );

            if( $kars_post_details_title_position != 'header' ) {
                echo '<h2 class="blog-title">'.wp_kses( get_the_title(), $allowhtml ).'</h2>';
            }

            if( get_the_content() ){

                the_content();
                // Link Pages
                kars_link_pages();
            }  

            if( class_exists('ReduxFramework') ) {
                $kars_post_details_share_options = kars_opt('kars_post_details_share_options');
                $kars_display_post_tags = kars_opt('kars_display_post_tags');
                $kars_author_options = kars_opt('kars_post_details_author_desc_trigger');
            } else {
                $kars_post_details_share_options = false;
                $kars_display_post_tags = false;
                $kars_author_options = false;
            }
            
            $kars_post_tag = get_the_tags();
            
            if( ! empty( $kars_display_post_tags ) || ( ! empty($kars_post_details_share_options )) ){
                echo '<div class="share-links clearfix">';
                    echo '<div class="row justify-content-between">';
                        if( is_array( $kars_post_tag ) && ! empty( $kars_post_tag ) ){
                            if( count( $kars_post_tag ) > 1 ){
                                $tag_text = __( 'Tags:', 'kars' );
                            }else{
                                $tag_text = __( 'Tag:', 'kars' );
                            }
                            if($kars_display_post_tags){
                                echo '<div class="col-md-auto">';
                                    echo '<span class="share-links-title">'.esc_html($tag_text).'</span>';
                                    echo '<div class="tagcloud">';
                                        foreach( $kars_post_tag as $tags ){
                                            echo '<a href="'.esc_url( get_tag_link( $tags->term_id ) ).'">'.esc_html( $tags->name ).'</a>';
                                        }
                                    echo '</div>';
                                echo '</div>';
                            }
                        }
    
                        /**
                        *
                        * Hook for Blog Details Share Options
                        *
                        * Hook kars_blog_details_share_options
                        *
                        * @Hooked kars_blog_details_share_options_cb 10
                        *
                        */
                        do_action( 'kars_blog_details_share_options' );
    
                    echo '</div>';
    
                echo '</div>';    
            }  
        
        echo '</div>';

    echo '</div>'; 

        /**
        *
        * Hook for Post Navigation
        *
        * Hook kars_blog_details_post_navigation
        *
        * @Hooked kars_blog_details_post_navigation_cb 10
        *
        */
        do_action( 'kars_blog_details_post_navigation' );

        /**
        *
        * Hook for Blog Authro Bio
        *
        * Hook kars_blog_details_author_bio
        *
        * @Hooked kars_blog_details_author_bio_cb 10
        *
        */
        do_action( 'kars_blog_details_author_bio' );

        /**
        *
        * Hook for Blog Details Comments
        *
        * Hook kars_blog_details_comments
        *
        * @Hooked kars_blog_details_comments_cb 10
        *
        */
        do_action( 'kars_blog_details_comments' );
