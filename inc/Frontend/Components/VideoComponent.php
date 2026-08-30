<?php

namespace App\inc\Frontend\Components;

class VideoComponent
{
    /**
     * نمایش یک ویدیو در قالب اسلاید سوایپر
     *
     * @param array{embed_html: string, title: string, time_ago: string} $args
     */
    public function render_single_slide( array $args ): string {
        $args = wp_parse_args( $args, [
            'iframe' => '',
            'title'      => '',
            'time_ago'   => '',
        ] );


        ob_start();
        ?>
        <div class="swiper-slide md:!w-[400px] md:!h-[400px] !pl-4">
            <div class="video-card">
                <div class="thumb" style="background-image:linear-gradient(135deg,#3a1418,#141416);">
                    <?= html_entity_decode($args['iframe']); ?>
                </div>
                <div class="video-info">
                    <p><?= esc_html( $args['title'] ); ?></p>
                    <span><?= esc_html( $args['time_ago'] ); ?></span>
                </div>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * نمایش لیست ویدیوها در اسلایدر سوایپر
     *
     * @param array{videos: object[]} $args
     */
    public function render_slider( array $args ): string {
        $args = wp_parse_args( $args, [
            'videos' => [],
        ] );

        ob_start();
        foreach ( $args['videos'] as $video ) {
            echo $this->render_single_slide( [
                'iframe'     => $video->post_content ?? '',
                'title'      => $video->post_title ?? '',
                'time_ago'   => $video->time_ago ?? '',
            ] );
        }
        return ob_get_clean();
    }
}