<?php

namespace App\model;

use AsInc\Helper;

class mo_news extends model
{
    const CAT_TOURNAMENT = 'TOURNAMENT';
    const CAT_PLAYER     = 'PLAYER';

    const CAT_RULES      = 'RULES';

    const ACT_TOURNAMENT_CHAMPION    = 'PLAYER_CHAMPION';
    const ACT_START_TOURNAMENT       = 'START_TOURNAMENT';
    const ACT_NEXT_ROUND             = 'NEXT_ROUND';
    const ACT_COMPETITION_RULES      = 'COMPETITION_RULES';

    const ACT_RANKING                = 'RANKING';

    const CATEGORIES         = [
        self::CAT_TOURNAMENT => 'تورنومنت',
        self::CAT_PLAYER     => 'بازیکن',
        self::CAT_RULES      => 'قوانین و مقررات',
    ];
    const ACTIONS = [
        self::ACT_START_TOURNAMENT     => 'start_tournament',
        self::ACT_TOURNAMENT_CHAMPION  => 'tournament_champion',
        self::ACT_NEXT_ROUND           => 'next_round',
        self::ACT_COMPETITION_RULES    =>  'competition_rules',
        self::ACT_RANKING              =>  'ranking',

    ];
}
