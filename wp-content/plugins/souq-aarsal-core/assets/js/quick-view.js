/**
 * Souq Aarsal — Quick view modal.
 */
(function () {
	'use strict';

	if (typeof souqAarsal === 'undefined') return;

	var modal = document.getElementById('souq-quick-view');
	var content = document.getElementById('souq-quick-view-content');

	if (!modal || !content) return;

	function openModal() {
		modal.classList.add('is-open');
		modal.setAttribute('aria-hidden', 'false');
		document.body.style.overflow = 'hidden';
	}

	function closeModal() {
		modal.classList.remove('is-open');
		modal.setAttribute('aria-hidden', 'true');
		document.body.style.overflow = '';
		content.innerHTML = '<p class="souq-quick-view__loading">' + souqAarsal.i18n.loading + '</p>';
	}

	document.addEventListener('click', function (e) {
		var btn = e.target.closest('.souq-quick-view-btn');
		if (btn) {
			e.preventDefault();
			var productId = btn.getAttribute('data-product-id');
			content.innerHTML = '<p class="souq-quick-view__loading">' + souqAarsal.i18n.loading + '</p>';
			openModal();

			var form = new FormData();
			form.append('action', 'souq_quick_view');
			form.append('nonce', souqAarsal.nonce);
			form.append('product_id', productId);

			fetch(souqAarsal.ajaxUrl, { method: 'POST', body: form, credentials: 'same-origin' })
				.then(function (r) { return r.json(); })
				.then(function (res) {
					if (res.success && res.data.html) {
						content.innerHTML = res.data.html;
						/* Re-bind qty controls for injected content */
						document.querySelectorAll('#souq-quick-view-content .souq-qty-wrap').forEach(function (wrap) {
							delete wrap.dataset.bound;
						});
						if (typeof Event === 'function') {
							document.dispatchEvent(new Event('souq_quick_view_loaded'));
						}
					} else {
						content.innerHTML = '<p>' + souqAarsal.i18n.error + '</p>';
					}
				})
				.catch(function () {
					content.innerHTML = '<p>' + souqAarsal.i18n.error + '</p>';
				});
			return;
		}

		if (e.target.closest('.souq-quick-view__close') || e.target.classList.contains('souq-quick-view__overlay')) {
			closeModal();
		}
	});

	document.addEventListener('souq_quick_view_loaded', function () {
		/* Trigger cart.js rebind by removing bound flags */
		document.querySelectorAll('#souq-quick-view-content .souq-qty-wrap').forEach(function (wrap) {
			var minus = wrap.querySelector('.souq-qty-minus');
			var plus = wrap.querySelector('.souq-qty-plus');
			var input = wrap.querySelector('.souq-qty-input');
			if (!minus || !plus || !input || wrap.dataset.bound) return;
			wrap.dataset.bound = '1';

			function step(delta) {
				var min = parseInt(input.getAttribute('min'), 10) || 1;
				var max = parseInt(input.getAttribute('max'), 10) || 99;
				var val = parseInt(input.value, 10) || min;
				val = Math.min(max, Math.max(min, val + delta));
				input.value = val;
				var btn = wrap.closest('.souq-quick-view__product');
				if (btn) {
					var add = btn.querySelector('.souq-ajax-add-to-cart');
					if (add) add.setAttribute('data-quantity', val);
				}
			}
			minus.addEventListener('click', function () { step(-1); });
			plus.addEventListener('click', function () { step(1); });
		});
	});
})();
