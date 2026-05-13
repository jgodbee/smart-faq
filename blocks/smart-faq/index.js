(function (wp) {
	const { registerBlockType } = wp.blocks;
	const { InspectorControls, useBlockProps } = wp.blockEditor;
	const { PanelBody, ToggleControl, TextControl, SelectControl, RangeControl, CheckboxControl, Notice } = wp.components;
	const { useSelect } = wp.data;
	const { createElement: el } = wp.element;
	const __ = wp.i18n.__;

	registerBlockType('jg/smart-faq', {
		title: __('Smart FAQ', 'jg-smart-faq'),
		icon: 'editor-help',
		category: 'widgets',
		edit: function (props) {
			const { attributes, setAttributes } = props;
			const {
				topicIds = [],
				showSearch = true,
				showTopicFilters = false,
				searchPlaceholder = __('Search FAQs...', 'jg-smart-faq'),
				openFirst = false,
				limit = 0,
				orderBy = 'menu_order',
				order = 'ASC'
			} = attributes;

			const blockProps = useBlockProps({ className: 'jg-smart-faq-editor' });

			const topics = useSelect(function (select) {
				return select('core').getEntityRecords('taxonomy', 'jg_smart_faq_topic', {
					per_page: -1,
					hide_empty: false
				});
			}, []);

			const toggleTopic = function (termId, checked) {
				const currentIds = Array.isArray(topicIds) ? topicIds : [];
				if (checked) {
					setAttributes({ topicIds: Array.from(new Set([].concat(currentIds, [termId]))) });
				} else {
					setAttributes({ topicIds: currentIds.filter(function (id) { return id !== termId; }) });
				}
			};

			return el(
				'div',
				blockProps,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __('FAQ Display Settings', 'jg-smart-faq'), initialOpen: true },
						el(ToggleControl, {
							label: __('Show search field', 'jg-smart-faq'),
							checked: !!showSearch,
							onChange: function (value) { setAttributes({ showSearch: value }); }
						}),
						showSearch ? el(TextControl, {
							label: __('Search placeholder', 'jg-smart-faq'),
							value: searchPlaceholder,
							onChange: function (value) { setAttributes({ searchPlaceholder: value }); }
						}) : null,
						el(ToggleControl, {
							label: __('Show topic filter buttons', 'jg-smart-faq'),
							checked: !!showTopicFilters,
							onChange: function (value) { setAttributes({ showTopicFilters: value }); }
						}),
						el(ToggleControl, {
							label: __('Open first FAQ by default', 'jg-smart-faq'),
							checked: !!openFirst,
							onChange: function (value) { setAttributes({ openFirst: value }); }
						}),
						el(RangeControl, {
							label: __('Limit FAQs', 'jg-smart-faq'),
							help: __('Use 0 to show all matching FAQs.', 'jg-smart-faq'),
							value: limit,
							min: 0,
							max: 50,
							onChange: function (value) { setAttributes({ limit: value }); }
						}),
						el(SelectControl, {
							label: __('Order by', 'jg-smart-faq'),
							value: orderBy,
							options: [
								{ label: __('Menu order', 'jg-smart-faq'), value: 'menu_order' },
								{ label: __('Title', 'jg-smart-faq'), value: 'title' },
								{ label: __('Date', 'jg-smart-faq'), value: 'date' }
							],
							onChange: function (value) { setAttributes({ orderBy: value }); }
						}),
						el(SelectControl, {
							label: __('Order', 'jg-smart-faq'),
							value: order,
							options: [
								{ label: __('Ascending', 'jg-smart-faq'), value: 'ASC' },
								{ label: __('Descending', 'jg-smart-faq'), value: 'DESC' }
							],
							onChange: function (value) { setAttributes({ order: value }); }
						})
					),
					el(
						PanelBody,
						{ title: __('FAQ Topics', 'jg-smart-faq'), initialOpen: false },
						!topics ? el('p', null, __('Loading topics...', 'jg-smart-faq')) : null,
						topics && topics.length === 0 ? el(Notice, { status: 'info', isDismissible: false }, __('No FAQ topics found yet. Add topics under Smart FAQs → FAQ Topics.', 'jg-smart-faq')) : null,
						topics && topics.length > 0 ? el('p', null, __('Select no topics to show all FAQs.', 'jg-smart-faq')) : null,
						topics && topics.map(function (topic) {
							return el(CheckboxControl, {
								key: topic.id,
								label: topic.name,
								checked: topicIds.includes(topic.id),
								onChange: function (checked) { toggleTopic(topic.id, checked); }
							});
						})
					)
				),
				el('div', { className: 'jg-smart-faq-editor__preview' },
				el('div', { className: 'jg-smart-faq-identifier' }, __('Smart FAQ', 'jg-smart-faq')),
					el('p', null, __('This block renders FAQ posts dynamically on the frontend.', 'jg-smart-faq')),
					el('ul', null,
						el('li', null, showSearch ? __('Search enabled', 'jg-smart-faq') : __('Search disabled', 'jg-smart-faq')),
						el('li', null, showTopicFilters ? __('Topic filters enabled', 'jg-smart-faq') : __('Topic filters disabled', 'jg-smart-faq')),
						el('li', null, topicIds.length ? topicIds.length + ' ' + __('topic(s) selected', 'jg-smart-faq') : __('Showing all topics', 'jg-smart-faq'))
					)
				)
			);
		},
		save: function () {
			return null;
		}
	});
})(window.wp);
