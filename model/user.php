<?php

namespace App\model;

use AsInc\Helper;

class user extends model
{

    private static $instance ;
    public $user = object ;
    public function __construct()
    {

        //$this::get_instance() ;
    }
    public static function  get_instance(){
        if(!self::$instance){

            self::$instance = new self() ;
            if(!function_exists('wp_get_current_user')) {
                include(ABSPATH . "wp-includes/pluggable.php");
            }
            self::$instance->user = wp_get_current_user() ;
        }
        return self::$instance ;

    }

    // Now exclusively using user meta 'as_user_role' for role

    public function get_user_roles(): array
    {
        $user_role_meta = get_user_meta($this->user_id(), 'as_user_role', true);
        if (!empty($user_role_meta)) {
            return [$user_role_meta];
        }
        if (!empty($this->user->roles) && is_array($this->user->roles)) {
            return $this->user->roles;
        }
        return [];
    }

    public function get_current_user_role(): string
    {


        // اگر متای نقش وجود نداشت، نقش وردپرس را بگیریم (فرض می‌کنیم فقط یک نقش دارد)
        if (!empty($this->user->roles) && is_array($this->user->roles)) {
            return $this->user->roles[0];
        }

        // اگر هیچ نقشی پیدا نشد، رشته خالی برگردانیم
        return '';
    }
    // Added a method to set user role meta


    public function get_avatar_url($user_id ="",$size = 'full'){
       if ($user_id == false)
       {
           return   Helper::getAvatar('default_avatar_attachment_id',$size) ;
       }
        if($user_id==""){
            $user_id = $this->user_id() ;
        }
        if( $image = get_user_meta($user_id,"avatar_url",true)){

            return $image ;
        }
     return   Helper::getAvatar('default_avatar_attachment_id',$size) ;
    }
    public function get_confirmed_users_list_id(){
        $users = get_users(array(
            'meta_key' => 'mo_user_status',
            'meta_value' => 'accept'
        )) ;
        $result = array() ;
        foreach ($users as $user){
            $result[] = $user->ID ;
        }

        return $result ;
    }

    public function get_current_user_display_name(){
        if(isset($this->user->first_name) AND  $this->user->first_name != ""
            AND $this->user->first_name != null){
            return $this->user->first_name." ".$this->user->last_name ;
        }

        return $this->user->display_name ;
    }

    public function get_user_display_name($user_id){
        $user = get_user_by('ID', $user_id);
        if ($user) {
            return esc_html($user->display_name);
        } else {
            return 'نامشخص';
        }
    }


    public function user_id(){
        return $this->user->ID ;
    }

    public function get_player_name($knockout_table_type,$player_id)
    {
        if ($knockout_table_type === 'teamEvent') {
            $team_post = get_post($player_id);
            if ($team_post && $team_post->post_type === 'mo_team') {
                return esc_html(get_the_title($team_post));
            } else {
                return 'نامشخص';
            }
        } else {
            // غیر تیمی: player_id یک ID کاربر است
            $user_id = get_post_meta($player_id,"user_id",true) ;
            $user = get_user_by('ID', $user_id);
            if ($user) {
                return esc_html($user->display_name);
            } else {
                return 'نامشخص';
            }
        }
    }

    public function user_update ( $args){
        $user_data = wp_update_user(  $args );

        if ( is_wp_error( $user_data ) ) {
            // There was an error; possibly this user doesn't exist.
            return $user_data ;
        } else {
            // Success!
            return true ;
        }
    }
    public function update_user_meta($array){
        foreach ($array as $key=> $value){
            if(is_array($value)){
                $array_value = $value ;
                update_user_meta($this->user_id(),"$key",implode(',', $array_value)) ;
            }else{
                update_user_meta($this->user_id(),"$key","$value") ;
            }


        }
    }

    public function get_user_first_name(){
        return $this->user->first_name ;
    }
    public function get_user_mobile(){
        $mobile = get_user_meta($this->user_id(),"user_mobile",true) ;

        if($mobile AND $mobile != ""){
            return $mobile ;
        }
        $mobile2 = get_user_meta($this->user_id(),"billing_phone",true) ;
        if($mobile2 AND $mobile2 != ""){
            return $mobile2 ;
        }

        $mobile3 = get_user_meta($this->user_id(),"digits_phone",true) ;
        if(is_array($mobile3)){
            $mobile3 = $mobile3[0] ;
        }
        if($mobile3 AND $mobile3 != ""){
            return $mobile3 ;
        }
        return  false ;

    }
    public function is_admin() {
        // بررسی اینکه آیا کاربر جاری دارای نقش ادمین است
        return current_user_can('administrator');
    }

    public function get_user_email(){
        $user = get_userdata($this->user_id()) ;
        $use_email = $user->user_email ;
        return $use_email ;
    }


}