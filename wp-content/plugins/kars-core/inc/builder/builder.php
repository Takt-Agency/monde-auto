<?php
    /**
     * Class For Builder
     */
    class KarsBuilder{

        function __construct(){
            // register admin menus
        	add_action( 'admin_menu', [$this, 'register_settings_menus'] );

            // Custom Footer Builder With Post Type
			add_action( 'init',[ $this,'post_type' ],0 );

 		    add_action( 'elementor/frontend/after_enqueue_scripts', [ $this,'widget_scripts'] );

			add_filter( 'single_template', [ $this, 'load_canvas_template' ] );

            add_action( 'elementor/element/wp-page/document_settings/after_section_end', [ $this,'kars_add_elementor_page_settings_controls' ],10,2 );

		}

		public function widget_scripts( ) {
			wp_enqueue_script( 'kars-core',KARS_PLUGDIRURI.'assets/js/kars-core.js',array( 'jquery' ),'1.0',true );
		}


        public function kars_add_elementor_page_settings_controls( \Elementor\Core\DocumentTypes\Page $page ){

			$page->start_controls_section(
                'kars_header_option',
                [
                    'label'     => __( 'Header Option', 'kars' ),
                    'tab'       => \Elementor\Controls_Manager::TAB_SETTINGS,
                ]
            );


            $page->add_control(
                'kars_header_style',
                [
                    'label'     => __( 'Header Option', 'kars' ),
                    'type'      => \Elementor\Controls_Manager::SELECT,
                    'options'   => [
    					'prebuilt'             => __( 'Pre Built', 'kars' ),
    					'header_builder'       => __( 'Header Builder', 'kars' ),
    				],
                    'default'   => 'prebuilt',
                ]
			);

            $page->add_control(
                'kars_header_builder_option',
                [
                    'label'     => __( 'Header Name', 'kars' ),
                    'type'      => \Elementor\Controls_Manager::SELECT,
                    'options'   => $this->kars_header_choose_option(),
                    'condition' => [ 'kars_header_style' => 'header_builder'],
                    'default'	=> ''
                ]
            );

            $page->end_controls_section();

            $page->start_controls_section(
                'kars_footer_option',
                [
                    'label'     => __( 'Footer Option', 'kars' ),
                    'tab'       => \Elementor\Controls_Manager::TAB_SETTINGS,
                ]
            );
            $page->add_control(
    			'kars_footer_choice',
    			[
    				'label'         => __( 'Enable Footer?', 'kars' ),
    				'type'          => \Elementor\Controls_Manager::SWITCHER,
    				'label_on'      => __( 'Yes', 'kars' ),
    				'label_off'     => __( 'No', 'kars' ),
    				'return_value'  => 'yes',
    				'default'       => 'yes',
    			]
    		);
            $page->add_control(
                'kars_footer_style',
                [
                    'label'     => __( 'Footer Style', 'kars' ),
                    'type'      => \Elementor\Controls_Manager::SELECT,
                    'options'   => [
    					'prebuilt'             => __( 'Pre Built', 'kars' ),
    					'footer_builder'       => __( 'Footer Builder', 'kars' ),
    				],
                    'default'   => 'prebuilt',
                    'condition' => [ 'kars_footer_choice' => 'yes' ],
                ]
            );
            $page->add_control(
                'kars_footer_builder_option',
                [
                    'label'     => __( 'Footer Name', 'kars' ),
                    'type'      => \Elementor\Controls_Manager::SELECT,
                    'options'   => $this->kars_footer_build_choose_option(),
                    'condition' => [ 'kars_footer_style' => 'footer_builder','kars_footer_choice' => 'yes' ],
                    'default'	=> ''
                ]
            );

			$page->end_controls_section();

        }

		public function register_settings_menus(){
			add_menu_page(
				esc_html__( 'Kars Builder', 'kars' ),
            	esc_html__( 'Kars Builder', 'kars' ),
				'manage_options',
				'kars',
				[$this,'register_settings_contents__settings'],
				'dashicons-admin-site',
				2
			);

			add_submenu_page('kars', esc_html__('Footer Builder', 'kars'), esc_html__('Footer Builder', 'kars'), 'manage_options', 'edit.php?post_type=kars_footerbuild');
			add_submenu_page('kars', esc_html__('Header Builder', 'kars'), esc_html__('Header Builder', 'kars'), 'manage_options', 'edit.php?post_type=kars_header');
			add_submenu_page('kars', esc_html__('Tab Builder', 'kars'), esc_html__('Tab Builder', 'kars'), 'manage_options', 'edit.php?post_type=kars_tab_builder');
			add_submenu_page('kars', esc_html__('Megamenu', 'kars'), esc_html__('Megamenu', 'kars'), 'manage_options', 'edit.php?post_type=kars_megamenu');
		}

		// Callback Function
		public function register_settings_contents__settings(){
            echo '<h2>';
			    echo esc_html__( 'Welcome To Header , Footer  And Megamenu Builder Of This Theme','kars' );
            echo '</h2>';
		}

		public function post_type() {

			$labels = array(
				'name'               => __( 'Footer', 'kars' ),
				'singular_name'      => __( 'Footer', 'kars' ),
				'menu_name'          => __( 'Kars Footer Builder', 'kars' ),
				'name_admin_bar'     => __( 'Footer', 'kars' ),
				'add_new'            => __( 'Add New', 'kars' ),
				'add_new_item'       => __( 'Add New Footer', 'kars' ),
				'new_item'           => __( 'New Footer', 'kars' ),
				'edit_item'          => __( 'Edit Footer', 'kars' ),
				'view_item'          => __( 'View Footer', 'kars' ),
				'all_items'          => __( 'All Footer', 'kars' ),
				'search_items'       => __( 'Search Footer', 'kars' ),
				'parent_item_colon'  => __( 'Parent Footer:', 'kars' ),
				'not_found'          => __( 'No Footer found.', 'kars' ),
				'not_found_in_trash' => __( 'No Footer found in Trash.', 'kars' ),
			);

			$args = array(
				'labels'              => $labels,
				'public'              => true,
				'rewrite'             => false,
				'show_ui'             => true,
				'show_in_menu'        => false,
				'show_in_nav_menus'   => false,
				'exclude_from_search' => true,
				'capability_type'     => 'post',
				'hierarchical'        => false,
				'supports'            => array( 'title', 'elementor' ),
			);

			register_post_type( 'kars_footerbuild', $args );

			$labels = array(
				'name'               => __( 'Header', 'kars' ),
				'singular_name'      => __( 'Header', 'kars' ),
				'menu_name'          => __( 'Kars Header Builder', 'kars' ),
				'name_admin_bar'     => __( 'Header', 'kars' ),
				'add_new'            => __( 'Add New', 'kars' ),
				'add_new_item'       => __( 'Add New Header', 'kars' ),
				'new_item'           => __( 'New Header', 'kars' ),
				'edit_item'          => __( 'Edit Header', 'kars' ),
				'view_item'          => __( 'View Header', 'kars' ),
				'all_items'          => __( 'All Header', 'kars' ),
				'search_items'       => __( 'Search Header', 'kars' ),
				'parent_item_colon'  => __( 'Parent Header:', 'kars' ),
				'not_found'          => __( 'No Header found.', 'kars' ),
				'not_found_in_trash' => __( 'No Header found in Trash.', 'kars' ),
			);

			$args = array(
				'labels'              => $labels,
				'public'              => true,
				'rewrite'             => false,
				'show_ui'             => true,
				'show_in_menu'        => false,
				'show_in_nav_menus'   => false,
				'exclude_from_search' => true,
				'capability_type'     => 'post',
				'hierarchical'        => false,
				'supports'            => array( 'title', 'elementor' ),
			);

			register_post_type( 'kars_header', $args );

			$labels = array(
				'name'               => __( 'Tab Builder', 'kars' ),
				'singular_name'      => __( 'Tab Builder', 'kars' ),
				'menu_name'          => __( 'Gesund Tab Builder', 'kars' ),
				'name_admin_bar'     => __( 'Tab Builder', 'kars' ),
				'add_new'            => __( 'Add New', 'kars' ),
				'add_new_item'       => __( 'Add New Tab Builder', 'kars' ),
				'new_item'           => __( 'New Tab Builder', 'kars' ),
				'edit_item'          => __( 'Edit Tab Builder', 'kars' ),
				'view_item'          => __( 'View Tab Builder', 'kars' ),
				'all_items'          => __( 'All Tab Builder', 'kars' ),
				'search_items'       => __( 'Search Tab Builder', 'kars' ),
				'parent_item_colon'  => __( 'Parent Tab Builder:', 'kars' ),
				'not_found'          => __( 'No Tab Builder found.', 'kars' ),
				'not_found_in_trash' => __( 'No Tab Builder found in Trash.', 'kars' ),
			);

			$args = array(
				'labels'              => $labels,
				'public'              => true,
				'rewrite'             => false,
				'show_ui'             => true,
				'show_in_menu'        => false,
				'show_in_nav_menus'   => false,
				'exclude_from_search' => true,
				'capability_type'     => 'post',
				'hierarchical'        => false,
				'supports'            => array( 'title', 'elementor' ),
			);

			register_post_type( 'kars_tab_builder', $args );


			$labels = array(
				'name'               => __( 'Megamenu', 'kars' ),
				'singular_name'      => __( 'Megamenu', 'kars' ),
				'menu_name'          => __( 'Kars Megamenu', 'kars' ),
				'name_admin_bar'     => __( 'Megamenu', 'kars' ),
				'add_new'            => __( 'Add New', 'kars' ),
				'add_new_item'       => __( 'Add New Megamenu', 'kars' ),
				'new_item'           => __( 'New Megamenu', 'kars' ),
				'edit_item'          => __( 'Edit Megamenu', 'kars' ),
				'view_item'          => __( 'View Megamenu', 'kars' ),
				'all_items'          => __( 'All Megamenu', 'kars' ),
				'search_items'       => __( 'Search Megamenu', 'kars' ),
				'parent_item_colon'  => __( 'Parent Megamenu:', 'kars' ),
				'not_found'          => __( 'No Megamenu found.', 'kars' ),
				'not_found_in_trash' => __( 'No Megamenu found in Trash.', 'kars' ),
			);

			$args = array(
				'labels'              => $labels,
				'public'              => true,
				'rewrite'             => false,
				'show_ui'             => true,
				'show_in_menu'        => false,
				'show_in_nav_menus'   => false,
				'exclude_from_search' => true,
				'capability_type'     => 'post',
				'hierarchical'        => false,
				'supports'            => array( 'title', 'elementor' ),
			);

			register_post_type( 'kars_megamenu', $args );
		}

		function load_canvas_template( $single_template ) {

			global $post;

			if ( 'kars_footerbuild' == $post->post_type || 'kars_header' == $post->post_type || 'kars_tab_build' == $post->post_type || 'kars_megamenu' == $post->post_type ) {

				$elementor_2_0_canvas = ELEMENTOR_PATH . '/modules/page-templates/templates/canvas.php';

				if ( file_exists( $elementor_2_0_canvas ) ) {
					return $elementor_2_0_canvas;
				} else {
					return ELEMENTOR_PATH . '/includes/page-templates/canvas.php';
				}
			}

			return $single_template;
		}

        public function kars_footer_build_choose_option(){

			$kars_post_query = new WP_Query( array(
				'post_type'			=> 'kars_footerbuild',
				'posts_per_page'	    => -1,
			) );

			$kars_builder_post_title = array();
			$kars_builder_post_title[''] = __('Select a Footer','kars');

			while( $kars_post_query->have_posts() ) {
				$kars_post_query->the_post();
				$kars_builder_post_title[ get_the_ID() ] =  get_the_title();
			}
			wp_reset_postdata();

			return $kars_builder_post_title;

		}

		public function kars_header_choose_option(){

			$kars_post_query = new WP_Query( array(
				'post_type'			=> 'kars_header',
				'posts_per_page'	    => -1,
			) );

			$kars_builder_post_title = array();
			$kars_builder_post_title[''] = __('Select a Header','kars');

			while( $kars_post_query->have_posts() ) {
				$kars_post_query->the_post();
				$kars_builder_post_title[ get_the_ID() ] =  get_the_title();
			}
			wp_reset_postdata();

			return $kars_builder_post_title;

        }

    }

    $builder_execute = new KarsBuilder();