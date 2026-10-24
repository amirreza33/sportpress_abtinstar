<?php
// ============================================
// گرفتن داده‌ی رنکینگ
// ============================================
$match_id = intval($_GET['match_id'] ?? 0);

$teams_data = [];

if ($match_id > 0) {
    $rankingModel = new \App\model\rankingModel();
    $rankings     = $rankingModel->get_rankings($match_id, 'all');

    $knockout_type = get_post_meta($match_id, 'knockout_table_type', true);
    $is_team       = ($knockout_type === 'leagueTeam');

    foreach ($rankings as $player_id => $rank) {
        $logo = '';

        if ($is_team) {
            // تیم: featured image
            $logo = get_the_post_thumbnail_url($player_id, 'thumbnail') ?: '';
        } else {
            // بازیکن: آواتار (از rankingModel)
            $logo = $rank['avatar_url'] ?? '';
        }

        $teams_data[] = [
            'name'   => $rank['name'],
            'logo'   => $logo,
            'played' => (int) $rank['games_played'],
            'wins'   => (int) $rank['wins'],
            'losses' => (int) $rank['losses'],
            'score'  => (int) $rank['score'],
        ];
    }
}
?>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Anton&family=Vazirmatn:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/general.css' ?>">
<style>
    :root{
        --bg: #0c0a0a;
        --card: #161313;
        --card-2: #1d1919;
        --border: rgba(255,255,255,0.07);
        --red: #ca0000;
        --red-deep: #5c0000;
        --red-bright: #ff2b2b;
        --gold: #e2a63c;
        --ink: #f2ecec;
        --ink-dim: #8f7f7c;
    }
    *{ font-family: 'Vazirmatn', sans-serif; }
    .f-display{ font-family: 'Vazirmatn', sans-serif; font-weight: 800; }
    .f-num{ font-family: 'Anton', sans-serif; font-style: normal; }
    .f-mono{ font-family: 'JetBrains Mono', monospace; font-variant-numeric: tabular-nums; }

    body{ background: var(--bg); color: var(--ink); }

    /* ---------- Ticket card base ---------- */
    .ticket{
        position: relative;
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: 18px;
        overflow: hidden;
    }
    .ticket-accent{
        position: absolute; top:0; left: 14px; right: 14px; height: 3px;
        background: linear-gradient(90deg, transparent, var(--red-bright), transparent);
        border-radius: 0 0 3px 3px;
    }

    .icon-btn{ width: 28px; height: 28px; background: var(--card-2); border: 1px solid var(--border); color: var(--ink-dim); transition: color .15s ease, border-color .15s ease; }
    .icon-btn:hover{ color: var(--ink); border-color: rgba(255,255,255,0.2); }

    .btn-primary{ background: var(--red); color:#fff; transition: background .15s ease, transform .1s ease; }
    .btn-primary:hover{ background: var(--red-bright); }
    .btn-primary:active{ transform: scale(0.98); }

    /* filters */
    .pill{ background: var(--card-2); border: 1px solid var(--border); color: var(--ink-dim); transition: all .18s ease; }
    .pill:hover{ border-color: var(--red); color: var(--ink); }
    .pill-active{ background: var(--red); border-color: var(--red); color: #fff; }
    .pill-active:hover{ color:#fff; }

    .tab-underline{ position: relative; color: var(--ink-dim); }
    .tab-underline.active{ color: var(--ink); }
    .tab-underline.active::after{
        content:""; position:absolute; right:0; left:0; bottom:-1px; height:3px;
        background: var(--red); box-shadow: 0 0 10px var(--red-bright);
    }

    /* zone pennant on table rows */
    .pennant{ position: relative; width: 6px; height: 100%; min-height: 28px; }
    .pennant::before{
        content:""; position: absolute; top:0; bottom:0; right:0; width: 6px;
        clip-path: polygon(0 0, 100% 0, 100% 50%, 100% 100%, 0 100%, 45% 50%);
    }
    .pennant.ucl::before{ background: var(--red); }
    .pennant.rel::before{ background: #4a2020; }
    .pennant.none::before{ background: transparent; }

    .row_tr{ opacity:0; transform: translateY(6px); animation: rise .4s ease forwards; }
    @keyframes rise{ to{ opacity:1; transform: translateY(0);} }
    @media (prefers-reduced-motion: reduce){ .row_tr{ animation:none; opacity:1; transform:none; } }
    .row_tr:hover{ background: linear-gradient(90deg, rgba(202,0,0,0.08), transparent 65%); }

    .squad-badge{ transition: transform .2s ease; background: transparent; }
    .row_tr:hover .squad-badge{ transform: rotate(-6deg) scale(1.05); }

    /* ---------- Banner ---------- */
    .banner{
        position: relative;
        background:
                radial-gradient(120% 140% at 85% -10%, rgba(202,0,0,0.35), transparent 55%),
                radial-gradient(80% 120% at 10% 120%, rgba(202,0,0,0.16), transparent 60%),
                var(--card);
        border: 1px solid var(--border);
        border-radius: 20px;
        overflow: hidden;
    }
    .banner-pitch{
        position: absolute; inset: 0; opacity: 0.5;
        background-image:
                repeating-linear-gradient(90deg, rgba(255,255,255,0.035) 0 1px, transparent 1px 46px);
        mask-image: linear-gradient(180deg, black, transparent 85%);
    }
    .banner-arc{
        position: absolute; left: 50%; top: -140px; width: 320px; height: 320px;
        border: 1px solid rgba(255,255,255,0.06);
        border-radius: 9999px;
        transform: translateX(-50%);
    }
    .banner-ring{
        position: absolute; left: 50%; top: -220px; width: 480px; height: 480px;
        border: 1px solid rgba(255,255,255,0.035);
        border-radius: 9999px;
        transform: translateX(-50%);
    }
    .banner-stat{ border-inline-start: 1px solid var(--border); }
    .banner-stat:first-child{ border-inline-start: none; }
    .banner-cta{
        background: var(--red);
        color: #fff;
        transition: background .15s ease, transform .1s ease, box-shadow .2s ease;
        box-shadow: 0 8px 24px -8px rgba(202,0,0,0.55);
    }
    .banner-cta:hover{ background: var(--red-bright); }
    .banner-cta:active{ transform: scale(0.98); }

    ::-webkit-scrollbar{ height:6px; width:6px; }
    ::-webkit-scrollbar-thumb{ background: var(--red-deep); border-radius: 3px; }
    ::-webkit-scrollbar-track{ background: var(--card-2); }
    a:focus-visible, button:focus-visible, .row_tr:focus-visible{ outline: 2px solid var(--red-bright); outline-offset: 2px; }

    /* ============================================================
       📱 جدول رسپانسیو بدون اسکرول افقی
       ============================================================ */
    .league-table{
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
    }

    /* سایز ستون‌ها در دسکتاپ */
    .league-table .col-pennant { width: 6px; }
    .league-table .col-rank    { width: 36px; }
    .league-table .col-team    { width: auto; }
    .league-table .col-stat    { width: 55px; }
    .league-table .col-diff    { width: 60px; }
    .league-table .col-score   { width: 65px; }

    /* کوچیک‌تر کردن ستون‌های آماری در موبایل */
    @media (max-width: 640px){
        .league-table .col-rank  { width: 22px; }
        .league-table .col-stat  { width: 30px; }
        .league-table .col-diff  { width: 32px; }
        .league-table .col-score { width: 38px; }
    }

    /* header */
    .league-table thead th{
        padding: 10px 4px;
        text-align: center;
        font-size: 10px;
        font-weight: 500;
        color: var(--ink-dim);
        border-bottom: 1px solid var(--border);
        font-family: 'JetBrains Mono', monospace;
        letter-spacing: .5px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .league-table thead th.col-team{ text-align: right; padding-right: 8px; }

    /* rows */
    .league-table tbody td{
        padding: 8px 4px;
        text-align: center;
        font-size: 13px;
        color: var(--ink);
        border-bottom: 1px solid var(--border);
        vertical-align: middle;
    }
    .league-table tbody tr:last-child td{ border-bottom: none; }

    .league-table tbody td.col-pennant{ padding: 0; }
    .league-table tbody td.col-rank{
        font-family: 'Anton', sans-serif;
        font-size: 15px;
        color: var(--ink-dim);
    }
    .league-table tbody td.col-team{
        text-align: right;
        padding-right: 8px;
    }
    .league-table tbody td.col-stat{
        font-family: 'JetBrains Mono', monospace;
        font-size: 12px;
        color: var(--ink-dim);
    }
    .league-table tbody td.col-diff{
        font-family: 'JetBrains Mono', monospace;
        font-size: 12px;
        color: var(--ink-dim);
    }
    .league-table tbody td.col-score{
        font-family: 'Anton', sans-serif;
        font-size: 16px;
        color: var(--ink);
        font-weight: 700;
    }

    /* موبایل: فونت ریزتر */
    @media (max-width: 640px){
        .league-table thead th{ font-size: 9px; padding: 8px 2px; }
        .league-table thead th.col-team{ padding-right: 6px; }

        .league-table tbody td{ padding: 6px 2px; font-size: 11px; }
        .league-table tbody td.col-rank{ font-size: 13px; }
        .league-table tbody td.col-team{ padding-right: 6px; }
        .league-table tbody td.col-stat{ font-size: 10.5px; }
        .league-table tbody td.col-diff{ font-size: 10.5px; }
        .league-table tbody td.col-score{ font-size: 14px; }
    }

    /* تیم: لوگو + اسم — لوگو ۵۰×۵۰ یکسان */
    .team-cell{
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }
    .team-cell .squad-badge{
        width: 50px;
        height: 50px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border-radius: 8px;
        background: rgba(255,255,255,0.03);
    }
    .team-cell .squad-badge img{
        width: 50px;
        height: 50px;
        object-fit: contain;
        object-position: center;
        display: block;
    }
    .team-cell .squad-badge .fallback{
        color: #fff;
        font-family: 'Anton', sans-serif;
        font-size: 20px;
    }
    .team-cell .team-name{
        font-size: 13px;
        font-weight: 500;
        color: var(--ink);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        min-width: 0;
    }

    @media (max-width: 640px){
        .team-cell{ gap: 8px; }
        .team-cell .squad-badge{ width: 38px; height: 38px; border-radius: 6px; }
        .team-cell .squad-badge img{ width: 38px; height: 38px; }
        .team-cell .squad-badge .fallback{ font-size: 15px; }
        .team-cell .team-name{ font-size: 12px; }
    }

    /* ============================================================
       📱 موبایل: جدول بدون border و padding جانبی
       ============================================================ */
    @media (max-width: 640px){
        .ticket-mobile-flat{
            border: none !important;
            border-radius: 0 !important;
        }
        .ticket-mobile-flat .ticket-accent{
            display: none !important;
        }
        .ticket-mobile-flat .overflow-x-auto{
            border-radius: 0 !important;
            border-left: none !important;
            border-right: none !important;
        }
        .league-table{
            border-left: none !important;
            border-right: none !important;
        }
        .league-table thead,
        .league-table tbody,
        .league-table tr,
        .league-table th,
        .league-table td{
            border-left: none !important;
            border-right: none !important;
        }
    }

    /* ============================================================
       📱 موبایل: حذف padding والد (WordPress/Elementor)
       ============================================================ */
    @media (max-width: 640px){
        .entry-content,
        .elementor-widget-container,
        .elementor-widget-theme-post-content,
        .elementor-text-editor,
        .elementor-widget-text-editor,
        .elementor-widget-shortcode,
        .wp-block-post-content,
        .wp-block-group,
        .wp-block-group__inner-container,
        .site-content,
        .site-main,
        .content-area,
        .container,
        .container-fluid,
        .row,
        .col,
        .page-content,
        .post-content,
        .post-inner,
        .wrap,
        .wrapper,
        main,
        .elementor-section,
        .elementor-column,
        .elementor-column-wrap,
        .elementor-widget-wrap,
        .elementor-top-section,
        .elementor-container,
        .elementor,
        .elementor-element,
        .elementor-widget {
            padding-left: 0 !important;
            padding-right: 0 !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
            max-width: 100% !important;
        }

        .league-table{
            width: 100% !important;
            max-width: 100% !important;
        }

        .league-table-section{
            padding-left: 0 !important;
            padding-right: 0 !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
        }
    }
</style>

<!-- ============ BANNER ============ -->
<section class="mx-auto px-4 md:px-5 pt-6">
    <div class="banner px-5 py-7 md:px-10 md:py-10 mb-6 md:mb-7">
        <div class="banner-ring"></div>
        <div class="banner-arc"></div>
        <div class="banner-pitch"></div>

        <div class="relative flex flex-col md:flex-row md:items-center md:justify-between gap-7">
            <div class="max-w-md">
                <h1 class="f-display text-[1.6rem] md:text-[2.5rem] leading-[1.2] text-white mb-2">
                    نبرد قهرمانی از همین‌جا شروع می‌شود
                </h1>
                <p class="text-[12px] md:text-sm text-[var(--ink-dim)] leading-7">
                    جدول رده‌بندی، آمار زنده و مسیر صعود و سقوط تیم‌ها را دنبال کن.
                </p>
                <button class="banner-cta rounded-xl px-5 py-2.5 md:px-6 md:py-3 text-[12px] md:text-[13px] font-bold mt-4 md:mt-5">
                    مشاهده جدول کامل
                </button>
            </div>
        </div>
    </div>
</section>

<!-- ============ FILTERS ============ -->
<section class="mx-auto px-4 md:px-5">
    <div class="flex flex-wrap gap-2 mb-5 md:mb-6">
        <button class="pill pill-active px-3 md:px-4 py-2 text-[11px] md:text-xs font-medium flex items-center gap-2">
            لیگ برتر
            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 9l6 6 6-6"/></svg>
        </button>
        <button class="pill px-3 md:px-4 py-2 text-[11px] md:text-xs font-medium flex items-center gap-2">
            فصل ۲۰۲۶/۲۷
            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 9l6 6 6-6"/></svg>
        </button>
        <button class="pill px-3 md:px-4 py-2 text-[11px] md:text-xs font-medium flex items-center gap-2">
            همه هفته‌ها
            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 9l6 6 6-6"/></svg>
        </button>
    </div>
</section>

<!-- ============ TABLE ============ -->
<section class="league-table-section mx-auto px-0 md:px-5 pt-4 pb-10">
    <div class="ticket ticket-mobile-flat">
        <div class="ticket-accent"></div>
        <div style="overflow-x: auto; -webkit-overflow-scrolling: touch;">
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
                <tbody id="table-body"></tbody>
            </table>
        </div>
    </div>

    <!-- Legend -->
    <div class="flex flex-wrap items-center gap-4 md:gap-5 mt-4 f-mono text-[10px] text-[var(--ink-dim)] px-4 md:px-0">
        <div class="flex items-center gap-2">
            <span class="inline-block w-2.5 h-2.5" style="background:var(--red); clip-path: polygon(0 0,100% 50%,0 100%)"></span>
            صعود
        </div>
        <div class="flex items-center gap-2">
            <span class="inline-block w-2.5 h-2.5" style="background:#4a2020; clip-path: polygon(0 0,100% 50%,0 100%)"></span>
            سقوط
        </div>
    </div>
</section>

<script>
    // ============================================
    // داده‌ی تیم‌ها از PHP
    // ساختار: { name, logo, played, wins, losses, score }
    // ============================================
    const teams = <?= json_encode($teams_data, JSON_UNESCAPED_UNICODE) ?>;

    const tbody = document.getElementById('table-body');

    teams.forEach((team, i) => {
        const name   = team.name    || 'نامشخص';
        const logo   = team.logo    || '';
        const played = team.played  ?? 0;
        const wins   = team.wins    ?? 0;
        const losses = team.losses  ?? 0;
        const score  = team.score   ?? 0;

        // محاسبه تفاضل فریم: برد - باخت
        const diffVal   = wins - losses;
        const frameDiff = diffVal > 0 ? '+' + diffVal : String(diffVal);

        const pos  = i + 1;
        const zone = pos <= 4 ? "ucl" : pos >= 18 ? "rel" : "none";

        const tr = document.createElement('tr');
        tr.className = "row_tr";
        tr.style.animationDelay = (i * 0.03) + "s";

        // لوگو یا حرف اول
        const avatarHtml = logo
            ? '<img src="' + logo + '" alt="' + name + '" onerror="this.style.display=\'none\'; this.parentNode.innerHTML=\'<span class=&quot;fallback&quot;>' + name.slice(0,1) + '</span>\';">'
            : '<span class="fallback">' + name.slice(0,1) + '</span>';

        tr.innerHTML =
            '<td class="col-pennant"><div class="pennant ' + zone + '"></div></td>' +
            '<td class="col-rank">' + String(pos).padStart(2,'0') + '</td>' +
            '<td class="col-team">' +
            '<div class="team-cell">' +
            '<div class="squad-badge">' + avatarHtml + '</div>' +
            '<span class="team-name" title="' + name + '">' + name + '</span>' +
            '</div>' +
            '</td>' +
            '<td class="col-stat">' + played + '</td>' +
            '<td class="col-stat">' + wins   + '</td>' +
            '<td class="col-stat">' + losses + '</td>' +
            '<td class="col-diff">' + frameDiff + '</td>' +
            '<td class="col-score">' + score + '</td>';

        tbody.appendChild(tr);
    });
</script>