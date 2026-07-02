<?php
$component  = new \App\inc\Component();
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

<section class="dispatch-hero">
    <div class="relative z-2 w-full h-[46vh] md:!h-[68vh]">
        <img
                src="<?= e($thumbnail) ?>"
                alt="<?= e($title) ?>"
                class="w-full !h-full object-cover"
                loading="eager"
        />
        <div class="absolute !h-full inset-0 bg-gradient-to-t from-black/85 via-black/35 to-black/10"></div>

        <!-- مهرهای دسته‌بندی: یکی برای هر دسته، بدون محدودیت تعداد -->
        <div class="absolute top-4 md:top-6 right-4 md:right-6 z-3 flex flex-wrap gap-2.5 max-w-[calc(100%-2rem)]">
            <?php foreach ($categories as $index => $category) { ?>
                <span class="inline-flex items-center gap-2 px-4 py-1.5 border-[1.5px] border-[var(--primary-white)] text-[var(--primary-white)] font-bold text-[13px] tracking-wide backdrop-blur-sm bg-[color-mix(in_srgb,var(--surface--base)_55%,transparent)] <?= $index % 2 === 0 ? '-rotate-3' : 'rotate-2' ?>">
                    <span class="w-[7px] h-[7px] rounded-full bg-[var(--primary-red)] shrink-0"></span>
                    <?= e($category) ?>
                </span>
            <?php } ?>
        </div>

        <div class="absolute bottom-0 inset-x-0">
            <div class="!px-5 md:!px-18 !pb-8 md:!pb-12 flex flex-col justify-start">
                <h1 class="!text-[var(--primary-white)] !text-2xl md:!text-4xl !font-extrabold !leading-snug !mb-3">
                    <?= e($title) ?>
                </h1>
                <?= $component->category_and_time($post->categoryName ?? '', $post->time_ago ?? '', 'var(--primary-red)', 'var(--primary-white)', 100) ?>
            </div>
        </div>
    </div>
</section>

<div class="article-shell !px-5 md:!px-8 !py-10 md:!py-14">
    <div class="article-grid !px-6">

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

            <div class="lede article-body">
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
                <h4>اشتراک‌گذاری</h4>
                <div class="share-row">
                    <button onclick="shareArticle()" class="share-btn">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M18 16.08c-.76 0-1.44.3-1.96.77L8.91 12.7c.05-.23.09-.46.09-.7s-.04-.47-.09-.7l7.05-4.11c.54.5 1.25.81 2.04.81 1.66 0 3-1.34 3-3s-1.34-3-3-3-3 1.34-3 3c0 .24.04.47.09.7L8.04 9.81C7.5 9.31 6.79 9 6 9c-1.66 0-3 1.34-3 3s1.34 3 3 3c.79 0 1.5-.31 2.04-.81l7.12 4.16c-.05.21-.08.43-.08.65 0 1.61 1.31 2.92 2.92 2.92 1.61 0 2.92-1.31 2.92-2.92s-1.31-2.92-2.92-2.92z"/>
                        </svg>
                        اشتراک‌گذاری
                    </button>
                    <button onclick="copyLink(this)" class="share-btn is-outline">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M16 1H4c-1.1 0-2 .9-2 2v14h2V3h12V1zm3 4H8c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h11c1.1 0 2-.9 2-2V7c0-1.1-.9-2-2-2zm0 16H8V7h11v14z"/>
                        </svg>
                        کپی لینک
                        <span class="copy-tooltip">کپی شد!</span>
                    </button>
                </div>
            </div>

            <div class="side-card">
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

<script src="<?= AS_DIR_VIEW_URL . '/assets/js/custom/single_news.js' ?>"></script>