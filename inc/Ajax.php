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

add_action('wp_ajax_get_news_ajax', 'get_news_ajax');
add_action('wp_ajax_nopriv_get_news_ajax', 'get_news_ajax');

function get_news_ajax()
{
    $category = $_POST['category'] ?? 'all';
    $page_num = $_POST['page_num'] ?? 1;

    $controller = new \App\controller\newsController();
    $result = $controller->get_news_paginated($category,$page_num);

    wp_send_json_success($result); // نتیجه رو به صورت JSON برمیگردونه
}

add_action('wp_ajax_get_players_ajax', 'get_players_ajax');
add_action('wp_ajax_nopriv_get_players_ajax', 'get_players_ajax');

function get_players_ajax()
{
    $controller = new \App\controller\playersListController();
    $result = $controller->index();
    wp_send_json_success($result); // نتیجه رو به صورت JSON برمیگردونه
}


add_action('wp_ajax_get_player_single_ajax', 'get_player_single_ajax');
add_action('wp_ajax_nopriv_get_player_single_ajax', 'get_player_single_ajax');

function get_player_single_ajax()
{

    $controller = new \App\controller\playerSingleController();
    $result = $controller->indexForJS();

    wp_send_json_success($result); // نتیجه رو به صورت JSON برمیگردونه
}

add_action('wp_ajax_get_games_for_slider_ajax', 'get_games_for_slider_ajax');
add_action('wp_ajax_nopriv_get_games_for_slider_ajax', 'get_games_for_slider_ajax');

function get_games_for_slider_ajax()
{
    $page_num = isset($_POST['page_num']) ? intval($_POST['page_num']) : 1;

    $controller = new \App\controller\matchGamesController();
    $result = $controller->getUpcomingGamesJS(get_option('future_days', 3),$page_num);

    wp_send_json_success($result); // نتیجه رو به صورت JSON برمیگردونه
}


add_action('wp_ajax_get_videos_for_slider_ajax', 'get_videos_for_slider_ajax');
add_action('wp_ajax_nopriv_get_videos_for_slider_ajax', 'get_videos_for_slider_ajax');

function get_videos_for_slider_ajax()
{
    $page_num = isset($_POST['page_num']) ? intval($_POST['page_num']) : 1;

    $controller = new \App\controller\videosController();
    $result = $controller->indexJS($page_num);

    wp_send_json_success($result); // نتیجه رو به صورت JSON برمیگردونه
}

add_action('wp_ajax_get_products_for_slider_ajax', 'get_products_for_slider_ajax');
add_action('wp_ajax_nopriv_get_products_for_slider_ajax', 'get_products_for_slider_ajax');

function get_products_for_slider_ajax()
{
    $page_num = isset($_POST['page_num']) ? intval($_POST['page_num']) : 1;

    $controller = new \App\controller\ProductController();
    $result = $controller->indexJSHome($page_num,true);

    wp_send_json_success($result); // نتیجه رو به صورت JSON برمیگردونه
}

add_action('wp_ajax_get_rankings_ajax', 'get_rankings_ajax');
add_action('wp_ajax_nopriv_get_rankings_ajax', 'get_rankings_ajax');

function get_rankings_ajax()
{
    $gender = isset($_POST['gender']) ? $_POST['gender'] : 'male';
    $count = isset($_POST['count']) ? intval($_POST['count']) : 8;

    $is_home = $_POST['is_home'] ?? false;

    $controller = new \App\controller\rankingController();
    $result['manual_ranking'] = $controller->get_manual_ranking_all($gender,$count,$is_home);
    $result['manual_ranking_u21'] = $controller->get_manual_ranking_all_u21($gender,$count,$is_home);

    $result['ranking_db'] = $controller->ranking_db_all($count,$gender,$is_home);

    wp_send_json_success($result); // نتیجه رو به صورت JSON برمیگردونه
}

add_action('wp_ajax_get_rankings_site_ajax', 'get_rankings_site_ajax');
add_action('wp_ajax_nopriv_get_rankings_site_ajax', 'get_rankings_site_ajax');

function get_products_ajax()
{
    $page_num = isset($_POST['page_num']) ? intval($_POST['page_num']) : 1;

    $controller = new \App\controller\ProductController();

    $result = $controller->indexJS($page_num);

    wp_send_json_success($result); // نتیجه رو به صورت JSON برمیگردونه
}

add_action('wp_ajax_get_products_ajax', 'get_products_ajax');
add_action('wp_ajax_nopriv_get_products_ajax', 'get_products_ajax');


function reset_shot_clock_ajax()
{
    $frame_id = isset($_POST['frame_id']) ? intval($_POST['frame_id']) : 0;
    $controller = new \App\controller\rfe_judge_game_board();

    $result = $controller->reset_shot_clock($frame_id);

    wp_send_json_success($result); // نتیجه رو به صورت JSON برمیگردونه
}

add_action('wp_ajax_reset_shot_clock_ajax', 'reset_shot_clock_ajax');
add_action('wp_ajax_nopriv_reset_shot_clock_ajax', 'reset_shot_clock_ajax');


function mo_get_team_lineup()
{
    $team_id = isset($_POST['team_id']) ? intval($_POST['team_id']) : 0;
    $controller = new \App\controller\TeamController();

    $result = $controller->get_team_matches_with_players($team_id);

    wp_send_json_success($result); // نتیجه رو به صورت JSON برمیگردونه
}

add_action('wp_ajax_mo_get_team_lineup', 'mo_get_team_lineup');
add_action('wp_ajax_nopriv_mo_get_team_lineup', 'mo_get_team_lineup');



// 🆕 AJAX صفحه‌بندی تاریخچه مسابقات
add_action('wp_ajax_get_player_games_page', 'as_get_player_games_page');
add_action('wp_ajax_nopriv_get_player_games_page', 'as_get_player_games_page');

function as_get_player_games_page() {
    $player_id = intval($_GET['player_id'] ?? 0);
    $page      = max(1, intval($_GET['page'] ?? 1));
    $per_page  = 20;

    if ($player_id <= 0) {
        wp_send_json_error(['message' => 'player_id نامعتبر']);
    }

    $controller = new \App\controller\playerSingleController();
    $data       = $controller->get_player_games_paginated($player_id, $per_page, ($page - 1) * $per_page);

    // ردیف‌های HTML
    ob_start();
    if (!empty($data['games'])) {
        foreach ($data['games'] as $game) {
            $color = match ($game['result']) {
                'برد'   => '[#26D266]',
                'باخت'  => '[#CA0000]',
                default => '[#00BCD4]',
            };
            ?>
            <tr class="!border-[#CA0000] !border-1">
                <th class="!text-white !text-[12px] md:!text-[13px] lg:!text-[15px] xl:!text-[17px] !py-8 !font-bold"><?= esc_html($game['time']) ?></th>
                <th class="!text-white !text-[12px] md:!text-[15px] !font-bold"><?= esc_html($game['match_name']) ?></th>
                <th class="!text-white !text-[12px] md:!text-[13px] lg:!text-[15px] xl:!text-[17px] !font-bold"><?= esc_html($game['rival'] ?? '') ?></th>
                <th class="!text-white !text-[12px] md:!text-[13px] lg:!text-[15px] xl:!text-[17px] !font-bold"><?= esc_html($game['competition_type']) ?></th>
                <th class="!text-<?= $color ?> !text-[12px] md:!text-[13px] lg:!text-[15px] xl:!text-[17px] !font-bold"><?= $game['final_scores'] ? (int) $game['final_scores']['player1_wins'] : 0 ?>-<?= $game['final_scores'] ? (int) $game['final_scores']['player2_wins'] : 0 ?></th>
                <th class="!text-white !text-[12px] md:!text-[15px] !font-bold"><div class="!bg-<?= $color ?> md:!w-[90px] md:!h-[46px] !w-[60px] !h-[35px] rounded-[44px] flex justify-center items-center mx-auto"><?= esc_html($game['result']) ?></div></th>
            </tr>
            <?php
        }
    } else {
        echo '<tr><td colspan="6" class="!text-white !text-center !py-10">بازی‌ای برای نمایش وجود ندارد.</td></tr>';
    }
    $rows_html = ob_get_clean();

    // صفحه‌بندی
    ob_start();
    $controller->render_pagination_html($page, $data['total_pages']);
    $pagination_html = ob_get_clean();

    wp_send_json_success([
        'rows_html'       => $rows_html,
        'pagination_html' => $pagination_html,
        'page'            => $page,
        'total_pages'     => $data['total_pages'],
        'total'           => $data['total'],
    ]);
}
