<?php

namespace App\controller;



use App\model\notice;
use AsInc\form_validate;
use AsInc\Helper;

class controller
{
    public $notice ;
    public $inputs ;
    public $user ;
    public $airlines ;
    public $form_validate ;
    protected string $query_name = 'mehr_panel_param';
    public function __construct()
    {



        $this->set_inputs() ;
        $this->form_validate = new form_validate() ;
        $this->notice = new notice() ;
        $this->user = \App\model\user::get_instance() ;

        //$this->run_test_data();
    }



    public function run_test_data()
    {
        global $wpdb;

        $startUserNum = 75;
        $endUserNum = 85;
        $matchId = 105;

        $createdUserIds = [];

        // ساخت کاربران
        for ($i = $startUserNum; $i <= $endUserNum; $i++) {
            $username = "player$i";
            $email = "player$i@abrinstar.com";

            // بررسی وجود کاربر با این نام کاربری یا ایمیل
            if (username_exists($username) || email_exists($email)) {
                // اگر وجود داشت، شناسه کاربر را بگیریم
                $user = get_user_by('login', $username);
                if (!$user) {
                    $user = get_user_by('email', $email);
                }
                if ($user) {
                    $userId = $user->ID;
                } else {
                    continue; // رد کردن اگر کاربر پیدا نشد
                }
            } else {
                // ایجاد کاربر جدید با رمز پیش‌فرض
                $password = $username;
                $userId = wp_create_user($username, $password, $email);

                if (is_wp_error($userId)) {
                    // خطا در ایجاد کاربر، رد کردن
                    continue;
                }
            }

            // تنظیم متای mo_user_status به "accept"
            update_user_meta($userId, 'mo_user_status', 'accept');
            update_user_meta($userId, 'mo_last_update', time());

            $createdUserIds[] = $userId;
        }

        // ایجاد رابطه با مسابقه
        foreach ($createdUserIds as $userId) {
            $user = new \WP_User($userId);
            // حذف نقش‌های قبلی
            foreach ($user->roles as $role) {
                $user->remove_role($role);
            }
            // افزودن نقش بازیکن
            $user->add_role('mo_player');
            $payment = new payment() ;
            $postid = $payment->create_match_relation($userId, $matchId);
            update_post_meta($postid,"paid",true) ;
        }

        echo "ایجاد داده‌های تست با موفقیت انجام شد. تعداد کاربران: " . count($createdUserIds);
    }




    protected function set_inputs(){
        // this is for security
        foreach ($_POST as $key=>$value){
            if(is_string($value)){
                $this->inputs[$key] = Helper::check_input($value) ;
            }
            if(is_array($value)){
                $new_array = [] ;
                foreach ($value as $item=>$childvalue){
                    $new_array[$item] = Helper::check_input($childvalue) ;
                }
                $this->inputs[$key] = $new_array ;
            }

        }

        foreach ($_GET as $key=>$value){
            if(is_string($value)){
                $this->inputs[$key] = Helper::check_input($value) ;
            }
            if(is_array($value)){
                $new_array = [] ;
                foreach ($value as $item=>$childvalue){
                    $new_array[$item] = Helper::check_input($childvalue) ;
                }
                $this->inputs[$key] = $new_array ;
            }

        }
        // this is for security
    }
    protected function render_view($view,  $data=[],$layout=1) {
        $route  = $view ;

        $data["user_avatar"] =   $this->user->get_avatar_url()?  $this->user->get_avatar_url() : AS_URl_assets."/avatar.jpg" ;
        $data["display_user_name"] =   $this->user->get_current_user_display_name() ;
        if($layout==1){
            include_once AS_DIR_VIEW."layout.php" ;
        }else{

            include_once AS_DIR_VIEW."$view.php" ;
        }

    }
}