<?php

namespace App\model;

class mo_ticket extends model
{
    public $post_type="mo_ticket" ;

    public function get_passenger_names($search_term) {
        global $wpdb;

        $table_name = $wpdb->prefix . 'postmeta'; // نام جدول متا پست خود را وارد کنید
        $query = $wpdb->prepare("SELECT DISTINCT meta_value FROM $table_name WHERE meta_key = 'passengerName' AND meta_value LIKE %s", '%' . $wpdb->esc_like($search_term) . '%');
        return $wpdb->get_col($query);
    }
}
