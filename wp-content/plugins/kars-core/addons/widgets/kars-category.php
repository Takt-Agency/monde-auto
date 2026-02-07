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
 * Car Category Widget .
 *
 */
class kars_Car_Category extends Widget_Base {

	public function get_name() {
		return 'karscatlist';
	}
	public function get_title() {
		return __( 'Car Categories', 'kars' );
	}
	public function get_icon() {
		return 'th-icon';
    }
	public function get_categories() {
		return [ 'kars' ];
	}

	protected function register_controls() {

		 $this->start_controls_section(
			'service_section',
			[
				'label'     => __( 'Car Categories', 'kars' ),
				'tab'       => Controls_Manager::TAB_CONTENT,
			]
        );

		kars_select_field( $this, 'layout_style', 'Layout Style',[ 'Style One', 'Style Two', 'Style Three'] );


		$fields_to_include = [ 'image' => ['Thumb Image'], 'title' => ['Title','Quantity'], 'url' => ['URL'] ];
		kars_repeater_fields( $this, 'cat_list', 'Car Category Lists', $fields_to_include, ['1','2','3'] );


        $this->end_controls_section();

        //---------------------------------------
			//Style Section Start

		kars_common2_style_fields( $this, 'title2', 'Title', '{{WRAPPER}} .box-title a', ['1','2','3'] );
		kars_common2_style_fields( $this, 'title3', 'Quantity', '{{WRAPPER}} .box-text', ['1','3'] );
		

	}

	protected function render() {

        $settings = $this->get_settings_for_display();

		if( $settings['layout_style'] == '1' ){


			echo '<div class="container-fluid p-0">';
	            echo '<div class="slider-area">';
	                echo '<div class="swiper th-slider has-shadow gallery-1 cursor-hovered-area" id="gallerySlider1" data-slider-options=\'{"centeredSlides":true,"loop":true,"breakpoints":{"0":{"slidesPerView":1},"576":{"slidesPerView":"2"},"768":{"slidesPerView":"3"},"992":{"slidesPerView":"4"},"1200":{"slidesPerView":"4"},"1400":{"slidesPerView":"4"}}}\'>';
	                    echo '<div class="swiper-wrapper">';

	                        foreach( $settings['cat_list'] as $data ){
		                        echo '<div class="swiper-slide">';
		                            echo '<div class="gallery-card gsap-cursor">';
		                                echo '<div class="gallery-img">';
		                                	if(!empty($data['thumb_image']['url'])){
			                                    echo kars_img_tag( array(
													'url'   => esc_url( $data['thumb_image']['url'] ),
												));
			                                }
		                                    echo '<div class="gallery-content">';
		                                        if(!empty($data['title'])){
						                            echo '<h2 class="box-title title"><a href="'.esc_url( $data['url']['url'] ).'">'.esc_html($data['title']).'</a></h2>';
						                        }
						                        if(!empty($data['quantity'])){
			                                        echo '<p class="box-text">'.esc_html($data['quantity']).'</p>';
			                                    }
		                                    echo '</div>';
		                                echo '</div>';
		                            echo '</div>';
		                        echo '</div>';
		                    } 
	                    echo '</div>';
	                echo '</div>';
	            echo '</div>';
	        echo '</div>';
		}elseif( $settings['layout_style'] == '2' ){
			echo '<div class="browse-container-1">';
                echo '<div class="swiper th-slider has-shadow" id="browseSlider1" data-slider-options=\'{"centeredSlides":false,"loop":true,"breakpoints":{"0":{"slidesPerView":1},"576":{"slidesPerView":"2"},"768":{"slidesPerView":"2"},"992":{"slidesPerView":"3"},"1200":{"slidesPerView":"3"},"1500":{"slidesPerView":"4"},"1600":{"slidesPerView":"4"}}}\'>';
                    echo '<div class="pagination-count-wrap browse-1">';
                        echo '<div class="pagination-wrap"><div class="slider-pagination"></div></div>';
                        echo '<div class="slider-pagination2"></div>';
                    echo '</div>';
                    echo '<div class="swiper-wrapper">';

                        foreach( $settings['cat_list'] as $data ){
	                        echo '<div class="swiper-slide">';
	                            echo '<div class="browse-gallery-card">';
	                                echo '<div class="browse-gallery-card__img">';
	                                    if(!empty($data['thumb_image']['url'])){
		                                    echo kars_img_tag( array(
												'url'   => esc_url( $data['thumb_image']['url'] ),
											));
		                                }
		                                if(!empty($data['title'])){
		                                    echo '<div class="browse-gallery-card__content">';
		                                        echo '<h2 class="box-title"> <a href="'.esc_url( $data['url']['url'] ).'">'.esc_html($data['title']).'</a> </h2>';
		                                    echo '</div>';
		                                }
	                                echo '</div>';
	                            echo '</div>';
	                        echo '</div>';
	                    }
                    echo '</div>';
                echo '</div>';
                echo '<button data-slider-prev="#browseSlider1" class="slider-arrow slider-prev"><i class="far fa-arrow-left"></i></button>';
                echo '<button data-slider-next="#browseSlider1" class="slider-arrow slider-next"><i class="far fa-arrow-right"></i></button>';
            echo '</div>';
		}else{
			echo '<div class="slider-area">';
                echo '<div class="swiper th-slider has-shadow " id="bestPriceContentSlider2" data-slider-options=\'{"centeredSlides":false,"spaceBetween":24,"loop":false,"breakpoints":{"0":{"slidesPerView":1},"576":{"slidesPerView":"2"},"768":{"slidesPerView":"2"},"992":{"slidesPerView":"3"},"1200":{"slidesPerView":"4"}},"autoHeight":"true"}\'>';
                    echo '<div class="swiper-wrapper">';

                        foreach( $settings['cat_list'] as $data ){
	                        echo '<div class="swiper-slide">';
	                            echo '<div class="trending-search-car">';
	                                echo '<div class="trending-search-car__img">';
	                                    if(!empty($data['thumb_image']['url'])){
		                                    echo kars_img_tag( array(
												'url'   => esc_url( $data['thumb_image']['url'] ),
											));
		                                }
	                                    echo '<a href="'.esc_url( $data['url']['url'] ).'" class="icon-btn"> <i class="fas fa-arrow-up-right"></i> </a>';
	                                echo '</div>';
	                                echo '<div class="trending-search-car__content">';
	                                	if(!empty($data['title'])){
		                                    echo '<h2 class="box-title"><a href="'.esc_url( $data['url']['url'] ).'">'.esc_html($data['title']).'</a></h2>';
		                                }
		                                if(!empty($data['quantity'])){
		                                    echo '<p class="box-text">'.esc_html($data['quantity']).'</p>';
		                                }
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