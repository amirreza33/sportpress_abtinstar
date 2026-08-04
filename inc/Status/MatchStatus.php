<?php

namespace App\inc\Status;

class MatchStatus
{
    public const ENDED = 'end_match';

    public function is_ended( string $status ): bool {
        return $status === self::ENDED;
    }
}