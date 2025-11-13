<?php

namespace AsInc\Migration;

class LoserPoolMigration
{
    /**
     * اجرای میگریشن ایجاد جدول losers_pool (ذخیره موقت بازنده‌ها برای double-elimination)
     */
     static function up()
    {
        global $wpdb;

        $table_name = $wpdb->prefix . 'losers_pool';

        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE IF NOT EXISTS $table_name (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            match_id BIGINT(20) UNSIGNED NOT NULL,
            loser_player_id BIGINT(20) UNSIGNED NULL,
            loser_team_id BIGINT(20) UNSIGNED NULL,
            round_from INT(11) NOT NULL DEFAULT 1,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY idx_match (match_id),
            KEY idx_round_from (round_from)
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
        $table_name = $wpdb->prefix . 'losers_pool';
        $wpdb->query("DROP TABLE IF EXISTS $table_name");
    }

    /**
     * اطمینان از وجود فیلدهای لازم (برای upgrade از نسخه‌های قدیمی)
     */
    private static function ensureColumnsExist($table_name)
    {
        global $wpdb;

        // چک loser_player_id
        $column_exists = $wpdb->get_results("SHOW COLUMNS FROM `$table_name` LIKE 'loser_player_id'");
        if (empty($column_exists)) {
            $wpdb->query("ALTER TABLE `$table_name` ADD COLUMN `loser_player_id` BIGINT(20) UNSIGNED NULL");
        }

        // چک loser_team_id
        $column_exists = $wpdb->get_results("SHOW COLUMNS FROM `$table_name` LIKE 'loser_team_id'");
        if (empty($column_exists)) {
            $wpdb->query("ALTER TABLE `$table_name` ADD COLUMN `loser_team_id` BIGINT(20) UNSIGNED NULL");
        }

        // چک round_from
        $column_exists = $wpdb->get_results("SHOW COLUMNS FROM `$table_name` LIKE 'round_from'");
        if (empty($column_exists)) {
            $wpdb->query("ALTER TABLE `$table_name` ADD COLUMN `round_from` INT(11) NOT NULL DEFAULT 1");
        }

        // چک indexها
        $index_exists = $wpdb->get_results("SHOW INDEX FROM `$table_name` WHERE Key_name = 'idx_match'");
        if (empty($index_exists)) {
            $wpdb->query("ALTER TABLE `$table_name` ADD KEY idx_match (match_id)");
        }

        $index_exists = $wpdb->get_results("SHOW INDEX FROM `$table_name` WHERE Key_name = 'idx_round_from'");
        if (empty($index_exists)) {
            $wpdb->query("ALTER TABLE `$table_name` ADD KEY idx_round_from (round_from)");
        }
    }
}
