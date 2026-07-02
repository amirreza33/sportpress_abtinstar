<?php

namespace App\controller;

use App\inc\Excel;
use App\model\user;
use AsInc\Helper;

class org_create_round_1 extends dashboard
{
    public function __construct()
    {
        parent::__construct() ;
        $this->user = user::get_instance() ;
    }

    public function index()
    {
        $users = [];
//        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'register_round1_with_excel')
//        {
//            $c = new org_elimination_table();
//            $users = $this->get_excel_data_callback();
//        }
        $this->render_view("org_create_round_1", array(
            'users'             => $users,
            "display_user_name" => $this->user->get_current_user_display_name(),
            "user_avatar" => $this->user->get_avatar_url() ? $this->user->get_avatar_url() : Helper::getAvatar('default_avatar_attachment_id'),

            "display_notice" => $this->notice->show_notices_bootrtrap($this->notice),


        ));
    }

    /**
     * متد اصلی: نمایش فرم و پردازش POST
     * Single Responsibility: فقط index مدیریت UI و flow.
     */
    public function get_excel_data_callback()
    {
        // پردازش POST اگر وجود داشته باشد (قبل از نمایش)
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'register_round1_with_excel')
        {
//            // چک nonce برای امنیت
//            if (!wp_verify_nonce($_POST['excel_nonce'], 'import_excel_nonce')) {
//                $this->notice->set_notice('nonce_error', 'عملیات نامعتبر است.', 'error');
//                $this->renderForm();
//                return;
//            }
            $users = $this->handleRegistration();
            $users = $this->key_players_by_position($users);
            return $users;
//            // بعد از handle، renderForm فراخوانی می‌شود (در handle مدیریت شده)
//            return;
        }
//
        // نمایش فرم
//        $this->renderForm();
    }

    public function key_players_by_position($players)
    {
        $playersByPosition = [];

        foreach ($players as $player) {
            $key = $player[2];          // ستون سوم به عنوان کلید
            $playersByPosition[$key] = [
                'first_name' => $player[0],
                'last_name'  => $player[1],
                'position'   => $player[2]
            ];
        }

        return $playersByPosition;
    }

    /**
     * پردازش ثبت نام: validation و ایجاد پست‌ها
     * Open/Closed: می‌توان validation را override کرد.
     */
    protected function handleRegistration()
    {
        $excel_file = $_FILES['excel_file'] ?? null;
        $match_id   = $_GET['match_id'] ?? 0;
        // Validation اولیه
        $validation_result = $this->validateRegistration($excel_file,$match_id);
        if (is_wp_error($validation_result)) {
            $this->notice->set_notice('validation_error', $validation_result->get_error_message(), 'error');
            $this->renderForm(); // نمایش فرم با notice error
            return;
        }

        $excel = new Excel();
        $result = $excel->import_player($excel_file,$match_id);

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

        return $result['users'];

//        $users = $result['users'];
//
//        foreach ($users as $user)
//        {
//            $user_id = wp_insert_user([
//                'user_login' => $user[0],
//                'user_pass'  => '123456',
//                'user_email' => $user[7],
//            ]);
//            if (!is_wp_error($user_id)) {
//                $this->notice->set_notice('success', 'کاربران با موفقیت ثبت شدند.', 'success');
//                // ذخیره متاهای کاربر
//                update_user_meta($user_id, 'phone', $user[3]);
//                update_user_meta($user_id, 'national_code', $user[2]);
//            }
//        }
//
//        $errors = $result['errors'];
//        if (!empty($errors))
//        {
//            $i = 1;
//            $this->notice->set_notice('error-'.$i, 'برخی ردیف ها ب دلایل زیر ثبت نشدند : ', 'error');
//            foreach ($errors as $error)
//            {
//                $i++;
//                $this->notice->set_notice('error-'.$i, $error, 'error');
//            }
//        }
//
//        $this->renderForm();
    }

    /**
     * Validation کلی ثبت نام
     * Liskov: می‌تواند جایگزین validation عمومی شود.
     */
    protected function validateRegistration($excel_file,$match_id)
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
        if ($match_id != 0)
        {
            //چک شود مسابقه موجود باشد و تایید شده باشد.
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