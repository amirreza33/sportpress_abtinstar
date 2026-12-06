<?php

namespace App\inc\Helper;

use App\model\user;
use AsInc\Helper;

class GameHelper
{
    public $sanitizeHelper;
    public $matchHelper;
    public $gameSchedulesHelper;
    public $userModel;

    /**
     * کش داخلی برای گزینه‌های صفحه، تا در طول یک ریکوئست فقط یک‌بار خونده بشن
     */
    private ?string $cachedBaseUrl = null;
    private ?string $cachedBaseUrlLive = null;
    private ?string $cachedBaseUrlScoreOverlay = null;

    public function __construct()
    {
        $this->sanitizeHelper         = new SanitizeHelper();
        $this->matchHelper            = new MatchHelper();
        $this->gameSchedulesHelper    = new GameSchedulesHelper();
        $this->userModel              = new user();
    }

    /**
     * ساخت meta_query نهایی با ترکیب صحیح شرط پایه (EXISTS روی metaKey، در صورت وجود) و شروط اضافی
     */
    private function buildMetaQuery(?string $metaKey, array $extraMetaQuery = [], string $relation = 'AND'): array
    {
        $conditions = [];

        if (!empty($metaKey)) {
            $conditions[] = [
                'key'     => $metaKey,
                'compare' => 'EXISTS',
            ];
        }

        // اگر relation در extraMetaQuery پاس داده شده باشه (مثلاً OR)، همون رو بگیر
        $finalRelation = $extraMetaQuery['relation'] ?? $relation;
        unset($extraMetaQuery['relation']);

        $conditions = array_merge($conditions, array_values($extraMetaQuery));

        // اگه اصلاً هیچ شرطی نداریم، meta_query خالی برگردون (WP_Query با اون مشکلی نداره)
        if (empty($conditions)) {
            return [];
        }

        return array_merge(['relation' => $finalRelation], $conditions);
    }

    /**
     * دریافت ID پست‌های mo_game که متا کلید مشخصی دارند
     *
     * $metaKey اختیاریه: اگه نیازی به شرط پایه نیست، null بفرست و فقط
     * از $extraMetaQuery برای فیلتر کردن استفاده کن.
     */
    public function getGameIdsByMetaKey(?string $metaKey = null, array $extraMetaQuery = [], ?int $limit = null, int $offset = 0): array
    {
        $args = [
            'post_type'   => 'mo_game',
            'post_status' => 'publish',
            'fields'      => 'ids',
            'meta_query'  => $this->buildMetaQuery($metaKey, $extraMetaQuery),
        ];

        if ($limit !== null) {
            $args['posts_per_page'] = $limit;
            $args['offset']         = $offset;
        } else {
            $args['posts_per_page'] = -1;
        }

        $query = new \WP_Query($args);

        return $query->posts;
    }

    public function getUnfinishedGameIds(string $search = ''): array
    {
        $args = [
            'post_type' => 'mo_game',
            'post_status' => 'publish',
            'posts_per_page' => -1,
            'fields' => 'ids',
            'no_found_rows' => true,
            'meta_query' => [[
                'key' => 'mo_game_status',
                'value' => 'mo_end',
                'compare' => '!=',
            ]],
        ];

        if ($search !== '') {
            $args['s'] = $search;
        }

        $query = new \WP_Query($args);
        return array_map('intval', $query->posts);
    }

    /**
     * تعداد کل پست‌های mo_game که متا کلید مشخصی دارند
     */
    public function countGameIdsByMetaKey(?string $metaKey = null, array $extraMetaQuery = []): int
    {
        $query = new \WP_Query([
            'post_type'              => 'mo_game',
            'post_status'            => 'publish',
            'posts_per_page'         => 1,
            'fields'                 => 'ids',
            'meta_query'             => $this->buildMetaQuery($metaKey, $extraMetaQuery),
            'no_found_rows'          => false,
            'update_post_meta_cache' => false,
            'update_post_term_cache' => false,
        ]);

        return (int) $query->found_posts;
    }

    /**
     * گرفتن base URLهای صفحات لینک بازی (با کش داخلی برای جلوگیری از get_option/get_permalink تکراری)
     */
    private function getBaseUrls(): array
    {
        if ($this->cachedBaseUrl === null || $this->cachedBaseUrlLive === null || $this->cachedBaseUrlScoreOverlay === null) {
            $pageId     = get_option('as_player_game_details_page_id');
            $pageIdLive = get_option('as_live_page_id');
            $pageIdScoreOverlay = get_option('as_score_overlay_page_id');

            $this->cachedBaseUrl     = (string) get_permalink($pageId);
            // لینک پخش باید به صفحه عمومی دارای [live_shortcode] برود، نه صفحه اسکور.
            $this->cachedBaseUrlLive = (string) get_permalink($pageIdLive);
            $this->cachedBaseUrlScoreOverlay = (string) get_permalink($pageIdScoreOverlay);
        }

        return [$this->cachedBaseUrl, $this->cachedBaseUrlLive];
    }

    /**
     * متای یک بازی رو می‌گیره (برای موارد تکی؛ برای لیست‌ها از
     */
    public function getGameMeta(int $gamePostId): array
    {
        $matchId = get_post_meta($gamePostId, 'match_id', true);
        [$baseUrl, $baseUrlLive] = $this->getBaseUrls();
        $baseUrlScore = (string) get_permalink(get_option('as_score_overlay_page_id')) ?: $baseUrl;
        $judgeLink = add_query_arg(
            ['mehr_panel_param' => 'rfe_display_frames', 'game_id' => $gamePostId],
            home_url('/')
        );

        return [
            'game_id'          => $gamePostId,
            'match_id'         => $matchId,
            'match_title'      => get_the_title($matchId),
            'competition_type' => get_post_meta($matchId, 'competition_type', true),
            'position_1'       => get_post_meta($gamePostId, 'position_1', true),
            'position_2'       => get_post_meta($gamePostId, 'position_2', true),
            'round_number'     => get_post_meta($gamePostId, 'round_number', true),
            'table_type'       => get_post_meta($gamePostId, 'table_type', true),
            'player_1'         => (int) get_post_meta($gamePostId, 'player_1', true),
            'player_2'         => (int) get_post_meta($gamePostId, 'player_2', true),
            'iframe_code'      => get_post_meta($gamePostId, '_link_aparat', true),
            'live'             => add_query_arg('game_id', $gamePostId, $baseUrlLive),
            'score_link'       => add_query_arg('game_id', $gamePostId, $baseUrlScore),
            'judge_link'       => $judgeLink,
            'link'             => add_query_arg('game_id', $gamePostId, $baseUrl),
        ];
    }

    /**
     * متاهای همه بازی‌ها رو یکجا میگیره (جلوگیری از N+1)
     */
    public function getGamesMetaBulk(array $gameIds): array
    {

        // با یک کوئری کل کش متای این پست‌ها رو پر می‌کنه
        update_meta_cache('post', $gameIds);

        $result = [];
        foreach ($gameIds as $id) {
            // این‌جا دیگه از کش خونده می‌شه، نه از دیتابیس
            $result[$id] = get_post_meta($id);
        }

        return $result;
    }

    /**
     * عنوان همه matchIdها رو یکجا میگیره
     */
    public function getMatchTitlesBulk(array $matchIds): array
    {
        return $this->matchHelper->getTitlesBulk($matchIds);
    }

    /**
     * از روی متای خام (نتیجه getGamesMetaBulk)، آرایه نهایی هر بازی رو میسازه.
     * baseUrl/baseUrlLive رو از getBaseUrls() بگیر و یک‌بار برای کل لیست پاس بده.
     */
    public function buildGameMetaFromRaw(int $gameId, array $rawMeta, array $matchTitles, string $baseUrl, string $baseUrlLive): array
    {
        $matchId = (int) ($rawMeta['match_id'][0] ?? 0);
        $scorePageId = (int) get_option('as_score_overlay_page_id');
        $baseUrlScore = $scorePageId > 0 ? get_permalink($scorePageId) : $baseUrl;
        $baseUrlScore = $baseUrlScore ?: $baseUrl;

        return [
            'game_id'          => $gameId,
            'match_id'         => $matchId,
            'match_title'      => $matchTitles[$matchId] ?? '',
            'competition_type' => $rawMeta['competition_type'][0] ?? '',
            'position_1'       => $rawMeta['position_1'][0] ?? '',
            'position_2'       => $rawMeta['position_2'][0] ?? '',
            'round_number'     => $rawMeta['round_number'][0] ?? '',
            'table_type'       => $rawMeta['table_type'][0] ?? '',
            'player_1'         => (int) ($rawMeta['player_1'][0] ?? 0),
            'player_2'         => (int) ($rawMeta['player_2'][0] ?? 0),
            'iframe_code'      => $rawMeta['_link_aparat'][0] ?? '',
            'live'             => add_query_arg('game_id', $gameId, $baseUrlLive),
            'score_link'       => add_query_arg('game_id', $gameId, $baseUrlScore),
            'judge_link'       => add_query_arg(
                ['mehr_panel_param' => 'rfe_display_frames', 'game_id' => $gameId],
                home_url('/')
            ),
            'link'             => add_query_arg('game_id', $gameId, $baseUrl),
        ];
    }

    /**
     * وضعیت یک بازی رو برمی‌گردونه (رشته خالی اگر مقداری ثبت نشده باشه)
     */
    public function statusGame(int $gamePostId): string
    {
        return (string) get_post_meta($gamePostId, 'mo_game_status', true);
    }

    /**
     * برای لیستی از gamePostId، آرایه نهایی و آماده هر بازی رو برمی‌گردونه.
     * خودش bulk meta، bulk match titles و base URLها رو مدیریت می‌کنه؛
     * پس از بیرون کافیه فقط این یه متد صدا زده بشه (بدون N+1 و بدون تکرار get_option).
     *
     * خروجی: [gamePostId => [...آرایه نهایی مثل buildGameMetaFromRaw...], ...]
     */
    public function getGamesDataBulk(array $gamePostIds): array
    {
        $gamePostIds = $this->sanitizeHelper->sanitizeIds($gamePostIds);

        if (empty($gamePostIds)) {
            return [];
        }

        $rawMetaBulk = $this->getGamesMetaBulk($gamePostIds);

        // استخراج matchId های یکتا برای گرفتن یکجای عنوان‌ها
        $matchIds = [];
        foreach ($rawMetaBulk as $rawMeta) {
            $matchIds[] = (int) ($rawMeta['match_id'][0] ?? 0);
        }

        $matchTitles = $this->getMatchTitlesBulk($matchIds);
        [$baseUrl, $baseUrlLive] = $this->getBaseUrls();

        $result = [];
        foreach ($gamePostIds as $gameId) {
            $rawMeta = $rawMetaBulk[$gameId] ?? [];
            $result[$gameId] = $this->buildGameMetaFromRaw($gameId, $rawMeta, $matchTitles, $baseUrl, $baseUrlLive);
        }

        return $result;
    }

    public function buildGamesResponse(array $gamePostIds): array
    {
        $games      = $this->getGamesDataBulk($gamePostIds);
        $matchTimes = $this->getMatchTimesBulk($games);

        // جمع‌آوری همه player post idها (player_1 / player_2)
        $playerPostIds = [];
        foreach ($games as $gameMeta) {
            if (!empty($gameMeta['player_1'])) {
                $playerPostIds[] = (int) $gameMeta['player_1'];
            }
            if (!empty($gameMeta['player_2'])) {
                $playerPostIds[] = (int) $gameMeta['player_2'];
            }
        }
        $playerPostIds = array_values(array_unique($playerPostIds));

        $realUserIds = [];
        if (!empty($playerPostIds)) {
            // یک کوئری: متای همه player postها رو یکجا کش می‌کنه (شامل user_id)
            update_meta_cache('post', $playerPostIds);

            // حالا از کش می‌خونیم (بدون کوئری اضافه)
            foreach ($playerPostIds as $playerPostId) {
                $uid = get_post_meta($playerPostId, 'user_id', true);
                if ($uid) {
                    $realUserIds[] = (int) $uid;
                }
            }
            $realUserIds = array_values(array_unique($realUserIds));

            if (!empty($realUserIds)) {
                cache_users($realUserIds); // یک کوئری برای همه یوزرهای واقعی
            }
        }

        foreach ($games as $gameId => &$gameMeta) {
            $gameMeta = array_merge($gameMeta, $matchTimes[$gameId] ?? []);

            // از کش می‌خونه، کوئری اضافه نمی‌زنه
            $userId1 = get_post_meta($gameMeta['player_1'] ?? 0, 'user_id', true);
            $userId2 = get_post_meta($gameMeta['player_2'] ?? 0, 'user_id', true);

            $gameMeta['player_one']['display_name'] = $this->userModel->get_user_display_name((int) $userId1);
            $gameMeta['player_two']['display_name'] = $this->userModel->get_user_display_name((int) $userId2);
            $defaultAvatar = Helper::getAvatar('default_avatar_attachment_id');
            $gameMeta['player_one']['avatar'] = get_user_meta((int) $userId1, 'avatar_url', true) ?: $defaultAvatar;
            $gameMeta['player_two']['avatar'] = get_user_meta((int) $userId2, 'avatar_url', true) ?: $defaultAvatar;
        }
        unset($gameMeta);

        return $games;
    }

    public function getMatchTimesBulk(array $gamesMeta): array
    {
        $matchIds  = array_values(array_unique(array_filter(
            array_column($gamesMeta, 'match_id')
        )));
        $matchTimesByMatch = $this->gameSchedulesHelper->getAllByMatchIds($matchIds);

        $result = [];
        foreach ($gamesMeta as $gameId => $gameMeta) {
            $candidates = $matchTimesByMatch[$gameMeta['match_id']] ?? [];
            $found = null;

            foreach ($candidates as $row) {
                if ((int) $row['round_number'] === (int) $gameMeta['round_number']
                    && (string) $row['player_1_position'] === (string) $gameMeta['position_1']
                    && (string) $row['player_2_position'] === (string) $gameMeta['position_2']
                    && (string) $row['game_type'] === (string) $gameMeta['table_type']
                ) {
                    $found = $row;
                    break;
                }
            }

            $result[$gameId] = [
                'start_date'           => $found['start_date_format'] ?? null,
                'start_time'           => $found['start_time_format'] ?? null,
                'end_date'             => $found['end_date_format'] ?? null,
                'start_date_timestamp' => $found['start_date_timestamp'] ?? null,
            ];
        }

        return $result;
    }
}
