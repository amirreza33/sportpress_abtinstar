
<script src="<?= AS_URl_assets . '/js/tailwindcss@4.min.js' ?>"></script>
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/general.css?v=' . time() ?>">
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/gallery_live.css?v=' . time() ?>">
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/products.css?v=' . time() ?>">
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/banner.css' ?>">
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/responsive.css' ?>">
<?php
$component = new \App\inc\Frontend\Components\Component();
$banner_component   = new \App\inc\Frontend\Components\BannerComponent();
$product_component  = new \App\inc\Frontend\Components\ProductComponent();
$controller = new \App\controller\ProductController();
$data= $controller->index();
$pagination = $data['pagination'] ?? [];
$products = $data['products'] ?? [];

$homePageController = new \App\controller\HomePage();
$bannerInfo       = $homePageController->banner();
?>

<?php echo $banner_component->render($bannerInfo); ?>
<div class="w-full !max-w-[1560px] mx-auto !bg-none">
    <div class="grid grid-col-3 justify-center items-center" id="container">
        <?= $product_component->render_products_grid([
                'products' => $products
        ]) ?>
    </div>

    <?= $component->render_paginate($pagination) ?>
</div>

<script>
    // این شیء آدرس‌های مورد نیاز PHP را در اختیار جاوااسکریپت قرار می‌دهد
    let config = {
        ajax_url: '<?php echo admin_url("admin-ajax.php"); ?>',
    };
</script>
<script src="<?= AS_URl_assets . '/js/jquery.min.js' ?>"></script>
<script src="<?= AS_DIR_VIEW_URL . '/assets/js/custom/pagination.js' ?>"></script>
<script src="<?= AS_DIR_VIEW_URL . '/assets/js/shortcodes/products.js' ?>"></script>
