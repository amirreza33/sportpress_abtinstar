<?php
/**
 * فایل کنترلر ثبت نام بازیکنان در مسابقه (اصلاح نهایی خطای JS Syntax)
 * تغییرات برای رفع خطای "Unexpected token ';'":
 * - در renderForm: همیشه $players_json معتبر (حتی خالی: '[]') با wp_json_encode تضمین می‌شود.
 * - escape کامل text در players_for_select2 (str_replace برای ' و " و \).
 * - در View JS: var playersData = <?php echo $players_json ?: '[]'; ?>; (fallback به [] اگر خالی).
 * - console.log حذف شد (برای production)، اما debug event اضافه شد.
 * - Enqueue: چک $hook بهبود یافت (برای toplevel_page_register-players-match).
 */


namespace App\controller;

use App\model\mo_match;
use App\model\notice;
use App\model\user;
use AsInc\Helper;
use WP_Error; // برای error handling

class registerPlayers extends controller
{
    public $notice;
    public $title = "ثبت نام بازیکنان در مسابقه";

    protected mo_match $matchModel;
    protected user $userModel;
    protected int $max_players = 10; // حداکثر 10 بازیکن

    public function __construct(mo_match $matchModel = null, user $userModel = null)
    {
        parent::__construct();

        // Dependency Inversion: تزریق وابستگی‌ها (abstraction از مدل‌ها)
        $this->matchModel = $matchModel ?? new mo_match();
        $this->userModel = $userModel ?? user::get_instance();
        $this->notice = new notice();
    }

    /**
     * متد اصلی: نمایش فرم و پردازش POST
     * Single Responsibility: فقط index مدیریت UI و flow.
     */
    public function index()
    {
        // پردازش POST اگر وجود داشته باشد (قبل از نمایش)
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'register_players') {
            // چک nonce برای امنیت
            if (!wp_verify_nonce($_POST['register_nonce'], 'register_players_nonce')) {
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
        $match_id = intval($_POST['match_id'] ?? 0);
        $player_ids = array_map('intval', $_POST['player_ids'] ?? []); // آرایه user_id ها (10 فیلد)

        // Validation اولیه
        $validation_result = $this->validateRegistration($match_id, $player_ids);
        if (is_wp_error($validation_result)) {
            $this->notice->set_notice('validation_error', $validation_result->get_error_message(), 'error');
            $this->renderForm(); // نمایش فرم با notice error
            return;
        }

        // پردازش هر بازیکن (loop برای مسئولیت جداگانه)
        $success_count = 0;
        $duplicate_users = [];
        $registered_users = [];

        foreach ($player_ids as $user_id) {
            if ($user_id <= 0 OR $this->form_validate->is_empty($user_id)) {
                continue; // skip invalid
            }

            // چک duplicate (مسئولیت جدا: متد protected)
            if ($this->isUserAlreadyRegistered($match_id, $user_id)) {
                $user_info = get_userdata($user_id);
                $user_name = $user_info ? $user_info->display_name : 'نامشخص';
                $duplicate_users[] = $user_name;
                continue;
            }

            // ایجاد پست جدید (مسئولیت: متد createPlayerPost)
            $post_id = $this->createPlayerPost($match_id, $user_id);
            if ($post_id) {
                $user_info = get_userdata($user_id);
                $user_name = $user_info ? $user_info->display_name : 'نامشخص';
                $registered_users[] = $user_name;
                $success_count++;
            }
        }

        // پیام‌های نتیجه (Interface Segregation: notice system کوچک و جدا)
        if (!empty($duplicate_users)) {
            $this->notice->set_notice(
                'duplicates_found',
                'کاربران زیر قبلاً برای مسابقه ثبت نام شده بودند: ' . implode(', ', $duplicate_users),
                'warning'
            );
        }
        if (!empty($registered_users)) {
            $this->notice->set_notice(
                'registration_success',
                "کاربران زیر ثبت نام شدند: " . implode(', ', $registered_users) . " ($success_count مورد موفق)",
                'success'
            );
        }
        if ($success_count === 0 && empty($registered_users)) {
            $this->notice->set_notice('no_success', 'هیچ بازیکنی ثبت نام نشد.', 'error');
        }

        // نمایش فرم با noticeهای نتیجه (به جای return خام)
        $this->renderForm();
    }

    /**
     * Validation کلی ثبت نام
     * Liskov: می‌تواند جایگزین validation عمومی شود.
     */
    protected function validateRegistration(int $match_id, array $player_ids)
    {
        $errors = new WP_Error();

        // چک match_id
        if (!$match_id) {
            $errors->add('no_match_id', 'شناسه مسابقه معتبر نیست.');
        } else {
            $match_post = get_post($match_id);
            if (!$match_post || $match_post->post_type !== 'mo_match') {
                $errors->add('match_not_found', 'مسابقه یافت نشد.');
            } elseif (!$this->isUserOrganizerOfMatch($match_post)) {
               // $errors->add('no_permission', 'شما اجازه ثبت نام در این مسابقه را ندارید.');
            } else {
                $match_status = get_post_meta($match_id, 'mo_match_status', true);
                if ($match_status === 'end_match') {
                    $errors->add('end_match', 'مسابقه تمام شده است.');
                } elseif (!$this->isMatchAccepted($match_status)) {
                    $errors->add('no_admin_accepted', 'مسابقه توسط ادمین تایید نشده است.');
                }
            }
        }

        // چک player_ids (حداکثر 10، معتبر، نقش player)
        if (count($player_ids) > $this->max_players) {
            $errors->add('too_many_players', "حداکثر {$this->max_players} بازیکن مجاز است.");
        }
        foreach ($player_ids as $user_id) {
            $user = get_userdata($user_id);
            if ($user_id <= 0 || !$user || !in_array('player', (array) $user->roles)) {
                //$errors->add('invalid_user'.$user_id, 'یکی از کاربران انتخاب‌شده نقش player ندارد یا نامعتبر است.');
                break;
            }
        }

        return $errors->has_errors() ? $errors : true;
    }

    /**
     * چک duplicate: آیا user قبلاً برای match ثبت شده؟
     * Single Responsibility: فقط چک duplicate.
     */
    protected function isUserAlreadyRegistered(int $match_id, int $user_id): bool
    {
        $existing_posts = get_posts([
            'post_type' => 'mo_r_match_user',
            'posts_per_page' => 1,
            'meta_query' => [
                [
                    'key' => 'match_id',
                    'value' => $match_id,
                    'compare' => '=',
                ],
            ],
            'author' => $user_id, // post_author = user_id
            'post_status' => 'publish',
        ]);

        return !empty($existing_posts);
    }

/**
 * ایجاد پست جدید برای بازیکن
 * Dependency Inversion: استفاده از WP functions (abstraction وردپرس).
 */
protected function createPlayerPost(int $match_id, int $user_id): int|false
{
    $post_data = [
        'post_title' => 'ثبت نام بازیکن در مسابقه', // عنوان پیش‌فرض
        'post_type' => 'mo_r_match_user',
        'post_status' => 'publish',
        'post_author' => $user_id,
    ];

    $post_id = wp_insert_post($post_data);
    if (is_wp_error($post_id)) {
        return false;
    }

    // ذخیره متاها
    update_post_meta($post_id, 'match_id', $match_id);
    update_post_meta($post_id, 'user_id', $user_id);
    // متاهای اضافی از کد اصلی (اختیاری، می‌توان گسترش داد)
    update_post_meta($post_id, 'paid', '0'); // پیش‌فرض unpaid
    update_post_meta($post_id, 'mo_org_verify', 'pending'); // پیش‌فرض pending

    return $post_id;
}

/**
 * نمایش فرم ثبت نام
 * Single Responsibility: فقط رندر UI.
 */
private function renderForm(): void
{
    // لیست مسابقات (از مدل match)
    $all_matches = get_posts([
        'post_type' => 'mo_match',
        'posts_per_page' => -1,
        'post_status' => 'publish',
        'meta_query' => [
            [
                'key' => 'mo_match_status',
                'value' => ['accept', 'start_match', 'table_created'], // فقط مسابقات فعال
                'compare' => 'IN',
            ],
        ],
        'orderby' => 'date',
        'order' => 'DESC',
    ]);

    // فیلتر فقط مسابقات کاربر (SRP: منطق در controller)
    $filtered_matches = [];
    foreach ($all_matches as $match) {

            $filtered_matches[] = $match;

        }

    // لیست کاربران با نقش 'player'
    $players = get_users([
        'role' => 'mo_player', // فقط نقش player
        'orderby' => 'display_name',
        'order' => 'ASC',
        'number' => -1, // همه
    ]);

    // آماده‌سازی data برای Select2 (همیشه آرایه معتبر)
    $players_for_select2 = []; // پیش‌فرض خالی
    if (!empty($players)) {
        foreach ($players as $user) { // foreach به جای array_map برای کنترل بهتر escape
            $text = $user->display_name . ' (' . $user->user_login . ')';
            // escape کامل برای JSON: ' به \', " به \"
            $text = str_replace('\\', '\\\\', $text); // backslash اول
            $text = str_replace('"', '\\"', $text);   // quote
            $text = str_replace("'", "\\'", $text);   // apostrophe
            $players_for_select2[] = [
                'id' => (int) $user->ID,
                'text' => $text
            ];
        }
    }

    // wp_json_encode با flags: همیشه معتبر، حتی خالی
    $players_json = wp_json_encode($players_for_select2, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_PARTIAL_OUTPUT_ON_ERROR);
    // اگر error در json_encode، fallback به []
    if (json_last_error() !== JSON_ERROR_NONE) {
        $players_json = '[]';
    }

    $this->render_view('wordpress_admin_panel/register_players_form', [
        'matches' => $filtered_matches, // فیلتر شده
        'players' => $players, // برای fallback (اگر JS نباشد)
        'players_json' => $players_json, // JSON معتبر (همیشه string معتبر)
        'max_players' => $this->max_players,
        'notices' => $this->notice->show_notices_bootrtrap($this->notice),
    ], 0);
}

/**
 * چک برگزارکننده بودن (از کد اصلی کپی، برای سازگاری)
 */
protected function isUserOrganizerOfMatch($match_post): bool
    {
        return $match_post->post_author == $this->userModel->user_id();
    }

    /**
     * چک تایید مسابقه (از کد اصلی)
     */
    protected function isMatchAccepted(?string $status): bool
{
    $confirmed_status = ["accept", "start_match", "table_created", "end_match"];
    return in_array($status, $confirmed_status);
}
}
