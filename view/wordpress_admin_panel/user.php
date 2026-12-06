<?php

/**
 * افزودن چک‌باکس «بازیکن ویژه» به فرم ویرایش کاربر
 */
add_action('show_user_profile', 'as_render_featured_player_checkbox');
add_action('edit_user_profile', 'as_render_featured_player_checkbox');

function as_render_featured_player_checkbox($user) {
    // فقط برای کاربرانی که نقش mo_player دارند نمایش بده (اختیاری)
    if (!in_array('mo_player', (array) $user->roles) && !current_user_can('manage_options')) {
        return;
    }

    $is_featured = get_user_meta($user->ID, 'is_featured_player', true);
    $featured_priority = get_user_meta($user->ID, 'featured_player_priority', true);
    ?>
    <h2>ویژگی‌های بازیکن</h2>
    <table class="form-table" role="presentation">
        <tr>
            <th scope="row">
                <label for="is_featured_player">بازیکن ویژه</label>
            </th>
            <td>
                <label for="is_featured_player">
                    <input type="checkbox"
                           name="is_featured_player"
                           id="is_featured_player"
                           value="1"
                        <?php checked($is_featured, '1'); ?> />
                    این بازیکن در لیست بازیکنان، اول نمایش داده شود
                </label>
            </td>
        </tr>
        <tr>
            <th scope="row">
                <label for="featured_player_priority">اولویت نمایش</label>
            </th>
            <td>
                <input
                    type="number"
                    name="featured_player_priority"
                    id="featured_player_priority"
                    value="<?php echo esc_attr($featured_priority); ?>"
                    min="1"
                    step="1"
                    class="small-text"
                />
                <p class="description">برای بازیکنان ویژه؛ عدد کمتر زودتر نمایش داده می‌شود. در صورت خالی بودن، بعد از بازیکنان دارای اولویت نمایش داده می‌شود.</p>
            </td>
        </tr>
    </table>
    <?php
}

/**
 * ذخیره‌ی مقدار چک‌باکس
 */
add_action('personal_options_update', 'as_save_featured_player_checkbox');
add_action('edit_user_profile_update', 'as_save_featured_player_checkbox');

function as_save_featured_player_checkbox($user_id) {
    if (!current_user_can('edit_user', $user_id)) {
        return;
    }

    $value = isset($_POST['is_featured_player']) ? '1' : '0';
    update_user_meta($user_id, 'is_featured_player', $value);

    $priority = isset($_POST['featured_player_priority'])
        ? absint($_POST['featured_player_priority'])
        : 0;

    if ($priority > 0) {
        update_user_meta($user_id, 'featured_player_priority', $priority);
    } else {
        delete_user_meta($user_id, 'featured_player_priority');
    }
}

// نمایش فیلدهای سفارشی در صفحه پروفایل کاربر (ویرایش توسط ادمین و خود کاربر)
function custom_show_extra_profile_fields($user) {
    global $wpdb;
    ?>
    <h2>اطلاعات تکمیلی کاربر</h2>
    <table class="form-table" x-data="{ videoType: '' ,imageType: '' }">

        <tr>
            <th><label for="user_mobile">موبایل</label></th>
            <td>
                <input type="text" name="user_mobile" id="user_mobile" value="<?php echo esc_attr(get_user_meta($user->ID, 'user_mobile', true)); ?>" class="regular-text" /><br />
                <span class="description">شماره موبایل کاربر</span>
            </td>
        </tr>
        <tr>
            <th><label for="national_code">کد ملی</label></th>
            <td>
                <input type="text" name="national_code" id="national_code" value="<?php echo esc_attr(get_user_meta($user->ID, 'national_code', true)); ?>" class="regular-text" /><br />
                <span class="description">کد ملی ۱۰ رقمی کاربر</span>
            </td>
        </tr>
        <tr>
            <th><label for="instagram">آدرس اینستاگرام</label></th>
            <td>
                <input type="url" name="instagram" id="instagram" value="<?php echo esc_attr(get_user_meta($user->ID, 'instagram', true)); ?>" class="regular-text" /><br />
                <span class="description">آدرس صفحه اینستاگرام کاربر</span>
            </td>
        </tr>
        <tr>
            <th><label for="club_name">نام باشگاه</label></th>
            <td>
                <input type="text" name="club_name" id="club_name" value="<?php echo esc_attr(get_user_meta($user->ID, 'club_name', true)); ?>" class="regular-text" /><br />
                <span class="description">نام باشگاه کاربر (اختیاری)</span>
            </td>
        </tr>
        <tr>
            <th><label for="board_name">نام هیئت</label></th>
            <td>
                <input type="text" name="board_name" id="board_name" value="<?php echo esc_attr(get_user_meta($user->ID, 'board_name', true)); ?>" class="regular-text" /><br />
                <span class="description">نام هیئت کاربر</span>
            </td>
        </tr>
        <tr>
            <th><label for="country">کشور</label></th>
            <td>
                <input type="text" name="country" id="country" value="<?php echo esc_attr(get_user_meta($user->ID, 'country', true)); ?>" class="regular-text" /><br />
                <span class="description">کشور کاربر</span>
            </td>
        </tr>
        <tr>
            <th><label for="province">استان</label></th>
            <td>
                <input type="text" name="province" id="province" value="<?php echo esc_attr(get_user_meta($user->ID, 'province', true)); ?>" class="regular-text" /><br />
                <span class="description">استان کاربر</span>
            </td>
        </tr>
        <tr>
            <th><label for="city">شهر</label></th>
            <td>
                <input type="text" name="city" id="city" value="<?php echo esc_attr(get_user_meta($user->ID, 'city', true)); ?>" class="regular-text" /><br />
                <span class="description">شهر کاربر</span>
            </td>
        </tr>
        <tr>
            <th><label for="nationality">ملیت</label></th>
            <td>
                <input type="text" name="nationality" id="nationality" value="<?php echo esc_attr(get_user_meta($user->ID, 'nationality', true)); ?>" class="regular-text" /><br />
                <span class="description">ملیت کاربر</span>
            </td>
        </tr>
        <?php
        $avatar_url = get_user_meta($user->ID, 'avatar_url', true);
        if ($avatar_url) {
            echo '<tr><th>تصویر پروفایل فعلی</th><td><img src="' . esc_url($avatar_url) . '" alt="تصویر پروفایل" style="max-width:150px;height:auto;border-radius:5px;"></td></tr>';
        }
        ?>
        <tr>
            <th><label for="avatar_url">آواتار (آدرس تصویر)</label></th>
            <td>
                <input type="url" name="avatar_url" id="avatar_url" value="<?php echo esc_attr(get_user_meta($user->ID, 'avatar_url', true)); ?>" class="regular-text" /><br />
                <span class="description">آدرس تصویر پروفایل کاربر</span>
            </td>
        </tr>

        <tr>
            <th>
                <label>افزودن ویدیو</label>
            </th>
        </tr>
        <tr>
            <th scope="row">نوع ویدیو</th>
            <td>
                <label>
                    <input type="radio" name="video_type" value="upload" @click="videoType = 'upload'">
                    آپلود مستقیم
                </label>
                &nbsp;&nbsp;
                <label>
                    <input type="radio" name="video_type" value="embed" @click="videoType = 'embed'">
                    Embed
                </label>
            </td>
        </tr>
        <tr x-show="videoType === 'embed'">
            <th scope="row">لینک ویدیوی Embed</th>
            <td>

                <?php
                $videos = (array) get_user_meta($user->ID, 'player_videos', true);
                ?>

                <div id="player-videos-wrapper">

                    <?php
                    foreach ($videos as $video):
                    ?>
                        <div class="player-video-item" style="margin-bottom:8px;display: flex;align-items: center;gap: 10px">
                            <input type="hidden"
                                   name="player_videos[]"
                                   value="<?php echo esc_attr($video); ?>"
                                   class="regular-text" />
                            <div class="" style="width: 200px">
                                <?= htmlspecialchars_decode($video); ?>
                            </div>

                            <button type="button"
                                    class="button remove-video btn-danger" style="width: 30px;height: 30px">−</button>
                        </div>
                    <?php endforeach; ?>

                </div>

                <button type="button"
                        class="button button-primary bg-blue-500"
                        id="add-player-video">
                    +
                </button>

                <p class="description">
                    لینک ویدیوی Embed
                </p>

            </td>
        </tr>
        <tr x-show="videoType === 'upload'" class="video-upload-field">
            <th scope="row">آپلود ویدیو</th>
            <td>
                <div id="player-videos-upload-wrapper">
                    <?php
                    // ۱. دریافت لیست نام فایل‌ها از متای کاربر
                    $video_files = get_user_meta($user->ID, 'direct_video_upload', true);

                    // ۲. آدرس پایه برای پوشه ویدیوها (URL)
                    $upload_dir_url = content_url( '/uploads/sportpress/' );

                    if (!empty($video_files) && is_array($video_files)) {
                        echo '<div class="user-videos-grid" style=" gap: 15px;">';

                        foreach ($video_files as $filename) {
                            $video_url = $upload_dir_url . $filename;
                            ?>
                                <div class="" style="display: flex;align-items: center;gap: 12px">
                                    <div class="video-item" style="">
                                        <video width="100%" controls style="border-radius: 8px; background: #000;">
                                            <source src="<?php echo esc_url($video_url); ?>" type="video/mp4">
                                            مرورگر شما از پخش ویدیو پشتیبانی نمی‌کند.
                                        </video>
                                    </div>
                                    <p style="display:none;font-size: 12px; text-align: center;"><?php echo esc_html($filename); ?></p>
                                    <input type="hidden" name="upload_dir_url[]" value="<?= $filename ?>">

                                        <button type="button"
                                                class="button remove-video btn-danger" style="">−</button>
                                </div>
                            <?php
                        }

                        echo '</div>';
                    } else {
                        echo '<p>هیچ ویدیویی برای این کاربر یافت نشد.</p>';
                    }
                    ?>
                </div>
                <button type="button"
                        class="button button-primary bg-blue-500"
                        id="add-player-upload-video">
                    +
                </button>

                <p class="description">
                    آپلود ویدیو
                </p>
            </td>
        </tr>

<!--        image-->

        <tr>
            <th>
                <label>افزودن تصویر</label>
            </th>
        </tr>
        <tr>
            <th scope="row">نوع تصویر</th>
            <td>
                <label>
                    <input type="radio" name="image_type" value="upload" @click="imageType = 'upload'">
                    آپلود مستقیم
                </label>
                &nbsp;&nbsp;
                <label>
                    <input type="radio" name="image_type" value="url" @click="imageType = 'url'">
                    نشانی (URL)
                </label>
            </td>
        </tr>
        <tr x-show="imageType === 'url'">
            <th scope="row">نشانی تصویر</th>
            <td>
                <?php
                $images_url = (array) get_user_meta($user->ID, 'player_images_url', true);
                ?>
                <div id="player-images-url-wrapper">
                    <?php foreach ($images_url as $img_url): ?>
                        <div class="player-image-item" style="margin-bottom:8px;display: flex;align-items: center;gap: 10px">
                            <input type="url"
                                   name="player_images_url[]"
                                   value="<?php echo esc_attr($img_url); ?>"
                                   class="regular-text" />
                            <div style="width: 200px">
                                <img src="<?php echo esc_url($img_url); ?>" style="max-width: 100%; max-height: 80px; border-radius: 4px;">
                            </div>
                            <button type="button"
                                    class="button remove-image-url btn-danger" style="width: 30px;height: 30px">−</button>
                        </div>
                    <?php endforeach; ?>
                </div>
                <button type="button"
                        class="button button-primary bg-blue-500"
                        id="add-player-image-url">
                    +
                </button>
                <p class="description">نشانی اینترنتی تصویر</p>
            </td>
        </tr>
        <tr x-show="imageType === 'upload'" class="image-upload-field">
            <th scope="row">آپلود تصویر</th>
            <td>
                <div id="player-images-upload-wrapper">
                    <?php
                    $image_files = get_user_meta($user->ID, 'direct_image_upload', true);
                    $upload_dir_url = content_url('/uploads/sportpress/');

                    if (!empty($image_files) && is_array($image_files)) {
                        foreach ($image_files as $filename) {
                            $image_url = $upload_dir_url . $filename;
                            ?>
                            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 8px;">
                                <div>
                                    <img src="<?php echo esc_url($image_url); ?>"
                                         style="max-width: 150px; max-height: 100px; border-radius: 8px;">
                                </div>
                                <input type="hidden" name="upload_image_dir[]" value="<?php echo esc_attr($filename); ?>">
                                <button type="button"
                                        class="button remove-image-upload btn-danger" style="width: 30px;height: 30px">−</button>
                            </div>
                            <?php
                        }
                    } else {
                        echo '<p>هیچ تصویری برای این کاربر یافت نشد.</p>';
                    }
                    ?>
                </div>
                <button type="button"
                        class="button button-primary bg-blue-500"
                        id="add-player-upload-image">
                    +
                </button>
                <p class="description">آپلود تصویر از دستگاه</p>
            </td>
        </tr>


        <!--        end image-->

        <tr>
            <th><label>نقش‌های اضافی (Multiple Roles)</label></th>
            <td>
                <?php
                // استخراج نقش‌های فعلی از wp_capabilities
                $capabilities = get_user_meta($user->ID, $wpdb->get_blog_prefix() . 'capabilities', true);
                $current_roles = [];
                if (is_array($capabilities)) {
                    $current_roles = array_keys(array_filter($capabilities, function($value) { return $value === true; }));
                }

                // لیست نقش‌های قابل ویرایش (از wp_roles)
                $editable_roles = get_editable_roles();
                if (!empty($editable_roles)) {
                    echo '<div style="margin-bottom: 10px;">';
                    foreach ($editable_roles as $role_key => $role_data) {
                        $role_name = translate_user_role($role_data['name']);
                        $checked = in_array($role_key, $current_roles) ? 'checked' : '';
                        echo '<label style="display: block; margin-bottom: 5px;">';
                        echo '<input type="checkbox" name="user_roles[]" value="' . esc_attr($role_key) . '" ' . $checked . '> ';
                        echo esc_html($role_name) . ' (' . esc_html($role_key) . ')';
                        echo '</label>';
                    }
                    echo '</div>';
                }
                ?>
                <p class="description">نقش‌های اضافی را انتخاب کنید (چند نقش مجاز است). نقش‌های انتخاب‌شده به نقش‌های فعلی اضافه می‌شوند.</p>
            </td>
        </tr>

        <tr>
            <th><label for="mo_user_status">وضعیت کاربر</label></th>
            <td>
                <?php
                $status = get_user_meta($user->ID, 'mo_user_status', true);
                ?>
                <input type="text" name="mo_user_status" id="mo_user_status" value="<?php echo esc_attr($status); ?>" class="regular-text" readonly />
                <p class="description">وضعیت تایید کاربر (accept, reject, pending)</p>
            </td>
        </tr>
        <tr>
            <th>عملیات تایید / رد</th>
            <td>
                <input type="hidden" name="custom_mo_user_status" id="custom_mo_user_status" value="" />
                <button type="submit" name="custom_mo_user_status" value="accept" class="button button-primary" id="btnAccept">تایید</button>
                <button type="submit" name="custom_mo_user_status" value="reject" class="button button-secondary" id="btnReject">رد</button>
            </td>
        </tr>
    </table>

    <script>
        (function(jQuery){
            jQuery('#btnAccept').on('click', function(){
                jQuery('#custom_mo_user_status').val('accept');
                // ارسال فرم
                jQuery('#your-profile').submit();
            });
            jQuery('#btnReject').on('click', function(){
                jQuery('#custom_mo_user_status').val('reject');
                // ارسال فرم
                jQuery('#your-profile').submit();
            });
        })(jQuery);

    </script>

    <script>
        // ========== مدیریت تصاویر URL ==========
        document.addEventListener('click', function(e) {
            if (e.target && e.target.id === 'add-player-image-url') {
                let wrapper = document.getElementById('player-images-url-wrapper');
                let newItem = document.createElement('div');
                newItem.className = 'player-image-item';
                newItem.style.cssText = 'margin-bottom:8px;display: flex;align-items: center;gap: 10px';
                newItem.innerHTML = `
            <input type="text"
                   name="player_images_url[]"
                   value=""
                   class="regular-text"
                   placeholder="https://example.com/image.jpg"
                   style="direction: ltr;" />
            <button type="button"
                    class="button remove-image-url btn-danger"
                    style="width: 30px;height: 30px">−</button>
        `;
                wrapper.appendChild(newItem);
            }
        });

        // حذف آیتم URL
        document.addEventListener('click', function(e) {
            if (e.target && e.target.classList.contains('remove-image-url')) {
                e.target.closest('.player-image-item').remove();
            }
        });

        // ========== مدیریت آپلود تصویر ==========
        document.addEventListener('click', function(e) {
            if (e.target && e.target.id === 'add-player-upload-image') {
                let wrapper = document.getElementById('player-images-upload-wrapper');
                let newItem = document.createElement('div');
                newItem.style.cssText = 'display: flex; align-items: center; gap: 12px; margin-bottom: 8px;';
                newItem.innerHTML = `
            <input type="file"
                   name="direct_image_upload[]"
                   accept="image/*"
                   class="image-upload-input" />
            <button type="button"
                    class="button remove-image-upload btn-danger"
                    style="width: 30px;height: 30px">−</button>
        `;
                wrapper.appendChild(newItem);
            }
        });

        // حذف آیتم آپلود
        document.addEventListener('click', function(e) {
            if (e.target && e.target.classList.contains('remove-image-upload')) {
                e.target.closest('div[style*="display: flex"]').remove();
            }
        });

        // نمایش پیش‌نمایش قبل از آپلود
        document.addEventListener('change', function(e) {
            if (e.target && e.target.classList.contains('image-upload-input')) {
                let file = e.target.files[0];
                if (file) {
                    let reader = new FileReader();
                    reader.onload = function(event) {
                        let preview = document.createElement('img');
                        preview.src = event.target.result;
                        preview.style.cssText = 'max-width: 150px; max-height: 100px; border-radius: 8px;';
                        let parent = e.target.closest('div[style*="display: flex"]');
                        let existingPreview = parent.querySelector('img');
                        if (existingPreview) {
                            existingPreview.src = event.target.result;
                        } else {
                            parent.insertBefore(preview, e.target);
                        }
                    };
                    reader.readAsDataURL(file);
                }
            }
        });

    </script>


    <?php
    add_action('admin_footer-user-edit.php', 'player_videos_js');
    add_action('admin_footer-profile.php', 'player_videos_js');

    add_action('admin_footer-user-edit.php', 'player_upload_videos_js');
    add_action('admin_footer-profile.php', 'player_upload_videos_js');

    function player_videos_js() {
        ?>
        <script>
            (function($){
                $('#your-profile').attr('enctype','multipart/form-data');
            })(jQuery);
            (function ($) {

                const maxVideos = 9;

                $('#add-player-video').on('click', function () {
                    const count = $('.player-video-item').length;

                    if (count >= maxVideos) {
                        alert('حداکثر 9 ویدیو مجاز است');
                        return;
                    }

                    $('#player-videos-wrapper').append(`
                    <div class="player-video-item" style="margin-bottom:8px;">
                        <input type="url"
                               name="player_videos[]"
                               class="regular-text" />
                        <button type="button"
                                class="button remove-video">−</button>
                    </div>
                `);
                });

                $(document).on('click', '.remove-video', function () {
                    $(this).parent().remove();
                });

            })(jQuery);
        </script>
        <?php
    }

    function player_upload_videos_js() {
        ?>
        <script>
            (function($){
                $('#your-profile').attr('enctype','multipart/form-data');
            })(jQuery);
            (function ($) {


                const maxVideos = 9;

                $('#add-player-upload-video').on('click', function () {
                    // const count = $('.player-video-upload-item').length;
                    const count = $('.player-video-item').length;

                    if (count >= maxVideos) {
                        alert('حداکثر 9 ویدیو مجاز است');
                        return;
                    }

                    $('#player-videos-upload-wrapper').append(`
                    <div class="player-video-item" style="margin-bottom:8px;">
                                                <input type="file" name="video_upload[]" class="regular-text">

                                                <button type="button"
                                                        class="button remove-video-upload btn-danger" style="">−</button>
                                            </div>

                `);
                });

                $(document).on('click', '.remove-video-upload', function () {
                    $(this).parent().remove();
                });

            })(jQuery);
        </script>
        <?php
    }

}



add_action('show_user_profile', 'custom_show_extra_profile_fields');
add_action('edit_user_profile', 'custom_show_extra_profile_fields');


function custom_save_extra_profile_fields($user_id)
{
    $_POST['role'] = null ;


    if (!current_user_can('edit_user', $user_id)) {
        return false;
    }

    // ذخیره فیلدهای meta سفارشی (غیر از نقش‌ها)
    update_user_meta($user_id, 'user_mobile', sanitize_text_field($_POST['user_mobile']));
    update_user_meta($user_id, 'national_code', sanitize_text_field($_POST['national_code']));
    update_user_meta($user_id, 'instagram', esc_url_raw($_POST['instagram']));
    update_user_meta($user_id, 'club_name', sanitize_text_field($_POST['club_name']));
    update_user_meta($user_id, 'board_name', sanitize_text_field($_POST['board_name']));
    update_user_meta($user_id, 'country', sanitize_text_field($_POST['country']));
    update_user_meta($user_id, 'province', sanitize_text_field($_POST['province']));
    update_user_meta($user_id, 'city', sanitize_text_field($_POST['city']));
    update_user_meta($user_id, 'nationality', sanitize_text_field($_POST['nationality']));
    update_user_meta($user_id, 'avatar_url', esc_url_raw($_POST['avatar_url']));
    update_user_meta($user_id, 'mo_last_update', time() );

    // ۱. دریافت فایل‌های موجود از دیتابیس
    $current_videos = (array) get_user_meta($user_id, 'direct_video_upload', true);

// ۲. مدیریت حذفیات (اگر کاربر فایلی را از لیست حذف کرده باشد)
    if (isset($_POST['upload_dir_url'])) {
        // ۱. حذف مقادیر خالی از آرایه ارسالی
        $_POST['upload_dir_url'] = array_filter($_POST['upload_dir_url'], function($value) {
            return !empty(trim($value)); // حذف فاصله‌های خالی و مقادیر تهی
        });
        error_log(print_r($_POST['upload_dir_url'],true));

        $remaining_videos = (array) $_POST['upload_dir_url']; // فایل‌هایی که کاربر نگه داشته
        $files_to_delete = array_diff($current_videos, $remaining_videos);

        $upload_dir_path = WP_CONTENT_DIR . '/uploads/sportpress/';

        foreach ($files_to_delete as $file_name) {
            $full_path = $upload_dir_path . $file_name;
            if (file_exists($full_path)) {
                unlink($full_path);
            }
        }
        // لیست فعلی را با لیست باقی‌مانده جایگزین می‌کنیم
        $current_videos = $remaining_videos;
    }

    if (isset($_FILES['video_upload']) && is_array($_FILES['video_upload'])) {

        $videos = $_FILES['video_upload'];

        $upload_dir_path = WP_CONTENT_DIR . '/uploads/sportpress/';

        // ۲. بررسی و ایجاد پوشه با استفاده از مسیر فیزیکی
        if (!file_exists($upload_dir_path)) {
            wp_mkdir_p($upload_dir_path);
        }

        foreach ($videos['name'] as $key => $filename) {
            // ۱. فیلتر کردن فایل‌های خالی در اینجا انجام می‌شود
            if (empty($filename) || $_FILES['video_upload']['error'][$key] === UPLOAD_ERR_NO_FILE) {
                continue; // این فایل خالی است، برو سراغ فایل بعدی
            }
            // محدودیت تعداد (حداکثر ۱۰ فایل)
            if ($key >= 9) break;

            $tmp_name = $videos['tmp_name'][$key];
            $error    = $videos['error'][$key];

            if ($error === UPLOAD_ERR_OK && !empty($tmp_name)) {
                $file_ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                $allowed_ext = ['mp4','mov','avi','mkv','webm'];

                if (in_array($file_ext, $allowed_ext)) {
                    $timestamp = round(microtime(true) * 1000);
                    $new_filename = 'video_' . $timestamp . '_' . uniqid() . '.' . $file_ext;

                    // استفاده از PATH برای ذخیره فایل
                    $destination = $upload_dir_path . $new_filename;

                    if (move_uploaded_file($tmp_name, $destination)) {
                        // ذخیره نام فایل یا URL کامل در آرایه برای دیتابیس
                        $current_videos[] = $new_filename;
                    }
                }
            }
        }
    }
    // ۱. حذف مقادیر خالی، null، false و رشته‌های حاوی فضای خالی
    $current_videos = array_filter($current_videos, function($value) {
        return !empty(trim($value));
    });
// ۲. بازسازی ایندکس‌ها (بسیار مهم برای اینکه آرایه در دیتابیس به صورت تمیز ذخیره شود)
    $current_videos = array_values($current_videos);
// ۳. حالا ذخیره در دیتابیس

    if (!empty($current_videos))
    {
        update_user_meta($user_id, 'direct_video_upload', $current_videos);
    }

    if (isset($_POST['player_videos']) && is_array($_POST['player_videos'])) {

        // ۱. پاک‌سازی URLها
        $videos =  $_POST['player_videos'];

        // ۲. حذف مقادیر خالی
        $videos = array_filter($videos, function($v) { return !empty($v); });

        // ۳. محدود کردن به حداکثر ۱۰ تا
        $videos = array_slice($videos, 0, 9);

        // ۴. ذخیره در user_meta
        if (!empty($videos)) {
            update_user_meta($user_id, 'player_videos', $videos);
        } else {
            delete_user_meta($user_id, 'player_videos'); // اگر هیچ URL واقعی نداشت، پاک کن
        }

    }



    // مدیریت نقش‌های اصلی وردپرس (wp_capabilities) برای پشتیبانی از چند نقش
    global $wpdb;

    if (isset($_POST['user_roles'])) {
        // گام 1: نقش‌های فعلی کاربر را از wp_capabilities بگیریم (آرایه serialized)
        $current_capabilities = get_user_meta($user_id, $wpdb->get_blog_prefix() . 'capabilities', true);
        if (!is_array($current_capabilities)) {
            $current_capabilities = []; // اگر آرایه نبود، آرایه خالی فرض کنیم
        }

        // استخراج نقش‌های فعلی از capabilities (کلیدهای آرایه که true هستند)
        $current_roles = array_keys(array_filter($current_capabilities, function($value) { return $value === true; }));

        // گام 2: پردازش $_POST['user_roles'] به آرایه نقش‌های پیشنهادی (حتی اگر تک مقدار باشد)
        $posted_roles = [];
        if (is_array($_POST['user_roles'])) {
            // اگر آرایه (مثل multiple select یا checkbox)
            foreach ($_POST['user_roles'] as $role) {
                $sanitized_role = sanitize_text_field($role);
                if (!empty($sanitized_role) && !in_array($sanitized_role, $posted_roles)) {
                    $posted_roles[] = $sanitized_role; // بدون duplicate
                }
            }
        } else {
            // اگر تک مقدار (string)
            $sanitized_role = sanitize_text_field($_POST['user_roles']);
            if (!empty($sanitized_role)) {
                $posted_roles[] = $sanitized_role;
            }
        }

        // گام 3: همیشه overwrite کامل (حذف شرط قبلی برای اجازه پاک کردن همه نقش‌ها)
        // ابتدا همه نقش‌ها را پاک کن (آرایه خالی شروع)
        $new_capabilities = []; // پاک کردن کامل همه نقش‌های قبلی

        // سپس فقط نقش‌های انتخاب‌شده (posted) را تخصیص بده (true کن)
        foreach ($posted_roles as $role) {
            $new_capabilities[$role] = true; // فقط postedها true (بقیه غایب = حذف)
        }

        // ذخیره capabilities جدید (وردپرس serialized ذخیره می‌کند) - overwrite کامل
        // اگر posted خالی، $new_capabilities خالی می‌شود (همه نقش‌ها پاک)
        update_user_meta($user_id, $wpdb->get_blog_prefix() . 'capabilities', $new_capabilities);
    }


    // هیچ فراخوانی wp_update_user یا توابع هسته برای نقش انجام نمی‌شود - فقط کد سفارشی در این اکشن‌ها


    // بررسی و ذخیره وضعیت تایید یا رد (meta سفارشی)
    if (isset($_POST['custom_mo_user_status']) && in_array($_POST['custom_mo_user_status'], ['accept', 'reject'])) {
        update_user_meta($user_id, 'mo_user_status', $_POST['custom_mo_user_status']);
    }


    //    image
    if (isset($_POST['player_images_url'])) {
        update_user_meta($user_id, 'player_images_url', array_filter($_POST['player_images_url']));
    }

    // ذخیره تصاویر آپلودی
    if (!empty($_FILES['direct_image_upload']['name'][0])) {
        $uploaded = [];
        foreach ($_FILES['direct_image_upload']['name'] as $key => $name) {
            if ($_FILES['direct_image_upload']['error'][$key] === UPLOAD_ERR_OK) {
                $tmp_name = $_FILES['direct_image_upload']['tmp_name'][$key];
                $filename = time() . '_' . sanitize_file_name($name);
                $upload_dir = WP_CONTENT_DIR . '/uploads/sportpress/';
                if (!file_exists($upload_dir)) {
                    wp_mkdir_p($upload_dir);
                }
                if (move_uploaded_file($tmp_name, $upload_dir . $filename)) {
                    $uploaded[] = $filename;
                }
            }
        }
        if (!empty($uploaded)) {
            $existing = get_user_meta($user_id, 'direct_image_upload', true) ?: [];
            update_user_meta($user_id, 'direct_image_upload', array_merge($existing, $uploaded));
        }
    }

}

add_action('personal_options_update', 'custom_save_extra_profile_fields',100);
add_action('edit_user_profile_update', 'custom_save_extra_profile_fields',100);


function sort_users_by_mo_last_update( $query ) {
    $user_admin_time_meta = get_user_meta(1,"mo_last_update",true) ;
    if(!$user_admin_time_meta){

        update_user_meta(1,'mo_last_update',time()) ;
    }
    // فقط در صفحه مدیریت کاربران و در کوئری اصلی اجرا شود
    if ( is_admin()  && $GLOBALS['pagenow'] === 'users.php' ) {
        // مرتب‌سازی بر اساس متای mo_last_update به صورت عددی و نزولی
        $query->set( 'meta_key', 'mo_last_update' );
        $query->set( 'orderby', 'meta_value_num' );
        $query->set( 'order', 'DESC' );
    }


}
add_action( 'pre_get_users', 'sort_users_by_mo_last_update' );

add_action('user_register', 'set_custom_post_meta_after_user_register', 10, 1);
function set_custom_post_meta_after_user_register($user_id) {

    $meta_key = 'mo_last_update';
    $meta_value = time();
    // ذخیره متا برای کاربر (اصلاح کامنت: این update_user_meta است، نه post)
    update_user_meta($user_id, $meta_key, $meta_value);
}
function enqueue_alpine_js() {
    wp_enqueue_script('alpine-js', AS_DIR_VIEW_URL . 'assets/js/alpine.min.js', [], null, true);
}
add_action('admin_enqueue_scripts', 'enqueue_alpine_js');

?>

