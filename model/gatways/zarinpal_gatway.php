<?php

namespace App\model\gatways;

use App\model\gatways\pasargadfiles\RSAKeyType;
use App\model\gatways\pasargadfiles\RSAProcessor;
use AsInc\Helper;
use Pasargad\Pasargad;

class zarinpal_gatway extends gatways
{
    public $persian_name = "درگاه پرداخت زرین پال"  ;
    public $name = "zarinpal_gatway"  ;
    public $logo= AS_URl_MODEL."/gatways/zarinpal/zpal2.png" ;
    public $errors = array() ;
    protected $params ;

    public function set_gatway_name(string $name)
    {
        $this->name = $name ;
    }

    /**
     * @param $data array amount,date ,user_mobile ,user_email
     */



    public static function display_error($pay_status = '', $tran_id = '', $order_id = '', $is_callback = 1, $message="")
    {
        $page_title='';
        $page_html = '<div align="center" dir="rtl" style="font-family:tahoma;font-size:12px;line-height: 25px;color:#000000;margin: -25px 0px -23px 0px;">';

        switch($pay_status)
        {
            case 13022:
                $page_title = $admin_mess = 'پرداخت انجام نشد.';
                $page_html .= '<span style="color:#ff0000;"><b>'. $admin_mess . '</b></span><br/>';
                $page_html .= '<p style="margin-right:15px;font-size: 12px;margin: 15px 0px 20px 0px;line-height: 25px;">';
                $page_html .= self::PecStatus($pay_status);
                $page_html .= '</p>';
                $page_html .= '<a href="' . get_option('siteurl') . '" style="text-decoration:none;">بازگشت به صفحه نخست >></a><br/>';
                break;
            case 13029:
                $page_title = 'این تراکنش پیش از این موفق شده است';
                $page_html .= '<span style="color:#008800;"><b>'. self::PecStatus($pay_status) .'</b></span><br/>';
                $page_html .= '<p style="margin-right:15px;font-size: 12px;margin: 15px 0px 20px 0px;line-height: 25px;">';
                $page_html .= "تراکنش شما پیش از این با شماره پیگیری $tran_id با موفقیت ثبت شده است";
                $page_html .= '</p>';
                $page_html .= '<a href="' . get_option('siteurl') . '" style="text-decoration:none;">بازگشت به صفحه نخست >></a><br/>';
                break;
            case 110001:
                $page_title = 'سفارش پیش از این موفق شده است';
                $page_html .= '<span style="color:#008800;"><b>'. self::PecStatus($pay_status) .'</b></span><br/>';
                $page_html .= '<p style="margin-right:15px;font-size: 12px;margin: 15px 0px 20px 0px;line-height: 25px;">';
                $page_html .= "این سفارش قبلا با موفقیت ثبت شده است";
                $page_html .= '</p>';
                $page_html .= '<a href="' . get_option('siteurl') . '" style="text-decoration:none;">بازگشت به صفحه نخست >></a><br/>';
                break;
            case 110002:
                $page_title = $admin_mess = 'خطا در دریافت توکن';
                $page_html .= '<span style="color:#ff0000;"><b>'. self::PecStatus($pay_status) .'</b></span><br/>';
                $page_html .= '<p style="margin-right:15px;font-size: 12px;margin: 15px 0px 20px 0px;line-height: 25px;">';
                $page_html .= self::PecStatus($pay_status);
                $page_html .= '</p>';
                $page_html .= '<a href="' . get_option('siteurl') . '" style="text-decoration:none;">بازگشت به صفحه نخست >></a><br/>';
                break;
            case 110003:
                $page_title = 'خطا ';
                $page_html .= '<span style="color:#ff0000;"><b>'. self::PecStatus($pay_status) .'</b></span><br/>';
                $page_html .= '<p style="margin-right:15px;font-size: 12px;margin: 15px 0px 20px 0px;line-height: 25px;">';
                $page_html .= self::PecStatus($pay_status);
                $page_html .= '</p>';
                $page_html .= '<a href="' . get_option('siteurl') . '" style="text-decoration:none;">بازگشت به صفحه نخست >></a><br/>';
                break;

        }
        // if ($pay_status == 'retry') {
        //     $page_title = 'خطای موقت در پرداخت';
        //     $admin_mess = 'در هنگام بازگشت خریدار از بانک سرور بانک پاسخ نداد ، از خریدار درخواست شد صفحه را رفرش کند';
        //     $page_html .= '
        // 		<div style="color: #ff0000;font-weight: bold;font-size: 12px;margin: 25px;">::: خطای موقت :::</div>
        // 		<div style="margin-bottom:21px;font-size: 12px;">
        // 			سرور درگاه اینترنتی <span style="color:#ff0000;">به صورت موقت</span> با مشکل مواجه شده است ، جهت تکمیل تراکنش لحظاتی بعد بر روی دکمه زیر کلیک کنید
        // 		</div>
        // 		<div style="margin:20px 0px 25px 0px;color:#008800;" id="reqreload">
        // 			<button onclick="reload_page()">تلاش مجدد</button>
        // 		</div>
        // 		<script>
        // 			function reload_page(){
        // 				document.getElementById("reqreload").innerHTML = "در حال تلاش مجدد لطفا صبر کنید ..";
        // 				location.reload();
        // 			}
        // 		</script>
        // 	';
        // } elseif ($pay_status == 'reversal_done') {
        //     $page_title = 'مشکل در ارائه خدمات';
        //     $admin_mess = 'خریدار مبلغ را پرداخت کرد اما در هنگام بازگشت از بانک مشکلی در ارائه خدمات رخ داد ، دستور بازگشت وجه به حساب خریدار در بانک ثبت شد';
        //     $page_html .= '<span style="color:#ff0000;"><b>مشکل در ارائه خدمات</b></span><br/>';
        //     $page_html .= '<p style="margin-right:15px;font-size: 12px;margin: 15px 0px 20px 0px;line-height: 25px;">';
        //     $page_html .= "پرداخت شما با شماره پیگیری $tran_id با موفقیت در بانک انجام شده است اما در ارائه خدمات مشکلی رخ داده است !<br />";
        //     $page_html .= 'دستور بازگشت وجه به حساب شما در بانک ثبت شده است ، در صورتی که وجه پرداختی تا ساعات آینده به حساب شما بازگشت داده نشد با پشتیبانی تماس بگیرید (نهایت مدت زمان بازگشت به حساب 72 ساعت می باشد)';
        //     $page_html .= '</p>';
        //     $page_html .= '<a href="' . get_option('siteurl') . '" style="text-decoration:none;">بازگشت به صفحه نخست >></a><br/>';

        // } elseif ($pay_status == 'reversal_error') {
        //     $page_title = 'مشکل در ارائه خدمات';
        //     $admin_mess = 'خریدار مبلغ را پرداخت کرد اما در هنگام بازگشت از بانک مشکلی در ارائه خدمات رخ داد ، ثبت دستور بازگشت وجه به حساب خریدار نیز با خطا روبرو بود ، به این خریدار می بایست یا خدمات ارائه شود و یا مبلغ به حساب بانکی وی عودت داده شود.';
        //     $page_html .= '<span style="color:#ff0000;"><b>مشکل در ارائه خدمات</b></span><br/>';
        //     $page_html .= '<p style="margin-right:15px;font-size: 12px;margin: 15px 0px 20px 0px;line-height: 25px;">';
        //     $page_html .= "پرداخت شما با شماره پیگیری $tran_id با موفقیت در بانک انجام شده است اما در ارائه خدمات مشکلی رخ داده است !<br />";
        //     $page_html .= 'به منظور ثبت دستور بازگشت وجه به حساب شما در بانک اقدام شد اما متاسفانه با خطا روبرو شد ، لطفا به منظور دریافت خدمات و یا استرداد وجه پرداختی با پشتیبانی تماس بگیرید';
        //     $page_html .= '</p>';
        //     $page_html .= '<a href="' . get_option('siteurl') . '" style="text-decoration:none;">بازگشت به صفحه نخست >></a><br/>';

        // } elseif ($pay_status == 'already_been_completed') {
        //     $page_title = 'سفارش پیش از این موفق شده است';
        //     $page_html .= '<span style="color:#008800;"><b>سفارش پیش از این موفق شده است</b></span><br/>';
        //     $page_html .= '<p style="margin-right:15px;font-size: 12px;margin: 15px 0px 20px 0px;line-height: 25px;">';
        //     $page_html .= "سفارش شما پیش از این با شماره پیگیری $tran_id با موفقیت ثبت شده است";
        //     $page_html .= '</p>';
        //     $page_html .= '<a href="' . get_option('siteurl') . '" style="text-decoration:none;">بازگشت به صفحه نخست >></a><br/>';

        // } elseif ($pay_status == 'order_not_exist') {
        //     $page_title = 'سفارش یافت نشد';
        //     $admin_mess = 'سفارش در سایت یافت نشد';
        //     $page_html .= '<span style="color:#ff0000;"><b>سفارش یافت نشد</b></span><br/>';
        //     $page_html .= '<p style="margin-right:15px;font-size: 12px;margin: 15px 0px 20px 0px;line-height: 25px;">';
        //     $page_html .= 'متاسفانه سفارش شما در سایت یافت نشد ! در صورتی که وجه پرداختی از حساب بانکی شما کسر شده باشد به صورت خودکار از سوی بانک به حساب شما باز خواهد گشت (نهایت مدت زمان بازگشت به حساب 72 ساعت می باشد)';
        //     $page_html .= '</p>';
        //     $page_html .= '<a href="' . get_option('siteurl') . '" style="text-decoration:none;">بازگشت به صفحه نخست >></a><br/>';

        // } elseif ($pay_status == 'order_not_for_this_person') {
        //     $page_title = 'شماره سفارش نادرست است';
        //     $admin_mess = 'شماره سفارش نادرست است';
        //     $page_html .= '<span style="color:#ff0000;"><b>شماره سفارش نادرست است</b></span><br/>';
        //     $page_html .= '<p style="margin-right:15px;font-size: 12px;margin: 15px 0px 20px 0px;line-height: 25px;">';
        //     $page_html .= 'شماره سفارش نادرست است ؛ در صورت نیاز به پشتیبانی تماس بگیرید';
        //     $page_html .= '</p>';
        //     $page_html .= '<a href="' . get_option('siteurl') . '" style="text-decoration:none;">بازگشت به صفحه نخست >></a><br/>';

        // } elseif ($pay_status == 'error_creating_order') {
        //     $page_title = 'مشکل در ثبت سفارش';
        //     $admin_mess = 'مشکل در ثبت سفارش';
        //     $page_html .= '<span style="color:#ff0000;"><b>مشکل در ثبت سفارش</b></span><br/>';
        //     $page_html .= '<p style="margin-right:15px;font-size: 12px;margin: 15px 0px 20px 0px;line-height: 25px;">';
        //     $page_html .= 'مشکلی در ثبت سفارش وجود دارد ، لطفا این موضوع را با پشتیبانی در میان بگذارید';
        //     $page_html .= '</p>';
        //     $page_html .= '<a href="' . get_option('siteurl') . '" style="text-decoration:none;">بازگشت به صفحه نخست >></a><br/>';

        // } elseif ($is_callback == 0) {
        //     $page_title = $admin_mess = 'خطا در ارسال به بانک';
        //     $page_html .= '<span style="color:#ff0000;"><b>خطا در ارسال به بانک</b></span><br/>';
        //     $page_html .= '<p style="font-size: 12px;margin: 15px 0px 20px 0px;line-height: 25px;">';
        //     $page_html .= "خطا در ارسال به بانک : " . $message;
        //     $page_html .= '</p>';
        //     $page_html .= '<a href="' . get_option('siteurl') . '" style="text-decoration:none;">بازگشت به صفحه نخست >></a><br/>';

        // }  else {
        //     $page_title = $admin_mess = 'پرداخت انجام نشد';
        //     $page_html .= '<span style="color:#ff0000;"><b>پرداخت انجام نشد</b></span><br/>';
        //     $page_html .= '<p style="margin-right:15px;font-size: 12px;margin: 15px 0px 20px 0px;line-height: 25px;">';
        //     $page_html .= $message;
        //     $page_html .= '</p>';
        //     $page_html .= '<a href="' . get_option('siteurl') . '" style="text-decoration:none;">بازگشت به صفحه نخست >></a><br/>';
        // }
        $page_html .= '</div>';

        if (isset($admin_mess) && $order_id != '' && $pay_status != 'order_not_for_this_person') {
            $order = new WC_Order(substr($order_id, 0, -2));
            $order->add_order_note($admin_mess);
        }
        if($is_callback == 1) {
            wp_die($page_html, $page_title);
        }
        else {
            echo $page_html;
        }
    }



    public static function d_redirect($url = '')
    {
        if ($url != '') {
            if (headers_sent()) {
                echo '<script type="text/javascript">window.location.assign("' . $url . '")</script>';
            } else {
                header("Location: $url");
            }
            exit();
        }
    }
    public function run_gatway(array $data)
    {

        parent::run_gatway($data); // TODO: Change the autogenerated stub

        $this->callback_url = Helper::route('callback-gatway')."&match_id=".$_GET["match_id"]."&gatwayname=".$this->name.'&amount='.$data["amount"]*10 ;


        $params =array("merchant_id" => get_option("AS_zarinpal_merchent"),
            "amount" => $data["amount"]*10 , //rial to tomans * 10,
            "callback_url" => "$this->callback_url",
            "description" => "خرید رژیم فاکتور شماره " . $data["invoice_number"],
            "metadata" => [ "email" => $data["user_email"],"mobile"=>"09121234567"],
        );
        $this->set_params($params);



        $jsonData = json_encode($this->params);

        $ch = curl_init('https://api.zarinpal.com/pg/v4/payment/request.json');
        curl_setopt($ch, CURLOPT_USERAGENT, 'ZarinPal Rest Api v1');
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
        curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Content-Type: application/json',
            'Content-Length: ' . strlen($jsonData)
        ));

        $result = curl_exec($ch);
        $err = curl_error($ch);
        $result = json_decode($result, true, JSON_PRETTY_PRINT);
        curl_close($ch);



        if ($err) {
            $this->errors[] =  array(
                "code"=> 'not code' ,
                "message"=>  $err,
                "status"=>  "error"
            );

        } else {
            if (empty($result['errors'])) {
                if ($result['data']['code'] == 100) {
                    $this::d_redirect('https://www.zarinpal.com/pg/StartPay/' . $result['data']["authority"]);
                }
            } else {

                $this->errors[] =  array(
                    "code"=> $result['errors']['code'] ,
                    "message"=>  $result['errors']['message'],
                    "status"=>  "error"
                );


            }
        }



    }



    /**
     * @param array $data [$InvoiceNumber, $urlId, $Tokent]
     */
    public function verify_gatway($data=array())
    {

        parent::verify_gatway(); // TODO: Change the autogenerated stub

        $InvoiceNumber = $data["match_id"] ;
        $Authority = $_GET['Authority'];
        $amount = intval($_GET['amount']);

        $data = array("merchant_id" => get_option("AS_zarinpal_merchent"), "authority" => $Authority, "amount" => $amount);
        $jsonData = json_encode($data);
        $ch = curl_init('https://api.zarinpal.com/pg/v4/payment/verify.json');
        curl_setopt($ch, CURLOPT_USERAGENT, 'ZarinPal Rest Api v4');
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
        curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Content-Type: application/json',
            'Content-Length: ' . strlen($jsonData)
        ));

        $result = curl_exec($ch);
        $err = curl_error($ch);

        curl_close($ch);
        $result = json_decode($result, true);
        if ($err) {
            $href = Helper::route("home") ;
            $this->errors[] =  array(
                "code"=> $err ,
                "message"=> "خطای اعتبار سنجی
                بازگشت به صفحه پنل کاربری
                <a href='$href' > صفحه خانه</a>",
                "status"=>  "error"
            );

        } else {

            if ($result['data']['code'] == 100) {
                $this->errors[] =  array(
                    "code"=> $result['data']['ref_id'] ,
                    "message"=> "
                    تراکنش موفق با ای دی 
                    ".$result['data']['ref_id'] ,
                    "status"=>  "success"
                );

                $this->after_pay_successfully($InvoiceNumber);
                echo 'Transation success. RefID:' . $result['data']['ref_id'];
            } else {
                $this->errors[] =  array(
                    "code"=> $result['errors']['code'] ,
                    "message"=> $result['errors']['message'],
                    "status"=>  "error"
                );



            }
        }

        $this->display_errors();


       return $this->errors ;
    }

    public function display_errors(){
        //var_dump($this->errors);

    }

    public static function PepVerifyRequest($InvoiceNumber, $urlId, $Tokent)
    {


        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://pep.shaparak.ir/pepg/api/payment/verify-transactions',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS =>'{
            "invoice": "'. $InvoiceNumber . '",
            "urlId": "'. $urlId . '"
            }
            ',
            CURLOPT_HTTPHEADER => array(
                'Authorization: Bearer ' . $Tokent,
                'Content-Type: application/json',
            ),
        ));

        $response = curl_exec($curl);



        $result = json_decode( $response);
        curl_close($curl);

        return $result;
    }

}