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
 * Product Filter Widget
 *
 */
class kars_Product_Filter extends Widget_Base{

	public function get_name() {
		return 'karseproductfilter';
	}
	public function get_title() {
		return esc_html__( 'Product Filter', 'kars' );
	}
	public function get_icon() {
		return 'th-icon';
    }
	public function get_categories() {
		return [ 'kars' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'product_content',
			[
				'label'		=> esc_html__( 'Product Filter','kars' ),
				'tab'		=> Controls_Manager::TAB_CONTENT,
			]
		);

		kars_select_field( $this, 'layout_style', 'Layout Style', [ 'Style One', 'Style Two', 'Style Three', 'Style Four' ] );


		$this->add_control(
			'product_count',
			[
				'label' 		=> __( 'Product Count', 'kars' ),
				'type' 			=> Controls_Manager::NUMBER,
				'min' 			=> 1,
				'max' 			=> 50,
				'step' 			=> 1,
				'default' 		=> 6,
			]
		);
        $this->add_control(
            'order',
            [
                'label'   => __( 'Order', 'kars' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'DESC',
                'options' => [
                    'ASC'  => __( 'Ascending', 'kars' ),
                    'DESC' => __( 'Descending', 'kars' ),
                ],
            ]
        );
        $this->add_control(
            'orderby',
            [
                'label'   => __( 'Order By', 'kars' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'date',
                'options' => [
                    'title'        => __( 'Title', 'kars' ),
                    'date'         => __( 'Date', 'kars' ),
                    'ID'           => __( 'ID', 'kars' ),
                    'modified'     => __( 'Modified', 'kars' ),
                    'rand'         => __( 'Random', 'kars' ),
                ],
            ]
        );
        $this->add_control(
            'product_cats',
            [
                'label'       => __( 'Product Categories', 'kars' ),
                'type'        => \Elementor\Controls_Manager::SELECT2,
                'multiple'    => true,
                'label_block' => true,
                'options'     => $this->product_cats_get(),
            ]
        );
		$this->add_control(
			'show_all_text',
			[
				'label' 		=> __( 'Show All Text', 'kars' ),
				'type' 			=> Controls_Manager::TEXT,
				'default' 		=> __( 'All', 'kars' ),
			]
		);
		$this->add_control(
			'btn_text',
			[
				'label' 		=> __( 'Button Text', 'kars' ),
				'type' 			=> Controls_Manager::TEXT,
				'default' 		=> __( 'View Details ', 'kars' ),
			]
		);

		$this->add_control(
			'show_ratting',
			[
				'label' 		=> __( 'Show Ratting?', 'kars' ),
				'type' 			=> Controls_Manager::SWITCHER,
				'label_on' 		=> __( 'Show', 'kars' ),
				'label_off' 	=> __( 'Hide', 'kars' ),
				'return_value' 	=> 'yes',
				'default' 		=> 'yes',
				'condition'	=> ['layout_style' => ['3','4']]
			]
		);

        // Get all registered image sizes
        $image_sizes = get_intermediate_image_sizes(); 
        $options = [];
        foreach ( $image_sizes as $size ) {
            $options[ $size ] = ucfirst( str_replace( '_', ' ', $size ) );
        }

        $this->add_control(
            'image_resolution',
            [
                'label'       => __( 'Image Resolution', 'kars' ),
                'type'        => \Elementor\Controls_Manager::SELECT,
                'default'     => 'thumbnail',
                'options'     => $options,
            ]
        );

        $this->end_controls_section();


      

        //---------------------------------------
			//Style Section Start
		//---------------------------------------

		
		//------Button Style-------
		

        kars_common2_style_fields( $this, '001', 'Product Title', '{{WRAPPER}} .product-title', ['1', '2','3','4'], '--title-color' );
        kars_common_style_fields( $this, '002', 'Product Price', '{{WRAPPER}} .feature-list-2__price', ['1', '2','3','4'],'--theme-color' );
        kars_common_style_fields( $this, '003', 'Product Label', '{{WRAPPER}} .features li .content .title', ['1', '2','3','4'] );
        kars_common_style_fields( $this, '004', 'Product Meta', '{{WRAPPER}} .features li .content p', ['1', '2','3','4'] );


        kars_button_style_fields($this, '10', 'Button Styling', '{{WRAPPER}} .th_btn', ['1', '2','3','4' ]); 

	}

	protected function product_cats_get() {
        $terms = get_terms( array( 'taxonomy' => 'product_cat' ) );
        $term_array = array();
        if ( ! empty( $terms ) && ! is_wp_error( $terms ) ){
            foreach ( $terms as $term ) {
                $term_array[$term->slug] = $term->name;
            }
        }

        return $term_array;
    }

    protected function product_tags_get() {
        $terms = get_terms( array( 'taxonomy' => 'product_tag' ) );
        $term_array = array();
    
        if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
            foreach ( $terms as $term ) {
                $term_array[$term->slug] = $term->name;
            }
        }
    
        return $term_array;
    }
 
 
	protected function render() {

        $settings = $this->get_settings_for_display(); 

        // Default query arguments
        $args = array(
            'post_type'      => 'product',
            'posts_per_page' => esc_attr($settings['product_count']),
            'order'          => $settings['order'],
            'orderby'        => $settings['orderby'],
        );

        // Initialize arrays for tax_query and meta_query
        $tax_query = array();
        $meta_query = array();

        if( ! empty( $settings['product_cats'] ) ) {
            $args['tax_query'] = array(
                array(
                    'taxonomy' => 'product_cat',
                    'field'    => 'slug',
                    'terms'    => $settings['product_cats'],
                ),
            );
        }

        // Execute the query
        $prods = new WP_Query($args);

        

        // Get the dynamic image resolution setting
        $image_resolution = !empty($settings['image_resolution']) ? $settings['image_resolution'] : 'kars-shop-small-image';

        
		if( $settings['layout_style'] == '1' ){
			echo '<div class="col-lg-12">';
	            echo '<div class="filter-menu style-2 indicator-active filter-menu-active mt-2 justify-content-center">';
	                if( ! empty( $settings['show_all_text'] ) ){
						echo '<button data-filter="*" class="th-btn tab-btn active" type="button">'.esc_html( $settings['show_all_text'] ).'</button>';
					}
	                // Check if the product categories are set in the settings.
	                if ( ! empty( $settings['product_cats'] ) && is_array( $settings['product_cats'] ) ) {
	                    // Loop through each selected category to create filter buttons.
	                    foreach ( $settings['product_cats'] as $category_slug ) {
	                        $category = get_term_by( 'slug', $category_slug, 'product_cat' );
	                        if ( ! is_wp_error( $category ) && $category ) {
	                            // Output the category filter button using the category name and slug.
	                            echo '<button data-filter=".' . esc_attr( $category->slug ) . '" class="th-btn tab-btn" type="button">' . esc_html( $category->name ) . '</button>';
	                        }
	                    }
	                }
	            echo '</div>';
            echo '</div>';
            
                    
            echo '<div class="row gy-30 justify-content-center filter-active">';
            	global $product;
            	global $post;

                while( $prods->have_posts() ) { 
                    $prods->the_post();

                    

                     $features = get_post_meta($post->ID, '_product_features', true);


                    if ( ! is_a( $product, 'WC_Product' ) ) {
                        $product = wc_get_product( get_the_ID() );
                    } 
            
                    $availability = $product->get_availability();
                    $count = $product->get_review_count();
                    $product_categories = get_the_terms( get_the_ID(), 'product_cat' );
                    $first_category_name = $product_categories[0]->name;
                    $first_category_url = get_term_link( $product_categories[0] );
                    $review = ( $count == 1 ) ? 'Review' : 'Reviews';

                        // Get the product categories associated with the current product.
                        $product_cats = get_the_terms( get_the_ID(), 'product_cat' );
                        $cat_slugs = '';

                        if ( ! empty( $product_cats ) && ! is_wp_error( $product_cats ) ) {
                            // Collect all category slugs for this product, separated by a space.
                            foreach ( $product_cats as $product_cat ) {
                                $cat_slugs .= ' ' . esc_attr( $product_cat->slug );
                            }
                        }

                    echo '<div class="col-xl-4 col-lg-6 col-md-6 filter-item' . $cat_slugs . '">';

	                    echo '<div class="feature-list-2">';
	                        echo '<div class="feature-list-2__top">';
	                            echo '<div class="feature-list-2__title">';
	                            	echo '<h3 class="product-title"><a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a></h3>';
	                            echo '</div>';
	                            echo '<div class="feature-list-2__price">';
	                                echo '<h6 class="box-title">';
	                                	echo woocommerce_template_loop_price();
	                                echo '</h6>';
	                            echo '</div>';
	                        echo '</div>';
	                        echo '<div class="feature-list-2__thumb">';
	                        	if ( has_post_thumbnail() ) {
		                            the_post_thumbnail( $image_resolution );
		                        }
	                            echo '<div class="actions">';
	                                if ( class_exists( 'WPCleverWoosw' ) ) { 
                                        echo do_shortcode( '[woosw]' );
                                    }
                                    // Cart Button
                                    woocommerce_template_loop_add_to_cart();
                                    // Quick View Button
                                    if ( class_exists( 'WPCleverWoosq' ) ) {
                                        echo do_shortcode( '[woosq]' );
                                    }
                                    // Compare Button
                                    if ( class_exists( 'WPCleverWoosc' ) ) {
                                        echo do_shortcode( '[woosc]' );
                                    }
	                            echo '</div>';
	                        echo '</div>';
	                        echo '<div class="feature-list-2__feature-wrap">';
	                        	if (!empty($features)) {
		                            echo '<ul class="features">';
	                                	foreach ($features as $feature) {
			                                echo '<li>';
			                                	if (!empty($feature['image'])) {
				                                    echo '<div class="icon"><img src="' . esc_url(wp_get_attachment_url($feature['image'])) . '" alt="icon"></div>';
				                                }
			                                    echo '<div class="content">';
			                                    	if (!empty($feature['value'])) {
				                                        echo '<h5 class="title">' . esc_html($feature['value']) . '</h5>';
				                                    }
				                                    if (!empty($feature['label'])) {
				                                        echo '<p>' . esc_html($feature['label']) . '</p>';
				                                    }
			                                    echo '</div>';
			                                echo '</li>';
			                            } 
		                            echo '</ul>';
		                        }
	                        echo '</div>';

	                        echo '<div class="feature-list-2__bottom text-center">';
	                            echo '<a href="' . esc_url( get_permalink() ) . '" class="th-btn th_btn sm style3 radius ">' . esc_html($settings['btn_text']) . '<i class="fas fa-arrow-up-right"></i></a>';
	                        echo '</div>';
	                    echo '</div>';
                    echo '</div>';
                } wp_reset_postdata();
            echo '</div>';
		}elseif( $settings['layout_style'] == '2' ){
			echo '<div class="row">';
                echo '<div class="slider-area best-price-car-content-slider-area trending-bike">';
                    echo '<div class="swiper th-slider has-shadow " id="popularListint2" data-slider-options=\'{"centeredSlides":false,"loop":true,"breakpoints":{"0":{"slidesPerView":1},"576":{"slidesPerView":"1"},"768":{"slidesPerView":"2"},"992":{"slidesPerView":"2"},"1200":{"slidesPerView":"3"}},"autoHeight":"true"}\'>';
                        	
                    	echo '<div class="swiper-wrapper">';
	                        global $product;
			            	global $post;

			                while( $prods->have_posts() ) { 
			                    $prods->the_post();

			                    

			                    $features = get_post_meta($post->ID, '_product_features', true);


			                    if ( ! is_a( $product, 'WC_Product' ) ) {
			                        $product = wc_get_product( get_the_ID() );
			                    } 
			            
			                    $availability = $product->get_availability();
			                    $count = $product->get_review_count();
			                    $product_categories = get_the_terms( get_the_ID(), 'product_cat' );
			                    $first_category_name = $product_categories[0]->name;
			                    $first_category_url = get_term_link( $product_categories[0] );
			                    $review = ( $count == 1 ) ? 'Review' : 'Reviews';

			                        // Get the product categories associated with the current product.
			                        $product_cats = get_the_terms( get_the_ID(), 'product_cat' );
			                        $cat_slugs = '';

			                        if ( ! empty( $product_cats ) && ! is_wp_error( $product_cats ) ) {
			                            // Collect all category slugs for this product, separated by a space.
			                            foreach ( $product_cats as $product_cat ) {
			                                $cat_slugs .= ' ' . esc_attr( $product_cat->slug );
			                            }
			                        }

			                    echo '<div class="swiper-slide">';

				                    echo '<div class="feature-list-2 popular-listing trending-bike">';
				                        echo '<div class="feature-list-2__top">';
				                            echo '<div class="feature-list-2__title">';
				                            	echo '<h3 class="product-title"><a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a></h3>';
				                            echo '</div>';
				                            echo '<div class="feature-list-2__price">';
				                            	echo '<h6 class="box-title">';
				                                	echo woocommerce_template_loop_price();
				                                echo '</h6>';
				                            echo '</div>';
				                        echo '</div>';
				                        echo '<div class="feature-list-2__thumb">';
				                        	if ( has_post_thumbnail() ) {
					                            the_post_thumbnail( $image_resolution );
					                        }
				                            echo '<div class="actions">';
				                                if ( class_exists( 'WPCleverWoosw' ) ) { 
			                                        echo do_shortcode( '[woosw]' );
			                                    }
			                                    // Cart Button
			                                    woocommerce_template_loop_add_to_cart();
			                                    // Quick View Button
			                                    if ( class_exists( 'WPCleverWoosq' ) ) {
			                                        echo do_shortcode( '[woosq]' );
			                                    }
			                                    // Compare Button
			                                    if ( class_exists( 'WPCleverWoosc' ) ) {
			                                        echo do_shortcode( '[woosc]' );
			                                    }
				                            echo '</div>';
				                        echo '</div>';
				                        echo '<div class="feature-list-2__feature-wrap">';
				                        	if (!empty($features)) {
					                            echo '<ul class="features">';
				                                	foreach ($features as $feature) {
						                                echo '<li>';
						                                	if (!empty($feature['image'])) {
							                                    echo '<div class="icon"><img src="' . esc_url(wp_get_attachment_url($feature['image'])) . '" alt="icon"></div>';
							                                }
						                                    echo '<div class="content">';
						                                    	if (!empty($feature['value'])) {
							                                        echo '<h5 class="title">' . esc_html($feature['value']) . '</h5>';
							                                    }
							                                    if (!empty($feature['label'])) {
							                                        echo '<p>' . esc_html($feature['label']) . '</p>';
							                                    }
						                                    echo '</div>';
						                                echo '</li>';
						                            } 
					                            echo '</ul>';
					                        }
				                        echo '</div>';

				                        echo '<div class="feature-list-2__bottom text-center">';
				                            echo '<a href="' . esc_url( get_permalink() ) . '" class="th-btn th_btn sm style3 radius ">' . esc_html($settings['btn_text']) . '<i class="fas fa-arrow-up-right"></i></a>';
				                        echo '</div>';
				                    echo '</div>';
			                    echo '</div>';
			                }  wp_reset_postdata();
	                    echo '</div>';
                    echo '</div>';
                    echo '<button data-slider-prev="#popularListint2" class="slider-arrow slider-prev show-all style-2"><i class="far fa-arrow-left"></i></button>';
                    echo '<button data-slider-next="#popularListint2" class="slider-arrow slider-next show-all style-2"><i class="far fa-arrow-right"></i></button>';
                echo '</div>';
            echo '</div>';
		}elseif( $settings['layout_style'] == '3' ){
			echo '<div class="col-lg-12">';
	            echo '<div class="filter-menu style-2 indicator-active filter-menu-active mt-2 justify-content-center">';
	                if( ! empty( $settings['show_all_text'] ) ){
						echo '<button data-filter="*" class="th-btn tab-btn active" type="button">'.esc_html( $settings['show_all_text'] ).'</button>';
					}
	                // Check if the product categories are set in the settings.
	                if ( ! empty( $settings['product_cats'] ) && is_array( $settings['product_cats'] ) ) {
	                    // Loop through each selected category to create filter buttons.
	                    foreach ( $settings['product_cats'] as $category_slug ) {
	                        $category = get_term_by( 'slug', $category_slug, 'product_cat' );
	                        if ( ! is_wp_error( $category ) && $category ) {
	                            // Output the category filter button using the category name and slug.
	                            echo '<button data-filter=".' . esc_attr( $category->slug ) . '" class="th-btn tab-btn" type="button">' . esc_html( $category->name ) . '</button>';
	                        }
	                    }
	                }
	            echo '</div>';
            echo '</div>';
            
                    
            echo '<div class="row gy-30 justify-content-center filter-active">';
            	global $product;
            	global $post;

                while( $prods->have_posts() ) { 
                    $prods->the_post();

                    $product = wc_get_product( get_the_ID() );

                    

                     $features = get_post_meta($post->ID, '_product_features', true);


                    if ( ! is_a( $product, 'WC_Product' ) ) {
                        $product = wc_get_product( get_the_ID() );
                    } 
            
                    $availability = $product->get_availability();
                    $count = $product->get_review_count();
                    $product_categories = get_the_terms( get_the_ID(), 'product_cat' );
                    $first_category_name = $product_categories[0]->name;
                    $first_category_url = get_term_link( $product_categories[0] );
                    $review = ( $count == 1 ) ? 'Review' : 'Reviews';

                        $product_cats = get_the_terms( get_the_ID(), 'product_cat' );
                        $cat_slugs = '';

                        if ( ! empty( $product_cats ) && ! is_wp_error( $product_cats ) ) {
                            foreach ( $product_cats as $product_cat ) {
                                $cat_slugs .= ' ' . esc_attr( $product_cat->slug );
                            }
                        }

                    echo '<div class="col-xl-4 col-lg-6 col-md-6 filter-item' . $cat_slugs . '">';

	                    echo '<div class="feature-list-2 style-2">';
	                        echo '<div class="feature-list-2__top">';
	                            echo '<div class="feature-list-2__title">';
	                            	echo '<h3 class="product-title"><a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a></h3>';
	                            echo '</div>';
	                            echo '<div class="feature-list-2__price">';
	                                echo '<h6 class="box-title">';
	                                	echo woocommerce_template_loop_price();
	                                echo '</h6>';
	                            echo '</div>';
	                        echo '</div>';
	                        echo '<div class="feature-list-2__thumb">';
	                        	if ( has_post_thumbnail() ) {
		                            the_post_thumbnail( $image_resolution );
		                        }
	                            echo '<div class="actions">';
	                                if ( class_exists( 'WPCleverWoosw' ) ) { 
                                        echo do_shortcode( '[woosw]' );
                                    }
                                    // Cart Button
                                    woocommerce_template_loop_add_to_cart();
                                    // Quick View Button
                                    if ( class_exists( 'WPCleverWoosq' ) ) {
                                        echo do_shortcode( '[woosq]' );
                                    }
                                    // Compare Button
                                    if ( class_exists( 'WPCleverWoosc' ) ) {
                                        echo do_shortcode( '[woosc]' );
                                    }
	                            echo '</div>';
	                        echo '</div>';
	                        echo '<div class="feature-list-2__feature-wrap">';
	                        	if (!empty($features)) {
		                            echo '<ul class="car-feature">';
	                                	foreach ($features as $feature) {
			                                echo '<li>';
			                                	if (!empty($feature['image'])) {
				                                    echo '<div class="icon"><img src="' . esc_url(wp_get_attachment_url($feature['image'])) . '" alt="icon"></div>';
				                                }
				                                if (!empty($feature['value'])) {
			                                        echo  esc_html($feature['value']);
			                                    }
			                                    
			                                echo '</li>';
			                            } 
		                            echo '</ul>';
		                        }
	                        echo '</div>';

	                        echo '<div class="feature-list-2__bottom">';

	                        	if( ! empty( $settings['show_ratting'] ) ){
		                        	echo '<div class="box-review">';
		                        		woocommerce_template_loop_rating();

		                        		$count = $product->get_review_count();

		                        		if($count == 1){
								            $review = ' Review';
								        }else{
								            $review = ' Reviews';
								        }

								        echo esc_html( $count . $review );

		                        	echo '</div>';
		                        }
	                            echo '<a href="' . esc_url( get_permalink() ) . '" class=" th_btn th-btn sm style3 pill">' . esc_html($settings['btn_text']) . '<i class="fas fa-arrow-up-right"></i></a>';
	                        echo '</div>';
	                    echo '</div>';
                    echo '</div>';
                } wp_reset_postdata();
            echo '</div>';
		}else{
			echo '<div class="container-fluid p-0">';
	            echo '<div class="swiper th-slider has-shadow gallery-1 cursor-hovered-area" id="gallerySlider1" data-slider-options=\'{"centeredSlides":true,"loop":true,"breakpoints":{"0":{"slidesPerView":1},"576":{"slidesPerView":"2"},"768":{"slidesPerView":"2"},"992":{"slidesPerView":"3"},"1200":{"slidesPerView":"4"},"1400":{"slidesPerView":"4"}}}\'>';
	                echo '<div class="swiper-wrapper">';


                      	global $product;
		            	global $post;

		                while( $prods->have_posts() ) { 
		                    $prods->the_post();

		                    $product = wc_get_product( get_the_ID() );

		                   
		                    $features = get_post_meta($post->ID, '_product_features', true);


		                    if ( ! is_a( $product, 'WC_Product' ) ) {
		                        $product = wc_get_product( get_the_ID() );
		                    } 
		            
		                    $availability = $product->get_availability();
		                    $count = $product->get_review_count();
		                    $product_categories = get_the_terms( get_the_ID(), 'product_cat' );
		                    $first_category_name = $product_categories[0]->name;
		                    $first_category_url = get_term_link( $product_categories[0] );
		                    $review = ( $count == 1 ) ? 'Review' : 'Reviews';

	                        $product_cats = get_the_terms( get_the_ID(), 'product_cat' );
	                        $cat_slugs = '';

	                        if ( ! empty( $product_cats ) && ! is_wp_error( $product_cats ) ) {
	                            foreach ( $product_cats as $product_cat ) {
	                                $cat_slugs .= ' ' . esc_attr( $product_cat->slug );
	                            }
	                        }
	                        echo '<div class="swiper-slide filter-item">';
			                    echo '<div class="feature-list-2 style-2 dark">';
			                        echo '<div class="feature-list-2__top">';
			                            echo '<div class="feature-list-2__title">';
			                            	echo '<h3 class="product-title"><a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a></h3>';
			                            echo '</div>';
			                            echo '<div class="feature-list-2__price">';
			                                echo '<h6 class="box-title">';
			                                	echo woocommerce_template_loop_price();
			                                echo '</h6>';
			                            echo '</div>';
			                        echo '</div>';
			                        echo '<div class="feature-list-2__thumb">';
			                        	if ( has_post_thumbnail() ) {
				                            the_post_thumbnail( $image_resolution );
				                        }
			                            echo '<div class="actions">';
			                                if ( class_exists( 'WPCleverWoosw' ) ) { 
		                                        echo do_shortcode( '[woosw]' );
		                                    }
		                                    // Cart Button
		                                    woocommerce_template_loop_add_to_cart();
		                                    // Quick View Button
		                                    if ( class_exists( 'WPCleverWoosq' ) ) {
		                                        echo do_shortcode( '[woosq]' );
		                                    }
		                                    // Compare Button
		                                    if ( class_exists( 'WPCleverWoosc' ) ) {
		                                        echo do_shortcode( '[woosc]' );
		                                    }
			                            echo '</div>';
			                        echo '</div>';
			                        echo '<div class="feature-list-2__feature-wrap">';
			                        	if (!empty($features)) {
				                            echo '<ul class="car-feature">';
			                                	foreach ($features as $feature) {
					                                echo '<li>';
					                                	if (!empty($feature['image'])) {
						                                    echo '<div class="icon"><img src="' . esc_url(wp_get_attachment_url($feature['image'])) . '" alt="icon"></div>';
						                                }
						                                if (!empty($feature['value'])) {
					                                        echo  esc_html($feature['value']);
					                                    }
					                                    
					                                echo '</li>';
					                            } 
				                            echo '</ul>';
				                        }
			                        echo '</div>';

			                        echo '<div class="feature-list-2__bottom">';

			                        	if( ! empty( $settings['show_ratting'] ) ){
				                        	echo '<div class="box-review">';
				                        		woocommerce_template_loop_rating();

				                        		$count = $product->get_review_count();

				                        		if($count == 1){
										            $review = ' Review';
										        }else{
										            $review = ' Reviews';
										        }

										        echo esc_html( $count . $review );

				                        	echo '</div>';
				                        }
			                            echo '<a href="' . esc_url( get_permalink() ) . '" class=" th_btn th-btn sm style3 pill">' . esc_html($settings['btn_text']) . '<i class="fas fa-arrow-up-right"></i></a>';
			                        echo '</div>';
			                    echo '</div>';
		                    echo '</div>';
		                    
		                } wp_reset_postdata();  
	                echo '</div>';
	            echo '</div>';
	        echo '</div>';
		}
	}
}