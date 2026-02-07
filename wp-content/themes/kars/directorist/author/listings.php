<?php
/**
 * @author  wpWax
 * @since   6.6
 * @version 8.0
 */

use \Directorist\Helper;

if ( ! defined( 'ABSPATH' ) ) exit;

	$kars_display_available_listing     =  kars_opt('kars_display_available_listing');


	if( $kars_display_available_listing  ){

		$kars_author_listing_title     =  kars_opt('kars_author_listing_title');
		$kars_display_available_listing_filter     =  kars_opt('kars_display_available_listing_filter');


	?>


		<header class="directorist-author-listing-top">
			<?php

			if( $kars_author_listing_title ){
				echo '<h5 class="">'.esc_html( $kars_author_listing_title ).'</h5>';
			}


			if( $kars_display_available_listing_filter ){

				$kars_author_listing_filter_title     =  kars_opt('kars_author_listing_filter_title');


				 ?>
				<div class="directorist-author-listing-top__filter">
					<div class="directorist-author-listing-type">
						<?php $author->archive_type( $author ); ?>
					</div>

					<div class="directorist-dropdown directorist-dropdown-js directorist-author-listing-top__dropdown directorist-dropdown-update-js">

						<button class="directorist-dropdown__toggle directorist-dropdown__toggle-js directorist-toggle-has-icon directorist-btn" id="directorist-dropdown-menu-link"><?php echo esc_html( $kars_author_listing_filter_title ) ?> <span class="atbd_drop-caret"></span></button>

						<div class="directorist-dropdown__links directorist-dropdown__links-js">

							<?php
							foreach ($author->get_listing_categories() as $category) {
								$active_class = ( isset($_GET['category']) && ($category->slug == $_GET['category']) ) ? 'active' : '';
								$link = directorist_add_query_args_with_no_pagination( [ 'category' => $category->slug ] );
								printf( '<a class="directorist-dropdown__links__single %s" href="%s">%s</a>', esc_attr( $active_class ), esc_url( $link ), esc_html( $category->name ) );
							}
							?>

						</div>

					</div>

				</div>
			<?php } ?>

		</header>

		<?php do_action( 'directorist_author_listings_before_loop' ); ?>
		<section class="directorist-author-listing-content">

			<div class="<?php Helper::directorist_row(); ?>">

				<?php foreach ( $listings->post_ids() as $listing_id ):

					$column     =  kars_opt('kars_author_listing_filter_column');

					?>

					<div class="<?php echo esc_attr( 'directorist-col-'.$column.'' ) ?>">
						<?php $listings->loop_template( 'grid', $listing_id ); ?>
					</div>

				<?php endforeach; ?>

			</div>

			<?php
			if ( $author->listing_pagination_enabled() ) {
				$listings->pagination();
			}
			?>

		</section>
	<?php } ?>