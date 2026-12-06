<?php

namespace App\controller;

use App\inc\OrgEliminationTableHelper;
use App\model\mo_match;
use App\model\user;

class org_elimination_table extends dashboard
{
    public $helper;
    public $model_match;
    public $type;

    public function __construct()
    {
        parent::__construct() ;
        $this->model_match = new mo_match() ;
        $this->user        = user::get_instance();
        $this->helper      = new OrgEliminationTableHelper($this->notice);
    }

    public function index()
    {

        // The round-one form posts back to the organizer table route. Route
        // double-elimination submissions through the new fixed graph before
        // the legacy controller handles the display/other tournament types.
        if (empty($this->inputs['game_id']) && isset($this->inputs['save_round1'])) {
            $postedMatchId = (int) ($this->inputs['match_id'] ?? 0);
            $postedMatchType = $postedMatchId > 0
                ? $this->model_match->get_match_table_type($postedMatchId)
                : '';

            if ($postedMatchType === 'doubleElimination') {
                $this->index_create_table();
                return;
            }
        }

        // درخواست صفحه برگزارکننده (از جمله start_match) باید چرخه ساخت
        // راند اول و جدول را اجرا کند؛ Handlerهای جدید مخصوص یک game_id
        // و ثبت/نمایش فریم هستند.
        if (empty($this->inputs['game_id'])) {
            $legacy = new org_elimination_table_old();
            // The legacy organizer flow still owns the round-1 form. Preserve
            // the sanitized request values when delegating to it.
            $legacy->inputs = $this->inputs;
            $legacy->user = $this->user;
            $legacy->notice = $this->notice;
            $legacy->index();
            return;
        }

        $matchId = $this->inputs["match_id"] ;
        if ($matchId <= 0) {
            $this->notice->set_notice('no_match_id', 'شناسه مسابقه معتبر نیست.', 'error');
        }


        $type = $this->model_match->get_match_table_type($matchId);
        $this->type = $type;
        $handler = $this->helper->resolve_handler($type,$this->inputs);
        $handler->handle();
    }

    public function index_create_table()
    {
        $matchId = (int) ($this->inputs['match_id'] ?? 0);
        $matchType = $matchId > 0
            ? $this->model_match->get_match_table_type($matchId)
            : '';

        // The new double-elimination graph must own round-one creation. The
        // legacy form is still retained for knockout and league flows.
        if ($matchType === 'doubleElimination') {
            $this->helper->inputs = $this->inputs;
            $this->helper->user = $this->user;
            $this->helper->notice = $this->notice;
            $this->helper->handel_create_table_koncout($matchId, $matchType, 'winner');
            return;
        }

        $legacy = new org_elimination_table_old();
        // Keep match_id, POSTed round1_teams and save_round1 available to the
        // legacy form handler.
        $legacy->inputs = $this->inputs;
        $legacy->user = $this->user;
        $legacy->notice = $this->notice;
        $legacy->index_create_table();
    }

    public function getEliminationData($matchId)
    {

        if ($matchId <= 0) {
            $this->notice->set_notice('no_match_id', 'شناسه مسابقه معتبر نیست.', 'error');
        }

        $type = $this->model_match->get_match_table_type($matchId);

        $handler = $this->helper->resolve_handler($type,$this->inputs);
        return $handler->getEliminationData($matchId,$type);
    }

    /**
     * فقط برای رندر UI: بازی‌هایی که یکی از دو جایگاهشان استراحت است حذف می‌شوند.
     * داده‌ی اصلی جدول و دیتابیس به این فیلتر دست‌کاری نمی‌شود.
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

                // هر دو خانه‌ی متوالی یک بازی هستند؛ اگر یکی استراحت بود، هر دو حذف می‌شوند.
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

    /**
     * بازنویسی تابع create_elimination_table برای نمایش نام‌ها به جای شناسه‌ها
     *
     * @param array $data
     * @param string $type_of_match
     * @return void
     */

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
                    $top = $connectorStyles[$indexwinners][$pos]['top'];
                    $height = $connectorStyles[$indexwinners][$pos]['height'];
                    $right = $connectorStyles[$indexwinners]['right'];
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
//        echo '<div class="bracket" style="margin-top: ' . $margin_top . '">';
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
                    $top = $connectorStyles[$indexwinners][$pos]['top'];
                    $height = $connectorStyles[$indexwinners][$pos]['height'];
                    $right = $connectorStyles[$indexwinners]['right'];
                    $set_hide_style = "" ;
                    if($player_name == "استراحت" OR $player_name == "rest") {
                        $set_hide_style = "border:transparent ; background:transparent ; color: transparent" ;
                    }
                    ?>
                    <div class="match-group" style="position: relative;">
                        <?php $status = $data['losers_final']['round_' . $indexwinners][$player_name]['status'] ?? ''; ?>
                        <div class="match <?= $last_match_lable ?>" style=""><?= $player_name ?> <?php  if ($last_match_lable == " "){ ?>  <div class="position-absolute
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
}
