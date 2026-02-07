<?php
use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use \Directorist\Directorist_Single_Listing;
use \Directorist\Helper;


if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class Directorist_Single_Listing_Widget111 extends Widget_Base {

    public function get_name() {
        return 'ff11';
    }

    public function get_title() {
        return esc_html__( 'Test', 'your-textdomain' );
    }

    public function get_icon() {
        return 'eicon-post-content';
    }

    public function get_categories() {
        return [ 'general' ]; // Optional: add your own category
    }

    public function get_keywords() {
        return [ 'directorist', 'listing', 'single' ];
    }

    protected function register_controls() {
        $this->start_controls_section(
            'section_content',
            [
                'label' => __( 'Content Settings', 'your-textdomain' ),
            ]
        );

        $this->add_control(
            'show_fields',
            [
                'label' => __( 'Select Fields to Show', 'your-textdomain' ),
                'type' => Controls_Manager::SELECT2,
                'multiple' => true,
                'default' => [ 'title', 'address', 'phone', 'email' ],
                'options' => [
                    'title'   => __( 'Title', 'your-textdomain' ),
                    'address' => __( 'Address', 'your-textdomain' ),
                    'phone'   => __( 'Phone', 'your-textdomain' ),
                    'email'   => __( 'Email', 'your-textdomain' ),
                ],
            ]
        );

        $this->end_controls_section();
    }

	public function field_custom_template(  $args ) {
            if ( is_array( $args ) ) {
                extract( $args );
            }
            // echo '<pre>';
            // print_r( $section_data['fields'] );
            // echo '</pre>';
        ?>
        <section class="directorist-card directorist-card-general-section <?php echo esc_attr( $class );?>" 
            <?php $listing->section_id( $id ); ?>>

            <?php if ( $label || $icon ): ?>
                <header class="directorist-card__header">

                    <h3 class="directorist-card__header__title">
                        <?php if ( $icon ) : ?>
                            <span class="directorist-card__header-icon"><?php directorist_icon( $icon ); ?></span>
                        <?php endif; ?>
                        <?php if ( $label ) : ?>
                            <span class="directorist-card__header-text"><?php echo esc_html( $label ); ?></span>
                        <?php endif; ?>
                    </h3>

                </header>
            <?php endif; ?>

            <div class="directorist-card__body">

                <div class="directorist-details-info-wrap">
                    <?php
                    foreach ( $section_data['fields'] as $field ) {
                            $value = $listing->get_field_value( $field );
                            echo '<pre>';
                            echo $listing->field_template( $field );
                            // var_dump($value);

                            echo '</pre>';
                        //$value = $listing->get_custom_field_value( 'checkbox', $data );
                        // $listing->field_template( $field );


                    }
                    ?>
                </div>

            </div>

        

        </section>
        <?php
	}


    protected function render() {
        // if ( get_post_type() !== 'atbdp_listing' ) {
        //     echo '<p>' . esc_html__( 'This widget only works on single listing pages.', 'your-textdomain' ) . '</p>';
        //     return;
        // }
                    $listing = Directorist_Single_Listing::instance();


                    foreach ( $listing->content_data as $section_data ) {
                            $args = array(
                                'listing'      => $listing,
                                'section_data' => $section_data,
                                'icon'         => !empty( $section_data['icon'] ) ? $section_data['icon'] : '',
                                'label'        => !empty( $section_data['label'] ) ? $section_data['label'] : '',
                                'id'           => !empty( $section_data['custom_block_id'] ) ? $section_data['custom_block_id'] : '',
                                'class'        => !empty( $section_data['custom_block_classes'] ) ? $section_data['custom_block_classes'] : '',
                            );

                            $this->field_custom_template( $args );
                    }


                    $listing->slider_field_template( $data ); // this is for slider or thumb default








        $settings   = $this->get_settings_for_display();



         
        
        

        echo 'sdfsssfs';
        



        
    }
}
























// <?php
// use Elementor\Widget_Base;
// use Elementor\Controls_Manager;
// use \Directorist\Directorist_Single_Listing;
// use \Directorist\Helper;


// if ( ! defined( 'ABSPATH' ) ) {
//     exit; // Exit if accessed directly.
// }

// class Directorist_Single_Listing_Widget extends Widget_Base {

//     public function get_name() {
//         return 'directorist_single_listing';
//     }

//     public function get_title() {
//         return esc_html__( 'Directorist Listing Info', 'your-textdomain' );
//     }

//     public function get_icon() {
//         return 'eicon-post-content';
//     }

//     public function get_categories() {
//         return [ 'general' ]; // Optional: add your own category
//     }

//     public function get_keywords() {
//         return [ 'directorist', 'listing', 'single' ];
//     }

//     protected function register_controls() {


//         // $listing_widgets = Directorist_Single_Listing::instance();
//         // $raw_widgets = wp_list_pluck( $listing_widgets->content_data, 'label', 'section_id' );

//         // $widgets_list = [];
//         // foreach ( $raw_widgets as $key => $label ) {
//         //     $widgets_list[ trim((string) $key) ] = $label;
//         // }

//         // if ( empty( $widgets_list ) ) {
//         //     $widgets_list = [ 'default' => 'No widgets found' ];
//         // }






//         $this->start_controls_section(
//             'section_content',
//             [
//                 'label' => __( 'Content Settings', 'your-textdomain' ),
//             ]
//         );

//         $this->add_control(
//             'directory_widget',
//             [
//                 'label' => __( 'Directory Widget', 'your-textdomain' ),
//                 'type' => Controls_Manager::SELECT,
//                 'multiple' => false,
//                 'default' => [ 'default' => 'No widgets found' ],
//                 'options'  => $this->directory_widget_types(),
//             ]
//         );
//         $this->end_controls_section();
//     }

//     private function directory_widget_types() {

//         $listing_widgets = Directorist_Single_Listing::instance();
//         $raw_widgets = wp_list_pluck( $listing_widgets->content_data, 'label', 'section_id' );

//         $widgets_list = array(
//             '2' => __( 'Basic Info', 'your-textdomain' )
//         ) ;

//         foreach ( $raw_widgets as $key => $label ) {
//             $widgets_list[ trim((string) $key) ] = $label;
//         }

//         return $widgets_list;
//     }


//     public function field_custom_template(  $args, $listing ) {
//             if ( is_array( $args ) ) {
//                 extract( $args );
//             }
//             // echo '<pre>';
//             // print_r( $section_data['fields'] );
//             // echo '</pre>';
//         ?>
//         <section class="directorist-card directorist-card-general-section <?php echo esc_attr( $class );?>" 
//             <?php $listing->section_id( $id ); ?>>

//             <?php if ( $label || $icon ): ?>
//                 <header class="directorist-card__header">

//                     <h3 class="directorist-card__header__title">
//                         <?php if ( $icon ) : ?>
//                             <span class="directorist-card__header-icon"><?php directorist_icon( $icon ); ?></span>
//                         <?php endif; ?>
//                         <?php if ( $label ) : ?>
//                             <span class="directorist-card__header-text"><?php echo esc_html( $label ); ?></span>
//                         <?php endif; ?>
//                     </h3>

//                 </header>
//             <?php endif; ?>

//             <div class="directorist-card__body">

//                 <div class="directorist-details-info-wrap">
//                     <?php
    
//                     foreach ( $section_data['fields'] as $field ) {
//                             $items = $listing->get_field_value( $field );

//                             echo '<ul>';
//                             foreach ($items as $item ) {
//                                 echo '<li>'.$item.'</li>';
//                             }
//                             echo '</ul>';

                        
//                         echo '<pre>';
//                         print_r( $items );
//                         echo '</pre>';
//                         //    $listing->field_template( $field );
//                     }
//                     ?>
//                 </div>

//             </div>

//         </section>
//         <?php
//     }


//     public function custom_field_template( $data, $listing ) {
//         $value = '';

//         if( 'tag' === $data['widget_name'] ) {
//             $tags = get_the_terms( $listing->id, ATBDP_TAGS );
//             if( $tags ) {
//                 $value = true;
//             }
//         } elseif( 'map' === $data['widget_name'] ) {
//             $manual_lat = get_post_meta( $listing->id, '_manual_lat', true );
//             $manual_lng = get_post_meta( $listing->id, '_manual_lng', true );
//             $hide_map   = get_post_meta( $listing->id, '_hide_map', true );
//             if( ( $manual_lat && $manual_lng ) && ! $hide_map ) {
//                 $value = true;
//             }
//         } elseif( 'image_upload' === $data['widget_name'] ) {
//             $listing_img    =  directorist_get_listing_gallery_images( $listing->id );
//             $preview_img    = directorist_get_listing_preview_image( $listing->id );
//             if( $listing_img || $preview_img ) {
//                 $value = true;
//             }
//         } elseif( 'description' === $data['widget_name'] ) {
//             if( $listing->get_contents() ) {
//                 $value = true;
//             }
//         }
//         else {
//             $value = $listing->get_field_value( $data );
//         }

//         $group = !empty( $data['widget_group'] ) ? $data['widget_group'] : '';

//         if ( ( ( $group === 'custom' ) || ( $group === 'preset' ) ) && ! $value ) {
//             return;
//         }

//         $data['value']      = $value;
//         $data['listing_id'] = $listing->id;

//         $data = array(
//             //'listing'               => $this,
//             //'data'                  => $data,
//             'label'                 => ! empty( $data['label'] ) ? $data['label'] : '',
//             'value'                 => $value,
//             'icon'                  => ! empty( $data['icon'] ) ? $data['icon'] : '',
//             'display_address_map'   => get_directorist_option( 'display_address_map', 1 ),
//             'display_direction_map' => get_directorist_option( 'display_direction_map', 1 ),
//             'address'               => get_post_meta( $listing->id, '_address', true ),
//             'manual_lat'            => ! empty( $manual_lat ) ? $manual_lat : '',
//             'manual_lng'            => ! empty( $manual_lng ) ? $manual_lng : '',
//         );

//         // echo '<p><strong>'. directorist_icon( $args['icon'] ) .$args['label'].'</strong> : '. $args['value'] .'</p>';        
//         // echo '<pre>';
//         // print_r( $args );
//         // echo '</pre>';
//         ?>
//     xyz:
//         <?php directorist_icon( $data['icon'] );?>
//         <?php echo esc_html( $data['label'] ); ?>
//         <?php echo esc_html( $data['value'] ); ?>
//         <?php

//     }
    

//     protected function render() {

//         $settings  = $this->get_settings_for_display();
//         $widget_id = isset( $settings['directory_widget'] ) ? $settings['directory_widget'] : 0;


//         $listing = Directorist_Single_Listing::instance();

//         $listing_single_data = wp_list_filter( $listing->content_data, [ 'section_id' => (int) $widget_id ] );
//         $section_data        = current( $listing_single_data );
        
//         if( ! $section_data ){
//             return;
//         }

//         $section_id        = !empty( $section_data['id'] ) ? $section_data['id'] : '';
//         $section_id_number = !empty( $section_data['section_id'] ) ? $section_data['section_id'] : '';
//         $section_label     = !empty( $section_data['label'] ) ? $section_data['label'] : '';
//         $section_icon      = !empty( $section_data['icon'] ) ? $section_data['icon'] : '';

//         echo '<p>section_id :' .$section_id .'</p>';
//         echo '<p>section_id_number :' .$section_id_number .'</p>';
//         echo '<h2>'.$section_label .'</h2>';

//         echo '<pre>';
//                 print_r( $section_data );
//                 echo '</pre>';
        

//             foreach ( $section_data['fields'] as $field ) {
//                 $data = $listing->get_field_value( $field );
//                 $this->custom_field_template( $field, $listing );

//                 if ( is_array( $field ) && isset( $field['widget_name'] ) ) {
//                     echo 'Field type: ' . $field['widget_name'];
//                 }

//                 echo 'sdfsfs'. $field['widget_name'];

//                 echo '<pre>';
//                 print_r($items = $listing->get_field_value( $field ));
//                 echo '</pre>';
//             }


        
//     }
// }
