<?php
namespace App\controller;

use App\model\round1MatchesModel;
use App\model\user;
use AsInc\form_validate;
use AsInc\Helper;

class rfe_display_frames extends dashboard
{

    protected $game_id;
    protected $match_id;
    protected $frames_count;
    protected $frames = [];
    protected $model_round ;
    protected $controller_elimination_table ;

    public function __construct()
    {


        parent::__construct();
        $this->user = user::get_instance();
        $this->model_round = new round1MatchesModel() ;
        $this->controller_elimination_table = new org_elimination_table() ;

    }

    /**
     * چک کردن اینکه همه فریم‌ها end_frame هستن یا نه
     * @return bool
     */
    protected function checkAllFramesEnded(): bool
    {
        if (empty($this->frames)) {
            return false;
        }

        foreach ($this->frames as $frame) {
            $status = get_post_meta($frame['ID'], 'mo_frame_status', true);
            if ($status !== 'end_frame') {
                return false;
            }
        }

        return true;
    }

    /**
     * آماده‌سازی summary بازی (جزئیات هر فریم و شمارش برنده‌ها)
     * @return array
     */
    protected function prepareGameSummary(): array
    {
        global $wpdb;

        $summary = [
            'frames' => [],
            'player1_wins_count' => 0,
            'player2_wins_count' => 0,
            'player1_id' => get_post_meta($this->game_id, 'player_1', true),
            'player2_id' => get_post_meta($this->game_id, 'player_2', true),
        ];

        $table_name = $wpdb->prefix . 'scores';

        foreach ($this->frames as $frame) {
            $frame_id = $frame['ID'];
            $frame_number = $frame['frame_number'];

            // امتیازات از متا
            $player1_score = (int) get_post_meta($frame_id, 'player1_score', true);
            $player2_score = (int) get_post_meta($frame_id, 'player2_score', true);
            $result = get_post_meta($frame_id, 'result', true);

            // برنده فریم
            $winner_id = get_post_meta($frame_id, 'winner_id', true);
            $frame_winner = null;
            if ($winner_id) {
                if ($winner_id == $summary['player1_id']) {
                    $summary['player1_wins_count']++;
                    $frame_winner = 'player1';
                } elseif ($winner_id == $summary['player2_id']) {
                    $summary['player2_wins_count']++;
                    $frame_winner = 'player2';
                }
            }

            // محاسبه break و highBreak برای هر بازیکن (مشابه prepareGameData)
            $players = [
                $summary['player1_id'] => ['break' => 0, 'highBreak' => 0],
                $summary['player2_id'] => ['break' => 0, 'highBreak' => 0],
            ];

            $scores = $wpdb->get_results(
                $wpdb->prepare("SELECT * FROM $table_name WHERE frame_id = %d ORDER BY id ASC", $frame_id),
                ARRAY_A
            );

            $lastActivePlayerId = null;
            foreach ($scores as $score) {
                $activeId = intval($score['active_player_id']);
                $point = intval($score['point']);
                $status = $score['status'];

                if ($lastActivePlayerId !== null && $activeId !== $lastActivePlayerId) {
                    if ($players[$lastActivePlayerId]['break'] > $players[$lastActivePlayerId]['highBreak']) {
                        $players[$lastActivePlayerId]['highBreak'] = $players[$lastActivePlayerId]['break'];
                    }
                    $players[$lastActivePlayerId]['break'] = 0;
                }

                if ($status === 'ok') {
                    $players[$activeId]['break'] += $point;
                }

                $lastActivePlayerId = $activeId;
            }

            if ($lastActivePlayerId !== null) {
                if ($players[$lastActivePlayerId]['break'] > $players[$lastActivePlayerId]['highBreak']) {
                    $players[$lastActivePlayerId]['highBreak'] = $players[$lastActivePlayerId]['break'];
                }
            }

            // آخرین break و highBreak رو برای هر بازیکن بگیریم (می‌تونید max break رو هم اضافه کنید اگر نیاز باشه)
            $player1_break = $players[$summary['player1_id']]['break'];
            $player1_highBreak = $players[$summary['player1_id']]['highBreak'];
            $player2_break = $players[$summary['player2_id']]['break'];
            $player2_highBreak = $players[$summary['player2_id']]['highBreak'];

            $summary['frames'][] = [
                'frame_number' => $frame_number,
                'player1_score' => $player1_score,
                'player2_score' => $player2_score,
                'player1_break' => $player1_break,
                'player1_highBreak' => $player1_highBreak,
                'player2_break' => $player2_break,
                'player2_highBreak' => $player2_highBreak,
                'winner' => $frame_winner, // 'player1', 'player2', یا null (draw)
                'result' => $result,
            ];
        }

        return $summary;
    }


// ADDED: تابع جدید برای ذخیره loser در pool (به جای saveLoserToLosersBracket)
    protected function saveLoserToPool(int $match_id, int $loser_id, string $knockout_table_type, int $current_round_number): bool
    {
        global $wpdb;
        $table = $wpdb->prefix . 'losers_pool';

        // تشخیص player/team
        $loser_player_id = (
            $knockout_table_type === 'doubleElimination'
            || $knockout_table_type === 'doubleEliminationGroup'
            || $knockout_table_type === 'Knockout')
            ? $loser_id : null;
        $loser_team_id = ($knockout_table_type === 'teamEvent') ? $loser_id : null;

        // چک duplicate (loser قبلاً ذخیره نشده باشه)
        $existing = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table WHERE match_id = %d AND (loser_player_id = %d OR loser_team_id = %d)",
            $match_id,
            $loser_player_id ?? 0,
            $loser_team_id ?? 0
        ));

        if ($existing > 0) {
            $this->notice->set_notice('loser_already_in_pool', 'این بازنده قبلاً در pool ذخیره شده است.', 'warning');
            return false;
        }

        // درج در pool
        $insert_data = [
            'match_id' => $match_id,
            'loser_player_id' => $loser_player_id,
            'loser_team_id' => $loser_team_id,
            'round_from' => $current_round_number,  // برای seeding losers
        ];

        $inserted_id = $wpdb->insert($table, $insert_data, ['%d', '%d', '%d', '%d']);
        if ($inserted_id === false) {
            $this->notice->set_notice('pool_db_error', 'خطا در ذخیره بازنده در pool.', 'error');
            return false;
        }

        $this->notice->set_notice('loser_to_pool', 'بازنده به pool اضافه شد (جدول بازندگان بعداً ساخته می‌شود).', 'success');
        return true;
    }



    // ADDED FOR DOUBLE: تابع کوچک برای گرفتن برنده losers' bracket (رکورد آخر در losers round آخر)
    protected function getLosersBracketWinner(int $match_id, int $total_losers_rounds): ?array
    {
        global $wpdb;
        $table = $wpdb->prefix . 'round1_matches';
        $winner_record = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM $table WHERE match_id = %d AND round_number = %d AND table_type = 'loser' ORDER BY position ASC LIMIT 1",
            $match_id,
            $total_losers_rounds
        ), ARRAY_A);

        return $winner_record ?: null;
    }

    /**
     * اعلام برنده نهایی بازی (با POST)
     */
    protected function declareFinalWinner($winner_choice, $player1_id, $player2_id, $match_id, $knockout_table_type,$table_type)
    {
        $player1_name = $this->user->get_player_name($knockout_table_type, $player1_id);
        $player2_name = $this->user->get_player_name($knockout_table_type, $player2_id);

        $winner_id = ($winner_choice == 'player1') ? $player1_id : $player2_id;
        $loser_id = ($winner_choice == 'player1') ? $player2_id : $player1_id;
        $winner_name = ($winner_choice == 'player1') ? $player1_name : $player2_name;
        $loser_name = ($winner_choice == 'player1') ? $player2_name : $player1_name;

        if ($winner_choice == 'player1') {
            update_post_meta($this->game_id, 'final_winner_id', $player1_id);
            update_post_meta($this->game_id, 'final_winner_name', $player1_name);
            update_post_meta($this->game_id, 'final_loser_id', $player2_id);
            update_post_meta($this->game_id, 'final_loser_name', $player2_name);
        } elseif ($winner_choice == 'player2') {
            update_post_meta($this->game_id, 'final_winner_id', $player2_id);
            update_post_meta($this->game_id, 'final_winner_name', $player2_name);
            update_post_meta($this->game_id, 'final_loser_id', $player1_id);
            update_post_meta($this->game_id, 'final_loser_name', $player1_name);
        }



        update_post_meta($this->game_id, 'mo_game_status', 'mo_end');
        update_post_meta($this->game_id, 'table_type', $table_type);

        $this->notice->set_notice('success', 'برنده نهایی با موفقیت ثبت شد.', 'success');





        // ADDED FOR DOUBLE: برگرداندن هر دو ID برای مدیریت losers
        return [
            'winner_id' => $winner_id,
            'loser_id' => $loser_id,
            'winner_name' => $winner_name,
            'loser_name' => $loser_name
        ];
    }

    protected function getPlayerOrTeamFromPosition(int $match_id, int $round, int $position, string $table_type): ?int
    {
        global $wpdb;
        $table = $wpdb->prefix . 'round1_matches';
        $record = $wpdb->get_row($wpdb->prepare(
            "SELECT player_id, team_id FROM $table WHERE match_id = %d AND round_number = %d AND position = %d AND table_type = %s",
            $match_id, $round, $position, $table_type
        ), ARRAY_A);

        return $record['player_id'] ?: $record['team_id'] ?: null;
    }


    /**
     * بررسی وجود رکورد قبلی برای بازیکن/تیم در راند مشخص (برای جلوگیری از duplicate در هر راند).
     * - چک می‌کند که در match_id و round_number داده‌شده، آیا رکورد دیگری برای winnerPlayerId یا winnerTeamId وجود دارد یا نه.
     * - اگر COUNT > 0 (یعنی رکورد موجودی برای این بازیکن/تیم در این راند هست)، notice error ست می‌شود و false برمی‌گردد.
     * - این چک برای هر راند تضمین می‌کند که هر بازیکن/تیم فقط یک رکورد (یک position) داشته باشد.
     *
     * @param int $matchId شناسه مسابقه
     * @param int $roundNumber شماره راند (معمولاً next_round)
     * @param ?int $winnerPlayerId شناسه بازیکن برنده (null اگر تیمی باشد)
     * @param ?int $winnerTeamId شناسه تیم برنده (null اگر تکی باشد)
     * @return bool true اگر رکورد duplicate وجود نداشته باشد، false در صورت duplicate
     */
    private function checkNoDuplicateInRound(int $matchId, int $roundNumber, ?int $winnerPlayerId = null, ?int $winnerTeamId = null , string $table_type = 'winner'): bool
    {
        if (!$matchId || $roundNumber < 1 || ($winnerPlayerId === null && $winnerTeamId === null)) {
            $this->notice->set_notice('invalid_check_data', 'داده‌های چک duplicate ناقص است (matchId, roundNumber, playerId/teamId).', 'error');
            return false;
        }

        global $wpdb;
        $table = $wpdb->prefix . 'round1_matches';

        // ساخت شرط WHERE برای player_id و/یا team_id
        $whereConditions = ["match_id = %d", "round_number = %d" , "table_type = %s"];
        $params = [$matchId, $roundNumber , $table_type];



        $playerConditions = [];
        if ($winnerPlayerId !== null) {
            $playerConditions[] = "player_id = %d";
            $params[] = $winnerPlayerId;
        }
        if ($winnerTeamId !== null) {
            $playerConditions[] = "team_id = %d";
            $params[] = $winnerTeamId;
        }

        // اگر هر دو null نباشند، OR بین player_id و team_id (هرچند معمولاً یکی null است)
        if (!empty($playerConditions)) {
            $whereConditions[] = "(" . implode(" OR ", $playerConditions) . ")";
        }

        // کوئری برای COUNT رکوردهای موجود
        $sql = "SELECT COUNT(*) FROM $table WHERE " . implode(" AND ", $whereConditions);
        $existing = $wpdb->get_var($wpdb->prepare($sql, ...$params));

        if ($existing > 0) {
            $playerDesc = ($winnerPlayerId ? "بازیکن ID {$winnerPlayerId}" : ($winnerTeamId ? "تیم ID {$winnerTeamId}" : "بازیکن/تیم"));
            $this->notice->set_notice(
                'duplicate_in_round',
                "{$playerDesc} قبلاً در راند {$roundNumber} مسابقه {$matchId} ثبت شده است (فقط یک رکورد مجاز است).",
                'error'
            );
            return false;
        }

        return true;
    }


    /**
     * ذخیره تیم یا بازیکن برنده در راند بعدی جدول حذفی
     * این تابع فرض می‌کند که بازی در راند فعلی انجام شده و برنده مشخص است.
     * جایگاه در راند بعدی بر اساس فرمول bracket محاسبه می‌شود (ceil(min(pos1, pos2)/2)).
     * اگر جایگاه محاسبه‌شده در راند بعدی قبلاً پر باشد، درج انجام نمی‌شود و خطا نمایش داده می‌شود.
     * رکوردهای قبلی راند بعدی حذف نمی‌شوند (برخلاف saveRound1)، زیرا فقط برنده جدید اضافه می‌شود.
     *
     * @param int $matchId شناسه مسابقه
     * @param int $currentRoundNumber شماره راند فعلی (که بازی در آن انجام شده)
     * @param int $pos1 جایگاه تیم اول در راند فعلی
     * @param int|null $pos2 جایگاه تیم دوم در راند فعلی (اختیاری، اگر null باشد از pos1 استفاده می‌شود)
     * @param ?int $winnerTeamId شناسه تیم برنده (null اگر rest یا بدون تیم)
     * @param ?int $winnerPlayerId شناسه بازیکن برنده (اختیاری، اگر مسابقه تکی باشد)
     * @param ?string $matchType نوع مسابقه (اختیاری)
     * @return bool موفقیت یا عدم موفقیت
     */
    public function saveWinnerToNextRound(
        int $matchId,
        int $currentRoundNumber,
        int $pos1,
        ?int $pos2 = null,
        ?int $winnerTeamId = null,
        ?int $winnerPlayerId = null,
        ?string $matchType = null,
        string $table_type = 'winner'
    )
    {

        if (!$matchId || $currentRoundNumber < 1 || $pos1 < 1) {
            $this->notice->set_notice('invalid_data', 'داده‌های ورودی برای ذخیره برنده ناقص است.', 'error');
            return false;
        }

        global $wpdb;
        $table = $wpdb->prefix . 'round1_matches';
        $nextRoundNumber = $currentRoundNumber + 1;

        // محاسبه جایگاه در راند بعدی بر اساس فرمول bracket
        $minPos = min($pos1, $pos2 ?? $pos1);


        $positionNextRound = (int) ceil($minPos / 2);

        // بررسی وجود رکورد قبلی در همان جایگاه راند بعدی (برای جلوگیری از تکرار)
        $existing = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table WHERE match_id = %d AND round_number = %d AND position = %d AND table_type = %s",
            $matchId,
            $nextRoundNumber,
            $positionNextRound,
            $table_type
        ));

        if ($existing > 0) {
            $this->notice->set_notice(
                'position_occupied',
                "جایگاه {$positionNextRound} در راند {$nextRoundNumber} قبلاً پر شده است.",
                'error'
            );
            return false;
        }


        if (!$this->checkNoDuplicateInRound($matchId, $nextRoundNumber, $winnerPlayerId, $winnerTeamId,$table_type)) {
            return false; // توقف و عدم درج
        }

        // آماده‌سازی داده‌ها برای درج
        $insertData = [
            'match_id' => $matchId,
            'round_number' => $nextRoundNumber,
            'position' => $positionNextRound,
            'team_id' => $winnerTeamId, // null مجاز است (مثلاً برای rest)
            'player_id' => $winnerPlayerId, // null مجاز است
            'match_type' => $matchType,
            'game_id' => null, // می‌تواند بعداً به‌روزرسانی شود
            'table_type' => $table_type, // می‌تواند بعداً به‌روزرسانی شود
        ];

        $insertData['table_type'] = $table_type; // ADDED
        // درج رکورد با استفاده از مدل
        $insertedId = $this->model_round->insert($insertData);
        if (!$insertedId) {
            $this->notice->set_notice(
                'db_error',
                "خطا در ذخیره برنده در راند {$nextRoundNumber}، جایگاه {$positionNextRound}.",
                'error'
            );
            return false;
        }

        $this->notice->set_notice(
            'winner_saved',
            "تیم برنده با موفقیت در راند {$nextRoundNumber}، جایگاه {$positionNextRound} ذخیره شد.",
            'success'
        );

        return array(
            "result" => true ,
            "next_pos" => $positionNextRound
        );
    }


    // ADDED FOR DOUBLE: تابع کوچک برای محاسبه total rounds بر اساس bracket (winners یا losers)
    public function getTotalRoundsForBracket(int $matchId, string $table_type = 'winner'): int
    {
        global $wpdb;
        $table = $wpdb->prefix . 'round1_matches';

        // شمارش راند اول برای bracket مربوطه
        $firstRoundCount = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table WHERE match_id = %d AND round_number = 1 AND table_type = %s",
            $matchId,
            $table_type
        ));

        if (!$firstRoundCount || $firstRoundCount < 1) {
            return 0;
        }

        $count = (int) $firstRoundCount;
        $rounds = 0;
        while ($count > 1) {
            $rounds++;
            $count = (int) ceil($count / 2);
        }

        // برای losers' bracket، معمولاً 1-2 راند بیشتر (بسته به تعداد تیم‌ها)
        if ($table_type === 'loser') {
            $rounds += 1; // ساده: losers طولانی‌تره
        }

        return $rounds + 1;
    }

// ADDED FOR DOUBLE FINAL OPTION: تابع کوچک برای گرفتن mode فینال double
    protected function getDoubleFinalMode(int $match_id): int
    {
        return (int) get_post_meta($match_id, 'double_final_mode', true) ?: 0; // 0=grand final, 1=single final
    }

// ADDED FOR DOUBLE FINAL OPTION: تابع کوچک برای چک نیاز به grand final
    protected function isGrandFinalNeeded(int $game_id, int $match_id): bool
    {
        $mode = $this->getDoubleFinalMode($match_id);
        if ($mode === 1) {
            return false; // single final، grand لازم نیست
        }

        // چک اگر برنده فینال از losers' bracket بود (از meta bracket_origin)
        $winner_origin = get_post_meta($game_id, 'winner_bracket_origin', true); // meta که بعد از اعلام برنده ست می‌شه
        return ($winner_origin === 'losers'); // اگر losers برنده شد، grand final بسازه
    }

// ADDED FOR DOUBLE FINAL OPTION: تابع کوچک برای ساخت grand final
    protected function createGrandFinalGame(int $match_id, int $final_game_id): int|false
    {
        // برنده فینال اول (winners' champ) vs برنده losers (هر دو حالا با یک باخت)
        $final_winner_id = get_post_meta($final_game_id, 'final_winner_id', true);
        $losers_winner_id = $this->getLosersBracketWinner($match_id, $this->getTotalRoundsForBracket($match_id, 'loser'))['player_id'] ?? null;

        if (!$final_winner_id || !$losers_winner_id) {
            $this->notice->set_notice('grand_final_error', 'داده‌های لازم برای grand final ناقص است.', 'error');
            return false;
        }

        $grand_round = $this->getTotalRoundsForBracket($match_id, 'winner') + 2; // round اضافی
        $grand_game_data = [
            'post_title' => 'Grand Final - مسابقه ' . $match_id,
            'post_type' => 'mo_game',
            'post_status' => 'publish',
            'meta_input' => [
                'match_id' => $match_id,
                'round_number' => $grand_round,
                'player_1' => $final_winner_id, // winners' champ
                'player_2' => $losers_winner_id, // losers' champ
                'position_1' => 1,
                'position_2' => 2,
                'mo_game_status' => 'pending',
                'framesPerGame' => get_post_meta($match_id, 'framesPerGame', true),
                'is_grand_final' => 'true', // meta برای تشخیص
                'bracket_origin' => 'grand_final', // برای هر دو
            ],
        ];

        $grand_game_id = wp_insert_post($grand_game_data);
        if (is_wp_error($grand_game_id) || !$grand_game_id) {
            $this->notice->set_notice('grand_post_error', 'خطا در ایجاد grand final.', 'error');
            return false;
        }

        $this->notice->set_notice('grand_final_created', 'Grand Final ایجاد شد! برنده نهایی قهرمان مسابقه است.', 'success');
        return $grand_game_id;
    }

// ADDED FOR DOUBLE FINAL OPTION: تابع کوچک برای اعلام قهرمان تورنمنت (پس از فینال یا grand)
    protected function announceTournamentChampion(int $match_id, int $final_winner_id, string $knockout_table_type)
    {
        $champion_name = $this->user->get_player_name($knockout_table_type, $final_winner_id);
        update_post_meta($match_id, 'tournament_champion_id', $final_winner_id);
        update_post_meta($match_id, 'tournament_champion_name', $champion_name);
        update_post_meta($match_id, 'mo_match_status', 'end_match');

        $this->notice->set_notice('champion_announced', "قهرمان مسابقه: {$champion_name} ! تورنمنت با موفقیت به پایان رسید.", 'success');
    }

    /**
     * تشخیص راند فعلی (آخرین راند موجود) برای یک مسابقه و بازیکن/تیم خاص
     * راند فعلی = بیشترین round_number موجود در جدول round1_matches برای match_id و team_id/player_id داده‌شده.
     * اگر team_id و player_id هر دو null باشن، MAX کلی برای match_id برمی‌گردونه.
     * اگر راند آخر کامل نباشه (مثلاً رکورد مرتبط وجود نداشته باشه)، هشدار می‌ده.
     *
     * @param int $matchId شناسه مسابقه
     * @param ?int $teamId شناسه تیم (اختیاری، برای مسابقات تیمی)
     * @param ?int $playerId شناسه بازیکن (اختیاری، برای مسابقات تکی)
     * @param bool $checkIfComplete آیا چک کنیم که راند آخر کامل هست یا نه؟ (پیش‌فرض: false)
     * @return array شامل:
     *   - 'current_round' => int (شماره راند فعلی برای این بازیکن/تیم، یا 0 اگر وجود نداشته باشه)
     *   - 'is_complete' => bool (true اگر راند کامل باشه، فقط اگر $checkIfComplete=true باشه)
     *   - 'expected_positions' => int (تعداد جایگاه‌های مورد انتظار در راند آخر، فقط اگر $checkIfComplete=true باشه)
     *   - 'actual_positions' => int (تعداد جایگاه‌های واقعی مرتبط با بازیکن/تیم در راند آخر)
     */
    public function getCurrentRoundForPlayerOrTeam(
        int $matchId,
        ?int $teamId = null,
        ?int $playerId = null,
        bool $checkIfComplete = false,
        string $table_type = 'winner'
    ): array
    {


        global $wpdb;
        $table = $wpdb->prefix . 'round1_matches';

        // ساخت شرط WHERE بر اساس ورودی‌ها
        $whereConditions = ["match_id = %d" , "table_type = %s"];
        $params = [$matchId , $table_type];



        if ($teamId !== null || $playerId !== null) {
            $playerConditions = [];
            if ($teamId !== null) {
                $playerConditions[] = "team_id = %d";
                $params[] = $teamId;
            }
            if ($playerId !== null) {
                $playerConditions[] = "player_id = %d";
                $params[] = $playerId;
            }
            // اگر هر دو داده بشن، OR می‌کنه
            if (!empty($playerConditions)) {
                $whereConditions[] = "(" . implode(" OR ", $playerConditions) . ")";
            }
        }

        // کوئری برای MAX(round_number)
        $sql = "SELECT MAX(round_number) FROM $table WHERE " . implode(" AND ", $whereConditions);
        $currentRound = $wpdb->get_var($wpdb->prepare($sql, ...$params));


        $currentRound = (int) ($currentRound ?? 0);

        if ($currentRound == 0) {
            // اگر هیچ راند مرتبطی نباشه
            $playerDesc = ($teamId ? "تیم ID {$teamId}" : ($playerId ? "بازیکن ID {$playerId}" : "بازیکن/تیم"));
            $this->notice->set_notice(
                'no_round_for_player',
                "هیچ راندی برای {$playerDesc} در مسابقه {$matchId} یافت نشد.",
                'warning'
            );
            return [
                'current_round' => 0,
                'is_complete' => false,
                'expected_positions' => 0,
                'actual_positions' => 0
            ];
        }

        $result = [
            'current_round' => $currentRound,
            'is_complete' => true, // پیش‌فرض
            'expected_positions' => 0,
            'actual_positions' => 0
        ];

        if ($checkIfComplete) {

            $totalRounds = $this->getTotalRoundsForBracket($matchId, $table_type);

            // محاسبه تعداد جایگاه‌های مورد انتظار در راند اول (برای محاسبه کل ساختار)
            $firstRoundCount = $wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(*) FROM $table WHERE match_id = %d AND round_number = 1",
                $matchId
            ));

            if ($firstRoundCount > 0) {
                // محاسبه تعداد کل راند‌ها

                $count = (int) $firstRoundCount;

                while ($count > 1) {


                    $count = (int) ceil($count / 2);


                }



                // تعداد جایگاه‌های مورد انتظار در راند فعلی = ceil(راند_اول / 2^(current_round-1))
                // اما برای یک بازیکن/تیم خاص، expected معمولاً 1 هست (چون هر کدوم فقط یک رکورد دارن)
                // پس expected=1 (رکورد باید وجود داشته باشه)
                $expectedPositions = 1; // برای بازیکن/تیم خاص، انتظار یک رکورد در راند آخر

                // تعداد رکوردهای واقعی مرتبط با بازیکن/تیم در راند فعلی
                $playerWhereConditions = ["match_id = %d", "round_number = %d"];
                $playerParams = [$matchId, $currentRound];
                if ($teamId !== null) {
                    $playerWhereConditions[] = "team_id = %d";
                    $playerParams[] = $teamId;
                }
                if ($playerId !== null) {
                    $playerWhereConditions[] = "player_id = %d";
                    $playerParams[] = $playerId;
                }
                $playerSql = "SELECT COUNT(*) FROM $table WHERE " . implode(" AND ", $playerWhereConditions);
                $actualPositions = $wpdb->get_var($wpdb->prepare($playerSql, ...$playerParams));

                $result['expected_positions'] = $expectedPositions;
                $result['actual_positions'] = (int) $actualPositions;
                $result['is_complete'] = ($actualPositions >= $expectedPositions); // باید حداقل 1 رکورد باشه
            }
        }

        if ($checkIfComplete && !$result['is_complete']) {
            $playerDesc = ($teamId ? "تیم ID {$teamId}" : ($playerId ? "بازیکن ID {$playerId}" : "بازیکن/تیم"));
            $this->notice->set_notice(
                'round_incomplete_for_player',
                "راند {$currentRound} برای {$playerDesc} کامل نیست (وجود: {$result['actual_positions']}/1).",
                'warning'
            );
        }

        return $result;
    }

    public function get_total_players ($match_id,$table_type="winner"){

        global $wpdb;
        $table = $wpdb->prefix . 'round1_matches';

        // استفاده از get_results برای گرفتن داده‌ها به صورت آرایه
        $firstRoundData = $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM $table WHERE match_id = %d AND table_type = %s AND round_number = 1",
            $match_id,
            $table_type
        ), ARRAY_A); // AR


        return $firstRoundData ;
    }
    public function get_total_players_count ($match_id,$table_type="winner"){

        global $wpdb;
        $table = $wpdb->prefix . 'round1_matches';
        $firstRoundCount = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table WHERE match_id = %d AND table_type = %s AND round_number = 1",
            $match_id,
            $table_type
        ));
        $count = (int) $firstRoundCount;

        return $count ;
    }

    public function get_total_round($match_id,$table_type="winner"){
        // محاسبه total_rounds برای چک راند آخر
        global $wpdb;
        $table = $wpdb->prefix . 'round1_matches';
        $firstRoundCount = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table WHERE match_id = %d AND table_type = %s AND round_number = 1",
            $match_id,
            $table_type
        ));
        $totalRounds = 0;
        $count = (int) $firstRoundCount;
        while ($count > 1) {
            $totalRounds++;
            $count = (int) ceil($count / 2);
        }

        return $totalRounds ;
    }


    /**
     * تابع بازنویسی‌شده برای ایجاد یا آپدیت بازی در راند و جایگاه مشخص‌شده بر اساس winner_id.
     * - MODIFIED FOR DOUBLE: حالا table_type ('winner'/'loser') و is_final رو هندل می‌کنه.
     * - bracket_origin برای هر player ست می‌شه (برای فینال double).
     * - اگر is_final=true، meta های فینال (is_double_final/is_grand_final) ست می‌شه.
     *
     * @param int $game_id شناسه بازی فعلی (mo_game) برای استخراج match_id
     * @param int $winner_id شناسه برنده (player_id یا team_id)
     * @param int $round_number شماره راند هدف (معمولاً next_round)
     * @param int $position جایگاه (position) در راند هدف (از round1_matches)
     * @param string $table_type نوع bracket ('winner' یا 'loser') - پیش‌فرض 'winner'
     * @param bool $is_final آیا این بازی فینال double یا grand final است؟ - پیش‌فرض false
     * @return bool|int شناسه game_id ایجاد/آپدیت‌شده در صورت موفقیت، false در صورت شکست
     */
    public function create_or_update_game_post(
        int $game_id,
        int $winner_id,
        int $round_number,
        int $position,
        string $table_type = 'winner',
        bool $is_final = false
    ): bool|int
    {
        if (!$game_id || !$winner_id || $round_number < 1 || $position < 1) {
            $this->notice->set_notice('invalid_input', 'داده‌های ورودی (game_id, winner_id, round_number, position) نامعتبر است.', 'error');
            return false;
        }

        global $wpdb;
        $table = $wpdb->prefix . 'round1_matches';

        // استخراج match_id از متای game_id
        $match_id = get_post_meta($game_id, 'match_id', true);
        if (!$match_id) {
            $this->notice->set_notice('no_match_id', 'شناسه مسابقه برای بازی یافت نشد.', 'error');
            return false;
        }

        // بررسی وجود رکورد در round1_matches برای match_id, round_number, position (برای تأیید و دریافت player_id/team_id)
        $round_record = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM $table WHERE match_id = %d AND round_number = %d AND position = %d AND table_type = %s",
            $match_id,
            $round_number,
            $position,
            $table_type  // MODIFIED FOR DOUBLE: table_type رو در کوئری اضافه کن
        ), ARRAY_A);

        if (!$round_record) {
            $this->notice->set_notice('no_round_record', "رکورد راند {$round_number}، جایگاه {$position} در {$table_type} bracket برای مسابقه {$match_id} یافت نشد.", 'error');
            return false;
        }

        // تشخیص نوع جدول برای player_id/team_id (بدون تغییر)
        $knockout_table_type = get_post_meta($match_id, 'knockout_table_type', true);
        $is_player = in_array($knockout_table_type, ['doubleElimination', 'Knockout' , 'doubleEliminationGroup']);
        $is_team = ($knockout_table_type === 'teamEvent');

        // MODIFIED FOR DOUBLE: چک duplicate position در bracket مربوطه (با table_type)
        $existing_pos_check = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table WHERE match_id = %d AND round_number = %d AND position = %d AND table_type = %s",
            $match_id,
            $round_number,
            $position,
            $table_type
        ));
        if ($existing_pos_check > 1) {  // >1 چون رکورد فعلی ممکنه باشه
            $this->notice->set_notice('position_duplicate', "جایگاه {$position} در {$table_type} bracket راند {$round_number} duplicate است.", 'error');
            return false;
        }

        // جستجوی پست mo_game با WP_Query: match_id, round_number, و position در position_1 یا position_2 (بدون تغییر)
        $meta_query = [
            'relation' => 'AND',
            [
                'key' => 'match_id',
                'value' => $match_id,
                'compare' => '=',
                'type' => 'NUMERIC',
            ],
            [
                'key' => 'round_number',
                'value' => $round_number,
                'compare' => '=',
                'type' => 'NUMERIC',
            ],
            [
                'key' => 'table_type',
                'value' => $table_type,
                'compare' => '=',
                //'type' => 'NUMERIC',
            ],
            [
                'relation' => 'OR',
                [
                    'key' => 'position_1',
                    'value' => $position,
                    'compare' => '=',
                    'type' => 'NUMERIC',
                ],
                [
                    'key' => 'position_2',
                    'value' => $position,
                    'compare' => '=',
                    'type' => 'NUMERIC',
                ],
            ],
        ];

        $query_args = [
            'post_type' => 'mo_game',
            'posts_per_page' => 1, // فقط یکی انتظار داریم
            'post_status' => 'publish',
            'meta_query' => $meta_query,
        ];

        $game_query = new \WP_Query($query_args);
        $target_game_id = 0;

        if ($game_query->have_posts()) {
            $target_game_post = $game_query->posts[0];
            $target_game_id = $target_game_post->ID;
            wp_reset_postdata();
        }

        // تعیین سمت بر اساس پوزیشن: فرد = player_1, زوج = player_2 (بدون تغییر)
        $is_odd_position = ($position % 2 == 1);
        $target_player_key = $is_odd_position ? 'player_1' : 'player_2';
        $target_position_key = $is_odd_position ? 'position_1' : 'position_2';
        $opposite_player_key = $is_odd_position ? 'player_2' : 'player_1';
        $opposite_position_key = $is_odd_position ? 'position_2' : 'position_1';
        // محاسبه position مقابل بر اساس منطق: odd → بزرگتر (position +1), even → کوچکتر (position -1)
        $opposite_position_value = $is_odd_position ? ($position + 1) : ($position - 1);

        // MODIFIED FOR DOUBLE: bracket_origin بر اساس table_type (اگر round_record table_type نداشته باشه، از پارامتر استفاده کن)
        $bracket_origin = isset($round_record['table_type']) ? $round_record['table_type'] : $table_type;
        $target_origin_key = $target_player_key . '_bracket_origin';
        $opposite_origin_key = $opposite_player_key . '_bracket_origin';

        if ($target_game_id > 0) {
            // بازی وجود دارد: آپدیت سمت مربوطه اگر خالی باشد (بدون تغییر)
            $target_player_id = get_post_meta($target_game_id, $target_player_key, true);
            $target_position = get_post_meta($target_game_id, $target_position_key, true);
            $opposite_position = get_post_meta($target_game_id, $opposite_position_key, true);

            if (!empty($target_player_id)) {
                $this->notice->set_notice('position_occupied', "جایگاه {$target_player_key} در بازی {$target_game_id} قبلاً پر شده است.", 'error');
                return false;
            }

            // آپدیت متاها (بدون تغییر)
            update_post_meta($target_game_id, $target_player_key, $winner_id);
            update_post_meta($target_game_id, $target_position_key, $position);
            update_post_meta($target_game_id, 'round_number', $round_number); // اطمینان از ست بودن
            update_post_meta($target_game_id, 'table_type', $table_type); // اطمینان از ست بودن

            // آپدیت position مقابل اگر قبلاً ست نشده باشد (با مقدار محاسبه‌شده: بزرگتر یا کوچکتر)
            if ((new \AsInc\form_validate())->is_empty($opposite_position)) {
                update_post_meta($target_game_id, $opposite_position_key, $opposite_position_value);
            }

            // MODIFIED FOR DOUBLE: ست bracket_origin برای target player
            update_post_meta($target_game_id, $target_origin_key, $bracket_origin);

            // اگر opposite خالی باشه، origin پیش‌فرض ست کن (مثل 'unknown' یا 'bye')
            $opposite_origin = get_post_meta($target_game_id, $opposite_origin_key, true);
            if ((new \AsInc\form_validate())->is_empty($opposite_origin)) {
               // update_post_meta($target_game_id, $opposite_origin_key, 'unknown'); // یا 'bye' برای بای‌ها
            }



            $this->notice->set_notice('game_updated', "بازی موجود در راند {$round_number}، جایگاه {$position} در {$table_type} bracket با برنده آپدیت شد ({$target_player_key}).", 'success');
        } else {
            // بازی وجود ندارد: ایجاد پست mo_game جدید، فقط سمت مربوطه ست شود (بدون تغییر)
            $new_game_data = [
                'post_title' => "بازی راند {$round_number} - جایگاه {$position} مسابقه {$match_id}",
                'post_type' => 'mo_game',
                'post_status' => 'publish',
                'meta_input' => [
                    'match_id' => $match_id,
                    $target_player_key => $winner_id,
                    $target_position_key => $position,
                    $opposite_player_key => '', // خالی
                    $opposite_position_key => $opposite_position_value, // ست کردن position مقابل
                    'round_number' => $round_number,
                    'mo_game_status' => 'pending',
                    // کپی framesPerGame از match_id
                    'framesPerGame' => get_post_meta($match_id, 'framesPerGame', true),
                    // MODIFIED FOR DOUBLE: ست bracket_origin
                    $target_origin_key => $bracket_origin,
                    $opposite_origin_key => 'unknown', // پیش‌فرض برای مقابل
                    'table_type' => $table_type,
                ],
            ];

            // MODIFIED FOR DOUBLE: اگر فینال باشه، meta فینال اضافه کن
            if ($is_final) {
                $final_meta_key = ($table_type === 'loser' && $round_number > $this->get_total_round($match_id)) ? 'is_grand_final' : 'is_double_final';
                $new_game_data['meta_input'][$final_meta_key] = 'true';
            }

            $new_game_id = wp_insert_post($new_game_data);
            if (is_wp_error($new_game_id)) {
                $this->notice->set_notice('post_create_error', 'خطا در ایجاد پست بازی جدید.', 'error');
                return false;
            }

            $target_game_id = $new_game_id;
            $this->notice->set_notice('game_created', "بازی جدید در راند {$round_number}، جایگاه {$position} در {$table_type} bracket ایجاد شد ({$target_player_key} = برنده).", 'success');
        }

        // MODIFIED FOR DOUBLE: آپدیت round_record با game_id جدید (اگر لازم)
        $this->model_round->update($round_record['id'], ['game_id' => $target_game_id]);

        return $target_game_id;
    }


// ADDED FOR DOUBLE: تابع جدید برای فینال (مشابه create_or_update، اما خاص final)
    public function create_or_update_game_post_for_final(int $match_id, int $winners_id, int $losers_id, int $final_round, string $final_type = 'double_final'): int|false
    {
        // مشابه create_or_update_game_post، اما هر دو player ست بشن
        $game_data = [
            'post_title' => ucfirst($final_type) . ' - مسابقه ' . $match_id,
            'post_type' => 'mo_game',
            'post_status' => 'publish',
            'meta_input' => [
                'match_id' => $match_id,
                'round_number' => $final_round,
                'player_1' => $winners_id,
                'player_2' => $losers_id,
                'position_1' => 1,
                'position_2' => 2,
                'player1_bracket_origin' => 'winners',
                'player2_bracket_origin' => 'losers',
                'mo_game_status' => 'pending',
                'framesPerGame' => get_post_meta($match_id, 'framesPerGame', true),
                'is_' . $final_type => 'true',
            ],
        ];

        $final_game_id = wp_insert_post($game_data);
        if (is_wp_error($final_game_id)) {
            return false;
        }

        return $final_game_id;
    }


    public function validate_final_winner_btn(){
        $winner_id_saved = get_post_meta($this->game_id, 'final_winner_id', true);

        if(
            $winner_id_saved != false AND
            $winner_id_saved != "" AND
            $winner_id_saved != 0 AND
            $winner_id_saved != "0" AND
            $winner_id_saved != null AND
            $winner_id_saved != "null"
        ){
            $this->notice->set_notice("compeleted" , "نتیجه این بازی قبلا ثبت شده است " , "error") ;
            return false ;
        }

        return true ;
    }

    /**
     * گرفتن همه ID بازنده‌ها از losers_pool برای یک مسابقه
     * - خروجی: آرایه indexed عددی [1 => ID1, 2 => ID2, ...] (loser_player_id یا loser_team_id)
     * - ORDER BY id ASC (ساده، می‌تونی به round_from تغییر بدی)
     *
     * @param int $match_id شناسه مسابقه
     * @return array آرایه IDها (مثل [1 => 154, 2 => 200]) یا [] اگر خالی
     */
    protected function getAllLosersIds(int $match_id): array
    {
        global $wpdb;
        $table = $wpdb->prefix . 'losers_pool';

        // کوئری ساده: همه رکوردهای match_id، ORDER BY id ASC
        $losers = $wpdb->get_results($wpdb->prepare(
            "SELECT loser_player_id, loser_team_id FROM $table WHERE match_id = %d ORDER BY id ASC",
            $match_id
        ), ARRAY_A);

        if (empty($losers)) {
            return [];  // خالی برگردون
        }

        // استخراج ID (player یا team) و index عددی
        $losers_ids = [];
        $index = 1;
        foreach ($losers as $loser) {
            $id = $loser['loser_player_id'] ?: $loser['loser_team_id'];  // اولویت player، بعد team
            if ($id) {
                $losers_ids[$index] = (int) $id;  // کلید عددی، مقدار int ID
                $index++;
            }
        }

        return $losers_ids;  // مثلاً [1 => 154, 2 => 200, ...]
    }

    /**
     * گرفتن ID برنده براکت winners (player/team) برای مسابقه
     * - رکورد آخر winners (max round, position=1) رو چک می‌کنه.
     * - اگر game_id و final_winner_id ست شده، ID برنده رو برمی‌گردونه.
     * - null اگر winners کامل نشده یا برنده مشخص نیست.
     *
     * @param int $match_id شناسه مسابقه
     * @return int|null ID برنده (player_id یا team_id) یا null
     */
    protected function getWinnersBracketWinner(int $match_id): ?int
    {
        global $wpdb;
        $table = $wpdb->prefix . 'round1_matches';

        // گام 1: max round winners
        $max_round = $wpdb->get_var($wpdb->prepare(
            "SELECT MAX(round_number) FROM $table WHERE match_id = %d AND table_type = 'winner'",
            $match_id
        ));

        if (!$max_round || $max_round < 1) {
            return null;  // winners خالی
        }

        // گام 2: رکورد فینال winners (round آخر, position=1)
        $final_record = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM $table WHERE match_id = %d AND round_number = %d AND position = 1 AND table_type = 'winner'",
            $match_id,
            $max_round
        ), ARRAY_A);





       if(isset($final_record['player_id'])) {

           return $final_record['player_id'] ;
       }


      return null ;

    }


    public function index()
    {
        global $wpdb;

        $this->game_id = $this->inputs["game_id"];
        $table = $wpdb->prefix . 'round1_matches';

        // چک کردن POST برای اعلام برنده نهایی - MODIFIED FOR DOUBLE
        if (isset($this->inputs['final_winner'])) {
            if ($this->validate_final_winner_btn()) {
                $winner_choice = $this->inputs['final_winner']; // 'player1' یا 'player2'

                $player1_id = get_post_meta($this->game_id, 'player_1', true);
                $player2_id = get_post_meta($this->game_id, 'player_2', true);
                $table_type = get_post_meta($this->game_id, 'table_type', true)? get_post_meta($this->game_id, 'table_type', true) : "winner";

                if (empty($player1_id) || empty($player2_id)) {
                    $this->notice->set_notice('no_players', 'بازیکنان بازی یافت نشد. نمی‌توان برنده را اعلام کرد.', 'error');
                } else {
                    $match_id = get_post_meta($this->game_id, 'match_id', true);
                    $knockout_table_type = get_post_meta($match_id, 'knockout_table_type', true);

                    // ADDED FOR DOUBLE: declareFinalWinner حالا آرایه برمی‌گردونه (winner/loser)
                    $result_data = $this->declareFinalWinner($winner_choice, $player1_id, $player2_id, $match_id, $knockout_table_type,$table_type);
                    $winner_id = $result_data['winner_id'];
                    $loser_id = $result_data['loser_id'];

                    // تشخیص نوع: playerId یا teamId (بدون تغییر)
                    $teamId = null;
                    $playerId = null;
                    if (
                        $knockout_table_type == 'doubleElimination'
                        || $knockout_table_type == 'doubleEliminationGroup'
                        || $knockout_table_type == 'Knockout') {
                        $playerId = $winner_id; // برای مسابقات تکی
                    } elseif ($knockout_table_type === 'teamEvent') {
                        $teamId = $winner_id; // برای مسابقات تیمی (فرض: ID تیم هست)
                    }


                    // گرفتن راند فعلی برای برنده (در winners' bracket) - MODIFIED FOR DOUBLE
                    $current_round_info = $this->getCurrentRoundForPlayerOrTeam(
                        $match_id,
                        $teamId,
                        $playerId,
                        true, // چک کامل بودن
                         $table_type // ADDED: table_type='winner' برای برنده
                    );



                    $currentRoundNumber = $current_round_info['current_round'];

                    if ($currentRoundNumber === 0 AND $table_type != "final") {
                        $this->notice->set_notice('no_round_for_winner', 'راند فعلی برای برنده یافت نشد. جدول حذفی به‌روزرسانی نشد.', 'error');
                    } else {
                        // گرفتن جایگاه‌ها (pos1 و pos2) از meta game (بدون تغییر)
                        $pos1 = (int) get_post_meta($this->game_id, 'position_1', true) ?: 1; // پیش‌فرض اگر نباشه
                        $pos2 = (int) get_post_meta($this->game_id, 'position_2', true) ?: null;

                        if($table_type == "final"){
                            $currentRoundNumber = $this->get_total_round($match_id)  ;
                        }
                        $totalRounds = $this->get_total_round($match_id,$table_type)  ;// MODIFIED: تابع جدید برای bracket
                        $nextRoundNumber = $currentRoundNumber + 1;


                        $is_final_round = ($nextRoundNumber >= $totalRounds); // ADDED: چک فینال
                        if($knockout_table_type == 'doubleEliminationGroup'){
                            $is_final_round = ($totalRounds - 1 < $nextRoundNumber); // ADDED: چک فینال
                        }

                        if($knockout_table_type == "teamEvent" OR $knockout_table_type == "Knockout"){
                            $is_final_round = ($nextRoundNumber > $totalRounds); // ADDED: چک فینال
                        }

                        if($knockout_table_type == "doubleElimination"  ){
                            $is_final_round = ($nextRoundNumber > $totalRounds); // ADDED: چک فینال
                        }


                        // برای تک‌حذفی (Knockout/teamEvent): کد قدیمی بدون تغییر، اما با پارامترهای جدید
                        $table_type_for_round1_table = $table_type ;
                        if($is_final_round AND ($knockout_table_type == "doubleElimination" OR $knockout_table_type == "doubleEliminationGroup")   ){
                            $table_type_for_round1_table = "final" ;
                        }

                        if(  !($totalRounds+2<=$currentRoundNumber) ){

                            $saved = $this->saveWinnerToNextRound(
                                $match_id,
                                $currentRoundNumber,
                                $pos1,
                                $pos2,
                                $teamId,  // teamId اگر تیمی باشه
                                $playerId, // playerId اگر تکی باشه
                                $knockout_table_type, // matchType
                                $table_type  // ADDED: table_type='winner'
                            );
                        }





                        if (  ($knockout_table_type == 'doubleElimination' OR $knockout_table_type=="doubleEliminationGroup")  AND $table_type=="winner") {
                            $this->saveLoserToPool($match_id,$loser_id,$knockout_table_type,$currentRoundNumber) ;
                        }


                       // var_dump("total round $totalRounds");
                        //var_dump("next round $nextRoundNumber");
                       // var_dump($is_final_round);
                        if ($is_final_round) {

                            if ($knockout_table_type == 'doubleElimination' OR $knockout_table_type == 'doubleEliminationGroup') {

                                if($table_type == "loser"){
                                    $this->notice->set_notice('final_loser_round', 'این بازی اخرین بازی در راند بازنده ها بود', 'success');

                                    $winner_finalist = $this->getWinnersBracketWinner($match_id) ;
                                    if($knockout_table_type == 'doubleElimination'){
                                        $this->controller_elimination_table->model_game->createGame($match_id,null,null,$winner_finalist,$winner_id,$currentRoundNumber,1,2,$this->notice,"final") ;
                                    }
                                    if($knockout_table_type == 'doubleEliminationGroup'){
                                        $this->notice->set_notice('doubleEliminationGroupround', 'زیرا بازی دو حذفی گروهی تعریف شده است فینال وجود ندارد.', 'success');
                                        $this->notice->set_notice('doubleEliminationGroupround2', 'در این نوع جدول دو برنده نهایی وجود دارد.', 'success');
                                        $this->notice->set_notice('doubleEliminationGroupround3', 'در این نوع جدول دو برنده نهایی وجود دارد.', 'success');

                                    }

                                }

                                if($table_type == "winner"){
                                    $this->notice->set_notice('final_winner_round', 'این بازی اخرین بازی در راند برنده ها بود', 'success');
                                    $total_players = $this->get_total_players_count($match_id) ;
                                    $total_players_array = $this->get_total_players($match_id) ;
                                    $total_players_array_filter_rest = array_filter($total_players_array, function($item) {
                                        return !($item['player_id'] === null && $item['team_id'] === null);
                                    });


                                    $loser_players = $this->generateLosersRound1Positions($match_id) ;
                                    $loser_players_filter_rest = array_filter($loser_players, function($value) {
                                        return $value !== "rest";
                                    });

                                    if($knockout_table_type == 'doubleEliminationGroup'){

                                        if( count($loser_players_filter_rest) >= count($total_players_array_filter_rest)-2 ) {


                                            $saved = $this->controller_elimination_table->saveRound1($match_id,$loser_players,1,$knockout_table_type,"loser") ;
                                            if ($saved) {

                                                $this->controller_elimination_table->completeEliminationTable($match_id,1,"loser");
                                                // در صورت نیاز می‌توانید وضعیت مسابقه را تغییر دهید یا ریدایرکت کنید
                                                $this->controller_elimination_table->update_match_status_to_create_table($match_id);

                                                $this->notice->set_notice("acceptsaved" , "راند اول ساخته شد . جدول حذفی کامل شد. وضعیت بازی بروز شد." , "success") ;

                                            }

                                        }
                                    }

                                    if($knockout_table_type == 'doubleElimination'){


                                        $saved = $this->controller_elimination_table->saveRound1($match_id,$loser_players,1,$knockout_table_type,"loser") ;
                                        if ($saved) {
                                            $this->controller_elimination_table->completeEliminationTable($match_id,1,"loser");
                                            // در صورت نیاز می‌توانید وضعیت مسابقه را تغییر دهید یا ریدایرکت کنید
                                            $this->controller_elimination_table->update_match_status_to_create_table($match_id);

                                            $this->notice->set_notice("acceptsaved" , "اطلاعات با موفقیت ذخیره شد" , "success") ;

                                        }

                                    }



                                }

                                if($table_type == "final"){
                                    $this->notice->set_notice('final_round_duble', 'این بازی فینال بین برنده و بازنده ها بود و برنده قهرمان است', 'success');
                                    $this->announceTournamentChampion($match_id, $winner_id, $knockout_table_type); // ADDED: اعلام قهرمان


                                }

                            }else{
                                // راند آخر (فینال تک‌حذفی): ذخیره نکن، فقط notice قهرمانی
                                $this->notice->set_notice('final_round_reached', 'این برنده قهرمان مسابقه است! جدول حذفی کامل شد.', 'success');
                                $this->announceTournamentChampion($match_id, $winner_id, $knockout_table_type); // ADDED: اعلام قهرمان

                            }

                        } else {
                            // ایجاد/آپدیت بازی بعدی
                            $last_game_id = $this->create_or_update_game_post(
                                $this->game_id,
                                $winner_id,
                                $nextRoundNumber,
                                $saved["next_pos"],
                                $table_type,  // ADDED: table_type
                                $is_final_round  // ADDED: is_final (false برای non-final)
                            );
                        }

                    }
                }
            }
        }

        // بقیه index() بدون تغییر: init و load و render
        $this->initGameId();

        if (!$this->validateGame()) {
            $this->notice->set_notice('error', 'بازی نامعتبر است.', 'error');
            $this->redirect_back();
            exit;
        }

        $this->loadMatchId();
        $this->loadFramesCount();
        $this->loadOrCreateFrames();

        $data = [
            'frames' => $this->prepareFramesForView(),
            'display_notice' => $this->notice->show_notices_bootrtrap($this->notice),
            'user_name' => $this->user->get_current_user_display_name(),
            'user_avatar' => $this->user->get_avatar_url() ?: AS_URl_assets . "/avatar.jpg",
            'game_id' => $this->game_id,
            'game_title' => get_the_title($this->game_id),
        ];

        // اگر همه فریم‌ها end_frame هستن، summary رو آماده کن (بدون تغییر)
        if ($this->checkAllFramesEnded()) {
            $data['all_frames_ended'] = true;
            $data['game_summary'] = $this->prepareGameSummary();
            $data['player_1_name'] = get_post_meta($this->game_id, 'player_1', true) ? $this->user->get_player_name(get_post_meta($this->match_id, "knockout_table_type", true), get_post_meta($this->game_id, 'player_1', true)) : '';
            $data['player_2_name'] = get_post_meta($this->game_id, 'player_2', true) ? $this->user->get_player_name(get_post_meta($this->match_id, "knockout_table_type", true), get_post_meta($this->game_id, 'player_2', true)) : '';
        } else {
            $data['all_frames_ended'] = false;
        }

        $this->render_view('rfe_display_frames', $data);
    }



    /**
     * تولید position آرایه برای round1 losers bracket با روش alternate (player-rest تضمینی)
     * - losers رو shuffle اولیه می‌کنه (رندوم).
     * - بعد alternate: player, rest, player, rest... تا rest تموم بشه.
     * - بقیه positionها با باقی players پر می‌شه (no consecutive rest تضمینی).
     * - ولیدیشن: پر بودن، تعداد rest، no duplicate ID (consecutive لازم نیست).
     *
     * @param int $match_id شناسه مسابقه
     * @return array position آرایه ([position => ID یا 'rest']) یا [] اگر fail
     */
    protected function generateLosersRound1Positions(int $match_id): array
    {
        // گام 1: گرفتن ID بازنده‌ها از pool
        $losers_ids = $this->getAllLosersIds($match_id);
        if (empty($losers_ids)) {
            $this->notice->set_notice('empty_losers', 'هیچ بازنده‌ای در pool یافت نشد.', 'warning');
            return [];
        }

        $losers_count = count($losers_ids);
        $losers_values = array_values($losers_ids);  // [154, 200, 300, ...] – فقط IDها

        // گام 2: محاسبه round_size و byes_needed (کپی از JS، با powers array)
        $round_size = $this->getNearestPowerOfTwo($losers_count);
        $byes_needed = $round_size - $losers_count;

        $this->notice->set_notice('power_calc', "تعداد losers: {$losers_count}، positionها: {$round_size} (با {$byes_needed} rest).", 'info');

        // گام 3: shuffle اولیه losers_values (رندوم بودن)
        shuffle($losers_values);  // مثلاً [200, 154, 300, ...]

        // گام 4: ساخت آرایه rest
        $rests = array_fill(0, $byes_needed, 'rest');  // ['rest', 'rest', ...]

        // گام 5: روش alternate تضمینی (player-rest بدون consecutive)
        $shuffled_positions = [];  // آرایه جدید (index عددی)
        $rest_index = 0;  // index rest
        $player_index = 0;  // index player از shuffled losers

        // حلقه alternate: player, rest, player, rest... تا rest تموم بشه
        while ($rest_index < $byes_needed && $player_index < $losers_count) {
            // یک player
            $shuffled_positions[] = $losers_values[$player_index];
            $player_index++;

            // یک rest (اگر مونده)
            if ($rest_index < $byes_needed) {
                $shuffled_positions[] = $rests[$rest_index];
                $rest_index++;
            }
        }

        // گام 6: بقیه positionها رو با باقی players پر کن (تا round_size برسه)
        while (count($shuffled_positions) < $round_size && $player_index < $losers_count) {
            $shuffled_positions[] = $losers_values[$player_index];
            $player_index++;
        }

        // گام 7: اگر هنوز position کمه (نادر، چون محاسبه دقیق)، با rest پر کن
        while (count($shuffled_positions) < $round_size) {
            $shuffled_positions[] = 'rest';
        }

        // گام 8: اختصاص به position 1 تا round_size (کلید عددی)
        $positions = [];
        for ($pos = 1; $pos <= $round_size; $pos++) {
            $positions[$pos] = $shuffled_positions[$pos - 1];  // index 0 به pos 1
        }

        // گام 9: ولیدیشن ساده (پر بودن، تعداد rest، no duplicate – consecutive تضمینی)
        $validation_result = $this->validateLosersRound1PositionsSimple($positions, $losers_values);

        if (!$validation_result[0]) {
            $errors = $validation_result[1];
            foreach ($errors as $error) {
                $this->notice->set_notice('validation_error', $error, 'error');
            }
            return [];
        }

        $this->notice->set_notice('positions_generated', "positionهای round1 losers با روش alternate (player-rest) آماده شد. بدون consecutive rest.", 'success');
        return $positions;  // مثلاً [1 => 200, 2 => 'rest', 3 => 154, 4 => 'rest', 5 => 300]
    }

    /**
     * تابع کمکی: nearest power of 2 (مثل JS، با powers array)
     */
    private function getNearestPowerOfTwo(int $num): int
    {
        $powers = [2, 4, 8, 16, 32, 64, 128, 256];  // مثل JS
        foreach ($powers as $p) {
            if ($p >= $num) {
                return $p;
            }
        }
        return 256;  // حداکثر
    }

    /**
     * ولیدیشن ساده برای losers positions (بدون consecutive check – تضمینی)
     * - چک: تعداد position == round_size، rest_count == byes_needed، no duplicate ID، همه پر.
     */
    private function validateLosersRound1PositionsSimple(array $round1Positions, array $losers_values): array
    {
        $errors = [];
        $losers_count = count($losers_values);
        $nearest_power = $this->getNearestPowerOfTwo($losers_count);
        $available_rest = $nearest_power - $losers_count;

        // 1. بررسی تعداد positionها == nearest_power
        if (count($round1Positions) != $nearest_power) {
            $errors[] = "تعداد positionها نادرست است (" . count($round1Positions) . " به جای {$nearest_power}).";
        }

        // 2. بررسی پر بودن و شمارش rest
        $rest_count = 0;
        ksort($round1Positions);  // مرتب بر اساس position
        foreach ($round1Positions as $pos => $val) {
            if ($val === 'rest') {
                $rest_count++;
            }
            if ($val === '' || $val === null) {
                $errors[] = "جایگاه {$pos} خالی است.";
            }
        }

        if ($available_rest != $rest_count) {
            $errors[] = "تعداد rest نادرست است ({$rest_count} به جای {$available_rest}).";
        }

        // 3. no duplicate ID (rest استثنا)
        $filtered_ids = array_filter($round1Positions, function($val) {
            return $val !== 'rest';
        });
        if (count($filtered_ids) !== count(array_unique($filtered_ids))) {
            $errors[] = "ID بازنده تکراری وجود دارد.";
        }

        // 4. تعداد IDها == losers_count
        if (count($filtered_ids) != $losers_count) {
            $errors[] = "تعداد ID بازنده‌ها نادرست است (" . count($filtered_ids) . " به جای {$losers_count}).";
        }

        return [empty($errors), $errors];  // [true, []] موفق، [false, errors] fail
    }



    /**
     * تابع کمکی: shuffle بدون consecutive rest (PHP version of JS shuffleNoConsecutiveRests)
     * - max_attempts بار shuffle می‌کنه و چک consecutive rest.
     * - اگر موفق، آرایه shuffled برمی‌گردونه؛ وگرنه false.
     *
     * @param array $arr آرایه losers + rest
     * @param string $rest_val مقدار rest ('rest')
     * @param int $max_attempts حداکثر attempt (default 100)
     * @return array|false shuffled آرایه یا false
     */
    private function shuffleNoConsecutiveRests(array $arr, string $rest_val, int $max_attempts = 100): array|false
    {
        for ($attempt = 0; $attempt < $max_attempts; $attempt++) {
            // shuffle کامل (Fisher-Yates)
            for ($i = count($arr) - 1; $i > 0; $i--) {
                $j = rand(0, $i);  // rand() برای PHP (مثل Math.random در JS)
                [$arr[$i], $arr[$j]] = [$arr[$j], $arr[$i]];
            }

            // چک consecutive rest
            $has_consecutive = false;
            for ($k = 0; $k < count($arr) - 1; $k++) {
                if ($arr[$k] === $rest_val && $arr[$k + 1] === $rest_val) {
                    $has_consecutive = true;
                    break;
                }
            }

            if (!$has_consecutive) {
                return $arr;  // موفق، return
            }
        }

        return false;  // بعد max_attempts، fail
    }

    /**
     * ولیدیشن position آرایه losers (مشابه validate_round1_teams، اما برای losers)
     * - $teams: آرایه losers_values (IDها) – مثل $teams در validate.
     * - چک: پر بودن، تعداد rest == byes_needed، no duplicate ID، no consecutive rest.
     *
     * @param array $round1Positions [position => ID یا 'rest']
     * @param array $losers_values آرایه ID losers (از pool)
     * @return array [bool success, array errors]
     */
    private function validateLosersRound1Positions(array $round1Positions, array $losers_values): array
    {
        $errors = [];
        $losers_count = count($losers_values);
        $nearest_power = $this->getNearestPowerOfTwo($losers_count);
        $available_rest = $nearest_power - $losers_count;

        // 1. بررسی پر بودن همه فیلدها (position 1 تا nearest_power)
        $rest_count = 0;
        ksort($round1Positions);  // مرتب بر اساس position
        foreach ($round1Positions as $pos => $teamId) {
            if ($teamId == "rest") {
                $rest_count++;
            }
            if ($teamId == "" || $teamId === null) {
                $this->notice->set_notice("empty_pos_{$pos}", "جایگاه {$pos} خالی است.", 'error');
                $errors[] = "جایگاه {$pos} خالی است. لطفا همه جایگاه‌ها را پر کنید.";
            }
        }

        if ($available_rest != $rest_count) {
            $this->notice->set_notice("rest_check", "در جدول بازندگان فقط {$available_rest} rest مجاز است (فعلی: {$rest_count}).", 'error');
            $errors[] = "تعداد rest نادرست است.";
        }

        if (!empty($errors)) {
            return [false, $errors];
        }

        // 2. بررسی تکراری نبودن IDها (rest استثنا)
        $filtered_ids = array_filter($round1Positions, function($val) {
            return $val !== 'rest';
        });
        if (count($filtered_ids) !== count(array_unique($filtered_ids))) {
            $this->notice->set_notice("duplicate_losers", "ID بازنده تکراری وجود دارد.", 'error');
            $errors[] = "هر ID بازنده فقط می‌تواند در یک جایگاه باشد.";
        }

        // 3. بررسی no consecutive rest
        $prev_rest = false;
        foreach ($round1Positions as $pos => $val) {
            if ($val === 'rest') {
                if ($prev_rest) {
                    $pos_minus = $pos - 1;
                    $this->notice->set_notice("consecutive_rest_{$pos_minus}_{$pos}", "دو rest پشت سر هم در جایگاه‌های {$pos_minus} و {$pos} مجاز نیست.", 'error');
                    $errors[] = "دو rest پشت سر هم مجاز نیستند.";
                    break;
                }
                $prev_rest = true;
            } else {
                $prev_rest = false;
            }
        }

        if (!empty($errors)) {
            return [false, $errors];
        }

        return [true, []];  // موفق
    }


    protected function initGameId()
    {
        $this->game_id = isset($this->inputs['game_id']) ? intval($this->inputs['game_id']) : 0;
    }

    protected function validateGame(): bool
    {
        return $this->game_id && get_post_type($this->game_id) === 'mo_game';
    }

    protected function loadMatchId()
    {
        $this->match_id = get_post_meta($this->game_id, 'match_id', true);
    }

    protected function loadFramesCount()
    {
        if (!$this->match_id) {
            $this->frames_count = 0;
            return;
        }
        $this->frames_count = (int) get_post_meta($this->match_id, 'framesPerGame', true);
        if ($this->frames_count < 1) {
            $this->frames_count = 0;
        }
    }

    /**
     * بارگذاری فریم‌ها و ایجاد فریم‌های لازم در صورت کمبود
     */
    protected function loadOrCreateFrames()
    {
        if ($this->frames_count < 1) {
            $this->frames = [];
            return;
        }

        // گرفتن فریم‌های موجود مرتبط با این بازی
        $args = [
            'post_type' => 'mo_frame',
            'posts_per_page' => -1,
            'meta_query' => [
                [
                    'key' => 'game_id',
                    'value' => $this->game_id,
                    'compare' => '=',
                    'type' => 'NUMERIC',
                ],
            ],
            'orderby' => 'meta_value_num',
            'meta_key' => 'frame_number',
            'order' => 'ASC',
        ];

        $query = new \WP_Query($args);
        $existing_frames = [];

        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                $frame_id = get_the_ID();
                $frame_number = (int) get_post_meta($frame_id, 'frame_number', true);
                $frame_status = get_post_meta($frame_id, 'mo_frame_status', true) ?: 'pending';

                $existing_frames[$frame_number] = [
                    'ID' => $frame_id,
                    'frame_number' => $frame_number,
                    'mo_frame_status' => $frame_status,
                ];
            }
            wp_reset_postdata();
        }

        // ایجاد فریم‌های جدید در صورت کمبود
        for ($i = 1; $i <= $this->frames_count; $i++) {
            if (!isset($existing_frames[$i])) {
                // ایجاد پست فریم جدید
                $post_id = wp_insert_post([
                    'post_title' => "فریم شماره $i بازی شماره {$this->game_id}",
                    'post_type' => 'mo_frame',
                    'post_status' => 'publish',
                    'meta_input' => [
                        'game_id' => $this->game_id,
                        'frame_number' => $i,
                        'mo_frame_status' => 'pending',
                    ],
                ]);

                if (!is_wp_error($post_id) && $post_id) {
                    $existing_frames[$i] = [
                        'ID' => $post_id,
                        'frame_number' => $i,
                        'mo_frame_status' => 'pending',
                    ];
                }
            }
        }

        // مرتب سازی بر اساس شماره فریم
        ksort($existing_frames);

        $this->frames = array_values($existing_frames);
    }

    /**
     * آماده سازی داده‌ها برای نمایش در ویو
     * @return array
     */
    protected function prepareFramesForView(): array
    {
        $player_1_id = get_post_meta($this->game_id, 'player_1', true);
        $player_2_id = get_post_meta($this->game_id, 'player_2', true);

        $player_1_name  = $this->user->get_player_name(get_post_meta($this->match_id,"knockout_table_type",true),$player_1_id);
        $player_2_name = $this->user->get_player_name(get_post_meta($this->match_id,"knockout_table_type",true),$player_2_id);

        $datetime = get_post_meta($this->game_id, 'address', true);
        if (!$datetime) {
            $datetime = 'مشخص نشده';
        }

        $frames_for_view = [];

        foreach ($this->frames as $frame) {
            $status = $frame['mo_frame_status'] ?? 'pending';

            $can_start = ($status !== 'end');

            $frames_for_view[] = [
                'ID' => $frame['ID'],
                'player_1_name' => $player_1_name,
                'player_2_name' => $player_2_name,
                'datetime' => $datetime,
                'status' => $status,
                'status_label' => $this->getStatusLabel($status),
                'start_frame_link' => $can_start ? Helper::route('rfe_judge_game_board') . "&frame_id={$frame['ID']}" : null,
            ];
        }

        return $frames_for_view;
    }

    /**
     * برچسب وضعیت فریم
     */
    protected function getStatusLabel(string $status): string
    {
        switch ($status) {
            case 'end_frame':
                return 'فریم انجام شده است';
            default:
                return 'در انتظار شروع مسابقه';
        }
    }

    /**
     * ریدایرکت به صفحه قبلی یا صفحه اصلی
     */
    protected function redirect_back()
    {
        if (!empty($_SERVER['HTTP_REFERER'])) {
            wp_redirect($_SERVER['HTTP_REFERER']);
        } else {
            wp_redirect(home_url());
        }
        exit;
    }
}
