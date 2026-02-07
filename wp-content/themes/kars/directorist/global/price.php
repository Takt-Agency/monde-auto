<?php
/**
 * @author  wpWax
 * @since   6.6
 * @version 7.3.1
 */

use \Directorist\Helper;

if ( ! defined( 'ABSPATH' ) ) exit;
?>

<h6 class="box-title"><?php echo wp_kses_post( Helper::formatted_price( $price ) ); ?></h6>