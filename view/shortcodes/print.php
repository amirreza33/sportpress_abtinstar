<?php

use AsInc\Helper;

$game_id = intval($_GET['game_id'] ?? 0);  // استخراج match_id از URL
$controller = new \App\controller\gameController();
$data       = $controller->print($game_id);
$status     = $data['status'];
$logos      = $data['logos'];
$mainLogo     = $data['mainLogo'];
//$data       = $controller->print_other_matches($game_id);
if(count($data) != 0)
{
    $result     = $data['frames'] ?? [];
}
?>
<style>
    /* حذف هدر و فوتر در برگه شماره 6320 */
    .page-id-6320 header,
    .page-id-6320 footer,
    .page-id-6320 #site-header,
    .page-id-6320 #site-footer,
    .page-id-6320 .site-header,
    .page-id-6320 .site-footer {
        display: none !important;
    }

    /* حذف حاشیه‌های اضافی احتمالی */
    .page-id-6320 {
        margin-top: 0 !important;
        padding-top: 0 !important;
        background-color: white;
    }

    body {
        background-color: white;
        margin: 0 auto;
        display: flex;
        justify-content: center;

        padding: 40px 0;
    }

    .a4-container {
        background-color: white;
        width: 210mm;
        margin: 0 auto;
        position: absolute;
        left: 50%;
        top: 50%;
        transform: translate(-50%, -50%);
        margin-top: 80px !important;

        padding: 15mm;
        box-shadow: 0 0 20px rgba(0,0,0,0.5);
        box-sizing: border-box;
        /* ا
        ین خط باعث می‌شود در مانیتور بزرگتر دیده شود */

        background-color: white;

        /* ارتفاع ثابت را حذف کردیم */
        min-height: 297mm;
        padding: 15mm;
        box-sizing: border-box;
        box-shadow: 0 0 15px rgba(0,0,0,0.5);
        /* اجازه دهید ارتفاع بر اساس محتوا زیاد شود */
        height: auto;
        overflow: visible;


    }

    @media print {
        @page {
            size: A4 !important;
            margin: 0;
        }
        body { background: none; padding: 0; }
        .a4-container {
            box-shadow: none;
            margin: 0;
            width: 210mm; /* دقیق برای پرینتر */
        }

        /* جلوگیری از نصف شدن ردیف‌های جدول در بین دو صفحه */
        tr {
            page-break-inside: avoid;
        }
    
        body { background: none; padding: 0;margin: 0; display: block; }
        .a4-container {
            position: static !important;
            top: auto !important;
            left: auto !important;
            transform: none !important;
            box-shadow: none;
            margin: 0 auto;
            width: 210mm;
            padding: 1mm !important;
            margin: 0 !important;
            /*margin-bottom: 1mm !important;*/
        }
        tr {
            page-break-inside: avoid;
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
    <div class="a4-container !text-black  !mx-auto bg-white  border">

        <div class=" mx-auto gap-4 border-gray-400 flex items-center justify-between text-xs text-center">
            <?php if (!empty($logos)): ?>
                <div class="flex items-center justify-center text-center gap-4 !border-1 !border-black !p-3 !px-10 rounded-[30px]">
                    <?php foreach ($logos as $logo) : ?>
                        <img class="!w-[60px] !rounded-full" src="<?= $logo ?>" alt="" >
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <?php if (!empty($mainLogo)) : ?>
                <div class=""><img class="w-[140px] rounded-full" src="<?= $mainLogo ?>" alt=""></div>
            <?php endif; ?>
        </div>
        <div class="!w-[90%] !mx-auto !mb-4 flex justify-center items-center">
            <div class="text-center">
                <h1 class="text-2xl !text-black mb-2 italic "><?= $data['title1'] ?></h1>
                <p class="text-lg !text-black font-bold border-b-2 border-black inline-block px-10"> <?= $data['title2'] ?>
                    <?php if (!empty($data['title1']) || !empty($data['title2'])) : ?>
                        -
                    <?php endif; ?>
                    <?= $data['season'] ?>
                </p>
            </div>
        </div>

        <table class="w-full table-bordered border-collapse mb-6 text-sm !border-1 !border-black">
            <tr class="bg-gray-50 !border-1 !border-black">
                <th class="p-2 w-16 !border-1 !border-black !font-bold">شماره بازی</th>
                <th class="p-2 w-16 !border-1 !border-black !font-bold">مرحله</th>
                <th class="p-2 w-16 !border-1 !border-black !font-bold">گروه</th>
                <th class="p-2 w-24 !border-1 !border-black !font-bold">تاریخ</th>
                <th class="p-2 w-16 !border-1 !border-black !font-bold">شماره میز</th>
                <th class="p-2 w-16 !border-1 !border-black !font-bold">زمان شروع</th>
                <th class="p-2 w-16 !border-1 !border-black !font-bold">زمان پایان</th>
                <th class="p-2 w-16 !border-1 !border-black !font-bold">  زمان بازی (دقیقه) </th>
            </tr>
            <tr class="h-10">
                <td class="!border-1 !border-black !text-center"><span class="!text-center"><?= $game_id ?></span></td>
                <td class="!border-1 !border-black !text-center"><span><?= $data['step'] ?? '' ?></span></td>
                <td class="text-center !border-1 !border-black !text-center">-</td>
                <td class="!border-1 !border-black !text-center"><span><?= $data['currentDate'] ?? '' ?></span></td>
                <td class="!border-1 !border-black !text-center"><span>-</span></td>
                <td class="!border-1 !border-black !text-center"><span><?= $data['time']['start_date'] ?? 'نامشخص' ?></span></td>
                <td class="!border-1 !border-black !text-center"><span><?= $data['time']['end_date'] ?? 'نامشخص' ?></span></td>
                <td class="!border-1 !border-black !text-center"><span><?= $data['metas']['competition_duration'] ?? '' ?></span></td>
            </tr>
        </table>

        <div class="grid grid-cols-2 !my-10  gap-14 border-x border-t border-black ">
            <div class="relative">
                <div class="flex items-start !border-1  !border-black h-20 overflow-hidden">
                    <div class="flex !border-l-1 !border-black flex-col justify-center items-center border-l border-black bg-gray-100 px-3 h-full w-[20%]">
                        <span class="text-xs font-bold">A</span>
                        <span class="text-xs font-bold">الف</span>
                    </div>

                    <div class="flex flex-col !w-[65%] !overflow-hidden">
                        <div class="mr-2 mt-2 font-bold text-sm whitespace-nowrap">نام بازیکن:</div>

                        <div class="flex-1 font-bold text-sm px-2 text-right"><?= $result['player1']['name'] ?? '' ?>  </div>
                    </div>
                </div>
                <div class="
                                        flex justify-center items-center w-[150px]

                                        h-[60px]

                                        rounded-[10px]


                                        !top-[-2px]
                                        left-[-25px]
                                        absolute

                                       ">
                    <img class="absolute !rounded-[10px] !bottom-[-20px]  !w-[70px] object-contain" src="<?= $game['player_1_avatar'] ??   Helper::getAvatar('default_avatar_attachment_id') ?>"  alt="">
                </div>
            </div>
            <div class="relative">
                <div class="flex items-start !border-1 !border-black h-20 overflow-hidden">
                    <div class="flex !border-l-1 !border-black flex-col justify-center items-center border-l border-black bg-gray-100 px-3 h-full w-[20%]">
                        <span class="text-xs font-bold">B</span>
                        <span class="text-xs font-bold">ب</span>
                    </div>


                    <div class="flex flex-col">
                        <div class="mr-2 mt-2 font-bold text-sm whitespace-nowrap">نام بازیکن:</div>

                        <div class="flex-1 font-bold text-sm px-2 text-right"><?= $result['player2']['name'] ?? '' ?></div>
                    </div>
                </div>
                <div class="
                                        flex justify-center items-center w-[150px]

                                        h-[60px]

                                        rounded-[10px]

                                        top-[-2px]
                                        left-[-25px]
                                        absolute

                                       ">
                    <img class="absolute !rounded-[10px] !bottom-[-20px]  !w-[70px] object-contain" src="<?= $game['player_2_avatar'] ??   Helper::getAvatar('default_avatar_attachment_id') ?>"  alt="">
                </div>
            </div>
        </div>

        <table class="w-full !border-none !border-block text-center">
            <thead>
            <tr class="bg-gray-100 !border-1 !border-block font-bold">
                <th class="p-2 w-[10%] !border-1 !border-block">Break +50</th>
                <th class="p-2 w-[25%] !border-1 !border-block"> امتیازات A</th>
                <th class="p-2 w-[30%] w-24 !border-1 !border-block">فریم / گیم</th>
                <th class="p-2 w-[25%] !border-1 !border-block">امتیازات B</th>
                <th class="p-2 w-[10%] w-20 !border-1 !border-block">Break +50</th>
            </tr>
            </thead>
            <tbody>
            <?php
            $count = count($result['player1']['frames'] ?? []);
            $keys  = array_keys($result['player1']['frames'] ?? []);
            foreach ($keys as $key){
                ?>
                <tr class="h-8 !border-1 !border-block">
                    <td class="!border-1 !border-block"><span><?= ($result['player1']['frames'][$key]['break50'] == 0 && $status != 'mo_end') ? '' : $result['player1']['frames'][$key]['break50'] ?></span></td>
                    <td class="!border-1 !border-block"><span><?= ($result['player1']['frames'][$key]['points'] == 0 && $status != 'mo_end') ? '' : $result['player1']['frames'][$key]['points'] ?></span></td>
                    <td class="bg-gray-50 font-bold"><?= $result['player1']['frames'][$key]['number_frame'] ?? '' ?></td>
                    <td class="!border-1 !border-block"><span><?= ($result['player2']['frames'][$key]['points'] == 0 && $status != 'mo_end') ? '' : $result['player2']['frames'][$key]['points'] ?></span></td>
                    <td class="!border-1 !border-block"><span><?= ($result['player2']['frames'][$key]['break50'] == 0 && $status != 'mo_end') ? '' : $result['player2']['frames'][$key]['break50'] ?></span></td>
                </tr>
            <?php } ?>
            </tbody>
            <tfoot>
            <tr class="h-10">
                <td class=""></td>
                <td class="!border-1 !border-block bg-gray-50" ><?= ($result['player1']['total_points'] == 0 && $status != 'mo_end') ? '' : ($result['player1']['total_points'] ?? '') ?></td>
                <td class="font-bold text-xs !border-1 bg-gray-50 !border-block">نتیجه بازی<br>Total</td>
                <td class="!border-1 !border-block" ><?= ($result['player2']['total_points'] == 0 && $status != 'mo_end') ? '' : ($result['player2']['total_points'] ?? '') ?></td>
                <td class=""></td>
            </tr>
            <tr class="h-10 ">
                <td class="!border-none"><span></span></td>
                <td class="!border-b-1 !border-r-1 !border-block"><span> </span></td>
                <td class="!border-b-1 !border-block"><span class="font-bold">   نام برنده :<span class="!mr-2"><?= $data['winner'] ?? '' ?></span>   </span></td>
                <td class="!border-b-1 !border-l-1 !border-block font-bold !text-right"></td>
            </tr>
            </tfoot>
        </table>

        <div class="!mt-16 grid grid-cols-3 gap-y-12 text-sm font-bold">
            <div class="text-center">امضاء بازیکن A</div>
            <div class="text-center"></div>
            <div class="text-center">امضاء بازیکن B</div>
        </div>
        <div class="!mt-12 grid grid-cols-3 gap-y-12 text-sm font-bold">
            <div class="text-center">داور</div>
            <div class="text-center">سر داور</div>
            <div class="text-center">مسئول مسابقات</div>
        </div>

    </div>
<?php } ?>


