<?php
$controller = new \App\controller\addMatch();
$referees = $data["referees"] ;
?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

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
                    <h3 class="card-title">ثبت مسابقه</h3>
                </div>
                <div class="card-body">
                    <form method="post" action="" id="registerCompetitionForm" class="mb-4">
                        <div class="row g-3">
                            <!-- نام مسابقه -->
                            <div class="col-md-4">
                                <label for="competitionName" class="form-label">نام مسابقه</label>
                                <input type="text" class="form-control" id="competitionName" name="competition_name" placeholder="نام مسابقه را وارد کنید" required
                                       value="<?php echo isset($data['formData']['competition_name']) ? htmlspecialchars($data['formData']['competition_name']) : ''; ?>">
                            </div>
<!--                            <!-- تاریخ برگزاری -->
<!--                            <div class="col-md-4">-->
<!--                                <label for="competitionDate" class="form-label">تاریخ برگزاری</label>-->
<!--                                <input type="text" class="normal-example form-control" id="competitionDate" placeholder="1404-06-24" name="competition_date" required-->
<!--                                       value="--><?php //echo isset($data['formData']['competition_date']) ? htmlspecialchars($data['formData']['competition_date']) : ''; ?><!--">-->
<!--                            </div>-->
                            <!-- سرداور -->
                            <div class="col-md-4">
                                <label for="refereeSelect" class="form-label">سرداور کیست</label>
                                <select class="form-control select2" id="refereeSelect" name="referee" required>
                                    <option value="">انتخاب سرداور...</option>
                                    <?php foreach ($referees as $id => $name): ?>
                                        <option value="<?php echo esc_attr($id); ?>"
                                            <?php echo (isset($data['formData']['head_referee']) && $data['formData']['head_referee'] == $id) ? 'selected' : ''; ?>>
                                            <?php echo esc_html($name); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <!-- نوع رشته مسابقه -->
                            <div class="col-md-4">
                                <label for="competitionType" class="form-label">نوع رشته مسابقه</label>
                                <select class="form-control" id="competitionType" name="competition_type" required>
                                    <option value="">انتخاب رشته...</option>
                                    <option value="sportSnooker" <?php echo (isset($data['formData']['competition_type']) && $data['formData']['competition_type'] == 'sportSnooker') ? 'selected' : ''; ?>>اسنوکر</option>
                                    <option value="sportFoosball" <?php echo (isset($data['formData']['competition_type']) && $data['formData']['competition_type'] == 'sportFoosball') ? 'selected' : ''; ?>>فوتبال دستی</option>
                                    <option value="sportHibal" <?php echo (isset($data['formData']['competition_type']) && $data['formData']['competition_type'] == 'sportHibal') ? 'selected' : ''; ?>>هیبال</option>
                                    <option value="pocket" <?php echo (isset($data['formData']['competition_type']) && $data['formData']['competition_type'] == 'pocket') ? 'selected' : ''; ?>>پاکت</option>
                                </select>
                            </div>
                        </div>

                        <div class="row g-3 mt-3">
                            <!-- هزینه شرکت در مسابقه -->
                            <div class="col-md-4">
                                <label for="competitionCost" class="form-label">هزینه شرکت در مسابقه (تومان)</label>
                                <input type="number" class="form-control" id="competitionCost" name="competition_cost" min="0" placeholder="هزینه به تومان" required
                                       value="<?php echo isset($data['formData']['competition_cost']) ? intval($data['formData']['competition_cost']) : '0'; ?>">
                            </div>
                            <div class="col-md-4">
                                <label for="knockout_table_type" class="form-label">نوع جدول حذفی</label>
                                <select class="form-control" id="knockout_table_type" name="knockout_table_type" required>
                                    <option value="">انتخاب نوع جدول حذفی...</option>
                                    <option value="Knockout" <?php echo (isset($data['formData']['knockout_table_type']) && $data['formData']['knockout_table_type'] == 'Knockout ') ? 'selected' : ''; ?>>حذفی ( تک حذفی )</option>
                                    <option value="doubleElimination" <?php echo (isset($data['formData']['knockout_table_type']) && $data['formData']['knockout_table_type'] == 'doubleElimination') ? 'selected' : ''; ?>>دو حذفی</option>
                                    <option value="doubleEliminationGroup" <?php echo (isset($data['formData']['knockout_table_type']) && $data['formData']['knockout_table_type'] == 'doubleEliminationGroup') ? 'selected' : ''; ?>>دو حذفی (گروهی)</option>
                                    <option value="roundRobin" <?php echo (isset($data['formData']['knockout_table_type']) && $data['formData']['knockout_table_type'] == 'sportHibal') ? 'roundRobin' : ''; ?>>گروهی</option>
                                    <option value="teamEvent" <?php echo (isset($data['formData']['knockout_table_type']) && $data['formData']['knockout_table_type'] == 'pocket') ? 'teamEvent' : ''; ?>>تیمی</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label for="framesPerGame" class="form-label">تعداد فریم هر بازی</label>
                                <input type="number" class="form-control" id="framesPerGame" name="framesPerGame" min="2" max="512" placeholder="تعداد فریم بازی ها" required
                                       value="<?php echo isset($data['formData']['framesPerGame']) ? intval($data['formData']['framesPerGame']) : ''; ?>">
                            </div>
                        </div>

                        <div class="row g-3 mt-3" >
                            <!-- تعداد میز -->
                            <div class="col-md-4">
                                <label for="competitionTable" class="form-label">تعداد میز</label>
                                <input type="number" class="form-control" id="competitionTable" name="competition_table" placeholder="تعداد میز را وارد کنید" required
                                       value="<?php echo isset($data['formData']['competition_table']) ? htmlspecialchars($data['formData']['competition_table']) : ''; ?>">
                            </div>
                            <!-- مدت زمان هر بازی -->
                            <div class="col-md-4">
                                <label for="competitionDuration" class="form-label">مدت زمان هر بازی به دقیقه</label>
                                <input type="number" class="normal-example form-control" id="competitionDuration" placeholder="30" name="competition_duration" required
                                       value="<?php echo isset($data['formData']['competition_duration']) ? htmlspecialchars($data['formData']['competition_duration']) : ''; ?>">
                            </div>

                        </div>

                        <link rel="stylesheet" href="<?= AS_DIR_VIEW_URL ?>dist/css/add_match.css">
                        <div id="timeSectionsContainer">
                            <div class="row g-3 mt-3 time-row">
                                <!-- تاریخ شروع مسابقه -->
                                <div class="col-md-4">
                                    <label for="startDate" class="form-label">تاریخ شروع مسابقه</label>
                                    <input data-jdp class="form-control" id="startDate" name="start_date" placeholder="تاریخ شروع مسابقه" required
                                           value="<?php echo isset($data['formData']['start_date']) ? intval($data['formData']['start_date']) : ''; ?>">
                                </div>

                                <link rel="stylesheet" href="https://unpkg.com/@majidh1/jalalidatepicker/dist/jalalidatepicker.min.css">
                                <script type="text/javascript" src="https://unpkg.com/@majidh1/jalalidatepicker/dist/jalalidatepicker.min.js"></script>


                                <!-- تاریخ پایان مسابقه -->
                                <div class="col-md-4">
                                    <label for="endDate" class="form-label">تاریخ پایان مسابقه</label>
                                    <input type="number" class="form-control" id="endDate" name="end_date" placeholder="تاریخ پایان مسابقه" required
                                           value="<?php echo isset($data['formData']['end_date']) ? intval($data['formData']['end_date']) : ''; ?>">
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label shift">  </label>
                                    <div class="btn-action ak-btn-action">+</div>
                                </div>


                            </div>
                        </div>

                        <script src="<?= AS_DIR_VIEW_URL ?>dist/js/pages/add_match.js  ?>"></script>



                        <div class="row g-3 mt-3">

                            <!-- دکمه ثبت -->
                            <div class="col-md-4 d-flex align-items-end">
                                <button type="submit" name="insertmatch" value="1" class="btn btn-primary w-100">ثبت</button>
                            </div>
                        </div>

                    </form>

                    <!-- جدول نمایش مسابقات -->
                    <table class="table table-bordered table-responsive" style="display: inline-table">
                        <thead>
                        <tr>
                            <th>نام مسابقه</th>
                            <th>تاریخ برگزاری</th>
                            <th>رشته</th>
                            <th>وضعیت</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if (!empty($data['matches'])): ?>
                            <?php foreach ($data['matches'] as $match): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($match['title']); ?></td>
                                    <td><?php echo htmlspecialchars($match['competition_date']); ?></td>
                                    <td>
                                        <?php
                                        // تبدیل کد رشته به نام رشته
                                        $types = [
                                            'sportSnooker' => 'اسنوکر',
                                            'sportFoosball' => 'فوتبال دستی',
                                            'sportHibal' => 'هیبال',
                                            'pocket' => 'پاکت',
                                        ];
                                        echo isset($types[$match['competition_type']]) ? $types[$match['competition_type']] : 'نامشخص';
                                        ?>
                                    </td>
                                    <td>
                                        <?php
                                        if($controller->is_match_after_accept($match["ID"]) OR  $controller->is_match_after_compelet_winner_table($match["ID"]) ){
                                            echo "<div class='badge badge-success'>تایید شده</div>" ;
                                            $lable = "مشاهده بازیکنان" ;
                                            if($controller->is_match_compelet_winner_table($match["ID"])){
                                                $lable = "ساخت جدول حذفی بازندگان" ;
                                            }
                                            ?>
                                            <p>
                                                <a href="<?php echo $match["organizer_display_match_player_registered_link"] ; ?>" class="btn  btn-primary" ><?= $lable ?></a>
                                            </p>
                                            <?php
                                            if($controller->is_match_after_create_table( $match["ID"] )){
                                                ?>
                                                <p>
                                                    <a href="<?php echo $match["organizer_display_games"] ; ?>" class="btn  btn-primary" >مشاهده بازی ها</a>
                                                </p>
                                                <?php
                                            }

                                        }
                                       elseif ($match['mo_match_status'] == "reject"){
                                            echo "<div class='badge badge-danger'>رد شده</div>" ;
                                        }else{
                                            echo "<div class='badge badge-warning'>در انتظار</div>" ;
                                        }
                                         ?>

                                    </td>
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
                <div class="card-footer clearfix">
                    <?php if (!empty($data['pagination'])): ?>
                        <nav aria-label="Page navigation">
                            <ul class="pagination pagination-sm m-0 float-right">
                                <?php if ($data['pagination']['hasPrev']): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?mehr_panel_param=<?= $_GET["mehr_panel_param"] ?>&page_num=<?php echo $data['pagination']['prevPage']; ?>">«</a>
                                    </li>
                                <?php else: ?>
                                    <li class="page-item disabled"><span class="page-link">«</span></li>
                                <?php endif; ?>

                                <?php for ($i = 1; $i <= $data['pagination']['totalPages']; $i++): ?>
                                    <li class="page-item <?php echo ($i == $data['pagination']['currentPage']) ? 'active' : ''; ?>">
                                        <a class="page-link" href="?mehr_panel_param=<?= $_GET["mehr_panel_param"] ?>&page_num=<?php echo $i; ?>"><?php echo $i; ?></a>
                                    </li>
                                <?php endfor; ?>

                                <?php if ($data['pagination']['hasNext']): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?mehr_panel_param=<?= $_GET["mehr_panel_param"] ?>&page_num=<?php echo $data['pagination']['nextPage']; ?>">»</a>
                                    </li>
                                <?php else: ?>
                                    <li class="page-item disabled"><span class="page-link">»</span></li>
                                <?php endif; ?>
                            </ul>
                        </nav>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </div>



</div>