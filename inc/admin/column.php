<?php
// افزودن ستون جدید به جدول کاربران
add_filter('manage_users_columns', 'add_mo_user_status_column');
function add_mo_user_status_column($columns) {
    $columns['mo_user_status'] = __('وضعیت کاربر', 'text_domain');
    return $columns;
}

// نمایش مقدار ستون وضعیت کاربر
add_action('manage_users_custom_column', 'show_mo_user_status_column_content', 10, 3);
function show_mo_user_status_column_content($value, $column_name, $user_id) {
    if ($column_name === 'mo_user_status') {
        $status = get_user_meta($user_id, 'mo_user_status', true);

        if (empty($status)) {
            // اطلاعات تکمیل نشده - پس زمینه زرد
            return '<span style="background-color: #ffeb3b; color: #000; padding: 4px 8px; border-radius: 4px; display: inline-block;">اطلاعات تکمیل نشده است</span>';
        } elseif ($status === 'reject') {
            // رد شده - پس زمینه قرمز
            return '<span style="background-color: #f44336; color: #fff; padding: 4px 8px; border-radius: 4px; display: inline-block;">رد شده است</span>';
        } elseif ($status === 'accept') {
            // تایید شده - پس زمینه سبز
            return '<span style="background-color: #4caf50; color: #fff; padding: 4px 8px; border-radius: 4px; display: inline-block;">تایید شده است</span>';
        } else {
            // وضعیت نامشخص یا دیگر مقادیر
            return '<span style="background-color: #9e9e9e; color: #fff; padding: 4px 8px; border-radius: 4px; display: inline-block;">نامشخص</span>';
        }
    }
    return $value;
}



// افزودن ستون‌های سفارشی به جدول پست تایپ mo_match
add_filter('manage_mo_match_posts_columns', function($columns) {
    // حذف ستون‌های پیشفرض که نمی‌خواهید
    // unset($columns['date']); // اگر می‌خواهید ستون تاریخ پیشفرض را حذف کنید

    // افزودن ستون‌های جدید
    $new_columns = [
        'title' => 'نام مسابقه',
        'mo_match_status' => 'وضعیت مسابقه',
        'competition_type' => 'رشته ورزشی',
        'competition_date' => 'تاریخ برگزاری',
        'competition_cost' => 'هزینه مسابقه',
        'head_referee' => 'سرداور',
        'participants_count' => 'تعداد شرکت کنندگان',
        'actions' => 'عملیات',
    ];

    return $new_columns;
});

// نمایش داده‌ها در ستون‌های سفارشی
add_action('manage_mo_match_posts_custom_column', function($column, $post_id) {
    switch ($column) {
        case 'mo_match_status':
            $status = get_post_meta($post_id, 'mo_match_status', true);
            if (!$status || $status === 'pending') {
                echo '<span style="background-color:yellow; padding:3px 6px; border-radius:3px;">در انتظار تایید</span>';
            } elseif ($status === 'reject') {
                echo '<span style="background-color:red; color:#fff; padding:3px 6px; border-radius:3px;">رد شده</span>';
            } elseif ($status === 'accept') {
                echo '<span style="background-color:green; color:#fff; padding:3px 6px; border-radius:3px;">تایید شده</span>';
            } else {
                echo esc_html($status);
            }
            break;

        case 'competition_type':
            $type = get_post_meta($post_id, 'competition_type', true);
            $types = \App\model\mo_match::$valid_types;
            echo isset($types[$type]) ? esc_html($types[$type]) : 'نامشخص';
            break;

        case 'competition_date':
            $date = get_post_meta($post_id, 'competition_date', true);
            echo esc_html($date ?: '-');
            break;

        case 'competition_cost':
            $cost = get_post_meta($post_id, 'competition_cost', true);
            echo esc_html($cost !== '' ? number_format(intval($cost)) . ' تومان' : '-');
            break;

        case 'head_referee':
            $referee_id = get_post_meta($post_id, 'head_referee_id', true);
            if ($referee_id) {
                $user = get_userdata($referee_id);
                if ($user) {
                    $name = trim($user->first_name . ' ' . $user->last_name);
                    if (!$name) {
                        $name = $user->display_name;
                    }
                    $edit_link = admin_url('user-edit.php?user_id=' . $referee_id);
                    echo '<a href="' . esc_url($edit_link) . '" target="_blank">' . esc_html($name) . '</a>';
                } else {
                    echo '-';
                }
            } else {
                echo '-';
            }
            break;

        case 'participants_count':
            $count = get_post_meta($post_id, 'participants_count', true);
            echo esc_html($count ?: '-');
            break;

        case 'actions':
            // دکمه‌های تایید و رد
            $nonce_accept = wp_create_nonce('mo_match_accept_' . $post_id);
            $nonce_reject = wp_create_nonce('mo_match_reject_' . $post_id);

            $accept_url = admin_url('edit.php?post_type=mo_match&mo_match_action=accept&post_id=' . $post_id . '&_wpnonce=' . $nonce_accept);
            $reject_url = admin_url('edit.php?post_type=mo_match&mo_match_action=reject&post_id=' . $post_id . '&_wpnonce=' . $nonce_reject);

            echo '<a href="' . esc_url($accept_url) . '" class="button button-primary" style="margin-right:5px;">تایید</a>';
            echo '<a href="' . esc_url($reject_url) . '" class="button button-secondary">رد</a>';
            break;
    }
}, 10, 2);

// امکان ویرایش رشته ورزشی مسابقه از صفحه ویرایش پست‌تاپ مسابقه
add_action('add_meta_boxes_mo_match', function () {
    add_meta_box(
        'mo_match_competition_type',
        'رشته ورزشی مسابقه',
        function ($post) {
            $current_type = get_post_meta($post->ID, 'competition_type', true);
            $valid_types  = \App\model\mo_match::$valid_types;

            wp_nonce_field('mo_match_competition_type_save', 'mo_match_competition_type_nonce');
            echo '<label for="mo_match_competition_type_select" class="screen-reader-text">رشته ورزشی مسابقه</label>';
            echo '<select id="mo_match_competition_type_select" name="mo_match_competition_type" style="width:100%;">';
            echo '<option value="">انتخاب رشته</option>';
            foreach ($valid_types as $type_key => $type_label) {
                printf(
                    '<option value="%s" %s>%s</option>',
                    esc_attr($type_key),
                    selected($current_type, $type_key, false),
                    esc_html($type_label)
                );
            }
            echo '</select>';
            echo '<p class="description">این مقدار همان رشته‌ای است که در فیلترها و نمایش مسابقه استفاده می‌شود.</p>';
        },
        'mo_match',
        'side',
        'high'
    );
});

add_action('save_post_mo_match', function ($post_id) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (wp_is_post_revision($post_id) || !current_user_can('edit_post', $post_id)) {
        return;
    }
    if (
        !isset($_POST['mo_match_competition_type_nonce']) ||
        !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['mo_match_competition_type_nonce'])), 'mo_match_competition_type_save')
    ) {
        return;
    }

    if (!isset($_POST['mo_match_competition_type'])) {
        return;
    }

    $competition_type = sanitize_key(wp_unslash($_POST['mo_match_competition_type']));
    $valid_types      = \App\model\mo_match::$valid_types;
    if ($competition_type === '') {
        delete_post_meta($post_id, 'competition_type');
    } elseif (array_key_exists($competition_type, $valid_types)) {
        update_post_meta($post_id, 'competition_type', $competition_type);
    }
});



// افزودن ستون‌های جدید به جدول ادمین پست تایپ mo_r_match_user
add_filter('manage_mo_r_match_user_posts_columns', function($columns) {
    // ستون‌های پیش‌فرض را نگه می‌داریم و ستون‌های جدید را اضافه می‌کنیم
    $new_columns = [];
    foreach ($columns as $key => $value) {
        $new_columns[$key] = $value;
        if ($key === 'title') { // بعد از ستون عنوان ستون‌های جدید اضافه شود
            $new_columns['match_name'] = 'نام مسابقه';
            $new_columns['price'] = 'قیمت';
            $new_columns['payment_status'] = 'وضعیت پرداخت';
            $new_columns['payment_gateway'] = 'درگاه پرداخت';
            $new_columns['org_verify'] = 'تایید برگزار کننده';
        }
    }
    return $new_columns;
});

// پر کردن داده‌های ستون‌های جدید
add_action('manage_mo_r_match_user_posts_custom_column', function($column, $post_id) {
    switch ($column) {

        case 'match_name':
            $match_id = get_post_meta($post_id, 'match_id', true);

            echo get_the_title($match_id) ;
            break;


        case 'price':
            $match_id = get_post_meta($post_id, 'match_id', true);
            $price = get_post_meta($match_id, 'competition_cost', true);
            echo $price ? number_format(intval($price)) . ' تومان' : 'نامشخص';
            break;

        case 'payment_status':
            $paid = get_post_meta($post_id, 'paid', true);
            echo ($paid == 1) ? '<span style="color:green;">پرداخت شده</span>' : '<span style="color:red;">پرداخت نشده</span>';
            break;

        case 'payment_gateway':
            $gateway = get_post_meta($post_id, 'payment_gateway', true);
            echo $gateway ? esc_html($gateway) : 'نامشخص';
            break;

        case 'org_verify':
            $verify = get_post_meta($post_id, 'mo_org_verify', true);
            // فرض می‌کنیم مقدار 1 یعنی تایید شده
            if ($verify == "accept") {
                echo '<span style="color:green;">تایید شده</span>';
            } elseif ($verify == "reject") {
                echo '<span style="color:red;">تایید نشده</span>';
            } else {
                echo 'نامشخص';
            }
            break;
    }
}, 10, 2);



add_action('manage_mo_game_posts_custom_column', function($column, $post_id) {
    $match_id = get_post_meta($post_id, 'match_id', true);
    $knockout_table_type = get_post_meta($match_id, 'knockout_table_type', true);
    switch ($column) {

        case "match_type" :
            $table_type = get_post_meta($post_id,"table_type",true) ;
            $label= "winner" ;
            if($table_type){
                $label = $table_type ;
            }
            echo  $knockout_table_type . " <br> " . $label ;
            break ;

        case 'match_name':

            echo get_the_title($match_id) ;
            break ;
        case 'player_1':
        case 'player_2':
            // 1. گرفتن match_id از متای پست بازی (mo_game)


            if (!$match_id) {
                echo 'نامشخص';
                break;
            }

            // 2. گرفتن نوع مسابقه از پست تایپ mo_match (با ID برابر match_id)
            $match_post = get_post($match_id);
            if (!$match_post || $match_post->post_type !== 'mo_match') {
                echo 'نامشخص';
                break;
            }
            $knockout_table_type = get_post_meta($match_id, 'knockout_table_type', true);

            // 3. گرفتن مقدار player_1 یا player_2 از متای پست بازی
            $player_meta_key = ($column === 'player_1') ? 'player_1' : 'player_2';
            $player_id = get_post_meta($post_id, $player_meta_key, true);

            if (!$player_id) {
                echo 'نامشخص';
                break;
            }

            // 4. اگر نوع مسابقه teamEvent بود، player_id یک ID پست تیم است
            if ($knockout_table_type === 'teamEvent') {
                $team_post = get_post($player_id);
                if ($team_post && $team_post->post_type === 'mo_team') {
                    echo esc_html(get_the_title($team_post));
                } else {
                    echo 'نامشخص';
                }
            } else {
                // غیر تیمی: player_id یک ID کاربر است
                $user_id = get_post_meta($player_id,"user_id",true) ;
                $user = get_user_by('ID', $user_id);
                if ($user) {
                    echo esc_html($user->display_name);
                } else {
                    echo 'نامشخص';
                }
            }
            break;

        case 'game_status':
            $status = get_post_meta($post_id, 'mo_game_status', true);

            if (!$status || !in_array($status, ['mo_start', 'mo_end'])) {
                echo '<span style="color:#856404; background:#fff3cd; padding:2px 6px; border-radius:3px; font-weight:bold;">در انتظار</span>';
            } elseif ($status === 'mo_start') {
                echo '<span style="color:#004085; background:#cce5ff; padding:2px 6px; border-radius:3px; font-weight:bold;">در حال بازی</span>';
            } elseif ($status === 'mo_end') {
                echo '<span style="color:#155724; background:#d4edda; padding:2px 6px; border-radius:3px; font-weight:bold;">پایان</span>';
            } else {
                echo esc_html($status);
            }
            break;

        case 'match_date':
            $date = get_post_meta($post_id, 'match_date', true);
            if ($date) {
                echo esc_html(date_i18n('Y/m/d H:i', strtotime($date)));
            } else {
                echo 'نامشخص';
            }
            break;

        case 'match_result':
            $score1 = get_post_meta($post_id, 'player_1_score', true);
            $score2 = get_post_meta($post_id, 'player_2_score', true);

            $score1 = is_numeric($score1) ? $score1 : '-';
            $score2 = is_numeric($score2) ? $score2 : '-';

            echo esc_html("{$score1} - {$score2}");
            break;


    }
}, 10, 2);
add_filter('manage_mo_game_posts_columns', function($columns) {
    // اگر می‌خواهید ستون تاریخ را حذف کنید، می‌توانید این خط را فعال کنید
    // unset($columns['date']);

    // افزودن ستون‌های جدید با کلیدهای مشخص (کلید => عنوان)
    $new_columns = [
        'match_name' => 'نام مسابقه',
        'match_type' => 'نوع مسابقه - جدول حذفی',
        'player_1' => 'بازیکن یک',
        'player_2' => 'بازیکن دو',
        'game_status' => 'وضعیت بازی',
        'match_date' => 'تاریخ برگزاری',
        'match_result' => 'نتیجه',
    ];

    // اضافه کردن ستون‌ها قبل از ستون تاریخ (یا در انتها)
    // اینجا ستون‌ها را قبل از ستون تاریخ اضافه می‌کنیم
    $columns = array_slice($columns, 0, -1, true) + $new_columns + array_slice($columns, -1, 1, true);

    return $columns;
});



