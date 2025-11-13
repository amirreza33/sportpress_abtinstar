<?php
namespace App\controller;

use App\model\mo_relation_match_user;
use AsInc\Helper;

class callback_gatway extends dashboard
{
    protected $relationModel;

    public function __construct()
    {
        parent::__construct();
        $this->relationModel = new mo_relation_match_user();
    }

    public function index()
    {

        // دریافت پارامترهای ارسالی (مثلاً request_id و gatwayname)
        $requestId = isset($_GET['match_id']) ? intval($_GET['match_id']) : 0;
        $gatwayName = isset($_GET['gatwayname']) ? sanitize_text_field($_GET['gatwayname']) : '';

        if ($requestId <= 0 || empty($gatwayName)) {
            $message = "پارامترهای لازم ارسال نشده‌اند.";
            $this->render_view('callback_gatway', ['success' => false, 'message' => $message]);
            return;
        }

        // بارگذاری مدل درگاه مربوطه
        $gatwayClass = "\\App\\model\\gatways\\$gatwayName";
        if (!class_exists($gatwayClass)) {
            $message = "درگاه پرداخت معتبر نیست.";
            $this->render_view('callback_gatway', ['success' => false, 'message' => $message]);
            return;
        }

        /** @var \App\model\gatways\gatways $gatwayObj */
        $gatwayObj = new $gatwayClass();

        // فراخوانی متد verify_gatway برای اعتبارسنجی پرداخت
        $result = $gatwayObj->verify_gatway(['request_id' => $requestId]);


        // بررسی نتیجه و نمایش پیام مناسب
        $success = false;
        $message = "نتیجه پرداخت نامشخص است.";

        foreach ($result as $res) {
            if (isset($res['status']) && $res['status'] === 'success') {
                $success = true;
                $message = $res['message'];
                break;
            } elseif (isset($res['status']) && $res['status'] === 'error') {
                $message = $res['message'];
                break;
            }
        }

        $this->render_view('callback_gatway', [
            'success' => $success,
            'message' => $message,
        ]);
    }
}
