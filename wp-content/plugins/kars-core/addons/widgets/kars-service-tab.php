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
 * features Widget .
 *
 */
class Kars_Services extends Widget_Base {

	public function get_name() {
		return 'karsservices';
	}
	public function get_title() {
		return __( 'Services', 'kars' );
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
				'label'     => __( 'Services', 'kars' ),
				'tab'       => Controls_Manager::TAB_CONTENT,
			]
        );

		kars_select_field( $this, 'layout_style', 'Layout Style', [ 'Style One','Style Two'] );

		$repeater = new Repeater();

		kars_media_fields($repeater, 'image', 'Choose Image');
		kars_media_fields($repeater, 'icon', 'Icon Image');
		kars_general_fields($repeater, 'heading', 'Heading', 'TEXTAREA2', 'Free Shipping');
		kars_general_fields($repeater, 'title', 'Title', 'TEXTAREA2', 'Free Shipping');
		kars_general_fields($repeater, 'desc', 'Description', 'TEXTAREA', 'Content Here');
		kars_general_fields($repeater, 'feature', 'Description', 'WYSIWYG', 'Content Here');
		kars_general_fields($repeater, 'button_text', 'Category Name', 'TEXT', 'Category Name');
		kars_url_fields($repeater, 'button_url', 'Category URL');
		
		$this->add_control(
			'services',
			[
				'label' 		=> __( 'Services', 'kars' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'title' 	=> __( 'Free Shipping', 'kars' ),
					],
				],
				'condition'	=> [
					'layout_style' => ['1']
				]
			]
		);

		$repeater = new Repeater();

		kars_media_fields($repeater, 'image', 'Choose Image');
		kars_media_fields($repeater, 'icon', 'Icon Image');
		kars_general_fields($repeater, 'title', 'Title', 'TEXTAREA2', 'Free Shipping');
		kars_general_fields($repeater, 'desc', 'Description', 'TEXTAREA', 'Content Here');
		kars_general_fields($repeater, 'button_text', 'Category Name', 'TEXT', 'Category Name');
		kars_url_fields($repeater, 'button_url', 'Category URL');
		
		$this->add_control(
			'services2',
			[
				'label' 		=> __( 'Services', 'kars' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'title' 	=> __( 'Free Shipping', 'kars' ),
					],
				],
				'condition'	=> [
					'layout_style' => ['2']
				]
			]
		);

		

        $this->end_controls_section();

        //---------------------------------------
			//Style Section Start
		//---------------------------------------

		kars_common_style_fields( $this, '01', 'Heading', '{{WRAPPER}} .box-title' );
		kars_common_style_fields( $this, '02', 'Title', '{{WRAPPER}} .sec-title' );
		kars_common_style_fields( $this, '03', 'Description', '{{WRAPPER}} .box-text' );
		kars_button_style_fields( $this, '16', 'Button Styling', '{{WRAPPER}} .th_btn' );

	}

	protected function render() {

    $settings = $this->get_settings_for_display(); 

		if( $settings['layout_style'] == '1' ){

			echo '<div class="row gy-4 gx-60">';
                echo '<div class="col-lg-12">';
                    echo '<div class="slider-area service-1-thumb-slider-wrap">';
                        echo '<div class="swiper th-slider service-1-thumb-slider" data-slider-options=\'{"loop": false,"breakpoints":{"0":{"slidesPerView":1},"430":{"slidesPerView":"2"},"768":{"slidesPerView":"3"},"992":{"slidesPerView":"4"},"1200":{"slidesPerView":"5"},"1600":{"slidesPerView":"6"}}}\'>';
                            echo '<div class="swiper-wrapper">';

                            	foreach( $settings['services'] as $data ){
	                                echo '<div class="swiper-slide">';
	                                    echo '<div class="service-box-img">';
	                                    	if(!empty($data['icon']['url'])){
		                                        echo '<div class="icon-box">';
		                                            echo kars_img_tag( array(
														'url'   => esc_url( $data['icon']['url'] ),
													));
		                                        echo '</div>';
		                                    }
		                                    if(!empty($data['heading'])){
		                                        echo '<h4 class="box-title">'.wp_kses_post($data['heading']).'</h4>';
		                                    }
	                                    echo '</div>';
	                                echo '</div>';
	                            }
                                
                            echo '</div>';
                        echo '</div>';
                    echo '</div>';
                echo '</div>';
                echo '<div class="col-lg-12">';
                    echo '<div class="slider-area">';

                    	$is_elementor_editor = \Elementor\Plugin::$instance->editor->is_edit_mode();

						$slider_options = [
						    "loop" => false,
						    "autoHeight" => true
						];

						if (!$is_elementor_editor) {
						    $slider_options["thumbs"] = ["swiper" => ".service-1-thumb-slider"];
						}

						echo '<div class="swiper th-slider has-shadow gallery-1" id="serviceSlider1" data-slider-options=\'' . json_encode($slider_options) . '\'>';

                            echo '<div class="swiper-wrapper">';

                            	foreach( $settings['services'] as $data ){
	                                echo '<div class="swiper-slide">';
	                                    echo '<div class="service-card-1-wrapper">';
	                                        echo '<div class="row gy-4 align-items-center gx-60">';
	                                            echo '<div class="col-lg-5">';
	                                                echo '<div class="service-card-1">';
	                                                	if(!empty($data['title'])){
		                                                	echo '<h4 class="sec-title">'.esc_html($data['title']).'</h4>';
		                                                }
		                                                if(!empty($data['desc'])){
		                                                    echo '<p class="box-text pe-xl-5">'.esc_html($data['desc']).'</p>';
		                                                }
		                                                if(!empty( $data['feature'] )){
		                                                	echo wp_kses_post( $data['feature'] );
		                                                }
	                                                    if(!empty($data['button_text'])){
		                                                    echo '<a href="'.esc_url( $data['button_url']['url'] ).'" class="th-btn style2 th_btn">'.esc_html($data['button_text']).'<i class="fas fa-arrow-up-right"></i></a>';
		                                                }
	                                                echo '</div>';
	                                            echo '</div>';
	                                            if(!empty($data['image']['url'])){
		                                            echo '<div class="col-lg-7">';
		                                                echo '<div class="service-card-thumb">';
		                                                    echo kars_img_tag( array(
																'url'   => esc_url( $data['image']['url'] ),
															));
		                                                echo '</div>';
		                                            echo '</div>';
		                                        }
	                                        echo '</div>';
	                                    echo '</div>';
	                                echo '</div>';
	                            }
                            echo '</div>';
                            echo '<div class="service-1-pagination-wrap">';
                                echo '<div class="pagination-wrap">';
                                    echo '<div class="slider-pagination"></div>';
                                echo '</div>';
                                echo '<div class="slider-pagination2"></div>';
                            echo '</div>';
                        echo '</div>';
                    echo '</div>';
                echo '</div>';
            echo '</div>';
		}else{
			echo '<div class="row gy-40 justify-content-center">';
				foreach( $settings['services2'] as $data ){
	                echo '<div class="col-xl-4 col-md-6">';
	                    echo '<div class="service-card">';
	                        echo '<div class="box-thumb">';
	                        	if(!empty($data['image']['url'])){
	                            	echo kars_img_tag( array(
										'url'   => esc_url( $data['image']['url'] ),
									));
	                            }
	                        	if(!empty($data['icon']['url'])){
		                            echo '<div class="top-icon">';
		                                echo kars_img_tag( array(
											'url'   => esc_url( $data['icon']['url'] ),
										));
		                            echo '</div>';
		                        }
	                        echo '</div>';
	                        echo '<div class="box-content">';
	                            if(!empty($data['title'])){
                                	echo '<h3 class="box-title sec-title">'.esc_html($data['title']).'</h3>';
                                }
                                if(!empty($data['desc'])){
		                            echo '<p class="box-text">'.esc_html($data['desc']).'</p>';
		                        }
	                        echo '</div>';
	                        if(!empty($data['button_text'])){
	                        	echo '<a href="'.esc_url( $data['button_url']['url'] ).'" class="th-btn th_btn sm style3">'.esc_html($data['button_text']).' <i class="fas fa-arrow-up-right"></i></a>';
	                    	}
	                    echo '</div>';
	                echo '</div>';
	            }
            echo '</div>';
		}		
	}
}