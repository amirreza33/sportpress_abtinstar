<?php

namespace AsInc\Migration;

class SMSMigration
{
    /**
     * اجرای میگریشن: ایجاد جدول sms_templates
     */
    public static function up()
    {
        global $wpdb;

        $table_name      = $wpdb->prefix . 'sms_templates';
        $charset_collate = $wpdb->get_charset_collate();

        // ایجاد جدول
        $sql = "CREATE TABLE IF NOT EXISTS $table_name (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            template_id BIGINT UNSIGNED NOT NULL,
            send_to VARCHAR(20) NOT NULL,             -- شماره تلفن
            username VARCHAR(100) NOT NULL,        -- نام کاربری
            params JSON NOT NULL,                  -- آرایه پارامترها
            created_at INT UNSIGNED NOT NULL,      -- timestamp
            PRIMARY KEY (id)
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);

        self::ensureColumnsExist($table_name);
    }

    /**
     * حذف جدول
     */
    public static function down()
    {
        global $wpdb;

        $table_name = $wpdb->prefix . 'sms_templates';
        $wpdb->query("DROP TABLE IF EXISTS $table_name");
    }

    /**
     * اطمینان از وجود فیلدها برای نسخه‌های قبلی
     */
    private static function ensureColumnsExist($table_name)
    {
        global $wpdb;

        $required_columns = [
            'id'          => "BIGINT UNSIGNED NOT NULL AUTO_INCREMENT",
            'template_id' => "BIGINT UNSIGNED NOT NULL",
            'send_to'          => "VARCHAR(20) NOT NULL",
            'username'    => "VARCHAR(100) NOT NULL",
            'params'      => "JSON NOT NULL",
            'created_at'  => "INT UNSIGNED NOT NULL",
        ];

        // ستون‌های موجود
        $existing_columns = $wpdb->get_col("SHOW COLUMNS FROM $table_name");

        // افزودن ستون‌های جدید
        foreach ($required_columns as $column => $type) {
            if (!in_array($column, $existing_columns)) {
                $wpdb->query("ALTER TABLE $table_name ADD $column $type");
            }
        }
    }
}
