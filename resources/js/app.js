import './bootstrap';
import './i18n';

function updateThemeButtons() {
	const isDark = document.documentElement.classList.contains('dark-mode');

	document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
		button.textContent = isDark ? '☀️' : '🌙';
		button.setAttribute('aria-label', isDark ? 'Switch to light mode' : 'Switch to dark mode');
		button.setAttribute('title', isDark ? 'Switch to light mode' : 'Switch to dark mode');
	});
}

document.addEventListener('click', (event) => {
	const toggle = event.target.closest('[data-theme-toggle]');

	if (!toggle) {
		return;
	}

	document.documentElement.classList.toggle('dark-mode');
	localStorage.setItem(
		'theme',
		document.documentElement.classList.contains('dark-mode') ? 'dark' : 'light'
	);
	updateThemeButtons();
});

updateThemeButtons();
