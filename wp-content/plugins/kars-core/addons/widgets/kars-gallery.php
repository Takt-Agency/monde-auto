<?php
use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Repeater;
use \Elementor\Utils;
use \Elementor\Group_Control_Border;
/**
 *
 * Gallery Widget .
 *
 */
class Kars_Gallery extends Widget_Base {

	public function get_name() {
		return 'karsgallery';
	}
	public function get_title() {
		return __( 'Gallery', 'kars' );
	}
	public function get_icon() {
		return 'th-icon';
    }
	public function get_categories() {
		return [ 'kars' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'counter_section',
			[
				'label' 	=> __( 'Gallery', 'kars' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        ); 

		kars_select_field( $this, 'layout_style', 'Layout Style', ['Style One' ] );

		// kars_general_fields( $this, 'title', 'Title', 'TEXTAREA2', 'Follow Instagram', ['1'] );
		// kars_general_fields( $this, 'desc', 'Description', 'TEXTAREA', '', ['1'] );
        
		// kars_general_fields( $this, 'button_text', 'Button Text', 'TEXT', 'The @ERNA', ['1'] );
		// kars_url_fields( $this, 'button_url', 'Button URL', ['1'] );
		
		// $this->add_control(
		// 	'gallery',
		// 	[
		// 		'label' => esc_html__( 'Add Gallery Slider', 'kars' ), 
		// 		'type' => \Elementor\Controls_Manager::GALLERY,
		// 		'default' => [],
		// 	]
		// );

		$repeater = new Repeater();

		kars_media_fields( $repeater, 'image', 'Choose Image' );
		kars_general_fields( $repeater, 'icon', 'Icon', 'TEXTAREA2', '<i class="fab fa-instagram"></i>' );


		$this->add_control(
			'gallery_lists',
			[
				'label' 		=> __( 'Gallery Lists', 'kars' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' => [
					'image' => Utils::get_placeholder_image_src(),
				],
				'condition'	=> [
					'layout_style' => [ '1' ]
				]
			]
		);

		$this->end_controls_section();




	}

	protected function render() {

	$settings = $this->get_settings_for_display();

		if( $settings['layout_style'] == '1' ){

			 echo '<div class="slider-area">';
                echo '<div class="swiper th-slider has-shadow gallery-1" id="gallerySlider1" data-slider-options=\'{"centeredSlides":false,"loop":true,"breakpoints":{"0":{"slidesPerView":1},"576":{"slidesPerView":"2"},"768":{"slidesPerView":"3"},"992":{"slidesPerView":"4"},"1200":{"slidesPerView":"5"},"1400":{"slidesPerView":"6"}}}\'>';
                    echo '<div class="swiper-wrapper">';
                       
                    	foreach ( $settings['gallery_lists'] as $data ){
	                        echo '<div class="swiper-slide">';
	                            echo '<div class="gallery-card2">';
	                                echo '<div class="gallery-img">';
	                                    echo kars_img_tag( array(
											'url'   => esc_url( $data['image']['url'] ),
										));
	                                    echo '<a href="'.esc_url( $data['image']['url'] ).'" class="icon-btn popup-image"> '.wp_kses_post($data['icon']).' </a>';
	                                echo '</div>';
	                            echo '</div>';
	                        echo '</div>';
	                    }
                    echo '</div>';
                echo '</div>';
            echo '</div>';
		}	
	}
}