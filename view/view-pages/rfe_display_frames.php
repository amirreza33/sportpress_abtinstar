<?php

// $data شامل: frames, display_notice, user_name, user_avatar, game_id, game_title, all_frames_ended, game_summary, player_1_name, player_2_name
$frames = $data["frames"];
$display_notice = $data["display_notice"];
$game_id = $data["game_id"];
$game_title = $data["game_title"];
$all_frames_ended = $data["all_frames_ended"] ?? false;
$game_summary = $data["game_summary"] ?? [];
$player_1_name = $data["player_1_name"] ?? '';
$player_2_name = $data["player_2_name"] ?? '';

// چک کردن برنده نهایی (اگر قبلاً اعلام شده)
$final_winner_id = get_post_meta($game_id, 'final_winner_id', true);
$final_winner_name = get_post_meta($game_id, 'final_winner_name', true);
$game_status = get_post_meta($game_id, 'mo_game_status', true);
$final_declared = !empty($final_winner_id) && $game_status == 'mo_end';
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

<div class="container mt-5" style="
    overflow: auto;
">
    <div class="row mb-3">
        <section class="col-lg-12">
            <?php echo $display_notice; ?>
        </section>
    </div>

    <h3 class="mb-4">فریم‌های بازی شماره <?php echo htmlspecialchars($game_title); ?></h3>

    <?php if (!$all_frames_ended): ?>
        <!-- حالت عادی: جدول فریم‌ها (اگر همه فریم‌ها end_frame نباشن) -->
        <table class="table table-bordered table-striped">
            <thead>
            <tr>
                <th>بازیکن یک / امتیاز</th>
                <th>بازیکن دو / امتیاز</th>
                <th>ساعت و تاریخ برگزاری</th>
                <th>وضعیت فریم</th>
                <th>عملیات</th>
            </tr>
            </thead>
            <tbody>
            <?php if (!empty($frames)): ?>
                <?php foreach ($frames as $frame): ?>
                    <?php $frame_form_id = 'frame-row-form-' . (int) $frame['ID']; ?>
                    <tr>
                        <td>
                            <strong><?php echo esc_html($frame['player_1_name']); ?></strong>
                            <input type="number" min="0" step="1" class="form-control form-control-sm mt-1"
                                   name="player1_score" form="<?php echo esc_attr($frame_form_id); ?>"
                                   value="<?php echo esc_attr($frame['player1_score'] ?? 0); ?>"
                                   aria-label="امتیاز <?php echo esc_attr($frame['player_1_name']); ?>">
                        </td>
                        <td>
                            <strong><?php echo esc_html($frame['player_2_name']); ?></strong>
                            <input type="number" min="0" step="1" class="form-control form-control-sm mt-1"
                                   name="player2_score" form="<?php echo esc_attr($frame_form_id); ?>"
                                   value="<?php echo esc_attr($frame['player2_score'] ?? 0); ?>"
                                   aria-label="امتیاز <?php echo esc_attr($frame['player_2_name']); ?>">
                        </td>
                        <td><?php echo htmlspecialchars($frame['datetime']); ?></td>
                        <td><?php echo htmlspecialchars($frame['status_label']); ?></td>
                        <td>
                            <form id="<?php echo esc_attr($frame_form_id); ?>" method="post" action="" class="d-inline-flex flex-wrap gap-1">
                                <input type="hidden" name="mehr_panel_param" value="rfe_display_frames">
                                <input type="hidden" name="game_id" value="<?php echo esc_attr($game_id); ?>">
                                <input type="hidden" name="frame_id" value="<?php echo esc_attr($frame['ID']); ?>">
                                <button type="submit" name="frame_row_action" value="update_score" class="btn btn-primary btn-sm">آپدیت</button>
                                <?php if ($frame['status'] !== 'end_frame'): ?>
                                    <button type="submit" name="frame_row_action" value="end_frame" class="btn btn-success btn-sm">پایان فریم</button>
                                <?php endif; ?>
                            </form>
                            <?php if (!empty($frame['start_frame_link'])): ?>
                                <a href="<?php echo esc_url($frame['start_frame_link']); ?>" class="btn btn-outline-secondary btn-sm mt-1">قضاوت کامل</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center">فریمی یافت نشد.</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>

        <form method="post" action="" class="mt-3">
            <input type="hidden" name="mehr_panel_param" value="rfe_display_frames">
            <input type="hidden" name="game_id" value="<?php echo esc_attr($game_id); ?>">
            <input type="hidden" name="frame_id" value="<?php echo esc_attr($frames[0]['ID'] ?? 0); ?>">
            <button type="submit" name="frame_row_action" value="add_frame" class="btn btn-outline-warning">
                افزودن فریم
            </button>
        </form>

        <!-- ============ ثبت سریع نتیجه ============ -->
        <?php
        $already_judged = $data['already_judged'] ?? false;
        $match_id_for_frames = get_post_meta($game_id, 'match_id', true);
        $frames_per_game     = (int) get_post_meta($match_id_for_frames, 'framesPerGame', true);
        $team1_name          = $player_1_name ?: 'تیم اول';
        $team2_name          = $player_2_name ?: 'تیم دوم';

        if (!$already_judged && !$all_frames_ended && $frames_per_game > 0):
            ?>
            <div class="card mt-4" style="border: 2px solid #FF9800; background: #FFF8E1;">
                <div class="card-header" style="background: #FF9800; color: #fff;">
                    ⚡ ثبت سریع نتیجه (وقتی اطلاعات دقیق فریم‌ها موجود نیست)
                </div>
                <div class="card-body">
                    <p class="text-muted mb-3">
                        اگه اطلاعات دقیق فریم‌ها رو ندارید و فقط نتیجه‌ی کلی بازی (مثلاً ۳ به ۴) رو می‌دونید،
                        از این فرم استفاده کنید.
                    </p>

                    <form method="post" action="">
                        <input type="hidden" name="mehr_panel_param" value="rfe_display_frames">
                        <input type="hidden" name="game_id" value="<?= esc_attr($game_id) ?>">

                        <div class="row">
                            <div class="col-md-5">
                                <label for="wins_team1"><strong><?= esc_html($team1_name) ?></strong> — تعداد برد</label>
                                <input type="number" id="wins_team1" name="wins_team1" class="form-control"
                                       min="0" max="<?= esc_attr($frames_per_game) ?>" value="0" required>
                            </div>
                            <div class="col-md-2 text-center" style="padding-top: 30px;">
                                <strong>vs</strong>
                            </div>
                            <div class="col-md-5">
                                <label for="wins_team2"><strong><?= esc_html($team2_name) ?></strong> — تعداد برد</label>
                                <input type="number" id="wins_team2" name="wins_team2" class="form-control"
                                       min="0" max="<?= esc_attr($frames_per_game) ?>" value="0" required>
                            </div>
                        </div>

                        <div class="mt-3 text-muted">
                            <small>تعداد کل فریم‌های این بازی: <strong><?= esc_attr($frames_per_game) ?></strong></small>
                        </div>

                        <button type="submit" name="quick_save_result" value="1" class="btn btn-warning mt-3">
                            💾 ثبت سریع نتیجه
                        </button>
                    </form>
                </div>
            </div>
        <?php endif; ?>
        <!-- ============ پایان ثبت سریع ============ -->
    <?php else: ?>
        <!-- حالت summary: همه فریم‌ها end_frame هستن - جدول مقایسه‌ای -->
        <?php if ($final_declared): ?>
            <div class="alert alert-success">
                <h4>نتیجه نهایی بازی:</h4>
                <p>برنده: <?php echo htmlspecialchars($final_winner_name); ?> (ID: <?php echo $final_winner_id; ?>)</p>
                <p>بازی با موفقیت تکمیل شد.</p>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5>خلاصه نتایج فریم‌ها - مقایسه <?php echo htmlspecialchars($player_1_name); ?> vs <?php echo htmlspecialchars($player_2_name); ?></h5>
                <a href="<?= $data['link'] ?>" class="btn-primary btn">پرینت</a>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                    <tr>
                        <th>شماره فریم</th>
                        <th><?php echo htmlspecialchars($player_1_name); ?> (بازیکن 1)</th>
                        <th><?php echo htmlspecialchars($player_2_name); ?> (بازیکن 2)</th>
                        <th>برنده فریم</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if (!empty($game_summary['frames'])): ?>
                        <?php foreach ($game_summary['frames'] as $frame_summary): ?>
                            <tr>
                                <td>
                                    <strong>فریم <?php echo $frame_summary['frame_number']; ?></strong><br>
                                    <small>نتیجه: <?php echo $frame_summary['result']; ?></small>
                                </td>
                                <td>
                                    <strong>امتیاز: <?php echo $frame_summary['player1_score']; ?></strong><br>
                                    <small>Break: <?php echo $frame_summary['player1_break']; ?> | High Break: <?php echo $frame_summary['player1_highBreak']; ?></small>
                                </td>
                                <td>
                                    <strong>امتیاز: <?php echo $frame_summary['player2_score']; ?></strong><br>
                                    <small>Break: <?php echo $frame_summary['player2_break']; ?> | High Break: <?php echo $frame_summary['player2_highBreak']; ?></small>
                                </td>
                                <td>
                                    <?php
                                    if ($frame_summary['winner'] === 'player1') {
                                        echo '<span class="badge bg-success">برنده: ' . htmlspecialchars($player_1_name) . '</span>';
                                    } elseif ($frame_summary['winner'] === 'player2') {
                                        echo '<span class="badge bg-success">برنده: ' . htmlspecialchars($player_2_name) . '</span>';
                                    } else {
                                        echo '<span class="badge bg-warning">مساوی</span>';
                                    }
                                    ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center">داده‌ای برای نمایش یافت نشد.</td>
                        </tr>
                    <?php endif; ?>

                    <!-- ردیف مجموع -->
                    <tr class="table-info">
                        <td><strong>مجموع فریم‌های برده</strong></td>
                        <td>
                            <strong><?php echo $game_summary['player1_wins_count']; ?> فریم</strong>
                        </td>
                        <td>
                            <strong><?php echo $game_summary['player2_wins_count']; ?> فریم</strong>
                        </td>
                        <td>
                            <?php if ($game_summary['player1_wins_count'] > $game_summary['player2_wins_count']): ?>
                                <span class="badge bg-primary">بازیکن 1 پیشتاز</span>
                            <?php elseif ($game_summary['player2_wins_count'] > $game_summary['player1_wins_count']): ?>
                                <span class="badge bg-primary">بازیکن 2 پیشتاز</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">مساوی در تعداد فریم‌ها</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    </tbody>
                </table>

                <!-- دکمه‌های اعلام برنده نهایی (فقط اگر قبلاً اعلام نشده) -->
                <?php if (!$final_declared): ?>
                    <div class="row mt-4 justify-content-center">
                        <div class="col-md-6 text-center">
                            <form method="post" action="" class="d-inline me-3">
                                <input type="hidden" name="mehr_panel_param" value="rfe_display_frames">
                                <input type="hidden" name="game_id" value="<?php echo $game_id; ?>">
                                <input type="hidden" name="final_winner" value="player1">
                                <button type="submit" class="btn btn-success my-3 btn-lg">
                                    <i class="fa fa-trophy"></i> اعلام <?php echo htmlspecialchars($player_1_name); ?> برنده نهایی
                                </button>
                            </form>
                            <br>
                            <form method="post" action="" class="d-inline">
                                <input type="hidden" name="mehr_panel_param" value="rfe_display_frames">
                                <input type="hidden" name="game_id" value="<?php echo $game_id; ?>">
                                <input type="hidden" name="final_winner" value="player2">
                                <button type="submit" class="btn my-3 btn-success btn-lg">
                                    <i class="fa fa-trophy"></i> اعلام <?php echo htmlspecialchars($player_2_name); ?> برنده نهایی
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="alert alert-warning mt-2 text-center">
                        <small>داور: با انتخاب یکی از دکمه‌های بالا، برنده نهایی بازی را اعلام کنید.</small>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>
