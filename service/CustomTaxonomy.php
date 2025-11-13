<?php

namespace AsService;

class CustomTaxonomy {

    protected string $taxonomy_slug;
    protected string $taxonomy_label;
    protected array $labels;
    protected array $post_types;
    protected array $args;

    /**
     * تنظیم اسامی و تنظیمات دلخواه
     *
     * @param string $taxonomy_slug نام کلید دسته‌بندی (برای URL و ثبت)
     * @param string $taxonomy_label نام نمایشی فارسی
     * @param array $post_types آرایه نام‌های پست تایپ‌هایی که این دسته‌بندی به آنها متصل می‌شود
     * @param array $args تنظیمات اضافی ثبت taxonomy (اختیاری)
     *
     * @return CustomTaxonomy
     */
    public function setup(string $taxonomy_slug, string $taxonomy_label, array $post_types, array $args = []) {
        $this->taxonomy_slug = $taxonomy_slug;
        $this->taxonomy_label = $taxonomy_label;
        $this->post_types = $post_types;

        $this->labels = [
            'name'                       => $taxonomy_label . ' ها',
            'singular_name'              => $taxonomy_label,
            'search_items'               => 'جستجو ' . $taxonomy_label,
            'all_items'                  => 'همه ' . $taxonomy_label . ' ها',
            'parent_item'                => $taxonomy_label . ' والد',
            'parent_item_colon'          => $taxonomy_label . ' والد:',
            'edit_item'                 => 'ویرایش ' . $taxonomy_label,
            'update_item'               => 'به‌روزرسانی ' . $taxonomy_label,
            'add_new_item'              => 'افزودن ' . $taxonomy_label . ' جدید',
            'new_item_name'             => 'نام ' . $taxonomy_label . ' جدید',
            'menu_name'                 => $taxonomy_label,
        ];

        $default_args = [
            'hierarchical'          => true,
            'labels'                => $this->labels,
            'show_ui'               => true,
            'show_admin_column'     => true,
            'query_var'             => true,
            'rewrite'               => ['slug' => $taxonomy_slug],
        ];

        $this->args = array_merge($default_args, $args);

        return $this;
    }

    /**
     * ثبت دسته‌بندی در وردپرس
     */
    public function register_taxonomy(): void {
        register_taxonomy($this->taxonomy_slug, $this->post_types, $this->args);
    }

    /**
     * ثبت هوک لازم برای ثبت taxonomy هنگام init
     */
    public function register(): void {
        add_action('init', [$this, 'register_taxonomy'], 0);
    }
}


