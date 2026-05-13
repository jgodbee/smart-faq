<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function jg_smart_faq_register_meta() {
	register_post_meta(
		'jg_smart_faq',
		'_jg_smart_faq_keywords',
		array(
			'type'              => 'string',
			'single'            => true,
			'sanitize_callback' => 'sanitize_text_field',
			'show_in_rest'      => true,
			'auth_callback'     => function() {
				return current_user_can( 'edit_posts' );
			},
		)
	);
}
add_action( 'init', 'jg_smart_faq_register_meta' );

function jg_smart_faq_add_meta_box() {
	add_meta_box(
		'jg-smart-faq-keywords',
		__( 'Search Keywords', 'jg-smart-faq' ),
		'jg_smart_faq_render_keywords_meta_box',
		'jg_smart_faq',
		'side',
		'default'
	);
}
add_action( 'add_meta_boxes', 'jg_smart_faq_add_meta_box' );

function jg_smart_faq_render_keywords_meta_box( $post ) {
	wp_nonce_field( 'jg_smart_faq_save_keywords', 'jg_smart_faq_keywords_nonce' );
	$value = get_post_meta( $post->ID, '_jg_smart_faq_keywords', true );
	?>
	<p>
		<label for="jg-smart-faq-keywords">
			<?php esc_html_e( 'Optional keywords to improve frontend search matching.', 'jg-smart-faq' ); ?>
		</label>
	</p>
	<textarea id="jg-smart-faq-keywords" name="jg_smart_faq_keywords" rows="5" style="width:100%;"><?php echo esc_textarea( $value ); ?></textarea>
	<?php
}

function jg_smart_faq_save_keywords_meta( $post_id ) {
	if ( ! isset( $_POST['jg_smart_faq_keywords_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['jg_smart_faq_keywords_nonce'] ) ), 'jg_smart_faq_save_keywords' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['jg_smart_faq_keywords'] ) ) {
		update_post_meta( $post_id, '_jg_smart_faq_keywords', sanitize_text_field( wp_unslash( $_POST['jg_smart_faq_keywords'] ) ) );
	}
}
add_action( 'save_post_jg_smart_faq', 'jg_smart_faq_save_keywords_meta' );
