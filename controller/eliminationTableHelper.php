<?php

namespace App\controller;

use App\model\round1MatchesModel;

class eliminationTableHelper
{
    protected $round1Model;

    public function __construct()
    {
        $this->round1Model = new round1MatchesModel();
    }

    /**
     * فقط برای خروجی UI: بازی‌هایی که یکی از دو طرفشان استراحت است نمایش داده نمی‌شوند.
     * آرایه‌ی اصلی جدول و داده‌های دیتابیس بدون تغییر باقی می‌مانند.
     */
    private function prepareDisplayData(array $data): array
    {
        foreach (['winners_tabel', 'losers_tabel'] as $bracketKey) {
            if (empty($data[$bracketKey]) || !is_array($data[$bracketKey])) {
                continue;
            }

            foreach ($data[$bracketKey] as $roundKey => $slots) {
                if (!is_array($slots)) {
                    continue;
                }

                $visibleSlots = [];
                $slotCount = count($slots);

                // هر دو جایگاه متوالی یک بازی هستند.
                for ($index = 0; $index < $slotCount; $index += 2) {
                    $playerOne = $slots[$index] ?? '';
                    $playerTwo = $slots[$index + 1] ?? '';
                    $isBye = static function ($player): bool {
                        $value = trim((string) $player);
                        return $value === 'استراحت' || strtolower($value) === 'rest';
                    };

                    if ($isBye($playerOne) || $isBye($playerTwo)) {
                        continue;
                    }

                    $visibleSlots[] = $playerOne;
                    if ($index + 1 < $slotCount) {
                        $visibleSlots[] = $playerTwo;
                    }
                }

                $data[$bracketKey][$roundKey] = $visibleSlots;
            }
        }

        return $data;
    }

    public function displayFrameResults($matchId)
    {
        global $wpdb;
        $ids = $wpdb->get_col(
            $wpdb->prepare(
                "
        SELECT post_id
        FROM {$wpdb->postmeta}
        WHERE meta_key = %s
          AND meta_value = %d
        ",
                'match_id',
                $matchId
            )
        );

        $post_ids = get_posts([
            'post_type' => 'mo_game',
            'post__in'  => $ids,
            'fields'    => 'ids',
            'orderby'   => 'post__in',
            'posts_per_page' => -1,
        ]);

        $placeholders1 = implode(',', array_fill(0, count($post_ids), '%d'));


        $sql = $wpdb->prepare(
            "
            SELECT *
            FROM {$wpdb->postmeta}
            WHERE post_id IN ($placeholders1)
            ",
            $post_ids
        );

        $meta_rows = $wpdb->get_results($sql);

        $winnersID   = [];
        $losersID    = [];

        foreach ($meta_rows as $row)
        {
            if ($row->meta_key == 'table_type')
            {
                if ($row->meta_value == 'winner') $winnersID[] = $row->post_id;
                else if ($row->meta_value == 'loser') $losersID[] = $row->post_id;
            }
        }
        $games       = [];
        $games_loser = [];
        foreach ($meta_rows as $row) {
            $post_id = $row->post_id;
            if (in_array($post_id,$winnersID)) {
                if (!isset($games[$post_id])) {
                    $games[$post_id] = [
                        'round_number' => null,
                        'game_id' => $post_id,
                    ];
                }

                switch ($row->meta_key) {
                    case 'round_number':
                        $games[$post_id]['round_number'] = (int)$row->meta_value;
                        break;
                    case 'final_winner_id' :
                        $games[$post_id]['final_winner_id'] = $row->meta_value;
                        break;
                    case 'final_loser_id' :
                        $games[$post_id]['final_loser_id'] = $row->meta_value;
                        break;
                }
            }
            else if (in_array($post_id,$losersID)) {
                if (!isset($games_loser[$post_id])) {
                    $games_loser[$post_id] = [
                        'round_number' => null,
                        'game_id' => $post_id,
                    ];
                }

                switch ($row->meta_key) {
                    case 'round_number':
                        $games_loser[$post_id]['round_number'] = (int)$row->meta_value;
                        break;
                    case 'final_winner_id' :
                        $games_loser[$post_id]['final_winner_id'] = $row->meta_value;
                        break;
                    case 'final_loser_id' :
                        $games_loser[$post_id]['final_loser_id'] = $row->meta_value;
                        break;
                }
            }
        }


        $games_by_round = [];
        foreach ($games as $game) {
            $games_by_round['round_' . $game['round_number']] = $game;
        }

        $sql = $wpdb->prepare(
            "
        SELECT *
        FROM {$wpdb->postmeta}
        WHERE meta_key = %s
          AND meta_value IN ($placeholders1)
    ",
            array_merge(['game_id'], $post_ids)
        );

        $frame_ids = $wpdb->get_results($sql);

        $frameWinners = [];
        $frameLosers = [];

        foreach ($frame_ids as $frame)
        {
            if (in_array($frame->meta_value,$winnersID)) $frameWinners[] = $frame->post_id;
            if (in_array($frame->meta_value,$losersID)) $frameLosers[] = $frame->post_id;
        }

        $placeholders = implode(',', array_fill(0, count($frameWinners), '%d'));

        $prepare_args = $frameWinners;

        if (!empty($prepare_args))
        {
            $sql = $wpdb->prepare(
                "
            SELECT *
            FROM {$wpdb->postmeta}
            WHERE post_id IN ($placeholders) 
            ORDER BY post_id ASC
            ",
                $prepare_args
            );

            $meta_rows = $wpdb->get_results($sql);
            $frames       = [];
            $results      = [];

            foreach ($meta_rows as $row) {
                $post_id = $row->post_id;
                $frames[$post_id][$row->meta_key] = $row->meta_value;
            }

            foreach ($frames as $frame) {
                if ($frame['mo_frame_status'] == 'end_frame' && $frame['result'] != 'draw')
                {
                    $game_id     = $frame['game_id'];
                    $winner_id   = $frame['winner_id'];
                    $loser_id    = $frame['loser_id'];
                    $winner_name = $frame['winner_name'];
                    $loser_name  = $frame['loser_name'];

                    if (!isset($results[$game_id][$loser_id])) {
                        $results[$game_id][$loser_id] = [
                            'name' => $loser_name,
                            'winner_id' => $loser_id,
                            'wins' => $results[$game_id][$loser_id]['wins'] ?? 0
                        ];
                    }

                    if (!isset($results[$game_id][$winner_id])) {
                        $results[$game_id][$winner_id] = [
                            'name' => $winner_name,
                            'winner_id' => $winner_id,
                            'wins' => 1
                        ];
                    }

                    else
                    {
                        $results[$game_id][$winner_id]['wins']++;
                    }

                }
            }

            $results_by_name = [];

            foreach ($results as $game_id => $players) {
                $results_by_name[$game_id] = []; // آرایه جدید برای بازی

                foreach ($players as $player_id => $player_data) {
                    $name = $player_data['name'];
                    $results_by_name[$game_id][$name] = $player_data;
                }
            }

        }
        $final = [];
        foreach ($games as $gameId => $gameData) {
            $keys = array_keys($results_by_name[$gameId] ?? []);
            foreach ($keys as $key)
            {
                $final['round_'.$gameData['round_number']][$key] =
                    $results_by_name[$gameId][$key] ?? '';

                $res = $results_by_name[$gameId][$key]['winner_id'];

                if(isset($gameData['final_winner_id']) && $gameData['final_winner_id'] == $res)
                {
                    $final['round_'.$gameData['round_number']][$key]['status'] = 'winner';
                }elseif (isset($gameData['final_loser_id']) && $res == $gameData['final_loser_id'])
                {
                    $final['round_'.$gameData['round_number']][$key]['status'] = 'loser';
                }
            }

        }


        $placeholders = implode(',', array_fill(0, count($frameLosers), '%d'));

        $prepare_args = $frameLosers;

        if (!empty($prepare_args))
        {
            $sql = $wpdb->prepare(
                "
            SELECT *
            FROM {$wpdb->postmeta}
            WHERE post_id IN ($placeholders) 
            ORDER BY post_id ASC
            ",
                $prepare_args
            );

            $meta_rows = $wpdb->get_results($sql);
            $frames       = [];
            $results      = [];

            foreach ($meta_rows as $row) {
                $post_id = $row->post_id;
                $frames[$post_id][$row->meta_key] = $row->meta_value;
            }

            foreach ($frames as $frame) {
                if ($frame['mo_frame_status'] == 'end_frame' && $frame['result'] != 'draw')
                {
                    $game_id     = $frame['game_id'];
                    $winner_id   = $frame['winner_id'];
                    $loser_id    = $frame['loser_id'];
                    $winner_name = $frame['winner_name'];
                    $loser_name  = $frame['loser_name'];

                    if (!isset($results[$game_id][$loser_id])) {
                        $results[$game_id][$loser_id] = [
                            'name' => $loser_name,
                            'winner_id' => $loser_id,
                            'wins' => $results[$game_id][$loser_id]['wins'] ?? 0
                        ];
                    }

                    if (!isset($results[$game_id][$winner_id])) {
                        $results[$game_id][$winner_id] = [
                            'name' => $winner_name,
                            'winner_id' => $winner_id,
                            'wins' => 1
                        ];
                    }

                    else
                    {
                        $results[$game_id][$winner_id]['wins']++;
                    }

                }
            }

            $results_by_name = [];

            foreach ($results as $game_id => $players) {
                $results_by_name[$game_id] = []; // آرایه جدید برای بازی

                foreach ($players as $player_id => $player_data) {
                    $name = $player_data['name'];
                    $results_by_name[$game_id][$name] = $player_data;
                }
            }

        }
        $finalLosers = [];
        foreach ($games_loser as $gameId => $gameData) {
            $keys = array_keys($results_by_name[$gameId] ?? []);
            foreach ($keys as $key)
            {
                $finalLosers['round_'.$gameData['round_number']][$key] =
                    $results_by_name[$gameId][$key] ?? '';

                $res = $results_by_name[$gameId][$key]['winner_id'];

                if(isset($gameData['final_winner_id']) && $gameData['final_winner_id'] == $res)
                {
                    $finalLosers['round_'.$gameData['round_number']][$key]['status'] = 'winner';
                }elseif (isset($gameData['final_loser_id']) && $res == $gameData['final_loser_id'])
                {
                    $finalLosers['round_'.$gameData['round_number']][$key]['status'] = 'loser';
                }
            }

        }
        return [
            'final'        => $final,
            'final_losers' => $finalLosers
        ];
    }

    /**
     * دریافت داده‌های جدول حذفی (winners و/یا losers) از دیتابیس و آماده‌سازی آرایه برای نمایش
     * - برای double-elimination: هر دو bracket رو برمی‌گردونه ("winners_tabel" و "losers_tabel").
     * - برای single-elimination: فقط "winners_tabel".
     * - table_type='winner' پیش‌فرض (برای سازگاری). اگر 'loser' پاس بدی، فقط losers برمی‌گردونه.
     *
     * @param int $matchId شناسه مسابقه
     * @param string $table_type نوع bracket ('winner' یا 'loser') - پیش‌فرض 'winner'
     * @return array آرایه ساختار یافته: ["winners_tabel" => [...], "losers_tabel" => [...]]
     */

    public function getEliminationData(int $matchId, string $table_type = 'winner'): array
    {
        // جدول‌های دوحذفی در داشبورد از تعریف گراف و resolver جدید خوانده
        // می‌شوند. سینگل‌مچ نیز باید همان منبع را مصرف کند؛ خواندن مستقیم
        // round1_matches در این مسیر باعث می‌شد اتصال‌های براکت بازنده‌ها و
        // خانه‌های نامشخص با جدول داشبورد متفاوت باشند. مسیر تک‌حذفی و لیگ
        // عمداً به منطق قبلی خود ادامه می‌دهند.
        $knockout_type = get_post_meta($matchId, 'knockout_table_type', true);
        if (in_array($knockout_type, ['doubleElimination', 'doubleEliminationGroup'], true)) {
            return \App\inc\OrgEliminationTableHelper::getPublicEliminationData(
                $matchId,
                $knockout_type,
                $table_type
            );
        }

        global $wpdb;
        $table = $wpdb->prefix . 'round1_matches';

        // ADDED: تابع کمکی برای محاسبه total rounds بر اساس bracket
        $getTotalRoundsForBracket = function(int $matchId, string $bracketType) use ($wpdb, $table): int {
            $firstRoundCount = $wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(*) FROM $table WHERE match_id = %d AND round_number = 1 AND table_type = %s",
                $matchId,
                $bracketType
            ));

            if (!$firstRoundCount || $firstRoundCount < 1) {
                return 0;
            }

            $count = (int) $firstRoundCount;
            $rounds = 0;
            while ($count > 1) { // FIXED: >1 برای جلوگیری از infinite loop
                $rounds++;
                $count = (int) ceil($count / 2);
            }

            // برای losers' bracket، معمولاً 1 راند بیشتر (طولانی‌تر)
            if ($bracketType === 'loser') {
                $rounds += 1;
            }

            return $rounds + 1;
        };

        $winnersTable = [];
        $losersTable = [];

        // FIXED: firstRoundCount با table_type (برای winners پیش‌فرض)
        $firstRoundCount = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table WHERE match_id = %d AND round_number = 1 AND table_type = %s",
            $matchId,
            $table_type  // 'winner' یا 'loser'
        ));

        if (!$firstRoundCount) {
            // اگر خالی، آرایه خالی برگردون (برای bracket مشخص‌شده)
            return array(
                "winners_tabel" => $winnersTable,
                "losers_tabel" => $losersTable  // خالی اگر single یا losers ساخته نشده
            ) ;
        }

        // ADDED: محاسبه totalRounds با تابع کمکی (دقیق‌تر از while قدیمی)
        $totalRounds = $getTotalRoundsForBracket($matchId, $table_type);

        // FIXED: roundCounts بر اساس totalRounds (بدون while loop قدیمی، منحصربه‌فرد)
        $roundCounts = [];
        $currentCount = (int) $firstRoundCount;
        for ($r = 1; $r <= $totalRounds; $r++) {
            $roundCounts[] = $currentCount;
            $currentCount = (int) ceil($currentCount / 2);
            if ($currentCount <= 1) {
                $roundCounts[] = 1; // راند نهایی
                break;
            }
        }

        // حالا برای هر راند بر اساس تعداد ردیف‌ها داده‌ها را می‌گیریم
        foreach ($roundCounts as $roundIndex => $roundCount) {
            $roundNumber = $roundIndex + 1;

            // FIXED: rows با فیلتر table_type
            $rows = $wpdb->get_results($wpdb->prepare(
                "SELECT * FROM $table WHERE match_id = %d AND round_number = %d AND (table_type = %s ) ORDER BY position ASC",
                $matchId,
                $roundNumber,
                $table_type
            ), ARRAY_A);

            // ساخت آرایه ایندکس شده بر اساس position برای دسترسی سریع (بدون تغییر)
            $rowsByPosition = [];
            foreach ($rows as $row) {
                $rowsByPosition[(int)$row['position']] = $row;
            }

            $roundEntries = [];

            // حلقه از 1 تا تعداد ردیف‌های این راند (بدون تغییر)
            for ($pos = 1; $pos <= $roundCount; $pos++) {
                if (isset($rowsByPosition[$pos])) {
                    $displayName = $this->getDisplayName($rowsByPosition[$pos]);
                } else {
                    $displayName = 'نامشخص'; // یا 'استراحت' برای byes
                }
                $roundEntries[] = $displayName;
            }

            // FIXED: ذخیره در آرایه مناسب بر اساس table_type
            if ($table_type == 'loser') {
                $losersTable["round_$roundNumber"] = $roundEntries;
            } else {
                $winnersTable["round_$roundNumber"] = $roundEntries;
            }
        }

        // ADDED: برای double-elimination، هر دو bracket رو محاسبه و برگردون (اگر table_type='winner' پیش‌فرض)
        if ($table_type == 'winner') {
            // محاسبه losers هم (اگر double باشه)
            $knockout_type = get_post_meta($matchId, 'knockout_table_type', true);
            if ($knockout_type == 'doubleElimination' OR $knockout_type == 'doubleEliminationGroup') {
                $losersData = $this->getEliminationData($matchId, 'loser'); // recursive کال برای losers
                $losersTable = $losersData["losers_tabel"] ?? [];
            }

        }

        $result = $this->displayFrameResults($matchId);

        return [
            "winners_final"    => $result['final'],
            "losers_final"     => $result['final_losers'],
            "winners_tabel"    => $winnersTable,
            "losers_tabel"     => $losersTable  // خالی اگر single یا losers ساخته نشده
        ];
    }

    /**
     * داده‌ی مخصوص جدول تک‌حذفی؛ براکت بازنده در این مسیر وجود ندارد.
     */
    public function getSingleEliminationData(int $matchId): array
    {
        $data = $this->getEliminationData($matchId, 'winner');
        $data['losers_tabel'] = [];
        $data['losers_final'] = [];

        return $data;
    }


    /**
     * دریافت نام نمایش برای یک ردیف از جدول round1_matches
     * اگر team_id موجود بود نام تیم را می‌گیرد
     * در غیر اینصورت اگر player_id موجود بود نام بازیکن را می‌گیرد
     * اگر هیچکدام نبود 'استراحت' برمی‌گرداند
     *
     * @param array $row
     * @return string
     */
    public function getDisplayName(array $row): string
    {
        if (!empty($row['team_id']) && $row['team_id'] != null) {
            $teamPost = get_post($row['team_id']);
            if ($teamPost) {
                $teamName = get_post_meta($row['team_id'], 'team_name', true);
                if ($teamName) {
                    return esc_html($teamName);
                }
                return esc_html($teamPost->post_title);
            }
        } elseif (!empty($row['player_id'])) {
            $player_id = get_post_meta($row['player_id'], "user_id", true);
            $player = get_userdata($player_id);
            if ($player) {
                return esc_html($player->display_name);
            }
        }
        return 'استراحت';
    }


    /*
    * array $data [
    * winners_tabel =>[
    *    round_1 => [user_ids,rest,team_ids] this count must be power of tow
    *      round_2 => [user_ids,rest,team_ids] this count must be power of tow
   *           round_3 => [user_ids,rest,team_ids] this count must be power of tow
    * ]
    * losers_tabel =>[
    *    round_1 => [user_ids,rest,team_ids] this count must be power of tow
    *      round_2 => [user_ids,rest,team_ids] this count must be power of tow
*           round_3 => [user_ids,rest,team_ids] this count must be power of tow
    * ]
    * .....
    * type_of_match :single, duble , team
    *
    * ]
    */
    public function create_elimination_table($data, $type_of_match = "single")
    {
        $winner_round_count = count($data["winners_tabel"]);

        $connectorStyles = [
            1 => ['odd' => ['top' => 25, 'height' => 40], 'even' => ['top' => 9, 'height' => 17], 'right' => 244],
            2 => ['odd' => ['top' => 25, 'height' => 46], 'even' => ['top' => -22, 'height' => 48], 'right' => 244],
            3 => ['odd' => ['top' => 25, 'height' => 112], 'even' => ['top' => -92, 'height' => 116], 'right' => 244],
            4 => ['odd' => ['top' => 24, 'height' => 252], 'even' => ['top' => -235, 'height' => 259], 'right' => 244],
            5 => ['odd' => ['top' => 24, 'height' => 520], 'even' => ['top' => -526, 'height' => 553], 'right' => 244],
            6 => ['odd' => ['top' => 25, 'height' => 1095], 'even' => ['top' => -1069, 'height' => 1095], 'right' => 244],
            7 => ['odd' => ['top' => 25, 'height' => 2212], 'even' => ['top' => -2190, 'height' => 2214], 'right' => 244],
            8 => ['odd' => ['top' => 25, 'height' => 4400], 'even' => ['top' => -4442, 'height' => 4465], 'right' => 244],
            9 => ['odd' => ['top' => 0, 'height' => 0], 'even' => ['top' => 0, 'height' => 0], 'right' => 244],
        ];
        ?>
        <link rel="stylesheet" href="<?= AS_DIR_VIEW_URL ?>dist/css/elimination_table.css">
        <?php

        if ($type_of_match == "duble") {
            echo "<h2> جدول برنده ها </h2>";
        }
        echo '<div class="bracket" style="overflow-y:hidden;">';
        $indexwinners = 1;
        foreach ($data["winners_tabel"] as $round) {
            $is_last = ($winner_round_count == $indexwinners);
            $last_lable = $is_last ? " last " : " ";
            $last_match_lable = $is_last ? " lastmatch " : " ";

            ?>
            <div class="round round-<?= $indexwinners ?> <?= $last_lable ?>">
                <?php
                $playerscount = count($round);
                $i = 1;
                foreach ($round as $player_name) {
                    $pos = ($i % 2 == 0) ? 'even' : 'odd';
                    $connector = $this->getConnectorStyle($indexwinners, $pos, $connectorStyles);
                    $top = $connector['top'];
                    $height = $connector['height'];
                    $right = $connector['right'];
                    $set_hide_style = "" ;
                    if($player_name == "استراحت" OR $player_name == "rest") {
                        $set_hide_style = "border:transparent ; background:transparent ; color: transparent" ;
                    }
                    ?>
                    <div class="match-group" style="position: relative;">
                        <?php $status = $data['winners_final']['round_' . $indexwinners][$player_name]['status'] ?? ''; ?>
                        <div class="match <?= $last_match_lable ?>" style=""><?= $player_name ?>
                            <?php  if ($last_match_lable == " "){ ?>  <div class="position-absolute
                        " style="left:-35px;z-index: 20;
                            <?php
                            if ($status == 'winner'){
                                echo 'background-color: #28A745;';
                                echo 'border: 1px solid #28A745;';
                            } elseif ($status == 'loser') {
                                echo 'background-color: #E84141;';
                                echo 'border: 1px solid #E84141;';
                            } else {
                                echo 'background-color: #FFA940;';
                                echo 'border: 1px solid #FFA940;';
                            }
                            ?>
                                    position: absolute;
                                    color: white; /* White text for contrast */
                                    border-radius: 50%; /* Makes it a perfect circle */
                                    width: 24px; /* Adjust size as needed */
                                    height: 24px; /* Adjust size as needed */
                                    display: flex; /* For centering the number */
                                    justify-content: center; /* Center horizontally */
                                    align-items: center; /* Center vertically */
                                    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; /* Modern, clean font */
                                    font-size: 14px;
                                    font-weight: bold;
                                    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2); /* Subtle shadow for depth */

                                    "><?php echo $data['winners_final']['round_' . $indexwinners][$player_name]['wins'] ?? 0 ?></div> <?php } ?>
                        </div>

                        <?php if ($top != 0 && $height != 0 && !$is_last) { ?>
                            <div class="connector-vertical"
                                 style="top: <?= $top ?>px; height: <?= $height ?>px; right: <?= $right ?>px;"></div>
                        <?php } ?>

                    </div>

                    <?php
                    $i++;
                }
                ?>


            </div>
            <?php

            $indexwinners++;
        }
        echo '</div>';
        if ($type_of_match == "duble") {
            echo "<h2> جدول بازنده ها </h2>";
            foreach ($data["losers_tabel"] as $round) {

            }
        }

    }

    public function create_elimination_table_new($data, $type_of_match = "single")
    {
        $winner_round_count = count($data["winners_tabel"]);

        $connectorStyles = [
            1 => ['odd' => ['top' => 25, 'height' => 40], 'even' => ['top' => 9, 'height' => 17], 'right' => 244],
            2 => ['odd' => ['top' => 25, 'height' => 46], 'even' => ['top' => -22, 'height' => 48], 'right' => 244],
            3 => ['odd' => ['top' => 25, 'height' => 112], 'even' => ['top' => -92, 'height' => 116], 'right' => 244],
            4 => ['odd' => ['top' => 24, 'height' => 252], 'even' => ['top' => -235, 'height' => 259], 'right' => 244],
            5 => ['odd' => ['top' => 24, 'height' => 520], 'even' => ['top' => -526, 'height' => 553], 'right' => 244],
            6 => ['odd' => ['top' => 25, 'height' => 1095], 'even' => ['top' => -1069, 'height' => 1095], 'right' => 244],
            7 => ['odd' => ['top' => 25, 'height' => 2212], 'even' => ['top' => -2190, 'height' => 2214], 'right' => 244],
            8 => ['odd' => ['top' => 25, 'height' => 4400], 'even' => ['top' => -4442, 'height' => 4465], 'right' => 244],
            9 => ['odd' => ['top' => 0, 'height' => 0], 'even' => ['top' => 0, 'height' => 0], 'right' => 244],
        ];
        ?>
        <link rel="stylesheet" href="<?= AS_DIR_VIEW_URL ?>dist/css/elimination_table.css">
        <style>
            .match::before {
                background: #fff !important;
            }
            .lastmatch::before
            {
                display: none;
            }
        </style>
        <?php

        if ($type_of_match == "duble") {
            echo "<h2> جدول برنده ها </h2>";
        }
        echo '<div class="bracket" style="overflow-y:hidden;">';
        $indexwinners = 1;
        foreach ($data["winners_tabel"] as $round) {
            $is_last = ($winner_round_count == $indexwinners);
            $last_lable = $is_last ? " last " : " ";
            $last_match_lable = $is_last ? " lastmatch " : " ";

            ?>
            <div class="round round-<?= $indexwinners ?> <?= $last_lable ?>">
                <?php
                $playerscount = count($round);
                $i = 1;
                foreach ($round as $player_name) {
                    $exist = false;
                    if ($player_name != 'نامشخص' && $player_name != 'rest' && $player_name != 'استراحت' && $last_lable === ' ' ) {
                        $exist = in_array($player_name,$data['winners_tabel']['round_' . ($indexwinners+1)]);
                    }
                    $pos = ($i % 2 == 0) ? 'even' : 'odd';
                    $connector = $this->getConnectorStyle($indexwinners, $pos, $connectorStyles);
                    $top = $connector['top'];
                    $height = $connector['height'];
                    $right = $connector['right'];
                    $bg = ($exist) ? '!bg-[#ca0000]' : '!bg-black';
                    $border = ($exist) ? '!border-[#ca0000]' : '!border-white';
                    if ($exist)
                    { ?>
                        <style>
                            .match-1::before {
                                background: #ca0000 !important;
                            }
                            .match-1{
                                border: 1px solid #ca0000 !important;
                            }
                        </style>
                    <?php }
                    $set_hide_style = "" ;
                    if($player_name == "استراحت" OR $player_name == "rest") {
                        $set_hide_style = "border:white ; background:black ; color: transparent" ;
                    }
                    ?>
                    <div class="match-group" style="position: relative;">
                        <?php
                        $winner_round_result = $data['winners_final']['round_' . $indexwinners] ?? [];
                        $winner_player_result = is_array($winner_round_result)
                            ? ($winner_round_result[$player_name] ?? [])
                            : [];
                        $status = is_array($winner_player_result) ? ($winner_player_result['status'] ?? '') : '';
                        $wins = is_array($winner_player_result) ? ($winner_player_result['wins'] ?? 0) : 0;
                    $is_final_winner = $is_last && $status === 'winner';
                    if ($is_final_winner) {
                        $exist = true;
                        $bg = '!bg-[#ca0000]';
                        $border = '!border-[#ca0000]';
                    }
                        ?>
<div  class="match match-<?= $exist ?> <?= $border ?> <?= $last_match_lable ?> <?= $bg ?> <?= ($player_name === 'استراحت' || $player_name === 'rest') ? 'bye-marker' : '' ?>  !text-white" style="">
                            <span class="p-2" style="max-width: 100%;
                            overflow: hidden;
                            white-space: nowrap;
                            text-overflow: ellipsis;" title="<?= $player_name ?>"><?= $player_name ?></span>
                            <?php  if ($player_name !== 'استراحت' && $player_name !== 'rest' && $player_name !== 'نامشخص' && $player_name !== '') { ?>  <div class="position-absolute
                        " style="left:-35px;z-index: 20;
                            <?php
                            if ($status == 'winner'){
                                echo 'background-color: #28A745;';
                                echo 'border: 1px solid #28A745;';
                            } elseif ($status == 'loser') {
                                echo 'background-color: #ca0000;';
                                echo 'border: 1px solid #ca0000;';
                            } else {
                                echo 'background-color: #FFA940;';
                                echo 'border: 1px solid #FFA940;';
                            }
                            ?>
                                    position: absolute;
                                    color: white;
                                    border-radius: 50%;
                                    width: 24px;
                                    height: 24px;
                                    display: flex;
                                    justify-content: center;
                                    align-items: center;
                                    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                                    font-size: 14px;
                                    font-weight: bold;
                                    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);

                                    "><?php echo $wins ?></div> <?php } ?>
                        </div>

                        <?php if ($top != 0 && $height != 0 && !$is_last) {
                            $bg = ($exist) ? '!bg-[#ca0000]' : '!bg-white';
                            ?>
                            <div class="connector-vertical <?= $bg ?>"
                                 style="top: <?= $top ?>px; height: <?= $height ?>px; right: <?= $right ?>px;"></div>
                        <?php } ?>

                    </div>

                    <?php
                    $i++;
                }
                ?>


            </div>
            <?php

            $indexwinners++;
        }
        echo '</div>';
        if ($type_of_match == "duble") {
            echo "<h2> جدول بازنده ها </h2>";
            foreach ($data["losers_tabel"] as $round) {

            }
        }

    }

    public function create_elimination_loser_table($data, $type_of_match = "single")
    {


        $winner_round_count = count($data["losers_tabel"]);

        $connectorStyles = [
            1 => ['odd' => ['top' => 25, 'height' => 40], 'even' => ['top' => 9, 'height' => 17], 'right' => 244],
            2 => ['odd' => ['top' => 25, 'height' => 46], 'even' => ['top' => -22, 'height' => 48], 'right' => 244],
            3 => ['odd' => ['top' => 25, 'height' => 112], 'even' => ['top' => -92, 'height' => 116], 'right' => 244],
            4 => ['odd' => ['top' => 24, 'height' => 252], 'even' => ['top' => -235, 'height' => 259], 'right' => 244],
            5 => ['odd' => ['top' => 24, 'height' => 520], 'even' => ['top' => -526, 'height' => 553], 'right' => 244],
            6 => ['odd' => ['top' => 25, 'height' => 1095], 'even' => ['top' => -1069, 'height' => 1095], 'right' => 244],
            7 => ['odd' => ['top' => 25, 'height' => 2212], 'even' => ['top' => -2190, 'height' => 2214], 'right' => 244],
            8 => ['odd' => ['top' => 25, 'height' => 4400], 'even' => ['top' => -4442, 'height' => 4465], 'right' => 244],
            9 => ['odd' => ['top' => 0, 'height' => 0], 'even' => ['top' => 0, 'height' => 0], 'right' => 244],
        ];
        ?>
        <link rel="stylesheet" href="<?= AS_DIR_VIEW_URL ?>dist/css/elimination_table.css">
        <?php
        echo '<div class="bracket">';
        $indexwinners = 1;
        foreach ($data["losers_tabel"] as $round) {
            $is_last = ($winner_round_count == $indexwinners);
            $last_lable = $is_last ? " last " : " ";
            $last_match_lable = $is_last ? " lastmatch " : " ";

            ?>
            <div class="round round-<?= $indexwinners ?> <?= $last_lable ?>">
                <?php
                $playerscount = count($round);
                $i = 1;
                foreach ($round as $player_name) {

                    $pos = ($i % 2 == 0) ? 'even' : 'odd';
                    $connector = $this->getConnectorStyle($indexwinners, $pos, $connectorStyles);
                    $top = $connector['top'];
                    $height = $connector['height'];
                    $right = $connector['right'];
                    $set_hide_style = "" ;
                    if($player_name == "استراحت" OR $player_name == "rest") {
                        $set_hide_style = "border:transparent ; background:transparent ; color: transparent" ;
                    }
                    ?>
                    <div class="match-group" style="position: relative;">
                        <?php $status = $data['losers_final']['round_' . $indexwinners][$player_name]['status'] ?? ''; ?>
                        <div class="match <?= $last_match_lable ?>" style=""><span class="p-2" style="max-width: 100%;
                            overflow: hidden;
                            white-space: nowrap;
                            text-overflow: ellipsis;" title="<?= $player_name ?>"><?= $player_name ?></span> <?php  if ($last_match_lable == " "){ ?>  <div class="position-absolute
                        " style="left:-35px;z-index: 20;
                            <?php
                            if ($status == 'winner'){
                                echo 'background-color: #28A745;';
                                echo 'border: 1px solid #28A745;';
                            } elseif ($status == 'loser') {
                                echo 'background-color: #E84141;';
                                echo 'border: 1px solid #E84141;';
                            } else {
                                echo 'background-color: #FFA940;';
                                echo 'border: 1px solid #FFA940;';
                            }
                            ?>

                                    position: absolute;
                                    color: white;
                                    border-radius: 50%;
                                    width: 24px;
                                    height: 24px;
                                    display: flex;
                                    justify-content: center;
                                    align-items: center;
                                    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                                    font-size: 14px;
                                    font-weight: bold;
                                    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
                                    "><?php echo $data['losers_final']['round_' . $indexwinners][$player_name]['wins'] ?? 0 ?></div> <?php } ?> </div>
                        <?php if ($top != 0 && $height != 0 && !$is_last) { ?>
                            <div class="connector-vertical"
                                 style="top: <?= $top ?>px; height: <?= $height ?>px; right: <?= $right ?>px;"></div>
                        <?php } ?>

                    </div>

                    <?php
                    $i++;
                }
                ?>


            </div>
            <?php

            $indexwinners++;
        }
        echo '</div>';

    }

    public function create_elimination_loser_table_new($data, $type_of_match = "single")
    {
        if ($type_of_match === 'duble') {
            $data = $this->prepareLoserBracketForPublic($data);
        }

        if (empty($data['losers_tabel']) || !is_array($data['losers_tabel'])) {
            return;
        }

        $winner_round_count = count($data["losers_tabel"]);
        $loser_bracket_margin_top = $this->getLoserBracketMarginTop($data);

        $connectorStyles = [
            1 => ['odd' => ['top' => 25, 'height' => 40], 'even' => ['top' => 9, 'height' => 17], 'right' => 244],
            2 => ['odd' => ['top' => 25, 'height' => 46], 'even' => ['top' => -22, 'height' => 48], 'right' => 244],
            3 => ['odd' => ['top' => 25, 'height' => 112], 'even' => ['top' => -92, 'height' => 116], 'right' => 244],
            4 => ['odd' => ['top' => 24, 'height' => 252], 'even' => ['top' => -235, 'height' => 259], 'right' => 244],
            5 => ['odd' => ['top' => 24, 'height' => 520], 'even' => ['top' => -526, 'height' => 553], 'right' => 244],
            6 => ['odd' => ['top' => 25, 'height' => 1095], 'even' => ['top' => -1069, 'height' => 1095], 'right' => 244],
            7 => ['odd' => ['top' => 25, 'height' => 2212], 'even' => ['top' => -2190, 'height' => 2214], 'right' => 244],
            8 => ['odd' => ['top' => 25, 'height' => 4400], 'even' => ['top' => -4442, 'height' => 4465], 'right' => 244],
            9 => ['odd' => ['top' => 0, 'height' => 0], 'even' => ['top' => 0, 'height' => 0], 'right' => 244],
        ];
        ?>
        <link rel="stylesheet" href="<?= AS_DIR_VIEW_URL ?>dist/css/elimination_table.css">
        <style>
            .match::before {
                background: #fff !important;
            }
            .lastmatch::before
            {
                display: none;
            }
            /* فقط فاصله‌ی راند نهایی براکت بازنده در نمایش عمومی. */
            .bracket-losers-final-spacing .round.last .match {
                margin-bottom: 20px !important;
            }
        </style>
        <?php
        echo '<div class="bracket bracket-losers bracket-losers-final-spacing" style="margin-top: ' . $loser_bracket_margin_top . 'px;">';
        $indexwinners = 1;
        foreach ($data["losers_tabel"] as $round) {

            $is_last = ($winner_round_count == $indexwinners);
            $last_lable = $is_last ? " last " : " ";
            $last_match_lable = $is_last ? " lastmatch " : " ";

            ?>
            <div class="round round-<?= $indexwinners ?> <?= $last_lable ?>">
                <?php
                $playerscount = count($round);
                $i = 1;
                foreach ($round as $player_name) {
                    $exist = false;
                    if ($player_name != 'نامشخص' && $player_name != 'rest' && $player_name != 'استراحت' && $last_lable === ' ' ) {
                        $next_round = $data['losers_tabel']['round_' . ($indexwinners + 1)] ?? [];
                        $exist = is_array($next_round) && in_array($player_name, $next_round, true);
                    }
                    $bg = ($exist) ? '!bg-[#ca0000]' : '!bg-black';
                    $border = ($exist) ? '!border-[#ca0000]' : '!border-white';
                    $pos = ($i % 2 == 0) ? 'even' : 'odd';
                    $connector = $this->getConnectorStyle($indexwinners, $pos, $connectorStyles);
                    $top = $connector['top'];
                    $height = $connector['height'];
                    $right = $connector['right'];
                    $set_hide_style = "" ;
                    if ($exist)
                    { ?>
                        <style>
                            .match-1::before {
                                background: #ca0000 !important;
                            }
                        </style>
                    <?php }
                    if($player_name == "استراحت" OR $player_name == "rest") {
                        $set_hide_style = "border:transparent ; background:transparent ; color: transparent" ;
                    }
                    ?>
                    <div class="match-group " style="position: relative;">
                        <?php
                        $loser_round_result = $data['losers_final']['round_' . $indexwinners] ?? [];
                        $player_result = is_array($loser_round_result)
                            ? ($loser_round_result[$player_name] ?? [])
                            : [];
                        $status = is_array($player_result) ? ($player_result['status'] ?? '') : '';
                        $wins = is_array($player_result) ? ($player_result['wins'] ?? 0) : 0;
                        $is_final_winner = $is_last && $status === 'winner';
                        if ($is_final_winner) {
                            $exist = true;
                            $bg = '!bg-[#ca0000]';
                            $border = '!border-[#ca0000]';
                        }
                        // در آخرین راند، آخرین جایگاه مربوط به بازیکنی است که
                        // از براکت برنده‌ها وارد براکت بازنده‌ها شده است.
                        // فاصله باید بر اساس جایگاه باشد، نه نام بازیکن.
                        $player_spacing_style = ($is_last && $i === $playerscount)
                            ? 'margin-top: 105px;'
                            : '';
                        ?>
<div class="match match-<?= $exist ?> <?= $border ?> <?= $last_match_lable ?> <?= $bg ?> <?= ($player_name === 'استراحت' || $player_name === 'rest') ? 'bye-marker' : '' ?>" style="<?= $player_spacing_style ?>"><?= $player_name ?> <?php if ($player_name !== 'استراحت' && $player_name !== 'rest' && $player_name !== 'نامشخص' && $player_name !== '') { ?>  <div class="position-absolute
                        " style="left:-35px;z-index: 20;
                            <?php
                            if ($status == 'winner'){
                                echo 'background-color: #28A745;';
                                echo 'border: 1px solid #28A745;';
                            } elseif ($status == 'loser') {
                                echo 'background-color: #ca0000;';
                                echo 'border: 1px solid #ca0000;';
                            } else {
                                echo 'background-color: #FFA940;';
                                echo 'border: 1px solid #FFA940;';
                            }
                            ?>

                                    position: absolute;
                                    color: white;
                                    border-radius: 50%;
                                    width: 24px;
                                    height: 24px;
                                    display: flex;
                                    justify-content: center;
                                    align-items: center;
                                    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                                    font-size: 14px;
                                    font-weight: bold;
                                    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);

                                    "><?php echo $wins ?></div> <?php } ?> </div>
                        <?php if ($top != 0 && $height != 0 && !$is_last) {
                            $bg = ($exist) ? '!bg-[#ca0000]' : '!bg-white';
                            ?>
                            <div class="connector-vertical <?= $bg ?>"
                                 style="top: <?= $top ?>px; height: <?= $height ?>px; right: <?= $right ?>px;"></div>
                        <?php } ?>

                    </div>

                    <?php
                    $i++;
                }
                ?>


            </div>
            <?php

            $indexwinners++;
        }
        echo '</div>';

    }

    /**
     * آماده‌سازی صرفاً نمایشی براکت بازنده‌ی دوحذفی در صفحات عمومی.
     * راندهای بدون جفت بازیکن واقعی حذف و راندهای باقی‌مانده دوباره شماره‌گذاری می‌شوند.
     */
    private function prepareLoserBracketForPublic(array $data): array
    {
        $rounds = $data['losers_tabel'] ?? [];
        if (!is_array($rounds)) {
            return $data;
        }

        $isPlaceholder = static function ($value): bool {
            $value = trim((string) $value);
            return $value === '' || in_array(mb_strtolower($value), [
                'استراحت', 'rest', 'نامشخص', 'unknown', '-'
            ], true);
        };

        $visibleRounds = [];
        $visibleFinal = [];
        $resultsByPlayer = [];
        foreach (($data['losers_final'] ?? []) as $resultRound) {
            if (!is_array($resultRound)) {
                continue;
            }
            foreach ($resultRound as $resultPlayer => $resultData) {
                if (is_array($resultData)) {
                    $resultsByPlayer[trim((string) $resultPlayer)] = $resultData;
                }
            }
        }
        $visibleRoundNumber = 1;

        foreach ($rounds as $sourceRoundKey => $slots) {
            if (!is_array($slots)) {
                continue;
            }

            $sourceRoundNumber = (int) str_replace('round_', '', (string) $sourceRoundKey);

            $visibleSlots = [];
            $slotCount = count($slots);
            for ($index = 0; $index < $slotCount; $index += 2) {
                $playerOne = $slots[$index] ?? '';
                $playerTwo = $slots[$index + 1] ?? '';
                if ($isPlaceholder($playerOne) || $isPlaceholder($playerTwo)) {
                    continue;
                }
                $visibleSlots[] = $playerOne;
                $visibleSlots[] = $playerTwo;
            }

            if (empty($visibleSlots)) {
                // فقط راندهای ۱ و ۲ بدون بازی واقعی حذف می‌شوند.
                // در راندهای بعدی، بازیکن باقی‌مانده باید برای نمایش مسیر براکت حفظ شود.
                if ($sourceRoundNumber <= 2) {
                    continue;
                }

                foreach ($slots as $slot) {
                    if (!$isPlaceholder($slot)) {
                        $visibleSlots[] = $slot;
                    }
                }
                if (empty($visibleSlots)) {
                    continue;
                }
            }

            $visibleRoundKey = 'round_' . $visibleRoundNumber;
            $visibleRounds[$visibleRoundKey] = $visibleSlots;
            $visibleFinal[$visibleRoundKey] = $data['losers_final'][$sourceRoundKey] ?? [];
            foreach ($visibleSlots as $visiblePlayer) {
                $visiblePlayerKey = trim((string) $visiblePlayer);
                if (!isset($visibleFinal[$visibleRoundKey][$visiblePlayerKey])
                    && isset($resultsByPlayer[$visiblePlayerKey])) {
                    $visibleFinal[$visibleRoundKey][$visiblePlayerKey] = $resultsByPlayer[$visiblePlayerKey];
                }
            }
            $visibleRoundNumber++;
        }

        $data['losers_tabel'] = $visibleRounds;
        $data['losers_final'] = $visibleFinal;
        return $data;
    }

    /**
     * فاصله‌ی عمودی براکت بازنده‌ها در صفحه‌ی سینگل‌مچ را بر اساس تعداد
     * راندهای براکت برنده‌ها تنظیم می‌کند؛ این فقط روی نمایش اثر دارد.
     */
    private function getLoserBracketMarginTop(array $data): int
    {
        $winner_round_count = isset($data['winners_tabel']) && is_array($data['winners_tabel'])
            ? count($data['winners_tabel'])
            : 0;

        return [
            1 => -70,
            2 => -120,
            3 => -120,
            4 => -200,
        ][$winner_round_count] ?? 0;
    }

    /**
     * بازگرداندن استایل اتصال بدون شکست UI برای تعداد راندهای بیشتر از ۹.
     * مقادیر موجود برای راندهای فعلی حفظ می‌شوند و فقط راندهای جدید fallback دارند.
     */
    private function getConnectorStyle(int $round, string $parity, array $styles): array
    {
        if (isset($styles[$round][$parity])) {
            return [
                'top' => (int) $styles[$round][$parity]['top'],
                'height' => (int) $styles[$round][$parity]['height'],
                'right' => (int) ($styles[$round]['right'] ?? 244),
            ];
        }

        $scale = 2 ** max(0, $round - 1);
        return [
            'top' => $parity === 'odd' ? 25 : 9 - (int) (35 * $scale),
            'height' => 40 * $scale,
            'right' => 244,
        ];
    }
}
