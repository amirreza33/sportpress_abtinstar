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
            <h3>ثبت  داور بازی</h3>
        </div>
        <div class="card-body">
            <form method="post" action="" id="editGameInfoForm">
                <input type="hidden" name="game_id" value="<?php echo intval($game_id); ?>">



                <div class="mb-3">
                    <label for="referee" class="form-label">انتخاب داور</label>
                    <select class="form-control select2" id="referee" name="referee" required>
                        <option value="">انتخاب داور...</option>
                        <?php foreach ($referees as $id => $name): ?>
                            <option value="<?php echo esc_attr($id); ?>" <?php echo (isset($formData['referee']) && $formData['referee'] == $id) ? 'selected' : ''; ?>>
                                <?php echo esc_html($name); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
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
