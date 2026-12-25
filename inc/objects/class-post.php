<?php
/**
 * Inspect posts.
 *
 * @package Meta_Inspector
 */

namespace Meta_Inspector;

/**
 * Inspect meta and terms for posts.
 */
class Post extends WP_Object {
	use Singleton;

	/**
	 * Object type, not post type.
	 *
	 * @var string
	 */
	public $type = 'post';

	/**
	 * Initialize class.
	 */
	protected function __construct() {
		add_action( 'add_meta_boxes', [ $this, 'add_meta_boxes' ] );
	}

	/**
	 * Add meta boxes to the post edit screen.
	 */
	public function add_meta_boxes(): void {
		$screen  = get_post_type();
		$post_id = get_the_ID();

		if ( false === $screen || false === $post_id ) {
			return;
		}

		$this->object_id = $post_id;

		// Post meta.
		add_meta_box(
			'meta-inspector-post-meta',
			__( 'Meta', 'meta-inspector' ),
			fn () => $this->render_meta_table(),
			$screen
		);

		// Post terms.
		add_meta_box(
			'meta-inspector-post-terms',
			__( 'Terms', 'meta-inspector' ),
			[ $this, 'render_terms' ],
			$screen
		);
	}

	/**
	 * Render a table of post terms.
	 */
	public function render_terms(): void {

		// Get post taxonomies.
		$taxonomies = get_post_taxonomies( $this->object_id );

		if ( empty( $taxonomies ) ) {
			printf(
				'<p>%s</p>',
				esc_html__( 'No taxonomies registered for this post type.', 'meta-inspector' )
			);

			return;
		}

		$data = [];

		foreach ( $taxonomies as $taxonomy ) {
			$terms = wp_get_post_terms(
				$this->object_id,
				$taxonomy,
				[
					'hide_empty' => false,
				]
			);

			if ( is_wp_error( $terms ) ) {
				continue;
			}

			$data[ $taxonomy ] = array_map(
				fn ( \WP_Term $term ) => [ $term->name, $term->slug, $term->term_id ],
				$terms
			);
		}

		$this->render_terms_table( $data );
	}
}
