<?php
$controller = new \App\controller\playerHome() ;
?>
<div class="row" >
    <section class="col-lg-12" >
        <?php  echo  $data["display_notice"] ; ?>
    </section>
</div>
<style>
    body {
        background-color: #f8f9fa;
    }
    .table-title {
        margin: 20px 0;
        text-align: center;
        font-size: 24px;
        font-weight: bold;
    }
    .table {
        background-color: #ffffff;
        border-radius: 5px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }
    .rank{

        color: white;
    }
    .ranktable{
        border-radius: 15px;
    }
    .classtbody tr {
        background-color: white ;
        border: 1px solid #ddd !important;
        border-collapse: separate !important;
        border-spacing: 0 3px !important; /* فاصله عمودی بین ردیف‌ها */
    }
    .classtbody tr td:first-child {
        border-top-right-radius: 12px !important;
        border-bottom-right-radius: 12px !important;
    }
    .classtbody tr td:last-child {
        border-top-left-radius: 12px !important;
        border-bottom-left-radius: 12px !important;
    }
    .rankimage img {
        width: 100px;
        height: 100px;
    }

</style>

<div class="container mt-5">

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    جستجوی پیشرفته
                </div>
                <div class="card-body">
                    <form class="form-inline" action="" method="get">
                        <input type="hidden" name="mehr_panel_param" value="playerHome" />
                        <div class="form-group mr-2">
                            <label for="select_sport_fields" class="sr-only">رشته مسابقه</label>
                            <select class="form-control" id="select_sport_fields" name="sport_fields">
                                <option value="">انتخاب رشته</option>
                                <option value="sportSnooker" <?php echo (isset($data['sportField']) && $data['sportField'] == 'sportSnooker') ? 'selected' : ''; ?>>اسنوکر</option>
                                <option value="sportHibal" <?php echo (isset($data['sportField']) && $data['sportField'] == 'sportHibal') ? 'selected' : ''; ?>>هیبال</option>
                                <option value="pocket" <?php echo (isset($data['sportField']) && $data['sportField'] == 'pocket') ? 'selected' : ''; ?>>پاکت</option>
                                <option value="sportFoosball" <?php echo (isset($data['sportField']) && $data['sportField'] == 'sportFoosball') ? 'selected' : ''; ?>>فوتبال دستی</option>
                            </select>
                        </div>

                        <button type="submit" class="mr-2 btn btn-success">جستجو</button>
                    </form>


                </div>
            </div>
        </div>
    </div>


    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">مسابقات</h3>
                </div>
                <div class="card-body"  style="overflow-x:auto">
                    <table class="table table-bordered table-responsive" style="display: inline-table">
                        <thead>
                        <tr>
                            <th>نام مسابقه</th>
                            <th>تاریخ برگزاری</th>
                            <th>هزینه شرکت در مسابقه</th>
                            <th>رشته مسابقه</th>
                            <th>عملیات</th> <!-- ستون جدید -->
                        </tr>
                        </thead>
                        <tbody class="classtbody">
                        <?php if (!empty($data['matches'])): ?>
                            <?php
                            $types = [
                                'sportSnooker' => 'اسنوکر',
                                'sportFoosball' => 'فوتبال دستی',
                                'sportHibal' => 'هیبال',
                                'pocket' => 'پاکت',
                            ];

                            // شناسه کاربر جاری
                            $currentUserId = get_current_user_id();

                            // آدرس روت پرداخت (مثلاً /payment)
                            $paymentRoute = \AsInc\Helper::route("payment");
        ?>
        <?php foreach ($data['matches'] as $match): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($match['title']); ?></td>
                                    <td><?php echo htmlspecialchars($match['competition_date']); ?></td>
                                    <td><?php echo number_format(intval($match['competition_cost'])) . ' تومان'; ?></td>
                                    <td><?php echo isset($types[$match['competition_type']]) ? $types[$match['competition_type']] : 'نامشخص'; ?></td>
                                    <td>
                                        <a href="<?php echo esc_url($paymentRoute . '&user_id=' . $currentUserId . '&match_id=' . urlencode($match['ID'])); ?>" class="btn btn-primary btn-sm">
                                            شرکت میکنم
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
    <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center">مسابقه‌ای یافت نشد.</td>
                            </tr>
                        <?php endif; ?>
                        </tbody>
                    </table>


                </div>
                <div class="card-footer clearfix">
                    <ul class="pagination pagination-sm m-0 float-right">
                        <li class="page-item <?php echo $data['pagination']['hasPrev'] ? '' : 'disabled'; ?>">
                            <a class="page-link" href="<?php echo $data['pagination']['hasPrev'] ? $data['pagination']['prevUrl'] : '#'; ?>" aria-label="Previous">«</a>
                        </li>

                        <?php foreach ($data['pagination']['pages'] as $page): ?>
                            <li class="page-item <?php echo $page['isCurrent'] ? 'active' : ''; ?>">
                                <a class="page-link" href="<?php echo $page['url']; ?>"><?php echo $page['number']; ?></a>
                            </li>
                        <?php endforeach; ?>

                        <li class="page-item <?php echo $data['pagination']['hasNext'] ? '' : 'disabled'; ?>">
                            <a class="page-link" href="<?php echo $data['pagination']['hasNext'] ? $data['pagination']['nextUrl'] : '#'; ?>" aria-label="Next">»</a>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </div>



</div>
