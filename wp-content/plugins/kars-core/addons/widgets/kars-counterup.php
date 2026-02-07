<?php
use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Repeater;
use \Elementor\Utils;
use \Elementor\Group_Control_Border;
/**
 *
 * Counter Up Widget .
 *
 */
class kars_Counterup extends Widget_Base {

	public function get_name() {
		return 'karscounterup';
	}
	public function get_title() {
		return __( 'Counter Up', 'kars' );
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
				'label' 	=> __( 'Counter Up', 'kars' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );

		kars_select_field( $this, 'layout_style', 'Layout Style', [ 'Style One', 'Style Two', 'Style Three' ] ); 

		// kars_general_fields( $this, 'title', 'Title', 'TEXTAREA', 'Trusted by over 2000 clients', ['1'] );

		// $this->add_control(
		// 	'show_rating_box',
		// 	[
		// 		'label' 		=> __( 'Show Rating Box?', 'kars' ),
		// 		'type' 			=> Controls_Manager::SWITCHER,
		// 		'label_on' 		=> __( 'Show', 'kars' ),
		// 		'label_off' 	=> __( 'Hide', 'kars' ),
		// 		'return_value' 	=> 'yes',
		// 		'default' 		=> 'yes',
		// 		'condition'		=> [ 
		// 			'layout_style' => ['1'],
		// 		],
		// 	]
		// );
		// kars_general_fields( $this, 'rating_number', 'Rating Number', 'TEXT', '4.9', ['1'] );
		// kars_select_field( $this, 'rating_star', 'Rating Star', [ 'One Star', 'Two Star', 'Three Star', 'Four Star', 'Five Star' ], ['1'] );
		// kars_general_fields( $this, 'rating_text', 'Rating Text', 'TEXTAREA2', '500 Reviews', ['1'] );

		$repeater = new Repeater();

		kars_media_fields($repeater, 'choose_icon', 'Choose Icon');
		kars_general_fields($repeater, 'number', 'Number', 'TEXTAREA2', '100');
		kars_general_fields($repeater, 'after_prefix', 'After Prefix', 'TEXT2', '+');
		kars_general_fields($repeater, 'description', 'Content', 'TEXTAREA2', 'Completed Projects'); 

		$this->add_control(
			'counter_lists',
			[
				'label' 		=> __( 'Counter List', 'kars' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'number' 	=> __( '100', 'kars' ),
					],
				],
				'condition'	=> [
					'layout_style' => ['1','2','3']
				]
			]
		);

		$this->end_controls_section();

        //---------------------------------------
			//Style Section Start
		//---------------------------------------

		// kars_common_style_fields($this, '011', 'Title', '{{WRAPPER}} .counter h2', ['1'] );
		// kars_common_style_fields($this, '012', 'Rating Number', '{{WRAPPER}} .review', ['1'] );
		// kars_common_style_fields($this, '013', 'Rating Text', '{{WRAPPER}} .cilent-box_counter', ['1'] );

		kars_common_style_fields($this, '01', 'Counter Number', '{{WRAPPER}} .box-number .counter-number' );
		kars_common_style_fields($this, '02', 'counter Number Prefix', '{{WRAPPER}} .plus-simple');
		kars_common_style_fields($this, '03', 'Content', '{{WRAPPER}} .box-text');

	}

	protected function render() {

	$settings = $this->get_settings_for_display();

		if( $settings['layout_style'] == '1' ){

			echo '<div class="counter-card-wrap">';

                foreach( $settings['counter_lists'] as $data ){    
	                echo '<div class="counter-card">';
	                	if(!empty(  $data['choose_icon']['url']  )){
		                    echo '<div class="box-icon">';
		                        echo kars_img_tag( array(
	                                'url'   => esc_url( $data['choose_icon']['url'] ),
	                            ));
		                    echo '</div>';
		                }
	                    echo '<div class="media-body">';
	                    	if(!empty($data['number'])){
								echo '<h4 class="box-number"><span class="counter-number"> '.esc_html( $data['number'] ).' </span><span class="plus-simple">'.esc_html( $data['after_prefix'] ).'</span></h4>';
							}
	                        if(!empty($data['description'])){
		                        echo '<p class="box-text">'.esc_html( $data['description'] ).'</p>';
		                    }
	                    echo '</div>';
	                echo '</div>';
	            } 
            echo '</div>';
		}elseif( $settings['layout_style'] == '2' ){
			echo '<div class="counter-card-wrap style-2">';

                foreach( $settings['counter_lists'] as $data ){    
	                echo '<div class="counter-card">';
	                	if(!empty(  $data['choose_icon']['url']  )){
		                    echo '<div class="box-icon">';
		                        echo kars_img_tag( array(
	                                'url'   => esc_url( $data['choose_icon']['url'] ),
	                            ));
		                    echo '</div>';
		                }
	                    echo '<div class="media-body">';
	                    	if(!empty($data['number'])){
								echo '<h4 class="box-number"><span class="counter-number"> '.esc_html( $data['number'] ).' </span><span class="plus-simple">'.esc_html( $data['after_prefix'] ).'</span></h4>';
							}
	                        if(!empty($data['description'])){
		                        echo '<p class="box-text">'.esc_html( $data['description'] ).'</p>';
		                    }
	                    echo '</div>';
	                echo '</div>';
	            } 
            echo '</div>';
		}else{
			echo '<div class="counter-card-wrap style-2-inner">';

                foreach( $settings['counter_lists'] as $data ){         
	                echo '<div class="counter-card">';
	                    if(!empty(  $data['choose_icon']['url']  )){
		                    echo '<div class="box-icon">';
		                        echo kars_img_tag( array(
	                                'url'   => esc_url( $data['choose_icon']['url'] ),
	                            ));
		                    echo '</div>';
		                }
	                    echo '<div class="media-body">';
	                        if(!empty($data['number'])){
								echo '<h4 class="box-number"><span class="counter-number"> '.esc_html( $data['number'] ).' </span><span class="plus-simple">'.esc_html( $data['after_prefix'] ).'</span></h4>';
							}
	                        if(!empty($data['description'])){
		                        echo '<p class="box-text">'.esc_html( $data['description'] ).'</p>';
		                    }
	                    echo '</div>';
	                echo '</div>';
	            }
            echo '</div>';
		}	
	}
}