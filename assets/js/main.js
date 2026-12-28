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
	}
}

document.addEventListener('DOMContentLoaded', () => {
	new General();
});
