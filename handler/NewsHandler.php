<?php

namespace App\handler;

use App\inc\news\CompetitionRules;
use App\inc\news\NextRound;
use App\inc\news\Ranking;
use App\inc\news\StartTournament;
use App\inc\news\TournamentChampion;
use App\model\mo_news;

class NewsHandler
{
    public function handle(string $action,array $data)
    {
        $handlers = [
            mo_news::ACTIONS[mo_news::ACT_START_TOURNAMENT]           => StartTournament::class,
            mo_news::ACTIONS[mo_news::ACT_TOURNAMENT_CHAMPION]        => TournamentChampion::class,
            mo_news::ACTIONS[mo_news::ACT_NEXT_ROUND]                 => NextRound::class,
            mo_news::ACTIONS[mo_news::ACT_COMPETITION_RULES]          => CompetitionRules::class,
            mo_news::ACTIONS[mo_news::ACT_RANKING]                    => Ranking::class,
        ];

        $handlerClass = $handlers[$action] ?? null;

        if (!$handlerClass) {
            return "هندلری برای این اکشن وجود ندارد";
        }

        return (new $handlerClass())->registerNews($data);

    }
}