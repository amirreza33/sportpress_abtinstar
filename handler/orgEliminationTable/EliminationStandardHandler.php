<?php

namespace App\handler\orgEliminationTable;

use App\controller\dashboard;
use App\inc\OrgEliminationTableHelper;
use App\model\mo_match;
use App\model\notice;

class EliminationStandardHandler extends dashboard implements OrgEliminationTableInterface
{
    public $type;
    public $table;
    public $inputs;
    public $match_id;
    public $model_match;
    public $helper;

    public function __construct(string $table,string $type, array $inputs,notice $notice)
    {
        parent::__construct();
        $this->notice = $notice ;
        $this->type        = $type;
        $this->table       = $table;
        $this->inputs      = $inputs;
        $this->match_id    = $this->inputs["match_id"];
        $this->model_match = new mo_match() ;
        $this->helper      = new OrgEliminationTableHelper($this->notice);
    }
    public function handle() : void
    {

        $match_status = get_post_meta($this->match_id,"mo_match_status",true) ;

        if (  isset($this->inputs["start_match"]) OR $this->model_match->is_match_after_compelet_winner_table($this->match_id)  ) {

            $matchId = 0;
            if (isset($this->inputs['match_id'])) {
                $matchId = intval($this->inputs['match_id']);

            }
            //$this->completeEliminationTable($matchId) ; //just for test
            if (!$matchId) {
                $this->notice->set_notice('no_match_id', 'شناسه مسابقه معتبر نیست.', 'error');
            }

            if(!$this->model_match->is_match_after_create_table($matchId)) {
                $this->index_create_table();
            }

            if($this->model_match->validation_start_match($this->notice,$this->user) AND $matchId
                AND !$this->model_match->is_match_after_table_created($matchId)
                AND !$this->model_match->is_match_after_compelet_winner_table($matchId)
            ){
                $this->helper->update_match_status_to_start_match($matchId) ;
            }
        }
        $this->render_view("org_elimination_table", array(
            "display_user_name" => $this->user->get_current_user_display_name(),
            "user_avatar" => $this->user->get_avatar_url() ? $this->user->get_avatar_url() : AS_URl_assets . "/avatar.jpg",

            "display_notice" => $this->notice->show_notices_bootrtrap($this->notice),
            "match_id" => $this->match_id,


        ));
    }

    public function index_create_table(){

        $table_type = "winner" ;
        if($this->model_match->is_match_after_compelet_winner_table($this->match_id)){
            //loser table
            $table_type = "loser" ;
        }

        if($this->model_match->validation_start_match($this->notice,$this->user) AND $this->match_id){

            if(true) {

                $this->helper->handel_create_table_koncout($this->match_id, $this->type, $table_type);

            }
            //display create team form if need
            //display create round 1 this is most saved in table
            //create elimination table

        }
    }

    public function getEliminationData(int $matchId, string $knockout_type , string $table_type = 'winner'): array
    {
         return $this->helper->getEliminationDataHelper($matchId, $knockout_type, $table_type);
    }


}