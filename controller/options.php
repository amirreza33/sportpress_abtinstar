<?php

namespace App\controller;

class options extends controller
{


    public $questions ;
    public function __construct()
    {
        parent::__construct() ;
        $this->check_dependencies();
    }



    public function index(){
        if(isset($_POST["submit"])){


            foreach ( $_POST as $ket=> $value ){
                update_option( $ket  , $value) ;
            }

        }

        $this->set_inputs();
        $this->get_test_list();
        $this->render_view("wordpress_admin_panel/options",array(),0);
    }

    public function check_dependencies(){


        if (! class_exists( 'ACF' ) ) {
            $this->notice->set_notice("dependencies","
               پلاگین acf یا advance_custom_fields  برای درست کار کردن این پلاگین الزامی است ان را از لینک زیر نصب و فعال کنید تا این پیام را نبینید
               </br>
               افزونه را از لینک زیر نصب کنید 
               <a href='https://wordpress.org/plugins/advanced-custom-fields/'>acf advanced costume fields</a> 
","error") ;

        }
    }


    public function get_test_list() {
        // گرفتن لیست همه آزمون‌ها
        $args = [
            'post_type'      => 'mo_test',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
            'orderby'        => 'title',
            'order'          => 'ASC',
            'fields'         => 'ids',
        ];
        $tests = get_posts($args);

        $tests_list = [];
        foreach ($tests as $test_id) {
            $tests_list[$test_id] = get_the_title($test_id);
        }
        $this->tests_list = $tests_list;
    }


}