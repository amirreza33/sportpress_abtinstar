<?php
$component = new \App\inc\Component();
$game_id = isset($_GET['game_id']) ? intval($_GET['game_id']) : 0;
$controller = new \App\controller\liveGame();
if ($game_id) $games = $controller->getGames($game_id);
$index = $controller->get_initial_game($games,$game_id) ?? 0;
$data = $games[$index] ?? [];
?>

<!-- لود کردن Tailwind -->
<script src="https://cdn.tailwindcss.com"></script>

<style>
    html, body {
        background: transparent !important;
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        height: 100% !important;
        overflow: hidden !important;
    }
    header, footer, aside, #ahura-header-main-wrap, .site-header, .site-footer, #page, #content {
        display: none !important;
    }
    :root {
        --brand: #CA0000;
        --brand-dark: #8E0000;
        --bg: #0B0B0C;
        --ivory: #EDE7DA;
    }
    .obs-overlay-wrap {
        position: fixed;
        left: 0; right: 0; bottom: 30px;
        display: flex; justify-content: center;
        z-index: 99999;
        pointer-events: none;
    }
    .obs-overlay-inner { width: auto }
    .font-score { font-family: 'Oswald', sans-serif; }
    .name-bar {
        background: linear-gradient(180deg, var(--brand) 0%, var(--brand-dark) 100%);
        box-shadow: 0 1px 0 rgba(255,255,255,.15) inset;
    }
    .score-box {
        background: #111214;
        border: 1px solid rgba(255,255,255,.08);
    }
    .score-box.center {
        background: linear-gradient(180deg, var(--brand) 0%, var(--brand-dark) 100%);
    }
    .p-avatar img {
        width: 200%; height: 200%; object-fit: cover;

        position: absolute;
        top: -85%;      /* این عدد تعیین می‌کند چقدر از بالا بیرون بزند (منفی یعنی به سمت بالا) */


        object-fit: cover;
        z-index: 1;     /* برای مدیریت لایه‌ها */
    }
    @keyframes pulse {
        0%,100% { box-shadow: 0 0 0 0 rgba(202,0,0,.6); }
        50% { box-shadow: 0 0 0 6px rgba(202,0,0,0); }
    }
    .post-entry
    {
        padding: 0;
    }
    .post-box
    {
        width:0;
    }
</style>

<div class="obs-overlay-wrap">
    <div class="obs-overlay-inner" id="my-custom-box-competition">
        <div class="rounded-xl  border border-white/10 ">
            <div class="flex justify-between items-center">

                <!-- Player One -->
                <div class="name-bar flex  items-center justify-center gap-2.5 px-2 py-1 rounded-md rounded-l-none">

                    <div class="avatar p-avatar relative !w-12 !h-7 !border-2 border-white/20 " id="active_player_avatar_<?= $data['player_one']['player_id'] ?>">
                        <img src="<?= htmlspecialchars($data['player_one']['avatar'] ?? '') ?>" alt="">
                    </div>
                    <span class="font-semibold text-[10px] md:text-base text-white">
                        <?= htmlspecialchars($data['player_one']['display_name'] ?? 'Player 1') ?>
                    </span>
                </div>


                <!-- Scores Section -->
                <div class="flex items-center justify-center">
                    <div class="score-box flex items-center justify-center px-4 font-score text-xl md:text-2xl text-white" id="active_player_id_<?= $data['player_one']['player_id'] ?>">
                        <?= $data['player_one']['current_score'] ?? '0' ?>
                    </div>

                    <div class="score-box center flex items-center justify-center px-4 font-score text-xl md:text-2xl text-white gap-2">
                        <span id="frames_won_<?= $data['player_one']['player_id'] ?>" class="font-score"><?= $data['player_one']['frames_won'] ?? '0' ?></span>
                        <span class="text-white/60 text-sm font-score" id="number_frame">(<?= $data['end_frame'] ?? '0' ?>)</span>
                        <span class="font-score" id="frames_won_<?= $data['player_two']['player_id'] ?>"><?= $data['player_two']['frames_won'] ?? '0' ?></span>
                    </div>

                    <div class="score-box flex items-center justify-center px-4 font-score text-xl md:text-2xl text-white" id="active_player_id_<?= $data['player_two']['player_id'] ?>">
                        <?= $data['player_two']['current_score'] ?? '0' ?>
                    </div>
                </div>

                <!-- Player Two -->
                <div class="name-bar rounded-md rounded-r-none flex items-center justify-center gap-2.5 px-2 py-1">


                    <span class="font-semibold text-[10px] md:text-base text-white">
                        <?= htmlspecialchars($data['player_two']['display_name'] ?? 'Player 2') ?>
                    </span>
                    <div class="avatar p-avatar relative !w-12 !h-7 !border-2 border-white/20 " id="active_player_avatar_<?= $data['player_two']['player_id'] ?>">
                        <img src="<?= htmlspecialchars($data['player_two']['avatar'] ?? '') ?>" alt="">
                    </div>
                </div>
            </div>

            <!-- Bottom Info Bar -->
            <div class="flex items-center justify-center px-4 py-1 gap-0">
                <div class="flex justify-center">
                    <span class="name-bar rounded-md rounded-l-none px-3 py-1.5 text-xs md:text-sm font-medium text-white">0</span>
                </div>

                <div class="flex items-center text-xs font-score tracking-widest uppercase text-[var(--ivory)]/70 !bg-[#0D0E0F] p-2 ">
                    Break +100
                </div>

                <div class="flex justify-center">
                    <span class="name-bar rounded-md rounded-r-none px-3 py-1.5 text-xs md:text-sm font-medium text-white">0</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://js.pusher.com/8.2/pusher.min.js"></script>
<script>

    // let testPusher = new Pusher('068c28ad11b956b1d90f', {
    //     cluster: 'eu',
    //     forceTLS: true,
    //     enabledTransports: ['ws', 'wss']
    // });



    <?php
    $pusherSetting = \App\model\mo_Setting::getPusher();
    $existPusher = \App\model\mo_Setting::existPusher($pusherSetting);

    if ($existPusher) {
    // نکته مهم: مقادیر رشته‌ای باید داخل کوتیشن باشند
    $auth_key = is_string($pusherSetting['auth_key']) ? "'" . $pusherSetting['auth_key'] . "'" : $pusherSetting['auth_key'];
    ?>


    <?php
    $cluster = is_string($pusherSetting['cluster']) ? "'" . $pusherSetting['cluster'] . "'" : $pusherSetting['cluster']; ?>

    let pusher = new Pusher(<?= $auth_key ?>, {
        cluster: <?= $cluster ?>,
        forceTLS: true, // حتما true باشه برای سرویس آنلاین
        enabledTransports: ['ws', 'wss']
    });




    // لاگ برای دیباگ توی F12 مرورگر


    const channel = pusher.subscribe('game-' + <?= $game_id ?>);

    channel.bind('save_score', function(data) {
        console.log('Score Update:', data);
        updateScoreResult(data);
    });

    channel.bind('end_frame', function(data) {
        console.log('Frame End:', data);
        updateFrameResult(data);
    });

    channel.bind('start_frame', function(data) {
        console.log('Frame Start:', data);
        startFrameResult(data);
    });
    <?php } else { ?>
    console.warn('Pusher settings not found or invalid.');
    <?php } ?>

    function startFrameResult(data) {
        // استفاده از Optional Chaining برای جلوگیری از ارور اگر آیدی نباشد
        const p1Id = data.player_1;
        const p2Id = data.player_2;

        const elP1 = document.getElementById(`active_player_id_${p1Id}`);
        if (elP1) elP1.textContent = 0;

        const elP2 = document.getElementById(`active_player_id_${p2Id}`);
        if (elP2) elP2.textContent = 0;

        const elFrame = document.getElementById('number_frame');
        if (elFrame) elFrame.textContent = data.number_frame || 0;
    }

    function updateFrameResult(data) {
        const winnerId = data.winner_id;
        if (!winnerId) return;

        const framesWonId = `frames_won_${winnerId}`;
        const element = document.getElementById(framesWonId);

        if (element) {
            let currentVal = parseInt(element.textContent) || 0;
            element.textContent = currentVal + 1;
        }
    }

    function updateScoreResult(data) {
        const activeId = data.active_player_id;
        const deactiveId = data.deactive_player_id;
        const newScore = data.score;

        // آپدیت اسکر
        const scoreElement = document.getElementById(`active_player_id_${activeId}`);
        if (scoreElement) {
            scoreElement.textContent = newScore;
        }

        // آپدیت فریم
        const elFrame = document.getElementById('number_frame');
        if (elFrame) elFrame.textContent = data.number_frame || 0;

        // آپدیت آواتارها (رنگ حاشیه)
        const activeAvatar = document.getElementById(`active_player_avatar_${activeId}`);
        if (activeAvatar) {
            activeAvatar.style.borderColor = '#006400'; // سبز تیره برای فعال
        }

        const deactiveAvatar = document.getElementById(`active_player_avatar_${deactiveId}`);
        if (deactiveAvatar) {
            deactiveAvatar.style.borderColor = '#fff'; // سفید برای غیرفعال
        }
    }
</script>
