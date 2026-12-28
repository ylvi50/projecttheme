const normalize = (value) =>
	value
		.normalize('NFD')
		.replace(/[\u0300-\u036f]/g, '')
		.toLowerCase()
		.replace(/[^a-z0-9]+/g, ' ')
		.trim();

const initHeaderSearch = (form) => {
	const input = form.querySelector('.header-search__input');
	const dropdown = form.querySelector('.header-search__dropdown');
	const resultsList = form.querySelector('[data-search-results]');
	const status = form.querySelector('[data-search-status]');
	const menuLinks = Array.from(document.querySelectorAll('#menu-main a'));

	if (!input || !dropdown || !resultsList || !status) {
		return;
	}

	let debounceTimer;
	let activeRequest;

	const closeDropdown = () => {
		dropdown.hidden = true;
		input.setAttribute('aria-expanded', 'false');
	};

	const showDropdown = () => {
		dropdown.hidden = false;
		input.setAttribute('aria-expanded', 'true');
	};

	const menuMatches = (query) => {
		const tokens = normalize(query).split(' ').filter(Boolean);

		return menuLinks
			.filter((link) => {
				const title = normalize(link.textContent);
				return tokens.length && tokens.every((token) => title.includes(token));
			})
			.map((link) => ({
				title: link.textContent.trim(),
				url: link.href,
				excerpt: '',
			}));
	};

	const footerMatches = (query) => {
		const footer = document.querySelector('#colophon');
		const tokens = normalize(query).split(' ').filter(Boolean);
		if (!footer || !tokens.length) {
			return [];
		}

		const matchingLink = Array.from(footer.querySelectorAll('a')).find((link) => {
			const title = normalize(link.textContent);
			return tokens.every((token) => title.includes(token));
		});
		if (matchingLink) {
			return [{
				title: matchingLink.textContent.trim(),
				url: matchingLink.href,
				excerpt: '',
			}];
		}

		const footerText = normalize(footer.textContent);
		if (tokens.every((token) => footerText.includes(token))) {
			return [{
				title: footer.querySelector('h2')?.textContent.trim() || 'Contact',
				url: `${window.location.pathname}${window.location.search}#colophon`,
				excerpt: '',
			}];
		}

		return [];
	};

	const renderResults = (items, query) => {
		const seenUrls = new Set();
		const queryMatches = [...items, ...menuMatches(query), ...footerMatches(query)].filter((item) => {
			const url = new URL(item.url, window.location.href);
			const key = `${url.origin}${url.pathname}${url.search}`;
			if (seenUrls.has(key)) {
				return false;
			}
			seenUrls.add(key);
			return true;
		});

		resultsList.replaceChildren();
		queryMatches.forEach((item) => {
			const listItem = document.createElement('li');
			const link = document.createElement('a');
			link.className = 'header-search__result';
			link.href = item.url;

			const title = document.createElement('span');
			title.className = 'header-search__result-title';
			title.textContent = item.title;
			link.append(title);

			if (item.excerpt) {
				const excerpt = document.createElement('span');
				excerpt.className = 'header-search__result-excerpt';
				excerpt.textContent = item.excerpt;
				link.append(excerpt);
			}

			listItem.append(link);
			resultsList.append(listItem);
		});

		status.textContent = queryMatches.length
			? queryMatches.length === 1
				? projectthemeSearch.labels.resultSingular
				: projectthemeSearch.labels.resultPlural.replace('%d', queryMatches.length)
			: projectthemeSearch.labels.noResults;
		showDropdown();
	};

	const search = async (query) => {
		if (activeRequest) {
			activeRequest.abort();
		}
		activeRequest = new AbortController();
		status.textContent = projectthemeSearch.labels.loading;
		resultsList.replaceChildren();
		showDropdown();

		try {
			const response = await fetch(
				`${projectthemeSearch.endpoint}?term=${encodeURIComponent(query)}`,
				{
					headers: { Accept: 'application/json' },
					signal: activeRequest.signal,
				}
			);
			if (!response.ok) {
				throw new Error(`Search request failed with status ${response.status}.`);
			}

			const items = await response.json();
			if (input.value.trim() !== query) {
				return;
			}
			renderResults(Array.isArray(items) ? items : [], query);
		} catch (error) {
			if (error.name === 'AbortError') {
				return;
			}
			if (input.value.trim() !== query) {
				return;
			}
			console.error('Header search request failed.', error);
			renderResults([...menuMatches(query), ...footerMatches(query)], query);
			status.textContent = projectthemeSearch.labels.error;
		}
	};

	input.addEventListener('input', () => {
		window.clearTimeout(debounceTimer);
		const query = input.value.trim();

		if (query.length < 2) {
			if (activeRequest) {
				activeRequest.abort();
			}
			resultsList.replaceChildren();
			status.textContent = '';
			closeDropdown();
			return;
		}

		if (activeRequest) {
			activeRequest.abort();
		}
		resultsList.replaceChildren();
		status.textContent = projectthemeSearch.labels.loading;
		showDropdown();
		debounceTimer = window.setTimeout(() => search(query), 250);
	});

	form.addEventListener('keydown', (event) => {
		const links = Array.from(resultsList.querySelectorAll('a'));
		if ('Escape' === event.key && !dropdown.hidden) {
			event.preventDefault();
			closeDropdown();
			input.focus();
			return;
		}

		if (!links.length || !['ArrowDown', 'ArrowUp'].includes(event.key)) {
			return;
		}

		const currentIndex = links.indexOf(document.activeElement);
		if ('ArrowDown' === event.key) {
			event.preventDefault();
			links[Math.min(currentIndex + 1, links.length - 1)].focus();
		} else {
			event.preventDefault();
			if (currentIndex <= 0) {
				input.focus();
			} else {
				links[currentIndex - 1].focus();
			}
		}
	});

	form.addEventListener('focusout', (event) => {
		if (!form.contains(event.relatedTarget)) {
			closeDropdown();
		}
	});

	document.addEventListener('click', (event) => {
		if (!form.contains(event.target)) {
			closeDropdown();
		}
	});
};

document.addEventListener('DOMContentLoaded', () => {
	document.querySelectorAll('.header-search').forEach(initHeaderSearch);
});
