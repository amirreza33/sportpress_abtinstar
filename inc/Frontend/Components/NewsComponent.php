<?php

namespace App\inc\Frontend\Components;

class NewsComponent
{
    private const MAX_SIDEBAR_FEATURED_NEWS_COUNT = 4;

    /**
     * نمایش دسته‌بندی و زمان خبر
     */
    public function render_category_and_time( array $args ): string {
        $args = wp_parse_args( $args, [
            'category' => '',
            'time_ago' => '',
        ] );

        ob_start();
        ?>
        <div class="flex items-center gap-1.5 mb-0.5">
            <span class="!text-[12px] text-[var(--primary-red)] font-semibold tracking-wide"><?= esc_html( $args['category'] ); ?></span>
            <span class="!text-[11px] text-white/15">•</span>
            <span class="!text-[11px] text-white/25"><?= esc_html( $args['time_ago'] ); ?></span>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * نمایش بخش ویژه‌ی خبر (هیرو + لیست کناری)
     *
     * @param array{news: object[], class: string} $args
     */
    public function render_featured_news_section( array $args ): string {
        $args = wp_parse_args( $args, [
            'news'  => [],
            'class' => 'container !w-[92%] mx-auto md:!w-[100%] !max-w-[1560px] !mt-10',
        ] );

        $news               = $args['news'];
        $class              = $args['class'];
        $sidebar_news_count = min( self::MAX_SIDEBAR_FEATURED_NEWS_COUNT, count( $news ) - 1 );

        ob_start();
        ?>
        <div class="md:!h-[520px] !rounded-2xl !p-0 md:!p-1.5 <?= esc_attr( $class ); ?>">
            <div class="flex flex-col-reverse md:flex-row w-full !h-full gap-0">

                <div class="w-full md:!w-[35%] !bg-[#111] md:!rounded-r-2xl flex flex-col h-full !p-4 md:!p-5">
                    <div class="relative flex flex-col justify-start flex-1 gap-10 md:gap-0">
                        <div class="hidden md:block absolute top-0 bottom-0 right-[7px] w-[1.5px] !bg-gradient-to-b !from-[#CA0000]/40 !via-white/10 !to-white/5"></div>

                        <?php for ( $i = 1; $i <= $sidebar_news_count; $i++ ) :
                            $is_first = $i === 1;
                            $is_last  = $i === $sidebar_news_count;
                            ?>
                            <a href="<?= esc_url( $news[ $i ]->url ?? '' ); ?>"
                               class="group relative flex items-center gap-2.5 md:gap-3 py-1.5 md:!py-3 <?= $is_first ? 'first:pt-0' : ''; ?> <?= $is_last ? 'last:pb-0' : ''; ?>">

                                <span class="!mr-[1px] hidden md:flex relative z-10 shrink-0 w-3.5 h-3.5 rounded-full mt-1.5
                                    <?= $is_first
                                    ? '!bg-[var(--primary-red)] shadow-[0_0_8px_rgba(202,0,0,0.5)] pulse-dot'
                                    : '!bg-white/10 border border-white/10'; ?>">
                                </span>

                                <div class="w-[90px] h-[65px] md:w-[130px] md:h-[75px] rounded-xl overflow-hidden shrink-0 ring-1 ring-white/[0.04] group-hover:ring-[#CA0000]/30 transition-all duration-500">
                                    <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500 ease-out"
                                         src="<?= esc_url( $news[ $i ]->thumbnail_url ?? '' ); ?>"
                                         alt="<?= esc_attr( $news[ $i ]->post_title ?? '' ); ?>"
                                         loading="lazy">
                                </div>

                                <div class="flex-1 !mr-10 min-w-0">
                                    <?= $this->render_category_and_time( [
                                        'category' => $news[ $i ]->categoryName ?? '',
                                        'time_ago' => $news[ $i ]->time_ago ?? '',
                                    ] ); ?>
                                    <h4 class="!text-[15px] md:text-[15px] font-semibold text-white/85 leading-snug line-clamp-2 group-hover:text-white transition-colors duration-200">
                                        <?= esc_html( $news[ $i ]->post_title ?? '' ); ?>
                                    </h4>
                                </div>

                                <svg class="w-3 h-3 text-white/10 group-hover:text-[var(--primary-red)] transition-all duration-300 rotate-180 shrink-0 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5l7 7-7 7"/>
                                </svg>
                            </a>

                            <?php if ( ! $is_last ) : ?>
                            <div class="block h-px !mb-3 !bg-white/[0.06] mr-[26px]"></div>
                        <?php endif; ?>
                        <?php endfor; ?>
                    </div>
                </div>

                <?php if ( ! empty( $news ) ) : ?>
                    <a href="<?= esc_url( $news[0]->url ?? '' ); ?>" class="group relative w-full md:!w-[65%] h-[230px] md:h-full overflow-hidden">
                        <img src="<?= esc_url( $news[0]->thumbnail_url ?? '' ); ?>"
                             alt="<?= esc_attr( $news[0]->post_title ?? '' ); ?>"
                             class="w-full h-full object-cover transition-all duration-700 group-hover:scale-105"
                             loading="lazy">

                        <div class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/50 via-40% to-transparent"></div>
                        <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-[#CA0000] via-[#CA0000]/50 to-transparent"></div>

                        <div class="absolute bottom-0 left-0 right-0 p-5 md:p-10 z-10 max-w-[92%] md:max-w-[85%]">
                            <h3 class="text-xl md:text-[32px] font-black text-white leading-[1.1] line-clamp-2 drop-shadow-2xl">
                                <?= esc_html( $news[0]->post_title ?? '' ); ?>
                            </h3>
                            <div class="flex items-center gap-3 mt-4">
                                <?= $this->render_category_and_time( [
                                    'category' => $news[0]->categoryName ?? '',
                                    'time_ago' => $news[0]->time_ago ?? '',
                                ] ); ?>
                                <span class="inline-flex items-center gap-1.5 text-white/40 text-sm font-medium group-hover:text-white group-hover:gap-3 transition-all duration-300">
                                    ادامه
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" class="rotate-180">
                                        <path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </a>
                <?php endif; ?>

            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * نمایش کارت خبر
     *
     * @param array{news_item: object} $args
     */
    public function render_news_card( array $args ): string {
        $args = wp_parse_args( $args, [
            'news_item'            => null,
        ]);

        $news_item = $args['news_item'];
        $news_url  = $news_item->url ?? '';

        ob_start();
        ?>
        <article class="w-full !bg-[var(--surface-section)] relative !h-[450px] flex flex-col shadow-md overflow-hidden !rounded-2xl transition-shadow duration-[1200ms] !mb-10">

            <!-- بخش تصویر -->
            <div class="w-full aspect-video overflow-hidden">
                <?php if ( ! empty( $news_item->thumbnail_url ) ) : ?>
                    <img class="w-full h-full object-cover"
                         src="<?= esc_url( $news_item->thumbnail_url ); ?>"
                         alt="<?= esc_attr( $news_item->post_title ?? '' ); ?>">
                <?php else : ?>
                    <div class="w-full h-full bg-gray-700 flex items-center justify-center">
                        <span class="text-gray-400 text-sm">بدون تصویر</span>
                    </div>
                <?php endif; ?>
            </div>

            <!-- بخش محتوا: این بخش کل فضای باقی‌مانده را پر می‌کند -->
            <div class="!bg-[var(--surface-section)] !p-5 flex flex-col flex-grow">

                <!-- عنوان خبر: با line-clamp محدود شده تا ارتفاع کارت را خراب نکند -->
                <h4 class="!text-[var(--primary-white)] line-clamp-2 !mt-0 min-h-[2em] mb-auto">
                    <?= esc_html( $news_item->post_title ?? '' ); ?>
                </h4>

                <div class="mt-4 w-full">
                    <?= $this->render_category_and_time( [
                        'category' => $news_item->categoryName ?? '',
                        'time_ago' => $news_item->time_ago ?? '',
                    ] ); ?>

                    <a href="<?= esc_url( $news_url ); ?>"
                       class="cursor-pointer !text-[var(--primary-white)] !w-full px-4 flex justify-center items-center h-[40px] !border-2 rounded-[67px] !border-[var(--primary-red)] !mt-2">
                        مشاهده بیشتر
                    </a>
                </div>

            </div>
        </article>
        <?php
        return ob_get_clean();
    }

    /**
     * نمایش لیست کارت‌های خبر
     *
     * @param array{news: object[]} $args
     */
    public function render_news_section( array $args ): string {
        $args = wp_parse_args( $args, [
            'news'            => [],
        ]);

        $news            = $args['news'];

        ob_start();
        foreach ( $news as $news_item ) {
            echo $this->render_news_card( [
                'news_item'            => $news_item,
            ] );
        }
        return ob_get_clean();
    }

    /**
     * نمایش دکمه‌های اشتراک‌گذاری و کپی لینک خبر
     *
     * @param array{title: string, time_ago: string, link: string, thumbnail_url: string} $args
     */
    public function render_share_buttons( array $args ): string {
        $args = wp_parse_args( $args, [
            'title'         => '',
            'time_ago'      => '',
            'link'          => '',
            'thumbnail_url' => '',
        ] );

        $title         = $args['title'];
        $time_ago      = $args['time_ago'];
        $link          = $args['link'];
        $thumbnail_url = $args['thumbnail_url'];

        $share_text = sprintf(
            "📰 %s\n\n🕒 منتشر شده: %s\n\n📖 مطالعهٔ کامل خبر:\n%s",
            $title,
            $time_ago,
            $link
        );

        ob_start();
        ?>
        <div class="share-row">
            <button type="button" title="اشتراک‌گذاری"
                    class="share-btn cursor-pointer new-icon game-share-btn flex justify-center items-center rounded-full transition-colors"
                    data-share-url="<?= esc_url( $link ?: '#' ); ?>"
                    data-share-title="<?= esc_attr( $share_text ); ?>"
                    data-share-image="<?= esc_url( $thumbnail_url ); ?>"
                    onclick="gameShareArticleNew(this)">
                اشتراک گزاری
                <svg class="w-3.5 h-3.5 !text-[var(--primary-white)]" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M18 16.08c-.76 0-1.44.3-1.96.77L8.91 12.7c.05-.23.09-.46.09-.7s-.04-.47-.09-.7l7.05-4.11c.54.5 1.25.81 2.04.81 1.66 0 3-1.34 3-3s-1.34-3-3-3-3 1.34-3 3c0 .24.04.47.09.7L8.04 9.81C7.5 9.31 6.79 9 6 9c-1.66 0-3 1.34-3 3s1.34 3 3 3c.79 0 1.5-.31 2.04-.81l7.12 4.16c-.05.21-.08.43-.08.65 0 1.61 1.31 2.92 2.92 2.92 1.61 0 2.92-1.31 2.92-2.92s-1.31-2.92-2.92-2.92z"/>
                </svg>
            </button>
            <button onclick="copyLink(this)" class="share-btn is-outline">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M16 1H4c-1.1 0-2 .9-2 2v14h2V3h12V1zm3 4H8c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h11c1.1 0 2-.9 2-2V7c0-1.1-.9-2-2-2zm0 16H8V7h11v14z"/>
                </svg>
                کپی لینک
                <span class="copy-tooltip">کپی شد!</span>
            </button>
        </div>
        <?php
        return ob_get_clean();
    }

}