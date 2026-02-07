<?php
use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Group_Control_Border;
use \Elementor\Utils;
/**
 *
 * Section Title Widget .
 *
 */
class Kars_Section_Title extends Widget_Base {

	public function get_name() {
		return 'karssectiontitle';
	}
	public function get_title() {
		return __( 'Section Title', 'kars' );
	}
	public function get_icon() {
		return 'th-icon';
    }
	public function get_categories() {
		return [ 'kars' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'section_title_section',
			[
				'label'		 	=> __( 'Section Title', 'kars' ), 
				'tab' 			=> Controls_Manager::TAB_CONTENT,
			]
        );

		kars_select_field( $this, 'layout_style', 'Layout Style', [ 'Style One', 'Style Two'] );

		$this->add_control(
			'shape',
			[
				'label' 		=> __( 'Upload Shape if Change', 'kars' ),
				'type' 			=> Controls_Manager::MEDIA,
				'condition'		=> [ 
					'layout_style' => [ '2' ],
				],
			]
		);
		
		$this->add_control(
			'shadow_text_on',
			[
				'label' 		=> __( 'Shadow Text ?', 'kars' ),
				'type' 			=> Controls_Manager::SWITCHER,
				'label_on' 		=> __( 'Show', 'kars' ),
				'label_off' 	=> __( 'Hide', 'kars' ),
				'return_value' 	=> 'yes',
				'default' 		=> 'yes',
			]
		);

		$this->add_control(
			'shadow_text',
			[
				'label' 	=> __( 'Shadow Text', 'kars' ),
                'type' 		=> Controls_Manager::TEXTAREA,
                'default'  	=> __( 'Section Title', 'kars' ),
                'condition'		=> [ 'shadow_text_on' =>  ['yes']  ],
			]
        );


		kars_general_fields( $this, 'section_subtitle', 'Subtitle', 'TEXT', 'Subtitle' );
		kars_general_fields( $this, 'section_title', 'Title', 'TEXTAREA', 'Title Here' );
		
        $this->add_control(
			'section_title_tag', 
			[
				'label' 	=> __( 'Title Tag', 'kars' ),
				'type' 		=> Controls_Manager::SELECT,
				'options' 	=> [
					'h1' => 'H1',
					'h2' => 'H2',
					'h3' => 'H3',
					'h4' => 'H4',
					'h5' => 'H5',
					'h6' => 'H6',
					'span'  => 'span',
				],
				'default' => 'h2',
			]
        );

		kars_general_fields( $this, 'section_desc', 'Description', 'TEXTAREA', '' );

        $this->add_responsive_control(
			'section_align',
			[
				'label' 		=> __( 'Alignment', 'kars' ),
				'type' 			=> Controls_Manager::CHOOSE,
				'options' 		=> [
					'left' 	=> [
						'title' 		=> __( 'Left', 'kars' ),
						'icon' 			=> 'eicon-text-align-left',
					],
					'center' 	=> [
						'title' 		=> __( 'Center', 'kars' ),
						'icon' 			=> 'eicon-text-align-center',
					],
					'right' 	=> [
						'title' 		=> __( 'Right', 'kars' ),
						'icon' 			=> 'eicon-text-align-right',
					],
				],
				'default' 	=> '',
				'toggle' 	=> true,
				'selectors' 	=> [
					'{{WRAPPER}} .title-area' => 'text-align: {{VALUE}};',
                ]
			]
		);

		kars_general_fields( $this, 'wrap_class', 'Wraper Extra Class', 'TEXT', '' );
		kars_general_fields( $this, 'section_subtitle_class', 'Subtitle Extra Class', 'TEXT', '' );
		kars_general_fields( $this, 'section_title_class', 'Title Extra Class', 'TEXT', '' );
		kars_general_fields( $this, 'section_desc_class', 'Description Class', 'TEXT', '' );

        $this->end_controls_section();

        //---------------------------------------
			//Style Section Start
		//---------------------------------------

		//-------------------------General Style-----------------------//
        $this->start_controls_section(
			'general_style_section',
			[
				'label' => __( 'General Style', 'kars' ),
				'tab' 	=> Controls_Manager::TAB_STYLE,
			]
		);

		kars_dimensions_fields($this, 'menu_margin', 'Margin', 'margin', '{{WRAPPER}} .title-area');

		$this->end_controls_section();

		//-------Subtitle Style-------
		kars_common_style_fields($this, 'subtitle', 'Subtitle', '{{WRAPPER}} .sub-title, {{WRAPPER}} .sub-title', ['1', '2', '3'],'--theme-color' );
		//-------Title Style-------
		kars_common_style_fields($this, 'title', 'Title', '{{WRAPPER}} .sec-title');
		//-------Description Style-------
		kars_common_style_fields($this, 'desc', 'Description', '{{WRAPPER}} p');
		kars_common_style_fields($this, 'shadow_title_color', 'Shadow Color', '{{WRAPPER}} .big-heading');
	}

	protected function render() {

	$settings = $this->get_settings_for_display();

	if (isset($settings['section_align'])) {
		if ($settings['section_align'] == 'left') {
			$wrap_align_class = 'text-left';
		} elseif ($settings['section_align'] == 'center') {
			$wrap_align_class = 'text-center';
		} elseif ($settings['section_align'] == 'right') {
			$wrap_align_class = 'text-right';
		} else {
			$wrap_align_class = '';
		}
	} else {
		// Default value if 'section_align' is not set
		$wrap_align_class = 'text-left';
	}

	if( $settings['layout_style'] == '2' ){
		$this->add_render_attribute( 'subtitle_args', 'class', 'sub-title style-2 '. $settings['section_subtitle_class'] );
	}else{
		$this->add_render_attribute( 'subtitle_args', 'class', 'sub-title '. $settings['section_subtitle_class'] );
	}

	$this->add_render_attribute( 'title_args', 'class', 'sec-title '. $settings['section_title_class']  );

	?>
		<div class="title-area <?php echo esc_attr($wrap_align_class . ' ' . $settings['wrap_class']); ?>">
			<?php	

				if( $settings['shadow_text_on'] == 'yes' ){
					if(!empty($settings['shadow_text'])){
						echo '<h2 class="big-heading">'.wp_kses_post( $settings['shadow_text'] ).'</h2>';
					}
				}

				if ( !empty($settings['section_subtitle' ]) ){
					echo '<span '.$this->get_render_attribute_string( 'subtitle_args' ).'>';
						if( $settings['layout_style'] == '2' ){
							if(!empty($settings['shape']['url'])){
								echo kars_img_tag( array(
									'url'   => esc_url( $settings['shape']['url'] ),
								));
							}
						}
						echo wp_kses_post( $settings['section_subtitle' ] );
					echo '</span>';
				}
			
				if ( !empty($settings['section_title' ]) ){
					printf( '<%1$s %2$s>%3$s</%1$s>',
					$settings['section_title_tag'],
					$this->get_render_attribute_string( 'title_args' ),
					wp_kses_post( $settings['section_title' ] )
					);
				}

				if( ! empty( $settings['section_desc'] ) ){
					echo kars_paragraph_tag( array(
						'text'	=> wp_kses_post( $settings['section_desc'] ),
						'class'	=> esc_attr($settings['section_desc_class']),
					) );
				}

			?>
		</div>

	<?php
		
	}
}