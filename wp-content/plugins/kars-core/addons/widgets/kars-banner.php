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
class Kars_Banner extends Widget_Base {

	public function get_name() {
		return 'karsbanner';
	}
	public function get_title() {
		return __( 'Banner', 'kars' );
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
				'label'     => __( 'Banner', 'kars' ),
				'tab'       => Controls_Manager::TAB_CONTENT,
			]
        );

		kars_select_field( $this, 'layout_style', 'Layout Style', [ 'Style One','Style Two','Style Three','Style Four','Style Five','Style Six'] );

		kars_media_fields( $this, 'bg', 'Background Image', ['1','2','5','6'] );
		kars_media_fields( $this, 'thumb', 'Thumb Image', ['1','5'] );
		kars_general_fields($this, 's_title', 'Title', 'TEXTAREA', 'Free Shipping', ['5','6']);
		kars_general_fields($this, 'prod', 'Product Info', 'TEXTAREA', 'Free Shipping', ['6']);
		kars_general_fields($this, 'v_url', 'Video URL', 'TEXT', '#', ['1']);
		kars_general_fields($this, 'page_text', 'Scrool Text', 'TEXT', '#', ['2','3']);
		kars_general_fields($this, 'page_id', 'Scrool url', 'TEXT', '#', ['2','3']);

		kars_switcher_fields( $this, 'show_filter', 'Show Search?', ['1','5'] );
		kars_general_fields($this, 'search_title', 'Search Title', 'TEXT', '#', ['1']);


		kars_general_fields($this, 'btn_text', 'Button Text', 'TEXT', 'Shop Now', ['5']);
		kars_general_fields($this, 'btn_url', 'Button URL', 'TEXT', '#', ['5']);

		$repeater = new Repeater();

		kars_media_fields($repeater, 'image', 'Hero Image');
		kars_general_fields($repeater, 'title', 'Title', 'TEXTAREA', 'Free Shipping');
		kars_general_fields($repeater, 'subtitle', 'Subtitle', 'TEXTAREA', 'Free Shipping');
		kars_general_fields($repeater, 'desc', 'Description', 'TEXTAREA', 'Content Here');
		kars_general_fields($repeater, 'button_text', 'Button Text', 'TEXT', 'Shop Now');
		kars_general_fields($repeater, 'button_url', 'Button URL', 'TEXT', '#');

		kars_general_fields($repeater, 'button_text2', 'Button Text', 'TEXT', 'Shop Now');
		kars_general_fields($repeater, 'button_url2', 'Button URL', 'TEXT', '#');
		
		$this->add_control(
			'features',
			[
				'label' 		=> __( 'Banner', 'kars' ),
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

		$repeater->add_control(
			'social_icon',
			[
				'label' 	=> __( 'Social Icon', 'kars' ),
				'type' 		=> Controls_Manager::ICONS,
				'default' 	=> [
					'value' 	=> 'fab fa-facebook-f',
					'library' 	=> 'solid',
				],
			]
		);

		$repeater->add_control(
			'icon_link',
			[
				'label' 		=> __( 'Link', 'kars' ),
				'type' 			=> Controls_Manager::URL,
				'placeholder' 	=> __( 'https://your-link.com', 'kars' ),
				'show_external' => true,
				'default' 		=> [
					'url' 			=> '#',
					'is_external' 	=> true,
					'nofollow' 		=> true,
				],
			]
		);

		$this->add_control(

			'social_icon_list',
			[
				'label' 		=> __( 'Social Icon', 'kars' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'social_icon' => __( 'Add Social Icon','kars' ),
					],
				],
				'condition'	=> ['layout_style' => ['3']]
			]
		);



		$repeater = new Repeater();

		kars_media_fields($repeater, 'image', 'Hero Image');
		kars_general_fields($repeater, 'heading', 'Heading', 'TEXTAREA2', 'Free Shipping');
		kars_general_fields($repeater, 'price', 'Price', 'TEXTAREA', 'Free Shipping');
		kars_general_fields($repeater, 'title', 'Title', 'TEXTAREA', 'Free Shipping');
		kars_general_fields($repeater, 'desc', 'Description', 'TEXTAREA', 'Content Here');
		kars_general_fields($repeater, 'button_text', 'Button Text', 'TEXT', 'Shop Now');
		kars_general_fields($repeater, 'button_url', 'Button URL', 'TEXT', '#');

		
		$this->add_control(
			'features2',
			[
				'label' 		=> __( 'Banner', 'kars' ),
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


		$repeater = new Repeater();

		kars_media_fields($repeater, 'image', 'Hero Image');
		kars_media_fields($repeater, 'shape', 'Heading Image');
		kars_general_fields($repeater, 'heading', 'Heading', 'TEXTAREA2', 'Free Shipping');
		kars_general_fields($repeater, 'title', 'Title', 'TEXTAREA', 'Free Shipping');

		kars_general_fields($repeater, 'button_text', 'Button Text', 'TEXT', 'Shop Now');
		kars_general_fields($repeater, 'button_url', 'Button URL', 'TEXT', '#');

		kars_general_fields($repeater, 'button_text2', 'Button Text', 'TEXT', 'Shop Now');
		kars_general_fields($repeater, 'button_url2', 'Button URL', 'TEXT', '#');

		
		$this->add_control(
			'features3',
			[
				'label' 		=> __( 'Banner', 'kars' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'title' 	=> __( 'Free Shipping', 'kars' ),
					],
				],
				'condition'	=> [
					'layout_style' => ['3']
				]
			]
		);


		$repeater = new Repeater();

		kars_media_fields($repeater, 'image', 'Hero Image');
		kars_general_fields($repeater, 'price', 'Price', 'TEXTAREA2', 'Free Shipping');
		kars_general_fields($repeater, 'title', 'Title', 'TEXTAREA', 'Free Shipping');

		kars_general_fields($repeater, 'button_text', 'Button Text', 'TEXT', 'Shop Now');
		kars_general_fields($repeater, 'button_url', 'Button URL', 'TEXT', '#');


		$this->add_control(
			'features4',
			[
				'label' 		=> __( 'Banner', 'kars' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'title' 	=> __( 'Free Shipping', 'kars' ),
					],
				],
				'condition'	=> [
					'layout_style' => ['4']
				]
			]
		);


		$repeater = new Repeater();


		kars_general_fields($repeater, 'label', 'Heading', 'TEXTAREA2', 'Free Shipping');
		kars_general_fields($repeater, 'value', 'Information', 'TEXTAREA2', 'Free Shipping');


		$this->add_control(
			'features5',
			[
				'label' 		=> __( 'Feature', 'kars' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'label' 	=> __( 'Free Shipping', 'kars' ),
					],
				],
				'condition'	=> [
					'layout_style' => ['6']
				]
			]
		);

        $this->end_controls_section();

        //---------------------------------------
			//Style Section Start
		//---------------------------------------


	}

	protected function render() {

    $settings = $this->get_settings_for_display(); 

		if( $settings['layout_style'] == '1' ){

			$bg = $settings['bg']['url'] ? $settings['bg']['url'] : '#';

			echo '<div class="th-hero-wrapper hero-1" id="hero">';
		        echo '<div class="th-hero-bg" data-bg-src="'.esc_url( $bg ).'"></div>';
		        echo '<div class="swiper th-slider " id="heroSlidee1" data-slider-options=\'{"effect":"fade", "loop":true, "autoHeight": "true"}\'>';
			            echo '<div class="swiper-wrapper">';

			            	foreach( $settings['features'] as $data ){
				                echo '<div class="swiper-slide">';
				                    echo '<div class="hero-inner hero-style1">';
				                        echo '<div class="container th-container">';
				                            echo '<div class="row gy-50 gx-40 align-items-center">';
				                                echo '<div class="col-xxl-5 col-xl-6 col-lg-6">';
				                                    echo '<div class="hero-1-content">';
				                                    	if(!empty( $data['subtitle'] )){
					                                        echo '<span class="sub-title" data-ani="slideinup" data-ani-delay="0.2s">'.wp_kses_post( $data['subtitle'] ).'</span>';
					                                    }
					                                    if(!empty( $data['title'] )){
					                                        echo '<h1 class="hero-title" data-ani="slideinup" data-ani-delay="0.4s">'.wp_kses_post( $data['title'] ).'</h1>';
					                                    }
					                                    if(!empty( $data['desc'] )){
					                                        echo '<p class="hero-text" data-ani="slideinup" data-ani-delay="0.6s">'.esc_html( $data['desc'] ).'</p>';
					                                    }
				                                        echo '<div class="btn-group justify-content-center" data-ani="slideinup" data-ani-delay="0.8s">';
				                                        	if(!empty( $data['button_text'] )){
					                                            echo '<a href="'.esc_url( $data['button_url'] ).'" class="th-btn th_btn style2">'.esc_html( $data['button_text'] ).' <i class="fas fa-arrow-up-right"></i></a>';
					                                        }
					                                        if(!empty( $data['button_text2'] )){
					                                            echo '<a href="'.esc_url( $data['button_url2'] ).'" class="th-btn th_btn style3 text-white">'.esc_html( $data['button_text2'] ).' <i class="fas fa-arrow-up-right"></i></a>';
					                                        }
				                                        echo '</div>';
				                                    echo '</div>';
				                                echo '</div>';
				                                if(!empty( $data['image']['url'] )){
					                                echo '<div class="col-xxl-7 col-xl-6 col-lg-6">';
					                                    echo '<div class="hero-img text-end">';
					                                        echo '<div class="img-main" data-ani="slideinright" data-ani-delay="0.8s">';
					                                            echo kars_img_tag( array(
																	'url'   => esc_url( $data['image']['url'] ),
																));
					                                        echo '</div>';
					                                    echo '</div>';
					                                echo '</div>';
					                            }
				                            echo '</div>';
				                        echo '</div>';
				                    echo '</div>';
				                echo '</div>';
				            }
			            echo '</div>';
		            echo '<div class="slider-pagination"></div>';
		            echo '<div class="slider-pagination2"></div>';
		        echo '</div>';

		        echo '<div class="reservation-area">';
		            echo '<div class="container th-container">';
		                echo '<div class="reservation-wrapper">';
		                    echo '<div class="reservation-form">';
		                        if(!empty( $settings['search_title'] )){
			                        echo '<div class="reservation-area-top">';
	                                    echo '<div class="left">';
	                                        echo '<h5>'.esc_html( $settings['search_title'] ).'</h5>';
	                                    echo '</div>';
	                                echo '</div>';
	                            }
                                if($settings['show_filter'] == 'yes'){
			                    	echo do_shortcode( '[directorist_search_listing]' );
			                    }


		                    echo '</div>';
		                    if(!empty( $settings['thumb']['url'] )){
			                    echo '<div class="reservation-right d-none d-xl-block">';
			                        echo '<div class="reservation-right-thumb">';
			                        	if(!empty( $settings['v_url'] )){
				                            echo '<div class="reservation-video">';
				                                echo '<a href="'.esc_url( $settings['v_url'] ).'" class="play-btn style2 popup-video">';
				                                    echo '<i class="fa-sharp fa-solid fa-play"></i>';
				                                echo '</a>';
				                            echo '</div>';
				                        }
			                            echo kars_img_tag( array(
											'url'   => esc_url( $settings['thumb']['url'] ),
										));
			                        echo '</div>';
			                    echo '</div>';
			                }
		                echo '</div>';
		            echo '</div>';
		        echo '</div>';

		    echo '</div>';
		}elseif( $settings['layout_style'] == '2' ){
			$bg = $settings['bg']['url'] ? $settings['bg']['url'] : '#';

			echo '<div class="th-hero-wrapper hero-2" id="hero">';
		        echo '<div class="th-hero-bg" data-bg-src="'.esc_url( $bg ).'"></div>';
		        $is_elementor_editor = \Elementor\Plugin::$instance->editor->is_edit_mode();

				$slider_options = [
				    "effect" => "fade",
				    "loop" => true,
				    "autoHeight" => false
				];

				if (!$is_elementor_editor) {
				    $slider_options["thumbs"] = ["swiper" => ".slider-22-thumb-active"];
				}

				echo '<div class="swiper th-slider" id="heroSlider22" data-slider-options=\'' . json_encode($slider_options) . '\'>';

		            echo '<div class="swiper-wrapper">';

		            	foreach( $settings['features2'] as $data ){
			                echo '<div class="swiper-slide">';
			                    echo '<div class="hero-inner">';
			                        echo '<div class="container">';
			                            echo '<div class="row gy-4">';
			                                echo '<div class="col-xl-5 col-lg-5">';
			                                    echo '<div class="hero-style2">';
			                                    	if(!empty( $data['heading'] )){
				                                        echo '<span class="sub-title-top" data-ani="slideinup" data-ani-delay="0.2s">'.esc_html( $data['heading'] ).'</span>';
				                                    }
				                                    if(!empty( $data['price'] )){
				                                        echo '<span class="sub-title" data-ani="slideinup" data-ani-delay="0.2s">'.esc_html( $data['price'] ).'</span>';
				                                    }
				                                    if(!empty( $data['title'] )){
				                                        echo '<h1 class="hero-title" data-ani="slideinup" data-ani-delay="0.4s">'.wp_kses_post( $data['title'] ).'</h1>';
				                                    }
				                                    if(!empty( $data['desc'] )){
				                                        echo '<p class="hero-text pe-xl-3" data-ani="slideinup" data-ani-delay="0.6s">'.esc_html( $data['desc'] ).'</p>';
				                                    }

					                                if(!empty( $data['button_text'] )){
				                                        echo '<div class="btn-group justify-content-center" data-ani="slideinup" data-ani-delay="0.8s">';
				                                            echo '<a href="'.esc_url( $data['button_url'] ).'" class="th-btn th_btn style2 radius">'.esc_html( $data['button_text'] ).' <i class="fas fa-arrow-up-right"></i></a>';
				                                        echo '</div>';
				                                    }
			                                    echo '</div>';
			                                echo '</div>';
			                                if(!empty( $data['image']['url'] )){
				                                echo '<div class="col-xl-7 col-lg-7">';
				                                    echo '<div class="hero-img-2">';
				                                        echo '<div class="img-main" data-ani="slideinleft" data-ani-delay="0.8s">';
				                                            echo kars_img_tag( array(
																'url'   => esc_url( $data['image']['url'] ),
															));
				                                        echo '</div>';
				                                    echo '</div>';
				                                echo '</div>';
				                            }
			                            echo '</div>';
			                        echo '</div>';
			                    echo '</div>';
			                echo '</div>';
			            }
		                
		            echo '</div>';
		        echo '</div>';
		        echo '<div class="container">';
		            echo '<div class="row">';
		                echo '<div class="col-lg-6">';
		                    echo '<div class="small-slider-2-area-left-wrap">';
		                        echo '<div class="slider-pagination">';
		                            echo '<button data-slider-prev="#heroSlider22" class="slider-arrow default show-all style-2"><i class="far fa-arrow-left"></i></button>';
		                            echo '<button data-slider-next="#heroSlider22" class="slider-arrow default show-all style-2"><i class="far fa-arrow-right"></i></button>';
		                        echo '</div>';
		                        echo '<div class="hero-slider-line">';
		                            echo '<div class="hero-line-border"></div>';
		                        echo '</div>';
		                        echo '<div class="small-slider-2-area">';
		                            echo '<div class="swiper th-slider slider-22-thumb-active" data-slider-options=\'{"effect":false, "loop": true, "autoHeight":false}\'>';
		                                echo '<div class="swiper-wrapper">';

		                                	foreach( $settings['features2'] as $data ){
			                                    if(!empty( $data['image']['url'] )){
				                                    echo '<div class="swiper-slide">';
				                                        echo '<div class="slider-2-thumb-box" data-ani="slideinleft" data-ani-delay="0.8s">';
				                                            echo kars_img_tag( array(
																'url'   => esc_url( $data['image']['url'] ),
															));
				                                        echo '</div>';
				                                    echo '</div>';
				                                }
				                            }
		                                echo '</div>';
		                            echo '</div>';
		                        echo '</div>';
		                    echo '</div>';
		                echo '</div>';
		            echo '</div>';
		        echo '</div>';

		        if(!empty( $settings['page_text'] )){
			        echo '<div class="slider-2-scroll-down scroll-down">';
			            echo '<div class="line"></div>';
			            echo '<a href="'.esc_url( $settings['page_id'] ).'" class="scroll-wrap"> <img src="'.KARS_PLUGDIRURI . 'assets/img/down-arrow-slider-2.svg" alt="img"> <span class="scroll-text">'.esc_html( $settings['page_text'] ).'</span> </a>';
			        echo '</div>';
			    }
		    echo '</div>';
		}elseif( $settings['layout_style'] == '3' ){
			echo '<div class="th-hero-wrapper hero-3" id="hero">';
		        echo '<div class="hero-3-right-circle"></div>';

		        if( ! empty( $settings['social_icon_list'] ) ){
			        echo '<div class="hero-3-social-link">';
			            echo '<div class="line-top"></div>';
			            echo '<div class="social-links">';
			                foreach( $settings['social_icon_list'] as $social_icon ){
	                          	$social_target    = $social_icon['icon_link']['is_external'] ? ' target="_blank"' : '';
	                          	$social_nofollow  = $social_icon['icon_link']['nofollow'] ? ' rel="nofollow"' : '';

	                            echo '<a '.wp_kses_post( $social_target.$social_nofollow ).' href="'.esc_url( $social_icon['icon_link']['url'] ).'">';

	                            \Elementor\Icons_Manager::render_icon( $social_icon['social_icon'], [ 'aria-hidden' => 'true' ] );

	                          	echo '</a> ';
	                      	} 
			            echo '</div>';
			            echo '<div class="line-bottom"></div>';
			        echo '</div>';
			    }

		        echo '<div class="slider-3-pagination">';
		            echo '<button data-slider-prev="#heroSlider2" class="slider-arrow default show-all style-2"><i class="far fa-arrow-left"></i></button>';
		            echo '<button data-slider-next="#heroSlider2" class="slider-arrow default show-all style-2"><i class="far fa-arrow-right"></i></button>';
		        echo '</div>';
		        $is_elementor_editor = \Elementor\Plugin::$instance->editor->is_edit_mode();

				$slider_options = [
				    "effect" => "fade",
				    "autoHeight" => false
				];

				if (!$is_elementor_editor) {
				    $slider_options["thumbs"] = ["swiper" => ".thumb-slider3"];
				}

				echo '<div class="swiper th-slider" id="heroSlider2" data-slider-options=\'' . json_encode($slider_options) . '\'>';

				

		            echo '<div class="swiper-wrapper">';

		            	foreach( $settings['features3'] as $data ){
			                echo '<div class="swiper-slide">';
			                	if(!empty( $data['image']['url'] )){
				                    echo '<div class="th-hero-bg" data-bg-src="'.esc_url( $data['image']['url'] ).'"></div>';
				                }
			                    echo '<div class="linear-color"></div>';
			                    echo '<div class="hero-inner">';
			                        echo '<div class="container">';
			                            echo '<div class="row gy-4 gx-40 align-items-center">';
			                                echo '<div class="col-xl-5 col-lg-6">';
			                                    echo '<div class="hero-style3">';
			                                    	if(!empty( $data['heading'] )){
				                                    	$shape = $data['shape']['url'] ? $data['shape']['url'] : '#';

				                                        echo '<span class="sub-title" data-ani="slideinup" data-ani-delay="0.2s"> <img src="'.esc_url( $shape ).'" alt="Icon">'.esc_html( $data['heading'] ).'</span>';
				                                    }
				                                    if(!empty( $data['title'] )){
				                                        echo '<h1 class="hero-title" data-ani="slideinup" data-ani-delay="0.4s">'.esc_html( $data['title'] ).'</h1>';
				                                    }
			                                        echo '<div class="btn-group justify-content-center" data-ani="slideinup" data-ani-delay="0.8s">';
			                                        	if(!empty( $data['button_text'] )){
				                                            echo '<a href="'.esc_url( $data['button_url'] ).'" class="th-btn th_btn style2">'.esc_html( $data['button_text'] ).' <i class="fas fa-arrow-up-right"></i></a>';
				                                        }
				                                        if(!empty( $data['button_text2'] )){
				                                            echo '<a href="'.esc_url( $data['button_url2'] ).'" class="th-btn th_btn style3 text-white">'.esc_html( $data['button_text2'] ).' <i class="fas fa-arrow-up-right"></i></a>';
				                                        }

			                                            
			                                        echo '</div>';
			                                    echo '</div>';
			                                echo '</div>';
			                                if(!empty( $data['image']['url'] )){
				                                echo '<div class="col-xl-7 col-lg-6">';
				                                    echo '<div class="hero-3-img">';
				                                        echo '<div class="img-main" data-ani="slideinright" data-ani-delay="0.8s">';
				                                            echo kars_img_tag( array(
																'url'   => esc_url( $data['image']['url'] ),
															));
				                                        echo '</div>';
				                                    echo '</div>';
				                                echo '</div>';
				                            }
			                            echo '</div>';
			                        echo '</div>';
			                    echo '</div>';
			                echo '</div>';
			            }
		                
		            echo '</div>';
		        echo '</div>';
		        echo '<div class="hero-slider-3-bottom">';
		            echo '<div class="container">';
		                echo '<div class="row justify-content-between">';
		                	if(!empty( $settings['page_text'] )){
			                    echo '<div class="col-lg-4">';
			                        echo '<div class="slider-3-scroll-down scroll-down">';
			                            echo '<span class="scroll-text">'.esc_html( $settings['page_text'] ).'</span>';
			                            echo '<a href="'.esc_url( $settings['page_id'] ).'" class="scroll-wrap"> <i class="fa-regular fa-arrow-down-long"></i></a>';
			                        echo '</div>';
			                    echo '</div>';
			                }
		                    echo '<div class="col-lg-8">';
		                        echo '<div class="slider-right-wrapper">';
		                            echo '<div class="slider-area slider-3-thumb-area">';
		                                echo '<div class="swiper th-slider thumb-slider3 slider-tab" data-slider-options=\'{"loop":true,"centeredSlides":true,"slideToClickedSlide":true,"watchSlidesVisibility":true,"watchSlidesProgress":true,"centeredSlidesBounds":true,"breakpoints":{"0":{"slidesPerView":3},"576":{"slidesPerView":"5"}}}\'>';
		                                    echo '<div class="swiper-wrapper">';
		                                    	foreach( $settings['features3'] as $data ){
		                                    		if(!empty( $data['image']['url'] )){
				                                        echo '<div class="swiper-slide">';
				                                            echo '<div class="tab-btn slider-3-thumb-box">';
				                                                echo kars_img_tag( array(
																	'url'   => esc_url( $data['image']['url'] ),
																));
				                                            echo '</div>';
				                                        echo '</div>';
				                                    }
			                                    }
		                                    echo '</div>';
		                                echo '</div>';
		                            echo '</div>';
		                        echo '</div>';
		                    echo '</div>';
		                echo '</div>';
		            echo '</div>';
		        echo '</div>';
		    echo '</div>';
		}elseif( $settings['layout_style'] == '4' ){
			echo '<div class="th-hero-wrapper hero-4" id="hero">';

		        echo '<div class="slider-pagination">';
		            echo '<button data-slider-prev="#heroSlider4" class="slider-arrow default show-all style-2"><i class="far fa-arrow-left"></i></button>';
		            echo '<button data-slider-next="#heroSlider4" class="slider-arrow default show-all style-2"><i class="far fa-arrow-right"></i></button>';
		        echo '</div>';

		        echo '<div class="swiper th-slider" id="heroSlider4" data-slider-options=\'{"effect":"fade", "autoHeight": "true"}\'>';
		            echo '<div class="swiper-wrapper">';

		                foreach( $settings['features4'] as $data ){

		                	$bg = $data['image']['url'] ? $data['image']['url'] : '#';

			                echo '<div class="swiper-slide">';
			                    echo '<div class="hero-inner" data-bg-src="'.esc_url( $bg ).'">';
			                        echo '<div class="container">';
			                            echo '<div class="row gy-4 gx-40 align-items-center">';
			                                echo '<div class="col-xl-5 col-lg-6">';
			                                    echo '<div class="hero-style4">';
			                                    	if(!empty( $data['price'] )){
				                                        echo '<span class="hero4-sub-title" data-ani="slideinup" data-ani-delay="0.2s">'.esc_html( $data['price'] ).'</span>';
				                                    }
				                                    if(!empty( $data['title'] )){
				                                        echo '<h1 class="hero-title" data-ani="slideinup" data-ani-delay="0.4s">'.wp_kses_post( $data['title'] ).'</h1>';
				                                    }
				                                    if(!empty( $data['button_text'] )){
				                                        echo '<div class="btn-group justify-content-center" data-ani="slideinup" data-ani-delay="0.8s">';
				                                            echo '<a href="'.esc_url( $data['button_url'] ).'" class="th-btn style2">'.wp_kses_post( $data['button_text'] ).'<i class="fas fa-arrow-up-right"></i></a>';
				                                        echo '</div>';
				                                    }
			                                    echo '</div>';
			                                echo '</div>';
			                           echo ' </div>';
			                        echo '</div>';
			                    echo '</div>';
			                echo '</div>';
			            }
		                
		            echo '</div>';
		        echo '</div>';
		    echo '</div>';
		}elseif( $settings['layout_style'] == '5' ){
			$bg = $settings['bg']['url'] ? $settings['bg']['url'] : '#';

			echo '<div class="th-hero-wrapper hero-5 th-container22  " id="hero">';
		        echo '<div class="hero-inner" data-bg-src="'.esc_url( $bg ).'">';
		            echo '<div class="container">';
		                echo '<div class="row gy-4 gx-40 align-items-center  justify-content-center">';
		                    echo '<div class="col-xl-8 col-lg-9">';
		                        echo '<div class="hero-style5">';
		                        	if(!empty( $settings['s_title'] )){
			                            echo '<h1 class="hero-title">'.wp_kses_post( $settings['s_title'] ).'</h1>';
			                        }
			                        if(!empty( $settings['btn_text'] )){
			                            echo '<div class="btn-group justify-content-center">';
			                                echo '<a href="'.esc_url( $settings['btn_url'] ).'" class="th-btn style2 pill">'.esc_html( $settings['btn_text'] ).'<i class="fas fa-arrow-up-right"></i></a>';
			                            echo '</div>';
			                        }
		                        echo '</div>';
		                    echo '</div>';
		                    if($settings['show_filter'] == 'yes'){
			                    echo '<div class="col-lg-12">';
			                        echo '<div class="reservation-area style-5">';
			                            echo '<div class="container th-container">';
			                                echo '<div class="reservation-wrapper">';
			                                    echo '<div class="reservation-form">';
							                    	echo do_shortcode( '[directorist_search_listing]' );
			                                    echo '</div>';
			                                echo '</div>';
			                            echo '</div>';
			                        echo '</div>';
			                    echo '</div>';
			                }
		                echo '</div>';
		            echo '</div>';
		        echo '</div>';
		        if(!empty( $settings['thumb']['url'] )){
			        echo '<div class="hero5-bottom">';
			            echo kars_img_tag( array(
							'url'   => esc_url( $settings['thumb']['url'] ),
						));
			        echo '</div>';
			    }
		    echo '</div>';
		}else{
			$bg = $settings['bg']['url'] ? $settings['bg']['url'] : '#';

			echo '<div class="th-hero-wrapper hero-6 " id="hero">';
		        echo '<div class="th-hero-bg hero-6-bg" data-bg-src="'.esc_url( $bg ).'"></div>';
		        echo '<div class="container">';
		            echo '<div class="row flex-wrap-reverse gy-3">';
		                echo '<div class="col-xl-6 col-lg-7">';
		                    echo '<div class="hero-6-left-wrap">';
		                        echo '<div class="hero-left-box">';

		                        	foreach( $settings['features5'] as $data ){
			                            echo '<div class="single-box">';
			                            	if(!empty( $data['label'] )){
				                                echo '<span>'.esc_html( $data['label'] ).'</span>';
				                            }
				                            if(!empty( $data['value'] )){
				                                echo '<h5>'.esc_html( $data['value'] ).'</h5>';
				                            }
			                            echo '</div>';
			                        }
		                            

		                        echo '</div>';
		                        if(!empty( $settings['s_title'] )){
			                        echo '<div class="bottom-text">';
			                            echo '<h5>'.esc_html( $settings['s_title'] ).'</h5>';
			                        echo '</div>';
			                    }
		                    echo '</div>';
		                echo '</div>';
		                if(!empty( $settings['prod'] )){
			                echo '<div class="col-xl-6 col-lg-5 ps-xl-5">';
			                    echo '<div class="hero-6-right-content">';
			                        
			                    	echo wp_kses_post( $settings['prod'] );
			                        
			                    echo '</div>';
			                echo '</div>';
			            }
		            echo '</div>';
		        echo '</div>';
		    echo '</div>';
		}
	}
}