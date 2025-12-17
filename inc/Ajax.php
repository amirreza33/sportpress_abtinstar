<?php

add_action('wp_ajax_get_matches', 'ajax_get_matches');
add_action('wp_ajax_nopriv_get_matches', 'ajax_get_matches');

function ajax_get_matches()
{

    // گرفتن داده‌های ارسال شده
    $gender = $_POST['gender'] ?? '';
    $competition_type = $_POST['competition_type'] ?? '';
    $category = $_POST['category'] ?? '';
    $page_num = $_POST['page_num'] ?? 1;

    // instantiate کنترلر و فراخوانی تابع
    $controller = new \App\controller\matchesController();
    $result = $controller->get_matches([
        'gender' => $gender,
        'competition_type' => $competition_type,
        'category' => $category,
        'page_num' => $page_num
    ]);

    wp_send_json_success($result); // نتیجه رو به صورت JSON برمیگردونه
}

