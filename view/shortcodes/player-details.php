<?php

use AsInc\Helper;

$game_id = intval($_GET['game_id'] ?? 0);  // استخراج game_id از URL
$controller = new \App\controller\gameController();
$result      = $controller->index($game_id);
$data = $result['frames'] ?? [];
$frameIDs = array_keys($data['player1']['frames'] ?? []);

$number = 1;
$rows  = [];

foreach ($frameIDs as $id) {
    $rows[] = [
        'number'    => $number++,
        'p1_breaks' => $data['player1']['frames'][$id]['break50'] ?? 0,
        'p1_points' => $data['player1']['frames'][$id]['points'] ?? 0,
        'p2_points' => $data['player2']['frames'][$id]['points'] ?? 0,
        'p2_breaks' => $data['player2']['frames'][$id]['break50'] ?? 0,
    ];
}

$finalScores = [];
$finalScores['player1_wins'] = $result['final_scores']['player1_wins'];
$finalScores['player2_wins'] = $result['final_scores']['player2_wins'];
?>
<script src="<?= AS_URl_assets . '/js/tailwindcss@4.min.js' ?>"></script>
<script defer src="<?php echo AS_DIR_VIEW_URL ?>assets/js/alpine.min.js"></script>
<script>
    function framesTable(gameId) {
        return {
            rows: [],
            finalScores: { player1_wins: 0, player2_wins: 0 }, // اضافه شد
            timer: null,

            async fetchData() {
                const ajaxUrl = '<?php echo admin_url('admin-ajax.php'); ?>';  // URL Ajax WordPress
                const url = ajaxUrl + '?action=get_game_frames&game_id=' + gameId;
                const res = await fetch(url);
                const data  = await res.json();
                this.rows = data.frames || [];
                this.finalScores.player1_wins = data.final_scores?.player1_wins ?? 0;
                this.finalScores.player2_wins = data.final_scores?.player2_wins ?? 0;
            },

            start() {
                this.fetchData(); // بار اول
                this.timer = setInterval(() => {
                    this.fetchData();
                }, 60000); // هر ۱ دقیقه
            },

            stop() {
                clearInterval(this.timer);
            }
        }
    }
</script>

<section class="!bg-black" x-data='{ rows: <?= json_encode($rows) ?>, finalScores: <?= json_encode($finalScores) ?> }'>
    <div class=" !border !border-[#CA0000] !border-[1px] !rounded-[10px] !m-1 md:!m-10" x-data="framesTable(<?= (int)$_GET['game_id'] ?>)"
         x-init="start()">
        <div class=" px-4 !py-15">
            <div class="flex justify-center !mt-10 gap-4 md:gap-30">
                <a href="<?= $data['player1']["url"] ?>">
                    <div class="flex justify-center items-center flex-col gap-4">
                        <div class="
                                        flex justify-center items-center w-[120px] sm:w-[150px]
                                        md:h-[100px]
                                        h-[80px]
                                       !border-[#CA0000]
                                        rounded-[10px]
                                        !border
                                        !border-[1px]
                                        relative

                                       ">
                            <img class="absolute !bottom-[0px]  !w-full h-[109px]  md:h-[129px] object-contain" src="<?= $data['player1']['avatar'] ??   Helper::getAvatar('default_avatar_attachment_id') ?>"  alt="">
                        </div>
                        <span class="!text-white text-center text-sm md:text-lg font-bold"><?= $data["player1"]["name"] ?> </span>
                    </div>
                </a>
                <div class="flex justify-center items-center">
                    <div class="flex p-1 justify-around items-center w-[70px] h-[39px] !border-[#CA0000] rounded-[5px] !font-bold !text-white !border !border-[1px] ">
                        <span x-text="finalScores.player1_wins">
<!--                            --><?php //= $result["final_scores"] ? $result['final_scores']['player1_wins'] : 0 ?>
                        </span>
                        <span class="h-[80%] my-auto border-l-[#CA0000] !border-l"></span>
                        <span x-text="finalScores.player2_wins">
<!--                            --><?php //= $result["final_scores"] ? $result['final_scores']['player2_wins'] : 0 ?>
                        </span>
                    </div>

                </div>
                <a class="flex flex-col gap-3 justify-center items-center" href="<?= $data['player2']['url'] ?>">
                    <div class="
                                flex justify-center items-center w-[120px] sm:w-[150px]
                                md:h-[100px]
                                h-[80px]
                               !border-[#CA0000]
                                rounded-[10px]
                                !border
                                !border-[1px]
                                relative

                            ">
                        <img class="absolute !bottom-[0px]  !w-full h-[109px]  md:h-[129px] object-contain" src="<?= $data['player2']['avatar'] ??  Helper::getAvatar('default_avatar_attachment_id') ?>" alt="">
                    </div>
                    <span class="!text-white text-center text-sm md:text-lg font-bold"><?= $data['player2']['name'] ?> </span>
                </a>

            </div>
        </div>
        <div x-data="{showTable : false}" class="!mb-3">
            <div class="!border !border-[#CA0000] !mx-auto !border-[1px] !rounded-[10px] flex justify-center items-center cursor-pointer !text-white !w-[130px] sm:!w-[150px] !py-2 !text-[12px] sm:!text-[16px] !px-6 hover:bg-[#CA0000] !mb-6" @click="showTable = !showTable">جزئیات بیشتر</div>
            <div x-show="showTable" class="flex justify-center items-center mx-auto !w-[90%] md:!w-[70%] overflow-x-auto">
                <table class="!text-white !border-none !w-[100%] !mb-10"
                >
                    <tr class="!text-bold !text-[16px] md:!text-[20px] !border-[#ccc] !border-b-1">
                        <th>break+50</th>
                        <th>point</th>
                        <th>frame</th>
                        <th>point</th>
                        <th>break+50</th>
                    </tr>
                    <tbody>
                    <template x-for="row in rows" :key="row.number">
                        <tr>
                            <th x-text="row.p1_breaks"></th>
                            <th x-text="row.p1_points"></th>
                            <th x-text="row.number"></th>
                            <th x-text="row.p2_points"></th>
                            <th x-text="row.p2_breaks"></th>
                        </tr>
                    </template>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
