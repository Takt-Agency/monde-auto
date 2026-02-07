(function($){
    "use strict";
    
    let $kars_page_breadcrumb_area      = $("#_kars_page_breadcrumb_area");
    let $kars_page_settings             = $("#_kars_page_breadcrumb_settings");
    let $kars_page_breadcrumb_image     = $("#_kars_breadcumb_image");
    let $kars_page_title                = $("#_kars_page_title");
    let $kars_page_title_settings       = $("#_kars_page_title_settings");

    if( $kars_page_breadcrumb_area.val() == '1' ) {
        $(".cmb2-id--kars-page-breadcrumb-settings").show();
        if( $kars_page_settings.val() == 'global' ) {
            $(".cmb2-id--kars-breadcumb-image").hide();
            $(".cmb2-id--kars-page-title").hide();
            $(".cmb2-id--kars-page-title-settings").hide();
            $(".cmb2-id--kars-custom-page-title").hide();
            $(".cmb2-id--kars-page-breadcrumb-trigger").hide();
        } else {
            $(".cmb2-id--kars-breadcumb-image").show();
            $(".cmb2-id--kars-page-title").show();
            $(".cmb2-id--kars-page-breadcrumb-trigger").show();
    
            if( $kars_page_title.val() == '1' ) {
                $(".cmb2-id--kars-page-title-settings").show();
                if( $kars_page_title_settings.val() == 'default' ) {
                    $(".cmb2-id--kars-custom-page-title").hide();
                } else {
                    $(".cmb2-id--kars-custom-page-title").show();
                }
            } else {
                $(".cmb2-id--kars-page-title-settings").hide();
                $(".cmb2-id--kars-custom-page-title").hide();
    
            }
        }
    } else {
        $kars_page_breadcrumb_area.parents('.cmb2-id--kars-page-breadcrumb-area').siblings().hide();
    }


    // breadcrumb area
    $kars_page_breadcrumb_area.on("change",function(){
        if( $(this).val() == '1' ) {
            $(".cmb2-id--kars-page-breadcrumb-settings").show();
            if( $kars_page_settings.val() == 'global' ) {
                $(".cmb2-id--kars-breadcumb-image").hide();
                $(".cmb2-id--kars-page-title").hide();
                $(".cmb2-id--kars-page-title-settings").hide();
                $(".cmb2-id--kars-custom-page-title").hide();
                $(".cmb2-id--kars-page-breadcrumb-trigger").hide();
            } else {
                $(".cmb2-id--kars-breadcumb-image").show();
                $(".cmb2-id--kars-page-title").show();
                $(".cmb2-id--kars-page-breadcrumb-trigger").show();
        
                if( $kars_page_title.val() == '1' ) {
                    $(".cmb2-id--kars-page-title-settings").show();
                    if( $kars_page_title_settings.val() == 'default' ) {
                        $(".cmb2-id--kars-custom-page-title").hide();
                    } else {
                        $(".cmb2-id--kars-custom-page-title").show();
                    }
                } else {
                    $(".cmb2-id--kars-page-title-settings").hide();
                    $(".cmb2-id--kars-custom-page-title").hide();
        
                }
            }
        } else {
            $(this).parents('.cmb2-id--kars-page-breadcrumb-area').siblings().hide();
        }
    });

    // page title
    $kars_page_title.on("change",function(){
        if( $(this).val() == '1' ) {
            $(".cmb2-id--kars-page-title-settings").show();
            if( $kars_page_title_settings.val() == 'default' ) {
                $(".cmb2-id--kars-custom-page-title").hide();
            } else {
                $(".cmb2-id--kars-custom-page-title").show();
            }
        } else {
            $(".cmb2-id--kars-page-title-settings").hide();
            $(".cmb2-id--kars-custom-page-title").hide();

        }
    });

    //page settings
    $kars_page_settings.on("change",function(){
        if( $(this).val() == 'global' ) {
            $(".cmb2-id--kars-breadcumb-image").hide();
            $(".cmb2-id--kars-page-title").hide();
            $(".cmb2-id--kars-page-title-settings").hide();
            $(".cmb2-id--kars-custom-page-title").hide();
            $(".cmb2-id--kars-page-breadcrumb-trigger").hide();
        } else {
            $(".cmb2-id--kars-breadcumb-image").show();
            $(".cmb2-id--kars-page-title").show();
            $(".cmb2-id--kars-page-breadcrumb-trigger").show();
    
            if( $kars_page_title.val() == '1' ) {
                $(".cmb2-id--kars-page-title-settings").show();
                if( $kars_page_title_settings.val() == 'default' ) {
                    $(".cmb2-id--kars-custom-page-title").hide();
                } else {
                    $(".cmb2-id--kars-custom-page-title").show();
                }
            } else {
                $(".cmb2-id--kars-page-title-settings").hide();
                $(".cmb2-id--kars-custom-page-title").hide();
    
            }
        }
    });

    // page title settings
    $kars_page_title_settings.on("change",function(){
        if( $(this).val() == 'default' ) {
            $(".cmb2-id--kars-custom-page-title").hide();
        } else {
            $(".cmb2-id--kars-custom-page-title").show();
        }
    });
    
})(jQuery);