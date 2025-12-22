<?php

namespace App\controller;

use App\inc\Repository\OptionRepository;
use App\inc\Validators\SmsPanelValidator;
use App\model\gatways\sms_gatways\sms_gatway;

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