<?php
$game_id = intval($_GET['game_id'] ?? 0);  // استخراج match_id از URL
$controller = new \App\controller\gameController();
$data       = $controller->print_other_matches($game_id);
$status= $data['status'] ?? '';
if(count($data) != 0)
{
    $result     = $data['frames'] ?? [];
    $count      = count($result['player1']['frames']) ?? 0;
    $w         = 100 / ($count + 3);
    $keys  = array_keys($result['player1']['frames'] ?? []);
}


?>

<style>
    /* استایل‌های عمومی برای نمایش در مانیتور */
    .page-id-6387 header,
    .page-id-6387 footer,
    .page-id-6387 #site-header,
    .page-id-6387 #site-footer {
        display: none !important;
    }

    .page-id-6387 {
        background-color: #f0f0f0;
        margin: 0;
        padding: 20px 0;
    }

    .a4-container {
        width: 297mm;
        min-height: 210mm; /* در مانیتور حداقل ارتفاع داشته باشد */
        margin: 0 auto;
        background-color: white;
        box-sizing: border-box;
        padding: 2mm 10mm;
        box-shadow: 0 0 15px rgba(0,0,0,0.2);
        position: relative;
    }

    .a4-container * {
        box-sizing: border-box;
        max-width: 100%;
    }

    /* --- بخش حیاتی: بهینه‌سازی برای چاپ --- */
    @media print {
        @page {
            size: A4 landscape !important;
            margin: 0;
        }

        body {
            background: none !important;
            margin: 0 !important;
            padding: 0 !important;
            width: 100%;
        }

        .page-id-6387 {
            padding: 0 !important;
            background: none !important;
        }

        .a4-container {
            width: 100% !important; /* به جای عرض ثابت، از عرض کامل صفحه استفاده کن */
            height: auto !important;  /* حذف ارتفاع ثابت! بسیار مهم */
            min-height: 0 !important;
            margin: 0 !important;
            padding: 10mm !important; /* حاشیه امن برای محتوا در داخل کاغذ */
            box-shadow: none !important;
            border: none !important;
            page-break-after: avoid;
            page-break-inside: avoid;
            overflow: visible !important; /* اجازه بده محتوا به درستی رندر شود */
        }

        /* جلوگیری از تکه‌تکه شدن جدول‌ها یا بخش‌های مهم */
        tr, img, .important-section {
            page-break-inside: avoid !important;
        }

        /* مخفی سازی المان‌های اضافی */
        nav, footer, .sidebar, .ad-banner, .no-print {
            display: none !important;
        }
    }
</style>



<script src="<?= AS_URl_assets . '/js/tailwindcss@4.min.js' ?>"></script>

<div class="!mx-auto !w-[100%] p-10">

    <?php
    echo $controller->notice->show_notices_tailwind($controller->notice) ?? '';  // نمایش نوتیفیکیشن‌ها
    ?>
</div>
<?php if(count($data) != 0){ ?>

    <div class="mx-auto p-10 a4-container">

        <div class="!mb-6 !w-[100%] mx-auto mx-auto gap-4 border-gray-400 flex items-center justify-between text-xs text-center">
            <div class="flex items-center justify-center text-center gap-4 !border-1 !border-black !p-1 !px-8 rounded-[30px]">
                <img class="!w-[60px] !rounded-full" src="<?= AS_DIR_VIEW_URL ?>assets/images/test/images (2).jpg" alt="<?= $result['player2']['name'] ?? '' ?>" >
                <img class="!w-[60px] !rounded-full" src="<?= AS_DIR_VIEW_URL ?>assets/images/test/images (3).jpg" alt="<?= $result['player2']['name'] ?? '' ?>" >
                <img class="!w-[60px] !rounded-full" src="<?= AS_DIR_VIEW_URL ?>assets/images/test/images (4).jpg" alt="<?= $result['player2']['name'] ?? '' ?>" >
                <img class="!w-[60px] !rounded-full" src="<?= AS_DIR_VIEW_URL ?>assets/images/test/images (2).jpg" alt="<?= $result['player2']['name'] ?? '' ?>" >
            </div>
            <div class=""><img class="w-[140px] rounded-full" src="<?= AS_DIR_VIEW_URL ?>assets/images/test/logo-Billiard.jpg" alt=""></div>
        </div>
        <div class="!w-[70%] !mx-auto !mb-8 flex justify-center items-center">
            <div class="text-center">
                <h1 class="text-2xl !text-black mb-2 italic "><?= $data['title1'] ?></h1>
                <p class="text-lg !text-black font-bold border-b-2 border-black inline-block px-10"> <?= $data['title2'] ?> - <?= $data['season'] ?></p>
            </div>
        </div>
        <div class="!w-[70%] !mx-auto !mb-10">
            <table class="w-full !border-1 !border-black">
                <tr class="bg-gray-50 text-sm !border-1 !border-black">
                    <th class="border border-black p-2 !border-1 !text-black !border-black">شماره بازی</th>
                    <th class="!border !border-black p-2 !border-1 !text-black !border-black">مرحله</th>
                    <th class="border border-black p-2 !border-1 !text-black !border-black">شماره گروه</th>
                    <th class="border border-black p-2 !border-1 !text-black !border-black">شماره میز</th>
                    <th class="border border-black p-2 !border-1 !text-black !border-black">تاریخ</th>
                    <th class="!border !border-black p-2 !border-1 !text-black !border-black">زمان شروع</th>
                    <th class="border border-black p-2 !border-1 !text-black !border-black">زمان پایان</th>
                </tr>
                <tr class="h-12 text-center ">
                    <td class="border border-black !text-black !border-1"><?= $game_id ?></td>
                    <td class="!border !text-black !border-black text-[16px] !border-1"><?= $data['step'] ?? '' ?></td>
                    <td class="border border-black !text-black !border-1">-</td>
                    <td class="!border !border-black !text-black !border-1">-</td>
                    <td class="!border !border-black !text-black !border-1 text-[16px] font-normal"><?= $data['currentDate'] ?? '' ?></td>
                    <td class="!border !text-black !border-black text-[16px] !border-1"><?= $data['time']['start_date'] ?? '' ?></td>
                    <td class="!border !text-black !border-black text-[16px] !border-1"><?= $data['time']['end_date'] ?? '' ?></td>
                </tr>
            </table>
        </div>
        <div class=" !w-[95%]  !mx-auto">
            <table class="!text-black w-full w-auto !border-black !border-1 text-center">
                <thead>
                <tr class="h-15 leading-[0]">
                    <th class="p-0 relative overflow-hidden border border-black w-[<?= 2*$w ?>%] h-15">
                        <svg class="absolute inset-0 w-full h-full" preserveAspectRatio="none">
                            <line  x1="100%" y1="0" x2="0" y2="100%" stroke="black" stroke-width="1" />
                        </svg>

                        <span class="absolute !text-black  left-1 text-[12px] !font-bold">گیم</span>
                        <span class="!text-black absolute right-1 text-[12px] !font-bold">نام بازیکن</span>
                    </th>


                    <?php $i=1; foreach($keys as $key): ?>
                        <th class="!w-[<?= $w ?>%] !text-black !border !font-bold !text-center !border-black text-[16px] h-4 leading-[0]">
                            <div class="!w-full !text-center !bg-green-500"><?= $i++ ?></div>
                        </th>
                    <?php endforeach; ?>

                    <th class="!border !w-[<?= $w ?>%] text-[16px] !border-black font-black text-[10px] p-0 h-4 leading-[0]">
                        نتیجه
                    </th>
                </tr>
                </thead>
                <tbody>
                <tr class="h-16 ">
                    <td class="px-4 justify-between text-center font-bold !border-t-black flex !border-t-1 text-sm">
                        <div>
                            <?= $result['player1']['name'] ?? '' ?>
                        </div>
                        <img class="!w-[50px]" src="<?= $result['player1']['avatar'] ?>" alt="">
                    </td>
                    <?php
                    foreach($keys as $key): ?>
                        <td class="!border !font-bold !border-black"><?= ($result['player1']['frames'][$key]['points'] == 0 && $status != 'mo_end') ? '' : $result['player1']['frames'][$key]['points'] ?></td>
                    <?php endforeach;  ?>
                    <td class=" font-black !border !border-black text-lg"><?= ($result['player1']['total_points'] == 0 && $status != 'mo_end') ? '' : $result['player1']['total_points'] ?></td>
                </tr>
                <tr class="h-16 ">
                    <td class="px-4 text-center justify-between font-bold !border-t-black flex !border-t-1 text-sm">
                        <div>
                            <?= $result['player2']['name'] ?? '' ?>
                        </div>
                        <img class="!w-[50px]" src="<?= $result['player2']['avatar'] ?>" alt="">
                    </td>
                    <?php
                    foreach($keys as $key): ?>
                        <td class="!border !font-bold !border-black"><?= ($result['player2']['frames'][$key]['points'] == 0 && $status != 'mo_end') ? '' : $result['player2']['frames'][$key]['points'] ?></td>
                    <?php endforeach;  ?>
                    <td class=" font-black !border !border-black text-lg"><?= ($result['player2']['total_points'] == 0 && $status != 'mo_end') ? '' : $result['player2']['total_points'] ?></td>
                </tr>
                </tbody>
            </table>
        </div>
        <div class="!w-[80%] mx-auto">
            <div class="!w-[100%] flex !mt-5 !mb-9 justify-between items-center  px-4">
                <div class="!text-black text-center w-64 border-t-2 border-black pt-2 font-bold">امضاء بازیکن برنده ( <?= $data['winner'] ?? '' ?> ) </div>
                <div class="!text-black text-center w-64 border-t-2 border-black pt-2 font-bold"></div>
                <div class="!text-black text-center w-64 border-t-2 border-black pt-2 font-bold">امضاء بازیکن بازنده ( <?= $data['loser'] ?? '' ?> ) </div>
            </div>
            <div class="!w-[70%] mx-auto flex flex justify-around gap-4 text-sm font-bold italic mb-2">
                <div class="!text-black text-center w-64 border-t-2 border-black pt-2 font-bold">مسئول برگزاری</div>
                <div class="!text-black text-center w-64 border-t-2 border-black pt-2 font-bold">سرداور</div>
                <div class="text-center !text-black w-64 border-t-2 border-black pt-2 font-bold">داور</div>
            </div>
        </div>
    </div>
<?php } ?>


