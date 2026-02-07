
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
 * Contact Info Widget .
 *
 */
class Kars_Footer_About extends Widget_Base {

	public function get_name() {
		return 'karsfooterabout';
	}
	public function get_title() {
		return __( 'Footer About', 'kars' );
	}
	public function get_icon() {
		return 'th-icon';
    }
	public function get_categories() {
		return [ 'kars_footer_elements' ];
	}

	protected function register_controls() { 

		$this->start_controls_section(
			'title_section',
			[
				'label' 	=> __( 'About', 'kars' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );

		kars_select_field( $this, 'layout_style', 'Layout Style',[ 'Style One' ] );

		kars_media_fields($this, 'image', 'Choose Image');
		kars_general_fields($this, 'desc', 'Description', 'TEXTAREA', 'Content Here');

		$repeater2 = new Repeater();

		kars_general_fields( $repeater2, 'label', 'Label', 'TEXT', 'Address' );
		kars_general_fields( $repeater2, 'info', 'Informations', 'WYSIWYG', 'Address' );

		

		$this->add_control(
			'slides2',
			[
				'label' 		=> __( 'Slides', 'kars' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater2->get_controls(),
				'default' 		=> [
					[
						'client_image'	=> Utils::get_placeholder_image_src(),
					],
				],
				'title_field' 	=> '{{{ label }}}',
				'condition'		=> [ 
					'layout_style' => [ '1'],
				],
				
			]
		);


		$repeater = new Repeater();

		$repeater->add_control(
			'social_icon',
			[
				'label' 	=> __( 'Social Icon', 'kars' ),
				'type' 		=> Controls_Manager::ICONS,
				'default' 	=> [
					'value' 	=> 'fab fa-facebook-f',
					'library' 	=> 'solid',
				],
			]
		);

		$repeater->add_control(
			'icon_link',
			[
				'label' 		=> __( 'Link', 'kars' ),
				'type' 			=> Controls_Manager::URL,
				'placeholder' 	=> __( 'https://your-link.com', 'kars' ),
				'show_external' => true,
				'default' 		=> [
					'url' 			=> '#',
					'is_external' 	=> true,
					'nofollow' 		=> true,
				],
			]
		);

		$this->add_control(

			'social_icon_list',
			[
				'label' 		=> __( 'Social Icon', 'kars' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'social_icon' => __( 'Add Social Icon','kars' ),
					],
				],
				'condition'	=> ['layout_style' => ['1']]
			]
		);
		
		
		


        $this->end_controls_section();

        //---------------------------------------

		//-------Description Style-------
		kars_common_style_fields( $this, 'label', 'Info Title', '{{WRAPPER}} .title', ['1'] );
		kars_common_style_fields( $this, 'desc3', 'Info', '{{WRAPPER}} .media-body',['1'],'--body-color' );

		
	}

	protected function render() {

        $settings = $this->get_settings_for_display(); 

			
		if( $settings['layout_style'] == '1' ){
			echo '<div class="widget footer-widget">';
                echo '<div class="th-widget-about">';
                	if( ! empty( $settings['image']['url'] ) ){
	                    echo '<div class="about-2-logo mb-30">';
	                        echo '<a href="'.esc_url( home_url( '/' ) ).'"><img src="'.esc_url( $settings['image']['url'] ).'" alt="Kars"></a>';
	                    echo '</div>';
	                }
	                if($settings['desc']){
	                    echo '<p class="about-text">'.esc_html( $settings['desc'] ).'</p>';
	                }
                    echo '<div class="footer-call-wrap">';

                    	foreach( $settings['slides2'] as $data ){
	                        echo '<div class="info-box">';
	                            echo '<div class="info-contnt">';
	                            	if($data['label']){
		                                echo '<h4 class="footer-info-title text-theme">'.esc_html($data['label']).'</h4>';
		                            }
		                            if($data['info']){
					                	echo wp_kses_post( $data['info'] );
					                } 
	                            echo '</div>';
	                        echo '</div>';
	                    }
                    echo '</div>';
                    echo '<div class="th-social">';
                        foreach( $settings['social_icon_list'] as $social_icon ){
                          	$social_target    = $social_icon['icon_link']['is_external'] ? ' target="_blank"' : '';
                          	$social_nofollow  = $social_icon['icon_link']['nofollow'] ? ' rel="nofollow"' : '';

                            echo '<a '.wp_kses_post( $social_target.$social_nofollow ).' href="'.esc_url( $social_icon['icon_link']['url'] ).'">';

                            \Elementor\Icons_Manager::render_icon( $social_icon['social_icon'], [ 'aria-hidden' => 'true' ] );

                          	echo '</a> ';
                      	} 
                    echo '</div>';
                echo '</div>';
            echo '</div>';
		}
	}
}
