<?php

namespace App\handler;

use App\controller\dashboard;
use App\inc\League\LeagueHandlerHelper;
use App\inc\SMS;
use App\model\mo_game;
use App\model\mo_match;
use AsInc\EliminationHandlerHelper;
use AsInc\Helper;

class LeagueHandler extends dashboard implements RfeDisplayFramesHandlerInterface
{
    public $table;
    public $type;
    public $inputs;
    public $game_id;
    public $sms;
    public $helper;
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
        $this->matchModel = new mo_match();
        $this->gameModel  = new mo_game();
    }

    public function handle(): void
    {
        // ============ مرحله ۰: مقداردهی ============
        $this->game_id = $this->helper->initGameId($this->inputs);

        if (!$this->gameModel->validateGame($this->game_id)) {
            $this->notice->set_notice('error', 'بازی نامعتبر است.', 'error');
            $this->helper->redirect_back();
            exit;
        }

        $this->match_id = $this->matchModel->getMetaValue($this->game_id, 'match_id');

        // ============ مرحله ۱: چک ترکیب (فقط leagueTeam) ============
        if ($this->type === 'leagueTeam') {

            $game_status = get_post_meta($this->game_id, 'mo_game_status', true);

            // اگه بازی mo_end شده، اجازه‌ی تغییر ترکیب نده
            if ($game_status !== 'mo_end') {

                // اگه فرم ذخیره شده
                if (isset($this->inputs['save_lineup'])) {
                    $this->handleSaveLineup();
                    wp_redirect(Helper::route('rfe_display_frames') . '&game_id=' . $this->game_id);
                    exit;
                }

                // چک: آیا ترکیب ثبت شده؟
                $leagueHelper = new LeagueHandlerHelper();
                $hasLineup    = $leagueHelper->hasLineupForGame($this->match_id, $this->game_id);

                // اگه ترکیب ثبت نشده → فرم اجباری
                // اگه ثبت شده ولی کاربر خواسته ویرایش کنه → فرم با دو دکمه

                $forceEdit  = isset($this->inputs['edit_lineup']);
                $skipLineup = isset($this->inputs['skip_lineup']);

// اگه ترکیب نیست → فرم اجباری
                if (!$hasLineup) {
                    $this->renderLineupForm();
                    return;
                }

// اگه کاربر خواسته ویرایش کنه (و skip نکرده) → فرم
                if ($forceEdit && !$skipLineup) {
                    $this->renderLineupForm();
                    return;
                }
            }
        }

        // ============ مرحله ۲: اعلام برنده نهایی ============
        if (isset($this->inputs['final_winner'])) {

            $status = $this->helper->validate_final_winner_btn($this->inputs['game_id']);

            if ($status) {
                $winner_choice = $this->inputs['final_winner'];
                $player1_id    = get_post_meta($this->game_id, 'player_1', true);
                $player2_id    = get_post_meta($this->game_id, 'player_2', true);
                $table_type    = get_post_meta($this->game_id, 'table_type', true) ?: 'league';

                if (empty($player1_id) || empty($player2_id)) {
                    $this->notice->set_notice('no_players', 'بازیکنان بازی یافت نشد.', 'error');
                } else {
                    $match_id = get_post_meta($this->game_id, 'match_id', true);

                    $result_data = $this->helper->declareFinalWinner(
                        $winner_choice,
                        $player1_id,
                        $player2_id,
                        $match_id,
                        $this->type,
                        $table_type,
                        $this->game_id
                    );

                    $winner_id = $result_data['winner_id'];
                    $loser_id  = $result_data['loser_id'];

                    $this->sms->changeRank($match_id, $loser_id, $winner_id, $this->game_id);

                    $this->notice->set_notice(
                        'league_game_saved',
                        'نتیجه بازی لیگ با موفقیت ثبت شد.',
                        'success'
                    );

                    wp_redirect(Helper::route('rfe_display_games_judge'));
                    exit;
                }
            }
        }

        // ============ مرحله ۳: نمایش فریم‌ها ============
        $this->frames_count = $this->helper->loadFramesCount($this->match_id);
        $this->frames       = $this->helper->loadOrCreateFrames($this->frames_count, $this->game_id);

        $data = [
            'frames'         => $this->helper->prepareFramesForView($this->game_id, $this->match_id, $this->frames),
            'display_notice' => $this->notice->show_notices_bootrtrap($this->notice),
            'user_name'      => $this->user->get_current_user_display_name(),
            'user_avatar'    => $this->user->get_avatar_url() ?: Helper::getAvatar('default_avatar_attachment_id'),
            'game_id'        => $this->game_id,
            'game_title'     => get_the_title($this->game_id),
        ];

        // اگه همه فریم‌ها end_frame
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

        // لینک پرینت
        $competition_type = '';
        if (!empty($this->match_id)) {
            $competition_type = get_post_meta($this->match_id, 'competition_type', true);
        }

        if ($competition_type == 'sportSnooker') {
            $page_id = get_option('as_snooker_print_page_id');
        } else {
            $page_id = get_option('as_other_games_print_page_id');
        }
        $page_url = get_permalink($page_id);
        $data['link'] = add_query_arg('game_id', $data['game_id'], $page_url);

        $this->render_view('rfe_display_frames', $data);
    }

    /**
     * نمایش فرم انتخاب بازیکنان
     */
    private function renderLineupForm(): void
    {
        $leagueHelper = new LeagueHandlerHelper();

        $team_1_id = (int) get_post_meta($this->game_id, 'player_1', true);
        $team_2_id = (int) get_post_meta($this->game_id, 'player_2', true);

        $team_1_post = get_post($team_1_id);
        $team_2_post = get_post($team_2_id);

        if (!$team_1_post || !$team_2_post) {
            $this->notice->set_notice('error', 'تیم‌های این بازی یافت نشدند.', 'error');
            wp_redirect(Helper::route('rfe_display_games_judge'));
            exit;
        }

        $team_1_players = $leagueHelper->getTeamPlayers($team_1_id);
        $team_2_players = $leagueHelper->getTeamPlayers($team_2_id);

        if (empty($team_1_players) || empty($team_2_players)) {
            $this->notice->set_notice('error', 'یکی از تیم‌ها بازیکن ثبت‌شده ندارد. ابتدا از پنل ادمین بازیکنان را اضافه کنید.', 'error');
        }

        $existing     = $leagueHelper->getLineupForGame($this->match_id, $this->game_id);
        $hasExisting  = !empty($existing);

        $this->render_view('rfe_lineup_form', [
            'match_id'        => $this->match_id,
            'game_id'         => $this->game_id,
            'team_1_id'       => $team_1_id,
            'team_2_id'       => $team_2_id,
            'team_1_name'     => $team_1_post->post_title,
            'team_2_name'     => $team_2_post->post_title,
            'team_1_players'  => $team_1_players,
            'team_2_players'  => $team_2_players,
            'existing_lineup' => $existing,
            'has_existing'    => $hasExisting,
            'display_notice'  => $this->notice->show_notices_bootrtrap($this->notice),
        ]);
    }

    /**
     * ذخیره ترکیب
     */
    private function handleSaveLineup(): void
    {
        $team_1_id = (int) get_post_meta($this->game_id, 'player_1', true);
        $team_2_id = (int) get_post_meta($this->game_id, 'player_2', true);

        $team_1_players = array_map('intval', $this->inputs['team_1_players'] ?? []);
        $team_2_players = array_map('intval', $this->inputs['team_2_players'] ?? []);

        $team_1_players = array_values(array_filter($team_1_players));
        $team_2_players = array_values(array_filter($team_2_players));

        // اعتبارسنجی
        if (count($team_1_players) < 2 || count($team_2_players) < 2) {
            $this->notice->set_notice('invalid', 'لطفاً هر ۴ بازیکن را انتخاب کنید.', 'error');
            return;
        }

        $all = array_merge($team_1_players, $team_2_players);
        if (count($all) !== count(array_unique($all))) {
            $this->notice->set_notice('duplicate', 'یک بازیکن نمی‌تواند در دو جایگاه باشد.', 'error');
            return;
        }

        $lineup = [
            $team_1_id => array_slice($team_1_players, 0, 2),
            $team_2_id => array_slice($team_2_players, 0, 2),
        ];

        $leagueHelper = new LeagueHandlerHelper();
        $saved = $leagueHelper->saveLineupForGame($this->match_id, $this->game_id, $lineup);

        if ($saved) {
            $this->notice->set_notice('saved', 'ترکیب بازیکنان با موفقیت ذخیره شد.', 'success');
        } else {
            $this->notice->set_notice('error', 'خطا در ذخیره ترکیب.', 'error');
        }
    }
}