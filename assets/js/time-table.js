const formatDate = (date, options) =>
	new Intl.DateTimeFormat(document.documentElement.lang || 'en', options).format(date);

const mondayOf = (date) => {
	const monday = new Date(date.getFullYear(), date.getMonth(), date.getDate());
	const weekday = monday.getDay() || 7;
	monday.setDate(monday.getDate() - weekday + 1);
	return monday;
};

const localIsoDate = (date) => {
	const year = date.getFullYear();
	const month = String(date.getMonth() + 1).padStart(2, '0');
	const day = String(date.getDate()).padStart(2, '0');
	return `${year}-${month}-${day}`;
};

const initTimeTable = (calendar) => {
	const root = calendar.closest('.body-time-table');
	const days = Array.from(calendar.querySelectorAll('.body-time-table__day'));
	const monthSelect = root?.querySelector('[data-calendar-month]');
	const yearSelect = root?.querySelector('[data-calendar-year]');
	const weekLabel = root?.querySelector('[data-week-label]');
	const filterSport = root?.querySelector('[data-filter-sport]');
	const filterRoom = root?.querySelector('[data-filter-room]');
	const availableOnly = root?.querySelector('[data-filter-available]');
	const filterStatus = root?.querySelector('[data-filter-status]');
	const dialog = root?.querySelector('[data-booking-dialog]');

	if (!root || !days.length || !monthSelect || !yearSelect || !weekLabel || !dialog) {
		return;
	}

	const updateWeek = (weekStart, updatePeriod = false) => {
		days.forEach((day) => {
			const weekday = Number(day.dataset.weekday);
			if (!weekday) {
				return;
			}
			const date = new Date(weekStart);
			date.setDate(date.getDate() + weekday - 1);
			day.dataset.date = localIsoDate(date);
			const heading = day.querySelector('.body-time-table__day-heading');
			if (heading) {
				heading.textContent = formatDate(date, { weekday: 'long', day: 'numeric' });
			}
		});

		const weekEnd = new Date(weekStart);
		weekEnd.setDate(weekEnd.getDate() + 6);
		weekLabel.textContent = `${formatDate(weekStart, { month: 'short', day: 'numeric' })} – ${formatDate(weekEnd, { month: 'short', day: 'numeric', year: 'numeric' })}`;

		if (updatePeriod) {
			monthSelect.value = String(weekStart.getMonth() + 1);
			yearSelect.value = String(weekStart.getFullYear());
			if (!yearSelect.value) {
				const option = document.createElement('option');
				option.value = String(weekStart.getFullYear());
				option.textContent = option.value;
				yearSelect.append(option);
				yearSelect.value = option.value;
			}
		}
	};

	const goToSelectedMonth = () => {
		const firstOfMonth = new Date(Number(yearSelect.value), Number(monthSelect.value) - 1, 1);
		updateWeek(mondayOf(firstOfMonth));
	};

	goToSelectedMonth();
	root.querySelectorAll('[data-week-offset]').forEach((button) => {
		button.addEventListener('click', () => {
			const currentMonday = days.find((day) => day.dataset.date)?.dataset.date;
			if (!currentMonday) {
				return;
			}
			const nextWeek = new Date(`${currentMonday}T12:00:00`);
			nextWeek.setDate(nextWeek.getDate() + Number(button.dataset.weekOffset) * 7);
			const nextMonday = mondayOf(nextWeek);
			updateWeek(nextMonday, true);
		});
	});

	monthSelect.addEventListener('change', goToSelectedMonth);
	yearSelect.addEventListener('change', goToSelectedMonth);

	const filterSlots = () => {
		let visibleAvailable = 0;
		calendar.querySelectorAll('.body-time-table__slot').forEach((slot) => {
			const matchesSport = !filterSport.value || slot.dataset.sport === filterSport.value;
			const matchesRoom = !filterRoom.value || slot.dataset.room === filterRoom.value;
			const matchesAvailability = !availableOnly.checked || slot.dataset.available === 'true';
			const visible = matchesSport && matchesRoom && matchesAvailability;
			slot.hidden = !visible;
			if (visible && slot.dataset.available === 'true') {
				visibleAvailable++;
			}
		});

		days.forEach((day) => {
			day.hidden = !Array.from(day.querySelectorAll('.body-time-table__slot')).some((slot) => !slot.hidden);
		});
		if (filterStatus) {
			filterStatus.textContent = `${visibleAvailable} ${visibleAvailable === 1 ? filterStatus.dataset.singular : filterStatus.dataset.plural}`;
		}
	};

	filterSport?.addEventListener('change', filterSlots);
	filterRoom?.addEventListener('change', filterSlots);
	availableOnly?.addEventListener('change', filterSlots);
	const requestedRoom = new URLSearchParams(window.location.search).get('room');
	if (requestedRoom) {
		const matchingRoom = Array.from(filterRoom.options).find(
			(option) => option.value === requestedRoom
		);
		if (matchingRoom) {
			filterRoom.value = requestedRoom;
		} else {
			const option = document.createElement('option');
			option.value = requestedRoom;
			option.textContent = requestedRoom;
			filterRoom.append(option);
			filterRoom.value = requestedRoom;
		}
	}
	const requestedSport = new URLSearchParams(window.location.search).get('sport');
	if (requestedSport && filterSport) {
		const matchingSport = Array.from(filterSport.options).find(
			(option) => option.value === requestedSport
		);
		if (matchingSport) {
			filterSport.value = requestedSport;
		} else {
			const option = document.createElement('option');
			option.value = requestedSport;
			option.textContent = requestedSport;
			filterSport.append(option);
			filterSport.value = requestedSport;
		}
	}
	filterSlots();

	const closeButton = dialog.querySelector('[data-dialog-close]');
	const bookingFields = {
		date: dialog.querySelector('[data-booking-date]'),
		time: dialog.querySelector('[data-booking-time]'),
		sport: dialog.querySelector('[data-booking-sport]'),
		room: dialog.querySelector('[data-booking-room]'),
	};
	const emailLink = dialog.querySelector('[data-booking-email]');

	calendar.addEventListener('click', (event) => {
		const slot = event.target.closest?.('.body-time-table__slot.is-available');
		if (!slot || !calendar.contains(slot)) {
			return;
		}
		const day = slot.closest('.body-time-table__day');
		const date = day?.dataset.date ? new Date(`${day.dataset.date}T12:00:00`) : null;
		bookingFields.date.textContent = date ? formatDate(date, { dateStyle: 'full' }) : '';
		bookingFields.time.textContent = slot.dataset.time || '—';
		bookingFields.sport.textContent = slot.dataset.sport || '—';
		bookingFields.room.textContent = slot.dataset.room || '—';

		const subject = `Booking request: ${slot.dataset.activity || slot.dataset.sport || 'available slot'}`;
		const body = [
			`Date: ${bookingFields.date.textContent}`,
			`Time: ${bookingFields.time.textContent}`,
			`Sport: ${bookingFields.sport.textContent}`,
			`Hall / room: ${bookingFields.room.textContent}`,
		].join('\n');
		emailLink.href = `mailto:sports@area.at?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
		dialog.showModal();
	});

	closeButton?.addEventListener('click', () => dialog.close());
};

document.addEventListener('DOMContentLoaded', () => {
	document.querySelectorAll('.body-time-table__days[data-timetable]').forEach(initTimeTable);
});
