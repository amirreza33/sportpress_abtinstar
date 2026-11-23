<?php
namespace App\controller;

use AsInc\Helper;

class RegisterController extends controller
{
    public $errors = [];
    public $notices = [];
    public $email = '';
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

        // پردازش فرم ثبت نام
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_register'])) {
            $this->handle_register();
        }

        // داده‌ها برای ویو
        $data = [
            'email' => $this->email,
            'errors' => $this->errors,
            'notices' => $this->notices,
            'csrf_token' => $this->csrf_token,
            'login_page_url' => Helper::route("login"),
        ];

        $this->render_view('login-register/register', $data, 0);
    }

    protected function handle_register()
    {
        $this->email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $password_confirm = $_POST['password_confirm'] ?? '';

        if ($this->form_validate->is_empty($this->email)) {
            $this->errors['email'] = 'ایمیل را وارد کنید.';
        } elseif (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            $this->errors['email'] = 'ایمیل معتبر وارد کنید.';
        }

        if ($this->form_validate->is_empty($password)) {
            $this->errors['password'] = 'گذرواژه را وارد کنید.';
        }

        if ($password !== $password_confirm) {
            $this->errors['password_confirm'] = 'تایید گذرواژه با گذرواژه مطابقت ندارد.';
        }



        if (email_exists($this->email)) {
            $this->errors[] = 'این ایمیل قبلا ثبت شده است.';

        }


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


        // ایجاد کاربر جدید با ایمیل به عنوان نام کاربری
        $user_id = wp_create_user($this->email, $password, $this->email);

        if (is_wp_error($user_id)) {
            $this->errors[] = $user_id->get_error_message();
            return;
        }
         update_user_meta($user_id,"mo_last_update",time()) ;
        // لاگین خودکار پس از ثبت نام
        wp_set_current_user($user_id);
        wp_set_auth_cookie($user_id);
        do_action('wp_login', $this->email, get_user_by('ID', $user_id));

        wp_redirect(Helper::route("home"));
        exit;
    }
}
