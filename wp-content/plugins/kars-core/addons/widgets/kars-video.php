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
 * Video Widget .
 *
 */
class kars_Video extends Widget_Base {

	public function get_name() {
		return 'karsvideo';
	}
	public function get_title() {
		return __( 'Video Box', 'kars' );
	}
	public function get_icon() {
		return 'th-icon';
    }
	public function get_categories() {
		return [ 'kars' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'video_section',
			[
				'label' 	=> __( 'video Box', 'kars' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );

		kars_select_field( $this, 'layout_style', 'Layout Style', [ 'Style One', 'Style Two', 'Style Three'] ); 

		kars_general_fields( $this, 'title', 'Title', 'TEXTAREA2', 'watch video', ['2'] );
		kars_media_fields( $this, 'image', 'Choose Image' );
		kars_url_fields( $this, 'video_url', 'Video URL' );

		$this->end_controls_section();

        //---------------------------------------
			//Style Section Start
		//---------------------------------------
	
	}

	protected function render() {

        $settings = $this->get_settings_for_display();

		if( $settings['layout_style'] == '1' ){
			echo '<div class="why-choose-1-right">';
                echo '<div class="video-box1">';
                    echo '<a href="'.esc_url( $settings['video_url']['url'] ).'" class="play-btn popup-video"><i class="fa-regular fa-play"></i></a>';
                echo '</div>';
                echo '<img src="'.esc_url( $settings['image']['url'] ).'" alt="Image">';
            echo '</div>';
		}elseif( $settings['layout_style'] == '2' ){
			echo '<div class="video-section">';
			
		        echo '<div class="container-fluid video-bg-2-wrap" data-bg-src="'.esc_url( $settings['image']['url'] ).'" data-overlay="black" data-opacity="4">';
		            echo '<div class="video-box1 style-2">';
		                echo '<div class="video-wrapper">';
		                    echo '<a href="'.esc_url( $settings['video_url']['url'] ).'" class="play-btn popup-video"><i class="fa-sharp fa-solid fa-play"></i></a>';
		                    if( !empty( $settings['title'] ) ){
			                    echo '<div class="vide-text-wrap">';
			                        echo '<span class="logo-animation">'.esc_html( $settings['title'] ).'</span>';
			                    echo '</div>';
			                }
		                echo '</div>';
		            echo '</div>';
		        echo '</div>';
		    echo '</div>';
		}else{
			echo '<div class="vide-sec-1">';
		        echo '<div class="container" data-bg-src="'.esc_url( $settings['image']['url'] ).'">';
		            echo '<div class="video-box1">';
		                echo '<a href="'.esc_url( $settings['video_url']['url'] ).'" class="play-btn popup-video"><i class="fa-sharp fa-solid fa-play"></i></a>';
		            echo '</div>';
		        echo '</div>';
		    echo '</div>';
		}
	}

}