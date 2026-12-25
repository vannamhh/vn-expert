<?php
/**
 * Plugin Name: VN Expert
 * Plugin URI: https://github.com/vannamhh/vn-expert
 * Description: Custom expert shortcode for Flatsome theme
 * Version: 2.2.1
 * Author: Hoang Nam
 * Author URI: https://github.com/vannamhh
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
 * Text Domain: vn-expert
 * Domain Path: /languages
 *
 * @package vn-expert
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Initialize plugin.
 *
 * @return void
 */
function vn_expert_init() {
	require_once plugin_dir_path( __FILE__ ) . 'inc/class-vn-expert-plugin.php';
	new VN_Expert_Plugin();
}
add_action( 'after_setup_theme', 'vn_expert_init' );
