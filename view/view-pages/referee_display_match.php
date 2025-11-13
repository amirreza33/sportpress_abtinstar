<?php
// $matches, $pagination, $display_notice در آرایه $data ارسال شده‌اند
$matches = $data["matches"] ;
$pagination = $data["pagination"] ;
$display_notice = $data["display_notice"] ;

?>

<div class="container mt-5">
    <div class="row">
        <section class="col-lg-12">
            <?php echo $display_notice; ?>
        </section>
    </div>
    <div class="card">
        <div class="card-header">
            جستجوی پیشرفته
        </div>
        <div class="card-body">
            <form class="form-inline" action="" method="get">
                <input type="hidden" name="mehr_panel_param" value="referee_display_match">
                <input type="hidden" name="page_num" value="<?=  "1" ?>">
                <div class="form-group mr-2">
                    <label for="select_sport_fields" class="sr-only">عبارت جست جو</label>
                    <input type="text" name="search" value="<?= $data["search"] ?>">
                </div>

                <button type="submit" class="mr-2 btn btn-success">جستجو</button>
            </form>


        </div>
    </div>
    <div class="card" >
        <div class="card-header">
            مسابقاتی که سر داوری ان به شما سپرده شده است
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                <tr>
                    <th>نام مسابقه</th>
                    <th>تاریخ برگزاری</th>
                    <th>رشته</th>
                    <th>وضعیت</th>
                </tr>
                </thead>
                <tbody>
                <?php if (!empty($matches)): ?>
                    <?php foreach ($matches as $match): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($match['title']); ?></td>
                            <td><?php echo htmlspecialchars($match['competition_date']); ?></td>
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
                                if($match['match_after_start']) {
                                    if($match["is_match_ended"]){
                                         echo "<span class='badge bg-danger'>مسابقه تمام شده است</span> " ;
                                    }
                                    else{
                                        echo "<span class='badge bg-primary'>مسابقه شروع شده است</span>
                                            <br>
                                            <a href='".$match["rfe_display_game"]."' class='btn btn-sm btn-warning' >مشخص کردن داور ها</a>" ;
                                    }
                                }
                                else{
                                    echo "<span class='badge bg-warning text-dark'>در انتظار</span>";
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
        <div class="card-footer">
            <?php if (!empty($pagination) && $pagination['totalPages'] > 1): ?>
                <nav aria-label="Page navigation">
                    <ul class="pagination justify-content-center">
                        <li class="page-item <?php echo $pagination['hasPrev'] ? '' : 'disabled'; ?>">
                            <a class="page-link" href="<?php echo \AsInc\Helper::route("referee_display_match") ;?>&page_num=<?php echo $pagination['prevPage']; ?>&search=<?= $data["search"] ?>">«</a>
                        </li>

                        <?php for ($i = 1; $i <= $pagination['totalPages']; $i++): ?>
                            <li class="page-item <?php echo ($i == $pagination['currentPage']) ? 'active' : ''; ?>">
                                <a class="page-link" href="<?php echo \AsInc\Helper::route("referee_display_match") ;?>&page_num=<?php echo $i; ?>&search=<?= $data["search"] ?>"><?php echo $i; ?></a>
                            </li>
                        <?php endfor; ?>

                        <li class="page-item <?php echo $pagination['hasNext'] ? '' : 'disabled'; ?>">
                            <a class="page-link" href="<?php echo \AsInc\Helper::route("referee_display_match") ;?>&page_num=<?php echo $pagination['nextPage']; ?>&search=<?= $data["search"] ?>">»</a>
                        </li>
                    </ul>
                </nav>
            <?php endif; ?>
        </div>
    </div>



</div>
