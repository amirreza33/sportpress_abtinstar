<?php
$display_notice = $data["display_notice"] ;
?>

<div class="container mt-5">
    <div class="row">
        <section class="col-lg-12">
            <?php echo $display_notice; ?>
        </section>
    </div>
    <?php
    // $matches, $pagination, $display_notice در آرایه $data ارسال شده‌اند
    if($display_notice == ""){
        $matches = $data["matches"] ;
        $pagination = $data["pagination"] ;


        ?>
        <div class="card" >
            <div class="card-header">
                نمایش بازی هایی که باید قضاوت کنید
            </div>

            <div class="card">
                <div class="card-header">
                    جستجوی پیشرفته
                </div>
                <div class="card-body">
                    <form class="form-inline" action="" method="get">
                        <input type="hidden" name="mehr_panel_param" value="rfe_display_games_judge">
                        <input type="hidden" name="page_num" value="<?=  "1" ?>">
                        <div class="form-group mr-2">
                            <label for="select_sport_fields" class="sr-only">عبارت جست جو</label>
                            <input type="text" name="search" value="<?= $data["search"] ?>">
                        </div>

                        <button type="submit" class="mr-2 btn btn-success">جستجو</button>
                    </form>


                </div>
            </div>
            <div class="card-body"   style="overflow-x:auto">
                <table class="table table-bordered table-striped">
                    <thead>
                    <tr>
                        <th>نام بازیکن ها</th>
                        <th>تاریخ برگزاری</th>
                        <th>نام مسابقه</th>
                        <th>رشته</th>
                        <th>نوع جدول</th>
                        <th>جایگاه</th>
                        <th>تعداد فریم هر بازی</th>
                        <th>وضعیت</th>
                        <th>داور</th>
                        <th>نتیجه بازی</th>
                        <th>عملیات</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if (!empty($matches)): ?>
                        <?php foreach ($matches as $match): ?>
                            <tr>
                                <td>
                                 <span
                                         title="<?= htmlspecialchars($match['player_1_name'], ENT_QUOTES, 'UTF-8') ?>"
                                         style="max-width:100px;
                           display:inline-block;
                           vertical-align:middle;
                           overflow:hidden;
                           white-space:nowrap;
                           text-overflow:ellipsis;">
                    <?= htmlspecialchars($match['player_1_name'], ENT_QUOTES, 'UTF-8') ?>
                </span><br>

                                    vs

                                    <br><span
                                            title="<?= htmlspecialchars($match['player_2_name'], ENT_QUOTES, 'UTF-8') ?>"
                                            style="max-width:100px;
                           display:inline-block;
                           vertical-align:middle;
                           overflow:hidden;
                           white-space:nowrap;
                           text-overflow:ellipsis;">
                    <?= htmlspecialchars($match['player_2_name'], ENT_QUOTES, 'UTF-8') ?>
                </span>
                                </td>
                                <td><?php echo $match['competition_date']; ?></td>
                                <td><?php echo $match['match_title']; ?></td>
                                <td>
                                    <?php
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
                                    $types = [
                                        'Knockout' => 'تک حذفی',
                                        'doubleElimination' => 'دو حذفی',
                                        'doubleEliminationGroup' => 'دو حذفی گروهی',
                                        'roundRobin' => 'گروهی',
                                        'teamEvent' => 'تیمی',
                                        'groupDouble' => 'دو حذفی گروهی',
                                    ];
                                    echo isset($types[$match['knockout_table_type']]) ? $types[$match['knockout_table_type']] : 'نامشخص';

                                    ?>
                                </td>
                                <td>
                                    سید:
                                    <?= $match["round_number"] ?>
                                    <br>
                                    <span
                                            title="<?= htmlspecialchars($match['player_1_name'], ENT_QUOTES, 'UTF-8') ?>"
                                            style="max-width:100px;
                           display:inline-block;
                           vertical-align:middle;
                           overflow:hidden;
                           white-space:nowrap;
                           text-overflow:ellipsis;">
                    <?= htmlspecialchars($match['player_1_name'], ENT_QUOTES, 'UTF-8') ?>
                </span>:
                                    <?= $match["position_1"] ?>
                                    <br>
                                    <span
                                            title="<?= htmlspecialchars($match['player_2_name'], ENT_QUOTES, 'UTF-8') ?>"
                                            style="max-width:100px;
                           display:inline-block;
                           vertical-align:middle;
                           overflow:hidden;
                           white-space:nowrap;
                           text-overflow:ellipsis;">
                    <?= htmlspecialchars($match['player_2_name'], ENT_QUOTES, 'UTF-8') ?>
                </span>:
                                    <?= $match["position_2"] ?>
                                </td>
                                <td>
                                    <?= $match["game_frames"] ?>
                                </td>
                                <td>
                                    <?= $match["game_status_label"] ?>
                                </td>
                                <td>
                                    <?= $match["referee"] ?>
                                </td>
                                <td>
                                    بزودی
                                </td>
                                <td>
                                    <?php
                                    if($match["link_judge_game"] != ""){
                                        ?>
                                        <a href="<?= $match["link_judge_game"] ?>" class="btn btn-warning" >قضاوت بازی و ثبت امتیازات</a>
                                        <?php
                                    }else{
                                        echo $match["link_lable"]  ;
                                    }

                                    if($match["game_status"] == "mo_end"){
                                        ?>
                                        <form action="" method="post" >
                                            <input type="hidden" name="mehr_panel_param" value="rfe_display_games_judge">
                                            <input type="hidden" name="game_id" value="<?= $match["ID"] ?>">
                                            <button type="submit" name="comback" class="btn btn-danger mt-2" >بازگرداندن بازی</button>
                                        </form>

                                        <?php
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
            <div class="card-footer mx-auto">
                <?php if (!empty($data['pagination']) && $data['pagination']['totalPages'] > 1): ?>
                    <nav aria-label="Page navigation">
                        <ul class="pagination pagination-md">

                            <!-- قبلی -->
                            <?php if ($data['pagination']['hasPrev']): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?mehr_panel_param=<?= $_GET["mehr_panel_param"] ?>&page_num=<?= $data['pagination']['prevPage'] ?>">«</a>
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
                                    <a class="page-link" href="?mehr_panel_param=<?= $_GET["mehr_panel_param"] ?>&page_num=1">1</a>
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
                                    <a class="page-link !text-[16px]" href="?mehr_panel_param=<?= $_GET["mehr_panel_param"] ?>&page_num=<?= $i ?>">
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
                                    <a class="page-link" href="?mehr_panel_param=<?= $_GET["mehr_panel_param"] ?>&page_num=<?= $total ?>">
                                        <?= $total ?>
                                    </a>
                                </li>
                            <?php endif; ?>

                            <!-- بعدی -->
                            <?php if ($data['pagination']['hasNext']): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?mehr_panel_param=<?= $_GET["mehr_panel_param"] ?>&page_num=<?= $data['pagination']['nextPage'] ?>">»</a>
                                </li>
                            <?php else: ?>
                                <li class="page-item disabled"><span class="page-link">»</span></li>
                            <?php endif; ?>

                        </ul>
                    </nav>
                <?php endif; ?>
            </div>
        </div>
        <?php
    }

    ?>


</div>
