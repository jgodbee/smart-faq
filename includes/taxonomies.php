<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function jg_smart_faq_register_taxonomy() {
	$labels = array(
		'name'              => __( 'FAQ Topics', 'jg-smart-faq' ),
		'singular_name'     => __( 'FAQ Topic', 'jg-smart-faq' ),
		'search_items'      => __( 'Search FAQ Topics', 'jg-smart-faq' ),
		'all_items'         => __( 'All FAQ Topics', 'jg-smart-faq' ),
		'parent_item'       => __( 'Parent FAQ Topic', 'jg-smart-faq' ),
		'parent_item_colon' => __( 'Parent FAQ Topic:', 'jg-smart-faq' ),
		'edit_item'         => __( 'Edit FAQ Topic', 'jg-smart-faq' ),
		'update_item'       => __( 'Update FAQ Topic', 'jg-smart-faq' ),
		'add_new_item'      => __( 'Add New FAQ Topic', 'jg-smart-faq' ),
		'new_item_name'     => __( 'New FAQ Topic Name', 'jg-smart-faq' ),
		'menu_name'         => __( 'FAQ Topics', 'jg-smart-faq' ),
	);

	$args = array(
		'hierarchical'      => true,
		'labels'            => $labels,
		'show_ui'           => true,
		'show_admin_column' => true,
		'show_in_rest'      => true,
		'query_var'         => true,
		'rewrite'           => array( 'slug' => 'faq-topic' ),
	);

	register_taxonomy( 'jg_smart_faq_topic', array( 'jg_smart_faq' ), $args );
}
add_action( 'init', 'jg_smart_faq_register_taxonomy' );
