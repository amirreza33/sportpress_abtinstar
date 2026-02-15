<?php

namespace App\controller;

use App\model\mo_match;

class org_elimination_table_new extends dashboard
{
    //1.در تابع controller_detection همین کلاس باید تایپی ک میخاهیم اضاف کنیم رو بیاریم.

    protected $model_match ;
    public function __construct()
    {
        parent::__construct() ;
        $this->model_match = new mo_match() ;
    }
    public function index()
    {
        $matchId = $this->inputs["match_id"] ;
        if ($matchId <= 0) {
            $this->notice->set_notice('no_match_id', 'شناسه مسابقه معتبر نیست.', 'error');
        }
        $type = $this->model_match->get_match_table_type($matchId);
        $controller = $this->controller_detection($type);
        $controller->handle();
    }

    public function controller_detection($type): EliminationTableHandlerInterface
    {
        return match ($type) {
            'Knockout'          => new KnockoutHandler($this->inputs),
            'doubleElimination' => new DoubleEliminationHandler($this->inputs),
            default => new DefaultEliminationHandler($this->inputs),
        };
    }



}