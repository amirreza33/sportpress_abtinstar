<?php

namespace AsInc;

/**
 * حذف زنجیره‌ای داده‌های وابسته به یک مسابقه.
 *
 * ترتیب حذف:
 * فریم‌ها و امتیازهای آن‌ها، بازی‌ها، داده‌های کمکی مسابقه و در نهایت پست مسابقه.
 */
final class MatchCascadeDeletion
{
    private static bool $running = false;

    public static function register_hooks(): void
    {
        // دکمه «انتقال به زباله‌دان» در لیست مسابقات این مسیر را اجرا می‌کند.
        add_action('wp_trash_post', [self::class, 'before_delete_post'], 10, 1);
        add_action('before_delete_post', [self::class, 'before_delete_post'], 10, 1);
    }

    public static function before_delete_post(int $matchId): void
    {
        if (self::$running || get_post_type($matchId) !== 'mo_match') {
            return;
        }

        self::$running = true;

        try {
            global $wpdb;

            $gameIds = get_posts([
                'post_type'      => 'mo_game',
                'post_status'    => 'any',
                'posts_per_page' => -1,
                'fields'         => 'ids',
                'meta_query'     => [
                    [
                        'key'     => 'match_id',
                        'value'   => $matchId,
                        'compare' => '=',
                        'type'    => 'NUMERIC',
                    ],
                ],
            ]);
            $gameIds = array_values(array_unique(array_map('intval', $gameIds)));

            $frameIds = [];
            if (!empty($gameIds)) {
                $frameIds = get_posts([
                    'post_type'      => 'mo_frame',
                    'post_status'    => 'any',
                    'posts_per_page' => -1,
                    'fields'         => 'ids',
                    'meta_query'     => [
                        [
                            'key'     => 'game_id',
                            'value'   => $gameIds,
                            'compare' => 'IN',
                            'type'    => 'NUMERIC',
                        ],
                    ],
                ]);
                $frameIds = array_values(array_unique(array_map('intval', $frameIds)));
            }

            // امتیازها قبل از حذف فریم‌ها پاک می‌شوند تا رکورد یتیم در scores نماند.
            if (!empty($frameIds) && self::table_exists($wpdb->prefix . 'scores')) {
                self::delete_by_ids($wpdb->prefix . 'scores', 'frame_id', $frameIds);
            }

            // لاین‌آپ‌های متصل به بازی یا فریم نیز نباید بعد از حذف، مرجع شکسته داشته باشند.
            $lineupIds = self::get_lineup_ids($matchId, $gameIds, $frameIds);
            foreach ($lineupIds as $lineupId) {
                wp_delete_post($lineupId, true);
            }

            // ترتیب مورد درخواست: فریم‌ها، سپس بازی‌ها.
            foreach ($frameIds as $frameId) {
                wp_delete_post($frameId, true);
            }
            foreach ($gameIds as $gameId) {
                wp_delete_post($gameId, true);
            }

            // پاک‌سازی داده‌های جدولی وابسته به مسابقه.
            $matchTables = [
                'round1_matches',
                'game_schedules',
                'losers_pool',
                'elimination_bracket_state',
            ];
            foreach ($matchTables as $tableSuffix) {
                $table = $wpdb->prefix . $tableSuffix;
                if (self::table_exists($table)) {
                    $wpdb->delete($table, ['match_id' => $matchId], ['%d']);
                }
            }
        } finally {
            self::$running = false;
        }
    }

    private static function get_lineup_ids(int $matchId, array $gameIds, array $frameIds): array
    {
        $metaQuery = ['relation' => 'OR', [
            'key' => 'match_id', 'value' => $matchId, 'compare' => '=', 'type' => 'NUMERIC',
        ]];

        if (!empty($gameIds)) {
            $metaQuery[] = ['key' => 'game_id', 'value' => $gameIds, 'compare' => 'IN', 'type' => 'NUMERIC'];
        }
        if (!empty($frameIds)) {
            $metaQuery[] = ['key' => 'frame_id', 'value' => $frameIds, 'compare' => 'IN', 'type' => 'NUMERIC'];
        }

        $ids = get_posts([
            'post_type'      => 'mo_lineup',
            'post_status'    => 'any',
            'posts_per_page' => -1,
            'fields'         => 'ids',
            'meta_query'     => $metaQuery,
        ]);

        return array_values(array_unique(array_map('intval', $ids)));
    }

    private static function delete_by_ids(string $table, string $column, array $ids): void
    {
        global $wpdb;
        $placeholders = implode(',', array_fill(0, count($ids), '%d'));
        $wpdb->query($wpdb->prepare(
            "DELETE FROM `{$table}` WHERE `{$column}` IN ({$placeholders})",
            ...$ids
        ));
    }

    private static function table_exists(string $table): bool
    {
        global $wpdb;
        return $wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $table)) === $table;
    }
}
