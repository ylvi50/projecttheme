import './menu.js';

class General {
	constructor() {
		this.testVariable = 'script working';
		this.init();
	}

	init() {
		// for tests purposes only
		console.log(this.testVariable);
		const themeToggle = document.querySelector('.theme-toggle');
		if (themeToggle) {
			const root = document.documentElement;
			const updateThemeToggle = () => {
				const isDark = root.dataset.theme === 'dark';
				themeToggle.setAttribute('aria-pressed', String(isDark));
				themeToggle.setAttribute(
					'aria-label',
					isDark ? themeToggle.dataset.labelLight : themeToggle.dataset.labelDark
				);
			};

			updateThemeToggle();
			themeToggle.addEventListener('click', () => {
				const nextTheme = root.dataset.theme === 'dark' ? 'light' : 'dark';
				root.dataset.theme = nextTheme;
				updateThemeToggle();

				try {
					localStorage.setItem('projecttheme-color-scheme', nextTheme);
				} catch (error) {
					console.error('Unable to save the selected color theme.', error);
				}
			});
		}

		const form = document.querySelector('.header-search');
		const input = form?.querySelector('.header-search__input');
		const menu = document.querySelector('#menu-main');

		if (!form || !input || !menu) {
			return;
		}

		const normalize = (value) => value.trim().toLowerCase().replace(/[^a-z0-9]+/g, ' ').trim();
		const routes = [
			{ terms: ['sports'], destination: 'sports' },
			{ terms: ['premises'], destination: 'premises' },
			{ terms: ['time table', 'timetable'], destination: 'time table' },
		];

		form.addEventListener('submit', (event) => {
			const query = normalize(input.value);
			const matches = routes.filter(({ terms }) =>
				terms.some((term) => ` ${query} `.includes(` ${term} `))
			);

			if (matches.length !== 1) {
				return;
			}

			const destination = matches[0].destination;
			const target = Array.from(menu.querySelectorAll('a')).find(
				(link) => normalize(link.textContent) === destination
			);

			if (!target) {
				return;
			}

			event.preventDefault();
			window.location.assign(target.href);
		});
	}
}

document.addEventListener('DOMContentLoaded', () => {
	new General();
});
