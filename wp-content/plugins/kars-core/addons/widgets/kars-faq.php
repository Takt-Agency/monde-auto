<?php
use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Group_Control_Border;
use \Elementor\Utils;
use \Elementor\Repeater;
use \Elementor\Group_Control_Box_Shadow;
/**
 *
 * Faq Widget .
 *
 */
class kars_Faq extends Widget_Base {

	public function get_name() {
		return 'karsfaq';
	}
	public function get_title() {
		return __( 'Faq', 'kars' );
	}
	public function get_icon() {
		return 'th-icon';
    }
	public function get_categories() {
		return [ 'kars' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'faq_section',
			[
				'label'		 	=> __( 'Faq', 'kars' ),
				'tab' 			=> Controls_Manager::TAB_CONTENT,
			]
        );

		kars_select_field( $this, 'layout_style', 'Layout Style',[ 'Style One' ] );

		kars_general_fields($this, 'faq_id', 'Faq ID', 'TEXT2', '1' );
		kars_general_fields($this, 'active_id', 'Active Number', 'NUMBER', '1' );

        $repeater = new Repeater();

		kars_general_fields($repeater, 'faq_question', 'Faq Question', 'TEXTAREA', 'What Services Do You Offer?');
		kars_general_fields($repeater, 'faq_answer', 'Faq Answer', 'WYSIWYG', 'Ensuring safety on a construction site is crucial to protect workers');

		$this->add_control(
			'faq_repeater',
			[
				'label' 		=> __( 'Faq Lists', 'kars' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'faq_question'    => __( 'What Services Do You Offer?', 'kars' ),
					],
				],
			]
		);

        $this->end_controls_section();

        //---------------------------------------
			//Style Section Start
		//--------------------------------------- 

		//------Menu Bar Style-------
        $this->start_controls_section(
			'faq_styling',
			[
				'label'     => __( 'Faq Styling', 'kars' ),
				'tab'       => Controls_Manager::TAB_STYLE,
			]
        );

		kars_general_fields( $this, 'hr', 'Question Style', 'HEADING', '' );
		kars_color_fields( $this, 'title_color', 'Color', 'color', '{{WRAPPER}} .box-title' );
		kars_typography_fields( $this, 'title_font', 'Trpography', '{{WRAPPER}} .box-title' );
		kars_general_fields( $this, 'hr2', 'Answer Style', 'HEADING', '' );
		kars_color_fields( $this, 'contnet_color', 'Color', 'color', '{{WRAPPER}} .accordion-content, {{WRAPPER}} p' );
		kars_typography_fields( $this, 'contnet_font', 'Trpography', '{{WRAPPER}} .accordion-content, {{WRAPPER}} p' );

		$this->end_controls_section();

	}

	protected function render() {

	$settings = $this->get_settings_for_display();

		
		if($settings['layout_style'] == '1'){
			
			echo '<div class="accordion-bottom">';
				$x = 0;
				foreach( $settings['faq_repeater'] as $key => $single_data ){
					$unique_id = uniqid();
					$x++;

					

					if( $x == 1 ){
						$ariaexpanded 	= 'true';
						$class 			= 'show';
						$collesed 		= '';
						$is_active 		= 'active';
					}else{
						$ariaexpanded 	= 'false';
						$class 			= '';
						$collesed 		= 'collapsed';
						$is_active 		= '';
					}

					echo '<div class="accordion-bottom__item '.esc_attr( $is_active) . '">';
                        echo '<div class="accordion-list-box">';
                            echo '<div class="accordion-content">';
                                echo '<h3 class="box-title">'.wp_kses_post($single_data['faq_question']).'</h3>';
                                echo '<p class="box-text">'.esc_html($single_data['faq_answer']).'</p>';
                            echo '</div>';
                            echo '<div class="icon-box"><i class="fa-sharp fa-solid fa-angle-right"></i></div>';
                        echo '</div>';
                    echo '</div>';
				}
			echo '</div>';

		}
	

	}
}