<?php
use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Utils;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Group_Control_Box_Shadow;
use \Elementor\Group_Control_Border;
use \Elementor\Repeater;
use \Directorist\Directorist_Single_Listing;

/**
 *
 * Info Box Widget .
 *
 */
class kars_Single_quick_info extends Widget_Base {

	public function get_name() {
		return 'karssingquickinfo';
	}
	public function get_title() {
		return __( 'Listing Single Quick Info', 'kars' );
	}
	public function get_icon() {
		return 'th-icon';
    }
	public function get_categories() {
		return [ 'kars_listing' ];
	}

	protected function register_controls() {

		 $this->start_controls_section(
			'section_title_section',
			[
				'label'		 	=> __( 'Quick info', 'kars' ),
				'tab' 			=> Controls_Manager::TAB_CONTENT,
				
			]
        );

		kars_select_field( $this, 'layout_style', 'Layout Style', [ 'Style One' ] );


		



		



        $this->end_controls_section();

        //---------------------------------------
			//Style Section Start
		//---------------------------------------

	


		// //------Button Style-------
		// kars_button_style_fields( $this, '16', 'Button Styling', '{{WRAPPER}} .th_btn' );

	}

	protected function render() {

        $settings = $this->get_settings_for_display();	
    	$listing = Directorist_Single_Listing::instance();

    	echo '<div class="directorist-single-listing-quick-action">';
			$listing->quick_actions_template();
		echo '</div>';

	}
}