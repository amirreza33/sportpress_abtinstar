<?php

namespace App\controller;
use App\model\mo_automatic_match_time;
use App\model\mo_game;
use App\model\mo_match;
use App\model\notice;
use App\model\round1MatchesModel;
use App\model\user;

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

    function get_game_scores(int $game_id,$match_type,array $players): array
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