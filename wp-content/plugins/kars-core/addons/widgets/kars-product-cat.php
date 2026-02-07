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
 * Category Widget .
 *
 */
class Kars_Category extends Widget_Base {

	public function get_name() {
		return 'karscategory';
	}
	public function get_title() {
		return __( 'Category', 'kars' );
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
				'label'     => __( 'Category', 'kars' ),
				'tab'       => Controls_Manager::TAB_CONTENT,
			]
        );

		kars_select_field( $this, 'layout_style', 'Layout Style', [ 'Style One','Style Two'] );



        $repeater = new Repeater();

		kars_media_fields($repeater, 'image', 'Choose Image');
		kars_general_fields($repeater, 'button_text', 'Category Name', 'TEXTAREA2', 'Category Name');
		kars_url_fields($repeater, 'button_url', 'Category URL');
		
		$this->add_control(
			'category_lists',
			[
				'label' 		=> __( 'Category Lists', 'kars' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'button_text' 	=> __( 'Category Name', 'kars' ),
					],
				],
				'condition'	=> [
					'layout_style' => ['1','2']
				]
			]
		);

		
        // $repeater = new Repeater();

		// kars_media_fields($repeater, 'image', 'Choose Image');
		// kars_general_fields($repeater, 'button_text', 'Category Name', 'TEXT', 'Category Name');
		// kars_general_fields($repeater, 'desc', 'Category Info', 'TEXT', '10 Products');
		// kars_url_fields($repeater, 'button_url', 'Category URL');
		
		// $this->add_control(
		// 	'category_lists2',
		// 	[
		// 		'label' 		=> __( 'Category Lists', 'kars' ),
		// 		'type' 			=> Controls_Manager::REPEATER,
		// 		'fields' 		=> $repeater->get_controls(),
		// 		'default' 		=> [
		// 			[
		// 				'button_text' 	=> __( 'Category Name', 'kars' ),
		// 			],
		// 		],
		// 		'condition'	=> [
		// 			'layout_style' => ['4']
		// 		]
		// 	]
		// );

        $this->end_controls_section();

       
		
		kars_common2_style_fields( $this, '02', 'Category Name', '{{WRAPPER}} .box-title', ['1'] );
		kars_common_style_fields( $this, '03', 'Category Info', '{{WRAPPER}} .category-card .box-title span', ['1'] );
		


	}

	protected function render() {

    $settings = $this->get_settings_for_display(); 

		if( $settings['layout_style'] == '1' ){

			 echo '<div class="slider-area">';
                echo '<div class="swiper th-slider" id="categorySlider1" data-slider-options=\'{"breakpoints":{"0":{"slidesPerView":1},"400":{"slidesPerView":"2"},"768":{"slidesPerView":"3"},"992":{"slidesPerView":"4"},"1200":{"slidesPerView":"5"}, "1300":{"slidesPerView":"6"}}}\'>';
                    echo '<div class="swiper-wrapper">';
                        foreach( $settings['category_lists'] as $data ){
	                        echo '<div class="swiper-slide">';
	                            echo '<div class="category-card">';
	                                echo '<div class="box-icon">';
	                                    echo kars_img_tag( array(
											'url'   => esc_url( $data['image']['url'] ),
										));
	                                echo '</div>';
	                                if(!empty($data['button_text'])){
		                                echo '<h3 class="box-title"><a href="'.esc_url( $data['button_url']['url'] ).'">'.wp_kses_post($data['button_text']).'</a></h3>';
		                            }
	                            echo '</div>';
	                        echo '</div>';
	                    }
                    echo '</div>';
                echo '</div>';
                echo '<button data-slider-prev="#categorySlider1" class="slider-arrow slider-prev style-2"><i class="far fa-arrow-left"></i></button>';
                echo '<button data-slider-next="#categorySlider1" class="slider-arrow slider-next style-2"><i class="far fa-arrow-right"></i></button>';
            echo '</div>';
		}else{
			echo '<div class="slider-area">';
                echo '<div class="swiper th-slider" id="categorySlider1" data-slider-options=\'{"breakpoints":{"0":{"slidesPerView":1},"400":{"slidesPerView":"2"},"768":{"slidesPerView":"3"},"992":{"slidesPerView":"4"},"1200":{"slidesPerView":"5"}, "1300":{"slidesPerView":"6"}}}\'>';
                    echo '<div class="swiper-wrapper">';

                        foreach( $settings['category_lists'] as $data ){
	                        echo '<div class="swiper-slide">';
	                            echo '<div class="category-card style-2">';
	                                echo '<div class="box-icon">';
	                                    if(!empty($data['image']['url'])){
		                                    echo kars_img_tag( array(
												'url'   => esc_url( $data['image']['url'] ),
											));
		                                }
	                                echo '</div>';
	                                if(!empty($data['button_text'])){
		                                echo '<h3 class="box-title"><a href="'.esc_url( $data['button_url']['url'] ).'">'.esc_html($data['button_text']).'</a></h3>';
		                            }
	                            echo '</div>';
	                        echo '</div>';
	                    }

                    echo '</div>';
                echo '</div>';
                echo '<button data-slider-prev="#categorySlider1" class="slider-arrow slider-prev style-2"><i class="far fa-arrow-left"></i></button>';
                echo '<button data-slider-next="#categorySlider1" class="slider-arrow slider-next style-2"><i class="far fa-arrow-right"></i></button>';
            echo '</div>';
		}		
	}
}