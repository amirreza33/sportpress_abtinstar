<?php
$frame_id        = $data['frame_id'];
$game_id         = $data['game_id'];
$match_id        = $data['match_id'];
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

<!-- فقط CSS از CDN (JS رو از layout می‌گیریم) -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<div class="container mt-4">
    <h3 class="mb-4">
        <?= $has_existing ? '✏️ ویرایش ترکیب بازیکنان' : '🎯 انتخاب بازیکنان این فریم' ?>
    </h3>

    <?= $display_notice ?>

    <div class="alert alert-info">
        <strong>فریم:</strong> <?= esc_html(get_the_title($frame_id)) ?><br>
        <strong>تیم‌ها:</strong> <?= esc_html($team_1_name) ?> vs <?= esc_html($team_2_name) ?>
    </div>

    <form method="post" action="" id="frame-lineup-form">
        <input type="hidden" name="mehr_panel_param" value="rfe_judge_game_board">
        <input type="hidden" name="frame_id" value="<?= esc_attr($frame_id) ?>">

        <div class="row">
            <!-- تیم ۱ -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <?= esc_html($team_1_name) ?>
                    </div>
                    <div class="card-body">
                        <?php
                        $t1_count = max(2, count($t1_existing));
                        for ($i = 0; $i < $t1_count; $i++):
                            $selected_val = $t1_existing[$i] ?? '';
                            ?>
                            <div class="form-group mb-3">
                                <label>بازیکن <?= $i + 1 ?> تیم</label>
                                <select name="team_1_players[]" class="form-control frame-lineup-select" style="width:100%;">
                                    <option value="">— انتخاب بازیکن —</option>
                                    <?php foreach ($team_1_players as $p): ?>
                                        <option value="<?= esc_attr($p['user_id']) ?>"
                                            <?= ((int) $p['user_id'] === (int) $selected_val) ? 'selected' : '' ?>>
                                            <?= esc_html($p['display_name']) ?> (<?= esc_html($p['user_login']) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        <?php endfor; ?>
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
                        <?php
                        $t2_count = max(2, count($t2_existing));
                        for ($i = 0; $i < $t2_count; $i++):
                            $selected_val = $t2_existing[$i] ?? '';
                            ?>
                            <div class="form-group mb-3">
                                <label>بازیکن <?= $i + 1 ?> تیم</label>
                                <select name="team_2_players[]" class="form-control frame-lineup-select" style="width:100%;">
                                    <option value="">— انتخاب بازیکن —</option>
                                    <?php foreach ($team_2_players as $p): ?>
                                        <option value="<?= esc_attr($p['user_id']) ?>"
                                            <?= ((int) $p['user_id'] === (int) $selected_val) ? 'selected' : '' ?>>
                                            <?= esc_html($p['display_name']) ?> (<?= esc_html($p['user_login']) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" name="save_frame_lineup" value="1" class="btn btn-primary">
                💾 <?= $has_existing ? 'ذخیره تغییرات' : 'ذخیره و رفتن به قضاوت' ?>
            </button>

            <?php if ($has_existing): ?>
                <button type="submit" name="start_judging" value="1" class="btn btn-success">
                    ▶️ شروع قضاوت (بدون تغییر)
                </button>
            <?php endif; ?>

            <a href="<?= \AsInc\Helper::route('rfe_display_frames') ?>&game_id=<?= esc_attr($game_id) ?>" class="btn btn-secondary">
                انصراف
            </a>
        </div>
    </form>
</div>

<script>
    // ⚠️ Select2 خودش از یه جای دیگه init می‌شه. ما فقط چک می‌کنیم و اگه نیاز بود، تنظیمات رو اعمال می‌کنیم.
    window.addEventListener('load', function () {

        if (typeof jQuery === 'undefined') return;
        var $ = jQuery;

        if (typeof $.fn.select2 === 'undefined') {
            console.error('❌ Select2 لود نشده!');
            return;
        }

        if ($('.frame-lineup-select').length === 0) return;

        // ============ چک: آیا Select2 init شده؟ ============
        setTimeout(function () {
            // چک کن هر سلکت Select2 شده
            $('.frame-lineup-select').each(function () {
                var $this = $(this);
                if (!$this.hasClass('select2-hidden-accessible')) {
                    // اگه init نشده بود، این‌بار خودمون init می‌کنیم
                    $this.select2({
                        placeholder: '— انتخاب بازیکن —',
                        allowClear: true,
                        width: '100%',
                        dir: 'rtl',
                        language: {
                            noResults: function () { return 'بازیکنی یافت نشد'; },
                            searching: function () { return 'در حال جستجو...'; }
                        }
                    });
                }
            });

            console.log('✅ Frame lineup Select2 status checked');

            // چک نهایی: اگه بیش از ۱ container هست، اضافی رو حذف کن
            $('.frame-lineup-select').each(function () {
                var $containers = $(this).nextAll('.select2-container');
                if ($containers.length > 1) {
                    $containers.slice(1).remove();
                    console.log('✅ Removed extra container');
                }
            });
        }, 800); // یه تأخیر کوتاه تا init خودکار تموم بشه

        // ============ چک روی submit ============
        $('#frame-lineup-form').on('submit', function (e) {
            var activeName = $(document.activeElement).attr('name');
            var isSave = (activeName === 'save_frame_lineup');

            if (!isSave) {
                return true;
            }

            var selected = [];
            var hasDuplicate = false;
            var allFilled = true;

            $('.frame-lineup-select').each(function () {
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
                alert('❌ لطفاً همه‌ی بازیکنان را انتخاب کنید.');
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