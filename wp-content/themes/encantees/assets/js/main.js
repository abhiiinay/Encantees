/**
 * Encantees front-end behaviour. No dependencies.
 * Header menu and search, rotating headline, mood panels, bestseller rail,
 * scent stages, scent quiz, how it's made, the contact form, the "added to cart" toast,
 * the shop and product pages, the cart page, the checkout's PIN code helper, the fade-ins on scroll
 * and the product-card backgrounds that match each photo.
 * The scenes hero has its own file, scenes.js.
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
	/* Every quiz on the page: the home page section and the shop's quiz band. */
	function initQuiz() {
		$$('[data-enc-quiz]').forEach(setupQuiz);
	}

	function setupQuiz(card) {
		var dataEl = $('[data-enc-quiz-data]', card);
		var data;
		try { data = JSON.parse(dataEl ? dataEl.textContent : '{}'); } catch (err) { data = {}; }
		var products = data.products || [];
		var i18n = data.i18n || {};

		var steps = $$('[data-step]', card);
		var result = $('[data-enc-quiz-result]', card);
		var answers = [];

		function show(index) {
			steps.forEach(function (s, i) { s.hidden = i !== index; });
			result.hidden = index < steps.length;
			var focusTarget = index < steps.length ? $('[data-enc-quiz-q], .enc-quiz__question', steps[index]) : $('[data-r="heading"]', result);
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

			$$('[data-r="view"]', result).forEach(function (view) { view.href = p.url; });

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
			$$('[data-value]', step).forEach(function (opt) {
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

		// From the shop's quiz band: ?quiz=men answers the first question.
		var pre = (window.location.search.match(/[?&]quiz=([a-z0-9-]+)/) || [])[1];
		var preOpt = pre && steps[0] ? $('[data-value="' + pre + '"]', steps[0]) : null;

		var restart = $('[data-enc-quiz-restart]', result);
		if (restart) {
			restart.addEventListener('click', function () {
				answers = [];
				show(0);
				var q = $('[data-enc-quiz-q], .enc-quiz__question', steps[0]);
				if (q) { q.focus({ preventScroll: true }); }
			});
		}

		if (preOpt) { preOpt.click(); }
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
		form.addEventListener('submit', function (e) { e.preventDefault(); });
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

	/* Shop: "Show more" adds the next page of cards without leaving the page ------ */
	function initShopMore() {
		var pager = $('[data-enc-pager]');
		var grid = $('[data-enc-grid]');
		if (!pager || !grid || !window.fetch || !window.DOMParser) { return; }
		var total = parseInt(pager.getAttribute('data-total'), 10) || 0;
		var shown = parseInt(pager.getAttribute('data-shown'), 10) || 0;
		var showing = pager.getAttribute('data-showing') || '';
		var allText = pager.getAttribute('data-all') || '';

		function num(n) {
			try { return n.toLocaleString(document.documentElement.lang || undefined); } catch (err) { return String(n); }
		}

		pager.addEventListener('click', function (e) {
			var more = e.target.closest('[data-enc-more]');
			if (!more) { return; }
			e.preventDefault();
			if (more.classList.contains('is-loading')) { return; }
			more.classList.add('is-loading');
			more.setAttribute('aria-busy', 'true');
			window.fetch(more.getAttribute('href'), { credentials: 'same-origin' }).then(function (res) {
				if (!res.ok) { throw new Error(String(res.status)); }
				return res.text();
			}).then(function (html) {
				var doc = new window.DOMParser().parseFromString(html, 'text/html');
				var cards = $$('[data-enc-grid] > .enc-pcard', doc);
				var first = null;
				cards.forEach(function (card) {
					var node = document.importNode(card, true);
					grid.appendChild(node);
					if (!first) { first = node; }
				});
				shown = Math.min(total, shown + cards.length);
				var next = $('[data-enc-more]', doc);
				var text = $('[data-enc-pager-text]', pager);
				var bar = $('[data-enc-pager-bar]', pager);
				if (next && cards.length && shown < total) {
					more.setAttribute('href', next.getAttribute('href'));
					if (text) { text.textContent = showing.replace('%1$s', num(shown)).replace('%2$s', num(total)); }
					if (bar) { bar.style.width = Math.round(shown / Math.max(total, 1) * 100) + '%'; }
					more.classList.remove('is-loading');
					more.removeAttribute('aria-busy');
				} else {
					pager.textContent = '';
					var done = document.createElement('p');
					done.className = 'enc-pager__text';
					done.setAttribute('role', 'status');
					done.textContent = allText.replace('%s', num(total));
					pager.appendChild(done);
				}
				var link = first ? $('.enc-pcard__title a', first) : null;
				if (link) { link.focus({ preventScroll: true }); }
			}).catch(function () {
				window.location.href = more.getAttribute('href');
			});
		});
	}

	/* Product page: pictures, sizes, quantity, totals, buy bar, review form ------ */
	function initProduct() {
		var root = $('[data-enc-product]');
		if (!root) { return; }
		var jq = window.jQuery;
		var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		var money = {};
		try { money = JSON.parse(root.getAttribute('data-enc-money') || '{}'); } catch (err) { money = {}; }

		function fmt(n, decimals) {
			var d = typeof decimals === 'number' ? decimals : (parseInt(money.decimals, 10) || 0);
			var parts = Math.abs(n).toFixed(d).split('.');
			var whole = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, money.thousand || ',');
			var value = (n < 0 ? '-' : '') + whole + (d > 0 ? (money.dec || '.') + parts[1] : '');
			var sym = money.symbol || '';
			if (money.pos === 'right') { return value + sym; }
			if (money.pos === 'left_space') { return sym + '\u00a0' + value; }
			if (money.pos === 'right_space') { return value + '\u00a0' + sym; }
			return sym + value;
		}

		var icons = {
			minus: '<svg class="enc-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M5 12h14"/></svg>',
			plus: '<svg class="enc-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M12 5v14M5 12h14"/></svg>'
		};

		var form = $('form.cart', root);
		var qty = form ? $('input.qty', form) : null;
		var addBtn = form ? $('.single_add_to_cart_button.button', form) : null;
		var priceOut = $('[data-enc-price]', root);
		var priceStart = priceOut ? priceOut.innerHTML : '';
		var saveOut = $('[data-enc-save-out]', root);
		var saveStart = saveOut ? { text: saveOut.textContent, hidden: saveOut.hidden } : null;
		var bar = $('[data-enc-bar]');
		var barPrice = bar ? $('[data-enc-bar-price]', bar) : null;
		var barStart = barPrice ? barPrice.innerHTML : '';
		var unit = parseFloat(root.getAttribute('data-enc-unit')) || 0;

		/* Pictures: thumbnails, arrows, dots and swiping. */
		var gallery = $('[data-enc-gallery]', root);
		var slides = gallery ? $$('[data-enc-slide]', gallery) : [];
		var current = 0;
		var caption = gallery ? $('[data-enc-caption-out]', gallery) : null;
		function showSlide(i) {
			if (!slides.length) { return; }
			current = (i + slides.length) % slides.length;
			slides.forEach(function (slide, j) { slide.hidden = j !== current; });
			$$('[data-enc-go]', gallery).forEach(function (btn) {
				btn.setAttribute('aria-pressed', String(parseInt(btn.getAttribute('data-enc-go'), 10) === current));
			});
			if (caption) {
				var words = slides[current].getAttribute('data-enc-caption');
				caption.textContent = (current + 1) + ' / ' + slides.length + (words ? ' · ' + words : '');
			}
		}
		if (gallery && slides.length > 1) {
			$$('[data-enc-go]', gallery).forEach(function (btn) {
				btn.addEventListener('click', function () { showSlide(parseInt(btn.getAttribute('data-enc-go'), 10) || 0); });
			});
			$$('[data-enc-step]', gallery).forEach(function (btn) {
				btn.addEventListener('click', function () { showSlide(current + (parseInt(btn.getAttribute('data-enc-step'), 10) || 1)); });
			});
			var stage = $('.enc-pd__stage', gallery);
			var startX = null;
			var startY = null;
			stage.addEventListener('touchstart', function (e) {
				startX = e.touches[0].clientX;
				startY = e.touches[0].clientY;
			}, { passive: true });
			stage.addEventListener('touchend', function (e) {
				if (startX === null) { return; }
				var dx = e.changedTouches[0].clientX - startX;
				var dy = e.changedTouches[0].clientY - startY;
				if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy)) { showSlide(current + (dx < 0 ? 1 : -1)); }
				startX = null;
			}, { passive: true });
			showSlide(0);
		}

		/* The first picture follows the chosen size when that size has its own picture. */
		var firstImg = slides[0] ? $('img', slides[0]) : null;
		var firstStart = firstImg ? { src: firstImg.getAttribute('src'), srcset: firstImg.getAttribute('srcset'), sizes: firstImg.getAttribute('sizes') } : null;
		function setFirstImage(image) {
			if (!firstImg) { return; }
			var data = image && image.src ? image : firstStart;
			firstImg.setAttribute('src', data.src);
			if (data.srcset) { firstImg.setAttribute('srcset', data.srcset); } else { firstImg.removeAttribute('srcset'); }
			if (data.sizes) { firstImg.setAttribute('sizes', data.sizes); } else { firstImg.removeAttribute('sizes'); }
			if (image && image.src) { showSlide(0); }
		}

		/* Quantity: − and + around WooCommerce's number box. */
		if (qty && qty.type === 'number') {
			var box = qty.closest('.quantity');
			var less = document.createElement('button');
			var more = document.createElement('button');
			less.type = 'button';
			more.type = 'button';
			less.className = 'enc-qty-btn';
			more.className = 'enc-qty-btn';
			less.setAttribute('aria-label', money.less || '−');
			more.setAttribute('aria-label', money.more || '+');
			less.innerHTML = icons.minus;
			more.innerHTML = icons.plus;
			box.insertBefore(less, qty);
			if (qty.nextSibling) { box.insertBefore(more, qty.nextSibling); } else { box.appendChild(more); }
			var stepQty = function (dir) {
				var min = parseFloat(qty.min) || 1;
				var max = parseFloat(qty.max) || Infinity;
				var step = parseFloat(qty.step) || 1;
				var value = (parseFloat(qty.value) || min) + dir * step;
				qty.value = Math.max(min, Math.min(max, value));
				qty.dispatchEvent(new Event('change', { bubbles: true }));
			};
			less.addEventListener('click', function () { stepQty(-1); });
			more.addEventListener('click', function () { stepQty(1); });
		}

		/* The phone buy bar shows the total for the chosen size and quantity. */
		function paintTotal() {
			var count = qty ? (parseFloat(qty.value) || 1) : 1;
			if (barPrice) {
				if (unit > 0) { barPrice.textContent = fmt(unit * count); } else { barPrice.innerHTML = barStart; }
			}
		}
		if (qty) {
			qty.addEventListener('change', paintTotal);
			qty.addEventListener('input', paintTotal);
		}
		paintTotal();

		/* Sizes: buttons that drive WooCommerce's own size dropdown. */
		var vform = form && form.classList.contains('variations_form') ? form : null;
		if (vform && jq) {
			var variations = [];
			try { variations = JSON.parse(vform.getAttribute('data-product_variations')) || []; } catch (err) { variations = []; }
			var selects = $$('table.variations select', vform);
			var perOut = null;
			var perSelect = null;

			selects.forEach(function (sel) {
				var group = document.createElement('div');
				var label = sel.id ? $('label[for="' + sel.id + '"]', vform) : null;
				group.className = 'enc-sizes';
				group.setAttribute('role', 'group');
				group.setAttribute('aria-label', label ? label.textContent.trim() : sel.name);
				Array.prototype.forEach.call(sel.options, function (opt) {
					if (!opt.value) { return; }
					var btn = document.createElement('button');
					var name = document.createElement('span');
					btn.type = 'button';
					btn.className = 'enc-size';
					btn.setAttribute('data-value', opt.value);
					btn.setAttribute('aria-pressed', 'false');
					name.className = 'enc-size__name';
					name.textContent = opt.textContent;
					btn.appendChild(name);
					if (selects.length === 1) {
						var match = variations.filter(function (v) {
							var a = v.attributes ? v.attributes[sel.name] : undefined;
							return a === opt.value || a === '';
						})[0];
						if (match && typeof match.display_price === 'number') {
							var price = document.createElement('span');
							price.className = 'enc-size__price';
							price.textContent = fmt(match.display_price);
							btn.appendChild(price);
						}
					}
					btn.addEventListener('click', function () {
						sel.value = sel.value === opt.value ? '' : opt.value;
						jq(sel).trigger('change');
					});
					group.appendChild(btn);
				});
				sel.classList.add('enc-swatched');
				sel.setAttribute('tabindex', '-1');
				sel.setAttribute('aria-hidden', 'true');
				sel.parentNode.insertBefore(group, sel);
				sel.encGroup = group;
				if (!perSelect && /\d\s*ml\b/i.test(sel.textContent)) {
					perSelect = sel;
					var th = sel.closest('tr') ? $('th', sel.closest('tr')) : null;
					if (th) {
						perOut = document.createElement('span');
						perOut.className = 'enc-per';
						th.appendChild(perOut);
					}
				}
			});

			var sync = function () {
				selects.forEach(function (sel) {
					if (!sel.encGroup) { return; }
					$$('.enc-size', sel.encGroup).forEach(function (btn) {
						var value = btn.getAttribute('data-value');
						var opt = Array.prototype.filter.call(sel.options, function (o) { return o.value === value; })[0];
						btn.disabled = !opt || opt.disabled;
						btn.setAttribute('aria-pressed', String(sel.value === value));
					});
				});
			};

			jq(vform).on('woocommerce_update_variation_values', sync);
			jq(vform).on('change', 'select', sync);
			jq(vform).on('found_variation', function (e, v) {
				unit = typeof v.display_price === 'number' ? v.display_price : 0;
				if (priceOut && v.price_html) {
					var tmp = document.createElement('div');
					tmp.innerHTML = v.price_html;
					var inner = $('.price', tmp);
					priceOut.innerHTML = inner ? inner.innerHTML : tmp.innerHTML;
				}
				if (saveOut) {
					var saved = (v.display_regular_price || 0) - (v.display_price || 0);
					saveOut.hidden = !(saved > 0);
					saveOut.textContent = saved > 0 ? (money.save || '%s').replace('%s', fmt(saved, 0)) : '';
				}
				if (perOut && perSelect) {
					var picked = perSelect.options[perSelect.selectedIndex];
					var found = picked ? /(\d+(?:[.,]\d+)?)\s*ml\b/i.exec(picked.textContent) : null;
					var ml = found ? parseFloat(found[1].replace(',', '.')) : 0;
					perOut.textContent = ml > 0 && unit > 0 ? (money.per || '%s').replace('%s', fmt(unit / ml * 10, 0)) : '';
				}
				setFirstImage(v.image);
				paintTotal();
				sync();
			});
			jq(vform).on('reset_data', function () {
				unit = 0;
				if (priceOut) { priceOut.innerHTML = priceStart; }
				if (saveOut && saveStart) {
					saveOut.textContent = saveStart.text;
					saveOut.hidden = saveStart.hidden;
				}
				if (perOut) { perOut.textContent = ''; }
				setFirstImage(null);
				paintTotal();
				sync();
			});
			sync();
		}

		/* Phones and tablets: a buy bar at the bottom while the buttons are off screen. */
		var buyBox = $('[data-enc-buy]', root);
		if (bar && buyBox && 'IntersectionObserver' in window) {
			var narrow = window.matchMedia('(max-width: 900px)');
			var onScreen = true;
			var place = function () {
				var show = narrow.matches && !onScreen;
				bar.hidden = !show;
				document.body.classList.toggle('enc-has-bar', show);
			};
			new IntersectionObserver(function (entries) {
				onScreen = entries[0].isIntersecting;
				place();
			}).observe(buyBox);
			if (narrow.addEventListener) { narrow.addEventListener('change', place); }
			$('[data-enc-bar-add]', bar).addEventListener('click', function () {
				if (!addBtn) { return; }
				if (addBtn.classList.contains('disabled')) {
					buyBox.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'center' });
					var pick = $('.enc-size:not(:disabled)', buyBox) || $('select', buyBox);
					if (pick) { pick.focus({ preventScroll: true }); }
					return;
				}
				addBtn.click();
			});
		}

		/* Reviews: the form opens from a "Write a review" button. */
		var reviews = $('[data-enc-reviews]');
		var formWrap = reviews ? $('#review_form_wrapper', reviews) : null;
		if (formWrap && !/^#(review_form|respond|comment|reviews)/.test(window.location.hash)) {
			var titleEl = $('.comment-reply-title', formWrap);
			var invite = document.createElement('div');
			var heading = document.createElement('p');
			var line = document.createElement('p');
			var open = document.createElement('button');
			heading.className = 'comment-reply-title';
			heading.textContent = titleEl ? titleEl.firstChild ? titleEl.firstChild.textContent.trim() : titleEl.textContent.trim() : '';
			line.className = 'enc-pd__headtext';
			line.textContent = reviews.getAttribute('data-invite') || '';
			open.type = 'button';
			open.className = 'enc-btn enc-btn--outline-navy enc-pd__writebtn is-disabled';
			open.textContent = reviews.getAttribute('data-write') || '';
			open.disabled = true;
			open.setAttribute('aria-disabled', 'true');
			if (heading.textContent) { invite.appendChild(heading); }
			if (line.textContent && !reviews.classList.contains('has-reviews')) { invite.appendChild(line); }
			invite.appendChild(open);
			formWrap.hidden = true;
			formWrap.parentNode.insertBefore(invite, formWrap);
		}
	}

	/* Cart page: − and + on each quantity (saved by itself), and the phone checkout bar. */
	function initCart() {
		var page = $('.enc-flowpage--cart');
		if (!page) { return; }
		var jq = window.jQuery;
		var minus = '<svg class="enc-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M5 12h14"/></svg>';
		var plus = '<svg class="enc-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M12 5v14M5 12h14"/></svg>';
		var timer = null;
		var observer = null;

		/* Without WooCommerce's cart script the "Update cart" button stays, and saves as usual. */
		if (jq) { page.classList.add('is-auto'); }

		function save() {
			var btn = $('.woocommerce-cart-form [name="update_cart"]', page);
			if (!btn || !jq) { return; }
			btn.disabled = false;
			btn.click();
		}

		function steppers() {
			$$('.woocommerce-cart-form input.qty', page).forEach(function (qty) {
				if (qty.type !== 'number' || qty.hasAttribute('data-enc-step')) { return; }
				qty.setAttribute('data-enc-step', '');
				var box = qty.closest('.quantity');
				if (!box) { return; }
				var less = document.createElement('button');
				var more = document.createElement('button');
				less.type = 'button';
				more.type = 'button';
				less.className = 'enc-qty-btn';
				more.className = 'enc-qty-btn';
				less.setAttribute('aria-label', page.getAttribute('data-enc-less') || '−');
				more.setAttribute('aria-label', page.getAttribute('data-enc-more') || '+');
				less.innerHTML = minus;
				more.innerHTML = plus;
				box.insertBefore(less, qty);
				if (qty.nextSibling) { box.insertBefore(more, qty.nextSibling); } else { box.appendChild(more); }
				function step(dir) {
					var min = qty.min !== '' ? parseFloat(qty.min) : 0;
					var max = parseFloat(qty.max) || Infinity;
					var size = parseFloat(qty.step) || 1;
					var value = (parseFloat(qty.value) || 0) + dir * size;
					qty.value = Math.max(min, Math.min(max, value));
					qty.dispatchEvent(new Event('change', { bubbles: true }));
				}
				less.addEventListener('click', function () { step(-1); });
				more.addEventListener('click', function () { step(1); });
				qty.addEventListener('change', function () {
					if (!jq) { return; }
					clearTimeout(timer);
					timer = setTimeout(save, 700);
				});
			});
		}

		function bar() {
			if (observer) { observer.disconnect(); observer = null; }
			var go = $('[data-enc-cartgo]', page);
			var strip = $('[data-enc-cartbar]', page);
			document.body.classList.toggle('enc-has-cartbar', !!strip);
			if (!go || !strip) { return; }
			if (!('IntersectionObserver' in window)) { strip.classList.add('is-on'); return; }
			observer = new IntersectionObserver(function (entries) {
				strip.classList.toggle('is-on', !entries[0].isIntersecting);
			});
			observer.observe(go);
		}

		steppers();
		bar();
		if (jq) {
			jq(document.body).on('updated_wc_div updated_cart_totals', function () {
				steppers();
				bar();
			});
		}
	}

	/* Checkout: type a PIN code to see its area, and City and State fill themselves in. */
	function initPin() {
		var page = $('.enc-flowpage--checkout');
		if (!page || !page.hasAttribute('data-enc-pin') || !window.fetch || !window.encantees || !window.encantees.wcAjax) { return; }
		var words = {};
		try { words = JSON.parse(page.getAttribute('data-enc-pin')) || {}; } catch (err) { words = {}; }
		var jq = window.jQuery;
		var pinIcon = '<svg class="enc-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>';

		function esc(text) {
			var box = document.createElement('div');
			box.textContent = text == null ? '' : String(text);
			return box.innerHTML;
		}

		['billing', 'shipping'].forEach(function (group) {
			var input = document.getElementById(group + '_postcode');
			var row = input ? input.closest('.form-row') : null;
			if (!row) { return; }
			var out = document.createElement('span');
			out.className = 'enc-pin';
			out.setAttribute('aria-live', 'polite');
			out.hidden = true;
			row.appendChild(out);
			var timer = null;
			var last = '';
			var asked = 0;

			function show(kind, html) {
				out.className = 'enc-pin' + (kind ? ' is-' + kind : '');
				out.innerHTML = html;
				out.hidden = !html;
			}

			function country() {
				var field = document.getElementById(group + '_country');
				return field ? field.value : '';
			}

			function fill(data) {
				var city = document.getElementById(group + '_city');
				if (city && data.city && (!city.value.trim() || city.getAttribute('data-enc-auto') === city.value)) {
					city.value = data.city;
					city.setAttribute('data-enc-auto', data.city);
					city.dispatchEvent(new Event('change', { bubbles: true }));
				}
				var state = document.getElementById(group + '_state');
				if (state && data.state_code && state.tagName === 'SELECT' && state.value !== data.state_code && state.querySelector('option[value="' + data.state_code + '"]')) {
					if (jq) {
						jq(state).val(data.state_code).trigger('change');
					} else {
						state.value = data.state_code;
						state.dispatchEvent(new Event('change', { bubbles: true }));
					}
				}
			}

			function lookUp() {
				var pin = input.value.replace(/\D+/g, '');
				if (country() !== 'IN' || !/^[1-9]\d{5}$/.test(pin)) {
					last = '';
					show('', '');
					return;
				}
				if (pin === last) { return; }
				last = pin;
				var mine = ++asked;
				show('wait', esc(words.finding || ''));
				fetch(window.encantees.wcAjax.replace('%%endpoint%%', 'encantees_pincode') + '&pin=' + pin, { credentials: 'same-origin' })
					.then(function (res) { return res.json(); })
					.then(function (res) {
						if (mine !== asked) { return; }
						if (res && res.success && res.data) {
							var data = res.data;
							var areas = data.areas || [];
							var list = areas.slice(0, 4).map(esc).join(', ');
							if (areas.length > 4) { list += ' ' + esc((words.more || '+%s').replace('%s', areas.length - 4)); }
							show('ok', pinIcon + '<span><strong>' + esc([data.city, data.state].filter(Boolean).join(', ')) + '</strong>'
								+ (list ? '<small>' + esc(words.areas || '%s').replace('%s', list) + '</small>' : '') + '</span>');
							fill(data);
						} else if (res && res.data && res.data.reason === 'unknown') {
							show('bad', esc(words.unknown || ''));
						} else {
							show('', '');
						}
					})
					.catch(function () {
						if (mine === asked) { show('', ''); }
					});
			}

			input.addEventListener('input', function () {
				clearTimeout(timer);
				timer = setTimeout(lookUp, 350);
			});
			input.addEventListener('change', lookUp);
			var countryField = document.getElementById(group + '_country');
			if (countryField) {
				var countryChanged = function () { last = ''; lookUp(); };
				/* WooCommerce's country picker reports changes through jQuery. */
				if (jq) { jq(countryField).on('change', countryChanged); } else { countryField.addEventListener('change', countryChanged); }
			}
			lookUp();
		});
	}

	/* Smooth open/close animation for <details class="enc-acc"> accordions. */
	function initAccordions() {
		if (reduceMotion) { return; }
		$$('details.enc-acc').forEach(function (details) {
			var summary = $('summary', details);
			var body = $('.enc-acc__body', details);
			if (!summary || !body || !details.animate) { return; }

			var heightAnim = null;
			var bodyAnim = null;
			var closing = false;
			var opening = false;

			function finish(open) {
				details.open = open;
				details.classList.remove('is-closing');
				details.style.height = '';
				details.style.overflow = '';
				heightAnim = null;
				bodyAnim = null;
				closing = false;
				opening = false;
			}

			summary.addEventListener('click', function (e) {
				e.preventDefault();
				var border = details.offsetHeight - details.clientHeight;
				var startH = details.offsetHeight + 'px';
				var wantClose = details.open && !closing;

				if (heightAnim) { heightAnim.cancel(); }
				if (bodyAnim) { bodyAnim.cancel(); }

				details.style.overflow = 'hidden';

				if (wantClose) {
					closing = true;
					opening = false;
					details.classList.add('is-closing');
					var closedH = (summary.offsetHeight + border) + 'px';
					heightAnim = details.animate(
						{ height: [startH, closedH] },
						{ duration: 300, easing: 'cubic-bezier(.4, 0, .2, 1)' }
					);
					bodyAnim = body.animate(
						{ opacity: [1, 0], transform: ['translateY(0)', 'translateY(-4px)'] },
						{ duration: 220, easing: 'ease' }
					);
					heightAnim.onfinish = function () { finish(false); };
				} else {
					opening = true;
					closing = false;
					details.classList.remove('is-closing');
					details.style.height = startH;
					details.open = true;
					var openH = (summary.offsetHeight + body.offsetHeight + border) + 'px';
					heightAnim = details.animate(
						{ height: [startH, openH] },
						{ duration: 340, easing: 'cubic-bezier(.4, 0, .2, 1)' }
					);
					bodyAnim = body.animate(
						{ opacity: [0, 1], transform: ['translateY(-6px)', 'translateY(0)'] },
						{ duration: 300, easing: 'ease' }
					);
					heightAnim.onfinish = function () { finish(true); };
				}
			});
		});
	}

	/* Fade in on scroll: sections, cards and grid items below the first screen ---- */
	function initReveal() {
		if (reduceMotion || !('IntersectionObserver' in window)) { return; }
		var body = document.body;
		if (body.classList.contains('woocommerce-cart') || body.classList.contains('woocommerce-checkout') || body.classList.contains('woocommerce-account')) { return; }

		var selectors = [
			// Home page
			'.enc-section .enc-head', '.enc-deal > *', '.enc-moods > *', '.enc-rail > *', '.enc-budget > *',
			'.enc-story__media', '.enc-story__copy > *', '.enc-duo > *', '.enc-quiz__intro > *', '.enc-quiz__card',
			'.enc-why__intro > *', '.enc-why__grid > *', '.enc-making > *', '.enc-newsletter__grid > *',
			// Shop and product pages
			'.enc-pgrid > *', '.enc-pager', '.enc-promises__title', '.enc-promises__list > *',
			'.enc-pd__head', '.enc-pd__stages > *', '.enc-pd__made .enc-wrap > *', '.enc-pd__reviews .enc-wrap > *',
			// About, Contact, blog
			'.enc-about__facts > *', '.enc-about__story-grid', '.enc-panel > *', '.enc-about__steps > *', '.enc-about__cta-inner > *',
			'.enc-contact__card', '.enc-contact__side > *', '.enc-contact__extra',
			'.enc-posts > *', '.single .enc-content > *',
			// Footer
			'.enc-footer__intro', '.enc-footer__cols > *', '.enc-footer__wordmark', '.enc-footer__bottom'
		].join(',');

		var observer = new IntersectionObserver(function (entries) {
			var shown = entries.filter(function (e) { return e.isIntersecting; }).map(function (e) { return e.target; });
			// Items that arrive together come in one after another: top to bottom, left to right.
			shown.sort(function (a, b) {
				var ra = a.getBoundingClientRect();
				var rb = b.getBoundingClientRect();
				return (Math.round(ra.top) - Math.round(rb.top)) || (ra.left - rb.left);
			});
			shown.forEach(function (el, k) {
				observer.unobserve(el);
				var delay = Math.min(k, 6) * 80;
				el.style.setProperty('--rv-delay', delay + 'ms');
				el.classList.add('is-in');
				window.setTimeout(function () {
					el.classList.remove('enc-rv', 'is-in');
					el.style.removeProperty('--rv-delay');
				}, delay + 1150);
			});
		}, { threshold: 0.1 });

		function prepare(el, always) {
			if (el.classList.contains('enc-rv') || el.closest('.enc-scenes')) { return; }
			if (!el.getClientRects().length) { return; } // not shown now (a closed tab or panel): left alone
			if (!always && el.getBoundingClientRect().top < window.innerHeight * 0.88) { return; } // already on the first screen
			el.classList.add('enc-rv');
			observer.observe(el);
		}

		$$(selectors).forEach(function (el) { prepare(el, false); });

		// Cards added later ("Show more" on the shop) fade in too.
		if ('MutationObserver' in window) {
			$$('.enc-pgrid').forEach(function (grid) {
				new MutationObserver(function (changes) {
					changes.forEach(function (change) {
						Array.prototype.forEach.call(change.addedNodes, function (node) {
							if (node.nodeType === 1) { prepare(node, true); }
						});
					});
				}).observe(grid, { childList: true });
			});
		}
	}

	/* Product photos: the card takes the photo's own background colour ----- */
	/* Cards show the whole photo with room around it. When the photo has a flat studio background,
	   the card is painted the same colour so no photo edge shows. Photos with transparent
	   backgrounds, or from another site, keep the card's usual grey. */
	function initPhotoBg() {
		var selector = '.enc-card__media img, .enc-pcard__media img, .enc-duo__media img, .enc-dcard__media img';
		var canvas = document.createElement('canvas');
		var ctx;
		canvas.width = 40;
		canvas.height = 40;
		try { ctx = canvas.getContext('2d', { willReadFrequently: true }); } catch (e) { ctx = null; }
		if (!ctx) { return; }

		// The photo is drawn whole into a 40 x 40 canvas, which works whatever size of photo the browser picked.
		function pixel(x, y) {
			return ctx.getImageData(x, y, 1, 1).data;
		}

		function paint(img) {
			if (!img.naturalWidth || img.getAttribute('data-enc-bg')) { return; }
			var media = img.closest('.enc-card__media, .enc-pcard__media, .enc-duo__media, .enc-dcard__media');
			if (!media) { return; }
			img.setAttribute('data-enc-bg', '1');
			try {
				// The top corners and the middle of each side; used only if they agree, i.e. the background is flat.
				// The bottom is left out: packshots often have a floor shadow or reflection there.
				ctx.clearRect(0, 0, 40, 40);
				ctx.drawImage(img, 0, 0, 40, 40);
				var pts = [pixel(0, 0), pixel(39, 0), pixel(0, 20), pixel(39, 20)];
				var r = 0, g = 0, b = 0, flat = true;
				pts.forEach(function (d) {
					if (d[3] < 250 || Math.abs(d[0] - pts[0][0]) + Math.abs(d[1] - pts[0][1]) + Math.abs(d[2] - pts[0][2]) > 24) { flat = false; }
					r += d[0]; g += d[1]; b += d[2];
				});
				if (flat) {
					media.style.backgroundColor = 'rgb(' + Math.round(r / 4) + ', ' + Math.round(g / 4) + ', ' + Math.round(b / 4) + ')';
				}
			} catch (e) {
				// A photo served from another site cannot be read: the card keeps its grey.
			}
		}

		$$(selector).forEach(function (img) {
			if (img.complete) { paint(img); }
		});
		// Photos that load later (lazy loading, "show more" on the shop page) are caught here.
		document.addEventListener('load', function (event) {
			var el = event.target;
			if (el && el.tagName === 'IMG' && el.matches(selector)) { paint(el); }
		}, true);
	}

	function init() {
		initHeader();
		initReveal();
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
		initShopMore();
		initProduct();
		initAccordions();
		initCart();
		initPin();
		initPhotoBg();
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
}());
