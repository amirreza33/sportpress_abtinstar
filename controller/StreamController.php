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
        $search      = sanitize_text_field(wp_unslash($_GET['search'] ?? ''));
        // جست‌وجو بعد از ساخت پاسخ انجام می‌شود تا عنوان مسابقه و نام بازیکنان
        // نیز قابل جست‌وجو باشند، نه فقط عنوان پست بازی.
        $gameIds     = $this->gameHelper->getUnfinishedGameIds();
        $games       = $this->buildGamesResponse($gameIds);

        if ($search !== '') {
            $needle = $this->normalizeSearch($search);
            $games = array_values(array_filter($games, function (array $game) use ($needle): bool {
                $haystack = $this->normalizeSearch(implode(' ', [
                    $game['match_title'] ?? '',
                    $game['player_one']['display_name'] ?? '',
                    $game['player_two']['display_name'] ?? '',
                    (string)($game['game_id'] ?? ''),
                ]));
                return $needle === '' || str_contains($haystack, $needle);
            }));
        }

        usort($games, fn($a, $b) => $this->sortByStartDate($a, $b));

        $totalGames = count($games);
        $offset = ($currentPage - 1) * $this->perPage;
        $games = array_slice($games, $offset, $this->perPage);

        $data['pagination'] = $this->paginate($totalGames, $this->perPage, $currentPage);
        $data['games'] = $games;
        $data['search'] = $search;
        if (empty($data['games'])) {
            $data["display_notice"] = $this->notice->show_notices_bootrtrap($this->notice);
        }

        $this->render_view("stream", $data);
    }

    /**
     * تابع صفحه بندی ساده
     */
    private function paginate($totalItems, $perPage, $currentPage)
    {
        $paginator = new PanelPaginator();
        return $paginator->paginationInfo($totalItems, $perPage, $currentPage);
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

    private function normalizeSearch(string $value): string
    {
        $value = mb_strtolower(trim($value), 'UTF-8');
        return preg_replace('/\s+/u', ' ', $value) ?? $value;
    }
}
