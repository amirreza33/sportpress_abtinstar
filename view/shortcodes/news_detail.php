<?php
$component  = new \App\inc\Frontend\Components\Component();
$news_component  = new \App\inc\Frontend\Components\NewsComponent();
$post_slug  = $_GET['news'] ?? '';
$controller = new \App\controller\newsController();
$post       = $controller->get_news_by_slug($post_slug);

// --- هلپرهای کوچک -------------------------------------------------------
function e($value, $fallback = '') {
    return \AsInc\Helper::e($value, $fallback);
}

$title       = $post->post_title ?? 'بدون عنوان';
// تامین fallback تصویر شاخص در بک‌اند انجام می‌شود؛ اینجا مستقیم مصرف می‌شود.
$thumbnail   = $post->thumbnail_url;
$author      = $post->author ?? 'مدیر سایت';
$bodyContent = $post->content ?? $post->post_content ?? '<p>متن خبر در دسترس نیست.</p>';
$categories  = array_filter(array_map('trim', explode('،', $post->categoryName ?? '')));

// تخمین زمان مطالعه بر اساس تعداد کلمات (حدود ۲۰۰ کلمه در دقیقه)
$wordCount   = str_word_count(strip_tags($bodyContent)) ?: mb_strlen(strip_tags($bodyContent)) / 5;
$readMinutes = max(1, (int) ceil($wordCount / 200));
$iframe = $post->link_aparat ?? '';
?>

<script src="<?= AS_URl_assets . '/js/tailwindcss@4.min.js' ?>"></script>
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/general.css' ?>">
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/single_news.css' ?>">
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/responsive.css' ?>">

<div id="read-progress"></div>

<section class="dispatch-hero relative w-full !max-w-[1560px] mx-auto my-6 md:my-8 h-[55vh] md:h-[65vh] overflow-hidden rounded-2xl bg-[#0a0a0a] shadow-2xl">

    <!-- لایه تصویر پس‌زمینه -->
    <div class="absolute inset-0 w-full h-full">
        <img
                src="<?= e($thumbnail) ?>"
                alt="<?= e($title) ?>"
                class="w-full h-full object-cover object-center scale-110"
                loading="eager"
        />
        <!-- اوورلی تیره و رنگی -->
        <div class="absolute inset-0 bg-gradient-to-br from-black/80 via-black/60 to-[var(--primary-red)]/40"></div>
        <!-- بافت دات‌ماتریکس -->
        <div class="absolute inset-0 opacity-20" style="background-image: radial-gradient(circle, var(--primary-red) 1px, transparent 1px); background-size: 30px 30px;"></div>
    </div>

    <!-- محتوای اصلی -->
    <div class="relative z-10 w-full h-full flex items-end justify-center md:justify-start px-6 md:px-16">

        <!-- کارت شیشه‌ای -->
        <div class="p-3 w-full max-w-xl backdrop-blur-xl bg-white/5 border border-white/10 rounded-2xl p-6 md:p-10 shadow-2xl shadow-black/50 hover:border-[var(--primary-red)]/30 transition-all duration-500">
            <!-- عنوان خبر -->
            <h1 class="text-white text-2xl md:text-4xl lg:text-5xl font-black leading-tight mb-4 ">
                <?= e($title) ?>
            </h1>

            <!-- خط جداکننده نئونی -->
            <div class="w-16 h-1 bg-gradient-to-r from-[var(--primary-green)] to-[var(--primary-red)] rounded-full mb-4"></div>

            <!-- اطلاعات خبر -->
            <div class="flex items-center gap-3 text-gray-400 text-xs md:text-sm mb-6 ">
                <div class="flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-[var(--primary-white)]" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path></svg>
                    <span class="text-[var(--primary-white)]"><?= $post->time_ago ?? 'لحظاتی پیش' ?></span>
                </div>
                <span class="w-1 h-1 bg-gray-600 rounded-full"></span>
                <?php foreach ($categories as $category) : ?>
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-[var(--primary-red)]" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"></path></svg>
                        <span class="text-white font-bold"><?= $category ?? 'بیلیارد' ?></span>
                    </div>
                <?php endforeach; ?>
            </div>


        </div>
    </div>
</section>

<div class="article-shell !px-5 md:!px-8 !py-10 !max-w-[1560px] md:!py-14">
    <div class="article-grid md:!px-6">

        <!-- ستون اصلی -->
        <article>

            <div class="meta-row">
                <span class="meta-item">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z"/>
                    </svg>
                    <?= isset($post->post_date_gmt) ? e(jdate('d F Y H:i', strtotime($post->post_date_gmt))) : '—' ?>
                </span>
                <span class="meta-item">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"/>
                    </svg>
                    <?= e($author) ?>
                </span>
                <span class="meta-item">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                    </svg>
                    <?= \AsInc\Helper::convert_english_numbers_to_persian($readMinutes); ?> دقیقه مطالعه
                </span>
            </div>

            <div class="lede article-body text-justify">
                <?= $bodyContent ?>
            </div>
            <?php if (!empty($iframe)) : ?>
            <div class="media-block">
                <h3>ویدیوی مرتبط</h3>
                <div class="media-frame">

                    <?php echo $iframe ?>
                </div>
            </div>
            <?php endif; ?>
        </article>

        <!-- ستون کناری -->
        <aside class="side-rail">
            <div class="side-card">
                <?php
                $share_data = [
                    'title'         => $title,
                    'link'          => $post->link,
                    'time_ago'      => $post->time_ago,
                    'thumbnail_url' => $thumbnail,
                ];

                echo $news_component->render_share_buttons( $share_data );
                ?>
            </div>

            <div class="side-card side-card-news"
                 style="
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    flex-direction: column">
                <h4>اطلاعات خبر</h4>
                <div class="facts-list">
                    <div><b>نویسنده:</b> <?= e($author) ?></div>
                    <div><b>دسته‌بندی:</b> <?= implode(' ، ', $categories) ?></div>
                    <div><b>زمان مطالعه:</b> <?= \AsInc\Helper::convert_english_numbers_to_persian($readMinutes) ?> دقیقه</div>
                </div>
            </div>
        </aside>

    </div>
</div>

<script src="<?= AS_URl_assets . '/js/jquery.min.js' ?>"></script>
<script src="<?= AS_DIR_VIEW_URL . '/assets/js/custom/single_news.js' ?>"></script>
<script src="<?= AS_DIR_VIEW_URL . 'assets/js/custom/share.js' ?>"></script>