<?php

namespace App\inc\League;

use App\controller\dashboard;
use App\model\mo_game;
use App\model\mo_match;
use App\model\round1MatchesModel;
use App\model\user;
use App\model\rankingModel;


class LeagueHandlerHelper extends dashboard
{
    protected $round1Model;
    protected $modelGame;
    protected $modelMatch;
    protected $userModel;

    public function __construct()
    {
        parent::__construct();
        $this->round1Model = new round1MatchesModel();
        $this->modelGame   = new mo_game();
        $this->modelMatch  = new mo_match();
        $this->userModel   = user::get_instance();
    }

    /**
     * گرفتن league_type از متای مسابقه
     * @return string 'single' | 'double'
     */
    public function getLeagueType(int $matchId): string
    {
        $type = get_post_meta($matchId, 'league_type', true);
        return in_array($type, ['single', 'double'], true) ? $type : 'single';
    }

    /**
     * آیا بازی‌های لیگ برای این مسابقه ساخته شدن؟
     */
    public function hasLeagueGamesCreated(int $matchId): bool
    {
        global $wpdb;
        $table = $wpdb->prefix . 'round1_matches';

        $count = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table WHERE match_id = %d AND table_type = 'league'",
            $matchId
        ));

        return (int) $count > 0;
    }

    public function hasLineupForGame(int $matchId, int $gameId): bool
    {
        $lineups = get_posts([
            'post_type'      => 'mo_lineup',
            'posts_per_page' => 1,
            'post_status'    => 'publish',
            'meta_query'     => [
                'relation' => 'AND',
                ['key' => '_match_id', 'value' => $matchId, 'compare' => '='],
                ['key' => '_game_id',  'value' => $gameId,  'compare' => '='],
            ],
            'fields'         => 'ids',
        ]);

        return !empty($lineups);
    }

    /**
     * گرفتن ترکیب یک بازی
     * خروجی: [team_id => [player_id, player_id]]
     */
    public function getLineupForGame(int $matchId, int $gameId): array
    {
        $lineups = get_posts([
            'post_type'      => 'mo_lineup',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
            'meta_query'     => [
                'relation' => 'AND',
                ['key' => '_match_id', 'value' => $matchId, 'compare' => '='],
                ['key' => '_game_id',  'value' => $gameId,  'compare' => '='],
            ],
        ]);

        $result = [];
        foreach ($lineups as $l) {
            $team_id   = (int) get_post_meta($l->ID, '_team_id', true);
            $player_id = (int) get_post_meta($l->ID, '_player_user_id', true);

            if ($team_id <= 0 || $player_id <= 0) continue;

            if (!isset($result[$team_id])) $result[$team_id] = [];
            $result[$team_id][] = $player_id;
        }

        return $result;
    }

    /**
     * ذخیره‌ی ترکیب یک بازی
     * $lineup = [team_id => [player_id, player_id], ...]
     */
    public function saveLineupForGame(int $matchId, int $gameId, array $lineup): bool
    {
        // پاک کردن قبلی‌ها
        $existing = get_posts([
            'post_type'      => 'mo_lineup',
            'posts_per_page' => -1,
            'post_status'    => 'any',
            'meta_query'     => [
                'relation' => 'AND',
                ['key' => '_match_id', 'value' => $matchId, 'compare' => '='],
                ['key' => '_game_id',  'value' => $gameId,  'compare' => '='],
            ],
            'fields'         => 'ids',
        ]);

        foreach ($existing as $post_id) {
            wp_delete_post($post_id, true);
        }

        // ذخیره‌ی جدیدها
        foreach ($lineup as $team_id => $player_ids) {
            foreach ($player_ids as $player_id) {
                $player_id = (int) $player_id;
                $team_id   = (int) $team_id;

                if ($team_id <= 0 || $player_id <= 0) continue;

                $post_id = wp_insert_post([
                    'post_title'  => "ترکیب مسابقه {$matchId} - بازی {$gameId} - تیم {$team_id}",
                    'post_type'   => 'mo_lineup',
                    'post_status' => 'publish',
                    'post_author' => get_current_user_id(),
                ]);

                if (is_wp_error($post_id) || !$post_id) continue;

                update_post_meta($post_id, '_match_id',       $matchId);
                update_post_meta($post_id, '_game_id',        $gameId);
                update_post_meta($post_id, '_team_id',        $team_id);
                update_post_meta($post_id, '_player_user_id', $player_id);
            }
        }

        return true;
    }



    /**
     * تولید ساختار خالی جفت‌بازی‌ها.
     * برای single: فقط بخش 'first'
     * برای double: دو بخش 'first' و 'second' جدا
     */
    public function buildEmptyPairs(int $unitsCount, string $leagueType): array
    {
        if ($unitsCount < 2) {
            return [];
        }

        // تعداد جفت‌های هر leg
        $pairsPerLeg = ($unitsCount * ($unitsCount - 1)) / 2;

        // برای single: فقط first
        if ($leagueType === 'single') {
            return $this->buildOneLegPairs($pairsPerLeg, 'first', 'first');
        }

        // برای double: first + second
        $firstLeg  = $this->buildOneLegPairs($pairsPerLeg, 'first', 'first');
        $secondLeg = $this->buildOneLegPairs($pairsPerLeg, 'second', 'second');

        return array_merge($firstLeg, $secondLeg);
    }

    /**
     * ساخت آرایه‌ی جفت‌های خالی برای یک leg
     */
    private function buildOneLegPairs(int $count, string $leg, string $keyPrefix): array
    {
        $pairs = [];
        for ($i = 0; $i < $count; $i++) {
            $pairs[] = [
                'key'    => $keyPrefix . '_m' . ($i + 1),
                'unit_1' => null,
                'unit_2' => null,
                'leg'    => $leg,
            ];
        }
        return $pairs;
    }

    /**
     * اعتبارسنجی جفت‌بازی‌ها (هر leg جدا).
     *
     * @param array  $allPairs    آرایه‌ی کل جفت‌ها (شامل first و دوم second)
     * @param int    $unitsCount  تعداد واحدها
     * @param string $leagueType  'single' | 'double'
     * @param array  $validUnitIds لیست IDهای معتبر
     * @return array [bool success, array errors]
     */
    public function validatePairs(array $allPairs, int $unitsCount, string $leagueType, array $validUnitIds): array
    {
        // جدا کردن first و second
        $firstPairs  = [];
        $secondPairs = [];

        foreach ($allPairs as $pair) {
            $leg = $pair['leg'] ?? 'first';
            if ($leg === 'second') {
                $secondPairs[] = $pair;
            } else {
                $firstPairs[] = $pair;
            }
        }

        // تعداد مورد انتظار هر leg
        $expectedPerLeg = ($unitsCount * ($unitsCount - 1)) / 2;

        // چک تعداد
        if (count($firstPairs) !== $expectedPerLeg) {
            return [false, ["تعداد بازی‌های «رفت» ({$expectedPerLeg}) با تعداد ارسالی (" . count($firstPairs) . ") مطابقت ندارد."]];
        }

        if ($leagueType === 'double' && count($secondPairs) !== $expectedPerLeg) {
            return [false, ["تعداد بازی‌های «برگشت» ({$expectedPerLeg}) با تعداد ارسالی (" . count($secondPairs) . ") مطابقت ندارد."]];
        }

        if ($leagueType === 'single' && !empty($secondPairs)) {
            return [false, ["مسابقه تک‌دوره (single) نمی‌تواند بازی برگشت داشته باشد."]];
        }

        // اعتبارسنجی هر leg جدا
        $firstErrors  = $this->validateOneLeg($firstPairs, $validUnitIds, 'رفت');
        $secondErrors = [];

        if ($leagueType === 'double') {
            $secondErrors = $this->validateOneLeg($secondPairs, $validUnitIds, 'برگشت');
        }

        $allErrors = array_merge($firstErrors, $secondErrors);

        if (!empty($allErrors)) {
            return [false, $allErrors];
        }

        return [true, []];
    }

    /**
     * آیا همه‌ی بازی‌های لیگ انجام شده؟
     */
    public function isLeagueComplete(int $matchId): bool
    {
        global $wpdb;

// تعداد کل بازی‌ها (هر بازی دو ردیف داره، position فرد = شروع بازی جدید)
        $totalGames = (int) $wpdb->get_var($wpdb->prepare("
SELECT COUNT(*)
FROM {$wpdb->prefix}round1_matches
WHERE match_id = %d
AND table_type = 'league'
AND position %% 2 = 1
", $matchId));

        if ($totalGames === 0) {
            return false;
        }

// تعداد بازی‌های انجام‌شده
        $finishedGames = (int) $wpdb->get_var($wpdb->prepare("
SELECT COUNT(DISTINCT p.ID)
FROM {$wpdb->posts} p
INNER JOIN {$wpdb->postmeta} m1 ON m1.post_id = p.ID
AND m1.meta_key = 'match_id' AND m1.meta_value = %d
INNER JOIN {$wpdb->postmeta} m2 ON m2.post_id = p.ID
AND m2.meta_key = 'table_type' AND m2.meta_value = 'league'
INNER JOIN {$wpdb->postmeta} m3 ON m3.post_id = p.ID
AND m3.meta_key = 'mo_game_status' AND m3.meta_value = 'mo_end'
WHERE p.post_type = 'mo_game'
AND p.post_status = 'publish'
", $matchId));

        return $totalGames === $finishedGames;
    }

    /**
     * اعلام قهرمان لیگ
     */
    public function announceLeagueChampion(int $matchId): void
    {
// چک: قبلاً اعلام شده؟
        $existing = get_post_meta($matchId, 'tournament_champion_id', true);
        if (!empty($existing) && (int) $existing > 0) {
            return;
        }

// گرفتن رنکینگ
        $rankingModel = new \App\model\rankingModel();
        $rankings     = $rankingModel->get_rankings($matchId, 'all');

        if (empty($rankings)) {
            return;
        }

// نفر اول
        $first = reset($rankings);
        if (!$first || empty($first['player_id'])) {
            return;
        }

// ذخیره متاها
        update_post_meta($matchId, 'tournament_champion_id',   (int) $first['player_id']);
        update_post_meta($matchId, 'tournament_champion_name', $first['name']);
        update_post_meta($matchId, 'mo_match_status',          'end_match');

        $this->notice->set_notice(
            'league_champion',
            "🏆 قهرمان لیگ: {$first['name']}",
            'success'
        );
    }

    /**
     * اعتبارسنجی یک leg به‌تنهایی:
     * - همه پر باشن
     * - IDs معتبر باشن
     * - خودش با خودش نباشه
     * - بدون تکرار
     * - همه‌ی جفت‌های ممکن پوشش داده شده باشن
     */
    private function validateOneLeg(array $pairs, array $validUnitIds, string $legLabel): array
    {
        $errors = [];
        $seen   = [];

        foreach ($pairs as $i => $pair) {
            $u1 = (int) ($pair['unit_1'] ?? 0);
            $u2 = (int) ($pair['unit_2'] ?? 0);

            if ($u1 <= 0 || $u2 <= 0) {
                $errors[] = "{$legLabel} - بازی شماره " . ($i + 1) . ": هر دو طرف باید انتخاب شده باشن.";
                continue;
            }

            if (!in_array($u1, $validUnitIds, true)) {
                $errors[] = "{$legLabel} - بازی شماره " . ($i + 1) . ": طرف اول معتبر نیست.";
            }
            if (!in_array($u2, $validUnitIds, true)) {
                $errors[] = "{$legLabel} - بازی شماره " . ($i + 1) . ": طرف دوم معتبر نیست.";
            }

            if ($u1 === $u2) {
                $errors[] = "{$legLabel} - بازی شماره " . ($i + 1) . ": یک تیم/بازیکن نمی‌تواند با خودش بازی کند.";
            }

            $key = min($u1, $u2) . '-' . max($u1, $u2);
            if (isset($seen[$key])) {
                $errors[] = "{$legLabel} - جفت تکراری: دو بار بین دو واحد یکسان بازی تعریف شده.";
            }
            $seen[$key] = true;
        }

        if (!empty($errors)) {
            return $errors;
        }

        // چک پوشش کامل
        $expectedPairs = [];
        for ($i = 0; $i < count($validUnitIds); $i++) {
            for ($j = $i + 1; $j < count($validUnitIds); $j++) {
                $a = $validUnitIds[$i];
                $b = $validUnitIds[$j];
                $key = min($a, $b) . '-' . max($a, $b);
                $expectedPairs[$key] = true;
            }
        }

        foreach (array_keys($expectedPairs) as $key) {
            if (!isset($seen[$key])) {
                list($a, $b) = explode('-', $key);
                $errors[] = "{$legLabel} - جفت‌بازی بین واحدهای {$a} و {$b} پوشش داده نشده.";
            }
        }

        return $errors;
    }
    /**
     * گرفتن ترکیب یک فریم
     * خروجی: [team_id => [player_id, player_id]]
     */
    public function getFrameLineup(int $frameId): array
    {
        $lineups = get_posts([
            'post_type'      => 'mo_lineup',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
            'meta_query'     => [
                [
                    'key'     => '_frame_id',
                    'value'   => $frameId,
                    'compare' => '=',
                    'type'    => 'NUMERIC',
                ],
            ],
        ]);

        $result = [];
        foreach ($lineups as $l) {
            $team_id   = (int) get_post_meta($l->ID, '_team_id', true);
            $player_id = (int) get_post_meta($l->ID, '_player_user_id', true);

            if ($team_id <= 0 || $player_id <= 0) continue;

            if (!isset($result[$team_id])) $result[$team_id] = [];
            $result[$team_id][] = $player_id;
        }

        return $result;
    }

    /**
     * ذخیره‌ی ترکیب یک فریم
     * $lineup = [team_id => [player_id, player_id], ...]
     * $gameId (اختیاری) برای ذخیره‌ی _game_id هم استفاده می‌شه
     */
    public function saveFrameLineup(int $frameId, int $matchId, array $lineup, ?int $gameId = null): bool
    {
        if ($frameId <= 0 || empty($lineup)) {
            return false;
        }

        // اگه gameId داده نشده، از frame خودش بگیر
        if ($gameId === null) {
            $gameId = (int) get_post_meta($frameId, 'game_id', true);
        }

        // ۱. پاک کردن رکوردهای قبلی این فریم
        $existing = get_posts([
            'post_type'      => 'mo_lineup',
            'posts_per_page' => -1,
            'post_status'    => 'any',
            'meta_query'     => [
                [
                    'key'     => '_frame_id',
                    'value'   => $frameId,
                    'compare' => '=',
                    'type'    => 'NUMERIC',
                ],
            ],
            'fields'         => 'ids',
        ]);

        foreach ($existing as $post_id) {
            wp_delete_post($post_id, true);
        }

        // ۲. ذخیره‌ی جدیدها
        foreach ($lineup as $team_id => $player_ids) {
            $team_id = (int) $team_id;
            if ($team_id <= 0) continue;

            foreach ($player_ids as $player_id) {
                $player_id = (int) $player_id;
                if ($player_id <= 0) continue;

                $post_id = wp_insert_post([
                    'post_title'  => "ترکیب فریم {$frameId} - تیم {$team_id}",
                    'post_type'   => 'mo_lineup',
                    'post_status' => 'publish',
                    'post_author' => get_current_user_id(),
                ]);

                if (is_wp_error($post_id) || !$post_id) continue;

                update_post_meta($post_id, '_frame_id',       $frameId);
                update_post_meta($post_id, '_game_id',        $gameId);
                update_post_meta($post_id, '_match_id',       $matchId);
                update_post_meta($post_id, '_team_id',        $team_id);
                update_post_meta($post_id, '_player_user_id', $player_id);
            }
        }

        return true;
    }

    /**
     * گرفتن بازیکنان یک تیم (از team_player_N توی mo_team)
     * (این متد رو قبلاً هم داشتیم، اگه هست، دست نزن)
     */
    public function getTeamPlayers(int $teamId): array
    {
        $players = [];
        $i = 1;

        while (true) {
            $uid = get_post_meta($teamId, "team_player_{$i}", true);
            if (empty($uid)) break;

            $user = get_userdata((int) $uid);
            if ($user) {
                $players[] = [
                    'user_id'      => (int) $user->ID,
                    'display_name' => $user->display_name,
                    'user_login'   => $user->user_login,
                ];
            }
            $i++;
        }

        return $players;
    }

    /**
     * چک: آیا ترکیب این فریم ثبت شده؟
     */
    public function hasFrameLineup(int $frameId): bool
    {
        $lineups = get_posts([
            'post_type'      => 'mo_lineup',
            'posts_per_page' => 1,
            'post_status'    => 'publish',
            'meta_query'     => [
                [
                    'key'     => '_frame_id',
                    'value'   => $frameId,
                    'compare' => '=',
                    'type'    => 'NUMERIC',
                ],
            ],
            'fields'         => 'ids',
        ]);

        return !empty($lineups);
    }

    /**
     * ذخیره‌ی جفت‌بازی‌های لیگ در round1_matches و ساخت mo_game ها.
     */
    public function saveLeagueGames(int $matchId, array $allPairs, string $leagueType, string $matchType): bool
    {
        // ۱. پاک کردن بازی‌های قبلی
        $this->deleteLeagueGames($matchId);

        // ۲. مرتب کردن: اول first ها، بعد second ها (برای ترتیب منطقی)
        $firstPairs  = [];
        $secondPairs = [];
        foreach ($allPairs as $pair) {
            if (($pair['leg'] ?? 'first') === 'second') {
                $secondPairs[] = $pair;
            } else {
                $firstPairs[] = $pair;
            }
        }

        $orderedPairs = array_merge($firstPairs, $secondPairs);

        // ۳. ذخیره
        $position = 1;
        $saved    = 0;

        foreach ($orderedPairs as $pair) {
            $unit1 = (int) $pair['unit_1'];
            $unit2 = (int) $pair['unit_2'];
            $leg   = $pair['leg'] ?? 'first';

            // درج دو ردیف در round1_matches (unit_1 و unit_2)
            $insertData = [
                'match_id'     => $matchId,
                'round_number' => 1,
                'position'     => $position,
                'table_type'   => 'league',
                'league_type'  => $leagueType,
                'match_type'   => $matchType,
                'game_id'      => null,
            ];

            if ($matchType === 'leagueTeam') {
                $insertData['team_id'] = $unit1;
            } else {
                $insertData['player_id'] = $unit1;
            }

            $rowId1 = $this->round1Model->insert($insertData);
            if (!$rowId1) {
                $this->notice->set_notice('db_error_1', "خطا در ذخیره جایگاه {$position}.", 'error');
                return false;
            }

            $insertData['position'] = $position + 1;
            if ($matchType === 'leagueTeam') {
                $insertData['team_id'] = $unit2;
            } else {
                $insertData['player_id'] = $unit2;
            }

            $rowId2 = $this->round1Model->insert($insertData);
            if (!$rowId2) {
                $this->notice->set_notice('db_error_2', "خطا در ذخیره جایگاه " . ($position + 1) . ".", 'error');
                return false;
            }

            // ۴. ساخت mo_game
            $gameTitle = $matchType === 'leagueTeam'
                ? "بازی لیگ تیمی - مسابقه {$matchId} - بازی {$saved}"
                : "بازی لیگ - مسابقه {$matchId} - بازی {$saved}";

            $postId = wp_insert_post([
                'post_title'  => $gameTitle,
                'post_type'   => 'mo_game',
                'post_status' => 'publish',
                'post_author' => get_current_user_id(),
                'meta_input'  => [
                    'match_id'       => $matchId,
                    'round_number'   => 1,
                    'table_type'     => 'league',
                    'league_type'    => $leagueType,
                    'leg'            => $leg,
                    'position_1'     => $position,
                    'position_2'     => $position + 1,
                    'player_1'       => $unit1,
                    'player_2'       => $unit2,
                    'mo_game_status' => 'pending',
                    'framesPerGame'  => get_post_meta($matchId, 'framesPerGame', true),
                ],
            ]);

            if (is_wp_error($postId) || !$postId) {
                $this->notice->set_notice('game_create_error', 'خطا در ساخت بازی.', 'error');
                return false;
            }

            // ۵. آپدیت round1_matches با game_id
            $this->round1Model->update($rowId1, ['game_id' => $postId]);
            $this->round1Model->update($rowId2, ['game_id' => $postId]);

            $position += 2;
            $saved++;
        }

        // ۶. تغییر وضعیت مسابقه
        update_post_meta($matchId, 'mo_match_status', 'table_created');

        $this->notice->set_notice('league_saved', "تعداد {$saved} بازی لیگ با موفقیت ذخیره شد.", 'success');
        return true;
    }

    /**
     * پاک کردن بازی‌های لیگ قبلی
     */
    public function deleteLeagueGames(int $matchId): void
    {
        global $wpdb;

        // پاک کردن mo_game ها
        $gameIds = $wpdb->get_col($wpdb->prepare("
            SELECT ID FROM {$wpdb->posts}
            WHERE post_type = 'mo_game'
              AND ID IN (
                  SELECT post_id FROM {$wpdb->postmeta}
                  WHERE meta_key = 'match_id' AND meta_value = %d
              )
              AND ID IN (
                  SELECT post_id FROM {$wpdb->postmeta}
                  WHERE meta_key = 'table_type' AND meta_value = 'league'
              )
        ", $matchId));

        foreach ($gameIds as $gid) {
            wp_delete_post($gid, true);
        }

        // پاک کردن ردیف‌های round1_matches
        $wpdb->delete(
            $wpdb->prefix . 'round1_matches',
            ['match_id' => $matchId, 'table_type' => 'league'],
            ['%d', '%s']
        );
    }
}