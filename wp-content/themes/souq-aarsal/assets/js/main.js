/**
 * Souq Aarsal theme JS — mobile menu & single product qty controls.
 */
(function () {
	'use strict';

	var menuToggle = document.querySelector('.menu-toggle');
	var mobileNav = document.getElementById('mobile-navigation');

	if (menuToggle && mobileNav) {
		menuToggle.addEventListener('click', function () {
			var expanded = menuToggle.getAttribute('aria-expanded') === 'true';
			menuToggle.setAttribute('aria-expanded', expanded ? 'false' : 'true');
			if (expanded) {
				mobileNav.setAttribute('hidden', '');
			} else {
				mobileNav.removeAttribute('hidden');
			}
		});
	}

	/* Single product page quantity +/- */
	document.querySelectorAll('.souq-qty-wrap--single').forEach(function (wrap) {
		var input = wrap.querySelector('.qty, .souq-qty-input');
		if (!input) return;

		var minus = document.createElement('button');
		minus.type = 'button';
		minus.className = 'souq-qty-btn souq-qty-minus';
		minus.setAttribute('aria-label', 'Decrease');
		minus.textContent = '−';

		var plus = document.createElement('button');
		plus.type = 'button';
		plus.className = 'souq-qty-btn souq-qty-plus';
		plus.setAttribute('aria-label', 'Increase');
		plus.textContent = '+';

		input.parentNode.insertBefore(minus, input);
		input.parentNode.appendChild(plus);
		input.classList.add('souq-qty-input');

		function step(delta) {
			var min = parseInt(input.getAttribute('min'), 10) || 1;
			var max = parseInt(input.getAttribute('max'), 10) || 99;
			var val = parseInt(input.value, 10) || min;
			val = Math.min(max, Math.max(min, val + delta));
			input.value = val;
			input.dispatchEvent(new Event('change', { bubbles: true }));
		}

		minus.addEventListener('click', function () { step(-1); });
		plus.addEventListener('click', function () { step(1); });
	});
})();
