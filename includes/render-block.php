<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function jg_smart_faq_render_block( $attributes ) {
	$topic_ids          = isset( $attributes['topicIds'] ) && is_array( $attributes['topicIds'] ) ? array_map( 'absint', $attributes['topicIds'] ) : array();
	$show_search        = isset( $attributes['showSearch'] ) ? (bool) $attributes['showSearch'] : true;
	$show_topic_filters = isset( $attributes['showTopicFilters'] ) ? (bool) $attributes['showTopicFilters'] : false;
	$search_placeholder = isset( $attributes['searchPlaceholder'] ) ? sanitize_text_field( $attributes['searchPlaceholder'] ) : __( 'Search FAQs...', 'jg-smart-faq' );
	$open_first         = isset( $attributes['openFirst'] ) ? (bool) $attributes['openFirst'] : false;
	$limit              = isset( $attributes['limit'] ) ? absint( $attributes['limit'] ) : 0;
	$order_by           = isset( $attributes['orderBy'] ) ? sanitize_key( $attributes['orderBy'] ) : 'menu_order';
	$order              = isset( $attributes['order'] ) && 'DESC' === strtoupper( $attributes['order'] ) ? 'DESC' : 'ASC';

	$allowed_orderby = array( 'menu_order', 'title', 'date' );
	if ( ! in_array( $order_by, $allowed_orderby, true ) ) {
		$order_by = 'menu_order';
	}

	$args = array(
		'post_type'      => 'jg_smart_faq',
		'post_status'    => 'publish',
		'posts_per_page' => $limit > 0 ? $limit : -1,
		'orderby'        => $order_by,
		'order'          => $order,
	);

	if ( ! empty( $topic_ids ) ) {
		$args['tax_query'] = array(
			array(
				'taxonomy' => 'jg_smart_faq_topic',
				'field'    => 'term_id',
				'terms'    => $topic_ids,
			),
		);
	}

	$query = new WP_Query( $args );

	if ( ! $query->have_posts() ) {
		return '<div class="jg-smart-faq"><p class="jg-smart-faq__empty">' . esc_html__( 'No FAQs found.', 'jg-smart-faq' ) . '</p></div>';
	}

	$block_id = 'jg-smart-faq-' . wp_unique_id();
	$filter_terms = array();

	if ( $show_topic_filters ) {
		$filter_args = array(
			'taxonomy'   => 'jg_smart_faq_topic',
			'hide_empty' => true,
		);

		if ( ! empty( $topic_ids ) ) {
			$filter_args['include'] = $topic_ids;
		}

		$filter_terms = get_terms( $filter_args );
	}

	ob_start();
	?>
	<div id="<?php echo esc_attr( $block_id ); ?>" class="jg-smart-faq" data-jg-smart-faq>
		<?php if ( $show_search ) : ?>
			<div class="jg-smart-faq__search-wrap">
				<label class="screen-reader-text" for="<?php echo esc_attr( $block_id ); ?>-search"><?php esc_html_e( 'Search FAQs', 'jg-smart-faq' ); ?></label>
				<input id="<?php echo esc_attr( $block_id ); ?>-search" class="jg-smart-faq__search" type="search" placeholder="<?php echo esc_attr( $search_placeholder ); ?>" data-jg-smart-faq-search>
			</div>
		<?php endif; ?>

		<?php if ( $show_topic_filters && ! is_wp_error( $filter_terms ) && ! empty( $filter_terms ) ) : ?>
			<div class="jg-smart-faq__filters" aria-label="<?php esc_attr_e( 'FAQ topic filters', 'jg-smart-faq' ); ?>">
				<button type="button" class="jg-smart-faq__filter is-active" data-jg-smart-faq-filter="all"><?php esc_html_e( 'All', 'jg-smart-faq' ); ?></button>
				<?php foreach ( $filter_terms as $term ) : ?>
					<button type="button" class="jg-smart-faq__filter" data-jg-smart-faq-filter="<?php echo esc_attr( $term->slug ); ?>"><?php echo esc_html( $term->name ); ?></button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<div class="jg-smart-faq__items" data-jg-smart-faq-items>
			<?php
			$index = 0;
			while ( $query->have_posts() ) :
				$query->the_post();
				$faq_id   = get_the_ID();
				$terms    = get_the_terms( $faq_id, 'jg_smart_faq_topic' );
				$keywords = get_post_meta( $faq_id, '_jg_smart_faq_keywords', true );
				$term_names = array();
				$term_slugs = array();

				if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
					foreach ( $terms as $term ) {
						$term_names[] = $term->name;
						$term_slugs[] = $term->slug;
					}
				}

				$search_text = implode( ' ', array( get_the_title(), wp_strip_all_tags( get_the_content() ), $keywords, implode( ' ', $term_names ) ) );
				$is_open = $open_first && 0 === $index;
				$button_id = $block_id . '-button-' . $faq_id;
				$panel_id  = $block_id . '-panel-' . $faq_id;
				?>
				<div class="jg-smart-faq__item" data-jg-smart-faq-item data-jg-smart-faq-topics="<?php echo esc_attr( implode( ' ', $term_slugs ) ); ?>" data-jg-smart-faq-search-text="<?php echo esc_attr( strtolower( $search_text ) ); ?>">
					<h3 class="jg-smart-faq__question">
						<button id="<?php echo esc_attr( $button_id ); ?>" class="jg-smart-faq__toggle" type="button" aria-expanded="<?php echo $is_open ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( $panel_id ); ?>" data-jg-smart-faq-toggle>
							<span class="jg-smart-faq__question-text"><?php the_title(); ?></span>
							<span class="jg-smart-faq__icon" aria-hidden="true"></span>
						</button>
					</h3>
					<div id="<?php echo esc_attr( $panel_id ); ?>" class="jg-smart-faq__answer" role="region" aria-labelledby="<?php echo esc_attr( $button_id ); ?>" <?php echo $is_open ? '' : 'hidden'; ?>>
						<div class="jg-smart-faq__answer-inner">
							<?php the_content(); ?>
						</div>
					</div>
				</div>
				<?php
				$index++;
			endwhile;
			wp_reset_postdata();
			?>
		</div>

		<p class="jg-smart-faq__no-results" data-jg-smart-faq-no-results hidden><?php esc_html_e( 'No items match your search.', 'jg-smart-faq' ); ?></p>
	</div>
	<?php

	return ob_get_clean();
}
