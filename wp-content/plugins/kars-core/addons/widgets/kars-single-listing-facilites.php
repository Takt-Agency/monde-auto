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
class kars_Single_Facilites extends Widget_Base {

	public function get_name() {
		return 'karssinglefacilities';
	}
	public function get_title() {
		return __( 'Listing Single Features', 'kars' );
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
				'label'		 	=> __( 'Features', 'kars' ),
				'tab' 			=> Controls_Manager::TAB_CONTENT,
				
			]
        );

		kars_select_field( $this, 'layout_style', 'Layout Style', [ 'Style One' ] );

		kars_general_fields( $this, 'title', 'Title', 'TEXTAREA2', 'Title', ['1'] );

		$repeater = new Repeater();

		kars_general_fields($repeater, 'label', 'Label', 'TEXTAREA2', 'Body');
		kars_general_fields($repeater, 'features', 'Features', 'WYSIWYG', 'Sedan');

		
		$this->add_control(
			'v_features',
			[
				'label' 		=> __( 'Features', 'kars' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'label' 	=> __( 'Interior', 'kars' ),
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
		kars_common_style_fields( $this, '13', 'Label', '{{WRAPPER}} .box-title', ['1'] );
		kars_common_style_fields( $this, '14', 'Value', '{{WRAPPER}} .checklist', ['1'] );



	}

	protected function render() {

        $settings = $this->get_settings_for_display();

        echo '<div class="vehicle-features-wrap">';
            if( !empty( $settings['title'] ) ){
	            echo '<h5 class="title">'.esc_html( $settings['title'] ).'</h5>';
	        }
            echo '<div class="sing-invent-features-body">';

                foreach( $settings['v_features'] as $data ){
	                echo '<div class="sing-invent-features-item">';
	                	if(!empty($data['label'])){
		                    echo '<h4 class="box-title">'.esc_html($data['label']).'</h4>';
		                }
		                if(!empty( $data['features'] )){
		                    echo '<div class="checklist vehicle-features">';
		                    	echo wp_kses_post( $data['features'] );
		                    echo '</div>';
		                }
	                echo '</div>';
	            }
                

            echo '</div>';
        echo '</div>';
	}
}