<?php
use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Utils;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Group_Control_Box_Shadow;
use \Elementor\Group_Control_Border;
use \Elementor\Repeater;


/**
 *
 * Info Box Widget .
 *
 */
class kars_Listing_Grid extends Widget_Base {

	public function get_name() {
		return 'karslistinggrid';
	}
	public function get_title() {
		return __( 'Listing Grid', 'kars' );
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
				'label'		 	=> __( 'Listing Grid', 'kars' ),
				'tab' 			=> Controls_Manager::TAB_CONTENT,
				
			]
        );

		kars_select_field( $this, 'layout_style', 'Layout Style', [ 'Style One' ] );

		kars_general_fields( $this, 's_title', 'Title', 'TEXTAREA2', 'Title', ['1'] );
		kars_general_fields( $this, 'desc', 'Description', 'TEXTAREA', 'Title', ['1'] );
		kars_general_fields( $this, 'btn', 'Button Text', 'TEXTAREA2', 'View Details', ['1'] );



		$repeater = new Repeater();
		kars_media_fields($repeater, 'image', 'Listing Image');
		kars_general_fields($repeater, 'title', 'Title', 'TEXTAREA2', 'Sedan');
		kars_general_fields($repeater, 'listed_by', 'listed by', 'TEXTAREA2', 'Sedan');
		kars_general_fields($repeater, 'feature', 'Features', 'WYSIWYG', 'Sedan');
		kars_general_fields($repeater, 'price', 'Price', 'TEXT', 'Sedan');
		kars_general_fields($repeater, 'url', 'URL', 'TEXT', 'Sedan');

		
		$this->add_control(
			'listing',
			[
				'label' 		=> __( 'Listing', 'kars' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'title' 	=> __( '120cc', 'kars' ),
					],
				],
			]
		);








        $this->end_controls_section();

        //---------------------------------------
		kars_common_style_fields( $this, '14', 'Title', '{{WRAPPER}} .box-title', ['1'], '--title-color' );
		kars_common_style_fields( $this, '15', 'Price', '{{WRAPPER}} .car-bottom', ['1'], '--theme-color' );


		// //------Button Style-------
		kars_button_style_fields( $this, '16', 'Button Styling', '{{WRAPPER}} .th_btn' );

	}

	protected function render() {

        $settings = $this->get_settings_for_display();


    	echo '<div class="row gy-30 justify-content-center">';
        	foreach( $settings['listing'] as $data ){
                echo '<div class="col-xl-3 col-lg-4 col-sm-6">';
                    echo '<div class="feature-list-1 style-2">';
                    	if(!empty($data['image']['url'])){
                            echo '<div class="box-icon">';
                                echo kars_img_tag( array(
									'url'   => esc_url( $data['image']['url'] ),
								));
                            echo '</div>';
                        }
                        echo '<div class="car-content">';
                            echo '<div class="media-body">';
                            	if(!empty( $data['title'] )){
                                    echo '<h3 class="box-title"> <a href="'.esc_url( $data['url'] ).'">'.esc_html( $data['title'] ).'</a></h3>';
                                }
                                if(!empty( $data['listed_by'] )){
                                    echo '<p class="box-text">'.wp_kses_post( $data['listed_by'] ).'</p>';
                                }
                            echo '</div>';

                            if(!empty( $data['feature'] )){
                                echo '<div class="car-feature extra-style">';
                               		echo wp_kses_post( $data['feature'] );
                                echo '</div>';
                            }
                            echo '<div class="car-bottom">';
                            	if(!empty( $data['price'] )){
                                    echo '<h6 class="box-title">'.esc_html( $data['price'] ).'</h6>';
                                }
                                if(!empty( $settings['btn'] )){
                                    echo '<a class="th-btn sm style3 pillth_btn" href="'.esc_url( $data['url'] ).'">'.esc_html( $settings['btn'] ).' <i class="fas fa-arrow-up-right"></i></a>';
                                }
                            echo '</div>';
                        echo '</div>';
                    echo '</div>';
                echo '</div>';
            }
        echo '</div>';

	}
}