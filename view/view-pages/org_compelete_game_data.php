<?php
// $game_id, $formData, $referees, $display_notice از کنترلر ارسال شده‌اند
$display_notice = $data["display_notice"] ;
$formData = $data["formData"] ;
$game_id = $data["game_id"] ;
$referees = $data["referees"] ;
?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<div class="container mt-5">
    <div class="row">
        <section class="col-lg-12">
            <?php echo $display_notice; ?>
        </section>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>ثبت زمان، مکان و داور بازی</h3>
        </div>
        <div class="card-body">
            <form method="post" action="" id="editGameInfoForm">
                <input type="hidden" name="game_id" value="<?php echo intval($game_id); ?>">
                <div class="mb-3">
                    <label for="address" class="form-label">زمان مسابقه</label>
                    <input type="text" class="form-control" placeholder="13:30" id="address" name="time" rows="3" value="<?php echo htmlspecialchars($formData['time'] ?? ''); ?>" required />
                </div>
                <div class="mb-3">
                    <label for="address" class="form-label"> مکان مسابقه مانند ادرس و توضیحات</label>
                    <textarea class="form-control" id="address" name="address" rows="3" required><?php echo htmlspecialchars($formData['address'] ?? ''); ?></textarea>
                </div>



                <button type="submit" name="save_game_info" value="1" class="btn btn-primary">ذخیره</button>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    jQuery(document).ready(function($){
        $('.select2').select2({
            width: '100%'
        });
    });
</script>
