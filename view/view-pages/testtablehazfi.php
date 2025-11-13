
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL ?>dist/css/elimination_table.css">

<div class="bracket">
    <!-- راند اول: 8 مسابقه -->
    <div class="round round-1">
        <?php
        for ($i = 1; $i <= 256; $i++) {
            ?>
            <div class="match-group" style="position: relative;">
                <div class="match"><?= $i ?> تیم یک </div>
                <?php
                if ($i % 2 == 0) {
                    ?>
                    <div class="connector-vertical" style="top: 9px; height: 17px; right: 244px;"></div>
                    <?php
                }else {
                    ?>
                    <div class="connector-vertical" style="top: 25px; height: 40px; right: 244px;"></div>
                    <?php
                }
                ?>

            </div>

            <?php
        }
        ?>


    </div>

    <!-- راند دوم: 4 مسابقه - بین مسابقات راند اول -->
    <div class="round round-2">
        <?php
        for ($i = 1; $i <= 128; $i++) {
            ?>

            <div class="match-group" style="position: relative;">
                <div class="match"> <?= $i ?> برنده بازی</div>
                <?php
                if ($i % 2 == 0) {
                    ?>
                    <div class="connector-vertical" style="top: -22px; height: 48px; right: 244px;"></div>
                    <?php
                }else {
                    ?>
                    <div class="connector-vertical" style="right: 244px;top: 25px;height: 46px;"></div>
                    <?php
                }
                ?>
            </div>
            <?php
        }
        ?>



    </div>

    <!-- راند سوم: 2 مسابقه - بین مسابقات راند دوم -->
    <div class="round round-3">
        <?php
        for ($i = 1; $i <= 64; $i++) {
            ?>
            <div class="match-group" style="position: relative;">
                <div class="match"> <?= $i ?> برنده بازی</div>
                <?php
                if ($i % 2 == 0) {
                    ?>
                    <div class="connector-vertical" style="top: -92px; height: 116px; right: 244px;"></div>
                    <?php
                }else {
                    ?>
                    <div class="connector-vertical" style="right: 244px;top: 25px;height: 112px;"></div>
                    <?php
                }
                ?>


            </div>
            <?php
        }
        ?>


    </div>

    <!-- فینال -->
    <div class="round round-4">
        <?php
        for ($i = 1; $i <= 32; $i++) {
            ?>
            <div class="match-group" style="position: relative;">
                <div class="match"><?= $i ?> برنده بازی</div>
                <?php
                if ($i % 2 == 0) {
                    ?>
                    <div class="connector-vertical" style="top: -235px; height: 259px; right: 244px;"></div>
                    <?php
                }else {
                    ?>
                    <div class="connector-vertical" style="right: 244px;top: 24px;height: 252px;"></div>
                    <?php
                }
                ?>


            </div>
            <?php
        }
        ?>
    </div>


    <div class="round round-5">
        <?php
        for ($i = 1; $i <= 16; $i++) {
            ?>
            <div class="match-group" style="position: relative;">
                <div class="match"><?= $i ?> برنده بازی</div>
                <?php
                if ($i % 2 == 0) {
                    ?>
                    <div class="connector-vertical" style="top: -526px; height: 553px; right: 244px;"></div>
                    <?php
                }else {
                    ?>
                    <div class="connector-vertical" style="right: 244px;top: 24px;height: 520px;"></div>
                    <?php
                }
                ?>


            </div>
            <?php
        }
        ?>
    </div>

    <div class="round round-6">
        <?php
        for ($i = 1; $i <= 8; $i++) {
            ?>
            <div class="match-group" style="position: relative;">
                <div class="match"><?= $i ?> برنده6 بازی</div>
                <?php
                if ($i % 2 == 0) {
                    ?>
                    <div class="connector-vertical" style="top: -1069px; height: 1095px; right: 244px;"></div>
                    <?php
                }else {
                    ?>
                    <div class="connector-vertical" style="right: 244px;top: 25px;height: 1095px;"></div>
                    <?php
                }
                ?>


            </div>
            <?php
        }
        ?>
    </div>

    <div class="round round-7">
        <?php
        for ($i = 1; $i <= 4; $i++) {
            ?>
            <div class="match-group" style="position: relative;">
                <div class="match"><?= $i ?> برنده7 بازی</div>
                <?php
                if ($i % 2 == 0) {
                    ?>
                    <div class="connector-vertical" style="top: -2190px;height: 2214px;right: 244px;"></div>
                    <?php
                }else {
                    ?>
                    <div class="connector-vertical" style="right: 244px;top: 25px;height: 2212px;"></div>
                    <?php
                }
                ?>


            </div>
            <?php
        }
        ?>
    </div>

    <div class="round round-8">
        <?php
        for ($i = 1; $i <= 2; $i++) {
            ?>
            <div class="match-group" style="position: relative;">
                <div class="match"><?= $i ?> برنده بازی</div>
                <?php
                if ($i % 2 == 0) {
                    ?>
                    <div class="connector-vertical" style="top: -4442px;height: 4465px;right: 244px;"></div>
                    <?php
                }else {
                    ?>
                    <div class="connector-vertical" style="right: 244px;top: 25px;height: 4400px;"></div>
                    <?php
                }
                ?>


            </div>
            <?php
        }
        ?>
    </div>

    <div class="round round-9 last">
        <?php
        for ($i = 1; $i <= 1; $i++) {
            ?>
            <div class="match-group" style="position: relative;">
                <div class="match lastmatch"><?= $i ?> برنده بازی</div>



            </div>
            <?php
        }
        ?>
    </div>
</div>
