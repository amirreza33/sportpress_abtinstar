<?php

namespace App\controller;

use App\inc\Frontend\Components\MatchComponent;
use App\inc\Repository\MatchRepository;
use App\inc\Status\MatchStatus;
use App\model\mo_match;
use App\model\round1MatchesModel;
use App\model\user;

class matchesController
{

    protected $repo;
    protected $matchModel;
    protected $component;
    public function __construct()
    {
        $this->repo = new MatchRepository();
        $this->matchModel = new mo_match();
        $this->component = new MatchComponent(new MatchStatus());
    }

    public function get_terms()
    {
        $taxonomies = ['gender', 'competition_type'];
        $terms = $this->matchModel->get_terms($taxonomies);
        return $terms;
    }
    public function get_matches($filter = [])
    {
        // صفحه اول با GET باز می‌شود تا لینک فیلترشده قابل اشتراک باشد؛
        // درخواست AJAX همچنان فیلترها را از آرگومان متد دریافت می‌کند.
        $formData = !empty($filter) ? $filter : $_GET;
        $current_page = 1;
        if (!empty($filter))
        {
            $current_page = isset($filter['page_num']) ? max(1, intval($filter['page_num'])) : 1;
        }
        else {
            $current_page = isset($formData['page_num']) ? max(1, intval($formData['page_num'])) : 1;
        }
        $data['current_page'] = $current_page;

// تعداد آیتم‌ها در هر صفحه
        $per_page = 12;
        $page_id                              = get_option('as_player_single_page_id');
        $player_single_page_url              = get_permalink($page_id);

        $page_id                              = get_option('as_games_match_page_id');
        $games_match_page_url                 = get_permalink($page_id);
        $matches = $this->repo->getFinishedMatches($formData,$current_page,$per_page);
        foreach ($matches['data'] as &$match)
        {
            $match->url = add_query_arg('match_id', $match->ID, $games_match_page_url);
            $match->thumbnail = ! empty( $match->thumbnail ) ? $match->thumbnail : AS_DIR_VIEW_URL . 'assets/images/default_img_match.jpeg';
        }

        $data['matches'] = $matches;
        $match_ids = array_column($matches['data'], 'ID');
        $repo    = new round1MatchesModel();
        $users   = [];
        if (!empty($match_ids))
        {
            $match_rows = $repo->getMatchesLast7ByTime($match_ids);
            $users = $this->groupAndFilterUniquePlayers($match_rows,$player_single_page_url);
        }
        $near_end_double_matches = $this->getNearEndDoubleEliminationMatchIds($matches['data'] ?? []);
        $data['terms'] = $this->get_terms();

        $data['users']    = $users;
        $data['formData'] = $formData;

        $data['match_types'] = mo_match::$valid_types;

        $data['selectedGender']          = $this->get_term_name($formData,$data,'gender');
        $data['selectedCompetitionType'] = $this->get_term_name($formData,$data,'competition_type');


        $data['html'] = $this->component->render_list([
            'matches' => $data['matches']['data'] ?? [],
            'users'   => $users,
            'near_end_double_matches' => $near_end_double_matches,
        ]);

        return $data;
    }

    /**
     * فقط برای لیست عمومی مسابقات، مسابقات دوحذفی نزدیک به پایان را مشخص می‌کند.
     * این متد در منطق تولید یا پیشبرد جدول مسابقات دخالتی ندارد.
     */
    private function getNearEndDoubleEliminationMatchIds(array $matches): array
    {
        global $wpdb;

        $near_end = [];
        $round_table = $wpdb->prefix . 'round1_matches';

        foreach ($matches as $match) {
            $match_id = (int) ($match->ID ?? 0);
            if ($match_id <= 0) {
                continue;
            }

            $knockout_type = get_post_meta($match_id, 'knockout_table_type', true);
            if (!in_array($knockout_type, ['doubleElimination', 'doubleEliminationGroup'], true)) {
                continue;
            }

            if (($match->status ?? '') === MatchStatus::ENDED) {
                $near_end[] = $match_id;
                continue;
            }

            $game_ids = $wpdb->get_col($wpdb->prepare(
                "SELECT DISTINCT game_id
                 FROM {$round_table}
                 WHERE match_id = %d AND game_id IS NOT NULL AND game_id > 0",
                $match_id
            ));

            $pending_games = 0;
            foreach ($game_ids as $game_id) {
                if ((int) get_post_meta((int) $game_id, 'final_winner_id', true) <= 0) {
                    $pending_games++;
                }
            }

            if ($pending_games <= 2) {
                $near_end[] = $match_id;
            }
        }

        return $near_end;
    }

    public function get_term_name($formData,$data,$key)
    {
        if (isset($formData[$key]) && isset($data['terms'][$key]))
        {
            foreach ($data['terms'][$key] as $term)
            {
                if ($term['id'] == $formData[$key])
                {
                    return $term['name'];
                }
            }
        }
        return '';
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
    public function groupAndFilterUniquePlayers(array $matches,$player_single_page_url = ''): array
    {
        $user = new user();
        $grouped_items = [];
        $unique_player_ids = []; // استفاده از کلیدهای آرایه به جای in_array (بسیار سریع‌تر)
        $final_result = [];
        $match_types = [];

        $r = [];
        // 1. فاز گروه‌بندی اولیه (مشابه بخش اول کد شما)
        // گروه‌بندی بر اساس match_id و round_number
        foreach ($matches as $match) {
            $playerId = (string)$match->player_id;
            $grouped_items[(string)$match->match_id][(string)$match->round_number][$match->table_type][] = $playerId;
            if (!is_null($match->match_type)) $match_types[$match->match_id] = $match->match_type;
        }

        // 2. فاز فیلتر تکراری‌ها و ساخت آرایه نهایی
        foreach ($grouped_items as $match_id => $rounds) {
            $unique_player_ids = [];//

            // دوحذفی منطق رتبه‌بندی مستقلی دارد: اگر فینال کامل شده باشد،
            // نفرات باید مستقیماً از برنده و بازنده فینال خوانده شوند؛ در غیر
            // این صورت صدر براکت برنده و صدر براکت بازنده نمایش داده می‌شود.
            // تک‌حذفی و لیگ عمداً وارد این مسیر نمی‌شوند.
            if (($match_types[$match_id] ?? '') === 'doubleElimination') {
                $placements = $this->getDoubleEliminationPlacements(
                    (int) $match_id,
                    $player_single_page_url
                );

                if (!empty($placements)) {
                    $final_result[$match_id]['final'] = $placements;
                }

                continue;
            }

            // **مرتب‌سازی موقت راندها:** این کار تضمین می‌کند که بازیکنان تکراری ابتدا در راندهای بالاتر (کلیدهای بزرگتر) چک شوند.
            // این یک مرحله اضافی است که فیلترینگ بازیکنان را دقیق‌تر می‌کند.
            krsort($rounds);
            $number = 0;

            foreach ($rounds as $round_number => $player_ids) {

                // فیلتر کردن player_id ها در این گروه
                foreach ($player_ids as $type=>$ids) {

                    foreach ($ids as $player_id)
                    {
                        // چک کردن سریع با استفاده از isset به جای in_array
                        if ($type == 'loser' || !isset($unique_player_ids[$player_id])) {
                            // ثبت بازیکن در لیست بازیکنان مشاهده شده
                             $unique_player_ids[$player_id] = true;
                            // اگر بازیکن قبلاً در هیچ جای دیگری از نتایج ثبت نشده باشد
                            $name = $user->get_player_name('ddd', $player_id);
                            if ($name == 'نامشخص')
                            {
                                continue ;
                            }

                            $user_id     = get_post_meta( $player_id, 'user_id', true );
                            $url = add_query_arg( 'player_id', $user_id, $player_single_page_url );
                            $item = [
                                'player_id' => $player_id,
                                'name'      => $name,
                                'url'       => $url
                            ];

                            if (isset($match_types[$match_id]))
                            {
                                if ($match_types[$match_id] == 'Knockout' && $number <= 3)
                                {
                                    $final_result[$match_id][$round_number][] = $item;
                                    $number++;
                                }
                                if ($match_types[$match_id] == 'Knockout' && $number >= 4)
                                {
                                    break 2;
                                }
                                if ($match_types[$match_id] == 'doubleElimination')
                                {
                                    if ($number == 0 && $type == 'winner')
                                    {
                                        $final_result[$match_id][$round_number][] = $item;
                                        $number++;
                                    }
                                    else if ($number == 1 && $type == 'loser')
                                    {
                                        $final_result[$match_id][$round_number][] = $item;
                                        $number++;
                                    }
                                    if ($number >=3 )
                                    {
                                        break 2;
                                    }
                                }

                            }

                        }

                    }
                }
            }

        }

        return $final_result;
    }

    /**
     * تعیین نفرات قابل نمایش برای مسابقه دوحذفی.
     *
     * اگر بازی فینال دارای winner و loser باشد، همان دو نفر رتبه‌های ۱ و ۲
     * هستند. پیش از تکمیل فینال، آخرین برنده‌ی براکت برنده و آخرین برنده‌ی
     * براکت بازنده به‌ترتیب نمایش داده می‌شوند.
     */
    private function getDoubleEliminationPlacements(int $match_id, string $player_single_page_url): array
    {
        $games = get_posts([
            'post_type'      => 'mo_game',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'fields'         => 'ids',
            'meta_query'     => [
                [
                    'key'     => 'match_id',
                    'value'   => $match_id,
                    'compare' => '=',
                ],
            ],
        ]);

        if (empty($games)) {
            return [];
        }

        $final_winner = 0;
        $final_loser  = 0;
        $leaders      = [
            'winner' => null,
            'loser'  => null,
        ];

        foreach ($games as $game_id) {
            $table_type = (string) get_post_meta($game_id, 'table_type', true);
            $winner_id  = (int) get_post_meta($game_id, 'final_winner_id', true);
            $loser_id   = (int) get_post_meta($game_id, 'final_loser_id', true);

            if ($table_type === 'final' && $winner_id > 0 && $loser_id > 0) {
                $final_winner = $winner_id;
                $final_loser  = $loser_id;
                continue;
            }

            if (!in_array($table_type, ['winner', 'loser'], true) || $winner_id <= 0) {
                continue;
            }

            $round_number = (int) get_post_meta($game_id, 'round_number', true);
            $current      = $leaders[$table_type];

            if ($current === null
                || $round_number > $current['round_number']
                || ($round_number === $current['round_number'] && (int) $game_id > $current['game_id'])) {
                $leaders[$table_type] = [
                    'player_id'   => $winner_id,
                    'round_number'=> $round_number,
                    'game_id'     => (int) $game_id,
                ];
            }
        }

        $player_ids = $final_winner > 0 && $final_loser > 0
            ? [$final_winner, $final_loser]
            : array_values(array_filter([
                $leaders['winner']['player_id'] ?? 0,
                $leaders['loser']['player_id'] ?? 0,
            ]));

        $placements = [];
        foreach ($player_ids as $player_id) {
            $player_name = (new user())->get_player_name('ddd', (int) $player_id);
            if ($player_name === 'نامشخص' || $player_name === '') {
                continue;
            }

            $user_id = get_post_meta((int) $player_id, 'user_id', true);
            $placements[] = [
                'player_id' => (int) $player_id,
                'name'      => $player_name,
                'url'       => add_query_arg('player_id', $user_id, $player_single_page_url),
            ];
        }

        return $placements;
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
