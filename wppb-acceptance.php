<?php
/**
 * Plugin Name:       WPPB Acceptance
 * Description:       WPPB Acceptance — generated from wp-plugin-base.
 * Version:           0.2.0
 * Requires at least: 6.6
 * Requires PHP:      8.0
 * Author:            quasipapa
 * Copyright:         2026 quasipapa
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
 * Text Domain:       wppb-acceptance
 * Domain Path:       /languages
 * Update URI:        https://github.com/quasipapa/wppb-acceptance
 *
 * @package WPPBACCEPTANCE
 */

defined( 'ABSPATH' ) || exit;

define(
	'WPPB_ACCEPTANCE_VERSION',
	'0.2.0'
);

define(
	'WPPB_ACCEPTANCE_PLUGIN_DIR',
	plugin_dir_path( __FILE__ )
);

/**
 * Register the example block and its metadata-defined assets.
 *
 * @return void
 */
function wppb_acceptance_register_block(): void {
	load_plugin_textdomain(
		'wppb-acceptance',
		false,
		dirname( plugin_basename( __FILE__ ) ) . '/languages'
	);

	$block_type     = register_block_type( WPPB_ACCEPTANCE_PLUGIN_DIR . 'build' );
	$script_handles = array_merge(
		$block_type && isset( $block_type->editor_script_handles ) ? $block_type->editor_script_handles : array(),
		$block_type && isset( $block_type->view_script_handles ) ? $block_type->view_script_handles : array()
	);

	foreach ( $script_handles as $script_handle ) {
		wp_set_script_translations(
			$script_handle,
			'wppb-acceptance',
			WPPB_ACCEPTANCE_PLUGIN_DIR . 'languages'
		);
	}
}

add_action( 'init', 'wppb_acceptance_register_block' );
