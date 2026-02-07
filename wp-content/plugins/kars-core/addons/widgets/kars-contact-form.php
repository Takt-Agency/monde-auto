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
 * Contact Form Widget .
 *
 */
class kars_Contact_Form extends Widget_Base {

    public function get_name() {
        return 'karscontactform';
    }
    public function get_title() {
        return __( 'Contact Form', 'kars' );
    }
    public function get_icon() {
        return 'th-icon';
    }
    public function get_categories() {
        return [ 'kars' ];
    }

    public function get_as_contact_form(){
        if ( ! class_exists( 'WPCF7' ) ) {
            return;
        }
        $as_cfa         = array();
        $as_cf_args     = array( 'posts_per_page' => -1, 'post_type'=> 'wpcf7_contact_form' );
        $as_forms       = get_posts( $as_cf_args );
        $as_cfa         = ['0' => esc_html__( 'Select Form', 'kars' ) ];
        if( $as_forms ){
            foreach ( $as_forms as $as_form ){
                $as_cfa[$as_form->ID] = $as_form->post_title;
            }
        }else{
            $as_cfa[ esc_html__( 'No contact form found', 'kars' ) ] = 0;
        }
        return $as_cfa;
    }

    protected function register_controls() {

        $this->start_controls_section(
            'contact_form_section',
            [
                'label'     => __( 'Contact Form', 'kars' ),
                'tab'       => Controls_Manager::TAB_CONTENT,
            ]
        );

        kars_select_field( $this, 'layout_style', 'Layout Style',[ 'Style One', 'Style Two', 'Style Three'] );

        $this->add_control(
            'kars_select_contact_form',
            [
                'label'   => esc_html__( 'Select Form', 'kars' ),
                'type'    => Controls_Manager::SELECT,
                'default' => '0',
                'options' => $this->get_as_contact_form(),
            ]
        );
        kars_general_fields( $this, 'title', 'Title', 'TEXT', 'Title', ['1','2','3' ] );
        kars_general_fields( $this, 'subtitle', 'Subtitle', 'TEXTAREA2', 'Title', ['1' ] );

        $this->end_controls_section();

        kars_common_style_fields($this, 'title', 'Title', '{{WRAPPER}} .form-title1', ['1'], '--white-color');
        kars_common_style_fields($this, 'title2', 'Title', '{{WRAPPER}} .form-title1', ['2','3'], '--title-color');

        //------Button Style-------
        kars_button_style_fields( $this, '10', 'Button Styling', '{{WRAPPER}} .th-btn' );

    }

    protected function render() {

        $settings = $this->get_settings_for_display();

        if( $settings['layout_style'] == '1' ){

        	echo '<div class="contact-form-v2">';
                echo '<div class="title-area mb-35">';
                	if ( $settings['title'] ) {
                		echo '<span class="sub-title style-2 ">'.esc_html( $settings['title'] ).'</span>';
                	}
                    if ( $settings['subtitle'] ) {
	                    echo '<h2 class="sec-title text-white form-title1">'.esc_html( $settings['subtitle'] ).'</h2>';
	                }
                echo '</div>';

                if( !empty($settings['kars_select_contact_form']) ){
	                echo do_shortcode( '[contact-form-7  id="'.$settings['kars_select_contact_form'].'"]' ); 
	            }else{
	                echo '<div class="alert alert-warning"><p class="m-0">' . __('Please Select contact form.', 'kars' ). '</p></div>';
	            }  
            echo '</div>';
        }elseif( $settings['layout_style'] == '2' ){
            echo '<div class="widget  ">';
                if ( $settings['title'] ) {
                    echo '<h3 class="widget_title form-title1">'.esc_html( $settings['title'] ).'</h3>';
                }
                echo '<div class="contact-form-widget">';
                    if( !empty($settings['kars_select_contact_form']) ){
                        echo do_shortcode( '[contact-form-7  id="'.$settings['kars_select_contact_form'].'"]' ); 
                    }else{
                        echo '<div class="alert alert-warning"><p class="m-0">' . __('Please Select contact form.', 'kars' ). '</p></div>';
                    } 
                echo '</div>';
            echo '</div>';
        }else{
            echo '<div class="contact-form-wrap">';
                echo '<div class="contact-form ">';
                    if ( $settings['title'] ) {
                        echo '<h3 class="form-title form-title1">'.esc_html( $settings['title'] ).'</h3>';
                    }
                    if( !empty($settings['kars_select_contact_form']) ){
                        echo do_shortcode( '[contact-form-7  id="'.$settings['kars_select_contact_form'].'"]' ); 
                    }else{
                        echo '<div class="alert alert-warning"><p class="m-0">' . __('Please Select contact form.', 'kars' ). '</p></div>';
                    } 
                echo '</div>';
            echo '</div>';
        }
    }
}