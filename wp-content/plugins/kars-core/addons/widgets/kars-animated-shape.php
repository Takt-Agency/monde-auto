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
class kars_Animated_Shape extends Widget_Base {

	public function get_name() {
		return 'karsshapeimage';
	}
	public function get_title() {
		return __( 'Animated Image', 'kars' );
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

		kars_select_field( $this, 'layout_style', 'Layout Style', ['Style One'] );    

        $this->add_control(
			'image',
			[
				'label' 		=> __( 'Choose Image', 'kars' ),
				'type' 			=> Controls_Manager::MEDIA,
				'dynamic' 		=> [
					'active' 		=> true,
				],
			]
		);
		$this->add_control(
			'effect_style',
			[
				'label' 		=> esc_html__( 'Add Styling Attributes', 'kars' ),
				'type' 			=> \Elementor\Controls_Manager::SELECT,
				'options' 		=> [
					'jump'  			=> esc_html__( 'Jump Effect', 'kars' ),
					'jump-reverse'  	=> esc_html__( 'Jump Reverse Effect', 'kars' ),
					'moving'  			=> esc_html__( 'Moving Effect', 'kars' ),
					'movingX'  			=> esc_html__( 'Moving Reverse Effect(X)', 'kars' ),
					'spin'			=> esc_html__( 'Spin Effect', 'kars' ),
					'pulse'			=> esc_html__( 'Pulse Effect', 'kars' ),
					'rotate-x'			=> esc_html__( 'Rotate Effect', 'kars' ),
					''			=> esc_html__( 'No Effect', 'kars' ),
				],
				'default' => [ 'jump'],
			]
		);
		$this->add_control(
			'from_top',
			[
				'label' 		=> __( 'Top', 'kars' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ '%', 'px' ],
				'range' => [
					'%' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'default' => [
					'unit' => '%',
				],
			]
		);
		$this->add_control(
			'from_left',
			[
				'label' 		=> __( 'Left', 'kars' ),
				'type' 			=> Controls_Manager::SLIDER,
				'size_units' => [ '%', 'px' ],
				'range' 		=> [
					'%' 			=> [
						'min' 			=> 0,
						'max' 			=> 100,
					],
				],
				'default' => [
					'unit' => '%',
				],
			]
		);
		$this->add_control(
			'from_right',
			[
				'label' 		=> __( 'Right', 'kars' ),
				'type' 			=> Controls_Manager::SLIDER,
				'size_units' => [ '%', 'px' ],
				'range' 		=> [
					'%' 			=> [
						'min' 			=> 0,
						'max' 			=> 100,
					],
				],
				'default' => [
					'unit' => '%',
				],
			]
		);
		$this->add_control(
			'from_bottom',
			[
				'label' 		=> __( 'Bottom', 'kars' ),
				'type' 			=> Controls_Manager::SLIDER,
				'size_units' => [ '%', 'px' ],
				'range' 		=> [
					'%' 			=> [
						'min' 			=> 0,
						'max' 			=> 100,
					],
				],
				'default' => [
					'unit' => '%',
				],
			]
		);
		$this->add_control(
			'responsive_style',
			[
				'label' 		=> esc_html__( 'Responsive Styling', 'kars' ),
				'type' 			=> \Elementor\Controls_Manager::SELECT2,
				'label_block' 	=> true,
				'multiple' 		=> true,
				'options' 		=> [
					'd-xxl-block'  		=> esc_html__( 'Hide From Extra large Device (xxl)', 'kars' ),
					'd-xl-block'  		=> esc_html__( 'Hide From large Device (xl)', 'kars' ),
					'd-lg-block'  		=> esc_html__( 'Hide From Tablet (lg)', 'kars' ),
					'd-md-block'  		=> esc_html__( 'Hide From Mobile (md)', 'kars' ),
					'd-sm-block'  		=> esc_html__( 'D Small Device (sm)', 'kars' ),
					'd-none'  			=> esc_html__( 'Display None', 'kars' ),
					' '  				=> esc_html__( 'Default', 'kars' ),
				],
			]
		);
		$this->add_control(
			'image_class', [
				'label' 		=> __( 'Image Wrap Class Name', 'kars' ),
				'description' 		=> __( 'Need to add image wrapper class name', 'kars' ),
				'type' 			=> Controls_Manager::TEXTAREA,
				'rows' 			=> 2,
				'label_block' 	=> true,
			]
        );
		$this->add_control(
			'image_class2', [
				'label' 		=> __( 'Image Class Name', 'kars' ),
				'description' 		=> __( 'Need to add image class name', 'kars' ),
				'type' 			=> Controls_Manager::TEXTAREA,
				'rows' 			=> 2,
				'label_block' 	=> true,
				'condition'		=> [ 
					'layout_style' => [ '1' ]
				],
			]
        );

        $this->end_controls_section();

	}

	protected function render() {

        $settings = $this->get_settings_for_display();

        $this->add_render_attribute('wrapper','class','shape-mockup');
		if(!empty($settings['image_class'])){
			$this->add_render_attribute('wrapper','class', $settings['image_class']);
		}
        $this->add_render_attribute('wrapper','class', $settings['effect_style']);
        $this->add_render_attribute('wrapper','class', $settings['responsive_style']);

	    if($settings['from_top']['size']){
	        $this->add_render_attribute( 'wrapper', 'data-top', $settings['from_top']['size'] . $settings['from_top']['unit'] );
	    }
		if($settings['from_bottom']['size']){
	        $this->add_render_attribute( 'wrapper', 'data-bottom', $settings['from_bottom']['size'] . $settings['from_bottom']['unit'] );
	    }
	    if($settings['from_right']['size']){
	        $this->add_render_attribute( 'wrapper', 'data-right', $settings['from_right']['size'] . $settings['from_right']['unit'] );
	    }
	    if($settings['from_left']['size']){
	        $this->add_render_attribute( 'wrapper', 'data-left', $settings['from_left']['size'] . $settings['from_left']['unit'] );
	    }

		if( $settings['layout_style'] == '2' ){
			$this->add_render_attribute('wrapper','data-mask-src',  $settings['image']['url']);
		}

		if( $settings['layout_style'] == '1' ){
			if( !empty( $settings['image']['id'] ) ) {
				echo '<!-- Image -->';
					echo '<div '.$this->get_render_attribute_string('wrapper').'>';
						echo '<img class="'.esc_attr($settings['image_class2']).'" src="'.esc_url( $settings['image']['url']).'" alt="'.esc_attr__('Shape Image', 'kars').'" >';
					echo '</div>';
				echo '<!-- End Image -->';
			}
		}
		
	}
}