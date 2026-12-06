<?php

namespace App\inc;

use InvalidArgumentException;

/**
 * ساختار ثابت جدول دوحذفی استاندارد، مستقل از WordPress و دیتابیس.
 */
final class DoubleEliminationBracket
{
    /** @param array<int, int|string|null> $positions */
    public function build(array $positions): array
    {
        return $this->buildDefinition($positions)['games'];
    }

    /**
     * ساخت گراف کامل WB/LB از جایگاه‌های دستی راند اول.
     * برای N=8، LB به ترتیب کراس‌اور و ادغام ساخته می‌شود.
     */
    public function buildDefinition(array $positions): array
    {
        $size = count($positions);
        $this->validateSize($size);
        $players = $this->normalizePositions($positions, $size);
        $games = [];
        $winnerRounds = [];

        for ($round = 1, $matchCount = intdiv($size, 2); $matchCount >= 1; $round++, $matchCount = intdiv($matchCount, 2)) {
            for ($position = 1; $position <= $matchCount; $position++) {
                $id = "winner:$round:$position";
                $games[$id] = [
                    'slots' => $round === 1
                        ? [
                            ['player' => $players[$position * 2 - 1]],
                            ['player' => $players[$position * 2]],
                        ]
                        : [
                            ['winner' => $winnerRounds[$round - 1][($position * 2) - 2]],
                            ['winner' => $winnerRounds[$round - 1][($position * 2) - 1]],
                        ],
                    'bracket' => 'winner',
                    'round' => $round,
                    'position' => $position,
                ];
                $winnerRounds[$round][] = $id;
            }
        }

        $loserRounds = [];
        $previous = [];

        // LB1: بازنده‌های بازی‌های WB راند اول با هم جفت می‌شوند.
        foreach (array_chunk($winnerRounds[1], 2) as $index => $winnerPair) {
            $previous[] = $this->addGame($games, $loserRounds, 1, $index + 1, [
                ['loser' => $winnerPair[0]],
                ['loser' => $winnerPair[1]],
            ]);
        }

        $loserRound = 2;
        $winnerRoundCount = count($winnerRounds);

        // در هر راند WB، ابتدا کراس‌اور LB و سپس ادغام برنده‌های LB انجام می‌شود.
        for ($winnerRound = 2; $winnerRound <= $winnerRoundCount; $winnerRound++) {
            $incoming = $winnerRounds[$winnerRound];
            $crossed = [];

            foreach ($previous as $index => $source) {
                $incomingIndex = count($incoming) === 1 ? 0 : ($index ^ 1);
                $crossed[] = $this->addGame($games, $loserRounds, $loserRound, $index + 1, [
                    ['winner' => $source],
                    ['loser' => $incoming[$incomingIndex]],
                ]);
            }

            $previous = $crossed;
            if (count($previous) > 1) {
                $merged = [];
                foreach (array_chunk($previous, 2) as $index => $pair) {
                    $merged[] = $this->addGame($games, $loserRounds, $loserRound + 1, $index + 1, [
                        ['winner' => $pair[0]],
                        ['winner' => $pair[1]],
                    ]);
                }
                $previous = $merged;
                $loserRound += 2;
            } else {
                $loserRound++;
            }
        }

        $finalId = 'final:1:1';
        $games[$finalId] = [
            'slots' => [
                ['winner' => $winnerRounds[$winnerRoundCount][0]],
                ['winner' => $previous[0]],
            ],
            'bracket' => 'final',
            'round' => 1,
            'position' => 1,
        ];

        return [
            'size' => $size,
            'players' => $players,
            'games' => $games,
            'winner_rounds' => $winnerRounds,
            'loser_rounds' => $loserRounds,
            'final' => $finalId,
        ];
    }

    /** @param array<string, array<string, mixed>> $games */
    private function addGame(array &$games, array &$loserRounds, int $round, int $position, array $slots): string
    {
        $id = "loser:$round:$position";
        $games[$id] = [
            'slots' => $slots,
            'bracket' => 'loser',
            'round' => $round,
            'position' => $position,
        ];
        $loserRounds[$round][] = $id;
        return $id;
    }

    private function validateSize(int $size): void
    {
        if ($size < 8 || ($size & ($size - 1)) !== 0) {
            throw new InvalidArgumentException('تعداد جایگاه‌های راند اول باید توان دو و حداقل ۸ باشد.');
        }
    }

    /** @return array<int, int|null> */
    private function normalizePositions(array $positions, int $size): array
    {
        $players = [];
        $registered = [];

        for ($position = 1; $position <= $size; $position++) {
            if (!array_key_exists($position, $positions)) {
                throw new InvalidArgumentException('شماره جایگاه‌های راند اول باید از ۱ و پیوسته باشد.');
            }

            $value = $positions[$position];
            if ($value === null || $value === '' || $value === 'rest') {
                $players[$position] = null;
                continue;
            }

            if (filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false) {
                throw new InvalidArgumentException('شناسه بازیکن در راند اول معتبر نیست.');
            }

            $playerId = (int) $value;
            if (in_array($playerId, $registered, true)) {
                throw new InvalidArgumentException('هر بازیکن فقط یک بار می‌تواند در راند اول قرار بگیرد.');
            }

            $players[$position] = $playerId;
            $registered[] = $playerId;
        }

        if (count($registered) < 2) {
            throw new InvalidArgumentException('برای ساخت جدول دوحذفی حداقل دو بازیکن لازم است.');
        }

        return $players;
    }

    /** حل وضعیت گراف برای تست و لایه‌های بالاتر. */
    public function resolve(array $games, array $results = []): array
    {
        if (array_diff_key($results, $games) !== []) {
            throw new InvalidArgumentException('نتیجه‌ای برای بازی خارج از جدول ارسال شده است.');
        }

        // The definition is not guaranteed to be topologically ordered:
        // loser-bracket games can depend on a later winner-bracket entry.
        // Resolve whichever games are currently knowable and repeat until
        // no new outcome can be resolved. This is important for byes in
        // non-power-of-two tournaments and does not alter the bracket graph.
        $resolved = [];
        $pending = $games;
        do {
            $progress = false;
            foreach ($pending as $id => $game) {
                $first = $this->resolveSlot($game['slots'][0], $resolved);
                $second = $this->resolveSlot($game['slots'][1], $resolved);
                $winner = null;
                $loser = null;
                $status = 'waiting';

                if ($first['known'] && $second['known']) {
                    if ($first['player_id'] !== null && $second['player_id'] !== null) {
                        $status = 'ready';
                        if (array_key_exists($id, $results)) {
                            $candidate = (int) $results[$id];
                            if ($candidate !== $first['player_id'] && $candidate !== $second['player_id']) {
                                throw new InvalidArgumentException("برنده ثبت‌شده در بازی $id شرکت ندارد.");
                            }
                            $winner = $candidate;
                            $loser = $winner === $first['player_id'] ? $second['player_id'] : $first['player_id'];
                            $status = 'played';
                        }
                    } elseif ($first['player_id'] !== null || $second['player_id'] !== null) {
                        $winner = $first['player_id'] ?? $second['player_id'];
                        $status = 'bye';
                    } else {
                        $status = 'empty';
                    }
                }

                if ($status === 'waiting') {
                    continue;
                }

                if (array_key_exists($id, $results) && $status !== 'played') {
                    throw new InvalidArgumentException("بازی $id برای ثبت نتیجه آماده نیست.");
                }

                $resolved[$id] = [
                    'status' => $status,
                    'slots' => [$first, $second],
                    'winner' => $winner,
                    'loser' => $loser,
                ];
                unset($pending[$id]);
                $progress = true;
            }
        } while ($progress && !empty($pending));

        return $resolved;
    }

    private function resolveSlot(array $source, array $resolved): array
    {
        if (array_key_exists('player', $source)) {
            return ['known' => true, 'player_id' => $source['player']];
        }

        $outcome = array_key_first($source);
        $gameId = $source[$outcome];
        if (!isset($resolved[$gameId])) {
            return ['known' => false, 'player_id' => null];
        }

        $game = $resolved[$gameId];
        return [
            'known' => in_array($game['status'], ['played', 'bye', 'empty'], true),
            'player_id' => $game[$outcome],
        ];
    }
}
