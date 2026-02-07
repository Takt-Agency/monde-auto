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
class kars_Product_Filter2 extends Widget_Base{

	public function get_name() {
		return 'karseproductfilter.';
	}
	public function get_title() {
		return esc_html__( 'kARS Product', 'kars' );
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
				'label'		=> esc_html__( 'Product','kars' ),
				'tab'		=> Controls_Manager::TAB_CONTENT,
			]
		);

		kars_select_field( $this, 'layout_style', 'Layout Style', [ 'Style One'] );


		kars_media_fields( $this, 'bg', 'Background Image', ['1'] );
		kars_media_fields( $this, 'thumb', 'Thumb Image', ['1'] );
		kars_media_fields( $this, 'icon', 'Icon Image', ['1'] );

		kars_general_fields($this, 'btn_text', 'Button Text', 'TEXT', 'Shop Now', ['1']);
		kars_general_fields($this, 'btn_url', 'Button URL', 'TEXT', '#', ['1']);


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
		

        kars_common2_style_fields( $this, '001', 'Product Title', '{{WRAPPER}} h5', ['1'], '--white-color' );
        kars_common_style_fields( $this, '002', 'Product Price', '{{WRAPPER}} .feature-single-card span', ['1'],'--white-color' );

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

			$bg = $settings['bg']['url'] ? $settings['bg']['url'] : '#';

			echo '<section class="feature-sec-6 space" data-bg-src="'.esc_url( $bg ).'">';
		        echo '<div class="container">';
		            echo '<div class="row">';
		                echo '<div class="col-xl-12">';
		                    echo '<div class="feature-img">';
		                    	if(!empty( $settings['thumb']['url'] )){
			                        echo kars_img_tag( array(
										'url'   => esc_url( $settings['thumb']['url'] ),
									));
			                    }
		                        echo '<div class="features-6-top-ad-to-cat-wrap">';
		                        	if(!empty( $settings['icon']['url'] )){
			                            echo '<div class="icon moving">';
			                                echo kars_img_tag( array(
												'url'   => esc_url( $settings['icon']['url'] ),
											));
			                            echo '</div>';
			                        }
			                        if(!empty( $settings['btn_text'] )){
			                            echo '<div class="features-6-btn-wrap">';
			                                echo '<a href="'.esc_url( $settings['btn_url'] ).'" class="th-btn sm pill"> <i class="fa-regular fa-cart-circle-exclamation"></i> '.esc_html( $settings['btn_text'] ).'</a>';
			                            echo '</div>';
			                        }
		                        echo '</div>';
		                    echo '</div>';
		                echo '</div>';
		            echo '</div>';
		            echo '<div class="row gy-4">';


		            	global $product;
		            	global $post;

		                while( $prods->have_posts() ) { 
		                    $prods->the_post();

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

			                echo '<div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 feature-card-6">';
			                    echo '<div class="feature-single-card">';
			                        echo '<div class="feature-card-img">';
			                            if ( has_post_thumbnail() ) {
				                            the_post_thumbnail( $image_resolution );
				                        }
			                        echo '</div>';
			                        echo '<div class="features-mask-img" data-mask-src="'.KARS_PLUGDIRURI . 'assets/img/featured-sec-6-item-bg.png">';
			                            echo '<h5><a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a></h5>';
			                            echo woocommerce_template_loop_price();
			                        echo '</div>';
			                        woocommerce_template_loop_add_to_cart2();
			                    echo '</div>';
			                echo '</div>';
			            } wp_reset_postdata();
		            echo '</div>';
		        echo '</div>';
		    echo '</section>';
		}
	}
}