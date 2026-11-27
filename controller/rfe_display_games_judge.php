<?php

namespace App\controller;

use App\inc\PanelPaginator;
use App\model\mo_game;
use App\model\mo_match;
use App\model\round1MatchesModel;
use App\model\user;
use AsInc\form_validate;
use AsInc\Helper;

class rfe_display_games_judge extends dashboard
{

    public $title = "بازی هایی که داور باید قضاوت کند"  ;
    public $user ;
    public $model_game ;
    public $model_match ;
    public $round1_matches_model ; // اضافه کردن مدل جدول حذفی
    public function __construct()
    {



        parent::__construct() ;
        $this->user = user::get_instance() ;
        $this->model_game = new mo_game() ;
        $this->model_match = new mo_match() ;
        $this->round1_matches_model = new round1MatchesModel(); // instantiate مدل

    }



    /**
     * تابع اصلی برای بازگشت نتیجه بازی
     * ابتدا validate می‌کند، سپس فرایند بازگشت را انجام می‌دهد
     * @param int $game_id شناسه بازی
     * @return bool موفقیت یا عدم موفقیت
     */
    public function comeback_game($game_id) {
        // ابتدا validate
        if (!$this->validate_comback_game($game_id)) {

            return false;
        }

        // گرفتن متاهای لازم
        $round = get_post_meta($game_id, "round_number", true);
        $match_id = get_post_meta($game_id, "match_id", true);
        $player_1 = get_post_meta($game_id, "player_1", true);
        $player_2 = get_post_meta($game_id, "player_2", true);
        $final_winner_id = get_post_meta($game_id, "final_winner_id", true);
        $final_loser_id = get_post_meta($game_id, "final_loser_id", true);

        // تعیین نوع بازی (تیمی یا فردی)
        $knockout_table_type = get_post_meta($match_id, "knockout_table_type", true);
        $is_team_event = ($knockout_table_type == 'teamEvent');

        $is_league = in_array($knockout_table_type, ['league', 'leagueTeam'], true);
        $is_double_elimination = in_array(
            $knockout_table_type,
            ['doubleElimination', 'doubleEliminationGroup'],
            true
        );

        // لیگ فقط نتیجه و فریم‌های همان بازی را برمی‌گرداند؛ جدول حذفی ندارد.
        if ($is_league) {
            $this->resetGameFramesAndResult($game_id);
        } elseif ($is_double_elimination) {
            $this->rollbackDoubleEliminationProgress(
                $game_id,
                $match_id,
                (int) $round,
                $final_winner_id,
                $final_loser_id,
                $is_team_event
            );
            $this->resetGameFramesAndResult($game_id);
        } else {
            // تک‌حذفی و انواع حذفی غیرلیگی فقط شاخه‌ی برنده خودشان را برمی‌گردانند.
            $this->rollbackSingleEliminationProgress(
                $game_id,
                $match_id,
                (int) $round,
                $final_winner_id,
                $is_team_event
            );
            $this->resetGameFramesAndResult($game_id);
        }

        update_post_meta($game_id, 'mo_game_status', 'pending');

        // موفقیت
        $this->notice->set_notice("comeback_success", "نتیجه بازی با موفقیت بازگشت داده شد.", "success");

    }

    /**
     * بازگردانی شاخه‌ی برنده در تک‌حذفی.
     */
    private function rollbackSingleEliminationProgress(
        int $gameId,
        int $matchId,
        int $round,
        $winnerId,
        bool $isTeamEvent
    ): void {
        if (!$winnerId) {
            return;
        }

        $nextRound = $round + 1;
        $tableType = get_post_meta($gameId, 'table_type', true) ?: 'winner';
        $query = new \WP_Query([
            'post_type'      => 'mo_game',
            'posts_per_page' => 1,
            'post_status'    => 'publish',
            'meta_query'     => [
                ['key' => 'match_id', 'value' => $matchId, 'compare' => '=', 'type' => 'NUMERIC'],
                ['key' => 'round_number', 'value' => $nextRound, 'compare' => '=', 'type' => 'NUMERIC'],
                ['key' => 'table_type', 'value' => $tableType, 'compare' => '='],
                [
                    'relation' => 'OR',
                    ['key' => 'player_1', 'value' => $winnerId, 'compare' => '=', 'type' => 'NUMERIC'],
                    ['key' => 'player_2', 'value' => $winnerId, 'compare' => '=', 'type' => 'NUMERIC'],
                ],
            ],
        ]);

        $nextGame = $query->posts[0] ?? 0;
        if ($nextGame) {
            $nextPlayer1 = get_post_meta($nextGame, 'player_1', true);
            $nextPlayer2 = get_post_meta($nextGame, 'player_2', true);
            $nextHasResult = get_post_meta($nextGame, 'final_winner_id', true)
                || get_post_meta($nextGame, 'mo_game_status', true) === 'mo_end';

            if ($nextHasResult || empty($nextPlayer1) !== empty($nextPlayer2)) {
                $this->clearBracketGameLinks((int) $nextGame);
                $this->deleteGameWithFrames((int) $nextGame);
            } elseif ($nextPlayer1 == $winnerId) {
                delete_post_meta($nextGame, 'player_1');
            } elseif ($nextPlayer2 == $winnerId) {
                delete_post_meta($nextGame, 'player_2');
            }
        }

        $where = [
            'match_id'     => $matchId,
            'round_number' => $nextRound,
            'table_type'   => $tableType,
        ];
        $where[$isTeamEvent ? 'team_id' : 'player_id'] = $winnerId;
        foreach ($this->round1_matches_model->getAll($where) as $record) {
            $this->round1_matches_model->delete($record->id);
        }

        // بازی‌های وابسته‌ی نسل‌های بعدی را هم پاک کن؛ بازگردانی نباید
        // مسیرهای قدیمی را در جدول باقی بگذارد.
        $this->rollbackDependentGamesByPlayers($gameId, $matchId, $round, $isTeamEvent);
    }

    /**
     * بازگردانی دوحذفی؛ مدل گرافی و مدل قدیمی مسیر جدا دارند.
     */
    private function rollbackDoubleEliminationProgress(
        int $gameId,
        int $matchId,
        int $round,
        $winnerId,
        $loserId,
        bool $isTeamEvent
    ): void {
        if (get_post_meta($matchId, 'double_elimination_bracket_definition', true)) {
            $this->rollbackDoubleEliminationGraph($gameId, $matchId);
            return;
        }

        // در مدل قدیمی، مسیر برنده مانند تک‌حذفی است.
        $this->rollbackSingleEliminationProgress(
            $gameId,
            $matchId,
            $round,
            $winnerId,
            $isTeamEvent
        );

        // و رکورد انتقال بازنده به استخر بازنده‌ها نیز باید حذف شود.
        if (!$loserId) {
            return;
        }

        global $wpdb;
        $loserColumn = $isTeamEvent ? 'loser_team_id' : 'loser_player_id';
        $wpdb->delete(
            $wpdb->prefix . 'losers_pool',
            [
                'match_id'   => $matchId,
                'round_from' => $round,
                $loserColumn => $loserId,
            ],
            ['%d', '%d', '%d']
        );
    }

    /**
     * پاک‌سازی زنجیره‌ی بازی‌های بعدی برای داده‌های قدیمی دوحذفی.
     * بازی‌های راند اول و شاخه‌های مستقل دست‌نخورده باقی می‌مانند.
     */
    private function rollbackDependentGamesByPlayers(
        int $gameId,
        int $matchId,
        int $round,
        bool $isTeamEvent
    ): void {
        $sourcePlayers = array_values(array_filter(array_unique(array_map('intval', [
            get_post_meta($gameId, 'player_1', true),
            get_post_meta($gameId, 'player_2', true),
            get_post_meta($gameId, 'final_winner_id', true),
            get_post_meta($gameId, 'final_loser_id', true),
        ]))));

        if (!$sourcePlayers) {
            return;
        }

        $gameIds = get_posts([
            'post_type' => 'mo_game',
            'post_status' => 'any',
            'posts_per_page' => -1,
            'fields' => 'ids',
            'meta_query' => [[
                'key' => 'match_id', 'value' => $matchId, 'compare' => '=', 'type' => 'NUMERIC',
            ]],
        ]);

        $dependent = [];
        $knownPlayers = array_fill_keys($sourcePlayers, true);
        $changed = true;
        while ($changed) {
            $changed = false;
            foreach ($gameIds as $candidateId) {
                $candidateId = (int) $candidateId;
                if ($candidateId === $gameId || isset($dependent[$candidateId])) {
                    continue;
                }

                $candidateRound = (int) get_post_meta($candidateId, 'round_number', true);
                if ($candidateRound <= $round) {
                    continue;
                }

                $players = array_values(array_filter(array_unique(array_map('intval', [
                    get_post_meta($candidateId, 'player_1', true),
                    get_post_meta($candidateId, 'player_2', true),
                    get_post_meta($candidateId, 'final_winner_id', true),
                    get_post_meta($candidateId, 'final_loser_id', true),
                ]))));

                if (!array_intersect($players, array_keys($knownPlayers))) {
                    continue;
                }

                $dependent[$candidateId] = $candidateRound;
                foreach ($players as $playerId) {
                    $knownPlayers[$playerId] = true;
                }
                $changed = true;
            }
        }

        arsort($dependent, SORT_NUMERIC);
        foreach (array_keys($dependent) as $dependentGameId) {
            $this->clearBracketGameLinks((int) $dependentGameId);
            $this->deleteGameWithFrames((int) $dependentGameId);
        }

        global $wpdb;
        $table = $wpdb->prefix . 'round1_matches';
        $playerIds = array_map('intval', array_keys($knownPlayers));
        if ($playerIds) {
            $placeholders = implode(',', array_fill(0, count($playerIds), '%d'));
            $wpdb->query($wpdb->prepare(
                "DELETE FROM {$table}
                 WHERE match_id = %d AND round_number > %d
                   AND table_type IN ('winner', 'loser')
                   AND player_id IN ({$placeholders})",
                ...array_merge([$matchId, $round], $playerIds)
            ));
        }

        if (!$isTeamEvent) {
            $poolTable = $wpdb->prefix . 'losers_pool';
            $tableExists = $wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $poolTable)) === $poolTable;
            if ($tableExists) {
                $wpdb->query($wpdb->prepare(
                    "DELETE FROM {$poolTable} WHERE match_id = %d AND round_from >= %d",
                    $matchId,
                    $round
                ));
            }
        }
    }

    /**
     * بازنشانی کامل فریم‌ها و نتیجه ذخیره‌شده یک بازی.
     */
    private function resetGameFramesAndResult(int $gameId): void
    {
        global $wpdb;

        $frameIds = get_posts([
            'post_type'      => 'mo_frame',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'fields'         => 'ids',
            'meta_query'     => [[
                'key'     => 'game_id',
                'value'   => $gameId,
                'compare' => '=',
                'type'    => 'NUMERIC',
            ]],
        ]);

        if (!empty($frameIds)) {
            $scoresTable = $wpdb->prefix . 'scores';
            $tableExists = $wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $scoresTable)) === $scoresTable;
            if ($tableExists) {
                $placeholders = implode(',', array_fill(0, count($frameIds), '%d'));
                $wpdb->query($wpdb->prepare(
                    "DELETE FROM `{$scoresTable}` WHERE frame_id IN ({$placeholders})",
                    ...array_map('intval', $frameIds)
                ));
            }
        }

        foreach ($frameIds as $frameId) {
            update_post_meta($frameId, 'mo_frame_status', 'pending');
            foreach ([
                'result', 'winner_id', 'winner_name', 'loser_id', 'loser_name',
                'player1_score', 'player2_score',
            ] as $metaKey) {
                delete_post_meta($frameId, $metaKey);
            }
        }

        foreach ([
            'final_winner_id', 'final_winner_name',
            'final_loser_id', 'final_loser_name',
        ] as $metaKey) {
            delete_post_meta($gameId, $metaKey);
        }
    }

    /**
     * بازگردانی نتیجه در جدول ثابت دوحذفی جدید.
     * فقط بازی‌های وابسته به بازی فعلی حذف می‌شوند؛ شاخه‌های مستقل باقی می‌مانند.
     */
    private function rollbackDoubleEliminationGraph(int $gameId, int $matchId): void
    {
        $encodedDefinition = get_post_meta($matchId, 'double_elimination_bracket_definition', true);
        if (!$encodedDefinition) {
            return;
        }

        $definition = is_array($encodedDefinition)
            ? $encodedDefinition
            : json_decode($encodedDefinition, true);
        if (!is_array($definition) || empty($definition['games'])) {
            return;
        }

        $rootKey = get_post_meta($gameId, 'double_bracket_game_id', true);
        if (!$rootKey) {
            return;
        }

        $dependentKeys = $this->getDependentDoubleGameKeys($definition['games'], (string) $rootKey);
        if (empty($dependentKeys)) {
            return;
        }

        $results = get_post_meta($matchId, 'double_elimination_results', true);
        if (is_array($results)) {
            foreach ($dependentKeys as $key) {
                unset($results[$key]);
            }
            if (empty($results)) {
                delete_post_meta($matchId, 'double_elimination_results');
            } else {
                update_post_meta($matchId, 'double_elimination_results', $results);
            }
        }

        global $wpdb;
        $table = $wpdb->prefix . 'round1_matches';
        foreach ($dependentKeys as $key) {
            if ($key === (string) $rootKey || empty($definition['games'][$key])) {
                continue;
            }

            $game = $definition['games'][$key];
            $round = (int) ($game['round'] ?? 0);
            $position = (int) ($game['position'] ?? 0);
            $tableType = (string) ($game['bracket'] ?? 'winner');
            if (!$round || !$position) {
                continue;
            }

            $position1 = (($position - 1) * 2) + 1;
            $position2 = $position1 + 1;
            $wpdb->query($wpdb->prepare(
                "UPDATE {$table}
                 SET player_id = NULL, team_id = NULL, game_id = NULL
                 WHERE match_id = %d AND round_number = %d
                   AND table_type = %s AND position IN (%d, %d)",
                $matchId,
                $round,
                $tableType,
                $position1,
                $position2
            ));
        }

        $dependentGameIds = get_posts([
            'post_type'      => 'mo_game',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'fields'         => 'ids',
            'meta_query'     => [
                ['key' => 'match_id', 'value' => $matchId, 'compare' => '=', 'type' => 'NUMERIC'],
                ['key' => 'double_bracket_game_id', 'value' => $dependentKeys, 'compare' => 'IN'],
            ],
        ]);

        foreach ($dependentGameIds as $dependentGameId) {
            if ((int) $dependentGameId === $gameId) {
                continue;
            }
            $this->deleteGameWithFrames((int) $dependentGameId);
        }

        if (get_post_meta($gameId, 'table_type', true) === 'final') {
            delete_post_meta($matchId, 'tournament_champion_id');
            delete_post_meta($matchId, 'tournament_champion_name');
            update_post_meta($matchId, 'mo_match_status', 'table_created');
        }
    }

    /** @return string[] */
    private function getDependentDoubleGameKeys(array $games, string $rootKey): array
    {
        $keys = [$rootKey];
        $changed = true;
        while ($changed) {
            $changed = false;
            foreach ($games as $gameKey => $game) {
                if (in_array((string) $gameKey, $keys, true) || empty($game['slots'])) {
                    continue;
                }
                foreach ($game['slots'] as $source) {
                    if (!is_array($source) || empty($source)) {
                        continue;
                    }
                    $sourceKey = (string) reset($source);
                    if (in_array($sourceKey, $keys, true)) {
                        $keys[] = (string) $gameKey;
                        $changed = true;
                        break;
                    }
                }
            }
        }
        return array_values(array_unique($keys));
    }

    private function deleteGameWithFrames(int $gameId): void
    {
        global $wpdb;
        $frameIds = get_posts([
            'post_type'      => 'mo_frame',
            'post_status'    => 'any',
            'posts_per_page' => -1,
            'fields'         => 'ids',
            'meta_query'     => [[
                'key' => 'game_id', 'value' => $gameId, 'compare' => '=', 'type' => 'NUMERIC',
            ]],
        ]);

        if (!empty($frameIds)) {
            $scoresTable = $wpdb->prefix . 'scores';
            $tableExists = $wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $scoresTable)) === $scoresTable;
            if ($tableExists) {
                $placeholders = implode(',', array_fill(0, count($frameIds), '%d'));
                $wpdb->query($wpdb->prepare(
                    "DELETE FROM `{$scoresTable}` WHERE frame_id IN ({$placeholders})",
                    ...array_map('intval', $frameIds)
                ));
            }
        }
        foreach ($frameIds as $frameId) {
            wp_delete_post((int) $frameId, true);
        }
        wp_delete_post($gameId, true);
    }

    private function clearBracketGameLinks(int $gameId): void
    {
        global $wpdb;
        $wpdb->update(
            $wpdb->prefix . 'round1_matches',
            ['game_id' => null],
            ['game_id' => $gameId],
            ['%s'],
            ['%d']
        );
    }


    /**
     * تابع validate برای بررسی امکان بازگشت نتیجه بازی
     * @param int $game_id شناسه بازی
     * @return bool امکان بازگشت یا نه
     */
    public function validate_comback_game($game_id) {
        $round = get_post_meta($game_id, "round_number", true);
        if ($round == false || $round == '') {
            $this->notice->set_notice("round_number_not_exist", "شماره راند بازی فعلی معتبر نیست", "error");
            return false;
        }

        $match_id = get_post_meta($game_id, "match_id", true);
        $player_1 = get_post_meta($game_id, "player_1", true);
        $player_2 = get_post_meta($game_id, "player_2", true);

        // تعیین نوع بازی
        $knockout_table_type = get_post_meta($match_id, "knockout_table_type", true);
        $is_team_event = ($knockout_table_type == 'teamEvent');

        // چک کردن حضور بازیکنان در راندهای بالاتر (از round + 2 به بعد)
        $round_most_check = $round + 2;
        $players_to_check = [$player_1, $player_2];

        foreach ($players_to_check as $player) {
            if (empty($player)) continue;

            // کوئری سفارشی برای چک کردن round_number >= round_most_check
            $table_name = $this->round1_matches_model->table_name;
            $column = $is_team_event ? 'team_id' : 'player_id';
            $query = $this->round1_matches_model->wpdb->prepare(
                "SELECT COUNT(*) FROM {$table_name} WHERE match_id = %d AND round_number >= %d AND {$column} = %s",
                $match_id,
                $round_most_check,
                $player
            );
            $count = $this->round1_matches_model->wpdb->get_var($query);

            if ($count > 0) {
                $this->notice->set_notice("next_game_played", "بازی بعدی اجرا شده است و امکان بازگشت نتیجه وجود ندارد.", "error");
                return false;
            }
        }

        return true;
    }




    public function index() {


        if(isset($this->inputs["comback"])){
            $this->comeback_game($this->inputs["game_id"]) ;
        }


        $data = array() ;


        $res = $this->getGamesByMathes( 1) ;

        $res['matches'] = $this->add_print_link_to_games($res['matches']);

        foreach ($res AS $key => $value) {
            $data["$key"] = $value ;
        }

        $data["display_user_name"] =$this->user->get_current_user_display_name() ;
        $data["user_avatar"] = $this->user->get_avatar_url() ? $this->user->get_avatar_url() :  Helper::getAvatar('default_avatar_attachment_id') ;
        $data["display_notice"] =$this->notice->show_notices_bootrtrap($this->notice) ;
        $data["search"] =  $this->inputs["search"] ?? ""  ;
        $this->render_view("rfe_display_games_judge", $data);
    }


    private function add_print_link_to_games($games)
    {
        $snooker_page_id  = get_option('as_snooker_print_page_id');
        $snooker_page_url = get_permalink($snooker_page_id);

        $page_id  = get_option('as_other_games_print_page_id');
        $page_url = get_permalink($page_id);
        foreach ($games as &$game)
        {
            if ($game['competition_type'] == 'sportSnooker') {
                $link = add_query_arg('game_id', $game['ID'], $snooker_page_url);
            } else {
                $link = add_query_arg('game_id', $game['ID'], $page_url);
            }
            $game['print_link'] = $link;
        }
        unset($game);

        return $games;

    }

    /**
     * دریافت مسابقات داور با صفحه بندی
     * @param int $userId شناسه کاربر داور
     * @param int $page شماره صفحه
     * @param int $perPage تعداد آیتم در هر صفحه
     * @return array داده‌های مسابقات و صفحه بندی
     */

    private function getGamesByMathes($page = 1, $perPage = 10)
    {
        $search = isset($this->inputs["search"]) ? sanitize_text_field($this->inputs["search"]) : '';

        if (isset($this->inputs["page_num"])) {
            $page = max(1, (int) $this->inputs["page_num"]);
        }

        $offset    = ($page - 1) * $perPage;
        $refereeId = $this->user->user_id();

        // ============ ۱. همه‌ی بازی‌های این داور ============
        $referee_game_ids = $this->getRefereeGameIds($refereeId);

        if (empty($referee_game_ids)) {
            return [
                'matches'    => [],
                'pagination' => $this->paginate(0, $perPage, $page),
                'search'     => $search,
            ];
        }

        // ============ ۲. اعمال سرچ (اگه داشتیم) ============
        $final_ids = $referee_game_ids;

        if (!empty($search)) {
            $search_ids = $this->searchGamesByTerm($search, $referee_game_ids);
            $final_ids  = array_values(array_intersect($referee_game_ids, $search_ids));

            if (empty($final_ids)) {
                return [
                    'matches'    => [],
                    'pagination' => $this->paginate(0, $perPage, $page),
                    'search'     => $search,
                ];
            }
        }

        // ============ ۳. صفحه‌بندی + گرفتن پست‌ها ============
        $totalGames = count($final_ids);
        $pagedIds   = array_slice($final_ids, $offset, $perPage);

        $games = [];
        if (!empty($pagedIds)) {
            $query = new \WP_Query([
                'post_type'      => 'mo_game',
                'post__in'       => $pagedIds,
                'posts_per_page' => $perPage,
                'orderby'        => 'post__in',
            ]);

            if ($query->have_posts()) {
                while ($query->have_posts()) {
                    $query->the_post();
                    $games[] = $this->buildGameRow(get_the_ID());
                }
                wp_reset_postdata();
            }
        }

        return [
            'matches'    => $games,
            'pagination' => $this->paginate($totalGames, $perPage, $page),
            'search'     => $search,
        ];
    }

    /**
     * گرفتن ID بازی‌های قابل مشاهده برای این داور.
     * در مسابقاتی که محدودیت داور غیرفعال شده، همه داورها بازی‌ها را می‌بینند.
     */
    private function getRefereeGameIds(int $refereeId): array
    {
        $unrestrictedMatchIds = get_posts([
            'post_type'      => 'mo_match',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'fields'         => 'ids',
            'meta_query'     => [
                [
                    'key'     => 'no_referee_restriction',
                    'value'   => '1',
                    'compare' => '=',
                ],
            ],
        ]);

        $refereeMetaQuery = [
            [
                'key'     => 'referee',
                'value'   => $refereeId,
                'compare' => '=',
                'type'    => 'NUMERIC',
            ],
        ];

        if (!empty($unrestrictedMatchIds)) {
            $refereeMetaQuery = [
                'relation' => 'OR',
                $refereeMetaQuery[0],
                [
                    'key'     => 'match_id',
                    'value'   => array_map('intval', $unrestrictedMatchIds),
                    'compare' => 'IN',
                    'type'    => 'NUMERIC',
                ],
            ];
        }

        $query = new \WP_Query([
            'post_type'      => 'mo_game',
            'posts_per_page' => -1,
            'fields'         => 'ids',
            'post_status'    => 'publish',
            'meta_query'     => $refereeMetaQuery,
            'orderby' => 'date',
            'order'   => 'DESC',
        ]);

        return array_map('intval', $query->posts);
    }

    /**
     * جستجو روی: عنوان game + بازیکنان + عنوان match + نوع جدول + رشته
     * ولی فقط بین بازی‌های داده‌شده (برای امنیت)
     */
    private function searchGamesByTerm(string $search, array $allowed_game_ids): array
    {
        global $wpdb;

        if (empty($allowed_game_ids) || empty($search)) {
            return [];
        }

        $like        = '%' . $wpdb->esc_like($search) . '%';
        $id_placeholders = implode(',', array_fill(0, count($allowed_game_ids), '%d'));

        // ============ ۱. game هایی که عنوانشون با سرچ می‌خونه ============
        $title_match_ids = $wpdb->get_col($wpdb->prepare("
        SELECT ID FROM {$wpdb->posts}
        WHERE post_type = 'mo_game'
          AND post_status = 'publish'
          AND ID IN ($id_placeholders)
          AND post_title LIKE %s
    ", ...array_merge($allowed_game_ids, [$like])));

        // ============ ۲. match_ids که عنوان/نوع/رشته‌شون با سرچ می‌خونه ============
        $types_knockout = [
            'تک حذفی'         => 'Knockout',
            'دو حذفی'         => 'doubleElimination',
            'دو حذفی گروهی'   => 'doubleEliminationGroup',
            'گروهی'           => 'roundRobin',
            'لیگ'             => 'league',
            'لیگ تیم‌ها'       => 'leagueTeam',
            'تیمی'            => 'teamEvent',
            'دو حذفی گروهی'   => 'groupDouble',
        ];

        // چک کن اسم فارسی یا کلید انگلیسی مچ می‌شه
        $matched_types = [];
        foreach ($types_knockout as $fa => $en) {
            if (stripos($fa, $search) !== false || stripos($en, $search) !== false) {
                $matched_types[] = $en;
            }
        }

        $valid_types = \App\model\mo_match::$valid_types; // ['sportSnooker' => 'اسنوکر', ...]
        $matched_sports = [];
        foreach ($valid_types as $key => $fa) {
            if (stripos($fa, $search) !== false || stripos($key, $search) !== false) {
                $matched_sports[] = $key;
            }
        }

        // گرفتن match_id ها با شرایط مختلف
        $match_id_conditions = [
            // عنوان match
            $wpdb->prepare("post_title LIKE %s", $like),
        ];

        if (!empty($matched_types)) {
            $type_placeholders = implode(',', array_fill(0, count($matched_types), '%s'));
            $match_id_conditions[] = $wpdb->prepare("ID IN (
            SELECT post_id FROM {$wpdb->postmeta}
            WHERE meta_key = 'knockout_table_type' AND meta_value IN ($type_placeholders)
        )", ...$matched_types);
        }

        if (!empty($matched_sports)) {
            $sport_placeholders = implode(',', array_fill(0, count($matched_sports), '%s'));
            $match_id_conditions[] = $wpdb->prepare("ID IN (
            SELECT post_id FROM {$wpdb->postmeta}
            WHERE meta_key = 'competition_type' AND meta_value IN ($sport_placeholders)
        )", ...$matched_sports);
        }

        $match_ids = $wpdb->get_col("
        SELECT ID FROM {$wpdb->posts}
        WHERE post_type = 'mo_match'
          AND post_status = 'publish'
          AND (" . implode(' OR ', $match_id_conditions) . ")
    ");

        // ============ ۳. بازی‌های مربوط به اون match_ids ============
        $game_ids_by_match = [];
        if (!empty($match_ids)) {
            $match_placeholders = implode(',', array_fill(0, count($match_ids), '%d'));
            $game_ids_by_match = $wpdb->get_col($wpdb->prepare("
            SELECT DISTINCT post_id FROM {$wpdb->postmeta}
            WHERE meta_key = 'match_id' AND meta_value IN ($match_placeholders)
        ", ...$match_ids));
        }

        // ============ ۴. بازیکنان/تیم‌هایی که اسمشون با سرچ می‌خونه ============
        // ۴a: کاربران
        $user_ids = $wpdb->get_col($wpdb->prepare("
        SELECT ID FROM {$wpdb->users}
        WHERE display_name LIKE %s OR user_login LIKE %s
    ", $like, $like));

        // ۴b: player_post_ids از mo_r_match_user
        $player_post_ids = [];
        if (!empty($user_ids)) {
            $user_placeholders = implode(',', array_fill(0, count($user_ids), '%d'));
            $player_post_ids = $wpdb->get_col($wpdb->prepare("
            SELECT post_id FROM {$wpdb->postmeta}
            WHERE meta_key = 'user_id' AND meta_value IN ($user_placeholders)
        ", ...$user_ids));
        }

        // ۴c: تیم‌ها
        $team_ids = $wpdb->get_col($wpdb->prepare("
        SELECT ID FROM {$wpdb->posts}
        WHERE post_type = 'mo_team' AND post_status = 'publish' AND post_title LIKE %s
    ", $like));

        // ۴d: بازی‌هایی که player_1 یا player_2 شون اینا هستن
        $all_player_ids = array_merge(
            array_map('intval', $player_post_ids),
            array_map('intval', $team_ids)
        );
        $all_player_ids = array_values(array_unique(array_filter($all_player_ids)));

        $game_ids_by_player = [];
        if (!empty($all_player_ids)) {
            $player_placeholders = implode(',', array_fill(0, count($all_player_ids), '%d'));
            $game_ids_by_player = $wpdb->get_col($wpdb->prepare("
            SELECT DISTINCT post_id FROM {$wpdb->postmeta}
            WHERE meta_key IN ('player_1', 'player_2')
              AND meta_value IN ($player_placeholders)
        ", ...$all_player_ids));
        }

        // ============ ۵. ترکیب همه‌ی نتایج ============
        $all_ids = array_merge(
            array_map('intval', $title_match_ids),
            array_map('intval', $game_ids_by_match),
            array_map('intval', $game_ids_by_player)
        );

        // فقط بازی‌های مجاز (امنیت)
        $all_ids = array_values(array_intersect(
            array_values(array_unique(array_filter($all_ids))),
            $allowed_game_ids
        ));

        return $all_ids;
    }

    /**
     * ساخت آرایه‌ی اطلاعات یه ردیف بازی (برای ویو)
     */
    private function buildGameRow(int $postId): array
    {
        $match_id            = get_post_meta($postId, 'match_id', true);
        $match_post          = get_post($match_id);
        $match_title         = $match_post ? $match_post->post_title : '';
        $competition_type    = $match_post ? get_post_meta($match_post->ID, "competition_type", true) : '';
        $game_frames         = $match_post ? get_post_meta($match_post->ID, "framesPerGame", true) : '';
        $knockout_table_type = $match_post ? get_post_meta($match_post->ID, "knockout_table_type", true) : '';

        $player_1_id = get_post_meta($postId, 'player_1', true);
        $player_2_id = get_post_meta($postId, 'player_2', true);
        $referee_id  = get_post_meta($postId, 'referee', true);
        $game_status = get_post_meta($postId, 'mo_game_status', true);

        $referee_name = $referee_id ? $this->user->get_user_display_name($referee_id) : "مشخص نشده";

        $form_validate = new \AsInc\form_validate();
        $link_judge_game = "";
        $link_lable      = "";

        if (!$form_validate->is_empty($player_1_id) && !$form_validate->is_empty($player_2_id) && $game_status != "mo_end") {
            $link_judge_game = \AsInc\Helper::route("rfe_display_frames") . "&game_id=$postId";
            $link_lable      = "سوت آغاز بازی";
        } else {
            $link_lable = "در انتظار تکمیل جایگاه جدول حذفی";
        }

        if ($game_status == "mo_end") {
            $link_lable = "بازی تمام شده";
        }

        return [
            'ID'                  => $postId,
            'match_title'         => $match_title,
            'title'               => get_the_title($postId),
            'referee'             => $referee_name,
            'player_1'            => $player_1_id,
            'player_1_name'       => $this->user->get_player_name($knockout_table_type, $player_1_id),
            'player_2'            => $player_2_id,
            'player_2_name'       => $this->user->get_player_name($knockout_table_type, $player_2_id),
            'position_1'          => get_post_meta($postId, 'position_1', true) ?: "نامشخص",
            'position_2'          => get_post_meta($postId, 'position_2', true) ?: "نامشخص",
            'competition_date'    => get_post_meta($postId, 'address', true) ?: "مشخص نشده",
            'round_number'        => get_post_meta($postId, 'round_number', true),
            'leg'                 => get_post_meta($postId, 'leg', true) ?: '',
            'competition_type'    => $competition_type,
            'game_status_label'   => $this->model_game->mo_game_status_lable($postId),
            'game_status'         => $game_status,
            'game_frames'         => $game_frames,
            'knockout_table_type' => $knockout_table_type,
            'winnerorloser'       => $this->model_game->round_winner_or_loser($postId),
            'link_judge_game'     => $link_judge_game,
            'link_lable'          => $link_lable,
        ];
    }


    private function getMatchUserIdsByPlayerName($name) {
        $userIds = get_users([
            'search' => '*' . esc_sql($name) . '*',
            'search_columns' => ['display_name'],
            'fields' => 'ID',
        ]);
        if (empty($userIds)) {
            return [];
        }
        $query = new \WP_Query([
            'post_type' => 'mo_r_match_user',
            'posts_per_page' => -1,
            'fields' => 'ids',
            'meta_query' => [
                [
                    'key' => 'user_id',
                    'value' => $userIds,
                    'compare' => 'IN',
                    'type' => 'NUMERIC',
                ],
            ],
        ]);
        return $query->posts;
    }



    /**
     * تابع برای گرفتن IDهای بازیکنان بر اساس نام (فرض بر اینکه بازیکنان کاربران هستند)
     * @param string $name نام برای سرچ
     * @return array آرایه‌ای از IDها
     */
    private function getPlayerIdsByName($name) {
        $users = get_users([
            'search' => '*' . esc_sql($name) . '*',
            'search_columns' => ['display_name'],
            'fields' => 'ID',
        ]);
        return $users;
    }

    private function getMatchIdByName($name) {
        $query = new \WP_Query([
            'post_type' => 'mo_match',
            'posts_per_page' => -1,
            'fields' => 'ids',
            's' => $name, // سرچ در عنوان پست
        ]);
        return $query->posts;
    }

    /**
     * تابع صفحه بندی ساده
     */

    /**
     * تابع صفحه بندی ساده
     */
    private function paginate($totalItems, $perPage, $currentPage)
    {
        $paginator = new \App\inc\PanelPaginator();
        return $paginator->paginationInfo($totalItems, $perPage, $currentPage);
    }
}
