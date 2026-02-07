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
 * Project Widget .
 *
 */
class kars_Project extends Widget_Base {

	public function get_name() {
		return 'karsproject';
	}
	public function get_title() {
		return __( 'Projects', 'kars' );
	}
	public function get_icon() {
		return 'th-icon';
    }
	public function get_categories() {
		return [ 'kars' ];
	}

	protected function register_controls() {

		 $this->start_controls_section(
			'project_section',
			[
				'label'		 	=> __( 'Projects', 'kars' ),
				'tab' 			=> Controls_Manager::TAB_CONTENT,
			]
        );

		kars_select_field( $this, 'layout_style', 'Layout Style',[ 'Style One'] );

		// kars_general_fields( $this, 'title', 'Section Title', 'TEXT', 'Projects', [ '1' ] );
		// kars_general_fields( $this, 'subtitle', 'Section Subtitle', 'TEXT', 'Subtitle', [ '1'] );
		// kars_general_fields( $this, 'desc', 'Section Description', 'TEXTAREA', 'Description', [ '1'] );

		// kars_general_fields($this, 'button_text', 'Button Text', 'TEXT', 'Button Text', [ '1' ]);
		// kars_url_fields($this, 'button_url', 'Button URL', [ '1' ]);

		
		//------------------------------------------style-2------------------------------------------//
		$repeater2 = new Repeater();

		$repeater2->add_control(
			'image',
			[
				'label' 		=> __( 'Image', 'kars' ),
				'type' 			=> Controls_Manager::MEDIA,
				'dynamic' 		=> [
					'active' 		=> true,
				],
				'default' 		=> [
					'url' 			=> Utils::get_placeholder_image_src(),
				],
			]
		);
		$repeater2->add_control(
			'title',
			[
				'label' 	=> __( 'Title', 'kars' ),
                'type' 		=> Controls_Manager::TEXTAREA,
                'rows' 		=> 2,
                'default'  	=> __( 'Section Subtitle', 'kars' ),
			]
        );
        $repeater2->add_control(
			'tag',
			[
				'label' 	=> __( 'Description', 'kars' ),
                'type' 		=> Controls_Manager::TEXTAREA,
                'rows' 		=> 2,
                'default'  	=> __( 'Section Subtitle', 'kars' ),
			]
        );
		$repeater2->add_control(
			'url',
			[
				'label' 	=> __( 'Details Page url', 'kars' ),
                'type' 		=> Controls_Manager::TEXTAREA,
                'rows' 		=> 2,
                'default'  	=> __( '#', 'kars' ),
			]
        );
        
        
		$this->add_control(
			'slides',
			[
				'label' 		=> __( 'Projects', 'kars' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater2->get_controls(),
				'condition'	=> [
                    'layout_style' => ['1']
                ]
			]
		);





        $this->end_controls_section();

        //---------------------------------------
			//Style Section Start
		//---------------------------------------
		
		//-------Title Style-------
		// kars_common2_style_fields( $this, 'title', 'Title', '{{WRAPPER}} .sec-title,{{WRAPPER}} .th_i_title',['1','2'],'--white-color' );
		// kars_common_style_fields( $this, 'desc', 'Description', '{{WRAPPER}} .sec-text,{{WRAPPER}} .th_i_desc',['1','2'],'--white-color');
		// //-------Description Style-------
		

		kars_common2_style_fields( $this, 'title2', 'Title', '{{WRAPPER}} .th_i_title a',['1'] );


	}


	

	protected function render() {

	$settings = $this->get_settings_for_display();

		if( $settings['layout_style'] == '1' ){

			echo '<div class="container-fluid p-0">';
	            echo '<div class="slider-area cursor-hovered-area">';
	                echo '<div class="swiper th-slider has-shadow gallery-1" id="gallerySlider1" data-slider-options=\'{"centeredSlides":true,"loop":true,"breakpoints":{"0":{"slidesPerView":1},"576":{"slidesPerView":"2"},"768":{"slidesPerView":"2"},"992":{"slidesPerView":"2"},"1200":{"slidesPerView":"4"},"1400":{"slidesPerView":"4"}}}\'>';
	                    echo '<div class="swiper-wrapper">';

	                        foreach( $settings['slides'] as $single_data ){
		                        echo '<div class="swiper-slide">';
		                            echo '<div class="gallery-card-3">';
		                                echo '<div class="gallery-img">';
		                                	if(!empty($single_data['image']['url'])){
			                                    echo '<img src="'.esc_url( $single_data['image']['url'] ).'" alt="gallery image">';
			                                }
		                                    echo '<div class="gallery-content-hover">';
		                                        echo '<div class="left">';
		                                        	if(!empty( $single_data['tag'] )){
			                                            echo '<p class="box-text">'.esc_html( $single_data['tag'] ).'</p>';
			                                        }

		                                            $url = $single_data['url']  ? $single_data['url'] : '#' ;

				                                	if(!empty( $single_data['title'] )){
						                               	echo '<h2 class="box-title  th_i_title"><a href="'.esc_url( $url ).'">'.esc_html( $single_data['title'] ).'</a></h2>'; 
					                                }
		                                        echo '</div>';
		                                        echo '<div class="right">';
		                                            echo '<a href="'.esc_url( $url ).'"><i class="fa-light fa-arrow-up-right"></i></a>';
		                                        echo '</div>';
		                                    echo '</div>';
		                                echo '</div>';
		                           echo ' </div>';
		                        echo '</div>';
		                    }
	                    echo '</div>';
	                echo '</div>';
	            echo '</div>';
	        echo '</div>';

		}
	}
}