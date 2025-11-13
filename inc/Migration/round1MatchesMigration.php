<?php

namespace AsInc\Migration;

class round1MatchesMigration {

    /**
     * اجرای میگریشن ایجاد جدول round1_matches
     */
    public static function up() {
        global $wpdb;

        $table_name = $wpdb->prefix . 'round1_matches';

        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE IF NOT EXISTS $table_name (
    id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
    match_id BIGINT(20) UNSIGNED NOT NULL,
    round_number INT(11) NOT NULL DEFAULT 1,
    position INT(11) NOT NULL,
    team_id BIGINT(20) UNSIGNED NULL,
    player_id BIGINT(20) UNSIGNED NULL,
    match_type VARCHAR(50) NULL,
    game_id BIGINT(20) UNSIGNED NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY  (id),
    INDEX idx_match_round (match_id, round_number),
    INDEX idx_team (team_id),
    INDEX idx_player (player_id)
) $charset_collate;";


        require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
        $res = dbDelta( $sql );

        self::add_table_type_column_to_elimination_table();
    }

    /**
     * حذف جدول در صورت نیاز (rollback)
     */
    public static function down() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'round1_matches';
        $wpdb->query("DROP TABLE IF EXISTS $table_name");
    }

    public static function add_table_type_column_to_elimination_table() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'round1_matches'; // نام جدول حذفی

        // بررسی اینکه ستون وجود ندارد
        $column_exists = $wpdb->get_results(
            $wpdb->prepare(
                "SHOW COLUMNS FROM `$table_name` LIKE %s",
                'table_type'
            )
        );

        if (empty($column_exists)) {
            // افزودن ستون table_type با مقدار پیشفرض 'winner' و محدودیت مقدار به 'winner' یا 'loser'
            $wpdb->query(
                "ALTER TABLE `$table_name` 
            ADD COLUMN `table_type` ENUM('winner', 'loser' , 'final') NOT NULL DEFAULT 'winner'"
            );
        }
    }
}


// اجرای مایگریشن هنگام فعال‌سازی پلاگین یا دستی

