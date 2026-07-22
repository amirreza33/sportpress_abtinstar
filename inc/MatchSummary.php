<?php

namespace App\inc;

use AsInc\Helper;

class MatchSummary
{
//    private const $DEFAULT_AVATAR = '';
    private static string $DEFAULT_AVATAR = '';
    private const LIMIT_PER_PAGE = 10; // همان limit مورد نظر شما

    private int $page_num;

    public function __construct(int $page_num = 1)
    {
        // اطمینان از اینکه شماره صفحه همیشه مثبت است
        $this->page_num = max(1, $page_num);
        self::$DEFAULT_AVATAR =  Helper::getAvatar('default_avatar_attachment_id');
    }

    /**
     * دریافت لیست مسابقات با محاسبات دقیق صفحه بندی
     */
//    public function getSummary(string $after_date): array
    public function getSummary(int $upcoming_days): array
    {
        // 1. زمان فعلی (همین لحظه)
        $current_time = time();

// 2. زمان پایان (همین لحظه + تعداد روزهای وارد شده)
        $end_time = strtotime("+" . $upcoming_days . " days", $current_time);

        // محاسبه آفست بر اساس فرمول : (page_num - 1) * limit
        $offset = ($this->page_num - 1) * self::LIMIT_PER_PAGE;

        // دریافت داده‌ها مستقیماً از دیتابیس با استفاده از JOIN
        $schedules = $this->fetchSchedulesWithJoins($current_time,$end_time, self::LIMIT_PER_PAGE, $offset);

        if (empty($schedules)) {
            return [];
        }

        $results  = [];
        $page_id  = get_option('as_player_game_details_page_id');
        $base_url = get_permalink($page_id);

        $page_id_live                      = get_option('as_gallery_live_page_id');
        $page_live_url                 = get_permalink($page_id_live);

        $page_id_player_single     = get_option('as_player_single_page_id');
        $page_url_player_single    = get_permalink($page_id_player_single);

        foreach ($schedules as $row) {
            // تمام اطلاعات مورد نیاز (title, match_id و غیره) از کوئری JOIN آمده است
            $game_post_id = $row->game_post_id;

            $check_iframe = metadata_exists('post', $game_post_id, '_link_aparat');

            $p1_id        = get_post_meta($game_post_id, 'player_1', true);
            $p2_id       = get_post_meta($game_post_id, 'player_2', true);

            $user_1 = get_post_meta($p1_id, 'user_id', true);
            $user_2 = get_post_meta($p2_id, 'user_id', true);

            $player1     = $this->formatPlayerData($user_1,$page_url_player_single);
            $player1['player_id'] = $p1_id;
            $player2     = $this->formatPlayerData($user_2,$page_url_player_single);
            $player2['player_id'] = $p2_id;
            $match_name  =  get_the_title($row->match_id);

            if ($player1 && $player2) {
                $results[] = [
                    'start_date_timestamp' => (int) $row->start_date,
                    'start_date'       => jdate('F d', $row->start_date),
                    'start_time'       => jdate('H:i', $row->start_date),
                    'match_name' => $match_name,
                    'player_one' => $player1,
                    'player_two' => $player2,
                    'link'       => add_query_arg('game_id', $game_post_id, $base_url),
                    'live'       => add_query_arg('game_id', $game_post_id, $page_live_url),
                    'iframe'     => $check_iframe,
                    'status'     => get_post_meta($game_post_id, 'mo_game_status', true),
                ];
            }
        }

        return $results;
    }

    /**
     * کوئری بهینه شده با JOIN برای حذف N+1 و اعمال Pagination دقیق
     */
    private function fetchSchedulesWithJoins(string $start_date,string $end_date, int $limit, int $offset): array
    {
        global $wpdb;
        $prefix = $wpdb->prefix;

        /**
         * این کوئری تمام فیلترها را در یک مرحله انجام می‌دهد:
         * 1. پیدا کردن پست‌های mo_game که match_id آن‌ها با جدول schedules یکی است.
         * 2. چک کردن تمام متاها (position, round, table, status) در همان مرحله.
         * 3. اعمال Pagination با LIMIT و OFFSET.
         */
        $query = "
            SELECT 
                gs.*, 
                p.ID as game_post_id,
                p.post_title as game_title
            FROM {$prefix}game_schedules gs
            -- اتصال به جدول پست‌ها از طریق متا
            INNER JOIN {$prefix}postmeta pm_match ON pm_match.meta_key = 'match_id'
            INNER JOIN {$prefix}posts p ON p.ID = pm_match.post_id
            -- اتصال برای فیلتر کردن بر اساس مقادیر جدول schedules
            INNER JOIN {$prefix}postmeta pm_pos1 ON p.ID = pm_pos1.post_id AND pm_pos1.meta_key = 'position_1'
            INNER JOIN {$prefix}postmeta pm_pos2 ON p.ID = pm_pos2.post_id AND pm_pos2.meta_key = 'position_2'
            INNER JOIN {$prefix}postmeta pm_round ON p.ID = pm_round.post_id AND pm_round.meta_key = 'round_number'
            INNER JOIN {$prefix}postmeta pm_table ON p.ID = pm_table.post_id AND pm_table.meta_key = 'table_type'
            INNER JOIN {$prefix}postmeta pm_status ON p.ID = pm_status.post_id AND pm_status.meta_key = 'mo_game_status'
            
            WHERE 
              gs.start_date >= %d
              AND gs.start_date <= %d
              AND pm_match.meta_value = gs.match_id  -- تطبیق ID مسابقه
              AND p.post_type = 'mo_game'             -- فقط پست‌های بازی
              AND pm_pos1.meta_value = gs.player_1_position
              AND pm_pos2.meta_value = gs.player_2_position
              AND pm_round.meta_value = gs.round_number
              AND pm_table.meta_value = gs.game_type
              AND pm_status.meta_value != 'mo_end' -- فیلتر وضعیت بازی
            
            GROUP BY gs.id
            ORDER BY gs.start_date ASC
            LIMIT %d OFFSET %d
            
        ";

//        return $wpdb->get_results($wpdb->prepare($query, $after_date, $limit, $offset));
        return $wpdb->get_results($wpdb->prepare($query, $start_date, $end_date, $limit, $offset));
    }

    public function formatPlayerData($user_id,$page_url_player_single): ?array
    {
        if (!$user_id) return null;

        $user = get_userdata($user_id);
        if (!$user) return null;

        return [
            'id'           => $user->ID,
            'display_name' => $user->display_name ?? 'نامشخص',
            'avatar'       => get_user_meta($user->ID, 'avatar_url', true) ?: self::$DEFAULT_AVATAR,
            'link'    =>  add_query_arg('player_id', $user->ID, $page_url_player_single),
        ];
    }

    public function formatPlayerDataOnlyIDAndName($user_id): ?array
    {
        if (!$user_id) return null;

        $user = get_userdata($user_id);
        if (!$user) return null;

        return [
            'id'           => $user->ID,
            'display_name' => $user->display_name ?? 'نامشخص',
        ];
    }
}
