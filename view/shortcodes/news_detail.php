<?php
$component       = new \App\inc\Component();
$post_slug = $_GET['news'] ?? '';
$controller = new \App\controller\newsController();
$post = $controller->get_news_by_slug($post_slug);
$component       = new \App\inc\Component();
$categories = explode('،', $post->categoryName);
?>

<script src="<?= AS_URl_assets . '/js/tailwindcss@4.min.js' ?>"></script>
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/general.css' ?>">
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/single_news.css' ?>">

<section class="mb-3">
    <div class="relative z-2 w-full !h-[75vh]">
        <img
                src="<?= $post->thumbnail_url ?>"
                alt="<?= $post->post_title ?>"
                class="w-full !h-full object-cover"
        />
        <div class="absolute !h-full inset-0 bg-black/50"></div>

        <div class="absolute
            md:bottom-[80px]
            bottom-[30px]



            ">

            <div class=" !px-18 flex flex-col justify-start">
                <h3 class="!text-[var(--primary-white)] !text-[20px] !mb-[1vw] mr-2 px-2"><?= $post->post_title ?></h3>
                <?= $component->category_and_time($post->categoryName ?? '',$post->time_ago ?? '','var(--primary-red)','var(--primary-white)',100) ?>
            </div>
        </div>
    </div>



</section>

<section class="flex justify-center items-center   pt-12 !text-[var(--primary-white)]">
    <div class=" !mx-auto pb-6 px-6 ">
<!--        bg-gray-800/50 backdrop-blur-sm-->
        <article class=" rounded-2xl shadow-2xl border border-[var(--surface--base)] overflow-hidden">

            <!-- هدر خبر -->
            <div class="p-6 md:p-8 border-b border-[var(--surface--base)]">
                <h1 class="text-3xl md:text-4xl font-bold text-[var(--primary-white)] mb-3">
                    <?= $post->title ?>
                </h1>
                <div class="flex flex-wrap items-center gap-4 text-sm text-[var(--surface--base)] !p-5">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"/>
                        </svg>
                        <?= $post->author ?? 'مدیر سایت' ?>
                    </span>
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z"/>
                        </svg>
                        <?= jdate('d F Y H:i:s', strtotime($post->post_date_gmt)) ?>
                    </span>
                </div>
            </div>

            <!-- بدنه خبر -->
            <div class="  prose prose-invert prose-lg max-w-none !text-[var(--primary-white)]">
                <pre class=" !p-5"><?= trim($post->post_content) ?></pre>

            </div>

            <!-- فوتر خبر -->
<!--            bg-gray-900/50-->
            <div class="!p-3 md:p-8  border-t border-[var(--surface--base)]">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex gap-2">
                        <?php

                            foreach ($categories as $index => $category){ ?>
                                <span class="px-3 py-1 <?= $index % 2 == 0 ? 'bg-blue-600/20 text-blue-400' : 'bg-purple-600/20 text-purple-400' ?> text-blue-400 rounded-full text-xs">
                                    <?= $category ?>
                                </span>
                            <?php }
                        ?>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <!-- اشتراک کلی -->
                        <button onclick="shareArticle()" class="px-4 py-2 !text-[var(--primary-white)] !font-bold !bg-[var(--primary-red)] rounded-lg text-sm transition-colors flex items-center gap-2">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M18 16.08c-.76 0-1.44.3-1.96.77L8.91 12.7c.05-.23.09-.46.09-.7s-.04-.47-.09-.7l7.05-4.11c.54.5 1.25.81 2.04.81 1.66 0 3-1.34 3-3s-1.34-3-3-3-3 1.34-3 3c0 .24.04.47.09.7L8.04 9.81C7.5 9.31 6.79 9 6 9c-1.66 0-3 1.34-3 3s1.34 3 3 3c.79 0 1.5-.31 2.04-.81l7.12 4.16c-.05.21-.08.43-.08.65 0 1.61 1.31 2.92 2.92 2.92 1.61 0 2.92-1.31 2.92-2.92s-1.31-2.92-2.92-2.92z"/>
                            </svg>
                            اشتراک‌گذاری
                        </button>

                        <!-- کپی لینک -->
                        <button onclick="copyLink(this)" class="p-2 !text-[var(--primary-white)] !font-bold !bg-[var(--primary-red)] rounded-full transition-colors relative">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M16 1H4c-1.1 0-2 .9-2 2v14h2V3h12V1zm3 4H8c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h11c1.1 0 2-.9 2-2V7c0-1.1-.9-2-2-2zm0 16H8V7h11v14z"/>
                            </svg>
                            <span class="absolute -top-8 left-1/2 -translate-x-1/2 bg-[var(--surface--base)] text-[var(--primary-white)] text-xs px-2 py-1 rounded opacity-0 transition-opacity pointer-events-none copy-tooltip">کپی شد!</span>
                        </button>

                    </div>

                </div>
            </div>
        </article>
    </div>
</section>

<?php echo $component->render_category_features()?>

<script src="<?= AS_DIR_VIEW_URL . '/assets/js/custom/single_news.js' ?>"></script>

