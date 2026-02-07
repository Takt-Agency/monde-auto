<?php
use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Utils;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Group_Control_Box_Shadow;
use \Elementor\Group_Control_Border;
use \Elementor\Repeater;


// use \Directorist\Helper;

// use Directorist\Directorist_Single_Listing;

/**
 *
 * Info Box Widget .
 *
 */
class kars_Single_Title extends Widget_Base {

	public function get_name() {
		return 'karssingletitle';
	}
	public function get_title() {
		return __( 'Listing Single Title', 'kars' );
	}
	public function get_icon() {
		return 'th-icon';
    }
	public function get_categories() {
		return [ 'kars_listing' ];
	}

	protected function register_controls() {

		 $this->start_controls_section(
			'section_title_section',
			[
				'label'		 	=> __( 'Title', 'kars' ),
				'tab' 			=> Controls_Manager::TAB_CONTENT,
				
			]
        );

		kars_select_field( $this, 'layout_style', 'Layout Style', [ 'Style One' ] );


		kars_general_fields( $this, 'title', 'Title', 'TEXTAREA2', 'Title', ['1'] );
		kars_general_fields( $this, 'price', 'Price', 'TEXTAREA2', 'Title', ['1'] );
		kars_general_fields( $this, 'listed_by', 'Owner Name', 'TEXTAREA', 'Title', ['1'] );



		$repeater = new Repeater();

		kars_media_fields($repeater, 'image', 'Icon Image');
		kars_general_fields($repeater, 'title', 'Title', 'TEXTAREA', 'Free Shipping');

		
		$this->add_control(
			'features',
			[
				'label' 		=> __( 'Features', 'kars' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'title' 	=> __( '120cc', 'kars' ),
					],
				],
				'condition'	=> [
					'layout_style' => ['1']
				]
			]
		);





        $this->end_controls_section();

        //---------------------------------------
			//Style Section Start
		//---------------------------------------

		kars_common_style_fields( $this, '12', 'Title', '{{WRAPPER}} .box-title', ['1'] );


		// //------Button Style-------
		// kars_button_style_fields( $this, '16', 'Button Styling', '{{WRAPPER}} .th_btn' );

	}

	protected function render() {

        $settings = $this->get_settings_for_display();

			
    	// $listing       = Directorist_Single_Listing::instance( get_the_ID() );
    	// $kars_listing_listed_title = kars_opt('kars_listing_listed_title');

		// echo esc_html( $listing->get_title() );


		echo '<div class="inventory-single-top">';
            echo '<div class="media-body">';
            	if( !empty( $settings['title'] ) ){
            		echo '<h2 class="box-title">'.esc_html( $settings['title'] ).'</h2>';
            	}
                if( !empty( $settings['listed_by'] ) ){
                    echo '<p class="box-text">'.wp_kses_post( $settings['listed_by'] ).'</p>';
                }
                if( !empty( $settings['price'] ) ){
	                echo '<h5 class="price-title">'.esc_html( $settings['price'] ).'</h5>';
	            }

            echo '</div>';

            echo '<ul class="car-feature">';
                foreach( $settings['features'] as $data ){
                    echo '<li>';
                        if(!empty($data['image']['url'])){
		                    echo '<div class="icon">';
		                        echo kars_img_tag( array(
									'url'   => esc_url( $data['image']['url'] ),
								));
		                    echo '</div>';
		                }
		                if(!empty($data['title'])){
	                        echo '<p>'.esc_html($data['title']).'</p>';
	                    }
                    echo '</li>';
                }
            echo '</ul>';
        echo '</div>';

	}
}