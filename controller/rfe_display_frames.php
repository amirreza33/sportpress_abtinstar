<?php

namespace App\controller;

use App\inc\SMS;
use App\model\mo_match;
use App\model\user;
use AsInc\EliminationHandlerHelper;

class rfe_display_frames extends dashboard
{

    protected $model_match ;
    public $helper;

    public function __construct()
    {
        parent::__construct() ;
        $this->model_match = new mo_match() ;
        $this->user        = user::get_instance();
        $this->helper      = new EliminationHandlerHelper($this->notice);
    }
    public function index()
    {
        $game_id = $this->inputs["game_id"];
        $matchId = get_post_meta($game_id, 'match_id', true);
        if ($matchId <= 0) {
            $this->notice->set_notice('no_match_id', 'شناسه مسابقه معتبر نیست.', 'error');
        }

        $type = $this->model_match->get_match_table_type($matchId);
        $handler = $this->helper->resolve_handler($type,$this->inputs);
        $handler->handle();
    }

}