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
class kars_Listing_Slider extends Widget_Base {

	public function get_name() {
		return 'karslistingslider';
	}
	public function get_title() {
		return __( 'Listing Slider', 'kars' );
	}
	public function get_icon() {
		return 'th-icon';
    }
	public function get_categories() {
		return [ 'kars_listing' ];
	}

	protected function register_controls() {

		 $this->start_controls_section(
			'section_title_section',
			[
				'label'		 	=> __( 'Listing Slider', 'kars' ),
				'tab' 			=> Controls_Manager::TAB_CONTENT,
				
			]
        );

		kars_select_field( $this, 'layout_style', 'Layout Style', [ 'Style One','Style Two','Style Three','Style Four','Style Five' ] );

		kars_general_fields( $this, 's_title', 'Title', 'TEXTAREA2', 'Title', ['1','3'] );
		kars_general_fields( $this, 'desc', 'Description', 'TEXTAREA', 'Title', ['1','3'] );
		kars_general_fields( $this, 'btn', 'Button Text', 'TEXTAREA2', 'View Details', ['1','2','3','4','5'] );



		$repeater = new Repeater();
		kars_media_fields($repeater, 'image', 'Listing Image');
		kars_general_fields($repeater, 'title', 'Title', 'TEXTAREA2', 'Sedan');
		kars_general_fields($repeater, 'listed_by', 'listed by', 'TEXTAREA2', 'Sedan');
		kars_general_fields($repeater, 'feature', 'Features', 'WYSIWYG', 'Sedan');
		kars_general_fields($repeater, 'price', 'Price', 'TEXT', 'Sedan');
		kars_general_fields($repeater, 'url', 'URL', 'TEXT', 'Sedan');

		
		$this->add_control(
			'listing',
			[
				'label' 		=> __( 'Listing', 'kars' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'title' 	=> __( '120cc', 'kars' ),
					],
				],
				'condition'	=> ['layout_style' => ['1','2','3','4']]
			]
		);

		$repeater = new Repeater();
		kars_media_fields($repeater, 'image', 'Listing Image');
		kars_general_fields($repeater, 'title', 'Title', 'TEXTAREA2', 'Sedan');
		kars_general_fields($repeater, 'price', 'Price', 'TEXT', 'Sedan');
		kars_general_fields($repeater, 'url', 'URL', 'TEXT', 'Sedan');

		
		$this->add_control(
			'listing2',
			[
				'label' 		=> __( 'Listing', 'kars' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'title' 	=> __( '120cc', 'kars' ),
					],
				],
				'condition'	=> ['layout_style' => ['5']]
			]
		);








        $this->end_controls_section();

        //---------------------------------------
		kars_common_style_fields( $this, '14', 'Title', '{{WRAPPER}} .box-title', ['1','2','3','4','5'], '--title-color' );
		kars_common_style_fields( $this, '15', 'Price', '{{WRAPPER}} .price_selector', ['1','2','3','4','5'], '--theme-color' );


		// //------Button Style-------
		kars_button_style_fields( $this, '16', 'Button Styling', '{{WRAPPER}} .th_btn' );

	}

	protected function render() {

        $settings = $this->get_settings_for_display();

        if( $settings['layout_style'] == '1' ){
	        echo '<div class="container">';
	            echo '<div class="row justify-content-lg-between justify-content-center align-items-center">';
	                echo '<div class="col-xxl-6 col-xl-6 col-lg-7">';
	                    echo '<div class="title-area text-center text-lg-start">';
	                    	if( !empty( $settings['s_title'] ) ){
		                        echo '<h2 class="sec-title">'.esc_html( $settings['s_title'] ).'</h2>';
		                    }
		                    if( !empty( $settings['desc'] ) ){
		                        echo '<p class="pe-lg-5 me-xl-5">'.esc_html( $settings['desc'] ).'</p>';
		                    }
	                    echo '</div>';
	                echo '</div>';
	                echo '<div class="col-auto mt-2 d-none d-lg-block">';
	                    echo '<div class="sec-btn feature-Slider5-arrow">';
	                        echo '<button data-slider-prev="#featureSlider5" class="slider-arrow default radius"><i class="far fa-arrow-left"></i></button>';
	                        echo '<button data-slider-next="#featureSlider5" class="slider-arrow default radius"><i class="far fa-arrow-right"></i></button>';
	                    echo '</div>';
	                echo '</div>';
	            echo '</div>';

	            echo '<div class="swiper th-slider has-shadow" id="featureSlider5" data-slider-options=\'{"centeredSlides":false,"loop":true,"breakpoints":{"0":{"slidesPerView":1},"576":{"slidesPerView":"1"},"768":{"slidesPerView":"2"},"992":{"slidesPerView":"3"},"1200":{"slidesPerView":"4"},"1400":{"slidesPerView":"4"}}}\'>
	                <div class="swiper-wrapper">';

	                	foreach( $settings['listing'] as $data ){
		                    echo '<div class="swiper-slide">';
		                        echo '<div class="feature-list-1 style-2">';
		                        	if(!empty($data['image']['url'])){
		                                echo '<div class="box-icon">';
		                                    echo kars_img_tag( array(
												'url'   => esc_url( $data['image']['url'] ),
											));
		                                echo '</div>';
		                            }
		                            echo '<div class="car-content">';
		                                echo '<div class="media-body">';
		                                	if(!empty( $data['title'] )){
		                                        echo '<h3 class="box-title"> <a href="'.esc_url( $data['url'] ).'">'.esc_html( $data['title'] ).'</a></h3>';
		                                    }
		                                    if(!empty( $data['listed_by'] )){
		                                        echo '<p class="box-text">'.wp_kses_post( $data['listed_by'] ).'</p>';
		                                    }
		                                echo '</div>';

		                                if(!empty( $data['feature'] )){
		                                    echo '<div class="car-feature extra-style">';
		                                   		echo wp_kses_post( $data['feature'] );
		                                    echo '</div>';
		                                }
		                                echo '<div class="car-bottom">';
		                                	if(!empty( $data['price'] )){
		                                        echo '<h6 class="box-title price_selector">'.esc_html( $data['price'] ).'</h6>';
		                                    }
		                                    if(!empty( $settings['btn'] )){
		                                        echo '<a class="th-btn sm style3 pill th_btn" href="'.esc_url( $data['url'] ).'">'.esc_html( $settings['btn'] ).' <i class="fas fa-arrow-up-right"></i></a>';
		                                    }
		                                echo '</div>';
		                            echo '</div>';
		                        echo '</div>';
		                    echo '</div>';
		                }
	                echo '</div>';
	            echo '</div>';
	        echo '</div>';

        }elseif( $settings['layout_style'] == '2' ){
        	echo '<div class="row gy-30 justify-content-center">';
	        	foreach( $settings['listing'] as $data ){
	                echo '<div class="col-xl-3 col-lg-4 col-sm-6">';
	                    echo '<div class="feature-list-1 style-2">';
	                    	if(!empty($data['image']['url'])){
	                            echo '<div class="box-icon">';
	                                echo kars_img_tag( array(
										'url'   => esc_url( $data['image']['url'] ),
									));
	                            echo '</div>';
	                        }
	                        echo '<div class="car-content">';
	                            echo '<div class="media-body">';
	                            	if(!empty( $data['title'] )){
	                                    echo '<h3 class="box-title"> <a href="'.esc_url( $data['url'] ).'">'.esc_html( $data['title'] ).'</a></h3>';
	                                }
	                                if(!empty( $data['listed_by'] )){
	                                    echo '<p class="box-text">'.wp_kses_post( $data['listed_by'] ).'</p>';
	                                }
	                            echo '</div>';

	                            if(!empty( $data['feature'] )){
	                                echo '<div class="car-feature extra-style">';
	                               		echo wp_kses_post( $data['feature'] );
	                                echo '</div>';
	                            }
	                            echo '<div class="car-bottom">';
	                            	if(!empty( $data['price'] )){
	                                    echo '<h6 class="box-title price_selector">'.esc_html( $data['price'] ).'</h6>';
	                                }
	                                if(!empty( $settings['btn'] )){
	                                    echo '<a class="th-btn sm style3 pill th_btn" href="'.esc_url( $data['url'] ).'">'.esc_html( $settings['btn'] ).' <i class="fas fa-arrow-up-right"></i></a>';
	                                }
	                            echo '</div>';
	                        echo '</div>';
	                    echo '</div>';
	                echo '</div>';
	            }
	        echo '</div>';
        }elseif( $settings['layout_style'] == '3' ){
        	echo '<div class="best-price-car-sec-1 space-top overflow-hidden">';
		        echo '<div class="container">';
		            echo '<div class="row justify-content-center ">';
		                echo '<div class="col-xxl-7 col-xl-7">';
		                    echo '<div class="title-area text-center">';
		                    	if( !empty( $settings['s_title'] ) ){
			                        echo '<h2 class="sec-title">'.esc_html( $settings['s_title'] ).'</h2>';
			                    }
			                    if( !empty( $settings['desc'] ) ){
			                        echo '<p>'.esc_html( $settings['desc'] ).'</p>';
			                    }
		                    echo '</div>';
		                echo '</div>';
		            echo '</div>';
		        echo '</div>';
		        echo '<div class="container-fluid p-0">';
		            echo '<div class="slider-area best-price-car-gallery-slider">';
		                echo '<div class="swiper th-slider bestPriceContentSlide" data-slider-options=\'{"centeredSlides":true,"autoHeight":"true","spaceBetween":60,"loop":true,"breakpoints":{"0":{"slidesPerView":1},"576":{"slidesPerView":"1"},"768":{"slidesPerView":"2"},"992":{"slidesPerView":"2"},"1200":{"slidesPerView":"3"}},"allowTouchMove": false, "simulateTouch": false}\'>';
		                    echo '<div class="swiper-wrapper">';
		                    	foreach( $settings['listing'] as $data ){
		                    		if(!empty($data['image']['url'])){
				                        echo '<div class="swiper-slide">';
				                            echo '<div class="best-price-car-gallery-1">';
				                                echo '<div class="best-price-car-box">';
				                                    echo kars_img_tag( array(
														'url'   => esc_url( $data['image']['url'] ),
													));
				                                echo '</div>';
				                            echo '</div>';
				                        echo '</div>';
				                    }
			                    }
		                    echo '</div>';
		                    echo '<button data-slider-prev="#bestPriceCarContent" class="slider-arrow slider-prev best-price-arrow"><i class="far fa-arrow-left"></i></button>';
		                    echo '<button data-slider-next="#bestPriceCarContent" class="slider-arrow slider-next best-price-arrow"><i class="far fa-arrow-right"></i></button>';
		                echo '</div>';
		            echo '</div>';
		        echo '</div>';
		        echo '<div class="container th-container3">';
		            echo '<div class="slider-area best-price-car-content-slider-area">';
		                $is_elementor_editor = \Elementor\Plugin::$instance->editor->is_edit_mode();

						$slider_options = [
						    "centeredSlides" => true,
						    "autoHeight" => "true",
						    "spaceBetween" => 50,
						    "loop" => true,
						    "breakpoints" => [
						        "0" => ["slidesPerView" => 1],
						        "576" => ["slidesPerView" => 1],
						        "768" => ["slidesPerView" => 2],
						        "992" => ["slidesPerView" => 2],
						        "1200" => ["slidesPerView" => 3]
						    ],
						    "allowTouchMove" => false,
						    "simulateTouch" => false
						];

						// Only add 'thumbs' on frontend
						if (!$is_elementor_editor) {
						    $slider_options["thumbs"] = ["swiper" => ".bestPriceContentSlide"];
						}

						echo '<div class="swiper th-slider" id="bestPriceCarContent" data-slider-options=\'' . json_encode($slider_options) . '\'>';

		                    echo '<div class="swiper-wrapper">';

		                    	foreach( $settings['listing'] as $data ){
			                        echo '<div class="swiper-slide">';
			                            echo '<div class="feature-list-1 best-price-car-content">';
			                                echo '<div class="car-content">';

			                                	if(!empty( $data['price'] )){
				                                    echo '<h6 class="box-title-price price_selector">'.esc_html( $data['price'] ).'</h6>';
				                                }
				                                if(!empty( $data['title'] )){
				                                    echo '<div class="media-body">';
				                                        echo '<h3 class="box-title"> <a href="'.esc_url( $data['url'] ).'">'.esc_html( $data['title'] ).'</a></h3>';
				                                    echo '</div>';
				                                }
				                                if(!empty( $data['feature'] )){
					                                echo '<div class="car-feature extra-style">';
					                               		echo wp_kses_post( $data['feature'] );
					                                echo '</div>';
					                            }

			                                    
				                                if(!empty( $settings['btn'] )){
				                                    echo '<div class="car-bottom justify-content-center">';
				                                        echo '<a class="link-btn th_btn" href="'.esc_url( $data['url'] ).'">'.esc_html( $settings['btn'] ).' <i class="fas fa-arrow-up-right"></i></a>';
				                                    echo '</div>';
				                                }
			                                echo '</div>';
			                            echo '</div>';
			                        echo '</div>';
			                    }
		                    echo '</div>';
		                echo '</div>';
		            echo '</div>';
		        echo '</div>';
		    echo '</div>';
        }elseif( $settings['layout_style'] == '4' ){
        	echo '<div class="row gy-30 justify-content-center">';
	        	foreach( $settings['listing'] as $data ){
	                echo '<div class="col-xl-3 col-lg-4 col-sm-6">';
	                    echo '<div class="feature-list-1">';
	                    	if(!empty($data['image']['url'])){
	                            echo '<div class="box-icon">';
	                                echo kars_img_tag( array(
										'url'   => esc_url( $data['image']['url'] ),
									));
	                            echo '</div>';
	                        }
	                        echo '<div class="car-content">';
	                            echo '<div class="media-body">';
	                            	if(!empty( $data['title'] )){
	                                    echo '<h3 class="box-title"> <a href="'.esc_url( $data['url'] ).'">'.esc_html( $data['title'] ).'</a></h3>';
	                                }
	                                if(!empty( $data['listed_by'] )){
	                                    echo '<p class="box-text">'.wp_kses_post( $data['listed_by'] ).'</p>';
	                                }
	                            echo '</div>';

	                            if(!empty( $data['feature'] )){
	                                echo '<div class="car-feature extra-style">';
	                               		echo wp_kses_post( $data['feature'] );
	                                echo '</div>';
	                            }
	                            echo '<div class="car-bottom">';
	                            	if(!empty( $data['price'] )){
	                                    echo '<h6 class="box-title price_selector">'.esc_html( $data['price'] ).'</h6>';
	                                }
	                                if(!empty( $settings['btn'] )){
	                                    echo '<a class="th-btn sm style3 th_btn" href="'.esc_url( $data['url'] ).'">'.esc_html( $settings['btn'] ).' <i class="fas fa-arrow-up-right"></i></a>';
	                                }
	                            echo '</div>';
	                        echo '</div>';
	                    echo '</div>';
	                echo '</div>';
	            }
	        echo '</div>';
        }else{
        	echo '<div class="best-price-car-sec-1 style-2 space">';
		        echo '<div class="container-fluid">';
		            echo '<div class="best-price-car-gallery-slider style-2">';
		                $is_elementor_editor = \Elementor\Plugin::$instance->editor->is_edit_mode();

						$slider_options = [
						    "centeredSlides" => true,
						    "spaceBetween" => 60,
						    "loop" => true,
						    "autoHeight" => false,
						    "breakpoints" => [
						        "0" => ["slidesPerView" => 1],
						        "576" => ["slidesPerView" => 1],
						        "768" => ["slidesPerView" => 2],
						        "992" => ["slidesPerView" => 2],
						        "1200" => ["slidesPerView" => 3]
						    ]
						];
						if (!$is_elementor_editor) {
						    $slider_options["thumbs"] = ["swiper" => ".bestPriceCarSlider2"];
						}
						echo '<div class="swiper th-slider has-shadow" id="bestMainSlider2" data-slider-options=\'' . json_encode($slider_options) . '\'>';
		                    echo '<div class="swiper-wrapper">';
		                    	foreach( $settings['listing2'] as $data ){
		                    		if(!empty($data['image']['url'])){
				                        echo '<div class="swiper-slide">';
				                            echo '<div class="best-price-car-gallery-1 style-2">';
				                                echo '<div class="best-price-car-box">';
				                                    echo kars_img_tag( array(
														'url'   => esc_url( $data['image']['url'] ),
													));
				                                echo '</div>';
				                            echo '</div>';
				                        echo '</div>';
				                    }
			                    }
		                    echo '</div>';
		                echo '</div>';
		            echo '</div>';
		        echo '</div>';
		        echo '<div class="container">';
		            echo '<div class="slider-area best-price-car-content-slider-area">';
		                echo '<div class="swiper th-slider bestPriceCarSlider2" data-slider-options=\'{"spaceBetween":60,"loop":false, "autoHeight":false,"allowTouchMove": false, "simulateTouch": false}\'>';
		                    echo '<div class="swiper-wrapper">';

		                    	foreach( $settings['listing2'] as $data ){
			                        echo '<div class="swiper-slide">';
			                            echo '<div class="feature-list-1 best-price-car-content bike-bestt">';
			                                echo '<div class="car-content">';
			                                    if(!empty( $data['price'] )){
				                                    echo '<h6 class="box-title-price price_selector">'.esc_html( $data['price'] ).'</h6>';
				                                }
			                                    echo '<div class="media-body">';
			                                        if(!empty( $data['title'] )){
					                                    echo '<h3 class="box-title"> <a href="'.esc_url( $data['url'] ).'">'.esc_html( $data['title'] ).'</a></h3>';
					                                }
			                                    echo '</div>';
			                                    if(!empty( $settings['btn'] )){
				                                    echo '<div class="car-bottom justify-content-center">';
				                                        echo '<a href="'.esc_url( $data['url'] ).'" class="th-btn style4 radius th_btn">'.esc_html( $settings['btn'] ).' <i class="fas fa-arrow-up-right"></i></a>';
				                                    echo '</div>';
				                                }
			                                echo '</div>';
			                            echo '</div>';
			                        echo '</div>';
			                    }
		                        
		                    echo '</div>';
		                echo '</div>';
		                echo '<button data-slider-prev="#bestMainSlider2" class="slider-arrow slider-prev best_price_arrow-2 style-2"><i class="far fa-arrow-left"></i></button>';
		                echo '<button data-slider-next="#bestMainSlider2" class="slider-arrow slider-next best_price_arrow-2 style-2"><i class="far fa-arrow-right"></i></button>';
		            echo '</div>';
		        echo '</div>';
		   echo ' </div>';
        }
	}
}