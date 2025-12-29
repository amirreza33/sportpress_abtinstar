<?php
$game_id = intval($_GET['game_id'] ?? 0);  // استخراج match_id از URL

$controller = new \App\controller\gameController();
$data       = $controller->print($game_id);
$result     = $data['frames'];
?>
<script src="<?= AS_URl_assets . '/js/tailwindcss@4.min.js' ?>"></script>
<div class="w-[80%] mx-auto bg-white p-8 border">

    <div class=" mx-auto gap-4 border-gray-400 flex items-center justify-between text-xs text-center">
        <div class="flex items-center justify-center text-center gap-4 !border-1 !border-[#ca0000] !p-3 !px-10 rounded-[30px]">
            <img class="!w-[40px]" src="<?= AS_DIR_VIEW_URL ?>assets/images/test/images (2).jpg" alt="<?= $result['player2']['name'] ?? '' ?>" >
            <img class="!w-[40px]" src="<?= AS_DIR_VIEW_URL ?>assets/images/test/images (3).jpg" alt="<?= $result['player2']['name'] ?? '' ?>" >
            <img class="!w-[40px]" src="<?= AS_DIR_VIEW_URL ?>assets/images/test/images (4).jpg" alt="<?= $result['player2']['name'] ?? '' ?>" >
            <img class="!w-[40px]" src="<?= AS_DIR_VIEW_URL ?>assets/images/test/images (2).jpg" alt="<?= $result['player2']['name'] ?? '' ?>" >
        </div>
        <div><img class="w-[100px]" src="<?= AS_DIR_VIEW_URL ?>assets/images/test/logo-Billiard.jpg" alt=""></div>
    </div>
    <div class="flex justify-between items-start">
        <div class="w-24"></div> <div class="text-center flex-1">
            <h1 class="text-xl font-bold">فدراسیون بولینگ و بیلیارد جمهوری اسلامی ایران</h1>
            <h2 class="text-lg font-semibold ">مسابقات انتخابی تیم ملی اسنوکر بزرگسالان آقایان جهت حضور در بازیهای آسیایی ۲۰۲۳</h2>
            <h3 class="text-md ">اردیبهشت ماه ۱۴۰۲ - تهران</h3>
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

    <div class="grid grid-cols-2 gap-14 border-x border-t border-black mb-0">
        <div class="relative">
            <div class="flex items-center !border-1 !border-black h-20 overflow-hidden">
                <div class="flex !border-l-1 !border-black flex-col justify-center items-center border-l border-black bg-gray-100 px-3 h-full w-[20%]">
                    <span class="text-xs font-bold">A</span>
                    <span class="text-xs font-bold">الف</span>
                </div>

                <span class="mr-2 font-bold text-sm whitespace-nowrap">نام بازیکن:</span>

                <span class="flex-1 font-bold text-sm px-2 text-right"><?= $result['player1']['name'] ?? '' ?></span>
                <!--            <img class=" !h-[120%]" src="--><?php //=$result['player1']['avatar'] ?><!--" alt="--><?php //= $result['player1']['name'] ?? '' ?><!--" >-->
            </div>
            <div class="
                                        flex justify-center items-center w-[150px]
                                        md:h-[100px]
                                        h-[80px]
                                       !border-[#CA0000]
                                        rounded-[10px]
                                        !border
                                        !border-[1px]
                                        top-[27px]
                                        left-3
                                        absolute

                                       ">
                <img class="absolute !rounded-[10px] !bottom-[0px]  !w-full h-[109px]  md:h-[129px] object-contain" src="<?= $game['player_1_avatar'] ??  AS_URl_assets . '/avatar.jpg' ?>"  alt="">
            </div>
        </div>
        <div class="relative">
            <div class="flex items-center !border-1 !border-black h-20 overflow-hidden">
                <div class="flex !border-l-1 !border-black flex-col justify-center items-center border-l border-black bg-gray-100 px-3 h-full w-[20%]">
                    <span class="text-xs font-bold">B</span>
                    <span class="text-xs font-bold">ب</span>
                </div>

                <span class="mr-2 font-bold text-sm whitespace-nowrap">نام بازیکن:</span>

                <span class="flex-1 font-bold text-sm px-2 text-right"><?= $result['player2']['name'] ?? '' ?></span>
                <!--            <img class=" !h-[120%]" src="--><?php //=$result['player1']['avatar'] ?><!--" alt="--><?php //= $result['player1']['name'] ?? '' ?><!--" >-->
            </div>
            <div class="
                                        flex justify-center items-center w-[150px]
                                        md:h-[100px]
                                        h-[80px]
                                       !border-[#CA0000]
                                        rounded-[10px]
                                        !border
                                        !border-[1px]
                                        top-[27px]
                                        left-3
                                        absolute

                                       ">
                <img class="absolute !rounded-[10px] !bottom-[0px]  !w-full h-[109px]  md:h-[129px] object-contain" src="<?= $game['player_2_avatar'] ??  AS_URl_assets . '/avatar.jpg' ?>"  alt="">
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
        $count = count($result['player1']['frames']);
        $keys  = array_keys($result['player1']['frames']);
        foreach ($keys as $key){
            ?>
            <tr class="h-8 !border-1 !border-block">
                <td class="!border-1 !border-block"><span><?= $result['player1']['frames'][$key]['break50'] ?></span></td>
                <td class="!border-1 !border-block"><span><?= $result['player1']['frames'][$key]['points'] ?></span></td>
                <td class="bg-gray-50 font-bold"><?= $result['player1']['frames'][$key]['number_frame'] ?></td>
                <td class="!border-1 !border-block"><span><?= $result['player2']['frames'][$key]['points'] ?></span></td>
                <td class="!border-1 !border-block"><span><?= $result['player2']['frames'][$key]['break50'] ?></span></td>
            </tr>
        <?php } ?>
        </tbody>
        <tfoot>
        <tr class="h-10">
            <td class=""></td>
            <td class="!border-1 !border-block bg-gray-50" ><?= $result['player1']['total_points'] ?? '' ?></td>
            <td class="font-bold text-xs !border-1 bg-gray-50 !border-block">نتیجه بازی<br>Total</td>
            <td class="!border-1 !border-block" ><?= $result['player2']['total_points'] ?? '' ?></td>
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

    <div class="mt-12 grid grid-cols-3 gap-y-12 text-sm font-bold">
        <div class="text-center">امضاء بازیکن A</div>
        <div class="text-center"></div>
        <div class="text-center">امضاء بازیکن B</div>
    </div>
    <div class="mt-12 grid grid-cols-3 gap-y-12 text-sm font-bold">
        <div class="text-center">داور</div>
        <div class="text-center">سر داور</div>
        <div class="text-center">مسئول مسابقات</div>
    </div>

</div>


