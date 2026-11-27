<?php
$controller = new \App\controller\addMatch();
$referees = $data["referees"] ;
?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<!-- استایل‌های کتابخانه Quill -->
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/quill.snow.css' ?>">
<link href="<?= AS_DIR_VIEW_URL . '/assets/css/custom/quill.css' ?>" rel="stylesheet">
<link href="<?= AS_DIR_VIEW_URL . '/assets/css/custom/general-panel.css' ?>" rel="stylesheet">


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
                            <!-- نوع مسابقه -->
                            <div class="col-md-4">
                                <label for="competitionCategorySelect" class="form-label">نوع مسابقه</label>
                                <select class="form-control select2" id="competitionCategorySelect" name="competition_category" required>
                                    <option value="">انتخاب نوع مسابقه...</option>
                                    <?php foreach ($data['terms']['competition_type'] as  $term): ?>
                                        <option value="<?php echo esc_attr($term['id']); ?>"
                                            <?php echo (isset($data['formData']['competition_category']) && $data['formData']['competition_category'] == $term['name']) ? 'selected' : ''; ?>
                                        >
                                            <?php echo esc_html($term['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- جنسیت -->
                            <div class="col-md-4">
                                <label for="genderSelect" class="form-label">انتخاب جنسیت</label>
                                <select class="form-control select2" id="genderSelect" name="gender" required>
                                    <option value="">انتخاب جنسیت...</option>
                                    <?php foreach ($data['terms']['gender'] as  $term): ?>
                                        <option value="<?php echo esc_attr($term['id']); ?>"
                                            <?php echo (isset($data['formData']['gender']) && $data['formData']['gender'] == $term['name']) ? 'selected' : ''; ?>>
                                            <?php echo esc_html($term['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="row g-3 mt-3">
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
                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="checkbox" id="noRefereeRestriction"
                                           name="no_referee_restriction" value="1"
                                        <?php checked(!empty($data['formData']['no_referee_restriction'])); ?>>
                                    <label class="form-check-label" for="noRefereeRestriction">
                                        نمی‌خواهم محدودیت داور داشته باشم
                                    </label>
                                </div>
                            </div>
                            <!-- نوع رشته مسابقه -->
                            <div class="col-md-4">
                                <label for="competitionType" class="form-label">نوع رشته مسابقه</label>
                                <select class="form-control" id="competitionType" name="competition_type" required>
                                    <option value="">انتخاب رشته...</option>
                                    <option value="sportSnooker" <?php echo (isset($data['formData']['competition_type']) && $data['formData']['competition_type'] == 'sportSnooker') ? 'selected' : ''; ?>>اسنوکر</option>
                                    <option value="sportFoosball" <?php echo (isset($data['formData']['competition_type']) && $data['formData']['competition_type'] == 'sportFoosball') ? 'selected' : ''; ?>>فوتبال دستی</option>
                                    <option value="sportHibal" <?php echo (isset($data['formData']['competition_type']) && $data['formData']['competition_type'] == 'sportHibal') ? 'selected' : ''; ?>>هی بال</option>
                                    <option value="pocket" <?php echo (isset($data['formData']['competition_type']) && $data['formData']['competition_type'] == 'pocket') ? 'selected' : ''; ?>>ایت بال</option>
                                </select>
                            </div>

                            <!-- هزینه شرکت در مسابقه -->
                            <div class="col-md-4">
                                <label for="competitionCost" class="form-label">هزینه شرکت در مسابقه (تومان)</label>
                                <input type="number" class="form-control" id="competitionCost" name="competition_cost" min="0" placeholder="هزینه به تومان" required
                                       value="<?php echo isset($data['formData']['competition_cost']) ? intval($data['formData']['competition_cost']) : '0'; ?>">
                            </div>
                        </div>
                        <div class="row g-3 mt-3">
                            <!-- نوع جدول حذفی -->
                            <div class="col-md-4">
                                <label for="knockout_table_type" class="form-label">نوع مسابقه</label>
                                <select class="form-control" id="knockout_table_type" name="knockout_table_type" required>
                                    <option value="">انتخاب نوع مسابقه...</option>

                                    <!-- گروه حذفی -->
                                    <optgroup label="حذفی">
                                        <option value="Knockout"
                                            <?= (isset($data['formData']['knockout_table_type']) && $data['formData']['knockout_table_type'] == 'Knockout') ? 'selected' : ''; ?>>
                                            تک حذفی
                                        </option>
                                        <option value="doubleElimination"
                                            <?= (isset($data['formData']['knockout_table_type']) && $data['formData']['knockout_table_type'] == 'doubleElimination') ? 'selected' : ''; ?>>
                                            دو حذفی
                                        </option>
                                        <option value="doubleEliminationGroup"
                                            <?= (isset($data['formData']['knockout_table_type']) && $data['formData']['knockout_table_type'] == 'doubleEliminationGroup') ? 'selected' : ''; ?>>
                                            دو حذفی (گروهی)
                                        </option>
                                    </optgroup>

                                    <!-- گروه لیگ -->
                                    <optgroup label="لیگ">
                                        <option value="league"
                                            <?= (isset($data['formData']['knockout_table_type']) && $data['formData']['knockout_table_type'] == 'league') ? 'selected' : ''; ?>>
                                            لیگ بازیکنان
                                        </option>
                                        <option value="leagueTeam"
                                            <?= (isset($data['formData']['knockout_table_type']) && $data['formData']['knockout_table_type'] == 'leagueTeam') ? 'selected' : ''; ?>>
                                            لیگ تیم‌ها
                                        </option>
                                    </optgroup>

                                    <!-- گروه تیمی -->
                                    <optgroup label="تیمی">
                                        <option value="teamEvent"
                                            <?= (isset($data['formData']['knockout_table_type']) && $data['formData']['knockout_table_type'] == 'teamEvent') ? 'selected' : ''; ?>>
                                            تیمی (حذفی)
                                        </option>
                                    </optgroup>
                                </select>
                            </div>

                            <!-- فرمت لیگ — فقط وقتی league یا leagueTeam انتخاب شده -->
                            <div class="col-md-4" id="league_type_wrapper" style="display: none;">
                                <label for="league_type" class="form-label">فرمت لیگ</label>
                                <select class="form-control" id="league_type" name="league_type">
                                    <option value="single"
                                        <?= (isset($data['formData']['league_type']) && $data['formData']['league_type'] == 'single') ? 'selected' : ''; ?>>
                                        تک‌دوره (رفت)
                                    </option>
                                    <option value="double"
                                        <?= (isset($data['formData']['league_type']) && $data['formData']['league_type'] == 'double') ? 'selected' : ''; ?>>
                                        دو دوره (رفت و برگشت)
                                    </option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label for="framesPerGame" class="form-label">تعداد فریم هر بازی</label>
                                <input type="number" class="form-control" id="framesPerGame" name="framesPerGame" min="2" max="512" placeholder="تعداد فریم بازی ها" required
                                       value="<?php echo isset($data['formData']['framesPerGame']) ? intval($data['formData']['framesPerGame']) : ''; ?>">
                            </div>

                            <div class="col-md-12 mt-3">
                                <label for="competitionRules" class="form-label">قوانین مسابقه</label>
                                <div class="editor-container">
                                    <!-- باکس متن -->
                                    <div id="editor">
                                        <p></p>
                                    </div>
                                </div>
                                <input type="hidden" name="competitionRules" id="competitionRules">
                            </div>

                            <div class="col-md-12 g-3 mt-3 mb-3">
                            <!-- دکمه ثبت -->
                            <div class="col-md-4 d-flex align-items-end">
                                <button type="submit" name="insertmatch" value="1" class="btn btn-primary w-100">ثبت</button>
                            </div>
                        </div>

                    </form>

                    <!-- جستجوی مسابقات -->
                    <form method="get" action="" class="row g-2 align-items-end mb-4">
                        <input type="hidden" name="mehr_panel_param" value="addMatch">
                        <div class="col-md-8">
                            <label for="matchSearch" class="form-label">جستجوی مسابقه</label>
                            <input type="search" class="form-control" id="matchSearch" name="search"
                                   value="<?= esc_attr($data['search'] ?? '') ?>"
                                   placeholder="نام مسابقه را وارد کنید">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-success w-100">جستجو</button>
                        </div>
                        <?php if (!empty($data['search'])): ?>
                            <div class="col-md-2">
                                <a class="btn btn-outline-secondary w-100" href="<?= esc_url(\AsInc\Helper::route('addMatch')) ?>">حذف جستجو</a>
                            </div>
                        <?php endif; ?>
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
                                        $types = \App\model\mo_match::$valid_types;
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

                                            if ($data['gameSchedule'][$match["ID"]]['status']) {
                                                ?>
                                                <p>
                                                    <a href="<?php echo $data['gameSchedule'][$match["ID"]]['organizer_display_games'] ?>" class="btn  btn-primary" >مدیریت زمان بندی</a>
                                                </p>
                                                <?php }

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
                                <td colspan="4" class="text-center">مسابقه‌ای یافت نشد.</td>
                            </tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer clearfix">
                    <?php if (!empty($data['pagination']) && $data['pagination']['totalPages'] > 1): ?>
                        <?php $searchQuery = !empty($data['search']) ? '&search=' . rawurlencode($data['search']) : ''; ?>
                        <nav aria-label="Page navigation">
                            <ul class="pagination pagination-sm">

                                <!-- قبلی -->
                                <?php if ($data['pagination']['hasPrev']): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?mehr_panel_param=<?= $_GET["mehr_panel_param"] ?>&page_num=<?= $data['pagination']['prevPage'] ?><?= $searchQuery ?>">«</a>
                                    </li>
                                <?php else: ?>
                                    <li class="page-item disabled"><span class="page-link">«</span></li>
                                <?php endif; ?>

                                <?php
                                $current = $data['pagination']['currentPage'];
                                $total   = $data['pagination']['totalPages'];
                                $range   = 2; // تعداد صفحات اطراف
                                ?>

                                <!-- صفحه اول -->
                                <?php if ($current > $range + 1): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?mehr_panel_param=<?= $_GET["mehr_panel_param"] ?>&page_num=1<?= $searchQuery ?>">1</a>
                                    </li>
                                    <?php if ($current > $range + 2): ?>
                                        <li class="page-item disabled"><span class="page-link">...</span></li>
                                    <?php endif; ?>
                                <?php endif; ?>

                                <?php
                                $start = max(1, $current - $range);
                                $end   = min($total, $current + $range);

                                for ($i = $start; $i <= $end; $i++):
                                    ?>
                                    <li class="page-item <?= ($i == $current) ? 'active' : '' ?>">
                                        <a class="page-link" href="?mehr_panel_param=<?= $_GET["mehr_panel_param"] ?>&page_num=<?= $i ?><?= $searchQuery ?>">
                                            <?= $i ?>
                                        </a>
                                    </li>
                                <?php endfor; ?>

                                <!-- صفحه آخر -->
                                <?php if ($current < $total - $range): ?>
                                    <?php if ($current < $total - ($range + 1)): ?>
                                        <li class="page-item disabled"><span class="page-link">...</span></li>
                                    <?php endif; ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?mehr_panel_param=<?= $_GET["mehr_panel_param"] ?>&page_num=<?= $total ?><?= $searchQuery ?>">
                                            <?= $total ?>
                                        </a>
                                    </li>
                                <?php endif; ?>

                                <!-- بعدی -->
                                <?php if ($data['pagination']['hasNext']): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?mehr_panel_param=<?= $_GET["mehr_panel_param"] ?>&page_num=<?= $data['pagination']['nextPage'] ?><?= $searchQuery ?>">»</a>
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

<!-- اسکریپت کتابخانه Quill -->
<script src="<?= AS_DIR_VIEW_URL . '/assets/js/quill.js' ?>"></script>
<script src="<?= AS_DIR_VIEW_URL . '/assets/js/custom/quill.js' ?>"></script>
<script>
    // قبل از ارسال فرم
    document.querySelector('form').onsubmit = function() {
        document.getElementById('competitionRules').value = document.querySelector('#editor .ql-editor').innerHTML;
    };
</script>
<script>
    (function () {
        const knockoutSelect = document.getElementById('knockout_table_type');
        const leagueWrapper  = document.getElementById('league_type_wrapper');
        const leagueSelect   = document.getElementById('league_type');

        const LEAGUE_TYPES = ['league', 'leagueTeam'];

        function toggleLeagueType() {
            if (!knockoutSelect || !leagueWrapper) return;

            const isLeague = LEAGUE_TYPES.includes(knockoutSelect.value);

            if (isLeague) {
                leagueWrapper.style.display = '';
                if (leagueSelect) leagueSelect.setAttribute('required', 'required');
            } else {
                leagueWrapper.style.display = 'none';
                if (leagueSelect) leagueSelect.removeAttribute('required');
            }
        }

        if (knockoutSelect) {
            knockoutSelect.addEventListener('change', toggleLeagueType);
            toggleLeagueType(); // وضعیت اولیه (وقتی فرم از POST برمی‌گرده)
        }
    })();
</script>
