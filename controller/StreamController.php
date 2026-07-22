<?php

namespace App\controller;

use App\inc\Helper\GameHelper;
use App\inc\PanelPaginator;
use App\model\user;

class StreamController extends dashboard
{
    private $gameHelper;
    private int $perPage = 10;

    public function __construct()
    {
        parent::__construct();
        $this->user = user::get_instance();
        $this->gameHelper = new GameHelper();
    }

    public function index()
    {
        $data        = [];
        $currentPage = max(1, (int)($_GET['page_num'] ?? 1));
        $offset      = ($currentPage - 1) * $this->perPage;
        // کل بازی‌ها رو بشمار برای پیجینیشن
        $totalGames  = $this->getTotalUnfinishedGamesWithAparatLink();

        $gameIds = $this->getUnfinishedGamesWithAparatLink($this->perPage, $offset);

        $games = $this->buildGamesResponse($gameIds);

        usort($games, fn($a, $b) => $this->sortByStartDate($a, $b));

        $data['pagination'] = $this->paginate($totalGames, $this->perPage, $currentPage);
        $data['games'] = $games;
        if (empty($data['games'])) {
            $data["display_notice"] = $this->notice->show_notices_bootrtrap($this->notice);
        }

//        $data["search"] =  $this->inputs["search"] ?? ""  ;
        $this->render_view("stream", $data);
    }

    /**
     * تعداد کل بازی‌های unfinished با لینک آپارات
     */
    private function getTotalUnfinishedGamesWithAparatLink(): int
    {
        return $this->gameHelper->countGameIdsByMetaKey('_link_aparat', [
            [
                'key'     => 'mo_game_status',
                'value'   => 'mo_end',
                'compare' => '!=',
            ],
        ]);
    }

    /**
     * تابع صفحه بندی ساده
     */
    private function paginate($totalItems, $perPage, $currentPage)
    {
        $paginator = new PanelPaginator();
        return $paginator->paginationInfo($totalItems, $perPage, $currentPage);
    }

    // بقیه متدها همونطور که هست...
    private function getUnfinishedGamesWithAparatLink(int $limit, int $offset): array
    {
        return $this->gameHelper->getGameIdsByMetaKey('_link_aparat', [
            [
                'key'     => 'mo_game_status',
                'value'   => 'mo_end',
                'compare' => '!=',
            ],
        ], $limit, $offset);
    }

    private function buildGamesResponse(array $gamePostIds): array
    {
        return $this->gameHelper->buildGamesResponse($gamePostIds);
    }

    private function sortByStartDate(array $a, array $b): int
    {
        $timeA = $a['start_date_timestamp'];
        $timeB = $b['start_date_timestamp'];

        return match (true) {
            $timeA === null && $timeB === null => 0,
            $timeA === null => 1,
            $timeB === null => -1,
            default => $timeB <=> $timeA,
        };
    }
}
