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
        $logo = $is_team
            ? (get_the_post_thumbnail_url($player_id, 'thumbnail') ?: '')
            : ($rank['avatar_url'] ?? '');

        $teams_data[] = [
            'id'          => (int) $player_id,
            'name'        => $rank['name'],
            'logo'        => $logo,
            'played'      => (int) $rank['games_played'],
            'wins'        => (int) $rank['wins'],
            'losses'      => (int) $rank['losses'],
            'frames_won'  => (int) ($rank['frames_won']  ?? 0),
            'frames_lost' => (int) ($rank['frames_lost'] ?? 0),
            'score'       => (int) $rank['score'],
        ];
    }
}

// ============================================
// 🆕 داده‌ی نمونه برای تست UI (بعد از تست حذف کنید)
// ============================================
if (empty($teams_data)) {
    $sample_names = [
        'آکادمی بیلیارد ستاره', 'باشگاه اسنوکر پارس', 'تیم ملی اسنوکر',
        'آکادمی هی‌بال تهران', 'باشگاه پاکت شیراز', 'تیم اسنوکر اصفهان',
        'آکادمی بیلیارد مشهد', 'باشگاه اسنوکر تبریز', 'تیم هی‌بال کرج',
        'آکادمی پاکت رشت', 'باشگاه بیلیارد اهواز', 'تیم اسنوکر قم',
        'آکادمی هی‌بال یزد', 'باشگاه پاکت کرمان', 'تیم بیلیارد بندرعباس',
        'آکادمی اسنوکر اردبیل', 'باشگاه هی‌بال همدان', 'تیم پاکت زنجان',
        'آکادمی بیلیارد ساری', 'باشگاه اسنوکر گرگان',
    ];

    $played_list = [18, 18, 18, 17, 18, 18, 17, 18, 18, 17, 18, 18, 17, 18, 18, 17, 18, 18, 17, 18];
    $wins_list   = [16, 15, 14, 13, 12, 12, 11, 10, 10,  9,  9,  8,  8,  7,  7,  6,  5,  5,  4,  3];
    $losses_list = [ 2,  3,  4,  4,  6,  6,  6,  8,  8,  8,  9, 10,  9, 11, 11, 11, 13, 13, 13, 15];
    $scores_list = [48, 45, 42, 40, 36, 36, 33, 30, 30, 28, 27, 24, 24, 21, 21, 18, 15, 15, 12,  9];
    $fw_list     = [112,105, 98, 88, 80, 78, 74, 68, 66, 60, 58, 52, 50, 44, 42, 36, 30, 28, 24, 20];
    $fl_list     = [ 28, 35, 42, 52, 60, 62, 66, 72, 74, 80, 82, 88, 90, 96, 98,104,110,112,116,124];

    foreach ($sample_names as $i => $name) {
        $teams_data[] = [
            'id'          => $i + 1,
            'name'        => $name,
            'logo'        => '',
            'played'      => $played_list[$i] ?? 0,
            'wins'        => $wins_list[$i]   ?? 0,
            'losses'      => $losses_list[$i] ?? 0,
            'frames_won'  => $fw_list[$i]     ?? 0,
            'frames_lost' => $fl_list[$i]     ?? 0,
            'score'       => $scores_list[$i] ?? 0,
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>جدول رده‌بندی</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/general.css' ?>">

    <style>
        :root{
            /* تم مشکی-قرمز */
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

            /* zone */
            --zone-up-bg:     rgba(202, 0, 0, 0.10);
            --zone-up-border: #ca0000;
            --zone-down-bg:     rgba(92, 0, 0, 0.18);
            --zone-down-border: #5c0000;
        }

        *{ font-family: 'Vazirmatn', sans-serif; box-sizing: border-box; }
        body{ background: var(--bg); color: var(--ink); margin: 0; }
        .f-mono{ font-family: 'JetBrains Mono', monospace; font-variant-numeric: tabular-nums; }

        /* کارت */
        .v3-card{
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.4);
        }

        /* هدر کارت */
        .v3-header{
            padding: 14px 18px;
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
            background: linear-gradient(180deg, rgba(202,0,0,0.05), transparent);
        }
        .v3-header h2{
            font-size: 16px;
            font-weight: 700;
            margin: 0;
            color: var(--ink) !important;
            letter-spacing: -0.3px;
        }
        .v3-header h2::before{
            content: "";
            display: inline-block;
            width: 4px; height: 16px;
            background: var(--red);
            border-radius: 2px;
            margin-inline-end: 10px;
            vertical-align: middle;
            box-shadow: 0 0 8px rgba(202,0,0,0.6);
        }

        /* جدول */
        .v3-table{
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            table-layout: fixed;
            border-radius: 16px;
            overflow: hidden;
        }
        .v3-table thead th{
            padding: 11px 6px;
            background: var(--card-2);
            color: var(--ink-dim) !important;
            font-size: 11px;
            font-weight: 600;
            border-bottom: 1px solid var(--border);
            text-align: center;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            font-family: 'JetBrains Mono', monospace;
            letter-spacing: 0.3px;
        }
        .v3-table thead th.col-team{
            text-align: right;
            padding-right: 12px;
        }

        .v3-table tbody td{
            padding: 10px 6px;
            font-size: 13px;
            border-bottom: 1px solid var(--border);
            text-align: center;
            color: var(--ink) !important;
            vertical-align: middle;
        }
        .v3-table tbody tr:last-child td{ border-bottom: none; }
        .v3-table tbody tr{ transition: background 0.15s ease; }
        .v3-table tbody tr:hover{ background: rgba(202,0,0,0.05); }

        /* zone (صعود/سقوط) */
        .v3-table tbody tr.zone-up td:first-child{
            box-shadow: inset 3px 0 0 var(--zone-up-border);
            background: var(--zone-up-bg);
        }
        .v3-table tbody tr.zone-down td:first-child{
            box-shadow: inset 3px 0 0 var(--zone-down-border);
            background: var(--zone-down-bg);
        }

        /* ستون‌ها */
        .v3-table td.col-rank{
            font-family: 'JetBrains Mono', monospace;
            font-weight: 700;
            color: var(--ink-dim) !important;
            width: 40px;
            font-size: 12px;
        }
        .v3-table td.col-team{
            text-align: right;
            padding-right: 12px;
        }
        .v3-table td.col-stat{
            font-family: 'JetBrains Mono', monospace;
            font-size: 12px;
            color: var(--ink) !important;
        }
        .v3-table td.col-diff{
            font-family: 'JetBrains Mono', monospace;
            font-size: 12px;
            color: var(--ink-dim) !important;
        }
        .v3-table td.col-score{
            font-family: 'Anton', 'JetBrains Mono', sans-serif;
            font-weight: 800;
            font-size: 15px;
            color: var(--gold) !important;
        }

        /* تیم: لوگو + نام */
        .v3-team-cell{
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }
        .v3-logo{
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
        .v3-logo img{
            width: 100%; height: 100%;
            object-fit: contain;
            display: block;
        }
        .v3-logo .fallback{
            font-weight: 700;
            font-size: 13px;
            color: var(--ink-dim);
            font-family: 'JetBrains Mono', monospace;
        }
        .v3-team-name{
            font-size: 13px;
            font-weight: 600;
            color: var(--ink) !important;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            min-width: 0;
        }

        /* legend پایین */
        .v3-legend{
            display: flex;
            gap: 24px;
            padding: 12px 18px;
            font-size: 11px;
            color: var(--ink-dim) !important;
            align-items: center;
            border-top: 1px solid var(--border);
            background: rgba(0,0,0,0.2);
        }
        .v3-legend .dot{
            display: inline-block;
            width: 8px; height: 8px;
            border-radius: 2px;
            margin-inline-end: 8px;
            vertical-align: middle;
        }

        /* responsive */
        @media (max-width: 768px){
            .v3-table thead th,
            .v3-table tbody td{ padding: 9px 4px; font-size: 11px; }
            .v3-logo{ width: 26px; height: 26px; }
            .v3-team-name{ font-size: 12px; }
            .v3-table td.col-score{ font-size: 14px; }
            .v3-table .hide-mobile{ display: none; }
            .v3-header h2{ font-size: 14px; }
        }

        /* ============================================================
   Override استایل قالب روی جدول رده‌بندی
   ============================================================ */
        .v3-card .v3-table,
        .v3-card .v3-table * {
            box-sizing: border-box;
        }

        /* جدول بیرونی: فقط border کارت، نه border قالب */
        .v3-card .v3-table{
            border: none !important;
            max-width: 100% !important;
            border-collapse: separate !important;
            border-spacing: 0 !important;
            table-layout: fixed !important;
        }

        /* سلول‌ها: border از قالب نداشته باشند، فقط border-bottom خودمان */
        .v3-card .v3-table th,
        .v3-card .v3-table td{
            border-left: none !important;
            border-right: none !important;
            border-top: none !important;
        }

        /* نگه‌داشتن border-bottom خودمان (خطوط بین سطرها) */
        .v3-card .v3-table thead th{
            border-bottom: 1px solid var(--border) !important;
        }
        .v3-card .v3-table tbody td{
            border-bottom: 1px solid var(--border) !important;
        }
        .v3-card .v3-table tbody tr:last-child td{
            border-bottom: none !important;
        }
    </style>
</head>
<body>

<!-- ============ TABLE ============ -->
<section class="max-w-[1200px] mx-auto px-3 md:px-5 py-6">
    <div class="v3-card">
        <div class="v3-header">
            <h2>جدول رده‌بندی</h2>
        </div>

        <div style="overflow-x: auto;">
            <table class="v3-table">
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
                <tbody id="table-body"></tbody>
            </table>
        </div>

        <div class="v3-legend">
            <div><span class="dot" style="background: var(--zone-up-border);"></span> صعود</div>
            <div><span class="dot" style="background: var(--zone-down-border);"></span> سقوط</div>
        </div>
    </div>
</section>

<!-- ============ SCRIPT ============ -->
<script>
    const teams = <?= json_encode($teams_data, JSON_UNESCAPED_UNICODE) ?>;
    const tbody = document.getElementById('table-body');

    const totalTeams    = teams.length;
    const zoneUpCount   = totalTeams >= 10 ? 4 : Math.ceil(totalTeams * 0.2);
    const zoneDownCount = totalTeams >= 10 ? 3 : Math.ceil(totalTeams * 0.15);

    teams.forEach((team, i) => {
        const name   = team.name         || 'نامشخص';
        const logo   = team.logo         || '';
        const played = team.played       ?? 0;
        const wins   = team.wins         ?? 0;
        const losses = team.losses       ?? 0;
        const fw     = team.frames_won   ?? 0;
        const fl     = team.frames_lost  ?? 0;
        const score  = team.score        ?? 0;

        const pos       = i + 1;
        const diff      = fw - fl;
        const diffStr   = diff > 0 ? '+' + diff : String(diff);
        const framesStr = fw + '-' + fl;

        let zoneClass = '';
        if (pos <= zoneUpCount) zoneClass = 'zone-up';
        else if (pos > totalTeams - zoneDownCount) zoneClass = 'zone-down';

        const avatarHtml = logo
            ? '<img src="' + logo + '" alt="' + name + '" onerror="this.style.display=\'none\'; this.parentNode.innerHTML=\'<span class=&quot;fallback&quot;>' + name.slice(0,1) + '</span>\';">'
            : '<span class="fallback">' + name.slice(0,1) + '</span>';

        const tr = document.createElement('tr');
        tr.className = zoneClass;

        tr.innerHTML =
            '<td class="col-rank">' + String(pos).padStart(2,'0') + '</td>' +
            '<td class="col-team">' +
            '<div class="v3-team-cell">' +
            '<div class="v3-logo">' + avatarHtml + '</div>' +
            '<span class="v3-team-name" title="' + name + '">' + name + '</span>' +
            '</div>' +
            '</td>' +
            '<td class="col-stat">' + played + '</td>' +
            '<td class="col-stat">' + wins   + '</td>' +
            '<td class="col-stat">' + losses + '</td>' +
            '<td class="col-stat hide-mobile">' + framesStr + '</td>' +
            '<td class="col-diff">' + diffStr + '</td>' +
            '<td class="col-score">' + score + '</td>';

        tbody.appendChild(tr);
    });
</script>

</body>
</html>