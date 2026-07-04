<?php

namespace App\inc\news;

use App\model\mo_match;
use App\model\mo_news;
use App\traits\NewsTrait;

class Ranking
{
    use NewsTrait;

    private const TAXONOMY_NAME = 'mo_news_category';
    private const CATEGORY      = mo_news::CATEGORIES[mo_news::CAT_TOURNAMENT];

    protected function generateTitle(array $data): string
    {
        // عنوان ساده و خبری
        return sprintf('اعلام رنکینگ نهایی تورنمنت %s', $data['title']);
    }

    protected function generateBody(array $data): string
    {
        $rankingText = $this->buildRankingText($data['ranking']);

        $body = sprintf(
            "تورنمنت بزرگ %s به پایان رسید و نتایج نهایی مشخص شد.
پس از رقابتی نفس‌گیر در مراحل مختلف، بازیکنان برتر این دوره به شرح زیر معرفی شدند:

%s

این نتایج حاصل هفته‌ها تلاش و رقابت فشرده بین بازیکنان بود و نشان‌دهنده‌ی سطح بالای مهارت و استراتژی در این تورنمنت است.
هواداران می‌توانند در دوره‌های بعدی، شاهد رقابت دوباره‌ی این بازیکنان و ظهور چهره‌های جدید باشند.
گزارش تصویری و آماری کامل از این تورنمنت به زودی در دسترس عموم قرار خواهد گرفت.",
            $data['title'],
            $rankingText
        );

        return $body;
    }

    /**
     * از روی آرایه رنکینگ، متن قابل‌نمایش (لیستی از رتبه‌ها و اسامی) می‌سازد.
     *
     * @param array $ranking
     * @return string
     */
    private function buildRankingText(array $ranking): string
    {
        $lines       = [];
        $groupedByRank = [];

        // گروه‌بندی نام‌ها بر اساس رتبه (چون ممکنه چند نفر رتبه مشترک داشته باشن)
        foreach ($ranking as $item) {
            $groupedByRank[$item['rank']][] = $item['name'];
        }

        ksort($groupedByRank);

        foreach ($groupedByRank as $rank => $names) {
            $namesText = implode('، ', $names);
            $lines[]   = sprintf('رتبه %d: %s', $rank, $namesText);
        }

        return implode("\n", $lines);
    }




    public function registerNews(array $data): string
    {
        $handler = new \App\inc\RankingHandler();
        $result  = $handler->getWinnersRanking($data['match_id']);

        $data['title'] = $result['match_name'];
        $title = $this->generateTitle($data);

        $data['ranking'] = $result['ranking'];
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
                'related_match_id' => $data['match_id'],
            ],
        ];

        $saved = $this->saveNews($newsData);

        return $saved ? 'خبر با موفقیت ثبت شد' : 'خطا در ثبت خبر';
    }
}