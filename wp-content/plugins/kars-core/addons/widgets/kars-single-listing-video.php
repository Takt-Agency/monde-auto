<?php

use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Repeater;
use \Elementor\Utils;
use \Elementor\Group_Control_Border;
/**
 *
 * Gallery Widget .
 *
 */



class Kars_Listing_Video extends Widget_Base {

	public function get_name() {
		return 'karslistingvideo';
	}
	public function get_title() {
		return __( 'Listing Single Video', 'kars' );
	}
	public function get_icon() {
		return 'th-icon';
    }
	public function get_categories() {
		return [ 'kars_listing' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'counter_section',
			[
				'label' 	=> __( 'Video', 'kars' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        ); 
		kars_select_field( $this, 'layout_style', 'Layout Style',['Style One'] );
		kars_general_fields($this, 'url', 'Video Url', 'TEXT', '#', ['1'] );
		kars_media_fields( $this, 'thumb', 'Video Thumb', ['1'] );
		

		$this->end_controls_section();


	}

	protected function render() {

	$settings = $this->get_settings_for_display();



		if( $settings['layout_style'] == '1' ){

			echo '<div class="sing-invent-video-wrap">';
                echo '<div class="sing-invent-video">';
                    if(!empty($settings['thumb']['url'])){
		                echo kars_img_tag( array(
							'url'   => esc_url( $settings['thumb']['url']),
						));
		            }
		            if(!empty($settings['url'])){
	                    echo '<div class="video-box1">';
	                        echo '<a href="'.esc_url( $settings['url'] ).'" class="play-btn popup-video"><i class="fa-sharp fa-solid fa-play"></i></a>';
	                    echo '</div>';
	                }
                echo '</div>';
            echo '</div>';
		}
	}
}