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
                    <form class="form-inline" action="" method="get" style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
                        <input type="hidden" name="mehr_panel_param" value="rfe_display_games_judge">

                        <div class="form-group" style="flex:1; min-width:250px; margin:0;">
                            <label for="search" class="sr-only">عبارت جستجو</label>
                            <input type="text" id="search" name="search" class="form-control"
                                   placeholder="نام بازیکن، تیم، مسابقه یا رشته..."
                                   value="<?= esc_attr($data['search'] ?? '') ?>">
                        </div>

                        <button type="submit" class="btn btn-success">🔍 جستجو</button>

                        <?php if (!empty($data['search'])): ?>
                            <a href="?mehr_panel_param=rfe_display_games_judge" class="btn btn-secondary">✖ پاک کردن</a>
                        <?php endif; ?>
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
                        <th>مرحله</th>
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
                                    $types = \App\model\mo_match::$valid_types;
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
                                    <?php
                                    $leg = $match['leg'] ?? '';
                                    if (($match['knockout_table_type'] ?? '') === 'league' || ($match['knockout_table_type'] ?? '') === 'leagueTeam') {
                                        if ($leg === 'first') {
                                            echo '<span class="badge badge-primary">رفت</span>';
                                        } elseif ($leg === 'second') {
                                            echo '<span class="badge badge-info">برگشت</span>';
                                        } else {
                                            echo '—';
                                        }
                                    } else {
                                        echo '—';
                                    }
                                    ?>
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
                                <td style="display: flex;flex-direction: column;gap: 10px">
                                    <?php
                                    if($match["link_judge_game"] != ""){
                                        ?>
                                        <a href="<?= $match["print_link"] ?? '#' ?>" class="btn btn-info" >پرینت</a>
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
                        <td colspan="11" class="text-center">
                            <?php if (!empty($data['search'])): ?>
                                هیچ بازی‌ای با جستجوی «<strong><?= esc_html($data['search']) ?></strong>» یافت نشد.
                            <?php else: ?>
                                بازی‌ای یافت نشد.
                            <?php endif; ?>
                        </td>
                    </tr>


                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="card-footer mx-auto">
                <?php if (!empty($data['pagination']) && $data['pagination']['totalPages'] > 1): ?>
                    <nav aria-label="Page navigation">
                        <ul class="pagination pagination-md">

                            <?php
                            $base_params = [
                                'mehr_panel_param' => $_GET['mehr_panel_param'] ?? 'rfe_display_games_judge',
                            ];
                            if (!empty($data['search'])) {
                                $base_params['search'] = $data['search'];
                            }
                            $build_url = function($page) use ($base_params) {
                                return '?' . http_build_query(array_merge($base_params, ['page_num' => $page]));
                            };

                            $current = $data['pagination']['currentPage'];
                            $total   = $data['pagination']['totalPages'];
                            $range   = 2;
                            ?>

                            <?php if ($data['pagination']['hasPrev']): ?>
                                <li class="page-item"><a class="page-link" href="<?= $build_url($data['pagination']['prevPage']) ?>">«</a></li>
                            <?php else: ?>
                                <li class="page-item disabled"><span class="page-link">«</span></li>
                            <?php endif; ?>

                            <?php if ($current > $range + 1): ?>
                                <li class="page-item"><a class="page-link" href="<?= $build_url(1) ?>">1</a></li>
                                <?php if ($current > $range + 2): ?>
                                    <li class="page-item disabled"><span class="page-link">...</span></li>
                                <?php endif; ?>
                            <?php endif; ?>

                            <?php for ($i = max(1, $current - $range); $i <= min($total, $current + $range); $i++): ?>
                                <li class="page-item <?= ($i == $current) ? 'active' : '' ?>">
                                    <a class="page-link !text-[16px]" href="<?= $build_url($i) ?>"><?= $i ?></a>
                                </li>
                            <?php endfor; ?>

                            <?php if ($current < $total - $range): ?>
                                <?php if ($current < $total - ($range + 1)): ?>
                                    <li class="page-item disabled"><span class="page-link">...</span></li>
                                <?php endif; ?>
                                <li class="page-item"><a class="page-link" href="<?= $build_url($total) ?>"><?= $total ?></a></li>
                            <?php endif; ?>

                            <?php if ($data['pagination']['hasNext']): ?>
                                <li class="page-item"><a class="page-link" href="<?= $build_url($data['pagination']['nextPage']) ?>">»</a></li>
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
