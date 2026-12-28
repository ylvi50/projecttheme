const normalizeText = (value) =>
	(value || '').normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLocaleLowerCase();

const initSports = (root) => {
	const cards = Array.from(root.querySelectorAll('[data-sport-card]'));
	const search = root.querySelector('[data-sport-search]');
	const resultStatus = root.querySelector('[data-sport-results]');
	const dialog = root.querySelector('[data-sport-dialog]');
	const closeButton = root.querySelector('[data-sport-close]');
	const categoryValue = { current: 'all' };
	const settingValue = { current: 'all' };

	if (!cards.length || !search || !resultStatus || !dialog) {
		return;
	}

	const filterCards = () => {
		const query = normalizeText(search.value.trim());
		let visibleCount = 0;

		cards.forEach((card) => {
			const matchesSearch = !query || normalizeText([
				card.dataset.sportName,
				card.dataset.sportCoach,
				card.dataset.sportTraining,
				card.dataset.sportCategoryLabel,
				card.dataset.sportSettingLabel,
			].join(' ')).includes(query);
			const matchesCategory = categoryValue.current === 'all'
				|| card.dataset.sportCategory === categoryValue.current;
			const matchesSetting = settingValue.current === 'all'
				|| card.dataset.sportSetting === settingValue.current
				|| card.dataset.sportSetting === 'both';
			const visible = matchesSearch && matchesCategory && matchesSetting;

			card.hidden = !visible;
			if (visible) {
				visibleCount++;
			}
		});

		resultStatus.textContent = visibleCount
			? `${visibleCount} ${visibleCount === 1 ? resultStatus.dataset.singular : resultStatus.dataset.plural}`
			: resultStatus.dataset.empty;
	};

	root.querySelectorAll('[data-sport-category]').forEach((button) => {
		button.addEventListener('click', () => {
			categoryValue.current = button.dataset.sportCategory;
			root.querySelectorAll('[data-sport-category]').forEach((option) => {
				const selected = option === button;
				option.classList.toggle('is-active', selected);
				option.setAttribute('aria-pressed', String(selected));
			});
			filterCards();
		});
	});

	root.querySelectorAll('[data-sport-setting]').forEach((button) => {
		button.addEventListener('click', () => {
			settingValue.current = button.dataset.sportSetting;
			root.querySelectorAll('[data-sport-setting]').forEach((option) => {
				const selected = option === button;
				option.classList.toggle('is-active', selected);
				option.setAttribute('aria-pressed', String(selected));
			});
			filterCards();
		});
	});

	search.addEventListener('input', filterCards);

	const detailFields = {
		title: dialog.querySelector('[data-sport-detail-title]'),
		category: dialog.querySelector('[data-sport-detail-category]'),
		coach: dialog.querySelector('[data-sport-detail-coach]'),
		training: dialog.querySelector('[data-sport-detail-training]'),
		setting: dialog.querySelector('[data-sport-detail-setting]'),
		coachRow: dialog.querySelector('[data-sport-coach-row]'),
		trainingRow: dialog.querySelector('[data-sport-training-row]'),
		settingRow: dialog.querySelector('[data-sport-setting-row]'),
		availability: dialog.querySelector('[data-sport-availability-link]'),
		more: dialog.querySelector('[data-sport-more-link]'),
	};
	const filterLabel = (selector, datasetKey, value) =>
		Array.from(root.querySelectorAll(selector))
			.find((button) => button.dataset[datasetKey] === value)
			?.textContent.trim() || '';

	root.querySelectorAll('[data-sport-card]').forEach((card) => {
		card.addEventListener('click', () => {
			detailFields.title.textContent = card.dataset.sportName || '';
			detailFields.category.textContent = filterLabel(
				'[data-sport-category]',
				'sportCategory',
				card.dataset.sportCategory
			);

			const coach = card.dataset.sportCoach || '';
			const training = card.dataset.sportTraining || '';
			const setting = card.dataset.sportSetting || '';
			detailFields.coach.textContent = coach;
			detailFields.training.textContent = training;
			detailFields.setting.textContent = setting === 'both'
				? `${filterLabel('[data-sport-setting]', 'sportSetting', 'indoor')} & ${filterLabel('[data-sport-setting]', 'sportSetting', 'outdoor')}`
				: filterLabel('[data-sport-setting]', 'sportSetting', setting);
			detailFields.coachRow.hidden = !coach;
			detailFields.trainingRow.hidden = !training;
			detailFields.settingRow.hidden = !setting;

			detailFields.availability.href = card.dataset.sportAvailability;
			const moreUrl = card.dataset.sportUrl;
			detailFields.more.hidden = !moreUrl;
			if (moreUrl) {
				detailFields.more.href = moreUrl;
				if (card.dataset.sportTarget === '_blank') {
					detailFields.more.target = '_blank';
					detailFields.more.rel = 'noopener noreferrer';
				} else {
					detailFields.more.removeAttribute('target');
					detailFields.more.removeAttribute('rel');
				}
			}

			dialog.showModal();
		});
	});

	closeButton?.addEventListener('click', () => dialog.close());
	dialog.addEventListener('click', (event) => {
		if (event.target === dialog) {
			dialog.close();
		}
	});

	filterCards();
};

document.addEventListener('DOMContentLoaded', () => {
	document.querySelectorAll('[data-sports-module]').forEach(initSports);
});
