<?php
use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Utils;
use \Elementor\Repeater;
use \Elementor\Group_Control_Border;
/**
 *
 * Brand Logo Widget .
 *
 */
class kars_Brand_Logo extends Widget_Base {

	public function get_name() {
		return 'karsbrandlogo';
	}
	public function get_title() {
		return __( 'Brand Logo', 'kars' );
	}
	public function get_icon() {
		return 'th-icon';
    }
	public function get_categories() {
		return [ 'kars' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'client_logo_section',
			[
				'label' 	=> __( 'Brand Logo', 'kars' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );

		kars_select_field( $this, 'layout_style', 'Layout Style', [ 'Style One','Style Two','Style Three','Style Four'] );

		kars_general_fields( $this, 'title', 'Title', 'TEXTAREA', 'watch video', ['3','4'] );

		$repeater = new Repeater();

		kars_media_fields($repeater, 'client_image', 'Choose Logo');
		kars_url_fields($repeater, 'button_url', 'Logo URL');
		
		$this->add_control(
			'client_logo',
			[
				'label' 		=> __( 'Client Logo', 'kars' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'condition'	=> [
					'layout_style' => ['1','2','3','4']
				]
			]
		);

        $this->end_controls_section();

		//---------------------------------------
			//Style Section Start
		//---------------------------------------

		//-------General Style-------
		// $this->start_controls_section(
		// 	'general_styling',
		// 	[
		// 		'label'     => __( 'General', 'kars' ),
		// 		'tab'       => Controls_Manager::TAB_STYLE,
		// 	]
		// );

		// kars_color_fields( $this, 'bg', 'Background', 'background', '{{WRAPPER}} .brand-slider, {{WRAPPER}} .brand-sec', ['1', '2'] );  
		// // kars_color_fields( $this, 'bg2', 'Background', 'background', '{{WRAPPER}} .brand-sec', ['2'], '--title-color' );  
		// kars_color_fields( $this, 'bg4', 'Background 2', 'background', '{{WRAPPER}} .brandSlider1', ['1'] );  
		// kars_color_fields( $this, 'bg3', 'Background Shage', 'background', '{{WRAPPER}} .brand-sec .brand-shape', ['2'] );  

		// $this->end_controls_section();

		// kars_common_style_fields( $this, 'title', 'Title', '{{WRAPPER}} .title', [ '1' ] );
		// kars_common_style_fields( $this, 'desc', 'Description', '{{WRAPPER}} .desc', [ '1' ] );


	}

	protected function render() {

	$settings = $this->get_settings_for_display();

		if( $settings['layout_style'] == '1' ){

			echo '<div class="swiper th-slider" id="brand-slider-1" data-slider-options=\'{"breakpoints":{"0":{"slidesPerView":2},"576":{"slidesPerView":"2"},"768":{"slidesPerView":"3"},"992":{"slidesPerView":"4"},"1200":{"slidesPerView":"5"},"1400":{"slidesPerView":"6"}}}\'>';
                echo '<div class="swiper-wrapper">';

                    foreach( $settings['client_logo'] as $data ){
	                    echo '<div class="swiper-slide">';
	                        echo '<div class="brand-box">';
	                            echo '<a href="'.esc_url( $data['button_url']['url'] ).'">';
	                                echo kars_img_tag( array(
										'url'   => esc_url( $data['client_image']['url'] ),
									) );
	                            echo '</a>';
	                        echo '</div>';
	                    echo '</div>';
	                }
                    

                echo '</div>';
            echo '</div>';
		}elseif( $settings['layout_style'] == '2' ){
			echo '<div class="brand-3-wrap">';
                foreach( $settings['client_logo'] as $data ){        
	                echo '<div class="brand-3-wrap__item">';
	                    echo '<div class="brand-box">';
	                        echo '<a href="'.esc_url( $data['button_url']['url'] ).'">';
                                echo kars_img_tag( array(
									'url'   => esc_url( $data['client_image']['url'] ),
								) );
                            echo '</a>';
	                    echo '</div>';
	                echo '</div>';
	            }
            echo '</div>';
		}elseif( $settings['layout_style'] == '3' ){
			echo '<div class="brand-bg-wrap">';
                echo '<div class="row">';
                	if( !empty( $settings['title'] ) ){
	                    echo '<div class="col-12">';
	                        echo '<div class="brand-2-top title-area mb-3 text-center">';
	                            echo '<h3 class="sub-title">'.wp_kses_post( $settings['title'] ).'</h3>';
	                        echo '</div>';
	                    echo '</div>';
	                }
                    echo '<div class="col-12">';
                        echo '<div class="client-box-2-wrapper">';
                            echo '<div class="swiper th-slider" id="blogSlider2" data-slider-options=\'{"breakpoints":{"0":{"slidesPerView":1}, "400":{"slidesPerView":"2"},"576":{"slidesPerView":"2"},"768":{"slidesPerView":"2"},"992":{"slidesPerView":"3"},"1200":{"slidesPerView":"4"},"1400":{"slidesPerView":"5"}}}\'>';
                                echo '<div class="swiper-wrapper">';
                                	foreach( $settings['client_logo'] as $data ){
	                                    echo '<div class="swiper-slide">';
	                                        echo '<div class="brand-box-2">';
	                                            echo '<a href="'.esc_url( $data['button_url']['url'] ).'">';
					                                echo kars_img_tag( array(
														'url'   => esc_url( $data['client_image']['url'] ),
													) );
					                            echo '</a>';
	                                        echo '</div>';
	                                    echo '</div>';
	                                } 
                                echo '</div>';
                            echo '</div>';
                        echo '</div>';
                    echo '</div>';
                echo '</div>';
            echo '</div>';
		}else{
			echo '<div class="row justify-content-center">';
				if( !empty( $settings['title'] ) ){
	                echo '<div class="col-xxl-7 col-xl-8">';
	                    echo '<div class="title-area text-center">';
	                        echo '<h2 class="sec-title">'.wp_kses_post( $settings['title'] ).'</h2>';
	                    echo '</div>';
	                echo '</div>';
	            }
            echo '</div>';
            echo '<div class="row">';
                echo '<div class="col-12">';
                    echo '<div class="client-box-2-wrapper style-2">';
                        echo '<div class="swiper th-slider" id="blogSlider2" data-slider-options=\'{"breakpoints":{"0":{"slidesPerView":1},"576":{"slidesPerView":"2"},"768":{"slidesPerView":"2"},"992":{"slidesPerView":"3"},"1200":{"slidesPerView":"4"},"1400":{"slidesPerView":"5"}}}\'>';
                            echo '<div class="swiper-wrapper">';
                            	foreach( $settings['client_logo'] as $data ){
	                                echo '<div class="swiper-slide">';
	                                    echo '<div class="brand-box-2">';
	                                        echo '<a href="'.esc_url( $data['button_url']['url'] ).'">';
				                                echo kars_img_tag( array(
													'url'   => esc_url( $data['client_image']['url'] ),
												) );
				                            echo '</a>';
	                                    echo '</div>';
	                                echo '</div>';
	                            }
                            echo '</div>';
                        echo '</div>';
                    echo '</div>';
                echo '</div>';
            echo '</div>';
		}
	}
}