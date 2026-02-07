<?php
/**
 * @Packge     : Kars
 * @Version    : 1.0
 * @Author     : Themeholy
 * @Author URI : https://themeforest.net/user/themeholy
 *
 */

// Block direct access
if (!defined('ABSPATH')) {
    exit;
}
?>
<div id="page-<?php the_ID(); ?>" <?php post_class(); ?>>
	<?php 

	/**
	 * page content 
	 * Comments Template
	 * @Hook  kars_page_content
	 *
	 * @Hooked kars_page_content_cb
	 * 
	 *
	 */
	do_action( 'kars_page_content' );
	?>
</div>