<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function jg_smart_faq_register_post_type() {
	$labels = array(
		'name'                  => __( 'FAQs', 'jg-smart-faq' ),
		'singular_name'         => __( 'FAQ', 'jg-smart-faq' ),
		'menu_name'             => __( 'Smart FAQs', 'jg-smart-faq' ),
		'name_admin_bar'        => __( 'FAQ', 'jg-smart-faq' ),
		'add_new'               => __( 'Add New', 'jg-smart-faq' ),
		'add_new_item'          => __( 'Add New FAQ', 'jg-smart-faq' ),
		'new_item'              => __( 'New FAQ', 'jg-smart-faq' ),
		'edit_item'             => __( 'Edit FAQ', 'jg-smart-faq' ),
		'view_item'             => __( 'View FAQ', 'jg-smart-faq' ),
		'all_items'             => __( 'All FAQs', 'jg-smart-faq' ),
		'search_items'          => __( 'Search FAQs', 'jg-smart-faq' ),
		'not_found'             => __( 'No FAQs found.', 'jg-smart-faq' ),
		'not_found_in_trash'    => __( 'No FAQs found in Trash.', 'jg-smart-faq' ),
	);

	$args = array(
		'labels'             => $labels,
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'show_in_rest'       => true,
		'query_var'          => true,
		'rewrite'            => array( 'slug' => 'faqs' ),
		'capability_type'    => 'post',
		'has_archive'        => false,
		'hierarchical'       => false,
		'menu_position'      => 20,
		'menu_icon'          => 'dashicons-editor-help',
		'supports'           => array( 'title', 'editor', 'excerpt', 'page-attributes' ),
	);

	register_post_type( 'jg_smart_faq', $args );
}
add_action( 'init', 'jg_smart_faq_register_post_type' );
