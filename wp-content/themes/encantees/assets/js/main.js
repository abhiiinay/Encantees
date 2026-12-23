/**
 * Encantees front-end behaviour. No dependencies.
 * Header menu and search, rotating headline, mood panels, bestseller rail,
 * scent stages, scent quiz, how it's made, the contact form and the "added to cart" toast.
 */
(function () {
	'use strict';

	var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	function $(selector, root) { return (root || document).querySelector(selector); }
	function $$(selector, root) { return Array.prototype.slice.call((root || document).querySelectorAll(selector)); }

	/* Header: menu, search, compact on scroll ------------------------------ */
	function initHeader() {
		var header = $('[data-enc-header]');
		if (!header) { return; }

		var menuBtn = $('[data-enc-menu-toggle]', header);
		var searchBtn = $('[data-enc-search-toggle]', header);
		var search = $('#enc-search');

		function closeMenu() {
			header.classList.remove('is-open');
			if (menuBtn) { menuBtn.setAttribute('aria-expanded', 'false'); }
		}

		function closeSearch() {
			if (search) { search.hidden = true; }
			if (searchBtn) { searchBtn.setAttribute('aria-expanded', 'false'); }
		}

		if (menuBtn) {
			menuBtn.addEventListener('click', function () {
				var open = !header.classList.contains('is-open');
				closeSearch();
				header.classList.toggle('is-open', open);
				menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
			});
		}

		if (searchBtn && search) {
			searchBtn.addEventListener('click', function () {
				var open = search.hidden;
				closeMenu();
				search.hidden = !open;
				searchBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
				if (open) {
					var input = $('input[type="search"]', search);
					if (input) { input.focus(); }
				}
			});
		}

		document.addEventListener('keydown', function (e) {
			if (e.key !== 'Escape') { return; }
			if (header.classList.contains('is-open')) { closeMenu(); if (menuBtn) { menuBtn.focus(); } }
			if (search && !search.hidden) { closeSearch(); if (searchBtn) { searchBtn.focus(); } }
		});

		document.addEventListener('click', function (e) {
			if (!header.contains(e.target)) { closeMenu(); }
		});

		var ticking = false;
		function onScroll() {
			header.classList.toggle('is-scrolled', window.scrollY > 24);
			ticking = false;
		}
		window.addEventListener('scroll', function () {
			if (!ticking) { window.requestAnimationFrame(onScroll); ticking = true; }
		}, { passive: true });
		onScroll();
	}

	/* Rotating gold words in the hero -------------------------------------- */
	function initWords() {
		var box = $('[data-enc-words]');
		if (!box || reduceMotion) { return; }
		var track = $('.enc-words__track', box);
		var count = track ? track.children.length - 1 : 0; // last child repeats the first.
		if (count < 2) { return; }

		var index = 0;
		window.setInterval(function () {
			if (document.hidden) { return; }
			index += 1;
			track.style.transition = '';
			track.style.transform = 'translateY(' + (-index) + 'em)';
			if (index === count) {
				window.setTimeout(function () {
					track.style.transition = 'none';
					track.style.transform = 'translateY(0)';
					index = 0;
				}, 850);
			}
		}, 2600);
	}

	/* Shop by mood panels ------------------------------------------------------- */
	function initMoods() {
		var wrap = $('[data-enc-moods]');
		if (!wrap) { return; }
		var panels = $$('.enc-mood', wrap);

		panels.forEach(function (panel) {
			var tab = $('.enc-mood__tab', panel);
			if (!tab) { return; }
			tab.addEventListener('click', function () {
				panels.forEach(function (other) {
					var open = other === panel;
					other.classList.toggle('is-open', open);
					var otherTab = $('.enc-mood__tab', other);
					if (otherTab) { otherTab.setAttribute('aria-expanded', open ? 'true' : 'false'); }
				});
				var cta = $('.enc-mood__cta', panel);
				if (cta) { cta.focus({ preventScroll: true }); }
			});
		});
	}

	/* Bestseller rail arrows ---------------------------------------------------- */
	function initRail() {
		var rail = $('[data-enc-rail]');
		if (!rail) { return; }
		var prev = $('[data-enc-rail-prev]');
		var next = $('[data-enc-rail-next]');

		function step() {
			var card = rail.firstElementChild;
			if (!card) { return rail.clientWidth; }
			var gap = parseFloat(window.getComputedStyle(rail).columnGap) || 24;
			return card.getBoundingClientRect().width + gap;
		}

		function update() {
			var max = rail.scrollWidth - rail.clientWidth - 2;
			if (prev) { prev.disabled = rail.scrollLeft <= 2; }
			if (next) { next.disabled = rail.scrollLeft >= max; }
		}

		function go(dir) {
			rail.scrollBy({ left: dir * step(), behavior: reduceMotion ? 'auto' : 'smooth' });
		}

		if (prev) { prev.addEventListener('click', function () { go(-1); }); }
		if (next) { next.addEventListener('click', function () { go(1); }); }
		rail.addEventListener('scroll', update, { passive: true });
		window.addEventListener('resize', update);
		update();
	}

	/* Scent story stages --------------------------------------------------------- */
	function initStages() {
		$$('[data-enc-stages]').forEach(function (box) {
			var buttons = $$('.enc-stage', box);
			var desc = $('[data-enc-stage-desc]', box);

			function select(i) {
				buttons.forEach(function (btn, j) {
					btn.classList.toggle('is-active', j === i);
					btn.classList.toggle('is-filled', j <= i);
					btn.setAttribute('aria-pressed', j === i ? 'true' : 'false');
				});
				if (desc) { desc.textContent = buttons[i].getAttribute('data-desc') || ''; }
			}

			buttons.forEach(function (btn, i) {
				btn.addEventListener('click', function () { select(i); });
			});
			if (buttons.length) { select(0); }
		});
	}

	/* Scent quiz ------------------------------------------------------------------ */
	function initQuiz() {
		var card = $('[data-enc-quiz]');
		if (!card) { return; }
		var dataEl = $('[data-enc-quiz-data]', card);
		var data;
		try { data = JSON.parse(dataEl ? dataEl.textContent : '{}'); } catch (err) { data = {}; }
		var products = data.products || [];
		var i18n = data.i18n || {};

		var steps = $$('.enc-quiz__step', card);
		var result = $('[data-enc-quiz-result]', card);
		var answers = [];

		function show(index) {
			steps.forEach(function (s, i) { s.hidden = i !== index; });
			result.hidden = index < steps.length;
			var focusTarget = index < steps.length ? $('.enc-quiz__question', steps[index]) : $('[data-r="heading"]', result);
			if (focusTarget) { focusTarget.focus({ preventScroll: true }); }
		}

		function range(value) {
			if (value === '0-999') { return [0, 999.99]; }
			if (value === '1000-1999') { return [1000, 1999.99]; }
			if (value === '2000-') { return [2000, Infinity]; }
			return [0, Infinity];
		}

		function score(p) {
			var who = answers[0].value;
			var vibe = answers[1].value;
			var budget = range(answers[2].value);
			var s = 0;

			if (who === 'gift') {
				s += p.gift ? 3 : 1;
			} else if (p['for'].indexOf(who) !== -1) {
				s += 3;
			} else if (p['for'].indexOf('unisex') !== -1 || !p['for'].length) {
				s += 1;
			} else {
				s -= 3;
			}

			if (p.moods.indexOf(vibe) !== -1 || (vibe === 'spicy' && p.moods.indexOf('oud') !== -1)) { s += 3; }

			if (p.price >= budget[0] && p.price <= budget[1]) {
				s += 4;
			} else if (p.price < budget[0]) {
				s += 1; // cheaper than asked is still fine.
			} else {
				s -= 4;
			}
			return s;
		}

		function pick() {
			var best = null;
			var bestScore = -Infinity;
			products.forEach(function (p) { // products arrive sorted by sales, so ties go to the bestseller.
				var s = score(p);
				if (s > bestScore) { best = p; bestScore = s; }
			});
			return best;
		}

		function setText(key, text) {
			var el = $('[data-r="' + key + '"]', result);
			if (el) { el.textContent = text || ''; }
		}

		function render() {
			var p = pick();
			if (!p) { return; }

			var img = $('[data-r="img"]', result);
			if (img) { img.src = p.img; img.alt = p.name; }
			setText('brand', p.brand);
			setText('name', p.name);
			setText('why', p.pitch);
			setText('for', answers.map(function (a) { return a.label; }).join(' · '));

			var price = $('[data-r="price"]', result);
			if (price) { price.innerHTML = p.priceHtml; } // built by WooCommerce on the server.

			var view = $('[data-r="view"]', result);
			if (view) { view.href = p.url; }

			// A fresh button each time, so WooCommerce reads the right product ID.
			var slot = $('[data-r="cart"]', result);
			if (slot) {
				slot.innerHTML = '';
				if (p.cart) {
					var btn = document.createElement('a');
					btn.href = p.cart;
					btn.rel = 'nofollow';
					btn.className = 'enc-btn enc-btn--gold add_to_cart_button' + (p.ajax ? ' ajax_add_to_cart' : '');
					btn.setAttribute('data-quantity', '1');
					btn.setAttribute('data-product_id', String(p.id));
					btn.setAttribute('data-product_sku', p.sku || '');
					btn.textContent = i18n.add || 'Add to cart';
					slot.appendChild(btn);
				}
			}
		}

		steps.forEach(function (step, index) {
			$$('.enc-quiz__opt', step).forEach(function (opt) {
				opt.addEventListener('click', function () {
					answers = answers.slice(0, index);
					answers.push({ value: opt.getAttribute('data-value'), label: opt.getAttribute('data-label') });
					if (index + 1 >= steps.length) { render(); }
					show(index + 1);
				});
			});
			var back = $('[data-enc-quiz-back]', step);
			if (back) {
				back.addEventListener('click', function () {
					answers = answers.slice(0, index - 1);
					show(index - 1);
				});
			}
		});

		var restart = $('[data-enc-quiz-restart]', result);
		if (restart) {
			restart.addEventListener('click', function () {
				answers = [];
				show(0);
				var q = $('.enc-quiz__question', steps[0]);
				if (q) { q.focus({ preventScroll: true }); }
			});
		}
	}

	/* Deal of the day countdown ---------------------------------------------- */
	function initTimer() {
		$$('[data-enc-timer]').forEach(function (box) {
			var mode = box.getAttribute('data-mode');
			var end = parseInt(box.getAttribute('data-end'), 10) || 0;
			var offset = parseInt(box.getAttribute('data-offset'), 10) || 0;
			var nums = {};
			$$('[data-unit]', box).forEach(function (el) { nums[el.getAttribute('data-unit')] = el; });

			function left() {
				var now = Math.floor(Date.now() / 1000);
				if (mode === 'date') { return Math.max(0, end - now); }
				// Midnight in the shop's time zone.
				var local = now + offset;
				return 86400 - (((local % 86400) + 86400) % 86400);
			}

			function pad(n) { return (n < 10 ? '0' : '') + n; }

			function paint() {
				var t = left();
				if (nums.h) { nums.h.textContent = pad(Math.floor(t / 3600)); }
				if (nums.m) { nums.m.textContent = pad(Math.floor((t % 3600) / 60)); }
				if (nums.s) { nums.s.textContent = pad(t % 60); }
				return t;
			}

			paint();
			var timer = window.setInterval(function () {
				if (paint() <= 0 && mode === 'date') { window.clearInterval(timer); }
			}, 1000);
		});
	}

	/* Tabs (shop by budget) ------------------------------------------------------ */
	function initTabs() {
		$$('[data-enc-tabs]').forEach(function (wrap) {
			var tabs = $$('[role="tab"]', wrap);
			if (!tabs.length) { return; }

			function select(i, focus) {
				tabs.forEach(function (tab, j) {
					var on = j === i;
					tab.setAttribute('aria-selected', on ? 'true' : 'false');
					tab.tabIndex = on ? 0 : -1;
					var panel = document.getElementById(tab.getAttribute('aria-controls'));
					if (panel) { panel.hidden = !on; }
				});
				if (focus) { tabs[i].focus(); }
			}

			tabs.forEach(function (tab, i) {
				tab.addEventListener('click', function () { select(i, false); });
				tab.addEventListener('keydown', function (e) {
					var next = null;
					if (e.key === 'ArrowRight') { next = (i + 1) % tabs.length; }
					if (e.key === 'ArrowLeft') { next = (i - 1 + tabs.length) % tabs.length; }
					if (e.key === 'Home') { next = 0; }
					if (e.key === 'End') { next = tabs.length - 1; }
					if (next !== null) { e.preventDefault(); select(next, true); }
				});
			});
		});
	}

	/* Build your duo ------------------------------------------------------------- */
	function initDuo() {
		var wrap = $('[data-enc-duo]');
		if (!wrap) { return; }
		var items = $$('.enc-duo__item', wrap);
		var countEl = $('[data-duo-count]', wrap);
		var totalEl = $('[data-duo-total]', wrap);
		var wasEl = $('[data-duo-was]', wrap);
		var offerEl = $('[data-duo-offer]', wrap);
		var needEl = $('[data-duo-need]', wrap);
		var addBtn = $('[data-duo-add]', wrap);
		var fmt;
		try {
			fmt = new Intl.NumberFormat(wrap.getAttribute('data-locale') || undefined, {
				style: 'currency',
				currency: wrap.getAttribute('data-currency') || 'INR',
				minimumFractionDigits: 0,
				maximumFractionDigits: 0
			});
		} catch (err) { fmt = null; }

		function money(n) { return fmt ? fmt.format(n) : String(Math.round(n)); }

		function picked() { return items.filter(function (it) { return it.classList.contains('is-picked'); }); }

		function update() {
			var chosen = picked();
			var total = 0;
			var regular = 0;
			chosen.forEach(function (it) {
				total += parseFloat(it.getAttribute('data-price')) || 0;
				regular += parseFloat(it.getAttribute('data-regular')) || 0;
			});
			if (countEl) { countEl.textContent = String(chosen.length); }
			if (totalEl) { totalEl.textContent = money(total); }
			if (wasEl) { wasEl.textContent = regular > total ? money(regular) : ''; }
			var ready = chosen.length === items.length;
			if (offerEl) { offerEl.hidden = !ready; }
			if (needEl) { needEl.hidden = ready; }
			if (addBtn) { addBtn.setAttribute('aria-disabled', ready ? 'false' : 'true'); }
		}

		items.forEach(function (it) {
			var toggle = $('.enc-duo__toggle', it);
			if (!toggle) { return; }
			toggle.addEventListener('click', function () {
				var on = !it.classList.contains('is-picked');
				it.classList.toggle('is-picked', on);
				toggle.setAttribute('aria-pressed', on ? 'true' : 'false');
				update();
			});
		});

		var endpoint = window.encantees && window.encantees.wcAjax;
		if (addBtn && endpoint && window.fetch) {
			addBtn.addEventListener('click', function (e) {
				e.preventDefault();
				if (addBtn.getAttribute('aria-disabled') === 'true') { return; }
				addBtn.classList.add('is-busy');
				var url = endpoint.replace('%%endpoint%%', 'add_to_cart');
				var last = null;
				items.reduce(function (chain, it) {
					return chain.then(function () {
						var body = new URLSearchParams();
						body.append('product_id', it.getAttribute('data-id'));
						body.append('quantity', '1');
						return fetch(url, { method: 'POST', credentials: 'same-origin', body: body })
							.then(function (r) { return r.json(); })
							.then(function (data) {
								if (!data || data.error) { throw new Error('add'); }
								last = data;
							});
					});
				}, Promise.resolve()).then(function () {
					addBtn.classList.remove('is-busy');
					if (window.jQuery) {
						window.jQuery(document.body).trigger('added_to_cart', [last.fragments, last.cart_hash, window.jQuery(addBtn)]);
					} else if (last && last.fragments) {
						Object.keys(last.fragments).forEach(function (sel) {
							$$(sel).forEach(function (el) { el.outerHTML = last.fragments[sel]; });
						});
					}
				}).catch(function () {
					addBtn.classList.remove('is-busy');
					window.location.href = addBtn.href; // Fall back to a normal add-to-cart link.
				});
			});
		}

		update();
	}

	/* How it's made: one step open at a time, the bottle follows ------------ */
	function initMaking() {
		var box = $('[data-enc-making]');
		if (!box) { return; }
		var steps = $$('[data-making-step]', box);
		var stage = $('[data-making-stage]', box);
		var bars = $$('[data-making-bar]', box);
		var next = $('[data-making-next]', box);
		var num = $('[data-making-num]', box);
		var name = $('[data-making-name]', box);
		var ghost = $('[data-making-ghost]', box);
		var count = steps.length;
		var current = 0;
		if (!count || !stage) { return; }

		function level(i) {
			return (count <= 1 || i >= count - 1) ? 1 : Math.min(1, (i + 1) / (count - 1));
		}

		function show(i) {
			current = i;
			steps.forEach(function (step, j) {
				var open = j === i;
				var button = $('.enc-making__toggle', step);
				var panel = $('.enc-making__panel', step);
				step.classList.toggle('is-open', open);
				if (button) { button.setAttribute('aria-expanded', open ? 'true' : 'false'); }
				if (panel) { panel.hidden = !open; }
			});
			var full = level(i);
			var label = (i < 9 ? '0' : '') + (i + 1);
			stage.style.setProperty('--enc-level', (full * 100).toFixed(2) + '%');
			stage.classList.toggle('is-capped', full >= 1);
			stage.classList.toggle('is-shipped', count > 1 && i === count - 1);
			if (num) { num.textContent = label; }
			if (ghost) { ghost.textContent = label; }
			if (name) { name.textContent = $('.enc-making__name', steps[i]).textContent; }
			bars.forEach(function (bar, j) { bar.classList.toggle('is-on', j <= i); });
			if (next) {
				$('span', next).textContent = i === count - 1 ? next.getAttribute('data-again') : next.getAttribute('data-next');
			}
		}

		steps.forEach(function (step, j) {
			var button = $('.enc-making__toggle', step);
			if (button) { button.addEventListener('click', function () { show(j); }); }
		});
		if (next) {
			next.addEventListener('click', function () { show((current + 1) % count); });
		}
	}

	/* Contact form: the topic sets the message hint; the first topic asks for an order number */
	function initContact() {
		var form = $('[data-enc-contact]');
		if (!form) { return; }
		var radios = $$('input[name="enc_ct_topic"]', form);
		var order = $('[data-contact-order]', form);
		var message = $('#enc-ct-message', form);
		if (!radios.length) { return; }

		function update() {
			var picked = radios.filter(function (r) { return r.checked; })[0] || radios[0];
			if (order) { order.hidden = !picked.hasAttribute('data-order'); }
			if (message && picked.getAttribute('data-hint') !== null) { message.placeholder = picked.getAttribute('data-hint'); }
		}
		radios.forEach(function (r) { r.addEventListener('change', update); });
		update();
	}

	/* "Added to cart" toast (WooCommerce fires a jQuery event) -------------------- */
	function initToast() {
		var toast = $('[data-enc-toast]');
		if (!toast || !window.jQuery) { return; }
		var timer;
		window.jQuery(document.body).on('added_to_cart', function () {
			toast.hidden = false;
			window.clearTimeout(timer);
			timer = window.setTimeout(function () { toast.hidden = true; }, 4000);
		});
	}

	function init() {
		initHeader();
		initWords();
		initMoods();
		initRail();
		initStages();
		initQuiz();
		initTimer();
		initTabs();
		initDuo();
		initMaking();
		initContact();
		initToast();
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
}());
