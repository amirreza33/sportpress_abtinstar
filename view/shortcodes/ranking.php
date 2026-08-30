<?php
$component                = new \App\inc\Frontend\Components\Component();
$ranking_component        = new \App\inc\Frontend\Components\RankingComponent();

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

<?= $ranking_component->render_tabs( [
    'active_tab'   => [ 'id' => 'tab-content-1', 'gender' => 'male', 'title' => 'مردان' ],
    'inactive_tab' => [ 'id' => 'tab-content-2', 'gender' => 'female', 'title' => 'بانوان' ],
    'class'        => 'my-4',
] ); ?>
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
    <?= $ranking_component->render_player_ranking_list([
        'ranking' => $manualRankingSportSnooker,
        'title'   => 'رتبه بندی اسنوکر کشوری آقایان',
        'id'      => 'tab-content-1_manual_sportSnooker_male',
    ]); ?>

    <?= $ranking_component->render_player_ranking_list([
        'ranking' => $manualRankingSportHibal,
        'title'   => 'رتبه بندی هی بال کشوری آقایان',
        'id'      => 'tab-content-1_manual_sportHibal_male',
    ]); ?>

    <?= $ranking_component->render_player_ranking_list([
        'ranking' => $manualRankingEightBall,
        'title'   => 'رتبه بندی ایت بال کشوری آقایان',
        'id'      => 'tab-content-1_manual_pocket_male',
    ]); ?>
</div>

<?php
endif;
if (!empty($rankingSportSnooker) || !empty($rankingSportHibal) || !empty($rankingPocket)) : ?>
<div id="DBRanking" class="<?= $classRanking ?>" data-gender="male">
    <?= $ranking_component->render_player_ranking_list([
        'ranking' => $rankingSportSnooker,
        'title'   => 'رتبه بندی اسنوکر',
        'id'      => 'tab-content-1_sportSnooker_male',
    ]); ?>

    <?= $ranking_component->render_player_ranking_list([
        'ranking' => $rankingSportHibal,
        'title'   => 'رتبه بندی هی بال',
        'id'      => 'tab-content-1_sportHibal_male',
    ]); ?>

    <?= $ranking_component->render_player_ranking_list([
        'ranking' => $rankingPocket,
        'title'   => 'رتبه بندی ایت بال',
        'id'      => 'tab-content-1_pocket_male',
    ]); ?>
</div>
<?php endif;
if(!empty($manualRankingSportSnookerU21) || !empty($manualRankingSportHibalU21) || !empty($manualRankingEightBallU21)) :
?>
<div id="manualRankingU21" class="<?= $classRanking ?>" data-gender="male">
    <?= $ranking_component->render_player_ranking_list([
        'ranking' => $manualRankingSportSnookerU21,
        'title'   => 'زیر 21 سال رتبه بندی اسنوکر کشوری آقایان',
        'id'      => 'tab-content-1_manual_sportSnooker_male',
    ]); ?>

    <?= $ranking_component->render_player_ranking_list([
        'ranking' => $manualRankingSportHibalU21,
        'title'   => 'رتبه بندی هی بال کشوری آقایان زیر 21 سال',
        'id'      => 'tab-content-1_manual_sportHibal_male',
    ]); ?>

    <?= $ranking_component->render_player_ranking_list([
        'ranking' => $manualRankingEightBallU21,
        'title'   => 'رتبه بندی ایت بال کشوری آقایان زیر 21 سال',
        'id'      => 'tab-content-1_manual_pocket_male',
    ]); ?>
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
