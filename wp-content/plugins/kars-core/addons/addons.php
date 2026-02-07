<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Main Kars Core Class
 *
 * The main class that initiates and runs the plugin.
 *
 * @since 1.0.0
 */

final class Kars_Extension {

	/**
	 * Plugin Version
	 *
	 * @since 1.0.0
	 *
	 * @var string The plugin version.
	 */
	const VERSION = '1.0.0';

	/**
	 * Minimum Elementor Version
	 *
	 * @since 1.0.0
	 *
	 * @var string Minimum Elementor version required to run the plugin.
	 */

	const MINIMUM_ELEMENTOR_VERSION = '2.0.0';

	/**
	 * Minimum PHP Version
	 *
	 * @since 1.0.0
	 *
	 * @var string Minimum PHP version required to run the plugin.
	 */
	const MINIMUM_PHP_VERSION = '7.0';


	/**
	 * Instance
	 *
	 * @since 1.0.0
	 *
	 * @access private
	 * @static
	 *
	 * @var Elementor_Test_Extension The single instance of the class.
	 */

	private static $_instance = null;

	/**
	 * Instance
	 *
	 * Ensures only one instance of the class is loaded or can be loaded.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 * @static
	 *
	 * @return Elementor_Test_Extension An instance of the class.
	 */
	public static function instance() {

		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}
		return self::$_instance;

	}

	/**
	 * Constructor
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 */
	public function __construct() {
		add_action( 'plugins_loaded', [ $this, 'init' ] );
	}

	/**
	 * Initialize the plugin
	 *
	 * Load the plugin only after Elementor (and other plugins) are loaded.
	 * Checks for basic plugin requirements, if one check fail don't continue,
	 * if all check have passed load the files required to run the plugin.
	 *
	 * Fired by `plugins_loaded` action hook.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 */
	public function init() {

		// Check if Elementor installed and activated

		if ( ! did_action( 'elementor/loaded' ) ) {
			add_action( 'admin_notices', [ $this, 'admin_notice_missing_main_plugin' ] );
			return;
		}

		// Check for required Elementor version

		if ( ! version_compare( ELEMENTOR_VERSION, self::MINIMUM_ELEMENTOR_VERSION, '>=' ) ) {
			add_action( 'admin_notices', [ $this, 'admin_notice_minimum_elementor_version' ] );
			return;
		}

		// Check for required PHP version

		if ( version_compare( PHP_VERSION, self::MINIMUM_PHP_VERSION, '<' ) ) {
			add_action( 'admin_notices', [ $this, 'admin_notice_minimum_php_version' ] );
			return;
		}


		// Add Plugin actions

		add_action( 'elementor/widgets/register', [ $this, 'init_widgets' ] );


        // Register widget scripts

		add_action( 'elementor/frontend/after_enqueue_scripts', [ $this, 'widget_scripts' ]);


		// Specific Register widget scripts

		// add_action( 'elementor/frontend/after_register_scripts', [ $this, 'kars_regsiter_widget_scripts' ] );
		// add_action( 'elementor/frontend/before_register_scripts', [ $this, 'kars_regsiter_widget_scripts' ] );


        // category register

		add_action( 'elementor/elements/categories_registered',[ $this, 'kars_elementor_widget_categories' ] );
	}

	/**
	 * Admin notice
	 *
	 * Warning when the site doesn't have Elementor installed or activated.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 */
	public function admin_notice_missing_main_plugin() {

		if ( isset( $_GET['activate'] ) ) unset( $_GET['activate'] );

		$message = sprintf(
			/* translators: 1: Plugin name 2: Elementor */
			esc_html__( '"%1$s" requires "%2$s" to be installed and activated.', 'kars' ),
			'<strong>' . esc_html__( 'Kars Core', 'kars' ) . '</strong>',
			'<strong>' . esc_html__( 'Elementor', 'kars' ) . '</strong>'
		);

		printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message );
	}

	/**
	 * Admin notice
	 *
	 * Warning when the site doesn't have a minimum required Elementor version.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 */
	public function admin_notice_minimum_elementor_version() {

		if ( isset( $_GET['activate'] ) ) unset( $_GET['activate'] );

		$message = sprintf(
			/* translators: 1: Plugin name 2: Elementor 3: Required Elementor version */

			esc_html__( '"%1$s" requires "%2$s" version %3$s or greater.', 'kars' ),
			'<strong>' . esc_html__( 'Kars Core', 'kars' ) . '</strong>',
			'<strong>' . esc_html__( 'Elementor', 'kars' ) . '</strong>',
			 self::MINIMUM_ELEMENTOR_VERSION
		);

		printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message );
	}
	/**
	 * Admin notice
	 *
	 * Warning when the site doesn't have a minimum required PHP version.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 */
	public function admin_notice_minimum_php_version() {

		if ( isset( $_GET['activate'] ) ) unset( $_GET['activate'] );

		$message = sprintf(

			/* translators: 1: Plugin name 2: PHP 3: Required PHP version */
			esc_html__( '"%1$s" requires "%2$s" version %3$s or greater.', 'kars' ),
			'<strong>' . esc_html__( 'Kars Core', 'kars' ) . '</strong>',
			'<strong>' . esc_html__( 'PHP', 'kars' ) . '</strong>',
			 self::MINIMUM_PHP_VERSION
		);

		printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message );
	}

	/**
	 * Init Widgets
	 *
	 * Include widgets files and register them
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 */

	public function init_widgets() {

		$widget_register = \Elementor\Plugin::instance()->widgets_manager;

		// Header Include file & Widget Register
		require_once( KARS_ADDONS . '/header/header.php' );
		require_once( KARS_ADDONS . '/header/kars-megamenu.php' );

		$widget_register->register ( new \Kars_Header() );
		$widget_register->register ( new \Kars_Megamenu() );


		// Include All Widget Files
		foreach($this->Kars_Include_File() as $widget_file_name){
			require_once( KARS_ADDONS . '/widgets/kars-'."$widget_file_name".'.php' );
		}
		// All Widget Register
		foreach($this->Kars_Register_File() as $name){
			$widget_register->register ( $name );
		}
		
	}

	public function Kars_Include_File(){
		return [
			'section-title', 
			'brand', 
			'product-cat', 
			'cart', 
			'features', 
			'images', 
			'button', 
			'video', 
			'animated-shape', 
			'faq', 
			'ratting', 
			'marquee', 
			'counterup', 
			'category', 
			'countdown', 
			'project', 
			'testimonials', 
			'team', 
			'price', 
			'single-listing-title', 
			'single-listing-features', 
			'single-listing-facilites', 
			'single-listing-video', 
			'single-listing-action', 
			'single-listing-images', 
			'listing-filter', 
			'listing-slider', 
			'banner', 
			'product', 
			'gallery', 
			'service-tab', 
			'blog', 
			'product2', 
			'calculator', 
			'contact-form', 
			'download', 
			'teaminfo', 
			'faq2', 
			'contactinfo', 
			'footer-about', 
			'menuselect', 
			'custom', 
			// 'test', 
			// 'listing-grid', 
			// 'listing-features', 
			// 'listing-floorplan', 
			// 'listing-video', 


		];
	}

	public function Kars_Register_File(){
		return [
			

			// new \Kars_Service(),
			// new \kars_Slider_Image(),
			// new \kars_Project(),
			// new \Kars_Team_info(),
			// new \kars_CustoM_Listing(),
			new \Kars_Section_Title(),
			new \kars_Brand_Logo(),
			new \Kars_Category(),
			new \Kars_Cart(),
			new \Kars_Features(),
			new \Kars_Image(),
			new \kars_Button(),
			new \kars_Video(),
			new \kars_Animated_Shape(),
			new \kars_Faq(),
			new \kars_Info_Box(),
			new \Kars_Marquee(),
			new \kars_Counterup(),
			new \kars_Car_Category(),
			new \Kars_Countdown(),
			new \kars_Project(),
			new \kars_Testimonial(),
			new \kars_Team(),
			new \Kars_Price(),
			new \kars_Single_Title(),
			new \kars_Single_Feature(),
			new \kars_Single_Facilites(),
			new \Kars_Listing_Video(),
			new \kars_Single_quick_info(),
			new \kars_Single_Listing_images(),
			new \kars_Listing_Filter(),
			new \kars_Listing_Slider(),
			new \Kars_Banner(),
			new \kars_Product_Filter(),
			new \Kars_Gallery(),
			new \Kars_Services(),
			new \kars_Blog(),
			new \kars_Product_Filter2(),
			new \Kars_Loan_Calculator(),
			new \kars_Contact_Form(),
			new \Kars_Download(),
			new \kars_Team_info(),
			new \kars_Faq2(),
			new \Kars_Contact_Info(),
			new \Kars_Footer_About(),
			new \Kars_Menu(),
			new \Directorist_Single_Listing_Widget(),
			// new \Directorist_Single_Listing_Widget111(),
			// new \kars_Listing_Grid(),

		];
	}

    public function widget_scripts() {

        // wp_enqueue_script(
        //     'kars-frontend-script',
        //     KARS_PLUGDIRURI . 'assets/js/kars-frontend.js',
        //     array('jquery'),
        //     false,
        //     true
		// );

	}


    function kars_elementor_widget_categories( $elements_manager ) {

        $elements_manager->add_category(
            'kars',
            [
                'title' => __( 'Kars', 'kars' ),
                'icon' 	=> 'fa fa-plug',
            ]
        );
        $elements_manager->add_category(
            'kars_listing',
            [
                'title' => __( 'Kars Listing', 'kars' ),
                'icon' 	=> 'fa fa-plug',
            ]
        );

        $elements_manager->add_category(
            'kars_footer_elements',
            [
                'title' => __( 'Kars Footer Elements', 'kars' ),
                'icon' 	=> 'fa fa-plug',
            ]
		);

		$elements_manager->add_category(
            'kars_header_elements',
            [
                'title' => __( 'Kars Header Elements', 'kars' ),
                'icon' 	=> 'fa fa-plug',
            ]
        );
	}
}

Kars_Extension::instance();