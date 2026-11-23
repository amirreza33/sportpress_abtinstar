<?php

namespace App\controller;

use App\inc\Excel;
use App\model\notice;
use App\model\user;
use App\inc\PersianNameMatcher; // ← در بالای فایل بعد از use App\inc\Excel;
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
        $validation_result = $this->validateRegistration($this->excel_file);
        if (is_wp_error($validation_result)) {
            $this->notice->set_notice('validation_error', $validation_result->get_error_message(), 'error');
            $this->renderForm();
            return;
        }

        $excel  = new Excel();
        $result = $excel->import($this->excel_file);
        $users  = $result['users'];
        $errors = $result['errors'];

        // لیست نام‌های موجود (بار اول) – برای چک شباهت
        $existingNames = $this->get_all_existing_names();          // [id => 'first last', ...]
        $prenormalized = PersianNameMatcher::prenormalize($existingNames);

        foreach ($users as $user) {
            $first_name    = $this->normalize_spaces($user['name']);
            $last_name     = $this->normalize_spaces($user['last_name']);
            $user_mobile   = $user['mobile'];
            $user_email    = $user['email'];
            $national_code = $user['melicode'];

            // ─── مرحله ۱: چک ایمیل / موبایل (منطق قبلی = آپدیت) ───
            $existing_user = false;

            if (!empty($user_email) && email_exists($user_email)) {
                $existing_user = get_user_by('email', $user_email);
            } elseif (!empty($user_mobile) && username_exists($user_mobile)) {
                $existing_user = get_user_by('login', $user_mobile);
            }

            if ($existing_user) {
                $user_id = $existing_user->ID;

                $update_data = [
                    'ID'         => $user_id,
                    'first_name' => $first_name,
                    'last_name'  => $last_name,
                ];
                if (!empty($user_email)) {
                    $update_data['user_email'] = $user_email;
                }

                $update_result = wp_update_user($update_data);

                if (is_wp_error($update_result)) {
                    foreach ($update_result->errors as $k => $v) {
                        $this->notice->set_notice('upd_' . $user_id . '_' . $k, $v[0], 'error');
                    }
                    continue;
                }

                if (!empty($user_mobile)) {
                    update_user_meta($user_id, 'user_mobile', $user_mobile);
                }
                if (!empty($national_code)) {
                    update_user_meta($user_id, 'national_code', $national_code);
                }

                // بروزرسانی کش نام
                $full = trim($first_name . ' ' . $last_name);
                $existingNames[$user_id] = $full;
                $prenormalized[$user_id] = [
                    'raw'        => $full,
                    'normalized' => PersianNameMatcher::normalize($full),
                ];

                $this->notice->set_notice(
                    'upd_' . $user_id,
                    "کاربر «{$first_name} {$last_name}» به‌روزرسانی شد.",
                    'success'
                );
                continue;
            }

            // ─── مرحله ۲: چک شباهت نام ≥ ۹۰٪ (منطق جدید) ───
            $fullName = trim($first_name . ' ' . $last_name);
            $check    = PersianNameMatcher::findDuplicate($fullName, $prenormalized, 90.0);

            if ($check['dup']) {
                $pct = round($check['percent'], 1);
                $this->notice->set_notice(
                    'dup_' . $user['sheet'] . '_' . $user['row'],
                    "ردیف «{$fullName}» مشابه «{$check['matched_name']}» ({$pct}٪) در سیستم موجود است و ثبت نشد.",
                    'error'
                );
                continue;
            }

            // ─── مرحله ۳: ساخت کاربر جدید ───
            // user_login
            if (!empty($user_mobile)) {
                $user_login = $user_mobile;
            } else {
                $base = 'player_' . wp_generate_password(8, false, false);
                $user_login = $base;
                $j = 1;
                while (username_exists($user_login)) {
                    $user_login = $base . $j++;
                }
            }

            // ایمیل

            if (empty($user_email)) {
                $user_email = PersianNameMatcher::generate_unique_email($first_name, $last_name);
            }

            $user_id = wp_insert_user([
                'user_login' => $user_login,
                'user_pass'  => $this->generateStrongPassword(),
                'user_email' => $user_email,
                'first_name' => $first_name,
                'last_name'  => $last_name,
                'role'       => 'mo_player',
            ]);

            if (is_wp_error($user_id)) {
                foreach ($user_id->errors as $k => $v) {
                    $this->notice->set_notice(
                        'new_' . $user['sheet'] . '_' . $user['row'] . '_' . $k,
                        $v[0],
                        'error'
                    );
                }
                continue;
            }

            $this->notice->set_notice(
                'new_' . $user_id,
                "کاربر جدید «{$first_name} {$last_name}» ثبت شد.",
                'success'
            );

            if (!empty($user_mobile)) {
                update_user_meta($user_id, 'user_mobile', $user_mobile);
            }
            if (!empty($national_code)) {
                update_user_meta($user_id, 'national_code', $national_code);
            }

            // اضافه به کش تا ردیف‌های بعدی هم با آن مقایسه شوند
            $existingNames[$user_id] = $fullName;
            $prenormalized[$user_id] = [
                'raw'        => $fullName,
                'normalized' => PersianNameMatcher::normalize($fullName),
            ];
        }

        // نمایش خطاهای اعتبارسنجی اکسل
        if (!empty($errors)) {
            $i = 1;
            $this->notice->set_notice('error_' . $i, 'برخی ردیف‌ها به دلایل زیر ثبت نشدند:', 'error');
            foreach ($errors as $error) {
                $i++;
                $this->notice->set_notice('error_' . $i, $error, 'error');
            }
        }

        $this->renderForm();
    }

    /** گرفتن لیست کاربران موجود به شکل [user_id => 'first last'] */
    protected function get_all_existing_names(): array
    {
        global $wpdb;

        $results = $wpdb->get_results("
        SELECT u.ID,
               MAX(CASE WHEN m.meta_key = 'first_name' THEN m.meta_value END) AS first_name,
               MAX(CASE WHEN m.meta_key = 'last_name'  THEN m.meta_value END) AS last_name
        FROM {$wpdb->users} u
        LEFT JOIN {$wpdb->usermeta} m ON u.ID = m.user_id
        WHERE m.meta_key IN ('first_name', 'last_name')
        GROUP BY u.ID
    ");

        $names = [];
        foreach ($results as $r) {
            $full = trim(($r->first_name ?? '') . ' ' . ($r->last_name ?? ''));
            if ($full !== '') {
                $names[(int) $r->ID] = $full;
            }
        }
        return $names;
    }

    /** یکسان‌سازی فاصله‌ها (قبل از ذخیره در DB) */
    protected function normalize_spaces(string $s): string
    {
        return preg_replace('/\s+/u', ' ', trim($s));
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
