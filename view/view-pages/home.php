<?php
$controller = new \App\controller\home() ;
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
                    به بیلیارد مارکت خوش آمدید
                </div>
                <div class="card-body">

                    <p>
                        بیلیارد مارکت یک پلتفرم برگزاری مسابقات ورزشی است
                        شما میتوانید در این پلتفرم به عنوان بازیکن یا برگزار کننده و داور شرکت کنید
                        بر اساس دسترسی های تعریف شده برای شما منو سمت راست تنظیم میشود
                        اگر بازیکن هستید برای ثبت نام از قسمت منو به قسمت ثبت نام در مسابقه مراجعه کنید.
                    </p>

                </div>
            </div>
        </div>
    </div>



    <div class="clearfix"></div>
    <div class="row mt-3">

        <div class="col-lg-4">
            <h2>اسنوکر رنکینگ</h2>
            <?= $data["snooker_ranking"] ?>
        </div>
        <div class="col-lg-4">
            <h2>هی بال رنکینگ</h2>
           <?=  $data["hibal_ranking" ] ?>
        </div>

        <div class="col-lg-4">
            <h2>ایت بال رنکینگ </h2>
            <?=  $data["pocket_ranking" ] ?>

        </div>



    </div>

</div>
