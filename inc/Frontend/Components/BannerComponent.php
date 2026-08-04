<?php

namespace App\inc\Frontend\Components;

class BannerComponent extends Component
{
    /**
     * نمایش بنر تبلیغاتی فروشگاه
     *
     * @param array{eyebrow: string, restTitle: string, lastWord: string, tagline: string, shopLink: string, ctaText: string, titleRaw: string} $args
     */
    public function render( array $args ): string {
        $args = wp_parse_args( $args, [
            'eyebrow'   => '',
            'restTitle' => '',
            'lastWord'  => '',
            'tagline'   => '',
            'shopLink'  => '',
            'ctaText'   => '',
            'titleRaw'  => '',
        ] );

        ob_start();
        ?>
        <div class="container !mb-15 !w-[92%] !p-0 mx-auto md:!w-[100%] !max-w-[1560px] !mt-10">
            <div class="bm-banner">
                <div class="bm-banner__felt"></div>
                <div class="bm-banner__rail"></div>
                <div class="bm-banner__rail !top-0"></div>

                <!-- لنگر ثابت برندینگ: کوچک، ساکت، بدون رقابت با صحنه -->
                <div class="bm-banner__brand-anchor">
                    <img src="<?= esc_url( AS_DIR_VIEW_URL . 'assets/images/logo-market.png' ); ?>" alt="<?= esc_attr( $args['titleRaw'] ); ?>" />
                </div>

                <div class="bm-banner__inner">

                    <div class="bm-banner__text">
                        <span class="bm-banner__eyebrow"><?= esc_html( $args['eyebrow'] ); ?></span>
                        <h3 class="bm-banner__title"><?= esc_html( $args['restTitle'] ); ?> <span><?= esc_html( $args['lastWord'] ); ?></span></h3>
                        <div class="bm-banner__rule"></div>
                        <p class="bm-banner__tagline"><?= esc_html( $args['tagline'] ); ?></p>
                        <?= $this->render_btn( [
                            'link'  => $args['shopLink'],
                            'label' => $args['ctaText'],
                        ] ); ?>
                    </div>

                    <div class="bm-banner__scene hidden md:block">
                        <svg viewBox="0 0 640 236" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid slice">
                            <defs>
                                <clipPath id="bm-cueball-clip">
                                    <circle cx="120" cy="150" r="40"/>
                                </clipPath>
                                <radialGradient id="bm-cue-grad" cx="35%" cy="30%" r="75%">
                                    <stop offset="0%" stop-color="#ffffff"/>
                                    <stop offset="55%" stop-color="#e4e4e4"/>
                                    <stop offset="100%" stop-color="#a9a9a9"/>
                                </radialGradient>
                                <radialGradient id="bm-red-grad" cx="35%" cy="30%" r="75%">
                                    <stop offset="0%" stop-color="#ff4d4d"/>
                                    <stop offset="55%" stop-color="#d40000"/>
                                    <stop offset="100%" stop-color="#7a0000"/>
                                </radialGradient>
                                <linearGradient id="bm-cue-stick" x1="0%" y1="100%" x2="100%" y2="0%">
                                    <stop offset="0%" stop-color="#4a2b12"/>
                                    <stop offset="45%" stop-color="#a9702f"/>
                                    <stop offset="80%" stop-color="#e9c48a"/>
                                    <stop offset="100%" stop-color="#f6e6c9"/>
                                </linearGradient>
                                <filter id="bm-soft-shadow" x="-50%" y="-50%" width="200%" height="200%">
                                    <feGaussianBlur stdDeviation="4"/>
                                </filter>
                            </defs>

                            <rect x="-40" y="150" width="330" height="12" rx="6"
                                  fill="url(#bm-cue-stick)"
                                  transform="rotate(-18 -40 150)"/>

                            <ellipse cx="120" cy="180" rx="46" ry="10" fill="#000" opacity="0.45" filter="url(#bm-soft-shadow)"/>
                            <ellipse cx="330" cy="150" rx="28" ry="7" fill="#000" opacity="0.4" filter="url(#bm-soft-shadow)"/>

                            <g stroke="#ffffff" stroke-opacity="0.25" stroke-width="3" stroke-linecap="round" fill="none">
                                <path d="M175 158 L 240 152"/>
                                <path d="M180 168 L 235 163" stroke-opacity="0.15"/>
                            </g>
                            <g stroke="var(--primary-red)" stroke-opacity="0.35" stroke-width="3" stroke-linecap="round" fill="none">
                                <path d="M365 148 L 420 143"/>
                                <path d="M368 158 L 415 154" stroke-opacity="0.2"/>
                            </g>

                            <!-- توپ سفید = خودِ لوگوی برند -->
                            <g class="bm-banner__cueball">
                                <circle cx="120" cy="150" r="46" fill="url(#bm-cue-grad)" />
                                <image href="<?= esc_url( AS_DIR_VIEW_URL . 'assets/images/logo-market.png' ); ?>"
                                       x="80" y="110" width="80" height="80"
                                       clip-path="url(#bm-cueball-clip)"
                                       preserveAspectRatio="xMidYMid slice"/>
                                <circle cx="120" cy="150" r="46" fill="none" stroke="#fff" stroke-opacity="0.5" stroke-width="1.5"/>
                                <ellipse cx="104" cy="132" rx="13" ry="8" fill="#ffffff" opacity="0.55"/>
                            </g>

                            <g class="bm-banner__redball">
                                <circle cx="330" cy="150" r="30" fill="url(#bm-red-grad)"/>
                                <circle cx="330" cy="150" r="30" fill="none" stroke="#fff" stroke-opacity="0.15" stroke-width="1"/>
                                <ellipse cx="319" cy="138" rx="9" ry="6" fill="#ffffff" opacity="0.7"/>
                            </g>
                        </svg>
                    </div>

                </div>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
}