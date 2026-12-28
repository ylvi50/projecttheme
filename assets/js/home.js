const weekdays = [
	['sunday', 'sun', 'so', 'sonntag'],
	['monday', 'mon', 'mo', 'montag'],
	['tuesday', 'tue', 'tues', 'di', 'dienstag'],
	['wednesday', 'wed', 'mi', 'mittwoch'],
	['thursday', 'thu', 'thur', 'thurs', 'do', 'donnerstag'],
	['friday', 'fri', 'fr', 'freitag'],
	['saturday', 'sat', 'sa', 'samstag'],
];

const normalizeOpeningText = (value) =>
	(value || '').normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLocaleLowerCase();

const daysForLabel = (label) => {
	const normalized = normalizeOpeningText(label);
	const aliases = weekdays.flat().sort((a, b) => b.length - a.length);
	const expression = new RegExp(`\\b(?:${aliases.join('|')})\\b`, 'g');
	const matches = Array.from(normalized.matchAll(expression));
	const indices = matches.map((match) =>
		weekdays.findIndex((names) => names.includes(match[0]))
	).filter((day) => day >= 0);

	if (indices.length === 2) {
		const separator = normalized.slice(matches[0].index + matches[0][0].length, matches[1].index);
		if (/^\s*(?:-|–|—|to|through)\s*$/.test(separator)) {
			const range = [];
			for (let day = indices[0]; ; day = (day + 1) % 7) {
				range.push(day);
				if (day === indices[1]) {
					break;
				}
			}
			return range;
		}
	}

	return [...new Set(indices)];
};

const parseClockTime = (hourValue, minuteValue, meridiem) => {
	let hour = Number(hourValue);
	const minute = Number(minuteValue || 0);
	if (minute > 59 || hour > 24 || (hour === 24 && minute !== 0)) {
		return null;
	}

	if (meridiem) {
		hour %= 12;
		if (meridiem.toLowerCase() === 'pm') {
			hour += 12;
		}
	}
	return hour * 60 + minute;
};

const openingIntervals = (hours) => {
	const intervals = [];
	const timeExpression = /(\d{1,2})(?::(\d{2}))?\s*(am|pm)?\s*(?:-|–|—|to|until)\s*(\d{1,2})(?::(\d{2}))?\s*(am|pm)?/gi;
	let match;

	while ((match = timeExpression.exec(hours))) {
		const startMeridiem = match[3] || match[6] || '';
		let start = parseClockTime(match[1], match[2], startMeridiem);
		let end = parseClockTime(match[4], match[5], match[6] || match[3] || '');
		if (start === null || end === null) {
			continue;
		}

		if (end <= start && end !== 1440) {
			intervals.push({ start, end, overnight: true });
		} else {
			intervals.push({ start, end, overnight: false });
		}
	}

	return intervals;
};

const formatClockTime = (minutes) => {
	const normalized = minutes % 1440;
	return `${String(Math.floor(normalized / 60)).padStart(2, '0')}:${String(normalized % 60).padStart(2, '0')}`;
};

const updateOpeningStatus = (container) => {
	const status = container.querySelector('[data-opening-status]');
	const rows = Array.from(container.querySelectorAll('[data-opening-row]'));
	if (!status || !rows.length) {
		return;
	}

	const now = new Date();
	const currentDay = now.getDay();
	const currentMinutes = now.getHours() * 60 + now.getMinutes();
	const todayRows = rows.filter((row) => daysForLabel(row.dataset.openingDay).includes(currentDay));
	const yesterdayRows = rows.filter((row) => daysForLabel(row.dataset.openingDay).includes((currentDay + 6) % 7));
	rows.forEach((row) => {
		const isToday = todayRows.includes(row);
		row.classList.toggle('is-today', isToday);
		if (isToday) {
			row.setAttribute('aria-current', 'date');
		} else {
			row.removeAttribute('aria-current');
		}
	});

	let isCurrentlyOpen = false;
	let openUntil = '';
	let hasOpeningHours = false;
	let explicitlyClosed = false;
	todayRows.forEach((row) => {
		const hours = row.dataset.openingTimes || '';
		const intervals = openingIntervals(hours);
		const alwaysOpen = /24\s*\/\s*7|all day/i.test(hours);
		if (alwaysOpen) {
			isCurrentlyOpen = true;
		}
		if (intervals.length) {
			hasOpeningHours = true;
		}
		intervals.forEach((interval) => {
			const isOpen = interval.overnight
				? currentMinutes >= interval.start || currentMinutes < interval.end
				: currentMinutes >= interval.start && currentMinutes < interval.end;
			if (isOpen) {
				isCurrentlyOpen = true;
				openUntil = interval.end === 1440 ? '' : formatClockTime(interval.end);
			}
		});
		if (!intervals.length && /\bclosed\b|\bgeschlossen\b|\bclosed all day\b/.test(normalizeOpeningText(hours))) {
			explicitlyClosed = true;
		}
	});
	yesterdayRows.forEach((row) => {
		openingIntervals(row.dataset.openingTimes || '').forEach((interval) => {
			if (interval.overnight && currentMinutes < interval.end) {
				isCurrentlyOpen = true;
				openUntil = formatClockTime(interval.end);
			}
		});
	});

	if (isCurrentlyOpen) {
		status.textContent = openUntil
			? status.dataset.openUntilLabel.replace('%s', openUntil)
			: status.dataset.openLabel;
		status.dataset.state = 'open';
	} else if (todayRows.length && (hasOpeningHours || explicitlyClosed)) {
		status.textContent = status.dataset.closedLabel;
		status.dataset.state = 'closed';
	} else if (!todayRows.length) {
		status.textContent = status.dataset.closedLabel;
		status.dataset.state = 'closed';
	} else {
		status.textContent = status.dataset.unknownLabel;
		status.dataset.state = 'unknown';
	}
	status.hidden = false;
};

document.addEventListener('DOMContentLoaded', () => {
	document.querySelectorAll('[data-opening-hours]').forEach((container) => {
		updateOpeningStatus(container);
		window.setInterval(() => updateOpeningStatus(container), 60_000);
	});
});
