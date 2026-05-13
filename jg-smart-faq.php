<?php
/**
 * Plugin Name: JG Smart FAQ
 * Description: Lightweight reusable FAQ plugin with topics, keyword metadata, a dynamic Gutenberg block, accordion display, and frontend live search.
 * Version: 0.1.2
 * Author: Joe Godbee
 * Text Domain: jg-smart-faq
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'JG_SMART_FAQ_VERSION', '0.1.2' );
define( 'JG_SMART_FAQ_PLUGIN_FILE', __FILE__ );
define( 'JG_SMART_FAQ_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'JG_SMART_FAQ_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

require_once JG_SMART_FAQ_PLUGIN_DIR . 'includes/post-types.php';
require_once JG_SMART_FAQ_PLUGIN_DIR . 'includes/taxonomies.php';
require_once JG_SMART_FAQ_PLUGIN_DIR . 'includes/meta.php';
require_once JG_SMART_FAQ_PLUGIN_DIR . 'includes/render-block.php';
require_once JG_SMART_FAQ_PLUGIN_DIR . 'includes/admin-styling.php';

function jg_smart_faq_register_block() {
	register_block_type(
		JG_SMART_FAQ_PLUGIN_DIR . 'blocks/smart-faq',
		array(
			'render_callback' => 'jg_smart_faq_render_block',
		)
	);
}
add_action( 'init', 'jg_smart_faq_register_block' );

function jg_smart_faq_activate() {
	jg_smart_faq_register_post_type();
	jg_smart_faq_register_taxonomy();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'jg_smart_faq_activate' );

function jg_smart_faq_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'jg_smart_faq_deactivate' );
