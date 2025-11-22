<?php

namespace AsInc\Migration;

class GameSchedulesMigration
{
    /**
     * اجرای میگریشن: ایجاد جدول game_schedules
     */
    public static function up()
    {
        global $wpdb;

        $table_name      = $wpdb->prefix . 'game_schedules';
        $charset_collate = $wpdb->get_charset_collate();

        // ایجاد جدول با ذخیره‌سازی زمان‌ها به صورت UNIX Timestamp (INT)
        $sql = "CREATE TABLE IF NOT EXISTS $table_name (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            match_id BIGINT UNSIGNED NOT NULL,
            table_number INT NOT NULL,          -- شماره میز
            player_1_position INT NOT NULL,
            player_2_position INT NOT NULL,
            round_number INT NOT NULL DEFAULT 1,
            start_date INT UNSIGNED NOT NULL,   -- ذخیره تایم‌استمپ
            end_date INT UNSIGNED NOT NULL,     -- ذخیره تایم‌استمپ
            PRIMARY KEY (id),
            KEY idx_match (match_id)
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);

        // اطمینان از اینکه فیلدهای لازم وجود دارند (برای نسخه‌های قدیمی‌تر)
        self::ensureColumnsExist($table_name);
    }

    /**
     * حذف جدول → Rollback
     */
    public static function down()
    {
        global $wpdb;

        $table_name = $wpdb->prefix . 'game_schedules';
        $wpdb->query("DROP TABLE IF EXISTS $table_name");
    }

    /**
     * اطمینان از وجود فیلدهای لازم (برای upgrade)
     */
    private static function ensureColumnsExist($table_name)
    {
        global $wpdb;

        // فیلدهای ضروری جدول
        $required_columns = [
            'id'                => "BIGINT UNSIGNED NOT NULL AUTO_INCREMENT",
            'match_id'          => "BIGINT UNSIGNED NOT NULL",
            'table_number'      => "INT NOT NULL",
            'player_1_position' => "INT NOT NULL",
            'player_2_position' => "INT NOT NULL",
            'round_number'      => "INT NOT NULL DEFAULT 1",
            'start_date'        => "INT UNSIGNED NOT NULL",
            'end_date'          => "INT UNSIGNED NOT NULL",
            'game_type'         => "ENUM('winner','loser','final') NOT NULL DEFAULT 'winner'",
        ];

        // ستون‌های فعلی جدول
        $existing_columns = $wpdb->get_col("SHOW COLUMNS FROM $table_name");

        // اضافه کردن ستون‌هایی که وجود ندارند
        foreach ($required_columns as $column => $type) {
            if (!in_array($column, $existing_columns)) {
                $wpdb->query("ALTER TABLE $table_name ADD $column $type");
            }
        }

        // ⭐⭐ اضافه‌کردن مقدار جدید به ENUM
        $enumExists = $wpdb->get_results("SHOW COLUMNS FROM $table_name LIKE 'game_type'");

        if (!empty($enumExists)) {
            $type = $enumExists[0]->Type; // مثلا enum('winner','loser')

            // مقدار جدید: final → اگر نبود، اضافه کن
            if (strpos($type, "'final'") === false) {
                $wpdb->query("
                ALTER TABLE $table_name 
                MODIFY game_type ENUM('winner','loser','final') NOT NULL DEFAULT 'winner'
            ");
            }
        }
    }

}
