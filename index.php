<?php
/**
 * Plugin Name: billiard market
 * Description: this plugin is built to manage sports competitions and display results on a sports website
 * Version: 4.5.4 main 1404-09-17   main.back.front
 * Author: amirreza molodi , leila akbari
 * Author URI:https://abtinstar.com
 */

defined( 'ABSPATH' ) or die( 'Hey, What are you doing here?' );

if ( file_exists( dirname( __FILE__ ) . '/vendor/autoload.php' ) ) {
    require_once dirname( __FILE__ ) . '/vendor/autoload.php';
}

// Define a constant for the plugin directory path.
define( 'AS_DIR_VIEW', plugin_dir_path( __FILE__ ) . 'view/' );
define( 'AS_DIR_VIEW_URL', plugin_dir_url( __FILE__ ) . 'view/' );
define( 'AS_DIR_CONTROLLER', plugin_dir_path( __FILE__ ) . '/controller/' );
define( 'AS_DIR_MODEL', plugin_dir_path( __FILE__ ) . 'model/' );
define( 'AS_URl_MODEL', plugin_dir_url( __FILE__ ) . 'model' );
define( 'AS_URl_assets', plugin_dir_url( __FILE__ ) . 'assets' );
define( 'AS_DIR_inc', plugin_dir_path( __FILE__ ) . '/inc/' );



//============================================
// includes global functions needed
//============================================


include AS_DIR_inc."/actions.php" ;
include AS_DIR_inc."/Ajax.php" ;
include AS_DIR_inc."/MatchCascadeDeletion.php" ;

include AS_DIR_VIEW."/wordpress_admin_panel/user.php" ;
include AS_DIR_inc."/admin/column.php" ;
include AS_DIR_inc."/admin/team-metaboxes.php" ;



if (!function_exists("jdate")){
    include AS_DIR_inc."/jdf.php" ;
}

//============================================
// start menus
//============================================


function AS_setting_options(){
    require_once AS_DIR_CONTROLLER."/options.php" ;
    $options = new \App\controller\options();
    $options->index() ;
}

function AS_set_menue() {
    add_options_page('تنظیمات افزونه اسپرت پرس', 'تنظیمات افزونه اسپرت پرس', 'manage_options', 'AS_setting', 'AS_setting_options');
}
add_action('admin_menu', 'AS_set_menue');

//end menue==============================================================================

//============================================
// session start only
//============================================
function AS_boot_session() {
    //session_start();
}
add_action('wp_loaded','AS_boot_session');

//============================================
// Router
//============================================
\AsInc\Init::boot();
\AsInc\MatchCascadeDeletion::register_hooks();




