<?php
// inc/admin/team-metaboxes.php

add_action('add_meta_boxes', function () {
    add_meta_box(
        'mo_team_extra_fields',
        'اطلاعات تکمیلی تیم',
        'mo_team_extra_fields_render',
        'mo_team',
        'normal',
        'high'
    );
});

function mo_team_extra_fields_render($post) {
    wp_nonce_field('mo_team_extra_fields_save', 'mo_team_extra_fields_nonce');

    $founded_date = get_post_meta($post->ID, 'founded_date', true);
    $province     = get_post_meta($post->ID, 'province', true);
    $board_name   = get_post_meta($post->ID, 'board_name', true);
    $instagram    = get_post_meta($post->ID, 'instagram', true);
    ?>
    <style>
        .mo-team-field { margin-bottom: 16px; }
        .mo-team-field label { display:block; font-weight:600; margin-bottom:6px; }
        .mo-team-field input { width:100%; max-width:420px; padding:6px 10px; }
    </style>

    <div class="mo-team-field">
        <label for="founded_date">تاریخ تاسیس</label>
        <input type="text" id="founded_date" name="founded_date"
               value="<?= esc_attr($founded_date) ?>"
               placeholder="مثلاً 2011-08-03 یا 1390/05/12" />
        <p class="description">تاریخ تاسیس تیم (همان‌طور که وارد شود نمایش داده می‌شود).</p>
    </div>

    <div class="mo-team-field">
        <label for="province">استان</label>
        <input type="text" id="province" name="province"
               value="<?= esc_attr($province) ?>"
               placeholder="مثلاً تهران" />
    </div>

    <div class="mo-team-field">
        <label for="board_name">نام هیئت</label>
        <input type="text" id="board_name" name="board_name"
               value="<?= esc_attr($board_name) ?>"
               placeholder="مثلاً هیئت بیلیارد استان تهران" />
    </div>

    <div class="mo-team-field">
        <label for="instagram">اینستاگرام</label>
        <input type="url" id="instagram" name="instagram"
               value="<?= esc_attr($instagram) ?>"
               placeholder="https://instagram.com/teamname" />
        <p class="description">آدرس کامل پروفایل اینستاگرام تیم.</p>
    </div>
    <?php
}

add_action('save_post_mo_team', function ($post_id) {
    if (!isset($_POST['mo_team_extra_fields_nonce']) ||
        !wp_verify_nonce($_POST['mo_team_extra_fields_nonce'], 'mo_team_extra_fields_save')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    if (isset($_POST['founded_date'])) {
        update_post_meta($post_id, 'founded_date', sanitize_text_field($_POST['founded_date']));
    }
    if (isset($_POST['province'])) {
        update_post_meta($post_id, 'province', sanitize_text_field($_POST['province']));
    }
    if (isset($_POST['board_name'])) {
        update_post_meta($post_id, 'board_name', sanitize_text_field($_POST['board_name']));
    }
    if (isset($_POST['instagram'])) {
        update_post_meta($post_id, 'instagram', esc_url_raw($_POST['instagram']));
    }
});