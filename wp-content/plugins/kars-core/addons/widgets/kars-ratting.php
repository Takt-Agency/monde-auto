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
class kars_Info_Box extends Widget_Base {

	public function get_name() {
		return 'karsinfobox';
	}
	public function get_title() {
		return __( 'Info Box', 'kars' );
	}
	public function get_icon() {
		return 'th-icon';
    }
	public function get_categories() {
		return [ 'kars' ];
	}

	protected function register_controls() {

		 $this->start_controls_section(
			'section_title_section',
			[
				'label'		 	=> __( 'Info Box', 'kars' ),
				'tab' 			=> Controls_Manager::TAB_CONTENT,
				
			]
        );

		kars_select_field( $this, 'layout_style', 'Layout Style', [ 'Style One' ] );


		kars_general_fields( $this, 'title', 'Title', 'WYSIWYG', 'Title', ['1'] );
		kars_general_fields( $this, 'ratting_test', 'Ratting Test', 'TEXTAREA2', ' Average Rating ', ['1'] );

		kars_general_fields( $this, 'title2', 'Ratting Title', 'WYSIWYG', 'Title', ['1'] );
		kars_general_fields( $this, 'ratting', 'Ratting', 'TEXTAREA', 'Ratting', ['1'] );


		kars_media_fields( $this, 'icon', 'Choose Image', ['1'] );



        $this->end_controls_section();

        //---------------------------------------
			//Style Section Start
		//---------------------------------------

		// kars_common_style_fields( $this, '12', 'Title', '{{WRAPPER}} .title', ['1'] );
		// kars_common_style_fields( $this, '13', 'Description', '{{WRAPPER}} .desc', ['1'] );
		// kars_common_style_fields( $this, '14', 'Block Quote', '{{WRAPPER}} .about-blockquote p', ['1'] );

		// //------Button Style-------
		// kars_button_style_fields( $this, '16', 'Button Styling', '{{WRAPPER}} .th_btn' );

	}

	protected function render() {

        $settings = $this->get_settings_for_display();

			if( $settings['layout_style'] == '1' ){

				echo '<div class="brand-3-left-wrap">';
					if(!empty( $settings['title'] )){
	                    echo '<div class="title-area">';
	                        echo '<h2 class="sec-title">'.wp_kses_post( $settings['title'] ).'</h2>';
	                    echo '</div>';
	                }
                    echo '<div class="brand-clint-wrp">';
                        echo '<div class="left-wrap">';
                        	if(!empty( esc_url( $settings['icon']['url'] ))){
	                            echo '<div class="thumb">';
	                                echo kars_img_tag( array(
										'url'   => esc_url( $settings['icon']['url'] ),
									)); 
	                            echo '</div>';
	                        }
                            echo '<div class="content">';
                            	if(!empty( $settings['ratting_test'] )){
	                                echo '<h3 class="box-title">'.esc_html( $settings['ratting_test'] ).'</h3>';
	                            }
	                            if(!empty( $settings['title2'] )){
	                                echo '<p class="box-text">'.wp_kses_post( $settings['title2'] ).'</p>';
	                            }
                            echo '</div>';
                        echo '</div>';
                        if(!empty( $settings['ratting'] )){
	                        echo '<div class="right-wrap">';
	                            echo '<div class="content">';
	                            	echo wp_kses_post( $settings['ratting'] );
	                            echo '</div>';
	                        echo '</div>';
	                    }
                    echo '</div>';
                echo '</div>';
			}elseif( $settings['layout_style'] == '2' ){
				

			}

	}

}