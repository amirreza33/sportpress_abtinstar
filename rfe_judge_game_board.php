<?php

namespace App;

use App\controller\dashboard;
use App\model\user;

class rfe_judge_game_board extends dashboard
{

    protected $frame_id;
    protected $game_id;
    protected $player_1_id;
    protected $player_2_id;
    protected $player_1_name;
    protected $player_2_name;

    public function __construct()
    {
        parent::__construct();
        $this->user = user::get_instance();
    }

    public function index()
    {
        $this->initFrameId();

        if (!$this->validateFrameId()) {
            $this->notice->set_notice('error', 'شناسه فریم نامعتبر است.', 'error');
            $this->redirect_back();
            exit;
        }

        $this->loadGameId();
        if (!$this->validateGameId()) {
            $this->notice->set_notice('error', 'شناسه بازی نامعتبر است.', 'error');
            $this->redirect_back();
            exit;
        }

        $this->loadPlayers();

        $this->render_view("rfe_judge_game_board", [
            "display_user_name" => $this->user->get_current_user_display_name(),
            "user_avatar" => $this->user->get_avatar_url() ?: AS_URl_assets . "/avatar.jpg",
            "display_notice" => $this->notice->show_notices_bootrtrap($this->notice),
            "frame_id" => $this->frame_id,
            "game_id" => $this->game_id,
            "player_1_id" => $this->player_1_id,
            "player_2_id" => $this->player_2_id,
            "player_1_name" => $this->player_1_name,
            "player_2_name" => $this->player_2_name,
            "player_1_avatar" => $this->user->get_avatar_url($this->player_1_id) ?: AS_URl_assets . "/avatar.jpg",
            "player_2_avatar" => $this->user->get_avatar_url($this->player_2_id) ?: AS_URl_assets . "/avatar.jpg",
        ]);
    }

    protected function initFrameId()
    {
        $this->frame_id = isset($this->inputs['frame_id']) ? intval($this->inputs['frame_id']) : 0;
    }

    protected function validateFrameId(): bool
    {
        return $this->frame_id && get_post_type($this->frame_id) === 'mo_frame';
    }

    protected function loadGameId()
    {
        $this->game_id = get_post_meta($this->frame_id, 'game_id', true);
    }

    protected function validateGameId(): bool
    {
        return $this->game_id && get_post_type($this->game_id) === 'mo_game';
    }

    protected function loadPlayers()
    {
        $match_id = get_post_meta($this->game_id,"match_id",true) ;
        $get_table_type = get_post_meta($match_id,"knockout_table_type" ,true) ;
        $this->player_1_id = get_post_meta($this->game_id, 'player_1', true);
        $this->player_2_id = get_post_meta($this->game_id, 'player_2', true);

        $this->player_1_name = $this->user->get_player_name($get_table_type,$this->player_1_id);
        $this->player_2_name = $this->user->get_player_name($get_table_type,$this->player_2_id);
    }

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
