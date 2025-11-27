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
            $user_id = wp_insert_user([
                'user_login' => $user[0],
                'user_pass'  => '123456',
                'user_email' => $user[7],
            ]);
            if (!is_wp_error($user_id)) {
                $this->notice->set_notice('success', 'کاربران با موفقیت ثبت شدند.', 'success');
                // ذخیره متاهای کاربر
                update_user_meta($user_id, 'phone', $user[3]);
                update_user_meta($user_id, 'national_code', $user[2]);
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
