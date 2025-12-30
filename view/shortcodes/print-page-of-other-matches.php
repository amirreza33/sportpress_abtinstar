<?php
$game_id = intval($_GET['game_id'] ?? 0);  // استخراج match_id از URL

$controller = new \App\controller\gameController();
$data       = $controller->print_other_matches($game_id);
$result     = $data['frames'] ?? [];
$count      = count($result['player1']['frames']) ?? 0;
$w         = 100 / ($count + 3);
$keys  = array_keys($result['player1']['frames'] ?? []);
var_dump($data);
?>
<script src="<?= AS_URl_assets . '/js/tailwindcss@4.min.js' ?>"></script>
<div class="mx-auto p-10">
    <div class=" !w-[70%] mx-auto mx-auto gap-4 border-gray-400 flex items-center justify-between text-xs text-center">
        <div class="flex items-center justify-center text-center gap-4 !border-1 !border-black !p-3 !px-10 rounded-[30px]">
            <img class="!w-[60px] !rounded-full" src="<?= AS_DIR_VIEW_URL ?>assets/images/test/images (2).jpg" alt="<?= $result['player2']['name'] ?? '' ?>" >
            <img class="!w-[60px] !rounded-full" src="<?= AS_DIR_VIEW_URL ?>assets/images/test/images (3).jpg" alt="<?= $result['player2']['name'] ?? '' ?>" >
            <img class="!w-[60px] !rounded-full" src="<?= AS_DIR_VIEW_URL ?>assets/images/test/images (4).jpg" alt="<?= $result['player2']['name'] ?? '' ?>" >
            <img class="!w-[60px] !rounded-full" src="<?= AS_DIR_VIEW_URL ?>assets/images/test/images (2).jpg" alt="<?= $result['player2']['name'] ?? '' ?>" >
        </div>
        <div class=""><img class="w-[140px] rounded-full" src="<?= AS_DIR_VIEW_URL ?>assets/images/test/logo-Billiard.jpg" alt=""></div>
    </div>
    <div class="!w-[70%] !mx-auto flex justify-center items-center">
        <div class="text-center">
            <h1 class="text-2xl font-black mb-2 italic">جدول ثبت امتیازات مسابقات پاکت بیلیارد</h1>
            <p class="text-lg font-bold border-b-2 border-black inline-block px-10">تهران کاپ - پاییز ۱۴۰۴</p>
        </div>
    </div>
    <div class="!w-[70%] !mx-auto !mt-[-90px]">
        <table class="w-full !border-1 !border-black">
            <tr class="bg-gray-50 text-sm !border-1 !border-black">
                <th class="border border-black p-2 !border-1 !border-black">شماره بازی</th>
                <th class="border border-black p-2 !border-1 !border-black">مرحله</th>
                <th class="border border-black p-2 !border-1 !border-black">شماره گروه</th>
                <th class="border border-black p-2 !border-1 !border-black">شماره میز</th>
                <th class="border border-black p-2 !border-1 !border-black">تاریخ</th>
                <th class="border border-black p-2 !border-1 !border-black">زمان شروع</th>
                <th class="border border-black p-2 !border-1 !border-black">زمان پایان</th>
            </tr>
            <tr class="h-12 text-center ">
                <td class="border border-black !border-1"><?= $game_id ?></td>
                <td class="border border-black text-[16px] !border-1"><?= $data['step'] ?? '' ?></td>
                <td class="border border-black !border-1">-</td>
                <td class="border border-black !border-1">-</td>
                <td class="border border-black !border-1 text-[16px] font-normal"><?= $data['currentDate'] ?? '' ?></td>
                <td class="border border-black text-[16px] !border-1"><?= $data['time']['start_date'] ?? '' ?></td>
                <td class="border border-black text-[16px] !border-1"><?= $data['time']['end_date'] ?? '' ?></td>
            </tr>
        </table>
    </div>
    <div class=" !w-[80%] !mt-[-90px] !mx-auto">
        <table class="w-full w-auto !border-black !border-1 text-center">
            <thead>
            <tr class="h-15 leading-[0]">
                <th class="p-0 relative overflow-hidden border border-black w-[<?= 2*$w ?>%] min-w-[250px] h-15">
                    <svg class="absolute inset-0 w-full h-full" preserveAspectRatio="none">
                        <line  x1="100%" y1="0" x2="0" y2="100%" stroke="black" stroke-width="1" />
                    </svg>

                    <span class="absolute  left-12 text-[12px] !font-bold">گیم</span>
                    <span class="absolute right-12 text-[12px] !font-bold">نام بازیکن</span>
                </th>


                <?php $i=1; foreach($keys as $key): ?>
                    <th class="!w-[<?= $w ?>%] !border !font-bold !text-center !border-black text-[16px] h-4 leading-[0]">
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
                <td class="px-4 justify-between text-center font-bold !border-t-black flex !border-t-1 text-lg">
                    <div>
                        <?= $result['player1']['name'] ?? '' ?>
                    </div>
                    <img class="!w-[50px]" src="<?= $result['player1']['avatar'] ?>" alt="">
                </td>
                <?php
                foreach($keys as $key): ?>
                    <td class="!border !font-bold !border-black"><?= $result['player1']['frames'][$key]['points'] ?></td>
                <?php endforeach;  ?>
                <td class=" font-black !border !border-black text-lg"><?= $result['player1']['total_points'] ?></td>
            </tr>
            <tr class="h-16 ">
                <td class="px-4 text-center justify-between font-bold !border-t-black flex !border-t-1 text-lg">
                    <div>
                        <?= $result['player2']['name'] ?? '' ?>
                    </div>
                    <img class="!w-[50px]" src="<?= $result['player2']['avatar'] ?>" alt="">
                </td>
                <?php
                foreach($keys as $key): ?>
                    <td class="!border !font-bold !border-black"><?= $result['player2']['frames'][$key]['points'] ?></td>
                <?php endforeach;  ?>
                <td class=" font-black !border !border-black text-lg"><?= $result['player2']['total_points'] ?></td>
            </tr>
            </tbody>
        </table>
    </div>
    <div class="!w-[70%] !mt-[-90px] mx-auto">
        <div class="!w-[100%] flex justify-between items-center mt-10 px-4">
            <div class="text-center w-64 border-t-2 border-black pt-2 font-bold">امضاء بازیکن برنده ( <?= $data['winner'] ?? '' ?> ) </div>
            <div class="text-center w-64 border-t-2 border-black pt-2 font-bold"></div>
            <div class="text-center w-64 border-t-2 border-black pt-2 font-bold">امضاء بازیکن بازنده ( <?= $data['loser'] ?? '' ?> ) </div>
        </div>
        <div class="!w-[70%] mx-auto flex flex justify-around gap-4 text-sm font-bold italic mb-2">
            <div class="text-center w-64 border-t-2 border-black pt-2 font-bold">مسئول برگزاری</div>
            <div class="text-center w-64 border-t-2 border-black pt-2 font-bold">سرداور</div>
            <div class="text-center w-64 border-t-2 border-black pt-2 font-bold">داور</div>
        </div>
        </div>
</div>


