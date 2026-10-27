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

use AsInc\Helper;

class rankingModel extends  model
{
    private $wpdb;
    private $user ;

    public static $ranking_types_manual = [
            'sportHibal_male'   ,
            'sportHibal_male_u21',
            'sportHibal_female' ,
            'sportHibal_female_u21' ,
            'pocket_male' ,
            'pocket_male_u21' ,
            'pocket_female' ,
            'pocket_female_u21' ,
            'sportSnooker_male' ,
            'sportSnooker_male_u21' ,
            'sportSnooker_female',
            'sportSnooker_female_u21',
    ];

    public function __construct()
    {
        global $wpdb;
        $this->wpdb = $wpdb;
        $this->user = user::get_instance();
    }


    /**
     * نمایش جدول رنکینگ با UI جدید (league_table)
     * برای شورت‌کد [ranking_new]
     */

    /**
     * نمایش جدول رنکینگ با UI جدید (league_table)
     * برای شورت‌کد [ranking_new] با layout="league"
     */
    public function display_ranking_league($max = 20, $match_id = 0, $competition_type = 'all', $cssid = 'rankingTable2')
    {
        // گرفتن رنکینگ
        $rankings = $this->get_rankings($match_id, $competition_type, $max);

        if (empty($rankings)) {
            return '<div class="text-center !text-white py-10">رنکینگی برای نمایش وجود ندارد.</div>';
        }

        // چک نوع مسابقه (تیم یا بازیکن)
        $is_team = false;
        if ($match_id > 0) {
            $knockout_type = get_post_meta($match_id, 'knockout_table_type', true);
            $is_team = ($knockout_type === 'leagueTeam');
        }

        // URL صفحه‌ی پروفایل
        $single_page_id  = get_option('as_player_single_page_id');
        $single_page_url = $single_page_id ? get_permalink($single_page_id) : '';

        // ساخت آرایه‌ی teams_data
        $teams_data = [];
        foreach ($rankings as $player_id => $rank) {
            $logo = '';

            if ($is_team) {
                $logo = get_the_post_thumbnail_url($player_id, 'thumbnail') ?: '';
                if (empty($logo)) {
                    $logo = Helper::getAvatar('default_tournament_avatar_attachment_id');
                }
            } else {
                $logo = $rank['avatar_url'] ?? '';
            }

            // URL پروفایل
            $profile_url = '';
            if ($single_page_url) {
                $profile_player_id = $player_id;

                $player_post = get_post($player_id);
                if ($player_post && $player_post->post_type === 'mo_r_match_user') {
                    $profile_player_id = (int) get_post_meta($player_id, 'user_id', true) ?: $player_id;
                }

                $profile_url = add_query_arg('player_id', $profile_player_id, $single_page_url);
            }

            $teams_data[] = [
                'name'        => $rank['name'],
                'logo'        => $logo,
                'profile_url' => $profile_url,
                'played'      => (int) $rank['games_played'],
                'wins'        => (int) $rank['wins'],
                'losses'      => (int) $rank['losses'],
                'frames_won'  => (int) ($rank['frames_won'] ?? 0),
                'frames_lost' => (int) ($rank['frames_lost'] ?? 0),
                'score'       => (int) $rank['score'],
            ];
        }

        // تولید HTML
        ob_start();
        ?>
        <style>
            /* ============================================================
               استایل جدول رنکینگ لیگ (موبایل) — رنگ و فونت مثل دسکتاپ
               ============================================================ */
            .lt-root{
                --bg:        #0a0a0a;
                --card:      #161313;
                --card-2:    #1d1919;
                --border:    rgba(255,255,255,0.08);
                --ink:       #f2ecec;
                --ink-dim:   #8f7f7c;
                --red:       #ca0000;
                --red-deep:  #5c0000;
                --red-bright:#ff2b2b;
                --gold:      #e2a63c;

                --zone-up-bg:       rgba(202, 0, 0, 0.10);
                --zone-up-border:   #ca0000;
                --zone-down-bg:     rgba(92, 0, 0, 0.18);
                --zone-down-border: #5c0000;

                font-family: 'Vazirmatn', sans-serif;
                width: 100%;
                max-width: 100%;
                display: block;
            }
            .lt-root *{ box-sizing: border-box; }
            .lt-root .f-display{ font-family: 'Vazirmatn', sans-serif; font-weight: 800; }
            .lt-root .f-num{ font-family: 'Anton', sans-serif; font-style: normal; }
            .lt-root .f-mono{ font-family: 'JetBrains Mono', monospace; font-variant-numeric: tabular-nums; }

            /* section تمام عرض */
            .lt-root .league-table-section{
                width: 100%;
                max-width: 100%;
                padding-left: 0;
                padding-right: 0;
                margin-left: 0;
                margin-right: 0;
            }

            /* ticket */
            .lt-root .ticket{
                position: relative;
                background: var(--card);
                border: 1px solid var(--border);
                border-radius: 16px;
                overflow: hidden;
                width: 100%;
                box-shadow: 0 4px 20px rgba(0,0,0,0.4);
            }
            .lt-root .ticket-accent{
                position: absolute; top:0; left: 14px; right: 14px; height: 3px;
                background: linear-gradient(90deg, transparent, var(--red-bright), transparent);
                border-radius: 0 0 3px 3px;
            }

            /* pennant */
            .lt-root .pennant{ position: relative; width: 6px; height: 100%; min-height: 28px; }
            .lt-root .pennant::before{
                content:""; position: absolute; top:0; bottom:0; right:0; width: 6px;
                clip-path: polygon(0 0, 100% 0, 100% 50%, 100% 100%, 0 100%, 45% 50%);
            }
            .lt-root .pennant.ucl::before{ background: var(--zone-up-border); }
            .lt-root .pennant.rel::before{ background: var(--zone-down-border); }
            .lt-root .pennant.none::before{ background: transparent; }

            /* rows */
            .lt-root .row_tr{ opacity:0; transform: translateY(6px); animation: ltRise .4s ease forwards; }
            @keyframes ltRise{ to{ opacity:1; transform: translateY(0);} }
            @media (prefers-reduced-motion: reduce){ .lt-root .row_tr{ animation:none; opacity:1; transform:none; } }
            .lt-root .row_tr:hover{ background: rgba(202,0,0,0.05); }

            .lt-root .squad-badge{ transition: transform .2s ease; background: transparent; }
            .lt-root .row_tr:hover .squad-badge{ transform: rotate(-6deg) scale(1.05); }

            /* table */
            .lt-root .league-table{
                width: 100%;
                max-width: 100%;
                border-collapse: collapse;
                table-layout: fixed;
                min-width: 0;
            }
            .lt-root .league-table .col-pennant { width: 6px; }
            .lt-root .league-table .col-rank    { width: 36px; }
            .lt-root .league-table .col-team    { width: auto; }
            .lt-root .league-table .col-stat    { width: 55px; }
            .lt-root .league-table .col-diff    { width: 60px; }
            .lt-root .league-table .col-score   { width: 65px; }

            @media (max-width: 640px){
                .lt-root .league-table .col-rank  { width: 22px; }
                .lt-root .league-table .col-stat  { width: 30px; }
                .lt-root .league-table .col-diff  { width: 32px; }
                .lt-root .league-table .col-score { width: 38px; }
            }

            .lt-root .league-table thead th{
                padding: 10px 4px;
                text-align: center;
                font-size: 10px;
                font-weight: 600;
                color: var(--ink-dim);
                border-bottom: 1px solid var(--border);
                font-family: 'JetBrains Mono', monospace;
                letter-spacing: .3px;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
                background: var(--card-2);
            }
            .lt-root .league-table thead th.col-team{ text-align: right; padding-right: 8px; }

            .lt-root .league-table tbody td{
                padding: 8px 4px;
                text-align: center;
                font-size: 13px;
                color: var(--ink);
                border-bottom: 1px solid var(--border);
                vertical-align: middle;
            }
            .lt-root .league-table tbody tr:last-child td{ border-bottom: none; }

            .lt-root .league-table tbody td.col-pennant{ padding: 0; }
            .lt-root .league-table tbody td.col-rank{
                font-family: 'JetBrains Mono', monospace;
                font-size: 15px;
                font-weight: 700;
                color: var(--ink-dim);
            }
            .lt-root .league-table tbody td.col-team{
                text-align: right;
                padding-right: 8px;
            }
            .lt-root .league-table tbody td.col-stat,
            .lt-root .league-table tbody td.col-diff{
                font-family: 'JetBrains Mono', monospace;
                font-size: 12px;
                color: var(--ink-dim);
            }
            .lt-root .league-table tbody td.col-score{
                font-family: 'Anton', 'JetBrains Mono', sans-serif;
                font-size: 16px;
                color: var(--gold);
                font-weight: 800;
            }

            @media (max-width: 640px){
                .lt-root .league-table thead th{ font-size: 9px; padding: 8px 2px; }
                .lt-root .league-table thead th.col-team{ padding-right: 6px; }
                .lt-root .league-table tbody td{ padding: 6px 2px; font-size: 11px; }
                .lt-root .league-table tbody td.col-rank{ font-size: 13px; }
                .lt-root .league-table tbody td.col-team{ padding-right: 6px; }
                .lt-root .league-table tbody td.col-stat,
                .lt-root .league-table tbody td.col-diff{ font-size: 10.5px; }
                .lt-root .league-table tbody td.col-score{ font-size: 14px; }
            }

            /* team cell */
            .lt-root .team-cell{
                display: flex;
                align-items: center;
                gap: 10px;
                min-width: 0;
            }
            .lt-root .team-cell .squad-badge{
                width: 50px;
                height: 50px;
                flex-shrink: 0;
                display: flex;
                align-items: center;
                justify-content: center;
                overflow: hidden;
                border-radius: 50%;
                background: rgba(255,255,255,0.04);
                border: 1px solid var(--border);
            }
            .lt-root .team-cell .squad-badge img{
                width: 50px;
                height: 50px;
                object-fit: contain;
                object-position: center;
                display: block;
            }
            .lt-root .team-cell .squad-badge .fallback{
                color: var(--ink-dim);
                font-family: 'JetBrains Mono', monospace;
                font-weight: 700;
                font-size: 20px;
            }
            .lt-root .team-cell .team-name{
                font-size: 13px;
                font-weight: 600;
                color: var(--ink);
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
                min-width: 0;
                text-decoration: none;
                transition: color .15s ease;
            }
            .lt-root .team-cell .team-name:hover{
                color: var(--red-bright);
                text-decoration: underline;
            }

            @media (max-width: 640px){
                .lt-root .team-cell{ gap: 8px; }
                .lt-root .team-cell .squad-badge{ width: 38px; height: 38px; }
                .lt-root .team-cell .squad-badge img{ width: 38px; height: 38px; }
                .lt-root .team-cell .squad-badge .fallback{ font-size: 15px; }
                .lt-root .team-cell .team-name{ font-size: 12px; }
            }

            /* mobile: بدون border */
            @media (max-width: 640px){
                .lt-root .ticket-mobile-flat{
                    border: none !important;
                    border-radius: 0 !important;
                    box-shadow: none !important;
                }
                .lt-root .ticket-mobile-flat .ticket-accent{
                    display: none !important;
                }
                .lt-root .league-table{
                    border-left: none !important;
                    border-right: none !important;
                }
                .lt-root .league-table thead,
                .lt-root .league-table tbody,
                .lt-root .league-table tr,
                .lt-root .league-table th,
                .lt-root .league-table td{
                    border-left: none !important;
                    border-right: none !important;
                }
            }

            /* legend */
            .lt-root .lt-legend{
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                gap: 20px;
                margin-top: 16px;
                font-family: 'JetBrains Mono', monospace;
                font-size: 10px;
                color: var(--ink-dim);
                padding: 12px 18px;
                border-top: 1px solid var(--border);
                background: rgba(0,0,0,0.2);
                border-radius: 0 0 16px 16px;
            }
            .lt-root .lt-legend .lt-dot{
                display: inline-block;
                width: 10px;
                height: 10px;
                margin-left: 6px;
            }

            /* ============================================================
   Override استایل قالب روی جدول (مثل دسکتاپ)
   ============================================================ */
            .lt-root .ticket .league-table{
                border: none !important;
                max-width: 100% !important;
            }
            .lt-root .ticket .league-table th,
            .lt-root .ticket .league-table td{
                border-left: none !important;
                border-right: none !important;
                border-top: none !important;
            }

            /* ============================================================
   هدر جدول (بالای جدول)
   ============================================================ */
            .lt-root .lt-header{
                padding: 14px 18px;
                border-bottom: 1px solid var(--border);
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
                background: linear-gradient(180deg, rgba(202,0,0,0.05), transparent);
            }
            .lt-root .lt-header .lt-title{
                display: flex;
                align-items: center;
                gap: 10px;
                margin: 0;
            }
            .lt-root .lt-header .lt-title::before{
                content: "";
                display: inline-block;
                width: 4px;
                height: 18px;
                background: var(--red);
                border-radius: 2px;
                box-shadow: 0 0 8px rgba(202,0,0,0.6);
                flex-shrink: 0;
            }
            .lt-root .lt-header h2{
                font-size: 15px;
                font-weight: 700;
                margin: 0;
                color: var(--ink) !important;
                letter-spacing: -0.3px;
            }
            .lt-root .lt-header .lt-count{
                font-family: 'JetBrains Mono', monospace;
                font-size: 10px;
                font-weight: 600;
                color: var(--red-bright);
                background: rgba(202,0,0,0.12);
                border: 1px solid rgba(202,0,0,0.3);
                padding: 3px 9px;
                border-radius: 999px;
                white-space: nowrap;
            }

            @media (max-width: 640px){
                .lt-root .lt-header{ padding: 12px 14px; }
                .lt-root .lt-header h2{ font-size: 14px; }
                .lt-root .lt-header .lt-count{ font-size: 9px; padding: 2px 8px; }

        </style>

        <div class="lt-root" id="<?= esc_attr($cssid) ?>_root">
            <section class="league-table-section pt-4 pb-10">
                <div class="ticket ticket-mobile-flat">
                    <div class="lt-header">
                        <h2 class="lt-title">جدول رده‌بندی</h2>
                        <span class="lt-count"><?= count($teams_data) ?> تیم</span>
                    </div>
                    <div class="ticket-accent"></div>
                    <div style="overflow-x: auto; -webkit-overflow-scrolling: touch; width: 100%;">
                        <table class="league-table">
                            <colgroup>
                                <col class="col-pennant">
                                <col class="col-rank">
                                <col class="col-team">
                                <col class="col-stat">
                                <col class="col-stat">
                                <col class="col-stat">
                                <col class="col-diff">
                                <col class="col-score">
                            </colgroup>
                            <thead>
                            <tr>
                                <th class="col-pennant"></th>
                                <th class="col-rank">#</th>
                                <th class="col-team">تیم</th>
                                <th class="col-stat">بازی</th>
                                <th class="col-stat">برد</th>
                                <th class="col-stat">باخت</th>
                                <th class="col-diff">تفاضل</th>
                                <th class="col-score">امتیاز</th>
                            </tr>
                            </thead>
                            <tbody id="<?= esc_attr($cssid) ?>_body"></tbody>
                        </table>
                    </div>
                </div>

                <div class="lt-legend">
                    <div><span class="lt-dot" style="background:var(--zone-up-border); clip-path: polygon(0 0,100% 50%,0 100%)"></span> صعود</div>
                    <div><span class="lt-dot" style="background:var(--zone-down-border); clip-path: polygon(0 0,100% 50%,0 100%)"></span> سقوط</div>
                </div>
            </section>
        </div>

        <script>
            (function(){
                var cssid = '<?= esc_js($cssid) ?>';
                var teams = <?= json_encode($teams_data, JSON_UNESCAPED_UNICODE) ?>;
                var tbody = document.getElementById(cssid + '_body');

                if (!tbody) return;

                teams.forEach(function(team, i){
                    var name        = team.name        || 'نامشخص';
                    var logo        = team.logo        || '';
                    var profile_url = team.profile_url || '#';
                    var played      = team.played      != null ? team.played      : 0;
                    var wins        = team.wins        != null ? team.wins        : 0;
                    var losses      = team.losses      != null ? team.losses      : 0;
                    var frames_won  = team.frames_won  != null ? team.frames_won  : 0;
                    var frames_lost = team.frames_lost != null ? team.frames_lost : 0;
                    var score       = team.score       != null ? team.score       : 0;

                    var diffVal   = frames_won - frames_lost;
                    var frameDiff = diffVal > 0 ? '+' + diffVal : String(diffVal);

                    var pos  = i + 1;
                    var zone = pos <= 4 ? 'ucl' : pos >= 18 ? 'rel' : 'none';

                    var tr = document.createElement('tr');
                    tr.className = 'row_tr';
                    tr.style.animationDelay = (i * 0.03) + 's';

                    var avatarHtml = logo
                        ? '<img src="' + logo + '" alt="' + name + '" onerror="this.style.display=\'none\'; this.parentNode.innerHTML=\'<span class=&quot;fallback&quot;>' + name.slice(0,1) + '</span>\';">'
                        : '<span class="fallback">' + name.slice(0,1) + '</span>';

                    tr.innerHTML =
                        '<td class="col-pennant"><div class="pennant ' + zone + '"></div></td>' +
                        '<td class="col-rank">' + String(pos).padStart(2,'0') + '</td>' +
                        '<td class="col-team">' +
                        '<div class="team-cell">' +
                        '<div class="squad-badge">' + avatarHtml + '</div>' +
                        '<a href="' + profile_url + '" class="team-name" title="' + name + '">' + name + '</a>' +
                        '</div>' +
                        '</td>' +
                        '<td class="col-stat">' + played + '</td>' +
                        '<td class="col-stat">' + wins   + '</td>' +
                        '<td class="col-stat">' + losses + '</td>' +
                        '<td class="col-diff">' + frameDiff + '</td>' +
                        '<td class="col-score">' + score + '</td>';

                    tbody.appendChild(tr);
                });
            })();
        </script>
        <?php
        return ob_get_clean();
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


    public function ranking_desktop($max = 20, $match_id = 0, $competition_type = 'all', $cssid = 'rankingDesktop')
    {
        // گرفتن رنکینگ
        $rankings = $this->get_rankings($match_id, $competition_type, $max);

        if (empty($rankings)) {
            return '<div class="text-center !text-white py-10">رنکینگی برای نمایش وجود ندارد.</div>';
        }

        // چک نوع مسابقه (تیم یا بازیکن)
        $is_team = false;
        if ($match_id > 0) {
            $knockout_type = get_post_meta($match_id, 'knockout_table_type', true);
            $is_team = ($knockout_type === 'leagueTeam');
        }

        // URL صفحه‌ی پروفایل
        $single_page_id  = get_option('as_player_single_page_id');
        $single_page_url = $single_page_id ? get_permalink($single_page_id) : '';

        // ساخت آرایه‌ی teams_data
        $teams_data = [];
        foreach ($rankings as $player_id => $rank) {
            $logo = '';

            if ($is_team) {
                $logo = get_the_post_thumbnail_url($player_id, 'thumbnail') ?: '';
                if (empty($logo)) {
                    $logo = Helper::getAvatar('default_tournament_avatar_attachment_id');
                }
            } else {
                $logo = $rank['avatar_url'] ?? '';
            }

            // URL پروفایل
            $profile_url = '';
            if ($single_page_url) {
                $profile_player_id = $player_id;

                $player_post = get_post($player_id);
                if ($player_post && $player_post->post_type === 'mo_r_match_user') {
                    $profile_player_id = (int) get_post_meta($player_id, 'user_id', true) ?: $player_id;
                }

                $profile_url = add_query_arg('player_id', $profile_player_id, $single_page_url);
            }

            $teams_data[] = [
                'name'        => $rank['name'],
                'logo'        => $logo,
                'profile_url' => $profile_url,
                'played'      => (int) $rank['games_played'],
                'wins'        => (int) $rank['wins'],
                'losses'      => (int) $rank['losses'],
                'frames_won'  => (int) ($rank['frames_won'] ?? 0),
                'frames_lost' => (int) ($rank['frames_lost'] ?? 0),
                'score'       => (int) $rank['score'],
            ];
        }

        // تولید HTML
        ob_start();
        ?>
        <style>
            /* ============================================================
               استایل جدول رنکینگ دسکتاپ (تم تیره-قرمز)
               ============================================================ */
            .rd-root{
                --bg:        #0a0a0a;
                --card:      #161313;
                --card-2:    #1d1919;
                --border:    rgba(255,255,255,0.08);
                --ink:       #f2ecec;
                --ink-dim:   #8f7f7c;
                --red:       #ca0000;
                --red-bright:#ff2b2b;
                --red-deep:  #5c0000;
                --gold:      #e2a63c;

                --zone-up-bg:       rgba(202, 0, 0, 0.10);
                --zone-up-border:   #ca0000;
                --zone-down-bg:     rgba(92, 0, 0, 0.18);
                --zone-down-border: #5c0000;

                font-family: 'Vazirmatn', sans-serif;
                width: 100%;
                max-width: 100%;
                display: block;
            }
            .rd-root *{ box-sizing: border-box; }

            /* کارت */
            .rd-root .rd-card{
                background: var(--card);
                border: 1px solid var(--border);
                border-radius: 16px;
                overflow: hidden;
                box-shadow: 0 4px 20px rgba(0,0,0,0.4);
                width: 100%;
            }

            /* هدر کارت */
            .rd-root .rd-header{
                padding: 14px 18px;
                border-bottom: 1px solid var(--border);
                display: flex; align-items: center; justify-content: space-between;
                background: linear-gradient(180deg, rgba(202,0,0,0.05), transparent);
            }
            .rd-root .rd-header h2{
                font-size: 16px;
                font-weight: 700;
                margin: 0;
                color: var(--ink) !important;
                letter-spacing: -0.3px;
            }
            .rd-root .rd-header h2::before{
                content: "";
                display: inline-block;
                width: 4px; height: 16px;
                background: var(--red);
                border-radius: 2px;
                margin-inline-end: 10px;
                vertical-align: middle;
                box-shadow: 0 0 8px rgba(202,0,0,0.6);
            }

            /* ============================================================
               Override استایل قالب روی جدول
               ============================================================ */
            .rd-root .rd-card .rd-table{
                border: none !important;
                max-width: 100% !important;
                border-collapse: separate !important;
                border-spacing: 0 !important;
                table-layout: fixed !important;
                width: 100% !important;
            }
            .rd-root .rd-card .rd-table th,
            .rd-root .rd-card .rd-table td{
                border-left: none !important;
                border-right: none !important;
                border-top: none !important;
            }

            /* جدول */
            .rd-root .rd-table{
                width: 100%;
                border-collapse: separate;
                border-spacing: 0;
                table-layout: fixed;
            }
            .rd-root .rd-table thead th{
                padding: 11px 6px;
                background: var(--card-2);
                color: var(--ink-dim) !important;
                font-size: 11px;
                font-weight: 600;
                border-bottom: 1px solid var(--border) !important;
                text-align: center;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
                font-family: 'JetBrains Mono', monospace;
                letter-spacing: 0.3px;
            }
            .rd-root .rd-table thead th.col-team{
                text-align: right;
                padding-right: 12px;
            }

            .rd-root .rd-table tbody td{
                padding: 10px 6px;
                font-size: 13px;
                border-bottom: 1px solid var(--border) !important;
                text-align: center;
                color: var(--ink) !important;
                vertical-align: middle;
            }
            .rd-root .rd-table tbody tr:last-child td{ border-bottom: none !important; }
            .rd-root .rd-table tbody tr{ transition: background 0.15s ease; }
            .rd-root .rd-table tbody tr:hover{ background: rgba(202,0,0,0.05); }

            /* zone (صعود/سقوط) */
            .rd-root .rd-table tbody tr.zone-up td:first-child{
                box-shadow: inset 3px 0 0 var(--zone-up-border);
                background: var(--zone-up-bg);
            }
            .rd-root .rd-table tbody tr.zone-down td:first-child{
                box-shadow: inset 3px 0 0 var(--zone-down-border);
                background: var(--zone-down-bg);
            }

            /* ستون‌ها */
            .rd-root .rd-table td.col-rank{
                font-family: 'JetBrains Mono', monospace;
                font-weight: 700;
                color: var(--ink-dim) !important;
                width: 40px;
                font-size: 12px;
            }
            .rd-root .rd-table td.col-team{
                text-align: right;
                padding-right: 12px;
            }
            .rd-root .rd-table td.col-stat{
                font-family: 'JetBrains Mono', monospace;
                font-size: 12px;
                color: var(--ink) !important;
            }
            .rd-root .rd-table td.col-diff{
                font-family: 'JetBrains Mono', monospace;
                font-size: 12px;
                color: var(--ink-dim) !important;
            }
            .rd-root .rd-table td.col-score{
                font-family: 'Anton', 'JetBrains Mono', sans-serif;
                font-weight: 800;
                font-size: 15px;
                color: var(--gold) !important;
            }

            /* تیم: لوگو + نام */
            .rd-root .rd-team-cell{
                display: flex;
                align-items: center;
                gap: 10px;
                min-width: 0;
            }
            .rd-root .rd-logo{
                width: 30px; height: 30px;
                flex-shrink: 0;
                display: flex;
                align-items: center;
                justify-content: center;
                border-radius: 50%;
                background: rgba(255,255,255,0.04);
                overflow: hidden;
                border: 1px solid var(--border);
            }
            .rd-root .rd-logo img{
                width: 100%; height: 100%;
                object-fit: contain;
                display: block;
            }
            .rd-root .rd-logo .fallback{
                font-weight: 700;
                font-size: 13px;
                color: var(--ink-dim);
                font-family: 'JetBrains Mono', monospace;
            }
            .rd-root .rd-team-name{
                font-size: 13px;
                font-weight: 600;
                color: var(--ink) !important;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
                min-width: 0;
                text-decoration: none;
                transition: color 0.15s ease;
            }
            .rd-root .rd-team-name:hover{
                color: var(--red-bright) !important;
                text-decoration: underline;
            }

            /* legend پایین */
            .rd-root .rd-legend{
                display: flex;
                gap: 24px;
                padding: 12px 18px;
                font-size: 11px;
                color: var(--ink-dim) !important;
                align-items: center;
                border-top: 1px solid var(--border);
                background: rgba(0,0,0,0.2);
            }
            .rd-root .rd-legend .rd-dot{
                display: inline-block;
                width: 8px; height: 8px;
                border-radius: 2px;
                margin-inline-end: 8px;
                vertical-align: middle;
            }

            /* responsive */
            @media (max-width: 768px){
                .rd-root .rd-table thead th,
                .rd-root .rd-table tbody td{ padding: 9px 4px; font-size: 11px; }
                .rd-root .rd-logo{ width: 26px; height: 26px; }
                .rd-root .rd-team-name{ font-size: 12px; }
                .rd-root .rd-table td.col-score{ font-size: 14px; }
                .rd-root .rd-table .hide-mobile{ display: none; }
                .rd-root .rd-header h2{ font-size: 14px; }
            }
        </style>

        <section class="rd-root" id="<?= esc_attr($cssid) ?>_root">
            <div class="rd-card" style="max-width:1200px; margin:0 auto;">
                <div class="rd-header">
                    <h2>جدول رده‌بندی</h2>
                </div>

                <div style="overflow-x:auto;">
                    <table class="rd-table">
                        <colgroup>
                            <col style="width:40px">
                            <col>
                            <col style="width:60px">
                            <col style="width:60px">
                            <col style="width:60px">
                            <col style="width:80px">
                            <col style="width:70px">
                            <col style="width:70px">
                        </colgroup>
                        <thead>
                        <tr>
                            <th class="col-rank">#</th>
                            <th class="col-team">تیم</th>
                            <th class="col-stat">بازی</th>
                            <th class="col-stat">برد</th>
                            <th class="col-stat">باخت</th>
                            <th class="col-stat hide-mobile">فریم</th>
                            <th class="col-diff">تفاضل</th>
                            <th class="col-score">امتیاز</th>
                        </tr>
                        </thead>
                        <tbody id="<?= esc_attr($cssid) ?>_body"></tbody>
                    </table>
                </div>

                <div class="rd-legend">
                    <div><span class="rd-dot" style="background:var(--zone-up-border)"></span> صعود</div>
                    <div><span class="rd-dot" style="background:var(--zone-down-border)"></span> سقوط</div>
                </div>
            </div>
        </section>

        <script>
            (function(){
                var cssid = '<?= esc_js($cssid) ?>';
                var teams = <?= json_encode($teams_data, JSON_UNESCAPED_UNICODE) ?>;
                var tbody = document.getElementById(cssid + '_body');

                if (!tbody) return;

                var totalTeams    = teams.length;
                var zoneUpCount   = totalTeams >= 10 ? 4 : Math.ceil(totalTeams * 0.2);
                var zoneDownCount = totalTeams >= 10 ? 3 : Math.ceil(totalTeams * 0.15);

                teams.forEach(function(team, i){
                    var name        = team.name        || 'نامشخص';
                    var logo        = team.logo        || '';
                    var profile_url = team.profile_url || '#';
                    var played      = team.played      != null ? team.played      : 0;
                    var wins        = team.wins        != null ? team.wins        : 0;
                    var losses      = team.losses      != null ? team.losses      : 0;
                    var frames_won  = team.frames_won  != null ? team.frames_won  : 0;
                    var frames_lost = team.frames_lost != null ? team.frames_lost : 0;
                    var score       = team.score       != null ? team.score       : 0;

                    var diffVal   = frames_won - frames_lost;
                    var frameDiff = diffVal > 0 ? '+' + diffVal : String(diffVal);
                    var framesStr = frames_won + '-' + frames_lost;

                    var pos = i + 1;
                    var zoneClass = '';
                    if (pos <= zoneUpCount) zoneClass = 'zone-up';
                    else if (pos > totalTeams - zoneDownCount) zoneClass = 'zone-down';

                    var tr = document.createElement('tr');
                    tr.className = zoneClass;

                    var avatarHtml = logo
                        ? '<img src="' + logo + '" alt="' + name + '" onerror="this.style.display=\'none\'; this.parentNode.innerHTML=\'<span class=&quot;fallback&quot;>' + name.slice(0,1) + '</span>\';">'
                        : '<span class="fallback">' + name.slice(0,1) + '</span>';

                    tr.innerHTML =
                        '<td class="col-rank">' + String(pos).padStart(2,'0') + '</td>' +
                        '<td class="col-team">' +
                        '<div class="rd-team-cell">' +
                        '<div class="rd-logo">' + avatarHtml + '</div>' +
                        '<a href="' + profile_url + '" class="rd-team-name" title="' + name + '">' + name + '</a>' +
                        '</div>' +
                        '</td>' +
                        '<td class="col-stat">' + played + '</td>' +
                        '<td class="col-stat">' + wins   + '</td>' +
                        '<td class="col-stat">' + losses + '</td>' +
                        '<td class="col-stat hide-mobile">' + framesStr + '</td>' +
                        '<td class="col-diff">' + frameDiff + '</td>' +
                        '<td class="col-score">' + score + '</td>';

                    tbody.appendChild(tr);
                });
            })();
        </script>
        <?php
        return ob_get_clean();
    }
    /**
     * گرفتن rankings (sorted descending score)
     *
     * @param int $match_id 0=همه، >0=فیلتر
     * @param string $competition_type 'all' یا خاص (مثل 'snooker')
     * @return array [player_id => ['name' => 'Ali', 'wins' => 2, 'losses' => 1, 'games_played' => 3, 'score' => 6, 'rank' => 1]]
     */
    public function get_rankings(int $match_id = 0, string $competition_type = 'all', $max = 512): array
    {
        global $wpdb;

        // Normalize
        $competition_type = strtolower(trim($competition_type));
        if ($competition_type !== 'all' && empty($competition_type)) {
            $competition_type = 'all';
        }

        // ============ قدم 1: ساخت شرط‌های کوئری ============

        $joins        = [];
        $wheres       = [];
        $join_params  = [];
        $where_params = [];

        // شرط پایه: وضعیت بازی = mo_end
        $joins[] = "INNER JOIN {$wpdb->postmeta} AS pm_status
                 ON pm_status.post_id = p.ID
                 AND pm_status.meta_key = 'mo_game_status'
                 AND pm_status.meta_value = 'mo_end'";

        if ($match_id > 0) {
            $joins[]       = "INNER JOIN {$wpdb->postmeta} AS pm_match
                           ON pm_match.post_id = p.ID
                           AND pm_match.meta_key = 'match_id'
                           AND pm_match.meta_value = %d";
            $join_params[] = $match_id;
        }

        if ($competition_type !== 'all') {
            if ($match_id <= 0) {
                $joins[] = "INNER JOIN {$wpdb->postmeta} AS pm_match
                        ON pm_match.post_id = p.ID
                        AND pm_match.meta_key = 'match_id'";
            }
            $joins[]       = "INNER JOIN {$wpdb->postmeta} AS pm_competition
                           ON pm_competition.post_id = pm_match.meta_value
                           AND pm_competition.meta_key = 'competition_type'
                           AND LOWER(pm_competition.meta_value) = %s";
            $join_params[] = $competition_type;
        }

        $wheres[]       = "p.post_type = %s";
        $where_params[] = 'mo_game';

        $params = array_merge($join_params, $where_params);

        $sql = "SELECT DISTINCT p.ID AS game_id
            FROM {$wpdb->posts} AS p";

        if (!empty($joins)) {
            $sql .= ' ' . implode(' ', $joins);
        }
        if (!empty($wheres)) {
            $sql .= ' WHERE ' . implode(' AND ', $wheres);
        }

        if (!empty($params)) {
            $query = $wpdb->prepare($sql, ...$params);
        } else {
            $query = $sql;
        }

        $valid_game_ids = $wpdb->get_col($query);

        if (empty($valid_game_ids)) {
            return [];
        }

        // ============ قدم 2: گرفتن همه‌ی winner/loser های بازی‌ها ============
        $game_placeholders = implode(',', array_fill(0, count($valid_game_ids), '%d'));

        $winners_raw = $wpdb->get_results($wpdb->prepare("
        SELECT post_id, meta_value AS winner_id
        FROM {$wpdb->postmeta}
        WHERE post_id IN ($game_placeholders) AND meta_key = 'final_winner_id'
    ", ...$valid_game_ids), ARRAY_A);

        $losers_raw = $wpdb->get_results($wpdb->prepare("
        SELECT post_id, meta_value AS loser_id
        FROM {$wpdb->postmeta}
        WHERE post_id IN ($game_placeholders) AND meta_key = 'final_loser_id'
    ", ...$valid_game_ids), ARRAY_A);

        // map: [game_id => ['winner' => X, 'loser' => Y]]
        $game_results = [];
        foreach ($winners_raw as $row) {
            $gid = (int) $row['post_id'];
            if (!isset($game_results[$gid])) $game_results[$gid] = [];
            $game_results[$gid]['winner'] = (int) $row['winner_id'];
        }
        foreach ($losers_raw as $row) {
            $gid = (int) $row['post_id'];
            if (!isset($game_results[$gid])) $game_results[$gid] = [];
            $game_results[$gid]['loser'] = (int) $row['loser_id'];
        }

        // ============ قدم 3: گرفتن فریم‌های برده/باخته (per-game) ============

        $frames_per_game       = [];  // [game_id => ['won' => [pid => count], 'lost' => [pid => count]]]
        $frames_won_by_player  = [];  // [player_id => count]
        $frames_lost_by_player = [];  // [player_id => count]

        if (!empty($valid_game_ids)) {
            $game_placeholders_f = implode(',', array_fill(0, count($valid_game_ids), '%d'));

            // ---- فریم‌هایی که یه نفر برده ----
            $won_raw = $wpdb->get_results($wpdb->prepare("
            SELECT 
                pm_game.meta_value AS game_id,
                pm_win.meta_value AS player_id
            FROM {$wpdb->posts} p
            INNER JOIN {$wpdb->postmeta} pm_game 
                ON pm_game.post_id = p.ID 
                AND pm_game.meta_key = 'game_id'
                AND pm_game.meta_value IN ($game_placeholders_f)
            INNER JOIN {$wpdb->postmeta} pm_status 
                ON pm_status.post_id = p.ID 
                AND pm_status.meta_key = 'mo_frame_status' 
                AND pm_status.meta_value = 'end_frame'
            INNER JOIN {$wpdb->postmeta} pm_win 
                ON pm_win.post_id = p.ID 
                AND pm_win.meta_key = 'winner_id'
            WHERE p.post_type = 'mo_frame'
              AND p.post_status = 'publish'
              AND pm_win.meta_value > 0
        ", ...$valid_game_ids), ARRAY_A);

            foreach ($won_raw as $row) {
                $pid = (int) $row['player_id'];
                $gid = (int) $row['game_id'];
                if ($pid <= 0) continue;

                if (!isset($frames_won_by_player[$pid])) $frames_won_by_player[$pid] = 0;
                $frames_won_by_player[$pid]++;

                if (!isset($frames_per_game[$gid])) $frames_per_game[$gid] = ['won' => [], 'lost' => []];
                if (!isset($frames_per_game[$gid]['won'][$pid])) $frames_per_game[$gid]['won'][$pid] = 0;
                $frames_per_game[$gid]['won'][$pid]++;
            }

            // ---- فریم‌هایی که یه نفر باخته ----
            $lost_raw = $wpdb->get_results($wpdb->prepare("
            SELECT 
                pm_game.meta_value AS game_id,
                pm_lose.meta_value AS player_id
            FROM {$wpdb->posts} p
            INNER JOIN {$wpdb->postmeta} pm_game 
                ON pm_game.post_id = p.ID 
                AND pm_game.meta_key = 'game_id'
                AND pm_game.meta_value IN ($game_placeholders_f)
            INNER JOIN {$wpdb->postmeta} pm_status 
                ON pm_status.post_id = p.ID 
                AND pm_status.meta_key = 'mo_frame_status' 
                AND pm_status.meta_value = 'end_frame'
            INNER JOIN {$wpdb->postmeta} pm_lose 
                ON pm_lose.post_id = p.ID 
                AND pm_lose.meta_key = 'loser_id'
            WHERE p.post_type = 'mo_frame'
              AND p.post_status = 'publish'
              AND pm_lose.meta_value > 0
        ", ...$valid_game_ids), ARRAY_A);

            foreach ($lost_raw as $row) {
                $pid = (int) $row['player_id'];
                $gid = (int) $row['game_id'];
                if ($pid <= 0) continue;

                if (!isset($frames_lost_by_player[$pid])) $frames_lost_by_player[$pid] = 0;
                $frames_lost_by_player[$pid]++;

                if (!isset($frames_per_game[$gid])) $frames_per_game[$gid] = ['won' => [], 'lost' => []];
                if (!isset($frames_per_game[$gid]['lost'][$pid])) $frames_per_game[$gid]['lost'][$pid] = 0;
                $frames_per_game[$gid]['lost'][$pid]++;
            }
        }

        // ============ قدم 4: محاسبه‌ی آمار per-player ============

        $stats = [];  // [player_id => ['wins' => 0, 'losses' => 0, 'score' => 0]]

        foreach ($game_results as $game_id => $result) {
            $winner_id = $result['winner'] ?? 0;
            $loser_id  = $result['loser']  ?? 0;

            if ($winner_id <= 0) continue;

            // فریم‌های برده‌ی هر کدوم توی این بازی
            $winner_frames = $frames_per_game[$game_id]['won'][$winner_id] ?? 0;
            $loser_frames  = $frames_per_game[$game_id]['won'][$loser_id]  ?? 0;

            // اختلاف
            $diff = $winner_frames - $loser_frames;

            // قانون امتیازدهی
            if ($loser_id > 0 && $diff == 1) {
                $winner_score = 2;
                $loser_score  = 1;
            } else {
                $winner_score = 3;
                $loser_score  = 0;
            }

            // آمار برنده
            if (!isset($stats[$winner_id])) {
                $stats[$winner_id] = ['wins' => 0, 'losses' => 0, 'score' => 0];
            }
            $stats[$winner_id]['wins']++;
            $stats[$winner_id]['score'] += $winner_score;

            // آمار بازنده
            if ($loser_id > 0) {
                if (!isset($stats[$loser_id])) {
                    $stats[$loser_id] = ['wins' => 0, 'losses' => 0, 'score' => 0];
                }
                $stats[$loser_id]['losses']++;
                $stats[$loser_id]['score'] += $loser_score;
            }
        }

        if (empty($stats)) {
            return [];
        }

        // ============ قدم 5: ساخت آرایه نهایی ============

        $rankings = [];
        foreach ($stats as $player_id => $s) {
            $wins         = $s['wins'];
            $losses       = $s['losses'];
            $games_played = $wins + $losses;
            $score        = $s['score'];

            if ($games_played <= 0) continue;

            $frames_won  = $frames_won_by_player[$player_id]  ?? 0;
            $frames_lost = $frames_lost_by_player[$player_id] ?? 0;

            // prev_rank
            $prev_rank   = 0;
            $player_post = get_post($player_id);

            if ($player_post && $player_post->post_type === 'mo_r_match_user') {
                $user_id = get_post_meta($player_id, 'user_id', true);
                $user    = get_userdata($user_id);
                if ($user) $prev_rank = (int) get_user_meta($user_id, 'rank', true);
            }
            if ($player_post && $player_post->post_type === 'mo_team') {
                $prev_rank = (int) get_post_meta($player_id, 'rank', true);
            }

            $rankings[$player_id] = [
                'name'         => $this->get_player_name($player_id),
                'player_id'    => $player_id,
                'avatar_url'   => $this->get_player_avatar($player_id),
                'wins'         => $wins,
                'draws'        => 0,
                'losses'       => $losses,
                'games_played' => $games_played,
                'frames_won'   => $frames_won,
                'frames_lost'  => $frames_lost,
                'score'        => (float) $score,
                'rank'         => 0,
                'prev_rank'    => $prev_rank,
            ];

            if ($max > 0 && count($rankings) >= $max) {
                break;
            }
        }

        // ============ قدم 6: Sort با tie-breaker ============

        uasort($rankings, function ($a, $b) {
            // ۱. امتیاز
            if ($a['score'] !== $b['score']) {
                return $b['score'] <=> $a['score'];
            }
            // ۲. تفاضل فریم
            $diffA = ($a['frames_won'] ?? 0) - ($a['frames_lost'] ?? 0);
            $diffB = ($b['frames_won'] ?? 0) - ($b['frames_lost'] ?? 0);
            if ($diffA !== $diffB) {
                return $diffB <=> $diffA;
            }
            // ۳. برد بیشتر
            return $b['wins'] <=> $a['wins'];
        });

        // ============ قدم 7: assign rank (tie-breaker) ============

        $rank     = 1;
        $prev_key = null;

        // 🆕 چک TTL ۵ روزه برای نوشتن متای rank
        $last_rank_update  = (int) get_option('mo_rank_last_meta_update', 0);
        $should_write_rank = (time() - $last_rank_update) >= (5 * DAY_IN_SECONDS);
        $rank_meta_to_write = [];

        foreach ($rankings as &$data) {
            $current_diff = ($data['frames_won'] ?? 0) - ($data['frames_lost'] ?? 0);
            $current_key  = $data['score'] . '_' . $current_diff;

            if ($prev_key !== null && $current_key !== $prev_key) {
                $rank++;
            }

            $data['rank'] = $rank;
            $prev_key     = $current_key;

            if ($should_write_rank) {
                $rank_meta_to_write[] = [
                    'player_id' => (int) $data['player_id'],
                    'rank'      => $rank,
                ];
            }
        }
        unset($data);

        // 🆕 نوشتن متای rank فقط اگر TTL گذشته باشد
        if ($should_write_rank && !empty($rank_meta_to_write)) {
            foreach ($rank_meta_to_write as $row) {
                $player_post = get_post($row['player_id']);

                if ($player_post && $player_post->post_type === 'mo_r_match_user') {
                    $user_id = get_post_meta($row['player_id'], 'user_id', true);
                    $user    = get_userdata($user_id);
                    if ($user) {
                        update_user_meta($user_id, 'rank', $row['rank']);
                    }
                }
                if ($player_post && $player_post->post_type === 'mo_team') {
                    update_post_meta($row['player_id'], 'rank', $row['rank']);
                }
            }

            update_option('mo_rank_last_meta_update', time(), false);
        }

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
        if (empty($player_id)) {
            return Helper::getAvatar('default_avatar_attachment_id');
        }

        $player_post = get_post($player_id);

        // 🆕 اگر پست تیم است → از featured image استفاده کن
        if ($player_post && $player_post->post_type === 'mo_team') {
            $thumb = get_the_post_thumbnail_url($player_id, 'thumbnail');
            if (!empty($thumb)) {
                return $thumb;
            }
            // fallback به لوگوی پیش‌فرض تیم
            return Helper::getAvatar('default_tournament_avatar_attachment_id');
        }

        // بازیکن (mo_r_match_user یا user)
        $user_id = get_post_meta($player_id, 'user_id', true);

        // اگر user_id خالی بود، شاید خود $player_id یک user_id باشد
        if (empty($user_id)) {
            $user_id = $player_id;
        }

        $avatar = $this->user->get_avatar_url($user_id);
        if (empty($avatar)) {
            return Helper::getAvatar('default_avatar_attachment_id');
        }

        return $avatar;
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

                        $avatar = $rank["avatar_url"] != null ? $rank["avatar_url"] :  Helper::getAvatar('default_avatar_attachment_id') ;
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
    public function display_ranking_bootstrap_new($max = 20, $match_id = 0, $competition_type = 'all', $cssid = 'rankingTable2')
    {
        // گرفتن رنکینگ (همون تابع موجود)
        $rankings = $this->get_rankings($match_id, $competition_type, $max);

        if (empty($rankings)) {
            return '<div class="text-center !text-white py-10">رنکینگی برای نمایش وجود ندارد.</div>';
        }

        // استفاده از UI جدید (مثل رنکینگ دستی)
        $component = new \App\inc\Frontend\Components\RankingComponent();

        return $component->render_auto_ranking_list([
            'rankings' => $rankings,
            'title'    => 'رنکینگ',
            'id'       => $cssid,
            'class'    => '',
            'show_stats'        => true,
        ]);
    }
}
