<?php

namespace App\inc\news;

use App\controller\eliminationTableHelper;
use App\inc\MatchPlayers;
use App\model\mo_match;
use App\model\mo_news;
use App\traits\NewsTrait;

class NextRound
{

    use NewsTrait;

    private const TAXONOMY_NAME = 'mo_news_category';
    private const CATEGORY      = mo_news::CATEGORIES[mo_news::CAT_TOURNAMENT];

    protected function generateTitle(array $data): string
    {
        // عنوان ساده و خبری
        return sprintf('گزارش کامل مرحله %s در تورنمنت %s', $data['step'], $data['title']);
    }

    protected function generateBody(array $data): string
    {
        $date = jdate('Y F d H:i:s', strtotime($data['date']));
        $playersList = implode(' و ', $data['players']);

        // متن بلندتر و با جزئیات بیشتر
        $body = sprintf(
            "تورنمنت بزرگ %s در تاریخ %s با حضور بازیکنان حرفه‌ای و پرشور برگزار شد. 
            در این مرحله که با هیجان و رقابت‌های نزدیک همراه بود، 
            بازیکنان %s به میدان رفتند و تلاش خود را برای پیشرفت به کار بستند. 
            این مسابقات نه تنها یک رویداد ورزشی، بلکه فرصتی برای نمایش مهارت‌ها و استراتژی‌های پیچیده بود. 
            با پایان یافتن این مرحله، نتایج نهایی اعلام شد و بازیکنان موفق به کسب امتیازات لازم برای صعود شدند. 
            هواداران می‌توانند در مراحل بعدی، شاهد درخشش بیشتر این ستاره‌ها باشند. 
            گزارش تصویری و آماری دقیق از این مسابقات به زودی در دسترس خواهد بود.",
            $data['title'],
            $date,
            $playersList,
            $data['step']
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
        
        $players     = $this->getRegisteredPlayers($matchId, $data['roundNumber'],  $data['table_type']);

        $data['title'] = $matchPost->post_title;
        $data['step']  = $this->isStep16($data);
        $title = $this->generateTitle($data);

        $data['date'] = $matchPost->post_date_gmt;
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
            ],
        ];

        $saved = $this->saveNews($newsData);

        return $saved ? 'خبر با موفقیت ثبت شد' : 'خطا در ثبت خبر';
    }

    private function getRegisteredPlayers($matchId, $currentRoundNumber, $table_type = 'winner')
    {
        global $wpdb;
        $table = $wpdb->prefix . 'round1_matches';

        // FIXED: rows با فیلتر table_type
        $rows = $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM $table WHERE match_id = %d AND round_number = %d AND (table_type = %s )",
            $matchId,
            $currentRoundNumber,
            $table_type
        ), ARRAY_A);

        $helper = new eliminationTableHelper();

        $displayName = [];
        foreach ($rows as $row)
        {
            $displayName[] = $helper->getDisplayName($row);
        }
        return $displayName;

    }

    private function isStep16($data)
    {
        if (!$data['firstRoundCount'] || $data['firstRoundCount'] < 1) {
            return 0; // اگر داده‌ای وجود ندارد، 0 برگردان
        }

        $count = (int)$data['firstRoundCount'];
        $rounds = 1;

        $data['roundNumber'] += 1;
//        // حلقه برای محاسبه تعداد راند‌ها تا رسیدن به 1
        while ($count > 1 && $rounds != $data['roundNumber']) {
            $rounds++;
            $count = (int)ceil($count / 2);
        }

        $isStep16 = $count;
        if ($isStep16 == 16) $text = 'یک شانزدهم';
        if ($isStep16 == 8) $text = 'یک هشتم';
        if ($isStep16 == 4) $text = 'یک چهارم';
        if ($isStep16 == 2) $text = 'نیمه نهایی';
        if ($isStep16 == 1) $text = 'فینال';

        return $text;
    }
}