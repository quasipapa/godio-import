<?php
/**
 * Plugin Name:       GoDiO Import
 * Description:       GoDiO Import — generated from wp-plugin-base.
 * Version:           0.1.0
 * Requires at least: 6.6
 * Requires PHP:      8.0
 * Author:            quasipapa
 * Copyright:         2026 quasipapa
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
 * Text Domain:       godio-import
 * Domain Path:       /languages
 * Update URI:        https://github.com/quasipapa/godio-import
 *
 * @package GODIO_IMPORT
 */

defined( 'ABSPATH' ) || exit;

define(
	'GODIO_IMPORT_VERSION',
	'0.1.0'
);

define(
	'GODIO_IMPORT_PLUGIN_DIR',
	plugin_dir_path( __FILE__ )
);

/**
 * Register the example block and its metadata-defined assets.
 *
 * @return void
 */
function godio_import_register_block(): void {
	load_plugin_textdomain(
		'godio-import',
		false,
		dirname( plugin_basename( __FILE__ ) ) . '/languages'
	);

	$block_type     = register_block_type( GODIO_IMPORT_PLUGIN_DIR . 'build' );
	$script_handles = array_merge(
		$block_type && isset( $block_type->editor_script_handles ) ? $block_type->editor_script_handles : array(),
		$block_type && isset( $block_type->view_script_handles ) ? $block_type->view_script_handles : array()
	);

	foreach ( $script_handles as $script_handle ) {
		wp_set_script_translations(
			$script_handle,
			'godio-import',
			GODIO_IMPORT_PLUGIN_DIR . 'languages'
		);
	}
}

add_action( 'init', 'godio_import_register_block' );
