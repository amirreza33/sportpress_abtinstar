<?php

namespace App\controller;


use App\model\mo_ticket;
use App\model\user;
use AsInc\Helper;
use App\model\rankingModel ;

class home extends dashboard
{
    //TODO create a oprion for title if option not exist use default for title
    public $title = "آبتین استار اسپرت پلاس"  ;
    public $user ;
    protected  $ranking ;
    protected  $model_ranking ;




    public function __construct()
    {


        parent::__construct() ;
        $this->user = user::get_instance() ;
        $this->model_ranking = new rankingModel()  ;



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



    public function index() {



        $this->render_view("home", array(
            "display_user_name" => $this->user->get_current_user_display_name(),
            "user_avatar" => $this->user->get_avatar_url() ? $this->user->get_avatar_url() : AS_URl_assets . "/avatar.jpg",

            "display_notice" => $this->notice->show_notices_bootrtrap($this->notice),
            "snooker_ranking" => $this->model_ranking->display_ranking_bootstrap(5,0,"sportSnooker"),
            "hibal_ranking" =>  $this->model_ranking->display_ranking_bootstrap(5,0,"sportHibal","rankingTable2"),
            "pocket_ranking" =>  $this->model_ranking->display_ranking_bootstrap(5,0,"pocket","rankingTable3"),


        ));
    }


    //this is check if user role sets manager or personel or not

}