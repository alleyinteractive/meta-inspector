<?php
/**
 * Inspect comments.
 *
 * @package Meta_Inspector
 */

namespace Meta_Inspector;

/**
 * Inspect meta for comments.
 */
class Comment extends WP_Object {
	use Singleton;

	/**
	 * Object type.
	 *
	 * @var string
	 */
	public $type = 'comment';

	/**
	 * Initialize class.
	 */
	protected function __construct() {
		add_action( 'add_meta_boxes_comment', [ $this, 'add_meta_boxes' ] );
	}

	/**
	 * Add meta boxes to the comment edit screen.
	 *
	 * @param \WP_Comment $comment Comment being edited.
	 */
	public function add_meta_boxes( \WP_Comment $comment ): void {

		// Store comment ID.
		$this->object_id = (int) $comment->comment_ID;

		// Comment meta.
		add_meta_box(
			'meta-inspector-comment-meta',
			__( 'Comment Meta', 'meta-inspector' ),
			[ $this, 'render_meta' ],
			$this->type,
			'normal'
		);
	}

	/**
	 * Render a table of comment meta.
	 */
	public function render_meta(): void {
		$this->render_meta_table();
	}
}
