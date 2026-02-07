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
 * downaload Widget .
 *
 */
class Kars_Download extends Widget_Base {

	public function get_name() {
		return 'karsdownaload';
	}
	public function get_title() {
		return __( 'Download Button', 'kars' );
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
				'label'     => __( 'Features', 'kars' ),
				'tab'       => Controls_Manager::TAB_CONTENT,
			]
        );

		kars_select_field( $this, 'layout_style', 'Layout Style', [ 'Style One'] );

		kars_general_fields($this, 's_title', 'Title', 'TEXTAREA', 'Free Shipping');

		$repeater = new Repeater();

		kars_general_fields($repeater, 'title', 'Title', 'TEXTAREA', 'Free Shipping');
		kars_general_fields($repeater, 'icon', 'Icon Class', 'TEXTAREA2', '<i class="fa-solid fa-file-pdf"></i>');
		kars_general_fields($repeater, 'url', 'Link', 'TEXTAREA2', '#');

		
		$this->add_control(
			'downaload',
			[
				'label' 		=> __( 'Download Button', 'kars' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'condition'	=> [
					'layout_style' => ['1']
				]
			]
		);


        $this->end_controls_section();

        //---------------------------------------
			//Style Section Start
		//---------------------------------------

		kars_common_style_fields( $this, '01', 'Title', '{{WRAPPER}} .widget_title' );


	}

	protected function render() {

    $settings = $this->get_settings_for_display(); 

		if( $settings['layout_style'] == '1' ){
			echo '<div class="widget widget_download  ">';
				if( !empty( $settings['s_title'] ) ){
	                echo '<h4 class="widget_title">'.esc_html( $settings['s_title'] ).'</h4>';
	            }
                echo '<div class="download-widget-wrap">';
                    echo '<div class="bottom">';
                    	$i = 0;
                    	foreach( $settings['downaload'] as $data ){
                    		$i++;
                    		$btn = $i % 2 == 0 ? 'bg-black' : '';

	                        echo '<a href="'.esc_url($data['url']).'" class="th-btn left-icon w-100 '.esc_attr( $btn ).'"> '.wp_kses_post( $data['icon'] ).''.esc_html( $data['title'] ).'</a>';
	                    }
                    echo '</div>';
                echo '</div>';
            echo '</div>';
		}	
	}
}