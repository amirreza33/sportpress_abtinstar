<?php

namespace App\inc\news;

use App\model\mo_match;
use App\model\mo_news;
use App\traits\NewsTrait;

class TournamentChampion
{

    use NewsTrait;

    private const TAXONOMY_NAME = 'mo_news_category';
    private const CATEGORY      = mo_news::CATEGORIES[mo_news::CAT_PLAYER];

    protected function generateTitle(array $data): string
    {
        return sprintf('%s قهرمان شد!!', $data['tournament_champion_name']);
    }

    protected function generateBody(array $data): string
    {

        $date = jdate('Y F d H:i:s', strtotime($data['date']));

        return sprintf(
            '%s در مسابقه %s که %s بازیکن‌ها بازی می‌کردند قهرمان شد. این مسابقه در تاریخ %s برگزار شد',
            $data['tournament_champion_name'],
            $data['match_title'],
            implode(' و ', $data['players']),
            $date
        );


    }

    public function registerNews(array $data): string
    {
        $matchId = $data['match_id'] ?? 0;

        if (!$matchId) {
            return 'شناسه مسابقه معتبر نیست';
        }

        $matchPost = mo_match::getById($matchId);

        if (is_null($matchPost)) {
            return 'مسابقه مورد نظر یافت نشد';
        }

        $players     = $this->getRegisteredPlayers($matchId, false, true);
        $playerNames = implode(', ', $players);

        $title = $this->generateTitle($data);

        $data['date'] = $matchPost->post_date_gmt;
        $data['players'] = $players;
        $data['match_title'] = $matchPost->post_title;

        $body  = $this->generateBody($data);

        $newsData = [
            'post_title'   => $title,
            'post_content' => $body,
            'post_type'    => 'mo_news',
            'post_status'  => 'publish',
            'post_author'  => get_current_user_id(),
            'taxonomy'     => self::TAXONOMY_NAME,  // اینو اضافه کن
            'term'         => self::CATEGORY,
            'meta'         => [
                'related_match_id' => $matchPost->ID,
            ],
        ];

        $saved = $this->saveNews($newsData);

        return $saved ? 'خبر با موفقیت ثبت شد' : 'خطا در ثبت خبر';
    }

    private function getRegisteredPlayers(int $matchId, bool $paid = false, bool $verify = false): array
    {
        $matchPlayers = new MatchPlayers();
        return $matchPlayers->getRegisteredPlayerNames($matchId, $paid, $verify);
    }
}
