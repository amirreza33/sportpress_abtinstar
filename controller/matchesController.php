<?php

namespace App\controller;

use App\inc\Repository\MatchRepository;
use App\inc\Repository\Round1MatchesRepository;
use App\model\mo_match;
use App\model\round1MatchesModel;
use App\model\user;

class matchesController
{

    protected $repo;
    public function __construct()
    {
        $this->repo = new MatchRepository();
    }
    public function get_matches()
    {

        $current_page = isset($_GET['page_num']) ? max(1, intval($_GET['page_num'])) : 1;
// تعداد آیتم‌ها در هر صفحه
        $per_page = 10;
        $matches = $this->repo->getFinishedMatches($current_page,$per_page);
        $data['matches'] = $matches;;
        $match_ids = array_column($matches['data'], 'ID');
        $repo    = new round1MatchesModel();
        $matches = $repo->getMatchesLast7ByTime($match_ids);
        $users = $this->groupAndFilterUniquePlayers($matches);

        $data['users'] = $users;
//        $matches = $this->get_users($matches);
        return $data;
    }

    public function get_users($ids)
    {
        $user = new user();
        foreach ($ids as $id)
        {
            foreach ($id as $j)
            {
                foreach ($j as &$i)
                {
                    $i = $user->get_player_name('ddd',$i);
                }
            }
        }
    }

    /**
     * گروه‌بندی مسابقات بر اساس match_id و round_number
     * و اطمینان از اینکه هر player_id فقط یک بار در کل آرایه نهایی وجود داشته باشد.
     *
     * @param array $matches آرایه‌ای از آبجکت‌ها شامل رکوردهای مسابقه.
     * @return array آرایه گروه‌بندی شده و فیلتر شده.
     */
    public function groupAndFilterUniquePlayers(array $matches): array
    {
        $user = new user();
        $grouped_items = [];
        $unique_player_ids = []; // استفاده از کلیدهای آرایه به جای in_array (بسیار سریع‌تر)
        $final_result = [];

        // 1. فاز گروه‌بندی اولیه (مشابه بخش اول کد شما)
        // گروه‌بندی بر اساس match_id و round_number
        foreach ($matches as $match) {
            // اطمینان از اینکه player_id یک string/int معتبر است
            $playerId = (string)$match->player_id;
            $grouped_items[(string)$match->match_id][(string)$match->round_number][] = $playerId;

        }
        var_dump($grouped_items);

        // 2. فاز فیلتر تکراری‌ها و ساخت آرایه نهایی
        foreach ($grouped_items as $match_id => $rounds) {
            // **مرتب‌سازی موقت راندها:** این کار تضمین می‌کند که بازیکنان تکراری ابتدا در راندهای بالاتر (کلیدهای بزرگتر) چک شوند.
            // این یک مرحله اضافی است که فیلترینگ بازیکنان را دقیق‌تر می‌کند.
            krsort($rounds);
            foreach ($rounds as $round_number => $player_ids) {

                // فیلتر کردن player_id ها در این گروه
                foreach ($player_ids as $player_id) {

                    // چک کردن سریع با استفاده از isset به جای in_array
                    if (!isset($unique_player_ids[$player_id])) {
                        // اگر بازیکن قبلاً در هیچ جای دیگری از نتایج ثبت نشده باشد
                        $name = $user->get_player_name('ddd',$player_id);
                        $item = [
                            'player_id' => $player_id,
                            'name'      => $name
                        ];
                        $final_result[$match_id][$round_number][] = $item;


                        // ثبت بازیکن در لیست بازیکنان مشاهده شده
                        $unique_player_ids[$player_id] = true;
                    }
                }
            }
        }

        return $final_result;
    }
    public function sort($matches)
    {
        $items = [];
        $result = [];
        $array = [];
        foreach ($matches as $match) $items[$match->match_id][$match->round_number][] =  $match->player_id;

        foreach ($items as $key=>$item)
        {
            foreach ($item as $k=>$i)
            {
                foreach ($i as $j)
                {
                    if (!in_array($j,$array))
                    {
                        $result[$key][$k][] = $j;
                    }
                    $array[] = $j;
                }

            }

        }
        return $result;
    }

}