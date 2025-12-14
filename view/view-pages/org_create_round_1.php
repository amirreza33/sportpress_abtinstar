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

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


<script type="text/javascript">
    jQuery(document).ready(function($){

        // اضافه کردن چک‌باکس کنار هر فیلد
        $('#round1-form .form-group.col-md-3').each(function(){
            var $select = $(this).find('select');
            var selectId = $select.attr('id');
            var $label = $(this).find('label');

            // ایجاد چک‌باکس
            var $checkbox = $('<input>', {
                type: 'checkbox',
                class: 'lock-field',
                id: 'lock_' + selectId,
                'data-target': selectId
            });

            // ایجاد لیبل برای چک‌باکس
            var $checkboxLabel = $('<label>', {
                for: 'lock_' + selectId,
                text: ' قفل کردن',
                style: 'margin-right: 10px; font-size: 12px; color: #666;'
            });

            // افزودن چک‌باکس به کنار لیبل اصلی
            $label.after($checkboxLabel).after($checkbox);
        });

        // رویداد کلیک برای پر کردن رندوم
        $('#random_fill_btn').click(function(){
            // لیست تیم‌ها (مقادیر option غیر خالی به جز "rest")
            var teams = [];
            $('#round1-form select').first().find('option').each(function(){
                var val = $(this).val();
                if(val !== '' && val !== 'rest') {
                    teams.push(val);
                }
            });

            var slots = $('#round1-form select').length;
            var teamCount = teams.length;

            // فیلدهای قفل‌شده را شناسایی و از لیست تیم‌های قابل تخصیص حذف می‌کنیم
            var lockedValues = {};
            var lockedPositions = [];

            $('#round1-form .lock-field:checked').each(function(){
                var targetId = $(this).data('target');
                var $select = $('#' + targetId);
                var currentValue = $select.val();

                if(currentValue && currentValue !== 'rest') {
                    // حذف این تیم از لیست تیم‌های قابل تخصیص
                    var index = teams.indexOf(currentValue);
                    if(index !== -1) {
                        teams.splice(index, 1);
                    }
                }

                // ذخیره موقعیت و مقدار فیلد قفل شده
                var position = $select.attr('name').match(/\[(\d+)\]/)[1];
                lockedValues[position] = currentValue;
                lockedPositions.push(parseInt(position));
            });

            // کپی آرایه تیم‌های باقی‌مانده و رندوم کردن
            var shuffled = teams.slice();
            for (let i = shuffled.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [shuffled[i], shuffled[j]] = [shuffled[j], shuffled[i]];
            }

            var restCount = slots - teamCount - lockedPositions.length;
            var restVal = 'rest';

            // ایجاد آرایه نهایی
            var finalArr = new Array(slots);

            // اول مقادیر قفل‌شده را قرار می‌دهیم
            for(var pos in lockedValues) {
                finalArr[pos - 1] = lockedValues[pos];
            }

            // سپس تیم‌های رندوم را در جایگاه‌های خالی قرار می‌دهیم
            var teamIndex = 0;
            for(let i = 0; i < slots; i++) {
                if(!finalArr[i]) {
                    if(teamIndex < shuffled.length) {
                        finalArr[i] = shuffled[teamIndex++];
                    } else {
                        finalArr[i] = restVal;
                    }
                }
            }

            // بررسی برای جلوگیری از استراحت پشت سرهم (برای جایگاه‌های غیرقفل)
            function adjustRestPositions(arr, lockedPositions) {
                for(let attempt = 0; attempt < 100; attempt++) {
                    let hasConsecutive = false;

                    for(let k = 0; k < arr.length - 1; k++) {
                        // اگر هر دو جایگاه قفل نیستند و هر دو rest هستند
                        if(!lockedPositions.includes(k + 1) && !lockedPositions.includes(k + 2) &&
                            arr[k] === restVal && arr[k + 1] === restVal) {
                            hasConsecutive = true;

                            // پیدا کردن جایگاه غیر rest برای جابجایی
                            for(let j = 0; j < arr.length; j++) {
                                if(!lockedPositions.includes(j + 1) && arr[j] !== restVal &&
                                    (j === 0 || arr[j-1] !== restVal) &&
                                    (j === arr.length - 1 || arr[j+1] !== restVal)) {
                                    // جابجایی
                                    [arr[k], arr[j]] = [arr[j], arr[k]];
                                    break;
                                }
                            }
                            break;
                        }
                    }

                    if(!hasConsecutive) return arr;
                }
                return arr;
            }

            finalArr = adjustRestPositions(finalArr, lockedPositions);

            // پر کردن فیلدها
            $('#round1-form select').each(function(index){
                // اگر فیلد قفل شده باشد، مقدار آن را تغییر نمی‌دهیم
                var $checkbox = $('#lock_' + $(this).attr('id'));
                if($checkbox.is(':checked')) {
                    return true; // ادامه به فیلد بعدی
                }

                var val = finalArr[index] || restVal;
                $(this).val(val).trigger('change');

                var selectId = $(this).attr('id');
                if(selectId){
                    var select2ContainerId = 'select2-' + selectId + '-container';
                    $('#' + select2ContainerId).text(
                        val === restVal ? 'استراحت' : $(this).find('option[value="' + val + '"]').text()
                    );
                }

                var option = $(this).find('option[value="' + val + '"]');
                if(option.length){
                    option.prop('selected', true).trigger('click');
                }
            });
        });

        // رویداد تغییر چک‌باکس (تغییر ظاهر فیلد قفل شده)
        $(document).on('change', '.lock-field', function(){
            var targetId = $(this).data('target');
            var $select = $('#' + targetId);
            var $formGroup = $select.closest('.form-group.col-md-3');

            if($(this).is(':checked')) {
                $formGroup.addClass('locked-field');
                $select.prop('disabled', true);
                $select.css({
                    'background-color': '#f0f0f0',
                    'border-color': '#ccc'
                });
            } else {
                $formGroup.removeClass('locked-field');
                $select.prop('disabled', false);
                $select.css({
                    'background-color': '',
                    'border-color': ''
                });
            }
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
