/**
 * Souq Aarsal — AJAX cart, drawer, quantity controls.
 */
(function () {
	'use strict';

	if (typeof souqAarsal === 'undefined') return;

	var drawer = document.getElementById('souq-cart-drawer');
	var drawerBody = document.getElementById('souq-cart-drawer-body');
	var subtotalEl = document.getElementById('souq-cart-subtotal');
	var toast = null;

	function getToast() {
		if (!toast) {
			toast = document.createElement('div');
			toast.className = 'souq-toast';
			document.body.appendChild(toast);
		}
		return toast;
	}

	function showToast(message) {
		var el = getToast();
		el.textContent = message;
		el.classList.add('is-visible');
		setTimeout(function () { el.classList.remove('is-visible'); }, 2800);
	}

	function openDrawer() {
		if (!drawer) return;
		drawer.classList.add('is-open');
		drawer.setAttribute('aria-hidden', 'false');
		document.body.style.overflow = 'hidden';
	}

	function closeDrawer() {
		if (!drawer) return;
		drawer.classList.remove('is-open');
		drawer.setAttribute('aria-hidden', 'true');
		document.body.style.overflow = '';
	}

	function ajaxPost(action, data) {
		var form = new FormData();
		form.append('action', action);
		form.append('nonce', souqAarsal.nonce);
		Object.keys(data).forEach(function (key) {
			form.append(key, data[key]);
		});
		return fetch(souqAarsal.ajaxUrl, { method: 'POST', body: form, credentials: 'same-origin' })
			.then(function (r) { return r.json(); });
	}

	function updateCartUI(data) {
		if (data.drawerHtml && drawerBody) {
			drawerBody.innerHTML = data.drawerHtml;
		}
		if (data.subtotal && subtotalEl) {
			subtotalEl.innerHTML = data.subtotal;
		}
		document.querySelectorAll('.souq-mini-cart-count').forEach(function (el) {
			el.textContent = data.count;
		});
		document.querySelectorAll('.souq-mini-cart-toggle').forEach(function (el) {
			el.setAttribute('data-count', data.count);
		});
		bindDrawerEvents();
		bindQtyEvents();
	}

	function refreshCart() {
		return ajaxPost('souq_get_cart_fragments', {}).then(function (res) {
			if (res.success) updateCartUI(res.data);
		});
	}

	function bindDrawerEvents() {
		document.querySelectorAll('.souq-cart-item__remove').forEach(function (btn) {
			btn.onclick = function () {
				var key = btn.getAttribute('data-cart-key');
				ajaxPost('souq_remove_cart_item', { cart_key: key }).then(function (res) {
					if (res.success) updateCartUI(res.data);
				});
			};
		});
	}

	function getQtyFromWrap(wrap) {
		var input = wrap.querySelector('.souq-qty-input');
		return input ? parseInt(input.value, 10) || 1 : 1;
	}

	function setQtyInWrap(wrap, val) {
		var input = wrap.querySelector('.souq-qty-input');
		if (input) input.value = val;
	}

	function bindQtyEvents() {
		document.querySelectorAll('.souq-qty-wrap').forEach(function (wrap) {
			var minus = wrap.querySelector('.souq-qty-minus');
			var plus = wrap.querySelector('.souq-qty-plus');
			var input = wrap.querySelector('.souq-qty-input');
			if (!input || wrap.dataset.bound) return;
			wrap.dataset.bound = '1';

			function step(delta) {
				var min = parseInt(input.getAttribute('min'), 10) || 1;
				var max = parseInt(input.getAttribute('max'), 10) || 99;
				var val = parseInt(input.value, 10) || min;
				val = Math.min(max, Math.max(min, val + delta));
				input.value = val;

				var cartItem = wrap.closest('.souq-cart-item');
				if (cartItem) {
					var cartKey = cartItem.getAttribute('data-cart-key') ||
						(wrap.closest('.souq-cart-item__qty') && wrap.closest('.souq-cart-item__qty').getAttribute('data-cart-key'));
					if (cartKey) {
						ajaxPost('souq_update_cart_item', { cart_key: cartKey, quantity: val }).then(function (res) {
							if (res.success) updateCartUI(res.data);
						});
					}
				}

				var addBtn = wrap.closest('.souq-product-card__actions, .souq-quick-view__actions');
				if (addBtn) {
					var btn = addBtn.querySelector('.souq-ajax-add-to-cart');
					if (btn) btn.setAttribute('data-quantity', val);
				}
			}

			if (minus) minus.addEventListener('click', function () { step(-1); });
			if (plus) plus.addEventListener('click', function () { step(1); });
		});
	}

	document.addEventListener('click', function (e) {
		var toggle = e.target.closest('.souq-mini-cart-toggle');
		if (toggle) {
			e.preventDefault();
			openDrawer();
			return;
		}

		if (e.target.closest('.souq-cart-drawer__close') || e.target.classList.contains('souq-cart-drawer__overlay')) {
			closeDrawer();
			return;
		}

		var addBtn = e.target.closest('.souq-ajax-add-to-cart');
		if (addBtn) {
			e.preventDefault();
			var productId = addBtn.getAttribute('data-product-id');
			var wrap = addBtn.closest('.souq-product-card__actions, .souq-quick-view__actions, .souq-quick-view__product');
			var qty = 1;
			if (wrap) {
				var qtyWrap = wrap.querySelector('.souq-qty-wrap');
				if (qtyWrap) qty = getQtyFromWrap(qtyWrap);
			}
			qty = addBtn.getAttribute('data-quantity') || qty;

			addBtn.classList.add('is-loading');
			ajaxPost('souq_add_to_cart', { product_id: productId, quantity: qty })
				.then(function (res) {
					addBtn.classList.remove('is-loading');
					if (res.success) {
						updateCartUI(res.data);
						showToast(souqAarsal.i18n.added);
						openDrawer();
					} else {
						showToast(res.data && res.data.message ? res.data.message : souqAarsal.i18n.error);
					}
				})
				.catch(function () {
					addBtn.classList.remove('is-loading');
					showToast(souqAarsal.i18n.error);
				});
		}
	});

	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape') {
			closeDrawer();
			var qv = document.getElementById('souq-quick-view');
			if (qv) qv.classList.remove('is-open');
		}
	});

	bindDrawerEvents();
	bindQtyEvents();
})();
