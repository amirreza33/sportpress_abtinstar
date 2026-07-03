<?php

namespace App\inc\news;

use App\inc\MatchPlayers;
use App\model\mo_match;
use App\model\mo_news;
use App\traits\NewsTrait;

class StartTournament
{
    use NewsTrait;

    private const TAXONOMY_NAME = 'mo_news_category';
    private const CATEGORY      = mo_news::CATEGORIES[mo_news::CAT_TOURNAMENT];

    protected function generateTitle(array $data): string
    {
        return sprintf('آغاز رقابت‌های تورنمنت بزرگ %s با حضور ستارگان اسنوکر', $data['title']);
    }

    protected function generateBody(array $data): string
    {
        $playersList = '';
        if (!empty($data['players'])) {
            // کپی آرایه برای اینکه آرایه اصلی تغییر نکنه
            $playersCopy = $data['players'];

            // آخرین مورد رو جدا می‌کنیم
            $last = array_pop($playersCopy);

            // اگر فقط یک مورد بود
            if (empty($playersCopy)) {
                $playersList = $last;
            } else {
                // بقیه رو با کاما جدا می‌کنیم و آخرش «و» + آخرین مورد
                $playersList = implode(' , ', $playersCopy) . ' و ' . $last;
            }
        }

        $body = sprintf(
            "تورنمنت معتبر %s  با شکوه و هیجان فراوان آغاز به کار کرد. 
            این رویداد بزرگ که مورد انتظار هواداران و علاقه‌مندان به رشته اسنوکر بود، 
            با حضور بازیکنان حرفه‌ای و بااستعدادی چون %s برگزار شد. 
            در مراسم افتتاحیه، بازیکنان با نمایش مهارت‌های خود، جو مسابقات را پرشورتر کردند. 
            این تورنمنت فرصتی عالی برای سنجش قدرت فنی و تاکتیکی شرکت‌کنندگان در سطح بین‌المللی است. 
            انتظار می‌رود در روزهای آینده، رقابت‌های نفس‌گیری در این تورنمنت شاهد باشیم. 
            نتایج اولیه و گزارش‌های کامل از این مسابقات به زودی در بخش اخبار منتشر خواهد شد.",
            $data['title'],
            $playersList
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

        $title = $this->generateTitle(['title' => $matchPost->post_title]);
        $body  = $this->generateBody([
            'date'    => $matchPost->post_date_gmt,
            'players' => $players,
            'title' => $matchPost->post_title
        ]);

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
