<?php

namespace App\model;

use AsInc\Helper;

class mo_match extends model
{
    public $post_type="mo_match" ;
    protected $wpdb;
    public static  $valid_types = [
        'sportSnooker' => 'اسنوکر',
        'sportFoosball' => 'فوتبال دستی',
        'sportHibal' => 'هی بال',
        'pocket' => 'ایت بال',
    ];

    public static  $valid_types_only_sportHibal = [
        'sportHibal' => 'هی بال',
    ];

    public static $competition_type_for_manual = ['sportHibal', 'pocket', 'sportSnooker'];
    public static $competition_type_for_manual_only_sportHibal = ['sportHibal'];

    public function __construct()
    {
        global $wpdb;
        $this->wpdb = $wpdb;
    }


    public function validation_start_match(notice $notice,user $user) {
        // دریافت match_id از ورودی (GET یا inputs)
        $matchId = 0;
        if (isset($this->inputs['match_id'])) {
            $matchId = intval($this->inputs['match_id']);
        } elseif (isset($_GET['match_id'])) {
            $matchId = intval($_GET['match_id']);
        }

        if (!$matchId) {
            $notice->set_notice('no_match_id', 'شناسه مسابقه معتبر نیست.', 'error');
            return false;
        }

        // دریافت پست مسابقه
        $matchPost = get_post($matchId);
        if (!$matchPost || $matchPost->post_type !== 'mo_match') {
            $notice->set_notice('match_not_found', 'مسابقه یافت نشد.', 'error');
            return false;
        }



        // بررسی اینکه کاربر فعلی همان نویسنده مسابقه است
        $currentUserId = $user->user_id();
        $match_referee_head = get_post_meta($matchId,"head_referee_id",true) ;
        if ($matchPost->post_author != $currentUserId) {
            $notice->set_notice('no_permission', 'شما اجازه شروع این مسابقه را ندارید.', 'error');
            return false;
        }



        // اگر همه مراحل موفق بود
        return true;
    }

    public function validation_game_refree(notice $notice,user $user) {
        // دریافت match_id از ورودی (GET یا inputs)
        $matchId = 0;
        if (isset($this->inputs['match_id'])) {
            $matchId = intval($this->inputs['match_id']);
        } elseif (isset($_GET['match_id'])) {
            $matchId = intval($_GET['match_id']);
        }

        if (!$matchId) {
            $notice->set_notice('no_match_id', 'شناسه مسابقه معتبر نیست.', 'error');
            return false;
        }

        // دریافت پست مسابقه
        $matchPost = get_post($matchId);
        if (!$matchPost || $matchPost->post_type !== 'mo_match') {
            $notice->set_notice('match_not_found', 'مسابقه یافت نشد.', 'error');
            return false;
        }



        // بررسی اینکه کاربر فعلی همان نویسنده مسابقه است
        $currentUserId = $user->user_id();
        $match_referee_head = get_post_meta($matchId,"head_referee_id",true) ;
        if ($match_referee_head != $currentUserId) {
            $notice->set_notice('no_permission', 'شما اجازه شروع این مسابقه را ندارید.', 'error');
            return false;
        }



        // اگر همه مراحل موفق بود
        return true;
    }

    public function is_match_after_create_table($match_id){
        $current = get_post_meta($match_id, 'mo_match_status', true);

        $confirmed_status = ["table_created","end_match","create_loser_table"] ;

        if (in_array($current, $confirmed_status)) {
            return true ;
        }

        return false ;
    }

    public function is_match_after_accept($match_id){
        $current = get_post_meta($match_id, 'mo_match_status', true);
        $confirmed_status = ["accept","start_match","table_created","end_match"] ;

        if (in_array($current, $confirmed_status)) {
            return true ;
        }

        return false ;
    }

    public function is_match_after_compelet_winner_table($match_id){
        $current = get_post_meta($match_id, 'mo_match_status', true);
        $confirmed_status = ["complete_winner_table","create_loser_table","end_match"] ;

        if (in_array($current, $confirmed_status)) {
            return true ;
        }

        return false ;
    }

    public function is_match_compelet_winner_table($match_id){
        $current = get_post_meta($match_id, 'mo_match_status', true);
        $confirmed_status = ["complete_winner_table"] ;

        if (in_array($current, $confirmed_status)) {
            return true ;
        }

        return false ;
    }
    public function is_match_after_start($match_id){
        $current = get_post_meta($match_id, 'mo_match_status', true);
        $confirmed_status = ["start_match","table_created","complete_winner_table","create_loser_table","end_match"] ;

        if (in_array($current, $confirmed_status)) {
            return true ;
        }

        return false ;
    }

    public function get_match_table_type($match_id){
        $current = get_post_meta($match_id, 'knockout_table_type', true);
        return $current ;
    }

    /**
     * همه‌ی وضعیت‌های فعال مسابقه (به‌جز reject)
     * برای نمایش در لیست عمومی مسابقات
     */
    public function get_active_matches_status_array(){
        return [
            "accept",
            "start_match",
            "table_created",
            "complete_winner_table",
            "create_loser_table",
            "end_match",
        ];
    }
    public function get_match_afther_table_created_status_array(){
        return ["table_created","end_match","create_loser_table"] ;
    }
    public function is_match_after_table_created($match_id){
        $current = get_post_meta($match_id, 'mo_match_status', true);

        $confirmed_status = $this->get_match_afther_table_created_status_array() ;

        if (in_array($current, $confirmed_status)) {

            return true ;
        }

        return false ;
    }

    public function is_match_ended($match_id){
        $current = get_post_meta($match_id, 'mo_match_status', true);

        $confirmed_status = ["end_match"] ;

        if (in_array($current, $confirmed_status)) {

            return true ;
        }

        return false ;
    }

    public function is_match_ended_table_winner($match_id):bool
    {
        $current = get_post_meta($match_id, 'tournament_champion_id', true);
        if (!empty($current) && (int) $current > 0) {
           return true;
        }
        return false;
    }

    public function isMatchStarted($match_id): bool
    {
        $status = get_post_meta($match_id, 'mo_match_status', true);

        $confirmed_status = ["start_match","table_created","end_match"] ;

        return (in_array($status,$confirmed_status)) ;
    }


    /**
     * Retrieves all published posts of 'mo_match' type, returning their ID, title, and thumbnail URL.
     * * این تابع تمام پست‌های منتشر شده با نوع 'mo_match' را بازیابی می‌کند و داده‌های
     * کلیدی (شناسه، عنوان و URL تصویر شاخص) را به صورت آرایه‌ای از اشیاء برمی‌گرداند.
     *
     * @param string $image_size سایز تصویر شاخص مورد نیاز (پیش‌فرض: 'full').
     * @return array<object> آرایه‌ای از اشیاء با ساختار {ID: int, title: string, thumbnail: string}.
     */
    function get_matches_posts( string $image_size = 'full' ): array {

        // آرگومان‌های کوئری برای بازیابی همه شناسه‌های پست‌های 'mo_match'
        $args = [
            'post_type'      => 'mo_match',
            'posts_per_page' => -1,        // عدم محدودیت در تعداد
            'post_status'    => 'publish',
            'fields'         => 'ids',     // کوئری فقط ID‌ها را برمی‌گرداند (بهینه‌سازی عملکرد)
        ];

        // اجرای کوئری با استفاده از get_posts
        $match_ids = get_posts( $args );

        $matches_data = [];

        if ( ! empty( $match_ids ) && ! is_wp_error( $match_ids ) ) {

            foreach ( $match_ids as $post_id ) {

                $thumbnail_url = '';

                // چک کردن وجود تصویر شاخص
                if ( has_post_thumbnail( $post_id ) ) {

                    // گرفتن شناسه ضمیمه تصویر شاخص
                    $thumbnail_id = get_post_thumbnail_id( $post_id );

                    // گرفتن آرایه اطلاعات تصویر (شامل URL، عرض و ارتفاع)
                    $thumbnail_array = wp_get_attachment_image_src( $thumbnail_id, $image_size );

                    // مطمئن شدن از وجود URL در آرایه
                    if ( $thumbnail_array && is_array( $thumbnail_array ) ) {
                        $thumbnail_url = $thumbnail_array[0];
                    }
                }

                // ساخت یک شیء (Object) استاندارد برای داده‌ها
                $post_object = (object) [
                    'ID'        => $post_id,
                    'title'     => get_the_title( $post_id ),
                    'thumbnail' => $thumbnail_url, // اگر تصویر نباشد، یک رشته خالی برمی‌گرداند
                ];

                $matches_data[] = $post_object;
            }
        }

        return $matches_data;
    }

    public function get_terms($taxonomies)
    {

        $terms = get_terms([
            'taxonomy'   => $taxonomies,
            'hide_empty' => false,
        ]);

        if (!is_wp_error($terms)) {
            $terms = Helper::sort_terms($terms,$taxonomies);
        }
        return $terms;
    }

    public function getMetaValue($game_id,$key)
    {
        return get_post_meta($game_id, $key, true);
    }

    /**
     * دریافت پست مسابقه بر اساس آی‌دی با بررسی نوع پست
     *
     * @param int $id
     * @return object|null
     */
    public static function getById(int $id): ?object
    {
        $post = get_post($id);

        // چون داخل کلاس mo_match هستیم، چک می‌کنیم که حتماً از همین نوع باشد
        if ($post && $post->post_type === 'mo_match') {
            return $post;
        }

        return null;
    }

}
