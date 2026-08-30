<?php

namespace App\inc\Frontend\Components;

class GameLivePlayerComponent
{
    private const SHOT_CLOCK_DURATION = 60;
    private const SHOT_CLOCK_COMPETITIONS = [ 'sportHibal', 'pocket' ];

    /**
     * @param array{iframe_code: string} $args
     */
    public function render_video( array $args ): string {
        $args = wp_parse_args( $args, [
            'iframe_code' => '',
        ] );

        ob_start();
        ?>
        <style>
            #video-container:fullscreen,
            #video-container:-webkit-full-screen,
            #video-container:-moz-full-screen,
            #video-container:-ms-fullscreen {
                width: 100vw;
                height: 100vh;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center; /* وسط‌چین عمودی */
                background: #000; /* تا فضای خالی بالا/پایین مشکی بمونه نه سفید */
            }

            #video-container:fullscreen .aspect-video,
            #video-container:-webkit-full-screen .aspect-video,
            #video-container:-moz-full-screen .aspect-video,
            #video-container:-ms-fullscreen .aspect-video {
                width: 100%;
                max-height: 100vh;
            }

            #video-container:fullscreen iframe,
            #video-container:-webkit-full-screen iframe,
            #video-container:-moz-full-screen iframe,
            #video-container:-ms-fullscreen iframe {
                width: 100%;
                height: 100%;
            }

            /* باکس اسکور رو هم در حالت fullscreen درست جا بدید */
            #video-container:fullscreen #my-custom-box,
            #video-container:-webkit-full-screen #my-custom-box {
                position: absolute;
                bottom: 1rem;
            }

            #video-container.force-landscape {
                position: fixed !important;
                top: 0; left: 0;
                width: 100vh !important;
                height: 100vw !important;
                transform: rotate(90deg) translateY(-100%);
                transform-origin: top left;
                z-index: 9999;
            }

            @media (max-width: 768px) {
                .h_iframe-aparat_embed_frame {
                    top: 50% !important;
                    transform: translateY(-50%) !important;
                }
            }
        </style
        <div id="video-container"
             class="relative w-full mx-auto overflow-hidden rounded-2xl shadow-2xl bg-black">
            <div class="aspect-video">
                <?php echo $args['iframe_code']; // ⚠️ ببین توضیح زیر ?>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * @param array{competition_type: string, game_id: int} $args
     */
    public function render_shot_clock( array $args ): string {
        $args = wp_parse_args( $args, [
            'competition_type' => '',
            'game_id'          => 0,
        ] );

        if ( ! in_array( $args['competition_type'], self::SHOT_CLOCK_COMPETITIONS, true ) ) {
            return '';
        }

        $remaining = $this->calculate_remaining_seconds( $args['game_id'] );

        ob_start();
        ?>
        <div class="flex justify-center">
            <div id="shot_clock_wrap" class="!bg-[#0c0e14] border border-white/10 border-t-0 rounded-b-lg pt-.5 pb-.5 px-1.5 flex items-center justify-center">
                <div class="relative w-9 h-9" id="ringWrap">
                    <svg class="ring-svg w-full h-full" viewBox="0 0 100 100">
                        <circle class="ring-bg" cx="50" cy="50" r="42" fill="none" stroke-width="10"/>
                        <circle id="ring" class="ring-fg" cx="50" cy="50" r="42" fill="none" stroke-width="10" stroke-linecap="round"/>
                    </svg>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <div class="font-num text-[11px] font-semibold text-white tabular-nums" id="shot_clock_display">60</div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            let config = { remaining: <?= (int) $remaining ?> };
        </script>
        <script src="<?= esc_url( AS_DIR_VIEW_URL . '/assets/js/custom/shot_clock.js' ); ?>"></script>
        <?php
        return ob_get_clean();
    }

    private function calculate_remaining_seconds( int $game_id ): int {
        $started_at = (int) get_post_meta( $game_id, '_shot_clock_meta', true );
        $elapsed    = time() - $started_at;
        return max( 0, self::SHOT_CLOCK_DURATION - $elapsed );
    }
}