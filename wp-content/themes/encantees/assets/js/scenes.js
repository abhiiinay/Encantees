/**
 * Scenes hero (home page): one full-screen scene per perfume, run with GSAP.
 *
 * Each change is one timeline: the old bottle slides and turns away while a burst of light grows from
 * it, the background crossfades under the light, the next bottle rises in with a little scale and
 * turn, the name builds letter by letter, the notes, price and buttons follow, then the petals,
 * droplets or slices drift in, far ones first. A new change finishes the running one at once, so
 * timelines never overlap.
 *
 * Between changes: the bottle floats, the particles drift, the glow breathes, the outlined name
 * slides slowly; on desktop the scene leans with the mouse, and scrolling down lifts it gently.
 * Autoplay moves on every few seconds (Customizer) and has a pause button. Swipe, drag and the arrow
 * keys change perfume too. Visitors who turn off motion get a plain fade and no autoplay.
 */
(function () {
	'use strict';

	var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var finePointer = window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches;

	function all(selector, root) { return Array.prototype.slice.call((root || document).querySelectorAll(selector)); }
	function one(selector, root) { return (root || document).querySelector(selector); }
	function pad(n) { return (n < 10 ? '0' : '') + n; }
	function rand(min, max) { return min + Math.random() * (max - min); }

	/* The name, one letter per span, kept readable for screen readers. */
	function splitTitle(title) {
		if (!title || title.getAttribute('data-split')) { return; }
		var text = title.textContent.trim();
		title.setAttribute('data-split', '1');
		title.textContent = '';
		var reader = document.createElement('span');
		reader.className = 'screen-reader-text';
		reader.textContent = text;
		title.appendChild(reader);
		text.split(/\s+/).forEach(function (word, i) {
			if (i) { title.appendChild(document.createTextNode(' ')); }
			var w = document.createElement('span');
			w.className = 'enc-scene__word';
			w.setAttribute('aria-hidden', 'true');
			Array.prototype.forEach.call(word, function (ch) {
				var c = document.createElement('span');
				c.className = 'enc-scene__char';
				c.textContent = ch;
				w.appendChild(c);
			});
			title.appendChild(w);
		});
	}

	function setup(root, gsap) {
		var scenes = all('[data-enc-scene]', root);
		var count = scenes.length;
		if (!count) { return; }

		var flash = one('[data-enc-scene-flash]', root);
		var wash = flash && one('.enc-scenes__wash', flash);
		var bloom = flash && one('.enc-scenes__bloom', flash);
		var word = one('[data-enc-scene-word]', root);
		var goBtns = all('[data-enc-scene-go]', root);
		var segs = all('[data-enc-scene-seg]', root);
		var counter = one('[data-enc-scene-count]', root);
		var live = one('[data-enc-scene-live]', root);
		var toggle = one('[data-enc-scene-toggle]', root);
		var seconds = Math.max(3, parseFloat(root.getAttribute('data-seconds')) || 3);
		var auto = root.getAttribute('data-autoplay') === '1' && !reduceMotion && count > 1;
		var stopped = false;
		var hidden = false;
		var keyFocus = false;
		var idx = 0;
		var tl = null;
		var fill = null;

		var parts = scenes.map(function (scene) {
			splitTitle(one('.enc-scene__title', scene));
			return {
				scene: scene,
				bg: one('.enc-scene__bg', scene),
				fx: one('.enc-scene__fx', scene),
				ghost: one('.enc-scene__ghost', scene),
				glow: one('.enc-scene__glow', scene),
				par: one('.enc-scene__par', scene),
				bottle: one('.enc-scene__bottle-wrap', scene),
				floater: one('.enc-scene__float', scene),
				floor: one('.enc-scene__floor', scene),
				eyebrow: one('.enc-scene__eyebrow', scene),
				chars: all('.enc-scene__char', scene),
				line: one('.enc-scene__line', scene),
				notes: all('.enc-scene__notes > div', scene),
				price: one('.enc-scene__price', scene),
				actions: one('.enc-scene__actions', scene),
				backLayer: one('.enc-scene__layer--back', scene),
				frontLayer: one('.enc-scene__layer--front', scene),
				back: all('.enc-scene__layer--back .enc-scene__p', scene),
				front: all('.enc-scene__layer--front .enc-scene__p', scene),
				loops: []
			};
		});

		function words(p) { return [p.eyebrow, p.line, p.notes, p.price, p.actions].reduce(function (list, el) { return list.concat(el || []); }, []).filter(Boolean); }
		function particles(p) { return p.back.concat(p.front); }
		// GSAP calls this with (index, element) for each particle: its own opacity.
		function target(i, el) { return parseFloat(el.getAttribute('data-o')) || 1; }

		/* Constant motion for one scene, paused while the scene is not on screen. */
		function ambient(p) {
			if (reduceMotion) { return; }
			if (p.floater) {
				p.loops.push(gsap.fromTo(p.floater, { y: 4 }, { y: -16, duration: 2.6, ease: 'sine.inOut', yoyo: true, repeat: -1 }));
				p.loops.push(gsap.fromTo(p.floater, { rotation: -1.4 }, { rotation: 1.4, duration: 4.4, ease: 'sine.inOut', yoyo: true, repeat: -1 }));
			}
			if (p.floor) {
				p.loops.push(gsap.fromTo(p.floor, { scaleX: 1, opacity: 1 }, { scaleX: 0.84, opacity: 0.65, duration: 2.6, ease: 'sine.inOut', yoyo: true, repeat: -1 }));
			}
			if (p.glow) {
				p.loops.push(gsap.fromTo(p.glow, { scale: 0.96 }, { scale: 1.08, duration: 3.4, ease: 'sine.inOut', yoyo: true, repeat: -1 }));
			}
			var ghostText = p.ghost && p.ghost.firstElementChild;
			if (ghostText) {
				p.loops.push(gsap.fromTo(ghostText, { x: -36 }, { x: 36, duration: 9, ease: 'sine.inOut', yoyo: true, repeat: -1 }));
			}
			particles(p).forEach(function (el) {
				var inner = el.firstElementChild;
				if (!inner) { return; }
				var near = el.parentNode === p.frontLayer;
				var turns = /petal|leaf|slice/.test(el.getAttribute('data-shape') || '');
				p.loops.push(gsap.to(inner, {
					x: rand(-1, 1) * (near ? 22 : 18),
					y: rand(18, near ? 46 : 28) * (Math.random() < 0.5 ? -1 : 1),
					rotation: turns ? rand(-38, 38) : 0,
					duration: rand(3.2, 6.5),
					ease: 'sine.inOut',
					yoyo: true,
					repeat: -1,
					delay: rand(0, 1.5)
				}));
			});
			p.loops.forEach(function (t) { t.pause(); });
		}

		function playLoops(p, on) { p.loops.forEach(function (t) { if (on) { t.play(); } else { t.pause(); } }); }

		parts.forEach(ambient);

		/* Everything that comes in with a scene: used for each change and for the first scene on load. */
		function enter(timeline, p, dir, at, first) {
			// Position, scale, turn and fade only: phones move these without redrawing the bottle.
			timeline.fromTo(p.bottle, { x: first ? 0 : dir * 140, y: first ? 70 : 50, rotation: first ? 0 : dir * 8, scale: 0.86, opacity: 0 },
				{ x: 0, y: 0, rotation: 0, scale: 1, opacity: 1, duration: 1.25, ease: 'expo.out' }, at);
			if (p.glow) { timeline.fromTo(p.glow, { opacity: 0 }, { opacity: 1, duration: 1 }, at + 0.05); }
			if (p.ghost) { timeline.fromTo(p.ghost, { x: dir * 220, opacity: 0 }, { x: 0, opacity: 1, duration: 1.6, ease: 'expo.out' }, at - 0.05); }
			if (p.eyebrow) { timeline.fromTo(p.eyebrow, { y: 16, opacity: 0 }, { y: 0, opacity: 1, duration: 0.6 }, at + 0.15); }
			if (p.chars.length) { timeline.fromTo(p.chars, { yPercent: 110, rotation: 6, opacity: 0 }, { yPercent: 0, rotation: 0, opacity: 1, duration: 0.9, stagger: 0.035, ease: 'power4.out' }, at + 0.2); }
			if (p.line) { timeline.fromTo(p.line, { y: 18, opacity: 0 }, { y: 0, opacity: 1, duration: 0.7 }, at + 0.4); }
			if (p.notes.length) { timeline.fromTo(p.notes, { x: -24, opacity: 0 }, { x: 0, opacity: 1, duration: 0.6, stagger: 0.08 }, at + 0.5); }
			var last = [p.price, p.actions].filter(Boolean);
			if (last.length) { timeline.fromTo(last, { y: 18, opacity: 0 }, { y: 0, opacity: 1, duration: 0.6, stagger: 0.08 }, at + 0.65); }
			// Far particles first, near ones later and from further away: depth.
			if (p.back.length) { timeline.fromTo(p.back, { y: 60, scale: 0.7, opacity: 0 }, { y: 0, scale: 1, opacity: target, duration: 1.2, stagger: 0.05, ease: 'power3.out' }, at + 0.35); }
			if (p.front.length) { timeline.fromTo(p.front, { y: 130, scale: 0.6, opacity: 0 }, { y: 0, scale: 1, opacity: target, duration: 1.3, stagger: 0.07, ease: 'power3.out' }, at + 0.55); }
		}

		/* Visible state, labels and the progress lines. */
		function render() {
			scenes.forEach(function (scene, j) {
				if (j === idx) {
					scene.removeAttribute('inert');
					scene.removeAttribute('aria-hidden');
				} else {
					scene.setAttribute('inert', '');
					scene.setAttribute('aria-hidden', 'true');
				}
			});
			root.classList.toggle('is-light', scenes[idx].getAttribute('data-tone') === 'light');
			goBtns.forEach(function (btn) {
				var on = parseInt(btn.getAttribute('data-enc-scene-go'), 10) === idx;
				btn.classList.toggle('is-on', on);
				btn.setAttribute('aria-current', on ? 'true' : 'false');
			});
			segs.forEach(function (seg) {
				var j = parseInt(seg.getAttribute('data-enc-scene-seg'), 10);
				seg.classList.toggle('is-on', j === idx);
				seg.classList.toggle('is-past', j < idx);
			});
			if (counter) { counter.textContent = pad(idx + 1); }
			if (live) {
				live.setAttribute('aria-live', auto && !stopped ? 'off' : 'polite');
				live.textContent = scenes[idx].getAttribute('data-name') + ', ' + (idx + 1) + ' / ' + count;
			}
		}

		/* Autoplay: once the perfume has landed, its progress line fills for the set seconds, then the
		   next perfume comes. lead = how long the perfume takes to come in. */
		function startFill(lead) {
			if (fill) { fill.kill(); fill = null; }
			segs.forEach(function (seg) {
				var j = parseInt(seg.getAttribute('data-enc-scene-seg'), 10);
				var bar = one('i', seg);
				if (bar) { gsap.set(bar, { scaleX: j < idx || (!auto && j === idx) ? 1 : 0 }); }
			});
			if (!auto) { return; }
			var bar = one('i', segs[idx]);
			if (!bar) { return; }
			fill = gsap.fromTo(bar, { scaleX: 0 }, { scaleX: 1, duration: seconds, delay: reduceMotion ? 0 : (typeof lead === 'number' ? lead : 1.3), ease: 'none', onComplete: function () { go(idx + 1, 1); } });
			syncPause();
		}

		function syncPause() {
			root.classList.toggle('is-stopped', stopped);
			root.classList.toggle('is-paused', hidden);
			if (fill) {
				if (stopped || hidden || keyFocus) { fill.pause(); } else { fill.resume(); }
			}
			parts.forEach(function (p, j) { playLoops(p, j === idx && !hidden && !stopped); });
		}

		function change(next, dir) {
			next = (next + count) % count;
			if (next === idx) { return; }
			if (!dir) { dir = next > idx ? 1 : -1; }
			if (tl) { tl.progress(1); }

			var from = idx;
			var a = parts[from];
			var b = parts[next];
			idx = next;

			b.scene.classList.remove('is-wait', 'is-out');
			b.scene.classList.add('is-on');
			a.scene.classList.remove('is-on');
			a.scene.classList.add('is-out');
			render();
			playLoops(b, !hidden && !stopped);

			function finish() {
				a.scene.classList.remove('is-out');
				a.scene.classList.add('is-wait');
				playLoops(a, false);
				gsap.set([a.bg, a.fx, a.ghost, a.glow, a.bottle].concat(a.chars, words(a), particles(a)).filter(Boolean), { clearProps: 'opacity,transform,filter' });
				if (flash) { flash.className = 'enc-scenes__flash'; }
				tl = null;
			}

			tl = gsap.timeline({ defaults: { ease: 'power3.out' }, onComplete: finish });

			if (reduceMotion) {
				tl.fromTo(b.scene, { opacity: 0 }, { opacity: 1, duration: 0.4, clearProps: 'opacity' }, 0);
				return;
			}

			// The burst of light from the bottle, in the next scene's colour.
			if (flash && wash && bloom) {
				flash.className = 'enc-scenes__flash to-' + b.scene.getAttribute('data-style');
				if (word) { word.textContent = a.scene.getAttribute('data-name'); }
				tl.fromTo(wash, { opacity: 0 }, { keyframes: [{ opacity: 0.3, duration: 0.18, ease: 'none' }, { opacity: 0.94, duration: 0.16, ease: 'power1.in' }, { opacity: 0.92, duration: 0.12, ease: 'none' }, { opacity: 0, duration: 0.6, ease: 'power2.out' }] }, 0);
				tl.fromTo(bloom, { opacity: 0, scale: 0.12 }, { keyframes: [{ opacity: 1, scale: 0.55, duration: 0.14, ease: 'power2.out' }, { scale: 2.2, duration: 0.2, ease: 'power1.out' }, { opacity: 0, scale: 3.4, duration: 0.66, ease: 'power2.out' }] }, 0);
				if (word) { tl.fromTo(word, { opacity: 0, scale: 0.98 }, { keyframes: [{ opacity: 1, duration: 0.12 }, { opacity: 0.65, duration: 0.16 }, { opacity: 0, scale: 1.03, duration: 0.1 }] }, 0); }
			}

			// Out: the old bottle slides and turns away, the words lift off, the particles drift up.
			tl.to(a.bottle, { x: -dir * 140, rotation: -dir * 7, scale: 0.94, opacity: 0, duration: 0.55, ease: 'power2.in' }, 0);
			if (a.chars.length) { tl.to(a.chars, { yPercent: -110, opacity: 0, duration: 0.35, stagger: 0.015, ease: 'power2.in' }, 0); }
			if (words(a).length) { tl.to(words(a), { y: -14, opacity: 0, duration: 0.3, stagger: 0.03, ease: 'power2.in' }, 0); }
			if (particles(a).length) { tl.to(particles(a), { y: -60, opacity: 0, duration: 0.5, stagger: 0.01, ease: 'power2.in' }, 0); }
			tl.to([a.ghost, a.glow, a.fx].filter(Boolean), { opacity: 0, duration: 0.4 }, 0);

			// The background crossfades under the light.
			tl.fromTo(b.bg, { opacity: 0 }, { opacity: 1, duration: 0.5, ease: 'power1.inOut' }, 0.2);
			if (b.fx) { tl.fromTo(b.fx, { opacity: 0 }, { opacity: 1, duration: 0.9 }, 0.45); }

			// In: the next scene.
			enter(tl, b, dir, 0.35, false);
		}

		/* The first scene comes in when the page opens. */
		function intro() {
			render();
			if (reduceMotion) { return; }
			var p = parts[0];
			tl = gsap.timeline({ defaults: { ease: 'power3.out' }, delay: 0.15, onComplete: function () { tl = null; } });
			if (bloom) {
				flash.className = 'enc-scenes__flash to-' + p.scene.getAttribute('data-style');
				tl.fromTo(bloom, { opacity: 0, scale: 0.2 }, { keyframes: [{ opacity: 0.85, scale: 1.2, duration: 0.35, ease: 'power2.out' }, { opacity: 0, scale: 2.6, duration: 0.8, ease: 'power2.out' }] }, 0);
			}
			tl.fromTo(p.bg, { opacity: 0.4 }, { opacity: 1, duration: 0.8 }, 0);
			if (p.fx) { tl.fromTo(p.fx, { opacity: 0 }, { opacity: 1, duration: 1.2 }, 0.2); }
			enter(tl, p, 1, 0.1, true);
		}

		/* A change by any means restarts the autoplay count. */
		function go(next, dir) {
			change(next, dir);
			startFill();
		}

		/* Controls */
		goBtns.forEach(function (btn) {
			btn.addEventListener('click', function () { go(parseInt(btn.getAttribute('data-enc-scene-go'), 10)); });
		});
		segs.forEach(function (seg) {
			seg.addEventListener('click', function () { go(parseInt(seg.getAttribute('data-enc-scene-seg'), 10)); });
		});
		var prevBtn = one('[data-enc-scene-prev]', root);
		var nextBtn = one('[data-enc-scene-next]', root);
		if (prevBtn) { prevBtn.addEventListener('click', function () { go(idx - 1, -1); }); }
		if (nextBtn) { nextBtn.addEventListener('click', function () { go(idx + 1, 1); }); }
		if (toggle) {
			toggle.addEventListener('click', function () {
				stopped = !stopped;
				toggle.setAttribute('aria-pressed', stopped ? 'true' : 'false');
				toggle.setAttribute('aria-label', toggle.getAttribute(stopped ? 'data-label-play' : 'data-label-pause'));
				syncPause();
				render();
			});
		}


		root.addEventListener('keydown', function (e) {
			if (e.key === 'ArrowRight') { e.preventDefault(); go(idx + 1, 1); }
			else if (e.key === 'ArrowLeft') { e.preventDefault(); go(idx - 1, -1); }
		});

		// Swipe or drag sideways; scrolling up and down stays normal.
		var down = null;
		root.addEventListener('pointerdown', function (e) {
			if (e.button !== 0) { return; }
			down = { x: e.clientX, y: e.clientY };
		});
		root.addEventListener('pointerup', function (e) {
			var start = down;
			down = null;
			if (!start) { return; }
			var dx = e.clientX - start.x;
			var dy = e.clientY - start.y;
			if (Math.abs(dx) > 60 && Math.abs(dx) > Math.abs(dy) * 1.2) {
				go(dx < 0 ? idx + 1 : idx - 1, dx < 0 ? 1 : -1);
				var stop = function (ev) { ev.preventDefault(); ev.stopPropagation(); };
				root.addEventListener('click', stop, { capture: true, once: true });
				window.setTimeout(function () { root.removeEventListener('click', stop, { capture: true }); }, 0);
			}
		});
		root.addEventListener('pointercancel', function () { down = null; });
		root.addEventListener('dragstart', function (e) { e.preventDefault(); });

		// Keyboard users get a still hero while they move through it.
		root.addEventListener('focusin', function (e) {
			var t = e.target;
			keyFocus = !!(t && t.matches && t.matches(':focus-visible'));
			syncPause();
		});
		root.addEventListener('focusout', function (e) {
			if (!root.contains(e.relatedTarget)) { keyFocus = false; syncPause(); }
		});

		// Off screen or in a background tab: everything stops.
		if ('IntersectionObserver' in window) {
			new IntersectionObserver(function (entries) {
				hidden = !entries[0].isIntersecting || document.hidden;
				syncPause();
			}, { threshold: 0.1 }).observe(root);
		}
		document.addEventListener('visibilitychange', function () {
			hidden = document.hidden;
			syncPause();
		});

		if (!reduceMotion) {
			// Desktop: the bottle and the two particle layers lean with the mouse, at different depths.
			if (finePointer) {
				var movers = parts.map(function (p) {
					var list = [];
					[[p.backLayer, 14, 10], [p.par, -12, -8], [p.frontLayer, -34, -22]].forEach(function (m) {
						if (m[0]) { list.push({ x: gsap.quickTo(m[0], 'x', { duration: 0.9, ease: 'power3.out' }), y: gsap.quickTo(m[0], 'y', { duration: 0.9, ease: 'power3.out' }), dx: m[1], dy: m[2] }); }
					});
					return list;
				});
				root.addEventListener('pointermove', function (e) {
					if (e.pointerType !== 'mouse') { return; }
					var r = root.getBoundingClientRect();
					var nx = ((e.clientX - r.left) / r.width - 0.5) * 2;
					var ny = ((e.clientY - r.top) / r.height - 0.5) * 2;
					movers[idx].forEach(function (m) { m.x(nx * m.dx); m.y(ny * m.dy); });
				});
				root.addEventListener('pointerleave', function () {
					movers.forEach(function (list) { list.forEach(function (m) { m.x(0); m.y(0); }); });
				});
			}

			// Scrolling down: the bottle sinks a little and the words drift up and fade, gently.
			if (window.ScrollTrigger) {
				gsap.timeline({ scrollTrigger: { trigger: root, start: 'top top', end: 'bottom top', scrub: 0.6 } })
					.to(all('.enc-scene__stage', root), { y: 90, ease: 'none' }, 0)
					.to(all('.enc-scene__copy', root), { y: -50, opacity: 0.35, ease: 'none' }, 0);
			}
		}

		intro();
		playLoops(parts[0], true);
		startFill(1.6);

		// Decode the other bottles now, so a scene's first appearance doesn't stall a frame.
		window.addEventListener('load', function () {
			all('.enc-scene__bottle', root).forEach(function (img) {
				if (img.decode) { img.decode().catch(function () {}); }
			});
		});
	}

	/* Without GSAP (blocked or failed to load) the hero still changes, with a plain switch. */
	function fallback(root) {
		var scenes = all('[data-enc-scene]', root);
		var idx = 0;
		function show(next) {
			idx = (next + scenes.length) % scenes.length;
			scenes.forEach(function (s, j) {
				s.classList.toggle('is-on', j === idx);
				s.classList.toggle('is-wait', j !== idx);
				if (j === idx) { s.removeAttribute('inert'); s.removeAttribute('aria-hidden'); } else { s.setAttribute('inert', ''); s.setAttribute('aria-hidden', 'true'); }
			});
			root.classList.toggle('is-light', scenes[idx].getAttribute('data-tone') === 'light');
		}
		var prev = one('[data-enc-scene-prev]', root);
		var next = one('[data-enc-scene-next]', root);
		if (prev) { prev.addEventListener('click', function () { show(idx - 1); }); }
		if (next) { next.addEventListener('click', function () { show(idx + 1); }); }
		all('[data-enc-scene-go]', root).forEach(function (b) { b.addEventListener('click', function () { show(parseInt(b.getAttribute('data-enc-scene-go'), 10)); }); });
	}

	function boot() {
		var roots = all('[data-enc-scenes]');
		if (!roots.length) { return; }
		var gsap = window.gsap;
		if (!gsap) { roots.forEach(fallback); return; }
		if (window.ScrollTrigger) { gsap.registerPlugin(window.ScrollTrigger); }
		roots.forEach(function (root) { setup(root, gsap); });
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', boot);
	} else {
		boot();
	}
})();
