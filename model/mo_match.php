<?php

namespace App\model;

use AsInc\Helper;

class mo_match extends model
{
    public $post_type="mo_match" ;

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

    public function is_match_after_table_created($match_id){
        $current = get_post_meta($match_id, 'mo_match_status', true);

        $confirmed_status = ["table_created","end_match"] ;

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
    public function isMatchStarted($match_id): bool
    {
        $status = get_post_meta($match_id, 'mo_match_status', true);

        $confirmed_status = ["start_match","table_created","end_match"] ;

        return (in_array($status,$confirmed_status)) ;
    }
}
