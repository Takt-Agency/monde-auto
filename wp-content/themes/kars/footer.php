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
    *
    * Hook for Footer Content
    *
    * Hook kars_footer_content
    *
    * @Hooked kars_footer_content_cb 10
    *
    */
    do_action( 'kars_footer_content' );


    /**
    *
    * Hook for Back to Top Button
    *
    * Hook kars_back_to_top
    *
    * @Hooked kars_back_to_top_cb 10
    *
    */
    do_action( 'kars_back_to_top' );

    /**
    *
    * kars grid lines
    *
    * Hook kars_grid_lines
    *
    * @Hooked kars_grid_lines_cb 10
    *
    */
    do_action( 'kars_grid_lines' );

    wp_footer();
    ?>
</body>
</html>