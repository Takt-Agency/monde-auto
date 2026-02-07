<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <?php wp_head();?>
</head>
<body <?php body_class(); ?>>

<?php

    wp_body_open();

    $kars_display_drag_slider = kars_opt('kars_display_drag_slider');

    if($kars_display_drag_slider){

        $drag_text = kars_opt('kars_display_mouse_drag_text') ? kars_opt('kars_display_mouse_drag_text') : '< DRAG >';

        echo '<div class="slider-drag-cursor">'.esc_html( $drag_text ).'</div>';
    }else{
       echo '<div class="slider-drag-cursor" style="display: none;">< DRAG ></div>'; 
    }
    


    /**
    *
    * Preloader
    *
    * Hook kars_preloader_wrap
    *
    * @Hooked kars_preloader_wrap_cb 10
    *
    */
    do_action( 'kars_preloader_wrap' );



    /**
    *
    * kars header
    *
    * Hook kars_header
    *
    * @Hooked kars_header_cb 10
    *
    */
    do_action( 'kars_header' );
    