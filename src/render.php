<?php
/**
 * Render the example block.
 *
 * @var array $attributes Block attributes.
 *
 * @package GODIO_IMPORT
 */

defined( 'ABSPATH' ) || exit;

$godio_import_message = isset( $attributes['message'] ) ? (string) $attributes['message'] : '';
?>
<div <?php echo get_block_wrapper_attributes(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wrapper attributes are escaped by WordPress. ?>>
	<?php echo esc_html( $godio_import_message ); ?>
</div>
