<?php

use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Repeater;
use \Elementor\Utils;
use \Elementor\Group_Control_Background;
use \Elementor\Group_Control_Text_Shadow;
use \Elementor\Group_Control_Border;
use \Elementor\Group_Control_Box_Shadow;
/**
 *
 * Header Widget . 
 *
 */
class Kars_Header extends Widget_Base {

	public function get_name() {
		return 'karsheader';
	}
	public function get_title() {
		return __( 'Header', 'kars' );
	}
	public function get_icon() {
		return 'th-icon';
    }
	public function get_categories() {
		return [ 'kars_header_elements' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'layout_section',
			[
				'label' 	=> __( 'Header', 'kars' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );

		kars_select_field( $this, 'layout_style', 'Layout Style',['Style One','Style Two','Style Three','Style Four','Style Five'] );


		$this->add_control(
			'address',
			[
				'label' 		=> __( 'Address', 'kars' ),
				'type' 			=> Controls_Manager::TEXTAREA,
				'rows' 			=> 3,
				'default' 		=> __( '<a href="https://www.google.com/maps">835 Middle Country Rd, NY 11784, USA</a>', 'kars' ),
				'condition'	=> ['layout_style' => ['1']]
			]
		);
		$this->add_control(
			'phone',
			[
				'label' 		=> __( 'Phone', 'kars' ),
				'type' 			=> Controls_Manager::TEXTAREA,
				'rows' 			=> 4,
				'default' 		=> __( '<a href="tel:+225-65893-9874">+225-65893-9874</a>', 'kars' ),
				'condition'	=> ['layout_style' => ['1','2']]
			]
		);
		$this->add_control(
			'email',
			[
				'label' 		=> __( 'Email', 'kars' ),
				'type' 			=> Controls_Manager::TEXTAREA,
				'rows' 			=> 3,
				'default' 		=> __( '<a href="mailto:info@kars.com">info@kars.com</a>', 'kars' ),
				'condition'	=> ['layout_style' => ['1']]
			]
		);
		
		$this->add_control(
			'show_language',
			[
				'label' 		=> __( 'Show Language?', 'kars' ),
				'type' 			=> Controls_Manager::SWITCHER,
				'label_on' 		=> __( 'Show', 'kars' ),
				'label_off' 	=> __( 'Hide', 'kars' ),
				'return_value' 	=> 'yes',
				'default' 		=> 'yes',
				'condition'	=> ['layout_style' => ['1']]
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

		

		$this->add_control(
			'logo_image',

			[
				'label' 		=> __( 'Upload Logo', 'kars' ),
				'type' 			=> Controls_Manager::MEDIA,
			]
		);	



		$menus = $this->kars_menu_select();

		if( !empty( $menus ) ){
	        $this->add_control(
				'kars_menu_select',
				[
					'label'     	=> __( 'Select kars header top Menu', 'kars' ),
					'type'      	=> Controls_Manager::SELECT,
					'options'   	=> $menus,
					'description' 	=> sprintf( __( 'Go to the <a href="%s" target="_blank">Menus screen</a> to manage your menus.', 'kars' ), admin_url( 'nav-menus.php' ) ),
				]
			);
		}else {
			$this->add_control(
				'no_menu',
				[
					'type' 				=> Controls_Manager::RAW_HTML,
					'raw' 				=> '<strong>' . __( 'There are no menus in your site.', 'kars' ) . '</strong><br>' . sprintf( __( 'Go to the <a href="%s" target="_blank">Menus screen</a> to create one.', 'kars' ), admin_url( 'nav-menus.php?action=edit&menu=0' ) ),
					'separator' 		=> 'after',
					'content_classes' 	=> 'elementor-panel-alert elementor-panel-alert-info',
				]
			);
		}
	
		$this->add_control(
			'show_search',
			[
				'label' 		=> __( 'Show Search Button?', 'kars' ),
				'type' 			=> Controls_Manager::SWITCHER,
				'label_on' 		=> __( 'Show', 'kars' ),
				'label_off' 	=> __( 'Hide', 'kars' ),
				'return_value' 	=> 'yes',
				'default' 		=> 'yes',
				'condition'	=> ['layout_style' => ['1','2','3','4','5']]
			]
		);
		$this->add_control(
			'show_cart',
			[
				'label' 		=> __( 'Show Cart Button?', 'kars' ),
				'type' 			=> Controls_Manager::SWITCHER,
				'label_on' 		=> __( 'Show', 'kars' ),
				'label_off' 	=> __( 'Hide', 'kars' ),
				'return_value' 	=> 'yes',
				'default' 		=> 'yes',
				'condition'	=> ['layout_style' => ['1','2','3','4','5']]
			]
		);
		$this->add_control(
			'show_offcanvas',
			[
				'label' 		=> __( 'Show Offcanvas?', 'kars' ),
				'type' 			=> Controls_Manager::SWITCHER,
				'label_on' 		=> __( 'Show', 'kars' ),
				'label_off' 	=> __( 'Hide', 'kars' ),
				'return_value' 	=> 'yes',
				'default' 		=> 'yes',
				'condition'	=> ['layout_style' => ['2']]
			]
		);

		$this->add_control(
			'button_text',
			[
				'label' 		=> __( 'Button Text', 'kars' ),
				'type' 			=> Controls_Manager::TEXT,
				'label_block' 	=> true,
				'default' 	=> __( 'Contact Us', 'kars' ),
				'condition'	=> ['layout_style' => ['1','3','4','5']]
			]
		);

		$this->add_control(
			'button_url',
			[
				'label' 		=> esc_html__( 'Button Link', 'kars' ),
				'type' 			=> Controls_Manager::URL,
				'placeholder' 	=> esc_html__( 'https://your-link.com', 'kars' ),
				'show_external' => true,
				'default' 		=> [
					'url' 			=> '#',
					'is_external' 	=> false,
					'nofollow' 		=> false,
				],
				'condition'	=> ['layout_style' => ['1','3','4','5']]
			]
		);
		
		

        $this->end_controls_section();

		//---------------------------------------
			//Style Section Start
		//---------------------------------------

		//-------General Style-------
		 $this->start_controls_section(
			'general_styling',
			[
				'label'     => __( 'Background Styling', 'kars' ),
				'tab'       => Controls_Manager::TAB_STYLE,
			]
        );


		kars_color_fields( $this, 'menu_bg', 'Background', 'background', '{{WRAPPER}} .header-layout-control', ['1','2','4','5'] );  
		kars_color_fields( $this, 'menu_bg2', 'Background', 'background', '{{WRAPPER}} .header-default .menu-area', ['3'],'--smoke-color' );  

      
       

		$this->end_controls_section();

		//------Menu Bar Style-------
        $this->start_controls_section(
			'menubar_styling2',
			[
				'label'     => __( 'Menu Styling', 'kars' ),
				'tab'       => Controls_Manager::TAB_STYLE,
			]
        );

		kars_color_fields( $this, 'menu_color1', 'Color', 'color', '{{WRAPPER}} .main-menu>ul>li>a', ['1','2','3','4','5'] );
		kars_color_fields( $this, 'menu_color2', 'Hover Color', 'color', '{{WRAPPER}} .main-menu>ul>li>a:hover', ['1','2','3','4','5'] );
		kars_color_fields( $this, 'menu_color3', 'Dropdown Color', 'color', '{{WRAPPER}} .main-menu ul.sub-menu li a' );
		kars_color_fields( $this, 'menu_color4', 'Dropdown Hover Color', 'color', '{{WRAPPER}} .main-menu ul.sub-menu li a:hover' );
		kars_color_fields( $this, 'menu_color5', 'Menu Icon Color', 'color', '{{WRAPPER}} .main-menu ul.sub-menu li a:before, {{WRAPPER}} .main-menu ul li.menu-item-has-children > a:after' );

		kars_typography_fields( $this, 'menu_font', 'Menu Trpography', '{{WRAPPER}} .main-menu>ul>li>a, {{WRAPPER}} .main-menu ul.sub-menu li a' );

		kars_dimensions_fields( $this, 'menu_margin', 'Menu Margin', 'margin', '{{WRAPPER}} .main-menu>ul>li>a' );
		kars_dimensions_fields( $this, 'menu_padding', 'Menu Padding', 'padding', '{{WRAPPER}} .main-menu>ul>li>a' );

		$this->end_controls_section();

		//------Button Style-------
		kars_button_style_fields( $this, '12', 'Button Styling', '{{WRAPPER}} .btn-mask, {{WRAPPER}} .th-btn' );

    }



	public function kars_menu_select(){
	    $kars_menu = wp_get_nav_menus();
	    $menu_array  = array();
		$menu_array[''] = __( 'Select A Menu', 'kars' );
	    foreach( $kars_menu as $menu ){
	        $menu_array[ $menu->slug ] = $menu->name;
	    }
	    return $menu_array;
	}

	protected function render() {

        $settings = $this->get_settings_for_display();

	


		//Menu by menu select
        $kars_avaiable_menu   = $this->kars_menu_select();
		if( ! $kars_avaiable_menu ){
			return;
		}
		$args = [
			'menu' 			=> $settings['kars_menu_select'],
			'menu_class' 	=> 'kars-menu',
			'container' 	=> '',
		];

		//Mobile menu, Offcanvas, Search
        echo kars_mobile_menu();
		// echo kars_header_cart_offcanvas();
		// if(!empty( $settings['show_offcanvas'])){
			echo kars_header_offcanvas();
		// }
		// if(!empty( $settings['show_search_btn'])){
		// 	echo kars_search_box();
		// }
		// Header sub-menu icon
		if( class_exists( 'ReduxFramework' ) ){ 
			if(kars_opt('kars_header_sticky')){
                $sticky = '';
            }else{
                $sticky = '-no';
            }

			if(kars_opt('kars_menu_icon')){
				$menu_icon = '';
			}else{
				$menu_icon = 'hide-icon';
			}
		}

		echo kars_search_box();
        echo kars_header_cart_offcanvas();


		if( $settings['layout_style'] == '1' ){

			echo '<header class="th-header header-layout1">';
		        echo '<div class="container-wrapper header-layout-control">';
		            echo '<div class="header-top">';
		                echo '<div class="container-fluid">';
		                    echo '<div class="row justify-content-center justify-content-lg-between align-items-center gy-2">';
		                        echo '<div class="col-auto d-none d-lg-block">';
		                            echo '<div class="header-links">';
		                                echo '<ul>';
		                                	if( ! empty( $settings['address'] ) ){
			                                    echo '<li><i class="fal fa-location-dot"></i> '.wp_kses_post( $settings['address'] ).'</li>';
			                                }
			                                if( ! empty( $settings['phone'] ) ){
			                                    echo '<li><i class="fa-regular fa-phone"></i> '.wp_kses_post( $settings['phone'] ).'</li>';
			                                }
			                                if( ! empty( $settings['email'] ) ){
			                                    echo '<li><i class="fa-sharp fa-regular fa-envelope"></i> '.wp_kses_post( $settings['email'] ).'</li>';
			                                }
		                                echo '</ul>';
		                            echo '</div>';
		                        echo '</div>';

		                        echo '<div class="col-auto">';
		                            echo '<div class="header-links">';
		                                echo '<ul>';
		                                	if( ! empty( $settings['show_language'] ) ){
			                                    echo '<li class="d-none d-md-inline-block lang-wrapper">';
				                                    echo '<div class="dropdown-link">';
				                                        echo '<a class="dropdown-toggle" href="'.esc_url('#').'" role="button" id="dropdownMenuLink1" data-bs-toggle="dropdown" aria-expanded="false"><i class="fa-regular fa-globe"></i>'.esc_html__(' Language', 'kars').'</a> ';
				                                            echo '<ul class="dropdown-menu" aria-labelledby="dropdownMenuLink1">';
				                                                echo ' <li>';
				                                                echo do_shortcode('[gtranslate]');
				                                                echo ' </li>';
				                                        echo ' </ul>';
				                                    echo ' </div>';
			                                    echo '</li>';
			                                }
			                                if( ! empty( $settings['social_icon_list'] ) ){
			                                    echo '<li>';
			                                        echo '<div class="social-links">';
			                                           
					                                        foreach( $settings['social_icon_list'] as $social_icon ){
									                          	$social_target    = $social_icon['icon_link']['is_external'] ? ' target="_blank"' : '';
									                          	$social_nofollow  = $social_icon['icon_link']['nofollow'] ? ' rel="nofollow"' : '';

									                            echo '<a '.wp_kses_post( $social_target.$social_nofollow ).' href="'.esc_url( $social_icon['icon_link']['url'] ).'">';

									                            \Elementor\Icons_Manager::render_icon( $social_icon['social_icon'], [ 'aria-hidden' => 'true' ] );

									                          	echo '</a> ';
									                      	} 
							                            
			                                        echo '</div>';
			                                    echo '</li>';
			                                }
		                                echo '</ul>';
		                            echo '</div>';
		                        echo '</div>';
		                    echo '</div>';
		                echo '</div>';
		            echo '</div>';

		            echo '<div class="sticky-wrapper">';
		                echo '<!-- Main Menu Area -->';
		                echo '<div class="menu-area">';
		                    echo '<div class="container-fluid">';
		                        echo '<div class="row align-items-center justify-content-between">';
		                            echo '<div class="col-auto">';
		                                echo '<div class="header-logo">';
		                                    echo '<a href="'.esc_url( home_url( '/' ) ).'">';
												echo kars_img_tag( array(
													'url'   => esc_url( $settings['logo_image']['url'] ),
												));
											echo '</a>';
		                                echo '</div>';
		                            echo '</div>';
		                            echo '<div class="col-auto">';
		                            	echo '<nav class="main-menu sapace-left d-none d-lg-inline-block '.esc_attr($menu_icon).'">';
			                                if( ! empty( $settings['kars_menu_select'] ) ){
												wp_nav_menu( $args );
											}
			                            echo '</nav>';
		                                echo '<button type="button" class="th-menu-toggle d-block d-lg-none"><i class="far fa-bars"></i></button>';
		                            echo '</div>';
		                            echo '<div class="col-auto d-none d-xl-block">';
		                                echo '<div class="header-button">';
		                                	if( ! empty( $settings['show_search'] ) ){
			                                    echo '<button type="button" class="simple-icon searchBoxToggler"><i class="far fa-search"></i></button>';
			                                }
			                                if( ! empty( $settings['show_cart'] ) ){
			                                	if( class_exists( 'woocommerce' ) ){
		                                            global $woocommerce;
		                                            if( ! empty( $woocommerce->cart->cart_contents_count ) ){
		                                                $count = $woocommerce->cart->cart_contents_count;
		                                            }else{
		                                                $count = "0";
		                                            }
		                                            echo '<button type="button" class="simple-icon sideMenuToggler"><i class="fa-sharp fa-regular fa-bag-shopping"></i> <span class="badge">'.esc_html( $count ).'</span></button>';
		                                        }
			                                }
			                                if(!empty( $settings['button_text'])){
				                                echo '<a href="'.esc_url($settings['button_url']['url']).'" class="th-btn bg-black radius">'.wp_kses_post($settings['button_text']).'<i class="fa-solid fa-circle-plus"></i></a>';
				                            }
		                                echo '</div>';
		                            echo '</div>';
		                        echo '</div>';
		                    echo '</div>';
		                echo '</div>';
		            echo '</div>';
		        echo '</div>';
		    echo '</header>';
		}elseif( $settings['layout_style'] == '2' ){
			echo '<header class="th-header header-layout2">';
		        echo '<div class="sticky-wrapper">';
		            echo '<!-- Main Menu Area -->';
		            echo '<div class="menu-area">';
		                echo '<div class="container-fluid p-0 header-layout-control">';
		                    echo '<div class="row align-items-center justify-content-between">';
		                        echo '<div class="col-auto">';
		                            echo '<div class="header-left-wrapper">';
		                                echo '<div class="header-left-button">';
		                                    echo '<a href="#" class="simple-btn sideMenuInfo"><img src="'.KARS_PLUGDIRURI . 'assets/img/menu-3.svg" alt="icon"></a>';
		                                echo '</div>';
		                                echo '<div class="header-logo">';
		                                    echo '<a href="'.esc_url( home_url( '/' ) ).'">';
												echo kars_img_tag( array(
													'url'   => esc_url( $settings['logo_image']['url'] ),
												));
											echo '</a>';
		                                echo '</div>';
		                            echo '</div>';
		                        echo '</div>';
		                        echo '<div class="col-auto">';
		                            echo '<nav class="main-menu d-none d-lg-inline-block '.esc_attr($menu_icon).'">';
		                                if( ! empty( $settings['kars_menu_select'] ) ){
											wp_nav_menu( $args );
										}
		                            echo '</nav>';
		                            echo '<button type="button" class="th-menu-toggle d-block d-lg-none"><i class="far fa-bars"></i></button>';
		                        echo '</div>';
		                        echo '<div class="col-auto d-none d-xl-block">';
		                            echo '<div class="header-button">';
		                            	if( ! empty( $settings['show_search'] ) ){
		                                    echo '<button type="button" class="simple-icon searchBoxToggler"><i class="far fa-search"></i></button>';
		                                }
		                                if( ! empty( $settings['show_cart'] ) ){
		                                	if( class_exists( 'woocommerce' ) ){
	                                            global $woocommerce;
	                                            if( ! empty( $woocommerce->cart->cart_contents_count ) ){
	                                                $count = $woocommerce->cart->cart_contents_count;
	                                            }else{
	                                                $count = "0";
	                                            }
	                                            echo '<button type="button" class="simple-icon sideMenuToggler"><i class="fa-sharp fa-regular fa-bag-shopping"></i> <span class="badge">'.esc_html( $count ).'</span></button>';
	                                        }
		                                }
		                                if( ! empty( $settings['phone'] ) ){
			                                echo '<div class="info-box">';
			                                    echo '<div class="info-box_icon">';
			                                        echo '<i class="fa-light fa-phone-volume"></i>';
			                                    echo '</div>';
			                                    echo '<div class="info-contnt">';
			                                        echo wp_kses_post( $settings['phone'] );
			                                    echo '</div>';
			                                echo '</div>';
			                            }
		                            echo '</div>';
		                        echo '</div>';
		                    echo '</div>';
		                echo '</div>';
		            echo '</div>';
		        echo '</div>';
		    echo '</header>';
		}elseif( $settings['layout_style'] == '3' ){
			echo '<header class="th-header header-default header-layout-control">';
		        echo '<div class="sticky-wrapper">';
		            echo '<!-- Main Menu Area -->';
		            echo '<div class="menu-area">';
		                echo '<div class="th-container">';
		                    echo '<div class="row align-items-center justify-content-between">';
		                        echo '<div class="col-auto">';
		                            echo '<div class="header-logo">';
		                                echo '<a href="'.esc_url( home_url( '/' ) ).'">';
											echo kars_img_tag( array(
												'url'   => esc_url( $settings['logo_image']['url'] ),
											));
										echo '</a>';
		                            echo '</div>';
		                        echo '</div>';
		                        echo '<div class="col-auto">';
		                            echo '<nav class="main-menu sapace-left d-none d-lg-inline-block '.esc_attr($menu_icon).'">';
		                                if( ! empty( $settings['kars_menu_select'] ) ){
											wp_nav_menu( $args );
										}
		                                
		                            echo '</nav>';
		                            echo '<button type="button" class="th-menu-toggle d-block d-lg-none"><i class="far fa-bars"></i></button>';
		                        echo '</div>';
		                        echo '<div class="col-auto d-none d-xl-block">';
		                            echo '<div class="header-button">';
		                            	if( ! empty( $settings['show_search'] ) ){
		                                    echo '<button type="button" class="simple-icon searchBoxToggler"><i class="far fa-search"></i></button>';
		                                }
		                                if( ! empty( $settings['show_cart'] ) ){
		                                	if( class_exists( 'woocommerce' ) ){
	                                            global $woocommerce;
	                                            if( ! empty( $woocommerce->cart->cart_contents_count ) ){
	                                                $count = $woocommerce->cart->cart_contents_count;
	                                            }else{
	                                                $count = "0";
	                                            }
	                                            echo '<button type="button" class="simple-icon sideMenuToggler"><i class="fa-sharp fa-regular fa-bag-shopping"></i> <span class="badge">'.esc_html( $count ).'</span></button>';
	                                        }
		                                }
		                                if(!empty( $settings['button_text'])){
			                                echo '<a href="'.esc_url($settings['button_url']['url']).'" class="th-btn">'.wp_kses_post($settings['button_text']).'</a>';
			                            }
		                            echo '</div>';
		                        echo '</div>';
		                    echo '</div>';
		                echo '</div>';
		            echo '</div>';
		        echo '</div>';
		    echo '</header>';
		}elseif( $settings['layout_style'] == '4' ){
			echo '<header class="th-header header-layout4 header-layout-control">';
		        echo '<div class="sticky-wrapper">';
		            echo '<!-- Main Menu Area -->';
		            echo '<div class="menu-area">';
		                echo '<div class="th-container">';
		                    echo '<div class="row align-items-center justify-content-between">';
		                        echo '<div class="col-auto">';
		                            echo '<div class="header-logo">';
		                                echo '<a href="'.esc_url( home_url( '/' ) ).'">';
											echo kars_img_tag( array(
												'url'   => esc_url( $settings['logo_image']['url'] ),
											));
										echo '</a>';
		                            echo '</div>';
		                        echo '</div>';
		                        echo '<div class="col-auto">';
		                            echo '<nav class="main-menu sapace-left d-none d-lg-inline-block '.esc_attr($menu_icon).'">';
		                                if( ! empty( $settings['kars_menu_select'] ) ){
											wp_nav_menu( $args );
										}
		                                
		                            echo '</nav>';
		                            echo '<button type="button" class="th-menu-toggle d-block d-lg-none"><i class="far fa-bars"></i></button>';
		                        echo '</div>';
		                        echo '<div class="col-auto d-none d-xl-block">';
		                            echo '<div class="header-button">';
		                            	if( ! empty( $settings['show_search'] ) ){
		                                    echo '<button type="button" class="simple-icon searchBoxToggler"><i class="far fa-search"></i></button>';
		                                }
		                                if( ! empty( $settings['show_cart'] ) ){
		                                	if( class_exists( 'woocommerce' ) ){
	                                            global $woocommerce;
	                                            if( ! empty( $woocommerce->cart->cart_contents_count ) ){
	                                                $count = $woocommerce->cart->cart_contents_count;
	                                            }else{
	                                                $count = "0";
	                                            }
	                                            echo '<button type="button" class="simple-icon sideMenuToggler"><i class="fa-sharp fa-regular fa-bag-shopping"></i> <span class="badge">'.esc_html( $count ).'</span></button>';
	                                        }
		                                }
		                                if(!empty( $settings['button_text'])){
			                                echo '<a href="'.esc_url($settings['button_url']['url']).'" class="th-btn pill">'.wp_kses_post($settings['button_text']).'</a>';
			                            }
		                           echo ' </div>';
		                        echo '</div>';
		                    echo '</div>';
		                echo '</div>';
		            echo '</div>';
		       echo ' </div>';
		    echo '</header>';
		}else{
			echo '<header class="th-header header-layout5 header-layout-control">';
		        echo '<div class="container-wrapper">';
		            echo '<div class="sticky-wrapper">';
		                echo '<!-- Main Menu Area -->';
		                echo '<div class="menu-area">';
		                    echo '<div class="container-fluid p-0">';
		                        echo '<div class="row align-items-center justify-content-between">';
		                            echo '<div class="col-auto">';
		                                echo '<div class="header-left-wrapper">';
		                                    echo '<div class="header-logo">';
		                                        echo '<a href="'.esc_url( home_url( '/' ) ).'">';
													echo kars_img_tag( array(
														'url'   => esc_url( $settings['logo_image']['url'] ),
													));
												echo '</a>';
		                                    echo '</div>';
		                                echo '</div>';
		                            echo '</div>';
		                            echo '<div class="col-auto">';
		                                echo '<nav class="main-menu d-none d-lg-inline-block '.esc_attr($menu_icon).'">';
		                                    if( ! empty( $settings['kars_menu_select'] ) ){
												wp_nav_menu( $args );
											}
		                                    
		                                echo '</nav>';
		                                echo '<button type="button" class="th-menu-toggle d-block d-lg-none"><i class="far fa-bars"></i></button>';
		                            echo '</div>';
		                            echo '<div class="col-auto d-none d-xl-block">';
		                                echo '<div class="header-button">';
		                                	if( ! empty( $settings['show_search'] ) ){
			                                    echo '<button type="button" class="simple-icon searchBoxToggler"><i class="far fa-search"></i></button>';
			                                }
			                                if( ! empty( $settings['show_cart'] ) ){
			                                	if( class_exists( 'woocommerce' ) ){
		                                            global $woocommerce;
		                                            if( ! empty( $woocommerce->cart->cart_contents_count ) ){
		                                                $count = $woocommerce->cart->cart_contents_count;
		                                            }else{
		                                                $count = "0";
		                                            }
		                                            echo '<button type="button" class="simple-icon sideMenuToggler"><i class="fa-sharp fa-regular fa-bag-shopping"></i> <span class="badge">'.esc_html( $count ).'</span></button>';
		                                        }
			                                }
			                                if(!empty( $settings['button_text'])){
				                                echo '<a href="'.esc_url($settings['button_url']['url']).'" class="th-btn pill">'.wp_kses_post($settings['button_text']).'</a>';
				                            }
		                                echo '</div>';
		                            echo '</div>';
		                        echo '</div>';
		                    echo '</div>';
		                echo '</div>';
		            echo '</div>';
		        echo '</div>';
		    echo '</header>';
		}
	}
}