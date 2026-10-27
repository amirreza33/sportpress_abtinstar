<?php

// نمایش فیلد نام سازمان در صفحه ویرایش پروفایل کاربر
add_action('show_user_profile', 'add_organization_field_to_user_profile');
add_action('edit_user_profile', 'add_organization_field_to_user_profile');
function add_organization_field_to_user_profile($user) {
    ?>
    <h3>اطلاعات سازمان</h3>
    <table class="form-table">
        <tr>
            <th><label for="organization_name">نام سازمان</label></th>
            <td>
                <input type="text" name="organization_name" id="organization_name" value="<?php echo esc_attr(get_user_meta($user->ID, 'organization_name', true)); ?>" class="regular-text" />
                <p class="description">لطفاً نام سازمان خود را وارد کنید.</p>
            </td>
        </tr>
    </table>
    <?php
}

// ذخیره مقدار فیلد نام سازمان هنگام ذخیره پروفایل کاربر
add_action('personal_options_update', 'save_organization_field');
add_action('edit_user_profile_update', 'save_organization_field');
function save_organization_field($user_id) {
    if (!current_user_can('edit_user', $user_id)) {
        return false;
    }
    if (isset($_POST['organization_name'])) {
        update_user_meta($user_id, 'organization_name', sanitize_text_field($_POST['organization_name']));
    }
}


