<?php
/**
 * @author  wpWax
 * @since   6.6
 * @version 8.0
 */

use \Directorist\Helper;

if ( ! defined( 'ABSPATH' ) ) exit;
$id = get_the_ID();

$loop_fields = $listings->loop['list_fields']['template_data']['list_view_with_thumbnail'];

if( class_exists('ReduxFramework') ) {
    $kars_listing_archive     =  kars_opt('kars_listing_archive');
} else {
    $kars_listing_archive     = '0';
}



	if( $kars_listing_archive == 'default' ){ ?>

		<article class="directorist-listing-single directorist-listing-single--bg directorist-listing-list directorist-listing-has-thumb kars-common-list-layout <?php echo esc_attr( $listings->loop_wrapper_class() ); ?>">

			<div class="directorist-listing-single__thumb">
				<?php $listings->loop_thumb_card_template(); ?>
				<div class="directorist-thumb-top-right"><?php $listings->render_loop_fields($loop_fields['thumbnail']['top_right']); ?></div>
			</div>

			<section class="directorist-listing-single__content">

				<div class="directorist-listing-single__info">
					<div class="directorist-listing-single__info__top-right">
						<header class="directorist-listing-single__info__top">
							<?php $listings->render_loop_fields( $loop_fields['body']['top'], 'div', 'div' ); ?>
						</header>
						<div class="directorist-listing-single__info__right">
							<div class="directorist-listing-single__action">
								<?php $listings->render_loop_fields($loop_fields['body']['right']); ?>
							</div>
						</div>
					</div>
					<ul class="directorist-listing-single__info__list">
						<?php $listings->render_loop_fields($loop_fields['body']['bottom'], 'li', 'li'); ?>
					</ul>

					<?php if ( ! empty( $loop_fields['body']['excerpt'] ) ) : ?>
						<?php $listings->render_loop_fields( $loop_fields['body']['excerpt'] ) ?>
					<?php endif; ?>
				</div>

				<footer class="directorist-listing-single__meta">
					<div class="directorist-listing-single__meta__left"><?php $listings->render_loop_fields($loop_fields['footer']['left']); ?></div>
					<div class="directorist-listing-single__meta__right"><?php $listings->render_loop_fields($loop_fields['footer']['right']); ?></div>
				</footer>

			</section>
			<footer class="directorist-listing-single__mobile-view-meta">
				<div class="directorist-listing-single__meta">
					<div class="directorist-listing-single__meta__left"><?php $listings->render_loop_fields($loop_fields['footer']['left']); ?></div>
					<div class="directorist-listing-single__meta__right"><?php $listings->render_loop_fields($loop_fields['footer']['right']); ?></div>
				</div>
			</footer>
		</article>
	<?php
	}else{ ?>
		<article class="directorist-listing-single directorist-listing-single--bg directorist-listing-list directorist-listing-has-thumb feature-list-1 list kars-custom-list-layout <?php echo esc_attr( $listings->loop_wrapper_class() ); ?>">

		
                <div class="directorist-listing-single__thumb">
					<?php $listings->loop_thumb_card_template(); ?>
					<div class="directorist-thumb-top-right"><?php $listings->render_loop_fields($loop_fields['thumbnail']['top_right']); ?></div>
				</div>
            
            <div class="car-content">
                <div class="media-body">
                    <header class="directorist-listing-single__info__top">
						<?php $listings->render_loop_fields( $loop_fields['body']['top'], 'div', 'div' ); ?>
					</header>
                </div>

                <ul class="car-feature">
					<?php $listings->render_loop_fields($loop_fields['body']['bottom'], '', ''); ?>
				</ul>
                <div class="car-bottom">
                	<?php
		                if ('range' === Helper::pricing_type($id)) {
		                    Helper::price_range_template($id);
		                } elseif (!$listings->is_disable_price) {
		                    Helper::price_template($id);
		                }

	                	$button_text = kars_opt('kars_listing_readmore') ? kars_opt('kars_listing_readmore') : 'Details';
	                 ?>
                    <a class="th-btn sm style3" href="<?php the_permalink(); ?>"><?php echo esc_html($button_text); ?> <i class="fas fa-arrow-up-right"></i></a>
                </div>
            </div>
        </article>



	<?php
	}