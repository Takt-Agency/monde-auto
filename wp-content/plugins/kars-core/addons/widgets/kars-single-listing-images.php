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
class kars_Single_Listing_images extends Widget_Base {

	public function get_name() {
		return 'karssingleimages';
	}
	public function get_title() {
		return __( 'Listing Single Images', 'kars' );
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
				'label'		 	=> __( 'Listing Images', 'kars' ),
				'tab' 			=> Controls_Manager::TAB_CONTENT,
				
			]
        );

		kars_select_field( $this, 'layout_style', 'Layout Style', [ 'Style One' ] );

		kars_general_fields( $this, 'title', 'Image Label', 'TEXTAREA2', 'View All Image', ['1'] );


		$repeater = new Repeater();
		kars_media_fields($repeater, 'image', 'Icon Image');
		
		$this->add_control(
			'features',
			[
				'label' 		=> __( 'images', 'kars' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'condition'	=> [
					'layout_style' => ['1']
				]
			]
		);


        $this->end_controls_section();

	}

	protected function render() {

        $settings = $this->get_settings_for_display();

        echo '<div class="th-container">';
            echo '<div class="single-inventory-wrapper">';
            	$i = 0;
            	foreach( $settings['features'] as $data ){
            		$i++;

            		$active_class = $i == 3 ? 'active' : '';

            		if(!empty($data['image']['url'])){
		                echo '<div class="single-inventory-item '.esc_attr( $active_class ).'" data-bg-src="'.esc_url( $data['image']['url'] ).'">';
		                    echo '<div class="single-inventory-img">';
		                        echo '<div class="single-inventory-item-content">';
		                            echo '<a href="'.esc_url( $data['image']['url'] ).'" class="simple-icon-btn popup-image"><i class="fa-regular fa-image"></i> '.esc_html( $settings['title'] ).'</a>';
		                        echo '</div>';
		                    echo '</div>';
		                echo '</div>';
		            }
	            }
            echo '</div>';
        echo '</div>';
	}
}