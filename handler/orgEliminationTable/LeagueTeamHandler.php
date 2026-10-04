<?php

namespace App\handler\orgEliminationTable;

use App\controller\dashboard;
use App\inc\League\LeagueHandlerHelper;
use App\model\mo_match;
use AsInc\Helper;
use App\handler\NewsHandler;
use App\model\mo_news;
class LeagueTeamHandler extends dashboard implements OrgEliminationTableInterface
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
        $this->match_id    = $this->inputs['match_id'] ?? 0;
        $this->model_match = new mo_match();
        $this->helper      = new LeagueHandlerHelper();
    }

    public function handle(): void
    {
        if ($this->match_id <= 0) {
            $this->notice->set_notice('no_match_id', 'شناسه مسابقه معتبر نیست.', 'error');
            wp_redirect(Helper::route('org_dis_player'));
            exit;
        }

        // اگه POST اومده (ذخیره فرم)
        if (isset($this->inputs['save_league_games'])) {
            $this->handleSave();
        }

        // چک: بازی‌ها ساخته شدن؟
        if ($this->helper->hasLeagueGamesCreated($this->match_id)) {

            // چک پایان لیگ → اعلام قهرمان
            if ($this->helper->isLeagueComplete($this->match_id)) {
                $this->helper->announceLeagueChampion($this->match_id);
            }

            $this->renderStandings();
        } else {
            $this->renderCreateForm();
        }
    }

    /**
     * گرفتن تیم‌های تاییدشده (از mo_r_match_user با team_id)
     */
    public function getUnits(int $matchId): array
    {
        // گرفتن رکوردهای ثبت‌نام تیم‌ها (تایید شده)
        $posts = get_posts([
            'post_type'      => 'mo_r_match_user',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
            'meta_query'     => [
                'relation' => 'AND',
                ['key' => 'match_id',      'value' => $matchId, 'compare' => '='],
                ['key' => 'mo_org_verify', 'value' => 'accept', 'compare' => '='],
                ['key' => 'team_id',       'compare' => 'EXISTS'],
            ],
        ]);

        $units = [];
        foreach ($posts as $post) {
            $team_id = (int) get_post_meta($post->ID, 'team_id', true);
            if ($team_id <= 0) continue;

            $team_post = get_post($team_id);
            if (!$team_post || $team_post->post_type !== 'mo_team') continue;

            $units[] = [
                'post_id' => $team_id,                    // ID تیم (نه ID رکورد ثبت‌نام)
                'name'    => $team_post->post_title,
            ];
        }

        // حذف تکراری‌ها بر اساس team_id
        $unique = [];
        $seen   = [];
        foreach ($units as $u) {
            if (isset($seen[$u['post_id']])) continue;
            $seen[$u['post_id']] = true;
            $unique[] = $u;
        }

        return $unique;
    }

    public function getUnitsCount(int $matchId): int
    {
        return count($this->getUnits($matchId));
    }

    /**
     * پردازش ذخیره‌ی فرم
     */
    private function handleSave(): void
    {
        $match_id    = (int) ($this->inputs['match_id'] ?? 0);
        $league_type = $this->helper->getLeagueType($match_id);

        // جمع‌آوری جفت‌ها از فرم
        $rawPairs = $this->inputs['pairs'] ?? [];

        if (empty($rawPairs) || !is_array($rawPairs)) {
            $this->notice->set_notice('no_pairs', 'هیچ بازی‌ای ارسال نشده است.', 'error');
            return;
        }

        // نرمال‌سازی
        $pairs = [];
        foreach ($rawPairs as $key => $pair) {
            $pairs[] = [
                'key'    => $key,
                'unit_1' => (int) ($pair['unit_1'] ?? 0),
                'unit_2' => (int) ($pair['unit_2'] ?? 0),
                'leg'    => $pair['leg'] ?? 'first',
            ];
        }

        // گرفتن لیست واحدهای معتبر
        $units    = $this->getUnits($match_id);
        $validIds = array_map(function ($u) { return (int) $u['post_id']; }, $units);
        $unitsCount = count($validIds);

        if ($unitsCount < 2) {
            $this->notice->set_notice('not_enough_units', 'برای ساخت لیگ، حداقل ۲ تیم لازم است.', 'error');
            return;
        }

        // اعتبارسنجی
        list($ok, $errors) = $this->helper->validatePairs($pairs, $unitsCount, $league_type, $validIds);

        if (!$ok) {
            foreach ($errors as $i => $err) {
                $this->notice->set_notice('validation_error_' . $i, $err, 'error');
            }
            return;
        }

        // ذخیره
        $saved = $this->helper->saveLeagueGames($match_id, $pairs, $league_type, $this->type);

        if ($saved) {
            // === ثبت خبر شروع لیگ ===
            $handler = new NewsHandler();
            $action  = mo_news::ACTIONS[mo_news::ACT_START_TOURNAMENT];
            $handler->handle($action, ['match_id' => $match_id]);

            $redirect = Helper::route('org_elimination_table') . '&match_id=' . $match_id;
            wp_redirect($redirect);
            exit;
        }
    }

    /**
     * نمایش فرم انتخاب جفت‌بازی‌ها
     */
    private function renderCreateForm(): void
    {
        $units      = $this->getUnits($this->match_id);
        $unitsCount = count($units);

        if ($unitsCount < 2) {
            $this->notice->set_notice(
                'not_enough_units',
                'برای ساخت لیگ، حداقل ۲ تیم تاییدشده لازم است.',
                'error'
            );
            wp_redirect(Helper::route('org_dis_player') . '&match_id=' . $this->match_id);
            exit;
        }

        $leagueType = $this->helper->getLeagueType($this->match_id);
        $emptyPairs = $this->helper->buildEmptyPairs($unitsCount, $leagueType);

        // لیست انتخاب برای select ها (ID تیم‌ها)
        $selectOptions = [];
        foreach ($units as $unit) {
            $selectOptions[] = [
                'id'   => $unit['post_id'],
                'name' => $unit['name'],
            ];
        }

        // جدا کردن first و second
        $firstPairs  = [];
        $secondPairs = [];
        foreach ($emptyPairs as $pair) {
            if ($pair['leg'] === 'second') {
                $secondPairs[] = $pair;
            } else {
                $firstPairs[] = $pair;
            }
        }

        $this->render_view('org_create_league', [
            'match_id'       => $this->match_id,
            'league_type'    => $leagueType,
            'units'          => $units,
            'units_count'    => $unitsCount,
            'first_pairs'    => $firstPairs,
            'second_pairs'   => $secondPairs,
            'select_options' => $selectOptions,
            'display_notice' => $this->notice->show_notices_bootrtrap($this->notice),
        ]);
    }

    /**
     * نمایش جدول رنکینگ
     */
    private function renderStandings(): void
    {
        $rankingModel = new \App\model\rankingModel();
        $rankings     = $rankingModel->get_rankings($this->match_id, 'all');

        $isComplete   = $this->helper->isLeagueComplete($this->match_id);
        $championName = get_post_meta($this->match_id, 'tournament_champion_name', true);

        $this->render_view('org_league_standings', [
            'match_id'       => $this->match_id,
            'rankings'       => $rankings,
            'is_complete'    => $isComplete,
            'champion_name'  => $championName,
            'display_notice' => $this->notice->show_notices_bootrtrap($this->notice),
        ]);
    }

    // ============ اینترفیس ============

    public function index_create_table()
    {
        // no-op
    }

    public function getEliminationData(int $matchId, string $knockout_type, string $table_type = 'winner')
    {
        return [];
    }
}