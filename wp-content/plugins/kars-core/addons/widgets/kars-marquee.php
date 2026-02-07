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
 * Marquee Widget .
 *
 */
class Kars_Marquee extends Widget_Base {

	public function get_name() {
		return 'karsmarquee';
	}
	public function get_title() {
		return __( 'Marquee', 'kars' );
	}
	public function get_icon() {
		return 'th-icon';
    }
	public function get_categories() {
		return [ 'kars' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'arrow_section',
			[
				'label'     => __( 'Marquee', 'kars' ),
				'tab'       => Controls_Manager::TAB_CONTENT,
			]
        );

		kars_select_field( $this, 'layout_style', 'Layout Style', [ 'Style One'] );

        $repeater = new Repeater();

		kars_media_fields($repeater, 'icon', 'Choose Icon');
		kars_general_fields($repeater, 'title', 'title', 'TEXT', 'Best Category');
		kars_url_fields($repeater, 'button_url', 'URL');
		
		$this->add_control(
			'marquee_lists',
			[
				'label' 		=> __( 'Marquee Lists', 'kars' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'button_text' 	=> __( 'Best Category', 'kars' ),
					],
				],
				'condition'	=> [
					'layout_style' => ['1', '2']
				]
			]
		);

        $this->end_controls_section();

        //---------------------------------------
			//Style Section Start
		//---------------------------------------

		kars_common_style_fields( $this, '01', 'Title', '{{WRAPPER}} .text' );

	}

	protected function render() {

    $settings = $this->get_settings_for_display(); 

		if( $settings['layout_style'] == '1' ){
            echo '<div class="marquee-section overflow-hidden">';
            	echo '<div class="marquee-bg-wrap"></div>';
                echo '<div class="marquee-wrapper">';
                    echo '<div class="marquee">';
                        echo '<div class="marquee-group">';
                            foreach( $settings['marquee_lists'] as $data ){
                                echo '<div class="text ">';
                                    echo kars_img_tag( array(
                                        'url'   => esc_url( $data['icon']['url'] ),
                                    ));
                                   echo esc_html($data['title']);
                                echo '</div>';
                            }
                        echo '</div>';
                        echo '<div aria-hidden="true" class="marquee-group">';
                            foreach( $settings['marquee_lists'] as $data ){
                                echo '<div class="text ">';
                                    echo kars_img_tag( array(
                                        'url'   => esc_url( $data['icon']['url'] ),
                                    ));
                                echo esc_html($data['title']);
                                echo '</div>';
                            }
                        echo '</div>';
                    echo '</div>';
        
                echo '</div>';
            echo '</div>';

		}elseif( $settings['layout_style'] == '2' ){

		}
		
			
	}
}