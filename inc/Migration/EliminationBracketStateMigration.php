<?php

namespace AsInc\Migration;

class EliminationBracketStateMigration
{
    /**
     * اجرای میگریشن جدول elimination_bracket_state
     * ------------------------------------------------------------
     * این جدول برای مدیریت وضعیت (State Machine) مسابقات
     * حذفی دوگانه (Double Elimination) استفاده می‌شود.
     * ------------------------------------------------------------
     */
    static function up()
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'elimination_bracket_state';
        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE IF NOT EXISTS $table_name (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            match_id BIGINT(20) UNSIGNED NOT NULL,
            bracket_type VARCHAR(20) NOT NULL DEFAULT 'winner',
            round_number INT(11) NOT NULL DEFAULT 1,
            status VARCHAR(20) NOT NULL DEFAULT 'active',
            is_compared TINYINT(1) NOT NULL DEFAULT 0,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY  (id),
            KEY idx_match (match_id),
            KEY idx_status (status),
            KEY idx_match_status (match_id, status)
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
    }

    /**
     * حذف جدول در صورت نیاز (rollback)
     */
    public static function down()
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'elimination_bracket_state';
        $wpdb->query("DROP TABLE IF EXISTS $table_name");
    }
}