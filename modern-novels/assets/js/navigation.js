(function () {
	'use strict';
	var button = document.querySelector('.mn-mobile-toggle');
	var menu = document.querySelector('#mn-primary-menu');
	if (!button || !menu) return;
	button.addEventListener('click', function () {
		var expanded = button.getAttribute('aria-expanded') === 'true';
		button.setAttribute('aria-expanded', String(!expanded));
		menu.classList.toggle('is-open', !expanded);
	});
})();