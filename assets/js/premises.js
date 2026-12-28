const initPremises = (root) => {
	const filterButtons = Array.from(root.querySelectorAll('[data-premises-filter]'));
	const groups = Array.from(root.querySelectorAll('[data-premises-group]'));
	const dialog = root.querySelector('[data-premises-dialog]');

	if (!groups.length || !dialog) {
		return;
	}

	const filterGroups = (category) => {
		filterButtons.forEach((button) => {
			const selected = button.dataset.premisesFilter === category;
			button.classList.toggle('is-active', selected);
			button.setAttribute('aria-pressed', String(selected));
		});

		groups.forEach((group) => {
			group.hidden = category !== 'all' && group.dataset.premisesGroup !== category;
		});
	};

	filterButtons.forEach((button) => {
		button.addEventListener('click', () => filterGroups(button.dataset.premisesFilter));
	});

	const fields = {
		title: dialog.querySelector('[data-premises-title]'),
		size: dialog.querySelector('[data-premises-size]'),
		floor: dialog.querySelector('[data-premises-floor]'),
		equipment: dialog.querySelector('[data-premises-equipment]'),
		capacity: dialog.querySelector('[data-premises-capacity]'),
	};
	const availabilityLink = dialog.querySelector('[data-premises-availability]');
	const emptyLabel = dialog.dataset.emptyLabel;

	root.addEventListener('click', (event) => {
		const trigger = event.target.closest?.('[data-premises-open]');
		if (!trigger || !root.contains(trigger)) {
			return;
		}

		fields.title.textContent = trigger.dataset.premisesName || emptyLabel;
		fields.size.textContent = trigger.dataset.premisesSize
			? `${trigger.dataset.premisesSize} ${dialog.dataset.sizeUnit}`
			: emptyLabel;
		fields.floor.textContent = trigger.dataset.premisesFloor || emptyLabel;
		fields.equipment.textContent = trigger.dataset.premisesEquipment || emptyLabel;

		const capacity = Number(trigger.dataset.premisesCapacity);
		fields.capacity.textContent = capacity
			? `${capacity} ${capacity === 1 ? dialog.dataset.personOne : dialog.dataset.personMany}`
			: emptyLabel;
		availabilityLink.href = trigger.dataset.premisesUrl || availabilityLink.href;
		dialog.showModal();
	});

	dialog.querySelector('[data-premises-close]')?.addEventListener('click', () => dialog.close());
	dialog.addEventListener('click', (event) => {
		if (event.target === dialog) {
			dialog.close();
		}
	});
};

document.addEventListener('DOMContentLoaded', () => {
	document.querySelectorAll('.body-premises').forEach(initPremises);
});
