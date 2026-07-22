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


    /**
     * درج رکورد جدید در جدول game_schedules
     *
     * @param array $data داده‌ها به صورت کلید => مقدار
     *  کلیدهای مجاز: match_id, round_number, position, team_id, player_id, match_type, game_id
     * @return int|false شناسه ردیف درج شده یا false در صورت خطا
     */
    public function insert(array $data)
    {
        $defaults = [
            'match_id'            => 0,
            'round_number'        => 1,
            'player_1_position'   => null,
            'player_2_position'   => null,
            'start_date'          => null,
            'end_date'            => null,
            'table_number'        => 1,
            'game_type'           => 'winner'
        ];

        $data = array_merge($defaults, $data);

        $formats = [
            '%d',  // match_id (int)
            '%d',  // round_number (int)
            '%d',  // player_1_position (int)
            '%d',  // player_1_position (int)
            '%d' , //start_date (int)
            '%d' , //end_date (int)
            '%d' , //table_number (int),
            '%s' , //game_type (str),
        ];

        $result = $this->wpdb->insert(
            $this->table_name,
            $data,
            $formats  // FIXED: ثابت، dynamic حذف شد (مشکل اصلی dynamic بود)
        );

        if ($result === false) {
            // ADDED: error logging برای debug (در wp-content/debug.log ببین)
            error_log("gameSchedules insert error: " . $this->wpdb->last_error);
            error_log("Insert data: " . print_r($data, true));
            error_log("Formats: " . implode(', ', $formats));
            return false;
        }

        $inserted_id = $this->wpdb->insert_id;


        return $inserted_id;
    }


    public function update($schedule, $data)
    {

        $table = $this->table_name;

        // فقط بروزرسانی اگر داده‌ای وجود داشته باشد
        if (empty($data)) {
            return false;
        }

        // شرط WHERE بر اساس id
        $where = ['id' => $schedule];

        // آپدیت رکورد
        $updated = $this->wpdb->update($table, $data, $where);

        return $updated !== false; // true اگر موفق بود، false اگر خطا
    }

    public function getDataByMatchIDs($matchIds)
    {
        $table_name = $this->table_name;
        $placeholders = implode(',', array_fill(0, count($matchIds), '%d'));

        $query = "
            SELECT *
            FROM $table_name
            WHERE match_id IN ($placeholders)
            ORDER BY round_number ASC, start_date ASC, player_1_position ASC
        ";

        $results = $this->wpdb->get_results(
            $this->wpdb->prepare($query, ...$matchIds),
            ARRAY_A
        );
        return $results;
    }

    public function getAll($match_id,$filters = [])
    {
// نام جدول
        $table_name = $this->table_name;
        // آرایه شرط‌ها
        $where = ["match_id = %d"];
        $params = [$match_id];

        // اضافه کردن فیلترهای ورودی مثل:
        // ['round_number' => 2, 'table_type' => 'winner']
        foreach ($filters as $column => $value) {
            if ($column === '_or_position') {
                // شرط OR
                $where[] = "(player_1_position = %d OR player_2_position = %d)";
                $params[] = $value;
                $params[] = $value;
                continue;
            }
            $where[] = "$column = %s";
            $params[] = $value;
        }

        // تبدیل آرایه شرط‌ها به یک رشته
        $where_sql = implode(' AND ', $where);

        $query = "
        SELECT * 
        FROM $table_name 
        WHERE $where_sql
        ORDER BY round_number ASC, start_date ASC, player_1_position ASC
    ";

        $results = $this->wpdb->get_results(
            $this->wpdb->prepare($query, ...$params),
            ARRAY_A
        );
//
        foreach ($results as $key => &$r)
        {
            $r['start_date_timestamp'] = $r['start_date'];
            $r['end_date_timestamp']   = $r['end_date'];

            $r['start_date_format'] = jdate('d F Y ', $r['start_date']);
            $r['start_time_format'] = jdate('H:i', $r['start_date']);
            $r['end_date_format'] = jdate('d F Y - H:i', $r['end_date']);

            $r['start_date'] = jdate('Y/m/d H:i:s', $r['start_date']);
            $r['end_date'] = jdate('Y/m/d H:i:s', $r['end_date']);

        }

        return $results;

    }

//    public function hasTimeOverlap($match_id, $new_start, $new_end, $filters = [])
//    {
//        $table_name = $this->table_name;
//
//        $where = ["match_id = %d"];
//        $params = [$match_id];
//
//        foreach ($filters as $column => $value) {
//            if ($column === '_or_position') {
//                $where[] = "(player_1_position = %d OR player_2_position = %d)";
//                $params[] = $value;
//                $params[] = $value;
//                continue;
//            }
//            $where[] = "$column = %s";
//            $params[] = $value;
//        }
//
//        // شرط تداخل
//        $where[] = "(start_date < %s AND %s < end_date)";
//        $params[] = (int)$new_end;
//        $params[] = (int)$new_start;
//
//        $where_sql = implode(' AND ', $where);
//
//        $query = "
//        SELECT EXISTS (
//            SELECT 1
//            FROM $table_name
//            WHERE $where_sql
//        )
//    ";
//
//        return (int) $this->wpdb->get_var(
//            $this->wpdb->prepare($query, ...$params)
//        );
//    }



    public function hasTimeOverlap($match_id, $new_start, $new_end, $filters = [])
    {
        $table_name = $this->table_name;

        $where = ["match_id = %d"];
        $params = [(int)$match_id];

        foreach ($filters as $column => $value) {
            if ($column === '_or_position') {
                // اگر مقدار ارسالی یک عدد تکی بود، آن را به آرایه تبدیل می‌کنیم تا کد یکپارچه بماند
                $positions = is_array($value) ? $value : [$value];

                if (!empty($positions)) {
                    // ایجاد علامت‌های جایگاه به تعداد اعضای آرایه (مثلاً %d, %d, %d)
                    $placeholders = implode(', ', array_fill(0, count($positions), '%d'));

                    // شرط: پوزیشن ۱ در لیست باشد یا پوزیشن ۲ در لیست باشد
                    $where[] = "(player_1_position IN ($placeholders) OR player_2_position IN ($placeholders))";

                    // اضافه کردن مقادیر به پارامترها (دو بار اضافه می‌کنیم چون دو بار IN داریم)
                    foreach ($positions as $p) $params[] = (int)$p;
                    foreach ($positions as $p) $params[] = (int)$p;
                }
                continue;
            }

            // سایر فیلترهای معمولی
            $format = is_numeric($value) ? "%d" : "%s";
            $where[] = "$column = $format";
            $params[] = $value;
        }

        // منطق تداخل زمان (Timestamp)
        $where[] = "(start_date < %d AND end_date > %d)";
        $params[] = (int)$new_end;
        $params[] = (int)$new_start;

        $where_sql = implode(' AND ', $where);

        $query = "SELECT * FROM $table_name WHERE $where_sql";

        return $this->wpdb->get_results(
            $this->wpdb->prepare($query, ...$params)
        );
    }


    public function getAllWithTimestamp($match_id,$filters = [])
    {
// نام جدول
        $table_name = $this->table_name;
        // آرایه شرط‌ها
        $where = ["match_id = %d"];
        $params = [$match_id];

        // اضافه کردن فیلترهای ورودی مثل:
        // ['round_number' => 2, 'table_type' => 'winner']
        foreach ($filters as $column => $value) {
            if ($column === '_or_position') {
                // شرط OR
                $where[] = "(player_1_position = %d OR player_2_position = %d)";
                $params[] = $value;
                $params[] = $value;
                continue;
            }
            $where[] = "$column = %s";
            $params[] = $value;
        }

        // تبدیل آرایه شرط‌ها به یک رشته
        $where_sql = implode(' AND ', $where);

        $query = "
        SELECT * 
        FROM $table_name 
        WHERE $where_sql
        ORDER BY round_number ASC, start_date ASC, player_1_position ASC
    ";

        $results = $this->wpdb->get_results(
            $this->wpdb->prepare($query, ...$params),
            ARRAY_A
        );

        return $results;
    }

    public function destroy($match_id,$type = 'winner')
    {
        $table_name = $this->table_name;

// حذف تمام رکوردهای match_id = 8
        $deleted = $this->wpdb->query(
            $this->wpdb->prepare(
                "DELETE FROM $table_name WHERE match_id = %d ANd game_type = %s",
                [$match_id,$type]
            )
        );
        return $deleted;

    }

    public function idsExistInTable($match_ids)
    {
        if (empty($match_ids)) {
            return [
                'exists' => [],
                'missing' => []
            ];
        }

        // ساخت رشته برای IN(...)
        $placeholders = implode(',', array_fill(0, count($match_ids), '%d'));

        $query = $this->wpdb->prepare(
            "SELECT DISTINCT match_id FROM {$this->table_name} WHERE match_id IN ($placeholders)",
            $match_ids
        );

        $existing = $this->wpdb->get_col($query);

        return $existing;
    }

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

    //add

    public function getGameScheduleMetaByMatchId($match_id, $type)
    {
        global $wpdb;

        // 1) گرفتن تمام post_id هایی که meta_key = match_id دارند
        $post_ids = $wpdb->get_col(
            $wpdb->prepare(
                "SELECT post_id
             FROM {$wpdb->postmeta}
             WHERE meta_key = %s AND meta_value = %d",
                'match_id',
                $match_id
            )
        );

        if (empty($post_ids)) {
            return [];
        }

        // 2) گرفتن اولین پست با post_type = gameSchedule
        $placeholders = implode(',', array_fill(0, count($post_ids), '%d'));

        $query = $wpdb->prepare(
            "
        SELECT ID
        FROM {$wpdb->posts}
        WHERE ID IN ($placeholders)
          AND post_type = %s
        LIMIT 1
        ",
            [...$post_ids, $type]
        );

        $game_post_id = $wpdb->get_var($query);

        if (!$game_post_id) {
            return [];
        }

        // 3) گرفتن همه metaهای پست
        $metas = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT meta_key, meta_value
             FROM {$wpdb->postmeta}
             WHERE post_id = %d",
                $game_post_id
            ),
            ARRAY_A
        );

        // 4) تبدیل به آرایه key => value
        $meta_array = [];
        foreach ($metas as $m) {
            $meta_array[$m['meta_key']] = maybe_unserialize($m['meta_value']);
        }


        return $meta_array;
    }
    public function get_game_info($game_id, $match_id, $round, $position_1, $position_2) {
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
        return $this->get_game_info_time($match_id, $round, $position_1, $position_2, $game_type);
    }

    public function get_game_info_time($match_id, $round_number, $player_1_position, $player_2_position, $game_type = 'winner') {
        $result = $this->wpdb->get_results(
            $this->wpdb->prepare(
                "SELECT * FROM {$this->table_name} 
                 WHERE match_id = %d AND round_number = %d AND player_1_position = %d AND player_2_position = %d AND game_type = %s 
                 LIMIT 1",
                $match_id, $round_number, $player_1_position, $player_2_position, $game_type
            )
        );

        $item = [];
        if (!empty($result)) {
            $result = $result[0];
            $item['start_date'] = jdate('H:i:s Y/m/d ', $result->start_date);
            $item['end_date'] = jdate('H:i:s Y/m/d ', $result->end_date);
        }
        return $item;
    }

    public function get_upcoming_games($target_date)
    {
        global $wpdb;
        $results = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT *
            FROM 
                $this->table_name
            WHERE 
                start_date > %d
            ORDER BY 
                start_date ASC",
                $target_date
            )
        );

        return $results;
    }


    //end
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