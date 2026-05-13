(function () {
	function initSmartFaq(root) {
		const searchInput = root.querySelector('[data-jg-smart-faq-search]');
		const items = Array.from(root.querySelectorAll('[data-jg-smart-faq-item]'));
		const filterButtons = Array.from(root.querySelectorAll('[data-jg-smart-faq-filter]'));
		const noResults = root.querySelector('[data-jg-smart-faq-no-results]');
		let activeTopic = 'all';

		function normalize(value) {
			return String(value || '')
				.toLowerCase()
				.trim()
				.replace(/[^\w\s]/g, ' ');
		}

		function normalizeWord(word) {
			return normalize(word)
				.replace(/ies$/, 'y')
				.replace(/s$/, '');
		}

		function getSearchWords(value) {
			return normalize(value)
				.split(/\s+/)
				.map(normalizeWord)
				.filter(Boolean);
		}

		function applyFilters() {
			const queryWords = getSearchWords(searchInput ? searchInput.value : '');
			let visibleCount = 0;

			items.forEach(function (item) {
				const searchWords = getSearchWords(item.getAttribute('data-jg-smart-faq-search-text'));
				const searchText = searchWords.join(' ');
				const topics = normalize(item.getAttribute('data-jg-smart-faq-topics')).split(/\s+/);

				const matchesSearch = queryWords.length === 0 || queryWords.every(function (word) {
					return searchText.indexOf(word) !== -1;
				});

				const matchesTopic = activeTopic === 'all' || topics.indexOf(activeTopic) !== -1;
				const isVisible = matchesSearch && matchesTopic;

				item.hidden = !isVisible;

				if (isVisible) {
					visibleCount++;
				}
			});

			if (noResults) {
				noResults.hidden = visibleCount !== 0;
			}
		}

		root.addEventListener('click', function (event) {
			const toggle = event.target.closest('[data-jg-smart-faq-toggle]');
			if (toggle && root.contains(toggle)) {
				const panel = document.getElementById(toggle.getAttribute('aria-controls'));
				const isOpen = toggle.getAttribute('aria-expanded') === 'true';
				toggle.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
				if (panel) {
					if (isOpen) {
						panel.style.maxHeight = panel.scrollHeight + 'px';
						requestAnimationFrame(function () {
							panel.style.maxHeight = '0px';
							panel.classList.remove('is-open');
						});
					} else {
						panel.hidden = false;
						panel.classList.add('is-open');
						panel.style.maxHeight = '0px';
						requestAnimationFrame(function () {
							panel.style.maxHeight = panel.scrollHeight + 'px';
						});
					}
				}
			}

			const filter = event.target.closest('[data-jg-smart-faq-filter]');
			if (filter && root.contains(filter)) {
				activeTopic = filter.getAttribute('data-jg-smart-faq-filter') || 'all';
				filterButtons.forEach(function (button) {
					button.classList.toggle('is-active', button === filter);
				});
				applyFilters();
			}
		});

		items.forEach(function (item) {
			const panel = item.querySelector('.jg-smart-faq__answer');

			if (!panel) {
				return;
			}

			panel.addEventListener('transitionend', function () {

				if (!panel.classList.contains('is-open')) {
					panel.hidden = true;
				} else {
					panel.style.maxHeight = 'none';
				}

			});
		});

		if (searchInput) {
			searchInput.addEventListener('input', applyFilters);
		}
	}

	document.addEventListener('DOMContentLoaded', function () {
		document.querySelectorAll('[data-jg-smart-faq]').forEach(initSmartFaq);
	});
})();
