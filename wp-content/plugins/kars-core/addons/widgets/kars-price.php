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
 * Price Widget .
 *
 */
class Kars_Price extends Widget_Base {

	public function get_name() {
		return 'karsprice';
	}
	public function get_title() {
		return __( 'Price Box', 'kars' );
	}
	public function get_icon() {
		return 'th-icon';
    }
	public function get_categories() {
		return [ 'kars' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'price_section',
			[
				'label' 	=> __( 'Price Box', 'kars' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );

		kars_select_field( $this, 'layout_style', 'Layout Style', [ 'Style One' ] );

		$repeater = new Repeater();

		kars_media_fields( $repeater, 'image', 'Image' );
		kars_general_fields($repeater, 'title', 'Title', 'TEXTAREA2', 'Basic Plan');
		kars_general_fields($repeater, 'tag', 'Tag', 'TEXTAREA2', 'Popular');
		kars_general_fields($repeater, 'price', 'Price', 'TEXTAREA', '$99.00'); 
		kars_general_fields($repeater, 'features', 'Features', 'WYSIWYG'); 

		kars_general_fields($repeater, 'button_text', 'Button Text', 'TEXT', 'Get Started');
		kars_url_fields($repeater, 'button_url', 'Button URL');

		$this->add_control(
			'price_lists',
			[
				'label' 		=> __( 'Price Lists', 'kars' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'title' 	=> __( 'Basic Plan', 'kars' ),
					],
				],
				'condition'	=> [
					'layout_style' => ['1']
				]
			]
		);

		$this->end_controls_section();

        //---------------------------------------
			//Style Section Start
		//---------------------------------------

		kars_common_style_fields( $this, '02', 'Title', '{{WRAPPER}} .price-card_title' );
		kars_common_style_fields( $this, '03', 'Price', '{{WRAPPER}} .price-card_price' );
		kars_common_style_fields( $this, '04', 'Features', '{{WRAPPER}} .checklist style7 li' );

		//------Button Style-------
		kars_button_style_fields( $this, '10', 'Button Styling', '{{WRAPPER}} .th-btn' );

	}

	protected function render() {

	$settings = $this->get_settings_for_display();

		if( $settings['layout_style'] == '1' ){

			echo '<div class="row gy-4 justify-content-center">';
				foreach( $settings['price_lists'] as $key => $data ){

					$popular_tag = $data['tag'] ? 'active' : '';

					$img = $data['image']['url'] ? $data['image']['url'] : '#';

	                echo '<div class="col-xl-4 col-md-6">';
	                    echo '<div class="price-card '.esc_attr( $popular_tag ).'" data-bg-src="'.esc_url( $img ).'">';
	                        if(!empty($data['tag'])){
								echo '<span class="tag">'.esc_html($data['tag']).'</span>';
							}
	                        echo '<div class="price-card_top">';
	                        	if(!empty($data['title'])){
									echo '<h3 class="price-card_title">'.esc_html($data['title']).'</h3>';
								}
	                        echo '</div>';
	                        if(!empty($data['price'])){
		                        echo '<h4 class="price-card_price">';
		                            echo wp_kses_post($data['price']);
		                        echo '</h4>';
		                    }
		                    if(!empty($data['features'])){
		                        echo '<div class="price-card_content">';
		                            echo '<div class="checklist style7">';
		                            	echo wp_kses_post($data['features']);
		                            echo '</div>';
		                        echo '</div>';
		                    }
		                    if(!empty($data['button_text'])){
		                        echo '<div class="price-card_bottom">';
		                            echo '<a href="'.esc_url( $data['button_url']['url'] ).'" class="th-btn style2">'.wp_kses_post($data['button_text']).'<i class="fas fa-arrow-up-right"></i></a>';
		                        echo '</div>';
		                    }
	                    echo '</div>';
	                echo '</div>';
	            }
            echo '</div>';
		}
	}
}