<?php
/**
 * @author  wpWax
 * @since   6.6
 * @version 7.0.5.2
 */

if ( ! defined( 'ABSPATH' ) ) exit;

$value = $listing->get_custom_field_value( 'checkbox', $data );

?>

<div class="directorist-single-info directorist-single-info-checkbox">
	<div class="directorist-single-info__value checklist vehicle-features">
	    <ul>
	        <?php 
	        if (!empty($value)) {
	            $features = explode(',', $value);
	            foreach ($features as $feature) {
	                echo '<li><i class="fa-solid fa-circle-check"></i>' . esc_html(trim($feature)) . '</li>';
	            }
	        }
	        ?>
	    </ul>
	</div>
</div>

