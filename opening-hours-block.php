<?php
/**
 * Plugin Name:       Opening Hours Block
 * Description:       A block that shows a business's weekly hours and whether it is open now.
 * Version:           0.1.0
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * License:           GPL-2.0-or-later
 * Text Domain:       opening-hours-block
 *
 * @package OpeningHoursBlock
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/includes/schedule.php';

/**
 * Register the block from its block.json file.
 */
function ohb_register_block() {
	register_block_type( __DIR__ . '/blocks/opening-hours' );
}
add_action( 'init', 'ohb_register_block' );
