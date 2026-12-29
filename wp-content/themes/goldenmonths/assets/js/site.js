/* The Golden Months: front-end behaviour. No dependencies. */
(function () {
	'use strict';

	var S = window.gmSite || { i18n: {}, pincode: {} };
	var $ = function (sel, ctx) { return (ctx || document).querySelector(sel); };
	var $$ = function (sel, ctx) { return Array.prototype.slice.call((ctx || document).querySelectorAll(sel)); };

	/* Toast ---------------------------------------------------------------- */
	var toastTimer;
	function toast(html) {
		var t = $('.toast');
		if (!t) { return; }
		t.innerHTML = html;
		t.hidden = false;
		clearTimeout(toastTimer);
		toastTimer = setTimeout(function () { t.hidden = true; }, 4000);
	}

	/* Phone menu and search ------------------------------------------------ */
	var lastFocus;
	function openDrawer() {
		var d = $('#gm-menu');
		if (!d) { return; }
		lastFocus = document.activeElement;
		d.hidden = false;
		document.body.classList.add('no-scroll');
		$('[data-open="menu"]').setAttribute('aria-expanded', 'true');
		var first = $('a, button', d.querySelector('.drawer-panel'));
		if (first) { first.focus(); }
	}
	function closeDrawer() {
		var d = $('#gm-menu');
		if (!d || d.hidden) { return; }
		d.hidden = true;
		document.body.classList.remove('no-scroll');
		$('[data-open="menu"]').setAttribute('aria-expanded', 'false');
		if (lastFocus) { lastFocus.focus(); }
	}
	document.addEventListener('click', function (e) {
		var open = e.target.closest('[data-open]');
		if (open) {
			if (open.dataset.open === 'menu') { openDrawer(); }
			if (open.dataset.open === 'search') {
				var p = $('#gm-search');
				p.hidden = !p.hidden;
				open.setAttribute('aria-expanded', String(!p.hidden));
				if (!p.hidden) { $('input', p).focus(); }
			}
			return;
		}
		if (e.target.closest('[data-close]') || e.target.id === 'gm-menu') { closeDrawer(); }
	});
	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape') {
			closeDrawer();
			var p = $('#gm-search');
			if (p && !p.hidden) { p.hidden = true; }
		}
	});

	/* Wishlist (signed-in customers only) ------------------------------- */
	function setWishCount(n) {
		$$('[data-wish-count]').forEach(function (c) { c.textContent = n; c.hidden = !n; });
		$$('.wish-link').forEach(function (l) { l.setAttribute('aria-label', S.i18n.wishlist + (n ? ', ' + n : '')); });
	}
	function paintWish(id, on) {
		$$('[data-wish="' + id + '"]').forEach(function (x) {
			x.classList.toggle('on', on);
			x.setAttribute('aria-pressed', String(on));
			x.setAttribute('aria-label', on ? S.i18n.wishRemove : S.i18n.wishAdd);
		});
	}
	document.addEventListener('click', function (e) {
		var b = e.target.closest('[data-wish]');
		if (!b) { return; }
		e.preventDefault();
		var id = b.dataset.wish;
		if (!S.loggedIn) {
			// Remember the product and the page, then ask them to sign in.
			document.cookie = 'gm_wish_pending=' + id + ';path=/;max-age=3600;SameSite=Lax';
			document.cookie = 'gm_wish_back=' + encodeURIComponent(location.href) + ';path=/;max-age=3600;SameSite=Lax';
			location.href = S.loginUrl;
			return;
		}
		var on = !b.classList.contains('on');
		paintWish(id, on);
		var fd = new FormData();
		fd.append('action', 'gm_wishlist');
		fd.append('nonce', S.nonce);
		fd.append('id', id);
		if (on) { fd.append('on', '1'); }
		fetch(S.ajax, { method: 'POST', body: fd, credentials: 'same-origin' })
			.then(function (r) { return r.json(); })
			.then(function (r) {
				if (r && r.success) { setWishCount(r.data.count); } else { paintWish(id, !on); }
			})
			.catch(function () { paintWish(id, !on); });
		if (!on && b.closest('[data-wishlist-grid]')) {
			var card = b.closest('.product-card');
			if (card) { card.remove(); }
		}
		if (on && window.dataLayer) {
			var item = b.closest('.product-card, .product-page');
			var btn = item ? $('[data-gm-item]', item) : null;
			if (btn) { window.dataLayer.push({ ecommerce: null }); window.dataLayer.push({ event: 'add_to_wishlist', ecommerce: { currency: S.currency, items: [JSON.parse(btn.dataset.gmItem)] } }); }
		}
	});

	/* Email code on Create an account ----------------------------------- */
	document.addEventListener('click', function (e) {
		var btn = e.target.closest('[data-otp-send]');
		if (!btn) { return; }
		e.preventDefault();
		var email = $('#reg_email'), msg = $('#otp-msg');
		if (!email || !email.reportValidity()) { return; }
		btn.disabled = true;
		var fd = new FormData();
		fd.append('action', 'gm_send_otp');
		fd.append('nonce', S.nonce);
		fd.append('email', email.value);
		fetch(S.ajax, { method: 'POST', body: fd, credentials: 'same-origin' })
			.then(function (r) { return r.json(); })
			.then(function (r) {
				msg.textContent = r.data && r.data.msg ? r.data.msg : '';
				msg.classList.toggle('is-err', !r.success);
				if (r.success) {
					btn.textContent = S.i18n.resend;
					$('#reg_otp').focus();
					setTimeout(function () { btn.disabled = false; }, 60000);
				} else { btn.disabled = false; }
			})
			.catch(function () { btn.disabled = false; });
	});

	/* Forms (WhatsApp list, contact) --------------------------------------- */
	document.addEventListener('submit', function (e) {
		var f = e.target.closest('[data-gm-form]');
		if (!f || !window.fetch) { return; }
		e.preventDefault();
		var msg = $('.form-msg', f), btn = $('button[type=submit]', f);
		if (btn) { btn.disabled = true; }
		fetch(f.getAttribute('action'), { method: 'POST', body: new FormData(f), credentials: 'same-origin', headers: { Accept: 'application/json' } })
			.then(function (r) { return r.json(); })
			.then(function (d) {
				if (msg) { msg.textContent = d.message; msg.className = 'form-msg ' + (d.ok ? 'ok' : 'err'); }
				if (d.ok) {
					f.reset();
					if (window.dataLayer) { window.dataLayer.push({ event: 'generate_lead', form: (f.querySelector('[name=action]') || {}).value }); }
				}
			})
			.catch(function () { if (msg) { msg.textContent = 'Sorry, something went wrong. Please try again.'; msg.className = 'form-msg err'; } })
			.finally(function () { if (btn) { btn.disabled = false; } });
	});
	if (/[?&]gm_form=sent/.test(location.search)) { toast('Thank you. We’ve got your message.'); }

	/* Frequently bought together ------------------------------------------- */
	$$('[data-bundle]').forEach(function (f) {
		var pct = parseFloat(f.dataset.percent) || 0;
		var fmt = function (n) { return (S.currencySymbol || '₹') + Math.round(n).toLocaleString('en-IN'); };
		function update() {
			var boxes = $$('input[type=checkbox]', f), on = boxes.filter(function (b) { return b.checked; });
			var sum = on.reduce(function (t, b) { return t + (parseFloat(b.dataset.price) || 0); }, 0);
			var extra = on.length > 1;
			$('[data-bundle-total]', f).textContent = fmt(extra ? sum * (1 - pct / 100) : sum);
			var was = $('[data-bundle-was]', f);
			was.hidden = !extra; was.textContent = fmt(sum);
			$('[data-bundle-count]', f).textContent = on.length + (on.length === 1 ? ' item' : ' items') + (extra ? ' · ' + pct + '% off your order' : '');
			$('[data-bundle-btn]', f).disabled = !extra;
		}
		f.addEventListener('change', update);
		f.addEventListener('submit', function () {
			if (!window.dataLayer) { return; }
			var items = $$('input[type=checkbox]:checked', f).map(function (b) { var it = JSON.parse(b.dataset.gmItem); it.quantity = 1; return it; });
			window.dataLayer.push({ ecommerce: null });
			window.dataLayer.push({ event: 'add_to_cart', bundle: true, ecommerce: { currency: S.currency, value: items.reduce(function (t, i) { return t + (i.price || 0); }, 0), items: items } });
		});
		update();
	});

	/* Prize wheel popup ---------------------------------------------------- */
	var prize = $('#gm-prize');
	if (prize && prize.showModal) {
		var KEY = 'gm_prize_popup', state = {};
		try { state = JSON.parse(localStorage.getItem(KEY) || '{}'); } catch (err) { state = {}; }
		var save = function () { try { localStorage.setItem(KEY, JSON.stringify(state)); } catch (err) {} };
		// Comes back on every visit until the form is filled in; closing it only hides it for this visit.
		var closedThisVisit = false;
		try { closedThisVisit = !!sessionStorage.getItem(KEY); } catch (err) {}
		var due = !state.done && !closedThisVisit;
		var openPrize = function () {
			if (prize.open || document.querySelector('dialog[open]')) { return; }
			prize.showModal();
			if (window.dataLayer) { window.dataLayer.push({ event: 'popup_view', popup: 'prize_wheel' }); }
		};
		if (due) {
			var t = setTimeout(openPrize, Math.max(3, parseInt(prize.dataset.delay, 10) || 12) * 1000);
			document.addEventListener('mouseout', function leave(e) {
				if (!e.relatedTarget && e.clientY < 10) { clearTimeout(t); openPrize(); document.removeEventListener('mouseout', leave); }
			});
		}
		document.addEventListener('click', function (e) {
			if (e.target.closest('[data-open-prize]')) { e.preventDefault(); openPrize(); }
			if (e.target.closest('[data-close-prize]') || e.target === prize) { prize.close(); }
			var cp = e.target.closest('[data-copy-code]');
			if (cp && navigator.clipboard) { navigator.clipboard.writeText($('[data-won-code]', prize).textContent).then(function () { cp.textContent = 'Copied'; }); }
		});
		prize.addEventListener('close', function () { if (!state.done) { try { sessionStorage.setItem(KEY, '1'); } catch (err) {} } });
		var form = $('.prize-form', prize);
		form.addEventListener('submit', function (e) {
			e.preventDefault();
			e.stopImmediatePropagation();
			if (!form.reportValidity()) { return; }
			var msg = $('.form-msg', form), btn = $('button[type=submit]', form);
			btn.disabled = true;
			fetch(form.getAttribute('action'), { method: 'POST', body: new FormData(form), credentials: 'same-origin', headers: { Accept: 'application/json' } })
				.then(function (r) { return r.json(); })
				.then(function (d) {
					if (!d.ok || !d.prize) { msg.textContent = d.message; msg.className = 'form-msg err'; btn.disabled = false; return; }
					state.done = 1; save();
					if (window.dataLayer) { window.dataLayer.push({ event: 'generate_lead', form: 'popup', prize: d.prize.label }); }
					var n = parseInt(prize.dataset.prizes, 10), seg = 360 / n;
					var turn = 360 * 6 + (360 - (d.prize.index + 0.5) * seg);
					var wheel = $('[data-wheel]', prize);
					var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
					wheel.style.transition = reduce ? 'none' : 'transform 4.5s cubic-bezier(.17,.67,.12,1)';
					wheel.style.transform = 'rotate(' + turn + 'deg)';
					setTimeout(function () {
						var won = $('[data-prize-step=won]', prize), title = $('[data-won-title]', won), text = $('[data-won-text]', won);
						title.textContent = title.dataset.template.replace('{prize}', d.prize.label);
						text.textContent = text.dataset.template.replace('{code}', d.prize.code);
						$('[data-won-code]', won).textContent = d.prize.code;
						$('[data-prize-step=form]', prize).hidden = true;
						won.hidden = false;
						title.focus();
					}, reduce ? 300 : 4800);
				})
				.catch(function () { msg.textContent = 'Sorry, something went wrong. Please try again.'; msg.className = 'form-msg err'; btn.disabled = false; });
		}, true);
	}

	/* Checklist ticks (kept in this browser) ------------------------------- */
	$$('[data-checklist]').forEach(function (list) {
		var key = 'gm_checklist_' + location.pathname, saved = {};
		try { saved = JSON.parse(localStorage.getItem(key) || '{}'); } catch (err) { saved = {}; }
		$$('[data-check]', list).forEach(function (box) {
			box.checked = !!saved[box.dataset.check];
			box.addEventListener('change', function () {
				saved[box.dataset.check] = box.checked;
				try { localStorage.setItem(key, JSON.stringify(saved)); } catch (err) { /* private mode */ }
			});
		});
	});

	/* Reels ---------------------------------------------------------------- */
	var dialog = $('#gm-reel');
	document.addEventListener('click', function (e) {
		var r = e.target.closest('[data-reel]');
		if (r && dialog && dialog.showModal) {
			e.preventDefault();
			var v = $('video', dialog);
			v.src = r.dataset.reel;
			dialog.showModal();
			v.play().catch(function () {});
			if (window.dataLayer) { window.dataLayer.push({ event: 'video_play', video_title: ($('.reel-title', r) || {}).textContent }); }
		}
		if (e.target.closest('[data-close-reel]') || e.target === dialog) { dialog.close(); }
	});
	if (dialog) { dialog.addEventListener('close', function () { var v = $('video', dialog); v.pause(); v.removeAttribute('src'); v.load(); }); }

	/* Product gallery ------------------------------------------------------ */
	$$('[data-gallery]').forEach(function (g) {
		var main = $('.gallery-img', g);
		$$('.thumb', g).forEach(function (t) {
			t.addEventListener('click', function () {
				if (!main) { return; }
				main.src = t.dataset.full;
				if (t.dataset.srcset) { main.srcset = t.dataset.srcset; } else { main.removeAttribute('srcset'); }
				if (t.dataset.zoom) { main.dataset.zoom = t.dataset.zoom; }
				$$('.thumb', g).forEach(function (x) { x.classList.remove('on'); x.removeAttribute('aria-current'); });
				t.classList.add('on');
				t.setAttribute('aria-current', 'true');
			});
		});
	});

	/* Larger photo with zoom ---------------------------------------------- */
	$$('[data-gallery]').forEach(function (g) {
		var dlg = $('[data-zoom-dlg]', g), main = $('.gallery-img', g);
		if (!dlg || !main || typeof dlg.showModal !== 'function') { return; }
		var stage = $('[data-zoom-stage]', dlg), img = $('[data-zoom-img]', dlg);
		var thumbs = $$('.thumb', g), urls = thumbs.length ? thumbs.map(function (t) { return t.dataset.zoom; }) : [main.dataset.zoom];
		var idx = 0;
		function show(i) {
			idx = (i + urls.length) % urls.length;
			dlg.classList.remove('zoomed');
			img.src = urls[idx];
		}
		function open() {
			var cur = urls.indexOf(main.dataset.zoom);
			show(cur < 0 ? 0 : cur);
			dlg.showModal();
		}
		main.addEventListener('click', open);
		main.style.cursor = 'zoom-in';
		$$('[data-zoom-open]', g).forEach(function (b) { b.addEventListener('click', open); });
		$('[data-zoom-close]', dlg).addEventListener('click', function () { dlg.close(); });
		$$('[data-zoom-step]', dlg).forEach(function (b) { b.addEventListener('click', function () { show(idx + parseInt(b.dataset.zoomStep, 10)); }); });
		dlg.addEventListener('keydown', function (e) {
			if (urls.length > 1 && e.key === 'ArrowRight') { show(idx + 1); }
			if (urls.length > 1 && e.key === 'ArrowLeft') { show(idx - 1); }
		});
		img.addEventListener('click', function (e) {
			if (dlg.classList.contains('zoomed')) { dlg.classList.remove('zoomed'); return; }
			var r = img.getBoundingClientRect(), fx = (e.clientX - r.left) / r.width, fy = (e.clientY - r.top) / r.height;
			dlg.classList.add('zoomed');
			stage.scrollLeft = fx * stage.scrollWidth - stage.clientWidth / 2;
			stage.scrollTop = fy * stage.scrollHeight - stage.clientHeight / 2;
		});
	});

	/* Inside the box: item cards ------------------------------------------- */
	$$('[data-kit-box]').forEach(function (box) {
		var spots = $$('.kit-spot', box), hover = window.matchMedia('(hover: hover)').matches, timer;
		function set(i, on) {
			spots.forEach(function (s, j) {
				var open = on && j === i;
				s.classList.toggle('open', open);
				$('.kit-dot', s).setAttribute('aria-expanded', open ? 'true' : 'false');
			});
		}
		spots.forEach(function (s, i) {
			var dot = $('.kit-dot', s);
			dot.addEventListener('click', function (e) { e.stopPropagation(); set(i, hover ? true : !s.classList.contains('open')); });
			if (hover) {
				s.addEventListener('mouseenter', function () { clearTimeout(timer); set(i, true); });
				s.addEventListener('mouseleave', function () { timer = setTimeout(function () { set(i, false); }, 200); });
			}
		});
		$$('[data-kit-item]', box).forEach(function (b) {
			var i = parseInt(b.dataset.kitItem, 10);
			b.addEventListener('click', function (e) { e.stopPropagation(); set(i, true); $('.kit-dot', spots[i]).focus(); });
			if (hover) {
				b.addEventListener('mouseenter', function () { clearTimeout(timer); set(i, true); });
				b.addEventListener('mouseleave', function () { timer = setTimeout(function () { set(i, false); }, 200); });
			}
		});
		document.addEventListener('click', function (e) { if (!e.target.closest('.kit-card')) { set(-1, false); } });
		document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { set(-1, false); } });
	});

	/* Quantity stepper ----------------------------------------------------- */
	function stepper(root) {
		$$('.quantity', root).forEach(function (q) {
			var input = $('input.qty', q);
			if (!input || q.dataset.stepper || input.type === 'hidden') { return; }
			q.dataset.stepper = '1';
			function mk(dir, label, svg) {
				var b = document.createElement('button');
				b.type = 'button'; b.className = 'qty-btn'; b.setAttribute('aria-label', label); b.innerHTML = svg;
				b.addEventListener('click', function () {
					var step = parseFloat(input.step) || 1, min = parseFloat(input.min) || 1, max = parseFloat(input.max) || Infinity;
					var v = Math.min(max, Math.max(min, (parseFloat(input.value) || min) + dir * step));
					input.value = v;
					input.dispatchEvent(new Event('change', { bubbles: true }));
				});
				return b;
			}
			q.insertBefore(mk(-1, 'Decrease quantity', '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M6 12h12"/></svg>'), input);
			q.appendChild(mk(1, 'Increase quantity', '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M12 6v12M6 12h12"/></svg>'));
		});
	}
	stepper(document);
	if (window.jQuery) {
		window.jQuery(document.body).on('updated_cart_totals updated_wc_div', function () { stepper(document); });
	}
	// Cart: update the bag as soon as the quantity changes.
	document.addEventListener('change', function (e) {
		if (e.target.matches('.woocommerce-cart-form input.qty')) {
			var upd = $('.woocommerce-cart-form [name=update_cart]');
			if (upd) { upd.disabled = false; clearTimeout(window.gmCartT); window.gmCartT = setTimeout(function () { upd.click(); }, 500); }
		}
		if (e.target.matches('select[data-autosubmit]')) { e.target.form.submit(); }
		if (e.target.matches('#gm_is_gift')) { e.target.closest('.gift-fields').classList.toggle('is-gift', e.target.checked); }
	});
	var gift = $('#gm_is_gift');
	if (gift && gift.checked) { gift.closest('.gift-fields').classList.add('is-gift'); }

	/* Pincode check -------------------------------------------------------- */
	$$('[data-pincode]').forEach(function (f) {
		var key = 'gm_pincode';
		var input = $('input', f), msg = $('.pin-msg', f);
		try { if (localStorage.getItem(key)) { input.value = localStorage.getItem(key); } } catch (err) {}
		f.addEventListener('submit', function (e) {
			e.preventDefault();
			var pin = (input.value || '').replace(/\D/g, '');
			if (!/^[1-9][0-9]{5}$/.test(pin)) { msg.textContent = S.pincode.bad; msg.className = 'pin-msg small err'; return; }
			var blocked = (S.pincode.blocked || []).some(function (p) { return p && pin.indexOf(p.replace(/\D/g, '')) === 0; });
			if (blocked) { msg.textContent = (S.pincode.no || '').replace('{pincode}', pin); msg.className = 'pin-msg small err'; return; }
			try { localStorage.setItem(key, pin); } catch (err) {}
			var fallback = function () { msg.textContent = (S.pincode.ok || '').replace('{pincode}', pin); msg.className = 'pin-msg small ok'; };
			msg.textContent = S.pincode.wait || ''; msg.className = 'pin-msg small';
			var body = new FormData();
			body.append('action', 'gm_pincode'); body.append('nonce', S.nonce || ''); body.append('pin', pin); body.append('product', f.getAttribute('data-product') || '');
			fetch(S.ajax, { method: 'POST', body: body, credentials: 'same-origin' })
				.then(function (r) { return r.json(); })
				.then(function (r) {
					if (!r || !r.data || (r.success && !r.data.live)) { fallback(); return; }
					msg.textContent = r.data.msg; msg.className = 'pin-msg small ' + (r.success && r.data.ok ? 'ok' : 'err');
				})
				.catch(fallback);
		});
	});

	/* Sticky Add to bag on phones ------------------------------------------ */
	var sticky = $('[data-sticky-buy]'), buyBox = $('.buy-box');
	if (sticky && buyBox && 'IntersectionObserver' in window) {
		sticky.hidden = false;
		new IntersectionObserver(function (entries) {
			sticky.classList.toggle('show', !entries[0].isIntersecting && entries[0].boundingClientRect.top < 0);
		}).observe(buyBox);
		$('[data-sticky-add]', sticky).addEventListener('click', function () {
			var b = $('.single_add_to_cart_button', buyBox);
			if (b) { b.click(); } else { buyBox.scrollIntoView({ behavior: 'smooth', block: 'center' }); }
		});
	}

	/* Add to bag analytics + confirmation ---------------------------------- */
	function pushAdd(item, qty) {
		if (!window.dataLayer || !item) { return; }
		item.quantity = qty || 1;
		window.dataLayer.push({ ecommerce: null });
		window.dataLayer.push({ event: 'add_to_cart', ecommerce: { currency: S.currency, value: (item.price || 0) * item.quantity, items: [item] } });
	}
	if (window.jQuery) {
		window.jQuery(document.body).on('added_to_cart', function (ev, fragments, hash, $button) {
			var el = $button && $button[0];
			if (el && el.dataset.gmItem) { pushAdd(JSON.parse(el.dataset.gmItem), parseInt(el.dataset.quantity || '1', 10)); }
			toast((S.i18n.added || 'Added to your bag') + ' <a href="' + S.cartUrl + '">View bag</a>');
		});
	}
	// Product page form (full page submit): record before leaving.
	document.addEventListener('submit', function (e) {
		var f = e.target;
		if (!f.matches || !f.matches('.buy-box form.cart')) { return; }
		var box = f.closest('[data-gm-item]');
		var q = $('input.qty', f);
		if (box) { pushAdd(JSON.parse(box.dataset.gmItem), q ? parseInt(q.value, 10) : 1); }
	});
}());
