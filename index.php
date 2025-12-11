<?php
/**
 * Plugin Name: billiard market
 * Description: this plugin is built to manage sports competitions and display results on a sports website
 * Version: 2.3.3 main 1404-09-17   main.back.front
 * Author: amirreza molodi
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

include AS_DIR_VIEW."/wordpress_admin_panel/user.php" ;
include AS_DIR_inc."/admin/column.php" ;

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



add_action('wp_ajax_get_matches', 'ajax_get_matches');
add_action('wp_ajax_nopriv_get_matches', 'ajax_get_matches');

function ajax_get_matches() {

    // گرفتن داده‌های ارسال شده
    $gender = $_POST['gender'] ?? '';
    $competition_type = $_POST['competition_type'] ?? '';
    $category = $_POST['category'] ?? '';
    $page_num = $_POST['page_num'] ?? 1;

    // instantiate کنترلر و فراخوانی تابع
    $controller = new \App\controller\matchesController();
    $result = $controller->get_matches([
        'gender' => $gender,
        'competition_type' => $competition_type,
        'category' => $category,
        'page_num' => $page_num
    ]);

    wp_send_json_success($result); // نتیجه رو به صورت JSON برمیگردونه
}
