<?php

namespace App\traits;

trait NewsTrait
{
    abstract protected function generateTitle(array $data): string;
    abstract protected function generateBody(array $data): string;
    abstract public function registerNews(array $data): string;

    /**
     * Create and save a news post with taxonomy and meta data
     */
    protected function saveNews(array $data): bool
    {
        $postId = wp_insert_post([
            'post_title'   => $data['post_title'],
            'post_content' => $data['post_content'],
            'post_type'    => $data['post_type'],
            'post_status'  => $data['post_status'],
            'post_author'  => $data['post_author'],
        ]);

        if (!$postId || is_wp_error($postId)) {
            return false;
        }

        $this->handleTaxonomy($postId, $data);
        $this->handleMeta($postId, $data);

        return true;
    }

    /**
     * Assign term to post, create if not exists
     */
    protected function assignTermToPost(int $postId, string $termName, string $taxonomyName): void
    {
        $term = term_exists($termName, $taxonomyName);

        if (!$term) {
            $termData = wp_insert_term($termName, $taxonomyName);
            if (is_wp_error($termData)) {
                // Log the error for debugging
                error_log(sprintf(
                    'Failed to create term "%s" in taxonomy "%s": %s',
                    $termName,
                    $taxonomyName,
                    $termData->get_error_message()
                ));
                return;
            }
            $termId = $termData['term_id'];
        } else {
            $termId = is_array($term) ? (int)$term['term_id'] : (int)$term;
        }

        wp_set_object_terms($postId, $termId, $taxonomyName, false);
    }

    /**
     * Handle taxonomy assignment if term exists in data
     */
    private function handleTaxonomy(int $postId, array $data): void
    {
        if (empty($data['taxonomy']) || empty($data['term'])) {
            return;
        }

        $this->assignTermToPost(
            $postId,
            $data['term'],
            $data['taxonomy']
        );
    }

    /**
     * Save meta data if present
     */
    private function handleMeta(int $postId, array $data): void
    {
        if (empty($data['meta']) || !is_array($data['meta'])) {
            return;
        }

        foreach ($data['meta'] as $key => $value) {
            update_post_meta($postId, sanitize_key($key), $value);
        }
    }
}
