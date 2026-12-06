<style>
    main {
        direction: ltr;
    }

    .details {
        margin: auto;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 30px;
    }

    .details h2 {
        margin-bottom: 10px;
        text-align: center;
    }

    .card {
        padding: 10px;
        background-color: transparent;
        border-radius: 15px;
    }

    .player-active {
        background-color: #FCB53B;
    }

    .player-detail {
        min-width: 150px;
        cursor: pointer;
    }

    .player-detail section {
        padding-top: 10px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .items {
        padding: 10px 0;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 16px;
    }

    .items button {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        font-weight: 800;
        cursor: pointer;
    }

    #item-red {
        background-color: red;
    }

    #item-yellow {
        background-color: yellow;
    }

    #item-green {
        background-color: green;
    }

    #item-brown {
        background-color: brown;
    }

    #item-blue {
        background-color: blue;
    }

    #item-pink {
        background-color: pink;
    }

    #item-black {
        background-color: black;
        color: white;
    }

    #item-foul {
        background-color: white;
        color: black;
    }
</style>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL ?>assets/css/custom/shot-clock.css">

<script src="<?= plugin_dir_url(__DIR__) . '../assets/js/sweetalert2@11.min.js' ?>"></script>
<script src="<?= plugin_dir_url(dirname(dirname(__FILE__))) . 'assets/js/alpine.min.js' ?>"></script>
<?php
$component = new \App\inc\Frontend\Components\Component();
$game_live_component = new \App\inc\Frontend\Components\GameLivePlayerComponent();

$game = [
        'frame_id' => 111,
        'selectedPlayerId' => 1,
        'lastScorerId' => 1,
        'players' => [
                ['id' => 1, 'name' => 'P1 Amir', 'score' => 0, 'break' => 0, 'highBreak' => 0],
                ['id' => 2, 'name' => 'P2 Sara', 'score' => 0, 'break' => 0, 'highBreak' => 0],
        ],
];

$game = $data["game"] ;
$game_id = get_post_meta($game['frame_id'],'game_id',true);
$json = json_encode($game, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP);
?>
<script>
    var ajaxurl = "<?php echo admin_url('admin-ajax.php'); ?>";
</script>
<script>
    if (window.Alpine) {
        Alpine.data('gameInstance', () => ({
            data: <?php echo $json; ?>,
            loading: false,
            scores: {
                red: 1,
                yellow: 2,
                yellowmin: -1,
                green: 3,
                brown: 4,
                blue: 5,
                pink: 6,
                black: 7
            },

            // کمک‌کننده: گرفتن بازیکن انتخاب‌شده
            get selectedPlayer() {
                return this.data.players.find(p => p.id === this.data.selectedPlayerId);
            },
            get notSelectedPlayer() {
                return this.data.players.find(p => p.id !== this.data.selectedPlayerId);
            },

            // کمک‌کننده: به‌روز کردن امتیاز بازیکن (pure update point)
            applyPointsToPlayer(playerId, points) {
                const players = this.data.players.map(p => ({...p}));
                const p = players.find(pl => pl.id === playerId);
                if (!p) return;

                if (playerId !== this.data.lastScorerId) {
                    players.forEach((p) => {
                        p.break = 0;
                    })
                }

                p.score += points;
                p.break += points;
                if (p.break > p.highBreak) p.highBreak = p.break;

                // ثبت اینکه آخرین امتیاز رو کدام بازیکن گرفت
                this.data.lastScorerId = playerId;

                this.data.players = players;
            },

            applyFoulPointsToPlayer(playerId, points) {
                const players = this.data.players.map(p => ({...p}));
                const p = players.find(pl => pl.id !== playerId);
                if (!p) return;

                players.forEach((pl) => {
                    pl.break = 0;
                })

                p.score += points;

                this.data.players = players;

                this.data.selectedPlayerId = p.id;
                this.data.lastScorerId = p.id;
            },

            // تابع اصلی که باید توسط دکمه‌ها صدا زده شود
            submitScore(itemKey) {
                if (itemKey === 'foul') {
                    this.isFoul = true;
                    // مودال انتخاب مقدار خطا (4 تا 7)
                    Swal.fire({
                        title: 'مقدار خطا را وارد کنید',
                        input: 'select',
                        inputOptions: {
                            4: '4',
                            5: '5',
                            6: '6',
                            7: '7'
                        },
                        inputPlaceholder: 'انتخاب کنید',
                        showCancelButton: true,
                        confirmButtonText: 'تأیید',
                        cancelButtonText: 'لغو',
                        preConfirm: (value) => {
                            if (!value) {
                                Swal.showValidationMessage('لطفاً یک مقدار انتخاب کنید');
                            }
                            return value;
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            const foulPoints = parseInt(result.value, 10);
                            Swal.fire({
                                title: `آیا مقدار خطا ${foulPoints} برای ${this.selectedPlayer.name} تایید است؟`,
                                icon: 'question',
                                showCancelButton: true,
                                confirmButtonText: 'بله',
                                cancelButtonText: 'خیر'
                            }).then(async (r2) => {
                                if (r2.isConfirmed) {
                                    this.currentPoint = foulPoints;
                                    // اعمال امتیاز خطا به بازیکن مقابل
                                    this.applyFoulPointsToPlayer(this.data.selectedPlayerId, foulPoints);
                                    Swal.fire({
                                        title: 'اعمال شد',
                                        icon: 'success',
                                        timer: 900,
                                        showConfirmButton: false
                                    });
                                    this.loading = true;
                                    await this.sendAjax();
                                    this.isFoul = false;
                                }
                            });
                        }
                    });
                    return;
                }

                this.isFoul = false;
                const points = this.scores[itemKey];
                if (typeof points !== 'number') {
                    console.warn('Unknown score key:', itemKey);
                    return;
                }

                this.currentPoint = points;

                this.applyPointsToPlayer(this.data.selectedPlayerId, points);
                this.loading = true;

                // ارسال درخواست به سرور
                this.sendAjax().then(() => {
                    Swal.fire({
                        title: 'اعمال شد',
                        icon: 'success',
                        timer: 800,
                        showConfirmButton: false
                    });
                }).finally(() => {
                    this.loading = false;
                });

               /* Swal.fire({
                    title: `آیا امتیاز ${points} برای ${this.selectedPlayer.name} تأیید است؟`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'بله',
                    cancelButtonText: 'خیر'
                }).then(async (res) => {
                    if (res.isConfirmed) {
                        this.applyPointsToPlayer(this.data.selectedPlayerId, points);
                        Swal.fire({title: 'اعمال شد', icon: 'success', timer: 800, showConfirmButton: false});
                        this.loading = true;
                        await this.sendAjax();
                    }
                }).finally(() => {
                    this.loading = false;
                });*/
            },



            sendAjax() {
                // مقدار امتیاز اعمال شده (point) همان امتیاز دکمه است
                // مقدار score کل امتیاز بازیکن پس از اعمال این امتیاز است

                const point = this.currentPoint; // باید مقدار امتیاز دکمه کلیک شده را در این متغیر ذخیره کنید
                // برای مثال در submitScore مقدار point را ست کنید:
                // this.currentPoint = points;

                const payload = {
                    action: 'save_score',
                    frame_id: this.data.frame_id,
                    active_player_id: this.data.selectedPlayerId,
                    deactive_player_id: this.notSelectedPlayer.id,
                    point: point,
                    score: this.selectedPlayer.score,
                    status: this.isFoul ? 'foul' : 'ok', // isFoul را در حالت foul تنظیم کنید
                };

                return fetch(ajaxurl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                    },
                    body: new URLSearchParams(payload).toString(),
                    credentials: 'same-origin',
                })
                    .then(response => response.json())
                    .then(data => {
                        this.loading = false;
                        if (data.success) {
                            Swal.fire({
                                title: data.data.message,
                                icon: 'success',
                                timer: 500,
                                showConfirmButton: false,
                            });
                        } else {
                            Swal.fire({
                                title: 'خطا',
                                text: data.data.message || 'خطایی رخ داده است',
                                icon: 'error',
                            });
                        }
                    })
                    .catch(error => {
                        this.loading = false;
                        Swal.fire({
                            title: 'خطا',
                            text: 'خطا در ارتباط با سرور',
                            icon: 'error',
                        });
                        console.error('Ajax error:', error);
                    });
            }




        }));
    }
</script>
<div class="container">
    <?php echo $data["display_notice"] ; ?>
</div>
<?php
if($data["frame_status"] != "end_frame"){
    ?>
    <main x-data="gameInstance">
        <div class="details">
            <div class="card player-detail"
                 :class="{ 'player-active': data.selectedPlayerId === data.players[0].id }"
                 @click="data.selectedPlayerId = data.players[0].id">
                <h2 x-text="data.players[0].name"></h2>
                <section><span>Score</span><strong x-text="data.players[0].score"></strong></section>
                <section><span>Break</span><strong x-text="data.players[0].break"></strong></section>
                <section><span>High Break</span><strong x-text="data.players[0].highBreak"></strong></section>
            </div>

            <div>
                <p x-text="selectedPlayer.name + ' to break'"></p>
                <div class="card " style="align-content: center; align-items: center;">تابلو نتایج</div>

                <?= $game_live_component->render_shot_clock([
                    'competition_type' => $data['competition_type'],
                    'game_id'          => $game_id
                ]) ?>

            </div>

            <div class="card player-detail"
                 :class="{ 'player-active': data.selectedPlayerId === data.players[1].id }"
                 @click="data.selectedPlayerId = data.players[1].id">
                <h2 x-text="data.players[1].name"></h2>
                <section><span>Score</span><strong x-text="data.players[1].score"></strong></section>
                <section><span>Break</span><strong x-text="data.players[1].break"></strong></section>
                <section><span>High Break</span><strong x-text="data.players[1].highBreak"></strong></section>
            </div>
        </div>

        <div class="controllers">
            <?php
                if($data["competition_type"]=="sportSnooker"){
                    ?>

                    <div class="items">
                        <button id="item-red" @click="submitScore('red')">RED</button>
                        <button id="item-yellow" @click="submitScore('yellow')">YELLOW</button>
                        <button id="item-green" @click="submitScore('green')">GREEN</button>
                        <button id="item-brown" @click="submitScore('brown')">BROWN</button>
                    </div>
                    <div class="items">
                        <button id="item-blue" @click="submitScore('blue')">BLUE</button>
                        <button id="item-pink" @click="submitScore('pink')">PINK</button>
                        <button id="item-black" @click="submitScore('black')">BLACK</button>
                        <button id="item-foul" @click="submitScore('foul')">FOUL</button>
                    </div>
                    <div class="items">
                        <button id="item-red" @click="submitScore('red')">+1</button>
                        <button id="item-yellow" @click="submitScore('yellowmin')">-1</button>

                    </div>
            <?php

                }else{
                    ?>
                    <div class="items">
                        <button id="item-red" @click="submitScore('red')">+1</button>
                        <button id="item-yellow" @click="submitScore('yellowmin')">-1</button>

                    </div>

                    <?php
                }
            ?>

        </div>

        <div class="actions card flex justify-center align-center">
            <?php if ($data['competition_type'] == 'sportHibal' || $data['competition_type'] == 'pocket'): ?>
                <!-- دکمه ریست کردن تایمر برای داور -->
                <form id="shot-clock-form" method="post" action="">
                    <input type="hidden" name="mehr_panel_param" value="rfe_judge_shot_clock"> <!-- پارامتر جدید برای تشخیص در PHP -->
                    <input type="hidden" name="frame_id_shot_clock" value="<?= $_GET["frame_id"] ?>">

                    <button
                            type="button"
                            id="btn-reset-shot-clock"
                            class="btn btn-warning"
                            style="display: block; margin: 10px auto;"
                    >
                        Reset Shot Clock (60s)
                    </button>
                </form>
            <?php endif; ?>
            <form method="post" action="">
                <input type="hidden" name="mehr_panel_param" value="rfe_judge_game_board">
                <input type="hidden" name="frame_id" value="<?= $_GET["frame_id"] ?>">
                <button style="display: block; margin: auto;" class="btn  btn-primary" type="submit" name="endframe"  >end frame</button>
            </form>

        </div>
    </main>
<?php
}else{
    ?>
    <div class="alert alert-info" >
        این فریم انجام شده است
    </div>
    <?php if (isset($data['game_result'])): ?>
        <div class="game-result alert alert-info">
            <?php
            $result = $data['game_result'];
            echo "امتیاز بازیکن 1: " . $result['player1_score'] . "<br>";
            echo "امتیاز بازیکن 2: " . $result['player2_score'] . "<br>";

            if ($result['result'] === 'draw') {
                echo "نتیجه: بازی مساوی شده است.";
            } elseif ($result['result'] === 'player1_wins') {
                echo "برنده: " . $result['winner']['name'] . " (ID: " . $result['winner']['id'] . ")<br>";
                echo "بازنده: " . $result['loser']['name'] . " (ID: " . $result['loser']['id'] . ")";
            } elseif ($result['result'] === 'player2_wins') {
                echo "برنده: " . $result['winner']['name'] . " (ID: " . $result['winner']['id'] . ")<br>";
                echo "بازنده: " . $result['loser']['name'] . " (ID: " . $result['loser']['id'] . ")";
            } else {
                echo "نتیجه: نامعتبر";
            }
            ?>
        </div>
    <?php endif; ?>

<?php
}
?>

<script src="<?= AS_URl_assets . '/js/jquery.min.js' ?>"></script>
<script src="<?= AS_DIR_VIEW_URL . 'assets/js/custom/game_timer.js?v=' . time() ?>"></script>

<script src="<?= AS_DIR_VIEW_URL . 'assets/js/vendor/pusher.min.js' ?>"></script>
<script>

    <?php
    $pusherSetting = \App\model\mo_Setting::getPusher();
    $existPusher = \App\model\mo_Setting::existPusher($pusherSetting);

    if ($existPusher) {
    // نکته مهم: مقادیر رشته‌ای باید داخل کوتیشن باشند
    $auth_key = is_string($pusherSetting['auth_key']) ? "'" . $pusherSetting['auth_key'] . "'" : $pusherSetting['auth_key'];
    $cluster = is_string($pusherSetting['cluster']) ? "'" . $pusherSetting['cluster'] . "'" : $pusherSetting['cluster']; ?>

    let pusher = new Pusher(<?= $auth_key ?>, {
        cluster: <?= $cluster ?>,
        forceTLS: true, // حتما true باشه برای سرویس آنلاین
        enabledTransports: ['ws', 'wss']
    });

    const channel = pusher.subscribe('game-' + <?= $game_id ?>);

    channel.bind('reset_shot_clock', function(data) {
        console.log('reset_shot_clock Update:', data);
        startShotClock(0,true);
    });
     <?php } ?>
    </script>
