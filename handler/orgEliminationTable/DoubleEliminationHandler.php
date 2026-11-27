<?php
namespace App\handler\orgEliminationTable;

use App\controller\dashboard;
use App\inc\OrgEliminationTableHelper;
use App\model\mo_match;
use AsInc\Helper;

class DoubleEliminationHandler extends dashboard implements OrgEliminationTableInterface
{
    public $type;
    public $table;
    public $inputs;
    public $match_id;
    public $model_match;
    public $helper;

    public function __construct(string $table, string $type, array $inputs)
    {
        parent::__construct();
        $this->type        = $type;
        $this->table       = $table;
        $this->inputs      = $inputs;
        $this->match_id    = $inputs["match_id"] ?? 0;
        $this->model_match = new mo_match();
        $this->helper      = new OrgEliminationTableHelper();
    }

    public function handle(): void
    {
        if (isset($this->inputs["start_match"])) {
            if (!$this->match_id) {
                $this->notice->set_notice('no_match_id', 'شناسه مسابقه معتبر نیست.', 'error');
            } elseif ($this->model_match->validation_start_match($this->notice, $this->user)) {
                if (!$this->model_match->is_match_after_create_table($this->match_id)) {
                    $this->index_create_table();
                }
                // تغییر وضعیت به start_match
                if (!$this->model_match->is_match_after_table_created($this->match_id)) {
                    $this->helper->update_match_status_to_start_match($this->match_id);
                }
            }
        }

        $this->render_view("org_elimination_table", [
            "display_user_name" => $this->user->get_current_user_display_name(),
            "user_avatar"       => $this->user->get_avatar_url(),
            "display_notice"    => $this->notice->show_notices_bootrtrap($this->notice),
            "match_id"          => $this->match_id,
        ]);
    }

    /** فقط WB R1 ساخته می‌شود. LB در جریان بازی توسط هندلر تکمیل ساخته خواهد شد. */
    public function index_create_table(): void
    {
        if ($this->model_match->validation_start_match($this->notice, $this->user) && $this->match_id) {
            $this->helper->handel_create_table_koncout($this->match_id, $this->type, 'winner');
            $this->helper->initMatchState($this->match_id);
        }
    }

    public function getEliminationData(int $matchId, string $knockout_type, string $table_type = 'winner'): array
    {
        return $this->helper->getEliminationDataHelper($matchId, $knockout_type, $table_type);
    }
}