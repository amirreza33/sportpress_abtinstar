<?php
namespace AsInc;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Fluent loader to register plugin-based page templates.
 *
 * Usage:
 *   \AsInc\PageTemplateLoader::make()
 *       ->file( 'matches-list-template.php' )
 *       ->title( 'Matches List' )
 *       ->register();
 *
 * Or override path:
 *   \AsInc\PageTemplateLoader::path( plugin_dir_path( __FILE__ ) . 'templates' )
 *       ->file( ... )->title( ... )->register();
 */
final class PageTemplateLoader {

    /** @var string|null Absolute path to templates directory */
    private ?string $base_path = null;

    /** @var string|null Filename (e.g. matches-list-template.php) */
    private ?string $filename = null;

    /** @var string|null Title shown in the templates dropdown */
    private ?string $title = null;

    /** @var string|null Template key used in WP (defaults to filename) */
    private ?string $template_key = null;

    /**
     * Static factory. Use this to avoid static-call warnings in IDEs.
     *
     * @return self
     */
    public static function make(): self {
        return new self();
    }

    /**
     * Alternate fluent entry that accepts a custom path immediately.
     *
     * @param string|null $base_path
     * @return self
     */
    public static function path( ?string $base_path = null ): self {
        $instance = new self();
        if ( $base_path ) {
            $instance->setPath( $base_path );
        }
        return $instance;
    }

    /**
     * Prevent direct instantiation; use make() or path().
     */
    private function __construct() {}

    /**
     * Set templates directory.
     *
     * @param string $base_path Absolute path to templates directory.
     * @return $this
     */
    public function setPath( string $base_path ): self {
        $this->base_path = rtrim( $base_path, '/\\' );
        return $this;
    }

    /**
     * Fluent alias.
     *
     * @param string $base_path
     * @return $this
     */
    public function dir( string $base_path ): self {
        return $this->setPath( $base_path );
    }

    /**
     * Set the template filename.
     *
     * @param string $filename
     * @return $this
     */
    public function file( string $filename ): self {
        $this->filename    = $filename;
        $this->template_key = $filename;
        return $this;
    }

    /**
     * Set the title shown in the page template dropdown.
     *
     * @param string $title
     * @return $this
     */
    public function title( string $title ): self {
        $this->title = $title;
        return $this;
    }

    /**
     * Optionally override the template key (index used in templates arrays).
     *
     * @param string $key
     * @return $this
     */
    public function key( string $key ): self {
        $this->template_key = $key;
        return $this;
    }

    /**
     * Register the necessary WP filters. Call from your Init class (e.g. on 'init').
     *
     * @return void
     */
    public function register(): void {
        // Validate required properties early.
        if ( empty( $this->filename ) || empty( $this->title ) ) {
            // Developer error: do nothing to avoid breaking the site.
            return;
        }

        add_filter( 'theme_page_templates', [ $this, 'filter_theme_page_templates' ], 10, 3 );
        add_filter( 'page_template', [ $this, 'filter_page_template' ], 10, 1 );
        add_filter( 'theme_templates', [ $this, 'filter_theme_templates' ] );
    }

    /**
     * Add to theme_page_templates (classic editor / compatibility).
     *
     * @param array    $templates
     * @param \WP_Theme $theme
     * @param \WP_Post  $post
     * @return array
     */
    public function filter_theme_page_templates( $templates, $theme, $post ): array {
        if ( ! is_array( $templates ) ) {
            $templates = [];
        }
        $templates[ $this->get_template_key() ] = $this->title;
        return $templates;
    }

    /**
     * Return template file path when the page uses this template (front-end only).
     *
     * @param string $page_template
     * @return string
     */
    public function filter_page_template( string $page_template ): string {
        if ( is_admin() ) {
            return $page_template;
        }

        $post = get_queried_object();
        if ( ! $post || ! isset( $post->ID ) ) {
            return $page_template;
        }

        $selected = get_page_template_slug( (int) $post->ID );
        if ( $this->get_template_key() === $selected ) {
            $full_path = $this->get_template_full_path();
            if ( $full_path && file_exists( $full_path ) ) {
                return $full_path;
            }
        }

        return $page_template;
    }

    /**
     * Gutenberg/back-compat filter.
     *
     * @param array $templates
     * @return array
     */
    public function filter_theme_templates( $templates ): array {
        if ( ! is_array( $templates ) ) {
            $templates = [];
        }
        $templates[ $this->get_template_key() ] = $this->title;
        return $templates;
    }

    /**
     * Resolve full path to template file. Defaults to plugin_root/templates.
     *
     * @return string|null
     */
    private function get_template_full_path(): ?string {
        $base = $this->base_path;

        if ( empty( $base ) ) {
            // Class is in plugin/inc/ so plugin root is one level up.
            $class_dir   = dirname( __FILE__ );       // .../plugin/inc
            $plugin_root = dirname( $class_dir );     // .../plugin
            $default     = $plugin_root . DIRECTORY_SEPARATOR . 'templates';

            // If an autoloaded structure places this file elsewhere, prefer plugin_dir_path of the main plugin file
            // when a constant MAIN_PLUGIN_FILE is defined by your bootstrap. Fallback to calculated default.
            if ( defined( 'MAIN_PLUGIN_FILE' ) && is_string( AS_DIR ) ) {
                $maybe = trailingslashit( plugin_dir_path( AS_DIR ) ) . 'templates';
                $base  = is_dir( $maybe ) ? rtrim( $maybe, '/\\' ) : $default;
            } else {
                $base = $default;
            }
        }

        if ( empty( $this->filename ) ) {
            return null;
        }

        return $base . DIRECTORY_SEPARATOR . ltrim( $this->filename, '/\\' );
    }

    /**
     * Normalize and return template key.
     */
    private function get_template_key(): string {
        return $this->template_key ?? $this->filename ?? '';
    }
}
