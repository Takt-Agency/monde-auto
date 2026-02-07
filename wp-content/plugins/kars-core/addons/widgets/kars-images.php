<?php
use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Utils;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Group_Control_Box_Shadow;
use \Elementor\Group_Control_Border;
/**
 *
 * Image Widget .
 *
 */
class Kars_Image extends Widget_Base {

	public function get_name() {
		return 'karsimage';
	}
	public function get_title() {
		return __( 'Image', 'kars' );
	}
	public function get_icon() {
		return 'th-icon';
    }
	public function get_categories() {
		return [ 'kars' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'image_section',
			[
				'label' 	=> __( 'Image', 'kars' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );

		kars_select_field( $this, 'layout_style', 'Layout Style', [ 'Style One', 'Style Two', 'Style Three', 'Style Four', 'Style Five' , 'Style Six' , 'Style Seven', 'Style Eight', 'Style Nine', 'Style Ten' ] );

		kars_media_fields( $this, 'image', 'Choose Image' );
		kars_media_fields( $this, 'image2', 'Choose Image', ['2','7','10'] );
		kars_media_fields( $this, 'image3', 'Choose Image', ['10'] );
		// kars_media_fields( $this, 'image4', 'Choose Image', ['3'] );

		// kars_media_fields( $this, 'shape', 'Choose Shape', ['1', '2'] );

		// kars_media_fields( $this, 'author_image', 'Choose Image', ['1'] );
		kars_general_fields( $this, 'years', 'Years', 'TEXT', '24', ['2'] );
		kars_general_fields( $this, 'suffix', 'Suffix', 'TEXT', '+', ['2'] );
		kars_general_fields( $this, 'title', 'Title', 'TEXTAREA2', '+', ['2','8'] );

		kars_general_fields( $this, 'button_text', 'Button Text', 'TEXT', 'Book Now', [ '7' ] );
		kars_url_fields( $this, 'button_url', 'Button URL', [ '7' ] );

		// kars_general_fields( $this, 'desc', 'Description', 'TEXTAREA2', 'Coffee is on of the most successful company.', ['1'] );

       $this->end_controls_section();

      	//---------------------------------------
			//Style Section Start
		//---------------------------------------
		// kars_common_style_fields( $this, '01', 'Title', '{{WRAPPER}} .box-title', ['1'] );
		// kars_common_style_fields( $this, '02', 'Description', '{{WRAPPER}} .box-text', ['1'] );

	}

	protected function render() {

        $settings = $this->get_settings_for_display();
       
		if( $settings['layout_style'] == '1' ){
			if(!empty($settings['image']['url'])){
				echo '<div class="dealership-thumb-1">';
	                echo kars_img_tag( array(
						'url'   => esc_url( $settings['image']['url'] ),
					));
	            echo '</div>';
	        }
		}elseif( $settings['layout_style'] == '2' ){
			echo '<div class="img-box1 about-1">';
				if(!empty($settings['image']['url'])){
	                echo '<div class="img1">';
	                    echo kars_img_tag( array(
							'url'   => esc_url( $settings['image']['url'] ),
							'class'	=> 'tilt-active',
						));
	                echo '</div>';
	            }
                echo '<h3 class="box-title"> <span class="number text-theme"><span class="counter-number">'.esc_html( $settings['years'] ).'</span></span><span class="plus text-theme">'.esc_html( $settings['suffix'] ).'</span> '.esc_html( $settings['title'] ).'</h3>';
                if(!empty($settings['image2']['url'])){
	                echo '<div class="img2">';
	                    echo kars_img_tag( array(
							'url'   => esc_url( $settings['image2']['url'] ),
						));
	                echo '</div>';
	            }
            echo '</div>';
		}elseif( $settings['layout_style'] == '3' ){
			if(!empty($settings['image']['url'])){
				echo '<div class="faq-img-box3">';
	                echo '<div class="img">';
	                    echo kars_img_tag( array(
							'url'   => esc_url( $settings['image']['url'] ),
						));
	                echo '</div>';
	            echo '</div>';
	        }
		}elseif( $settings['layout_style'] == '4' ){
			echo '<div class="deal-box-2-wrap">';
				if(!empty($settings['image']['url'])){
	                echo '<div class="deal-box-2-thumb">';
	                    echo kars_img_tag( array(
							'url'   => esc_url( $settings['image']['url'] ),
						));
	                echo '</div>';
	            }
            echo '</div>';
		}elseif( $settings['layout_style'] == '5' ){
			if(!empty($settings['image']['url'])){
				echo '<div class="browse-left-thumb-1">';
	                echo kars_img_tag( array(
						'url'   => esc_url( $settings['image']['url'] ),
					));
	            echo '</div>';
	        }
		}elseif( $settings['layout_style'] == '6' ){
			if(!empty($settings['image']['url'])){
				echo '<div class="testi-4-left-thumb">';
	                echo kars_img_tag( array(
						'url'   => esc_url( $settings['image']['url'] ),
					));
	            echo '</div>';
	        }
		}elseif( $settings['layout_style'] == '7' ){
			echo '<div class="row gy-5">';
				if(!empty($settings['image']['url'])){
	                echo '<div class="col-lg-5 col-md-6">';
	                    echo '<div class="dealership-thumb-2">';
	                    	if(!empty($settings['button_text'])){
		                        echo '<a href="'.esc_url( $settings['button_url']['url'] ).'">'.esc_html($settings['button_text']).' <div class="icon"><i class="fas fa-arrow-up-right"></i></div> </a>';
		                    }
	                        echo kars_img_tag( array(
								'url'   => esc_url( $settings['image']['url'] ),
							));
	                    echo '</div>';
	                echo '</div>';
	            }
	            if(!empty($settings['image2']['url'])){
	                echo '<div class="col-lg-7 col-md-6">';
	                    echo '<div class="dealership-thumb-2 pe-xl-4">';
	                        echo kars_img_tag( array(
								'url'   => esc_url( $settings['image2']['url'] ),
							));
	                    echo '</div>';
	                echo '</div>';
	            }
            echo '</div>';
		}elseif( $settings['layout_style'] == '8' ){
			echo '<div class="contact-form__latest-info bg-theme">';
				if(!empty($settings['image']['url'])){
	                echo '<div class="thumb">';
	                    echo kars_img_tag( array(
							'url'   => esc_url( $settings['image']['url'] ),
						));
	                echo '</div>';
	            }
                echo '<div class="content">';
                    echo '<h6>'.esc_html( $settings['title'] ).'</h6>';
                echo '</div>';
            echo '</div>';
		}elseif( $settings['layout_style'] == '9' ){
			echo '<div class="deal-box-3-wrap">';
                echo '<div class="deal-box-3-thumb">';
                    echo kars_img_tag( array(
						'url'   => esc_url( $settings['image']['url'] ),
					));
                echo '</div>';
            echo '</div>';
		}else{
			echo '<div class="img-box1 about-2">';
				if(!empty($settings['image']['url'])){
	                echo '<div class="img1">';
	                    echo kars_img_tag( array(
							'url'   => esc_url( $settings['image']['url'] ),
							'class'	=> 'tilt-active'
						));
	                echo '</div>';
	            }
	            if(!empty($settings['image2']['url'])){
	                echo '<div class="img2">';
	                    echo kars_img_tag( array(
							'url'   => esc_url( $settings['image2']['url'] ),
							'class'	=> 'tilt-active'
						));
	                echo '</div>';
	            }
	            if(!empty($settings['image3']['url'])){
	                echo '<div class="img3">';
	                    echo kars_img_tag( array(
							'url'   => esc_url( $settings['image3']['url'] ),
						));
	                echo '</div>';
	            }
            echo '</div>';
		}
	}
}

