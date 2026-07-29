<?php
$component                = new \App\inc\Component();

$controllerRanking        = new \App\controller\rankingController();
$count = 12;

$manualRankingSportHibal  = $controllerRanking->manual_ranking('sportHibal',$count,'male');
$manualRankingEightBall  = $controllerRanking->manual_ranking('pocket',$count,'male');
$manualRankingSportSnooker  = $controllerRanking->manual_ranking('sportSnooker',$count,'male');

$manualRankingSportHibalU21  = $controllerRanking->manual_ranking('sportHibal',$count,'male','u21');
$manualRankingEightBallU21  = $controllerRanking->manual_ranking('pocket',$count,'male','u21');
$manualRankingSportSnookerU21  = $controllerRanking->manual_ranking('sportSnooker',$count,'male','u21');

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
])
?>
<style>
    .post-box
    {
        padding: 30px;
    }
</style>
<?php
$classRanking = '!bg-[var(--box)] !border !border-neutral-700/80 rounded-lg !mt-20 grid grid-cols-1 lg:grid-cols-3 gap-4 items-start justify-start container !max-w-[1560px]';


if(!empty($manualRankingSportSnooker) || !empty($manualRankingSportHibal) || !empty($manualRankingEightBall)) :
?>
<div id="manualRanking" class="<?= $classRanking ?> " data-gender="male">
    <?= $component->render_player_ranking_card($manualRankingSportSnooker,' رتبه بندی اسنوکر کشوری آقایان',"tab-content-1_manual_sportSnooker_male",'') ?>
    <?= $component->render_player_ranking_card($manualRankingSportHibal,' رتبه بندی هی بال کشوری آقایان ',"tab-content-1_manual_sportHibal_male" ,'') ?>
    <?= $component->render_player_ranking_card($manualRankingEightBall,' رتبه بندی ایت بال کشوری آقایان ',"tab-content-1_manual_pocket_male",'' ) ?>
</div>

<!-- Section divider — faded line + label, separates "کشوری" from "داخلی" rankings -->
<!--<div class="!max-w-[1560px] container md:pl-0 flex items-center gap-3 my-14 !mt-10">-->
<!--    <div class="flex-1 h-px" style="background:linear-gradient(90deg, transparent, rgba(202,0,0,.35), transparent);"></div>-->
<!--    <span class="flex items-center gap-1.5 text-[11px] text-[#8b8d96] bg-white/[0.04] border border-white/10 px-3 py-1.5 rounded-full whitespace-nowrap">-->
<!--        <svg class="w-3 h-3" style="color:#ff4d4d" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>-->
<!--        رتبه‌بندی داخلی باشگاه-->
<!--    </span>-->
<!--    <div class="flex-1 h-px" style="background:linear-gradient(90deg, transparent, rgba(202,0,0,.35), transparent);"></div>-->
<!--</div>-->

<?php
endif;
if (!empty($rankingSportSnooker) || !empty($rankingSportHibal) || !empty($rankingPocket)) : ?>
<div id="DBRanking" class="<?= $classRanking ?>" data-gender="male">
    <?= $component->render_player_ranking_card($rankingSportSnooker,'رتبه بندی اسنوکر ',"tab-content-1_sportSnooker_male",'') ?>
    <?= $component->render_player_ranking_card($rankingSportHibal,'رتبه بندی هی بال',"tab-content-1_sportHibal_male",'' ) ?>
    <?= $component->render_player_ranking_card($rankingPocket,'رتبه بندی ایت بال',"tab-content-1_pocket_male",'') ?>
</div>
<?php endif;
if(!empty($manualRankingSportSnookerU21) || !empty($manualRankingSportHibalU21) || !empty($manualRankingEightBallU21)) :
?>
<div id="manualRankingU21" class="<?= $classRanking ?>" data-gender="male">
    <?= $component->render_player_ranking_card($manualRankingSportSnookerU21,' زیر 21 سال رتبه بندی اسنوکر کشوری آقایان',"tab-content-1_manual_sportSnooker_male") ?>
    <?= $component->render_player_ranking_card($manualRankingSportHibalU21,' رتبه بندی هی بال کشوری آقایان زیر 21 سال ',"tab-content-1_manual_sportHibal_male" ) ?>
    <?= $component->render_player_ranking_card($manualRankingEightBallU21,' رتبه بندی ایت بال کشوری آقایان زیر 21 سال ',"tab-content-1_manual_pocket_male") ?>
</div>
<?php endif; ?>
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
