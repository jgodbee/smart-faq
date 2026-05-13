<?php
/**
 * Styling admin page.
 *
 * @package JGSmartFAQ
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function jg_smart_faq_register_styling_page() {
	add_submenu_page(
		'edit.php?post_type=jg_smart_faq',
		__( 'Styling', 'jg-smart-faq' ),
		__( 'Styling', 'jg-smart-faq' ),
		'manage_options',
		'jg-smart-faq-styling',
		'jg_smart_faq_render_styling_page'
	);
}
add_action( 'admin_menu', 'jg_smart_faq_register_styling_page' );

function jg_smart_faq_render_styling_page() {
	$classes = [
		'.jg-smart-faq'                    => 'Main FAQ block wrapper.',
		'.jg-smart-faq__search-wrap'       => 'Search field wrapper.',
		'.jg-smart-faq__search'            => 'Search input.',
		'.jg-smart-faq__filters'           => 'Topic filter button wrapper.',
		'.jg-smart-faq__filter'            => 'Individual topic filter button.',
		'.jg-smart-faq__filter.is-active'  => 'Active topic filter button.',
		'.jg-smart-faq__items'             => 'FAQ item list wrapper.',
		'.jg-smart-faq__item'              => 'Individual FAQ item.',
		'.jg-smart-faq__question'          => 'FAQ question button.',
		'.jg-smart-faq__question-text'     => 'FAQ question text.',
		'.jg-smart-faq__icon'              => 'Accordion icon.',
		'.jg-smart-faq__answer'            => 'FAQ answer panel.',
		'.jg-smart-faq__answer-inner'      => 'Inner answer content wrapper.',
		'.jg-smart-faq__no-results'        => 'No results message.',
	];

	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Smart FAQ Styling', 'jg-smart-faq' ); ?></h1>

		<p>
			<?php esc_html_e( 'Use these CSS classes to override the default Smart FAQ styles in your theme or custom CSS area.', 'jg-smart-faq' ); ?>
		</p>

		<table class="widefat striped">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Class', 'jg-smart-faq' ); ?></th>
					<th><?php esc_html_e( 'Description', 'jg-smart-faq' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $classes as $class => $description ) : ?>
					<tr>
						<td><code><?php echo esc_html( $class ); ?></code></td>
						<td><?php echo esc_html( $description ); ?></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
	<?php
}
