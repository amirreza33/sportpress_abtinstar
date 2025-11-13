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
            نمایش بازی های مسابقه <?= $matches[0]["match_title"] ?>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                <tr>
                    <th>نام بازیکن ها</th>
                    <th>تاریخ برگزاری</th>
                    <th>رشته</th>
                    <th>مسابقه</th>
                    <th>نوع جدول</th>
                    <th>جایگاه</th>
                    <th>تعداد فریم هر بازی</th>
                    <th>وضعیت</th>
                    <th>داور</th>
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
                                ];
                                echo isset($types[$match['knockout_table_type']]) ? $types[$match['knockout_table_type']] : 'نامشخص';

                                ?>
                            </td>
                            <td>
                                نوع براکت:
                                <?= $match["winnerorloser"] ?>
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
        <div class="card-footer">
            <?php if (!empty($pagination) && $pagination['totalPages'] > 1): ?>
                <nav aria-label="Page navigation">
                    <ul class="pagination justify-content-center">
                        <li class="page-item <?php echo $pagination['hasPrev'] ? '' : 'disabled'; ?>">
                            <a class="page-link" href="<?php echo \AsInc\Helper::route("rfe_display_games") ;?>&match_id=<?= $_GET["match_id"] ?>&page_num=<?php echo $pagination['prevPage']; ?>">«</a>


                        </li>

                        <?php for ($i = 1; $i <= $pagination['totalPages']; $i++): ?>
                            <li class="page-item <?php echo ($i == $pagination['currentPage']) ? 'active' : ''; ?>">
                                <a class="page-link" href="<?php echo \AsInc\Helper::route("rfe_display_games") ;?>&match_id=<?= $_GET["match_id"] ?>&page_num=<?php echo $i; ?>"><?php echo $i; ?></a>
                            </li>
                        <?php endfor; ?>

                        <li class="page-item <?php echo $pagination['hasNext'] ? '' : 'disabled'; ?>">
                            <a class="page-link" href="<?php echo \AsInc\Helper::route("rfe_display_games") ;?>&match_id=<?= $_GET["match_id"] ?>&page_num=<?php echo $pagination['nextPage']; ?>">»</a>
                        </li>
                    </ul>
                </nav>
            <?php endif; ?>
        </div>
    </div>
    <?php
    }

    ?>


</div>
