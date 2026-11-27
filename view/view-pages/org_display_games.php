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
        $matches = $data["matches"] ?? [] ;
        $pagination = $data["pagination"] ?? [
            'totalPages' => 0,
            'currentPage' => 1,
            'hasPrev' => false,
            'hasNext' => false,
            'prevPage' => 1,
            'nextPage' => 1,
        ] ;
        $matchTitle = !empty($matches[0]['match_title'])
            ? $matches[0]['match_title']
            : get_the_title((int)($data['match_id'] ?? 0));


        ?>
        <div class="card" >

            <div class="card-header">
                نمایش بازی های مسابقه <?= esc_html($matchTitle ?: 'نامشخص') ?>
            </div>
            <div class="card-body"  style="overflow-x:auto">
                <table class="table table-bordered table-striped">
                    <thead>
                    <tr>
                        <th>نام بازیکن ها</th>
                        <th>تاریخ برگزاری</th>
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
                                <td><?php echo $match['player_1_name']." vs ".$match['player_2_name']; ?></td>
                                <td><?php echo $match['competition_date']; ?></td>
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
                                        'roundRobin' => 'گروهی',
                                        'teamEvent' => 'تیمی',
                                    ];
                                    echo isset($types[$match['knockout_table_type']]) ? $types[$match['knockout_table_type']] : 'نامشخص';

                                    ?>
                                </td>
                                <td>
                                    سید:
                                    <?= $match["round_number"] ?>
                                    <br>
                                    <?php echo $match['player_1_name'] ?>:
                                    <?= $match["position_1"] ?>
                                    <br>
                                    <?php echo $match['player_2_name'] ?>:
                                    <?= $match["position_2"] ?>
                                </td>
                                <td>
                                    <?= $match["game_frames"] ?>
                                </td>
                                <td>
                                    <?= $match["game_status"] ?>
                                </td>
                                <td>
                                    <?= $match["referee"] ?>
                                </td>
                                <td>
                                    بزودی
                                </td>
                                <td>
                                    <a href="<?= $match["link_comlelete_game"] ?>" class="btn btn-primary" >ثبت اطلاعات بازی</a>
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
            <div class="card-footer clearfix mx-auto">
                <?php if (!empty($data['pagination']) && $data['pagination']['totalPages'] > 1): ?>
                    <nav aria-label="Page navigation">
                        <ul class="pagination pagination-sm">

                            <!-- قبلی -->
                            <?php if ($data['pagination']['hasPrev']): ?>
                                <li class="page-item">
                                    <a class="page-link" href="<?php echo \AsInc\Helper::route("org_display_games") ?>&match_id=<?= $_GET["match_id"] ?>&page_num=<?php echo $data['pagination']['prevPage']; ?>">«</a>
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
                                    <a class="page-link" href="<?php echo \AsInc\Helper::route("org_display_games") ?>&match_id=<?= $_GET["match_id"] ?>&page_num=1">1</a>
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
                                    <a class="page-link" href="<?php echo \AsInc\Helper::route("org_display_games") ?>&match_id=<?= $_GET["match_id"] ?>&page_num=<?php echo $i; ?>">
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
                                    <a class="page-link" href="<?php echo \AsInc\Helper::route("org_display_games") ?>&match_id=<?= $_GET["match_id"] ?>&page_num=<?php echo $total; ?>">
                                        <?= $total ?>
                                    </a>
                                </li>
                            <?php endif; ?>

                            <!-- بعدی -->
                            <?php if ($data['pagination']['hasNext']): ?>
                                <li class="page-item">
                                    <a class="page-link" href="<?php echo \AsInc\Helper::route("org_display_games") ?>&match_id=<?= $_GET["match_id"] ?>&page_num=<?php echo $data['pagination']['nextPage']; ?>">»</a>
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
