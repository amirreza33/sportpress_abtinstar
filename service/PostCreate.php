<?php

namespace AsService;

class PostCreate {

	/**
	 * @param string      $post_type
	 * @param string      $title
	 * @param string|null $content
	 *
	 * @return PostCreate
	 */
	public function set_post( string $post_type, string $title, string $content = null ) {
		return $this;
	}

	/**
	 * @param string $key
	 * @param        $value
	 *
	 * @return PostCreate
	 */
	public function set_acf( string $key, $value ) {
		return $this;
	}

	/**
	 * @param string $key
	 * @param        $value
	 *
	 * @return PostCreate
	 */
	public function set_meta( string $key, $value ) {
		return $this;
	}

	public function create() {

	}

}
