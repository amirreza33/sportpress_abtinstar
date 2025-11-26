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
//// گرفتن همه رکوردها با match_id مشخص
//        $results = $this->wpdb->get_results(
//            $this->wpdb->prepare(
//                "SELECT * FROM $table_name WHERE match_id = %d ORDER BY round_number ASC, start_date ASC, player_1_position ASC",
//                $match_id
//            ),
//            ARRAY_A
//        );
        foreach ($results as $key => &$r)
        {
            $r['start_date'] = jdate('Y/m/d H:i:s', $r['start_date']);
            $r['end_date'] = jdate('Y/m/d H:i:s', $r['end_date']);
        }

        return $results;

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


}