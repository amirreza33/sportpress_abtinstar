<?php

namespace App\model;

class mo_automatic_match_time extends crud
{
    public $table_name;
    public $wpdb;

    public function __construct()
    {
        global $wpdb;
        $this->wpdb = $wpdb;
        $this->table_name = $wpdb->prefix . 'game_schedules';
        parent::__construct();
    }

    // ... کد موجود (insert, getAll, destroy, idsExistInTable)

    /**
     * گرفتن زمان شروع بازی از دیتابیس (شامل تعیین game_type)
     * - ورودی: game_id, match_id, round, position_1, position_2
     * - خروجی: string فرمت شمسی زمان شروع یا "نامشخص"
     */
    public function get_game_time($game_id, $match_id, $round, $position_1, $position_2) {
        // تعیین game_type بر اساس وضعیت match
        $match_status = get_post_meta($match_id, 'mo_match_status', true);
        $knockout_type = get_post_meta($match_id, 'knockout_table_type', true);
        $game_type = 'winner';  // پیش‌فرض
        if ($match_status === 'create_loser_table') {
            $game_type = 'loser';
            if ($this->get_final_game_id_if_exists($match_id)) {
                $game_type = 'final';
            }
        } elseif ($knockout_type === 'doubleElimination' && $match_status === 'end_match') {
            $game_type = 'final';
        }

        // استفاده از تابع داخلی برای گرفتن زمان
        return $this->get_game_start_time($match_id, $round, $position_1, $position_2, $game_type);
    }

    /**
     * گرفتن زمان شروع بازی بر اساس پارامترهای بازی
     * - ورودی: match_id, round_number, player_1_position, player_2_position, game_type
     * - خروجی: string فرمت شمسی مثل "۱۴۰۴/۰۹/۰۵ ۱۴:۵۶:۰۰" یا "نامشخص" اگر پیدا نشد
     */
    public function get_game_start_time($match_id, $round_number, $player_1_position, $player_2_position, $game_type = 'winner') {
        $result = $this->wpdb->get_var(
            $this->wpdb->prepare(
                "SELECT start_date FROM {$this->table_name} 
                 WHERE match_id = %d AND round_number = %d AND player_1_position = %d AND player_2_position = %d AND game_type = %s 
                 LIMIT 1",
                $match_id, $round_number, $player_1_position, $player_2_position, $game_type
            )
        );

        if ($result) {
            return jdate('H:i:s Y/m/d ', $result);  // تبدیل timestamp به شمسی
        }

        return 'نامشخص';  // اگر رکورد پیدا نشد
    }

    /**
     * Helper: چک وجود final game
     * - خروجی: game_id فینال یا false
     */
    private function get_final_game_id_if_exists($match_id) {
        $post_ids = $this->get_post_ids_by_match_id($match_id);
        if (empty($post_ids)) return false;
        $game_ids = $this->get_game_post_ids($post_ids);
        if (empty($game_ids)) return false;
        return $this->get_final_game_id($post_ids);
    }

    /**
     * Helper: گرفتن post_ids بر اساس match_id
     */
    private function get_post_ids_by_match_id($match_id) {
        return $this->wpdb->get_col($this->wpdb->prepare(
            "SELECT post_id FROM {$this->wpdb->postmeta} WHERE meta_key = %s AND meta_value = %d",
            'match_id', $match_id
        ));
    }

    /**
     * Helper: گرفتن game post_ids از post_ids
     */
    private function get_game_post_ids($post_ids) {
        $placeholders = implode(',', array_fill(0, count($post_ids), '%d'));
        $sql = $this->wpdb->prepare(
            "SELECT ID FROM {$this->wpdb->posts} WHERE ID IN ($placeholders) AND post_type = %s",
            array_merge($post_ids, ['mo_game'])
        );
        return $this->wpdb->get_col($sql);
    }

    /**
     * Helper: گرفتن final game_id از post_ids
     */
    private function get_final_game_id($post_ids) {
        $placeholders = implode(',', array_fill(0, count($post_ids), '%d'));
        $sql = $this->wpdb->prepare(
            "SELECT post_id FROM {$this->wpdb->postmeta} WHERE post_id IN ($placeholders) AND meta_key = %s AND meta_value = %s",
            array_merge($post_ids, ['table_type', 'final'])
        );
        return $this->wpdb->get_var($sql);
    }
}