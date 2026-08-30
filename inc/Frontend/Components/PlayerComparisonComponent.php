<?php

namespace App\inc\Frontend\Components;

class PlayerComparisonComponent
{
    /**
     * نمایش هدر بخش مقایسه بازیکنان
     */
    public function render_header(): string
    {
        ob_start();
        ?>
        <div class="flex flex-col items-center justify-center gap-4 mb-8">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M14.32 11.9L23.74 1.66002C24.1 1.27002 24.09 0.660017 23.71 0.290017C23.34 -0.0899828 22.73 -0.0999829 22.34 0.260017L12 9.77002L1.67002 0.260017C1.28002 -0.0999829 0.670017 -0.0899828 0.290017 0.290017C-0.0899828 0.670017 -0.0999829 1.27002 0.260017 1.66002L9.68002 11.9L0.720017 20.15C-0.209983 21 -0.239983 22.46 0.650017 23.35C1.54002 24.24 3.00002 24.21 3.85002 23.28L12 14.42L20.16 23.28C21.01 24.21 22.46 24.24 23.35 23.35C24.24 22.46 24.21 21 23.29 20.15L14.32 11.9ZM22.78 0.740017C22.91 0.610017 23.12 0.620017 23.25 0.740017C23.38 0.870017 23.38 1.07002 23.26 1.21002L13.84 11.45L12.48 10.2L22.78 0.740017ZM3.37002 22.84C2.77002 23.49 1.74002 23.51 1.11002 22.89C0.480017 22.26 0.510017 21.23 1.16002 20.63L5.00002 17.09L6.91002 18.99L3.37002 22.84ZM7.35002 18.51L5.48002 16.65L8.85002 13.56L10.44 15.15L7.35002 18.51ZM10.88 14.67L9.33002 13.11L10.13 12.38L11.56 13.94L10.88 14.67ZM12.45 13.94L12 13.46L10.61 11.94L10.16 11.46L0.740017 1.22002C0.620017 1.08002 0.630017 0.880017 0.750017 0.750017C0.880017 0.620017 1.09002 0.610017 1.23002 0.750017L11.52 10.22L12 10.66L13.4 11.95L13.88 12.39L14.68 13.12L13.12 14.68L12.45 13.95V13.94ZM13.56 15.15L15.16 13.56L18.52 16.65L16.66 18.51L13.56 15.15ZM22.89 22.89C22.26 23.51 21.24 23.49 20.64 22.84L17.1 18.99L19 17.09L22.85 20.63C23.5 21.23 23.52 22.26 22.89 22.89Z" fill="var(--primary-white)"></path>
                <circle cx="12.5" cy="1.5" r="1.5" fill="var(--primary-white)"></circle>
            </svg>
            <h3 class="pb-12 !font-bold text-center font-primary !text-[var(--primary-white)] lg:pb-0">
                مقایسه بازیکنان
            </h3>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * دکمه‌ی "تغییر بازیکن"
     */
    private function render_change_player(): string {
        ob_start();
        ?>
        <div class="cursor-pointer flex items-center justify-right gap-1 mt-2 text-xs change-player-container change-player">
            <div class="lg:text-base !text-[var(--primary-white)]">تغییر بازیکن</div>
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" class="icon">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M8.19023 2C10.0001 2 11.7266 2.77661 12.9285 4.13117C13.1725 4.40715 13.1479 4.82845 12.8725 5.07243C12.5972 5.31574 12.1759 5.29241 11.9313 5.01643C10.982 3.94652 9.61879 3.33323 8.19023 3.33323C5.49444 3.33323 3.29661 5.4784 3.19929 8.15086L4.14921 7.01361C4.38586 6.7303 4.80583 6.69297 5.08781 6.92895C5.37045 7.1656 5.40845 7.58557 5.17247 7.86755L2.9953 10.4707C2.73466 10.7307 2.31269 10.7307 2.05271 10.4707L0.112858 7.60357C-0.0917928 7.29759 -0.0104657 6.88362 0.294844 6.67831C0.600154 6.47165 1.01546 6.55498 1.22011 6.86029L1.88205 7.84621C2.13204 4.5818 4.86182 2 8.19023 2ZM13.9475 6.19594L15.8866 9.06305C16.092 9.36903 16.0106 9.783 15.7053 9.98832C15.4 10.195 14.9847 10.1116 14.7801 9.80633L14.1181 8.82041C13.8681 12.0848 11.1377 14.6666 7.80993 14.6666C6.00007 14.6666 4.27287 13.89 3.07096 12.5355C2.82698 12.2595 2.85165 11.8382 3.12696 11.5942C3.40227 11.3495 3.82424 11.3742 4.06889 11.6502C5.01748 12.7201 6.38071 13.3334 7.80993 13.3334C10.5057 13.3334 12.7036 11.1882 12.8002 8.51576L11.8503 9.65301C11.6143 9.93699 11.1943 9.97365 10.9117 9.73767C10.629 9.50102 10.5917 9.08105 10.827 8.79907L13.0049 6.19594C13.2648 5.93596 13.6868 5.93596 13.9475 6.19594Z" fill="var(--primary-white)"></path>
            </svg>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * نمایش کارت یک بازیکن (عکس + اسم + دکمه‌ی تغییر)
     *
     * @param array{player: array{avatar: string, name: string}, dir: string} $args
     */
    public function render_player_card( array $args ): string {
        $args = wp_parse_args( $args, [
            'player' => [],
            'dir'    => 'right',
        ] );

        $player    = $args['player'];
        $text_align_class = $args['dir'] === 'left' ? '!text-left' : '!text-right';

        ob_start();
        ?>
        <div style="background:radial-gradient(circle at 40% 30%, #333136, #19181c); border:3px solid var(--iron-line);"
             class="image-container relative rounded-lg duration-300 border lg:border-none bg-transparent !bg-[var(--surface-box)] flex items-end justify-center w-[120px] h-[84px] lg:w-[252px] lg:h-[150px] image-container-left scale-x-[-1] hover:!bg-[var(--primary-red)]">
            <img decoding="async"
                 src="<?= esc_url( $player['avatar'] ?? '' ); ?>"
                 alt="<?= esc_attr( $player['name'] ?? '' ); ?>"
                 class="object-contain object-bottom image w-[100px] h-[100px] lg:h-[150px] lg:w-[150px] image-left">
        </div>

        <div class="!my-3 !font-bold lg:leading10 font-primary text-clear !text-[var(--primary-white)] name-player <?= esc_attr( $text_align_class ); ?> md:!text-right">
            <?= esc_html( $player['name'] ?? '' ); ?>
        </div>

        <?= $this->render_change_player(); ?>
        <?php
        return ob_get_clean();
    }
}