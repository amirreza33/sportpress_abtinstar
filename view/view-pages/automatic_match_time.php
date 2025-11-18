<?php
$controller = new \App\controller\automatic_match_time();
?>
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL ?>plugins/select2/select2.min.css">
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL ?>assets/css/automatic_match_time.css">
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL ?>assets/css/jalalidatepicker.min.css">
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL ?>assets/css/select2-custom.css">

<div class="row">
    <section class="col-lg-12">
        <?php echo $data["display_notice"]; ?>
    </section>
</div>

<div class="container mt-5">

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><?= $data['title'] ?? "ثبت اتوماتیک زمان مسابقات" ?></h3>
                </div>
                <div class="card-body">
                    <form method="post" action="" id="registerCompetitionForm" class="mb-4">
                        <div class="row g-3">

                            <!-- نام مسابقه -->
                            <div class="col-md-4">
                                <label for="competitionId" class="form-label">نام مسابقه</label>
                                <select class="form-control select2" id="competitionId" name="competition_id" dir="rtl" required>
                                    <option value="">انتخاب مسابقه...</option>
                                    <?php
                                    foreach ($data['matches'] as $match){
                                    ?>
                                        <option value="<?= $match['ID'] ?>"><?= $match['title'] ?? '' ?></option>
                                    <?php } ?>
                                </select>
                            </div>

                            <!-- تعداد میز -->
                            <div class="col-md-4">
                                <label for="competitionTableCount" class="form-label">تعداد میز</label>
                                <input type="number" class="form-control" id="competitionTableCount" name="competition_table_count" placeholder="تعداد میز را وارد کنید" required
                                       value="<?php echo isset($data['formData']['competition_table_count']) ? htmlspecialchars($data['formData']['competition_table_count']) : ''; ?>">
                            </div>

                            <!-- مدت زمان هر بازی -->
                            <div class="col-md-4">
                                <label for="competitionDuration" class="form-label">مدت زمان هر بازی(دقیقه)</label>
                                <input type="number" class="normal-example form-control" id="competitionDuration" placeholder="30" name="competition_duration" required
                                       value="<?php echo isset($data['formData']['competition_duration']) ? htmlspecialchars($data['formData']['competition_duration']) : ''; ?>">
                            </div>
                        </div>

                        <div class="row g-3 mt-3 time-row">
                            <!-- تاریخ شروع مسابقه -->
                            <div class="col-md-4">
                                <label for="startDate" class="form-label">تاریخ شروع مسابقه</label>
                                <input data-jdp class="form-control" id="startDate" name="start_date" placeholder="تاریخ شروع مسابقه" required
                                       value="<?php echo isset($data['formData']['start_date']) ? intval($data['formData']['start_date']) : ''; ?>">
                            </div>

                            <!-- تاریخ پایان مسابقه -->
                            <div class="col-md-4">
                                <label for="endDate" class="form-label">تاریخ پایان مسابقه</label>
                                <input data-jdp class="form-control" id="endDate" name="end_date" placeholder="تاریخ پایان مسابقه" required
                                       value="<?php echo isset($data['formData']['end_date']) ? intval($data['formData']['end_date']) : ''; ?>">
                            </div>

                        </div>

                        <div id="timeSectionsContainer">
                            <div class="row g-3 mt-3 time-row">
                                <!-- ساعت شروع مسابقه -->
                                <div class="col-md-4">
                                    <label for="startDate" class="form-label">ساعت شروع مسابقه</label>
                                    <input data-jdp data-jdp-only-time class="form-control" id="startTime" name="start_time[]" placeholder="ساعت شروع مسابقه" required
                                           value="<?php echo isset($data['formData']['start_time']) ? intval($data['formData']['start_time']) : ''; ?>">
                                </div>

                                <!-- تاریخ پایان مسابقه -->
                                <div class="col-md-4">
                                    <label for="endTime" class="form-label">ساعت پایان مسابقه</label>
                                    <input data-jdp data-jdp-only-time class="form-control" id="endTime" name="end_time[]" placeholder="ساعت پایان مسابقه" required
                                           value="<?php echo isset($data['formData']['end_time']) ? intval($data['formData']['end_time']) : ''; ?>">
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label">  </label>
                                    <div class="btn-action ak-btn-action">+</div>
                                </div>


                            </div>
                        </div>

                        <div class="row g-3 mt-3">
                            <!-- دکمه ثبت -->
                            <div class="col-md-4 d-flex align-items-end">
                                <button type="submit" name="insertmatch" value="1" class="btn btn-primary w-100">ثبت</button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

</div>

<script type="text/javascript" src="<?= AS_DIR_VIEW_URL ?>plugins/jquery/jquery.min.js"></script>
<script type="text/javascript" src="<?= AS_DIR_VIEW_URL ?>assets/js/jalalidatepicker.min.js"></script>
<script type="text/javascript" src="<?= AS_DIR_VIEW_URL ?>assets/js/automatic_match_time.js"></script>
<script type="text/javascript" src="<?= AS_DIR_VIEW_URL ?>assets/js/customizejalalidate.js"></script>