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
    // Header
    get_header();

    /**
    * 
    * Hook for Blog Start Wrapper
    *
    * Hook kars_blog_start_wrap
    *
    * @Hooked kars_blog_start_wrap_cb 10
    *  
    */
    do_action( 'kars_blog_start_wrap' );

    /**
    * 
    * Hook for Blog Column Start Wrapper
    *
    * Hook kars_blog_col_start_wrap
    *
    * @Hooked kars_blog_col_start_wrap_cb 10
    *  
    */
    do_action( 'kars_blog_col_start_wrap' );

    /**
    * 
    * Hook for Blog Content
    *
    * Hook kars_blog_content
    *
    * @Hooked kars_blog_content_cb 10
    *  
    */
    do_action( 'kars_blog_content' );

    /**
    * 
    * Hook for Blog Pagination
    *
    * Hook kars_blog_pagination
    *
    * @Hooked kars_blog_pagination_cb 10
    *  
    */
    do_action( 'kars_blog_pagination' ); 

    /**
    * 
    * Hook for Blog Column End Wrapper
    *
    * Hook kars_blog_col_end_wrap
    *
    * @Hooked kars_blog_col_end_wrap_cb 10
    *  
    */
    do_action( 'kars_blog_col_end_wrap' ); 

    /**
    * 
    * Hook for Blog Sidebar
    *
    * Hook kars_blog_sidebar
    *
    * @Hooked kars_blog_sidebar_cb 10
    *  
    */
    do_action( 'kars_blog_sidebar' );     
        
    /**
    * 
    * Hook for Blog End Wrapper
    *
    * Hook kars_blog_end_wrap
    *
    * @Hooked kars_blog_end_wrap_cb 10
    *  
    */
    do_action( 'kars_blog_end_wrap' );

    //footer
    get_footer();