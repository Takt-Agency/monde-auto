<?php
/**
 * @author  wpWax
 * @since   6.7
 * @version 8.0
 */

if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! empty( $data['images'] ) ) {
    $images = array_filter( $data['images'], function( $img ) {
        return ! empty( $img['src'] );
    });

    $image_count = count( $images );

    if ( $image_count === 1 ) {
        // Show single image as "thumb"
        $image = reset( $images );
        printf(
            '<div class="kars-listing-thumb"><img src="%1$s" alt="%2$s"></div>',
            esc_url( $image['src'] ),
            esc_attr( $image['alt'] )
        );
    } else {
        echo '<div class="slider-area directorist-slider arrow-wrap">';
		    echo '<div class="swiper th-slider has-shadow " id="bestPriceContentSlider2" data-slider-options=\'{"centeredSlides":false,"spaceBetween":24,"loop":true,"breakpoints":{"0":{"slidesPerView":1},"576":{"slidesPerView":"2"},"768":{"slidesPerView":"2"},"992":{"slidesPerView":"3"},"1200":{"slidesPerView":"3"}},"autoHeight":"true"}\'>';
		        echo '<div class="swiper-wrapper">';

		            
						foreach ( $images as $image ) {

							echo '<div class="swiper-slide">';

								echo '<div class="trending-search-car">';


								if ( empty( $image['src'] ) ) {
									continue;
								}
								printf(
								    '<div class="trending-search-car__img">
								        <img src="%1$s" alt="%2$s">
								        <a href="%1$s" class="icon-btn popup-image">
								            <i class="fas fa-arrow-up-right"></i>
								        </a>
								    </div>',
								    esc_url( $image['src'] ),
								    esc_attr( $image['alt'] )
								);

								echo '</div>';
							echo '</div>';
						}
					
		        echo '</div>';
		    echo '</div>';
		    echo '<button data-slider-prev="#bestPriceContentSlider2" class="slider-arrow slider-prev"><i class="far fa-arrow-left"></i></button>';
		    echo '<button data-slider-next="#bestPriceContentSlider2" class="slider-arrow slider-next"><i class="far fa-arrow-right"></i></button>';
		echo '</div>';

    }
}