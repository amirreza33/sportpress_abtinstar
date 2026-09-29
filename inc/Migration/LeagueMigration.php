<?php

namespace AsInc\Migration;

class LeagueMigration
{
    /**
     * اجرای میگریشن:
     * 1. افزودن مقدار 'league' به ENUM ستون table_type
     * 2. افزودن ستون league_type ENUM('single','double') NULL
     */
    public static function up(): void
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'round1_matches';

        // چک وجود جدول
        if ($wpdb->get_var("SHOW TABLES LIKE '{$table_name}'") !== $table_name) {
            return;
        }

        self::addLeagueToTableType($table_name);
        self::addLeagueTypeColumn($table_name);
    }

    /**
     * افزودن مقدار 'league' به ENUM ستون table_type
     */
    private static function addLeagueToTableType(string $table_name): void
    {
        global $wpdb;

        $column = $wpdb->get_row("SHOW COLUMNS FROM `{$table_name}` LIKE 'table_type'");

        if (empty($column)) {
            return;
        }

        $current_type = $column->Type;

        // اگر قبلاً 'league' اضافه شده
        if (strpos($current_type, "'league'") !== false) {
            return;
        }

        $wpdb->query("
            ALTER TABLE `{$table_name}`
            MODIFY COLUMN `table_type`
            ENUM('winner','loser','final','league')
            NOT NULL DEFAULT 'winner'
        ");
    }

    /**
     * افزودن ستون league_type برای تفکیک رفت/برگشت
     */
    private static function addLeagueTypeColumn(string $table_name): void
    {
        global $wpdb;

        // چک وجود ستون
        $column = $wpdb->get_row("SHOW COLUMNS FROM `{$table_name}` LIKE 'league_type'");

        if (!empty($column)) {
            return; // قبلاً وجود داره
        }

        $wpdb->query("
            ALTER TABLE `{$table_name}`
            ADD COLUMN `league_type`
            ENUM('single','double')
            NULL DEFAULT NULL
            AFTER `table_type`
        ");
    }

    /**
     * Rollback: حذف ستون league_type و برگرداندن ENUM به حالت قبل
     */
    public static function down(): void
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'round1_matches';

        if ($wpdb->get_var("SHOW TABLES LIKE '{$table_name}'") !== $table_name) {
            return;
        }

        // حذف ستون league_type
        $column = $wpdb->get_row("SHOW COLUMNS FROM `{$table_name}` LIKE 'league_type'");
        if (!empty($column)) {
            $wpdb->query("ALTER TABLE `{$table_name}` DROP COLUMN `league_type`");
        }

        // تبدیل رکوردهای league به winner قبل از تغییر ENUM
        $wpdb->query("UPDATE `{$table_name}` SET `table_type`='winner' WHERE `table_type`='league'");

        // برگرداندن ENUM
        $wpdb->query("
            ALTER TABLE `{$table_name}`
            MODIFY COLUMN `table_type`
            ENUM('winner','loser','final')
            NOT NULL DEFAULT 'winner'
        ");
    }
}