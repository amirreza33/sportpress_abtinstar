<?php

namespace App\inc;

use App\controller\dashboard;
use App\controller\org_create_round_1;
use App\controller\orgDisPlayer;
use App\handler\NewsHandler;
use App\handler\orgEliminationTable\KnockoutHandler;
use App\handler\orgEliminationTable\DoubleEliminationHandler;
use App\model\mo_frame;
use App\model\mo_game;
use App\model\mo_match;
use App\model\mo_news;
use App\model\round1MatchesModel;
use App\model\user;
use App\handler\orgEliminationTable\LeaguePlayerHandler;
use App\handler\orgEliminationTable\LeagueTeamHandler;
use App\inc\DoubleEliminationBracket;

class OrgEliminationTableHelper extends dashboard
{
    protected $wpdb ;
    protected $table ;
    public $model;
    public $modelGame;
    public $modelFrame;
    public $prepare;
    public $user;
    public $calculator;
    public $model_match;
    public $orgDisplayPlayer ;
    public $type;
    protected $round1Model;

    public function __construct()
    {
        global $wpdb;
        parent::__construct();
        $this->user             = user::get_instance();
        $this->wpdb             = $wpdb;
        $this->table            = $wpdb->prefix . 'round1_matches';
        $this->round1Model      = new round1MatchesModel();
        $this->modelGame        = new mo_game();
        $this->modelFrame       = new mo_frame();
        $this->prepare          = new RoundMatchInputPreparer();
        $this->calculator       = new EliminationCalculator();
        $this->model_match      = new mo_match();
        $this->orgDisplayPlayer = new orgDisPlayer() ;
    }

    /** Read bracket data for public pages without running dashboard auth. */
    public static function getPublicEliminationData($matchId, $knockoutType, $tableType): array
    {
        $reflection = new \ReflectionClass(static::class);
        /** @var self $helper */
        $helper = $reflection->newInstanceWithoutConstructor();

        return $helper->getEliminationDataHelper($matchId, $knockoutType, $tableType);
    }

    public function resolve_handler($type, $inputs)
    {
        return match ($type) {
            'Knockout'               => new KnockoutHandler($this->table, $type, $inputs),
            'doubleElimination'      => new DoubleEliminationHandler($this->table, $type, $inputs),
            'league'                 => new LeaguePlayerHandler($this->table, $type, $inputs),
            'leagueTeam'             => new LeagueTeamHandler($this->table, $type, $inputs),
        };
    }

    public function getRegisteredPlayersCount(int $matchId): int
    {
        if (!$matchId) {
            return 0;
        }
        $players = $this->orgDisplayPlayer->getRegisteredPlayers($matchId, false, true);
        return count($players);
    }

    public function get_loser_players_count($match_id){
        $losers_ids = $this->getAllLosersIds($match_id);
        return count($losers_ids) ;
    }

    /**
     * گرفتن همه ID بازنده‌ها از losers_pool برای یک مسابقه
     */
    protected function getAllLosersIds(int $match_id): array
    {
        global $wpdb;
        $table = $wpdb->prefix . 'losers_pool';

        $losers = $wpdb->get_results($wpdb->prepare(
            "SELECT loser_player_id, loser_team_id FROM $table WHERE match_id = %d ORDER BY id ASC",
            $match_id
        ), ARRAY_A);

        if (empty($losers)) {
            return [];
        }

        $losers_ids = [];
        $index = 1;
        foreach ($losers as $loser) {
            $id = $loser['loser_player_id'] ?: $loser['loser_team_id'];
            if ($id) {
                $losers_ids[$index] = (int) $id;
                $index++;
            }
        }

        return $losers_ids;
    }

    public function get_loser_players(int $matchId): array
    {
        $loser_ids = $this->getAllLosersIds($matchId);

        $meta_query = [
            [
                'key' => 'match_id',
                'value' => $matchId,
                'compare' => '=',
            ],
        ];

        $args = [
            'post_type' => 'mo_r_match_user',
            'posts_per_page' => -1,
            'post__in' => $loser_ids,
            'meta_query' => $meta_query,
        ];

        $playersPosts = get_posts($args);
        $players = [];

        foreach ($playersPosts as $playerPost) {
            $userId = $playerPost->post_author;
            $userInfo = get_userdata($userId);
            $userName = $userInfo ? $userInfo->display_name : 'نامشخص';

            $paidMeta = get_post_meta($playerPost->ID, 'paid', true);
            $paidLabel = $paidMeta ? '<span class="badge badge-success">بله</span>' : '<span class="badge badge-danger">خیر</span>';

            $verifyMeta = get_post_meta($playerPost->ID, 'mo_org_verify', true);
            switch ($verifyMeta) {
                case 'accept':
                    $verifyLabel = '<span class="badge badge-success">بازی داده میشود</span>';
                    break;
                case 'reject':
                    $verifyLabel = '<span class="badge badge-danger">بازی داده نمیشود</span>';
                    break;
                default:
                    $verifyLabel = '<span class="badge badge-warning">نامشخص</span>';
                    break;
            }

            $players[] = [
                'post_id' => $playerPost->ID,
                'name' => $userName,
                'paid' => $paidLabel,
                'verify' => $verifyLabel,
                'verify_meta' => $verifyMeta,
            ];
        }

        return $players;
    }

    private function get_nearest_power_of_two($totalplayers){
        if ($totalplayers < 1) {
            return 2;
        }

        $power = 1;
        while ($power < $totalplayers) {
            $power *= 2;
        }
        return $power;
    }

    public function validate_round1_teams(array $round1Teams,$teams): array {
        $errors = [];
        $teamcount = count($teams) ;
        $nearest_pwer_of_tow = $this->get_nearest_power_of_two($teamcount) ;

        $avilablerest = $nearest_pwer_of_tow - $teamcount ;

        $restcount= 0 ;
        foreach ($round1Teams as $pos => $teamId) {
            if($teamId == "rest"){
                $restcount++ ;
            }

            if ($teamId == "" || $teamId == null) {
                $this->notice->set_notice("empty$pos","فیلد شماره $pos خالی است" , "error") ;
                $errors[] = "فیلد جایگاه {$pos} خالی است. لطفا همه فیلدها را پر کنید.";
            }
        }

        if($avilablerest != $restcount) {
            $this->notice->set_notice("restcheck"," در این جدول فقط $avilablerest استراحت باید باشد " , "error") ;
        }
        if (!empty($errors)) {
            return [false, $errors];
        }

        $teamsFiltered = array_filter($round1Teams, function($val){
            return $val !== 'rest';
        });
        if (count($teamsFiltered) !== count(array_unique($teamsFiltered))) {
            $this->notice->set_notice("repetetive","هر تیم فقط می‌تواند در یک جایگاه حضور داشته باشد. تیم‌های تکراری وجود دارد" , "error") ;
            $errors[] = "هر تیم فقط می‌تواند در یک جایگاه حضور داشته باشد. تیم‌های تکراری وجود دارد.";
        }

        ksort($round1Teams);
        $prevRest = false;
        foreach ($round1Teams as $pos => $val) {
            if ($val === 'rest') {
                if ($prevRest) {
                    $posminus = $pos-1 ;
                    $this->notice->set_notice("restre$posminus,$pos","دو جایگاه استراحت پشت سر هم مجاز نیستند (بین جایگاه {$posminus} و {$pos})." , "error") ;
                    $errors[] = "دو جایگاه استراحت پشت سر هم مجاز نیستند (بین جایگاه {$posminus} و {$pos}).";
                    break;
                }
                $prevRest = true;
            } else {
                $prevRest = false;
            }
        }

        if (!empty($errors)) {
            return [false, $errors];
        }

        return [true, []];
    }

    public function saveRound1(int $matchId, array $round1Teams, int $roundNumber = 1, ?string $matchType = null,$table_type="winner"): bool
    {
        if (empty($round1Teams) || !$matchId) {
            $this->notice->set_notice('invalid_data', 'داده‌های راند اول ناقص است.', 'error');
            return false;
        }

        if (!in_array($table_type, ['winner', 'loser'])) {
            $table_type = 'winner';
            $this->notice->set_notice('invalid_table_type', 'نوع جدول نامعتبر است. از  استفاده شد.', 'error');
        }

        global $wpdb;
        $table = $wpdb->prefix . 'round1_matches';
        $wpdb->delete(
            $table,
            [
                'match_id' => $matchId,
                'table_type' => $table_type,
            ],
            ['%d', '%s']
        );

        foreach ($round1Teams as $position => $teamId) {
            $teamIdToSave = ($teamId === 'rest') ? null : intval($teamId);

            $insertData = [
                'match_id' => $matchId,
                'round_number' => $roundNumber,
                'position' => intval($position),
                'match_type' => $matchType,
                'game_id' => null,
                'table_type' => $table_type,
            ];

            if ($matchType == "teamEvent" OR $matchType == "leagueTeam") {
                $insertData["team_id"] = $teamIdToSave;
            }
            elseif ($matchType == "Knockout" OR $matchType == "doubleElimination"
                OR $matchType == "doubleEliminationGroup" OR $matchType == "league") {
                $insertData["player_id"] = $teamIdToSave;
            }

            $insertedId = $this->round1Model->insert($insertData);
            if (!$insertedId) {
                $this->notice->set_notice('db_error', "خطا در ذخیره جایگاه {$position}.", 'error');
                return false;
            }
        }

        $this->notice->set_notice('round1_saved', 'داده‌های راند اول با موفقیت ذخیره شدند.', 'success');
        return true;
    }

    public function getEliminationDataHelper($matchId,$knockout_type, $table_type)
    {
        global $wpdb;
        $table = $wpdb->prefix . 'round1_matches';

        $winnersTable = [];
        $losersTable = [];

        // In a double-elimination table, an empty later-round slot can be a
        // deliberate bye/rest. Keep unresolved future slots as «نامشخص», but
        // render resolved bye slots as «استراحت» instead of showing a false
        // unknown player in the internal bracket.
        $doubleResolved = [];
        $doubleDefinition = null;
        if (in_array($knockout_type, ['doubleElimination', 'doubleEliminationGroup'], true)) {
            $encodedDefinition = get_post_meta($matchId, 'double_elimination_bracket_definition', true);
            if ($encodedDefinition) {
                $doubleDefinition = is_string($encodedDefinition)
                    ? json_decode($encodedDefinition, true)
                    : $encodedDefinition;
                if (is_array($doubleDefinition['games'] ?? null)) {
                    $storedResults = get_post_meta($matchId, 'double_elimination_results', true);
                    $storedResults = is_array($storedResults) ? $storedResults : [];
                    $winnerResults = [];
                    foreach ($storedResults as $gameKey => $storedResult) {
                        if (isset($storedResult['winner'])) {
                            $winnerResults[$gameKey] = (int) $storedResult['winner'];
                        }
                    }
                    $doubleResolved = (new DoubleEliminationBracket())->resolve(
                        $doubleDefinition['games'],
                        $winnerResults
                    );
                }
            }
        }

        $firstRoundCount = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table WHERE match_id = %d AND round_number = 1 AND table_type = %s",
            $matchId,
            $table_type
        ));

        if (!$firstRoundCount) {
            return array(
                "winners_tabel" => $winnersTable,
                "losers_tabel" => $losersTable
            ) ;
        }

        $totalRounds = (int) $wpdb->get_var($wpdb->prepare(
            "SELECT MAX(round_number) FROM $table WHERE match_id = %d AND table_type = %s",
            $matchId,
            $table_type
        ));


        for ($roundNumber = 1; $roundNumber <= $totalRounds; $roundNumber++) {
            $rows = $wpdb->get_results($wpdb->prepare(
                "SELECT * FROM $table WHERE match_id = %d AND round_number = %d AND table_type = %s ORDER BY position ASC",
                $matchId, $roundNumber, $table_type
            ), ARRAY_A);

            $rowsByPosition = [];
            $maxPos = 0;
            foreach ($rows as $row) {
                $rowsByPosition[(int)$row['position']] = $row;
                if ((int)$row['position'] > $maxPos) {
                    $maxPos = (int)$row['position'];
                }
            }

            // Keep empty destination slots visible in the organizer dashboard.
            // The old calculation used only rows that already had data, so a
            // not-yet-resolved player disappeared instead of being shown as
            // «نامشخص». The definition is the source of truth for double
            // elimination round size; single elimination remains unchanged.
            if ($doubleDefinition && is_array($doubleDefinition['games'] ?? null)) {
                foreach ($doubleDefinition['games'] as $doubleGame) {
                    if (($doubleGame['bracket'] ?? '') !== $table_type
                        || (int) ($doubleGame['round'] ?? 0) !== $roundNumber) {
                        continue;
                    }

                    $gameEndPosition = ((int) ($doubleGame['position'] ?? 0) * 2);
                    $maxPos = max($maxPos, $gameEndPosition);
                }
            }

            if ($maxPos == 0 && $roundNumber == 1) {
                $maxPos = 2;
            }

            $roundEntries = [];
            for ($pos = 1; $pos <= $maxPos; $pos++) {
                if (isset($rowsByPosition[$pos])) {
                    $row = $rowsByPosition[$pos];
                    $hasParticipant = !empty($row['player_id']) || !empty($row['team_id']);
                    if ($roundNumber > 1 && !$hasParticipant) {
                        $displayName = 'نامشخص';
                        if ($doubleDefinition && $doubleResolved) {
                            foreach ($doubleDefinition['games'] as $gameKey => $doubleGame) {
                                if (
                                    ($doubleGame['bracket'] ?? '') !== $table_type
                                    || (int) ($doubleGame['round'] ?? 0) !== $roundNumber
                                    || (int) ($doubleGame['position'] ?? 0) !== (int) ceil($pos / 2)
                                ) {
                                    continue;
                                }

                                $slotIndex = (($pos - 1) % 2);
                                $resolvedGame = $doubleResolved[$gameKey] ?? null;
                                if (
                                    $resolvedGame
                                    && in_array($resolvedGame['status'] ?? '', ['bye', 'empty'], true)
                                    && empty($resolvedGame['slots'][$slotIndex]['player_id'])
                                ) {
                                    $displayName = 'استراحت';
                                }
                                break;
                            }
                        }
                    } else {
                        $displayName = $this->getDisplayName($row);
                    }
                } else {
                    $displayName = 'نامشخص';
                }
                $roundEntries[] = $displayName;
            }

            if ($table_type == 'loser') {
                $losersTable["round_$roundNumber"] = $roundEntries;
            } else {
                $winnersTable["round_$roundNumber"] = $roundEntries;
            }
        }

        if ($table_type == 'winner') {
            if ($knockout_type == 'doubleElimination' OR $knockout_type == 'doubleEliminationGroup') {
                $losersData = $this->getEliminationDataHelper($matchId, $knockout_type,'loser');
                $losersTable = $losersData["losers_tabel"] ?? [];
            }
        }

        $result = $this->displayFrameResults($matchId);

        return [
            "winners_final"    => $result['final'],
            "losers_final"     => $result['final_losers'],
            "winners_tabel"    => $winnersTable,
            "losers_tabel"     => $losersTable
        ];
    }

    public function displayFrameResults($matchId)
    {
        global $wpdb;
        $ids = $wpdb->get_col(
            $wpdb->prepare(
                "
        SELECT post_id
        FROM {$wpdb->postmeta}
        WHERE meta_key = %s
          AND meta_value = %d
        ",
                'match_id',
                $matchId
            )
        );

        $post_ids = get_posts([
            'post_type' => 'mo_game',
            'post__in'  => $ids,
            'fields'    => 'ids',
            'orderby'   => 'post__in',
            'posts_per_page' => -1,
        ]);

        if (empty($post_ids)) {
            return ['final' => [], 'final_losers' => []];
        }

        $placeholders1 = implode(',', array_fill(0, count($post_ids), '%d'));

        $sql = $wpdb->prepare(
            "
            SELECT *
            FROM {$wpdb->postmeta}
            WHERE post_id IN ($placeholders1)
            ",
            $post_ids
        );

        $meta_rows = $wpdb->get_results($sql);

        $winnersID   = [];
        $losersID    = [];

        foreach ($meta_rows as $row)
        {
            if ($row->meta_key == 'table_type')
            {
                if ($row->meta_value == 'winner') $winnersID[] = $row->post_id;
                else if ($row->meta_value == 'loser') $losersID[] = $row->post_id;
            }
        }
        $games       = [];
        $games_loser = [];
        foreach ($meta_rows as $row) {
            $post_id = $row->post_id;
            if (in_array($post_id,$winnersID)) {
                if (!isset($games[$post_id])) {
                    $games[$post_id] = [
                        'round_number' => null,
                        'game_id' => $post_id,
                    ];
                }

                switch ($row->meta_key) {
                    case 'round_number':
                        $games[$post_id]['round_number'] = (int)$row->meta_value;
                        break;
                    case 'final_winner_id' :
                        $games[$post_id]['final_winner_id'] = $row->meta_value;
                        break;
                    case 'final_loser_id' :
                        $games[$post_id]['final_loser_id'] = $row->meta_value;
                        break;
                }
            }
            else if (in_array($post_id,$losersID)) {
                if (!isset($games_loser[$post_id])) {
                    $games_loser[$post_id] = [
                        'round_number' => null,
                        'game_id' => $post_id,
                    ];
                }

                switch ($row->meta_key) {
                    case 'round_number':
                        $games_loser[$post_id]['round_number'] = (int)$row->meta_value;
                        break;
                    case 'final_winner_id' :
                        $games_loser[$post_id]['final_winner_id'] = $row->meta_value;
                        break;
                    case 'final_loser_id' :
                        $games_loser[$post_id]['final_loser_id'] = $row->meta_value;
                        break;
                }
            }
        }

        $sql = $wpdb->prepare(
            "
        SELECT *
        FROM {$wpdb->postmeta}
        WHERE meta_key = %s
          AND meta_value IN ($placeholders1)
    ",
            array_merge(['game_id'], $post_ids)
        );

        $frame_ids = $wpdb->get_results($sql);

        $frameWinners = [];
        $frameLosers = [];

        foreach ($frame_ids as $frame)
        {
            if (in_array($frame->meta_value,$winnersID)) $frameWinners[] = $frame->post_id;
            if (in_array($frame->meta_value,$losersID)) $frameLosers[] = $frame->post_id;
        }

        // --- Winners ---
        $results_by_name = [];
        $prepare_args = $frameWinners;

        if (!empty($prepare_args))
        {
            $placeholders = implode(',', array_fill(0, count($frameWinners), '%d'));
            $sql = $wpdb->prepare(
                "
            SELECT *
            FROM {$wpdb->postmeta}
            WHERE post_id IN ($placeholders)
            ORDER BY post_id ASC
            ",
                $prepare_args
            );

            $meta_rows = $wpdb->get_results($sql);
            $frames       = [];
            $results      = [];

            foreach ($meta_rows as $row) {
                $post_id = $row->post_id;
                $frames[$post_id][$row->meta_key] = $row->meta_value;
            }

            foreach ($frames as $frame) {
                if (isset($frame['mo_frame_status']) && $frame['mo_frame_status'] == 'end_frame'
                    && isset($frame['result']) && $frame['result'] != 'draw')
                {
                    $game_id     = $frame['game_id'];
                    $winner_id   = $frame['winner_id'];
                    $loser_id    = $frame['loser_id'];
                    $winner_name = $frame['winner_name'];
                    $loser_name  = $frame['loser_name'];

                    if (!isset($results[$game_id][$loser_id])) {
                        $results[$game_id][$loser_id] = [
                            'name' => $loser_name,
                            'winner_id' => $loser_id,
                            'wins' => $results[$game_id][$loser_id]['wins'] ?? 0
                        ];
                    }

                    if (!isset($results[$game_id][$winner_id])) {
                        $results[$game_id][$winner_id] = [
                            'name' => $winner_name,
                            'winner_id' => $winner_id,
                            'wins' => 1
                        ];
                    }
                    else {
                        $results[$game_id][$winner_id]['wins']++;
                    }
                }
            }

            foreach ($results as $game_id => $players) {
                $results_by_name[$game_id] = [];
                foreach ($players as $player_id => $player_data) {
                    $name = $player_data['name'];
                    $results_by_name[$game_id][$name] = $player_data;
                }
            }
        }

        $final = [];
        foreach ($games as $gameId => $gameData) {
            $keys = array_keys($results_by_name[$gameId] ?? []);
            foreach ($keys as $key)
            {
                $final['round_'.$gameData['round_number']][$key] =
                    $results_by_name[$gameId][$key] ?? '';

                $res = $results_by_name[$gameId][$key]['winner_id'];

                if(isset($gameData['final_winner_id']) && $gameData['final_winner_id'] == $res)
                {
                    $final['round_'.$gameData['round_number']][$key]['status'] = 'winner';
                }elseif (isset($gameData['final_loser_id']) && $res == $gameData['final_loser_id'])
                {
                    $final['round_'.$gameData['round_number']][$key]['status'] = 'loser';
                }
            }
        }

        // --- Losers ---
        $results_by_name = [];
        $prepare_args = $frameLosers;

        if (!empty($prepare_args))
        {
            $placeholders = implode(',', array_fill(0, count($frameLosers), '%d'));
            $sql = $wpdb->prepare(
                "
            SELECT *
            FROM {$wpdb->postmeta}
            WHERE post_id IN ($placeholders)
            ORDER BY post_id ASC
            ",
                $prepare_args
            );

            $meta_rows = $wpdb->get_results($sql);
            $frames       = [];
            $results      = [];

            foreach ($meta_rows as $row) {
                $post_id = $row->post_id;
                $frames[$post_id][$row->meta_key] = $row->meta_value;
            }

            foreach ($frames as $frame) {
                if (isset($frame['mo_frame_status']) && $frame['mo_frame_status'] == 'end_frame'
                    && isset($frame['result']) && $frame['result'] != 'draw')
                {
                    $game_id     = $frame['game_id'];
                    $winner_id   = $frame['winner_id'];
                    $loser_id    = $frame['loser_id'];
                    $winner_name = $frame['winner_name'];
                    $loser_name  = $frame['loser_name'];

                    if (!isset($results[$game_id][$loser_id])) {
                        $results[$game_id][$loser_id] = [
                            'name' => $loser_name,
                            'winner_id' => $loser_id,
                            'wins' => $results[$game_id][$loser_id]['wins'] ?? 0
                        ];
                    }

                    if (!isset($results[$game_id][$winner_id])) {
                        $results[$game_id][$winner_id] = [
                            'name' => $winner_name,
                            'winner_id' => $winner_id,
                            'wins' => 1
                        ];
                    }
                    else {
                        $results[$game_id][$winner_id]['wins']++;
                    }
                }
            }

            foreach ($results as $game_id => $players) {
                $results_by_name[$game_id] = [];
                foreach ($players as $player_id => $player_data) {
                    $name = $player_data['name'];
                    $results_by_name[$game_id][$name] = $player_data;
                }
            }
        }

        $finalLosers = [];
        foreach ($games_loser as $gameId => $gameData) {
            $keys = array_keys($results_by_name[$gameId] ?? []);
            foreach ($keys as $key)
            {
                $finalLosers['round_'.$gameData['round_number']][$key] =
                    $results_by_name[$gameId][$key] ?? '';

                $res = $results_by_name[$gameId][$key]['winner_id'];

                if(isset($gameData['final_winner_id']) && $gameData['final_winner_id'] == $res)
                {
                    $finalLosers['round_'.$gameData['round_number']][$key]['status'] = 'winner';
                }elseif (isset($gameData['final_loser_id']) && $res == $gameData['final_loser_id'])
                {
                    $finalLosers['round_'.$gameData['round_number']][$key]['status'] = 'loser';
                }
            }
        }

        return [
            'final'        => $final,
            'final_losers' => $finalLosers
        ];
    }

    protected function getDisplayName(array $row): string
    {
        if (!empty($row['team_id']) AND $row['team_id'] != null ) {
            $teamPost = get_post($row['team_id']);
            if ($teamPost) {
                $teamName = get_post_meta($row['team_id'], 'team_name', true);
                if ($teamName) {
                    return esc_html($teamName);
                }
                return esc_html($teamPost->post_title);
            }
        } elseif (!empty($row['player_id'])) {
            $player_id = get_post_meta($row['player_id'],"user_id",true);
            $player = get_userdata($player_id) ;
            if ($player) {
                return esc_html($player->display_name);
            }
        }
        return 'استراحت';
    }

    public function update_match_status_to_start_match($matchId){
        $current = get_post_meta($matchId,"mo_match_status",true) ;
        $updated = update_post_meta($matchId, 'mo_match_status', 'start_match');
        if($updated){
            $this->notice->set_notice('update_done', 'وضعیت مسابقه با موفقیت اپدیت شد', 'success');
            return true;
        }
        if (!$updated AND $current != "start_match") {
            $this->notice->set_notice('update_failed', 'خطا در به‌روزرسانی وضعیت مسابقه.', 'error');
            return false;
        }
    }

    public function handel_create_table_koncout($matchId,$knockout_table_type,$table_type="winner")
    {
        if ($table_type == "winner") {
            $player_count = $this->getRegisteredPlayersCount($matchId);
            $players = $this->orgDisplayPlayer->getRegisteredPlayers($matchId, false, true);
            $round1Teams = $this->inputs['round1_teams'] ?? [];
        }

        if ($table_type == "loser") {
            $player_count = $this->get_loser_players_count($matchId);
            $players = $this->get_loser_players($matchId);
            $round1Teams = $this->inputs['round1_teams'] ?? [];
        }

        if (isset($this->inputs["save_round1"])) {
            if (empty($round1Teams)) {
                $this->notice->set_notice("notsentdata", "اطلاعات بازیکن ها یا تیم ها ارسال نشده است", "error");
            }

            if ($this->validate_round1_teams($this->inputs["round1_teams"], $players)[0]) {
                $saved = $this->saveRound1($matchId, $round1Teams, 1, $knockout_table_type, $table_type);
                if ($saved) {
                    $handler = new NewsHandler();
                    $action = mo_news::ACTIONS['START_TOURNAMENT'];
                    $dataNews = [
                        'match_id' => $matchId
                    ];
                    $handler->handle($action,$dataNews);

                    if ($knockout_table_type === 'doubleElimination' && $table_type === 'winner') {
                        // دوحذفی جدید گراف ثابت خودش را دارد. ساخت بازی‌ها با
                        // مسیر قدیمی قبل از اسکلت، باعث می‌شد بازی مبدأ با مقصد
                        // قاطی شود و استراحت‌ها نیز به‌اشتباه بازی واقعی شوند.
                        if ($this->initializeDoubleEliminationSkeleton($matchId, $round1Teams)) {
                            $definition = $this->getDoubleEliminationDefinition($matchId);
                            if (!empty($definition['games'])) {
                                $this->syncDoubleEliminationGames($matchId, $definition, []);
                            }
                        }
                    } else {
                        $this->completeEliminationTable($matchId, 1, $table_type);
                    }

                    if ($table_type == "winner") {
                        $this->update_match_status_to_create_table($matchId);
                    }
                    if ($table_type == "loser") {
                        $this->update_match_status_to_create_loser_table($matchId);
                        $this->notice->set_notice("acceptsaved", "اطلاعات با موفقیت ذخیره شد", "success");
                    }
                }
            }
        }

        $round1_teams = "";
        if (isset($this->inputs["round1_teams"])) {
            $round1_teams = $this->inputs["round1_teams"];
        }

        $users = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'register_round1_with_excel')
        {
            $c = new org_create_round_1();
            $users = $c->get_excel_data_callback();
        }
        $this->render_view("org_create_round_1", array(
            'users' => $users,
            "match_id" => $matchId,
            "team_count" => $player_count,
            "teams" => $players,
            "round1_teams" => $round1Teams,
            "display_notice" => $this->notice->show_notices_bootrtrap($this->notice),
        ));
    }

    /**
     * ذخیره گراف ثابت دوحذفی و ایجاد ردیف‌های خالی مقصد برای UI.
     * این مسیر فقط برای doubleElimination است و به Knockout/League وارد نمی‌شود.
     */
    private function initializeDoubleEliminationSkeleton(int $matchId, array $round1Teams): bool
    {
        global $wpdb;

        try {
            $definition = (new DoubleEliminationBracket())->buildDefinition($round1Teams);
        } catch (\InvalidArgumentException $exception) {
            $this->notice->set_notice('double_bracket_invalid', $exception->getMessage(), 'error');
            return false;
        }

        update_post_meta(
            $matchId,
            'double_elimination_bracket_definition',
            wp_json_encode($definition, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
        );

        $table = $wpdb->prefix . 'round1_matches';
        foreach ($definition['games'] as $game) {
            if ($game['bracket'] === 'final') {
                continue;
            }

            $round = (int) $game['round'];
            $positionStart = (((int) $game['position']) - 1) * 2 + 1;
            for ($position = $positionStart; $position <= $positionStart + 1; $position++) {
                $exists = $wpdb->get_var($wpdb->prepare(
                    "SELECT id FROM {$table} WHERE match_id = %d AND round_number = %d AND position = %d AND table_type = %s LIMIT 1",
                    $matchId,
                    $round,
                    $position,
                    $game['bracket']
                ));

                if ($exists) {
                    continue;
                }

                $inserted = $this->round1Model->insert([
                    'match_id' => $matchId,
                    'round_number' => $round,
                    'position' => $position,
                    'match_type' => 'doubleElimination',
                    'game_id' => null,
                    'table_type' => $game['bracket'],
                    'player_id' => null,
                ]);

                if (!$inserted) {
                    $this->notice->set_notice(
                        'double_bracket_db_error',
                        "خطا در ایجاد جایگاه {$game['bracket']} راند {$round}.",
                        'error'
                    );
                    return false;
                }
            }
        }

        return true;
    }

    /**
     * ثبت نتیجه و همگام‌سازی بازی‌های آماده‌ی جدول ثابت دوحذفی.
     */
    public function recordDoubleEliminationResult(int $gameId, int $winnerId, int $loserId): bool
    {
        $matchId = (int) get_post_meta($gameId, 'match_id', true);
        $definition = $this->getDoubleEliminationDefinition($matchId);
        if (!$matchId || empty($definition['games'])) {
            return false;
        }

        $gameKey = get_post_meta($gameId, 'double_bracket_game_id', true);
        if (!$gameKey) {
            $gameKey = $this->getDoubleGameKeyFromPost($gameId);
        }
        if (!$gameKey || !isset($definition['games'][$gameKey])) {
            return false;
        }

        $results = get_post_meta($matchId, 'double_elimination_results', true);
        $results = is_array($results) ? $results : [];
        $results = $this->mergeStoredDoubleGameResults($matchId, $definition, $results);
        $results[$gameKey] = [
            'winner' => $winnerId,
            'loser' => $loserId,
        ];
        update_post_meta($matchId, 'double_elimination_results', $results);

        return $this->syncDoubleEliminationGames($matchId, $definition, $results);
    }

    /**
     * نتایجی را که قبلاً روی خود بازی ثبت شده‌اند به متای گراف برمی‌گرداند.
     * این کار جدول‌های ساخته‌شده قبل از فعال شدن گراف جدید را نیز خودکار ترمیم می‌کند.
     *
     * @param array<string, mixed> $definition
     * @param array<string, array<string, int>> $results
     * @return array<string, array<string, int>>
     */
    private function mergeStoredDoubleGameResults(int $matchId, array $definition, array $results): array
    {
        $games = get_posts([
            'post_type' => 'mo_game',
            'post_status' => 'publish',
            'posts_per_page' => -1,
            'fields' => 'ids',
            'meta_query' => [
                ['key' => 'match_id', 'value' => $matchId, 'compare' => '='],
                ['key' => 'final_winner_id', 'compare' => 'EXISTS'],
                ['key' => 'final_loser_id', 'compare' => 'EXISTS'],
            ],
        ]);

        foreach ($games as $gameId) {
            $gameKey = get_post_meta($gameId, 'double_bracket_game_id', true);
            if (!$gameKey) {
                $gameKey = $this->getDoubleGameKeyFromPost((int) $gameId);
            }

            if (!$gameKey || !isset($definition['games'][$gameKey])) {
                continue;
            }

            $winnerId = (int) get_post_meta($gameId, 'final_winner_id', true);
            $loserId = (int) get_post_meta($gameId, 'final_loser_id', true);
            if ($winnerId > 0 && $loserId > 0 && !isset($results[$gameKey])) {
                $results[$gameKey] = [
                    'winner' => $winnerId,
                    'loser' => $loserId,
                ];
            }
        }

        return $results;
    }

    /** @return array<string, mixed> */
    private function getDoubleEliminationDefinition(int $matchId): array
    {
        $encoded = get_post_meta($matchId, 'double_elimination_bracket_definition', true);
        if (!$encoded) {
            return [];
        }

        $definition = is_array($encoded) ? $encoded : json_decode($encoded, true);
        return is_array($definition) ? $definition : [];
    }

    private function getDoubleGameKeyFromPost(int $gameId): ?string
    {
        $tableType = get_post_meta($gameId, 'table_type', true);
        if ($tableType === 'final') {
            return 'final:1:1';
        }

        if (!in_array($tableType, ['winner', 'loser'], true)) {
            return null;
        }

        $round = (int) get_post_meta($gameId, 'round_number', true);
        $position1 = (int) get_post_meta($gameId, 'position_1', true);
        $position2 = (int) get_post_meta($gameId, 'position_2', true);
        $position = min(array_filter([$position1, $position2])) ?: 1;

        return $tableType . ':' . $round . ':' . (int) ceil($position / 2);
    }

    /**
     * مقدارهای resolve‌شده را در round1_matches و پست‌های mo_game منعکس می‌کند.
     * هیچ رکوردی از جدول حذف نمی‌شود و هیچ poolای برای مدل جدید استفاده نمی‌شود.
     */
    private function syncDoubleEliminationGames(int $matchId, array $definition, array $results): bool
    {
        global $wpdb;

        $resolved = (new DoubleEliminationBracket())->resolve($definition['games'], $this->winnerResults($results));
        $table = $wpdb->prefix . 'round1_matches';

        foreach ($definition['games'] as $gameKey => $game) {
            foreach ($game['slots'] as $slotIndex => $source) {
                if (isset($source['player'])) {
                    continue;
                }

                $sourceGame = $source[array_key_first($source)];
                $outcome = array_key_first($source);
                if (
                    !isset($resolved[$sourceGame])
                    || !in_array($resolved[$sourceGame]['status'] ?? 'waiting', ['played', 'bye', 'empty'], true)
                ) {
                    continue;
                }

                $playerId = $resolved[$sourceGame][$outcome];
                if (!$playerId) {
                    continue;
                }

                $position = ((int) $game['position'] - 1) * 2 + $slotIndex + 1;
                $wpdb->update(
                    $table,
                    ['player_id' => (int) $playerId],
                    [
                        'match_id' => $matchId,
                        'round_number' => (int) $game['round'],
                        'position' => $position,
                        'table_type' => $game['bracket'],
                    ],
                    ['%d'],
                    ['%d', '%d', '%d', '%s']
                );
            }

            if (!isset($resolved[$gameKey]) || $resolved[$gameKey]['status'] !== 'ready') {
                continue;
            }

            $position1 = ((int) $game['position'] - 1) * 2 + 1;
            $position2 = $position1 + 1;
            $round = (int) $game['round'];
            $tableType = $game['bracket'];

            $existingGameId = (int) $wpdb->get_var($wpdb->prepare(
                "SELECT p.ID
                 FROM {$wpdb->posts} p
                 JOIN {$wpdb->postmeta} m ON m.post_id = p.ID AND m.meta_key = 'match_id' AND m.meta_value = %d
                 LEFT JOIN {$wpdb->postmeta} k ON k.post_id = p.ID AND k.meta_key = 'double_bracket_game_id'
                 LEFT JOIN {$wpdb->postmeta} r ON r.post_id = p.ID AND r.meta_key = 'round_number'
                 LEFT JOIN {$wpdb->postmeta} t ON t.post_id = p.ID AND t.meta_key = 'table_type'
                 LEFT JOIN {$wpdb->postmeta} p1 ON p1.post_id = p.ID AND p1.meta_key = 'position_1'
                 LEFT JOIN {$wpdb->postmeta} p2 ON p2.post_id = p.ID AND p2.meta_key = 'position_2'
                 WHERE p.post_type = 'mo_game' AND p.post_status = 'publish'
                   AND r.meta_value = %d AND t.meta_value = %s
                   AND (k.meta_value = %s OR (p1.meta_value = %d AND p2.meta_value = %d))
                 ORDER BY p.ID ASC LIMIT 1",
                $matchId, $round, $tableType, $gameKey, $position1, $position2
            ));

            if ($existingGameId > 0) {
                update_post_meta($existingGameId, 'double_bracket_game_id', $gameKey);
                update_post_meta($existingGameId, 'player_1', (int) ($resolved[$gameKey]['slots'][0]['player_id'] ?? 0));
                update_post_meta($existingGameId, 'player_2', (int) ($resolved[$gameKey]['slots'][1]['player_id'] ?? 0));

                // اگر بازی از قبل ساخته شده باشد، لینک آن در round1_matches
                // ممکن است هنوز خالی بماند. بدون این لینک، نتیجه‌ی ثبت‌شده‌ی
                // بازی در جدول داخلی نمایش داده نمی‌شود.
                foreach ([$position1, $position2] as $position) {
                    $wpdb->update(
                        $table,
                        [
                            'game_id'    => $existingGameId,
                            'match_type' => 'doubleElimination',
                        ],
                        [
                            'match_id'     => $matchId,
                            'round_number' => $round,
                            'position'     => $position,
                            'table_type'   => $tableType,
                        ],
                        ['%d', '%s'],
                        ['%d', '%d', '%d', '%s']
                    );
                }
                continue;
            }

            $slots = $resolved[$gameKey]['slots'];
            $player1 = $slots[0]['player_id'];
            $player2 = $slots[1]['player_id'];
            $created = $this->modelGame->createGame(
                $matchId,
                null,
                null,
                $player1,
                $player2,
                $round,
                $position1,
                $position2,
                $this->notice,
                $tableType,
                2
            );

            // createGame برای بعضی محاسبه‌های قدیمیِ راند نهایی مقدار خالی برمی‌گرداند.
            // فینال جدول ثابت باید مستقل از آن محاسبه ساخته شود.
            if (!$created && $tableType === 'final') {
                $created = wp_insert_post([
                    'post_title' => 'فینال مسابقه ' . $matchId,
                    'post_type' => 'mo_game',
                    'post_status' => 'publish',
                    'post_author' => get_current_user_id(),
                ]);

                if (!is_wp_error($created) && $created) {
                    update_post_meta($created, 'match_id', $matchId);
                    update_post_meta($created, 'round_number', max(
                        (int) ($definition['winner_rounds'] ? count($definition['winner_rounds']) : 1),
                        (int) ($definition['loser_rounds'] ? max(array_keys($definition['loser_rounds'])) : 1)
                    ) + 1);
                    update_post_meta($created, 'table_type', 'final');
                    update_post_meta($created, 'player_1', $player1);
                    update_post_meta($created, 'player_2', $player2);
                    update_post_meta($created, 'position_1', 1);
                    update_post_meta($created, 'position_2', 2);
                    update_post_meta($created, 'mo_game_status', 'pending');
                    update_post_meta($created, 'framesPerGame', get_post_meta($matchId, 'framesPerGame', true));
                } else {
                    $created = false;
                }
            }

            if ($created) {
                update_post_meta($created, 'double_bracket_game_id', $gameKey);
                foreach ([$position1, $position2] as $position) {
                    $wpdb->update(
                        $table,
                        ['game_id' => $created],
                        [
                            'match_id' => $matchId,
                            'round_number' => $round,
                            'position' => $position,
                            'table_type' => $tableType,
                        ],
                        ['%d'],
                        ['%d', '%d', '%d', '%s']
                    );
                }
            }
        }

        return true;
    }

    /** @return array<string, int> */
    private function winnerResults(array $results): array
    {
        $winnerResults = [];
        foreach ($results as $gameKey => $result) {
            if (isset($result['winner'])) {
                $winnerResults[$gameKey] = (int) $result['winner'];
            }
        }
        return $winnerResults;
    }

    public function update_match_status_to_create_loser_table($matchId){
        $current = get_post_meta($matchId,"mo_match_status",true) ;
        $updated = update_post_meta($matchId, 'mo_match_status', 'create_loser_table');
        if($updated){
            $this->notice->set_notice('update_done_create_loser_table', 'وضعیت مسابقه به ساخت جدول حذفی بازنده ها تغییر کرد', 'success');
            return true;
        }
        if (!$updated AND $current != "start_match") {
            return false;
        }
    }

    public function update_match_status_to_create_table($matchId){
        $current = get_post_meta($matchId,"mo_match_status",true) ;
        $updated = update_post_meta($matchId, 'mo_match_status', 'table_created');
        if($updated){
            $this->notice->set_notice('update_done_create_table', 'وضعیت مسابقه با موفقیت اپدیت شد', 'success');
            return true;
        }
        if (!$updated AND $current != "start_match") {
            return false;
        }
    }

    public function completeEliminationTable(int $matchId,$round_number,$table_type="winner")
    {
        $maxRound = $this->getMaxRoundNumber($matchId,$table_type);

        if (!$maxRound) {
            $this->notice->set_notice('no_round_data', 'داده‌ای برای مسابقه یافت نشد.', 'error');
            return;
        }

        $roundData = $this->getRoundData($matchId, $round_number,$table_type);

        if (empty($roundData)) {
            $this->notice->set_notice('round data empty', 'round data empty', 'error');
        }
        $nextRoundNumber = $round_number + 1;

        $this->processRoundMatches($matchId, $round_number, $nextRoundNumber, $roundData , $table_type );

        $this->notice->set_notice('elimination_table_completed', 'جدول حذفی با موفقیت تکمیل شد.', 'success');
    }

    protected function getMatchPair(array $roundData, int $index): array
    {
        $pos1 = $roundData[$index]['position'];
        $team1 = $roundData[$index]['team_id'];
        $player1 = $roundData[$index]['player_id'];
        $round_number = $roundData[$index]['round_number'];

        $pos2 = null;
        $team2 = null;
        $player2 = null;

        if (isset($roundData[$index + 1])) {
            $pos2 = $roundData[$index + 1]['position'];
            $team2 = $roundData[$index + 1]['team_id'];
            $player2 = $roundData[$index + 1]['player_id'];
        }

        return [
            'pos1' => $pos1,
            'team1' => $team1,
            'player1' => $player1,
            'round_number' => $round_number,
            'pos2' => $pos2,
            'team2' => $team2,
            'player2' => $player2,
        ];
    }

    protected function isGameAlreadyExists(int $matchId, int $roundNumber, int $pos1, ?int $pos2,$player_1,$table_type="winner"): bool
    {
        $args = [
            'post_type' => 'mo_game',
            'post_status' => ['publish'],
            'meta_query' => [
                ['key' => 'match_id', 'value' => $matchId, 'compare' => '='],
                ['key' => 'round_number', 'value' => $roundNumber, 'compare' => '='],
                ['key' => 'player_1', 'value' => $player_1, 'compare' => '='],
                ['key' => 'table_type', 'value' => $table_type, 'compare' => '='],
            ],
            'posts_per_page' => 1,
        ];

        $posts = get_posts($args);
        return !empty($posts);
    }

    protected function processRoundMatches(int $matchId, int $round_number, int $nextRoundNumber, array $roundData ,$table_type="winner")
    {
        $match_type = $roundData[0]['match_type'] ;
        for ($i = 0; $i < count($roundData); $i += 2) {

            $matchPair = $this->getMatchPair($roundData, $i);

            if ($this->isGameAlreadyExists($matchId, $round_number, $matchPair['pos1'], $matchPair['pos2'],$matchPair["team1"],$table_type)) {
                continue;
            }
            if ($this->isGameAlreadyExists($matchId, $nextRoundNumber, $matchPair['pos1'], $matchPair['pos2'],$matchPair["team1"],$table_type)) {
                continue;
            }

            if($match_type == "teamEvent" || $match_type == "leagueTeam")  $team_or_player = "team" ;
            if($match_type == "Knockout" OR $match_type=="doubleElimination" OR $match_type=="doubleEliminationGroup"
                OR $match_type == "league")   $team_or_player = "player" ;

            if ($matchPair[$team_or_player.'1'] === null && $matchPair[$team_or_player.'2'] === null) {
                continue;
            }

            if ($matchPair[$team_or_player.'1'] === null) {
                $this->handleRestWin($matchId, $nextRoundNumber, $matchPair['team2'], $matchPair['player2'], $round_number, $matchPair['pos1'], $matchPair['pos2'],$table_type);
            } elseif ($matchPair[$team_or_player.'2'] === null) {
                $this->handleRestWin($matchId, $nextRoundNumber, $matchPair['team1'], $matchPair['player1'], $round_number, $matchPair['pos1'], $matchPair['pos2'],$table_type);
            } else {
                $this->handleNormalMatch($matchId, $round_number, $matchPair,$table_type);
            }
        }
    }

    protected function handleNormalMatch(int $matchId, int $round_number, array $matchPair,$table_type)
    {
        $this->modelGame->createGame(
            $matchId,
            $matchPair['team1'],
            $matchPair['team2'],
            $matchPair['player1'],
            $matchPair['player2'],
            $round_number,
            $matchPair['pos1'],
            $matchPair['pos2'],
            $this->notice,
            $table_type,
            2
        );
    }

    protected function handleRestWin(int $matchId, int $nextRoundNumber, ?int $winnerTeamId, ?int $winnerPlayerId, int $round_number,  $pos1,$pos2,$table_type,$single_team=1)
    {
        $position_next_round = (int) ceil(min($pos1, $pos2 ?? $pos1) / 2);

        if ($position_next_round % 2 == 1) {
            $position_next_round2 = $position_next_round + 1;
        } else {
            $position_next_round2 = $position_next_round - 1;
        }

        $this->modelGame->createGame($matchId, $winnerTeamId, null, $winnerPlayerId, null, $nextRoundNumber, $position_next_round, $position_next_round2,$this->notice,$table_type);

        $this->insertNextRoundEntry($matchId, $nextRoundNumber, $winnerTeamId, $winnerPlayerId,$pos1,$pos2,$table_type);
    }

    /**
     * مقداردهی اولیه جدول وضعیت (فقط بار اول اجرا می‌شود)
     */
    public function initMatchState(int $matchId) {
        global $wpdb;
        $table = $wpdb->prefix . 'elimination_bracket_state';

        // اگر از قبل رکوردی دارد، خارج شو
        $exists = $wpdb->get_var($wpdb->prepare("SELECT id FROM $table WHERE match_id = %d LIMIT 1", $matchId));
        if ($exists) return;

        // ثبت راند ۱ براکت برنده به عنوان اولین وضعیت فعال
        $wpdb->insert($table, [
            'match_id' => $matchId,
            'bracket_type' => 'winner',
            'round_number' => 1,
            'status' => 'active',
            'is_compared' => 0
        ]);
        error_log("LOG [initMatchState]: Initialized Winner Round 1 as active for match {$matchId}");
    }

    /**
     * بررسی اینکه آیا تمام بازی‌های یک راند به پایان رسیده‌اند یا نه (بر اساس mo_game_status)
     */
    public function checkRoundGamesEnded(int $matchId, string $bracketType, int $roundNumber): bool {
        global $wpdb;

        // گرفتن تمام بازی‌های این راند و براکت
        $game_ids = $wpdb->get_col($wpdb->prepare("
            SELECT pm1.post_id 
            FROM {$wpdb->postmeta} pm1
            JOIN {$wpdb->postmeta} pm2 ON pm1.post_id = pm2.post_id
            JOIN {$wpdb->postmeta} pm3 ON pm1.post_id = pm3.post_id
            WHERE pm1.meta_key = 'match_id' AND pm1.meta_value = %d
              AND pm2.meta_key = 'table_type' AND pm2.meta_value = %s
              AND pm3.meta_key = 'round_number' AND pm3.meta_value = %d
              AND pm1.post_id IN (SELECT ID FROM {$wpdb->posts} WHERE post_type = 'mo_game' AND post_status = 'publish')
        ", $matchId, $bracketType, $roundNumber));

        if (empty($game_ids)) {
            return false; // اگر هیچ بازی‌ای وجود ندارد، راند تمام نشده
        }

        foreach ($game_ids as $game_id) {
            $p1 = get_post_meta($game_id, 'player_1', true);
            $p2 = get_post_meta($game_id, 'player_2', true);
            $t1 = get_post_meta($game_id, 'team_1', true);
            $t2 = get_post_meta($game_id, 'team_2', true);

            $has_p1 = !empty($p1) || !empty($t1);
            $has_p2 = !empty($p2) || !empty($t2);

            // اگر هیچ‌کدام از طرفین وجود ندارند (بازی خالی)، اصلاً بازی محسوب نمی‌شود
            if (!$has_p1 && !$has_p2) {
                continue;
            }

            // اگر یکی از طرفین خالی است (استراحت)، نیازی به تمام شدن ندارد
            if (!$has_p1 || !$has_p2) {
                continue;
            }

            // این یک بازی واقعی است: باید وضعیت mo_end داشته باشد
            $status = get_post_meta($game_id, 'mo_game_status', true);
            if ($status !== 'mo_end') {
                return false;
            }
        }

        return true;
    }
    /**
     * هسته مرکزی تصمیم‌گیری و به‌روزرسانی وضعیت (State Machine)
     */
    public function processBracketState(int $matchId) {
        global $wpdb;
        $stateTable = $wpdb->prefix . 'elimination_bracket_state';

        // ۱. پیدا کردن راند فعال فعلی
        $activeState = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM $stateTable WHERE match_id = %d AND status = 'active' LIMIT 1",
            $matchId
        ), ARRAY_A);

        if (!$activeState) {
            // اگر راند فعالی نیست، شاید نیاز به ساخت فینال باشد یا مسابقه تمام شده باشد
            $this->checkForFinal($matchId);
            return;
        }

        // ۲. چک کردن اینکه آیا بازی‌های این راند فعال تمام شده‌اند یا نه
        $roundEnded = $this->checkRoundGamesEnded($matchId, $activeState['bracket_type'], $activeState['round_number']);

        if ($roundEnded) {
            error_log("LOG [processBracketState]: Active round ({$activeState['bracket_type']} R{$activeState['round_number']}) has ended. Marking as completed.");

            // راند را تمام شده اعلام کن
            $wpdb->update($stateTable,
                ['status' => 'completed', 'is_compared' => 0],
                ['id' => $activeState['id']]
            );

            // راند بعدی را ایجاد و فعال کن
            $this->activateNextRound($matchId, $activeState);
        } else {
            error_log("LOG [processBracketState]: Active round ({$activeState['bracket_type']} R{$activeState['round_number']}) is still ongoing. Waiting for games to finish.");
        }
    }

    /**
     * مقایسه و فعال‌سازی راند بعدی
     */


    private function activateNextRound(int $matchId, array $completedState)
    {
        global $wpdb;
        $stateTable = $wpdb->prefix . 'elimination_bracket_state';

        // هیچ راند فعال دیگری نماند
        $wpdb->update(
            $stateTable,
            ['status' => 'completed'],
            ['match_id' => $matchId, 'status' => 'active']
        );

        $wbMax = $this->getMaxRoundNumber($matchId, 'winner');
        $lbMax = $this->getMaxRoundNumber($matchId, 'loser');

        $wbCount = ($wbMax > 0) ? $this->getCountInRound($matchId, $wbMax, 'winner') : 0;
        $lbCount = ($lbMax > 0) ? $this->getCountInRound($matchId, $lbMax, 'loser') : 0;
        $poolCount = count($this->getUntransferredPool($matchId));

        $wbRemaining = $this->remainingAfterRound($wbCount);
        $lbRemaining = $this->remainingAfterRound($lbCount);
        $totalLB = $lbRemaining + $poolCount;

        // ---------- فینال ----------
        if ($wbCount === 1 && $lbCount === 1 && $poolCount === 0) {
            if (!$this->hasFinalGame($matchId)) {
                $nextFinalRound = max($wbMax, $lbMax) + 1;
                $wpdb->insert($stateTable, [
                    'match_id'     => $matchId,
                    'bracket_type' => 'final',
                    'round_number' => $nextFinalRound,
                    'status'       => 'active',
                    'is_compared'  => 0,
                ]);
                $this->createFinalGame($matchId);
            }
            return;
        }

        // ---------- هنوز LB ساخته نشده ----------
        if ($lbMax == 0) {
            $initialCount = $this->getCountInRound($matchId, 1, 'winner');
            $bracketSize = $this->next_pow2($initialCount);
            $lbStartSize = ($initialCount - $bracketSize / 2) + ($bracketSize / 4);

            if ($poolCount >= $lbStartSize) {
                $wpdb->insert($stateTable, [
                    'match_id'     => $matchId,
                    'bracket_type' => 'loser',
                    'round_number' => 1,
                    'status'       => 'active',
                    'is_compared'  => 0,
                ]);
                $this->buildLoserBracketFromPool($matchId);
                return;
            }

            $pendingWB = $this->getActiveRound($matchId, 'winner');
            $nextRound = ($pendingWB > 0) ? $pendingWB : ($wbMax + 1);

            $wpdb->insert($stateTable, [
                'match_id'     => $matchId,
                'bracket_type' => 'winner',
                'round_number' => $nextRound,
                'status'       => 'active',
                'is_compared'  => 0,
            ]);
            return;
        }

        // ---------- LB شروع شده ----------
        $pendingWB = $this->getActiveRound($matchId, 'winner');
        if ($pendingWB > 0 && $pendingWB > $lbMax) {
            // دریافت راند واقعی بعدی از جدول state
            $lastStateRound = $wpdb->get_var($wpdb->prepare(
                "SELECT MAX(round_number) FROM $stateTable WHERE match_id = %d AND bracket_type = 'winner'",
                $matchId
            ));
            $nextRound = (int)$lastStateRound + 1;

            $wpdb->insert($stateTable, [
                'match_id'     => $matchId,
                'bracket_type' => 'winner',
                'round_number' => $nextRound,
                'status'       => 'active',
                'is_compared'  => 0,
            ]);
            return;
        }

        // اگر LB باید ادامه پیدا کند
        if ($totalLB >= $wbRemaining) {
            // دریافت راند واقعی بعدی از جدول state
            $lastStateRound = $wpdb->get_var($wpdb->prepare(
                "SELECT MAX(round_number) FROM $stateTable WHERE match_id = %d AND bracket_type = 'loser'",
                $matchId
            ));
            $nextRound = (int)$lastStateRound + 1;

            $winnersCount = $this->remainingAfterRound($lbCount);

            $wpdb->insert($stateTable, [
                'match_id' => $matchId,
                'bracket_type' => 'loser',
                'round_number' => $nextRound,
                'status' => 'active',
                'is_compared' => 0,
            ]);

            if ($winnersCount + $poolCount > 0 && $this->next_pow2($winnersCount + $poolCount) == ($winnersCount + $poolCount)) {
                $this->extendLastLoserRound($matchId, $nextRound);
            }
            return;
        }

        // در غیر این صورت راند بعدی WB
        $lastStateRound = $wpdb->get_var($wpdb->prepare(
            "SELECT MAX(round_number) FROM $stateTable WHERE match_id = %d AND bracket_type = 'winner'",
            $matchId
        ));
        $nextRound = (int)$lastStateRound + 1;

        $wpdb->insert($stateTable, [
            'match_id'     => $matchId,
            'bracket_type' => 'winner',
            'round_number' => $nextRound,
            'status'       => 'active',
            'is_compared'  => 0,
        ]);
    }

    /**
     * پیدا کردن اولین راندی که در آن بازی‌ها تمام نشده‌اند (راند فعال)
     *
     * @param int $matchId شناسه مسابقه
     * @param string $tableType نوع براکت ('winner' یا 'loser')
     * @return int شماره راند فعال، یا 0 اگر تمام راندها تمام شده باشند
     */
    public function getActiveRound(int $matchId, string $tableType): int {
        // گرفتن آخرین راند ساخته شده برای این براکت
        $maxRound = $this->getMaxRoundNumber($matchId, $tableType);

        // اگر هیچ راندی ساخته نشده باشد
        if ($maxRound == 0) {
            return 0;
        }

        // حلقه زدن روی تمام راندها از ۱ تا آخرین راند
        for ($i = 1; $i <= $maxRound; $i++) {
            // اگر بازی‌های این راند به پایان نرسیده باشند، این راند فعال است
            if (!$this->checkRoundGamesEnded($matchId, $tableType, $i)) {
                return $i;
            }
        }

        // اگر تمام راندها تمام شده باشند، 0 برمی‌گرداند
        return 0;
    }

    /**
     * چک کردن فینال وقتی راند فعالی وجود ندارد
     */

    private function checkForFinal(int $matchId)
    {
        if ($this->hasFinalGame($matchId)) {
            return;
        }

        $wbMax = $this->getMaxRoundNumber($matchId, 'winner');
        $lbMax = $this->getMaxRoundNumber($matchId, 'loser');

        if (!$wbMax || !$lbMax) {
            return;
        }

        $wbCount = $this->getCountInRound($matchId, $wbMax, 'winner');
        $lbCount = $this->getCountInRound($matchId, $lbMax, 'loser');
        $poolCount = count($this->getUntransferredPool($matchId));

        $wbRemaining = $this->remainingAfterRound($wbCount);
        $lbRemaining = $this->remainingAfterRound($lbCount);

        if ($wbCount === 1 && $lbCount === 1 && $poolCount === 0) {
            $this->createFinalGame($matchId);
        }
    }

    // این متدها را به انتهای کلاس OrgEliminationTableHelper اضافه کنید

    /**
     * تشخیص اینکه در حال حاضر کدام براکت باید بازی شود (Winner یا Loser)
     *
     * */

    public function getActiveState(int $matchId): array {
        global $wpdb;
        $stateTable = $wpdb->prefix . 'elimination_bracket_state';

        // ۱. جستجوی رکورد فعال
        $activeState = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM $stateTable WHERE match_id = %d AND status = 'active' ORDER BY id DESC LIMIT 1",
            $matchId
        ), ARRAY_A);

        if ($activeState) {
            return [
                'type' => $activeState['bracket_type'],
                'round' => (int)$activeState['round_number']
            ];
        }

        // ۲. سیستم خودترمیم (Self-Healing)
        // اگر هیچ رکوردی برای این مسابقه در جدول وضعیت وجود ندارد
        $anyRecord = $wpdb->get_var($wpdb->prepare("SELECT id FROM $stateTable WHERE match_id = %d LIMIT 1", $matchId));

        if (!$anyRecord) {
            // بررسی می‌کنیم که آیا اصلاً جدول راند ۱ برنده‌ها برای این مسابقه ساخته شده است یا خیر
            $wbMax = $this->getMaxRoundNumber($matchId, 'winner');

            if ($wbMax >= 1) {
                // به صورت خودکار راند ۱ برنده‌ها را به عنوان راند فعال ثبت می‌کنیم
                $wpdb->insert($stateTable, [
                    'match_id' => $matchId,
                    'bracket_type' => 'winner',
                    'round_number' => 1,
                    'status' => 'active',
                    'is_compared' => 0
                ]);
                error_log("LOG [getActiveState]: Auto-initialized Winner Round 1 for match {$matchId}. DB Error: " . $wpdb->last_error);

                return ['type' => 'winner', 'round' => 1];
            }
        }

        // اگر هیچ رکوردی نبود و جدول راند ۱ هم ساخته نشده بود (یا مسابقه تمام شده بود)
        return ['type' => 'final', 'round' => 999];
    }

    private function remainingAfterRound(int $count): int
    {
        if ($count <= 1) {
            return $count;
        }

        return (int) ($this->next_pow2($count) / 2);
    }


    private function getRestPlayersInRound($matchId, $round, $type = 'loser')
    {
        global $wpdb;
        $table = $wpdb->prefix . 'round1_matches';

        $rows = $wpdb->get_results($wpdb->prepare(
            "SELECT position, player_id, team_id
         FROM $table
         WHERE match_id = %d
           AND round_number = %d
           AND table_type = %s
         ORDER BY position ASC",
            $matchId,
            $round,
            $type
        ));

        $map = [];
        foreach ($rows as $r) {
            $id = $r->player_id ?: $r->team_id;
            $map[(int) $r->position] = $id ? (int) $id : null;
        }

        if (empty($map)) {
            return [];
        }

        $rest = [];
        $maxPos = max(array_keys($map));

        for ($p = 1; $p <= $maxPos; $p += 2) {
            $a = $map[$p] ?? null;
            $b = $map[$p + 1] ?? null;

            if ($a && !$b) {
                $rest[] = $a;
            }
            if ($b && !$a) {
                $rest[] = $b;
            }
        }

        return $rest;
    }
    public function getFinishedGamesCount(int $matchId, int $roundNumber, string $tableType): int {
        global $wpdb;
        return (int) $wpdb->get_var($wpdb->prepare("
        SELECT COUNT(*)
        FROM {$wpdb->postmeta} pm1
        JOIN {$wpdb->postmeta} pm2 ON pm1.post_id = pm2.post_id
        JOIN {$wpdb->postmeta} pm3 ON pm1.post_id = pm3.post_id
        JOIN {$wpdb->postmeta} pm4 ON pm1.post_id = pm4.post_id AND pm4.meta_key = 'final_winner_id'
        WHERE pm1.meta_key = 'match_id' AND pm1.meta_value = %d
        AND pm2.meta_key = 'round_number' AND pm2.meta_value = %d
        AND pm3.meta_key = 'table_type' AND pm3.meta_value = %s
        AND pm4.meta_value IS NOT NULL AND pm4.meta_value != ''
        AND pm1.post_id IN (SELECT ID FROM {$wpdb->posts} WHERE post_type = 'mo_game' AND post_status = 'publish')
    ", $matchId, $roundNumber, $tableType));
    }

    public function isRoundFullyCompleted(int $matchId, int $roundNumber, string $tableType): bool {
        $count = $this->getCountInRound($matchId, $roundNumber, $tableType);

        // اگر راند خالی بود یا فقط ۱ نفر داشت، یعنی بازی دیگری در این راند قابل انجام نیست
        if ($count <= 1) {
            return true;
        }

        // تعداد بازیکنانی که باید به راند بعد بروند (نصف تعداد فعلی، با گرد کردن به بالا)
        $expectedNextCount = (int) ceil($count / 2);

        // تعداد بازیکنانی که الان در راند بعدی ثبت شده‌اند
        $nextRoundCount = $this->getCountInRound($matchId, $roundNumber + 1, $tableType);

        // اگر تعداد نفرات راند بعدی به حد نصاب رسیده باشد، یعنی راند فعلی تمام شده است
        return $nextRoundCount >= $expectedNextCount;
    }

    public function getActiveBracket(int $matchId): string
    {
        $wbMax = $this->getMaxRoundNumber($matchId, 'winner');
        $lbMax = $this->getMaxRoundNumber($matchId, 'loser');

        $unfinishedWB = ($wbMax > 0)
            ? $this->getUnfinishedGamesCount($matchId, $wbMax, 'winner')
            : 0;

        $unfinishedLB = ($lbMax > 0)
            ? $this->getUnfinishedGamesCount($matchId, $lbMax, 'loser')
            : 0;

        $wbCount = $wbMax ? $this->getCountInRound($matchId, $wbMax, 'winner') : 0;
        $lbCount = $lbMax ? $this->getCountInRound($matchId, $lbMax, 'loser') : 0;
        $poolCount = count($this->getUntransferredPool($matchId));

        $wbRemaining = $this->remainingAfterRound($wbCount);
        $lbRemaining = $this->remainingAfterRound($lbCount);
        $totalLB = $lbRemaining + $poolCount;

        // بازی تمام‌نشده در WB
        if ($unfinishedWB > 0) {
            return 'winner';
        }

        // بازی تمام‌نشده در LB
        if ($unfinishedLB > 0) {
            return 'loser';
        }

        // فینال
        if ($wbCount === 1 && $lbCount === 1 && $poolCount === 0) {
            return 'final';
        }

        // هنوز LB ساخته نشده
        if ($lbMax == 0) {
            $initialCount = $this->getCountInRound($matchId, 1, 'winner');
            $bracketSize = $this->next_pow2($initialCount);
            $lbStartSize = max(2, (int) ($bracketSize / 2));

            if ($poolCount >= $lbStartSize) {
                return 'loser';
            }

            return 'winner';
        }

        // اگر راندی از WB هنوز بازی نشده، اول WB
        $pendingWB = $this->getActiveRound($matchId, 'winner');
        if ($pendingWB > 0 && $pendingWB > $lbMax) {
            return 'winner';
        }

        if ($totalLB >= $wbRemaining) {
            return 'loser';
        }

        return 'winner';
    }

    /**
     * تعداد بازی‌های تمام‌نشده در یک راند خاص
     */

    public function getUnfinishedGamesCount(int $matchId, int $roundNumber, string $tableType): int {
        global $wpdb;
        return (int) $wpdb->get_var($wpdb->prepare("
            SELECT COUNT(*)
            FROM {$wpdb->postmeta} pm1
            JOIN {$wpdb->postmeta} pm2 ON pm1.post_id = pm2.post_id
            JOIN {$wpdb->postmeta} pm3 ON pm1.post_id = pm3.post_id
            JOIN {$wpdb->postmeta} pm4 ON pm1.post_id = pm4.post_id AND pm4.meta_key = 'player_1'
            JOIN {$wpdb->postmeta} pm5 ON pm1.post_id = pm5.post_id AND pm5.meta_key = 'player_2'
            LEFT JOIN {$wpdb->postmeta} pm6 ON pm1.post_id = pm6.post_id AND pm6.meta_key = 'final_winner_id'
            WHERE pm1.meta_key = 'match_id' AND pm1.meta_value = %d
            AND pm2.meta_key = 'round_number' AND pm2.meta_value = %d
            AND pm3.meta_key = 'table_type' AND pm3.meta_value = %s
            AND pm4.meta_value IS NOT NULL AND pm4.meta_value != '' 
            AND pm5.meta_value IS NOT NULL AND pm5.meta_value != ''
            AND (pm6.meta_value IS NULL OR pm6.meta_value = '')
            AND pm1.post_id IN (SELECT ID FROM {$wpdb->posts} WHERE post_type = 'mo_game' AND post_status = 'publish')
        ", $matchId, $roundNumber, $tableType));
    }

    protected function insertNextRoundEntry(int $matchId, int $roundNumber, ?int $teamId, ?int $playerId, $pos1, $pos2,$table_type)
    {
        global $wpdb;
        $table = $wpdb->prefix . 'round1_matches';

        $position_next_round = (int) ceil(min($pos1, $pos2 ?? $pos1) / 2);

        // بررسی وجود رکورد قبلی
        $existing = $wpdb->get_var($wpdb->prepare(
            "SELECT id FROM $table WHERE match_id = %d AND round_number = %d AND position = %d AND table_type = %s",
            $matchId,
            $roundNumber,
            $position_next_round,
            $table_type
        ));

        // اگر رکورد وجود داشت، آن را آپدیت کن (نه اینکه نادیده بگیری)
        if ($existing) {
            $wpdb->update(
                $table,
                [
                    'team_id' => $teamId,
                    'player_id' => $playerId,
                    'match_type' => null,
                ],
                ['id' => $existing],
                ['%d', '%d', '%s'],
                ['%d']
            );
            return $existing;
        }

        // اگر وجود نداشت، درج کن
        $data = [
            'match_id' => $matchId,
            'round_number' => $roundNumber,
            'position' => $position_next_round,
            'team_id' => $teamId,
            'player_id' => $playerId,
            'match_type' => null,
            'game_id' => null,
            'table_type' => $table_type,
        ];

        $insertedId = $this->round1Model->insert($data);

        if (!$insertedId) {
            $this->notice->set_notice('next_round_insert_error', "خطا در درج تیم برنده در راند {$roundNumber}، جایگاه {$position_next_round}.", 'error');
            return false;
        }

        return $insertedId;
    }
    protected function getRoundData(int $matchId, int $roundNumber,$table_type="winner"): array
    {
        global $wpdb;
        $table = $wpdb->prefix . 'round1_matches';

        return $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM $table WHERE match_id = %d AND round_number = %d AND table_type = %s ORDER BY position ASC",
            $matchId,
            $roundNumber,
            $table_type
        ), ARRAY_A);
    }

    public function getMaxRoundNumber(int $matchId, string $table_type = 'winner'): int
    {
        $valid_types = ['winner', 'loser', 'final'];
        $table_type = strtolower(trim($table_type));
        if (!in_array($table_type, $valid_types)) {
            $table_type = 'winner';
            $this->notice->set_notice('invalid_table_type_maxround', "نوع جدول نامعتبر. از 'winner' استفاده شد.", 'warning');
        }
        global $wpdb;
        $table = $wpdb->prefix . 'round1_matches';
        return (int) $wpdb->get_var($wpdb->prepare(
            "SELECT MAX(round_number) FROM $table WHERE match_id = %d AND table_type = %s",
            $matchId,
            $table_type
        )) ?: 0;
    }

    // ============================================================
    // DOUBLE-ELIMINATION — متدهای جدید (اضافه‌شده)
    // ============================================================

    /** کوچک‌ترین توان ۲ ≥ n */
    public function next_pow2(int $n): int {
        if ($n < 1) return 2;
        $p = 1;
        while ($p < $n) $p *= 2;
        return $p;
    }

    /** تعداد بازیکنان غیر-استراحت در یک راند مشخص */
    public function getCountInRound(int $matchId, int $round, string $tableType): int {
        global $wpdb;
        return (int) $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM {$this->table}
             WHERE match_id=%d AND round_number=%d AND table_type=%s
               AND (player_id IS NOT NULL OR team_id IS NOT NULL)",
            $matchId, $round, $tableType
        ));
    }

    /**
     * لیست بازیکنان pool که هنوز به LB منتقل نشده‌اند.
     * مرتب: round_from (راند باخت) صعودی، سپس برچسب نزولی (L5 قبل از L4 …).
     */
    public function getUntransferredPool(int $matchId): array {
        global $wpdb;
        $rows = $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}losers_pool
             WHERE match_id=%d AND transferred=0",
            $matchId
        ), ARRAY_A);

        usort($rows, function ($a, $b) {
            $la = (int) preg_replace('/\D/', '', (string)$a['label']);
            $lb = (int) preg_replace('/\D/', '', (string)$b['label']);
            return $la - $lb;
        });
        return $rows;
    }

    /**
     * ذخیره‌ی برچسب L و راند/پوزیشن روی آخرین رکورد بازیکن در pool.
     * NOTE: در migration، راندِ باخت در ستون `round_from` نگه داشته می‌شود.
     */
    public function setLoserPoolLabel(int $matchId, int $loserId, int $round, int $position, ?int $labelNum): void {
        global $wpdb;
        $matchType = get_post_meta($matchId, 'knockout_table_type', true);
        $col = in_array($matchType, ['teamEvent','leagueTeam'], true) ? 'loser_team_id' : 'loser_player_id';
        $wpdb->update(
            $wpdb->prefix . 'losers_pool',
            [
                'label'         => $labelNum ? 'L'.$labelNum : null,
                'round_from'    => $round,
                'loss_position' => $position,
                'transferred'   => 0,
            ],
            ['match_id' => $matchId, $col => $loserId, 'transferred' => 0],
            ['%s','%d','%d','%d'],
            ['%d','%d','%d']
        );
    }

    /**
     * محاسبه‌ی عدد برچسب برای یک بازی WB.
     * فرمول: cumulative_real_games(R1..R_{k-1}) + real_games(R_k) - game_index
     * game_index = floor((min(pos1,pos2)-1)/2)
     */

    public function computeWBLabel(int $matchId, int $round, int $pos1, int $pos2): int {
        $cumulative = 0;
        for ($r = 1; $r < $round; $r++) {
            $cnt = $this->getCountInRound($matchId, $r, 'winner');
            if ($cnt < 1) continue;
            $real = ($r === 1) ? $cnt - $this->next_pow2($cnt) / 2 : (int) floor($cnt / 2);
            $cumulative += $real;
        }

        $cnt = $this->getCountInRound($matchId, $round, 'winner');
        $B = $this->next_pow2($cnt);

        global $wpdb;
        $table = $wpdb->prefix . 'round1_matches';

        $rows = $wpdb->get_results($wpdb->prepare("
            SELECT position, player_id, team_id 
            FROM $table 
            WHERE match_id = %d AND round_number = %d AND table_type = 'winner'
            ORDER BY position DESC
        ", $matchId, $round), ARRAY_A);

        $matches = [];
        foreach ($rows as $row) {
            $matchPos = floor(($row['position'] - 1) / 2) * 2 + 1;
            if (!isset($matches[$matchPos])) {
                $matches[$matchPos] = ['p1' => null, 'p2' => null];
            }
            $playerId = $row['player_id'] ?: $row['team_id'];
            if ($row['position'] == $matchPos) $matches[$matchPos]['p1'] = $playerId;
            else $matches[$matchPos]['p2'] = $playerId;
        }

        $realMatchIndex = 0;
        $currentMatchIndex = 0;
        $minPos = min($pos1, $pos2 ?? $pos1);
        $matchPos = floor(($minPos - 1) / 2) * 2 + 1;

        foreach ($matches as $mPos => $mData) {
            if ($mData['p1'] && $mData['p2']) {
                $realMatchIndex++;
                if ($mPos == $matchPos) {
                    $currentMatchIndex = $realMatchIndex;
                }
            }
        }

        if ($currentMatchIndex > 0) {
            return (int) ($cumulative + $currentMatchIndex);
        }

        // Fallback
        $real = ($round === 1) ? $cnt - $this->next_pow2($cnt) / 2 : (int) floor($cnt / 2);
        $gameIndexFromTop = (int) ceil($minPos / 2);
        return (int) ($cumulative + $real - $gameIndexFromTop + 1);
    }
    /**
     * تخصیص پوزیشن‌ها برای یک براکت LB.
     * @param int   $B       اندازه‌ی پد‌شده (next_pow2)
     * @param array $players آرایه‌ی مرتب‌شده‌ی بازیکنان (از pool)
     * @return array position => player_id | null(rest)
     */

    public function assignLoserPositions(
        int $B,
        array $players,
        array $newIds = [],
        array $previousRestIds = []
    ): array {
        $M = count($players);
        if ($M <= 0) {
            return [];
        }

        $players = array_values($players);
        $byes = max(0, $B - $M);

        // حالت‌های خاص اولیه، فقط وقتی new/previous وجود ندارد
        if (empty($newIds) && empty($previousRestIds)) {

            // حالت ۵ نفره (LB R1): L1 و L2 بازی می‌کنند، L3 استراحت می‌کند
            if ($B == 4 && $M == 3) {
                return [
                    1 => $players[2] ?? null, // L3 (استراحت)
                    2 => null,
                    3 => $players[0] ?? null, // L1
                    4 => $players[1] ?? null, // L2
                ];
            }

            if ($B == 4 && $M == 4) {
                return [
                    1 => $players[1] ?? null,
                    2 => $players[2] ?? null,
                    3 => $players[0] ?? null,
                    4 => $players[3] ?? null,
                ];
            }

            if ($B == 8 && $M == 5 && $byes == 3) {
                return [
                    1 => null,
                    2 => $players[0] ?? null,
                    3 => null,
                    4 => $players[4] ?? null,
                    5 => null,
                    6 => $players[3] ?? null,
                    7 => $players[2] ?? null,
                    8 => $players[1] ?? null,
                ];
            }
        }

        // بدون استراحت
        if ($byes <= 0) {
            $map = [];
            for ($i = 0; $i < $M; $i++) {
                $map[$i + 1] = $players[$i];
            }
            ksort($map);
            return $map;
        }

        $newIds = array_map('intval', $newIds);
        $previousRestIds = array_map('intval', $previousRestIds);

        $restCandidates = [];
        $used = [];

        // اولویت ۱: نه تازه‌افتاده باشد، نه راند قبل استراحت کرده باشد
        foreach ($players as $id) {
            $idInt = (int) $id;
            if (
                !in_array($idInt, $newIds, true)
                && !in_array($idInt, $previousRestIds, true)
            ) {
                $restCandidates[] = $id;
                $used[$idInt] = true;
            }
        }

        // اولویت ۲: حداقل تازه‌افتاده نباشد
        foreach ($players as $id) {
            $idInt = (int) $id;
            if (isset($used[$idInt])) {
                continue;
            }

            if (!in_array($idInt, $newIds, true)) {
                $restCandidates[] = $id;
                $used[$idInt] = true;
            }
        }

        // اولویت ۳: هر بازیکن دیگری
        foreach ($players as $id) {
            $idInt = (int) $id;
            if (isset($used[$idInt])) {
                continue;
            }

            $restCandidates[] = $id;
            $used[$idInt] = true;
        }

        $restPlayers = array_slice($restCandidates, 0, $byes);
        $restIds = array_map('intval', $restPlayers);

        $map = [];
        $usedPositions = [];

        // استراحت‌ها در جایگاه‌های فرد: 1، 3، 5، ...
        for ($i = 0; $i < $byes; $i++) {
            $pos = 2 * $i + 1;
            if (!isset($restPlayers[$i])) {
                break;
            }

            $map[$pos] = $restPlayers[$i];
            $usedPositions[$pos] = true;

            $partner = $pos + 1;
            if ($partner <= $B) {
                $usedPositions[$partner] = true;
            }
        }

        // بقیه بازیکنان
        $remainingPlayers = [];
        foreach ($players as $id) {
            if (in_array((int) $id, $restIds, true)) {
                continue;
            }
            $remainingPlayers[] = $id;
        }

        $remainingPositions = [];
        for ($pos = 1; $pos <= $B; $pos++) {
            if (!isset($usedPositions[$pos])) {
                $remainingPositions[] = $pos;
            }
        }

        foreach ($remainingPositions as $i => $pos) {
            if (isset($remainingPlayers[$i])) {
                $map[$pos] = $remainingPlayers[$i];
            }
        }

        ksort($map);
        return $map;
    }
    /**
     * ساخت راند اول LB از pool.
     */
    public function buildLoserBracketFromPool(int $matchId): bool {
        $pool = $this->getUntransferredPool($matchId);
        if (empty($pool)) return false;

        $M = count($pool);
        $B = $this->next_pow2($M);

        $matchType = get_post_meta($matchId, 'knockout_table_type', true);
        $isTeam = in_array($matchType, ['teamEvent','leagueTeam'], true);
        $playerIds = [];
        foreach ($pool as $row) {
            $playerIds[] = $isTeam ? (int)$row['loser_team_id'] : (int)$row['loser_player_id'];
        }

        $positionMap = $this->assignLoserPositions($B, $playerIds);

        global $wpdb;
        $wpdb->delete($this->table, ['match_id' => $matchId, 'round_number' => 1, 'table_type' => 'loser'], ['%d','%d','%s']);

        foreach ($positionMap as $pos => $pid) {
            $data = [
                'match_id'     => $matchId,
                'round_number' => 1,
                'position'     => $pos,
                'match_type'   => $matchType,
                'game_id'      => null,
                'table_type'   => 'loser',
                'player_id'    => $isTeam ? null : $pid,
                'team_id'      => $isTeam ? $pid : null,
            ];
            $this->round1Model->insert($data);
        }

        $this->completeEliminationTable($matchId, 1, 'loser');

        $wpdb->query($wpdb->prepare(
            "UPDATE {$wpdb->prefix}losers_pool SET transferred=1, transferred_at=NOW() WHERE match_id=%d AND transferred=0",
            $matchId
        ));

        $this->notice->set_notice('lb_built', 'جدول بازنده‌ها ساخته شد.', 'success');
        return true;
    }

    /**
     * افزودن بازیکنان جدید pool به آخرین راند LB.
     */



    public function extendLastLoserRound(int $matchId, ?int $targetRound = null): bool
    {
        $lastRound = $targetRound ?? $this->getMaxRoundNumber($matchId, 'loser');

        if (!$lastRound) {
            return $this->buildLoserBracketFromPool($matchId);
        }

        $pool = $this->getUntransferredPool($matchId);
        if (empty($pool)) {
            return false;
        }

        $matchType = get_post_meta($matchId, 'knockout_table_type', true);
        $isTeam = in_array($matchType, ['teamEvent', 'leagueTeam'], true);

        $existingRows = $this->getRoundData($matchId, $lastRound, 'loser');

        // اگر راند جدید خالی است، برنده راند قبل را پیدا کن و اضافه کن
        if (empty($existingRows) && $lastRound > 1) {
            $prevRoundRows = $this->getRoundData($matchId, $lastRound - 1, 'loser');
            if (!empty($prevRoundRows)) {
                $winnerId = null;
                foreach ($prevRoundRows as $r) {
                    $id = $isTeam ? (int) $r['team_id'] : (int) $r['player_id'];
                    if ($id) {
                        $winnerId = $id;
                        break;
                    }
                }
                if ($winnerId) {
                    $this->insertNextRoundEntry($matchId, $lastRound, $isTeam ? $winnerId : null, $isTeam ? null : $winnerId, 1, 2, 'loser');
                    $existingRows = $this->getRoundData($matchId, $lastRound, 'loser');
                }
            }
        }

        $existingIds = [];
        foreach ($existingRows as $r) {
            $id = $isTeam ? (int) $r['team_id'] : (int) $r['player_id'];
            if ($id) {
                $existingIds[] = $id;
            }
        }

        $newIds = [];
        foreach ($pool as $row) {
            $newIds[] = $isTeam ? (int) $row['loser_team_id'] : (int) $row['loser_player_id'];
        }

        $all = array_merge($existingIds, $newIds);
        if (empty($all)) {
            return false;
        }

        $B = $this->next_pow2(count($all));
        $previousRestIds = ($lastRound > 1) ? $this->getRestPlayersInRound($matchId, $lastRound - 1, 'loser') : [];

        $positionMap = $this->assignLoserPositions($B, $all, $newIds, $previousRestIds);

        global $wpdb;
        $wpdb->delete($this->table, ['match_id' => $matchId, 'round_number' => $lastRound, 'table_type' => 'loser'], ['%d', '%d', '%s']);

        foreach ($positionMap as $pos => $pid) {
            $this->round1Model->insert([
                'match_id'     => $matchId,
                'round_number' => $lastRound,
                'position'     => $pos,
                'match_type'   => $matchType,
                'game_id'      => null,
                'table_type'   => 'loser',
                'player_id'    => $isTeam ? null : $pid,
                'team_id'      => $isTeam ? $pid : null,
            ]);
        }

        $this->completeEliminationTable($matchId, $lastRound, 'loser');

        $wpdb->query($wpdb->prepare(
            "UPDATE {$wpdb->prefix}losers_pool SET transferred = 1, transferred_at = NOW() WHERE match_id = %d AND transferred = 0",
            $matchId
        ));

        $this->notice->set_notice('lb_extended', 'بازیکنان جدید به جدول بازنده‌ها اضافه شدند.', 'success');
        return true;
    }


    /** آیا بازی فینال برای این مسابقه ساخته شده؟ */
    public function hasFinalGame(int $matchId): bool {
        $posts = get_posts([
            'post_type'   => 'mo_game',
            'post_status' => 'publish',
            'posts_per_page' => 1,
            'fields'      => 'ids',
            'meta_query'  => [
                ['key' => 'match_id',   'value' => $matchId, 'compare' => '='],
                ['key' => 'table_type', 'value' => 'final',  'compare' => '='],
            ],
        ]);
        return !empty($posts);
    }

    /** ساخت بازی فینال بین قهرمان WB و قهرمان LB */
    public function createFinalGame(int $matchId): bool {
        if ($this->hasFinalGame($matchId)) return false;

        $wbMax = $this->getMaxRoundNumber($matchId, 'winner');
        $lbMax = $this->getMaxRoundNumber($matchId, 'loser');
        if (!$wbMax || !$lbMax) return false;

        $wbRows = $this->getRoundData($matchId, $wbMax, 'winner');
        $lbRows = $this->getRoundData($matchId, $lbMax, 'loser');

        $matchType = get_post_meta($matchId, 'knockout_table_type', true);
        $isTeam = in_array($matchType, ['teamEvent','leagueTeam'], true);

        $findOne = function ($rows) use ($isTeam) {
            foreach ($rows as $r) {
                $id = $isTeam ? $r['team_id'] : $r['player_id'];
                if ($id) return (int)$id;
            }
            return 0;
        };
        $wbChamp = $findOne($wbRows);
        $lbChamp = $findOne($lbRows);
        if (!$wbChamp || !$lbChamp) return false;

        $finalRound = max($wbMax, $lbMax) + 1;
        $this->modelGame->createGame(
            $matchId,
            $isTeam ? $wbChamp : null,
            $isTeam ? $lbChamp : null,
            $isTeam ? null : $wbChamp,
            $isTeam ? null : $lbChamp,
            $finalRound,
            1, 2,
            $this->notice,
            'final',
            2
        );

        $this->notice->set_notice('final_created', 'بازی فینال ساخته شد.', 'success');
        return true;
    }
}
