(function () {
	'use strict';
	var menuButton = document.querySelector('.mn-mobile-toggle');
	var menu = document.querySelector('#mn-primary-menu');
	if (menuButton && menu) {
		menuButton.addEventListener('click', function () {
			var expanded = menuButton.getAttribute('aria-expanded') === 'true';
			menuButton.setAttribute('aria-expanded', String(!expanded));
			menu.classList.toggle('is-open', !expanded);
		});
	}

	document.querySelectorAll('[data-mn-slider]').forEach(function (slider) {
		var slides = Array.prototype.slice.call(slider.querySelectorAll('[data-mn-slide]'));
		var dots = Array.prototype.slice.call(slider.querySelectorAll('[data-mn-dot]'));
		var current = 0;
		var timer;
		if (slides.length < 2) return;
		var autoplay = slider.getAttribute('data-mn-autoplay') !== 'false';
		var interval = Math.max(3000, parseInt(slider.getAttribute('data-mn-interval'), 10) || 6000);
		function show(index) {
			current = (index + slides.length) % slides.length;
			slides.forEach(function (slide, i) {
				var active = i === current;
				slide.classList.toggle('is-active', active);
				slide.setAttribute('aria-hidden', active ? 'false' : 'true');
			});
			dots.forEach(function (dot, i) {
				dot.classList.toggle('is-active', i === current);
				dot.setAttribute('aria-pressed', i === current ? 'true' : 'false');
			});
		}
		function restart() {
			window.clearInterval(timer);
			if (autoplay) timer = window.setInterval(function () { show(current + 1); }, interval);
		}
		var prev = slider.querySelector('.mn-slider-prev');
		var next = slider.querySelector('.mn-slider-next');
		if (prev) prev.addEventListener('click', function () { show(current - 1); restart(); });
		if (next) next.addEventListener('click', function () { show(current + 1); restart(); });
		dots.forEach(function (dot) { dot.addEventListener('click', function () { show(parseInt(dot.getAttribute('data-mn-dot'), 10)); restart(); }); });
		slider.addEventListener('mouseenter', function () { window.clearInterval(timer); });
		slider.addEventListener('mouseleave', restart);
		slider.addEventListener('focusin', function () { window.clearInterval(timer); });
		slider.addEventListener('focusout', restart);
		if (autoplay) restart();
	});
})();