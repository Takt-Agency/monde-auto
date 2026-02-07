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
class kars_Listing_Filter extends Widget_Base {

	public function get_name() {
		return 'karslistingfilter';
	}
	public function get_title() {
		return __( 'Listing Filter', 'kars' );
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
				'label'		 	=> __( 'Listing Filter', 'kars' ),
				'tab' 			=> Controls_Manager::TAB_CONTENT,
				
			]
        );

		kars_select_field( $this, 'layout_style', 'Layout Style', [ 'Style One' , 'Style Two' ] );

		kars_general_fields( $this, 'title', 'Title', 'TEXTAREA2', 'Title', ['1','2'] );
		kars_general_fields( $this, 'desc', 'Description', 'TEXTAREA', 'Title', ['1','2'] );
		kars_general_fields( $this, 'btn', 'Button Text', 'TEXTAREA2', 'View Details', ['1','2'] );

		$this->add_control(
			'show_tab',
			[
				'label' 		=> __( 'Show Tab 1 ?', 'kars' ),
				'type' 			=> Controls_Manager::SWITCHER,
				'label_on' 		=> __( 'Show', 'kars' ),
				'label_off' 	=> __( 'Hide', 'kars' ),
				'return_value' 	=> 'yes',
				'default' 		=> 'yes',
				'condition'	=> ['layout_style' => ['1','2']]
			]
		);
		$this->add_control(
			'show_tab2',
			[
				'label' 		=> __( 'Show Tab 2 ?', 'kars' ),
				'type' 			=> Controls_Manager::SWITCHER,
				'label_on' 		=> __( 'Show', 'kars' ),
				'label_off' 	=> __( 'Hide', 'kars' ),
				'return_value' 	=> 'yes',
				'default' 		=> 'yes',
				'condition'	=> ['layout_style' => ['1','2']]
			]
		);
		$this->add_control(
			'show_tab3',
			[
				'label' 		=> __( 'Show Tab 3 ?', 'kars' ),
				'type' 			=> Controls_Manager::SWITCHER,
				'label_on' 		=> __( 'Show', 'kars' ),
				'label_off' 	=> __( 'Hide', 'kars' ),
				'return_value' 	=> 'yes',
				'default' 		=> 'yes',
				'condition'	=> ['layout_style' => ['1','2']]
			]
		);

		$this->end_controls_section();


		// ------------------------------------tab 1 ----------------------------------------//


		$this->start_controls_section(
			'tab_section',
			[
				'label' 	=> __( 'Tab 1', 'kars' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
				'condition'	=> ['show_tab' => ['yes']]
			]
        );
		kars_general_fields( $this, 'tab_title', 'Tab Title', 'TEXTAREA2', 'Featured Cars' );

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
			]
		);


        $this->end_controls_section();





        // ------------------------------------tab 2 ----------------------------------------//


		$this->start_controls_section(
			'tab_section2',
			[
				'label' 	=> __( 'Tab 2', 'kars' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
				'condition'	=> ['show_tab2' => ['yes']]
			]
        );
		kars_general_fields( $this, 'tab_title2', 'Tab Title', 'TEXTAREA2', 'Featured Cars' );

		$repeater = new Repeater();
		kars_media_fields($repeater, 'image', 'Icon Image');
		kars_general_fields($repeater, 'title', 'Title', 'TEXTAREA2', 'Sedan');
		kars_general_fields($repeater, 'listed_by', 'listed by', 'TEXTAREA2', 'Sedan');
		kars_general_fields($repeater, 'feature', 'Features', 'WYSIWYG', 'Sedan');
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
			]
		);


        $this->end_controls_section();


        // ------------------------------------tab 3 ----------------------------------------//


		$this->start_controls_section(
			'tab_section3',
			[
				'label' 	=> __( 'Tab 3', 'kars' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
				'condition'	=> ['show_tab3' => ['yes']]
			]
        );
		kars_general_fields( $this, 'tab_title3', 'Tab Title', 'TEXTAREA2', 'Featured Cars' );

		$repeater = new Repeater();
		kars_media_fields($repeater, 'image', 'Icon Image');
		kars_general_fields($repeater, 'title', 'Title', 'TEXTAREA2', 'Sedan');
		kars_general_fields($repeater, 'listed_by', 'listed by', 'TEXTAREA2', 'Sedan');
		kars_general_fields($repeater, 'feature', 'Features', 'WYSIWYG', 'Sedan');
		kars_general_fields($repeater, 'price', 'Price', 'TEXT', 'Sedan');
		kars_general_fields($repeater, 'url', 'URL', 'TEXT', 'Sedan');

		
		$this->add_control(
			'listing3',
			[
				'label' 		=> __( 'Listing', 'kars' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'title' 	=> __( '120cc', 'kars' ),
					],
				],
			]
		);


        $this->end_controls_section();

        //---------------------------------------
			//Style Section Start
		//---------------------------------------
		kars_common_style_fields( $this, '02', 'sectin Title', '{{WRAPPER}} .sec-title' );
		kars_common_style_fields( $this, '03', 'sectin Description', '{{WRAPPER}} .desc' );


		kars_common_style_fields( $this, '14', 'Lisitng Title', '{{WRAPPER}} .box-title', ['1','2'], '--title-color' );
		kars_common_style_fields( $this, '15', 'Lisitng Price', '{{WRAPPER}} .car-bottom', ['1','2'], '--theme-color' );


		// //------Button Style-------
		kars_button_style_fields( $this, '16', 'Button Styling', '{{WRAPPER}} .th_btn' );

	}

	protected function render() {

        $settings = $this->get_settings_for_display();

        if( $settings['layout_style'] == '1' ){
	        echo '<div class="feature-sec-1">';
		        echo '<div class="container">';
		            echo '<div class="row justify-content-lg-between justify-content-center">';
		                echo '<div class="col-xxl-7 col-xl-9">';
		                    echo '<div class="title-area text-center text-lg-start">';
		                    	if( !empty( $settings['title'] ) ){
			                        echo '<h2 class="sec-title">'.esc_html( $settings['title'] ).'</h2>';
			                    }
			                    if( !empty( $settings['desc'] ) ){
			                        echo '<p class="desc pe-lg-5 me-xl-5">'.esc_html( $settings['desc'] ).'</p>';
			                    }
		                    echo '</div>';
		                echo '</div>';
		                echo '<div class="col-auto mt-2">';
		                    echo '<div class="sec-btn">';
		                        echo '<ul class="nav nav-tabs custom" id="myTabContentF1h11" role="tablist">';

		                        	if( ! empty( $settings['show_tab'] ) ){
		                        		if( !empty( $settings['tab_title'] ) ){
				                           	echo ' <li class="nav-item" role="presentation">';
				                                echo '<button class="nav-link active" id="tab-1-tab" data-bs-toggle="tab" data-bs-target="#tab-1" type="button" role="tab" aria-controls="tab-1" aria-selected="true">'.esc_html( $settings['tab_title'] ).'</button>';
				                                    
				                            echo '</li>';
				                        }
			                        }
			                        if( ! empty( $settings['show_tab2'] ) ){
		                        		if( !empty( $settings['tab_title2'] ) ){
				                           	echo ' <li class="nav-item" role="presentation">';
				                                echo '<button class="nav-link" id="tab-2-tab" data-bs-toggle="tab" data-bs-target="#tab-2" type="button" role="tab" aria-controls="tab-2" aria-selected="false">'.esc_html( $settings['tab_title2'] ).'</button>';
				                                    
				                            echo '</li>';
				                        }
			                        }
			                        if( ! empty( $settings['show_tab3'] ) ){
		                        		if( !empty( $settings['tab_title3'] ) ){
				                           	echo ' <li class="nav-item" role="presentation">';
				                                echo '<button class="nav-link" id="tab-3-tab" data-bs-toggle="tab" data-bs-target="#tab-3" type="button" role="tab" aria-controls="tab-3" aria-selected="false">'.esc_html( $settings['tab_title3'] ).'</button>';
				                                    
				                            echo '</li>';
				                        }
			                        }
		                        echo '</ul>';
		                    echo '</div>';
		                echo '</div>';
		            echo '</div>';

		            echo '<div class="tab-content" id="myTabContentF1h1">';

		            	if( ! empty( $settings['show_tab'] ) ){
			                echo '<div class="tab-pane fade show active" id="tab-1" role="tabpanel" aria-labelledby="tab-1-tab">';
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
					                                        echo '<h6 class="box-title">'.esc_html( $data['price'] ).'</h6>';
					                                    }
					                                    if(!empty( $settings['btn'] )){
					                                        echo '<a class="th-btn th_btn sm style3" href="'.esc_url( $data['url'] ).'">'.esc_html( $settings['btn'] ).' <i class="fas fa-arrow-up-right"></i></a>';
					                                    }
				                                    echo '</div>';
				                                echo '</div>';
				                            echo '</div>';
				                        echo '</div>';
				                    }
			                    echo '</div>';
			                echo '</div>';
			            }
			            if( ! empty( $settings['show_tab2'] ) ){
			                echo '<div class="tab-pane fade" id="tab-2" role="tabpanel" aria-labelledby="tab-2-tab">';
			                    echo '<div class="row gy-30 justify-content-center">';
			                    	foreach( $settings['listing2'] as $data ){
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
					                                        echo '<h6 class="box-title">'.esc_html( $data['price'] ).'</h6>';
					                                    }
					                                    if(!empty( $settings['btn'] )){
					                                        echo '<a class="th-btn th_btn sm style3" href="'.esc_url( $data['url'] ).'">'.esc_html( $settings['btn'] ).' <i class="fas fa-arrow-up-right"></i></a>';
					                                    }
				                                    echo '</div>';
				                                echo '</div>';
				                            echo '</div>';
				                        echo '</div>';
				                    }
			                    echo '</div>';
			                echo '</div>';
			            }
			            if( ! empty( $settings['show_tab3'] ) ){
			                echo '<div class="tab-pane fade" id="tab-3" role="tabpanel" aria-labelledby="tab-3-tab">';
			                    echo '<div class="row gy-30 justify-content-center">';
			                    	foreach( $settings['listing3'] as $data ){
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
					                                        echo '<h6 class="box-title">'.esc_html( $data['price'] ).'</h6>';
					                                    }
					                                    if(!empty( $settings['btn'] )){
					                                        echo '<a class="th-btn th_btn sm style3" href="'.esc_url( $data['url'] ).'">'.esc_html( $settings['btn'] ).' <i class="fas fa-arrow-up-right"></i></a>';
					                                    }
				                                    echo '</div>';
				                                echo '</div>';
				                            echo '</div>';
				                        echo '</div>';
				                    }
			                    echo '</div>';
			                echo '</div>';
			            }
		            echo '</div>';
		        echo '</div>';
		    echo '</div>';
		}else{
			echo '<div class="brows-sec-2 space">';
		        echo '<div class="container">';
		            echo '<div class="row justify-content-lg-between justify-content-center align-items-center">';
		                echo '<div class="col-xxl-5 col-xl-6">';
		                    echo '<div class="title-area text-center text-lg-start">';
		                    	if( !empty( $settings['title'] ) ){
			                        echo '<h2 class="sec-title">'.esc_html( $settings['title'] ).'</h2>';
			                    }
			                    if( !empty( $settings['desc'] ) ){
			                        echo '<p class="desc pe-lg-3">'.esc_html( $settings['desc'] ).'</p>';
			                    }
		                    echo '</div>';
		                echo '</div>';
		                echo '<div class="col-auto mt-2">';
		                    echo '<div class="sec-btn">';
		                        echo '<ul class="nav nav-tabs custom" id="myTab" role="tablist">';
		                        	if( ! empty( $settings['show_tab'] ) ){
		                        		if( !empty( $settings['tab_title'] ) ){
				                           	echo ' <li class="nav-item" role="presentation">';
				                                echo '<button class="nav-link brows-2-tab-link active" id="featured-cars-tab" data-bs-toggle="tab" data-bs-target="#featured-cars" type="button" role="tab" aria-controls="featured-cars" aria-selected="true">'.esc_html( $settings['tab_title'] ).'</button>';
				                                    
				                            echo '</li>';
				                        }
			                        }
			                        if( ! empty( $settings['show_tab2'] ) ){
		                        		if( !empty( $settings['tab_title2'] ) ){
				                           	echo ' <li class="nav-item" role="presentation">';
				                                echo '<button class="nav-link brows-2-tab-link" id="recent-cars-tab" data-bs-toggle="tab" data-bs-target="#recent-cars" type="button" role="tab" aria-controls="recent-cars" aria-selected="false">'.esc_html( $settings['tab_title2'] ).'</button>';
				                                    
				                            echo '</li>';
				                        }
			                        }
			                        if( ! empty( $settings['show_tab3'] ) ){
		                        		if( !empty( $settings['tab_title3'] ) ){
				                           	echo ' <li class="nav-item" role="presentation">';
				                                echo '<button class="nav-link brows-2-tab-link" id="popular-cars-tab" data-bs-toggle="tab" data-bs-target="#popular-cars" type="button" role="tab" aria-controls="popular-cars" aria-selected="false">'.esc_html( $settings['tab_title3'] ).'</button>';
				                                    
				                            echo '</li>';
				                        }
			                        }
		                        echo '</ul>';
		                    echo '</div>';
		                echo '</div>';
		            echo '</div>';

		            echo '<div class="tab-content" id="myTabContent">';
		                echo '<div class="tab-pane fade show active" id="featured-cars" role="tabpanel" aria-labelledby="featured-cars-tab">';
		                    echo '<div class="slider-wrap">';
		                        echo '<div class="swiper th-slider brows-slider-2 browsSlider2" data-slider-options=\'{"breakpoints":{"0":{"slidesPerView":1},"576":{"slidesPerView":"1"},"768":{"slidesPerView":"2"},"992":{"slidesPerView":"3"},"1400":{"slidesPerView":"4"}}}\'>';
		                            echo '<div class="swiper-wrapper">';
		                                
		                            	foreach( $settings['listing2'] as $data ){
					                    	echo '<div class="swiper-slide">';
					                            echo '<div class="feature-list-1 brows-2-style">';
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
						                                        echo '<h6 class="box-title">'.esc_html( $data['price'] ).'</h6>';
						                                    }
						                                    if(!empty( $settings['btn'] )){
						                                        echo '<a class="th-btn sm style3 pill text-white th_btn" href="'.esc_url( $data['url'] ).'">'.esc_html( $settings['btn'] ).' <i class="fas fa-arrow-up-right"></i></a>';
						                                    }
					                                    echo '</div>';
					                                echo '</div>';
					                            echo '</div>';
					                        echo '</div>';
					                    }
		                            echo '</div>';
		                            echo '<div class="pagination-count-wrap browse-2">';
		                                echo '<div class="pagination-wrap">';
		                                    echo '<div class="slider-pagination"></div>';
		                                echo '</div>';
		                            echo '</div>';
		                        echo '</div>';
		                        echo '<button data-slider-prev=".browsSlider2" class="slider-arrow slider-prev brows-2"><i class="far fa-arrow-left"></i></button>';
		                        echo '<button data-slider-next=".browsSlider2" class="slider-arrow slider-next brows-2"><i class="far fa-arrow-right"></i></button>';
		                    echo '</div>';
		                echo '</div>';
		                echo '<div class="tab-pane fade" id="recent-cars" role="tabpanel" aria-labelledby="recent-cars-tab">';
		                    echo '<div class="slider-wrap">';
		                        echo '<div class="swiper th-slider brows-slider-2 browsSlider3" data-slider-options=\'{"breakpoints":{"0":{"slidesPerView":1},"576":{"slidesPerView":"1"},"768":{"slidesPerView":"2"},"992":{"slidesPerView":"3"},"1400":{"slidesPerView":"4"}}}\'>';
		                            echo '<div class="swiper-wrapper">';
		                                
		                            	foreach( $settings['listing2'] as $data ){
					                    	echo '<div class="swiper-slide">';
					                            echo '<div class="feature-list-1 brows-2-style">';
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
						                                        echo '<h6 class="box-title">'.esc_html( $data['price'] ).'</h6>';
						                                    }
						                                    if(!empty( $settings['btn'] )){
						                                        echo '<a class="th-btn sm style3 pill text-white th_btn" href="'.esc_url( $data['url'] ).'">'.esc_html( $settings['btn'] ).' <i class="fas fa-arrow-up-right"></i></a>';
						                                    }
					                                    echo '</div>';
					                                echo '</div>';
					                            echo '</div>';
					                        echo '</div>';
					                    }

		                            echo '</div>';
		                        echo '</div>';
		                        echo '<button data-slider-prev=".browsSlider3" class="slider-arrow slider-prev brows-2"><i class="far fa-arrow-left"></i></button>';
		                        echo '<button data-slider-next=".browsSlider3" class="slider-arrow slider-next brows-2"><i class="far fa-arrow-right"></i></button>';
		                    echo '</div>';
		                echo '</div>';
		                echo '<div class="tab-pane fade" id="popular-cars" role="tabpanel" aria-labelledby="popular-cars-tab">';
		                    echo '<div class="slider-wrap">';
		                        echo '<div class="swiper th-slider brows-slider-2 browsSlider4" data-slider-options=\'{"breakpoints":{"0":{"slidesPerView":1},"576":{"slidesPerView":"1"},"768":{"slidesPerView":"2"},"992":{"slidesPerView":"3"},"1400":{"slidesPerView":"4"}}}\'>';
		                            echo '<div class="swiper-wrapper">';
		                                
		                            	foreach( $settings['listing3'] as $data ){
					                    	echo '<div class="swiper-slide">';
					                            echo '<div class="feature-list-1 brows-2-style">';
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
						                                        echo '<h6 class="box-title">'.esc_html( $data['price'] ).'</h6>';
						                                    }
						                                    if(!empty( $settings['btn'] )){
						                                        echo '<a class="th-btn sm style3 pill text-white th_btn" href="'.esc_url( $data['url'] ).'">'.esc_html( $settings['btn'] ).' <i class="fas fa-arrow-up-right"></i></a>';
						                                    }
					                                    echo '</div>';
					                                echo '</div>';
					                            echo '</div>';
					                        echo '</div>';
					                    }

		                            echo '</div>';
		                        echo '</div>';
		                        echo '<button data-slider-prev=".browsSlider4" class="slider-arrow slider-prev brows-2"><i class="far fa-arrow-left"></i></button>';
		                        echo '<button data-slider-next=".browsSlider4" class="slider-arrow slider-next brows-2"><i class="far fa-arrow-right"></i></button>';
		                    echo '</div>';
		                echo '</div>';
		                echo '<div class="tab-pane fade" id="boat11" role="tabpanel" aria-labelledby="boat11-tab">';
		                    echo '<div class="slider-wrap">';
		                        echo '<div class="swiper th-slider brows-slider-2 browsSlider5" data-slider-options=\'{"breakpoints":{"0":{"slidesPerView":1},"576":{"slidesPerView":"1"},"768":{"slidesPerView":"2"},"992":{"slidesPerView":"3"},"1400":{"slidesPerView":"4"}}}\'>';
		                            echo '<div class="swiper-wrapper">';

		                            	foreach( $settings['listing4'] as $data ){
					                    	echo '<div class="swiper-slide">';
					                            echo '<div class="feature-list-1 brows-2-style">';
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
						                                        echo '<h6 class="box-title">'.esc_html( $data['price'] ).'</h6>';
						                                    }
						                                    if(!empty( $settings['btn'] )){
						                                        echo '<a class="th-btn sm style3 pill text-white th_btn" href="'.esc_url( $data['url'] ).'">'.esc_html( $settings['btn'] ).' <i class="fas fa-arrow-up-right"></i></a>';
						                                    }
					                                    echo '</div>';
					                                echo '</div>';
					                            echo '</div>';
					                        echo '</div>';
					                    }
		                            echo '</div>';
		                        echo '</div>';
		                        echo '<button data-slider-prev=".browsSlider5" class="slider-arrow slider-prev brows-2"><i class="far fa-arrow-left"></i></button>';
		                        echo '<button data-slider-next=".browsSlider5" class="slider-arrow slider-next brows-2"><i class="far fa-arrow-right"></i></button>';
		                    echo '</div>';
		                echo '</div>';
		            echo '</div>';
		        echo '</div>';
		    echo '</div>';
		}

	}
}