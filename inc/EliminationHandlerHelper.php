<?php

namespace AsInc;

use App\controller\dashboard;
use App\handler\DoubleEliminationGroupHandler;
use App\handler\DoubleEliminationHandler;
use App\handler\KnockoutHandler;
use App\handler\LeagueHandler;
use App\handler\NewsHandler;

use App\inc\EliminationCalculator;
use App\inc\RoundMatchInputPreparer;
use App\model\mo_frame;
use App\model\mo_game;
use App\model\mo_news;
use App\model\round1MatchesModel;
use App\model\user;

class EliminationHandlerHelper extends dashboard
{
    private const DEFAULT_FRAMES_PER_GAME = 11;

    protected $wpdb ;
    protected $table ;
    public $model;
    public $modelGame;
    public $modelFrame;
    public $prepare;
    public $user;
    public $calculator;

    public function __construct()
    {
        global $wpdb;
        parent::__construct();
        $this->user       = user::get_instance();
        $this->wpdb       = $wpdb;
        $this->table      = $wpdb->prefix . 'round1_matches';
        $this->model      = new round1MatchesModel();
        $this->modelGame  = new mo_game();
        $this->modelFrame = new mo_frame();
        $this->prepare    = new RoundMatchInputPreparer();
        $this->calculator = new EliminationCalculator();
    }

    /**
     * چک کن آیا هر فریمی از این بازی قبلاً end_frame شده؟
     * (یا هر فریمی توی جدول scores امتیاز داره)
     *
     * @return bool true = قبلاً قضاوت شده (فرم سریع نمایش داده نشه)
     */
    public function isGameAlreadyJudged(int $gameId): bool
    {
        // ۱. فریم‌هایی که end_frame شدن
        $endedFrames = get_posts([
            'post_type'      => 'mo_frame',
            'posts_per_page' => 1,
            'post_status'    => 'publish',
            'fields'         => 'ids',
            'meta_query'     => [
                'relation' => 'AND',
                [
                    'key'     => 'game_id',
                    'value'   => $gameId,
                    'compare' => '=',
                    'type'    => 'NUMERIC',
                ],
                [
                    'key'     => 'mo_frame_status',
                    'value'   => 'end_frame',
                    'compare' => '=',
                ],
            ],
        ]);

        if (!empty($endedFrames)) {
            return true;
        }

        // ۲. امتیازهایی که توی جدول scores برای این بازی ثبت شدن
        global $wpdb;

        $frameIds = get_posts([
            'post_type'      => 'mo_frame',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
            'fields'         => 'ids',
            'meta_query'     => [
                [
                    'key'     => 'game_id',
                    'value'   => $gameId,
                    'compare' => '=',
                    'type'    => 'NUMERIC',
                ],
            ],
        ]);

        if (empty($frameIds)) {
            return false;
        }

        $placeholders = implode(',', array_fill(0, count($frameIds), '%d'));
        $count = (int) $wpdb->get_var($wpdb->prepare("
        SELECT COUNT(*) FROM {$wpdb->prefix}scores
        WHERE frame_id IN ($placeholders)
    ", ...$frameIds));

        return $count > 0;
    }

    /**
     * ثبت سریع نتیجه‌ی یک بازی (بدون قضاوت فریم‌به‌فریم)
     *
     * @param int $gameId      شناسه بازی
     * @param int $winsTeam1   تعداد فریم‌های برده تیم ۱
     * @param int $winsTeam2   تعداد فریم‌های برده تیم ۲
     * @return array [bool success, string message]
     */
    public function quickSaveResult(int $gameId, int $winsTeam1, int $winsTeam2): array
    {
        $matchId     = get_post_meta($gameId, 'match_id', true);
        // اگر مقدار مسابقه خالی/نامعتبر باشد، مقدار پیش‌فرض ۱۱ را اعمال
        // و همان لحظه فریم‌های بازی را هم ایجاد می‌کنیم.
        $framesCount = $this->loadFramesCount($matchId);

        if ($framesCount < 1) {
            return [false, 'تعداد فریم‌های بازی مشخص نیست.'];
        }

        // ولیدیشن
        if ($winsTeam1 < 0 || $winsTeam2 < 0) {
            return [false, 'تعداد برد نمی‌تواند منفی باشد.'];
        }

        if (($winsTeam1 + $winsTeam2) > $framesCount) {
            return [false, "مجموع بردها ({$winsTeam1} + {$winsTeam2}) از تعداد کل فریم‌ها ({$framesCount}) بیشتر است."];
        }

        // اگه قبلاً قضاوت شده، اجازه نده
        if ($this->isGameAlreadyJudged($gameId)) {
            return [false, 'این بازی قبلاً قضاوت شده است. امکان ثبت سریع وجود ندارد.'];
        }

        // گرفتن player_1 و player_2
        $player1Id = get_post_meta($gameId, 'player_1', true);
        $player2Id = get_post_meta($gameId, 'player_2', true);

        if (empty($player1Id) || empty($player2Id)) {
            return [false, 'بازیکنان بازی مشخص نیستند.'];
        }

        // نام‌ها
        $knockout_table_type = get_post_meta($matchId, 'knockout_table_type', true);
        $player1Name = $this->user->get_player_name($knockout_table_type, $player1Id);
        $player2Name = $this->user->get_player_name($knockout_table_type, $player2Id);

        // تضمین وجود فریم‌ها؛ ثبت سریع ممکن است اولین ورود به صفحه باشد.
        $this->loadOrCreateFrames($framesCount, $gameId);

        // گرفتن همه‌ی فریم‌های بازی
        $frames = get_posts([
            'post_type'      => 'mo_frame',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
            'orderby'        => 'meta_value_num',
            'meta_key'       => 'frame_number',
            'order'          => 'ASC',
            'meta_query'     => [
                [
                    'key'     => 'game_id',
                    'value'   => $gameId,
                    'compare' => '=',
                    'type'    => 'NUMERIC',
                ],
            ],
        ]);

        if (empty($frames)) {
            return [false, 'فریمی برای این بازی ساخته نشده است.'];
        }

        // فریم‌ها رو از شماره ۱ به بعد مرتب کن
        $framesByNumber = [];
        foreach ($frames as $framePost) {
            $frameNumber = (int) get_post_meta($framePost->ID, 'frame_number', true);
            $framesByNumber[$frameNumber] = $framePost->ID;
        }
        ksort($framesByNumber);

        // ترتیب: اول برد تیم ۱، بعد برد تیم ۲، بعد 0-0
        $frameResults = [];  // [frame_number => ['winner' => 'player1'|'player2'|null, 'score1' => 50|0, 'score2' => 0|50]]

        $frameIdx = 1;
        foreach ($framesByNumber as $frameNumber => $framePostId) {
            if ($frameIdx <= $winsTeam1) {
                $frameResults[$frameNumber] = ['winner' => 'player1', 'score1' => 50, 'score2' => 0];
            } elseif ($frameIdx <= ($winsTeam1 + $winsTeam2)) {
                $frameResults[$frameNumber] = ['winner' => 'player2', 'score1' => 0, 'score2' => 50];
            } else {
                $frameResults[$frameNumber] = ['winner' => null, 'score1' => 0, 'score2' => 0];
            }
            $frameIdx++;
        }

        // ذخیره‌ی هر فریم
        foreach ($frameResults as $frameNumber => $result) {
            $framePostId = $framesByNumber[$frameNumber];

            update_post_meta($framePostId, 'player1_score', $result['score1']);
            update_post_meta($framePostId, 'player2_score', $result['score2']);
            update_post_meta($framePostId, 'mo_frame_status', 'end_frame');

            if ($result['winner'] === 'player1') {
                update_post_meta($framePostId, 'winner_id', $player1Id);
                update_post_meta($framePostId, 'winner_name', $player1Name);
                update_post_meta($framePostId, 'loser_id', $player2Id);
                update_post_meta($framePostId, 'loser_name', $player2Name);
                update_post_meta($framePostId, 'result', 'player1_wins');
            } elseif ($result['winner'] === 'player2') {
                update_post_meta($framePostId, 'winner_id', $player2Id);
                update_post_meta($framePostId, 'winner_name', $player2Name);
                update_post_meta($framePostId, 'loser_id', $player1Id);
                update_post_meta($framePostId, 'loser_name', $player1Name);
                update_post_meta($framePostId, 'result', 'player2_wins');
            } else {
                // 0-0 → مساوی
                update_post_meta($framePostId, 'result', 'draw');
            }
        }

        return [true, 'نتیجه با موفقیت ثبت شد.'];
    }

    /**
     * پردازش فرم ثبت سریع نتیجه (اگه POST اومده باشه)
     * این متد رو توی همه‌ی Handler ها صدا بزن — خودش چک می‌کنه POST اومده یا نه.
     *
     * @param array $inputs   ورودی‌های POST/GET
     * @param int   $gameId   شناسه بازی
     * @param object $notice  آبجکت notice برای ست کردن پیام
     * @return void
     */
    public function handleQuickSaveResult(array $inputs, int $gameId, $notice): void
    {

        if (!isset($inputs['quick_save_result'])) {
            return; // POST نیومده
        }

        $winsTeam1 = (int) ($inputs['wins_team1'] ?? 0);
        $winsTeam2 = (int) ($inputs['wins_team2'] ?? 0);

        $result = $this->quickSaveResult($gameId, $winsTeam1, $winsTeam2);

        if ($result[0]) {
            $notice->set_notice('quick_save_success', $result[1], 'success');
        } else {
            $notice->set_notice('quick_save_error', $result[1], 'error');
        }
    }

    /**
     * ثبت سریع امتیازهای یک فریم از همان صفحه‌ی فریم‌ها.
     * این مسیر فقط متاهای استاندارد فریم را تغییر می‌دهد تا اسکور زنده،
     * جدول حذفی و خلاصه‌ی بازی از همان منبع قبلی داده بخوانند.
     */
    public function handleFrameRowActions(array $inputs, int $gameId, $notice): void
    {
        $action = isset($inputs['frame_row_action']) ? sanitize_key($inputs['frame_row_action']) : '';
        if ($action === '') {
            return;
        }

        $frameId = (int) ($inputs['frame_id'] ?? 0);
        if ($gameId <= 0 || $frameId <= 0 || get_post_type($frameId) !== 'mo_frame'
            || (int) get_post_meta($frameId, 'game_id', true) !== $gameId) {
            $notice->set_notice('frame_row_error', 'شناسه فریم یا بازی معتبر نیست.', 'error');
            return;
        }

        if ($action === 'add_frame') {
            $frameIds = get_posts([
                'post_type'      => 'mo_frame',
                'posts_per_page' => -1,
                'post_status'    => 'publish',
                'fields'         => 'ids',
                'meta_query'     => [[
                    'key'     => 'game_id',
                    'value'   => $gameId,
                    'compare' => '=',
                    'type'    => 'NUMERIC',
                ]],
            ]);
            $maxFrame = 0;
            foreach ($frameIds as $existingFrameId) {
                $maxFrame = max($maxFrame, (int) get_post_meta($existingFrameId, 'frame_number', true));
            }
            $newFrameNumber = $maxFrame + 1;
            $newFrameId = $this->modelFrame->createFrame($gameId, $newFrameNumber, 'pending');
            if (!$newFrameId || is_wp_error($newFrameId)) {
                $notice->set_notice('frame_row_error', 'افزودن فریم انجام نشد.', 'error');
                return;
            }

            $matchId = (int) get_post_meta($gameId, 'match_id', true);
            $currentCount = $this->loadFramesCount($matchId);
            if ($newFrameNumber > $currentCount) {
                update_post_meta($matchId, 'framesPerGame', $newFrameNumber);
            }
            $notice->set_notice('frame_row_success', "فریم شماره {$newFrameNumber} اضافه شد.", 'success');
            return;
        }

        $score1Raw = $inputs['player1_score'] ?? '';
        $score2Raw = $inputs['player2_score'] ?? '';
        if ($score1Raw === '' || $score2Raw === '' || !is_numeric($score1Raw) || !is_numeric($score2Raw)
            || (float) $score1Raw < 0 || (float) $score2Raw < 0) {
            $notice->set_notice('frame_row_error', 'امتیازهای فریم باید عدد صفر یا بزرگ‌تر باشند.', 'error');
            return;
        }

        $score1 = (int) $score1Raw;
        $score2 = (int) $score2Raw;
        update_post_meta($frameId, 'player1_score', $score1);
        update_post_meta($frameId, 'player2_score', $score2);

        $player1Id = (int) get_post_meta($gameId, 'player_1', true);
        $player2Id = (int) get_post_meta($gameId, 'player_2', true);
        $matchId = (int) get_post_meta($gameId, 'match_id', true);
        $type = get_post_meta($matchId, 'knockout_table_type', true);
        $player1Name = $this->user->get_player_name($type, $player1Id);
        $player2Name = $this->user->get_player_name($type, $player2Id);

        if ($action === 'update_score') {
            // نتیجه‌ی قبلی فریم را دست‌کاری نمی‌کنیم؛ فقط امتیاز زنده اصلاح می‌شود.
            try {
                \App\controller\rfe_judge_game_board::push_live_update([
                    'frame_id' => $frameId,
                    'game_id'  => $gameId,
                    'player1_id' => $player1Id,
                    'player2_id' => $player2Id,
                    'player1_score' => $score1,
                    'player2_score' => $score2,
                ], 'save_frame_result');
            } catch (\Throwable $e) {
                error_log('[frame_row_update] live update failed: ' . $e->getMessage());
            }
            $notice->set_notice('frame_row_success', 'امتیاز فریم به‌روزرسانی شد.', 'success');
            return;
        }

        if ($action !== 'end_frame') {
            return;
        }
        if ($score1 === $score2) {
            $notice->set_notice('frame_row_error', 'برای پایان فریم، امتیاز دو بازیکن نباید مساوی باشد.', 'error');
            return;
        }

        $winnerId = $score1 > $score2 ? $player1Id : $player2Id;
        $loserId = $score1 > $score2 ? $player2Id : $player1Id;
        $winnerName = $score1 > $score2 ? $player1Name : $player2Name;
        $loserName = $score1 > $score2 ? $player2Name : $player1Name;
        update_post_meta($frameId, 'winner_id', $winnerId);
        update_post_meta($frameId, 'winner_name', $winnerName);
        update_post_meta($frameId, 'loser_id', $loserId);
        update_post_meta($frameId, 'loser_name', $loserName);
        update_post_meta($frameId, 'result', $score1 > $score2 ? 'player1_wins' : 'player2_wins');
        update_post_meta($frameId, 'mo_frame_status', 'end_frame');
        try {
            \App\controller\rfe_judge_game_board::push_live_update([
                'frame_id' => $frameId,
                'game_id'  => $gameId,
                'winner_id' => $winnerId,
                'loser_id'  => $loserId,
                'player1_id' => $player1Id,
                'player2_id' => $player2Id,
                'result'    => $score1 > $score2 ? 'player1_wins' : 'player2_wins',
                'player1_score' => $score1,
                'player2_score' => $score2,
            ], 'end_frame');
        } catch (\Throwable $e) {
            error_log('[frame_row_end] live update failed: ' . $e->getMessage());
        }
        $notice->set_notice('frame_row_success', 'فریم با موفقیت پایان یافت.', 'success');
    }

    public function resolve_handler($type, $inputs)
    {
        $type = $this->normalizeHandlerType($type, $inputs);

        if ($type === '') {
            // رکوردهای قدیمی ممکن است متای نوع جدول نداشته باشند؛
            // برای جلوگیری از Fatal Error، Handler عمومی بازی را باز می‌کنیم.
            $type = 'Knockout';
        }

        return match ($type) {
            'Knockout'               => new KnockoutHandler($this->table, $type, $inputs),
            'doubleElimination'      => new DoubleEliminationHandler($this->table, $type, $inputs),
            'doubleEliminationGroup' => new DoubleEliminationGroupHandler($this->table, $type, $inputs),
            'league', 'leagueTeam'   => new LeagueHandler($this->table, $type, $inputs),
            default                  => new KnockoutHandler($this->table, 'Knockout', $inputs),
        };
    }

    /**
     * بعضی بازی‌های قدیمی متای نوع جدول ناقص دارند و get_match_table_type مقدار false می‌دهد.
     * نوع را از خود بازی و سپس از مسابقه استخراج می‌کنیم تا صفحه فریم Fatal Error ندهد.
     */
    private function normalizeHandlerType($type, array $inputs): string
    {
        $aliases = [
            'single' => 'Knockout',
            'singleElimination' => 'Knockout',
            'knockout' => 'Knockout',
            'Knockout' => 'Knockout',
            'double' => 'doubleElimination',
            'duble' => 'doubleElimination',
            'doubleElimination' => 'doubleElimination',
            'doubleEliminationGroup' => 'doubleEliminationGroup',
            'league' => 'league',
            'leagueTeam' => 'leagueTeam',
            'teamEvent' => 'Knockout',
        ];

        $candidate = is_string($type) ? trim($type) : '';
        if ($candidate !== '' && isset($aliases[$candidate])) {
            return $aliases[$candidate];
        }

        $gameId = (int) ($inputs['game_id'] ?? 0);
        $matchId = $gameId ? (int) get_post_meta($gameId, 'match_id', true) : 0;
        $matchType = $matchId ? get_post_meta($matchId, 'knockout_table_type', true) : '';
        if (is_string($matchType) && isset($aliases[$matchType])) {
            return $aliases[$matchType];
        }

        $gameTableType = $gameId ? get_post_meta($gameId, 'table_type', true) : '';
        if (in_array($gameTableType, ['winner', 'loser', 'final'], true)) {
            return 'Knockout';
        }

        return '';
    }
    public function validate_final_winner_btn($game_id)
    {
        $winner_id_saved      = get_post_meta($game_id, 'final_winner_id', true);
        $notice               = [];
        if(
            $winner_id_saved != false AND
            $winner_id_saved != "" AND
            $winner_id_saved != 0 AND
            $winner_id_saved != "0" AND
            $winner_id_saved != null AND
            $winner_id_saved != "null"
        ){
            $notice['msg']  = "نتیجه این بازی قبلا ثبت شده است ";
            $notice['name'] = "compeleted";
            $notice['type'] = "error";
            $this->notice->set_notice($notice['name'], $notice['msg'], $notice['type']);
            return false ;
        }
        return true ;
    }

    /**
     * اعلام برنده نهایی بازی (با POST)
     */
    public function declareFinalWinner($winner_choice, $player1_id, $player2_id, $match_id, $knockout_table_type,$table_type,$game_id)
    {
        //rfe_display_frames
        $player1_name = $this->user->get_player_name($knockout_table_type, $player1_id);
        $player2_name = $this->user->get_player_name($knockout_table_type, $player2_id);

        $winner_id = ($winner_choice == 'player1') ? $player1_id : $player2_id;
        $loser_id = ($winner_choice == 'player1') ? $player2_id : $player1_id;
        $winner_name = ($winner_choice == 'player1') ? $player1_name : $player2_name;
        $loser_name = ($winner_choice == 'player1') ? $player2_name : $player1_name;

        if ($winner_choice == 'player1') {
            update_post_meta($game_id, 'final_winner_id', $player1_id);
            update_post_meta($game_id, 'final_winner_name', $player1_name);
            update_post_meta($game_id, 'final_loser_id', $player2_id);
            update_post_meta($game_id, 'final_loser_name', $player2_name);
        } elseif ($winner_choice == 'player2') {
            update_post_meta($game_id, 'final_winner_id', $player2_id);
            update_post_meta($game_id, 'final_winner_name', $player2_name);
            update_post_meta($game_id, 'final_loser_id', $player1_id);
            update_post_meta($game_id, 'final_loser_name', $player1_name);
        }

        update_post_meta($game_id, 'mo_game_status', 'mo_end');
        update_post_meta($game_id, 'table_type', $table_type);

        $this->notice->set_notice('success', 'برنده نهایی با موفقیت ثبت شد.', 'success');

        // ADDED FOR DOUBLE: برگرداندن هر دو ID برای مدیریت losers
        return [
            'winner_id'   => $winner_id,
            'loser_id'    => $loser_id,
            'winner_name' => $winner_name,
            'loser_name'  => $loser_name
        ];
    }

    public function getCurrentRoundForPlayerOrTeam(
        int $matchId,
        ?int $teamId = null,
        ?int $playerId = null,
        bool $checkIfComplete = false,
        string $table_type = 'winner'
    ): array
    {
//        $prepare         = $this->prepare->prepareData([
//            'matchId'    => $matchId,
//            'table_type' => $table_type,
//            'teamId'     => $teamId,
//            'playerId'   => $playerId
//        ]);
        // کوئری برای MAX(round_number)
//        $currentRound = $this->model->getMaxRoundNumber($prepare['whereConditions'], $prepare['params']);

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
        if ($currentRound == 0)
        {
            // اگر هیچ راند مرتبطی نباشه
            $playerDesc = ($teamId ? "تیم ID {$teamId}" : ($playerId ? "بازیکن ID {$playerId}" : "بازیکن/تیم"));
            $notice['msg'] =  "هیچ راندی برای {$playerDesc} در مسابقه {$matchId} یافت نشد.";
            $notice['name'] = 'no_round_for_player';
            $notice['type'] = 'warning';
            $this->notice->set_notice($notice['name'],$notice['msg'],$notice['type']);
            return [
                'current_round'      => 0,
                'is_complete'        => false,
                'expected_positions' => 0,
                'actual_positions'   => 0
            ];
        }

        $result = [
            'current_round'          => $currentRound,
            'is_complete'            => true, // پیش‌فرض
            'expected_positions'     => 0,
            'actual_positions'       => 0
        ];

        if ($checkIfComplete) {

            $totalRounds       = $this->getTotalRoundsForBracket($matchId, $table_type);
            // محاسبه تعداد جایگاه‌های مورد انتظار در راند اول (برای محاسبه کل ساختار)
//            $prepare           = $this->prepare->prepareData([
//                'matchId'      => $matchId,
//                'round_number' => 1
//
//            ]);
//            $firstRoundParticipants = $this->model->countByConditions($prepare['whereConditions'], $prepare['params']);

            $firstRoundCount = $wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(*) FROM $table WHERE match_id = %d AND round_number = 1",
                $matchId
            ));
            if ($firstRoundCount > 0) {
                // محاسبه تعداد کل راند‌ها

                $count = $this->calculator->calculateGamesByParticipants($firstRoundCount);

                // تعداد جایگاه‌های مورد انتظار در راند فعلی = ceil(راند_اول / 2^(current_round-1))
                // اما برای یک بازیکن/تیم خاص، expected معمولاً 1 هست (چون هر کدوم فقط یک رکورد دارن)
                // پس expected=1 (رکورد باید وجود داشته باشه)
                $expectedPositions            = 1; // برای بازیکن/تیم خاص، انتظار یک رکورد در راند آخر

                // تعداد رکوردهای واقعی مرتبط با بازیکن/تیم در راند فعلی
//                $prepare                      = $this->prepare->prepareData([
//                    'matchId'                 => $matchId,
//                    'teamId'                  => $teamId,
//                    'playerId'                => $playerId,
//                    'round_number'            => $currentRound
//                ]);
//                $actualPositions              = $this->model->countByConditions($prepare['whereConditions'],$prepare['params']);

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
                $result['actual_positions']   = (int) $actualPositions;
                $result['is_complete']        = ($actualPositions >= $expectedPositions); // باید حداقل 1 رکورد باشه
            }
        }

        if ($checkIfComplete && !$result['is_complete']) {
            $playerDesc       = ($teamId ? "تیم ID {$teamId}" : ($playerId ? "بازیکن ID {$playerId}" : "بازیکن/تیم"));
            $notice['name']   = 'round_incomplete_for_player';
            $notice['msg']    = "راند {$currentRound} برای {$playerDesc} کامل نیست (وجود: {$result['actual_positions']}/1).";
            $notice['type']   = 'warning';
            $this->notice->set_notice($notice['name'],$notice['msg'],$notice['type']);
        }

        return $result;
    }

    // ADDED FOR DOUBLE: تابع کوچک برای محاسبه total rounds بر اساس bracket (winners یا losers)
    public function getTotalRoundsForBracket(int $matchId, string $table_type = 'winner'): int
    {
        // شمارش راند اول برای bracket مربوطه
//        $prepare         = $this->prepare->prepareData([
//            'matchId'    => $matchId,
//            'table_type' => $table_type
//        ]);
//        $firstRoundCount = $this->model->countByConditions($prepare['whereConditions'], $prepare['params']);
        global $wpdb;
        $table = $wpdb->prefix . 'round1_matches';

        // شمارش راند اول برای bracket مربوطه
        $firstRoundCount = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table WHERE match_id = %d AND round_number = 1 AND table_type = %s",
            $matchId,
            $table_type
        ));
        $rounds          = $this->calculator->calculateTotalRounds($firstRoundCount,$table_type);
        return $rounds;
    }

    public function get_total_round($match_id,$table_type="winner"){
        // محاسبه total_rounds برای چک راند آخر
//        $prepare         = $this->prepare->prepareData([
//            'matchId'    => $match_id,
//            'table_type' => $table_type
//        ]);
//        $firstRoundCount = $this->model->countByConditions($prepare['whereConditions'],$prepare['params']);
        global $wpdb;
        $table = $wpdb->prefix . 'round1_matches';
        $firstRoundCount = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table WHERE match_id = %d AND table_type = %s AND round_number = 1",
            $match_id,
            $table_type
        ));
        $totalRounds     = $this->calculator->calculateTotalRoundsWithFirstRoundCount($firstRoundCount);

        return $totalRounds ;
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
        //rfe_display_frames
        if (!$matchId || $roundNumber < 1 || ($winnerPlayerId === null && $winnerTeamId === null)) {
            $this->notice->set_notice('invalid_check_data', 'داده‌های چک duplicate ناقص است (matchId, roundNumber, playerId/teamId).', 'error');
            return false;
        }
        $prepareData       = [
            'matchId'      => $matchId,
            'round_number' => $roundNumber,
            'table_type'   => $table_type
        ];

        // ساخت شرط WHERE برای player_id و/یا team_id
        if ($winnerPlayerId !== null) {
            $prepareData['playerId'] = $winnerPlayerId;
        }
        if ($winnerTeamId !== null) {
            $prepareData['teamId'] = $winnerTeamId;
        }
        $prepare           = $this->prepare->prepareData($prepareData);
        // کوئری برای COUNT رکوردهای موجود
        $existing              = $this->model->countByConditions($prepare['whereConditions'],$prepare['params']);

        if ($existing > 0) {
            $playerDesc        = ($winnerPlayerId ? "بازیکن ID {$winnerPlayerId}" : ($winnerTeamId ? "تیم ID {$winnerTeamId}" : "بازیکن/تیم"));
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

        $nextRoundNumber   = $currentRoundNumber + 1;
        $positionNextRound = $this->calculator->positionNextRound($pos1,$pos2);

        global $wpdb;
        $table = $wpdb->prefix . 'round1_matches';

        // بررسی اینکه آیا رکوردی برای این جایگاه از قبل ساخته شده است یا خیر
        $existing_row = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM $table WHERE match_id = %d AND round_number = %d AND position = %d AND table_type = %s",
            $matchId, $nextRoundNumber, $positionNextRound, $table_type
        ), ARRAY_A);

        if ($existing_row) {
            // اگر جایگاه واقعاً پر شده بود، خطا بده
            if (!empty($existing_row['player_id']) || !empty($existing_row['team_id'])) {
                $this->notice->set_notice(
                    'position_occupied',
                    "جایگاه {$positionNextRound} در راند {$nextRoundNumber} قبلاً پر شده است.",
                    'error'
                );
                return false;
            }

            // اگر جایگاه خالی بود (Placeholder)، برنده را در همان رکورد آپدیت کن
            $this->model->update($existing_row['id'], [
                'team_id' => $winnerTeamId,
                'player_id' => $winnerPlayerId,
                'match_type' => $matchType,
            ]);
            $insertedId = $existing_row['id'];
        } else {
            // بررسی تکراری نبودن
            $checkNoDuplicateInRound = $this->checkNoDuplicateInRound($matchId, $nextRoundNumber, $winnerPlayerId, $winnerTeamId, $table_type);
            if (!$checkNoDuplicateInRound) {
                return false;
            }

            // درج رکورد جدید
            $insertData = [
                'match_id' => $matchId,
                'round_number' => $nextRoundNumber,
                'position' => $positionNextRound,
                'team_id' => $winnerTeamId,
                'player_id' => $winnerPlayerId,
                'match_type' => $matchType,
                'game_id' => null,
                'table_type' => $table_type,
            ];
            $insertedId = $this->model->insert($insertData);
        }

        if (!$insertedId) {
            $this->notice->set_notice('db_error', "خطا در ذخیره برنده در راند {$nextRoundNumber}، جایگاه {$positionNextRound}.", 'error');
            return false;
        }

        $this->notice->set_notice('winner_saved', "تیم برنده با موفقیت در راند {$nextRoundNumber}، جایگاه {$positionNextRound} ذخیره شد.", 'success');

        return array(
            "result" => true ,
            "next_pos" => $positionNextRound
        );
    }

    public function announceTournamentChampion(int $match_id, int $final_winner_id, string $knockout_table_type)
    {
        $champion_name = $this->user->get_player_name($knockout_table_type, $final_winner_id);
        update_post_meta($match_id, 'tournament_champion_id', $final_winner_id);
        update_post_meta($match_id, 'tournament_champion_name', $champion_name);
        update_post_meta($match_id, 'mo_match_status', 'end_match');

        $handler = new NewsHandler();
        $action = mo_news::ACTIONS[mo_news::ACT_TOURNAMENT_CHAMPION];
        $dataNews = [
            'match_id'                 => $match_id,
            'tournament_champion_name' => $champion_name,
            'tournament_champion_id'   => $final_winner_id,
        ];
        $handler->handle($action,$dataNews);

        $handler = new NewsHandler();
        $action = mo_news::ACTIONS[mo_news::ACT_RANKING];
        $dataNews = [
            'match_id'                 => $match_id,
        ];
        $handler->handle($action,$dataNews);

        $this->notice->set_notice('champion_announced', "قهرمان مسابقه: {$champion_name} ! تورنمنت با موفقیت به پایان رسید.", 'success');
    }

    private function validateGameInput($game_id,$winner_id,$round_number,$position,$match_id): bool
    {
        if (!$game_id || !$winner_id || $round_number < 1 || $position < 1) {
            $this->notice->set_notice('invalid_input', 'داده‌های ورودی (game_id, winner_id, round_number, position) نامعتبر است.', 'error');
            return false;
        }

        // استخراج match_id از متای game_id
        if (!$match_id) {
            $this->notice->set_notice('no_match_id', 'شناسه مسابقه برای بازی یافت نشد.', 'error');
            return false;
        }

        return true;
    }

    private function resolveBracketPosition($position,$table_type,$round_record) : array
    {
        // تعیین سمت بر اساس پوزیشن: فرد = player_1, زوج = player_2 (بدون تغییر)
        $result                            = [];
        $is_odd_position                   = ($position % 2 == 1);
        $result['is_odd_position']         = $is_odd_position;
        $result['target_player_key']       = $is_odd_position ? 'player_1' : 'player_2';
        $result['target_position_key']     = $is_odd_position ? 'position_1' : 'position_2';
        $result['opposite_player_key']     = $is_odd_position ? 'player_2' : 'player_1';
        $result['opposite_position_key']   = $is_odd_position ? 'position_2' : 'position_1';
        // محاسبه position مقابل بر اساس منطق: odd → بزرگتر (position +1), even → کوچکتر (position -1)
        $result['opposite_position_value'] = $is_odd_position ? ($position + 1) : ($position - 1);

        // MODIFIED FOR DOUBLE: bracket_origin بر اساس table_type (اگر round_record table_type نداشته باشه، از پارامتر استفاده کن)
        $result['bracket_origin'] = isset($round_record['table_type']) ? $round_record['table_type'] : $table_type;
        $result['target_origin_key'] = $result['target_player_key'] . '_bracket_origin';
        $result['opposite_origin_key'] = $result['opposite_player_key'] . '_bracket_origin';
        return $result;
    }

    private function updateGamePost($target_game_id,$bracketPosition,$data)
    {
        $target_player_id = get_post_meta($target_game_id, $bracketPosition['target_player_key'], true);
        $target_position = get_post_meta($target_game_id, $bracketPosition['target_position_key'], true);
        $opposite_position = get_post_meta($target_game_id, $bracketPosition['opposite_position_key'], true);

        if (!empty($target_player_id)) {
            $this->notice->set_notice('position_occupied', "جایگاه {$bracketPosition['target_player_key']} در بازی {$target_game_id} قبلاً پر شده است.", 'error');
            return false;
        }

        // آپدیت متاها (بدون تغییر)
        update_post_meta($target_game_id, $bracketPosition['target_player_key'], $data['winner_id']);
        update_post_meta($target_game_id, $bracketPosition['target_position_key'], $data['position']);
        update_post_meta($target_game_id, 'round_number', $data['round_number']); // اطمینان از ست بودن
        update_post_meta($target_game_id, 'table_type', $data['table_type']); // اطمینان از ست بودن

        // آپدیت position مقابل اگر قبلاً ست نشده باشد (با مقدار محاسبه‌شده: بزرگتر یا کوچکتر)
        if ((new \AsInc\form_validate())->is_empty($opposite_position)) {
            update_post_meta($target_game_id, $bracketPosition['opposite_position_key'], $bracketPosition['opposite_position_value']);
        }

        // MODIFIED FOR DOUBLE: ست bracket_origin برای target player
        update_post_meta($target_game_id, $bracketPosition['target_origin_key'], $bracketPosition['bracket_origin']);

        // اگر opposite خالی باشه، origin پیش‌فرض ست کن (مثل 'unknown' یا 'bye')
        $opposite_origin = get_post_meta($target_game_id, $bracketPosition['opposite_origin_key'], true);
        if ((new \AsInc\form_validate())->is_empty($opposite_origin)) {
            // update_post_meta($target_game_id, $opposite_origin_key, 'unknown'); // یا 'bye' برای بای‌ها
        }

        $this->notice->set_notice('game_updated', "بازی موجود در راند {$data['round_number']}، جایگاه {$data['position']} در {$data['table_type']} bracket با برنده آپدیت شد ({$bracketPosition['target_player_key']}).", 'success');
        return true;
    }

    private function createGamePost($is_final,$bracketPosition,$dataPrepare)
    {
        // بازی وجود ندارد: ایجاد پست mo_game جدید، فقط سمت مربوطه ست شود (بدون تغییر)
        $framesPerGame = (int) get_post_meta($dataPrepare['matchId'], 'framesPerGame', true);
        if ($framesPerGame < 1) {
            $framesPerGame = self::DEFAULT_FRAMES_PER_GAME;
            update_post_meta($dataPrepare['matchId'], 'framesPerGame', $framesPerGame);
        }

        $new_game_data = [
            'post_title' => "بازی راند {$dataPrepare['round_number']} - جایگاه {$dataPrepare['position']} مسابقه {$dataPrepare['match_id']}",
            'post_type' => 'mo_game',
            'post_status' => 'publish',
            'meta_input' => [
                'match_id' => $dataPrepare['matchId'],
                $bracketPosition['target_player_key'] => $dataPrepare['winner_id'],
                $bracketPosition['target_position_key'] => $dataPrepare['position'],
                $bracketPosition['opposite_player_key'] => '', // خالی
                $bracketPosition['opposite_position_key'] => $bracketPosition['opposite_position_value'], // ست کردن position مقابل
                'round_number' => $dataPrepare['round_number'],
                'mo_game_status' => 'pending',
                // کپی framesPerGame از match_id
                'framesPerGame' => $framesPerGame,
                // MODIFIED FOR DOUBLE: ست bracket_origin
                $bracketPosition['target_origin_key'] => $bracketPosition['bracket_origin'],
                $bracketPosition['opposite_origin_key'] => 'unknown', // پیش‌فرض برای مقابل
                'table_type' => $dataPrepare['table_type'],
            ],
        ];

        // MODIFIED FOR DOUBLE: اگر فینال باشه، meta فینال اضافه کن
        if ($is_final) {
            $final_meta_key = ($dataPrepare['table_type'] === 'loser' && $dataPrepare['round_number'] > $this->get_total_round($dataPrepare['match_id'])) ? 'is_grand_final' : 'is_double_final';
            $new_game_data['meta_input'][$final_meta_key] = 'true';
        }

        $new_game_id = wp_insert_post($new_game_data);
        if (is_wp_error($new_game_id)) {
            $this->notice->set_notice('post_create_error', 'خطا در ایجاد پست بازی جدید.', 'error');
            return [
                'status'         => false
            ];
        }

        $target_game_id = $new_game_id;
        $this->notice->set_notice('game_created', "بازی جدید در راند {$dataPrepare['round_number']}، جایگاه {$dataPrepare['position']} در {$dataPrepare['table_type']} bracket ایجاد شد ({$bracketPosition['target_player_key']} = برنده).", 'success');
        return [
            'status'         => true,
            'target_game_id' => $target_game_id
        ];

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
        string $knockout_table_type,
        bool $is_player,
        bool $is_team,
        string $table_type = 'winner',
        bool $is_final = false
    ): bool|int
    {
        global $wpdb;
        $table = $wpdb->prefix . 'round1_matches';
        $match_id = get_post_meta($game_id, 'match_id', true);
        /* ---------- Validation ---------- */
        $isGameInputValid    = $this->validateGameInput($game_id,$winner_id,$round_number,$position,$match_id);
        if (!$isGameInputValid) return false;
        /* ---------- End Validation ---------- */


        // بررسی وجود رکورد در round1_matches برای match_id, round_number, position (برای تأیید و دریافت player_id/team_id)
        $dataPrepare       = [
            'matchId'      => $match_id,
            'match_id'      => $match_id,
            'round_number' => $round_number,
            'position'     => $position,
            'table_type'   => $table_type  // MODIFIED FOR DOUBLE: table_type رو در کوئری اضافه کن
        ];
//        $prepare           =  $this->prepare->prepareData($dataPrepare);

//        $round_record = $this->model->findOneBy($prepare['whereConditions'], $prepare['params']);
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


        //***leila =>$is_team $is_player را باید ب عنوان ورودی ب تابع بدیم.
        // تشخیص نوع جدول برای player_id/team_id (بدون تغییر)
//        $knockout_table_type = get_post_meta($match_id, 'knockout_table_type', true);
//        $is_player = in_array($knockout_table_type, ['doubleElimination', 'Knockout' , 'doubleEliminationGroup']);
//        $is_team = ($knockout_table_type === 'teamEvent');

        // MODIFIED FOR DOUBLE: چک duplicate position در bracket مربوطه (با table_type)

//        $existing_pos_check = $this->model->countByConditions($prepare['whereConditions'],$prepare['params']);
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
//        $meta_query        = $this->prepare->buildMetaQuery($dataPrepare);

//        $target_game_id  = $this->modelGame->findOneByMeta($meta_query);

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
        $bracketPosition = $this->resolveBracketPosition($position,$table_type,$round_record);

        $dataPrepare['winner_id'] = $winner_id;
        if ($target_game_id > 0) {
            // بازی وجود دارد: آپدیت سمت مربوطه اگر خالی باشد (بدون تغییر)
            $check  = $this->updateGamePost($target_game_id,$bracketPosition,$dataPrepare);
            if (!$check) return false;
        } else {
            // بازی وجود ندارد: ایجاد پست mo_game جدید، فقط سمت مربوطه ست شود (بدون تغییر)
            $resultCreate = $this->createGamePost($is_final,$bracketPosition,$dataPrepare);
            if (!$resultCreate['status']) return false;
            $target_game_id = $resultCreate['target_game_id'];
        }
        unset($dataPrepare['winner_id']);
        // MODIFIED FOR DOUBLE: آپدیت round_record با game_id جدید (اگر لازم)
        $this->model->update($round_record['id'], ['game_id' => $target_game_id]);
        return $target_game_id;
    }

    public function redirect_back()
    {
        if (!empty($_SERVER['HTTP_REFERER'])) {
            wp_redirect($_SERVER['HTTP_REFERER']);
        } else {
            wp_redirect(home_url());
        }
        exit;
    }

    public function initGameId($inputs)
    {
        return isset($inputs['game_id']) ? intval($inputs['game_id']) : 0;
    }

    public function loadFramesCount($match_id)
    {
        if (!$match_id) {
            return self::DEFAULT_FRAMES_PER_GAME;
        }

        $raw_frames_count = get_post_meta($match_id, 'framesPerGame', true);
        $frames_count = filter_var($raw_frames_count, FILTER_VALIDATE_INT);
        if ($frames_count === false || $frames_count < 1) {
            $frames_count = self::DEFAULT_FRAMES_PER_GAME;
            // خودترمیمی مسابقات قدیمی یا داده‌های ناقص
            update_post_meta($match_id, 'framesPerGame', $frames_count);
        }
        return $frames_count;
    }

    /**
     * بارگذاری فریم‌ها و ایجاد فریم‌های لازم در صورت کمبود
     */
    public function loadOrCreateFrames($frames_count,$game_id)
    {
        if ($frames_count < 1) {
            $frames = [];
            return $frames;
        }

//        $meta_query = $this->prepare->buildMetaQuery([
//            'game_id' => $game_id
//        ]);
//        // گرفتن فریم‌های موجود مرتبط با این بازی
//        $existing_frames = $this->modelFrame->getFramesByMeta($meta_query);

        $args = [
            'post_type' => 'mo_frame',
            'posts_per_page' => -1,
            'meta_query' => [
                [
                    'key' => 'game_id',
                    'value' => $game_id,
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
        for ($i = 1; $i <= $frames_count; $i++) {
            if (!isset($existing_frames[$i])) {
                // ایجاد پست فریم جدید
                $post_id = $this->modelFrame->createFrame($game_id,$i,'pending');

                if (!is_wp_error($post_id) && $post_id) {
                    $existing_frames[$i] = [
                        'ID'              => $post_id,
                        'frame_number'    => $i,
                        'mo_frame_status' => 'pending',
                    ];
                }
            }
        }

        // مرتب سازی بر اساس شماره فریم
        ksort($existing_frames);

        $frames = array_values($existing_frames);
        return $frames;
    }

    /**
     * آماده سازی داده‌ها برای نمایش در ویو
     * @return array
     */
    public function prepareFramesForView($game_id, $match_id, $frames): array
    {
        $player_1_id     = get_post_meta($game_id, 'player_1', true);
        $player_2_id     = get_post_meta($game_id, 'player_2', true);

        $player_1_name   = $this->user->get_player_name(get_post_meta($match_id,"knockout_table_type",true),$player_1_id);
        $player_2_name   = $this->user->get_player_name(get_post_meta($match_id,"knockout_table_type",true),$player_2_id);

        $datetime        = get_post_meta($game_id, 'address', true);
        if (!$datetime) {
            $datetime    = 'مشخص نشده';
        }

        $frames_for_view = [];

        foreach ($frames as $frame) {
            $status                = $frame['mo_frame_status'] ?? 'pending';
            $can_start             = ($status !== 'end');

            $frames_for_view[]     = [
                'ID'               => $frame['ID'],
                'frame_number'     => (int) ($frame['frame_number'] ?? 0),
                'player_1_name'    => $player_1_name,
                'player_2_name'    => $player_2_name,
                'player1_score'   => (int) get_post_meta($frame['ID'], 'player1_score', true),
                'player2_score'   => (int) get_post_meta($frame['ID'], 'player2_score', true),
                'datetime'         => $datetime,
                'status'           => $status,
                'status_label'     => $this->getStatusLabel($status),
                'start_frame_link' => $can_start ? Helper::route('rfe_judge_game_board') . "&frame_id={$frame['ID']}" : null,
            ];
        }

        return $frames_for_view;
    }

    /**
     * برچسب وضعیت فریم
     */
    private function getStatusLabel(string $status): string
    {
        switch ($status) {
            case 'end_frame':
                return 'فریم انجام شده است';
            default:
                return 'در انتظار شروع مسابقه';
        }
    }

    /**
     * چک کردن اینکه همه فریم‌ها end_frame هستن یا نه
     * @return bool
     */
    public function checkAllFramesEnded($frames): bool
    {
        if (empty($frames)) {
            return false;
        }

        foreach ($frames as $frame) {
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
    public function prepareGameSummary($game_id,$frames): array
    {
        global $wpdb;
        $summary = [
            'frames'             => [],
            'player1_wins_count' => 0,
            'player2_wins_count' => 0,
            'player1_id'         => get_post_meta($game_id, 'player_1', true),
            'player2_id'         => get_post_meta($game_id, 'player_2', true),
        ];

        $table_name = $wpdb->prefix . 'scores';

        foreach ($frames as $frame) {
            $frame_id = $frame['ID'];
            $frame_number = $frame['frame_number'];

            // امتیازات از متا
            $player1_score = (int) get_post_meta($frame_id, 'player1_score', true);
            $player2_score = (int) get_post_meta($frame_id, 'player2_score', true);
            $result        = get_post_meta($frame_id, 'result', true);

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
    //**



    public function getPlayerQueryFiltersByMatchRound($matchId,$currentRound,$teamId = null,$playerId = null)
    {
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

        return [
            'params'     => $playerParams,
            'conditions' => $playerWhereConditions
        ];
    }


    public function showNotification(array $result)
    {
        if (isset($result['notice']))
        {
            $notice = $result['notice'];
            $this->notice->set_notice($notice['name'], $notice['msg'], $notice['type']);
        }
    }

    // ADDED: تابع جدید برای ذخیره loser در pool (به جای saveLoserToLosersBracket)
    public function saveLoserToPool(int $match_id, int $loser_id, string $knockout_table_type, int $current_round_number): bool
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

    /**
     * گرفتن ID برنده براکت winners (player/team) برای مسابقه
     * - رکورد آخر winners (max round, position=1) رو چک می‌کنه.
     * - اگر game_id و final_winner_id ست شده، ID برنده رو برمی‌گردونه.
     * - null اگر winners کامل نشده یا برنده مشخص نیست.
     *
     * @param int $match_id شناسه مسابقه
     * @return int|null ID برنده (player_id یا team_id) یا null
     */
    public function getWinnersBracketWinner(int $match_id): ?int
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
}
