<?php
// Block direct access
if( !defined( 'ABSPATH' ) ){
    exit();
}
/**
 * @Packge     : Kars
 * @Version    : 1.0
 * @Author     : Themeholy
 * @Author URI : https://themeforest.net/user/themeholy
 *
 */

// enqueue css
function kars_common_custom_css(){
	wp_enqueue_style( 'kars-color-schemes', get_template_directory_uri().'/assets/css/color.schemes.css' );

    $CustomCssOpt  = kars_opt( 'kars_css_editor' );
	if( $CustomCssOpt ){
		$CustomCssOpt = $CustomCssOpt;
	}else{
		$CustomCssOpt = '';
	}

    $customcss = "";
    
    if( get_header_image() ){
        $kars_header_bg =  get_header_image();
    }else{
        if( kars_meta( 'page_breadcrumb_settings' ) == 'page' ){
            if( ! empty( kars_meta( 'breadcumb_image' ) ) ){
                $kars_header_bg = kars_meta( 'breadcumb_image' );
            }
        }
    }
    
    if( !empty( $kars_header_bg ) ){
        $customcss .= ".breadcumb-wrapper{
            background-image:url('{$kars_header_bg}')!important;
        }";
    }
    
	// Theme color
	$karsthemecolor = kars_opt('kars_theme_color'); 
    if( !empty( $karsthemecolor ) ){
        list($r, $g, $b) = sscanf( $karsthemecolor, "#%02x%02x%02x");

        $kars_real_color = $r.','.$g.','.$b;
        if( !empty( $karsthemecolor ) ) {
            $customcss .= ":root {
            --theme-color: rgb({$kars_real_color});
            }";
        }
    }
    // Heading  color
	$karsheadingcolor = kars_opt('kars_heading_color');
    if( !empty( $karsheadingcolor ) ){
        list($r, $g, $b) = sscanf( $karsheadingcolor, "#%02x%02x%02x");

        $kars_real_color = $r.','.$g.','.$b;
        if( !empty( $karsheadingcolor ) ) {
            $customcss .= ":root {
                --title-color: rgb({$kars_real_color});
            }";
        }
    }
    // Body color
	$karsbodycolor = kars_opt('kars_body_color');
    if( !empty( $karsbodycolor ) ){
        list($r, $g, $b) = sscanf( $karsbodycolor, "#%02x%02x%02x");

        $kars_real_color = $r.','.$g.','.$b;
        if( !empty( $karsbodycolor ) ) {
            $customcss .= ":root {
                --body-color: rgb({$kars_real_color});
            }";
        }
    }

     // Body font
     $karsbodyfont = kars_opt('kars_theme_body_font', 'font-family');
     if( !empty( $karsbodyfont ) ) {
         $customcss .= ":root {
             --body-font: $karsbodyfont ;
         }";
     }
 
     // Heading font
     $karsheadingfont = kars_opt('kars_theme_heading_font', 'font-family');
     if( !empty( $karsheadingfont ) ) {
         $customcss .= ":root {
             --title-font: $karsheadingfont ;
         }";
     }


    if(kars_opt('kars_menu_icon_class')){
        $menu_icon_class = kars_opt( 'kars_menu_icon_class' );
    }else{
        $menu_icon_class = 'e00d';
    }

    if( !empty( $menu_icon_class ) ) {
        $customcss .= ":root {
            .main-menu ul.sub-menu li a:before {
                content: \"\\$menu_icon_class\";
            }
        }";
    }

	if( !empty( $CustomCssOpt ) ){
		$customcss .= $CustomCssOpt;
	}

    wp_add_inline_style( 'kars-color-schemes', $customcss );
}
add_action( 'wp_enqueue_scripts', 'kars_common_custom_css', 100 );