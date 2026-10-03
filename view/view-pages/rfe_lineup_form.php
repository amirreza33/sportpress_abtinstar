<?php
$match_id        = $data['match_id'];
$game_id         = $data['game_id'];
$team_1_id       = $data['team_1_id'];
$team_2_id       = $data['team_2_id'];
$team_1_name     = $data['team_1_name'];
$team_2_name     = $data['team_2_name'];
$team_1_players  = $data['team_1_players'];
$team_2_players  = $data['team_2_players'];
$existing        = $data['existing_lineup'] ?? [];
$has_existing    = $data['has_existing'] ?? false;
$display_notice  = $data['display_notice'];

$t1_existing = $existing[$team_1_id] ?? [];
$t2_existing = $existing[$team_2_id] ?? [];
?>

<link href="<?= AS_DIR_VIEW_URL ?>plugins/select2/select2.min.css" rel="stylesheet">

<div class="container mt-4">
    <h3 class="mb-4">
        <?= $has_existing ? '✏️ ویرایش ترکیب بازیکنان' : '🎯 انتخاب بازیکنان این بازی' ?>
    </h3>

    <?= $display_notice ?>

    <div class="alert alert-info">
        <strong>مسابقه:</strong> <?= esc_html(get_the_title($match_id)) ?><br>
        <strong>بازی:</strong> <?= esc_html(get_the_title($game_id)) ?><br>
        <strong>تیم‌ها:</strong> <?= esc_html($team_1_name) ?> vs <?= esc_html($team_2_name) ?>
    </div>

    <form method="post" action="" id="lineup-form">
        <input type="hidden" name="match_id" value="<?= esc_attr($match_id) ?>">
        <input type="hidden" name="game_id" value="<?= esc_attr($game_id) ?>">
        <input type="hidden" name="save_lineup" value="1">

        <div class="row">
            <!-- تیم ۱ -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <?= esc_html($team_1_name) ?>
                    </div>
                    <div class="card-body">
                        <div class="form-group mb-3">
                            <label>بازیکن اول تیم</label>
                            <select name="team_1_players[]" class="form-control lineup-select" style="width:100%;">
                                <option value="">— انتخاب بازیکن —</option>
                                <?php foreach ($team_1_players as $p): ?>
                                    <option value="<?= esc_attr($p['user_id']) ?>"
                                        <?= in_array($p['user_id'], $t1_existing, true) ? 'selected' : '' ?>>
                                        <?= esc_html($p['display_name']) ?> (<?= esc_html($p['user_login']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label>بازیکن دوم تیم</label>
                            <select name="team_1_players[]" class="form-control lineup-select" style="width:100%;">
                                <option value="">— انتخاب بازیکن —</option>
                                <?php foreach ($team_1_players as $p): ?>
                                    <option value="<?= esc_attr($p['user_id']) ?>">
                                        <?= esc_html($p['display_name']) ?> (<?= esc_html($p['user_login']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- تیم ۲ -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <?= esc_html($team_2_name) ?>
                    </div>
                    <div class="card-body">
                        <div class="form-group mb-3">
                            <label>بازیکن اول تیم</label>
                            <select name="team_2_players[]" class="form-control lineup-select" style="width:100%;">
                                <option value="">— انتخاب بازیکن —</option>
                                <?php foreach ($team_2_players as $p): ?>
                                    <option value="<?= esc_attr($p['user_id']) ?>"
                                        <?= in_array($p['user_id'], $t2_existing, true) ? 'selected' : '' ?>>
                                        <?= esc_html($p['display_name']) ?> (<?= esc_html($p['user_login']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label>بازیکن دوم تیم</label>
                            <select name="team_2_players[]" class="form-control lineup-select" style="width:100%;">
                                <option value="">— انتخاب بازیکن —</option>
                                <?php foreach ($team_2_players as $p): ?>
                                    <option value="<?= esc_attr($p['user_id']) ?>">
                                        <?= esc_html($p['display_name']) ?> (<?= esc_html($p['user_login']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-primary">
                💾 <?= $has_existing ? 'ذخیره تغییرات' : 'ذخیره و رفتن به قضاوت' ?>
            </button>

            <?php if ($has_existing): ?>
                <a href="?mehr_panel_param=rfe_display_frames&game_id=<?= esc_attr($game_id) ?>&skip_lineup=1" class="btn btn-success">
                    ▶️ رفتن به قضاوت (بدون تغییر)
                </a>
            <?php endif; ?>

            <a href="<?= \AsInc\Helper::route('rfe_display_games_judge') ?>" class="btn btn-secondary">
                انصراف
            </a>
        </div>
    </form>
</div>

<script src="<?= AS_DIR_VIEW_URL ?>plugins/select2/select2.min.js"></script>

<script>
    window.addEventListener('load', function () {
        if (typeof jQuery === 'undefined') return;
        var $ = jQuery;

        if (typeof $.fn.select2 === 'undefined') return;

        // Init Select2
        $('.lineup-select').select2({
            placeholder: '— انتخاب بازیکن —',
            allowClear: true,
            width: '100%',
            dir: 'rtl'
        });

        // چک روی submit
        $('#lineup-form').on('submit', function (e) {
            var selected = [];
            var allSelects = $('.lineup-select');
            var hasDuplicate = false;
            var allFilled = true;

            allSelects.each(function () {
                var val = $(this).val();
                if (!val) {
                    allFilled = false;
                    return;
                }
                if (selected.indexOf(val) !== -1) {
                    hasDuplicate = true;
                    return false;
                }
                selected.push(val);
            });

            if (!allFilled) {
                e.preventDefault();
                alert('❌ لطفاً هر ۴ بازیکن را انتخاب کنید.');
                return false;
            }

            if (hasDuplicate) {
                e.preventDefault();
                alert('❌ یک بازیکن نمی‌تواند در دو جایگاه باشد.');
                return false;
            }
        });
    });
</script>