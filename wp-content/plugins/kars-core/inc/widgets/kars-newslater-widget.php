<?php
/**
 * @version  1.1
 * @package  kars
 *
 */

/**************************************
*   Creating Newsletter Widget
***************************************/

class kars_newsletter_widget extends WP_Widget {
	function __construct() {
		parent::__construct(
    		// Base ID of your widget
    		'kars_newsletter_widget',
    		// Widget name will appear in UI
    		esc_html__( 'Kars :: Newsletter', 'kars' ),
    		// Widget description
    		array(
				'description' 	              => esc_html__( 'Add Newsletter', 'kars' ),
				'classname'		              => 'widget newsletter-widget',
                'customize_selective_refresh' => true,
			)
		);
	}

	// Display Widget on Frontend
	public function widget( $args, $instance ) {
		$title 			= !empty( $instance['title'] ) ? apply_filters( 'widget_title', $instance['title'] ) : '';
		$subtitle 		= !empty( $instance['subtitle'] ) ? esc_html( $instance['subtitle'] ) : '';
		$placeholder 	= !empty( $instance['placeholder'] ) ? esc_html( $instance['placeholder'] ) : '';

		echo $args['before_widget'];
		
		if ( !empty( $title ) ) {
			echo '<h3 class="widget_title">'.esc_html( $title ).'</h3>';
		}
		if ( !empty( $subtitle ) ) {
			echo '<p class="footer-text">'.esc_html( $subtitle ).'</p>';
		}

		echo '<form class="newsletter-form">';
			echo '<input class="form-control" type="email" placeholder="'.esc_attr( $placeholder ).'" required="">';
			echo '<button type="submit" class="th-btn style2">Subscribe</button>';
		echo '</form>';
		echo $args['after_widget'];
	}

	// Widget Backend Settings Form
	public function form( $instance ) {
		$title = !empty( $instance['title'] ) ? $instance['title'] : esc_html__( 'Subscribe Us', 'kars' );
		$subtitle = !empty( $instance['subtitle'] ) ? $instance['subtitle'] : esc_html__( 'Get the latest updates', 'kars' );
		$placeholder = !empty( $instance['placeholder'] ) ? $instance['placeholder'] : esc_html__( 'Your Email Address', 'kars' );

		?>
		<p>
			<label for="<?php echo $this->get_field_id( 'title' ); ?>"><?php _e( 'Title:' ,'kars'); ?></label>
			<input class="widefat" id="<?php echo $this->get_field_id( 'title' ); ?>" name="<?php echo $this->get_field_name( 'title' ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>" />
		</p>
		<p>
			<label for="<?php echo $this->get_field_id( 'subtitle' ); ?>"><?php _e( 'Subtitle:' ,'kars'); ?></label>
			<input class="widefat" id="<?php echo $this->get_field_id( 'subtitle' ); ?>" name="<?php echo $this->get_field_name( 'subtitle' ); ?>" type="text" value="<?php echo esc_attr( $subtitle ); ?>" />
		</p>
		<p>
			<label for="<?php echo $this->get_field_id( 'placeholder' ); ?>"><?php _e( 'Placeholder:' ,'kars' ); ?></label>
			<input class="widefat" id="<?php echo $this->get_field_id( 'placeholder' ); ?>" name="<?php echo $this->get_field_name( 'placeholder' ); ?>" type="text" value="<?php echo esc_attr( $placeholder ); ?>" />
		</p>
		<?php
	}

	// Save Widget Settings
	public function update( $new_instance, $old_instance ) {
		$instance = array();
		$instance['title'] = !empty( $new_instance['title'] ) ? strip_tags( $new_instance['title'] ) : '';
		$instance['subtitle'] = !empty( $new_instance['subtitle'] ) ? strip_tags( $new_instance['subtitle'] ) : '';
		$instance['placeholder'] = !empty( $new_instance['placeholder'] ) ? strip_tags( $new_instance['placeholder'] ) : '';
		return $instance;
	}
}

// Register and load the widget
function kars_newsletter_load_widget() {
	register_widget( 'kars_newsletter_widget' );
}
add_action( 'widgets_init', 'kars_newsletter_load_widget' );