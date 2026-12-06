<?php
add_action('wp_ajax_save_score', [\App\controller\rfe_judge_game_board::class, 'ajax_save_score']);
add_action('wp_ajax_nopriv_save_score', [\App\controller\rfe_judge_game_board::class, 'ajax_save_score']);

// وضعیت فعلی Overlay نتیجه زنده را از دیتابیس دوباره می‌خواند.
// این endpoint برای اصلاح نتیجه فریم‌هایی است که بعداً ویرایش می‌شوند
// و لزوماً رویداد Pusher جدیدی برایشان ارسال نمی‌شود.
add_action('wp_ajax_get_live_score_state', 'get_live_score_state_ajax_callback');
add_action('wp_ajax_nopriv_get_live_score_state', 'get_live_score_state_ajax_callback');

// ذخیره کد iframe پخش برای هر بازی از صفحه مدیریت استریم.
add_action('wp_ajax_save_stream_iframe', 'save_stream_iframe_ajax_callback');

function save_stream_iframe_ajax_callback(): void {
    if (!is_user_logged_in()) {
        wp_send_json_error(['message' => 'برای ذخیره باید وارد حساب کاربری شوید.'], 403);
    }

    $roles = (array) wp_get_current_user()->roles;
    if (!current_user_can('manage_options') && !in_array('mo_Headmaster', $roles, true)) {
        wp_send_json_error(['message' => 'دسترسی ذخیره‌سازی پخش را ندارید.'], 403);
    }

    check_ajax_referer('save_stream_iframe', 'nonce');

    $game_id = absint($_POST['game_id'] ?? 0);
    if (!$game_id || get_post_type($game_id) !== 'mo_game') {
        wp_send_json_error(['message' => 'شناسه بازی معتبر نیست.'], 400);
    }

    $iframe_code = trim((string) wp_unslash($_POST['iframe_code'] ?? ''));
    $allowed_html = [
        'iframe' => [
            'src' => true, 'width' => true, 'height' => true, 'frameborder' => true,
            'allow' => true, 'allowfullscreen' => true, 'loading' => true,
            'referrerpolicy' => true, 'style' => true, 'title' => true,
        ],
    ];
    $iframe_code = wp_kses($iframe_code, $allowed_html);

    if ($iframe_code === '') {
        delete_post_meta($game_id, '_link_aparat');
    } else {
        update_post_meta($game_id, '_link_aparat', $iframe_code);
    }

    wp_send_json_success(['message' => 'کد پخش ذخیره شد.']);
}

function get_live_score_state_ajax_callback(): void {
    $game_id = absint($_GET['game_id'] ?? 0);

    if (!$game_id || get_post_type($game_id) !== 'mo_game') {
        wp_send_json_error(['message' => 'شناسه بازی معتبر نیست.'], 400);
    }

    $data = (new \App\controller\liveGame())->index($game_id);

    if (!$data) {
        wp_send_json_error(['message' => 'اطلاعات بازی یافت نشد.'], 404);
    }

    wp_send_json_success([
        'player_one' => [
            'id'          => (int) ($data['player_one']['player_id'] ?? 0),
            'frames_won'  => (int) ($data['player_one']['frames_won'] ?? 0),
            'score'       => (int) ($data['player_one']['current_score'] ?? 0),
        ],
        'player_two' => [
            'id'          => (int) ($data['player_two']['player_id'] ?? 0),
            'frames_won'  => (int) ($data['player_two']['frames_won'] ?? 0),
            'score'       => (int) ($data['player_two']['current_score'] ?? 0),
        ],
        'end_frame' => (int) ($data['end_frame'] ?? 0),
        'status'    => $data['status'] ?? '',
    ]);
}


add_filter('login_redirect', function($redirect_to, $request, $user) {

    if (is_a($user, 'WP_User')) {
        // گرفتن نقش‌های کاربر از وردپرس
        $roles = (array) $user->roles;
        if(in_array("administrator",$roles)){
            return admin_url() ;
        }
        return \AsInc\Helper::redirect(\AsInc\Helper::route("home"));

       /* if (in_array('mo_player', $roles)) {
            // ریدایرکت به روت home (آدرس را متناسب با سایت خود تغییر دهید)

        }
        if (in_array('mo_organizer', $roles)) {
            // ریدایرکت به روت home (آدرس را متناسب با سایت خود تغییر دهید)
            return \AsInc\Helper::redirect(\AsInc\Helper::route("home_organizer"));
        }
        if (in_array('mo_Headmaster', $roles)) {
            // ریدایرکت به روت home (آدرس را متناسب با سایت خود تغییر دهید)
            return \AsInc\Helper::redirect(\AsInc\Helper::route("home_Headmaster"));
        }
        if (in_array('mo_referee', $roles)) {
            // ریدایرکت به روت home (آدرس را متناسب با سایت خود تغییر دهید)
            return \AsInc\Helper::redirect(\AsInc\Helper::route("home_referee"));
        }*/
    }
    // ریدایرکت پیش‌فرض
    return $redirect_to;
}, 10, 3);

// صفحه‌ی سینگل‌مچ عمومی است. اگر افزونه‌ی Force Login روی سایت فعال باشد،
// فقط این مسیر را برای مسابقه‌ی منتشرشده از اجبار ورود مستثنا می‌کنیم.
// صفحات مدیریتی و مسیرهای ثبت/ویرایش نتیجه همچنان نیازمند ورود می‌مانند.
function abtinstar_is_public_single_match_request(): bool {
    $requestPath = trim(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '', '/');
    $isSingleMatch = $requestPath === 'single-match';
    $matchId = absint($_GET['match_id'] ?? 0);

    if (!$isSingleMatch || !$matchId) {
        return false;
    }

    $match = get_post($matchId);
    return $match instanceof \WP_Post
        && $match->post_type === 'mo_match'
        && $match->post_status === 'publish';
}

$abtinstar_public_single_match_bypass = function ($bypass) {
    if ($bypass) {
        return true;
    }

    return abtinstar_is_public_single_match_request();
};

// نام فیلتر در نسخه‌های مختلف افزونه‌های Force Login متفاوت است.
add_filter('wp_force_login_bypass', $abtinstar_public_single_match_bypass, 10);
add_filter('v_forcelogin_bypass', $abtinstar_public_single_match_bypass, 10);


add_action('wp_ajax_get_games', 'get_games_ajax_callback');
add_action('wp_ajax_nopriv_get_games', 'get_games_ajax_callback');  // اگر بخواید برای کاربران غیر لاگین هم کار کنه
function get_games_ajax_callback() {
    $match_id = intval($_GET['match_id']);  // یا می‌تونید از $_POST استفاده کنید
    $controller = new \App\controller\matchGamesController();
    $games = $controller->get_games_array($match_id);  // حالا پارامتر می‌گیره
    echo json_encode($games);  // برگردون داده‌ها به صورت JSON
    wp_die();  // همیشه در Ajax callback استفاده کنید
}

//get_game_frames
add_action('wp_ajax_get_game_frames', 'get_game_frames_ajax_callback');
add_action('wp_ajax_nopriv_get_game_frames', 'get_game_frames_ajax_callback');  // اگر بخواید برای کاربران غیر لاگین هم کار کنه
function get_game_frames_ajax_callback() {
    $game_id = intval($_GET['game_id'] ?? 0);  // استخراج game_id از URL
    $controller = new \App\controller\gameController();
    $result      = $controller->index($game_id);
    $data = $result['frames'] ?? [];
    $frameIDs = array_keys($data['player1']['frames'] ?? []);

    $response = [];
    $number = 1;

    foreach ($frameIDs as $id) {
        $response['frames'][] = [
            'number' => $number++,
            'p1_breaks' => $data['player1']['frames'][$id]['break50'],
            'p1_points' => $data['player1']['frames'][$id]['points'],
            'p2_points' => $data['player2']['frames'][$id]['points'],
            'p2_breaks' => $data['player2']['frames'][$id]['break50'],
        ];
    }
    // اضافه کردن final_scores به پاسخ
    $response['final_scores'] = [
        'player1_wins' => $result['final_scores']['player1_wins'] ?? 0,
        'player2_wins' => $result['final_scores']['player2_wins'] ?? 0,
    ];


    echo json_encode($response);  // برگردون داده‌ها به صورت JSON
    wp_die();  // همیشه در Ajax callback استفاده کنید
}
//
add_action('wp_ajax_get_player_games', 'get_player_games_ajax_callback');
add_action('wp_ajax_nopriv_get_player_games', 'get_player_games_ajax_callback');  // اگر بخواید برای کاربران غیر لاگین هم کار کنه

function get_player_games_ajax_callback() {
    $player_id = intval($_GET['player_id']);  // یا می‌تونید از $_POST استفاده کنید
    $controller = new \App\controller\playerSingleController();
    $games = $controller->index();  // حالا پارامتر می‌گیره
    echo json_encode($games);  // برگردون داده‌ها به صورت JSON
    wp_die();  // همیشه در Ajax callback استفاده کنید
}




function custom_redirect_login_page() {

    $login_page = \AsInc\Helper::route("login"); // آدرس صفحه لاگین سفارشی شما
    $register_page = \AsInc\Helper::route("register"); // آدرس صفحه ثبت‌نام سفارشی شما

    $current_url = (is_ssl() ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];

    // اگر کاربر به wp-login.php مراجعه کرد و قصد لاگین دارد
    if (strpos($current_url, 'wp-login.php') !== false) {

        // اگر درخواست ثبت‌نام است (action=register)
        if (isset($_GET['action']) && $_GET['action'] === 'register') {
            wp_redirect($register_page);
            exit;
        }
        // اگر درخواست لاگین است یا بدون action
        if (isset($_GET['action']) && $_GET['action'] === 'logout') {

            wp_redirect($login_page);
            exit;
        }

    }
}
//add_action('init', 'custom_redirect_login_page');

// جلوگیری از نمایش فرم ثبت‌نام پیش‌فرض وردپرس (در صورت فعال بودن)
add_filter('register_url', function($register_url) {
    return \AsInc\Helper::route("register");
});




add_filter('get_avatar', function($avatar, $id_or_email, $size, $default, $alt) {
    $user = false;
    if (is_numeric($id_or_email)) {
        $user_id = (int) $id_or_email;
        $user = get_user_by('id', $user_id);
    } elseif (is_object($id_or_email)) {
        if (!empty($id_or_email->user_id)) {
            $user = get_user_by('id', (int) $id_or_email->user_id);
        }
    } else {
        $user = get_user_by('email', $id_or_email);
    }
    if ($user && is_object($user)) {
        $avatar_url = get_user_meta($user->ID, 'avatar_url', true);
        if ($avatar_url) {
            $avatar = "<img alt='" . esc_attr($alt) . "' src='" . esc_url($avatar_url) . "' class='avatar avatar-{$size} photo' height='{$size}' width='{$size}' loading='lazy' />";
        }
    }
    return $avatar;
}, 10, 5);




add_action('admin_init', function() {
    if (!isset($_GET['post_type']) || $_GET['post_type'] !== 'mo_match') {
        return;
    }

    if (!isset($_GET['mo_match_action'], $_GET['post_id'], $_GET['_wpnonce'])) {
        return;
    }

    $post_id = intval($_GET['post_id']);
    $action = sanitize_text_field($_GET['mo_match_action']);
    $nonce = $_GET['_wpnonce'];
    $curreeent =  get_post_meta($post_id,"mo_match_status",true) ;
    if ($action === 'accept' && wp_verify_nonce($nonce, 'mo_match_accept_' . $post_id)) {

        if($curreeent == "start_match" || $curreeent == "end_match" ){
            wp_redirect(remove_query_arg(['mo_match_action', 'post_id', '_wpnonce']));
            exit();
        }
        update_post_meta($post_id, 'mo_match_status', 'accept');
        wp_redirect(remove_query_arg(['mo_match_action', 'post_id', '_wpnonce']));
        exit;
    }

    if ($action === 'reject' && wp_verify_nonce($nonce, 'mo_match_reject_' . $post_id)) {
        if($curreeent == "start_match" || $curreeent == "end_match" ){
            wp_redirect(remove_query_arg(['mo_match_action', 'post_id', '_wpnonce']));
            exit();
        }
        update_post_meta($post_id, 'mo_match_status', 'reject');
        wp_redirect(remove_query_arg(['mo_match_action', 'post_id', '_wpnonce']));
        exit;
    }
});




// هوک برای اضافه کردن منو در ادمین (در functions.php یا init)
add_action('admin_menu', function () {
    $controller = new \App\controller\registerPlayers(); // یا از router استفاده کنید
    add_menu_page(
        $controller->title,
        $controller->title,
        'manage_options', // capability
        'register-players-match',
        [$controller, 'index'], // callback
        'dashicons-groups', // icon
        30 // position
    );

    $controller = new \App\controller\registerPlayersWithExcel(); // یا از router استفاده کنید
    add_menu_page(
        $controller->title,
        $controller->title,
        'manage_options', // capability
        'register-users-with-excel',
        [$controller, 'index'], // callback
        'dashicons-groups', // icon
        30 // position
    );
});

// Enqueue Select2 فقط برای صفحه منو (global hook - بهبود یافته)
add_action('admin_enqueue_scripts', function($hook) {
    // چک دقیق صفحه منو (toplevel_page_ برای top-level menu)
    if (strpos($hook, 'register-players-match') !== false) { // شامل slug منو
        // Select2 JS از CDN
        wp_enqueue_script('select2', 'https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js', ['jquery'], '4.0.13', true);
        // Select2 CSS از CDN
        wp_enqueue_style('select2', 'https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css', [], '4.0.13');
        // RTL support اگر تم RTL است (inline style)
        if (is_rtl()) {
            wp_add_inline_style('select2', '
                .select2-container { direction: rtl; }
                .select2-container--default .select2-selection--single .select2-selection__rendered { text-align: right; }
                .select2-container--default .select2-selection--single .select2-selection__arrow { right: auto; left: 1px; }
            ');
        }
    }
});


// اگر از router استفاده می‌کنید (از Helper::route)، منو را به router متصل کنید:
// در router: if (isset($_GET['page']) && $_GET['page'] === 'register-players-match') { $controller->index(); }



// در فایل اصلی افزونه (مثل main.php)
add_action('init', 'register_ranking_shortcode');

function register_ranking_shortcode() {
    add_shortcode('ranking', 'handle_ranking_shortcode');
    add_shortcode('ranking_new', 'handle_ranking_shortcode_new');
}

function handle_ranking_shortcode($atts) {
    // تنظیم ورودی‌های پیش‌فرض
    $atts = shortcode_atts(array(
        'competition_type' => 'all',  // پیش‌فرض: all
        'max' => 10,                  // پیش‌فرض: 20
        'match_id' => 0,              // پیش‌فرض: 0
        'cssid' => 'rankingTable1',   // پیش‌فرض: rankingTable1
    ), $atts);

    // تبدیل ورودی‌ها به نوع مناسب (برای امنیت)
    $max = intval($atts['max']);  // به عدد صحیح تبدیل کن
    $match_id = intval($atts['match_id']);  // به عدد صحیح تبدیل کن
    $competition_type = sanitize_text_field($atts['competition_type']);  // تمیز کردن رشته
    $cssid = sanitize_text_field($atts['cssid']);  // تمیز کردن رشته

    // ایجاد instance از کلاس rankingModel
    $rankingModel = new \App\model\rankingModel();  // فرض بر اینکه namespace درست هست

    // فراخوانی متد display_ranking_bootstrap و برگردوندن خروجی
    return $rankingModel->display_ranking_bootstrap($max, $match_id, $competition_type, $cssid);
}


function handle_ranking_shortcode_new($atts) {
    $atts = shortcode_atts(array(
        'competition_type' => 'all',
        'max' => 10,
        'match_id' => 0,
        'cssid' => 'rankingTable2',
        'layout' => 'default',  // 🆕 default یا league
    ), $atts);

    $max = intval($atts['max']);
    $match_id = intval($atts['match_id']);
    $competition_type = sanitize_text_field($atts['competition_type']);
    $cssid = sanitize_text_field($atts['cssid']);
    $layout = sanitize_text_field($atts['layout']);

    $rankingModel = new \App\model\rankingModel();

    // 🆕 انتخاب متد بر اساس layout
    if ($layout === 'league') {
        return $rankingModel->display_ranking_league($max, $match_id, $competition_type, $cssid);
    }

    return $rankingModel->display_ranking_bootstrap_new($max, $match_id, $competition_type, $cssid);
}

add_action('pre_get_posts', 'custom_search_mo_game');

function custom_search_mo_game($query) {
    if (!is_admin() || !$query->is_main_query() || $query->get('post_type') !== 'mo_game') {
        return;
    }

    $search = $query->get('s');
    if (empty($search)) {
        return;
    }

    // پیدا کردن پست‌های mo_game که عنوان آنها مطابقت دارد
    $titleQuery = new WP_Query([
        'post_type' => 'mo_game',
        'posts_per_page' => -1,
        'fields' => 'ids',
        's' => $search,
    ]);
    $postIds = $titleQuery->posts;

    // پیدا کردن پست‌های mo_game بر اساس نام بازیکنان
    $userIds = get_users([
        'search' => '*' . esc_sql($search) . '*',
        'search_columns' => ['display_name'],
        'fields' => 'ID',
    ]);
    if (!empty($userIds)) {
        $matchUserQuery = new WP_Query([
            'post_type' => 'mo_r_match_user',
            'posts_per_page' => -1,
            'fields' => 'ids',
            'meta_query' => [
                [
                    'key' => 'user_id',
                    'value' => $userIds,
                    'compare' => 'IN',
                    'type' => 'NUMERIC',
                ],
            ],
        ]);
        $matchUserIds = $matchUserQuery->posts;
        if (!empty($matchUserIds)) {
            $playerQuery = new WP_Query([
                'post_type' => 'mo_game',
                'posts_per_page' => -1,
                'fields' => 'ids',
                'meta_query' => [
                    [
                        'relation' => 'OR',
                        [
                            'key' => 'player_1',
                            'value' => $matchUserIds,
                            'compare' => 'IN',
                            'type' => 'NUMERIC',
                        ],
                        [
                            'key' => 'player_2',
                            'value' => $matchUserIds,
                            'compare' => 'IN',
                            'type' => 'NUMERIC',
                        ],
                    ],
                ],
            ]);
            $postIds = array_merge($postIds, $playerQuery->posts);
        }
    }

    // پیدا کردن پست‌های mo_game بر اساس نام مسابقه
    $matchQuery = new WP_Query([
        'post_type' => 'mo_match',
        'posts_per_page' => -1,
        'fields' => 'ids',
        's' => $search,
    ]);
    $matchIds = $matchQuery->posts;
    if (!empty($matchIds)) {
        $matchGameQuery = new WP_Query([
            'post_type' => 'mo_game',
            'posts_per_page' => -1,
            'fields' => 'ids',
            'meta_query' => [
                [
                    'key' => 'match_id',
                    'value' => $matchIds,
                    'compare' => 'IN',
                    'type' => 'NUMERIC',
                ],
            ],
        ]);
        $postIds = array_merge($postIds, $matchGameQuery->posts);
    }

    // unique کردن
    $postIds = array_unique($postIds);

    if (!empty($postIds)) {
        $query->set('post__in', $postIds);
        $query->set('s', ''); // پاک کردن s تا تداخل نکند
    }



}





