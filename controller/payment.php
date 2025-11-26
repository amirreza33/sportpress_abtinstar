<?php
namespace App\controller;

use App\inc\SMS;
use App\model\user;
use App\model\mo_relation_match_user;
use AsInc\Helper;

class payment extends dashboard
{
    public $user;
    protected $relationModel;
    public $sms;

    public function __construct()
    {
        parent::__construct();
        $this->user = user::get_instance();
        $this->relationModel = new mo_relation_match_user();
        $this->sms = new SMS();
    }

    public function create_match_relation($userId,$matchId){
        // بررسی اینکه آیا قبلا سند پرداخت برای این کاربر و مسابقه وجود دارد یا خیر
        $existingPostId = $this->relationModel->get_relation_post_id($userId, $matchId);
        $match_status = get_post_meta($matchId,"mo_match_status",true) ;
        if($match_status != "accept"){
            $this->notice->set_notice("match_done","امکان ثبت نام در این مسابقه وجود ندارد","error") ;

        }
        if (!$existingPostId) {
            // ایجاد پست جدید
            $postId = $this->relationModel->insert_relation_post($userId, $matchId);
        } else {
            $postId = $existingPostId;
            $paid = get_post_meta($postId,"paid",true) ;
            $this->notice->set_notice("register_done","این بازیکن قبلا ثبت نام کرده است","info") ;
            if($paid){
                $this->notice->set_notice("register_done","این بازیکن هزینه مسابقه را پرداخت کرده است","error") ;
                return  false ;
            }
        }

        return $postId ;
    }

    public function get_match_const($matchId){
        // دریافت مبلغ مسابقه
        $matchCost = get_post_meta($matchId, 'competition_cost', true);
        if (!$matchCost) {
            $matchCost = 0;
        }

        return $matchCost ;
    }
    /**
     * صفحه پرداخت
     * دریافت user_id و match_id از GET
     * ایجاد پست جدید mo_relation_match_user در صورت عدم وجود
     * نمایش فرم انتخاب درگاه و مبلغ
     */
    public function index()
    {
        $userId = $this->user->user_id();
        $matchId = isset($_GET['match_id']) ? intval($_GET['match_id']) : 0;

        if ($matchId != 0)  $this->sms->successfulRegistration($matchId,$userId);

        if ($userId <= 0 || $matchId <= 0) {
            $this->notice->set_notice('error', 'پارامترهای معتبر ارسال نشده‌اند.', 'error');
            //$this->render_view('payment', ['notice' => $this->notice,]);
            wp_die("پارامترهای معتبر ارسال نشده‌اند.");
            return ;
        }

        $relation_post_id = $this->create_match_relation($userId,$matchId) ;
        $matchCost = $this->get_match_const($matchId) ;
        // اعتبارسنجی اولیه

        $gatways = [
            new \App\model\gatways\zarinpal_gatway(),
            new \App\model\gatways\card_to_card(),
        ];


        if($relation_post_id != false){
            $this->process_payment($matchCost,$relation_post_id,$gatways);
        }



        $this->render_view('payment', [
            'user_id' => $userId,
            'match_id' => $matchId,
            'post_id' => $relation_post_id,
            'match_cost' => $matchCost,
            'gatways' => $gatways,
            'notice' => $this->notice,
            "payment" => $relation_post_id
        ]);
    }


    public function process_payment($matchCost,$relation_post_id,$gatways){
        // لیست درگاه‌ها (مانند برنامه قبلی)


        // پردازش فرم پرداخت
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['paymoney'])) {
            $selectedGatwayName = isset($_POST['selectedgatway']) ? sanitize_text_field($_POST['selectedgatway']) : '';

            update_post_meta($relation_post_id,"payment_gateway",$selectedGatwayName) ;

            // پیدا کردن شی درگاه انتخاب شده
            $selectedGatway = null;
            foreach ($gatways as $gatway) {
                if ($gatway->name === $selectedGatwayName) {
                    $selectedGatway = $gatway;
                    break;
                }
            }

            if (!$selectedGatway) {
                $this->notice->set_notice('error', 'درگاه پرداخت معتبر انتخاب نشده است.', 'error');
            } else {
                // داده‌های پرداخت
                $data = [
                    'amount' => $matchCost,
                    'user_email' => $this->user->get_user_email(),
                    'invoice_number' => $relation_post_id,

                ];
                if ($this->user->get_user_mobile()) {
                    $data['user_mobile'] = $this->user->get_user_mobile();
                }

                // اجرای درگاه پرداخت
                $selectedGatway->run_gatway($data);

                // اگر درگاه ریدایرکت کرد، اینجا کد ادامه اجرا نمی‌شود
                // در غیر اینصورت خطاها را نمایش می‌دهیم
                foreach ($selectedGatway->errors as $error) {
                    $this->notice->set_notice('gatwayerror', "کد: {$error['code']} پیام: {$error['message']}", 'error');
                }
            }
        }
    }
}
