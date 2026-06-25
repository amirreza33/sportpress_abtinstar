<?php

namespace App\controller;

use App\inc\Repository\OptionRepository;
use App\inc\Validators\SmsPanelValidator;
use App\model\gatways\sms_gatways\sms_gatway;
use AsInc\form_validate;

class options extends controller
{


    public $questions ;
    public $repository;
    public function __construct()
    {
        parent::__construct() ;
        $this->check_dependencies();
        $this->repository = new OptionRepository();
    }



    public function index(){
        if(isset($_POST["submit"])){
            foreach ( $_POST as $ket=> $value ){
                update_option( $ket  , $value) ;
            }

        }

        if(isset($_POST["sms-submit"])) $this->handleSmsPanelSubmit();

        if(isset($_POST["snooker-print-page-submit"])) $this->handleSnookerPrintPageSubmit();

        if(isset($_POST["other-games-print-page-submit"])) $this->handleOtherGamesPrintPageSubmit();

        if(isset($_POST["player-single-page-id-submit"])) $this->handlePlayerSinglePageIdSubmit();

        if(isset($_POST["player-game-details-submit"])) $this->handlePlayerGameDetailsIdSubmit();

        if(isset($_POST["games-match-page-submit"])) $this->handleGamesMatchPageSubmit();

        if(isset($_POST["page_id-submit"])) $this->handlePageSubmit();

        $userName = $this->repository->get('AS_sms_username');
        $password = $this->repository->get('AS_sms_password');
        $smsPanel = $this->repository->get('AS_sms_active_gatway');

        $gatway = new sms_gatway();
        $options = $gatway->getTemplatesID();

        $this->set_inputs();
        $this->get_test_list();
        $this->render_view("wordpress_admin_panel/options",[
            "display_notice" => $this->notice->show_notices_bootrtrap($this->notice),
            'options'       => $options,
            'sms-user-name' => $userName,
            'sms-password'  => $password,
            'sms-panel'     => $smsPanel
        ],0);
    }

    private function handleSmsPanelSubmit(): void
    {
        $data['userName'] = $_POST['AS-sms-panel-username'];
        $data['password'] = $_POST['AS-sms-panel-password'];
        $data['smsPanel'] = $_POST['AS-sms-panel'];
        $data['opt']      = $_POST['opt'];

        $errors = SmsPanelValidator::validate($data);
        if (empty($errors))
        {
            $this->repository->save([
                'AS_sms_username' => $data['userName'],
                'AS_sms_password' => $data['password'],
                'AS_sms_active_gatway' => $data['smsPanel']
            ]);

            $this->repository->save($data['opt']);

            $this->notice->set_notice('success','تغییرات با موفقیت ثبت شد.',"success") ;
        }
        else
        {
            foreach ($errors as $key=>$error)
            {
                $this->notice->set_notice($key,$error,"error") ;
            }
        }
    }

    private function handlePageSubmit()
    {
        $as_page = isset($_POST['as_page']) ? $_POST['as_page'] : '';
        $data['selected_page_id'] = isset($_POST['page_id']) ? intval($_POST['page_id']) : 0;
        $errors                   = $this->selectedPageIdValidate($data);
        if (empty($errors))
        {
             update_option($as_page, $data['selected_page_id']);

            // می‌توانید یک پیام موفقیت هم برای نمایش در ویو آماده کنید
            $data['display_notice'] = "تنظیمات با موفقیت بروزرسانی شد.";
        }
        else
        {
            foreach ($errors as $key=>$error)
            {
                $this->notice->set_notice($key,$error,"error") ;
            }
        }
    }

    private function handleGamesMatchPageSubmit()
    {
        $data['selected_page_id'] = isset($_POST['as_games_match_page_id']) ? intval($_POST['as_games_match_page_id']) : 0;
        $errors                   = $this->selectedPageIdValidate($data);
        if (empty($errors))
        {
            update_option('as_games_match_page_id', $data['selected_page_id']);

            // می‌توانید یک پیام موفقیت هم برای نمایش در ویو آماده کنید
            $data['display_notice'] = "تنظیمات با موفقیت بروزرسانی شد.";
        }
        else
        {
            foreach ($errors as $key=>$error)
            {
                $this->notice->set_notice($key,$error,"error") ;
            }
        }
    }
    private function handlePlayerGameDetailsIdSubmit()
    {
        $data['selected_page_id'] = isset($_POST['as_player_game_details_page_id']) ? intval($_POST['as_player_game_details_page_id']) : 0;
        $errors                   = $this->selectedPageIdValidate($data);
        if (empty($errors))
        {
            update_option('as_player_game_details_page_id', $data['selected_page_id']);

            // می‌توانید یک پیام موفقیت هم برای نمایش در ویو آماده کنید
            $data['display_notice'] = "تنظیمات با موفقیت بروزرسانی شد.";
        }
        else
        {
            foreach ($errors as $key=>$error)
            {
                $this->notice->set_notice($key,$error,"error") ;
            }
        }
    }
    private function handlePlayerSinglePageIdSubmit() : void
    {
        $data['selected_page_id'] = isset($_POST['as_player_single_page_id']) ? intval($_POST['as_player_single_page_id']) : 0;
        $errors                   = $this->selectedPageIdValidate($data);
        if (empty($errors))
        {
            update_option('as_player_single_page_id', $data['selected_page_id']);

            // می‌توانید یک پیام موفقیت هم برای نمایش در ویو آماده کنید
            $data['display_notice'] = "تنظیمات با موفقیت بروزرسانی شد.";
        }
        else
        {
            foreach ($errors as $key=>$error)
            {
                $this->notice->set_notice($key,$error,"error") ;
            }
        }
    }

    private function handleOtherGamesPrintPageSubmit() : void
    {
        $data['selected_page_id'] = isset($_POST['other_games_print_page_id']) ? intval($_POST['other_games_print_page_id']) : 0;
        $errors                   = $this->selectedPageIdValidate($data);
        if (empty($errors))
        {
            update_option('as_other_games_print_page_id', $data['selected_page_id']);

            // می‌توانید یک پیام موفقیت هم برای نمایش در ویو آماده کنید
            $data['display_notice'] = "تنظیمات با موفقیت بروزرسانی شد.";
        }
        else
        {
            foreach ($errors as $key=>$error)
            {
                $this->notice->set_notice($key,$error,"error") ;
            }
        }
    }
    private function handleSnookerPrintPageSubmit() : void
    {
        $data['selected_page_id'] = isset($_POST['snooker_print_page_id']) ? intval($_POST['snooker_print_page_id']) : 0;
        $errors                   = $this->selectedPageIdValidate($data);
        if (empty($errors))
        {
            update_option('as_snooker_print_page_id', $data['selected_page_id']);

            // می‌توانید یک پیام موفقیت هم برای نمایش در ویو آماده کنید
            $data['display_notice'] = "تنظیمات با موفقیت بروزرسانی شد.";
        }
        else
        {
            foreach ($errors as $key=>$error)
            {
                $this->notice->set_notice($key,$error,"error") ;
            }
        }
    }

    private function selectedPageIdValidate($data)
    {
        $errors                      = [];
        $page_id                     = $data['selected_page_id'];

        if ($page_id <= 0) {
            $errors['selected_page_id'] = "لطفاً یک برگه را انتخاب کنید.";
        }
        // ۳. بررسی معتبر بودن ID در دیتابیس وردپرس
        elseif (get_post_type($page_id) !== 'page') {
            $errors['selected_page_id'] = 'برگه انتخاب شده معتبر نیست یا وجود ندارد.';
        }
        return $errors;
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