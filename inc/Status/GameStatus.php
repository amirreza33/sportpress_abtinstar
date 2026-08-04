<?php

namespace App\inc\Status;

class GameStatus
{
    public const PENDING = 'pending';
    public const MO_END = 'mo_end';

    public function is_pending( string $status ): bool {
        return $status === self::PENDING;
    }

    public function is_mo_end( string $status ): bool {
        return $status === self::MO_END;
    }
}