<?php
// $game_id, $formData, $referees, $display_notice از کنترلر ارسال شده‌اند
$display_notice = $data["display_notice"] ;
$formData = $data["formData"] ;
$game_id = $data["game_id"] ;
$referees = $data["referees"] ;
$schedule = $data["schedule"] ;
?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL ?>assets/css/jalalidatepicker.min.css">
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
                <div class="row g-3 mt-3 time-row">
                    <!-- تاریخ شروع مسابقه -->
                    <div class="col-md-4">
                        <label for="startDate" class="form-label">تاریخ شروع مسابقه</label>
                        <input autocomplete="off" data-jdp class="form-control" id="startDate" name="start_date" placeholder="تاریخ شروع مسابقه" required
                               value="<?php echo isset($formData['start_date']) ? $formData['start_date'] : ''; ?>">
<!--                               value="--><?php //echo isset($schedule['start_date']) ? $schedule['start_date'] : ''; ?><!--">-->
                    </div>

                    <!-- تاریخ پایان مسابقه -->
                    <div class="col-md-4">
                        <label for="endDate" class="form-label">تاریخ پایان مسابقه</label>
                        <input autocomplete="off" data-jdp class="form-control" id="endDate" name="end_date" placeholder="تاریخ پایان مسابقه" required
                               value="<?php echo isset($formData['end_date']) ? $formData['end_date'] : ''; ?>">
<!--                               value="--><?php //echo isset($schedule['end_date']) ? $schedule['end_date'] : ''; ?><!--">-->
                    </div>

                </div>
                <div id="timeSectionsContainer">
                        <div class="row g-3 mt-3 time-row">
                            <!-- ساعت شروع مسابقه -->
                            <div class="col-md-4">
                                <label for="startDate" class="form-label">ساعت شروع مسابقه</label>
                                <input autocomplete="off" data-jdp data-jdp-only-time class="form-control" id="startTime" name="start_time" placeholder="ساعت شروع مسابقه" required
                                       value="<?php echo isset($formData['start_time']) ? $formData['start_time'] : ''; ?>">
<!--                                       value="--><?php //echo isset($schedule['start_time']) ? $schedule['start_time'] : ''; ?><!--">-->
                            </div>

                            <!-- تاریخ پایان مسابقه -->
                            <div class="col-md-4">
                                <label for="endTime" class="form-label">ساعت پایان مسابقه</label>
                                <input data-jdp data-jdp-only-time class="form-control" id="endTime" name="end_time" placeholder="ساعت پایان مسابقه" required
                                        autocomplete="off" value="<?php echo isset($formData['end_time']) ? $formData['end_time'] : ''; ?>">
                            </div>

                        </div>
                </div>
                <div class="mb-3 mt-3">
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

<script type="text/javascript" src="<?= AS_DIR_VIEW_URL ?>plugins/jquery/jquery.min.js"></script>
<script type="text/javascript" src="<?= AS_DIR_VIEW_URL ?>assets/js/jalalidatepicker.min.js"></script>
<script type="text/javascript" src="<?= AS_DIR_VIEW_URL ?>assets/js/customizejalalidate.js"></script>
