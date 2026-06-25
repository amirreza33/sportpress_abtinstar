<?php
    $controller = new \App\controller\newsController();
    $categories = $controller->get_categories();
    $news       = $controller->get_news();
    $component       = new \App\inc\Component();
    $news_single_url = $controller->get_news_single_url();
?>
<script src="<?= AS_URl_assets . '/js/tailwindcss@4.min.js' ?>"></script>
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/general.css' ?>">

<nav id="category-nav" class="!text-[var(--primary-white)] gap-6 relative z-[5] flex flex-row justify-center items-end flex-nowrap p-3 overflow-x-auto scroll-smooth w-full">
    <div class="cursor-pointer category-item cursor-pointer !text-[var(--primary-white)] px-4 w-auto flex justify-center items-center h-[40px] !border-2 rounded-[67px] !border-[var(--primary-red)]" data-slug="all">همه</div>
    <?php foreach ($categories as $category){ ?>
        <div class="category-item cursor-pointer cursor-pointer !text-[var(--primary-white)] w-auto px-4 flex justify-center items-center h-[40px] !border-2 rounded-[67px] !border-[var(--primary-red)]" data-slug="<?= $category->slug ?>"><?= $category->name ?></div>
    <?php } ?>
</nav>
<section id="news-container" class="grid grid-cols-3 gap-4 !max-w-[1560px] mx-auto mt-30">
    <?php foreach ($news as $item){
        ?>
        <article class="w-full flex flex-row items-stretch shadow-md justify-start bg-top bg-no-repeat bg-cover overflow-hidden !rounded-2xl transition-shadow duration-[1200ms] !mb-20" >
            <div class="w-full" >
                <div class="flex flex-col gap-0">
<!--                    <div class="w-full aspect-video overflow-hidden">-->
<!--                        <img class="w-full h-full object-cover"  src="--><?php //= $item->thumbnail_url ?><!--" alt="--><?php //= $item->post_title ?><!--" >-->
<!--                    </div>-->
                    <?php if ($item->thumbnail_url): ?>
                        <div class="w-full aspect-video overflow-hidden">
                            <img class="w-full h-full object-cover" src="<?= $item->thumbnail_url ?>" alt="<?= $item->post_title ?>">
                        </div>
                    <?php else: ?>
                        <div class="w-full h-full aspect-video bg-gray-700 flex items-center justify-center">
                            <span class="text-gray-400 text-sm">بدون تصویر</span>
                        </div>
                    <?php endif; ?>
                    <div class=" bg-[var(--surface-section)] !p-5 flex flex-col justify-between">
                        <h3 class="!text-[var(--primary-white)] !text-[20px] !mb-[3vw]"><?= $item->post_title ?></h3>
                        <?= $component->category_and_time($item->categoryName ?? '',$item->time_ago ?? '','var(--primary-red)','var(--primary-white)') ?>
                        <a href="<?=urldecode($news_single_url .'?news='. urlencode($item->post_name)) ?>" class="cursor-pointer !text-[var(--primary-white)] w-auto px-4 flex justify-center items-center h-[40px] !border-2 rounded-[67px] !border-[var(--primary-red)] !mt-5">مشاهده بیشتر</a>
                    </div>

                </div>

            </div>
        </article>
    <?php } ?>
</section>

<script>
    // این شیء آدرس‌های مورد نیاز PHP را در اختیار جاوااسکریپت قرار می‌دهد
    let news_config = {
        ajax_url: '<?php echo admin_url("admin-ajax.php"); ?>'
    };
</script>
<script src="<?= AS_URl_assets . '/js/jquery.min.js' ?>"></script>
<script src="<?= AS_DIR_VIEW_URL . '/assets/js/custom/news.js' ?>"></script>
