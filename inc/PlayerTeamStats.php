<?php
// inc/classes/PlayerTeamStats.php

namespace App\inc;

class PlayerTeamStats
{
    const CACHE_TTL = 5 * DAY_IN_SECONDS; // ۵ روز

    const META_LAST_UPDATE = '_stats_last_update';
    const META_GAMES_COUNT = '_stats_games_count';
    const META_TOTAL_SCORE = '_stats_total_score';
    const META_CHAMPIONS   = '_stats_championships';

    /**
     * نقطه ورود: اگر کش منقضی شده، بازمحاسبه کن
     *
     * @param int $profile_id ID پست mo_team یا mo_r_match_user
     * @param string $type 'team' | 'player'
     * @return array
     */
    public static function get_stats(int $profile_id, string $type = 'player'): array
    {
        $last         = (int) get_post_meta($profile_id, self::META_LAST_UPDATE, true);
        $needs_update = ($last === 0) || (time() - $last > self::CACHE_TTL);

        if ($needs_update) {
            self::recalculate($profile_id, $type);
        }

        return [
            'games_count'   => (int) get_post_meta($profile_id, self::META_GAMES_COUNT, true),
            'total_score'   => (int) get_post_meta($profile_id, self::META_TOTAL_SCORE, true),
            'championships' => (int) get_post_meta($profile_id, self::META_CHAMPIONS, true),
            'last_update'   => (int) get_post_meta($profile_id, self::META_LAST_UPDATE, true),
        ];
    }

    /**
     * بازمحاسبه و ذخیره در متا
     */
    public static function recalculate(int $profile_id, string $type = 'player'): void
    {
        $games_count   = self::count_games($profile_id, $type);
        $total_score   = self::calculate_score($profile_id, $type);
        $championships = self::count_championships($profile_id, $type);

        update_post_meta($profile_id, self::META_GAMES_COUNT, $games_count);
        update_post_meta($profile_id, self::META_TOTAL_SCORE, $total_score);
        update_post_meta($profile_id, self::META_CHAMPIONS, $championships);
        update_post_meta($profile_id, self::META_LAST_UPDATE, time());
    }

    /**
     * تعداد بازی‌های تمام‌شده‌ی این تیم/بازیکن
     */
    private static function count_games(int $profile_id, string $type): int
    {
        global $wpdb;

        $sql = $wpdb->prepare("
            SELECT COUNT(DISTINCT g.ID)
            FROM {$wpdb->posts} g
            INNER JOIN {$wpdb->postmeta} pm_status
                ON pm_status.post_id = g.ID
                AND pm_status.meta_key = 'mo_game_status'
                AND pm_status.meta_value = 'mo_end'
            INNER JOIN {$wpdb->postmeta} pm_p
                ON pm_p.post_id = g.ID
                AND pm_p.meta_key IN ('player_1','player_2')
                AND pm_p.meta_value = %d
            WHERE g.post_type = 'mo_game'
        ", $profile_id);

        return (int) $wpdb->get_var($sql);
    }

    /**
     * محاسبه امتیاز طبق قانون get_rankings:
     * - برد با اختلاف = 1 فریم: برنده 2، بازنده 1
     * - برد با اختلاف > 1 فریم: برنده 3، بازنده 0
     */
    private static function calculate_score(int $profile_id, string $type): int
    {
        global $wpdb;

        // گرفتن همه بازی‌های تمام‌شده‌ی این تیم/بازیکن
        $game_ids = $wpdb->get_col($wpdb->prepare("
            SELECT DISTINCT g.ID
            FROM {$wpdb->posts} g
            INNER JOIN {$wpdb->postmeta} pm_status
                ON pm_status.post_id = g.ID
                AND pm_status.meta_key = 'mo_game_status'
                AND pm_status.meta_value = 'mo_end'
            INNER JOIN {$wpdb->postmeta} pm_p
                ON pm_p.post_id = g.ID
                AND pm_p.meta_key IN ('player_1','player_2')
                AND pm_p.meta_value = %d
            WHERE g.post_type = 'mo_game'
        ", $profile_id));

        if (empty($game_ids)) return 0;

        $total = 0;

        foreach ($game_ids as $gid) {
            $winner_id = (int) get_post_meta($gid, 'final_winner_id', true);
            $loser_id  = (int) get_post_meta($gid, 'final_loser_id', true);

            if ($winner_id <= 0) continue;

            $p1 = (int) get_post_meta($gid, 'player_1', true);
            $p2 = (int) get_post_meta($gid, 'player_2', true);

            $p1_frames = self::count_frames_won($gid, $p1);
            $p2_frames = self::count_frames_won($gid, $p2);
            $diff      = abs($p1_frames - $p2_frames);

            $is_winner = ($winner_id === $profile_id);
            $is_loser  = ($loser_id === $profile_id);

            if ($is_winner) {
                $total += ($diff == 1) ? 2 : 3;
            } elseif ($is_loser) {
                $total += ($diff == 1) ? 1 : 0;
            }
        }

        return $total;
    }

    /**
     * تعداد فریم‌های برده‌ی یک بازیکن/تیم در یک بازی
     */
    private static function count_frames_won(int $game_id, int $player_id): int
    {
        if (!$player_id) return 0;

        $frames = get_posts([
            'post_type'      => 'mo_frame',
            'posts_per_page' => -1,
            'fields'         => 'ids',
            'post_status'    => 'publish',
            'meta_query'     => [
                [
                    'key'   => 'game_id',
                    'value' => $game_id,
                    'type'  => 'NUMERIC',
                ],
            ],
        ]);

        $count = 0;
        foreach ($frames as $fid) {
            $status = get_post_meta($fid, 'mo_frame_status', true);
            if ($status !== 'end_frame') continue;

            $winner = (int) get_post_meta($fid, 'winner_id', true);
            if ($winner === $player_id) $count++;
        }
        return $count;
    }

    /**
     * تعداد قهرمانی: مسابقات تمام‌شده‌ای که برنده‌ی نهایی = این تیم/بازیکن
     *
     * - برای تیم: tournament_champion_id = team_id (پست تیم)
     * - برای بازیکن: tournament_champion_id = ID پست mo_r_match_user که user_id آن = این بازیکن
     */
    private static function count_championships(int $profile_id, string $type): int
    {
        global $wpdb;

        if ($type === 'team') {
            // tournament_champion_id = team_id
            $sql = $wpdb->prepare("
                SELECT COUNT(DISTINCT m.ID)
                FROM {$wpdb->posts} m
                INNER JOIN {$wpdb->postmeta} pm_status
                    ON pm_status.post_id = m.ID
                    AND pm_status.meta_key = 'mo_match_status'
                    AND pm_status.meta_value = 'end_match'
                INNER JOIN {$wpdb->postmeta} pm_champ
                    ON pm_champ.post_id = m.ID
                    AND pm_champ.meta_key = 'tournament_champion_id'
                    AND pm_champ.meta_value = %d
                WHERE m.post_type = 'mo_match'
            ", $profile_id);

            return (int) $wpdb->get_var($sql);
        }

        // بازیکن: پیدا کردن registration_ids (mo_r_match_user) که user_id = profile_id
        // profile_id برای بازیکن = user_id
        $registration_ids = get_posts([
            'post_type'      => 'mo_r_match_user',
            'posts_per_page' => -1,
            'fields'         => 'ids',
            'post_status'    => 'publish',
            'meta_query'     => [
                [
                    'key'   => 'user_id',
                    'value' => $profile_id,
                    'type'  => 'NUMERIC',
                ],
            ],
        ]);

        if (empty($registration_ids)) return 0;

        $placeholders = implode(',', array_fill(0, count($registration_ids), '%d'));

        $sql = $wpdb->prepare("
            SELECT COUNT(DISTINCT m.ID)
            FROM {$wpdb->posts} m
            INNER JOIN {$wpdb->postmeta} pm_status
                ON pm_status.post_id = m.ID
                AND pm_status.meta_key = 'mo_match_status'
                AND pm_status.meta_value = 'end_match'
            INNER JOIN {$wpdb->postmeta} pm_champ
                ON pm_champ.post_id = m.ID
                AND pm_champ.meta_key = 'tournament_champion_id'
                AND pm_champ.meta_value IN ($placeholders)
            WHERE m.post_type = 'mo_match'
        ", ...$registration_ids);

        return (int) $wpdb->get_var($sql);
    }
}