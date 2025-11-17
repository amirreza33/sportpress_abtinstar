<?php

namespace AsInc\Migration;

class GameSchedulesMigration
{
    /**
     * اجرای میگریشن ایجاد جدول losers_pool (ذخیره موقت بازنده‌ها برای double-elimination)
     */
    static function up()
    {
        global $wpdb;

        $table_name = $wpdb->prefix . 'game_schedules';

        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE IF NOT EXISTS $table_name (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            match_id BIGINT UNSIGNED NOT NULL,
            position_1 INT UNSIGNED NOT NULL,
            position_2 INT UNSIGNED NOT NULL,
            round_number INT NOT NULL DEFAULT 1,
            start_date DATETIME NOT NULL,
            end_date DATETIME NOT NULL,
            PRIMARY KEY (id),
            KEY idx_match (match_id)
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);

        // ADDED: اگر جدول وجود داشت، چک کن فیلدها کامل باشن (اختیاری، برای upgrade)
        self::ensureColumnsExist($table_name);
    }

    /**
     * حذف جدول در صورت نیاز (rollback)
     */
    public static function down()
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'game_schedules';
        $wpdb->query("DROP TABLE IF EXISTS $table_name");
    }

    /**
     * اطمینان از وجود فیلدهای لازم (برای upgrade از نسخه‌های قدیمی)
     */
    private static function ensureColumnsExist($table_name)
    {

    }
}