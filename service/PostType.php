<?php
namespace AsService;

class PostType {

    protected string $post_type_name;
    protected array $taxonomies = [];
    protected array $default_terms = []; // ذخیره ترم‌ها برای مرحله ثبت

    protected string $label;

    public array $labels;

    protected string $description;
    protected string $public;
    protected array $meta_fields = []; // ذخیره تنظیمات فیلدهای سفارشی

    protected array $supports = [ 'title', 'editor', 'excerpt', 'author', 'thumbnail', 'comments', 'revisions', 'custom-fields' ]; // مقدار پیش‌فرض
    /**
     * @param string $post_type
     * @param string $label
     * @param string $description
     *
     * @return PostType
     */
    public function setup( string $post_type, string $label, string $description = '',$public=true ) {
        $this->label          = $label;
        $this->description    = $description;
        $this->post_type_name = $post_type;
        $name                 = $label . ' ها';
        $this->public = $public ;
        $this->labels         = [
            'name'               => $name,
            'singular_name'      => $label,
            'menu_name'          => $name,
            'parent_item_colon'  => 'Parent ' . $label,
            'all_items'          => 'همه ' . $name,
            'view_item'          => 'نمایش ' . $label,
            'add_new_item'       => 'افزودن ' . $label . ' جدید',
            'add_new'            => 'افزودن جدید',
            'edit_item'          => 'ویرایش ' . $label,
            'update_item'        => 'بروزرسانی ' . $label,
            'search_items'       => 'جستجوی ' . $label,
            'not_found'          => 'پیدا نشد',
            'not_found_in_trash' => 'رکوردی در حذف شده ها پیدا نشد',
        ];

        return $this;
    }

    /**
     * Creating a function to create our CPT
     */
    public function register_post_type(): void {

        // Set UI labels for Custom Post Type

        // Set other options for Custom Post Type
        $args = array(
            'label'               => $this->label,
            'description'         => $this->description,
            'labels'              => $this->labels,

            // Features this CPT supports in Post Editor
            'supports'            => $this->supports,

            // You can associate this CPT with a taxonomy or custom taxonomy.
            // 'taxonomies'          => array( 'genres' ),

            /* A hierarchical CPT is like Pages and can have
            * Parent and child items. A non-hierarchical CPT
            * is like Posts.
            */
            'hierarchical'        => false,
            'public'              => $this->public,
            'show_ui'             => true,
            'show_in_menu'        => true,
            'show_in_nav_menus'   => true,
            'show_in_admin_bar'   => true,
            'menu_position'       => 5,
            'can_export'          => true,
            'has_archive'         => true,
            'exclude_from_search' => true,
            'publicly_queryable'  =>  $this->public,
            'capability_type'     => 'post',
            'show_in_rest'        => false,

        );

        // Registering your Custom Post Type
        $result = register_post_type( $this->post_type_name, $args );

    }

    public function register(): void {
        add_action( 'init', [ $this, 'register_post_type' ], 0 );
        // 2. ثبت Taxonomyها (فقط اگر آرایه‌ی $this->taxonomies خالی نباشد)
        if ( ! empty( $this->taxonomies ) ) {
            add_action( 'init', [ $this, 'register_taxonomies' ], 0 );
        }
        if ( ! empty( $this->default_terms ) ) {
            add_action( 'init', [ $this, 'insert_default_terms' ], 0 );
        }
        // اگر فیلد سفارشی داشتیم، Meta Box را اضافه کن
        if (!empty($this->meta_fields)) {
            add_action('add_meta_boxes', [$this, 'add_custom_meta_boxes']);
            add_action('save_post', [$this, 'save_custom_meta_fields']);
            // اگر حداقل یک فیلد show_in_quick_edit داشته باشد، Quick Edit را فعال کن
            if ($this->has_quick_edit_fields()) {
                add_filter('manage_' . $this->post_type_name . '_posts_columns', [$this, 'add_quick_edit_columns']);
                add_action('manage_' . $this->post_type_name . '_posts_custom_column', [$this, 'render_quick_edit_column'], 10, 2);
                add_action('quick_edit_custom_box', [$this, 'render_quick_edit_fields'], 10, 2);
                add_action('admin_footer-edit.php', [$this, 'quick_edit_js']);
            }
            if ($this->has_ajax_select_fields()) {
                add_action('admin_enqueue_scripts', [$this, 'enqueue_ajax_select_assets']);
            }
        }

    }



    /**
     * بررسی اینکه آیا حداقل یک فیلد با show_in_quick_edit وجود دارد یا نه
     */
    protected function has_quick_edit_fields(): bool {
        foreach ($this->meta_fields as $config) {
            if (!empty($config['show_in_quick_edit'])) {
                return true;
            }
        }
        return false;
    }

    /**
     * Define custom taxonomies to register with this post type.
     * * @param array $taxonomies Array of taxonomies. Format: ['slug' => 'Singular Label', ...]
     * @return PostType
     */
    public function with_taxonomies( array $taxonomies ): PostType {
        $this->taxonomies = $taxonomies;
        return $this;
    }
    /**
     * Registers a single taxonomy.
     * * @param string $taxonomy_slug The slug for the taxonomy.
     * @param string $singular_label The singular label (e.g., 'جنسیت').
     */
    protected function register_single_taxonomy( string $taxonomy_slug, string $singular_label ): void {

        $post_type = $this->post_type_name;
        $plural_label = $singular_label . ' ها'; // فرض بر این است که برای جمع کافی است

        $labels = array(
            'name'              => _x( $plural_label, 'taxonomy general name' ),
            'singular_name'     => _x( $singular_label, 'taxonomy singular name' ),
            'search_items'      => __( 'جستجوی ' . $singular_label ),
            'all_items'         => __( 'همه ' . $plural_label ),
            'edit_item'         => __( 'ویرایش ' . $singular_label ),
            'update_item'       => __( 'به‌روزرسانی ' . $singular_label ),
            'add_new_item'      => __( 'افزودن ' . $singular_label . ' جدید' ),
            'new_item_name'     => __( 'نام ' . $singular_label . ' جدید' ),
            'menu_name'         => __( $singular_label ),
        );

        $args = array(
            'hierarchical'      => true,
            'labels'            => $labels,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true,
            'rewrite'           => array( 'slug' => $taxonomy_slug ),
            'show_in_rest'      => true,
        );

        register_taxonomy( $taxonomy_slug, $post_type, $args );
    }
    /**
     * Creating a function to register custom taxonomies
     */
    public function register_taxonomies(): void {
        // حلقه زدن روی آرایه‌ای که با with_taxonomies تنظیم شده است
        foreach ( $this->taxonomies as $slug => $label ) {
            $this->register_single_taxonomy( $slug, $label );
        }
    }

    /**
     * متد  برای دریافت ترم‌های پیش‌فرض
     * @param array $terms آرایه‌ای از ترم‌ها [ 'taxonomy_slug' => ['term1', 'term2'] ]
     */
    public function with_default_terms(array $terms): PostType {
        $this->default_terms = $terms;
        return $this;
    }

    public function insert_default_terms(): void {
        // $this->default_terms یک آرایه دو بعدی است:
        // [
        //   'taxonomy_slug' => ['term1', 'term2'],
        //   'taxonomy_slug_2' => ['term3', 'term4']
        // ]

        foreach ($this->default_terms as $taxonomy => $terms) {
            // در دور اول: $taxonomy برابر است با 'mo_news_category'
            // در دور دوم: $taxonomy برابر است با 'mo_news_tag'

            foreach ($terms as $term) {
                // اینجا برای هر ترم، چک می‌کند که آیا در آن تاکسونومی خاص وجود دارد یا خیر
                if (!term_exists($term, $taxonomy)) {
                    wp_insert_term($term, $taxonomy);
                }
            }
        }
    }

    /**
     * متد  برای تعریف فیلدهای سفارشی (Meta Boxes)
     * @param array $fields [ 'id' => ['label' => 'نام فیلد', 'type' => 'checkbox/text'] ]
     */
    public function with_meta_fields(array $fields): PostType {
        $this->meta_fields = $fields;
        return $this;
    }

    // --- بخش جدید: مدیریت Meta Boxes (فیلدهای سفارشی) ---

    public function add_custom_meta_boxes(): void {
        foreach ($this->meta_fields as $field_id => $config) {
            add_meta_box(
                $field_id,
                $config['label'],
                [$this, 'render_single_meta_field'], // تغییر نام متد برای وضوح
                $this->post_type_name,
                $config['context'] ?? 'side',
                'default'
            );
        }

        // بخش Quick Edit را جدا نگه می‌داریم
        if ($this->has_quick_edit_fields()) {
            add_action('render_quick_edit', [$this, 'render_quick_edit_fields']);
        }
    }

    public function render_single_meta_field($post, $meta_box): void {

        // دریافت ID باکس (که همان field_id ماست)
        $field_id = $meta_box['id'];

        // بررسی اینکه آیا این فیلد واقعاً در لیست متا فیلدها هست یا خیر
        if (!isset($this->meta_fields[$field_id])) {
            return;
        }

        $config = $this->meta_fields[$field_id];

        // امنیت: نانس را فقط یک بار در کل صفحه (یا در اولین باکس) چاپ می‌کنیم
        // اما برای سادگی، اینجا چک می‌کنیم اگر نانس چاپ نشده، چاپ شود
        static $nonce_printed = false;
        if (!$nonce_printed) {
            wp_nonce_field('save_meta_box_data', 'meta_box_nonce');
            $nonce_printed = true;
        }

        $value = get_post_meta($post->ID, '_' . $field_id, true);

        echo '<div style="margin-bottom: 10px;">';

        if ($config['type'] === 'checkbox') {
            echo '<input type="checkbox" name="' . esc_attr($field_id) . '" value="1" ' . checked($value, '1', false) . ' />';
            echo '<label style="display:inline; margin-right:5px;">' . esc_html($config['label']) . '</label>';
        } elseif ($config['type'] === 'text') {
            echo '<input type="text" name="' . esc_attr($field_id) . '" value="' . esc_attr($value) . '" class="widefat" />';
        }elseif ($config['type'] === 'number') {
            echo '<input type="number" name="' . esc_attr($field_id) . '" value="' . esc_attr($value) . '" class="widefat" />';
        } elseif ($config['type'] === 'textarea') {
            echo '<textarea name="' . esc_attr($field_id) . '" class="widefat" rows="5">' . esc_textarea($value) . '</textarea>';
        }
        elseif ($config['type'] === 'post_select') {
            $target_post_type = $config['post_type'] ?? 'post';
            $options = get_posts([
                'post_type'      => $target_post_type,
                'posts_per_page' => -1,
                'orderby'        => 'title',
                'order'          => 'ASC',
                'post_status'    => 'publish',
            ]);

            echo '<select style="width:100%;" name="' . esc_attr($field_id) . '" class="">';
            echo '<option value="">— انتخاب کنید —</option>';
            foreach ($options as $opt) {
                echo '<option value="' . esc_attr($opt->ID) . '" ' . selected($value, $opt->ID, false) . '>' . esc_html($opt->post_title) . '</option>';
            }
            echo '</select>';
        }

        elseif ($config['type'] === 'ajax_user_select') {
            $depends_on   = $config['depends_on'] ?? '';
            $ajax_action  = $config['ajax_action'] ?? '';
            $current_id   = $value ? intval($value) : 0;
            $current_text = '';

            if ($current_id) {
                $u = get_userdata($current_id);
                if ($u) {
                    $current_text = $u->display_name . ' (' . $u->user_login . ')';
                }
            }
            ?>
            <select
                    name="<?php echo esc_attr($field_id); ?>"
                    id="<?php echo esc_attr($field_id); ?>"
                    class=" mo-ajax-user-select"
                    data-depends-on="<?php echo esc_attr($depends_on); ?>"
                    data-ajax-action="<?php echo esc_attr($ajax_action); ?>"
                    style="width:100%;"
            >
                <?php if ($current_id) : ?>
                    <option value="<?php echo esc_attr($current_id); ?>" selected><?php echo esc_html($current_text); ?></option>
                <?php else : ?>
                    <option value="">— اول مسابقه را انتخاب کنید —</option>
                <?php endif; ?>
            </select>
            <?php
        }

        echo '</div>';
    }


    /**
     * رندر فیلد ورودی داخل باکس Quick Edit برای هر ستونی که show_in_quick_edit دارد
     */


    public function render_meta_box($post, $meta_box): void {
        // اضافه کردن nonce برای امنیت
        wp_nonce_field('save_meta_box_data', 'meta_box_nonce');

        foreach ($this->meta_fields as $field_id => $config) {
            $value = get_post_meta($post->ID, '_' . $field_id, true);

            echo '<div style="margin-bottom: 15px;">';
            echo '<label style="display:block; font-weight:bold; margin-bottom:5px;">' . $config['label'] . '</label>';

            if ($config['type'] === 'checkbox') {
                echo '<input type="checkbox" name="' . $field_id . '" value="1" ' . checked($value, '1', false) . ' />';
            } elseif ($config['type'] === 'text') {
                echo '<input type="text" name="' . $field_id . '" value="' . esc_attr($value) . '" class="widefat" />';
            }elseif($config['type'] === 'textarea')
            {
                echo '<textarea name="' . $field_id . '" class="widefat" rows="5">' . esc_textarea($value) . '</textarea>';
            }
            echo '</div>';
        }
    }

    public function save_custom_meta_fields($post_id): void {
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
        if (function_exists('wp_is_post_revision') && wp_is_post_revision($post_id)) return;
        if (function_exists('wp_is_post_autosave') && wp_is_post_autosave($post_id)) return;
        if (!current_user_can('edit_post', $post_id)) return;

        // درخواست‌های Quick Edit فیلد '_inline_edit' را ارسال می‌کنند (نانس داخلی وردپرس
        // که توسط خود هسته‌ی وردپرس قبل از رسیدن به اینجا بررسی می‌شود)
        $is_quick_edit = isset($_POST['_inline_edit']);

        if (!$is_quick_edit) {
            // ذخیره از طریق ادیتور کلاسیک: نیاز به nonce اختصاصی خودمان
            if (!isset($_POST['meta_box_nonce']) || !wp_verify_nonce($_POST['meta_box_nonce'], 'save_meta_box_data')) {
                return;
            }
        }

        foreach ($this->meta_fields as $field_id => $config) {
            // در حالت Quick Edit فقط فیلدهایی پردازش شوند که show_in_quick_edit دارند
            // (در غیر این صورت فیلدهای دیگر که در فرم Quick Edit حضور ندارند پاک می‌شوند)
            if ($is_quick_edit && empty($config['show_in_quick_edit'])) {
                continue;
            }

            if ($config['type'] === 'checkbox') {
                $val = isset($_POST[$field_id]) ? '1' : '0';
            }
            else if ($config['type'] === 'textarea') {
                $val = wp_unslash($_POST[$field_id]);
            }
            else if ($config['type'] === 'number' || $config['type'] === 'post_select' || $config['type'] === 'ajax_user_select') {
                $val = isset($_POST[$field_id]) ? intval(wp_unslash($_POST[$field_id])) : 0;
            }
            else {
                $val = isset($_POST[$field_id]) ? sanitize_text_field(wp_unslash($_POST[$field_id])) : '';
            }
            update_post_meta($post_id, '_' . $field_id, $val);
        }

    }

    /**
     * افزودن ستون مربوط به فیلدهای دارای show_in_quick_edit به لیست پست‌ها
     */
    public function add_quick_edit_columns( array $columns ): array {
        foreach ( $this->meta_fields as $field_id => $config ) {
            if ( ! empty( $config['show_in_quick_edit'] ) ) {
                $columns[ $field_id ] = $config['label'];
            }
        }
        return $columns;
    }

    /**
     * نمایش مقدار فعلی در ستون لیست پست‌ها + یک span مخفی که جاوااسکریپت
     * مقدار را از آن برای پر کردن فرم Quick Edit می‌خواند
     */
    public function render_quick_edit_column( string $column, int $post_id ): void {
        if ( ! isset( $this->meta_fields[ $column ] ) ) {
            return;
        }

        $config = $this->meta_fields[ $column ];

        if ( empty( $config['show_in_quick_edit'] ) ) {
            return;
        }

        $value = get_post_meta( $post_id, '_' . $column, true );

        if ( $config['type'] === 'checkbox' ) {
            echo $value === '1' ? '✔️' : '—';
        } else {
            echo esc_html( $value );
        }

        // مقدار خام برای استفاده‌ی جاوااسکریپت (مخفی از دید کاربر)
        echo '<span class="hidden quick-edit-meta-value" id="quick-edit-' . esc_attr( $column ) . '-' . esc_attr( $post_id ) . '">' . esc_html( $value ) . '</span>';
    }

    /**
     * رندر فیلد ورودی داخل باکس Quick Edit برای هر ستونی که show_in_quick_edit دارد
     */
    public function render_quick_edit_fields( string $column_name, string $post_type ): void {
        if ( $post_type !== $this->post_type_name ) {
            return;
        }

        if ( ! isset( $this->meta_fields[ $column_name ] ) ) {
            return;
        }

        $config = $this->meta_fields[ $column_name ];

        if ( empty( $config['show_in_quick_edit'] ) ) {
            return;
        }
        ?>
        <fieldset class="inline-edit-col-right inline-edit-<?php echo esc_attr( $this->post_type_name ); ?>">
            <div class="inline-edit-col">
                <label class="alignleft">
                    <?php if ( $config['type'] === 'checkbox' ) : ?>
                        <input type="checkbox" name="<?php echo esc_attr( $column_name ); ?>" value="1" class="quick-edit-field-<?php echo esc_attr( $column_name ); ?>" />
                        <span class="checkbox-title"><?php echo esc_html( $config['label'] ); ?></span>
                    <?php else : ?>
                        <span class="title"><?php echo esc_html( $config['label'] ); ?></span>
                        <span class="input-text-wrap">
                            <input type="text" name="<?php echo esc_attr( $column_name ); ?>" class="quick-edit-field-<?php echo esc_attr( $column_name ); ?>" value="" />
                        </span>
                    <?php endif; ?>
                </label>
            </div>
        </fieldset>
        <?php
    }

    /**
     * اسکریپت جاوااسکریپت برای پر کردن مقادیر فعلی داخل فرم Quick Edit
     * (وردپرس به صورت پیش‌فرض مقدار فیلدهای سفارشی را پر نمی‌کند)
     */
    public function quick_edit_js(): void {
        $quick_edit_fields = [];
        foreach ( $this->meta_fields as $field_id => $config ) {
            if ( ! empty( $config['show_in_quick_edit'] ) ) {
                $quick_edit_fields[ $field_id ] = $config['type'];
            }

            if ( ! empty( $config['link_aparat'] ) ) {
                $quick_edit_fields[ $field_id ] = $config['type'];
            }
        }

        if ( empty( $quick_edit_fields ) ) {
            return;
        }
        ?>
        <script type="text/javascript">
            jQuery(function ($) {
                var quickEditFields = <?php echo wp_json_encode( $quick_edit_fields ); ?>;
                var wpInlineEditFn = inlineEditPost.edit;

                inlineEditPost.edit = function (post) {
                    wpInlineEditFn.apply(this, arguments);

                    var id = (typeof post === 'object') ? inlineEditPost.getId(post) : post;
                    if (!id) {
                        return;
                    }

                    var editRow = $('#edit-' + id);

                    $.each(quickEditFields, function (fieldId, type) {
                        var rawValue = $('#quick-edit-' + fieldId + '-' + id).text().trim();
                        var input = editRow.find('.quick-edit-field-' + fieldId);

                        if (type === 'checkbox') {
                            input.prop('checked', rawValue === '1');
                        } else {
                            input.val(rawValue);
                        }
                    });
                };
            });
        </script>
        <?php
    }

    protected function has_ajax_select_fields(): bool {
        foreach ($this->meta_fields as $config) {
            if (($config['type'] ?? '') === 'ajax_user_select') {
                return true;
            }
        }
        return false;
    }

    public function enqueue_ajax_select_assets($hook): void {
        if (!in_array($hook, ['post.php', 'post-new.php'])) {
            return;
        }

        global $post, $typenow;
        $current_post_type = $typenow ?: ($_GET['post_type'] ?? ($post->post_type ?? ''));
        if ($current_post_type !== $this->post_type_name) {
            return;
        }

        wp_enqueue_style('select2', 'https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.0/css/select2.min.css', [], '4.1.0');
        wp_enqueue_script('select2', 'https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.0/js/select2.min.js', ['jquery'], '4.1.0', true);

        $nonce = wp_create_nonce('mo_ajax_select_nonce');

        $js = "
        jQuery(function(\$){
            \$('.mo-ajax-user-select').each(function(){
                var \$select = \$(this);
                if (typeof \$.fn.select2 !== 'undefined') {
                    \$select.select2({ width: '100%', dir: 'rtl' });
                }

                var dependsOn  = \$select.data('depends-on');
                var ajaxAction = \$select.data('ajax-action');
                var \$dependsField = \$('[name=\"' + dependsOn + '\"]');

                \$dependsField.on('change', function(){
                    var depVal = \$(this).val();
                    \$select.empty();

                    if (!depVal) {
                        \$select.append('<option value=\"\">— اول مسابقه را انتخاب کنید —</option>');
                        \$select.trigger('change');
                        return;
                    }

                    \$select.append('<option value=\"\">در حال بارگذاری...</option>');
                    \$select.trigger('change');

                    \$.post(ajaxurl, {
                        action: ajaxAction,
                        ref_id: depVal,
                        nonce: '" . esc_js($nonce) . "'
                    }, function(response){
                        \$select.empty();
                        \$select.append('<option value=\"\">انتخاب بازیکن...</option>');
                        if (response.success && response.data.length) {
                            \$.each(response.data, function(i, item){
                                \$select.append('<option value=\"' + item.id + '\">' + item.text + '</option>');
                            });
                        } else {
                            \$select.append('<option value=\"\">بازیکنی برای این مسابقه ثبت‌نام نکرده</option>');
                        }
                        \$select.trigger('change');
                    });
                });
            });
        });
        ";

        wp_add_inline_script('select2', $js);
    }

    /**
     * تعیین ویژگی‌هایی که این پست‌تایپ در ادیتور پشتیبانی می‌کند
     * @param array $supports مثل ['title','editor','thumbnail',...] - آرایه خالی یعنی هیچکدام
     * @return PostType
     */
    public function with_supports( array $supports ): PostType {
        $this->supports = $supports;
        return $this;
    }

}


