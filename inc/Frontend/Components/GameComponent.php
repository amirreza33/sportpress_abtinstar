<?php

namespace App\inc\Frontend\Components;

use App\inc\Status\GameStatus;

class GameComponent
{
    private const STATUS_META = [
        'pending' => [ 'label' => 'در انتظار',   'class' => 'wait' ],
        'mo_end'  => [ 'label' => 'پایان یافته', 'class' => 'done' ],
    ];

    public function __construct(private GameStatus $gameStatus) {}

    /**
     * @param array{games: array, is_home: bool} $args
     */

    /**
     * @param array{games: array, is_home: bool} $args
     */
    public function render_list( array $args ): string {
        $args = wp_parse_args( $args, [
            'games'   => [],
            'is_home' => false,
        ] );

        $rows = [];
        foreach ( $args['games'] as $game ) {
            $rows[] = $this->render_single_game( [
                'game'    => $game,
                'is_home' => $args['is_home'],
            ] );
        }

        return implode( '', $rows );
    }

    /**
     * وضعیت بازی (متن + کلاس) رو بر اساس status resolve می‌کنه
     */
    private function resolve_status( string $status ): array {
        if ( $this->gameStatus->is_pending( $status ) ) {
            return self::STATUS_META['pending'];
        }

        if ( $this->gameStatus->is_mo_end( $status ) ) {
            return self::STATUS_META['mo_end'];
        }

        return [ 'label' => '', 'class' => '' ];
    }

    /**
     * نمایش بخش زمان‌بندی بازی
     *
     * @param array{start_date: ?string, start_time: string} $args
     */
    private function render_schedule( array $args ): string {
        $args = wp_parse_args( $args, [
            'start_date' => null,
            'start_time' => '',
        ] );

        ob_start();
        ?>
        <div class="schedule flex justify-center !items-center">
            <?php if ( ! is_null( $args['start_date'] ) ) : ?>
                <svg class="svg-date" viewBox="0 0 24 24" fill="none" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/></svg>
                <span><?= esc_html( $args['start_time'] ); ?></span>
                <span class="sep">·</span>
                <span class="date" style="display: block !important;"><?= esc_html( $args['start_date'] ); ?></span>
            <?php else : ?>
                <span id="no-time">تایمی برای بازی مشخص نشده.</span>
            <?php endif; ?>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * نمایش یک بازیکن (fighter) در ticket
     *
     * @param array{link: string, avatar: string, display_name: string} $args
     */
    private function render_fighter( array $args ): string {
        $args = wp_parse_args( $args, [
            'link'         => '#',
            'avatar'       => '',
            'display_name' => 'نامشخص',
        ] );

        ob_start();
        ?>
        <a href="<?= esc_url( $args['link'] ); ?>" class="fighter">
            <div class="avatar">
                <img src="<?= esc_url( $args['avatar'] ); ?>" alt="<?= esc_attr( $args['display_name'] ); ?>">
                <svg viewBox="0 0 24 24"><path d="M12 2a5 5 0 100 10 5 5 0 000-10zM4 22c0-4.4 3.6-8 8-8s8 3.6 8 8"/></svg>
            </div>
            <div class="fname"><?= esc_html( $args['display_name'] ); ?></div>
        </a>
        <?php
        return ob_get_clean();
    }

    /**
     * دیتای مورد نیاز مودال نمایش بازی رو برای data-attribute آماده می‌کنه
     */
    private function build_game_modal_payload( array $game ): string {
        $payload = [
            'game_id'               => $game['game_id'] ?? '',
            'player_1'              => $game['player_one']['display_name'] ?? '',
            'player_1_avatar'       => $game['player_one']['avatar'] ?? '',
            'player_2_avatar'       => $game['player_two']['avatar'] ?? '',
            'player_2'              => $game['player_two']['display_name'] ?? '',
            'start_date'            => $game['start_date'] ?? '',
            'start_time'            => $game['start_time'] ?? '',
            'iframe_code'           => $game['iframe_code'] ?? '',
            'match_name'            => $game['match_name'] ?? '',
            'status'                => $game['status'] ?? '',
            'start_date_timestamp'  => $game['start_date_timestamp'] ?? '',
            'link_player_1'         => $game['player_one']['link'] ?? '',
            'link_player_2'         => $game['player_two']['link'] ?? '',
        ];

        return htmlspecialchars( json_encode( $payload ), ENT_QUOTES, 'UTF-8' );
    }

    /**
     * نمایش دکمه‌های اکشن (نمایش بازی / اطلاعات بازی)
     *
     * @param array{game: array, is_home: bool} $args
     */
    private function render_actions( array $args ): string {
        $args = wp_parse_args( $args, [
            'game'    => [],
            'is_home' => false,
        ] );

        $game = $args['game'];

        ob_start();
        ?>
        <div class="actions !h-[149px] flex flex-col justify-end align-end">
            <?php if ( $args['is_home'] ) : ?>
                <?php if ( ! empty( $game['iframe'] ) ) : ?>
                    <a class="btn-solid" href="<?= esc_url( $game['live'] ?? '#' ); ?>">نمایش بازی</a>
                <?php endif; ?>
            <?php else : ?>
                <button class="btn-solid show_game" data-game="<?= $this->build_game_modal_payload( $game ); ?>">
                    نمایش بازی
                </button>
            <?php endif; ?>
            <a href="<?= esc_url( $game['link'] ?? '#' ); ?>" class="btn-ghost">اطلاعات بازی</a>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * نمایش یک بازی (ticket) داخل اسلایدر
     *
     * @param array{game: array, is_home: bool} $args
     */
    private function render_single_game( array $args ): string {
        $args = wp_parse_args( $args, [
            'game'    => [],
            'is_home' => false,
        ] );

        $game   = $args['game'];
        $status = $this->resolve_status( $game['status'] ?? '' );

        ob_start();
        ?>
        <div class="swiper-slide">
            <div class="ticket">
                <div class="ticket-bar <?= esc_attr( $status['class'] ); ?>"></div>
                <div class="box-item bg-[#19181C]">
                    <div class="ticket-top">
                        <div class="bout-no flex items-center gap-2">
                            <div class="flex gap-1.5">
                                <?= $this->share_text( $game ); ?>
                                <?= $this->text_copy( $game ); ?>
                            </div>
                        </div>
                        <div class="status <?= esc_attr( $status['class'] ); ?>">
                            <span class="dot"></span><?= esc_html( $status['label'] ); ?>
                        </div>
                    </div>

                    <div class="ticket-top match-name"><?= esc_html( $game['match_name'] ?? '' ); ?></div>

                    <?= $this->render_schedule( [
                        'start_date' => $game['start_date'] ?? null,
                        'start_time' => $game['start_time'] ?? '',
                    ] ); ?>

                    <div class="fighters">
                        <?= $this->render_fighter( [
                            'link'         => $game['player_one']['link'] ?? '#',
                            'avatar'       => $game['player_one']['avatar'] ?? '',
                            'display_name' => $game['player_one']['display_name'] ?? 'نامشخص',
                        ] ); ?>
                        <div class="vs-seal">VS</div>
                        <?= $this->render_fighter( [
                            'link'         => $game['player_two']['link'] ?? '#',
                            'avatar'       => $game['player_two']['avatar'] ?? '',
                            'display_name' => $game['player_two']['display_name'] ?? 'نامشخص',
                        ] ); ?>
                    </div>

                    <div class="perforation"></div>
                </div>

                <?= $this->render_actions( [
                    'game'    => $game,
                    'is_home' => $args['is_home'],
                ] ); ?>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    public function share_text($game)
    {
        ob_start();

        $date_time_line = '';
        if (!empty($game['start_date']) && !empty($game['start_time'])) {
            $date_time_line = sprintf("📅 %s | ⏰ %s\n", $game['start_date'], $game['start_time']);
        } elseif (!empty($game['start_date'])) {
            $date_time_line = sprintf("📅 %s\n", $game['start_date']);
        } elseif (!empty($game['start_time'])) {
            $date_time_line = sprintf("⏰ %s\n", $game['start_time']);
        }

        $share_text = sprintf(
            "%s\n%s مقابل %s\n%sپخش زنده این مسابقه رو از دست ندید!",
            $game['match_name'] ?? '',
            $game['player_one']['display_name'] ?? 'نامشخص',
            $game['player_two']['display_name'] ?? 'نامشخص',
            $date_time_line
        );

        ?>
        <button type="button" title="اشتراک‌گذاری"
                class="share-btn cursor-pointer new-icon  game-share-btn flex justify-center items-center p-2 rounded-full  transition-colors"
                data-share-url="<?= $game['live'] ?? '#' ?>"
                data-share-title="<?= htmlspecialchars($share_text) ?>"
                data-share-image=""
                onclick="gameShareArticleNew(this)">

            <svg class="w-3.5 h-3.5 !text-[var(--primary-white)]" fill="currentColor" viewBox="0 0 24 24">
                <path d="M18 16.08c-.76 0-1.44.3-1.96.77L8.91 12.7c.05-.23.09-.46.09-.7s-.04-.47-.09-.7l7.05-4.11c.54.5 1.25.81 2.04.81 1.66 0 3-1.34 3-3s-1.34-3-3-3-3 1.34-3 3c0 .24.04.47.09.7L8.04 9.81C7.5 9.31 6.79 9 6 9c-1.66 0-3 1.34-3 3s1.34 3 3 3c.79 0 1.5-.31 2.04-.81l7.12 4.16c-.05.21-.08.43-.08.65 0 1.61 1.31 2.92 2.92 2.92 1.61 0 2.92-1.31 2.92-2.92s-1.31-2.92-2.92-2.92z"/>
            </svg>
        </button>
        <?php
        return ob_get_clean();
    }

    public function text_copy($game)
    {
        ob_start();
        ?>
        <button type="button" title="کپی لینک"
                class="cursor-pointer game-copy-btn relative flex justify-center items-center p-2 rounded-full bg-black/40 !text-white new-icon transition-colors"
                data-share-url="<?= $game['live'] ?? '#' ?>"
                onclick="gameCopyLink(this)">

            <svg class="w-3.5 h-3.5 !text-[var(--primary-white)]" fill="currentColor" viewBox="0 0 24 24">
                <path d="M16 1H4c-1.1 0-2 .9-2 2v14h2V3h12V1zm3 4H8c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h11c1.1 0 2-.9 2-2V7c0-1.1-.9-2-2-2zm0 16H8V7h11v14z"/>
            </svg>
            <span class="copy-tooltip absolute -top-2 left-1/2 -translate-x-1/2 bg-black text-white !text-[10px] px-2 py-1 rounded opacity-0 pointer-events-none transition-opacity whitespace-nowrap">کپی شد!</span>
        </button>
        <?php
        return ob_get_clean();
    }
}