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

    public function getGames()
    {
        $ids = $this->get_mo_games_with_aparat_link();
        $result = [];
        $page_id  = get_option('as_player_game_details_page_id');
        $base_url = get_permalink($page_id);
        foreach ($ids as $id)
        {
            $item = $this->index($id);
            $item['link']             = add_query_arg('game_id', $id, $base_url);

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
        $start_date = null;
        $end_date  = null;
        $start_time = null;
        $start_date_timestamp = null;
        $matchTime = $this->matchTimeModel->getAll($gameMeta['match_id'], $this->buildMatchTimeFilter($gameMeta));
        if (!empty($matchTime))
        {
            $start_date = $matchTime[0]['start_date_format'];
            $start_time = $matchTime[0]['start_time_format'];
            $end_date = $matchTime[0]['end_date_format'];
            $start_date_timestamp = $matchTime[0]['start_date_timestamp'];
        }

        $summary = new MatchSummary();
        return  [
            'game_id'     => $gamePostId,
            'player_one'    => $summary->formatPlayerData($user_1,$page_url),
            'player_two'    => $summary->formatPlayerData($user_2,$page_url),
            'iframe_code' => $gameMeta['iframe_code'],
            'match_name'  => get_the_title($gameMeta['match_id']),
            'start_date'  => $start_date,
            'start_time'  => $start_time,
            'end_date'    => $end_date,
            'status'      => $this->statusGame($gamePostId),
            'start_date_timestamp' => $start_date_timestamp,
        ];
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
        return [
            'match_id'     => get_post_meta($gamePostId, 'match_id', true),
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