<?php
use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Repeater;
use \Elementor\Utils;
use \Elementor\Group_Control_Border;
/**
 *
 * Countdown Widget .
 *
 */
class Kars_Countdown extends Widget_Base {

	public function get_name() {
		return 'karscountdown';
	}
	public function get_title() {
		return __( 'Countdown', 'kars' );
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
				'label' 	=> __( 'Countdown', 'kars' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );

		kars_select_field( $this, 'layout_style', 'Layout Style', [ 'Style One', 'Style Two', 'Style three' ] ); 

		kars_general_fields( $this, 'title', 'Title', 'TEXTAREA', 'Deal of The Day' );



        $this->add_control(
			'date', [
				'label' 		=> __( 'Offer End Date With Time', 'kars' ),
				'type' 			=> Controls_Manager::DATE_TIME,
				'label_block' 	=> true,
			]
        );


		$this->end_controls_section();

         //---------------------------------------
			//Style Section Start
		//---------------------------------------

		kars_common_style_fields( $this, '02', 'Title', '{{WRAPPER}} .sec-title', ['1', '3'] );



	}

	protected function render() {

	$settings = $this->get_settings_for_display();

        $offer_date_end = $settings['date'];
        $replace 	= array('-');
        $with 		= array('/');

        $date 	= str_replace( $replace, $with, $offer_date_end );

		if( $settings['layout_style'] == '1' ){
            echo '<div class="deal-2-counter-list-wrap">';
            	if(!empty( $settings['title'] )){
		        	echo '<h6 class="box-title">'.esc_html( $settings['title'] ).'</h6>';
		        }

	            echo '<ul class="counter-list countdown-style1 mb-0" data-offer-date="'.esc_attr($date).'">';
	                echo '<li>';
	                    echo '<div class="day count-number">00</div>';
	                    echo '<span class="count-name">'.esc_html__('Days', 'kars').'</span>';
	                echo '</li>';
	                echo '<li>';
	                    echo '<div class="hour count-number">00</div>';
	                    echo '<span class="count-name">'.esc_html__('Hour', 'kars').'</span>';
	                echo '</li>';
	                echo '<li>';
	                    echo '<div class="minute count-number">00</div>';
	                    echo '<span class="count-name">'.esc_html__('Minute', 'kars').'</span>';
	                echo '</li>';
	                echo '<li>';
	                    echo '<div class="seconds count-number">00</div>';
	                    echo '<span class="count-name">'.esc_html__('Second', 'kars').'</span>';
	                echo '</li>';
	            echo '</ul>';
	        echo '</div>';

		}
	}
}