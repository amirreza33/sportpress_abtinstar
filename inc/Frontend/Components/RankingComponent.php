<?php

namespace App\inc\Frontend\Components;

class RankingComponent
{
    /**
     * نمایش یک تب رتبه‌بندی
     *
     * @param array{id: string, gender: string, title: string, is_active: bool} $args
     */
    private function render_tab_item( array $args ): string {
        $args = wp_parse_args( $args, [
            'id'        => '',
            'gender'    => '',
            'title'     => '',
            'is_active' => false,
        ] );

        $active_classes   = '!bg-[var(--primary-red)] !text-[var(--primary-white)]';
        $inactive_classes = '!text-[var(--primary-text)] !text-[var(--primary-white)]';

        ob_start();
        ?>
        <span data-target="<?= esc_attr( $args['id'] ); ?>"
              data-gender="<?= esc_attr( $args['gender'] ); ?>"
              class="tab-item cursor-pointer <?= $args['is_active'] ? $active_classes : $inactive_classes; ?> transition-all duration-300 font-bold !px-15 py-3 rounded-md whitespace-nowrap">
            <?= esc_html( $args['title'] ); ?>
        </span>
        <?php
        return ob_get_clean();
    }
    /**
     * نمایش تب‌های تعویض رتبه‌بندی (مثلاً مرد/زن)
     *
     * @param array{active_tab: array, inactive_tab: array, class: string} $args
     */
    public function render_tabs( array $args ): string {
        $args = wp_parse_args( $args, [
            'active_tab'   => [],
            'inactive_tab' => [],
            'class'        => '',
        ] );

        $active_tab = wp_parse_args( $args['active_tab'], [
            'id'     => '',
            'gender' => '',
            'title'  => '',
        ] );

        $inactive_tab = wp_parse_args( $args['inactive_tab'], [
            'id'     => '',
            'gender' => '',
            'title'  => '',
        ] );

        $class = $args['class'];

        ob_start();
        ?>
        <div id="tab-container" class="<?= esc_attr( $class ); ?> flex items-center justify-around w-fit mx-auto !gap-1 rounded-md !p-2 !border !border-[var(--primary-red)]">
            <?= $this->render_tab_item( array_merge( $active_tab, [ 'is_active' => true ] ) ); ?>
            <?= $this->render_tab_item( array_merge( $inactive_tab, [ 'is_active' => false ] ) ); ?>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * نمایش یک ردیف از کارت رتبه‌بندی بازیکنان
     *
     * @param array{rank: int, name: string, avatar_url: string, page_url: string} $args
     */
    private function render_player_ranking_row( array $args ): string {
        $args = wp_parse_args( $args, [
            'rank'       => 0,
            'name'       => '',
            'avatar_url' => '',
            'page_url'   => '#',
        ] );

        $rank_classes = [
            1 => 'rank-1',
            2 => 'rank-2',
            3 => 'rank-3',
        ];

        $rank_class = $rank_classes[ $args['rank'] ] ?? '';
        $initial    = $args['name'] !== '' ? mb_substr( trim( $args['name'] ), 0, 1, 'UTF-8' ) : '؟';

        ob_start();
        ?>
        <a href="<?= esc_url( $args['page_url'] ); ?>" class="rl-row-link" aria-label="مشاهده پروفایل <?= esc_attr( $args['name'] ); ?>">
            <div class="rl-row !w-full <?= esc_attr( $rank_class ); ?>">

                <div class="w-[40%]">
                    <div class="rl-avatar-wrap">
                        <div class="rl-avatar">
                            <?php if ( ! empty( $args['avatar_url'] ) ) : ?>
                                <img src="<?= esc_url( $args['avatar_url'] ); ?>" alt="آواتار <?= esc_attr( $args['name'] ); ?>">
                            <?php else : ?>
                                <span class="rl-avatar-initial"><?= esc_html( $initial ); ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="rl-medal"><?= esc_html( $args['rank'] ); ?></div>
                    </div>
                </div>

                <div class="rl-name-block !w-[50%] overflow-hidden">
                    <div class="rl-name"><?= esc_html( $args['name'] ); ?></div>
                </div>

            </div>
        </a>
        <?php
        return ob_get_clean();
    }

    /**
     * نمایش کارت رتبه‌بندی بازیکنان
     *
     * @param array{ranking: array, title: string, id: string, class: string} $args
     */
    public function render_player_ranking_list( array $args ): string {
        $args = wp_parse_args( $args, [
            'ranking' => [],
            'title'   => '',
            'id'      => '',
            'class'   => '',
        ] );

        if ( empty( $args['ranking'] ) ) {
            return '';
        }

        $ranking     = $args['ranking'];
        $title       = $args['title'];
        $section_id  = $args['id'] . '_' . $args['class'];
        $class       = $args['class'];

        ob_start();
        ?>
        <section id="<?= esc_attr( $section_id ); ?>" class="<?= esc_attr( $class ); ?> tab-content ranking-list-wrapper dark !text-[var(--primary-white)]">

            <div class="rl-main">

                <div class="rl-heading-wrapper">
                    <h4><?= esc_html( $title ); ?></h4>
                </div>

                <div class="rl-list">
                    <?php foreach ( $ranking as $rank => $result ) : ?>
                        <?php foreach ( $result as $item ) : ?>
                            <?= $this->render_player_ranking_row( [
                                'rank'       => $rank,
                                'name'       => $item['name'] ?? '',
                                'avatar_url' => $item['avatar_url'] ?? '',
                                'page_url'   => $item['page_url'] ?? '#',
                            ] ); ?>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                </div>

            </div>
        </section>
        <?php
        return ob_get_clean();
    }

}