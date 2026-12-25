<?php
/**
 * Class to generate a table of data.
 *
 * @package Meta_Inspector
 */

namespace Meta_Inspector;

/**
 * Table to Display Data
 */
class Table {
	/**
	 * Initialize a new instance of this class.
	 *
	 * @param array<int, array<int, mixed>> $data       Table data.
	 * @param array<int, string>            $headers    Table headers.
	 * @param string                        $title      Table title.
	 * @param bool                          $hide_empty Optional flag to hide the table if there is no data.
	 */
	public function __construct(
		public array $data,
		public array $headers,
		public string $title,
		public bool $hide_empty = false,
	) {
	}

	/**
	 * Output the current state of the table.
	 */
	public function render(): void {
		// Render the CSS in the footer.
		if ( ! has_action( 'admin_footer', [ __CLASS__, 'output_footer' ] ) ) {
			add_action( 'admin_footer', [ __CLASS__, 'output_footer' ] );
		}

		?>
		<div class="meta-inspector">
			<?php if ( ! empty( $this->data ) || ! $this->hide_empty ) : ?>
				<?php $this->output_title(); ?>
			<?php endif; ?>

			<?php if ( ! empty( $this->data ) ) : ?>
				<table class="meta-inspector-table meta-inspector-table--cols-<?php echo (int) count( $this->headers ); ?>">
					<?php
					$this->output_headers();
					$this->output_data();
					?>
				</table>
			<?php elseif ( ! $this->hide_empty ) : ?>
				<p><?php esc_html_e( 'No data found.', 'meta-inspector' ); ?></p>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * Output the table title.
	 */
	public function output_title(): void {
		if ( ! empty( $this->title ) ) {
			printf( '<h3>%s</h3>', esc_html( $this->title ) );
		}
	}

	/**
	 * Output the table head.
	 */
	public function output_headers(): void {
		if ( empty( $this->headers ) ) {
			return;
		}

		?>
		<thead>
			<tr>
				<?php
				array_map(
					fn ( $header ) => printf( '<th>%1$s</th>', esc_html( $header ) ),
					$this->headers
				);
				?>
			</tr>
		</thead>
		<?php
	}

	/**
	 * Output the table body.
	 */
	public function output_data(): void {
		if ( empty( $this->data ) ) {
			return;
		}

		?>
		<tbody>
			<?php
			array_map(
				function ( $row ) {
					echo '<tr>';
					array_map(
						fn ( $data ) => printf( '<td>%s</td>', $this->format_value_for_output( $data ) ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						$row,
					);
				},
				$this->data,
			)
			?>
		</tbody>
		<?php
	}

	/**
	 * Calculate the max height of a pre element before it is collapsed.
	 *
	 * @return int
	 */
	public static function get_max_pre_height(): int {
		/**
		 * Filter the max height of a pre element before it is collapsed
		 * (in pixels) with a default of 400px and a minimum of 100px.
		 *
		 * @param int $max_pre_height The max height of a pre element before it is collapsed.
		 */
		return max( 100, (int) apply_filters( 'meta_inspector_max_pre_height', 400 ) );
	}

	/**
	 * Output some inline CSS.
	 */
	public static function output_footer(): void {
		?>
		<style>
			/* Users and terms have no panel, so their values are on the gray page. */
			.meta-inspector {
				--meta-inspector-background: #fff;
			}
			.postbox .meta-inspector {
				--meta-inspector-background: #f6f7f7;
			}
			.meta-inspector table {
				border-collapse: separate;
				border-spacing: 0 2px;
				table-layout: fixed;
				text-align: left;
				width: 100%;
			}
			.meta-inspector table thead th {
				padding: 0 10px 4px;
			}
			.meta-inspector table tbody tr td {
				padding: 10px;
				background: var(--meta-inspector-background);
				line-height: 1.5rem;
				word-wrap: break-word;
				vertical-align: baseline;
				position: relative;
			}
			/* What the row is about, in line with the title of the panel. */
			.meta-inspector table tr > :first-child {
				background: none;
				padding-left: 0;
				width: 33%;
			}
			.meta-inspector table tbody tr td:first-child {
				font-family: Menlo, Consolas, monaco, monospace;
				user-select: all;
			}
			.meta-inspector table tbody tr td:hover button,
			.meta-inspector table tbody tr td button:focus-visible {
				opacity: 1;
			}
			.meta-inspector pre {
				margin: 0;
				white-space: pre-wrap;
			}
			.meta-inspector pre.collapsed {
				max-height: <?php echo (int) self::get_max_pre_height(); ?>px;
				overflow: hidden;
			}
			.meta-inspector pre.collapsed::after {
				background: linear-gradient( to bottom, transparent, var(--meta-inspector-background) );
				bottom: 0;
				content: '';
				height: 100px;
				left: 0;
				position: absolute;
				right: 0;
				z-index: 1;
			}
			/* Makes room for the expand button, so that no text is behind it. */
			.meta-inspector td:hover pre.collapsed::after,
			.meta-inspector td:has(button:focus-visible) pre.collapsed::after {
				background: linear-gradient( to bottom, transparent, var(--meta-inspector-background) calc(100% - 45px) );
			}
			.meta-inspector pre.expanded {
				max-height: none;
			}
			/* The colors and borders of the buttons come from WordPress. */
			.meta-inspector td button.copy-button {
				align-items: center;
				background: #fff;
				display: inline-flex;
				height: 30px;
				justify-content: center;
				min-height: 0;
				opacity: 0;
				position: absolute;
				right: 7px;
				top: 7px;
				transition: all 500ms ease;
				width: 30px;
				z-index: 3;
			}
			/* WordPress's padding for small buttons would squeeze the icon. */
			.meta-inspector td button.button.copy-button {
				padding: 0;
			}
			.meta-inspector td button.copy-button.copied {
				color: #005c12;
			}
			.meta-inspector td button.copy-button:not(.copied) svg.success {
				display: none;
			}
			.meta-inspector td button.copy-button.copied svg:not(.success) {
				display: none;
			}
			/* On top of the value, so that the button never moves its text. */
			.meta-inspector .expand-area {
				align-items: flex-end;
				display: flex;
				inset: 0;
				justify-content: center;
				pointer-events: none;
				position: absolute;
				z-index: 2;
			}
			/* Keeps "Collapse" on screen while reading a long value. */
			.meta-inspector td button.expand-link {
				background: #fff;
				bottom: 8px;
				box-shadow: 0 0 0 4px var(--meta-inspector-background);
				margin-bottom: 8px;
				opacity: 0;
				pointer-events: auto;
				position: sticky;
				transition: opacity 500ms ease;
			}
		</style>
		<script type="text/javascript">
			var setupMetaInspector = function() {
				var copyButtons = document.querySelectorAll('.meta-inspector button.copy-button')
				copyButtons.forEach(function(button) {
					button.addEventListener('click', function (event) {
						var pre = this.parentNode.querySelector('pre');

						navigator.clipboard.writeText(pre ? pre.innerText : this.parentNode.innerText);
						this.classList.add('copied');

						var previousLabel = this.getAttribute('aria-label');
						this.setAttribute('aria-label', <?php echo wp_json_encode( __( 'Copied', 'meta-inspector' ) ); ?>);

						setTimeout(function() {
							button.classList.remove('copied');
							button.setAttribute('aria-label', previousLabel);
						}, 3000);
					});
				});

				var maxPreHeight = <?php echo (int) self::get_max_pre_height(); ?>;

				// Collapse pre elements that are taller than the max height.
				var setupValue = function(pre) {
					var cell = pre.parentNode;
					var expandLink = cell.querySelector('.expand-link');

					if (pre.clientHeight < maxPreHeight) {
						// Remove the expand link if the pre element is not tall enough.
						if (expandLink) {
							expandLink.parentNode.remove();
						}

						return;
					}

					var setCollapsed = function(collapsed) {
						pre.classList.toggle('collapsed', collapsed);
						pre.classList.toggle('expanded', !collapsed);

						if (expandLink) {
							expandLink.setAttribute('aria-expanded', String(!collapsed));
							expandLink.textContent = collapsed
								? <?php echo wp_json_encode( __( 'Expand', 'meta-inspector' ) ); ?>
								: <?php echo wp_json_encode( __( 'Collapse', 'meta-inspector' ) ); ?>;
						}
					};

					setCollapsed(true);

					if (expandLink) {
						expandLink.addEventListener('click', function() {
							var collapse = pre.classList.contains('expanded');

							setCollapsed(collapse);

							// Don't leave the reader far below a value they just closed.
							if (collapse) {
								cell.scrollIntoView({ block: 'nearest' });
							}
						});
					}

					// Only expands, so that the text of an expanded value can be selected.
					pre.addEventListener('click', function() {
						if (this.classList.contains('collapsed')) {
							setCollapsed(false);
						}
					});
				};

				// A value has no height until its panel is open, so wait for that.
				var observer = new ResizeObserver(function(entries) {
					entries.forEach(function(entry) {
						if (entry.target.clientHeight > 0) {
							observer.unobserve(entry.target);
							setupValue(entry.target);
						}
					});
				});

				document.querySelectorAll('.meta-inspector pre').forEach(function(pre) {
					observer.observe(pre);
				});
			};

			document.addEventListener('DOMContentLoaded', function() {
				// Handle Gutenberg loading meta boxes a bit slower.
				if (document.querySelector('.block-editor-page')) {
					const unsubscribeListener = wp.data.subscribe(() => {
						if (
							wp.data.select('core/edit-post').areMetaBoxesInitialized()
							&& document.querySelector('.edit-post-meta-boxes-area__container')
						) {
							setTimeout(setupMetaInspector, 1);
							unsubscribeListener();
						}
					});
				} else {
					setupMetaInspector();
				}
			});
		</script>
		<?php
	}

	/**
	 * Output a formatted cell value.
	 *
	 * For scalar values, this will use var_export() to improve readability. For
	 * JSON, this will use json_encode() to improve readability.
	 *
	 * @param mixed $value Cell value.
	 * @return string
	 */
	protected function format_value_for_output( $value ): string {
		$copy_button_label = esc_attr__( 'Copy to clipboard', 'meta-inspector' );
		$copy_button       = <<<HTML
			<button type="button" class="button button-small copy-button" aria-label="{$copy_button_label}" title="{$copy_button_label}">
				<svg width="15" height="15" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><!--! Font Awesome Free 6.4.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free (Icons: CC BY 4.0, Fonts: SIL OFL 1.1, Code: MIT License) Copyright 2023 Fonticons, Inc. --><path d="M448 384H256c-35.3 0-64-28.7-64-64V64c0-35.3 28.7-64 64-64H396.1c12.7 0 24.9 5.1 33.9 14.1l67.9 67.9c9 9 14.1 21.2 14.1 33.9V320c0 35.3-28.7 64-64 64zM64 128h96v48H64c-8.8 0-16 7.2-16 16V448c0 8.8 7.2 16 16 16H256c8.8 0 16-7.2 16-16V416h48v32c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V192c0-35.3 28.7-64 64-64z"/></svg>
				<svg class="success" width="15" height="15" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><!-- Font Awesome Free 5.15.4 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free (Icons: CC BY 4.0, Fonts: SIL OFL 1.1, Code: MIT License) --><path d="M256 8C119.033 8 8 119.033 8 256s111.033 248 248 248 248-111.033 248-248S392.967 8 256 8zm0 48c110.532 0 200 89.451 200 200 0 110.532-89.451 200-200 200-110.532 0-200-89.451-200-200 0-110.532 89.451-200 200-200m140.204 130.267l-22.536-22.718c-4.667-4.705-12.265-4.736-16.97-.068L215.346 303.697l-59.792-60.277c-4.667-4.705-12.265-4.736-16.97-.069l-22.719 22.536c-4.705 4.667-4.736 12.265-.068 16.971l90.781 91.516c4.667 4.705 12.265 4.736 16.97.068l172.589-171.204c4.704-4.668 4.734-12.266.067-16.971z"></path></svg>
			</button>
		HTML;

		// Don't show the copy button for empty string values.
		$copy_button = '' !== $value ? $copy_button : '';

		$expand_button = '<div class="expand-area"><button type="button" class="button button-small expand-link" aria-expanded="false">' . esc_html__( 'Expand', 'meta-inspector' ) . '</button></div>';

		if ( is_string( $value ) && ! is_numeric( $value ) ) {
			// Try to decode JSON and pretty-print it.
			$json = json_decode( $value, true );

			if ( json_last_error() === JSON_ERROR_NONE ) {
				$pretty_json = json_encode( $json, JSON_PRETTY_PRINT ); // phpcs:ignore WordPress.WP.AlternativeFunctions.json_encode_json_encode

				if ( false !== $pretty_json ) {
					return $copy_button . $expand_button . '<pre>' . esc_html( $pretty_json ) . '</pre>';
				}
			}
		}

		if ( is_scalar( $value ) ) {
			return $copy_button . esc_html( (string) $value );
		}

		return $copy_button . $expand_button . '<pre>' . esc_html( var_export( $value, true ) ) . '</pre>'; // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_var_export
	}
}
