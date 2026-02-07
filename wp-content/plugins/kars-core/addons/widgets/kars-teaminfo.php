<?php
use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Utils;
use \Elementor\Repeater;
use \Elementor\Group_Control_Border;
use \Elementor\Group_Control_Image_Size;
/**
 *
 * Team Info Widget
 *
 */
class kars_Team_info extends Widget_Base{

	public function get_name() {
		return 'karsteaminfo';
	}
	public function get_title() {
		return esc_html__( 'Team Member Info', 'kars' );
	}
	public function get_icon() {
		return 'th-icon';
    }
	public function get_categories() {
		return [ 'kars' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'team_member_content',
			[
				'label'		=> esc_html__( 'Member Info','kars' ),
				'tab'		=> Controls_Manager::TAB_CONTENT,
			]
		);

		kars_select_field( $this, 'layout_style', 'Layout Style',['Style One'] );

		kars_media_fields( $this, 'image', 'Choose Image' );
		kars_general_fields($this, 'name', 'Member Name', 'TEXT', 'Jonson Anderson');
		kars_general_fields($this, 'designation', 'Designation', 'TEXT', 'Designation');
		kars_general_fields($this, 'descriptions', 'Descriptions', 'WYSIWYG', 'Designation');

		$fields_to_include = [ 'title' => ['Icon Class','Label'], 'content' => ['Information'] ];
		kars_repeater_fields( $this, 'info', 'Info Lists', $fields_to_include, ['1'] );

		kars_social_fields($this, 'social_icon_list', 'Social Media');


		kars_general_fields( $this, 'btn_text', 'Button Text', 'TEXT', '#', ['1'] );
		kars_general_fields( $this, 'btn_url', 'Button Url', 'URL', '#', ['1'] );


		$this->end_controls_section();

        //---------------------------------------
			//Style Section Start
		//---------------------------------------

		//-------Name Style-------
		kars_common_style_fields( $this, 'name', 'Name', '{{WRAPPER}} .name' );
		//-------Designation Style-------
		kars_common_style_fields( $this, 'designation', 'Designation', '{{WRAPPER}} .team-about_desig' );

		kars_button_style_fields($this, '10', 'Button Styling', '{{WRAPPER}} .th_btn', ['1']);
		//-------Description Style-------


	}

	protected function render() {

	$settings = $this->get_settings_for_display(); 

		if( $settings['layout_style'] == '1' ){


			echo '<div class="team-details">';
                echo '<div class="row">';
                    if(!empty( $settings['image']['url'] )){
	                    echo '<div class="col-xl-5">';
	                        echo '<div class="mb-40 mb-xl-0">';
	                            echo kars_img_tag( array(
									'url'   => esc_url( $settings['image']['url'] ),
									'class' => 'w-100',
								) );
	                        echo '</div>';
	                    echo '</div>';
	                }
                    echo '<div class="col-xl-7 ps-3 ps-xl-5 align-self-center">';
                        echo '<div class="team-about">';
                            echo '<div class="team-wrapp">';
                                echo '<div class="top-wrap">';
                                    echo '<div class="title-wrap">';
                                    	if(!empty($settings['name'])){
					                        echo '<h3 class="team-about_title name">'.esc_html($settings['name']).'</h3>';
					                    }
					                    if(!empty($settings['designation'])){
					                        echo '<p class="team-desig team-about_desig">'.esc_html($settings['designation']).'</p>';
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
                                if(!empty($settings['descriptions'])){
				                    echo '<p class="team-about_text">'.wp_kses_post($settings['descriptions']).'</p>';
				                }
                            echo '</div>';

                            echo '<div class="about-info-wrap">';

                               	foreach( $settings['info'] as $data ){
					                echo '<div class="about-info">';
					                	if(!empty($data['icon_class'])){
						                    echo '<div class="about-info_icon">'.wp_kses_post($data['icon_class']).'</div>';
						                }
					                    echo '<div class="about-info_content">';
					                    	if(!empty($data['label'])){
						                        echo '<p class="about-info_subtitle">'.esc_html($data['label']).'</p>';
						                    }
						                    if(!empty($data['information'])){
						                        echo '<h6 class="about-info_title">'.wp_kses_post($data['information']).'</h6>';
						                    }
					                    echo '</div>';
					                echo '</div>';
					            }
                            echo '</div>';
                            if(!empty( $settings['btn_text'] )){
	                            echo '<a href="'.esc_url( $settings['btn_url'] ).'" class="th-btn style2">'.esc_html( $settings['btn_text'] ).'<i class="fas fa-arrow-up-right"></i></a>';
	                        }
                        echo '</div>';
                    echo '</div>';
                echo '</div>';
            echo '</div>';
		}
	}
}