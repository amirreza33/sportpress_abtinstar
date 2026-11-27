<?php

namespace App\inc\Frontend\Components;

use App\inc\Status\MatchStatus;

class MatchComponent
{
    private const PRIZE_BY_RANK = [
        1 => [ 'label' => 'جام قهرمانی',     'badge_class' => '!bg-[#eaff00]' ],
        2 => [ 'label' => 'جام نایب قهرمانی', 'badge_class' => '!bg-[#989898]' ],
        3 => [ 'label' => 'سوم مشترک',        'badge_class' => '!bg-[#ff9500]' ],
    ];
    public function __construct(private MatchStatus $matchStatus) {}

    /**
     * @param array{matches: object[], users: array} $args
     */
    public function render_list( array $args ): string {
        $args = wp_parse_args( $args, [
            'matches'                => [],
            'users'                  => [],
            'near_end_double_matches' => [],
        ] );

        $rows = [];
        foreach ( $args['matches'] as $match ) {
            $rows[] = $this->render_single_match( [
                'match' => $match,
                'users' => $args['users'],
                'near_end_double_matches' => $args['near_end_double_matches'],
            ] );
        }

        return implode( '', $rows );
    }

    /**
     * نمایش هدر مسابقه (تصویر + عنوان)
     *
     * @param array{title: string, thumbnail: string} $args
     */
    private function render_cover( array $args ): string {
        $args = wp_parse_args( $args, [
            'title'     => '',
            'thumbnail' => '',
        ] );

        $image_src      = $args['thumbnail'];
        $title = $args['title'];

        ob_start();
        ?>
        <div class="!w-[100%] relative !max-h-[254px] overflow-hidden">
            <img class="!rounded-t-lg !w-full md:!w-[100%]" src="<?= esc_url( $image_src ); ?>" alt="<?= esc_attr( $title ); ?>">
        </div>
        <div class="flex justify-between items-center mx-auto bg-gradient-to-l from-red-700 px-2 via-red-800 to-black text-white">
            <h1 class="sm:!text-[16px] !text-[12px] !font-bold ml-2 py-2 px-2 whitespace-nowrap overflow-hidden text-ellipsis max-w-[260px]"
                title="<?= esc_attr( $title ); ?>">
                <?= esc_html( $title ); ?>
            </h1>
            <span class="text-white font-bold px-8 whitespace-nowrap !text-[12px]">جوایز</span>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * نمایش وضعیت خالی (هنوز برنده‌ای اعلام نشده)
     */
    private function render_empty_winners(): string {
        ob_start();
        ?>
        <div class="empty-winners">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M8 21h8M12 17v4M7 4h10v4a5 5 0 0 1-10 0V4z"/>
                <path d="M7 6H4a3 3 0 0 0 3 4M17 6h3a3 3 0 0 1-3 4"/>
            </svg>
            <span>هنوز برنده‌ای اعلام نشده</span>
        </div>
        <?php
        return ob_get_clean();
    }

    private function resolve_prize( int $rank ): array {
        return self::PRIZE_BY_RANK[ $rank ] ?? self::PRIZE_BY_RANK[ $this->max_prize_rank() ];
    }

    /**
     * نمایش یک ردیف برنده در لیست
     *
    @param array{rank: int, name: string, url: string} $args
     */
    private function render_winner_row( array $args ): string {
        $args = wp_parse_args( $args, [
            'rank'        => 1,
            'name'        => '',
            'url'         => '#',
        ] );

        $prize = $this->resolve_prize($args['rank']);

        ob_start();
        ?>
        <div class="!text-[12px] !text-white !border-b-2 !border-[#5c5c5c] w-[96%] flex justify-between">
            <div class="flex items-center !border-l-2 w-[70%] !border-[#5c5c5c]">
            <span class="!text-[12px] !font-bold <?= esc_attr( $prize['badge_class'] ); ?> flex items-center justify-center !w-[20px] !h-[20px] rounded-full ml-1">
                <?= esc_html( $args['rank'] ); ?>
            </span>
                <a href="<?= esc_url( $args['url'] ); ?>"><?= esc_html( $args['name'] ); ?></a>
            </div>
            <div class="w-[30%] h-[30px] flex items-center pr-2 bg-gradient-to-r from-black to-red-600">
                <?= esc_html( $prize['label'] ); ?>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * نمایش پنل برندگان مسابقه
     *
     * @param array{match_id: int, match_status: string, users: array} $args
     */
    private function render_winners_panel( array $args ): string {
        $args = wp_parse_args( $args, [
            'match_id'               => 0,
            'match_status'           => '',
            'users'                  => [],
            'near_end_double_matches' => [],
        ] );

        $is_ended       = $this->matchStatus->is_ended($args['match_status']);
        $show_double_leaders = in_array((int) $args['match_id'], array_map('intval', $args['near_end_double_matches']), true);
        $show_winners = $is_ended || $show_double_leaders;
        $container_class = $show_winners ? '' : 'flex justify-center align-center';

        ob_start();
        ?>
        <div class="mx-2 mt-3 w-[100%]">
            <div class="!font-bold !text-white !border-b-2 !border-[#5c5c5c] pb-1 w-[96%]">لیست برنده ها</div>
            <div class="!h-[158px] !text-white <?= esc_attr( $container_class ); ?>" id="playersContainer-<?= esc_attr( $args['match_id'] ); ?>">
                <?php if ( $show_winners ) : ?>
                    <?php
                    $rank = 1;
                    foreach ( $args['users'][ $args['match_id'] ] ?? [] as $rank_group  ) :
                        foreach ( $rank_group  as $user ) :
                            ?>
                            <?= $this->render_winner_row( [
                            'rank'        => $rank,
                            'name'        => $user['name'] ?? '',
                            'url'         => $user['url'] ?? '#',
                        ] ); ?>
                            <?php $rank = $this->next_rank($rank) ?>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                <?php else : ?>
                    <?= $this->render_empty_winners(); ?>
                <?php endif; ?>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    private function next_rank( int $rank ): int
    {
        return min( $rank + 1, $this->max_prize_rank() );
    }

    private function max_prize_rank(): int {
        return (int) array_key_last( self::PRIZE_BY_RANK );
    }

    /**
     * نمایش کارت یک مسابقه
     *
     * @param array{match: object, users: array} $args
     */
    public function render_single_match( array $args ): string {
        $args = wp_parse_args( $args, [
            'match'                  => null,
            'users'                  => [],
            'near_end_double_matches' => [],
        ] );

        $match      = $args['match'];
        if ( ! $match ) {
            return '';
        }

        ob_start();
        ?>
        <div class="!border !border-[#322F31] w-[300px] !w-[100%] !bg-[var(--box)] lg:!w-[389px] !rounded-lg pb-4">

            <?= $this->render_cover( [
                'title'     => $match->title ?? '',
                'thumbnail' => $match->thumbnail ?? '',
            ] ); ?>

            <?= $this->render_winners_panel( [
                'match_id'               => $match->ID ?? 0,
                'match_status'           => $match->status ?? '',
                'users'                  => $args['users'],
                'near_end_double_matches' => $args['near_end_double_matches'],
            ] ); ?>

            <div class="flex justify-center items-center mt-3">
                <a class="w-full" href="<?= esc_url( $match->url ?? '#' ); ?>">
                    <div class="cursor-pointer !text-white w-[96%] mx-auto flex justify-center items-center h-[40px] !border-2 rounded-[5px] !border-[#CA0000] !bg-[#CA0000]">
                        جزئیات مسابقه
                    </div>
                </a>
            </div>

        </div>
        <?php
        return ob_get_clean();
    }
}
