<?php
/**
 * @Packge     : Kars
 * @Version    : 1.0
 * @Author     : Themeholy
 * @Author URI : https://themeforest.net/user/themeholy
 *
 */

// Block direct access
if ( !defined( 'ABSPATH' ) ) {
    exit;
}

/**
 *
 * Define constant 
 *
 */

// Base URI
if ( ! defined( 'KARS_DIR_URI' ) ) {
    define('KARS_DIR_URI', get_parent_theme_file_uri().'/' );
}

// Assist URI
if ( ! defined( 'KARS_DIR_ASSIST_URI' ) ) {
    define( 'KARS_DIR_ASSIST_URI', get_theme_file_uri('/assets/') );
}


// Css File URI
if ( ! defined( 'KARS_DIR_CSS_URI' ) ) {
    define( 'KARS_DIR_CSS_URI', get_theme_file_uri('/assets/css/') );
}

// Js File URI
if (!defined('KARS_DIR_JS_URI')) {
    define('KARS_DIR_JS_URI', get_theme_file_uri('/assets/js/'));
}


// Base Directory
if (!defined('KARS_DIR_PATH')) {
    define('KARS_DIR_PATH', get_parent_theme_file_path() . '/');
}

//Inc Folder Directory
if (!defined('KARS_DIR_PATH_INC')) {
    define('KARS_DIR_PATH_INC', KARS_DIR_PATH . 'inc/');
}

//KARS framework Folder Directory
if (!defined('KARS_DIR_PATH_FRAM')) {
    define('KARS_DIR_PATH_FRAM', KARS_DIR_PATH_INC . 'kars-framework/');
}

//Hooks Folder Directory
if (!defined('KARS_DIR_PATH_HOOKS')) {
    define('KARS_DIR_PATH_HOOKS', KARS_DIR_PATH_INC . 'hooks/');
}

//Demo Data Folder Directory Path
if( !defined( 'KARS_DEMO_DIR_PATH' ) ){
    define( 'KARS_DEMO_DIR_PATH', KARS_DIR_PATH_INC.'demo-data/' );
}
    
//Demo Data Folder Directory URI
if( !defined( 'KARS_DEMO_DIR_URI' ) ){
    define( 'KARS_DEMO_DIR_URI', KARS_DIR_URI.'inc/demo-data/' );
}