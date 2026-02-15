<?php

namespace App\inc;

class EliminationCalculator
{
    public function calculateTotalRounds(int $firstRoundCount, string $table_type = null): int
    {
        if (!$firstRoundCount || $firstRoundCount < 1) {
            return 0;
        }
        $count = (int) $firstRoundCount;
        $rounds = 0;
        while ($count > 1) {
            $rounds++;
            $count = (int) ceil($count / 2);
        }

        // برای losers' bracket، معمولاً 1-2 راند بیشتر (بسته به تعداد تیم‌ها)
        if ($table_type === 'loser') {
            $rounds += 1; // ساده: losers طولانی‌تره
        }

        return $rounds + 1;
    }

    public function calculateGamesByParticipants($participantsCount)
    {
        $count = (int) $participantsCount;
        while ($count > 1) {
            $count = (int) ceil($count / 2);
        }
        return $count;
    }

    public function calculateTotalRoundsWithFirstRoundCount($firstRoundCount)
    {
        $totalRounds = 0;
        $count = (int) $firstRoundCount;
        while ($count > 1) {
            $totalRounds++;
            $count = (int) ceil($count / 2);
        }
        return $totalRounds;
    }

    public function positionNextRound($pos1,$pos2)
    {
        // محاسبه جایگاه در راند بعدی بر اساس فرمول bracket
        $minPos = min($pos1, $pos2 ?? $pos1);
        $positionNextRound = (int) ceil($minPos / 2);
        return $positionNextRound;
    }
}