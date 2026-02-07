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
class Kars_Features extends Widget_Base {

	public function get_name() {
		return 'karsfeatures';
	}
	public function get_title() {
		return __( 'Features', 'kars' );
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
				'label'     => __( 'Features', 'kars' ),
				'tab'       => Controls_Manager::TAB_CONTENT,
			]
        );

		kars_select_field( $this, 'layout_style', 'Layout Style', [ 'Style One', 'Style Two', 'Style Three', 'Style Four', 'Style Five', 'Style Six'] );

		$repeater = new Repeater();

		kars_media_fields($repeater, 'image', 'Choose Image');
		kars_general_fields($repeater, 'title', 'Title', 'TEXTAREA', 'Free Shipping');
		kars_general_fields($repeater, 'desc', 'Description', 'TEXTAREA', 'Content Here');
		
		$this->add_control(
			'features',
			[
				'label' 		=> __( 'Features', 'kars' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'title' 	=> __( 'Free Shipping', 'kars' ),
					],
				],
				'condition'	=> [
					'layout_style' => ['1','2','3','5','6']
				]
			]
		);

		$repeater = new Repeater();


		kars_general_fields($repeater, 'title', 'Title', 'TEXTAREA', 'Free Shipping');
		
		$this->add_control(
			'features2',
			[
				'label' 		=> __( 'Features', 'kars' ),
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

        $this->end_controls_section();

        //---------------------------------------
			//Style Section Start
		//---------------------------------------

		kars_common_style_fields( $this, '01', 'Title', '{{WRAPPER}} .box-title' );
		kars_common_style_fields( $this, '02', 'Description', '{{WRAPPER}} .box-text' );

	}

	protected function render() {

    $settings = $this->get_settings_for_display(); 

		if( $settings['layout_style'] == '1' ){
			echo '<div class="row gy-4 gx-40">';
				foreach( $settings['features'] as $data ){
					echo '<div class="col-xl-5 col-lg-6 col-md-6">';
		                echo '<div class="dealership-advantages">';
		                    echo '<div class="dealership-advantages__item">';
		                        if(!empty($data['title'])){
									echo '<h4 class="box-title">'.wp_kses_post($data['title']).'</h4>';
								}
		                        if(!empty($data['desc'])){
									echo '<p class="box-text">'.esc_html($data['desc']).'</p>';
								}
		                    echo '</div>';
		                echo '</div>';
		            echo '</div>';
		        }
	        echo '</div>';
		}elseif( $settings['layout_style'] == '2' ){
			echo '<div class="feature-3-list-wrap">';
                foreach( $settings['features'] as $data ){
	                echo '<div class="feature-list-3">';
	                	if(!empty($data['image']['url'])){
		                    echo '<div class="feature-list-3__box-icon">';
		                        echo kars_img_tag( array(
									'url'   => esc_url( $data['image']['url'] ),
								));

		                    echo '</div>';
		                }
	                    echo '<div class="feature-list-3__content">';
	                        if(!empty($data['title'])){
								echo '<h3 class="box-title">'.esc_html($data['title']).'</h3>';
							}
	                        if(!empty($data['desc'])){
								echo '<p class="box-text">'.esc_html($data['desc']).'</p>';
							}
	                    echo '</div>';
	                echo '</div>';
	            }
            echo '</div>';
		}elseif( $settings['layout_style'] == '3' ){
			echo '<div class="about-body-1">';
                foreach( $settings['features'] as $data ){        
	                echo '<div class="about-body-1__item">';
	                	if(!empty($data['image']['url'])){
		                    echo '<div class="about-body-1__icon">';
		                        echo kars_img_tag( array(
									'url'   => esc_url( $data['image']['url'] ),
								));
		                    echo '</div>';
		                }
	                    echo '<div class="about-body-1__content">';
	                        if(!empty($data['title'])){
								echo '<h3 class="box-title">'.esc_html($data['title']).'</h3>';
							}
	                        if(!empty($data['desc'])){
								echo '<p class="box-text">'.esc_html($data['desc']).'</p>';
							}
	                    echo '</div>';
	                echo '</div>';
	            }
            echo '</div>';
		}elseif( $settings['layout_style'] == '4' ){
			echo '<div class="why-1-bottom-wrapper">';
                foreach( $settings['features2'] as $data ){              
	                echo '<div class="why-1-bottom-box">';
	                    if(!empty($data['title'])){
							echo '<h3 class="box-title">'.esc_html($data['title']).'</h3>';
						}
	                echo '</div>';
	            }
                

            echo '</div>';
		}elseif( $settings['layout_style'] == '5' ){
			echo '<div class="row gy-30 align-items-center">';

                foreach( $settings['features'] as $data ){  
	                echo '<div class="col-lg-6 col-xl-3">';
	                    echo '<div class="why-card-2">';
	                    	if(!empty($data['image']['url'])){
			                    echo '<div class="box-icon">';
			                        echo kars_img_tag( array(
										'url'   => esc_url( $data['image']['url'] ),
									));
			                    echo '</div>';
			                }
	                        echo '<div class="box-content">';
	                            if(!empty($data['title'])){
									echo '<h3 class="box-title">'.esc_html($data['title']).'</h3>';
								}
		                        if(!empty($data['desc'])){
									echo '<p class="box-text">'.esc_html($data['desc']).'</p>';
								}
	                        echo '</div>';
	                    echo '</div>';
	                echo '</div>';
	            }
                

            echo '</div>';
		}else{
			echo '<div class="row gy-4 gy-30">';

                foreach( $settings['features'] as $data ){         
	                echo '<div class="col-xl-6 col-lg-6 col-md-6">';
	                    echo '<div class="dealership-advantages style-2 pe-xl-2">';
	                        echo '<div class="dealership-advantages__item">';
	                            if(!empty($data['title'])){
									echo '<h4 class="box-title">'.esc_html($data['title']).'</h4>';
								}
	                            if(!empty($data['desc'])){
									echo '<p class="box-text">'.esc_html($data['desc']).'</p>';
								}
	                        echo '</div>';
	                    echo '</div>';
	                echo '</div>';
	            }
                

            echo '</div>';
		}		
	}
}