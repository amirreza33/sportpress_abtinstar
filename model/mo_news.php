<?php

namespace App\model;

use AsInc\Helper;

class mo_news extends model
{
    const CAT_TOURNAMENT = 'TOURNAMENT';
    const CAT_PLAYER    = 'PLAYER';

    const CATEGORIES = [
        self::CAT_TOURNAMENT => 'تورنومنت',
        self::CAT_PLAYER     => 'بازیکن',
    ];
    const ACTIONS = [
        'START_TOURNAMENT' => 'start_tournament',
        'Tournament_Champion ' => 'tournament_champion',
    ];
}
