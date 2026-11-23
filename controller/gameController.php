<?php

namespace App\controller;
use App\model\mo_automatic_match_time;
use App\model\mo_game;
use App\model\mo_match;
use App\model\notice;
use App\model\round1MatchesModel;
use App\model\user;
use AsInc\Helper;

class gameController
{
    private $wpdb;
    public $notice;  // Notice class (init در constructor یا external)
    public $user ;
    public $model_match ;
    public $model_game;
    public $break1_50 ;
    public $break2_50;
    public $number_frames_1;
    public $number_frames_2;

    public function __construct()
    {
        global $wpdb;
        $this->wpdb = $wpdb;

        $this->notice = new notice() ;
        $this->user = \App\model\user::get_instance() ;
        $this->model_match = new mo_match() ;
        $this->break1_50 = 0;
        $this->break2_50 = 0;
        $this->number_frames_1 = [];
        $this->number_frames_2 = [];
        $this->model_game = new mo_game() ;
    }

    public function index(int $game_id): array
    {

        $data = [];  // خروجی آرایه

        // چک game_id الزامی
        if ($game_id <= 0) {
            $this->notice->set_notice('invalid_game_id', 'Game ID الزامی است و باید عدد مثبت باشد.', 'error');
            return $data;  // []
        }

        // چک وجود game (اختیاری)
        $game_post = get_post($game_id);
        if (!$game_post || $game_post->post_type !== 'mo_game') {
            $this->notice->set_notice('game_not_found', "بازی با ID {$game_id} یافت نشد یا معتبر نیست.", 'error');
            return $data;  // []
        }

        $player_1 = get_post_meta($game_id, 'player_1', true);
        $player_2 = get_post_meta($game_id, 'player_2', true);

        $match_id   = get_post_meta($game_id, 'match_id', true);
        $match_type = $this->model_match->get_match_table_type($match_id) ;

        $item['player_1'] = $player_1;
        $item['player_2'] = $player_2;
        $game_scores = $this->get_game_scores($game_id,$match_type,$item) ;
        $data['final_scores'] =  $this->get_match_players_final_scores($game_scores);
        $data['frames'] = $game_scores;

        return $data;
    }

    private function getLogosForDisplay(): array
    {
        $ids = get_option('print_logos_attachment_ids', []);
        if (!is_array($ids)) $ids = [];

        $logos = [];
        foreach ($ids as $id) {
            $url = wp_get_attachment_url($id);
            if ($url) {
                $logos[] = $url;
            }
        }

        return $logos;
    }

    private function getMainLogoForDisplay(): string
    {
        $id = get_option('main_logo_print_attachment_id', 0);

        if (!$id) {
            return '';
        }

        $url = wp_get_attachment_url($id);

        return $url ?: '';
    }
    public function print(int $game_id): array
    {

        $mainLogo = $this->getMainLogoForDisplay();
        $logos  = $this->getLogosForDisplay();
        $status = get_post_meta($game_id, 'mo_game_status', true);
        $match_id = get_post_meta($game_id, 'match_id', true);
        if (!$match_id) {
            $this->notice->set_notice('invalid_match_id', 'مسابقه موجود نیست.', 'error');
            return [];  // []
        }

        $competition_type = '';
        if (!empty($match_id) ) {
            $competition_type = get_post_meta($match_id, 'competition_type', true);
        }



        if ($competition_type != 'sportSnooker')
        {
            $page_id  = get_option('as_other_games_print_page_id');
            $page_url = get_permalink($page_id);

// استفاده از این تابع استاندارد وردپرس برای چسباندن پارامترها
            $link = add_query_arg('game_id', $game_id, $page_url);
            //header('Location:'.$link.'/?game_id='.$game_id);
            exit(); // مهم برای جلوگیری از اجرای ادامه اسکریپت

        }

        $title_1 = get_post_meta($match_id, 'title1', true);
        $title_2 = get_post_meta($match_id, 'title2', true);


        $data = [];  // خروجی آرایه

        $data['season'] = $this->get_season();

        $data['title1'] = $title_1 ?? '';
        $data['title2'] = $title_2 ?? '';

        // چک game_id الزامی
        if ($game_id <= 0) {
            $this->notice->set_notice('invalid_game_id', 'Game ID الزامی است و باید عدد مثبت باشد.', 'error');
            return $data;  // []
        }

        // چک وجود game (اختیاری)
        $game_post = get_post($game_id);
        if (!$game_post || $game_post->post_type !== 'mo_game') {
            $this->notice->set_notice('game_not_found', "بازی با ID {$game_id} یافت نشد یا معتبر نیست.", 'error');
            return $data;  // []
        }

        $player_1 = get_post_meta($game_id, 'player_1', true);
        $player_2 = get_post_meta($game_id, 'player_2', true);

        $match_id   = get_post_meta($game_id, 'match_id', true);
        $match_type = $this->model_match->get_match_table_type($match_id) ;

        $data['winner']   =  get_post_meta($game_id, 'final_winner_name', true);
        $item['player_1'] = $player_1;
        $item['player_2'] = $player_2;
        $game_scores = $this->get_game_scores($game_id,$match_type,$item) ;
        $data['final_scores'] =  $this->get_match_players_final_scores($game_scores);
        $data['frames'] = $game_scores;

        $round_number = get_post_meta($game_id,'round_number',true);
        $position_1 = get_post_meta($game_id,'position_1',true);
        $position_2 = get_post_meta($game_id,'position_2',true);
        $model = new mo_automatic_match_time();
        $metas = $model->getGameScheduleMetaByMatchId($match_id, 'game_schedules');
        $time = $model->get_game_info($game_id, $match_id, $round_number, $position_1, $position_2);
        $data['time'] = $time;
        $data['metas'] = $metas;
        $data['currentDate'] = jdate('Y/m/d');


        $repo    = new round1MatchesModel();
        $count = $repo->count_round_participants($match_id);
        $result = $this->get_round_name_by_count($count,$round_number);
        $data['step'] = $result;
        $data['status'] = $status;
        $data['logos'] = $logos;
        $data['mainLogo'] = $mainLogo;
        return $data;
    }
    public function print_other_matches(int $game_id): array
    {
        $mainLogo = $this->getMainLogoForDisplay();
        $logos  = $this->getLogosForDisplay();
        $status = get_post_meta($game_id, 'mo_game_status', true);
        $match_id = get_post_meta($game_id, 'match_id', true);

        if (!$match_id) {
            $this->notice->set_notice('invalid_match_id', 'مسابقه موجود نیست.', 'error');
            return [];  // []
        }

        $competition_type = '';
        if (!empty($match_id) ) {
            $competition_type = get_post_meta($match_id, 'competition_type', true);
        }


        if ($competition_type == 'sportSnooker')
        {
            $page_id  = get_option('as_snooker_print_page_id');
            $page_url = get_permalink($page_id);
// استفاده از این تابع استاندارد وردپرس برای چسباندن پارامترها
            $link = add_query_arg('game_id', $game_id, $page_url);
            //header('Location:'.$link.'/?game_id='.$game_id);
            //exit(); // مهم برای جلوگیری از اجرای ادامه اسکریپت

        }

        $title_1 = get_post_meta($match_id, 'title1', true);
        $title_2 = get_post_meta($match_id, 'title2', true);

        $data = [];  // خروجی آرایه

        $data['season'] = $this->get_season();
        $data['title1'] = $title_1 ?? '';
        $data['title2'] = $title_2 ?? '';
        // چک game_id الزامی
        if ($game_id <= 0) {
            $this->notice->set_notice('invalid_game_id', 'Game ID الزامی است و باید عدد مثبت باشد.', 'error');
            return $data;  // []
        }


        // چک وجود game (اختیاری)
        $game_post = get_post($game_id);
        if (!$game_post || $game_post->post_type !== 'mo_game') {
            $this->notice->set_notice('game_not_found', "بازی با ID {$game_id} یافت نشد یا معتبر نیست.", 'error');
            return $data;  // []
        }

        $player_1 = get_post_meta($game_id, 'player_1', true);
        $player_2 = get_post_meta($game_id, 'player_2', true);

        $match_id   = get_post_meta($game_id, 'match_id', true);
        $match_type = $this->model_match->get_match_table_type($match_id) ;

        $data['winner']   =  get_post_meta($game_id, 'final_winner_name', true);
        $data['loser']   =  get_post_meta($game_id, 'final_loser_name', true);
        $item['player_1'] = $player_1;
        $item['player_2'] = $player_2;
        $game_scores = $this->get_game_scores($game_id,$match_type,$item) ;
        $data['final_scores'] =  $this->get_match_players_final_scores($game_scores);
        $data['frames'] = $game_scores;

        $round_number = get_post_meta($game_id,'round_number',true);
        $position_1 = get_post_meta($game_id,'position_1',true);
        $position_2 = get_post_meta($game_id,'position_2',true);
        $model = new mo_automatic_match_time();
        $metas = $model->getGameScheduleMetaByMatchId($match_id, 'game_schedules');
        $time = $model->get_game_info($game_id, $match_id, $round_number, $position_1, $position_2);
        $data['time'] = $time;
        $data['metas'] = $metas;
        $data['currentDate'] = jdate('Y/m/d');


        $repo    = new round1MatchesModel();
        $count = $repo->count_round_participants($match_id);
        $result = $this->get_round_name_by_count($count,$round_number);
        $data['step'] = $result;
        $data['status'] = $status;
        $data['logos']  = $logos;
        $data['mainLogo'] = $mainLogo;
        return $data;
    }

    public function get_season()
    {
        $date = jdate('Y/m/d', time(), '', 'Asia/Tehran', 'en');
        $parts = explode('/', $date);
        $jm=$parts[1];

        $season = match (true) {
            in_array($jm, [1, 2, 3])  => 'بهار',
            in_array($jm, [4, 5, 6])  => 'تابستان',
            in_array($jm, [7, 8, 9])  => 'پاییز',
            default                   => 'زمستان',
        };

        return $season . ' ' . $parts[0];
    }
    public function get_round_name_by_count($total_first_round, $current_round)
    {
        // ۱. محاسبه تعداد بازیکنان در راند فعلی
        // فرمول: تعداد کل تقسیم بر (۲ به توانِ راند منهای یک)
        $players_in_current_round = $total_first_round / pow(2, ($current_round - 1));

        // ۲. تشخیص نام بر اساس تعداد باقی‌مانده
        switch ($players_in_current_round) {
            case 2:
                return "فینال";
            case 4:
                return "نیمه نهایی";
            case 8:
                return "یک‌چهارم نهایی";
            case 16:
                return "یک‌هشتم نهایی";
            case 32:
                return "یک‌شانزدهم نهایی";
            case 64:
                return "یک‌سی‌ودوم ";
            case 128:
                return "یک‌شصت و چهارم ";
            case 256:
                return "یک‌صدو بیست وهشتم ";
            default:
                // اگر هنوز در مراحل اولیه با تعداد نفرات زیاد است
                return "مرحله " . $current_round;
        }
    }
    public function get_match_players_final_scores($game_scores){

        $player1_wins = 0;
        $player2_wins = 0;
        if (isset($game_scores['player1']['frames']) && isset($game_scores['player2']['frames'])) {

            foreach ($game_scores['player1']['frames'] as $frame_id => $frame_data_p1) {

                $p1_points = $frame_data_p1['points'];  // points player1 در frame
                $p2_points = $game_scores['player2']['frames'][$frame_id]['points'] ?? 0;  // points player2 در همان frame
                if ($p1_points > $p2_points) {
                    $player1_wins++;  // player1 برده
                } elseif ($p2_points > $p1_points) {
                    $player2_wins++;  // player2 برده
                }
                // اگر برابر، draw – count نمی‌کنیم

            }

            return array(
                "player1_wins" => $player1_wins ,
                "player2_wins" => $player2_wins ,
            );
        }

        return array(
            "player1_wins" => 0 ,
            "player2_wins" => 0 ,
        );
    }
    public function get_player_avatar($user_id)
    {
//        $user_id = get_post_meta($player_id,"user_id",true) ;
        return $this->user->get_avatar_url($user_id) ;
    }


    function get_game_scores(int $game_id, $match_type, array $players): array
    {
        global $wpdb;
        $scores_table = $wpdb->prefix . 'scores';

        // چک game_id معتبر
        $game_post = get_post($game_id);
        if (!$game_post || $game_post->post_type !== 'mo_game') {
            return [];
        }

        $player1_id = $players['player_1'];
        $player2_id = $players['player_2'];

        if (!$player1_id || !$player2_id) {
            return [];
        }

        // Nameها
        $player1_name = $this->user->get_player_name($match_type, $player1_id);
        $player2_name = $this->user->get_player_name($match_type, $player2_id);

        $player_1_user_id = get_post_meta($player1_id, 'user_id', true);
        $player_2_user_id = get_post_meta($player2_id, 'user_id', true);

        // گرفتن همه‌ی فریم‌های بازی
        $frames_posts = get_posts([
            'post_type'      => 'mo_frame',
            'posts_per_page' => -1,
            'meta_query'     => [
                [
                    'key'     => 'game_id',
                    'value'   => $game_id,
                    'compare' => '=',
                    'type'    => 'NUMERIC',
                ],
            ],
            'post_status'    => 'publish',
            'orderby'        => 'ID',
            'order'          => 'ASC',
        ]);

        $page_id      = get_option('as_player_single_page_id');
        $page_url     = get_permalink($page_id);
        $template_url = $page_url;

        // 🆕 تشخیص نوع: تیم یا بازیکن
        $is_team_match = in_array($match_type, ['teamEvent', 'leagueTeam'], true);

        if ($is_team_match) {
            $player_1_profile_id = $player1_id;
            $player_2_profile_id = $player2_id;

            $avatar1 = get_the_post_thumbnail_url($player1_id, 'thumbnail') ?: Helper::getAvatar('default_avatar_attachment_id');
            $avatar2 = get_the_post_thumbnail_url($player2_id, 'thumbnail') ?: Helper::getAvatar('default_avatar_attachment_id');
        } else {
            $player_1_profile_id = $player_1_user_id;
            $player_2_profile_id = $player_2_user_id;

            $avatar1 = $this->user->get_avatar_url($player_1_user_id);
            $avatar2 = $this->user->get_avatar_url($player_2_user_id);
        }

        $player_1_url = $template_url . "?player_id=" . $player_1_profile_id;
        $player_2_url = $template_url . "?player_id=" . $player_2_profile_id;

        // ساختار خالی
        if (empty($frames_posts)) {
            return [
                'player1' => [
                    'player_id'      => (int) $player1_id,
                    'url'            => $player_1_url,
                    'avatar'         => $avatar1,
                    'name'           => $player1_name,
                    'frames'         => [],
                    'total_points'   => 0,
                    'break50'        => 0,
                    'total_breaks'   => 0,
                    'max_high_break' => 0,
                ],
                'player2' => [
                    'player_id'      => (int) $player2_id,
                    'url'            => $player_2_url,
                    'avatar'         => $avatar2,
                    'name'           => $player2_name,
                    'frames'         => [],
                    'total_points'   => 0,
                    'break50'        => 0,
                    'total_breaks'   => 0,
                    'max_high_break' => 0,
                ],
            ];
        }

        $frame_ids = wp_list_pluck($frames_posts, 'ID');

        $player_stats = [
            'player1' => [
                'player_id'      => (int) $player1_id,
                'url'            => $player_1_url,
                'avatar'         => $avatar1,
                'name'           => $player1_name,
                'frames'         => [],
                'total_points'   => 0,
                'break50'        => 0,
                'total_breaks'   => 0,
                'max_high_break' => 0,
            ],
            'player2' => [
                'player_id'      => (int) $player2_id,
                'url'            => $player_2_url,
                'avatar'         => $avatar2,
                'name'           => $player2_name,
                'frames'         => [],
                'total_points'   => 0,
                'break50'        => 0,
                'total_breaks'   => 0,
                'max_high_break' => 0,
            ],
        ];

        foreach ($frame_ids as $frame_id) {
            $scores = $wpdb->get_results(
                $wpdb->prepare("SELECT * FROM $scores_table WHERE frame_id = %d ORDER BY id ASC", $frame_id),
                ARRAY_A
            );

            $frame_data_p1 = ['points' => 0, 'breaks' => 0, 'high_break' => 0];
            $frame_data_p2 = ['points' => 0, 'breaks' => 0, 'high_break' => 0];

            if (!empty($scores)) {
                $last_active_id       = null;
                $current_break_id     = null;
                $current_break_points = 0;

                foreach ($scores as $score) {
                    $active_id = (int) $score['active_player_id'];
                    $point     = (int) $score['point'];
                    $status    = $score['status'];

                    if ($active_id == $player1_id) {
                        $frame_data_p1['points'] += $point;
                    } elseif ($active_id == $player2_id) {
                        $frame_data_p2['points'] += $point;
                    }

                    if ($status === 'ok' && $point > 0) {
                        if ($last_active_id !== null && $active_id !== $last_active_id) {
                            if ($last_active_id == $player1_id) {
                                if ($current_break_points > $frame_data_p1['high_break']) {
                                    $frame_data_p1['high_break'] = $current_break_points;
                                }
                                $frame_data_p1['breaks']++;
                            } elseif ($last_active_id == $player2_id) {
                                if ($current_break_points > $frame_data_p2['high_break']) {
                                    $frame_data_p2['high_break'] = $current_break_points;
                                }
                                $frame_data_p2['breaks']++;
                            }
                            $current_break_points = 0;
                        }
                        if ($current_break_id === null) {
                            $current_break_id = $active_id;
                        }
                        $current_break_points += $point;
                    } elseif ($status === 'foul') {
                        if ($current_break_id !== null) {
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
                            $current_break_id = null;
                            $current_break_points = 0;
                        }
                    }
                    $last_active_id = $active_id;
                }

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
            } else {
                // 🆕 خواندن از mo_frame (روش ثبت سریع)
                $frame_data_p1['points'] = (int) get_post_meta($frame_id, 'player1_score', true);
                $frame_data_p2['points'] = (int) get_post_meta($frame_id, 'player2_score', true);
            }

            // اضافه به frames
            $player_stats['player1']['frames'][$frame_id] = $frame_data_p1;
            $player_stats['player2']['frames'][$frame_id] = $frame_data_p2;

            // 🆕 شمارش break50
            if ($frame_data_p1['high_break'] >= 50) {
                $player_stats['player1']['break50']++;
            }
            if ($frame_data_p2['high_break'] >= 50) {
                $player_stats['player2']['break50']++;
            }

            // Total
            $player_stats['player1']['total_points'] += $frame_data_p1['points'];
            $player_stats['player1']['total_breaks'] += $frame_data_p1['breaks'];
            if ($frame_data_p1['high_break'] > $player_stats['player1']['max_high_break']) {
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