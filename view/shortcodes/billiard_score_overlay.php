<?php
$component = new \App\inc\Component();
$game_id = isset($_GET['game_id']) ? intval($_GET['game_id']) : 0;
$controller = new \App\controller\liveGame();
if ($game_id) $games = $controller->getGames($game_id);
$index = $controller->get_initial_game($games,$game_id) ?? 0;
$data = $games[$index] ?? [];

$controllerTime = new \App\controller\automatic_match_time_client();
$schedule = null;
if ($game_id) $schedule = $controllerTime->getGameScheduleById($game_id,$data['match_id']);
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
<!--    <div class="obs-overlay-inner" id="my-custom-box-competition">-->
<!--        <div class="rounded-xl  border border-white/10 ">-->
<!--            <div class="flex justify-between items-center">-->
<!--                --><?php //= $component->shot_clock($data['competition_type'],$game_id) ?>
<!--                <!-- Player One -->
<!--                <div class="name-bar flex  items-center justify-center gap-2.5 px-2 py-1 rounded-md rounded-l-none">-->
<!---->
<!--                    <div class="avatar p-avatar relative !w-12 !h-7 !border-2 border-white/20 " id="active_player_avatar_--><?php //= $data['player_one']['player_id'] ?><!--">-->
<!--                        <img src="--><?php //= htmlspecialchars($data['player_one']['avatar'] ?? '') ?><!--" alt="">-->
<!--                    </div>-->
<!--                    <span class="font-semibold text-[10px] md:text-base text-white">-->
<!--                        --><?php //= htmlspecialchars($data['player_one']['display_name'] ?? 'Player 1') ?>
<!--                    </span>-->
<!--                </div>-->
<!---->
<!---->
<!--                <!-- Scores Section -->
<!--                <div class="flex items-center justify-center">-->
<!--                    --><?php //if($data['competition_type'] == 'sportSnooker') : ?>
<!--                        <div class="score-box flex items-center justify-center px-4 font-score text-xl md:text-2xl text-white" id="active_player_id_--><?php //= $data['player_one']['player_id'] ?><!--">-->
<!--                            --><?php //= $data['player_one']['current_score'] ?? '0' ?>
<!--                        </div>-->
<!--                    --><?php //endif; ?>
<!---->
<!--                    <div class="score-box center flex items-center justify-center px-4 font-score text-xl md:text-2xl text-white gap-2">-->
<!--                        <span  class="font-score" id="frames_won_--><?php //= $data['player_one']['player_id'] ?><!--">--><?php //= $data['player_one']['frames_won'] ?? '0' ?><!--</span>-->
<!--                        <span class="text-white/60 text-sm font-score" id="number_frame">(--><?php //= $data['end_frame'] ?? '0' ?><!--)</span>-->
<!--                        <span class="font-score" id="frames_won_--><?php //= $data['player_two']['player_id'] ?><!--">--><?php //= $data['player_two']['frames_won'] ?? '0' ?><!--</span>-->
<!--                    </div>-->
<!---->
<!--                    --><?php //if($data['competition_type'] == 'sportSnooker') : ?>
<!--                        <div class="score-box flex items-center justify-center px-4 font-score text-xl md:text-2xl text-white" id="active_player_id_--><?php //= $data['player_two']['player_id'] ?><!--">-->
<!--                            --><?php //= $data['player_two']['current_score'] ?? '0' ?>
<!--                        </div>-->
<!--                    --><?php //endif; ?>
<!--                </div>-->
<!---->
<!--                <!-- Player Two -->
<!--                <div class="name-bar rounded-md rounded-r-none flex items-center justify-center gap-2.5 px-2 py-1">-->
<!---->
<!---->
<!--                    <span class="font-semibold text-[10px] md:text-base text-white">-->
<!--                        --><?php //= htmlspecialchars($data['player_two']['display_name'] ?? 'Player 2') ?>
<!--                    </span>-->
<!--                    <div class="avatar p-avatar relative !w-12 !h-7 !border-2 border-white/20 " id="active_player_avatar_--><?php //= $data['player_two']['player_id'] ?><!--">-->
<!--                        <img src="--><?php //= htmlspecialchars($data['player_two']['avatar'] ?? '') ?><!--" alt="">-->
<!--                    </div>-->
<!--                </div>-->
<!--            </div>-->
<!---->
<!--            --><?php //if($data['competition_type'] == 'sportSnooker') : ?>
<!--                <!-- Bottom Info Bar -->
<!--                <div class="flex items-center justify-center px-4 py-1 gap-0">-->
<!--                <div class="flex justify-center">-->
<!--                    <span class="name-bar rounded-md rounded-l-none px-3 py-1.5 text-xs md:text-sm font-medium text-white">0</span>-->
<!--                </div>-->
<!---->
<!--                <div class="flex items-center text-xs font-score tracking-widest uppercase text-[var(--ivory)]/70 !bg-[#0D0E0F] p-2 ">-->
<!--                    Break +100-->
<!--                </div>-->
<!---->
<!--                <div class="flex justify-center">-->
<!--                    <span class="name-bar rounded-md rounded-r-none px-3 py-1.5 text-xs md:text-sm font-medium text-white">0</span>-->
<!--                </div>-->
<!--            </div>-->
<!--            --><?php //endif; ?>
<!--           --><?php //= $component->shot_clock($data['competition_type'],$game_id) ?>
<!---->
<!--        </div>-->
<!--    </div>-->

    <!--start-->

    <style>
        :root{
            --stage:#05070a;
            --gold:#ff2b3d;
            --gold-dim:#ff2b3d;
            --steel:#8b93a3;
            --ink:#f5f7fa;
            --chroma:#00ff40;
            --red-hi:#ff2b3d;
            --red-lo:#5c0a12;
        }
        html,body{height:100%;}
        body{
            background: var(--stage);
            font-family:'Vazirmatn', sans-serif;
        }
        body.chroma{ background: var(--chroma) !important; }
        body.chroma .no-chroma{ display:none; }

        .font-num{ font-family:'Oswald', 'Vazirmatn', sans-serif; }
        .font-cap{ font-family:'Rajdhani', 'Vazirmatn', sans-serif; letter-spacing:.22em; }
        .fa{ font-family:'Vazirmatn', sans-serif; direction:rtl; }

        /*
          IMPORTANT STRUCTURAL NOTE (so the diagonal cut never eats real content):
          the diagonal red shape lives ONLY on a ::before background layer.
          The actual panel (avatar + name) is a plain rectangle with NO clip-path,
          so nothing inside it can ever get cut off or mispositioned.
        */
        .panel{
            position: relative;
            display: flex;
            align-items: center;
            height: 34px;
            z-index: 1;
        }
        .box{
            position: relative;
            display: flex;
            align-items: center;
            z-index: 1;
        }
        .panel::before,.box:before{
            content:"";
            position:absolute;
            inset:0;
            z-index:-1;
            background: linear-gradient(115deg, var(--red-hi) 0%, #b8121f 35%, var(--red-lo) 100%);
        }
        .panel::after{
            content:"";
            position:absolute;
            inset:0;
            z-index:-1;
            background: linear-gradient(180deg, rgba(255,255,255,.16), transparent 40%, rgba(0,0,0,.35));
        }
        .panel-l::before, .panel-l::after{ clip-path: polygon(0 0, 100% 0, 88% 100%, 0% 100%); }
        .panel-r::before, .panel-r::after{ clip-path: polygon(12% 0, 100% 0, 100% 100%, 0% 100%); }

        .plate{
            background: linear-gradient(180deg,#1a1e28 0%, #0c0e14 100%);
            border-top: 1px solid rgba(255,255,255,.08);
            border-bottom: 1px solid rgba(0,0,0,.6);
        }

        .score-num{ text-shadow: 0 1px 0 rgba(0,0,0,.6); }

        /* hex avatar: outer = gold rim (padding creates the ring), inner = dark icon tile */

        /*.hex-ring{ background: linear-gradient(145deg, var(--gold), #a8781a); padding: 3px; }*/
        /*.hex-frame{ background: linear-gradient(145deg, #3a4152, #12151c 60%); }*/

        [contenteditable="true"]{ outline:none; }
        [contenteditable="true"]:hover{ background: rgba(255,255,255,.06); border-radius:.3rem; }
        [contenteditable="true"]:focus{ background: rgba(255,255,255,.1); border-radius:.3rem; box-shadow: 0 0 0 1px rgba(255,197,61,.5); }

        @keyframes pulse-buzz{ 0%,100%{ transform:scale(1);} 50%{ transform:scale(1.08);} }
        .buzz{ animation: pulse-buzz .5s ease-in-out infinite; }

        .btn-ghost{ color:#c7cdd7; border:1px solid rgba(255,255,255,.14); transition:.15s ease; }
        .btn-ghost:hover{ background:rgba(255,255,255,.08); color:#fff; }
        /*.btn-gold{ background: linear-gradient(180deg,#ffd465,#e0a418); color:#241a02; }*/
        .btn-gold:hover{ filter:brightness(1.08); }
    </style>


    <!-- ============ COMPACT OVERLAY WIDGET ============ -->
    <div id="board" class="relative select-none">

        <?php if ($data['competition_type'] == 'sportHibal' || $data['competition_type'] == 'pocket') : ?>
        <!-- match clock — floating pill, top-right corner -->
        <div class="absolute -top-8 left-1/2 -translate-x-1/2 z-30 flex items-center gap-1.5 bg-[#0c0e14] border border-white/10 rounded-md px-6 py-1">
            <div class="font-num text-[13px] text-white tabular-nums" id="game-timer">00:00:00</div>
            <svg viewBox="0 0 24 24" class="w-3 h-3 fill-none stroke-white stroke-2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>

        </div>
        <?php endif; ?>

        <!-- main bar: three flex children in ONE row, everything in normal flow -->
        <div class="flex items-stretch">

            <!-- Player 1 panel: avatar + name are real flex children, never clipped -->
            <div class="panel panel-l -mr-4 gap-2 pl-4 pr-9 min-w-[150px]">
                <div class="hex-clip hex-ring w-12 h-12 -mt-3 shrink-0">
                    <div class="hex-clip hex-frame w-full !-mb-3 h-full flex items-center justify-center">
                        <img src="<?= $data['player_one']['avatar'] ?? '' ?>" alt="" id="avatar_player_1">
                        <svg viewBox="0 0 24 24"><path d="M12 2a5 5 0 100 10 5 5 0 000-10zM4 22c0-4.4 3.6-8 8-8s8 3.6 8 8"/></svg>

                    </div>
                </div>
                <div class="font-num text-white font-semibold text-[13px] uppercase tracking-wide truncate fa pb-1.5" dir="auto" contenteditable="true" spellcheck="false"><?= $data['player_one']['display_name'] ?? '' ?></div>
            </div>

            <!-- Center plate -->
            <div class="plate z-10 flex items-center justify-center gap-2.5 px-5 shrink-0">
                <?php if ($data['competition_type'] == 'sportSnooker' ): ?>
                        <div class="flex items-center justify-center min-w-[36px]
                            bg-gradient-to-b from-red-600 to-red-800
                            border border-red-400/30 shadow-[inset_0_1px_2px_rgba(255,255,255,0.15)]
                            text-white text-sm font-bold px-2" id="active_player_id_<?= $data['player_one']['player_id'] ?>">
                            <?= $data['player_one']['current_score'] ?? '0' ?>
                        </div>
                <?php endif; ?>
                <div class="font-num score-num text-[var(--ink)] text-[26px] font-semibold leading-none w-7 text-center" contenteditable="true" spellcheck="false" id="frames_won_<?= $data['player_one']['player_id'] ?>"><?= $data['player_one']['frames_won'] ?? '0' ?></div>
                <div class="flex flex-col items-center gap-0.5">
                    <div class="font-cap text-[7px] text-white">SET</div>
                    <div class="font-num text-[var(--gold)] text-[12px] font-semibold leading-none" contenteditable="true" spellcheck="false" id="number_frame">(<?= $data['end_frame'] ?? '0' ?>)</div>
                </div>
                <div class="font-num score-num text-[var(--ink)] text-[26px] font-semibold leading-none w-7 text-center" contenteditable="true" spellcheck="false" id="frames_won_<?= $data['player_two']['player_id'] ?>"><?= $data['player_two']['frames_won'] ?? '0' ?></div>
                <?php if ($data['competition_type'] == 'sportSnooker' ): ?>
                    <div class="flex items-center justify-center min-w-[36px]
                            bg-gradient-to-b from-red-600 to-red-800
                            border border-red-400/30 shadow-[inset_0_1px_2px_rgba(255,255,255,0.15)]
                            text-white text-sm font-bold px-2" id="active_player_id_<?= $data['player_two']['player_id'] ?>">
                        <?= $data['player_two']['current_score'] ?? '0' ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- باکس امتیاز تیم راست -->

            <!-- Player 2 panel: mirrored via flex-row-reverse, still normal flow -->
            <div class="panel panel-r -ml-4 gap-2 pr-4 pl-9 min-w-[150px] flex-row-reverse">
                <div class="hex-clip hex-ring w-12 h-12 -mt-3 shrink-0">
                    <div class="hex-clip hex-frame w-full !-mb-3 h-full flex items-center justify-center">
                        <img src="<?= $data['player_one']['avatar'] ?? '' ?>" alt="" id="avatar_player_1">
                        <svg viewBox="0 0 24 24"><path d="M12 2a5 5 0 100 10 5 5 0 000-10zM4 22c0-4.4 3.6-8 8-8s8 3.6 8 8"/></svg>
                    </div>
                </div>
                <div class="font-num text-white font-semibold text-[13px] uppercase tracking-wide truncate text-right fa pb-1.5" dir="auto" contenteditable="true" spellcheck="false"><?= $data['player_two']['display_name'] ?? '' ?></div>
            </div>

        </div>

                    <?php if($data['competition_type'] == 'sportSnooker') : ?>
                        <!-- Bottom Info Bar -->
                        <div class="flex items-center justify-center px-4 py-1 gap-0">
                        <div class="flex justify-center box">
                            <span class="name-bar rounded-md rounded-l-none px-3 py-1.5 text-xs md:text-sm font-medium text-white" id="break_<?= $data['player_one']['player_id'] ?>"><?= $data['player_one']['break100'] ?? 0 ?></span>
                        </div>

                        <div class="flex items-center text-xs font-score tracking-widest uppercase text-white !bg-[#0D0E0F] p-2 !px-20">
                            Break +100
                        </div>

                        <div class="flex justify-center box">
                            <span class="name-bar rounded-md rounded-r-none px-3 py-1.5 text-xs md:text-sm font-medium text-white" id="break_<?= $data['player_two']['player_id'] ?>"><?= $data['player_two']['break100'] ?? 0 ?></span>
                        </div>
                    </div>
                    <?php endif; ?>

        <!-- shared 60s shot clock — tucked under the center plate -->
        <?= $component->shot_clock($data['competition_type'],$game_id) ?>

    </div>

<!--    <script>-->
<!--        let matchSeconds = 0, matchRunning = false, matchInt = null;-->
<!--        function fmt(s){ const m=Math.floor(s/60); const ss=s%60; return String(m).padStart(2,'0')+':'+String(ss).padStart(2,'0'); }-->
<!--        function toggleMatch(){-->
<!--            matchRunning = !matchRunning;-->
<!--            document.getElementById('matchBtn').textContent = matchRunning ? 'توقف زمان' : 'شروع زمان';-->
<!--            if(matchRunning){-->
<!--                matchInt = setInterval(()=>{ matchSeconds++; document.getElementById('matchTime').textContent = fmt(matchSeconds); }, 1000);-->
<!--            } else clearInterval(matchInt);-->
<!--        }-->
<!--        function resetMatch(){-->
<!--            matchRunning = false; clearInterval(matchInt); matchSeconds = 0;-->
<!--            document.getElementById('matchTime').textContent = '00:00';-->
<!--            document.getElementById('matchBtn').textContent = 'شروع زمان';-->
<!--        }-->
<!---->
<!--        const CIRC = 2 * Math.PI * 42;-->
<!--        const clock = { time:60, running:false, int:null };-->
<!--        function paintRing(){-->
<!--            const ring = document.getElementById('ring');-->
<!--            const frac = clock.time / 60;-->
<!--            ring.style.strokeDasharray = CIRC;-->
<!--            ring.style.strokeDashoffset = CIRC * (1 - frac);-->
<!--            ring.classList.toggle('danger', clock.time <= 10);-->
<!--            document.getElementById('clock').textContent = clock.time;-->
<!--            document.getElementById('ringWrap').classList.toggle('buzz', clock.time <= 5 && clock.time > 0);-->
<!--        }-->
<!--        function startClock(){-->
<!--            if(clock.running) return;-->
<!--            clock.running = true;-->
<!--            clock.int = setInterval(()=>{-->
<!--                if(clock.time > 0){ clock.time--; paintRing(); }-->
<!--                if(clock.time === 0){ clearInterval(clock.int); clock.running=false; }-->
<!--            }, 1000);-->
<!--        }-->
<!--        function resetClock(){-->
<!--            clearInterval(clock.int); clock.running=false; clock.time = 60;-->
<!--            paintRing();-->
<!--        }-->
<!--        paintRing();-->
<!--    </script>-->


    <!--end-->
</div>


<script src="https://js.pusher.com/8.2/pusher.min.js"></script>
<script>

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

    const channel = pusher.subscribe('game-' + <?= $game_id ?>);

    channel.bind('reset_shot_clock', function(data) {
        console.log('reset_shot_clock Update:', data);
        resetShotClock(data);
    });


    // لاگ برای دیباگ توی F12 مرورگر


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

    function resetShotClock(data)
    {
        startShotClock();
    }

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

        const activeBreak = document.getElementById(`break_${activeId}`);
        if (activeBreak) {
            activeBreak.textContent = data.break100 ?? 0;
        }
    }


</script>
<script src="<?= AS_DIR_VIEW_URL . '/assets/js/custom/match-timer.js' ?>"></script>
<script>
    const startTimestamp = <?php echo (int)$schedule['start_date_timestamp']; ?>;
    const endTimestamp   = <?php echo (int)$schedule['end_date_timestamp']; ?>;
    initGameTimer('game-timer', startTimestamp, endTimestamp);
</script>