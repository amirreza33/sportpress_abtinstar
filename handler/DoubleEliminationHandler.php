<?php
namespace App\handler;

use App\controller\dashboard;
use App\inc\OrgEliminationTableHelper;
use App\inc\SMS;
use App\model\mo_game;
use App\model\mo_match;
use AsInc\EliminationHandlerHelper;
use AsInc\Helper;

class DoubleEliminationHandler extends dashboard implements RfeDisplayFramesHandlerInterface
{
    public $table  = '';
    public $type   = '';
    public $inputs = [];
    public $game_id;
    public $sms;
    public $helper;            // EliminationHandlerHelper (عمومی)
    public $orgHelper;         // OrgEliminationTableHelper (مخصوص جدول)
    public $match_id;
    public $matchModel;
    public $gameModel;
    public $frames_count;
    public $frames = [];

    public function __construct(string $table, string $type, array $inputs)
    {
        parent::__construct();
        $this->type       = $type;
        $this->table      = $table;
        $this->inputs     = $inputs;
        $this->game_id    = $inputs['game_id'] ?? 0;
        $this->sms        = new SMS();
        $this->helper     = new EliminationHandlerHelper();
        $this->orgHelper  = new OrgEliminationTableHelper();
        $this->matchModel = new mo_match();
        $this->gameModel  = new mo_game();
    }

    public function handle(): void
    {


        // --- شروع بررسی اکتیو بودن براکت ---
        $match_id  = get_post_meta($this->game_id, 'match_id', true);
        $table_type = get_post_meta($this->game_id, 'table_type', true) ?: "winner";





        if (isset($this->inputs['final_winner'])) {
            $this->processGameResult();
        }

        $this->helper->handleFrameRowActions($this->inputs, (int) $this->game_id, $this->notice);
        $this->helper->handleQuickSaveResult($this->inputs, $this->game_id, $this->notice);

        $this->game_id = $this->helper->initGameId($this->inputs);
        if (!$this->gameModel->validateGame($this->game_id)) {
            $this->notice->set_notice('error', 'بازی نامعتبر است.', 'error');
            $this->helper->redirect_back();
            exit;
        }

        $this->match_id     = $this->matchModel->getMetaValue($this->game_id, 'match_id');
        $this->frames_count = $this->helper->loadFramesCount($this->match_id);
        $this->frames       = $this->helper->loadOrCreateFrames($this->frames_count, $this->game_id);

        $data = [
            'frames'         => $this->helper->prepareFramesForView($this->game_id, $this->match_id, $this->frames),
            'display_notice' => $this->notice->show_notices_bootrtrap($this->notice),
            'user_name'      => $this->user->get_current_user_display_name(),
            'user_avatar'    => $this->user->get_avatar_url() ?: Helper::getAvatar('default_avatar_attachment_id'),
            'game_id'        => $this->game_id,
            'game_title'     => get_the_title($this->game_id),
            'already_judged' => $this->helper->isGameAlreadyJudged($this->game_id),
        ];

        if ($this->helper->checkAllFramesEnded($this->frames)) {
            $data['all_frames_ended'] = true;
            $data['game_summary']     = $this->helper->prepareGameSummary($this->game_id, $this->frames);
            $data['player_1_name']    = get_post_meta($this->game_id, 'player_1', true)
                ? $this->user->get_player_name(get_post_meta($this->match_id, "knockout_table_type", true), get_post_meta($this->game_id, 'player_1', true))
                : '';
            $data['player_2_name']    = get_post_meta($this->game_id, 'player_2', true)
                ? $this->user->get_player_name(get_post_meta($this->match_id, "knockout_table_type", true), get_post_meta($this->game_id, 'player_2', true))
                : '';
        } else {
            $data['all_frames_ended'] = false;
        }

        $competition_type = get_post_meta($this->match_id, 'competition_type', true);
        $page_id  = $competition_type === 'sportSnooker'
            ? get_option('as_snooker_print_page_id')
            : get_option('as_other_games_print_page_id');
        $page_url = get_permalink($page_id);
        $data['link'] = add_query_arg('game_id', $data['game_id'], $page_url);

        $this->render_view('rfe_display_frames', $data);
    }

    // ============================================================
    // پردازش نتیجه‌ی بازی
    // ============================================================


    private function processGameResult(): void
    {
        // ۱. اعتبارسنجی اولیه
        if (!$this->helper->validate_final_winner_btn($this->game_id)) {
            return;
        }

        $winnerChoice = $this->inputs['final_winner'];
        $player1Id    = get_post_meta($this->game_id, 'player_1', true);
        $player2Id    = get_post_meta($this->game_id, 'player_2', true);
        $tableType    = get_post_meta($this->game_id, 'table_type', true) ?: 'winner';
        $matchId      = get_post_meta($this->game_id, 'match_id', true);
        $knockout_table_type = get_post_meta($matchId, 'knockout_table_type', true);

        // 👇 مرحله جدید: اصلاح وضعیت قبل از هر چیز (Self-Healing)
        if ($matchId && $knockout_table_type !== 'doubleElimination') {
            $this->orgHelper->processBracketState($matchId);
        }
        // 👆 پایان تغییر 👆

        $currentRound = (int) get_post_meta($this->game_id, 'round_number', true);
        $pos1         = (int) get_post_meta($this->game_id, 'position_1', true) ?: 1;
        $pos2         = (int) get_post_meta($this->game_id, 'position_2', true) ?: null;

        // ۲. بررسی اکتیو بودن براکت و راند (با استفاده از دیتابیس جدید)
        if ($tableType !== 'final' && $knockout_table_type !== 'doubleElimination') {
            $activeState = $this->orgHelper->getActiveState($matchId);

            // اگر دیتابیس خالی بود
            if ($activeState['type'] === 'final' && $activeState['round'] === 999) {
                $this->notice->set_notice('inactive_round', "خطا: هیچ راند فعالی وجود ندارد.", 'error');
                return;
            }

            if ($tableType !== $activeState['type'] || $currentRound !== $activeState['round']) {
                $this->notice->set_notice(
                    'inactive_round',
                    "خطا: شما اجازه ثبت نتیجه در این بازی را ندارید. در حال حاضر فقط بازی‌های راند {$activeState['round']} براکت {$activeState['type']} فعال هستند.",
                    'error'
                );
                return;
            }
        }

        if (empty($player1Id) || empty($player2Id)) {
            $this->notice->set_notice('no_players', 'بازیکنان بازی یافت نشد.', 'error');
            return;
        }

        // ۳. اعلام برنده و ثبت وضعیت پایان بازی (mo_end)
        $result  = $this->helper->declareFinalWinner(
            $winnerChoice, $player1Id, $player2Id, $matchId, $this->type, $tableType, $this->game_id
        );
        $winnerId = $result['winner_id'];
        $loserId  = $result['loser_id'];

        // جدول دوحذفی جدید با گراف ثابت کار می‌کند؛ مسیر قدیمی pool/state-machine
        // فقط برای Knockout و سایر انواع مسابقه باقی می‌ماند.
        if ($knockout_table_type === 'doubleElimination'
            && get_post_meta($matchId, 'double_elimination_bracket_definition', true)
        ) {
            $this->orgHelper->recordDoubleEliminationResult($this->game_id, $winnerId, $loserId);
            if ($tableType === 'final') {
                $this->helper->announceTournamentChampion($matchId, $winnerId, $this->type);
                $this->notice->set_notice('final_done', 'قهرمان مسابقه مشخص شد.', 'success');
            }
            return;
        }

        // ۴. ارسال پیامک‌ها
        $this->sms->changeRank($matchId, $loserId, $winnerId, $this->game_id);
        $this->sms->prepareLoserAppreciationSMS($loserId, $matchId);

        // ۵. پاکسازی استخر بازنده‌ها برای جلوگیری از دیتای تکراری
        global $wpdb;
        $wpdb->query($wpdb->prepare(
            "DELETE FROM {$wpdb->prefix}losers_pool 
             WHERE match_id = %d AND round_from = %d 
             AND (loser_player_id IN (%d, %d) OR loser_team_id IN (%d, %d))",
            $matchId, $currentRound, $player1Id, $player2Id, $player1Id, $player2Id
        ));

        // ۶. شاخه بازی فینال
        if ($tableType === 'final') {
            $this->helper->announceTournamentChampion($matchId, $winnerId, $this->type);
            $this->notice->set_notice('final_done', 'قهرمان مسابقه مشخص شد.', 'success');
            return;
        }

        // تعیین اینکه برنده یک بازیکن است یا تیم
        $playerId = null;
        $teamId = null;
        if (in_array($knockout_table_type, ['doubleElimination', 'doubleEliminationGroup', 'Knockout'])) {
            $playerId = $winnerId;
        } elseif ($knockout_table_type === 'teamEvent') {
            $teamId = $winnerId;
        }

        // ۷. شاخه براکت برنده (Winner Bracket)
        if ($tableType === 'winner') {
            $nextRound = $currentRound + 1;
            $labelNum  = $this->orgHelper->computeWBLabel($matchId, $currentRound, $pos1, $pos2);

            // ثبت بازنده در استخر (Pool)
            $this->helper->saveLoserToPool($matchId, $loserId, $this->type, $currentRound);
            $this->orgHelper->setLoserPoolLabel($matchId, $loserId, $currentRound, $pos1, $labelNum);

            // انتقال برنده به راند بعد در دیتابیس (round1_matches)
            $saved = $this->helper->saveWinnerToNextRound(
                $matchId, $currentRound, $pos1, $pos2, $teamId, $playerId, $knockout_table_type, 'winner'
            );

            // ساخت/آپدیت بازی راند بعد
            if (!empty($saved['next_pos'])) {
                $totalRounds = $this->helper->get_total_round($matchId, 'winner');
                $isFinalRound = ($nextRound > $totalRounds);

                // 👇 اصلاح پارامترها در اینجا 👇
                $this->helper->create_or_update_game_post(
                    $this->game_id, $winnerId, $nextRound, $saved['next_pos'],
                    'doubleElimination', true ,false ,"winner", $isFinalRound
                );
            }

            // ۹. بررسی و به‌روزرسانی وضعیت (State Machine) در انتها
            $this->orgHelper->processBracketState($matchId);
        }

        // ۸. شاخه براکت بازنده (Loser Bracket)
        if ($tableType === 'loser') {
            $nextRound = $currentRound + 1;

            // انتقال برنده به راند بعد
            $saved = $this->helper->saveWinnerToNextRound(
                $matchId, $currentRound, $pos1, $pos2, $teamId, $playerId, $knockout_table_type, 'loser'
            );

            if (!empty($saved['next_pos'])) {
                // 👇 اصلاح پارامترها در اینجا 👇
                $this->helper->create_or_update_game_post(
                    $this->game_id, $winnerId, $nextRound, $saved['next_pos'],
                    'doubleElimination', true,false,$tableType ,false
                );
            }
        }

        // ۹. بررسی و به‌روزرسانی وضعیت (State Machine)
        $this->orgHelper->processBracketState($matchId);
    }

    // ============================================================
    // تصمیم‌گیری بعد از هر بازی: ساخت/گسترش LB یا ساخت فینال
    // ============================================================
    private function postGameProgress(int $matchId): void
    {
        $activeState = $this->orgHelper->getActiveState($matchId);
        $poolCount   = count($this->orgHelper->getUntransferredPool($matchId));
        $hasFinal    = $this->orgHelper->hasFinalGame($matchId);

        // ساخت فینال
        if ($activeState['type'] === 'final' && !$hasFinal && $poolCount === 0) {
            $this->orgHelper->createFinalGame($matchId);
            return;
        }

        // ساخت یا گسترش براکت بازنده‌ها
        // این بلاک فقط زمانی اجرا می‌شود که getActiveState تشخیص داده باشد نوبت لوزر است
        // یعنی راند فعلی براکت برنده ۱۰۰٪ تمام شده است.
        if ($activeState['type'] === 'loser' && $poolCount > 0) {
            $lbMax = $this->orgHelper->getMaxRoundNumber($matchId, 'loser');

            if ($lbMax == 0) {
                $this->orgHelper->buildLoserBracketFromPool($matchId);
            } else {
                $this->orgHelper->extendLastLoserRound($matchId);
            }
        }
    }

}
