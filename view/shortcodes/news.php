<?php
    $controller = new \App\controller\newsController();
    $categories = $controller->get_categories();
    $news_data       = $controller->get_news_paginated();
    $news       = $news_data['news'];
    $component       = new \App\inc\Component();
    $news_single_url = $controller->get_news_single_url();
    $pagination = $news_data['pagination'] ?? [];


$controllerNews = new \App\controller\newsController();
$newsHome           = $controllerNews->get_news('all',4,'_show_in_featured_news','full');

?>
<script src="<?= AS_URl_assets . '/js/tailwindcss@4.min.js' ?>"></script>
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/general.css' ?>">
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/responsive.css' ?>">

<?php echo $component->render_category_features($newsHome)?>

<nav id="category-nav" class="container !w-[92%] mx-auto mt-5 !text-[var(--primary-white)] gap-4 relative z-[5] flex flex-row justify-center items-center flex-wrap py-3 px-0 md:p-3 w-full mx-auto">
    <div class="cursor-pointer category-item cursor-pointer !text-[var(--primary-white)] px-4 w-auto flex justify-center items-center h-[40px] !border-2 rounded-[67px] !border-[var(--primary-red)]" data-slug="all">همه</div>
    <?php foreach ($categories as $category){ ?>
        <div class="category-item cursor-pointer cursor-pointer !text-[var(--primary-white)] w-auto px-4 flex justify-center items-center h-[40px] !border-2 rounded-[67px] !border-[var(--primary-red)]" data-slug="<?= $category->slug ?>"><?= $category->name ?></div>
    <?php } ?>
</nav>
<section id="news-container" class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-4 !max-w-[1560px] mx-auto !mt-5 md:!mt-10 !p-5">
    <?php foreach ($news as $item){
        ?>
        <article class="w-full !bg-[var(--surface-section)] relative !h-[450px] flex flex-col shadow-md overflow-hidden !rounded-2xl transition-shadow duration-[1200ms] !mb-2 md:!mb-20">

            <!-- بخش تصویر -->
            <div class="w-full aspect-video overflow-hidden">
                <?php if ($item->thumbnail_url): ?>
                    <img class="w-full h-full object-cover" src="<?= $item->thumbnail_url ?>" alt="<?= $item->post_title ?>">
                <?php else: ?>
                    <div class="w-full h-full bg-gray-700 flex items-center justify-center">
                        <span class="text-gray-400 text-sm">بدون تصویر</span>
                    </div>
                <?php endif; ?>
            </div>

            <!-- بخش محتوا: این بخش کل فضای باقی‌مانده را پر می‌کند -->
            <div class="!bg-[var(--surface-section)] !p-5 flex flex-col flex-grow">

                <!-- عنوان خبر: با line-clamp محدود شده تا ارتفاع کارت را خراب نکند -->
                <h3 class="!text-[var(--primary-white)] line-clamp-2 min-h-[3em] mb-auto">
                    <?= $item->post_title ?>
                </h3>

                <!-- بخش پایین: دسته‌بندی و دکمه (حالا با mt-auto به پایین می‌چسبد) -->
                <div class="mt-4 w-full">
                    <?php
                    // فراخوانی تابع با پارامترها
                    $component->category_and_time(
                        $item->categoryName ?? '',
                        $item->time_ago ?? '',
                        'var(--primary-red)',
                        'var(--primary-white)'
                    );
                    ?>

                    <a href="<?= urldecode($news_single_url .'?news='. urlencode($item->post_name)) ?>"
                       class="cursor-pointer !text-[var(--primary-white)] !w-full px-4 flex justify-center items-center h-[40px] !border-2 rounded-[67px] !border-[var(--primary-red)] !mt-2">
                        مشاهده بیشتر
                    </a>
                </div>

            </div>
        </article>




    <?php } ?>

</section>

<?= $component->render_paginate($pagination) ?>

<script>
    // این شیء آدرس‌های مورد نیاز PHP را در اختیار جاوااسکریپت قرار می‌دهد
    let news_config = {
        ajax_url: '<?php echo admin_url("admin-ajax.php"); ?>',
        news_single_url: '<?php echo $news_single_url . "?news="; ?>'
    };
</script>
<script src="<?= AS_URl_assets . '/js/jquery.min.js' ?>"></script>
<script src="<?= AS_DIR_VIEW_URL . '/assets/js/custom/pagination.js' ?>"></script>
<script src="<?= AS_DIR_VIEW_URL . '/assets/js/custom/news.js' ?>"></script>
