<?php

/**
 * Ranking Model ساده: محاسبه ranking با حلقه‌ها (بدون کوئری پیچیده)
 * - قدم‌به‌قدم: 1. ended games بگیر. 2. loop + filter match/type. 3. extract winner/loser + count stats.
 * - Players: منحصربه‌فرد از final_winner_id / final_loser_id (valid games).
 * - Wins: count final_winner_id == player. Losses: final_loser_id == player. Draws: 0 (بدون position).
 * - Score = wins * 3.
 * - Cache: transients برای performance.
 */

namespace App\model ;

class rankingModel extends  model
{
    private $wpdb;
    private $user ;

    public function __construct()
    {
        global $wpdb;
        $this->wpdb = $wpdb;
        $this->user = user::get_instance();
    }

    /**
     * گرفتن rankings (sorted descending score)
     *
     * @param int $match_id 0=همه، >0=فیلتر
     * @param string $competition_type 'all' یا خاص (مثل 'snooker')
     * @param int $game_id
     * @param int $winner_id
     * @param int $loser_id
     * @return array [player_id => ['name' => 'Ali', 'wins' => 2, 'losses' => 1, 'games_played' => 3, 'score' => 6, 'rank' => 1]]
     */
    public function get_rankingsByGameID(int $match_id = 0, string $competition_type = 'all',$max=512): array
    {

        // Cache
        $cache_key = 'rankings_simple_' . $match_id . '_' . md5($competition_type);
        $cached = get_transient($cache_key);
        if ($cached !== false) {
            //return $cached;
        }

        // Normalize
        $competition_type = strtolower(trim($competition_type));
        if ($competition_type !== 'all' && empty($competition_type)) {
            $competition_type = 'all';
        }

//         قدم 1: همه game IDs که status='mo_end' (query ساده، بدون JOIN)
        $ended_games_query = $this->wpdb->prepare(
            "SELECT post_id FROM {$this->wpdb->prefix}postmeta
     WHERE meta_key = %s AND meta_value = %s",
            'mo_game_status',
            'mo_end'
        );
        $status_metas = $this->wpdb->get_results($ended_games_query, ARRAY_A);
        $ended_game_ids = array_column($status_metas, 'post_id');  // array [123, 456, ...]

        if (empty($ended_game_ids)) {
            set_transient($cache_key, [], HOUR_IN_SECONDS);
            return [];
        }

        // قدم 2: حلقه روی ended games – فیلتر match_id و type، جمع‌آوری valid games و players
        $valid_game_ids = [];  // games که فیلتر رو پاس کردن
        $all_players = [];     // unique players از winner/loser

        foreach ($ended_game_ids as $game_id) {
            // 2a: match_id game رو بگیر (meta query ساده)
            $match_id_game = $this->get_meta_value($game_id, 'match_id');
            if (!$match_id_game) continue;  // اگر match_id null، skip

            // 2b: فیلتر match_id (اگر >0)
            if ($match_id > 0 && $match_id_game != $match_id) {
                continue;  // skip
            }

            // 2c: فیلتر competition_type (اگر خاص)
            if ($competition_type !== 'all') {
                $game_type = $this->get_match_type($match_id_game);  // type از mo_match post
                if (strtolower($game_type) !== $competition_type) {
                    continue;  // skip
                }
            }

            // 2d: اگر OK، valid game اضافه کن
            $valid_game_ids[] = $game_id;

            // 2e: winner و loser رو بگیر (اگر valid)
            $winner_id = $this->get_meta_value($game_id, 'final_winner_id');
            $loser_id = $this->get_meta_value($game_id, 'final_loser_id');

            if ($winner_id && $winner_id != 0) {
                $all_players[$winner_id] = true;  // unique
            }
            if ($loser_id && $loser_id != 0) {
                $all_players[$loser_id] = true;  // unique
            }
        }

        if (empty($all_players)) {
            set_transient($cache_key, [], HOUR_IN_SECONDS);
            return [];
        }

        $players = array_keys($all_players);  // array players [1344, 567, ...]

        // قدم 3: برای هر player، stats بشمار (loop روی valid games)
        $rankings = [];
        foreach ($players as $player_id) {
            $prev_rank = 0 ;


            $team_post = get_post($player_id);
            if ($team_post AND $team_post->post_type == 'mo_r_match_user') {

                $user_id =  get_post_meta($player_id,"user_id",true);
                $user = get_userdata($user_id);
                if($user){
                    $prev_rank = get_user_meta($user_id,"rank",true) ;
                }

            }

            if ($team_post AND $team_post->post_type == 'mo_team') {

                $prev_rank = get_post_meta($player_id,"rank",true) ;
            }




            $wins = 0;
            $losses = 0;
            $draws = 0;  // فعلاً 0 (اگر draws داری، بگو)

            foreach ($valid_game_ids as $game_id) {
                $winner_id = $this->get_meta_value($game_id, 'final_winner_id');
                $loser_id = $this->get_meta_value($game_id, 'final_loser_id');

                if ($winner_id == $player_id) {
                    $wins++;
                } elseif ($loser_id == $player_id) {
                    $losses++;
                } elseif ($winner_id == 0 && $loser_id == 0) {
                    // اگر draws per-player لازم، اینجا +1 (اما بدون position، همه players رو +1 نمی‌کنی – فعلاً skip)
                    // $draws++;  // اگر global draw count بخوای
                }
            }

            $games_played = $wins + $losses + $draws;
            $score = $wins * 3 + $draws * 1;

            if ($games_played > 0) {
                $rankings[$player_id] = [
                    'name' => $this->get_player_name($player_id),
                    'player_id' => $player_id,
                    'avatar_url' => $this->get_player_avatar($player_id),
                    'wins' => $wins,
                    'draws' => $draws,
                    'losses' => $losses,
                    'games_played' => $games_played,
                    'score' => (float) $score,
                    'rank' => 0  , // بعداً assign
                    'prev_rank' => $prev_rank  // بعداً assign
                ];
            }

            if($max <= count($rankings)) {
                break ;
            }
        }

        // قدم 4: sort descending score، assign rank (tie handling)
        uasort($rankings, function($a, $b) {
            return $b['score'] <=> $a['score'];
        });

        $rank = 1;
        $prev_score = null;
        foreach ($rankings as &$data) {
            if ($prev_score !== null && $data['score'] < $prev_score) {
                $rank++;

            }
            $data['rank'] = $rank;
            $prev_score = $data['score'];

            $team_post = get_post((int)$data["player_id"]);
            if ($team_post AND $team_post->post_type == 'mo_r_match_user') {

                $user_id =  get_post_meta($player_id,"user_id",true);
                $user = get_userdata($user_id);
                if($user){
                    update_user_meta($user_id,"rank",$rank) ;
                }

            }

            if ($team_post AND $team_post->post_type == 'mo_team') {

                update_post_meta($data["player_id"],"rank",$rank) ;
            }


        }
        unset($data);

        set_transient($cache_key, $rankings, HOUR_IN_SECONDS);
        return $rankings;
    }

    /**
     * گرفتن rankings (sorted descending score)
     *
     * @param int $match_id 0=همه، >0=فیلتر
     * @param string $competition_type 'all' یا خاص (مثل 'snooker')
     * @return array [player_id => ['name' => 'Ali', 'wins' => 2, 'losses' => 1, 'games_played' => 3, 'score' => 6, 'rank' => 1]]
     */
    public function get_rankings(int $match_id = 0, string $competition_type = 'all',$max=512): array
    {
        // Cache
        $cache_key = 'rankings_simple_' . $match_id . '_' . md5($competition_type);
        $cached = get_transient($cache_key);
        if ($cached !== false) {
            //return $cached;
        }

        // Normalize
        $competition_type = strtolower(trim($competition_type));
        if ($competition_type !== 'all' && empty($competition_type)) {
            $competition_type = 'all';
        }

        // قدم 1: همه game IDs که status='mo_end' (query ساده، بدون JOIN)
        $ended_games_query = $this->wpdb->prepare(
            "SELECT post_id FROM {$this->wpdb->prefix}postmeta 
     WHERE meta_key = %s AND meta_value = %s",
            'mo_game_status',
            'mo_end'
        );
        $status_metas = $this->wpdb->get_results($ended_games_query, ARRAY_A);
        $ended_game_ids = array_column($status_metas, 'post_id');  // array [123, 456, ...]

        if (empty($ended_game_ids)) {
            set_transient($cache_key, [], HOUR_IN_SECONDS);
            return [];
        }

        // قدم 2: حلقه روی ended games – فیلتر match_id و type، جمع‌آوری valid games و players
        $valid_game_ids = [];  // games که فیلتر رو پاس کردن
        $all_players = [];     // unique players از winner/loser

        foreach ($ended_game_ids as $game_id) {
            // 2a: match_id game رو بگیر (meta query ساده)
            $match_id_game = $this->get_meta_value($game_id, 'match_id');
            if (!$match_id_game) continue;  // اگر match_id null، skip

            // 2b: فیلتر match_id (اگر >0)
            if ($match_id > 0 && $match_id_game != $match_id) {
                continue;  // skip
            }

            // 2c: فیلتر competition_type (اگر خاص)
            if ($competition_type !== 'all') {
                $game_type = $this->get_match_type($match_id_game);  // type از mo_match post
                if (strtolower($game_type) !== $competition_type) {
                    continue;  // skip
                }
            }

            // 2d: اگر OK، valid game اضافه کن
            $valid_game_ids[] = $game_id;

            // 2e: winner و loser رو بگیر (اگر valid)
            $winner_id = $this->get_meta_value($game_id, 'final_winner_id');
            $loser_id = $this->get_meta_value($game_id, 'final_loser_id');

            if ($winner_id && $winner_id != 0) {
                $all_players[$winner_id] = true;  // unique
            }
            if ($loser_id && $loser_id != 0) {
                $all_players[$loser_id] = true;  // unique
            }
        }

        if (empty($all_players)) {
            set_transient($cache_key, [], HOUR_IN_SECONDS);
            return [];
        }

        $players = array_keys($all_players);  // array players [1344, 567, ...]

        // قدم 3: برای هر player، stats بشمار (loop روی valid games)
        $rankings = [];
        foreach ($players as $player_id) {
            $prev_rank = 0 ;


            $team_post = get_post($player_id);
            if ($team_post AND $team_post->post_type == 'mo_r_match_user') {

                $user_id =  get_post_meta($player_id,"user_id",true);
                $user = get_userdata($user_id);
                if($user){
                    $prev_rank = get_user_meta($user_id,"rank",true) ;
                }

            }

            if ($team_post AND $team_post->post_type == 'mo_team') {

                $prev_rank = get_post_meta($player_id,"rank",true) ;
            }




            $wins = 0;
            $losses = 0;
            $draws = 0;  // فعلاً 0 (اگر draws داری، بگو)

            foreach ($valid_game_ids as $game_id) {
                $winner_id = $this->get_meta_value($game_id, 'final_winner_id');
                $loser_id = $this->get_meta_value($game_id, 'final_loser_id');

                if ($winner_id == $player_id) {
                    $wins++;
                } elseif ($loser_id == $player_id) {
                    $losses++;
                } elseif ($winner_id == 0 && $loser_id == 0) {
                    // اگر draws per-player لازم، اینجا +1 (اما بدون position، همه players رو +1 نمی‌کنی – فعلاً skip)
                    // $draws++;  // اگر global draw count بخوای
                }
            }

            $games_played = $wins + $losses + $draws;
            $score = $wins * 3 + $draws * 1;

            if ($games_played > 0) {
                $rankings[$player_id] = [
                    'name' => $this->get_player_name($player_id),
                    'player_id' => $player_id,
                    'avatar_url' => $this->get_player_avatar($player_id),
                    'wins' => $wins,
                    'draws' => $draws,
                    'losses' => $losses,
                    'games_played' => $games_played,
                    'score' => (float) $score,
                    'rank' => 0  , // بعداً assign
                    'prev_rank' => $prev_rank  // بعداً assign
                ];
            }


            if($max <= count($rankings)) {
                break ;
            }
        }

        // قدم 4: sort descending score، assign rank (tie handling)
        uasort($rankings, function($a, $b) {
            return $b['score'] <=> $a['score'];
        });

        $rank = 1;
        $prev_score = null;
        foreach ($rankings as &$data) {
            if ($prev_score !== null && $data['score'] < $prev_score) {
                $rank++;

            }
            $data['rank'] = $rank;
            $prev_score = $data['score'];

            $team_post = get_post((int)$data["player_id"]);
            if ($team_post AND $team_post->post_type == 'mo_r_match_user') {

                $user_id =  get_post_meta($player_id,"user_id",true);
                $user = get_userdata($user_id);
                if($user){
                    update_user_meta($user_id,"rank",$rank) ;
                }

            }

            if ($team_post AND $team_post->post_type == 'mo_team') {

                update_post_meta($data["player_id"],"rank",$rank) ;
            }


        }
        unset($data);

        set_transient($cache_key, $rankings, HOUR_IN_SECONDS);
        return $rankings;
    }

    /**
     * Helper: گرفتن meta_value ساده (برای game_id و key)
     * @param int $post_id
     * @param string $meta_key
     * @return mixed (int|string|null)
     */
    private function get_meta_value(int $post_id, string $meta_key)
    {
        return get_post_meta($post_id, $meta_key, true);  // WP function – ساده و امن
    }

    /**
     * Helper: گرفتن competition_type از match post (mo_match)
     * @param int $match_id
     * @return string|null
     */
    private function get_match_type(int $match_id): ?string
    {
        if (!$match_id) return null;
        return get_post_meta($match_id, 'competition_type', true);  // از post mo_match
    }

    /**
     * گرفتن نام player (user یا team)
     * @param int $player_id
     * @return string
     */
    private function get_player_name(int $player_id): string
    {
        $user = get_userdata($player_id);

        if ($user) {

            return $user->display_name;
        }


        $team_post = get_post($player_id);
        if ($team_post AND $team_post->post_type == 'mo_r_match_user') {

            $user_id =  get_post_meta($player_id,"user_id",true);
            $user = get_userdata($user_id);
            if($user){
                return $user->display_name;
            }

        }

        if ($team_post AND $team_post->post_type == 'mo_team') {

            return $team_post->post_title ?: $player_id;
        }

        return   $player_id;
    }




    public function get_player_avatar( $player_id)
    {
        $user_id = get_post_meta($player_id,"user_id",true) ;
        return $this->user->get_avatar_url($user_id) ;
    }

    public function check_prev_rank ($prev,$now) {
        if($prev == ""){
            $prev = 1 ;
        }

        if( $now < $prev ) {
            return  '<span class="change up"><i class="fa fa-arrow-up" style="color:forestgreen"></i>'.$now.'</span>' ;
        }
        if($now > $prev) {
            return  '<span class="change up"><i class="fa fa-arrow-down" style="color:orangered"></i> '.$now.'</span>' ;
        }

        return  '<span class="change up"><i class="fa fa-arrow-right" style="color:navajowhite"></i> '.$now.'</span>' ;
    }


    public function display_ranking_bootstrap($max= 20 , $match_id= 0,  $competition_type = 'all',$cssid="rankingTable1"){
        $result = "" ;
        $result .= ' <div class="table-responsive">
            <table class="table ranktable" id="'.$cssid.'">
                <tbody>' ;

                $i = 0 ;
                foreach ($this->get_rankings($match_id,$competition_type) as $rank) {
                    $i++ ;
                    if($i >= $max) {
                        break ;
                    }
                    if (isset($rank["rank"]) && $rank["rank"] > 0) {  // چک rank معتبر (>0)
                        $rank_num = (int)$rank["rank"];

                        // Logic رنگ بر اساس rank
                        if ($rank_num == 1) {
                            $bg_color = '#FFD700';  // طلا
                            $text_color = '#000';   // متن سیاه برای contrast
                        } elseif ($rank_num == 2) {
                            $bg_color = '#C0C0C0';  // نقره
                            $text_color = '#000';
                        } elseif ($rank_num == 3) {
                            $bg_color = '#CD7F32';  // برنز
                            $text_color = '#fff';   // متن سفید
                        } elseif ($rank_num >= 4 && $rank_num <= 10) {
                            // Gradient آبی: 4=تیره، 10=روشن
                            $gradient_step = (10 - $rank_num) / 6;  // 0 to 1
                            $r = 65 + (int)($gradient_step * (135 - 65));  // 65 to 135 (royal blue to sky blue R)
                            $g = 105 + (int)($gradient_step * (206 - 105));  // G
                            $b = 225 + (int)($gradient_step * (235 - 225));  // B
                            $bg_color = sprintf('#%02x%02x%02x', $r, $g, $b);  // hex
                            $text_color = '#000';
                        } else {  // >10
                            $bg_color = '#D3D3D3';  // خاکستری روشن
                            $text_color = '#000';
                        }
                    }

                        $avatar = $rank["avatar_url"] != null ? $rank["avatar_url"] : AS_URl_assets."/avatar.jpg" ;
                    $result .= '<tr>
                    <td class="rank" style="width: 10%; background: '.$bg_color.'  ;  color:'.$text_color.' ">'.$rank["rank"].'</td>

                    <td colspan="rankimage" style="width: 35%; padding: 3px;">
                        <img src="'.$avatar.'" style="width: 100px;" alt="'.$rank["name"].'" loading="lazy" > 

                         </td>
                    <td class="name">
                        <div class="first-name">
                        '.$rank["name"].'
                        </div>

                    </td>

                    <td class="score">
                    <span class="score px-2 text-info" >
                    '.number_format($rank["score"]). '
</span> '.


                        $this->check_prev_rank($rank["prev_rank"],$rank["rank"]) . '
                          </td>
                </tr>
                        '

                         ;

                }


        $result .= ' </tbody>
            </table>
        </div>' ;

        $result .= " <script>
            var colors = {
                0: 'black',
                1: 'pink',
                2: 'blue',
                3: 'brown',
                4: 'green',
                5: 'yellow'
            };
            var rows = document.querySelectorAll('#rankingTable tbody tr');
            rows.forEach((row, index) => {
                const firstCell = row.querySelector('td:first-child');
                let bgColor = colors[index] || 'red'; // رنگ ستون اول بر اساس ایندکس یا قرمز

                firstCell.style.backgroundColor = bgColor;

                // تنظیم رنگ متن برای خوانایی
                if (['black', 'blue', 'brown', 'green'].includes(bgColor)) {
                    firstCell.style.color = 'white';
                } else if (bgColor === 'yellow' || bgColor === 'pink') {
                    firstCell.style.color = 'black';
                } else {
                    firstCell.style.color = 'white';
                }
            });

            var rows1 = document.querySelectorAll('#rankingTable2 tbody tr');
            rows1.forEach((row, index) => {
                const firstCell = row.querySelector('td:first-child');
                let bgColor = colors[index] || 'red'; // رنگ ستون اول بر اساس ایندکس یا قرمز

                firstCell.style.backgroundColor = bgColor;

                // تنظیم رنگ متن برای خوانایی
                if (['black', 'blue', 'brown', 'green'].includes(bgColor)) {
                    firstCell.style.color = 'white';
                } else if (bgColor === 'yellow' || bgColor === 'pink') {
                    firstCell.style.color = 'black';
                } else {
                    firstCell.style.color = 'white';
                }
            });

            var rows2 = document.querySelectorAll('#rankingTable3 tbody tr');
            rows2.forEach((row, index) => {
                const firstCell = row.querySelector('td:first-child');
                let bgColor = colors[index] || 'red'; // رنگ ستون اول بر اساس ایندکس یا قرمز

                firstCell.style.backgroundColor = bgColor;

                // تنظیم رنگ متن برای خوانایی
                if (['black', 'blue', 'brown', 'green'].includes(bgColor)) {
                    firstCell.style.color = 'white';
                } else if (bgColor === 'yellow' || bgColor === 'pink') {
                    firstCell.style.color = 'black';
                } else {
                    firstCell.style.color = 'white';
                }
            });
        </script>" ;


        return $result ;

    }
    public function display_ranking_bootstrap_new($max= 20 , $match_id= 0,  $competition_type = 'all',$cssid="rankingTable2"){
        $result = "" ;
        $i = 1;
        $bg = [
            1 => 'fffb00',
            2 => '939393',
            3 => 'e06100',
            4 => 'ca0000',
            5 => 'ca0000' ,
            6 => 'ca0000' ,
            8 => 'ca0000' ,
            9 => 'ca0000' ,
            10 => '4e9fa0' ,
        ];
        $result .= '<div class="flex !flex-col justify-center items-center">';

        foreach ($this->get_rankings($match_id,$competition_type) as $rank) {
            $height     = ($i == 1) ? 100 : 70;
            $height_img = ($i == 1) ? ($height + 30) : 70;
            $avatar = $rank["avatar_url"] != null ? $rank["avatar_url"] : AS_URl_assets."/avatar.jpg" ;
            $result .= '
            <div class="relative bg-white h-[' . ($height - 20) . 'px] sm:h-[' . $height . 'px] w-[100%] rounded-2xl flex   items-center !border-2 !border-[#' . $bg[$rank["rank"]] . '] mt-2">      
               <div class=" !w-[60%] flex h-full gap-6 items-center over">
                   <div class="!w-[50px] !bg-[#' . $bg[$rank["rank"]] . '] !h-[100%] rounded-r-2xl !text-bold flex justify-center items-center !text-[30px] !text-white">' . $rank["rank"] . '</div>
                   <div class="bottom-0 right-[70px] flex justify-center items-center w-[10%] absolute h-[' . ($height_img) . '%]">
                       <img class=" h-[100%] overflow-hidden  w-auto" src="'.$avatar.'" alt="">
                   </div>
               </div>
                <div class="!w-[40%] !text-black !text-right !text-[18px] sm:!text-[20px] md:!text-[30px] lg:!text-[35px]  ">'.($rank["name"] ?? " ").'</div>
            </div>    
            ';
            $i++;
            }
        $result .= '</div>';
//        <div class="bg-white h-[60px] sm:h-[70px] w-full rounded-2xl flex justify-between  items-center  !border-2 !border-[#939393] mt-1">
//                <div class="w-[60%] flex h-full gap-9 items-center over">
//                    <div class="!w-[50px] !bg-[#939393] !h-[100%] rounded-r-2xl !text-bold flex justify-center items-center !text-[30px] !text-white">2</div>
//                    <div class="h-[90%]">
/*                        <img class="mt-[6%] h-full w-auto" src="<?= AS_DIR_VIEW_URL ?>/assets/images/user1.png" alt="">*/
//                    </div>
//                </div>
//                <div class="w-[40%] !text-right !text-[15px] md:!text-[20px] !text-bold">شاهین سبزی</div>
//            </div>
//            <div class="bg-white h-[60px] sm:h-[70px] w-full rounded-2xl flex justify-between  items-center  !border-2 !border-[#e06100] mt-1">
//                <div class="w-[60%] flex h-full gap-9 items-center over">
//                    <div class="!w-[50px] !bg-[#e06100] !h-[100%] rounded-r-2xl !text-bold flex justify-center items-center !text-[30px] !text-white">3</div>
//                    <div class="h-[90%]">
/*                        <img class="mt-[6%] h-full w-auto" src="<?= AS_DIR_VIEW_URL ?>/assets/images/user1.png" alt="">*/
//                    </div>
//                </div>
//                <div class="w-[40%] !text-right text-[15px] md:text-[20px] !text-bold">شاهین سبزی</div>
//            </div>
//            <div class="bg-white h-[60px] sm:h-[70px] w-full rounded-2xl flex justify-between  items-center  !border-2 !border-[#ca0000] mt-1">
//                <div class="w-[60%] flex h-full gap-9 items-center over">
//                    <div class="!w-[50px] !bg-[#ca0000] !h-[100%] rounded-r-2xl !text-bold flex justify-center items-center !text-[30px] !text-white">4</div>
//                    <div class="h-[90%]">
/*                        <img class="mt-[6%] h-full w-auto" src="<?= AS_DIR_VIEW_URL ?>/assets/images/user1.png" alt="">*/
//                    </div>
//                </div>
//                <div class="!text-bold w-[40%] !text-right text-[15px] md:text-[20px]">شاهین سبزی</div>
//            </div>
//            <div class="bg-white h-[60px] sm:h-[70px] w-full rounded-2xl flex justify-between  items-center  !border-2 !border-[#ca0000] mt-1">
//                <div class="w-[60%] flex h-full gap-9 items-center over">
//                    <div class="!w-[50px] !bg-[#ca0000] !h-[100%] rounded-r-2xl !text-bold flex justify-center items-center !text-[30px] !text-white">5</div>
//                    <div class="h-[90%]">
//                        <img class="mt-[6%] h-full w-auto" src="" alt="">
//                    </div>
//                </div>
//                <div class="!text-bold w-[40%] !text-right text-[15px] md:text-[20px] !ml-2 md:!ml-[90px]"></div>
//            </div>
//            <div class="bg-white h-[60px] sm:h-[70px] w-full rounded-2xl flex justify-between  items-center  !border-2 !border-[#ca0000] mt-1">
//                <div class="w-[60%] flex h-full gap-9 items-center over">
//                    <div class="!w-[50px] !bg-[#ca0000] !h-[100%] rounded-r-2xl !text-bold flex justify-center items-center !text-[30px] !text-white">6</div>
//                    <div class="h-[90%]">
//                        <img class="mt-[6%] h-full w-auto" src="" alt="">
//                    </div>
//                </div>
//                <div class="!text-bold w-[40%] !text-right text-[15px] md:text-[20px]"></div>
//            </div>
//            <div class="bg-white h-[60px] sm:h-[70px] w-full rounded-2xl flex justify-between  items-center  !border-2 !border-[#ca0000] mt-1">
//                <div class="w-[60%] flex h-full gap-9 items-center over">
//                    <div class="!w-[50px] !bg-[#ca0000] !h-[100%] rounded-r-2xl !text-bold flex justify-center items-center !text-[30px] !text-white">7</div>
//                    <div class="h-[90%]">
//                        <img class="mt-[6%] h-full w-auto" src="" alt="">
//                    </div>
//                </div>
//                <div class="!text-bold w-[40%] !text-right text-[15px] md:text-[20px] !ml-2 md:!ml-[90px]"></div>
//            </div>
//            <div class="bg-white h-[60px] sm:h-[70px] w-full rounded-2xl flex justify-between  items-center  !border-2 !border-[#ca0000] mt-1">
//                <div class="w-[60%] flex h-full gap-9 items-center over">
//                    <div class="!w-[50px] !bg-[#ca0000] !h-[100%] rounded-r-2xl !text-bold flex justify-center items-center !text-[30px] !text-white">8</div>
//                    <div class="h-[90%]">
//                        <img class="mt-[6%] h-full w-auto" src="" alt="">
//                    </div>
//                </div>
//                <div class="!text-bold w-[40%] !text-right text-[15px] md:text-[20px]"></div>
//            </div>
//            <div class="bg-white h-[60px] sm:h-[70px] w-full rounded-2xl flex justify-between  items-center  !border-2 !border-[#ca0000] mt-1">
//                <div class="w-[60%] flex h-full gap-9 items-center over">
//                    <div class="!w-[50px] !bg-[#ca0000] !h-[100%] rounded-r-2xl !text-bold flex justify-center items-center !text-[30px] !text-white">9</div>
//                    <div class="h-[90%]">
//                        <img class="mt-[6%] h-full w-auto" src="" alt="">
//                    </div>
//                </div>
//                <div class="!text-bold w-[40%] !text-right text-[15px] md:text-[20px] "></div>
//            </div>
//            <div class="bg-white h-[60px] sm:h-[70px] w-full rounded-2xl flex justify-between  items-center  !border-2 !border-[#4e9fa0] mt-1">
//                <div class="w-[60%] flex h-full gap-9 items-center over">
//                    <div class="!w-[50px] !bg-[#4e9fa0] !h-[100%] rounded-r-2xl !text-bold flex justify-center items-center !text-[30px] !text-white">10</div>
//                    <div class="h-[90%]">
//                        <img class="mt-[6%] h-full w-auto" src="" alt="">
//                    </div>
//                </div>
//                <div class="!text-bold w-[40%] !text-right !text-[15px] md:!text-[20px] "></div>
//            </div>
//        $result .= ' <div class="table-responsive">
//            <table class="table ranktable !bg-green-500" id="'.$cssid.'">
//                <tbody>' ;
//
//                $i = 0 ;
//                foreach ($this->get_rankings($match_id,$competition_type) as $rank) {
//                    $i++ ;
//                    if($i >= $max) {
//                        break ;
//                    }
//                    if (isset($rank["rank"]) && $rank["rank"] > 0) {  // چک rank معتبر (>0)
//                        $rank_num = (int)$rank["rank"];
//
//                        // Logic رنگ بر اساس rank
//                        if ($rank_num == 1) {
//                            $bg_color = '#FFD700';  // طلا
//                            $text_color = '#000';   // متن سیاه برای contrast
//                        } elseif ($rank_num == 2) {
//                            $bg_color = '#C0C0C0';  // نقره
//                            $text_color = '#000';
//                        } elseif ($rank_num == 3) {
//                            $bg_color = '#CD7F32';  // برنز
//                            $text_color = '#fff';   // متن سفید
//                        } elseif ($rank_num >= 4 && $rank_num <= 10) {
//                            // Gradient آبی: 4=تیره، 10=روشن
//                            $gradient_step = (10 - $rank_num) / 6;  // 0 to 1
//                            $r = 65 + (int)($gradient_step * (135 - 65));  // 65 to 135 (royal blue to sky blue R)
//                            $g = 105 + (int)($gradient_step * (206 - 105));  // G
//                            $b = 225 + (int)($gradient_step * (235 - 225));  // B
//                            $bg_color = sprintf('#%02x%02x%02x', $r, $g, $b);  // hex
//                            $text_color = '#000';
//                        } else {  // >10
//                            $bg_color = '#D3D3D3';  // خاکستری روشن
//                            $text_color = '#000';
//                        }
//                    }
//
//                        $avatar = $rank["avatar_url"] != null ? $rank["avatar_url"] : AS_URl_assets."/avatar.jpg" ;
//                    $result .= '<tr>
//                    <td class="rank" style="width: 10%; background: '.$bg_color.'  ;  color:'.$text_color.' ">'.$rank["rank"].'</td>
//
//                    <td colspan="rankimage" style="width: 35%; padding: 3px;">
//                        <img src="'.$avatar.'" style="width: 100px;" alt="'.$rank["name"].'" loading="lazy" >
//
//                         </td>
//                    <td class="name">
//                        <div class="first-name">
//                        '.$rank["name"].'
//                        </div>
//
//                    </td>
//
//                    <td class="score">
//                    <span class="score px-2 text-info" >
//                    '.number_format($rank["score"]). '
//</span> '.
//
//
//                        $this->check_prev_rank($rank["prev_rank"],$rank["rank"]) . '
//                          </td>
//                </tr>
//                        '
//
//                         ;
//
//                }
//
//
//        $result .= ' </tbody>
//            </table>
//        </div>' ;
//
        $result .= " <script>
            var colors = {
                0: 'black',
                1: 'pink',
                2: 'blue',
                3: 'brown',
                4: 'green',
                5: 'yellow'
            };
            var rows = document.querySelectorAll('#rankingTable tbody tr');
            rows.forEach((row, index) => {
                const firstCell = row.querySelector('td:first-child');
                let bgColor = colors[index] || 'red'; // رنگ ستون اول بر اساس ایندکس یا قرمز

                firstCell.style.backgroundColor = bgColor;

                // تنظیم رنگ متن برای خوانایی
                if (['black', 'blue', 'brown', 'green'].includes(bgColor)) {
                    firstCell.style.color = 'white';
                } else if (bgColor === 'yellow' || bgColor === 'pink') {
                    firstCell.style.color = 'black';
                } else {
                    firstCell.style.color = 'white';
                }
            });

            var rows1 = document.querySelectorAll('#rankingTable2 tbody tr');
            rows1.forEach((row, index) => {
                const firstCell = row.querySelector('td:first-child');
                let bgColor = colors[index] || 'red'; // رنگ ستون اول بر اساس ایندکس یا قرمز

                firstCell.style.backgroundColor = bgColor;

                // تنظیم رنگ متن برای خوانایی
                if (['black', 'blue', 'brown', 'green'].includes(bgColor)) {
                    firstCell.style.color = 'white';
                } else if (bgColor === 'yellow' || bgColor === 'pink') {
                    firstCell.style.color = 'black';
                } else {
                    firstCell.style.color = 'white';
                }
            });

            var rows2 = document.querySelectorAll('#rankingTable3 tbody tr');
            rows2.forEach((row, index) => {
                const firstCell = row.querySelector('td:first-child');
                let bgColor = colors[index] || 'red'; // رنگ ستون اول بر اساس ایندکس یا قرمز

                firstCell.style.backgroundColor = bgColor;

                // تنظیم رنگ متن برای خوانایی
                if (['black', 'blue', 'brown', 'green'].includes(bgColor)) {
                    firstCell.style.color = 'white';
                } else if (bgColor === 'yellow' || bgColor === 'pink') {
                    firstCell.style.color = 'black';
                } else {
                    firstCell.style.color = 'white';
                }
            });
        </script>" ;


        return $result ;

    }
}
