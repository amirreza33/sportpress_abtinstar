<?php

namespace App\model;

use wpdb;
use AsInc\form_validate ;

class mo_game extends crud
{
    protected $table_name;
    protected $wpdb;

    public function __construct()
    {
        global $wpdb;
        $this->wpdb = $wpdb;
        $this->table_name = $wpdb->prefix . 'posts'; // جدول پیش‌فرض پست‌ها در وردپرس
        parent::__construct();
    }

    public function mo_game_status_lable($mo_game_id){
        $post_id = $mo_game_id ;
        $status = get_post_meta($post_id, 'mo_game_status', true);

        if (!$status || !in_array($status, ['mo_start', 'mo_end'])) {
            return '<span style="color:#856404; background:#fff3cd; padding:2px 6px; border-radius:3px; font-weight:bold;">در انتظار</span>';
        } elseif ($status === 'mo_start') {
            return '<span style="color:#004085; background:#cce5ff; padding:2px 6px; border-radius:3px; font-weight:bold;">در حال بازی</span>';
        } elseif ($status === 'mo_end') {
            return '<span style="color:#155724; background:#d4edda; padding:2px 6px; border-radius:3px; font-weight:bold;">پایان</span>';
        } else {
            echo esc_html($status);
        }
    }

    public function round_winner_or_loser($game_id){
        $res = get_post_meta($game_id, 'table_type', true) ;
        if($res == false) {
            return "winner" ;
        }else{
            return $res ;
        }
    }


    /**
     * محاسبه تعداد کل راندهای جدول حذفی بر اساس تعداد ردیف‌های راند اول
     * مثلاً اگر راند 1 دارای 8 ردیف باشد، خروجی 4 است (8->4->2->1)
     * اگر 32 ردیف باشد، خروجی 6 است (32->16->8->4->2->1)
     *
     * @param int $matchId
     * @return int تعداد کل راند‌ها (راند آخر)
     */
    protected function getTotalRounds(int $matchId,$match_type): int
    {
        global $wpdb;
        $table = $wpdb->prefix . 'round1_matches';

        // شمارش تعداد ردیف‌های راند اول (round_number = 1)
        $firstRoundCount = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table WHERE match_id = %d AND round_number = 1",
            $matchId
        ));

        if (!$firstRoundCount || $firstRoundCount < 1) {
            return 0; // اگر داده‌ای وجود ندارد، 0 برگردان
        }

        $count = (int)$firstRoundCount;
        $rounds = 0;

        // حلقه برای محاسبه تعداد راند‌ها تا رسیدن به 1
        while ($count > 1) {
            $rounds++;
            $count = (int)ceil($count / 2);
        }
        if($match_type == "doubleElimination" OR $match_type == "doubleEliminationGroup"){
            $rounds++ ;
        }

        return $rounds+1;
    }

    /**
     * ایجاد پست بازی جدید با متاهای مرتبط (اصلاح‌شده برای منطق position-based)
     * تغییرات:
     * - منطق بر اساس position (pos1 و pos2) برای تعیین سمت (player_1/player_2, position_1/position_2).
     * - برای هر player، بر اساس فرد/زوج بودن position، target_key محاسبه می‌شود (odd → 1, even → 2).
     * - چک conflict: اگر هر دو player به یک سمت map شوند (مثل pos1=1, pos2=3 هر دو odd → player_1)، error یا swap.
     * - در existing game: به‌روزرسانی بر اساس target_key (فقط اگر خالی).
     * - در new game: ست position_1/position_2 بر اساس min/max یا محاسبه opposite.
     * - حفظ single_team logic، اما با position integration.
     * - فرض: pos1 برای player1TeamId، pos2 برای player2TeamId (اگر null، فقط یکی).
     */
    public function createGame(int $matchId, ?int $player1TeamId, ?int $player2TeamId, ?int $player1RoundId, ?int $player2RoundId, int $roundNumber, int $pos1, ?int $pos2,$notice ,$table_type, $single_team = 1)
    {

        $match_type = get_post_meta($matchId,"knockout_table_type",true) ;

        if ($match_type == "teamEvent" OR $match_type == "leagueTeam") {
            $player1_id = $player1TeamId;
            $player2_id = $player2TeamId;
        }
        if ($match_type == "Knockout" OR $match_type == "doubleElimination"
            OR $match_type == "doubleEliminationGroup" OR $match_type == "league") {
            $player1_id = $player1RoundId;
            $player2_id = $player2RoundId;
        }


        $finalround = $this->getTotalRounds($matchId,$match_type);
        if ($finalround == $roundNumber) {
            return "";
        }

        // محاسبه target keys برای player1 (بر اساس pos1)
        $is_odd_pos1 = ($pos1 % 2 == 1);
        $target_player_key1 = $is_odd_pos1 ? 'player_1' : 'player_2';
        $target_position_key1 = $is_odd_pos1 ? 'position_1' : 'position_2';

        // محاسبه target keys برای player2 (اگر pos2 وجود دارد)
        $target_player_key2 = null;
        $target_position_key2 = null;
        if ($pos2 !== null) {
            $is_odd_pos2 = ($pos2 % 2 == 1);
            $target_player_key2 = $is_odd_pos2 ? 'player_1' : 'player_2';
            $target_position_key2 = $is_odd_pos2 ? 'position_1' : 'position_2';
        }

        // چک conflict: اگر هر دو player به یک سمت map شوند (مثل pos1=1 odd, pos2=3 odd → هر دو player_1)
        if ($player2_id != null && $target_player_key1 === $target_player_key2) {
            // swap player2 به سمت مقابل (یا error، اما swap منطقی‌تر برای جفت)
            $target_player_key2 = ($target_player_key1 === 'player_1') ? 'player_2' : 'player_1';
            $target_position_key2 = ($target_position_key1 === 'position_1') ? 'position_2' : 'position_1';
            // هشدار optional: می‌توان notice ست کرد
        }

        // محاسبه opposite positions (مانند کد اول: odd → +1, even → -1)
        $opposite_position1 = $is_odd_pos1 ? ($pos1 + 1) : ($pos1 - 1);
        $opposite_position2 = ($pos2 !== null) ? (($pos2 % 2 == 1) ? ($pos2 + 1) : ($pos2 - 1)) : null;

        // ابتدا بررسی وجود بازی مشابه با این match, round, positions (بهبود findExistingGame فرضی)

        if($match_type == "teamEvent"){
            $existingGameId = $this->findExistingGame($matchId, $roundNumber, $player1_id, $player2_id, $pos1, $pos2,$table_type, $single_team);

        }
        if($match_type == "Knockout" OR $match_type == "doubleElimination" OR $match_type == "doubleEliminationGroup"){
            //var_dump("this is round $roundNumber pos  $pos1  $pos2 players $player1_id  $player2_id");
            $existingGameId = $this->findExistingGame($matchId, $roundNumber, $player1_id, $player2_id, $pos1, $pos2,$table_type, $single_team);
            //var_dump("this is existing $existingGameId");
        }

        if ($existingGameId) {

            // بازی موجود است: به‌روزرسانی بر اساس target_key (فقط اگر خالی)
            $updated = false;

            // برای player1: چک و آپدیت target سمت
            $existing_target1 = get_post_meta($existingGameId, $target_player_key1, true);
            if (empty($existing_target1) && !empty($player1_id)) {
                update_post_meta($existingGameId, $target_player_key1, $player1_id);
                update_post_meta($existingGameId, $target_position_key1, $pos1); // ست position اگر لازم
                $updated = true;
            }

            // برای player2: چک و آپدیت target سمت (با منطق single_team حفظ‌شده)
            if ($player2_id !== null) {
                $existing_target2 = get_post_meta($existingGameId, $target_player_key2, true);
                if ((empty($existing_target2) || $existing_target2 == "" || $existing_target2 == null) && !empty($player2_id)) {
                    update_post_meta($existingGameId, $target_player_key2, $player2_id);
                    update_post_meta($existingGameId, $target_position_key2, $pos2); // ست position
                    $updated = true;
                }
            }

            /*if ($single_team == 2) {
                // منطق single_team حفظ‌شده، اما با target_key2
                $existing_target2 = get_post_meta($existingGameId, $target_player_key2, true);
                if (empty($existing_target2) && !empty($player1TeamId)) {
                    update_post_meta($existingGameId, $target_player_key2, $player1TeamId);
                    $updated = true;
                }
            }*/

            // آپدیت opposite positions اگر خالی (مانند کد اول)
            $opposite_key1 = ($target_player_key1 === 'player_1') ? 'position_2' : 'position_1';
            $opposite_pos1 = get_post_meta($existingGameId, $opposite_key1, true);
            if ((new form_validate())->is_empty($opposite_pos1)) {
                //update_post_meta($existingGameId, $opposite_key1, $opposite_position1);
            }

            if ($pos2 !== null) {
                $opposite_key2 = ($target_player_key2 === 'player_1') ? 'position_2' : 'position_1';
                $opposite_pos2 = get_post_meta($existingGameId, $opposite_key2, true);
                if ((new form_validate())->is_empty($opposite_pos2)) {
                    //update_post_meta($existingGameId, $opposite_key2, $opposite_position2);
                }
            }

            // آپدیت round_number و متاهای دیگر
            update_post_meta($existingGameId, 'round_number', $roundNumber);
            update_post_meta($existingGameId, 'table_type', $table_type);



            $notice->set_notice('game_updated'.$roundNumber.$pos1.$pos2.$player1_id.$player2_id, "بازی موجود در راند {$roundNumber} آپدیت شد بر اساس پوزیشن‌ها ({$pos1}, " . ($pos2 ?? 'N/A') . ").", 'success');


            return $existingGameId;
        }

        // اگر بازی مشابه وجود نداشت، بازی جدید ایجاد کن
        $postArr = [
            'post_title'   => "بازی راند {$roundNumber} جایگاه {$pos1}" . ($pos2 !== null ? " و جایگاه {$pos2}" : ""),
            'post_type'    => 'mo_game',
            'post_status'  => 'publish',
            'post_author'  => get_current_user_id(),
        ];

        $gamePostId = wp_insert_post($postArr);

        if (is_wp_error($gamePostId) || !$gamePostId) {
            $notice->set_notice('post_create_error', 'خطا در ایجاد پست بازی جدید.', 'error');
            return false;
        }

        // ذخیره متاهای بازی بر اساس target keys (position-based)
        update_post_meta($gamePostId, 'match_id', $matchId);
        update_post_meta($gamePostId, 'round_number', $roundNumber);
        update_post_meta($gamePostId, 'table_type', $table_type);

        // ست player1 و position1 بر اساس target
        if (!empty($player1_id)) {

            update_post_meta($gamePostId, $target_player_key1, $player1_id);
            update_post_meta($gamePostId, $target_position_key1, $pos1);
            // ست opposite position1 اگر لازم
            $opposite_key1 = ($target_player_key1 === 'player_1') ? 'position_2' : 'position_1';
            update_post_meta($gamePostId, $opposite_key1, $opposite_position1);
        }

        // ست player2 و position2 بر اساس target (اگر وجود دارد)
        if ($player2_id !== null && !empty($player2_id)) {

            update_post_meta($gamePostId, $target_player_key2, $player2_id);
            update_post_meta($gamePostId, $target_position_key2, $pos2);
            // ست opposite position2
            $opposite_key2 = ($target_player_key2 === 'player_1') ? 'position_2' : 'position_1';
            update_post_meta($gamePostId, $opposite_key2, $opposite_position2);
        } elseif ($single_team == 2 && !empty($player1_id)) {
            // منطق single_team: player2 را با player1 پر کن
            //update_post_meta($gamePostId, $target_player_key2 ?? 'player_2', $player1TeamId);
        }

        // متاهای round_id (حفظ‌شده)
        //update_post_meta($gamePostId, 'player_1', $player1RoundId);
        //update_post_meta($gamePostId, 'player_2', $player2RoundId);

        // متاهای اضافی (مانند کد اول: status, framesPerGame)
        update_post_meta($gamePostId, 'mo_game_status', 'pending');
        $framesPerGame = (int) get_post_meta($matchId, 'framesPerGame', true);
        if ($framesPerGame < 1) {
            $framesPerGame = 11;
            update_post_meta($matchId, 'framesPerGame', $framesPerGame);
        }
        update_post_meta($gamePostId, 'framesPerGame', $framesPerGame);

       $notice->set_notice('game_created'.$gamePostId, "بازی جدید در راند {$roundNumber}، جایگاه‌های {$pos1}" . ($pos2 !== null ? " و {$pos2}" : "") . " ایجاد شد.", 'success');

        return $gamePostId;
    }

    /**
     * جستجوی بازی موجود با شرایط داده شده
     *
     * @param int $matchId
     * @param int $roundNumber
     * @param int|null $player1TeamId
     * @param int|null $player2TeamId
     * @param int $pos1
     * @param int|null $pos2
     * @return int|false شناسه بازی موجود یا false اگر وجود نداشت
     */
    protected function findExistingGame(int $matchId, int $roundNumber,  $player1TeamId,  $player2TeamId,  $pos1,  $pos2,$table_type ,$single_team=1)
    {
        $meta_query = [
            'relation' => 'AND',
            ['key' => 'match_id', 'value' => $matchId, 'compare' => '='],
            ['key' => 'round_number', 'value' => $roundNumber, 'compare' => '='],
            ['key' => 'table_type', 'value' => $table_type, 'compare' => '='],

        ];




        // جستجو برای بازی‌هایی که player_1 یا player_2 برابر با یکی از بازیکنان داده شده باشد
        $player_meta_query = [
            'relation' => 'OR',
            ['key' => 'player_1', 'value' => $player1TeamId, 'compare' => '='],
            ['key' => 'player_1', 'value' => $player2TeamId, 'compare' => '='],
            ['key' => 'player_2', 'value' => $player1TeamId, 'compare' => '='],
            ['key' => 'player_2', 'value' => $player2TeamId, 'compare' => '='],


            ['key' => 'position_1', 'value' => $pos1, 'compare' => '='],
            ['key' => 'position_1', 'value' => $pos2, 'compare' => '='],
            ['key' => 'position_2', 'value' => $pos1, 'compare' => '='],
            ['key' => 'position_2', 'value' => $pos2, 'compare' => '='],

        ];




        $meta_query[] = $player_meta_query;


        $args = [
            'post_type' => 'mo_game',
            'post_status' => ['publish'],
            'meta_query' => $meta_query,
            'posts_per_page' => 1,
            'fields' => 'ids',
        ];


        $posts = get_posts($args);




        if (!empty($posts)) {
            return $posts[0];
        }

        return false;
    }

    /**
     * به‌روزرسانی متاهای بازی
     *
     * @param int $gamePostId
     * @param array $metaFields آرایه کلید => مقدار متاها
     * @return bool
     */
    public function updateGameMeta(int $gamePostId, array $metaFields): bool
    {
        if (!$gamePostId || empty($metaFields)) {
            return false;
        }

        foreach ($metaFields as $key => $value) {
            update_post_meta($gamePostId, $key, $value);
        }

        return true;
    }

    /**
     * حذف بازی بر اساس شناسه پست
     *
     * @param int $gamePostId
     * @return bool
     */
    public function deleteGame(int $gamePostId): bool
    {
        $deleted = wp_delete_post($gamePostId, true);
        return ($deleted !== false && $deleted !== null);
    }

    /**
     * دریافت بازی بر اساس شناسه پست
     *
     * @param int $gamePostId
     * @return WP_Post|null
     */
    public function getGameById(int $gamePostId)
    {
        $post = get_post($gamePostId);
        if ($post && $post->post_type === 'mo_game') {
            return $post;
        }
        return null;
    }

    /**
     * دریافت بازی‌ها بر اساس شرایط دلخواه
     *
     * @param array $args آرایه پارامترهای WP_Query
     * @return array آرایه پست‌ها
     */
    public function getGames(array $args = [])
    {
        $defaultArgs = [
            'post_type'      => 'mo_game',
            'post_status'    => ['publish', 'draft'],
            'posts_per_page' => -1,
        ];

        $queryArgs = array_merge($defaultArgs, $args);

        return get_posts($queryArgs);
    }

    public function get_game_players_name($gameID)
    {
        $player1 = get_post_meta($gameID, 'player_1', true);
        $post = get_post_meta($gameID, 'match_id', true);
        $knockout_table_type = get_post_meta($post)['knockout_table_type'];
        $player2 = get_post_meta($gameID, 'player_2', true);
        $user = new user();
        $player1 = $user->get_player_name($knockout_table_type,$player1);
        $player2 = $user->get_player_name($knockout_table_type,$player2);
        return [
            'player1' => $player1,
            'player2' => $player2,
        ];
    }

    public function get_game_players_id($gameID)
    {
        $player1 = get_post_meta($gameID, 'player_1', true);
        $player2 = get_post_meta($gameID, 'player_2', true);
        return [
            'player1' => $player1,
            'player2' => $player2,
        ];
    }

    public function findOneByMeta(array $meta_query): ?int
    {
        $query_args = [
            'post_type'      => 'mo_game',
            'posts_per_page' => 1,
            'post_status'    => 'publish',
            'meta_query'     => $meta_query,
        ];

        $game_query = new \WP_Query($query_args);
        $target_game_id = 0;

        if ($game_query->have_posts()) {
            $target_game_post = $game_query->posts[0];
            $target_game_id = $target_game_post->ID;
            wp_reset_postdata();
        }

        return $target_game_id;
    }

    public function validateGame($game_id): bool
    {
        return $game_id && get_post_type($game_id) === 'mo_game';
    }
}
