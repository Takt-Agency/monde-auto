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
 * Team Widget .
 *
 */
class kars_Team extends Widget_Base {

	public function get_name() {
		return 'karsteam';
	}
	public function get_title() {
		return __( 'Team', 'kars' );
	}
	public function get_icon() {
		return 'th-icon';
    }
	public function get_categories() {
		return [ 'kars' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'team_section',
			[
				'label'     => __( 'Team Content', 'kars' ),
				'tab'       => Controls_Manager::TAB_CONTENT,
			]
        );

		kars_select_field( $this, 'layout_style', 'Layout Style', [ 'Style One','Style Two','Style Three'] );

		$repeater = new Repeater();

		kars_media_fields($repeater, 'team_image', 'Team Image');
		kars_general_fields($repeater, 'name', 'Name', 'TEXTAREA2', 'John Simon');
		kars_url_fields($repeater, 'profile_url', 'Profile URL');
		kars_general_fields($repeater, 'designation', 'Designation', 'TEXTAREA2', 'Designer');

		kars_url_fields($repeater, 'facebook_url', 'Facebook URL');
		kars_url_fields($repeater, 'twitter_url', 'Twitter URL');
		kars_url_fields($repeater, 'linkedin_url', 'Linkedin URL');
		kars_url_fields($repeater, 'instagram_url', 'Instagram URL');
		
		$this->add_control(
			'team_lists',
			[
				'label' 		=> __( 'Member Lists', 'kars' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'name' 	=> __( 'John Simon', 'kars' ),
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

		//-------Name Style-------
		kars_common_style_fields( $this, 'name2', 'Name', '{{WRAPPER}} .title a', ['1','2','3'] );

		//-------Designation Style-------
		kars_common_style_fields( $this, 'desig', 'Designation', '{{WRAPPER}} .desig', ['1','2','3'] );



	}

	protected function render() {

        $settings = $this->get_settings_for_display();

		if( $settings['layout_style'] == '1' ){
			echo '<div class="row gy-4 justify-content-center">';
                

                foreach( $settings['team_lists'] as $data ){
                	$target = $data['profile_url']['is_external'] ? ' target="_blank"' : '';
					$nofollow = $data['profile_url']['nofollow'] ? ' rel="nofollow"' : '';

					$f_target = $data['facebook_url']['is_external'] ? ' target="_blank"' : '';
					$f_nofollow = $data['facebook_url']['nofollow'] ? ' rel="nofollow"' : '';
					$t_target = $data['twitter_url']['is_external'] ? ' target="_blank"' : '';
					$t_nofollow = $data['twitter_url']['nofollow'] ? ' rel="nofollow"' : '';
					$l_target = $data['linkedin_url']['is_external'] ? ' target="_blank"' : '';
					$l_nofollow = $data['linkedin_url']['nofollow'] ? ' rel="nofollow"' : '';
					$i_target = $data['instagram_url']['is_external'] ? ' target="_blank"' : '';
					$i_nofollow = $data['instagram_url']['nofollow'] ? ' rel="nofollow"' : '';


	                echo '<div class="col-xl-3 col-lg-4 col-sm-6">';
	                    echo '<div class="team-card">';
	                        if(!empty($data['team_image']['url'])){
                                echo '<div class="team-img">';
                                    echo kars_img_tag( array(
										'url'   => esc_url( $data['team_image']['url']  ),
									));
                                echo '</div>';
                            }
	                        echo '<div class="team-content">';
	                            if($data['name']){
									echo '<h3 class="box-title title"><a href="'.esc_url( $data['profile_url']['url'] ).'">'.esc_html($data['name']).'</a></h3>';
								}
								if($data['designation']){
									echo '<span class="team-desig desig">'.esc_html($data['designation']).'</span>';
								}
	                            echo '<div class="team-social">';
	                                echo '<div class="th-social">';
	                                    if( ! empty( $data['facebook_url']['url']) ){
											echo '<a '.wp_kses_post( $f_nofollow.$f_target ).' href="'.esc_url( $data['facebook_url']['url'] ).'"><i class="fab fa-facebook-f"></i></a>';
										}
	                                    if( ! empty( $data['twitter_url']['url']) ){
											echo '<a '.wp_kses_post( $t_nofollow.$t_target ).' href="'.esc_url( $data['twitter_url']['url'] ).'"><i class="fab fa-twitter"></i></a>';
										}
										if( ! empty( $data['linkedin_url']['url']) ){
											echo '<a '.wp_kses_post( $l_nofollow.$l_target ).' href="'.esc_url( $data['linkedin_url']['url'] ).'"><i class="fab fa-linkedin-in"></i></a>';
										}
										if( ! empty( $data['instagram_url']['url']) ){
											echo '<a '.wp_kses_post( $i_nofollow.$i_target ).' href="'.esc_url( $data['instagram_url']['url'] ).'"><i class="fab fa-instagram"></i></a>';
										}
	                                echo '</div>';
	                            echo '</div>';
	                        echo '</div>';
	                    echo '</div>';
	                echo '</div>';
	            }
            echo '</div>';
		}elseif( $settings['layout_style'] == '2' ){
			echo '<div class="row gy-4 justify-content-center">';
                

                foreach( $settings['team_lists'] as $data ){
                	$target = $data['profile_url']['is_external'] ? ' target="_blank"' : '';
					$nofollow = $data['profile_url']['nofollow'] ? ' rel="nofollow"' : '';

					$f_target = $data['facebook_url']['is_external'] ? ' target="_blank"' : '';
					$f_nofollow = $data['facebook_url']['nofollow'] ? ' rel="nofollow"' : '';
					$t_target = $data['twitter_url']['is_external'] ? ' target="_blank"' : '';
					$t_nofollow = $data['twitter_url']['nofollow'] ? ' rel="nofollow"' : '';
					$l_target = $data['linkedin_url']['is_external'] ? ' target="_blank"' : '';
					$l_nofollow = $data['linkedin_url']['nofollow'] ? ' rel="nofollow"' : '';
					$i_target = $data['instagram_url']['is_external'] ? ' target="_blank"' : '';
					$i_nofollow = $data['instagram_url']['nofollow'] ? ' rel="nofollow"' : '';


	                echo '<div class="col-xl-3 col-lg-4 col-sm-6">';
	                    echo '<div class="team-card style-2">';
	                        if(!empty($data['team_image']['url'])){
                                echo '<div class="team-img">';
                                    echo kars_img_tag( array(
										'url'   => esc_url( $data['team_image']['url']  ),
									));
                                echo '</div>';
                            }
	                        echo '<div class="team-content">';
	                            if($data['name']){
									echo '<h3 class="box-title title"><a href="'.esc_url( $data['profile_url']['url'] ).'">'.esc_html($data['name']).'</a></h3>';
								}
								if($data['designation']){
									echo '<span class="team-desig desig">'.esc_html($data['designation']).'</span>';
								}
	                            echo '<div class="team-social">';
	                                echo '<div class="th-social">';
	                                    if( ! empty( $data['facebook_url']['url']) ){
											echo '<a '.wp_kses_post( $f_nofollow.$f_target ).' href="'.esc_url( $data['facebook_url']['url'] ).'"><i class="fab fa-facebook-f"></i></a>';
										}
	                                    if( ! empty( $data['twitter_url']['url']) ){
											echo '<a '.wp_kses_post( $t_nofollow.$t_target ).' href="'.esc_url( $data['twitter_url']['url'] ).'"><i class="fab fa-twitter"></i></a>';
										}
										if( ! empty( $data['linkedin_url']['url']) ){
											echo '<a '.wp_kses_post( $l_nofollow.$l_target ).' href="'.esc_url( $data['linkedin_url']['url'] ).'"><i class="fab fa-linkedin-in"></i></a>';
										}
										if( ! empty( $data['instagram_url']['url']) ){
											echo '<a '.wp_kses_post( $i_nofollow.$i_target ).' href="'.esc_url( $data['instagram_url']['url'] ).'"><i class="fab fa-instagram"></i></a>';
										}
	                                echo '</div>';
	                            echo '</div>';
	                        echo '</div>';
	                    echo '</div>';
	                echo '</div>';
	            }
            echo '</div>';
		}else{
			echo '<div class="row gy-4 justify-content-center">';
                

                foreach( $settings['team_lists'] as $data ){
                	$target = $data['profile_url']['is_external'] ? ' target="_blank"' : '';
					$nofollow = $data['profile_url']['nofollow'] ? ' rel="nofollow"' : '';

					$f_target = $data['facebook_url']['is_external'] ? ' target="_blank"' : '';
					$f_nofollow = $data['facebook_url']['nofollow'] ? ' rel="nofollow"' : '';
					$t_target = $data['twitter_url']['is_external'] ? ' target="_blank"' : '';
					$t_nofollow = $data['twitter_url']['nofollow'] ? ' rel="nofollow"' : '';
					$l_target = $data['linkedin_url']['is_external'] ? ' target="_blank"' : '';
					$l_nofollow = $data['linkedin_url']['nofollow'] ? ' rel="nofollow"' : '';
					$i_target = $data['instagram_url']['is_external'] ? ' target="_blank"' : '';
					$i_nofollow = $data['instagram_url']['nofollow'] ? ' rel="nofollow"' : '';


	                echo '<div class="col-xl-3 col-lg-4 col-sm-6">';
	                    echo '<div class="team-card style-2 bg-smoke">';
	                        if(!empty($data['team_image']['url'])){
                                echo '<div class="team-img">';
                                    echo kars_img_tag( array(
										'url'   => esc_url( $data['team_image']['url']  ),
									));
                                echo '</div>';
                            }
	                        echo '<div class="team-content">';
	                            if($data['name']){
									echo '<h3 class="box-title title"><a href="'.esc_url( $data['profile_url']['url'] ).'">'.esc_html($data['name']).'</a></h3>';
								}
								if($data['designation']){
									echo '<span class="team-desig desig">'.esc_html($data['designation']).'</span>';
								}
	                            echo '<div class="team-social">';
	                                echo '<div class="th-social">';
	                                    if( ! empty( $data['facebook_url']['url']) ){
											echo '<a '.wp_kses_post( $f_nofollow.$f_target ).' href="'.esc_url( $data['facebook_url']['url'] ).'"><i class="fab fa-facebook-f"></i></a>';
										}
	                                    if( ! empty( $data['twitter_url']['url']) ){
											echo '<a '.wp_kses_post( $t_nofollow.$t_target ).' href="'.esc_url( $data['twitter_url']['url'] ).'"><i class="fab fa-twitter"></i></a>';
										}
										if( ! empty( $data['linkedin_url']['url']) ){
											echo '<a '.wp_kses_post( $l_nofollow.$l_target ).' href="'.esc_url( $data['linkedin_url']['url'] ).'"><i class="fab fa-linkedin-in"></i></a>';
										}
										if( ! empty( $data['instagram_url']['url']) ){
											echo '<a '.wp_kses_post( $i_nofollow.$i_target ).' href="'.esc_url( $data['instagram_url']['url'] ).'"><i class="fab fa-instagram"></i></a>';
										}
	                                echo '</div>';
	                            echo '</div>';
	                        echo '</div>';
	                    echo '</div>';
	                echo '</div>';
	            }
            echo '</div>';
		}
	}
}