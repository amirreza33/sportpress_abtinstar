<?php

namespace App\inc;

use AsInc\Helper;

/**
 * Class GameData
 * مدیریت بهینه داده‌های مسابقات با رعایت اصول Scalability
 */
class GameData {

    private $db;
    private static string $DEFAULT_AVATAR = '';
    private const countItems = 10;

    public function __construct() {
        global $wpdb;
        $this->db = $wpdb;
        self::$DEFAULT_AVATAR =  Helper::getAvatar('default_avatar_attachment_id');
    }

    public function get_recent_matches_summary(string $after_date): array
    {
        global $wpdb;

        // استفاده از JOIN برای فیلتر کردن در سطح دیتابیس
        // دقت کنید: این کوئری بازی‌هایی را می‌آورد که در جدول پست‌های وردپرس وجود دارند و متاهای لازم را دارند
        $query = $wpdb->prepare("
        SELECT gs.*, p.ID as game_post_id
        FROM {$wpdb->prefix}game_schedules gs
        JOIN {$wpdb->prefix}posts p ON p.post_type = 'mo_game'
        -- جوین کردن جداول متا برای فیلتر کردن
        JOIN {$wpdb->prefix}postmeta pm1 ON p.ID = pm1.post_id AND pm1.meta_key = 'match_id' AND pm1.meta_value = gs.match_id
        JOIN {$wpdb->prefix}postmeta pm2 ON p.ID = pm2.post_id AND pm2.meta_key = 'mo_game_status' AND pm2.meta_value != 'end_game'
        WHERE gs.start_date > %d
        GROUP BY gs.id
        ORDER BY gs.start_date DESC 
        LIMIT 10
    ", $after_date);

        $schedules = $wpdb->get_results($query);

        $items = [];
        foreach ($schedules as $row) {
            // حالا مطمئن هستیم که این ردیف‌ها معتبر هستند
            $p1_id = get_post_meta($row->game_post_id, 'player_1', true);
            $p2_id = get_post_meta($row->game_post_id, 'player_2', true);

            if (!$p1_id || !$p2_id) continue;

            $items[] = [
                'date'       => jdate('F d', $row->start_date),
                'time'       => jdate('H:i', $row->start_date),
                'match_name' => get_the_title($row->match_id),
                'player_one' => $this->format_player_data($p1_id),
                'player_two' => $this->format_player_data($p2_id),
            ];
        }

        return $items;
    }

    public function get_recent_matches_summary3(string $after_date)
    {
        global $wpdb;

        $schedules = $wpdb->get_results($wpdb->prepare("
        SELECT *
        FROM {$wpdb->prefix}game_schedules gs
        WHERE gs.start_date > %d
        ORDER BY start_date DESC 
        LIMIT 10
    ", $after_date));


        $items = [];
        foreach ($schedules as $row) {
            $result = [];
            $args = [
                'post_type' => 'mo_game',
                'meta_query' => [
                    'relation' => 'AND',
                    ['key' => 'match_id', 'value' => $row->match_id, 'compare' => '='],
                    ['key' => 'position_2', 'value' => $row->player_2_position, 'compare' => '='],
                    ['key' => 'position_1', 'value' => $row->player_1_position, 'compare' => '='],
                    ['key' => 'round_number', 'value' => $row->round_number, 'compare' => '='],
                    ['key' => 'table_type', 'value' => $row->game_type, 'compare' => '='],
                    ['key' => 'mo_game_status', 'value' => 'end_game', 'compare' => '!='],
                    ['key' => 'player_1', 'compare' => 'EXISTS'],
                    ['key' => 'player_2', 'compare' => 'EXISTS'],
                ],
            ];

            $query = new \WP_Query($args);

            if ($query->have_posts()) {
                $query->the_post();
                $id = get_the_ID();

                $player_1 = get_post_meta($id, 'player_1', true);
                $player_2 = get_post_meta($id, 'player_2', true);

                if (empty($player_1) || empty($player_2)) {
                    continue;
                }

                $user_id_1 = get_post_meta($player_1, 'user_id', true);
                $user_id_2 = get_post_meta($player_2, 'user_id', true);

                if (empty($user_id_1) || empty($user_id_2)) {
                    continue;
                }

                $user_1 = get_userdata($user_id_1);
                $user_2 = get_userdata($user_id_2);

                if (!$user_1 || !$user_2) {
                    continue;
                }

                $result['date'] = jdate('F d', $row->start_date);
                $result['time'] = jdate('H:i', $row->start_date);
                $result['match_name'] = get_the_title($row->match_id);

                $avatar_1 = get_user_meta($user_1->ID, 'avatar_url', true) ?: self::$DEFAULT_AVATAR;
                $result['player_one'] = [
                    'avatar' => $avatar_1,
                    'display_name' => $user_1->display_name,
                    'id' => $user_1->ID,
                ];

                $avatar_2 = get_user_meta($user_2->ID, 'avatar_url', true) ?: self::$DEFAULT_AVATAR;
                $result['player_two'] = [
                    'avatar' => $avatar_2,
                    'display_name' => $user_2->display_name,
                    'id' => $user_2->ID,
                ];

                $items[] = $result;
            }
            wp_reset_postdata();
        }

        return $items;
    }


    public function get_recent_matches_summary2  (string $after_date)
    {

        global $wpdb;

        $schedules = $wpdb->get_results($wpdb->prepare("
            SELECT *
            FROM {$wpdb->prefix}game_schedules gs
            WHERE gs.start_date > %d
        
            ORDER BY start_date DESC
             LIMIT 10
        ", $after_date));

        $items = [];
        foreach ($schedules as $row)
        {
            $result = [];
            $args = array(
                'post_type' => 'mo_game',
                'meta_query' => array(
                    'relation' => 'AND',
                    array(
                        'key' => 'match_id',
                        'value' => $row->match_id,
                        'compare' => '='
                    ),
                    array(
                        'key' => 'position_2',
                        'value' => $row->player_2_position,
                        'compare' => '='
                    ),
                    array(
                        'key' => 'position_1',
                        'value' => $row->player_1_position,
                        'compare' => '='
                    ),
                    array(
                        'key' => 'round_number',
                        'value' => $row->round_number,
                        'compare' => '='
                    ),
                    array(
                        'key' => 'table_type',
                        'value' => $row->game_type,
                        'compare' => '='
                    ),
                    array(
                        'key' => 'mo_game_status',
                        'value' => 'end_game',
                        'compare' => '!='
                    ),
                    array(
                        'key' => 'player_1',
                        'compare' => 'EXISTS'
                    ),
                    array(
                        'key' => 'player_2',
                        'compare' => 'EXISTS'
                    )
                )
            );


            $query = new \WP_Query( $args );

            if ( $query->have_posts() ) {
                while ( $query->have_posts() ) {
                    $query->the_post();
                    $id = get_the_ID();

                    $player_1 = get_post_meta( $id, 'player_1', true );
                    $player_2 = get_post_meta( $id, 'player_2', true );
                    if ( empty( $player_1 ) ) {
                        return null;
                    }

                    $user_id = get_post_meta( $player_1, 'user_id', true );

                    if ( empty( $user_id ) ) {
                        return null;
                    }

                    $user_1 = get_user( $user_id );
                    $user_1 = $user_1->data;
                    $result['date'] = jdate('F d',$row->start_date);
                    $result['time'] = jdate('H:i',$row->start_date);
                    $avatar_1 = get_user_meta( $user_1->ID, 'avatar_url', true ) ?: self::$DEFAULT_AVATAR;
                    $result['player_one']['avatar'] =$avatar_1;
                    $result['player_one']['display_name'] = $user_1->display_name;
                    $result['player_one']['id'] = $user_1->ID;

                    if ( empty( $player_2 ) ) {
                        return null;
                    }

                    $user_id = get_post_meta( $player_2, 'user_id', true );

                    if ( empty( $user_id ) ) {
                        return null;
                    }


                    // اطلاعات کاربر اول


// اطلاعات کاربر دوم
                    $user_id = get_post_meta( $player_2, 'user_id', true );
                    $user_2 = get_user( $user_id);

                    $user_2 = $user_2->data;
                    $avatar_2 = get_user_meta( $user_2->ID, 'avatar_url', true ) ?: self::$DEFAULT_AVATAR;
                    $result['player_two']['avatar'] =$avatar_2;
                    $result['player_two']['display_name'] = $user_2->display_name;
                    $result['player_two']['id'] = $user_2->ID;
                    $result['match_name'] = get_the_title( $row->match_id );


                }
            }
            wp_reset_postdata();

            if (!empty($result)) $items[] = $result;
        }

        return $items;


    }

    /**
     * دریافت خلاصه مسابقات با پشتیبانی از محدوده (Pagination)
     *
     * @param string $before_date تاریخ مرجع
     * @param int $startLimit نقطه شروع (Offset)
     * @param int $endLimit تعداد آیتم‌ها در هر صفحه (Limit)
     */
    public function get_recent_matches_summary1(string $before_date, int $page_num): array|WP_Error {

        $startLimit = ($page_num-1) * self::countItems;
        $endLimit = $page_num * self::countItems;

        // ۱. ساخت کلید کش منحصر به فرد برای هر صفحه
        // چون محدودیت‌ها تغییر می‌کنند، کلید کش هم باید شامل start و end باشد
        $cache_key = "recent_matches_{$startLimit}_{$endLimit}_{$before_date}";
        $cached_data = wp_cache_get($cache_key, 'game_data');
        if (false !== $cached_data) {
            return $cached_data;
        }

        // ۲. اجرای کوئری با استفاده از Offset و Limit
        // ما از $startLimit به عنوان OFFSET و از $endLimit به عنوان LIMIT استفاده می‌کنیم
        $sql = $this->build_lightweight_match_query($startLimit, self::countItems);

        // آماده‌سازی پارامترها برای جلوگیری از SQL Injection
        $matches = $this->db->get_results(
            $this->db->prepare($sql, $before_date)
        );

        if ($this->db->last_error) {
            return new WP_Error('db_error', 'Database error: ' . $this->db->last_error);
        }

        if (empty($matches)) {
            return [];
        }

        // ۳. استخراج تمام User ID های مورد نیاز (Bulk Fetch)
        $user_ids = $this->extract_user_ids($matches);
        $users_map = $this->fetch_users_data_bulk($user_ids);

        // ۴. ترکیب داده‌ها
        $formatted_results = $this->format_and_merge_data($matches, $users_map);

        // ۵. ذخیره در کش
        wp_cache_set($cache_key, $formatted_results, 'game_data', 600);

        return $formatted_results;
    }

    /**
     * کوئری اصلاح شده برای پشتیبانی از Pagination
     */
    private function build_lightweight_match_query1(int $offset, int $limit): string {
        // توجه: در $wpdb->prepare نمی‌توان برای LIMIT و OFFSET از placeholder استفاده کرد (به دلیل محدودیت‌های MySQL)
        // بنابراین آن‌ها را به صورت مستقیم اما با رعایت امنیت (intval) در رشته قرار می‌دهیم.

        return "
            SELECT 
                gs.match_id, 
                gs.start_date,
                p1.player_id AS p1_id,
                p2.player_id AS p2_id,
                p.post_title AS match_name
            FROM mo_game_schedules gs
            INNER JOIN mo_round1_matches p1 ON gs.match_id = p1.match_id 
                AND gs.round_number = p1.round_number 
                AND p1.position = gs.player_1_position
            INNER JOIN mo_round1_matches p2 ON gs.match_id = p2.match_id 
                AND gs.round_number = p2.round_number 
                AND p2.position = gs.player_2_position
            INNER JOIN mo_posts p ON gs.match_id = p.ID
            /* اضافه کردن JOIN برای جدول متا پست */
            INNER JOIN mo_postmeta pm ON p.ID = pm.post_id
            WHERE gs.start_date > %s
              /* شرط فیلتر کردن بر اساس متا دیتا */
              AND pm.meta_key = 'mo_match_status'
              AND pm.meta_value = 'table_created'
            ORDER BY gs.start_date DESC
            LIMIT " . intval($limit) . " OFFSET " . intval($offset) . "
        ";

    }


    /**
     * جمع‌آوری تمام IDهای کاربران برای جلوگیری از کوئری‌های تکراری در حلقه
     */
    private function extract_user_ids(array $matches): array {
        $ids = [];
        foreach ($matches as $m) {
            // ما نیاز داریم از postmeta استفاده کنیم تا بفهمیم player_id مربوط به کدام user_id است
            // این بخش را می‌توانید در کوئری اصلی سبک‌تر هم بیاورید، اما اینجا برای تمیزی کد جدا شده
            $ids[] = $this->get_user_id_from_player_id($m->p1_id);
            $ids[] = $this->get_user_id_from_player_id($m->p2_id);
        }
        return array_unique(array_filter($ids));
    }

    /**
     * پیدا کردن User ID از طریق Player ID (استفاده از یک کوئری ساده)
     */
    private function get_user_id_from_player_id(int $player_id): ?int {
        global $wpdb;
        $user_id = $wpdb->get_var($wpdb->prepare(
            "SELECT meta_value FROM {$wpdb->postmeta} WHERE post_id = %d AND meta_key = 'user_id' LIMIT 1",
            $player_id
        ));
        return $user_id ? (int)$user_id : null;
    }

    /**
     * دریافت اطلاعات تمام کاربران به صورت یکجا (Bulk Fetch)
     * این کار باعث می‌شود به جای ۱۰ کوئری، فقط ۱ کوئری به usermeta زده شود.
     */
    private function fetch_users_data_bulk(array $user_ids): array {
        if (empty($user_ids)) return [];

        global $wpdb;
        $ids_placeholder = implode(',', array_map('intval', $user_ids));

        // دریافت اطلاعات پایه از جدول users
        $users = $wpdb->get_results("SELECT ID, display_name FROM {$wpdb->users} WHERE ID IN ($ids_placeholder)");

        $users_map = [];
        foreach ($users as $user) {
            $users_map[$user->ID] = [
                'display_name' => $user->display_name,
                'first_name'   => '',
                'last_name'    => '',
                'avatar'       => null
            ];
        }

        // دریافت تمام متادیتاهای مورد نیاز در یک کوئری واحد
        $meta_query = "
            SELECT user_id, meta_key, meta_value 
            FROM {$wpdb->usermeta} 
            WHERE user_id IN ($ids_placeholder) 
            AND meta_key IN ('first_name', 'last_name', 'simple_local_avatar')
        ";
        $metas = $wpdb->get_results($meta_query);

        foreach ($metas as $meta) {
            if (!isset($users_map[$meta->user_id])) continue;

            switch ($meta->meta_key) {
                case 'first_name':
                    $users_map[$meta->user_id]['first_name'] = trim($meta->meta_value);
                    break;
                case 'last_name':
                    $users_map[$meta->user_id]['last_name'] = trim($meta->meta_value);
                    break;
                case 'simple_local_avatar':
                    $users_map[$meta->user_id]['avatar'] = $this->parse_avatar($meta->meta_value);
                    break;
            }
        }

        return $users_map;
    }

    private function format_and_merge_data(array $matches, array $users_map): array {
        $formatted = [];
        foreach ($matches as $row) {
            // پیدا کردن اطلاعات کاربر از طریق map که در مرحله قبل ساخته شد
            $u1_id = $this->get_user_id_from_player_id($row->p1_id);
            $u2_id = $this->get_user_id_from_player_id($row->p2_id);

            $u1 = $users_map[$u1_id] ?? $this->get_empty_user_template();
            $u2 = $users_map[$u2_id] ?? $this->get_empty_user_template();


            $formatted[] = (object) [
                'id'           => (int) $row->match_id,
                'match_name'   => $row->match_name,
                'time'         => jdate('H:i', $row->start_date),
                'date'         => jdate('F d', $row->start_date),
                'player_one'   => [
                    'id'         => (int) $row->p1_id,
//                    'full_name'  => trim($u1['first_name'] . ' ' . $u1['last_name']) ?: $u1['display_name'],
                    'full_name'  =>  $u1['display_name'],
                    'avatar_url' => $u1['avatar'] ?: self::$DEFAULT_AVATAR,
                ],
                'player_two'   => [
                    'id'         => (int) $row->p2_id,
//                    'full_name'  => trim($u2['first_name'] . ' ' . $u2['last_name']) ?: $u2['display_name'],
                    'full_name'  =>  $u2['display_name'],
                    'avatar_url' => $u2['avatar'] ?: self::$DEFAULT_AVATAR,
                ],
            ];
        }
        return $formatted;
    }

    private function get_empty_user_template(): array {
        return ['display_name' => '', 'first_name' => '', 'last_name' => '', 'avatar' => null];
    }

    private function parse_avatar($meta): ?string {
        $avatar = maybe_unserialize($meta);
        if (is_array($avatar) && isset($avatar['full'])) return $avatar['full'];
        return is_string($avatar) ? $avatar : null;
    }
}
