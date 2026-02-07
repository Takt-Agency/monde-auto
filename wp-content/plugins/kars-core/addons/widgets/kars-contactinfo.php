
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
 * Contact Info Widget .
 *
 */
class Kars_Contact_Info extends Widget_Base {

	public function get_name() {
		return 'karscontactinfo';
	}
	public function get_title() {
		return __( 'Contact Info', 'kars' );
	}
	public function get_icon() {
		return 'th-icon';
    }
	public function get_categories() {
		return [ 'kars' ];
	}

	protected function register_controls() { 

		$this->start_controls_section(
			'title_section',
			[
				'label' 	=> __( 'Contact Info', 'kars' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );

		kars_select_field( $this, 'layout_style', 'Layout Style',[ 'Style One' ] );

		$repeater2 = new Repeater();

		kars_general_fields( $repeater2, 'icon', 'Icon Class', 'TEXT', '#' );
		kars_general_fields( $repeater2, 'label', 'Label', 'TEXT', 'Address' );
		kars_general_fields( $repeater2, 'info', 'Informations', 'WYSIWYG', 'Address' );

		

		$this->add_control(
			'slides2',
			[
				'label' 		=> __( 'Slides', 'kars' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater2->get_controls(),
				'default' 		=> [
					[
						'client_image'	=> Utils::get_placeholder_image_src(),
					],
				],
				'title_field' 	=> '{{{ label }}}',
				'condition'		=> [ 
					'layout_style' => [ '1'],
				],
				
			]
		);
		
		
		


        $this->end_controls_section();

        //---------------------------------------

		//-------Description Style-------
		kars_common_style_fields( $this, 'label', 'Info Title', '{{WRAPPER}} .title', ['1'] );
		kars_common_style_fields( $this, 'desc3', 'Info', '{{WRAPPER}} .media-body',['1'],'--body-color' );

		
	}

	protected function render() {

        $settings = $this->get_settings_for_display(); 

			
		if( $settings['layout_style'] == '1' ){

			echo '<div class="row gy-4 justify-content-center">';
				foreach( $settings['slides2'] as $data ){
	                echo '<div class="col-xl-4 col-lg-6 contact-feature-wrap">';
	                    echo '<div class="contact-feature">';
	                        echo '<div class="contact-feature-icon">';
	                            if($data['icon']){
				                	echo wp_kses_post( $data['icon'] );
				                } 
	                        echo '</div>';
	                        echo '<div class="media-body">';
	                        	if($data['label']){
		                            echo '<p class="contact-feature_label title">'.esc_html($data['label']).'</p>';
		                        }
		                        if($data['info']){

				                	echo wp_kses_post( $data['info'] );
				                } 
	                            
	                        echo '</div>';
	                    echo '</div>';
	                echo '</div>';
	            }
            echo '</div>';
		}
	}
}
