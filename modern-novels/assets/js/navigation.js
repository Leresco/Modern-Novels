(function () {
	'use strict';
	document.querySelectorAll('.mn-ticker-track').forEach(function (track) {
		var original = track.innerHTML;
		if (original && !track.getAttribute('data-mn-duplicated')) {
			track.innerHTML = original + original;
			track.setAttribute('data-mn-duplicated', 'true');
		}
	});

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

	// Novel reading controls.
	var readingContent = document.querySelector('[data-mn-reading-content]');
	if (readingContent) {
		var fontSize = 18;
		var modes = ['light', 'sepia', 'dark'];
		document.querySelectorAll('[data-mn-font]').forEach(function (button) {
			button.addEventListener('click', function () {
				fontSize = Math.min(28, Math.max(15, fontSize + (button.getAttribute('data-mn-font') === 'increase' ? 1 : -1)));
				readingContent.style.fontSize = fontSize + 'px';
			});
		});
		document.querySelectorAll('[data-mn-mode]').forEach(function (button) {
			button.addEventListener('click', function () {
				var mode = button.getAttribute('data-mn-mode');
				modes.forEach(function (name) { readingContent.classList.remove('mn-reading-' + name); });
				readingContent.classList.add('mn-reading-' + mode);
				document.querySelectorAll('[data-mn-mode]').forEach(function (item) {
					item.setAttribute('aria-pressed', item === button ? 'true' : 'false');
				});
			});
		});
		var focusButton = document.querySelector('[data-mn-focus]');
		if (focusButton) focusButton.addEventListener('click', function () {
			var active = document.body.classList.toggle('mn-focus-reading');
			focusButton.setAttribute('aria-pressed', active ? 'true' : 'false');
			focusButton.textContent = active ? 'Exit focus' : 'Focus reading';
		});
	}
	var progressBar = document.querySelector('.mn-reading-progress-bar');
	var article = document.querySelector('.mn-article');
	function updateReadingProgress() {
		if (!progressBar || !article) return;
		var rect = article.getBoundingClientRect();
		var total = article.offsetHeight - window.innerHeight;
		var passed = Math.max(0, -rect.top);
		var percent = total > 0 ? Math.min(100, (passed / total) * 100) : (rect.top < 0 ? 100 : 0);
		progressBar.style.width = percent + '%';
	}
	if (progressBar && article) {
		window.addEventListener('scroll', updateReadingProgress, { passive: true });
		window.addEventListener('resize', updateReadingProgress);
		updateReadingProgress();
	}

})();