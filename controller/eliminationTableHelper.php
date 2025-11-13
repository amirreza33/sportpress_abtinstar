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

        return [
            "winners_tabel" => $winnersTable,
            "losers_tabel" => $losersTable  // خالی اگر single یا losers ساخته نشده
        ];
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
    protected function getDisplayName(array $row): string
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

    /**
     * بازنویسی تابع create_elimination_table برای نمایش نام‌ها به جای شناسه‌ها
     *
     * @param array $data
     * @param string $type_of_match
     * @return void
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
        echo ' <div class="bracket">';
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
                    $top = $connectorStyles[$indexwinners][$pos]['top'];
                    $height = $connectorStyles[$indexwinners][$pos]['height'];
                    $right = $connectorStyles[$indexwinners]['right'];
                    $set_hide_style = "";
                    if ($player_name == "استراحت" || $player_name == "rest") {
                        $set_hide_style = "border:transparent ; background:transparent ; color: transparent";
                    }
                    ?>
                    <div class="match-group" style="position: relative;">
                        <div class="match <?= $last_match_lable ?>" style=""><?= $player_name ?> </div>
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

        echo ' <div class="bracket">';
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
                    $top = $connectorStyles[$indexwinners][$pos]['top'];
                    $height = $connectorStyles[$indexwinners][$pos]['height'];
                    $right = $connectorStyles[$indexwinners]['right'];
                    $set_hide_style = "";
                    if ($player_name == "استراحت" || $player_name == "rest") {
                        $set_hide_style = "border:transparent ; background:transparent ; color: transparent";
                    }
                    ?>
                    <div class="match-group" style="position: relative;">
                        <div class="match <?= $last_match_lable ?>" style=""><?= $player_name ?> </div>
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
}