<?php

namespace App\inc;

use App\model\mo_match;
use App\model\round1MatchesModel;
use App\model\user;

class RankingHandler
{
    /**
     * نام جدول اصلی راندها (بدون پیشوند wpdb).
     */
    private const MATCHES_TABLE = 'mo_round1_matches';

    /**
     * نوع جدول برای بازیکنان برنده.
     */
    private const TABLE_TYPE_WINNER = 'winner';

    /**
     * برچسبی که برای بازیکن ناشناس برگردانده می‌شود.
     */
    private const UNKNOWN_PLAYER_LABEL = 'نامشخص';

    private $modelMatch;
    private $modelRound1;

    public function __construct()
    {
        $this->modelMatch = new mo_match();
        $this->modelRound1 = new round1MatchesModel();
    }

    /**
     * رنکینگ بازیکنان برنده یک مسابقه را برمی‌گرداند.
     *
     * مراحل:
     * 1. مسابقه با آی‌دی داده‌شده واکشی و اعتبارسنجی می‌شود (باید از نوع mo_match باشد).
     * 2. بررسی می‌شود که مسابقه تمام شده باشد.
     * 3. رکوردهای جدول mo_round1_matches با match_id مشخص و table_type = winner
     *    واکشی و بر اساس round_number به‌صورت نزولی مرتب می‌شوند.
     * 4. در حین پیمایش، اگر player_id یک ردیف قبلاً دیده شده باشد (در راند بالاتر)، آن ردیف نادیده گرفته می‌شود.
     *
     * @param int $matchId شناسه پست مسابقه
     * @return array<int, array{rank:int, player_id:string, name:string, round:int}>
     */
    public function getWinnersRanking(int $matchId): array
    {
        $matchPost = $this->getValidatedMatchPost($matchId);
        if ($matchPost === null) {
            return [];
        }
        if (!$this->isMatchFinished($matchId)) {
            return [];
        }

        $matches = $this->modelRound1->get_matches_by_filters([
            'match_id'   => $matchId,
            'table_type' => self::TABLE_TYPE_WINNER,
        ]);

        if (empty($matches)) {
            return [];
        }

        // اطمینان از مرتب‌سازی نزولی بر اساس round_number (حتی اگر کوئری هم مرتب کرده باشد)
        usort($matches, function ($a, $b) {
            return (int) $b->round_number <=> (int) $a->round_number;
        });

        return [
            'match_name' => $matchPost->post_title,
            'ranking'    => $this->buildWinnersRanking($matches)
        ];

    }



    /**
     * پست مسابقه را واکشی و نوع آن را تأیید می‌کند.
     *
     * @param int $matchId
     * @return \WP_Post|null
     */
    private function getValidatedMatchPost(int $matchPostId): ?\WP_Post
    {
        $post = $this->modelMatch::getById($matchPostId);
        return $post;
    }

    private function isMatchFinished($matchPostId): bool
    {
        $is_end = $this->modelMatch->is_match_ended($matchPostId);
        return $is_end;
    }

    /**
     * از روی رکوردهای مرتب‌شده (نزولی بر اساس راند)، رنکینگ نهایی و بدون تکرار بازیکن می‌سازد.
     *
     * @param array<int, object> $matches رکوردهای مرتب‌شده بر اساس round_number DESC
     * @return array<int, array{rank:int, player_id:string, name:string, round:int}>
     */
    private function buildWinnersRanking(array $matches): array
    {
        $user          = new user();
        $seenPlayerIds = [];
        $ranking       = [];

        foreach ($matches as $match) {
            $playerId = (string) $match->player_id;

            // اگر این بازیکن قبلاً در یک راند بالاتر ثبت شده، این ردیف نادیده گرفته می‌شود
            if (isset($seenPlayerIds[$playerId])) {
                continue;
            }
            $seenPlayerIds[$playerId] = true;

            $name = $user->get_player_name('ddd', $playerId);
            if ($name === self::UNKNOWN_PLAYER_LABEL) {
                continue;
            }

            $ranking[] = [
                'rank'      => count($ranking) + 1,
                'player_id' => $playerId,
                'name'      => $name,
                'round'     => (int) $match->round_number,
            ];
        }

        return $ranking;
    }
}