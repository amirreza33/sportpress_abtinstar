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

    <?php if (!empty($data['tableType'])) { ?>
        <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">نمایش جدول</h3>
                </div>
                <div class="card-body">
                    <form method="post" action="" id="searchCompetitionForm" class="mb-4">

                        <div class="row g-3 mt-3">
                            <!-- دکمه ثبت -->
                            <div class="col-md-4 d-flex align-items-end">
                                <div class="col-md-4">
                                   <label for="competitionType" class="form-label">نوع بازی ها</label>
                                   <select class="form-control" id="competitionType" name="competition_type" dir="rtl" required>
                                       <?php
                                       foreach ($data['tableType'] as $type){
                                       ?>
                                           <option value="<?= $type['status'] ?>" <?php if ($type['status'] == $data['typeSchedule']){  ?> selected <?php } ?>><?php echo $type['value'] ?></option>
                                       <?php } ?>
                                   </select>
                                </div>
                                <button type="submit" name="insertmatchtype" value="1" class="btn btn-primary w-100">جست و  جو</button>
                            </div>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
    <?php } ?>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><?= $data['title'] ?? "ثبت اتوماتیک زمان مسابقات" ?></h3>
                </div>
                <div class="card-body">
                    <form method="post" action="" id="registerCompetitionForm" class="mb-4">
                        <input type="hidden" value="<?php echo $data['typeSchedule'] ?>" name="typeSchedule">
                        <div class="row g-3">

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
                                <input autocomplete="off" data-jdp class="form-control" id="startDate" name="start_date" placeholder="تاریخ شروع مسابقه" required
                                       value="<?php echo isset($data['formData']['start_date']) ? $data['formData']['start_date'] : ''; ?>">
                            </div>

                            <!-- تاریخ پایان مسابقه -->
                            <div class="col-md-4">
                                <label for="endDate" class="form-label">تاریخ پایان مسابقه</label>
                                <input autocomplete="off" data-jdp class="form-control" id="endDate" name="end_date" placeholder="تاریخ پایان مسابقه" required
                                       value="<?php echo isset($data['formData']['end_date']) ? $data['formData']['end_date'] : ''; ?>">
                            </div>

                        </div>

                        <div id="timeSectionsContainer">

                            <?php if (!empty($data['formData']['time'])) { ?>
                                <?php foreach ($data['formData']['time'] as $i => $t): ?>
                                <div class="row g-3 mt-3 time-row">
                                <!-- ساعت شروع مسابقه -->
                                    <div class="col-md-4">
                                        <label for="startDate" class="form-label">ساعت شروع مسابقه</label>
                                        <input autocomplete="off" data-jdp data-jdp-only-time class="form-control" id="startTime" name="time[0][start_time]" placeholder="ساعت شروع مسابقه" required
                                               value="<?php echo $t['start_time'] ?>">
                                    </div>

                                    <!-- تاریخ پایان مسابقه -->
                                    <div class="col-md-4">
                                        <label for="endTime" class="form-label">ساعت پایان مسابقه</label>
                                        <input data-jdp data-jdp-only-time class="form-control" id="endTime" name="time[0][end_time]" placeholder="ساعت پایان مسابقه" required
                                               value="<?php echo $t['end_time'] ?>" autocomplete="off">
                                    </div>

                                    <?php if($i == 0 && count($data['formData']['time']) > 1){ ?>
                                        <div class="col-md-2">
                                            <label class="form-label">  </label>
                                            <div class="btn-action ak-btn-action bg-danger">-</div>
                                        </div>
                                    <?php }else{  ?>
                                        <div class="col-md-2">
                                            <label class="form-label">  </label>
                                            <div class="btn-action ak-btn-action">+</div>
                                        </div>
                                    <?php } ?>
                            </div>
                            <?php endforeach; ?>
                            <?php } else { ?>
                                <div class="row g-3 mt-3 time-row">
                                    <!-- ساعت شروع مسابقه -->
                                    <div class="col-md-4">
                                        <label for="startDate" class="form-label">ساعت شروع مسابقه</label>
                                        <input autocomplete="off" data-jdp data-jdp-only-time class="form-control" id="startTime" name="time[0][start_time]" placeholder="ساعت شروع مسابقه" required
                                               value="">
                                    </div>

                                    <!-- تاریخ پایان مسابقه -->
                                    <div class="col-md-4">
                                        <label for="endTime" class="form-label">ساعت پایان مسابقه</label>
                                        <input data-jdp data-jdp-only-time class="form-control" id="endTime" name="time[0][end_time]" placeholder="ساعت پایان مسابقه" required
                                               value="" autocomplete="off">
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label">  </label>
                                        <div class="btn-action ak-btn-action">+</div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>

                        <div class="row g-3 mt-3">
                            <!-- دکمه ثبت -->
                            <div class="col-md-4 d-flex align-items-end">
                                <button type="submit" name="insertmatch" value="1" class="btn btn-primary w-100">ثبت</button>
                            </div>
                        </div>

                    </form>
                    <div style="overflow-x:auto">
                    <table class="mt-3 table table-bordered" style="display: inline-table">
                        <thead>
                        <tr>
                            <th>شماره راند</th>
                            <th>نوع بازی</th>
                            <th>پوزیشن بازیکن 1</th>
                            <th>پوزیشن بازیکن 2</th>
                            <th>بازیکن شماره 1</th>
                            <th>بازیکن شماره 2</th>
                            <th>  تاریخ شروع بازی</th>
                            <th>  تاریخ پایان بازی</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if (!empty($data['games'])): ?>
                            <?php foreach ($data['games'] as $game): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($game['round_number']); ?></td>
                                    <td><?php echo htmlspecialchars($game['game_type']); ?></td>
                                    <td><?php echo htmlspecialchars($game['player_1_position']); ?></td>
                                    <td><?php echo htmlspecialchars($game['player_2_position']); ?></td>
                                    <td><?php echo htmlspecialchars($game['player_1']['name'] ?? 'نامشخص'); ?></td>
                                    <td><?php echo htmlspecialchars($game['player_2']['name'] ?? 'نامشخص'); ?></td>
                                    <td dir="ltr"><?php echo htmlspecialchars($game['start_date']); ?></td>
                                    <td dir="ltr"><?php echo htmlspecialchars($game['end_date']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" class="text-center">مسابقه‌ای یافت نشد.</td>
                            </tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                    </div>
                </div>
            </div>
        </div>
    </div>


<script type="text/javascript" src="<?= AS_DIR_VIEW_URL ?>plugins/jquery/jquery.min.js"></script>
<script type="text/javascript" src="<?= AS_DIR_VIEW_URL ?>assets/js/jalalidatepicker.min.js"></script>
<script type="text/javascript" src="<?= AS_DIR_VIEW_URL ?>assets/js/automatic_match_time.js"></script>
<script type="text/javascript" src="<?= AS_DIR_VIEW_URL ?>assets/js/customizejalalidate.js"></script>