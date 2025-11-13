<?php

namespace AsInc\Migration;

class ScoresMigration {

    public static function up() {
        global $wpdb;

        $table_name = $wpdb->prefix . 'scores';

        // اضافه کردن ENGINE=InnoDB به charset_collate
        $charset_collate = $wpdb->get_charset_collate() . ' ENGINE=InnoDB';

        $sql = "CREATE TABLE IF NOT EXISTS $table_name (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            frame_id BIGINT(20) UNSIGNED NOT NULL,
            active_player_id BIGINT(20) UNSIGNED NOT NULL,
            deactive_player_id BIGINT(20) UNSIGNED NOT NULL,
            point INT(11) NOT NULL DEFAULT 0,
            score INT(11) NOT NULL DEFAULT 0,
            status ENUM('ok', 'foul') NOT NULL DEFAULT 'ok',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY  (id),
            INDEX idx_frame_id (frame_id),
            INDEX idx_active_player_id (active_player_id),
            INDEX idx_deactive_player_id (deactive_player_id)
            -- حذف کلیدهای خارجی برای تست اولیه
        ) $charset_collate;";

        require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );

        // اجرای dbDelta و ذخیره نتیجه
        $result = dbDelta( $sql );

        // لاگ نتیجه برای بررسی
        //error_log('ScoresMigration dbDelta result: ' . print_r($result, true));
    }

    public static function down() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'scores';
        $wpdb->query("DROP TABLE IF EXISTS $table_name");
    }
}
