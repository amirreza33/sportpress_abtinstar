<?php

namespace App\controller;

use App\model\user;
use AsInc\Helper;

/**
 * PlayersListController: کنترلر برای نمایش لیست بازیکنان
 * - عمومی (بدون ارث‌بری از dashboard).
 * - گرفتن همه کاربران با نقش 'player' (حتی اگر چند نقش داشته باشند).
 * - محاسبه رتبه/امتیاز هر بازیکن (بر اساس بردها در مسابقات).
 * - جستجو بر اساس نام بازیکن.
 * - خروجی: آرایه داده‌ها برای تمپلیت.
 */
class playersListController
{
    private $userModel;
    private $per_page = 49; // تعداد بازیکن در هر صفحه

    public function __construct()
    {
        $this->userModel = user::get_instance();
    }

    /**
     * متد اصلی: گرفتن پارامترها، آماده‌سازی داده‌ها، return آرایه داده‌ها
     * @return array آرایه داده‌ها برای تمپلیت
     */
    public function index(): array
    {
        $search = sanitize_text_field($_GET['search'] ?? '');
        // دریافت شماره صفحه فعلی از URL
        $current_page = max(1, intval($_GET['page_num'] ?? 1));

        // گرفتن لیست بازیکنان
        $players       = $this->get_players_list($search, $current_page);
        $total_players = $this->get_total_players_count($search);

        // آماده‌سازی داده‌ها برای تمپلیت
        $data = [];
        $page_id     = get_option('as_player_single_page_id');
        $page_url    = get_permalink($page_id);
        foreach ($players as $player) {
            $player_id = $player->ID;
            $score = $this->calculate_user_score($player_id); // محاسبه امتیاز
            $data[] = [
                'id' => $player_id,
                'name' => $player->display_name,
                'avatar' => $this->userModel->get_avatar_url($player_id),
                'ranking' => $score, // رتبه/امتیاز
                'url' => $page_url."?player_id=$player_id", // فرض URL تمپلیت
            ];
        }

        return [
            'players' => $data,
            'search' => $search,
            'pagination' => [
                'current_page' => $current_page,
                'total_pages'  => ceil($total_players / $this->per_page),
                'total_items'  => $total_players
            ]
        ];
    }

    /**
     * تابع جدید برای محاسبه تعداد کل بازیکنان جهت صفحه‌بندی
     */
    private function get_total_players_count(string $search = ''): int
    {
        $args = [
            'role'   => ['mo_player'],
            'fields' => 'ID', // بهینه برای سرعت: فقط آی‌دی‌ها را بگیر
        ];

        if (!empty($search)) {
            $args['search'] = '*' . esc_sql($search) . '*';
            $args['search_columns'] = ['display_name'];
        }

        $users = get_users($args);
        return count($users);
    }

    /**
     * گرفتن لیست کاربران با نقش 'player' (حتی چند نقش)
     * @param string $search عبارت جستجو
     * @return array آرایه کاربران
     */
    private function get_players_list(string $search = '', int $current_page = 1): array
    {
        // ۱. اول همه‌ی بازیکنان ویژه را بگیر
        $featured_args = [
            'role'    => ['mo_player'],
            'number'  => -1,
            'orderby' => 'display_name',
            'order'   => 'ASC',
            'meta_query' => [
                [
                    'key'     => 'is_featured_player',
                    'value'   => '1',
                    'compare' => '=',
                ],
            ],
        ];

        if (!empty($search)) {
            $featured_args['search'] = '*' . esc_sql($search) . '*';
            $featured_args['search_columns'] = ['display_name'];
        }

        $featured_players = get_users($featured_args);

        // بازیکنان ویژه ابتدا بر اساس اولویت عددی مرتب می‌شوند.
        // بازیکن ویژه‌ای که اولویت ندارد، بعد از بازیکنان دارای اولویت قرار می‌گیرد.
        $featured_priorities = [];
        foreach ($featured_players as $featured_player) {
            $raw_priority = get_user_meta($featured_player->ID, 'featured_player_priority', true);
            $featured_priorities[$featured_player->ID] = is_numeric($raw_priority) && (int) $raw_priority > 0
                ? (int) $raw_priority
                : null;
        }

        usort($featured_players, static function ($first, $second) use ($featured_priorities): int {
            $first_priority = $featured_priorities[$first->ID] ?? null;
            $second_priority = $featured_priorities[$second->ID] ?? null;

            if ($first_priority === null && $second_priority !== null) {
                return 1;
            }

            if ($first_priority !== null && $second_priority === null) {
                return -1;
            }

            if ($first_priority !== $second_priority) {
                return ($first_priority ?? PHP_INT_MAX) <=> ($second_priority ?? PHP_INT_MAX);
            }

            return strcasecmp($first->display_name, $second->display_name);
        });

        $featured_ids     = wp_list_pluck($featured_players, 'ID');

        // ۲. بقیه‌ی بازیکنان (غیر ویژه)
        $normal_args = [
            'role'    => ['mo_player'],
            'number'  => -1,
            'orderby' => 'display_name',
            'order'   => 'ASC',
        ];

        if (!empty($search)) {
            $normal_args['search'] = '*' . esc_sql($search) . '*';
            $normal_args['search_columns'] = ['display_name'];
        }

        if (!empty($featured_ids)) {
            $normal_args['exclude'] = $featured_ids;
        }

        $normal_players = get_users($normal_args);

        // ۳. ادغام: ویژه‌ها اول
        $all_players = array_merge($featured_players, $normal_players);

        // ۴. صفحه‌بندی دستی
        $offset        = ($current_page - 1) * $this->per_page;
        $paged_players = array_slice($all_players, $offset, $this->per_page);

        return $paged_players;
    }

    /**
     * محاسبه امتیاز کل کاربر (بر اساس بردها در مسابقات) - کپی از playerSingleController
     * @param int $player_id
     * @return int
     */
    private function calculate_user_score(int $player_id): int
    {
        // مرحله 1: گرفتن IDهای ثبت‌نام (registration IDs)
        $registration_ids = $this->get_registration_ids($player_id);

        // مرحله 2: شمارش تعداد بردها
        $win_count = $this->get_win_count($registration_ids);

        // مرحله 3: محاسبه امتیاز (برد × 3)
        return $this->calculate_score($win_count);
    }

    /**
     * گرفتن IDهای پست‌های ثبت‌نام (mo_r_match_user) برای کاربر - کپی از playerSingleController
     * @param int $player_id
     * @return array
     */
    private function get_registration_ids(int $player_id): array
    {
        $args = [
            'post_type' => 'mo_r_match_user',
            'posts_per_page' => -1,
            'meta_query' => [
                [
                    'key' => 'user_id',
                    'value' => $player_id,
                    'compare' => '=',
                ],
            ],
            'fields' => 'ids', // فقط IDها
        ];

        return get_posts($args);
    }

    /**
     * شمارش تعداد بردها در بازی‌ها (final_winner_id برابر با یکی از registration IDs) - کپی از playerSingleController
     * @param array $registration_ids
     * @return int
     */
    private function get_win_count(array $registration_ids): int
    {
        if (empty($registration_ids)) {
            return 0;
        }

        $win_count = 0;

        // حلقه روی registration IDs
        foreach ($registration_ids as $reg_id) {
            // کوئری بازی‌ها که final_winner_id برابر با reg_id
            $args = [
                'post_type' => 'mo_game',
                'posts_per_page' => -1,
                'meta_query' => [
                    [
                        'key' => 'final_winner_id',
                        'value' => $reg_id,
                        'compare' => '=',
                    ],
                ],
                'fields' => 'ids',
            ];

            $wins = get_posts($args);
            $win_count += count($wins);
        }

        return $win_count;
    }

    /**
     * محاسبه امتیاز نهایی (برد × 3) - کپی از playerSingleController
     * @param int $win_count
     * @return int
     */
    private function calculate_score(int $win_count): int
    {
        return $win_count * 3;
    }
}
