<?php
// افزودن متاباکس سفارشی به پست تایپ mo_question
function mo_add_meta_boxes() {
    add_meta_box(
        'mo_fields_meta_box',
        'فیلدهای آزمون و بخش آزمون',
        'mo_render_meta_box',
        'mo_question',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'mo_add_meta_boxes');

// نمایش فیلدها در متاباکس
function mo_render_meta_box($post) {


    // گرفتن مقدار ذخیره شده
    $selected_part = get_post_meta($post->ID, 'mo_selected_part', true);
    $selected_index = get_post_meta($post->ID, 'mo_selected_index', true);
    $lie_detector = get_post_meta($post->ID, 'mo_question_lie_detector', true);
    $lie_detector_index = get_post_meta($post->ID, 'mo_lie_detector_index', true);
    $lie_detector_question_number = get_post_meta($post->ID, 'mo_lie_detector_question_number', true);
    $lie_detector_question_number = $lie_detector_question_number != false ? $lie_detector_question_number : 1000 ;

    // گرفتن همه دسته‌های اصلی (mo_test_part) که والد ندارند (دسته مادر)
    $parent_parts = get_terms([
        'taxonomy' => 'mo_test_part',
        'hide_empty' => false,
        'parent' => 0,
    ]);

    // گرفتن زیر دسته‌های دسته انتخاب شده (برای شاخص‌ها)
    $child_indices = [];
    if ($selected_part) {
        $child_indices = get_terms([
            'taxonomy' => 'mo_test_part',
            'hide_empty' => false,
            'parent' => intval($selected_part),
        ]);
    }




    // مقدار ذخیره شده فیلد آزمون
    $mo_selected_test = get_post_meta($post->ID, 'mo_selected_test', true);
    // مقدار ذخیره شده فیلد بخش آزمون
    $mo_selected_part = get_post_meta($post->ID, 'mo_selected_part', true);
    // مقدار ذخیره شده فیلد شماره سوال
    $mo_question_priority = get_post_meta($post->ID, 'mo_question_priority', true);
    // مقدار ذخیره شده فیلد سوال باز یا بسته
    $mo_question_open = get_post_meta($post->ID, 'mo_question_open', true);
    // مقدار ذخیره شده فیلد دروغ سنج
    $mo_question_lie_detector = get_post_meta($post->ID, 'mo_question_lie_detector', true);

    // دریافت همه پست‌های آزمون (mo_test) برای فیلد اول
    $mo_tests = get_posts([
        'post_type' => 'mo_test',
        'numberposts' => -1,
        'orderby' => 'title',
        'order' => 'ASC',
    ]);




    ?>
    <label for="mo_selected_test">آزمون:</label>
    <select name="mo_selected_test" id="mo_selected_test" required>
        <option value="">انتخاب کنید</option>
        <?php foreach ($mo_tests as $test): ?>
            <option value="<?php echo esc_attr($test->ID); ?>" <?php selected($mo_selected_test, $test->ID); ?>>
                <?php echo esc_html($test->post_title); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <br><br>

    <label for="mo_selected_part">بخش (دسته اصلی):</label>
    <select name="mo_selected_part" id="mo_selected_part" required>
        <option value="">انتخاب کنید</option>
        <?php foreach ($parent_parts as $part): ?>
            <option value="<?php echo esc_attr($part->term_id); ?>" <?php selected($selected_part, $part->term_id); ?>>
                <?php echo esc_html($part->name); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <br><br>

    <label for="mo_selected_index">شاخص (زیر دسته):</label>
    <select name="mo_selected_index" id="mo_selected_index" <?php echo $lie_detector === '1' ? 'required' : ''; ?>>
        <option value="">ابتدا بخش را انتخاب کنید</option>
        <?php foreach ($child_indices as $index): ?>
            <option value="<?php echo esc_attr($index->term_id); ?>" <?php selected($selected_index, $index->term_id); ?>>
                <?php echo esc_html($index->name); ?>
            </option>
        <?php endforeach; ?>
    </select>


    <br><br>



    <label for="mo_question_priority">شماره سوال:</label>
    <input type="number" name="mo_question_priority" id="mo_question_priority" value="<?php echo esc_attr($mo_question_priority); ?>" min="1" required />
    <p>شماره سوال باید عدد صحیح بزرگتر از صفر باشد و تکراری نباشد.</p>

    <br><br>

    <label>سوال بسته یا باز:</label><br>
    <label>
        <input type="radio" name="mo_question_open" value="1" <?php checked($mo_question_open, '1'); ?> required> باز
    </label>
    <label>
        <input type="radio" name="mo_question_open" value="0" <?php checked($mo_question_open, '0'); ?> required> بسته
    </label>

    <br><br>


    <label>دروغ‌سنج:</label>
    <input type="radio" name="mo_question_lie_detector" value="1" <?php checked($lie_detector, '1'); ?>> بله
    <input type="radio" name="mo_question_lie_detector" value="0" <?php checked($lie_detector, '0'); ?>> خیر

    <br><br>

    <!-- بخش شاخص صداقت و شماره سوال -->
    <div id="lie-detector-index-wrap" style="display: none;">
        <label for="mo_lie_detector_index">شاخص صداقت (ویژه دروغ‌سنج):</label>
        <select name="mo_lie_detector_index" id="mo_lie_detector_index">
            <option value="">ابتدا بخش را انتخاب کنید</option>
            <?php foreach ($child_indices as $ldi): ?>
                <option value="<?php echo esc_attr($ldi->term_id); ?>" <?php selected($lie_detector_index, $ldi->term_id); ?>>
                    <?php echo esc_html($ldi->name); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <br><br>

        <label for="mo_lie_detector_question_number">شماره سوال دروغ‌سنج مرتبط:</label>
        <input type="number" name="mo_lie_detector_question_number" id="mo_lie_detector_question_number" min="1" value="<?php echo esc_attr($lie_detector_question_number); ?>" placeholder="شماره سوال را وارد کنید">
        <p>شماره سوالی که این دروغ‌سنج صداقت آن را می‌سنجد.</p>
    </div>

    <script type="text/javascript">
        jQuery(document).ready(function($){
            function toggleLieDetectorIndex() {
                var lieDetector = $('input[name="mo_question_lie_detector"]:checked').val();
                if(lieDetector === '1') {
                    $('#lie-detector-index-wrap').show();
                } else {
                    $('#lie-detector-index-wrap').hide();
                }
            }
            toggleLieDetectorIndex();

            $('input[name="mo_question_lie_detector"]').on('change', toggleLieDetectorIndex);

            // بارگذاری دینامیک شاخص‌ها بر اساس انتخاب بخش
            $('#mo_selected_part').on('change', function(){
                var parent_id = $(this).val();

                // پاک کردن گزینه‌های شاخص‌ها
                $('#mo_selected_index').html('<option value="">در حال بارگذاری...</option>');
                $('#mo_lie_detector_index').html('<option value="">در حال بارگذاری...</option>');

                if(parent_id === '') {
                    $('#mo_selected_index').html('<option value="">ابتدا بخش را انتخاب کنید</option>');
                    $('#mo_lie_detector_index').html('<option value="">ابتدا بخش را انتخاب کنید</option>');
                    return;
                }

                // درخواست ajax برای گرفتن زیر دسته‌ها
                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    data: {
                        action: 'get_child_terms',
                        parent: parent_id,
                        taxonomy: 'mo_test_part'
                    },
                    success: function(response){
                        var options = '<option value="">انتخاب کنید</option>';
                        if(response.success) {
                            $.each(response.data, function(i, term){
                                options += '<option value="'+term.term_id+'">'+term.name+'</option>';
                            });
                        }
                        $('#mo_selected_index').html(options);
                        $('#mo_lie_detector_index').html(options);
                    }
                });
            });
        });
    </script>
    <p>سوالات باز نمی‌توانند دروغ‌سنج باشند.</p>

    <br><br>

    <h4>پاسخ‌ها</h4>
    <?php for ($i = 1; $i <= 5; $i++): ?>
        <label for="mo_answer_text_<?php echo $i; ?>">پاسخ <?php echo $i; ?>:</label>
        <input type="text" name="mo_answer_text_<?php echo $i; ?>" id="mo_answer_text_<?php echo $i; ?>" value="<?php echo esc_attr(get_post_meta($post->ID, 'mo_answer_text_' . $i, true)); ?>"  />

        <label for="mo_answer_score_<?php echo $i; ?>">نمره:</label>
        <input type="number" name="mo_answer_score_<?php echo $i; ?>" id="mo_answer_score_<?php echo $i; ?>" value="<?php echo esc_attr(get_post_meta($post->ID, 'mo_answer_score_' . $i, true)); ?>" min="0"  />

        <br><br>
    <?php endfor; ?>

    <script type="text/javascript">
        jQuery(document).ready(function($){
            // وقتی مقدار آزمون تغییر کرد، فرم بخش آزمون آپدیت شود
            $('#mo_selected_test').on('change', function(){
                var testId = $(this).val();

                // در صورت خالی بودن انتخاب، گزینه پیشفرض نمایش داده شود
                if (testId === '') {
                    $('#mo_selected_part').html('<option value="">ابتدا یک آزمون انتخاب کنید</option>');
                    return;
                }

                // درخواست ajax برای دریافت ترم‌های مرتبط با آزمون انتخاب شده
                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    data: {
                        action: 'mo_get_test_parts',
                        test_id: testId,
                    },
                    success: function(response){
                        if(response) {
                            $('#mo_selected_part').html(response);
                        } else {
                            $('#mo_selected_part').html('<option value="">بخشی برای این آزمون یافت نشد</option>');
                        }
                    },
                    error: function(){
                        $('#mo_selected_part').html('<option value="">خطا در دریافت بخش‌ها</option>');
                    }
                });
            });

            // محدود کردن گزینه دروغ سنج بر اساس سوال باز یا بسته بودن
            function toggleLieDetector() {
                if ($('input[name="mo_question_open"]:checked').val() == '1') {
                    // اگر باز است، گزینه دروغ سنج غیر فعال و مقدارش صفر شود
                    $('input[name="mo_question_lie_detector"][value="1"]').prop('disabled', true).prop('checked', false);
                    $('input[name="mo_question_lie_detector"][value="0"]').prop('checked', true);
                } else {
                    $('input[name="mo_question_lie_detector"][value="1"]').prop('disabled', false);
                }
            }

            // اجرا در هنگام لود صفحه و تغییرات
            toggleLieDetector();
            $('input[name="mo_question_open"]').on('change', toggleLieDetector);
        });
    </script>





    <script type="text/javascript">
        jQuery(document).ready(function($){
            function toggleLieDetectorIndex() {
                var lieDetector = $('input[name="mo_question_lie_detector"]:checked').val();
                if(lieDetector === '1') {
                    $('#lie-detector-index-wrap').show();
                    $('#mo_selected_index').attr('required', true);
                } else {
                    $('#lie-detector-index-wrap').hide();
                    $('#mo_selected_index').removeAttr('required');
                }
            }
            toggleLieDetectorIndex();

            $('input[name="mo_question_lie_detector"]').on('change', toggleLieDetectorIndex);

            // بارگذاری دینامیک شاخص‌ها بر اساس انتخاب بخش (کد Ajax مشابه قبل)
        });
    </script>
    <?php

    // ... ادامه کدهای قبلی متاباکس ...
}

// اعتبارسنجی و ذخیره مقادیر فیلدها به عنوان متا پست
function mo_save_meta_fields($post_id) {
    // بررسی خودکار سیو (save) توسط وردپرس
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    // چک مجوز کاربر
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // فقط در صورتی که نوع پست mo_question باشد، اعتبارسنجی انجام شود
    if (get_post_type($post_id) === 'mo_question') {
        global $pagenow ;
        // اعتبارسنجی و ذخیره فیلد آزمون
        if (isset($_POST['mo_selected_test']) && !empty($_POST['mo_selected_test'])

        ) {
            update_post_meta($post_id, 'mo_selected_test', intval($_POST['mo_selected_test']));
        }
        if($pagenow=="post.php" && !isset($_POST['mo_selected_test']) && !isset($_GET["action"])){
            remove_action('save_post', 'mo_save_meta_fields');
            wp_die('فیلد آزمون الزامی است.');
        }

        // اعتبارسنجی و ذخیره فیلد بخش آزمون
        if (isset($_POST['mo_selected_part']) && !empty($_POST['mo_selected_part'])) {
            update_post_meta($post_id, 'mo_selected_part', intval($_POST['mo_selected_part']));
        }
        if($pagenow=="post.php" && !isset($_POST['mo_selected_part'])){
            remove_action('save_post', 'mo_save_meta_fields');
            wp_die('فیلد بخش ازمون الزامی است.');
        }

        // اعتبارسنجی و ذخیره شماره سوال
        if (isset($_POST['mo_question_priority'])) {
            $priority = intval($_POST['mo_question_priority']);
            if ($priority <= 0) {
                remove_action('save_post', 'mo_save_meta_fields');
                wp_die('شماره سوال باید عددی بزرگتر از صفر باشد.');
            }
            // چک یکتا بودن شماره سوال در بین پست های mo_question (غیر از خود پست کنونی)
            $args = [
                'post_type'      => 'mo_question',
                'meta_query'     => [
                    'relation' => 'AND',
                    [
                        'key'     => 'mo_question_priority',
                        'value'   => $priority,
                        'compare' => '=',
                    ],
                    [
                        'key'     => 'mo_selected_test',
                        'value'   => $_POST['mo_selected_test'],
                        'compare' => '=',
                    ],
                ],
                'post__not_in'   => [$post_id],
                'posts_per_page' => 1,
                'fields'         => 'ids',
            ];

            $query = new WP_Query($args);

            if ($query->have_posts()) {
                remove_action('save_post', 'mo_save_meta_fields');
                wp_die('شماره سوال وارد شده قبلاً برای این آزمون ثبت شده است. لطفاً شماره دیگری وارد کنید.');
            }


            update_post_meta($post_id, 'mo_question_priority', $priority);
        }
        if($pagenow=="post.php" && !isset($_POST['mo_question_priority'])){
            remove_action('save_post', 'mo_save_meta_fields');
            wp_die('فیلد شماره سوال الزامی است.');
        }

        // اعتبارسنجی و ذخیره سوال باز یا بسته
        if (isset($_POST['mo_question_open'])) {
            $open = $_POST['mo_question_open'] === '1' ? '1' : '0';
            update_post_meta($post_id, 'mo_question_open', $open);
        }
        if($pagenow=="post.php" && !isset($_POST['mo_question_open'])){
            remove_action('save_post', 'mo_save_meta_fields');
            wp_die('فیلد سوال باز یا بسته الزامی است.');
        }

        // اعتبارسنجی و ذخیره دروغ سنج
        if (isset($_POST['mo_question_lie_detector'])) {
            $lie_detector = $_POST['mo_question_lie_detector'] === '1' ? '1' : '0';

            // اگر سوال باز است، نباید دروغ سنج باشد
            if ($open === '1' && $lie_detector === '1') {
                remove_action('save_post', 'mo_save_meta_fields');
                wp_die('سوالات باز نمی‌توانند دروغ سنج باشند.');
            }

            update_post_meta($post_id, 'mo_question_lie_detector', $lie_detector);
        } if($pagenow=="post.php" && !isset($_POST['mo_question_lie_detector'])) {
            remove_action('save_post', 'mo_save_meta_fields');
            wp_die('فیلد دروغ سنج الزامی است.');
        }

        // اعتبارسنجی و ذخیره پاسخ‌ها
        $has_answer = false; // برای بررسی وجود حداقل یک پاسخ
        for ($i = 1; $i <= 5; $i++) {
            if (isset($_POST['mo_answer_text_' . $i]) && !empty($_POST['mo_answer_text_' . $i]) && isset($_POST['mo_answer_score_' . $i])) {
                $answer_text = sanitize_text_field($_POST['mo_answer_text_' . $i]);
                $answer_score = intval($_POST['mo_answer_score_' . $i]);
                update_post_meta($post_id, 'mo_answer_text_' . $i, $answer_text);
                update_post_meta($post_id, 'mo_answer_score_' . $i, $answer_score);
                if ($answer_text) {
                    $has_answer = true; // حداقل یک پاسخ معتبر وجود دارد
                }
            }
        }

        if ($pagenow=="post.php" && !$has_answer) {
            remove_action('save_post', 'mo_save_meta_fields');
            wp_die('حداقل یک پاسخ با متن و نمره الزامی است.');
        }
    }

    if (isset($_POST['mo_selected_index'])) {
        update_post_meta($post_id, 'mo_selected_index', intval($_POST['mo_selected_index']));
    }
    if (isset($_POST['mo_lie_detector_index'])) {
        update_post_meta($post_id, 'mo_lie_detector_index', intval($_POST['mo_lie_detector_index']));
    }
    if (isset($_POST['mo_lie_detector_question_number'])) {
        update_post_meta($post_id, 'mo_lie_detector_question_number', intval($_POST['mo_lie_detector_question_number']));
    }

}
add_action('save_post', 'mo_save_meta_fields');

// هندلر ایجکس برای دریافت بخش‌های آزمون مرتبط
function mo_ajax_get_test_parts() {
    if (!isset($_POST['test_id'])) {
        wp_send_json_error('test_id required');
        wp_die();
    }

    $test_id = intval($_POST['test_id']);
    if (!$test_id) {
        wp_send_json_error('invalid test_id');
        wp_die();
    }

    // دریافت ترم های مرتبط با پست از taxonomy mo_test_part
    $terms = wp_get_post_terms($test_id, 'mo_test_part', ['fields' => 'all']);

    if (is_wp_error($terms) || empty($terms)) {
        echo '<option value="">بخشی برای این آزمون یافت نشد</option>';
        wp_die();
    }

    // ساخت گزینه ها
    foreach ($terms as $term) {
        echo '<option value="' . esc_attr($term->term_id) . '">' . esc_html($term->name) . '</option>';
    }

    wp_die();
}
add_action('wp_ajax_mo_get_test_parts', 'mo_ajax_get_test_parts');
add_action('wp_ajax_nopriv_mo_get_test_parts', 'mo_ajax_get_test_parts');





// اضافه کردن اکشن ajax برای بارگذاری زیر دسته‌ها
add_action('wp_ajax_get_child_terms', function(){
    $parent = intval($_POST['parent']);
    $taxonomy = sanitize_text_field($_POST['taxonomy']);
    $terms = get_terms([
        'taxonomy' => $taxonomy,
        'hide_empty' => false,
        'parent' => $parent,
    ]);
    if (is_wp_error($terms)) {
        wp_send_json_error();
    }
    $data = [];
    foreach ($terms as $term) {
        $data[] = ['term_id' => $term->term_id, 'name' => $term->name];
    }
    wp_send_json_success($data);
});



?>
