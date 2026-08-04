<?php

namespace App\inc\Frontend\Components;

class OptionComponent
{
    /**
     * نمایش راهنمای مشاهده‌ی نتیجه‌ی عملیات
     */
    private function render_instruction_notice(): string {
        ob_start();
        ?>
        <div class="cmp-instruction-box">
            <span class="cmp-icon">📌</span>
            <p class="cmp-text">
                برای مشاهده نتیجه عملیات بعد از زدن دکمه ذخیره، به همین باکس مراجعه کنید.
            </p>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * نمایش لیست خطاها
     *
     * @param string[] $errors
     */
    private function render_error_list( array $errors ): string {
        if ( empty( $errors ) ) {
            return '';
        }

        ob_start();
        ?>
        <div class="ranking-errors">
            <?php foreach ( $errors as $error ) : ?>
                <p class="error-item">⚠️ <?= esc_html( $error ); ?></p>
            <?php endforeach; ?>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * نمایش پیام موفقیت‌آمیز بودن عملیات
     */
    private function render_success_notice(): string {
        ob_start();
        ?>
        <div class="notice-success is-dismissible">
            <span>✅</span>
            <p>تنظیمات با موفقیت ذخیره شد.</p>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * نمایش نتیجه‌ی عملیات (راهنما + خطاها + پیام موفقیت)
     *
     * @param array{errors: string[], success: bool, show_notice: bool} $args
     */
    public function render_notification_options( array $args ): string {
        $args = wp_parse_args( $args, [
            'errors'      => [],
            'success'     => false,
            'show_notice' => true,
        ] );

        $output = '';

        if ( $args['show_notice'] ) {
            $output .= $this->render_instruction_notice();
        }

        $output .= $this->render_error_list( $args['errors'] );

        if ( $args['success'] ) {
            $output .= $this->render_success_notice();
        }

        return $output;
    }

    /**
     * نمایش یک select برای انتخاب بازیکن
     *
     * @param array{class: string, rank: int, players: object[], selected_player_id: int} $args
     */
    private function render_player_select( array $args ): string {
        $args = wp_parse_args( $args, [
            'class'              => '',
            'rank'               => 0,
            'players'            => [],
            'selected_player_id' => 0,
        ] );

        ob_start();
        ?>
        <div class="player-select-wrapper">
            <select class="player-select" name="<?= esc_attr( $args['class'] ); ?>[<?= esc_attr( $args['rank'] ); ?>][]" style="max-width: 100%">
                <option value="">انتخاب بازیکن...</option>
                <?php foreach ( $args['players'] as $player ) : ?>
                    <option value="<?= esc_attr( $player->ID ); ?>" <?= selected( $player->ID, $args['selected_player_id'], false ); ?>>
                        <?= esc_html( $player->display_name ); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * نمایش یک ردیف رنکینگ (شامل تمام select های بازیکنان آن رتبه)
     *
     * @param array{rank: int, class: string, players: object[], selected_player_ids: int[]} $args
     */
    private function render_ranking_row( array $args ): string {
        $args = wp_parse_args( $args, [
            'rank'                => 0,
            'class'               => '',
            'players'             => [],
            'selected_player_ids' => [ 0 ],
        ] );

        ob_start();
        ?>
        <div class="ranking-row" data-rank="<?= esc_attr( $args['rank'] ); ?>">
            <div class="rank-label">رنکینگ <?= esc_html( $args['rank'] ); ?></div>
            <div class="players-container">
                <?php foreach ( $args['selected_player_ids'] as $player_id ) : ?>
                    <?= $this->render_player_select( [
                        'class'              => $args['class'],
                        'rank'               => $args['rank'],
                        'players'            => $args['players'],
                        'selected_player_id' => $player_id,
                    ] ); ?>
                <?php endforeach; ?>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * نمایش پنل مدیریت رنکینگ‌های یک رشته‌ی ورزشی
     *
     * @param array{ranking_data: array, players: object[], title: string, class: string} $args
     */
    public function render_ranking_form( array $args ): string {
        $args = wp_parse_args( $args, [
            'ranking_data' => [],
            'players'      => [],
            'title'        => '',
            'class'        => '',
        ] );

        $ranking_data = $args['ranking_data'];
        $players      = $args['players'];
        $title        = $args['title'];
        $class        = $args['class'];

        ob_start();
        ?>
        <div class="ranking-manager" data-ranking="<?= esc_attr( $class ); ?>">
            <h2 class="ranking-title">🏆 مدیریت رنکینگ‌ها</h2>
            <h4 class="ranking-title"><?= esc_html( $title ); ?></h4>

            <?= $this->render_notification_options( [
                'errors'  => $ranking_data['errors'] ?? [],
                'success' => $ranking_data['success'] ?? false,
            ] ); ?>

            <form method="post">
                <div id="rankings-container-<?= esc_attr( $class ); ?>">
                    <?php for ( $rank = 1; $rank <= $ranking_data['max_rank']; $rank++ ) : ?>
                        <?= $this->render_ranking_row( [
                            'rank'                => $rank,
                            'class'               => $class,
                            'players'             => $players,
                            'selected_player_ids' => $ranking_data['saved_rankings'][ $rank ] ?? [ 0 ],
                        ] ); ?>
                    <?php endfor; ?>
                </div>

                <button type="button" class="add-ranking-btn" data-btn="<?= esc_attr( $class ); ?>">➕ افزودن رنکینگ جدید</button>
                <button type="submit" name="save-ranking-btn-<?= esc_attr( $class ); ?>" class="save-ranking-btn">💾 ذخیره رنکینگ‌ها</button>
            </form>
        </div>
        <?php
        return ob_get_clean();
    }
}