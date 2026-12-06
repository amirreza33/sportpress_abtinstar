<?php
$display_notice = $data["display_notice"] ?? '' ;
?>

<div class="container mt-5">
    <div class="row">
        <section class="col-lg-12">
            <?php echo $display_notice; ?>
        </section>
    </div>
    <?php
    if($display_notice == ""){
        $games      = $data['games'] ?? [];
        $pagination = $data["pagination"] ;
        $search     = $data['search'] ?? '';


        ?>
        <div class="card" >
            <div class="card-header">
                مدیریت پخش زنده و نمایش اسکور بازی‌ها
            </div>

            <div class="card-body border-bottom">
                <form method="get" action="" class="form-inline d-flex flex-wrap align-items-end" style="gap:10px">
                    <input type="hidden" name="mehr_panel_param" value="stream">
                    <input type="hidden" name="page_num" value="1">
                    <div class="form-group">
                        <label for="stream-search" class="d-block">جست‌وجوی بازی</label>
                        <input id="stream-search" type="search" name="search" value="<?= esc_attr($search) ?>" class="form-control" placeholder="نام مسابقه، بازیکن یا شناسه بازی">
                    </div>
                    <button type="submit" class="btn btn-primary">جست‌وجو</button>
                    <?php if ($search !== ''): ?>
                        <a class="btn btn-secondary" href="<?= esc_url(add_query_arg('mehr_panel_param', 'stream', remove_query_arg(['search', 'page_num']))) ?>">پاک کردن</a>
                    <?php endif; ?>
                </form>
            </div>

<!--            <div class="card">-->
<!--                <div class="card-header">-->
<!--                    جستجوی پیشرفته-->
<!--                </div>-->
<!--                <div class="card-body">-->
<!--                    <form class="form-inline" action="" method="get">-->
<!--                        <input type="hidden" name="mehr_panel_param" value="stream">-->
<!--                        <input type="hidden" name="page_num" value="--><?php //=  "1" ?><!--">-->
<!--                        <div class="form-group mr-2">-->
<!--                            <label for="select_sport_fields" class="sr-only">عبارت جست جو</label>-->
<!--                            <input type="text" name="search" value="--><?php //= $data["search"] ?><!--">-->
<!--                        </div>-->
<!---->
<!--                        <button type="submit" class="mr-2 btn btn-success">جستجو</button>-->
<!--                    </form>-->
<!---->
<!---->
<!--                </div>-->
<!--            </div>-->
            <div class="card-body"   style="overflow-x:auto">
                <table class="table table-bordered table-striped">
                    <thead>
                    <tr>
                        <th>بازیکنان</th>
                        <th>نام مسابقه</th>
                        <th>تاریخ شروع بازی</th>
                        <th>ساعت شروع بازی</th>
                        <th>جایگاه</th>
                        <th>کد iframe پخش</th>
                        <th>لینک‌ها</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if (!empty($games)): ?>
                        <?php foreach ($games as $game): ?>
                            <?php
                            $aparatCode = (string)($game['iframe_code'] ?? '');
                            $aparatLink = $aparatCode;
                            if (preg_match('/<iframe[^>]+src=["\']([^"\']+)/i', $aparatCode, $iframeMatch)) {
                                $aparatLink = $iframeMatch[1];
                            }
                            $streamLink = $game['live'] ?? '';
                            $scoreLink = $game['score_link'] ?? ($game['link'] ?? '');
                            $judgeLink = $game['judge_link'] ?? '';
                            ?>
                            <tr>
                                <td>
                                 <?php foreach (['player_one', 'player_two'] as $playerKey): ?>
                                 <?php $player = $game[$playerKey] ?? []; ?>
                                 <img src="<?= esc_url($player['avatar'] ?? '') ?>" alt="" width="32" height="32" style="object-fit:cover;border-radius:50%;vertical-align:middle;margin-left:5px" onerror="this.onerror=null;this.src='<?= esc_url(\AsInc\Helper::getAvatar('default_avatar_attachment_id')) ?>';">
                                 <?php if ($playerKey === 'player_two'): ?><br><?php endif; ?>
                                 <span
                                     title="<?= htmlspecialchars($player['display_name'] ?? 'نامشخص', ENT_QUOTES, 'UTF-8') ?>"
                                     style="max-width:100px;
                           display:inline-block;
                           vertical-align:middle;
                           overflow:hidden;
                           white-space:nowrap;
                           text-overflow:ellipsis;">
                   <?= htmlspecialchars($player['display_name'] ?? 'نامشخص', ENT_QUOTES, 'UTF-8') ?>
                </span>
                <?php endforeach; ?>
                                </td>
                                <td><?php echo $game['match_title'] ?? ''; ?></td>
                                <td><?php echo $game['start_date'] ?? ''; ?></td>
                                <td><?php echo $game['start_time'] ?? ''; ?></td>
                                <td>
                                    سید:
                                    <?= $game["round_number"] ?>
                                    <br>
                                    <span
                                        title="<?= htmlspecialchars($game['player_one']['display_name'] ?? 'نامشخص', ENT_QUOTES, 'UTF-8') ?>"
                                                                style="max-width:100px;
                                                   display:inline-block;
                                                   vertical-align:middle;
                                                   overflow:hidden;
                                                   white-space:nowrap;
                                                   text-overflow:ellipsis;">
                                            <?=htmlspecialchars($game['player_one']['display_name'] ?? 'نامشخص', ENT_QUOTES, 'UTF-8') ?>
                                        </span>:
                                                            <?= $game['position_1'] ?>
                                                            <br>
                                                            <span
                                                                title="<?= htmlspecialchars($game['player_two']['display_name'] ?? 'نامشخص', ENT_QUOTES, 'UTF-8') ?>"
                                                                style="max-width:100px;
                                                   display:inline-block;
                                                   vertical-align:middle;
                                                   overflow:hidden;
                                                   white-space:nowrap;
                                                   text-overflow:ellipsis;">
                                            <?=htmlspecialchars($game['player_two']['display_name'] ?? 'نامشخص', ENT_QUOTES, 'UTF-8') ?>
                                        </span>:
                                    <?= $game['position_2'] ?>
                                </td>
                                <td style="min-width:280px">
                                    <form class="stream-iframe-form" data-game-id="<?= esc_attr($game['game_id'] ?? 0) ?>">
                                        <div class="d-flex align-items-center" style="gap:6px">
                                            <input type="hidden" name="nonce" value="<?= esc_attr(wp_create_nonce('save_stream_iframe')) ?>">
                                            <input type="text" name="iframe_code" class="form-control form-control-sm" value="<?= esc_attr($aparatCode) ?>" placeholder="کد iframe آپارات">
                                            <button type="submit" class="btn btn-primary btn-sm">اوکی</button>
                                        </div>
                                        <small class="stream-save-status text-muted" aria-live="polite"></small>
                                    </form>
                                </td>

                                <td>
                                    <div class="d-flex flex-wrap align-items-center" style="gap:4px;min-width:245px">
                                        <a href="<?= esc_url($streamLink) ?>" target="_blank" rel="noopener" class="btn btn-outline-danger btn-sm" title="صفحه پخش زنده سایت">
                                            <i class="fa fa-video-camera"></i> پخش
                                        </a>
                                        <button type="button" class="btn btn-danger btn-sm copy-link-btn" data-link="<?= esc_attr($streamLink) ?>" <?= $streamLink === '' ? 'disabled' : '' ?> title="کپی لینک صفحه پخش">
                                            <i class="fa fa-copy"></i>
                                        </button>
                                        <a href="<?= esc_url($scoreLink) ?>" target="_blank" rel="noopener" class="btn btn-outline-success btn-sm" title="صفحه نمایش اسکور">
                                            <i class="fa fa-tv"></i> اسکور
                                        </a>
                                        <button type="button" class="btn btn-success btn-sm copy-link-btn" data-link="<?= esc_attr($scoreLink) ?>" title="کپی لینک اسکور">
                                            <i class="fa fa-copy"></i>
                                        </button>
                                        <?php if ($judgeLink !== ''): ?>
                                            <a href="<?= esc_url($judgeLink) ?>" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm" title="قضاوت بازی">
                                                <i class="fa fa-gavel"></i> قضاوت
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center">بازی ای یافت نشد.</td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="card-footer mx-auto">
                <?= (new \App\inc\PanelPaginator())->render_pagination($data['pagination']) ?>
            </div>
        </div>
        <?php
    }

    ?>


</div>

<script>
    window.abtStreamConfig = {
        ajaxUrl: <?= wp_json_encode(admin_url('admin-ajax.php')) ?>
    };
</script>
<script src="<?= AS_DIR_VIEW_URL . 'assets/js/custom/stream.js?v=' . time() ?>"></script>
