<?php
// ورودی‌ها:
// $match_id : شناسه مسابقه
// $team_count : تعداد تیم‌ها
// $teams : آرایه تیم‌ها به شکل [team_index => ['post_id'=>..., 'name'=>...]]
// تابع کمکی برای یافتن کوچکترین توان دو بزرگتر یا مساوی تعداد تیم‌ها

$match_id = $data["match_id"] ;
$team_count = $data["team_count"] ;
$teams = $data["teams"] ;

$roun1_team_post = $data["round1_teams"] ;
//$controller = new \App\controller\org_create_round_1();
//$controller->index();

function get_nearest_power_of_two(int $num): int {
    $powers = [2,4,8,16,32,64,128,256];
    foreach ($powers as $p) {
        if ($p >= $num) return $p;
    }
    return 256; // حداکثر 256
}

$round_size = get_nearest_power_of_two($team_count);
$users = $data['users'] ?? [];

?>

<link href="<?= AS_DIR_VIEW_URL ?>plugins/select2/select2.min.css" rel="stylesheet" />
<script src="<?= AS_DIR_VIEW_URL ?>plugins/jquery/jquery.min.js"></script>
<script src="<?= AS_DIR_VIEW_URL ?>plugins/select2/select2.min.js"></script>

<div class="container mt-4">
    <h3 class="mb-4">انتخاب تیم‌ها برای راند اول جدول حذفی مسابقه شماره <?= htmlspecialchars($match_id) ?></h3>

    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <form method="post">
        <input type="hidden" name="action" value="import_excel_players">
        <button type="button" id="fill_btn" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#excelModal">پر کردن فیلد ها با اکسل</button>
    </form>

    <div class="modal fade" id="excelModal" tabindex="-1" aria-labelledby="excelModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <form id="excel_upload_form" action="" method="post" enctype="multipart/form-data">
                    <input type="hidden" value="<?php /*echo $data['match_id'] */?>">
                    <div class="modal-header">
                        <h5 class="modal-title" id="excelModalLabel">آپلود فایل اکسل</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <label class="form-label">فایل اکسل را انتخاب کنید:</label>
                        <input type="file" name="excel_file" class="form-control" />
                        <input type="hidden" name="action" value="register_round1_with_excel">
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">بستن</button>
                        <button type="submit" class="btn btn-primary exel-upload">آپلود</button>
                    </div>
                </form>

            </div>
        </div>
    </div>-->

    <script>

    </script>
        <br><br>
    <?php echo $data["display_notice"]; ?>
    <form method="post" id="round1-form" action="" onsubmit="enableDisabledFields(this)">
        <input type="hidden" name="match_id" value="<?= htmlspecialchars($match_id) ?>" />

        <div class="form-row">
            <?php for ($pos = 1; $pos <= $round_size; $pos++): ?>
                <div class="form-group col-md-3">
                    <label for="team_select_<?= $pos ?>">جایگاه <?= $pos ?></label>
                    <select name="round1_teams[<?= $pos ?>]" id="team_select_<?= $pos ?>" class="form-control  select2" style="width: 100%;">
                        <?php
                        if(!is_array($roun1_team_post)){
                            ?>
                            <option class="showlable" value="">-- انتخاب تیم --</option>

                        <?php
                        }
                        ?>


                        <?php
                        $selected_all = "";
                        foreach ($teams as $team): ?>
                            <?php

                            $selected = "";
                            if (is_array($roun1_team_post)) {
                                if (isset($roun1_team_post[$pos]) && $roun1_team_post[$pos] == $team['post_id']) {
                                    $selected = " selected='selected' ";
                                    $selected_all = " selected='selected' ";
                                }

                            }
                            ?>

                            <option <?= $selected ;?>class="" value="<?= htmlspecialchars($team['post_id']) ?>"><?= htmlspecialchars($team['name']) ?></option>
                        <?php endforeach; ?>
                        <?php if($selected_all == ""){
                            ?>
                            <option selected='selected' value="rest">استراحت</option>
                        <?php
                        }else {
                            ?>
                            <option  value="rest">استراحت</option>
                        <?php
                        }
                        ?>

                    </select>
                </div>
            <?php endfor; ?>
        </div>

        <div class="form-group mt-3">
            <p class="text-danger col-lg-10 text-justify">
                کاربر گرامی دقت فرمایید بعد از زدن دکمه ثبت و ایجاد راند جدول حذفی ایجاد میشود و قابل ویرایش نخواهد بود.
            </p>
            <button type="button" id="random_fill_btn" class="btn btn-warning">پر کردن رندوم فیلدها</button>
            <input type="hidden" name="go_to_create_table_for_team" value="0">

            <button type="submit" name="save_round1" class="btn btn-primary">ثبت راند اول</button>
        </div>
    </form>
</div>

<script src="<?= AS_DIR_VIEW_URL ?>plugins/bootstrap/js/bootstrap.bundle.min.js"></script>


<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('round1-form');
        const randomButton = document.getElementById('random_fill_btn');
        if (!form || !randomButton) return;

        const selects = Array.from(form.querySelectorAll('select'));

        // چک‌باکس‌ها را با DOM خام می‌سازیم تا فرم به jQuery یا CDN خارجی وابسته نباشد.
        selects.forEach(function (select) {
            const group = select.closest('.form-group.col-md-3');
            const label = group ? group.querySelector('label') : null;
            if (!group || !label || document.getElementById('lock_' + select.id)) return;

            const checkbox = document.createElement('input');
            checkbox.type = 'checkbox';
            checkbox.className = 'lock-field';
            checkbox.id = 'lock_' + select.id;
            checkbox.dataset.target = select.id;

            const checkboxLabel = document.createElement('label');
            checkboxLabel.htmlFor = checkbox.id;
            checkboxLabel.textContent = ' قفل کردن';
            checkboxLabel.style.cssText = 'margin-right: 10px; font-size: 12px; color: #666;';

            label.insertAdjacentElement('afterend', checkbox);
            checkbox.insertAdjacentElement('afterend', checkboxLabel);
        });

        function getLockedPositions() {
            const locked = [];
            form.querySelectorAll('.lock-field:checked').forEach(function (checkbox) {
                const select = document.getElementById(checkbox.dataset.target);
                const match = select && select.name.match(/\[(\d+)\]/);
                if (match) locked.push(parseInt(match[1], 10));
            });
            return locked;
        }

        function adjustRestPositions(arr, lockedPositions) {
            for (let attempt = 0; attempt < 100; attempt++) {
                let changed = false;
                for (let i = 0; i < arr.length - 1; i++) {
                    if (arr[i] !== 'rest' || arr[i + 1] !== 'rest') continue;
                    if (lockedPositions.includes(i + 1) || lockedPositions.includes(i + 2)) continue;

                    for (let j = 0; j < arr.length; j++) {
                        if (arr[j] === 'rest' || lockedPositions.includes(j + 1)) continue;
                        const leftOk = j === 0 || arr[j - 1] !== 'rest';
                        const rightOk = j === arr.length - 1 || arr[j + 1] !== 'rest';
                        if (leftOk && rightOk) {
                            [arr[i], arr[j]] = [arr[j], arr[i]];
                            changed = true;
                            break;
                        }
                    }
                    if (changed) break;
                }
                if (!changed) break;
            }
            return arr;
        }

        randomButton.addEventListener('click', function () {
            const firstSelect = selects[0];
            if (!firstSelect) return;

            const teams = Array.from(firstSelect.options)
                .map(function (option) { return option.value; })
                .filter(function (value) { return value && value !== 'rest'; });
            const lockedPositions = getLockedPositions();
            const lockedValues = {};

            form.querySelectorAll('.lock-field:checked').forEach(function (checkbox) {
                const select = document.getElementById(checkbox.dataset.target);
                const match = select && select.name.match(/\[(\d+)\]/);
                if (!select || !match) return;
                const value = select.value;
                if (value && value !== 'rest') {
                    const index = teams.indexOf(value);
                    if (index !== -1) teams.splice(index, 1);
                }
                lockedValues[parseInt(match[1], 10)] = value;
            });

            for (let i = teams.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [teams[i], teams[j]] = [teams[j], teams[i]];
            }

            const result = new Array(selects.length);
            Object.keys(lockedValues).forEach(function (position) {
                result[parseInt(position, 10) - 1] = lockedValues[position];
            });
            let teamIndex = 0;
            result.forEach(function (value, index) {
                if (!value) result[index] = teams[teamIndex++] || 'rest';
            });

            adjustRestPositions(result, lockedPositions);

            selects.forEach(function (select, index) {
                const checkbox = document.getElementById('lock_' + select.id);
                if (checkbox && checkbox.checked) return;
                select.value = result[index] || 'rest';
                select.dispatchEvent(new Event('change', { bubbles: true }));
            });
        });

        form.addEventListener('change', function (event) {
            if (!event.target.classList.contains('lock-field')) return;
            const select = document.getElementById(event.target.dataset.target);
            const group = select ? select.closest('.form-group.col-md-3') : null;
            if (!select || !group) return;
            group.classList.toggle('locked-field', event.target.checked);
            select.disabled = event.target.checked;
        });
    });
    function enableDisabledFields(form) {

        // پیدا کردن تمام inputهای disabled و فعال کردن موقت آنها
        const disabledInputs = form.querySelectorAll('input:disabled, select:disabled, textarea:disabled');

        disabledInputs.forEach(input => {
            input.disabled = false;
        });

        return true;
    }
</script>

<style>
    .lock-field{
        margin-right:10px;
    }
    .locked-field label {
        color: #28a745 !important;
        font-weight: bold;

    }
    .locked-field select {
        float: right;

        border: 2px solid #28a745 !important;

    }
</style>
