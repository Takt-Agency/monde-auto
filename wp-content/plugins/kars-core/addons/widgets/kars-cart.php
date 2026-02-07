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
 * Image Widget .
 *
 */
class Kars_Cart extends Widget_Base {

	public function get_name() {
		return 'cart';
	}
	public function get_title() {
		return __( 'Kars Cart List', 'cart' );
	}
	public function get_icon() {
		return 'th-icon';
    }
	public function get_categories() {
		return [ 'cart' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'image_section',
			[
				'label' 	=> __( 'Cart', 'cart' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );

		kars_select_field( $this, 'layout_style', 'Layout Style', [ 'Style One','Style Two','Style Three'] );

		$repeater = new Repeater();

		kars_media_fields($repeater, 'image', 'Choose Image');
		kars_general_fields($repeater, 'title', 'Title', 'TEXTAREA2', 'Title');
		kars_general_fields($repeater, 'subtitle', 'Subtitle', 'TEXTAREA2', 'Subtitle');
		kars_general_fields($repeater, 'button_text', 'Button Text', 'TEXT', 'Shop Now');
		kars_url_fields($repeater, 'button_url', 'Button URL');
		
		$this->add_control(
			'cart_lists',
			[
				'label' 		=> __( 'Cart Lists', 'kars' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'title' 	=> __( 'Category Name', 'kars' ),
					],
				],
				'condition'	=> [
					'layout_style' => ['1','3']
				]
			]
		);



		kars_media_fields( $this, 'bg', 'Choose Background', ['2'] );
		kars_media_fields( $this, 'shape', 'Choose Shape', ['2'] );
		kars_general_fields( $this, 'subtitle', 'Subtitle', 'TEXTAREA2', 'Title Here', ['2'] );
		kars_general_fields( $this, 'title', 'Title', 'TEXTAREA2', 'Schedule Your Appointment', ['2'] );
		kars_general_fields( $this, 'offer', 'Offer Text', 'TEXTAREA3', '', ['2'] );
		kars_general_fields( $this, 'button_text', 'Button Text', 'TEXT', 'Book Now', [ '2' ] );
		kars_url_fields( $this, 'button_url', 'Button URL', [ '2' ] );


       $this->end_controls_section();

      	//---------------------------------------
			//Style Section Start
		//---------------------------------------

		//-------Title Style-------
		kars_common_style_fields( $this, 'subtitle', 'Subtitle', '{{WRAPPER}} .subtitle_1', ['1','2','3'] );
		kars_common_style_fields( $this, 'title', 'Title', '{{WRAPPER}} .title_1', ['1','2','3'] );
		kars_button_style_fields($this, '10', 'Button Styling', '{{WRAPPER}} .th-btn', ['1','2','3']);

	}

	protected function render() {

        $settings = $this->get_settings_for_display();
       
		if( $settings['layout_style'] == '1' ){

			echo '<div class="row gy-4">';
                foreach( $settings['cart_lists'] as $data ){
	                echo '<div class="col-lg-6">';

	                	$bg = $data['image']['url'] ? $data['image']['url'] : '#';

	                    echo '<div class="service-offer-wrapper mega-hover" data-bg-src="'.esc_url( $bg ).'">';
	                        echo '<div class="service-offer-box">';

	                            echo '<h3 class="box-title subtitle_1">'.esc_html( $data['subtitle'] ).'</h3>';
	                            echo '<p class="box-text title_1">'.esc_html( $data['title'] ).'</p>';
	                            if(!empty($data['button_text'])){
		                            echo '<a href="'.esc_url( $data['button_url']['url'] ).'" class="th-btn sm style2 bg-theme-3 text-title">'.esc_html($data['button_text']).'<i class="fas fa-arrow-up-right"></i></a>';
		                        }
	                        echo '</div>';
	                    echo '</div>';
	                echo '</div>';
	            }
            echo '</div>';
		}elseif( $settings['layout_style'] == '2' ){
			$bg = $settings['bg']['url'] ? $settings['bg']['url'] : '#';
			$shape = $settings['shape']['url'] ? $settings['shape']['url'] : '#';

			echo '<div class="cta-2-area mega-hover" data-bg-src="'.esc_url( $bg ).'">';
		        echo '<div class="container">';
		            echo '<div class="cta-2-bg-wrapper ">';
		                echo '<div class="col-lg-5 col-md-7 col-sm-9">';
		                    echo '<div class="cta-box1-2">';
		                        echo '<div class="thumb">';
		                            echo '<img src="'.esc_url( $shape ).'" alt="img">';
		                            echo '<div class="cta-content-title">';
		                                echo '<div class="title-area mb-10">';
		                                    echo '<span class="box-title subtitle_1">'.esc_html( $settings['subtitle'] ).'</span>';
		                                    echo '<h4 class="box-title style1 title_1">'.esc_html( $settings['title'] ).'</h4>';
		                                    echo '<h3 class="sec-title style1">'.wp_kses_post( $settings['offer'] ).'</h3>';
		                                echo '</div>';
		                            echo '</div>';
		                            if(!empty($settings['button_text'])){
			                            echo '<a href="'.esc_url( $settings['button_url']['url'] ).'" class="th-btn style2">'.esc_html($settings['button_text']).'<i class="fas fa-arrow-up-right"></i></a>';
			                        }
		                        echo '</div>';
		                    echo '</div>';
		                echo '</div>';
		            echo '</div>';
		        echo '</div>';
		    echo '</div>';
		}else{
			echo '<div class="row gy-4">';
                foreach( $settings['cart_lists'] as $data ){
	                echo '<div class="col-lg-6">';

	                	$bg = $data['image']['url'] ? $data['image']['url'] : '#';

	                    echo '<div class="service-offer-wrapper style-2 mega-hover" data-bg-src="'.esc_url( $bg ).'">';
	                        echo '<div class="service-offer-box">';

	                            echo '<h3 class="box-title subtitle_1">'.esc_html( $data['subtitle'] ).'</h3>';
	                            echo '<p class="box-text title_1">'.esc_html( $data['title'] ).'</p>';
	                            if(!empty($data['button_text'])){
		                            echo '<a href="'.esc_url( $data['button_url']['url'] ).'" class="th-btn sm style2 bg-theme pill">'.esc_html($data['button_text']).'<i class="fas fa-arrow-up-right"></i></a>';
		                        }
	                        echo '</div>';
	                    echo '</div>';
	                echo '</div>';
	            }
            echo '</div>';
		}
	}
}