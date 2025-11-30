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
var_dump($teams);

?>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<div class="container mt-4">
    <h3 class="mb-4">انتخاب تیم‌ها برای راند اول جدول حذفی مسابقه شماره <?= htmlspecialchars($match_id) ?></h3>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <form method="post">
        <input type="hidden" name="action" value="import_excel_players">
        <button type="button" id="fill_btn" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#excelModal">پر کردن فیلد ها با اکسل</button>
    </form>

    <div class="modal fade" id="excelModal" tabindex="-1" aria-labelledby="excelModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <form id="excel_upload_form" action="" method="post" enctype="multipart/form-data">
                    <input type="hidden" value="<?php echo $data['match_id'] ?>">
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
    </div>

    <script>

    </script>
        <br><br>
    <?php echo $data["display_notice"]; ?>
    <form method="post" id="round1-form" action="">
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

<script type="text/javascript" >
    jQuery(document).ready(function($){

        $('#random_fill_btn').click(function(){

            // لیست تیم‌ها (مقادیر option غیر خالی به جز "rest")
            var teams = [];
            // از اولین سلکت گزینه‌ها را می‌گیریم چون همه سلکت‌ها یکسان هستند
            $('#round1-form select').first().find('option').each(function(){
                var val = $(this).val();
                if(val !== '' && val !== 'rest') {
                    teams.push(val);
                }
            });

            var slots = $('#round1-form select').length;
            var teamCount = teams.length;

            // کپی آرایه تیم‌ها و رندوم کردن
            var shuffled = teams.slice();
            for (let i = shuffled.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [shuffled[i], shuffled[j]] = [shuffled[j], shuffled[i]];
            }

            var restCount = slots - teamCount;
            var restVal = 'rest';

            var finalArr = [];

            if(restCount <= 0){
                finalArr = shuffled.slice(0, slots);
            } else {
                finalArr = shuffled.slice();
                for(let i=0; i<restCount; i++){
                    finalArr.push(restVal);
                }

                function shuffleNoConsecutiveRests(arr, restVal) {
                    for(let attempt=0; attempt<100; attempt++){
                        for (let i = arr.length - 1; i > 0; i--) {
                            const j = Math.floor(Math.random() * (i + 1));
                            [arr[i], arr[j]] = [arr[j], arr[i]];
                        }
                        let hasConsecutive = false;
                        for(let k=0; k<arr.length-1; k++){
                            if(arr[k] === restVal && arr[k+1] === restVal){
                                hasConsecutive = true;
                                break;
                            }
                        }
                        if(!hasConsecutive) return arr;
                    }
                    return arr;
                }

                finalArr = shuffleNoConsecutiveRests(finalArr, restVal);
            }

            // پر کردن فیلدها
            // پر کردن فیلدها
            $('#round1-form select').each(function(index){
                var val = finalArr[index] || restVal;
                $(this).val(val).trigger('change');

                // ساختن id کانتینر select2 بر اساس id سلکت فعلی
                // فرض می‌کنیم id سلکت به شکل team_select_1, team_select_2, ... است
                var selectId = $(this).attr('id'); // مثلا "team_select_3"
                if(selectId){
                    var select2ContainerId = 'select2-' + selectId + '-container';
                    $('#' + select2ContainerId).text(
                        // اگر مقدار rest است، متن "استراحت" نشان داده شود، در غیر اینصورت متن گزینه انتخاب شده
                        val === restVal ? 'استراحت' : $(this).find('option[value="' + val + '"]').text()
                    );
                }

                // شبیه‌سازی کلیک روی گزینه انتخاب شده
                var option = $(this).find('option[value="' + val + '"]');
                if(option.length){
                    option.prop('selected', true).trigger('click');
                }
            });

        });
    });

</script>
