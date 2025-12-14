<?php

namespace App\controller;

use App\inc\Excel;
use App\model\notice;
use App\model\user;

class registerPlayersWithExcel extends controller
{
    public $notice;
    public $title = "ثبت نام کاربران با اکسل";

    protected $userModel;
    protected $excel_file;

    public function __construct()
    {
        parent::__construct();
        $this->notice = new notice();
    }

    /**
     * متد اصلی: نمایش فرم و پردازش POST
     * Single Responsibility: فقط index مدیریت UI و flow.
     */
    public function index()
    {
        // پردازش POST اگر وجود داشته باشد (قبل از نمایش)
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'import_excel_players') {
            // چک nonce برای امنیت
            if (!wp_verify_nonce($_POST['excel_nonce'], 'import_excel_nonce')) {
                $this->notice->set_notice('nonce_error', 'عملیات نامعتبر است.', 'error');
                $this->renderForm();
                return;
            }
            $this->handleRegistration();
            // بعد از handle، renderForm فراخوانی می‌شود (در handle مدیریت شده)
            return;
        }

        // نمایش فرم
        $this->renderForm();
    }

    public function generateStrongPassword($length = 12) {
        // کاراکترهای ممکن: حروف کوچک، بزرگ، اعداد و نمادها
        $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()_-+=[]{}|;:,.<>?';

        $password = '';
        for ($i = 0; $i < $length; $i++) {
            // انتخاب تصادفی یک کاراکتر
            $password .= $characters[random_int(0, strlen($characters) - 1)];
        }

        return $password;
    }

    /**
     * پردازش ثبت نام: validation و ایجاد پست‌ها
     * Open/Closed: می‌توان validation را override کرد.
     */
    protected function handleRegistration(): void
    {
        $this->excel_file = $_FILES['excel_file'] ?? null;
        // Validation اولیه
        $validation_result = $this->validateRegistration($this->excel_file);
        if (is_wp_error($validation_result)) {
            $this->notice->set_notice('validation_error', $validation_result->get_error_message(), 'error');
            $this->renderForm(); // نمایش فرم با notice error
            return;
        }

        $excel = new Excel();
        $result = $excel->import($this->excel_file);
        $users = $result['users'];

        foreach ($users as $user)
        {


            $user_login = $user["mobile"];
            $first_name = $user["name"] ;
            $last_name = $user["last_name"] ;
            $user_email = $user["email"];
            $user_mobile = $user["mobile"];
            $national_code = $user["melicode"];

// بررسی وجود کاربر با ایمیل یا نام کاربری
            $existing_user = false;

// اول با ایمیل چک کنیم
            if (!empty($user_email) && email_exists($user_email)) {
                $existing_user = get_user_by('email', $user_email);
            }
// اگر با ایمیل پیدا نشد، با نام کاربری چک کنیم
            elseif (!empty($user_login) && username_exists($user_login)) {
                $existing_user = get_user_by('login', $user_login);
            }

            if ($existing_user) {
                // کاربر موجود است - فقط موبایل را آپدیت می‌کنیم
                $user_id = $existing_user->ID;

                $user_id_afther_update = wp_update_user([
                    'ID'          => $user_id, // آیدی کاربر برای به‌روزرسانی
                    'first_name'  => $first_name,
                    'last_name'   => $last_name,
                    'user_email'  => $user_email,
                    // سایر فیلدها
                ]);

                update_user_meta($user_id, 'user_mobile', $user_mobile);



                $this->notice->set_notice('updateusermobile'.$user_id, 'موبایل کاربر با موفقیت به‌روزرسانی شد.', 'success');

            } else {
                // کاربر جدید - ایجاد کاربر
                $user_id = wp_insert_user([
                    'user_login' => $user_login,
                    'user_pass'  => $this->generateStrongPassword(),
                    'user_email' => $user_email,
                    'first_name'  => $first_name,
                    'last_name'   => $last_name,
                    'role'       => 'mo_player',
                ]);

                if(is_wp_error($user_id)){
                    foreach ($user_id->errors as $key => $value){
                        $this->notice->set_notice($key, $value[0], 'error');
                    }
                }

                if (!is_wp_error($user_id)) {
                    $this->notice->set_notice('success', 'کاربر جدید با موفقیت ثبت شد.', 'success');
                    // ذخیره متاهای کاربر
                    update_user_meta($user_id, 'user_mobile', $user_mobile);
                    update_user_meta($user_id, 'national_code', $national_code);
                }
            }
        }

        $errors = $result['errors'];
        if (!empty($errors))
        {
            $i = 1;
            $this->notice->set_notice('error-'.$i, 'برخی ردیف ها ب دلایل زیر ثبت نشدند : ', 'error');
            foreach ($errors as $error)
            {
                $i++;
                $this->notice->set_notice('error-'.$i, $error, 'error');
            }
        }

        $this->renderForm();
    }

    /**
     * Validation کلی ثبت نام
     * Liskov: می‌تواند جایگزین validation عمومی شود.
     */
    protected function validateRegistration($excel_file)
    {
        $errors = new \WP_Error();

        // چک match_id
        if (
            !isset($excel_file) ||
            $excel_file['error'] !== 0 ||
            empty($excel_file['tmp_name'])
        ) {
            $errors->add('no_excel_file', 'یچ فایلی ارسال نشد یا فایل معتبر نیست.');
        }

        return $errors->has_errors() ? $errors : true;
    }


    /**
     * نمایش فرم ثبت نام
     * Single Responsibility: فقط رندر UI.
     */
    private function renderForm(): void
    {

        $this->render_view('wordpress_admin_panel/register_users_with_excel', [
            'notices' => $this->notice->show_notices_bootrtrap($this->notice),
        ], 0);
    }



}
