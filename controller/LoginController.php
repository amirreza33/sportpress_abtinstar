<?php
namespace App\controller;

use AsInc\Helper;


class LoginController extends controller
{
    public $notice;
    public $username = '';
    public $errors = [];
    public $notices = [];
    public $csrf_token;

    public function __construct()
    {
        parent::__construct();
        $this->csrf_token = $_SESSION['csrf_token'] ?? '';
    }

    public function index()
    {
        // اگر کاربر لاگین است ریدایرکت به صفحه اصلی یا داشبورد
        if (is_user_logged_in()) {
            wp_redirect(Helper::route("home"));
            exit;
        }

        // پردازش فرم لاگین
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_login'])) {

            $this->handle_login();
        }

        // داده‌ها برای ویو
        $data = [
            'username' => $this->username,
            'errors' => $this->errors,
            'notices' => $this->notices,
            'csrf_token' => $this->csrf_token,
            'google_captcha_site_key' => get_option("bl_google_captcha_site_key"),
            'register_page_url' => Helper::route("register"),
        ];

        $this->render_view('login-register/login', $data,0);
    }

    protected function handle_login()
    {



        $this->username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($this->form_validate->is_empty($this->username)) {
            $this->errors['username'] = 'نام کاربری را وارد کنید.';
        }
        if ($this->form_validate->is_empty($password)) {
            $this->errors['password'] = 'گذرواژه را وارد کنید.';
        }

        // TODO: اعتبارسنجی کپچا گوگل (reCAPTCHA) اینجا اضافه شود


// 🆕 اعتبارسنجی CAPTCHA (AIOS)
        global $aio_wp_security;
        if (isset($aio_wp_security) && isset($aio_wp_security->captcha_obj)) {
            $aios_captcha_type = $aio_wp_security->configs->get_value('aiowps_default_captcha');
            if (!empty($aios_captcha_type) && 'none' !== $aios_captcha_type) {
                if (!$aio_wp_security->captcha_obj->verify_captcha_submit()) {
                    $this->errors[] = 'کد امنیتی را به درستی وارد کنید.';

                }
            }
        }


        if (!empty($this->errors)) {
            return;
        }

        // تلاش برای لاگین
        $creds = [
            'user_login'    => $this->username,
            'user_password' => $password,
            'remember'      => true,
        ];

        $user = wp_signon($creds, false);

        if (is_wp_error($user)) {
            //$this->errors[] = $user->get_error_message();
            $this->errors[] = "خطایی پیش آمده رمز عبور یا نام کاربری اشتباه است";

        } else {


            $user_status = get_user_meta($user->ID,"mo_user_status",true) ;
            if($user_status == "accept"){
                wp_redirect(Helper::route("home"));
                exit;
            }
            wp_redirect(Helper::route("compeletion"));
            exit;
        }
    }
}
