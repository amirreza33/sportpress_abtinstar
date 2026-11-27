<?php

namespace AsInc\Migration;

class LoserPoolMigration
{
    /**
     * اجرای میگریشن جدول losers_pool
     * ------------------------------------------------------------
     * تغییرات نسبت به نسخه قبلی (افزوده شده در قدم ۱ برای دابل-الیمینیشن):
     *   - label          : برچسب بازنده در WB (L1..L9) — برای ترتیب چیدن LB
     *   - loss_position  : پوزیشن بازی در WB که باخت در آن رخ داد (اولین pos بازی)
     *   - transferred    : 0 = هنوز در pool، 1 = به براکت بازنده‌ها منتقل شده
     *   - transferred_at : زمان انتقال (برای tracking و دیباگ در براکت‌های بزرگ)
     *   - ایندکس مرکب (match_id, transferred) برای کوئری‌های مکرر pool
     *
     * نکته:
     *   ستون `round_from` (که از قبل وجود داشته) نقش «راندِ باخت» را دارد
     *   و در کدهای دابل-الیمینیشن به عنوان loss_round استفاده می‌شود؛
     *   به همین دلیل ستون جداگانه‌ای به اسم loss_round اضافه نمی‌کنیم.
     * ------------------------------------------------------------
     */
    static function up()
    {
        global $wpdb;

        $table_name = $wpdb->prefix . 'losers_pool';

        $charset_collate = $wpdb->get_charset_collate();


        // CREATE TABLE جدید (شامل ستون‌های دابل-الیمینیشن)
        $sql = "CREATE TABLE IF NOT EXISTS $table_name (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            match_id BIGINT(20) UNSIGNED NOT NULL,
            loser_player_id BIGINT(20) UNSIGNED NULL,
            loser_team_id BIGINT(20) UNSIGNED NULL,
            round_from INT(11) NOT NULL DEFAULT 1,
            label VARCHAR(8) NULL,
            loss_position INT(11) NULL,
            transferred TINYINT(1) NOT NULL DEFAULT 0,
            transferred_at DATETIME NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY  (id),
            KEY idx_match (match_id),
            KEY idx_round_from (round_from),
            KEY idx_match_transferred (match_id, transferred) 
    
    
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);

        // برای جداول موجود (upgrade): ستون‌ها و ایندکس‌های جدید را اضافه کن
        self::ensureColumnsExist($table_name);
        self::ensureIndexesExist($table_name);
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
     * اطمینان از وجود ستون‌های لازم (برای upgrade از نسخه‌های قدیمی)
     */
    private static function ensureColumnsExist($table_name)
    {
        global $wpdb;

        // --- ستون‌های قدیمی (بازبینی برای سازگاری) ---
        if (empty($wpdb->get_results("SHOW COLUMNS FROM `$table_name` LIKE 'loser_player_id'"))) {
            $wpdb->query("ALTER TABLE `$table_name` ADD COLUMN `loser_player_id` BIGINT(20) UNSIGNED NULL");
        }

        if (empty($wpdb->get_results("SHOW COLUMNS FROM `$table_name` LIKE 'loser_team_id'"))) {
            $wpdb->query("ALTER TABLE `$table_name` ADD COLUMN `loser_team_id` BIGINT(20) UNSIGNED NULL");
        }

        if (empty($wpdb->get_results("SHOW COLUMNS FROM `$table_name` LIKE 'round_from'"))) {
            $wpdb->query("ALTER TABLE `$table_name` ADD COLUMN `round_from` INT(11) NOT NULL DEFAULT 1");
        }

        // --- ستون‌های جدید (دابل-الیمینیشن) ---

        // برچسب L1..L9 — برای ترتیب چیدن LB
        if (empty($wpdb->get_results("SHOW COLUMNS FROM `$table_name` LIKE 'label'"))) {
            $wpdb->query("ALTER TABLE `$table_name` ADD COLUMN `label` VARCHAR(8) NULL AFTER `round_from`");
        }

        // پوزیشن بازی در WB که باخت در آن رخ داد
        if (empty($wpdb->get_results("SHOW COLUMNS FROM `$table_name` LIKE 'loss_position'"))) {
            $wpdb->query("ALTER TABLE `$table_name` ADD COLUMN `loss_position` INT(11) NULL AFTER `label`");
        }

        // وضعیت انتقال: 0 = هنوز در pool، 1 = به LB منتقل شده
        if (empty($wpdb->get_results("SHOW COLUMNS FROM `$table_name` LIKE 'transferred'"))) {
            $wpdb->query("ALTER TABLE `$table_name` ADD COLUMN `transferred` TINYINT(1) NOT NULL DEFAULT 0 AFTER `loss_position`");
        }

        // زمان انتقال
        if (empty($wpdb->get_results("SHOW COLUMNS FROM `$table_name` LIKE 'transferred_at'"))) {
            $wpdb->query("ALTER TABLE `$table_name` ADD COLUMN `transferred_at` DATETIME NULL AFTER `transferred`");
        }
    }

    /**
     * اطمینان از وجود ایندکس‌های لازم
     */
    private static function ensureIndexesExist($table_name)
    {
        global $wpdb;

        if (empty($wpdb->get_results("SHOW INDEX FROM `$table_name` WHERE Key_name = 'idx_match'"))) {
            $wpdb->query("ALTER TABLE `$table_name` ADD KEY idx_match (match_id)");
        }

        if (empty($wpdb->get_results("SHOW INDEX FROM `$table_name` WHERE Key_name = 'idx_round_from'"))) {
            $wpdb->query("ALTER TABLE `$table_name` ADD KEY idx_round_from (round_from)");
        }

        // ایندکس مرکب برای کوئری getUntransferredPool (match_id + transferred)
        if (empty($wpdb->get_results("SHOW INDEX FROM `$table_name` WHERE Key_name = 'idx_match_transferred'"))) {
            $wpdb->query("ALTER TABLE `$table_name` ADD KEY idx_match_transferred (match_id, transferred)");
        }
    }
}