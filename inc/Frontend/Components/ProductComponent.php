<?php

namespace App\inc\Frontend\Components;

class ProductComponent
{
    /**
     * نمایش کارت یک محصول
     *
     * @param array{image_url: string, title: string, short_description: string, discount_percent: int, price_formatted: string, discounted_price: string, url: string} $args
     */
    public function render_single_product( array $args ): string {
        $args = wp_parse_args( $args, [
            'image_url'          => '',
            'title'              => '',
            'short_description'  => '',
            'discount_percent'   => 0,
            'price_formatted'    => '',
            'discounted_price'   => '',
            'url'                => '',
        ] );

        ob_start();
        ?>
        <div class="product-card product-card-custom">

            <div class="card-image">
                <?php if ( ! empty( $args['image_url'] ) ) : ?>
                    <img src="<?= esc_url( $args['image_url'] ); ?>" alt="<?= esc_attr( $args['title'] ); ?>">
                <?php else : ?>
                    <svg viewBox="0 0 24 24" width="64" height="64" fill="none" stroke="currentColor" stroke-width="1">
                        <path d="M21 8l-9-5-9 5 9 5 9-5z"/>
                        <path d="M3 8v8l9 5 9-5V8"/>
                        <path d="M12 13v8"/>
                    </svg>
                <?php endif; ?>
                <span class="discount-tag"><?= esc_html( $args['discount_percent'] ); ?>٪ تخفیف</span>
            </div>

            <div class="card-body">
                <h3 class="product-title line-clamp-2 !h-[2rem]"><?= esc_html( $args['title'] ); ?></h3>
                <p class="product-desc line-clamp-3 !h-[3rem]"><?= esc_html( $args['short_description'] ); ?></p>

                <div class="price-row">
                    <div class="flex flex-row justify-around items-center">
                        <div class="old-price new-price"><?= esc_html( $args['price_formatted'] ); ?> <span>تومان</span></div>
                        <div class="new-price"><?= esc_html( $args['discounted_price'] ); ?> <span>تومان</span></div>
                    </div>
                </div>

                <a href="<?= esc_url( $args['url'] ); ?>" class="btn-solid">
                    مشاهده محصول
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M19 12H5m7 7-7-7 7-7"/>
                    </svg>
                </a>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * نمایش یک محصول در قالب اسلاید سوایپر
     *
     * @param array $product
     */
    private function render_product_slide( array $product ): string {
        ob_start();
        ?>
        <div class="swiper-slide">
            <?= $this->render_single_product( $product ); ?>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * نمایش لیست محصولات به‌صورت شبکه (بدون اسلایدر)
     *
     * @param array{products: array[]} $args
     */
    public function render_products_grid( array $args ): string {
        $args = wp_parse_args( $args, [
            'products' => [],
        ] );

        ob_start();
        foreach ( $args['products'] as $product ) {
            echo $this->render_single_product( $product );
        }
        return ob_get_clean();
    }

    /**
     * نمایش محصولات در اسلایدر سوایپر همراه با دکمه‌های ناوبری
     *
     * @param array{products: array[]} $args
     */
    public function render_products_slider( array $args ): string {
        $args = wp_parse_args( $args, [
            'products' => [],
        ] );

        ob_start();
        ?>
        <div class="swiper-wrapper !text-[var(--primary-white)]" id="products-wrapper">
            <?php foreach ( $args['products'] as $product ) : ?>
                <?= $this->render_product_slide( $product ); ?>
            <?php endforeach; ?>
        </div>
        <div class="swiper-button-next bg-[var(--surface-btn)] !shadow-lg rounded-full text-[var(--primary-red)] !w-10 !h-10 after:text-lg"></div>
        <div class="swiper-button-prev bg-[var(--surface-btn)] !shadow-lg rounded-full text-[var(--primary-red)] !w-10 !h-10 after:text-lg"></div>
        <?php
        return ob_get_clean();
    }
}