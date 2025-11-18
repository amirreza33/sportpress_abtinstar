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
            'match_id'     => 0,
            'round_number' => 1,
            'position_1'   => null,
            'position_2'   => null,
            'start_date'   => null,
            'end_date'     => null,
        ];

        $data = array_merge($defaults, $data);

        $formats = [
            '%d',  // match_id (int)
            '%d',  // round_number (int)
            '%d',  // position_1 (int)
            '%d',  // position_2 (int)
            '%d' , //start_date (int)
            '%d' , //end_date (int)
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

        // ADDED: verify table_type بعد insert (debug – بعد تست حذف کن)
        $check_table_type = $this->wpdb->get_var($this->wpdb->prepare(
            "SELECT table_type FROM {$this->table_name} WHERE id = %d",
            $inserted_id
        ));

        return $inserted_id;
    }


}