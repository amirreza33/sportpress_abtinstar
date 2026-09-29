<?php
$match_id       = $data['match_id'];
$league_type    = $data['league_type'];
$first_pairs    = $data['first_pairs'];
$second_pairs   = $data['second_pairs'] ?? [];
$select_options = $data['select_options'];
$units_count    = $data['units_count'];
$display_notice = $data['display_notice'];
?>

<link href="<?= AS_DIR_VIEW_URL ?>plugins/select2/select2.min.css" rel="stylesheet">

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
                            <select name="pairs[<?= $pair['key'] ?>][unit_1]" class="form-control league-select first-select" style="width:100%;">
                                <option value="">انتخاب...</option>
                                <?php foreach ($select_options as $opt): ?>
                                    <option value="<?= $opt['id'] ?>"><?= htmlspecialchars($opt['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td class="text-center">vs</td>
                        <td>
                            <select name="pairs[<?= $pair['key'] ?>][unit_2]" class="form-control league-select first-select" style="width:100%;">
                                <option value="">انتخاب...</option>
                                <?php foreach ($select_options as $opt): ?>
                                    <option value="<?= $opt['id'] ?>"><?= htmlspecialchars($opt['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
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
                                <select name="pairs[<?= $pair['key'] ?>][unit_1]" class="form-control league-select second-select" style="width:100%;">
                                    <option value="">انتخاب...</option>
                                    <?php foreach ($select_options as $opt): ?>
                                        <option value="<?= $opt['id'] ?>"><?= htmlspecialchars($opt['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td class="text-center">vs</td>
                            <td>
                                <select name="pairs[<?= $pair['key'] ?>][unit_2]" class="form-control league-select second-select" style="width:100%;">
                                    <option value="">انتخاب...</option>
                                    <?php foreach ($select_options as $opt): ?>
                                        <option value="<?= $opt['id'] ?>"><?= htmlspecialchars($opt['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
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

<script src="<?= AS_DIR_VIEW_URL ?>plugins/select2/select2.min.js"></script>

<script>
    window.addEventListener('load', function () {

        if (typeof jQuery === 'undefined') {
            console.error('❌ jQuery لود نشده!');
            return;
        }
        var $ = jQuery;

        if (typeof $.fn.select2 === 'undefined') {
            console.error('❌ Select2 لود نشده!');
            return;
        }

        // Init Select2
        $('.league-select').select2({
            placeholder: 'انتخاب...',
            allowClear: true,
            width: '100%',
            dir: 'rtl'
        });

        var LEAGUE_TYPE = <?= json_encode($league_type) ?>;
        var UNIT_IDS    = <?= json_encode(array_column($select_options, 'id')) ?>;

        // ============== Fisher-Yates shuffle ==============
        function shuffleArray(arr) {
            var a = arr.slice();
            for (var i = a.length - 1; i > 0; i--) {
                var j = Math.floor(Math.random() * (i + 1));
                var tmp = a[i]; a[i] = a[j]; a[j] = tmp;
            }
            return a;
        }

        // ============== Circle Method برای یه leg ==============
        function generateSingleLeg(teams) {
            var list = teams.slice();

            // اگه فرد بود، BYE اضافه کن
            if (list.length % 2 !== 0) {
                list.push(null);
            }

            var n        = list.length;
            var fixed    = list[0];               // تیم ثابت (اولی)
            var rotating = list.slice(1);         // بقیه توی آرایه‌ی چرخشی

            var matches = [];
            var rounds  = n - 1;

            for (var r = 0; r < rounds; r++) {
                // تیم ثابت با اولین عضو rotating
                var opponent = rotating[0];
                if (fixed !== null && opponent !== null) {
                    matches.push([fixed, opponent]);
                }

                // بقیه دو به دو (از دو طرف rotating به وسط)
                for (var i = 1; i < n / 2; i++) {
                    var a = rotating[i];
                    var b = rotating[rotating.length - i];
                    if (a !== null && b !== null) {
                        matches.push([a, b]);
                    }
                }

                // چرخش rotating: آخر به اول
                var last = rotating.pop();
                rotating.unshift(last);
            }

            return matches;
        }

        // ============== پر کردن سلکت‌های یه جدول ==============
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

        // ============== دکمه: رندوم رفت ==============
        $('#random_first_btn').on('click', function () {
            if (!UNIT_IDS || UNIT_IDS.length < 2) {
                alert('حداقل ۲ بازیکن/تیم لازم است.');
                return;
            }
            var shuffled = shuffleArray(UNIT_IDS);
            var pairs    = generateSingleLeg(shuffled);
            fillLeg('.first-select', pairs);
        });

        // ============== دکمه: رندوم برگشت ==============
        $('#random_second_btn').on('click', function () {
            if (!UNIT_IDS || UNIT_IDS.length < 2) {
                alert('حداقل ۲ بازیکن/تیم لازم است.');
                return;
            }
            var shuffled = shuffleArray(UNIT_IDS);
            var pairs    = generateSingleLeg(shuffled);
            fillLeg('.second-select', pairs);
        });

        // ============== دکمه: رندوم هر دو ==============
        $('#random_both_btn').on('click', function () {
            if (!UNIT_IDS || UNIT_IDS.length < 2) {
                alert('حداقل ۲ بازیکن/تیم لازم است.');
                return;
            }

            var firstShuffled  = shuffleArray(UNIT_IDS);
            var firstPairs     = generateSingleLeg(firstShuffled);
            fillLeg('.first-select', firstPairs);

            if (LEAGUE_TYPE === 'double') {
                var secondShuffled = shuffleArray(UNIT_IDS);
                var secondPairs    = generateSingleLeg(secondShuffled);
                fillLeg('.second-select', secondPairs);
            }
        });

        // ============== دکمه: پاک کردن ==============
        $('#clear_btn').on('click', function () {
            $('.league-select').val(null).trigger('change');
        });

    });
</script>