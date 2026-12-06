<?php
namespace App\handler;

use App\controller\dashboard;
use App\inc\SMS;
use App\model\mo_game;
use App\model\mo_match;
use App\model\mo_news;
use AsInc\EliminationHandlerHelper;
use AsInc\Helper;

class KnockoutHandler extends dashboard implements RfeDisplayFramesHandlerInterface
{
    public $table  = '';
    public $type   = '';
    public $inputs = [];
    public $game_id;
    public $sms;
    public $helper;
    public $match_id;
    public $matchModel;
    public $gameModel;
    public $frames_count;
    public $frames = [];
    public function __construct(string $table,string $type, array $inputs)
    {
        parent::__construct();
        $this->type       = $type;
        $this->table      = $table;
        $this->inputs     = $inputs;
        $this->game_id    = $inputs['game_id'];
        $this->sms        = new SMS();
        $this->helper     = new EliminationHandlerHelper();
        $this->matchModel = new mo_match();
        $this->gameModel =  new mo_game();
    }

    public function handle(): void
    {
        // منطق Knockout
        if (isset($this->inputs['final_winner']))
        {
            $status            = $this->helper->validate_final_winner_btn($this->inputs['game_id']);
            if ($status)
            {
                $winner_choice = $this->inputs['final_winner']; // 'player1' یا 'player2'
                $player1_id    = get_post_meta($this->game_id, 'player_1', true);
                $player2_id    = get_post_meta($this->game_id, 'player_2', true);
                $table_type    = get_post_meta($this->game_id, 'table_type', true)? get_post_meta($this->game_id, 'table_type', true) : "winner";

                if (empty($player1_id) || empty($player2_id)) {
                    $this->notice->set_notice('no_players', 'بازیکنان بازی یافت نشد. نمی‌توان برنده را اعلام کرد.', 'error');
                } else {
                    $match_id = get_post_meta($this->game_id, 'match_id', true);

                    // ADDED FOR DOUBLE: declareFinalWinner حالا آرایه برمی‌گردونه (winner/loser)
                    $result_data = $this->helper->declareFinalWinner($winner_choice, $player1_id, $player2_id, $match_id, $this->type,$table_type,$this->game_id);
                    $winner_id = $result_data['winner_id'];
                    $loser_id = $result_data['loser_id'];

                    $this->sms->changeRank($match_id,$loser_id,$winner_id,$this->game_id);

                    $this->sms->prepareLoserAppreciationSMS($loser_id,$match_id);

                    $playerId = $winner_id; // برای مسابقات تکی
                    $teamId   = null;

                    // گرفتن راند فعلی برای برنده (در winners' bracket) - MODIFIED FOR DOUBLE
                    $current_round_info = $this->helper->getCurrentRoundForPlayerOrTeam(
                        $match_id,
                        $teamId,
                        $playerId,
                        true, // چک کامل بودن
                        $table_type // ADDED: table_type='winner' برای برنده,
                    );
                    $currentRoundNumber = $current_round_info['current_round'];

                    if ($currentRoundNumber === 0 AND $table_type != "final") {
                        $this->notice->set_notice('no_round_for_winner', 'راند فعلی برای برنده یافت نشد. جدول حذفی به‌روزرسانی نشد.', 'error');
                    } else {
                        // گرفتن جایگاه‌ها (pos1 و pos2) از meta game (بدون تغییر)
                        $pos1 = (int) get_post_meta($this->game_id, 'position_1', true) ?: 1; // پیش‌فرض اگر نباشه
                        $pos2 = (int) get_post_meta($this->game_id, 'position_2', true) ?: null;

                        if($table_type == "final"){
                            $currentRoundNumber = $this->helper->get_total_round($match_id)  ;
                        }
                        $totalRounds            = $this->helper->get_total_round($match_id,$table_type)  ;// MODIFIED: تابع جدید برای bracket
                        $nextRoundNumber        = $currentRoundNumber + 1;

                        $is_final_round         = ($nextRoundNumber > $totalRounds); // ADDED: چک فینال

                        // برای تک‌حذفی (Knockout): کد قدیمی بدون تغییر، اما با پارامترهای جدید
                        $table_type_for_round1_table = $table_type ;

                        if(!($totalRounds+2<=$currentRoundNumber) ){

                            $saved = $this->helper->saveWinnerToNextRound(
                                $match_id,
                                $currentRoundNumber,
                                $pos1,
                                $pos2,
                                $teamId,  // teamId اگر تیمی باشه
                                $playerId, // playerId اگر تکی باشه
                                $this->type, // matchType
                                $table_type  // ADDED: table_type='winner'
                            );


                        }

                        if ($is_final_round) {

                            $this->sms->prepareCongratsRound16Onwards($match_id,$nextRoundNumber,$winner_id,$is_final_round,$table_type);
                            // راند آخر (فینال تک‌حذفی): ذخیره نکن، فقط notice قهرمانی
                            $this->notice->set_notice('final_round_reached', 'این برنده قهرمان مسابقه است! جدول حذفی کامل شد.', 'success');
                            $this->helper->announceTournamentChampion($match_id, $winner_id, $this->type); // ADDED: اعلام قهرمان
                        } else {
                            // این دو تا برا هر نوع بازی فرق داره.
                            $is_player = true;
                            $is_team   = false;
                            // ایجاد/آپدیت بازی بعدی
                            $last_game_id = $this->helper->create_or_update_game_post(
                                $this->game_id,
                                $winner_id,
                                $nextRoundNumber,
                                $saved["next_pos"],
                                $this->type,
                                $is_player,
                                $is_team,
                                $table_type,  // ADDED: table_type
                                $is_final_round  // ADDED: is_final (false برای non-final)
                            );

                            $filter = [
                                'round_number' =>  $nextRoundNumber,
                                'game_type'    => $table_type,
                                '_or_position' => $saved["next_pos"]
                            ];
                            $this->sms->prepareNextGameSMS($filter,$winner_id,$match_id);
                             $this->sms->prepareCongratsRound16Onwards($match_id,$nextRoundNumber,$winner_id,$is_final_round,$table_type);
                            $this->getEliminationDataHelper($match_id,$table_type,$currentRoundNumber);
                        }

                    }
                }
            }
        }

        $this->helper->handleFrameRowActions($this->inputs, (int) $this->game_id, $this->notice);
        $this->helper->handleQuickSaveResult($this->inputs, $this->game_id, $this->notice);

        // بقیه index() بدون تغییر: init و load و render
        $this->game_id = $this->helper->initGameId($this->inputs);
        if (!$this->gameModel->validateGame($this->game_id)) {
            $this->notice->set_notice('error', 'بازی نامعتبر است.', 'error');
            $this->helper->redirect_back();
            exit;
        }

        $this->match_id     = $this->matchModel->getMetaValue($this->game_id, 'match_id');
        $this->frames_count = $this->helper->loadFramesCount($this->match_id);
        $this->frames       = $this->helper->loadOrCreateFrames($this->frames_count,$this->game_id);

        $data = [
            'frames'         => $this->helper->prepareFramesForView($this->game_id, $this->match_id, $this->frames),
            'display_notice' => $this->notice->show_notices_bootrtrap($this->notice),
            'user_name'      => $this->user->get_current_user_display_name(),
            'user_avatar'    => $this->user->get_avatar_url() ?: Helper::getAvatar('default_avatar_attachment_id'),
            'game_id'        => $this->game_id,
            'game_title'     => get_the_title($this->game_id),
            'already_judged' => $this->helper->isGameAlreadyJudged($this->game_id),
        ];

        // اگر همه فریم‌ها end_frame هستن، summary رو آماده کن (بدون تغییر)
        if ($this->helper->checkAllFramesEnded($this->frames)) {
            $data['all_frames_ended']  = true;
            $data['game_summary']      = $this->helper->prepareGameSummary($this->game_id,$this->frames);
            $data['player_1_name']     = get_post_meta($this->game_id, 'player_1', true) ? $this->user->get_player_name(get_post_meta($this->match_id, "knockout_table_type", true), get_post_meta($this->game_id, 'player_1', true)) : '';
            $data['player_2_name']     = get_post_meta($this->game_id, 'player_2', true) ? $this->user->get_player_name(get_post_meta($this->match_id, "knockout_table_type", true), get_post_meta($this->game_id, 'player_2', true)) : '';
        } else {
            $data['all_frames_ended'] = false;
        }

        $match_id = get_post_meta($data['game_id'], 'match_id', true);
        $competition_type = '';
        if ( ! empty($match_id) ) {
            $competition_type = get_post_meta($match_id, 'competition_type', true);
        }

        if ($competition_type == 'sportSnooker')
        {
            $page_id  = get_option('as_snooker_print_page_id');
        }else
        {
            $page_id  = get_option('as_other_games_print_page_id');
        }
        $page_url = get_permalink($page_id);

// استفاده از این تابع استاندارد وردپرس برای چسباندن پارامترها
        $data['link'] = add_query_arg('game_id', $data['game_id'], $page_url);

        $this->render_view('rfe_display_frames', $data);


    }
    public function getEliminationDataHelper($matchId,$bracketType,$currentRoundNumber)
    {
        global $wpdb;
        $table = $wpdb->prefix . 'round1_matches';
        ++$currentRoundNumber;
        $firstRoundCount = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table WHERE match_id = %d AND round_number = 1 AND table_type = %s",
            $matchId,
            $bracketType
        ));

        if ($currentRoundNumber)
        {
            $count = $firstRoundCount / ((2) ** ($currentRoundNumber-1));

            $roundCount = $wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(*) FROM $table WHERE match_id = %d AND round_number = $currentRoundNumber AND table_type = %s",
                $matchId,
                $bracketType
            ));

            if ($count == $roundCount)
            {
                $data                       = [];
                $data['firstRoundCount']    = $firstRoundCount;
                $data['match_id']           = $matchId;
                $data['roundNumber']        = $currentRoundNumber;
                $data['table_type']         = $bracketType;
                $handler                    = new NewsHandler();
                $action                     = mo_news::ACTIONS[mo_news::ACT_NEXT_ROUND];
                $handler->handle($action, $data);
            }

        }
    }

}
