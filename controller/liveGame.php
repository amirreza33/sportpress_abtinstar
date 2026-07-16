<?php

namespace App\controller;

use App\inc\MatchSummary;
use App\model\mo_automatic_match_time;
use App\model\user;

class liveGame
{
    /**
     * وضعیتی که نشان می‌دهد بازی هنوز شروع نشده و اطلاعاتش قابل نمایش است.
     */
    private const STATUS_PENDING = 'pending';

    /**
     * @var user
     */
    private $userModel;

    /**
     * @var mo_automatic_match_time
     */
    private $matchTimeModel;

    public function __construct()
    {
        $this->userModel      = new user();
        $this->matchTimeModel = new mo_automatic_match_time();
    }

    protected function prepareGameData($frame_id,$player_1_id,$player_2_id): array
    {

        $players = [
            $player_1_id => [
                'player_id' => $player_1_id,
                'score' => 0,
                'break' => 0,
                'highBreak' => 0,
            ],
            $player_2_id => [
                'player_id' => $player_2_id,
                'score' => 0,
                'break' => 0,
                'highBreak' => 0,
            ],
        ];

        global $wpdb;
        $table_name = $wpdb->prefix . 'scores';

        $scores = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT * FROM $table_name WHERE frame_id = %d ORDER BY id ASC",
                $frame_id
            ),
            ARRAY_A
        );

        $lastActivePlayerId = null;

        foreach ($scores as $score) {
            $activeId = intval($score['active_player_id']);
            $point = intval($score['point']);
            $status = $score['status'];

            // اگر بازیکن فعال تغییر کرد، بریک بازیکن قبلی را بررسی و ریست کن
            if ($lastActivePlayerId !== null && $activeId !== $lastActivePlayerId) {
                if ($players[$lastActivePlayerId]['break'] > $players[$lastActivePlayerId]['highBreak']) {
                    $players[$lastActivePlayerId]['highBreak'] = $players[$lastActivePlayerId]['break'];
                }
                $players[$lastActivePlayerId]['break'] = 0;
            }

            // امتیاز کل همیشه به بازیکن فعال اضافه می‌شود
            $players[$activeId]['score'] += $point;

            // اگر وضعیت ok است، امتیاز به بریک اضافه می‌شود، در غیر اینصورت (foul) بریک تغییر نمی‌کند
            if ($status === 'ok') {
                $players[$activeId]['break'] += $point;
            }

            $lastActivePlayerId = $activeId;
        }

        // بررسی بریک بازیکن آخر پس از پایان حلقه
        if ($lastActivePlayerId !== null) {
            if ($players[$lastActivePlayerId]['break'] > $players[$lastActivePlayerId]['highBreak']) {
                $players[$lastActivePlayerId]['highBreak'] = $players[$lastActivePlayerId]['break'];
            }
        }

        return  array_values($players);
    }

    public function getGames($game_id = 0)
    {
        $ids = [$game_id];
        if (!$game_id) $ids = $this->get_mo_games_with_aparat_link();
        $result = [];
        $page_id  = get_option('as_player_game_details_page_id');
        $page_id_live  = get_option('as_gallery_live_page_id');
        $base_url = get_permalink($page_id);
        $base_url_live = get_permalink($page_id_live);
        foreach ($ids as $id)
        {
            $item = $this->index($id);
            $item['link']             = add_query_arg('game_id', $id, $base_url);
            $item['live']             = add_query_arg('game_id', $id, $base_url_live);

            $result[] = $item;
        }

        usort($result, function ($a, $b) {
            $timeA = $a['start_date_timestamp'];
            $timeB = $b['start_date_timestamp'];

            if ($timeA === null && $timeB === null) return 0;
            if ($timeA === null) return 1;  // A رو به ته لیست ببر
            if ($timeB === null) return -1; // B رو به ته لیست ببر

            return $timeB <=> $timeA; // نزولی
        });
        return $result;
    }

    public function get_initial_game(array $games, int $target_game_id = 0) : int
    {
        if ($target_game_id === 0) return 0;
        $found_index = 0;
        foreach ($games as $index => $game_data) {
            if (isset($game_data['game_id']) && $game_data['game_id'] == $target_game_id) {
                $found_index = $index;
                break; // پیدا شد، پس از حلقه خارج شو تا بیهوده ادامه ندهد
            }
        }
        return $found_index;
    }


    /**
     * پیدا کردن پست‌هایی که متا کی _link_aparat دارند
     * و سپس فیلتر کردن پست‌های نوع mo_game که ID‌شان در همان لیست باشد
     */
    function get_mo_games_with_aparat_link()
    {
        $aparat_query = new \WP_Query( array(
            'post_type'      => 'mo_game',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'fields'         => 'ids',   // فقط آرایه‌ای از ID‌ها برمی‌گردونه
            'meta_query'     => array(
                array(
                    'key'     => '_link_aparat',
                    'compare' => 'EXISTS',
                ),
            ),
        ) );

        $post_ids = $aparat_query->posts;
        return $post_ids;
    }


    /**
     * اطلاعات نمایشی یک بازی زنده را برمی‌گرداند (نام بازیکنان، لینک پخش، نام مسابقه و ...).
     *
     * @param int $gamePostId شناسه پست بازی
     * @return array<string, mixed>|null آرایه‌ی اطلاعات، یا null اگر بازی در وضعیت pending نباشد
     */
    public function index(int $gamePostId): ?array
    {
        $page_id     = get_option('as_player_single_page_id');
        $page_url    = get_permalink($page_id);

        $gameMeta  = $this->getGameMeta($gamePostId);
        $user_1 = get_post_meta($gameMeta['player_1'], 'user_id', true);
        $user_2 = get_post_meta($gameMeta['player_2'], 'user_id', true);
        $thumbnail_url = get_the_post_thumbnail_url($gamePostId, 'full',true);
        $start_date = null;
        $end_date  = null;
        $start_time = null;
        $summary = new MatchSummary();
        $player_one = $summary->formatPlayerData($user_1,$page_url);
        $player_one['player_id'] = $gameMeta['player_1'];
        $player_two = $summary->formatPlayerData($user_2,$page_url);
        $player_two['player_id'] = $gameMeta['player_2'];

        $player_won_frame = $this->calculate_game_scores($gamePostId,$gameMeta['player_1'],$gameMeta['player_2']);


        $player_one['frames_won'] = $player_won_frame['player_1']['frames_won'] ?? 0;
        $player_two['frames_won'] = $player_won_frame['player_2']['frames_won'] ?? 0;

        $player_one['current_score'] = $player_won_frame['player_1']['score'] ?? 0;
        $player_two['current_score'] = $player_won_frame['player_2']['score'] ?? 0;

        $player_one['break100'] = $player_won_frame['player_1']['break100'] ?? 0;;
        $player_two['break100'] = $player_won_frame['player_2']['break100'] ?? 0;;

        $start_date_timestamp = null;
        $matchTime = $this->matchTimeModel->getAll($gameMeta['match_id'], $this->buildMatchTimeFilter($gameMeta));
        if (!empty($matchTime))
        {
            $start_date = $matchTime[0]['start_date_format'];
            $start_time = $matchTime[0]['start_time_format'];
            $end_date = $matchTime[0]['end_date_format'];
            $start_date_timestamp = $matchTime[0]['start_date_timestamp'];
        }

        return  [
            'competition_type'     => $gameMeta['competition_type'],
            'game_id'              => $gamePostId,
            'player_one'           => $player_one,
            'player_two'           => $player_two,
            'iframe_code'          => $gameMeta['iframe_code'],
            'match_name'           => get_the_title($gameMeta['match_id']),
            'start_date'           => $start_date,
            'start_time'           => $start_time,
            'end_date'             => $end_date,
            'status'               => $this->statusGame($gamePostId),
            'start_date_timestamp' => $start_date_timestamp,
            'end_frame'            => $player_won_frame['end_frame'],
            'image_game'           => $thumbnail_url,
            'match_id'             => $gameMeta['match_id']
        ];
    }

    function calculate_game_scores( $game_id, $p1_id, $p2_id ) {

        $game_id = absint( $game_id );

        $player_won_frame = array(
            'player_1' => [ 'score' => 0, 'frames_won' => 0 ,'break100' => 0],
            'player_2' => [ 'score' => 0, 'frames_won' => 0 ,'break100' => 0 ],
            'end_frame' => 0
        );

        $frames_query = new \WP_Query( array(
            'post_type'      => 'mo_frame',
            'post_status'    => 'any',
            'posts_per_page' => -1,
            'fields'         => 'ids',
            'meta_key'       => 'frame_number',
            'orderby'        => 'meta_value_num', // مرتب‌سازی درست بر اساس شماره فریم
            'order'          => 'ASC',
            'meta_query'     => array(
                array(
                    'key'     => 'game_id',
                    'value'   => $game_id,
                    'compare' => '=',
                ),
            ),
        ) );

        if ( ! $frames_query->have_posts() ) {
            return $player_won_frame;
        }

        $result = [];
        $current_frame_id = 0;
        $max_frame_number  = 0;
        $mo_frame_status_end = 'pending';
        $count = 0;

        foreach ( $frames_query->posts as $frame_id ) {
            if (!$count)
            {
                $current_frame_id = $frame_id;
                $count = true;
            }
            $result[ $frame_id ] = $this->prepareGameData( $frame_id, $p1_id, $p2_id );
            $frame_number     = intval( get_post_meta( $frame_id, 'frame_number', true ) );
            $mo_frame_status  = get_post_meta( $frame_id, 'mo_frame_status', true );
            $winner_id        = intval( get_post_meta( $frame_id, 'winner_id', true ) );

            // آخرین فریم (چه در حال بازی، چه تمام‌شده) رو برای نمایش امتیاز جاری در نظر می‌گیریم
            if ( $mo_frame_status == 'end_frame' && $frame_number >= $max_frame_number ) {
                $max_frame_number  = $frame_number;
                $current_frame_id  = $frame_id;
            }
            if ($mo_frame_status == 'pending')
            {
                foreach ($result[$frame_id] as $val)
                {
                    if($val['score'] > 0)
                    {
                        $current_frame_id = $frame_id;
                        $max_frame_number  = $frame_number;
                        break;
                    }
                }
            }

            // فقط فریم‌های تمام‌شده رو برای شمارش برد در نظر می‌گیریم
            if ( $mo_frame_status != 'pending' ) {
                if ( $winner_id == $p1_id ) {
                    $player_won_frame['player_1']['frames_won']++;
                } elseif ( $winner_id == $p2_id ) {
                    $player_won_frame['player_2']['frames_won']++;
                }
            }
        }

        $player_won_frame['end_frame'] = $max_frame_number;
        if(!$player_won_frame['player_1']['frames_won'] && !$player_won_frame['player_2']['frames_won']) $player_won_frame['end_frame'] = 1;

        foreach ( $result[ $current_frame_id ] as $item ) {
            if ( $item['player_id'] == $p1_id ) $player_won_frame['player_1']['score'] = $item['score'];
            if ( $item['player_id'] == $p2_id ) $player_won_frame['player_2']['score'] = $item['score'];
        }

        $player_won_frame['player_1']['break100'] =  intdiv($player_won_frame['player_1']['score'], 100);
        $player_won_frame['player_2']['break100'] =  intdiv($player_won_frame['player_2']['score'], 100);
        return $player_won_frame;
    }
    function calculate_game_scores1( $game_id ,$p1_id ,$p2_id ) {

        $game_id = absint( $game_id );

        $end_frame_number = 1;
        $end_frame = 1;
        $end_frame_id = 0;

        $player_won_frame = array(
            'player_1' => [
                'score' => 0,
                'frames_won' => 0
            ],
            'player_2' => [
                'score' => 0,
                'frames_won' => 0
            ],
            'end_frame' => 0
        );

        // پیدا کردن تمام فریم‌های مربوط به این بازی با WP_Query
        $frames_query = new \WP_Query( array(
            'post_type'      => 'mo_frame',
            'post_status'    => 'any',
            'posts_per_page' => -1,
            'fields'         => 'ids', // فقط آی‌دی پست‌ها را می‌گیریم، سریع‌تر است
            'meta_query'     => array(
                array(
                    'key'   => 'game_id',
                    'value' => $game_id,
                    'compare' => '=',
                ),
            ),
        ) );


        $result = [];
        $end = 0;
        if ( $frames_query->have_posts() ) {
            $count = 0;
            foreach ( $frames_query->posts as $frame_id )
            {
                $result[$frame_id] = $this->prepareGameData($frame_id,$p1_id,$p2_id);
                if (!$count)
                {
                    $end_frame_id = $frame_id;
                }
                $count++;
                $winner_id = intval(get_post_meta( $frame_id, 'winner_id', true ));
//                if ($winner_id)
//                {
                $mo_frame_status = get_post_meta( $frame_id, 'mo_frame_status', true );

                if ($mo_frame_status != 'pending')
                {
                    $end = $frame_id;
                    $frame_number= get_post_meta( $frame_id, 'frame_number', true );
                    if ($frame_number > $end_frame_number) $end_frame = $frame_id;
                    if ($frame_number > $end_frame_number) $end_frame_id = $frame_id;

                    $end_frame_number = max($end_frame_number,$frame_number);

                    if ( $winner_id == $p1_id ) {
                        $player_won_frame['player_1']['frames_won']++;
                    } elseif ( $winner_id == $p2_id ) {
                        $player_won_frame['player_2']['frames_won']++;
                    }
                }


                }
            $player_won_frame['end_frame'] = intval($end_frame_number);

            foreach ($result[$end_frame_id] as $item)
            {
                if ($item['player_id'] == $p1_id) $player_won_frame['player_1']['score'] = $item['score'];
                if ($item['player_id'] == $p2_id) $player_won_frame['player_2']['score'] = $item['score'];
            }

            }
//        }

        return $player_won_frame;
    }

    /**
     * بررسی می‌کند که آیا بازی در وضعیت pending است یا خیر.
     *
     * @param int $gamePostId
     * @return bool
     */
    private function statusGame(int $gamePostId)
    {
        $status = get_post_meta($gamePostId, 'mo_game_status', true);

        return $status ;
    }

    private function isGameEnd($gamePostId)
    {
        $status = get_post_meta($gamePostId, 'mo_game_status', true);
        return $status == 'mo_end';
    }

    /**
     * تمام متاهای مورد نیاز پست بازی را یک‌جا واکشی می‌کند (بدون واکشی تکراری).
     *
     * @param int $gamePostId
     * @return array<string, mixed>
     */
    private function getGameMeta(int $gamePostId): array
    {
        $match_id =  get_post_meta($gamePostId, 'match_id', true);
        return [
            'match_id'     =>  $match_id,
            'competition_type'     => get_post_meta($match_id, 'competition_type', true),
            'position_1'   => get_post_meta($gamePostId, 'position_1', true),
            'position_2'   => get_post_meta($gamePostId, 'position_2', true),
            'round_number' => get_post_meta($gamePostId, 'round_number', true),
            'table_type'   => get_post_meta($gamePostId, 'table_type', true),
            'player_1'     => get_post_meta($gamePostId, 'player_1', true),
            'player_2'     => get_post_meta($gamePostId, 'player_2', true),
            'iframe_code'   => $this->addAutoplayToIframe(get_post_meta($gamePostId, '_link_aparat', true))

        ];
    }

    /**
     * پارامترهای autoplay و mute را به لینک iframe آپارات اضافه می‌کند
     * و attribute های لازم برای اجازه‌ی autoplay را هم به تگ iframe می‌افزاید.
     *
     * @param string $iframeCode کد کامل embed که از متای _link_aparat می‌آید
     * @return string
     */
    private function addAutoplayToIframe(string $iframeCode): string
    {
        return $iframeCode;
        if (empty($iframeCode)) {
            return $iframeCode;
        }

        // ۱. اضافه کردن autoplay=1 و mute=1 به src
        $iframeCode = preg_replace_callback(
            '/src="([^"]+)"/',
            function ($matches) {
                $url       = $matches[1];
                $separator = str_contains($url, '?') ? '&' : '?';
                $url      .= $separator . 'autoplay=1&mute=1';
                return 'src="' . $url . '"';
            },
            $iframeCode
        );

        // ۲. اضافه کردن allow="autoplay; fullscreen" به تگ iframe (اگه از قبل نداشته باشه)
        if (!str_contains($iframeCode, 'allow=')) {
            $iframeCode = preg_replace(
                '/<iframe\s/',
                '<iframe allow="autoplay; fullscreen" ',
                $iframeCode,
                1
            );
        }

        return $iframeCode;
    }

    /**
     * فیلتر مورد نیاز برای واکشی زمان‌بندی خودکار مسابقه را می‌سازد.
     *
     * @param array<string, mixed> $gameMeta
     * @return array<string, mixed>
     */
    private function buildMatchTimeFilter(array $gameMeta): array
    {
        return [
            'round_number'      => $gameMeta['round_number'],
            'player_1_position' => $gameMeta['position_1'],
            'player_2_position' => $gameMeta['position_2'],
            'game_type'         => $gameMeta['table_type'],
        ];
    }

    /**
     * نام نمایشی بازیکن را از روی آی‌دی پست بازیکن برمی‌گرداند.
     *
     * @param int|string $playerPostId
     * @return string
     */
    private function getPlayerDisplayName($userId): string
    {
        return $this->userModel->get_user_display_name($userId);
    }

    private function getPlayerAvatar($userId): string
    {
        return $this->userModel->get_avatar_url($userId);
    }
}