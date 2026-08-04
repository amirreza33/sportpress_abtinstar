<?php

namespace App\controller;

use App\inc\Frontend\Components\PlayerComparisonComponent;
use App\model\mo_game;
use App\model\mo_match;
use App\model\rankingModel;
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

    public function indexForJS($player_id = 0)
    {
        if ($player_id === 0) $player_id = intval($_GET['player_id'] ?? 0);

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

        $component = new PlayerComparisonComponent();

        // آماده‌سازی داده‌ها
        $player_info = $this->get_player_info($player_id, $player_type);
        $player_info['htmlJS'] = $component->render_player_card([
            'player' => $player_info
        ]);
        $total_score = $this->calculate_user_score($player_id,10); // امتیاز کل
        $player_games = $this->get_player_games($player_id);
        $player_games = $this->preparePlayerGames($player_games,$player_info['name'],$player_id);

        $registration_ids = $this->get_registration_ids($player_id);
        $total_breaks = Helper::calculateBreakTotals($player_games,$registration_ids,$player_id);

        // return آرایه داده‌ها
        return [
            'player_info' => $player_info,
            'total_score' => $total_score,
            'player_games' => $player_games,
            'total_breaks' => $total_breaks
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
            'avatar' => Helper::getAvatar('default_avatar_attachment_id'), // پیش‌فرض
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
    private function calculate_user_score(int $player_id,$matchCount = 0): int
    {
        // مرحله 1: گرفتن IDهای ثبت‌نام (registration IDs)
        $registration_ids = $this->get_registration_ids($player_id,$matchCount);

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
    private function get_registration_ids(int $player_id,$matchCount = 0): array
    {
        $args = [
            'post_type' => 'mo_r_match_user',
            'posts_per_page' => ($matchCount > 0) ? $matchCount : -1, // اگر بیشتر از 0 بود، به اندازه آن بگیر، در غیر این صورت همه را بگیر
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
            $types = mo_match::$valid_types;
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

    function get_break50(int $game_id,$match_type,array $players): array
    {

        global $wpdb;
        $scores_table = $wpdb->prefix . 'scores';  // نام جدول

        // چک game_id معتبر (post_type='mo_game')
        $game_post = get_post($game_id);
        if (!$game_post || $game_post->post_type !== 'mo_game') {
            return [];  // invalid game
        }

        $player1_id = $players['player_1'];
        $player2_id = $players['player_2'];

        if (!$player1_id || !$player2_id) {
            return [];  // no players
        }

        // Nameها (از helper – کپی از کدت)
        $player1_name = $this->user->get_player_name($match_type,$player1_id);
        $player2_name = $this->user->get_player_name($match_type,$player2_id);

        $player_1_user_id = get_post_meta($player1_id, 'user_id', true);
        $player_2_user_id = get_post_meta($player2_id, 'user_id', true);

        // قدم 1: گرفتن همه frame IDs مربوط به game (WP_Query)
        $frames_posts = get_posts([
            'post_type' => 'mo_frame',
            'posts_per_page' => -1,
            'meta_query' => [
                [
                    'key' => 'game_id',
                    'value' => $game_id,
                    'compare' => '=',
                    'type' => 'NUMERIC',
                ],
            ],
            'post_status' => 'publish',
            'orderby' => 'ID',
            'order' => 'ASC',  // ترتیب frames
        ]);


        $page_id     = get_option('as_player_single_page_id');
        $page_url    = get_permalink($page_id);
        $template_url = $page_url ;
//        $template_url = "https://billiardscore.com/%D8%B5%D9%81%D8%AD%D9%87-%D8%AA%DA%A9%DB%8C-%D8%A8%D8%A7%D8%B2%DA%A9/" ;
        $avatar1 = $this->get_player_avatar($player_1_user_id);
        $avatar2 = $this->get_player_avatar($player_2_user_id);
        $player_1_url = $template_url."?player_id=$player_1_user_id";
        $player_2_url = $template_url."?player_id=$player_2_user_id";
        if (empty($frames_posts)) {
            return [
                'player1' => ['player_id' => (int) $player1_id,'url' => $player_1_url, 'avatar' => $avatar1, 'name' => $player1_name, 'frames' => [], 'total_points' => 0, 'break50' => $this->break1_50, 'total_breaks' => 0, 'max_high_break' => 0],
                'player2' => ['player_id' => (int) $player2_id,'url' => $player_2_url, 'avatar' => $avatar2, 'name' => $player2_name, 'frames' => [], 'total_points' => 0, 'break50' => $this->break2_50, 'total_breaks' => 0, 'max_high_break' => 0],
            ];
        }

        $frame_ids = wp_list_pluck($frames_posts, 'ID');  // [frame1_id, ...]
        // قدم 2: آرایه stats init
        $player_stats = [
            'player1' => ['player_id' => (int) $player1_id, 'url' => $player_1_url, 'avatar' => $avatar1, 'name' => $player1_name, 'frames' => [], 'total_points' => 0,'break50' => $this->break1_50, 'total_breaks' => 0, 'max_high_break' => 0],
            'player2' => ['player_id' => (int) $player2_id, 'url' => $player_2_url, 'avatar' => $avatar2, 'name' => $player2_name, 'frames' => [], 'total_points' => 0,'break50' => $this->break2_50, 'total_breaks' => 0, 'max_high_break' => 0],
        ];


        // قدم 3: حلقه روی frame_ids – query scores و محاسبه (مثل prepareGameData در پنل)
        foreach ($frame_ids as $frame_id)
        {
            // query scores برای frame (ORDER BY id ASC – مثل پنل)
            $scores_query = $wpdb->prepare(
                "SELECT * FROM $scores_table WHERE frame_id = %d ORDER BY id ASC",
                $frame_id
            );
            $scores = $wpdb->get_results($scores_query, ARRAY_A);

            if (empty($scores)) {
                // frame بدون score
                $player_stats['player1']['frames'][$frame_id] = ['points' => 0,'break50' => $this->break1_50, 'breaks' => 0, 'high_break' => 0];
                $player_stats['player2']['frames'][$frame_id] = ['points' => 0,'break50' => $this->break2_50, 'breaks' => 0, 'high_break' => 0];
                continue;
            }

            $number_frame = get_post_meta($frame_id,'frame_number',true);
            // محاسبه per frame (مثل پنل: score/break/highBreak)
            $frame_data_p1 = ['number_frame' => $number_frame,'break50' => $this->break1_50, 'points' => 0, 'breaks' => 0, 'high_break' => 0];
            $frame_data_p2 = ['number_frame' => $number_frame,'break50' => $this->break2_50, 'points' => 0, 'breaks' => 0, 'high_break' => 0];
            $last_active_id = null;  // مثل lastActivePlayerId در پنل
            $current_break_id = null;  // active player break جاری (null در start)
            $current_break_points = 0;

            foreach ($scores as $score) {
                $active_id = (int) $score['active_player_id'];
                $point = (int) $score['point'];
                $status = $score['status'];  // 'ok' یا 'foul'

                // همیشه score + به active (حتی foul – مثل پنل)
                if ($active_id == $player1_id) {
                    $frame_data_p1['points'] += $point;
                    if ($frame_data_p1['points'] >= 50 && !in_array($number_frame,$this->number_frames_1,true))
                    {

                        $this->break1_50 ++;
                        $frame_data_p1['break50']++;
                        $this->number_frames_1[] = $number_frame;
                    }
                } elseif ($active_id == $player2_id) {
                    $frame_data_p2['points'] += $point;
                    if ($frame_data_p2['points'] >= 50)
                    {
                        $frame_data_p2['break50']++;
                        $this->break2_50 ++;
                    }
                }

                // Break logic: فقط 'ok' به break active (مثل پنل)
                if ($status === 'ok' && $point > 0) {
                    // اگر active تغییر کرد، end break قبلی (مثل پنل)
                    if ($last_active_id !== null && $active_id !== $last_active_id) {
                        // update high_break برای last
                        if ($last_active_id == $player1_id) {
                            if ($current_break_points > $frame_data_p1['high_break']) {
                                $frame_data_p1['high_break'] = $current_break_points;
                            }
                            $frame_data_p1['breaks']++;  // count break
                        } elseif ($last_active_id == $player2_id) {
                            if ($current_break_points > $frame_data_p2['high_break']) {
                                $frame_data_p2['high_break'] = $current_break_points;
                            }
                            $frame_data_p2['breaks']++;
                        }
                        $current_break_points = 0;  // reset break
                    }

                    // start/continue break active (اولین ok: current_break_id = active)
                    if ($current_break_id === null) {
                        $current_break_id = $active_id;  // start break با اولین active
                    }
                    $current_break_points += $point;  // + to break
                } elseif ($status === 'foul') {
                    // foul: score + (بالا)، break end (بدون + point – مثل پنل، reset break)
                    if ($current_break_id !== null) {
                        // end break جاری (بدون count اگر foul – طبق پنل، foul break رو reset می‌کنه بدون update highBreak?)
                        // در پنل، foul مثل ok اما break + نه – اما تغییر active در foul هم reset.
                        if ($current_break_id == $player1_id) {
                            if ($current_break_points > $frame_data_p1['high_break']) {
                                $frame_data_p1['high_break'] = $current_break_points;
                            }
                            $frame_data_p1['breaks']++;  // count break حتی foul? – طبق تحلیل، foul break رو count نمی‌کنه، فقط end.
                        } elseif ($current_break_id == $player2_id) {
                            if ($current_break_points > $frame_data_p2['high_break']) {
                                $frame_data_p2['high_break'] = $current_break_points;
                            }
                            $frame_data_p2['breaks']++;
                        }
                        $current_break_id = null;
                        $current_break_points = 0;
                    }
                    // foul active تغییر رو handle نمی‌کنه (فقط end break)
                }

                $last_active_id = $active_id;  // update last
            }

            // End frame: end break آخر (مثل پنل)
            if ($current_break_id !== null && $current_break_points > 0) {
                if ($current_break_id == $player1_id) {
                    if ($current_break_points > $frame_data_p1['high_break']) {
                        $frame_data_p1['high_break'] = $current_break_points;
                    }
                    $frame_data_p1['breaks']++;
                } elseif ($current_break_id == $player2_id) {
                    if ($current_break_points > $frame_data_p2['high_break']) {
                        $frame_data_p2['high_break'] = $current_break_points;
                    }
                    $frame_data_p2['breaks']++;
                }
            }

            // اضافه به frames
            $player_stats['player1']['frames'][$frame_id] = $frame_data_p1;
            $player_stats['player2']['frames'][$frame_id] = $frame_data_p2;

            // Total update (جمع frames)
            $player_stats['player1']['total_points'] += $frame_data_p1['points'];
            $player_stats['player1']['total_breaks'] += $frame_data_p1['breaks'];
            if ($frame_data_p1['high_break'] >  $player_stats['player1']['max_high_break']) {
                $player_stats['player1']['max_high_break'] = $frame_data_p1['high_break'];
            }
            $player_stats['player2']['total_points'] += $frame_data_p2['points'];
            $player_stats['player2']['total_breaks'] += $frame_data_p2['breaks'];
            if ($frame_data_p2['high_break'] > $player_stats['player2']['max_high_break']) {
                $player_stats['player2']['max_high_break'] = $frame_data_p2['high_break'];
            }
        }

        return $player_stats;
    }

}
