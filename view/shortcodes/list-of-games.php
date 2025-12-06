

<?php
$data = array(
    // بخش سمت راست (Winners Bracket - 2 راند)
    'winners_tabel' => array(
        'round_1' => array(
            0 => 'گروه A',
            1 => 'گروه B',
            2 => 'گروه C',
            3 => 'گروه D' // نامگذاری مطابق با تصویرهای قبلی شما
        ),
        'round_2' => array( // مسابقات نیمه نهایی برندگان
            0 => 'گروه A', // برنده مسابقه A/B
            1 => 'گروه E', // برنده مسابقه C/D
        ),
        'round_3' => array( // مسابقات نیمه نهایی برندگان
            0 => 'گروه A', // برنده مسابقه A/B
        ),
    ),

);
$winner_round_count = count($data["winners_tabel"]);

$connectorStyles = [
1 => ['odd' => ['top' => 25, 'height' => 40], 'even' => ['top' => 9, 'height' => 17], 'right' => 244],
2 => ['odd' => ['top' => 25, 'height' => 46], 'even' => ['top' => -22, 'height' => 48], 'right' => 244],
3 => ['odd' => ['top' => -20, 'height' => 46], 'even' => ['top' => -20, 'height' => 17], 'right' => 244],
];
?>
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL ?>dist/css/elimination_table.css">
<?php


$height = (count($data['winners_tabel']['round_1']) * 3000)  . 'px';
echo '<div class="bracket " style=" overflow-y:hidden; height: ' . $height . ';">';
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
                <div class=" match <?= $last_match_lable ?>" style=""><?= $player_name ?>
                    <?php  if ($last_match_lable == " "){ ?>  <div class="position-absolute
                        " style="left:-35px;z-index: 20;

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

                            "></div> <?php } ?>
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
$indexwinners = 1;


$data = array(
    // بخش سمت راست (Winners Bracket - 2 راند)
    'winners_tabel' => array(
        'round_1' => array(
            0 => 'گروه A',
            1 => 'گروه B',
            2 => 'گروه C',
            3 => 'گروه D' // نامگذاری مطابق با تصویرهای قبلی شما
        ),
        'round_2' => array( // مسابقات نیمه نهایی برندگان
            0 => 'گروه A', // برنده مسابقه A/B
            1 => 'گروه E', // برنده مسابقه C/D
        ),

    ),

);
$winner_round_count = count($data["winners_tabel"]);
$connectorStyles = [
    1 => ['odd' => ['top' => 5, 'height' => 40], 'even' => ['top' => 9, 'height' => 17], 'right' => -25],
    2 => ['odd' => ['top' => 25, 'height' => 46], 'even' => ['top' => -22, 'height' => 48], 'right' => -25],
//    3 => ['odd' => ['top' => -20, 'height' => 46], 'even' => ['top' => -20, 'height' => 17], 'right' => 244],
];

//echo '<span class="">';
foreach ($data["winners_tabel"] as $round) {
    $is_last = ($winner_round_count == $indexwinners);
    $last_lable = $is_last ? " last " : " ";
    $last_match_lable = $is_last ? " lastmatch " : " ";

    ?>
    <div class="flex round round-<?= $indexwinners ?> <?= $last_lable ?>">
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
                <div class=" match <?= $last_match_lable ?>" style=""><?= $player_name ?>
                    <?php  if ($last_match_lable == " "){ ?>  <div class="position-absolute
                        " style="left:-35px;z-index: 20;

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

                            "></div> <?php } ?>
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
//echo '</span>';

echo '</div>';
?>




















<?php
$data = array(
    // بخش سمت راست (Winners Bracket - 2 راند)
    'winners_tabel' => array(
        'round_1' => array(
            0 => 'گروه A',
            1 => 'گروه B',
            2 => 'گروه C',
            3 => 'گروه D' // نامگذاری مطابق با تصویرهای قبلی شما
        ),
        'round_2' => array( // مسابقات نیمه نهایی برندگان
            0 => 'گروه A', // برنده مسابقه A/B
            1 => 'گروه E', // برنده مسابقه C/D
        ),
        'round_3' => array( // مسابقات نیمه نهایی برندگان
            0 => 'گروه A', // برنده مسابقه A/B
        ),

    ),

);

$winner_round_count = count($data["winners_tabel"]);

$connectorStyles = [
    1 => ['odd' => ['top' => 25, 'height' => 40], 'even' => ['top' => 9, 'height' => 17], 'right' => 244],
    2 => ['odd' => ['top' => 25, 'height' => 46], 'even' => ['top' => -22, 'height' => 48], 'right' => 244],
    3 => ['odd' => ['top' => -20, 'height' => 46], 'even' => ['top' => -20, 'height' => 17], 'right' => 244],
];
?>
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL ?>dist/css/elimination_table.css">
<?php


$height = (count($data['winners_tabel']['round_1']) * 3000)  . 'px';
echo '<div class="bracket " style=" overflow-y:hidden; height: ' . $height . ';">';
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
                <div class=" match <?= $last_match_lable ?>" style=""><?= $player_name ?>
                    <?php  if ($last_match_lable == " "){ ?>  <div class="position-absolute
                        " style="left:-35px;z-index: 20;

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

                            "></div> <?php } ?>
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
$connectorStyles = [
    1 => ['odd' => ['top' => 25, 'height' => 40], 'even' => ['top' => 9, 'height' => 17], 'right' => 244],
    2 => ['odd' => ['top' => 25, 'height' => 46], 'even' => ['top' => -22, 'height' => 48], 'right' => 244],
    3 => ['odd' => ['top' => -20, 'height' => 46], 'even' => ['top' => -20, 'height' => 17], 'right' => 244],
];
$indexwinners = 1;
$data = array(
    // بخش سمت راست (Winners Bracket - 2 راند)
    'winners_tabel' => array(
        'round_1' => array( // مسابقات نیمه نهایی برندگان
            0 => 'گروه A', // برنده مسابقه A/B
            1 => 'گروه E', // برنده مسابقه C/D
        ),
        'round_2' => array(
            0 => 'گروه A',
            1 => 'گروه B',
            2 => 'گروه C',
            3 => 'گروه D' // نامگذاری مطابق با تصویرهای قبلی شما
        ),
        'round_3' => array( // مسابقات نیمه نهایی برندگان
            0 => 'گروه A', // برنده مسابقه A/B
        ),
//        'round_4' => array( // مسابقات نیمه نهایی برندگان
//            0 => 'گروه A', // برنده مسابقه A/B
//            1 => 'گروه E', // برنده مسابقه C/D
//        ),
//        'round_5' => array(
//            0 => 'گروه A',
//            1 => 'گروه B',
//            2 => 'گروه C',
//            3 => 'گروه D' // نامگذاری مطابق با تصویرهای قبلی شما
//        ),
    ),

);

echo '</div>';
