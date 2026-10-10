<?php
$match_id       = $data['match_id'];
$league_type    = $data['league_type'];
$first_pairs    = $data['first_pairs'];
$second_pairs   = $data['second_pairs'] ?? [];
$select_options = $data['select_options'];
$units_count    = $data['units_count'];
$display_notice = $data['display_notice'];

// آماده‌سازی داده‌ی مشترک برای Select2
$select_data = [['id' => '', 'text' => 'انتخاب...']];
foreach ($select_options as $opt) {
    $select_data[] = [
        'id'   => (string) $opt['id'],
        'text' => $opt['name'],
    ];
}
?>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<div class="container mt-4">
    <h3 class="mb-4">
        ساخت بازی‌های لیگ - مسابقه شماره <?= htmlspecialchars($match_id) ?>
        <small class="text-muted">
            (<?= $league_type === 'double' ? 'رفت و برگشت' : 'رفت' ?>)
        </small>
    </h3>

    <?= $display_notice ?>

    <form method="post" action="" id="league-form">
        <input type="hidden" name="match_id" value="<?= $match_id ?>">
        <input type="hidden" name="league_type" value="<?= $league_type ?>">

        <div class="mb-3">
            <button type="button" id="random_first_btn" class="btn btn-warning">
                🎲 رندوم رفت
            </button>

            <?php if ($league_type === 'double' && !empty($second_pairs)): ?>
                <button type="button" id="random_second_btn" class="btn btn-info">
                    🎲 رندوم برگشت
                </button>
                <button type="button" id="random_both_btn" class="btn btn-warning">
                    🎲 رندوم هر دو
                </button>
            <?php endif; ?>

            <button type="button" id="clear_btn" class="btn btn-secondary">
                🗑️ پاک کردن همه
            </button>
        </div>

        <!-- ========== بخش رفت ========== -->
        <h5 class="mt-4 mb-2">🟢 بازی‌های رفت</h5>
        <div class="table-responsive">
            <table class="table table-bordered" id="first-leg-table">
                <thead>
                <tr>
                    <th>#</th>
                    <th>طرف اول</th>
                    <th></th>
                    <th>طرف دوم</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($first_pairs as $index => $pair): ?>
                    <tr class="first-leg-row">
                        <td><?= $index + 1 ?></td>
                        <td>
                            <select name="pairs[<?= $pair['key'] ?>][unit_1]" class="form-control league-select first-select" style="width:100%;"></select>
                        </td>
                        <td class="text-center">vs</td>
                        <td>
                            <select name="pairs[<?= $pair['key'] ?>][unit_2]" class="form-control league-select first-select" style="width:100%;"></select>
                        </td>
                        <input type="hidden" name="pairs[<?= $pair['key'] ?>][leg]" value="first">
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- ========== بخش برگشت (فقط برای double) ========== -->
        <?php if ($league_type === 'double' && !empty($second_pairs)): ?>
            <h5 class="mt-5 mb-2">🔵 بازی‌های برگشت</h5>
            <div class="table-responsive">
                <table class="table table-bordered" id="second-leg-table">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>طرف اول</th>
                        <th></th>
                        <th>طرف دوم</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($second_pairs as $index => $pair): ?>
                        <tr class="second-leg-row">
                            <td><?= $index + 1 ?></td>
                            <td>
                                <select name="pairs[<?= $pair['key'] ?>][unit_1]" class="form-control league-select second-select" style="width:100%;"></select>
                            </td>
                            <td class="text-center">vs</td>
                            <td>
                                <select name="pairs[<?= $pair['key'] ?>][unit_2]" class="form-control league-select second-select" style="width:100%;"></select>
                            </td>
                            <input type="hidden" name="pairs[<?= $pair['key'] ?>][leg]" value="second">
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <div class="form-group mt-3">
            <p class="text-danger">
                توجه: بعد از ثبت، جدول لیگ ساخته می‌شود و قابل ویرایش نخواهد بود.
            </p>
            <button type="submit" name="save_league_games" value="1" class="btn btn-primary">
                ثبت و ساخت بازی‌های لیگ
            </button>
        </div>
    </form>
</div>



<script>
    window.addEventListener('load', function () {
        // یه تأخیر کوتاه تا مطمئن شیم همه‌ی اسکریپت‌های layout اجرا شدن
        setTimeout(function () {

            if (typeof jQuery === 'undefined') {
                console.error('❌ jQuery نیست');
                return;
            }
            var $ = jQuery;

            // اگه Select2 نیست، از نسخه‌ی layout استفاده کن
            // (چون select2.full.min.js توی layout هست)
            if (typeof $.fn.select2 === 'undefined') {
                console.error('❌ Select2 نیست');
                return;
            }

            console.log('✅ jQuery و Select2 آماده‌ست');

            // ============ داده ============
            var SELECT_DATA = <?= json_encode($select_data, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
            var LEAGUE_TYPE = <?= json_encode($league_type) ?>;
            var UNIT_IDS    = <?= json_encode(array_map(function($o){ return (string)$o['id']; }, $select_options)) ?>;

            // ============ destroy Select2 های قبلی ============
            $('.league-select').each(function () {
                if ($(this).hasClass('select2-hidden-accessible')) {
                    try { $(this).select2('destroy'); } catch (e) {}
                }
            });

            // ============ init ============
            $('.league-select').select2({
                data: SELECT_DATA,
                placeholder: 'انتخاب...',
                allowClear: true,
                width: '100%',
                dir: 'rtl'
            });

            console.log('✅ Select2 init شد روی ' + $('.league-select').length + ' سلکت');

            // ============ توابع کمکی ============
            function shuffleArray(arr) {
                var a = arr.slice();
                for (var i = a.length - 1; i > 0; i--) {
                    var j = Math.floor(Math.random() * (i + 1));
                    var tmp = a[i]; a[i] = a[j]; a[j] = tmp;
                }
                return a;
            }

            function generateSingleLeg(teams) {
                var list = teams.slice();
                if (list.length % 2 !== 0) list.push(null);

                var n        = list.length;
                var fixed    = list[0];
                var rotating = list.slice(1);

                var matches = [];
                var rounds  = n - 1;

                for (var r = 0; r < rounds; r++) {
                    var opponent = rotating[0];
                    if (fixed !== null && opponent !== null) {
                        matches.push([fixed, opponent]);
                    }
                    for (var i = 1; i < n / 2; i++) {
                        var a = rotating[i];
                        var b = rotating[rotating.length - i];
                        if (a !== null && b !== null) {
                            matches.push([a, b]);
                        }
                    }
                    var last = rotating.pop();
                    rotating.unshift(last);
                }
                return matches;
            }

            function fillLeg(selector, pairs) {
                var $selects = $(selector);
                $selects.each(function () { $(this).val(null).trigger('change'); });

                for (var i = 0; i < pairs.length; i++) {
                    var idx1 = i * 2;
                    var idx2 = i * 2 + 1;
                    if (idx1 < $selects.length) $($selects[idx1]).val(String(pairs[i][0])).trigger('change');
                    if (idx2 < $selects.length) $($selects[idx2]).val(String(pairs[i][1])).trigger('change');
                }
            }

            // ============ دکمه‌ها ============
            $('#random_first_btn').on('click', function () {
                if (!UNIT_IDS || UNIT_IDS.length < 2) {
                    alert('حداقل ۲ بازیکن/تیم لازم است.');
                    return;
                }
                var shuffled = shuffleArray(UNIT_IDS);
                var pairs    = generateSingleLeg(shuffled);
                fillLeg('.first-select', pairs);
            });

            $('#random_second_btn').on('click', function () {
                if (!UNIT_IDS || UNIT_IDS.length < 2) {
                    alert('حداقل ۲ بازیکن/تیم لازم است.');
                    return;
                }
                var shuffled = shuffleArray(UNIT_IDS);
                var pairs    = generateSingleLeg(shuffled);
                fillLeg('.second-select', pairs);
            });

            $('#random_both_btn').on('click', function () {
                if (!UNIT_IDS || UNIT_IDS.length < 2) {
                    alert('حداقل ۲ بازیکن/تیم لازم است.');
                    return;
                }
                var firstShuffled = shuffleArray(UNIT_IDS);
                var firstPairs    = generateSingleLeg(firstShuffled);
                fillLeg('.first-select', firstPairs);

                if (LEAGUE_TYPE === 'double') {
                    var secondShuffled = shuffleArray(UNIT_IDS);
                    var secondPairs    = generateSingleLeg(secondShuffled);
                    fillLeg('.second-select', secondPairs);
                }
            });

            $('#clear_btn').on('click', function () {
                $('.league-select').val(null).trigger('change');
            });

        }, 500); // تأخیر ۵۰۰ میلی‌ثانیه
    });
</script>