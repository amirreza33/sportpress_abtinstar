<?php
$component                = new \App\inc\Component();

$controllerRanking        = new \App\controller\rankingController();
$count = 12;
$manualRankingSportHibal  = $controllerRanking->manual_ranking('sportHibal',$count,'male');
$manualRankingEightBall  = $controllerRanking->manual_ranking('pocket',$count,'male');
$manualRankingSportSnooker  = $controllerRanking->manual_ranking('sportSnooker',$count,'male');

$rankingSportHibal            = $controllerRanking->ranking_db('sportHibal',$count,'آقایان');
$rankingPocket            = $controllerRanking->ranking_db('pocket',$count,'آقایان');
$rankingSportSnooker             = $controllerRanking->ranking_db('sportSnooker',$count,'آقایان');


?>

<script src="<?= AS_URl_assets . '/js/tailwindcss@4.min.js' ?>"></script>
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/general.css' ?>">
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/ranking.css' ?>">
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/responsive.css' ?>">

<?= $component->render_btn_ranking([
    'active' => [
        'title' => 'آقایان',
        'id'    => "tab-content-1",
        'gender' => 'male'
    ],
    'no_active' => [
        'title' => 'بانوان',
        'id'    => "tab-content-2",
        'gender' => 'female'
    ]
]) ?>

<div id="manualRanking" class="!mt-20 flex flex-col md:flex-row gap-4 items-center md:items-start justify-center container md:pl-0 !max-w-[1560px] " data-gender="male">
    <?= $component->render_player_ranking_card($manualRankingSportSnooker,' رتبه بندی اسنوکر کشوری آقایان',"tab-content-1_manual_sportSnooker_male",'!w-full  lg:!w-[400px]') ?>
    <?= $component->render_player_ranking_card($manualRankingSportHibal,' رتبه بندی هی بال کشوری آقایان ',"tab-content-1_manual_sportHibal_male" ,'!w-full  lg:!w-[400px]') ?>
    <?= $component->render_player_ranking_card($manualRankingEightBall,' رتبه بندی ایت بال کشوری آقایان ',"tab-content-1_manual_pocket_male",'!w-full  lg:!w-[400px]' ) ?>
</div>


<div id="DBRanking" class="!mt-20 flex flex-col md:flex-row gap-4 items-center md:items-start justify-center container !px-0 md:pl-0 !max-w-[1560px] " data-gender="male">

    <?= $component->render_player_ranking_card($rankingSportSnooker,'رتبه بندی اسنوکر ',"tab-content-1_sportSnooker_male",'','!w-full  lg:!w-[400px]') ?>
    <?= $component->render_player_ranking_card($rankingSportHibal,'رتبه بندی هی بال',"tab-content-1_sportHibal_male",'','!w-full  lg:!w-[400px]' ) ?>
    <?= $component->render_player_ranking_card($rankingPocket,'رتبه بندی ایت بال',"tab-content-1_pocket_male",'','!w-full  lg:!w-[400px]' ) ?>

</div>
<div id="RankingSection" class="mb-5"></div>
<script>
    // این شیء آدرس‌های مورد نیاز PHP را در اختیار جاوااسکریپت قرار می‌دهد-->
    let config = {
        ajax_url: '<?php echo admin_url("admin-ajax.php"); ?>',
        count   : '<?php echo $count ?>',
        is_home : 0
    }
</script>
<script src="<?= AS_URl_assets . '/js/jquery.min.js' ?>"></script>
<script src="<?= AS_URl_assets . '/js/jquery.min.js' ?>"></script>
<script src="<?= AS_DIR_VIEW_URL . 'assets/js/custom/btn_ranking.js' ?>"></script>
<script src="<?= AS_DIR_VIEW_URL . 'assets/js/custom/loading.js' ?>"></script>
<script src="<?= AS_DIR_VIEW_URL . 'assets/js/shortcodes/ranking.js' ?>"></script>
