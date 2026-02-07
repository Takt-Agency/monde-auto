<?php
/**
 * @author  wpWax
 * @since   6.6
 * @version 6.7
 */

use Directorist\Directorist_Single_Listing;
use Directorist\Helper;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$listing = Directorist_Single_Listing::instance();

$disable_single_listing = get_directorist_option( 'disable_single_listing') ? true : false;

get_header( 'directorist' );
?>

<div class="directorist-single th-inventory-wrapper inventory-details space <?php Helper::directorist_container(); ?>">
    <?php 

        if ( ! $listing->single_page_enabled() ) {
    	    Helper::get_template( 'single-contents' );
        }

	

    if ( ! $disable_single_listing ) { 
        if ( $listing->single_page_enabled() ) { 
            the_content();

            
        }
    }
    ?>
</div>

<?php
get_footer( 'directorist' );
