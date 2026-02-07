<?php
/**
 * @author  wpWax
 * @since   6.6
 * @version 7.0.4
 */

if ( ! defined( 'ABSPATH' ) ) exit;

$kars_listing_listed_title = kars_opt('kars_listing_listed_title');
?>

<h3 class="box-title"><?php echo wp_kses_post( $listings->loop_get_title() );?></h3>

<?php if( !empty( $data['show_tagline'] ) ) { ?>
    <p class="box-text">
        <?php if ( !empty( $kars_listing_listed_title ) ) { ?>
            <span><?php echo esc_html( $kars_listing_listed_title ); ?></span>
        <?php } ?>
        <a href="<?php echo esc_url( $listings->loop['author_link'] ); ?>">
            <?php echo esc_html( $listings->loop['author_full_name'] ); ?>
        </a>
    </p>
<?php } ?>
