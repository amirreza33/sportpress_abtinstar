<?php
namespace App\inc;
use App\model\user;

/**
 * Class Mo_Rankings
 *
 * مسئول محاسبه و نگهداری رتبه‌بندی بازیکن‌ها/تیم‌ها بر اساس نتایج گیم‌های تمام‌شده.
 *
 * نکته‌ی مهم: post type «mo_r_match_user» به‌ازای هر match یه پست جدا برای همون کاربر
 * می‌سازه؛ یعنی یه user_id واحد می‌تونه چند تا player_id (post ID) مختلف داشته باشه.
 * برای همین قبل از ساخت رتبه‌بندی، بازیکن‌ها بر اساس «هویت واقعی» گروه‌بندی می‌شن:
 * - mo_r_match_user → هویت = user_id
 * - mo_team         → هویت = خود player_id (هر تیم یه پست ثابت داره)
 * بدون این گروه‌بندی، یه آدم با چند player_id مختلف چند بار توی رتبه‌بندی ظاهر می‌شد
 * و آمارش هم بین اون ردیف‌ها پخش می‌شد.
 */
class mo_Rankings
{
    /** @var wpdb */
    private $wpdb;

    public function __construct($wpdb)
    {
        $this->wpdb = $wpdb;
    }

    /**
     * ورودی عمومی: محاسبه‌ی رتبه‌بندی، با اعمال محدودیت $max بعد از sort
     */
    public function get_rankings(int $match_id = 0, string $competition_type = 'all', int $max = 512, string $gender = 'all'): array
    {
        $competition_type = $this->normalize_competition_type($competition_type);
        $gender = $this->normalize_gender($gender);

        $ended_game_ids = $this->get_ended_game_ids();
        if (empty($ended_game_ids)) {
            return [];
        }

        // game_id => ['winner' => int, 'loser' => int]
        $game_results = $this->filter_valid_games($ended_game_ids, $match_id, $competition_type, $gender);
        if (empty($game_results)) {
            return [];
        }

        $players = $this->collect_players($game_results);
        if (empty($players)) {
            return [];
        }

        // گروه‌بندی player_idهای مختلف که در واقع یک آدم/تیم هستن
        $identity_groups = $this->group_players_by_identity($players);

        $rankings = $this->build_rankings($identity_groups, $game_results);
        $rankings = $this->sort_and_rank($rankings);

        // max باید بعد از sort اعمال بشه تا واقعاً top-N برگرده
        if ($max > 0 && count($rankings) > $max) {
            $rankings = array_slice($rankings, 0, $max, true);
        }

        $this->persist_ranks($rankings);

        // تبدیل به ساختار rank => [player, player, ...]
        $rankings = $this->group_by_rank($rankings);

        return $rankings;
    }

    /**
     * نرمال‌سازی competition_type
     */
    private function normalize_competition_type(string $competition_type): string
    {
        $competition_type = trim($competition_type);
        return $competition_type === '' ? 'all' : $competition_type;
    }

    /**
     * نرمال‌سازی gender
     */
    private function normalize_gender(string $gender): string
    {
        $gender = trim($gender);
        return $gender === '' ? 'all' : $gender;
    }

    /**
     * همه‌ی game_id هایی که status = mo_end دارن (بدون JOIN، طبق نسخه‌ی اصلی)
     */
    private function get_ended_game_ids(): array
    {
        $query = $this->wpdb->prepare(
            "SELECT post_id FROM {$this->wpdb->prefix}postmeta WHERE meta_key = %s AND meta_value = %s",
            'mo_game_status',
            'mo_end'
        );
        $rows = $this->wpdb->get_results($query, ARRAY_A);
        return array_column($rows, 'post_id');
    }

    /**
     * فیلتر گیم‌های تمام‌شده بر اساس match_id، competition_type و gender
     * و همزمان winner/loser هر گیم معتبر رو یک‌بار می‌خونه
     *
     * @return array<int, array{winner:int, loser:int}> game_id => ['winner'=>.., 'loser'=>..]
     */
    private function filter_valid_games(array $ended_game_ids, int $match_id, string $competition_type, string $gender = 'all'): array
    {
        $game_results = [];

        foreach ($ended_game_ids as $game_id) {
            $match_id_game = $this->get_meta_value($game_id, 'match_id');
            if (!$match_id_game) {
                continue;
            }

            if ($match_id > 0 && $match_id_game != $match_id) {
                continue;
            }
            if ($competition_type !== 'all') {
                $game_type = $this->get_match_type($match_id_game);
                if ($game_type !== $competition_type) {
                    continue;
                }
            }

            if ($gender !== 'all') {
                $match_gender = $this->get_match_gender($match_id_game);
                if ($match_gender !== $gender) {
                    continue;
                }
            }

            $game_results[$game_id] = [
                'winner' => (int) $this->get_meta_value($game_id, 'final_winner_id'),
                'loser'  => (int) $this->get_meta_value($game_id, 'final_loser_id'),
            ];
        }

        return $game_results;
    }

    /**
     * استخراج بازیکن‌های یکتا (winner/loser، بر اساس post ID خام) از game_results
     */
    private function collect_players(array $game_results): array
    {
        $players = [];

        foreach ($game_results as $result) {
            if (!empty($result['winner'])) {
                $players[$result['winner']] = true;
            }
            if (!empty($result['loser'])) {
                $players[$result['loser']] = true;
            }
        }

        return array_keys($players);
    }

    /**
     * کلید هویت واقعی یک player_id رو برمی‌گردونه.
     * برای mo_r_match_user → user_{user_id} (چون یک آدم می‌تونه چند post/match داشته باشه)
     * برای mo_team → team_{player_id} (هر تیم یک پست ثابت داره)
     */
    private function get_identity_key(int $player_id): ?string
    {
        $post = get_post($player_id);
        if (!$post) {
            return null;
        }

        if ($post->post_type === 'mo_r_match_user') {
            $user_id = (int) get_post_meta($player_id, 'user_id', true);
            if (!$user_id) {
                return null;
            }
            return 'user_' . $user_id;
        }

        if ($post->post_type === 'mo_team') {
            return 'team_' . $player_id;
        }

        return null;
    }

    /**
     * گروه‌بندی همه‌ی player_idهای خام بر اساس هویت واقعی‌شون
     *
     * @return array<string, int[]> identity_key => [player_id, player_id, ...]
     */
    private function group_players_by_identity(array $players): array
    {
        $groups = [];

        foreach ($players as $player_id) {
            $identity_key = $this->get_identity_key($player_id);
            if ($identity_key === null) {
                continue;
            }
            $groups[$identity_key][] = $player_id;
        }

        return $groups;
    }

    /**
     * رتبه‌ی قبلی یک بازیکن رو برمی‌گردونه (چه user match باشه چه team)
     */
    private function get_prev_rank(int $player_id): int
    {
        $team_post = get_post($player_id);
        if (!$team_post) {
            return 0;
        }

        if ($team_post->post_type === 'mo_r_match_user') {
            $user_id = get_post_meta($player_id, 'user_id', true);
            $user = get_userdata($user_id);
            if ($user) {
                return (int) get_user_meta($user_id, 'rank', true);
            }
            return 0;
        }

        if ($team_post->post_type === 'mo_team') {
            return (int) get_post_meta($player_id, 'rank', true);
        }

        return 0;
    }

    /**
     * محاسبه‌ی wins/losses/draws یک هویت (که ممکنه چند player_id داشته باشه)
     * از روی game_results از‌پیش‌ساخته
     *
     * @param int[] $player_ids همه‌ی post idهایی که به این هویت تعلق دارن
     */
    private function calculate_player_stats(array $player_ids, array $game_results): array
    {
        $ids_set = array_flip($player_ids);
        $wins = 0;
        $losses = 0;
        $draws = 0;

        foreach ($game_results as $result) {
            if (isset($ids_set[$result['winner']])) {
                $wins++;
            } elseif (isset($ids_set[$result['loser']])) {
                $losses++;
            }
        }

        return compact('wins', 'losses', 'draws');
    }

    /**
     * ساخت آرایه‌ی رتبه‌بندی خام (بدون rank نهایی) برای هر هویت
     * (نه برای هر player_id خام؛ اینطوری آدم/تیم تکراری نمی‌شه)
     *
     * @param array<string, int[]> $identity_groups identity_key => [player_id, ...]
     */
    private function build_rankings(array $identity_groups, array $game_results): array
    {
        $rankings = [];

        $page_id = get_option('as_player_single_page_id');
        $player_single_page_url_base = get_permalink($page_id);

        foreach ($identity_groups as $identity_key => $player_ids) {
            // player_id نماینده برای گرفتن نام/آواتار/prev_rank (همشون به یک آدم/تیم اشاره دارن)
            $representative_id = $player_ids[0];

            $stats = $this->calculate_player_stats($player_ids, $game_results);
            $games_played = $stats['wins'] + $stats['losses'] + $stats['draws'];

            if ($games_played === 0) {
                continue;
            }

            $user_id = get_post_meta($representative_id, 'user_id', true);
            $player_single_page_url = add_query_arg('player_id', $user_id, $player_single_page_url_base);

            $rankings[$identity_key] = [
                'name'          => $this->get_player_name($representative_id),
                'player_id'     => $representative_id,
                'avatar_url'    => $this->get_player_avatar($representative_id),
                'wins'          => $stats['wins'],
                'draws'         => $stats['draws'],
                'losses'        => $stats['losses'],
                'games_played'  => $games_played,
                'score'         => (float) ($stats['wins'] * 3 + $stats['draws'] * 1),
                'rank'          => 0,
                'prev_rank'     => $this->get_prev_rank($representative_id),
                'page_url'      => $player_single_page_url,
            ];
        }

        return $rankings;
    }

    /**
     * تبدیل خروجی flat به گروه‌بندی‌شده بر اساس rank
     * rank => [ player_data, player_data, ... ]
     */
    private function group_by_rank(array $rankings): array
    {
        $grouped = [];

        foreach ($rankings as $data) {
            $grouped[$data['rank']][] = $data;
        }

        return $grouped;
    }

    /**
     * مرتب‌سازی نزولی بر اساس score (و wins به‌عنوان tie-break) و assign رتبه با tie handling
     */
    private function sort_and_rank(array $rankings): array
    {
        uasort($rankings, static function ($a, $b) {
            $cmp = $b['score'] <=> $a['score'];
            if ($cmp !== 0) {
                return $cmp;
            }
            return $b['wins'] <=> $a['wins'];
        });

        $rank = 1;
        $prev_score = null;
        $counter = 1;

        foreach ($rankings as &$data) {
            if ($prev_score !== null && $data['score'] < $prev_score) {
                $rank = $counter;
            }
            $data['rank'] = $rank;
            $prev_score = $data['score'];
            $counter++;
        }
        unset($data);

        return $rankings;
    }

    /**
     * ذخیره‌ی رتبه‌ی نهایی هر بازیکن در دیتابیس (user meta یا post meta)
     */
    private function persist_ranks(array $rankings): void
    {
        foreach ($rankings as $data) {
            $player_id = (int) $data['player_id'];
            $team_post = get_post($player_id);

            if (!$team_post) {
                continue;
            }

            if ($team_post->post_type === 'mo_r_match_user') {
                $user_id = get_post_meta($player_id, 'user_id', true);
                $user = get_userdata($user_id);
                if ($user) {
                    update_user_meta($user_id, 'rank', $data['rank']);
                }
            } elseif ($team_post->post_type === 'mo_team') {
                update_post_meta($player_id, 'rank', $data['rank']);
            }
        }
    }

    // -----------------------------------------------------------------
    // Helper methods
    // -----------------------------------------------------------------

    private function get_meta_value(int $post_id, string $meta_key)
    {
        return get_post_meta($post_id, $meta_key, true);
    }

    private function get_match_type(int $match_id_game): string
    {
        return (string) get_post_meta($match_id_game, 'competition_type', true);
    }

    private function get_match_gender(int $match_id_game): string
    {
        $terms = get_the_terms($match_id_game, 'gender');

        if (empty($terms) || is_wp_error($terms)) {
            return '';
        }

        return (string) urldecode($terms[0]->slug);
    }

    private function get_player_name(int $player_id): string
    {
        $team_post = get_post($player_id);
        if (!$team_post) {
            return '';
        }

        if ($team_post->post_type === 'mo_r_match_user') {
            $user_id = get_post_meta($player_id, 'user_id', true);
            $user = get_userdata($user_id);
            return $user ? $user->display_name : $team_post->post_title;
        }

        return $team_post->post_title;
    }

    private function get_player_avatar(int $player_id): string
    {
        return (new user())->get_avatar_url($player_id);
    }
}