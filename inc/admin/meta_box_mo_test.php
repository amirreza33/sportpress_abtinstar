<?php
// افزودن متاباکس به پست تایپ mo_test با استفاده از نقش‌های ذخیره شده در متای as_user_role کاربران
add_action('add_meta_boxes', function() {
    add_meta_box(
        'mo_test_roles_meta_box',
        'نقش‌های مرتبط با آزمون',
        'render_mo_test_roles_meta_box',
        'mo_test',
        'side',
        'default'
    );
});

function get_all_mo_user_roles() {
    global $wpdb;
    $meta_key = 'as_user_role';

    $results = $wpdb->get_col(
        $wpdb->prepare(
            "SELECT DISTINCT meta_value FROM {$wpdb->usermeta} WHERE meta_key = %s",
            $meta_key
        )
    );

    $all_roles = [];

    foreach ($results as $meta_value) {
        if (empty($meta_value)) {
            continue;
        }
        // فرض می‌کنیم رشته جدا شده با کاما است
        $roles = explode(',', $meta_value);
        $roles = array_map('trim', $roles);

        foreach ($roles as $r) {
            if ($r !== '') {
                $all_roles[$r] = true;
            }
        }
    }

    // حداقل دو نقش اصلی را اضافه کن اگر وجود ندارند
    if (!isset($all_roles['mo_test_manager'])) {
        $all_roles['mo_test_manager'] = true;
    }
    if (!isset($all_roles['mo_test_personal'])) {
        $all_roles['mo_test_personal'] = true;
    }

    return array_keys($all_roles);
}

function render_mo_test_roles_meta_box($post) {
    $user_roles = get_all_mo_user_roles();

    $saved_roles = get_post_meta($post->ID, 'associated_roles', true);
    if (!is_array($saved_roles)) {
        $saved_roles = [];
    }

    wp_nonce_field('save_mo_test_roles_meta', 'mo_test_roles_nonce');

    $display_names = [
        'mo_test_manager' => 'مدیر',
        'mo_test_personal' => 'کارمند',
    ];

    echo '<p>انتخاب یک یا چند نقش مرتبط با این آزمون:</p>';
    echo '<select name="associated_roles[]" multiple size="5" style="width:100%;">';

    foreach ($user_roles as $role) {
        $selected = in_array($role, $saved_roles) ? 'selected' : '';
        $display_name = isset($display_names[$role]) ? $display_names[$role] : $role;
        echo sprintf('<option value="%s" %s>%s</option>', esc_attr($role), $selected, esc_html($display_name));
    }

    echo '</select>';
}

add_action('save_post', function($post_id) {
    if (!isset($_POST['mo_test_roles_nonce']) || !wp_verify_nonce($_POST['mo_test_roles_nonce'], 'save_mo_test_roles_meta')) {
        return;
    }
    if (get_post_type($post_id) !== 'mo_test') {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    if (isset($_POST['associated_roles']) && is_array($_POST['associated_roles'])) {
        $roles = array_map('sanitize_text_field', $_POST['associated_roles']);
        update_post_meta($post_id, 'associated_roles', $roles);
    } else {
        delete_post_meta($post_id, 'associated_roles');
    }
});

