<?php

namespace App\controller;

use App\model\mo_match;
use App\model\rankingModel;
use App\model\mo_game;
use App\model\user;
use AsInc\Helper;

/**
 * PlayerSingleController: کنترلر برای نمایش صفحه سینگل بازیکن
 * - بدون ارث‌بری از dashboard (عمومی).
 * - player_id از GET، می‌تواند user ID یا team ID (ID پست mo_team) باشد.
 * - داده‌ها: info (دینامیک)، total_score (جمع امتیاز کل)، games (لیست با جزئیات).
 * - استفاده: در تمپلیت، instance بساز و $data = $controller->index(); سپس از $data استفاده کن.
 */
class playerSingleController
{
    private $rankingModel;
    private $moGameModel;
    private $userModel;

    public function __construct()
    {
        $this->rankingModel = new rankingModel();
        $this->moGameModel = new mo_game();
        $this->userModel = user::get_instance();
    }

    /**
     * متد اصلی: گرفتن player_id، آماده‌سازی داده‌ها، return آرایه داده‌ها (بدون رندر)
     * @return array|void آرایه داده‌ها یا void در صورت خطا (پیام خطا echo می‌شود)
     */
    public function index()
    {
        $player_id = intval($_GET['player_id'] ?? 0);

        if (!$player_id) {
            // خطا: player_id نامعتبر
            echo '<p>شناسه بازیکن نامعتبر است.</p>';
            return;
        }

        // تشخیص نوع: اول چک پست mo_team، سپس user
        $player_type = $this->get_player_type($player_id);
        if (!$player_type) {
            // خطا: نه تیم نه کاربر
            echo '<p>بازیکن یافت نشد.</p>';
            return;
        }

        // آماده‌سازی داده‌ها
        $player_info = $this->get_player_info($player_id, $player_type);
        $total_score = $this->calculate_user_score($player_id); // امتیاز کل
        $player_games = $this->get_player_games($player_id);
        $player_games = $this->preparePlayerGames($player_games,$player_info['name'],$player_id);

        // return آرایه داده‌ها
        return [
            'player_info' => $player_info,
            'total_score' => $total_score,
            'player_games' => $player_games,
        ];
    }

    public function preparePlayerGames($player_games,$name,$player_id)
    {
        foreach ($player_games as &$game)
        {
            $result = 'در انتظار';
            $rival = $name === $game['player_1_name']
                ? $game['player_2_name']
                : ($name === $game['player_2_name']
                    ? $game['player_1_name']
                    : 'نامشخص');
            if ($game['status'] == 'mo_end')
            {
                if ($game['final_winner_id'] == $player_id) $result = 'برد';
                if ($game['final_loser_id'] == $player_id) $result = 'باخت';
            }

            $game['rival'] = $rival;
            $game['result'] = $result;

        }
        return $player_games;
    }
    /**
     * تشخیص نوع بازیکن: 'team' برای mo_team، 'user' برای wp_users، false اگر هیچ‌کدام
     * @param int $player_id
     * @return string|false
     */
    private function get_player_type(int $player_id): string|false
    {
        // چک پست mo_team
        $post = get_post($player_id);
        if ($post && $post->post_type === 'mo_team') {
            return 'team';
        }

        // چک user
        $user = get_userdata($player_id);
        if ($user) {
            return 'user';
        }

        return false;
    }

    /**
     * گرفتن اطلاعات بازیکن
     * @param int $player_id
     * @param string $player_type 'user' یا 'team'
     * @return array
     */
    private function get_player_info(int $player_id, string $player_type): array
    {
        $info = [
            'avatar' => AS_URl_assets . '/p1.jpeg', // پیش‌فرض
            'name' => 'نامشخص',
            'location' => 'نامشخص',
            'ranking' => 'نامشخص',
            'age' => 'نامشخص',
            'province' => 'نامشخص',
            'board_name' => 'نامشخص',
            'win_count' => 0,
            'description' => '',
            'instagram'  => '#',
        ];

        if ($player_type === 'user') {
            // بازیکن کاربر
            $user_data = get_userdata($player_id);
            if ($user_data) {
                $info['avatar'] = $this->userModel->get_avatar_url($player_id);
                $info['instagram'] = get_user_meta($player_id, 'instagram', true) ?: ''; // فرض meta
                $info['name'] = $user_data->display_name;
                $info['location'] = get_user_meta($player_id, 'country', true) ?: 'نامشخص'; // فرض meta
                $info['ranking'] = get_user_meta($player_id, 'rank', true) ?: 'نامشخص';
                $info['age'] = get_user_meta($player_id, 'age', true) ?: 'نامشخص'; // فرض meta
                $info['province'] = get_user_meta($player_id, 'province', true) ?: 'نامشخص'; // فرض meta
                $info['board_name'] = get_user_meta($player_id, 'board_name', true) ?: 'نامشخص'; // فرض meta
                $info['win_count'] = $this->calculate_user_win_count($player_id);
                $info['description'] = get_user_meta($player_id, 'description', true) ?: ''; // فرض meta
                $info['player_videos'] = get_user_meta($player_id, 'player_videos', true) ?: ''; // فرض meta
                $info['direct_video_upload'] = get_user_meta($player_id, 'direct_video_upload', true) ?: ''; // فرض meta
            }
        } elseif ($player_type === 'team') {
            // تیم
            $post = get_post($player_id);
            $info['name'] = $post->post_title;
            $info['ranking'] = get_post_meta($player_id, 'rank', true) ?: 'نامشخص';
            // آواتار و سن ندارد
        }

        return $info;
    }

    /**
     * محاسبه امتیاز کل کاربر (بر اساس بردها در مسابقات)
     * @param int $player_id
     * @return int
     */
    private function calculate_user_score(int $player_id): int
    {
        // مرحله 1: گرفتن IDهای ثبت‌نام (registration IDs)
        $registration_ids = $this->get_registration_ids($player_id);

        // مرحله 2: شمارش تعداد بردها
        $win_count = $this->get_win_count($registration_ids);

        // مرحله 3: محاسبه امتیاز (برد × 3)
        return $this->calculate_score($win_count);
    }

    private function calculate_user_win_count(int $player_id): int
    {
        // مرحله 1: گرفتن IDهای ثبت‌نام (registration IDs)
        $registration_ids = $this->get_registration_ids($player_id);

        // مرحله 2: شمارش تعداد بردها
        $win_count = $this->get_win_count($registration_ids);

        // مرحله 3: محاسبه امتیاز (برد × 3)
        return $win_count;
    }

    /**
     * گرفتن IDهای پست‌های ثبت‌نام (mo_r_match_user) برای کاربر
     * @param int $player_id
     * @return array
     */
    private function get_registration_ids(int $player_id): array
    {
        $args = [
            'post_type' => 'mo_r_match_user',
            'posts_per_page' => -1,
            'meta_query' => [
                [
                    'key' => 'user_id',
                    'value' => $player_id,
                    'compare' => '=',
                ],
            ],
            'fields' => 'ids', // فقط IDها
        ];

        return get_posts($args);
    }

    /**
     * شمارش تعداد بردها در بازی‌ها (final_winner_id برابر با یکی از registration IDs)
     * @param array $registration_ids
     * @return int
     */
    private function get_win_count(array $registration_ids): int
    {
        if (empty($registration_ids)) {
            return 0;
        }

        $win_count = 0;

        // حلقه روی registration IDs
        foreach ($registration_ids as $reg_id) {
            // کوئری بازی‌ها که final_winner_id برابر با reg_id
            $args = [
                'post_type' => 'mo_game',
                'posts_per_page' => -1,
                'meta_query' => [
                    [
                        'key' => 'final_winner_id',
                        'value' => $reg_id,
                        'compare' => '=',
                    ],
                ],
                'fields' => 'ids',
            ];

            $wins = get_posts($args);
            $win_count += count($wins);
        }

        return $win_count;
    }

    /**
     * محاسبه امتیاز نهایی (برد × 3)
     * @param int $win_count
     * @return int
     */
    private function calculate_score(int $win_count): int
    {
        return $win_count * 3;
    }


    /**
     * گرفتن بازی‌های بازیکن (مرتب: ابتدا پایان‌نیافته، سپس پایان‌یافته)
     * @param int $player_id
     * @return array
     */
    public function get_player_games(int $player_id): array
    {
        // مرحله 1: گرفتن registration IDs
        $registration_ids = $this->get_registration_ids($player_id);

        if (empty($registration_ids)) {
            return []; // اگر ثبت‌نام ندارد، بازی ندارد
        }

        // مرحله 2: کوئری بازی‌ها که player_1 یا player_2 در registration_ids باشد
        $args = [
            'post_type' => 'mo_game',
            'posts_per_page' => -1,
            'meta_query' => [
                'relation' => 'OR',
                [
                    'key' => 'player_1',
                    'value' => $registration_ids,
                    'compare' => 'IN',
                ],
                [
                    'key' => 'player_2',
                    'value' => $registration_ids,
                    'compare' => 'IN',
                ],
            ],
            'orderby' => 'date',
            'order' => 'DESC',
        ];

        $games_posts = get_posts($args);
        $games = [];

        // جدا کردن پایان‌یافته و پایان‌نیافته
        $ongoing_games = [];
        $ended_games = [];

        foreach ($games_posts as $game_post) {
            $game_id = $game_post->ID;
            $status = get_post_meta($game_id, 'mo_game_status', true);
            $final_winner_name = get_post_meta($game_id, 'final_winner_name', true);
            $final_winner_id = get_post_meta($game_id, 'final_winner_id', true);
            $final_loser_name = get_post_meta($game_id, 'final_loser_name', true);
            $final_loser_id = get_post_meta($game_id, 'final_loser_id', true);
            $player_1 = get_post_meta($game_id, 'player_1', true);
            $player_2 = get_post_meta($game_id, 'player_2', true);
            $position_1 = get_post_meta($game_id, 'position_1', true);
            $position_2 = get_post_meta($game_id, 'position_2', true);
            $round = get_post_meta($game_id , "round_number" , true) ; 
            $player_1_user_id = get_post_meta($player_1, 'user_id', true);
            $player_2_user_id = get_post_meta($player_2, 'user_id', true);
            $match_id = get_post_meta($game_id,"match_id",true) ;
            $match_type = get_post_meta($match_id,"knockout_table_type",true) ;
            $competition_type = get_post_meta($match_id,"competition_type",true) ;
            $match_name = get_post($match_id);
            $match_name = $match_name->post_title ?? '';
            $types = [
                'sportSnooker' => 'اسنوکر',
                'sportFoosball' => 'فوتبال دستی',
                'sportHibal' => 'هیبال',
                'pocket' => 'پاکت',
            ];
            $competition_type = $types[$competition_type] ?? '';


            // جزئیات بازی از matchGamesController
            $match_games_controller = new matchGamesController();
            $game_scores = $match_games_controller->get_game_scores($game_id, ''); // match_type خالی یا از meta بگیر
            $template_url = Helper::get_link_of_templates() ;
            $competition_types = wp_get_post_terms($match_id, 'competition_type');
            $term_name = '';
            if (!empty($competition_types))
            {
                $term_name = $competition_types[0]->name;
                $match_name = $match_name .'('.$term_name.')';
            }

            if ($player_1 == $final_winner_id)
            {
                $final_winner_id = $player_1_user_id;
                $final_loser_id = $player_2_user_id;
            }
            if ($player_1 == $final_loser_id)
            {
                $final_loser_id = $player_1_user_id;
                $final_winner_id = $player_2_user_id;
            }
            // آماده‌سازی داده‌ها برای تمپلیت (مشابه کد موجود)
            $game_data = [
                'game_id' => $game_id,
                'title' => $game_post->post_title,
                'time' => (new \App\model\mo_automatic_match_time())->get_game_time($game_id, $match_id, $round, (int)$position_1, (int)$position_2),  // تغییر: از مدل می‌گیرد
                'address' => get_post_meta($game_id, 'address', true),
                'status' => $status,
                'scores' => $game_scores,
                'final_scores' => $match_games_controller->get_match_players_final_scores($game_scores),
                'frames_data' => $match_games_controller->get_match_frames_data($game_scores),
                'player_1_name' => $match_games_controller->get_player_name($match_type,$player_1),
                'player_2_name' => $match_games_controller->get_player_name($match_type,$player_2),
                'player_1_avatar' => $match_games_controller->get_player_avatar($player_1),
                'player_2_avatar' => $match_games_controller->get_player_avatar($player_2),
                'player_1_url' => $template_url."?player_id=$player_1_user_id",
                'player_2_url' => $template_url."?player_id=$player_2_user_id",
                'competition_type' => $competition_type,
                'match_name'  => $match_name,
                'final_winner_name' => $final_winner_name,
                'final_loser_name' => $final_loser_name,
                'final_winner_id' => $final_winner_id,
                'final_loser_id' => $final_loser_id,

                // سایر فیلدها مثل player_1_name و غیره از get_games_array اگر نیاز
            ];

            if ($status === 'mo_end') {
                $ended_games[] = $game_data;
            } else {
                $ongoing_games[] = $game_data;
            }
        }

        // ترکیب: ابتدا ongoing، سپس ended
        return array_merge($ongoing_games, $ended_games);
    }
}
