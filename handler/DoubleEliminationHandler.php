<?php

namespace App\handler;

use App\controller\dashboard;
use App\controller\org_elimination_table;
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
    public $helper;
    public $match_id;
    public $matchModel;
    public $gameModel;
    public $frames_count;
    public $frames = [];
    public $controller_elimination_table;
    public function __construct(string $table,string $type, array $inputs)
    {
        parent::__construct();
        $this->controller_elimination_table = new org_elimination_table() ;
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
        // چک کردن POST برای اعلام برنده نهایی - MODIFIED FOR DOUBLE
        if (isset($this->inputs['final_winner'])) {
            if ($this->helper->validate_final_winner_btn($this->inputs['game_id'])) {
                $winner_choice = $this->inputs['final_winner']; // 'player1' یا 'player2'

                $player1_id = get_post_meta($this->game_id, 'player_1', true);
                $player2_id = get_post_meta($this->game_id, 'player_2', true);
                $table_type = get_post_meta($this->game_id, 'table_type', true)? get_post_meta($this->game_id, 'table_type', true) : "winner";

                if (empty($player1_id) || empty($player2_id)) {
                    $this->notice->set_notice('no_players', 'بازیکنان بازی یافت نشد. نمی‌توان برنده را اعلام کرد.', 'error');
                } else {
                    $match_id = get_post_meta($this->game_id, 'match_id', true);
//                    $knockout_table_type = get_post_meta($match_id, 'knockout_table_type', true);

                    // ADDED FOR DOUBLE: declareFinalWinner حالا آرایه برمی‌گردونه (winner/loser)
                    $result_data = $this->helper->declareFinalWinner($winner_choice, $player1_id, $player2_id, $match_id, $this->type,$table_type,$this->game_id);
                    $winner_id = $result_data['winner_id'];
                    $loser_id = $result_data['loser_id'];

                    $this->sms->changeRank($match_id,$loser_id,$winner_id,$this->game_id);

                    $this->sms->prepareLoserAppreciationSMS($loser_id,$match_id);

                    // تشخیص نوع: playerId یا teamId (بدون تغییر)
                    $teamId = null;
                    $playerId = $winner_id; // برای مسابقات تکی

                    // گرفتن راند فعلی برای برنده (در winners' bracket) - MODIFIED FOR DOUBLE
                    $current_round_info = $this->helper->getCurrentRoundForPlayerOrTeam(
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
                            $currentRoundNumber = $this->helper->get_total_round($match_id)  ;
                        }
                        $totalRounds = $this->helper->get_total_round($match_id,$table_type)  ;// MODIFIED: تابع جدید برای bracket
                        $nextRoundNumber = $currentRoundNumber + 1;

                        $is_final_round = ($nextRoundNumber > $totalRounds); // ADDED: چک فینال

                        // برای تک‌حذفی (Knockout/teamEvent): کد قدیمی بدون تغییر، اما با پارامترهای جدید
                        $table_type_for_round1_table = $table_type ;
                        if($is_final_round){
                            $table_type_for_round1_table = "final" ;
                        }

                        if(  !($totalRounds+2<=$currentRoundNumber) ){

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




                        if ( $table_type=="winner") {
                            $this->helper->saveLoserToPool($match_id,$loser_id,$this->type,$currentRoundNumber) ;
                        }

                        if ($is_final_round) {

                            $this->sms->prepareCongratsRound16Onwards($match_id,$nextRoundNumber,$winner_id,$is_final_round,$table_type);

                            if($table_type == "loser"){
                                $this->notice->set_notice('final_loser_round', 'این بازی اخرین بازی در راند بازنده ها بود', 'success');

                                $winner_finalist = $this->helper->getWinnersBracketWinner($match_id) ;
                                $this->controller_elimination_table->model_game->createGame($match_id,null,null,$winner_finalist,$winner_id,$currentRoundNumber,1,2,$this->notice,"final") ;

                            }

                            if($table_type == "winner"){
                                $this->notice->set_notice('final_winner_round', 'این بازی اخرین بازی در راند برنده ها بود', 'success');
                                $total_players = $this->helper->get_total_players_count($match_id) ;
                                $total_players_array = $this->helper->get_total_players($match_id) ;
                                $total_players_array_filter_rest = array_filter($total_players_array, function($item) {
                                    return !($item['player_id'] === null && $item['team_id'] === null);
                                });


                                $loser_players = $this->controller_elimination_table->generateLosersRound1Positions($match_id) ;
                                $loser_players_filter_rest = array_filter($loser_players, function($value) {
                                    return $value !== "rest";
                                });



                                $this->controller_elimination_table->update_match_status_to_complete_winner_table($match_id);

                                $this->notice->set_notice("acceptsaved" , "وضعیت بازی به تکمیل جدول حذفی برنده ها تغییر کرد." , "success") ;
                                $this->notice->set_notice("acceptsaved" , "جهت ساخت جدول حذفی بازندگان برگزار کننده میبایست از پنل مدیریت مسابقات این کار را انجام دهد." , "warning") ;

                                    /*  $saved = $this->controller_elimination_table->saveRound1($match_id,$loser_players,1,$knockout_table_type,"loser") ;
                                      if ($saved) {
                                          $this->controller_elimination_table->completeEliminationTable($match_id,1,"loser");
                                          // در صورت نیاز می‌توانید وضعیت مسابقه را تغییر دهید یا ریدایرکت کنید
                                          $this->controller_elimination_table->update_match_status_to_create_table($match_id);

                                          $this->notice->set_notice("acceptsaved" , "راند اول ساخته شد . جدول حذفی کامل شد. وضعیت بازی بروز شد." , "success") ;

                                      }*/
                            }

                            if($table_type == "final"){
                                $this->notice->set_notice('final_round_duble', 'این بازی فینال بین برنده و بازنده ها بود و برنده قهرمان است', 'success');
                                $this->helper->announceTournamentChampion($match_id, $winner_id, $this->type); // ADDED: اعلام قهرمان
                            }
                        } else {
                            $is_player = true;
                            $is_team = false;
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
                        }

                    }
                }
            }
        }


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
            'frames' => $this->helper->prepareFramesForView($this->game_id, $this->match_id, $this->frames),
            'display_notice' => $this->notice->show_notices_bootrtrap($this->notice),
            'user_name' => $this->user->get_current_user_display_name(),
            'user_avatar' => $this->user->get_avatar_url() ?: Helper::getAvatar('default_avatar_attachment_id'),
            'game_id' => $this->game_id,
            'game_title' => get_the_title($this->game_id),
            'already_judged' => $this->helper->isGameAlreadyJudged($this->game_id),
        ];

        // اگر همه فریم‌ها end_frame هستن، summary رو آماده کن (بدون تغییر)
        if ($this->helper->checkAllFramesEnded($this->frames)) {
            $data['all_frames_ended'] = true;
            $data['game_summary'] = $this->helper->prepareGameSummary($this->game_id,$this->frames);
            $data['player_1_name'] = get_post_meta($this->game_id, 'player_1', true) ? $this->user->get_player_name(get_post_meta($this->match_id, "knockout_table_type", true), get_post_meta($this->game_id, 'player_1', true)) : '';
            $data['player_2_name'] = get_post_meta($this->game_id, 'player_2', true) ? $this->user->get_player_name(get_post_meta($this->match_id, "knockout_table_type", true), get_post_meta($this->game_id, 'player_2', true)) : '';
        } else {
            $data['all_frames_ended'] = false;
        }

        $match_id = get_post_meta($data['game_id'], 'match_id', true);
        $competition_type = '';
        if ( ! empty($match_id) ) {
            $competition_type = get_post_meta($match_id, 'competition_type', true);
        }

//        if ($competition_type == 'sportSnooker')
//        {
//            $data['link'] = 'https://billiardscore.com/%d9%be%d8%b1%db%8c%d9%86%d8%aa-%d8%a8%d8%a7%d8%b2%db%8c-%d8%a7%d8%b3%d9%86%d9%88%da%a9%d8%b1/?game_id='.$data['game_id'];
//        }else
//        {
//            $data['link'] = 'https://billiardscore.com/%d9%be%d8%b1%db%8c%d9%86%d8%aa-%d8%af%db%8c%da%af%d8%b1-%d9%85%d8%b3%d8%a7%d8%a8%d9%82%d8%a7%d8%aa/?game_id='.$data['game_id'];
//        }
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
}