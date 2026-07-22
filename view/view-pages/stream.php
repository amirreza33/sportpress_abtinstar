<?php
$display_notice = $data["display_notice"] ?? '' ;
?>

<div class="container mt-5">
    <div class="row">
        <section class="col-lg-12">
            <?php echo $display_notice; ?>
        </section>
    </div>
    <?php
    if($display_notice == ""){
        $games      = $data['games'] ?? [];
        $pagination = $data["pagination"] ;


        ?>
        <div class="card" >
            <div class="card-header">
                نمایش بازی هایی که پخش زنده دارند.
            </div>

<!--            <div class="card">-->
<!--                <div class="card-header">-->
<!--                    جستجوی پیشرفته-->
<!--                </div>-->
<!--                <div class="card-body">-->
<!--                    <form class="form-inline" action="" method="get">-->
<!--                        <input type="hidden" name="mehr_panel_param" value="stream">-->
<!--                        <input type="hidden" name="page_num" value="--><?php //=  "1" ?><!--">-->
<!--                        <div class="form-group mr-2">-->
<!--                            <label for="select_sport_fields" class="sr-only">عبارت جست جو</label>-->
<!--                            <input type="text" name="search" value="--><?php //= $data["search"] ?><!--">-->
<!--                        </div>-->
<!---->
<!--                        <button type="submit" class="mr-2 btn btn-success">جستجو</button>-->
<!--                    </form>-->
<!---->
<!---->
<!--                </div>-->
<!--            </div>-->
            <div class="card-body"   style="overflow-x:auto">
                <table class="table table-bordered table-striped">
                    <thead>
                    <tr>
                        <th>بازیکنان</th>
                        <th>نام مسابقه</th>
                        <th>تاریخ شروع بازی</th>
                        <th>ساعت شروع بازی</th>
                        <th>جایگاه</th>
                        <th>کپی کردن لینک استریم</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if (!empty($games)): ?>
                        <?php foreach ($games as $game): ?>
                            <tr>
                                <td>
                                 <span
                                     title="<?= htmlspecialchars($game['player_one']['display_name'] ?? 'نامشخص', ENT_QUOTES, 'UTF-8') ?>"
                                     style="max-width:100px;
                           display:inline-block;
                           vertical-align:middle;
                           overflow:hidden;
                           white-space:nowrap;
                           text-overflow:ellipsis;">
                   <?= htmlspecialchars($game['player_one']['display_name'] ?? 'نامشخص', ENT_QUOTES, 'UTF-8') ?>
                </span><br>

                                    vs

                                    <br><span
                                        title="<?= htmlspecialchars($game['player_two']['display_name'] ?? 'نامشخص', ENT_QUOTES, 'UTF-8') ?>"
                                        style="max-width:100px;
                           display:inline-block;
                           vertical-align:middle;
                           overflow:hidden;
                           white-space:nowrap;
                           text-overflow:ellipsis;">
                    <?= htmlspecialchars($game['player_two']['display_name'] ?? 'نامشخص', ENT_QUOTES, 'UTF-8') ?>
                </span>
                                </td>
                                <td><?php echo $game['match_title'] ?? ''; ?></td>
                                <td><?php echo $game['start_date'] ?? ''; ?></td>
                                <td><?php echo $game['start_time'] ?? ''; ?></td>
                                <td>
                                    سید:
                                    <?= $game["round_number"] ?>
                                    <br>
                                    <span
                                        title="<?= htmlspecialchars($game['player_one']['display_name'] ?? 'نامشخص', ENT_QUOTES, 'UTF-8') ?>"
                                                                style="max-width:100px;
                                                   display:inline-block;
                                                   vertical-align:middle;
                                                   overflow:hidden;
                                                   white-space:nowrap;
                                                   text-overflow:ellipsis;">
                                            <?=htmlspecialchars($game['player_one']['display_name'] ?? 'نامشخص', ENT_QUOTES, 'UTF-8') ?>
                                        </span>:
                                                            <?= $game['position_1'] ?>
                                                            <br>
                                                            <span
                                                                title="<?= htmlspecialchars($game['player_two']['display_name'] ?? 'نامشخص', ENT_QUOTES, 'UTF-8') ?>"
                                                                style="max-width:100px;
                                                   display:inline-block;
                                                   vertical-align:middle;
                                                   overflow:hidden;
                                                   white-space:nowrap;
                                                   text-overflow:ellipsis;">
                                            <?=htmlspecialchars($game['player_two']['display_name'] ?? 'نامشخص', ENT_QUOTES, 'UTF-8') ?>
                                        </span>:
                                    <?= $game['position_2'] ?>
                                </td>


                                <td>
                                    <button type="button" class="btn btn-danger mt-2 copy-link-btn" data-link="<?= esc_url($game['live']) ?>">
                                        کپی
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center">بازی ای یافت نشد.</td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="card-footer mx-auto">
                <?= (new \App\inc\PanelPaginator())->render_pagination($data['pagination']) ?>
            </div>
        </div>
        <?php
    }

    ?>


</div>


<script src="<?= AS_DIR_VIEW_URL . 'assets/js/custom/stream.js?v=' . time() ?>"></script>