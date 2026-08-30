<?php
$controller = new \App\controller\newsController();
$categories = $controller->get_categories();
$news_data       = $controller->get_news_paginated();
$news_html       = $news_data['news_html'];

$component       = new \App\inc\Frontend\Components\Component();
$news_component  = new \App\inc\Frontend\Components\NewsComponent();
$pagination = $news_data['pagination'] ?? [];


$controllerNews = new \App\controller\newsController();
$newsHome           = $controllerNews->get_news('all',4,'_show_in_featured_news','full');

?>
<script src="<?= AS_URl_assets . '/js/tailwindcss@4.min.js' ?>"></script>
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/general.css' ?>">
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/responsive.css' ?>">

<?= $news_component->render_featured_news_section([
        'news' => $newsHome
])?>

<nav id="category-nav" class="container !w-[92%] mx-auto mt-5 !text-[var(--primary-white)] gap-4 relative z-[5] flex flex-row justify-center items-center flex-wrap py-3 px-0 md:p-3 w-full mx-auto">
    <div class="cursor-pointer category-item cursor-pointer !text-[var(--primary-white)] px-4 w-auto flex justify-center items-center h-[40px] !border-2 rounded-[67px] !border-[var(--primary-red)]" data-slug="all">همه</div>
    <?php foreach ($categories as $category){ ?>
        <div class="category-item cursor-pointer cursor-pointer !text-[var(--primary-white)] w-auto px-4 flex justify-center items-center h-[40px] !border-2 rounded-[67px] !border-[var(--primary-red)]" data-slug="<?= $category->slug ?>"><?= $category->name ?></div>
    <?php } ?>
</nav>
<section id="news-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 !max-w-[1560px] mx-auto !mt-5 md:!mt-10 !p-5">
    <?= $news_html ?>
</section>

<?= $component->render_paginate($pagination) ?>

<script>
    // این شیء آدرس‌های مورد نیاز PHP را در اختیار جاوااسکریپت قرار می‌دهد
    let news_config = {
        ajax_url: '<?php echo admin_url("admin-ajax.php"); ?>',
    };
</script>
<script src="<?= AS_URl_assets . '/js/jquery.min.js' ?>"></script>
<script src="<?= AS_DIR_VIEW_URL . '/assets/js/custom/pagination.js' ?>"></script>
<script src="<?= AS_DIR_VIEW_URL . '/assets/js/custom/news.js' ?>"></script>
