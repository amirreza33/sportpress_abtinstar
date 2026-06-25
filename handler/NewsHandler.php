<?php

namespace App\handler;

use App\inc\news\StartTournament;
use App\inc\news\TournamentChampion;
use App\model\mo_news;

class NewsHandler
{
    public function handle($action,$data)
    {
        $handlers = [
            mo_news::ACTIONS['START_TOURNAMENT']    => StartTournament::class,
            mo_news::ACTIONS['Tournament_Champion'] => TournamentChampion::class
        ];

        $handlerClass = $handlers[$action] ?? null;

        if (!$handlerClass) {
            return "هندلری برای این اکشن وجود ندارد";
        }

        return (new $handlerClass())->registerNews($data);

    }
}