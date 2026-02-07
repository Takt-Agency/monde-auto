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
class kars_Single_Feature extends Widget_Base {

	public function get_name() {
		return 'karssinglefeature';
	}
	public function get_title() {
		return __( 'Listing Single Overview', 'kars' );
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
				'label'		 	=> __( 'Overview', 'kars' ),
				'tab' 			=> Controls_Manager::TAB_CONTENT,
				
			]
        );

		kars_select_field( $this, 'layout_style', 'Layout Style', [ 'Style One' ] );

		kars_general_fields( $this, 'title', 'Title', 'TEXTAREA2', 'Title', ['1'] );

		$repeater = new Repeater();

		kars_media_fields($repeater, 'image', 'Icon Image');
		kars_general_fields($repeater, 'label', 'Label', 'TEXTAREA2', 'Body');
		kars_general_fields($repeater, 'title', 'Title', 'TEXTAREA2', 'Sedan');

		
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

		kars_common_style_fields( $this, '12', 'Title', '{{WRAPPER}} .title', ['1'] );
		kars_common_style_fields( $this, '13', 'Label', '{{WRAPPER}} .label_1', ['1'] );
		kars_common_style_fields( $this, '14', 'Value', '{{WRAPPER}} .right', ['1'], '--body-color' );


		// //------Button Style-------
		// kars_button_style_fields( $this, '16', 'Button Styling', '{{WRAPPER}} .th_btn' );

	}

	protected function render() {

        $settings = $this->get_settings_for_display();

			
    	echo '<div class="vehicle-overview-wrap">';
    		if( !empty( $settings['title'] ) ){
	            echo '<h5 class="title">'.esc_html( $settings['title'] ).'</h5>';
	        }
            echo '<div class="vehicle-overview-body">';

                foreach( $settings['features'] as $data ){
	                echo '<div class="overview-item">';
	                    echo '<div class="left">';
	                        if(!empty($data['image']['url'])){
			                    echo '<div class="icon">';
			                        echo kars_img_tag( array(
										'url'   => esc_url( $data['image']['url'] ),
									));
			                    echo '</div>';
			                }
	                        if(!empty($data['label'])){
		                        echo '<p class="label_1">'.esc_html($data['label']).'</p>';
		                    }
	                    echo '</div>';
	                    if(!empty($data['title'])){
		                    echo '<div class="right"><p>'.esc_html($data['title']).'</p></div>';
		                }
	                echo '</div>';
	            }
            echo '</div>';
        echo '</div>';

	}
}