<?php

namespace App\inc\news;

use App\inc\MatchPlayers;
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
        // عنوان جذاب و کوتاه
        return sprintf('تاج‌گذاری %s در تورنمنت %s', $data['tournament_champion_name'], $data['match_title']);
    }

    protected function generateBody(array $data): string
    {
        $playerCount = count($data['players']); // تعداد بازیکنان رو دقیق می‌گیریم
        $playersList = '';
        if (!empty($data['players'])) {
            $last = array_pop($data['players']);
            $playersList = empty($data['players'])
                ? $last
                : implode(' , ', $data['players']) . ' و ' . $last;
        }

        // متن بلند و توصیفی
        $body = sprintf(
            "تورنمنت بزرگ %s با حضور %d بازیکن حرفه‌ای و پرشور به پایان رسید. 
            در این رقابت‌های نفس‌گیر که با مهارت‌های بالا و استراتژی‌های پیچیده همراه بود، 
            بازیکنان %s به میدان رفتند تا بهترین خود را ارائه دهند. 
            پس از روزها رقابت فشرده و نمایش درخشانی از توانایی‌های فنی، 
            %s توانست با غلبه بر حریفان قدرتمند خود، جام قهرمانی را به گردن آویزد. 
            این پیروزی نه تنها نتیجه‌ی تلاش‌های شبانه‌روزی، بلکه نشان‌دهنده‌ی تسلط کامل بر تکنیک‌های اسنوکر است. 
            هواداران و تحلیلگران، این قهرمانی را یکی از درخشان‌ترین دوران‌های ورزشی این رشته می‌دانند. 
            جشن پیروزی و اهدای جوایز با حضور مسئولین و هواداران با شکوه برگزار شد.",
            $data['match_title'],
            $playerCount,
            $playersList,
            $data['tournament_champion_name']
        );

        return $body;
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

        $data['match_title'] = $matchPost->post_title;
        $title = $this->generateTitle($data);

        $data['players'] = $players;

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
                'related_user_id' => $data['tournament_champion_id'],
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
