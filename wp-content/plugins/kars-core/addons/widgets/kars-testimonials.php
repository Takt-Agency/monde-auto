<?php
use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Utils;
use \Elementor\Repeater;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Group_Control_Box_Shadow;
/**
 *
 * Testimonial Slider Widget .
 *
 */
class kars_Testimonial extends Widget_Base{

	public function get_name() {
		return 'karstestimonialslider';
	}
	public function get_title() {
		return __( 'Testimonials', 'kars' );
	}
	public function get_icon() {
		return 'th-icon';
    }
	public function get_categories() {
		return [ 'kars' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'testimonial_slider_section',
			[
				'label' 	=> __( 'Testimonial Slider', 'kars' ), 
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
		);

		kars_select_field( $this, 'layout_style', 'Layout Style',[ 'Style One', 'Style Two', 'Style Three', 'Style Four' ] );

		kars_media_fields( $this, 'quote', 'Quote Image', [ '1','3','4' ] );

		kars_general_fields( $this, 'title', 'Title', 'TEXTAREA2', 'Title', ['2'] );
		kars_general_fields( $this, 'subtitle', 'Subtitle', 'TEXTAREA', 'Title', ['2'] );

		kars_media_fields( $this, 'thumb', 'Thumb Image', ['2'] );


		$repeater = new Repeater();

		kars_media_fields( $repeater, 'client_image', 'Client Image' );
		kars_general_fields( $repeater, 'title', 'Title', 'TEXT', 'Title' );
		kars_general_fields( $repeater, 'client_name', 'Client Name', 'TEXT', 'Alex Michel' );
		kars_general_fields( $repeater, 'client_desig', 'Client Designation', 'TEXT', 'Ui/Ux Designer' );
		kars_general_fields( $repeater, 'client_feedback', 'Client Feedback', 'TEXTAREA', 'Our knowledgeable technicians are happy to provide tips' );
		kars_general_fields( $repeater, 'client_rating_text', 'Client Rating Text', 'TEXT', 'Ui/Ux Designer' );

		kars_select_field( $repeater, 'client_rating', 'Client Rating', [ 'One Star', 'Two Star', 'Three Star', 'Four Star', 'Five Star' ] );

		$this->add_control(
			'slides',
			[
				'label' 		=> __( 'Slides', 'kars' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'client_image'	=> Utils::get_placeholder_image_src(),
					],
				],
				'title_field' 	=> '{{{ client_name }}}',
				'condition'		=> [ 
					'layout_style' => [ '1','2','3','4' ],
				],
			]
		);

		kars_switcher_fields( $this, 'show_SLIDER', 'Show as slider?', ['1'] );

		$this->end_controls_section();

        //---------------------------------------
			//Style Section Start
		//---------------------------------------
		
		//-------Name Style-------
		kars_common_style_fields( $this, 'title', 'Title', '{{WRAPPER}} .title', ['1'] );
		kars_common_style_fields( $this, 'name', 'Name', '{{WRAPPER}} .name' );
		//-------Designation Style-------
		kars_common_style_fields( $this, 'designation', 'Designation', '{{WRAPPER}} .desig' );
		//-------Feedback Style-------
		kars_common_style_fields( $this, 'feedback', 'Feedback', '{{WRAPPER}} .text' );
		
	}

	protected function render() {

		$settings = $this->get_settings_for_display();

		if( $settings['layout_style'] == '1' ){
			echo '<div class="row gy-4 justify-content-center">';
                echo '<div class="testi-card-slide">';
                	if($settings['show_SLIDER'] == 'yes'){
                    	echo '<div class="swiper has-shadow th-slider" id="testiSlide1" data-slider-options=\'{"loop":true,"breakpoints":{"0":{"slidesPerView":1},"576":{"slidesPerView":"1"},"768":{"slidesPerView":"1"},"992":{"slidesPerView":"2"},"1200":{"slidesPerView":"3"}}}\'>';
                        echo '<div class="swiper-wrapper">';
                    }else{
                    	echo '<div class="row gy-4 justify-content-center">';
                    }
                           	foreach( $settings['slides'] as $data ){ 
                           		if($settings['show_SLIDER'] == 'yes'){
		                            echo '<div class="swiper-slide">';
		                        }else{
		                        	echo '<div class="col-xl-4 col-md-6">';
		                        }

	                                echo '<div class="testi-block" dir="ltr">';
	                                    echo '<div class="testi-block-top">';
	                                    	if(!empty($data['client_image']['url'])){
		                                        echo '<div class="box-img">';
		                                            echo kars_img_tag( array(
														'url'	=> esc_url( $data['client_image']['url'] ),
													) );
		                                        echo '</div>';
		                                    }
	                                        echo '<div class="content">';
	                                            echo '<div class="box-review">';
	                                                if( $data['client_rating'] == '1' ){
														echo '<i class="fa-sharp fa-solid fa-star"></i>';
														echo '<i class="fa-sharp fa-regular fa-star"></i>';
														echo '<i class="fa-sharp fa-regular fa-star"></i>';
														echo '<i class="fa-sharp fa-regular fa-star"></i>';
														echo '<i class="fa-sharp fa-regular fa-star"></i>';
													}elseif( $data['client_rating'] == '2' ){
														echo '<i class="fa-sharp fa-solid fa-star"></i>';
														echo '<i class="fa-sharp fa-solid fa-star"></i>';
														echo '<i class="fa-sharp fa-regular fa-star"></i>';
														echo '<i class="fa-sharp fa-regular fa-star"></i>';
														echo '<i class="fa-sharp fa-regular fa-star"></i>';
													}elseif( $data['client_rating'] == '3' ){
														echo '<i class="fa-sharp fa-solid fa-star"></i>';
														echo '<i class="fa-sharp fa-solid fa-star"></i>';
														echo '<i class="fa-sharp fa-solid fa-star"></i>';
														echo '<i class="fa-sharp fa-regular fa-star"></i>';
														echo '<i class="fa-sharp fa-regular fa-star"></i>';
													}elseif( $data['client_rating'] == '4' ){
														echo '<i class="fa-sharp fa-solid fa-star"></i>';
														echo '<i class="fa-sharp fa-solid fa-star"></i>';
														echo '<i class="fa-sharp fa-solid fa-star"></i>';
														echo '<i class="fa-sharp fa-solid fa-star"></i>';
														echo '<i class="fa-sharp fa-regular fa-star"></i>';
													}else{
														echo '<i class="fa-sharp fa-solid fa-star"></i>';
														echo '<i class="fa-sharp fa-solid fa-star"></i>';
														echo '<i class="fa-sharp fa-solid fa-star"></i>';
														echo '<i class="fa-sharp fa-solid fa-star"></i>';
														echo '<i class="fa-sharp fa-solid fa-star"></i>';
													}
	                                                
													if(!empty($data['client_rating_text'])){
		                                                echo '<div class="rating">';
		                                                    echo '<span>'.esc_html( $data['client_rating_text'] ).'</span>';
		                                                echo '</div>';
		                                            }
	                                            echo '</div>';
	                                            if(!empty($data['title'])){
		                                            echo '<h3 class="box-title title">'.esc_html( $data['title'] ).'</h3>';
		                                        }
	                                            if(!empty($data['client_feedback'])){
					                                echo '<p class="box-text text">'.esc_html( $data['client_feedback'] ).'</p>';
					                            }
	                                            echo '<div class="content-bottom">';
	                                                echo '<div class="left">';
	                                                	if(!empty($data['client_name'])){
															echo '<h3 class="name-title name">'.esc_html( $data['client_name'] ).'</h3>';
														}
														if(!empty($data['client_desig'])){
															echo '<p class="box-desig desig">'.esc_html( $data['client_desig'] ).'</p>';
														}
	                                                echo '</div>';
	                                                if(!empty( $settings['quote']['url'] )){
						                                echo '<div class="right">';
						                                    echo kars_img_tag( array(
																'url'	=> esc_url( $settings['quote']['url'] ),
															) );
						                                echo '</div>';
						                            }
	                                            echo '</div>';

	                                        echo '</div>';
	                                    echo '</div>';
	                                echo '</div>';
	                            echo '</div>';
	                        }
                        echo '</div>';
                        if($settings['show_SLIDER'] == 'yes'){
	                        echo '<div class="pagination-count-wrap border-style">';
	                            echo '<div class="pagination-wrap">';
	                                echo '<div class="slider-pagination"></div>';
	                            echo '</div>';
	                            echo '<div class="slider-pagination2"></div>';
	                        echo '</div>';
	                    }
                    if($settings['show_SLIDER'] == 'yes'){
	                    echo '</div>';
	                    echo '<button data-slider-prev="#testiSlide1" class="slider-arrow slider-prev"><i class="far fa-arrow-left"></i></button>';
	                    echo '<button data-slider-next="#testiSlide1" class="slider-arrow slider-next"><i class="far fa-arrow-right"></i></button>';
	                }
                echo '</div>';
            echo '</div>';
		}elseif( $settings['layout_style'] == '2' ){
			echo '<div class="testi-card-area-2 overflow-hidden space-top" id="testi-sec">';
        
		        echo '<div class="container">';
		            echo '<div class="row gy-4 gx-60 justify-content-center">';
		            	if(!empty( $settings['thumb']['url'] )){
			                echo '<div class="col-xl-6 col-lg-6">';
			                    echo '<div class="test-2-imb-box">';
			                        echo kars_img_tag( array(
										'url'	=> esc_url( $settings['thumb']['url'] ),
									) );
			                    echo '</div>';
			                echo '</div>';
			            }
		                echo '<div class="col-xl-6 col-lg-6">';
		                    echo '<div class="title-area">';
		                    	if( !empty( $settings['subtitle'] ) ){
			                        echo '<span class="sub-title">'.esc_html( $settings['subtitle'] ).'</span>';
			                    }
			                    if( !empty( $settings['title'] ) ){
			                        echo '<h2 class="sec-title">'.esc_html( $settings['title'] ).'</h2>';
			                    }
		                    echo '</div>';
		                    echo '<div class="testi-card-slide bg-before">';
		                        echo '<div class="swiper has-shadow th-slider" id="testiSlide2" data-slider-options=\'{"effect":"fade","fadeEffect": { "crossFade": true },"breakpoints":{"0":{"slidesPerView":1},"576":{"slidesPerView":1},"768":{"slidesPerView":1},"992":{"slidesPerView":1},"1200":{"slidesPerView":1}}}\'>';
		                            echo '<div class="swiper-wrapper">';

		                                foreach( $settings['slides'] as $data ){ 
					                        echo '<div class="swiper-slide">';
					                            echo '<div class="testi-block style-2" dir="ltr">';
					                                echo '<div class="content-wrapper">';
					                                	if(!empty($data['client_feedback'])){
							                                echo '<p class="box-text text pe-lg-5">'.esc_html( $data['client_feedback'] ).'</p>';
							                            }
					                                    echo '<div class="auth-info-wrap">';
					                                    	if(!empty($data['client_image']['url'])){
						                                        echo '<div class="thumb">';
						                                            echo kars_img_tag( array(
																		'url'	=> esc_url( $data['client_image']['url'] ),
																	) );
						                                        echo '</div>';
						                                    }
					                                        echo '<div class="right">';
					                                        	if(!empty($data['client_name'])){
																	echo '<h3 class="box-title name">'.esc_html( $data['client_name'] ).'</h3>';
																}
																if(!empty($data['client_desig'])){
																	echo '<p class="box-desig desig">'.esc_html( $data['client_desig'] ).'</p>';
																}
					                                        echo '</div>';
					                                    echo '</div>';
					                                echo '</div>';
					                            echo '</div>';
					                        echo '</div>';
					                    }
		                            echo '</div>';
		                        echo '</div>';
		                        echo '<div class="icon-box testi-card-2-icon">';
		                            echo '<button data-slider-prev="#testiSlide2" class="slider-arrow default slider-prev style-2"><i class="far fa-arrow-left"></i></button>';
		                            echo '<button data-slider-next="#testiSlide2" class="slider-arrow default slider-next style-2"><i class="far fa-arrow-right"></i></button>';
		                        echo '</div>';
		                    echo '</div>';
		                echo '</div>';
		            echo '</div>';
		        echo '</div>';
		    echo '</div>';
		}elseif( $settings['layout_style'] == '3' ){
			echo '<div class="row gy-4 gx-60 align-items-center">';
                echo '<div class="col-lg-12">';
                    echo '<div class="testi-3-slider-wrapper">';
                        echo '<div class="swiper th-slider has-shadow" id="testiSlide_3" data-slider-options=\'{"breakpoints":{"0":{"slidesPerView":1},"576":{"slidesPerView":"1"},"768":{"slidesPerView":"1"},"992":{"slidesPerView":"1"},"1200":{"slidesPerView":"1"}}, "autoHeight": "true"}\'>';
                            echo '<div class="swiper-wrapper">';

                                foreach( $settings['slides'] as $data ){ 
	                                echo '<div class="swiper-slide">';
	                                    echo '<div class="testi-block-3" dir="ltr">';
	                                    	if(!empty( $settings['quote']['url'] )){
		                                        echo '<div class="shape-mockup testi-3-bg-icon" data-ledt="40%">';
		                                            echo kars_img_tag( array(
														'url'	=> esc_url( $settings['quote']['url'] ),
													) );
		                                        echo '</div>';
		                                    }
		                                    if(!empty($data['client_image']['url'])){
		                                        echo '<div class="testi-3-thumb-wrap">';
		                                            echo kars_img_tag( array(
														'url'	=> esc_url( $data['client_image']['url'] ),
													) );
		                                        echo '</div>';
		                                    }
	                                        echo '<div class="right-content">';
	                                            if(!empty($data['client_feedback'])){
					                                echo '<p class="box-text text">'.esc_html( $data['client_feedback'] ).'</p>';
					                            }
	                                            echo '<div class="testi-block-bottom">';
	                                                if(!empty($data['client_name'])){
														echo '<h3 class="box-title name">'.esc_html( $data['client_name'] ).', </h3>';
													}
													if(!empty($data['client_desig'])){
														echo '<p class="box-desig desig">'.esc_html( $data['client_desig'] ).'</p>';
													}
	                                            echo '</div>';
	                                        echo '</div>';
	                                    echo '</div>';
	                                echo '</div>';
	                            }
                            echo '</div>';
                        echo '</div>';
                        echo '<div class="icon-box">';
                            echo '<button data-slider-prev="#testiSlide_3" class="slider-arrow default"><i class="far fa-arrow-left"></i></button>';
                            echo '<button data-slider-next="#testiSlide_3" class="slider-arrow default"><i class="far fa-arrow-right"></i></button>';
                        echo '</div>';
                    echo '</div>';
                echo '</div>';
            echo '</div>';
		}else{
			echo '<div class="testi-4-wrapper">';
                echo '<div class="testi-card-slide">';
                    echo '<div class="swiper has-shadow th-slider" id="testiSlide1" data-slider-options=\'{"loop":true,"breakpoints":{"0":{"slidesPerView":1},"576":{"slidesPerView":"1"},"768":{"slidesPerView":"1"},"992":{"slidesPerView":"2"},"1200":{"slidesPerView":"1"},"1300":{"slidesPerView":"3"}}}\'>';
                        echo '<div class="swiper-wrapper">';

                        	foreach( $settings['slides'] as $data ){ 
	                            echo '<div class="swiper-slide">';
	                                echo '<div class="testi-block style-4" dir="ltr">';
	                                    echo '<div class="testi-block-top">';
	                                        if(!empty($data['client_image']['url'])){
		                                        echo '<div class="box-img">';
		                                            echo kars_img_tag( array(
														'url'	=> esc_url( $data['client_image']['url'] ),
													) );
		                                        echo '</div>';
		                                    }
	                                        echo '<div class="content">';
	                                            echo '<div class="box-review">';
	                                                if( $data['client_rating'] == '1' ){
														echo '<i class="fa-sharp fa-solid fa-star"></i>';
														echo '<i class="fa-sharp fa-regular fa-star"></i>';
														echo '<i class="fa-sharp fa-regular fa-star"></i>';
														echo '<i class="fa-sharp fa-regular fa-star"></i>';
														echo '<i class="fa-sharp fa-regular fa-star"></i>';
													}elseif( $data['client_rating'] == '2' ){
														echo '<i class="fa-sharp fa-solid fa-star"></i>';
														echo '<i class="fa-sharp fa-solid fa-star"></i>';
														echo '<i class="fa-sharp fa-regular fa-star"></i>';
														echo '<i class="fa-sharp fa-regular fa-star"></i>';
														echo '<i class="fa-sharp fa-regular fa-star"></i>';
													}elseif( $data['client_rating'] == '3' ){
														echo '<i class="fa-sharp fa-solid fa-star"></i>';
														echo '<i class="fa-sharp fa-solid fa-star"></i>';
														echo '<i class="fa-sharp fa-solid fa-star"></i>';
														echo '<i class="fa-sharp fa-regular fa-star"></i>';
														echo '<i class="fa-sharp fa-regular fa-star"></i>';
													}elseif( $data['client_rating'] == '4' ){
														echo '<i class="fa-sharp fa-solid fa-star"></i>';
														echo '<i class="fa-sharp fa-solid fa-star"></i>';
														echo '<i class="fa-sharp fa-solid fa-star"></i>';
														echo '<i class="fa-sharp fa-solid fa-star"></i>';
														echo '<i class="fa-sharp fa-regular fa-star"></i>';
													}else{
														echo '<i class="fa-sharp fa-solid fa-star"></i>';
														echo '<i class="fa-sharp fa-solid fa-star"></i>';
														echo '<i class="fa-sharp fa-solid fa-star"></i>';
														echo '<i class="fa-sharp fa-solid fa-star"></i>';
														echo '<i class="fa-sharp fa-solid fa-star"></i>';
													}
	                                                
													if(!empty($data['client_rating_text'])){
		                                                echo '<div class="rating">';
		                                                    echo '<span>'.esc_html( $data['client_rating_text'] ).'</span>';
		                                                echo '</div>';
		                                            }
	                                            echo '</div>';
	                                            if(!empty($data['title'])){
		                                            echo '<h3 class="box-title title">'.esc_html( $data['title'] ).'</h3>';
		                                        }
	                                            if(!empty($data['client_feedback'])){
					                                echo '<p class="box-text text">'.esc_html( $data['client_feedback'] ).'</p>';
					                            }
	                                            echo '<div class="content-bottom">';
	                                                echo '<div class="left">';
	                                                    if(!empty($data['client_name'])){
															echo '<h3 class="name-title name">'.esc_html( $data['client_name'] ).'</h3>';
														}
														if(!empty($data['client_desig'])){
															echo '<p class="box-desig desig">'.esc_html( $data['client_desig'] ).'</p>';
														}
	                                                echo '</div>';
	                                                if(!empty( $settings['quote']['url'] )){
						                                echo '<div class="right">';
						                                    echo kars_img_tag( array(
																'url'	=> esc_url( $settings['quote']['url'] ),
															) );
						                                echo '</div>';
						                            }
	                                            echo '</div>';

	                                        echo '</div>';
	                                    echo '</div>';
	                                echo '</div>';
	                            echo '</div>';
	                        }
                        echo '</div>';
                        echo '<div class="pagination-count-wrap testi-4-style">';
                            echo '<div class="pagination-wrap">';
                                echo '<div class="slider-pagination"></div>';
                            echo '</div>';
                            echo '<div class="slider-pagination2"></div>';
                        echo '</div>';
                    echo '</div>';
                    echo '<div class="test-4-slider-bottom">';
                        echo '<button data-slider-prev="#testiSlide1" class="slider-arrow default radius"><i class="far fa-arrow-left"></i></button>';
                        echo '<button data-slider-next="#testiSlide1" class="slider-arrow default radius"><i class="far fa-arrow-right"></i></button>';
                    echo '</div>';
                echo '</div>';
            echo '</div>';
		}
	}
}