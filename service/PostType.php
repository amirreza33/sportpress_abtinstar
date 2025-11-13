<?php

namespace AsService;

class PostType {

	protected string $post_type_name;

	protected string $label;

	public array $labels;

	protected string $description;
	protected string $public;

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
			'supports'            => array( 'title', 'editor', 'excerpt', 'author', 'thumbnail', 'comments', 'revisions', 'custom-fields', ),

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
	}
}
